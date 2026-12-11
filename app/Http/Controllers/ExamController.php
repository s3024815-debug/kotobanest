<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\UserProgress;
use App\Services\LearningAccess;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function lesson(Lesson $lesson): View
    {
        abort_unless(LearningAccess::isLessonAccessible(auth()->user(),$lesson),403);
        $lesson->loadMissing('module.section.course');
        $questions = QuizQuestion::where('lesson_id',$lesson->id)->where('type','lesson')->where('status','published')->inRandomOrder()->limit(10)->get();
        if ($questions->isEmpty()) {
            $questions = QuizQuestion::where('level',$lesson->level)->where('status','published')->inRandomOrder()->limit(10)->get();
        }
        abort_if($questions->isEmpty(),404,'No exam questions are available for this lesson yet.');
        session(['lesson_exam_question_ids_'.$lesson->id=>$questions->pluck('id')->all()]);
        $bestAttempt = LearningAccess::bestLessonAttempt(auth()->user(),$lesson);
        return view('exams.lesson',compact('lesson','questions','bestAttempt'));
    }

    public function submitLesson(Request $request, Lesson $lesson): RedirectResponse
    {
        abort_unless(LearningAccess::isLessonAccessible(auth()->user(),$lesson),403);
        $ids = session('lesson_exam_question_ids_'.$lesson->id,[]);
        $questions = QuizQuestion::whereIn('id',$ids)->get();
        abort_if($questions->isEmpty(),422,'Exam session expired. Please start again.');
        [$score,$total,$answers] = $this->grade($request,$questions);
        $percentage = $total ? (int) round($score/$total*100) : 0;
        $passed = $percentage >= $lesson->pass_percent;
        QuizAttempt::create(['user_id'=>auth()->id(),'lesson_id'=>$lesson->id,'course_id'=>$lesson->module?->section?->course_id,'type'=>'lesson','score'=>$score,'total'=>$total,'percentage'=>$percentage,'passed'=>$passed,'xp_earned'=>$passed?$lesson->xp_reward:0,'answers'=>$answers]);
        if ($passed) {
            $completion = LessonCompletion::firstOrCreate(['user_id'=>auth()->id(),'lesson_id'=>$lesson->id],['completed_at'=>now()]);
            if ($completion->wasRecentlyCreated) {
                $progress=UserProgress::firstOrCreate(['user_id'=>auth()->id()]); $progress->increment('lessons_completed'); $progress->increment('xp',$lesson->xp_reward);
            }
        }
        return redirect()->route('lessons.show',$lesson)->with($passed?'success':'error',$passed?"Passed with {$percentage}%. Next lesson unlocked.":"Score {$percentage}%. You need {$lesson->pass_percent}% to pass.");
    }

    public function final(Course $course): View
    {
        $this->assertFinalUnlocked($course);
        $lessonIds = LearningAccess::orderedLessons($course)->pluck('id');
        $questions = QuizQuestion::whereIn('lesson_id',$lessonIds)->where('type','lesson')->where('status','published')->inRandomOrder()->limit(30)->get();
        abort_if($questions->count()<5,404,'Not enough questions for the final exam yet.');
        session(['final_exam_question_ids_'.$course->id=>$questions->pluck('id')->all()]);
        return view('exams.final',compact('course','questions'));
    }

    public function submitFinal(Request $request, Course $course): RedirectResponse
    {
        $this->assertFinalUnlocked($course);
        $ids=session('final_exam_question_ids_'.$course->id,[]); $questions=QuizQuestion::whereIn('id',$ids)->get();
        abort_if($questions->isEmpty(),422,'Exam session expired.');
        [$score,$total,$answers]=$this->grade($request,$questions); $percentage=$total?(int)round($score/$total*100):0; $passed=$percentage >= $course->final_exam_pass_percent;
        QuizAttempt::create(['user_id'=>auth()->id(),'course_id'=>$course->id,'type'=>'final','score'=>$score,'total'=>$total,'percentage'=>$percentage,'passed'=>$passed,'answers'=>$answers,'xp_earned'=>$passed?250:0]);
        if($passed){
            $certificate=Certificate::firstOrCreate(['user_id'=>auth()->id(),'course_id'=>$course->id],[ 'certificate_code'=>'KN-'.strtoupper(Str::random(10)), 'final_score'=>$percentage, 'issued_at'=>now() ]);
            $certificate->update(['final_score'=>max($certificate->final_score,$percentage)]);
            \App\Models\CourseEnrollment::where('user_id',auth()->id())->where('course_id',$course->id)->update(['completed_at'=>now()]);
            return redirect()->route('certificates.show',$certificate)->with('success','Congratulations! Your certificate is ready.');
        }
        return back()->with('error',"You scored {$percentage}%. You need {$course->final_exam_pass_percent}% to pass.");
    }

    private function assertFinalUnlocked(Course $course): void
    {
        abort_unless(\App\Models\CourseEnrollment::where('user_id',auth()->id())->where('course_id',$course->id)->exists(),403);
        $progress=LearningAccess::courseProgress(auth()->user(),$course);
        abort_unless($progress['total']>0 && $progress['completed']===$progress['total'],403,'Complete all lessons first.');
    }

    private function grade(Request $request,$questions): array
    {
        $score=0;$total=0;$answers=[];
        foreach($questions as $q){$total += max(1,(int)$q->points);$given=strtoupper((string)$request->input('q'.$q->id));$answers[$q->id]=$given;if($given===strtoupper($q->correct_choice))$score+=max(1,(int)$q->points);}
        return [$score,$total,$answers];
    }
}
