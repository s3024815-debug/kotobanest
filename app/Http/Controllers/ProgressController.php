<?php
namespace App\Http\Controllers;

use App\Models\CourseEnrollment;
use App\Models\LessonCompletion;
use App\Models\QuizAttempt;
use App\Models\Vocabulary;
use App\Models\Kanji;
use App\Services\LearningAccess;

class ProgressController extends Controller
{
    public function index()
    {
        $user=auth()->user();
        $enrollments=CourseEnrollment::with('course')->where('user_id',$user->id)->get();
        $reports=[];

        foreach($enrollments as $enrollment){
            $course=$enrollment->course;
            if(!$course) continue;

            $p=LearningAccess::courseProgress($user,$course);
            $lessonIds=$p['lessons']->pluck('id');
            $completedIds=LessonCompletion::where('user_id',$user->id)->whereIn('lesson_id',$lessonIds)->pluck('lesson_id');
            $categories=[];
            foreach(['Vocabulary','Kanji','Grammar','Reading','Listening'] as $category){
                $categoryLessons=$p['lessons']->filter(fn($lesson)=>strcasecmp((string)$lesson->category,$category)===0);
                $total=$categoryLessons->count();
                $done=$categoryLessons->whereIn('id',$completedIds)->count();
                $categories[$category]=[
                    'total'=>$total,
                    'completed'=>$done,
                    'percent'=>$total ? (int)round($done/$total*100) : 0,
                ];
            }

            $reports[]=[
                'course'=>$course,
                'total'=>$p['total'],
                'completed'=>$p['completed'],
                'percent'=>$p['percent'],
                'average_exam'=>$p['average_exam'],
                'vocabulary'=>Vocabulary::where(function($q)use($course){
                    $q->where('course_id',$course->id)->orWhere(fn($x)=>$x->whereNull('course_id')->where('level',$course->level));
                })->count(),
                'kanji'=>Kanji::where(function($q)use($course){
                    $q->where('course_id',$course->id)->orWhere(fn($x)=>$x->whereNull('course_id')->where('level',$course->level));
                })->count(),
                'exam_attempts'=>QuizAttempt::where('user_id',$user->id)->whereIn('lesson_id',$lessonIds)->where('type','lesson')->count(),
                'categories'=>$categories,
                'completed_at'=>$enrollment->completed_at,
            ];
        }

        $recentAttempts=QuizAttempt::with('lesson','course')->where('user_id',$user->id)->latest()->limit(30)->get();
        return view('progress.index',compact('reports','recentAttempts'));
    }
}
