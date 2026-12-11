<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\LessonAssignmentSubmission;
use App\Services\LearningPathService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonAssignmentController extends Controller
{
    public function store(Request $request, Lesson $lesson, LearningPathService $path): RedirectResponse
    {
        abort_unless($path->canAccess($request->user(), $lesson), 403, 'This lesson is still locked.');

        $assignment = $lesson->assignment;
        abort_unless($assignment, 404);

        $validated = $request->validate([
            'answer' => ['required', 'string', 'min:'.$assignment->minimum_characters, 'max:5000'],
        ]);

        LessonAssignmentSubmission::updateOrCreate(
            ['user_id' => $request->user()->id, 'lesson_id' => $lesson->id],
            ['answer' => $validated['answer'], 'submitted_at' => now()]
        );

        return back()->with('success', 'Assignment saved. You can now complete this lesson.');
    }
}
