<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\QuizAttempt;
use App\Models\UserProgress;
use App\Services\LearningAccess;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LearningDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user=$request->user();
        $enrollments=CourseEnrollment::with('course')->where('user_id',$user->id)->get();
        $courseProgress=$enrollments->map(function($enrollment)use($user){$course=$enrollment->course;$p=LearningAccess::courseProgress($user,$course);return ['course'=>$course,'lessons'=>$p['lessons'],'enrolled'=>true,'total'=>$p['total'],'completed'=>$p['completed'],'percent'=>$p['percent'],'average_exam'=>$p['average_exam']];});
        $activeCourseModel=LearningAccess::activeCourse($user);
        $activeCourse=$activeCourseModel?$courseProgress->first(fn($c)=>$c['course']->id===$activeCourseModel->id):null;
        $completedLessonIds=\App\Models\LessonCompletion::where('user_id',$user->id)->pluck('lesson_id');
        $nextLesson=$activeCourse?$activeCourse['lessons']->first(fn($l)=>!$completedLessonIds->contains($l->id)):null;
        $progress=UserProgress::firstOrCreate(['user_id'=>$user->id]);
        $quizzesTaken=QuizAttempt::where('user_id',$user->id)->count();
        $averageExam=(int)round(QuizAttempt::where('user_id',$user->id)->where('type','lesson')->avg('percentage')??0);
        $certificates=Certificate::with('course')->where('user_id',$user->id)->latest('issued_at')->get();
        $recommendedLevel=$user->placement_test_result?:$user->current_jlpt;$recommendedCourse=Course::where('level',$recommendedLevel)->where('is_published',true)->first();
        return view('student.dashboard',compact('user','progress','quizzesTaken','activeCourse','nextLesson','courseProgress','recommendedCourse','averageExam','certificates'));
    }
}
