<?php
namespace App\Http\Controllers;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Services\LearningAccess;
use Illuminate\Http\Request;

class LessonController extends Controller {
    public function index(Request $request) {
        if (! auth()->check()) return redirect()->route('login');
        $course = LearningAccess::activeCourse(auth()->user());
        if (! $course) return redirect()->route('courses.index')->with('error','Choose a course first.');
        $lessonIds = LearningAccess::orderedLessons($course)->pluck('id');
        $query=Lesson::whereIn('id',$lessonIds)->where('status','published');
        if($request->filled('q')) $query->where('title','like','%'.$request->q.'%');
        if($request->filled('category')) $query->where('category',$request->category);
        $lessons=$query->orderBy('position')->paginate(12)->withQueryString();
        $completedIds=LessonCompletion::where('user_id',auth()->id())->whereIn('lesson_id',$lessonIds)->pluck('lesson_id');
        return view('lessons.index',compact('lessons','course','completedIds'));
    }
    public function show(Lesson $lesson) {
        abort_if($lesson->status!=='published',404);
        if (! auth()->check()) return redirect()->route('login');
        abort_unless(LearningAccess::isLessonAccessible(auth()->user(),$lesson),403,'Complete the previous lesson first.');
        $lesson->loadMissing('module.section.course','vocabularies','kanjis');
        $course=$lesson->module?->section?->course;
        $siblings=LearningAccess::orderedLessons($course);
        $completedIds=LessonCompletion::where('user_id',auth()->id())->whereIn('lesson_id',$siblings->pluck('id'))->pluck('lesson_id');
        $position=$siblings->search(fn($l)=>$l->id===$lesson->id);
        $prevLesson=$position!==false?$siblings->get($position-1):null;
        $nextLesson=$position!==false?$siblings->get($position+1):null;
        $bestAttempt=LearningAccess::bestLessonAttempt(auth()->user(),$lesson);
        $materials=\App\Models\CourseMaterial::where('lesson_id',$lesson->id)->where('course_id',$course->id)->get();
        return view('lessons.show',compact('lesson','course','siblings','completedIds','prevLesson','nextLesson','bestAttempt','materials'));
    }
}
