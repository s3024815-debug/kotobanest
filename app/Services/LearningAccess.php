<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Collection;

class LearningAccess
{
    public static function activeCourse(User $user): ?Course
    {
        if ($user->active_course_id) {
            $course = Course::whereKey($user->active_course_id)->where('is_published', true)->first();
            if ($course && CourseEnrollment::where('user_id',$user->id)->where('course_id',$course->id)->exists()) return $course;
        }

        $enrollment = CourseEnrollment::where('user_id',$user->id)->latest('enrolled_at')->first();
        if ($enrollment) {
            $user->forceFill(['active_course_id'=>$enrollment->course_id])->save();
            return Course::find($enrollment->course_id);
        }

        return null;
    }

    public static function orderedLessons(Course $course): Collection
    {
        $course->loadMissing(['sections.modules.lessons' => fn($q)=>$q->where('status','published')->orderBy('position')]);
        return $course->sections->sortBy('position')->flatMap(function($section){
            return $section->modules->sortBy('position')->flatMap(fn($module)=>$module->lessons->sortBy('position'));
        })->values();
    }

    public static function isLessonAccessible(User $user, Lesson $lesson): bool
    {
        $lesson->loadMissing('module.section.course');
        $course = $lesson->module?->section?->course;
        if (! $course || ! $course->is_published || $lesson->status !== 'published') return false;
        if (! CourseEnrollment::where('user_id',$user->id)->where('course_id',$course->id)->exists()) return false;

        $lessons = self::orderedLessons($course);
        $index = $lessons->search(fn($l)=>$l->id === $lesson->id);
        if ($index === false) return false;
        if ($index === 0) return true;

        $previous = $lessons[$index - 1];
        return LessonCompletion::where('user_id',$user->id)->where('lesson_id',$previous->id)->exists();
    }

    public static function bestLessonAttempt(User $user, Lesson $lesson): ?QuizAttempt
    {
        return QuizAttempt::where('user_id',$user->id)->where('lesson_id',$lesson->id)->where('type','lesson')->orderByDesc('percentage')->first();
    }

    public static function courseProgress(User $user, Course $course): array
    {
        $lessons = self::orderedLessons($course);
        $ids = $lessons->pluck('id');
        $completed = LessonCompletion::where('user_id',$user->id)->whereIn('lesson_id',$ids)->pluck('lesson_id');
        $attempts = QuizAttempt::where('user_id',$user->id)->whereIn('lesson_id',$ids)->where('type','lesson')->get();
        $avg = $attempts->count() ? (int) round($attempts->avg('percentage')) : 0;
        $total = $ids->count();
        $done = $completed->count();
        return [
            'lessons'=>$lessons,'total'=>$total,'completed'=>$done,
            'percent'=>$total ? (int) round($done/$total*100) : 0,
            'average_exam'=>$avg,'attempts'=>$attempts,
        ];
    }
}
