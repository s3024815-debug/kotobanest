<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\User;
use Illuminate\Support\Collection;

class LearningPathService
{
    public function enrolledCourse(User $user, ?string $slug = null): ?Course
    {
        $query = CourseEnrollment::query()
            ->where('user_id', $user->id)
            ->with('course');

        if ($slug) {
            $query->whereHas('course', fn ($q) => $q->where('slug', $slug));
        } else {
            $query->orderByRaw('CASE WHEN completed_at IS NULL THEN 0 ELSE 1 END')
                ->orderByDesc('enrolled_at')
                ->orderByDesc('id');
        }

        $enrollment = $query->first();

        return $enrollment?->course;
    }

    public function orderedLessons(Course $course): Collection
    {
        $course->loadMissing([
            'sections' => fn ($q) => $q->orderBy('position'),
            'sections.modules' => fn ($q) => $q->orderBy('position'),
            'sections.modules.lessons' => fn ($q) => $q->where('status', 'published')->orderBy('position'),
        ]);

        return $course->sections
            ->flatMap(fn ($section) => $section->modules)
            ->flatMap(fn ($module) => $module->lessons)
            ->values();
    }

    public function completedIds(User $user, Course $course): Collection
    {
        $lessonIds = $this->orderedLessons($course)->pluck('id');

        return LessonCompletion::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->pluck('lesson_id');
    }

    public function accessibleIds(User $user, Course $course): Collection
    {
        $lessons = $this->orderedLessons($course);
        $completed = $this->completedIds($user, $course);

        $accessible = $completed->values();
        $next = $lessons->first(fn (Lesson $lesson) => ! $completed->contains($lesson->id));

        if ($next) {
            $accessible->push($next->id);
        }

        return $accessible->unique()->values();
    }

    public function isEnrolled(User $user, Course $course): bool
    {
        return CourseEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->exists();
    }

    public function canAccess(User $user, Lesson $lesson): bool
    {
        $lesson->loadMissing('module.section.course');
        $course = $lesson->module?->section?->course;

        if (! $course || ! $this->isEnrolled($user, $course)) {
            return false;
        }

        return $this->accessibleIds($user, $course)->contains($lesson->id);
    }

    public function allLessonsCompleted(User $user, Course $course): bool
    {
        $lessons = $this->orderedLessons($course);
        if ($lessons->isEmpty()) {
            return false;
        }

        return $this->completedIds($user, $course)->count() >= $lessons->count();
    }
}
