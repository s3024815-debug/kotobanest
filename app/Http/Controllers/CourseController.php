<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\UserProgress;
use App\Services\LearningAccess;
use App\Services\LocalizedPrice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::where('is_published', true)->with(['sections.modules.lessons'=>fn($q)=>$q->where('status','published')])->orderBy('position')->get();
        $enrolledIds = auth()->check() ? CourseEnrollment::where('user_id', auth()->id())->pluck('course_id')->all() : [];
        $currency = LocalizedPrice::currency(auth()->user(), $request->query('currency'));
        return view('courses.index', compact('courses','enrolledIds','currency'));
    }

    public function show(Request $request, Course $course): View
    {
        abort_unless($course->is_published, 404);
        $course->load(['sections.modules.lessons'=>fn($q)=>$q->where('status','published')->orderBy('position')]);
        $enrollment = auth()->check() ? CourseEnrollment::where('user_id',auth()->id())->where('course_id',$course->id)->first() : null;
        $completedIds = [];
        $progressPercent = 0;
        $totalLessons = LearningAccess::orderedLessons($course)->count();
        $completedCount = 0;
        if (auth()->check() && $enrollment) {
            $progress = LearningAccess::courseProgress(auth()->user(), $course);
            $completedIds = LessonCompletion::where('user_id',auth()->id())->whereIn('lesson_id',$progress['lessons']->pluck('id'))->pluck('lesson_id')->all();
            $progressPercent = $progress['percent'];
            $completedCount = $progress['completed'];
        }
        $currency = LocalizedPrice::currency(auth()->user(), $request->query('currency'));
        $displayPrice = LocalizedPrice::display($course, $currency);
        $materials = $enrollment ? \App\Models\CourseMaterial::where('course_id',$course->id)->whereNull('lesson_id')->get() : collect();
        return view('courses.show', compact('course','enrollment','completedIds','totalLessons','completedCount','progressPercent','currency','displayPrice','materials'));
    }

    public function enroll(Course $course): RedirectResponse
    {
        abort_unless(auth()->check(), 403);
        if ($course->is_premium && $course->price_jpy > 0) return redirect()->route('payments.checkout',$course);
        $this->activate($course);
        return redirect()->route('courses.show',$course)->with('success',$course->title.' is now your active course.');
    }

    public function activate(Course $course): RedirectResponse
    {
        abort_unless(auth()->check(),403);
        abort_unless(CourseEnrollment::where('user_id',auth()->id())->where('course_id',$course->id)->exists() || $course->price_jpy === 0,403,'Enroll in this course first.');
        CourseEnrollment::firstOrCreate(['user_id'=>auth()->id(),'course_id'=>$course->id],['enrolled_at'=>now()]);
        auth()->user()->update(['active_course_id'=>$course->id,'current_jlpt'=>$course->level]);
        return back()->with('success',$course->title.' is now active.');
    }

    public function complete(Lesson $lesson): RedirectResponse
    {
        abort_unless(LearningAccess::isLessonAccessible(auth()->user(),$lesson),403,'This lesson is locked.');
        if ($lesson->requires_exam) {
            $best = LearningAccess::bestLessonAttempt(auth()->user(),$lesson);
            if (! $best || ! $best->passed) return redirect()->route('lesson-exam.show',$lesson)->with('error','Pass the lesson exam before completing this lesson.');
        }
        $completion = LessonCompletion::firstOrCreate(['user_id'=>auth()->id(),'lesson_id'=>$lesson->id],['completed_at'=>now()]);
        if ($completion->wasRecentlyCreated) {
            $progress = UserProgress::firstOrCreate(['user_id'=>auth()->id()]);
            $progress->increment('xp',$lesson->xp_reward); $progress->increment('lessons_completed');
        }
        return back()->with('success','Lesson completed. The next lesson is unlocked.');
    }
}
