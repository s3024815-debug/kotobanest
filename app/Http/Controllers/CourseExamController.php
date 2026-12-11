<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\CourseExamAttempt;
use App\Models\QuizQuestion;
use App\Services\LearningPathService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseExamController extends Controller
{
    public function show(Request $request, Course $course, LearningPathService $path): View|RedirectResponse
    {
        abort_unless($path->isEnrolled($request->user(), $course), 403, 'Enroll in this course first.');

        if (! $path->allLessonsCompleted($request->user(), $course)) {
            return redirect()->route('courses.show', $course)->with('error', 'Complete every lesson before taking the final exam.');
        }

        $questions = QuizQuestion::where('status', 'published')
            ->where('level', $course->level)
            ->inRandomOrder()
            ->limit(20)
            ->get();

        abort_if($questions->count() < 5, 503, 'Final exam questions are not ready for this course yet.');

        $request->session()->put('course_exam_'.$course->id.'_questions', $questions->pluck('id')->all());

        return view('courses.exam', compact('course', 'questions'));
    }

    public function submit(Request $request, Course $course, LearningPathService $path): RedirectResponse
    {
        abort_unless($path->isEnrolled($request->user(), $course), 403);
        abort_unless($path->allLessonsCompleted($request->user(), $course), 403, 'Complete every lesson first.');

        $ids = collect($request->session()->pull('course_exam_'.$course->id.'_questions', []))
            ->map(fn ($id) => (int) $id)->filter()->unique();
        $answers = $request->input('answers', []);

        abort_if($ids->isEmpty(), 422, 'Your exam session expired. Open the final exam again.');

        $questions = QuizQuestion::where('status', 'published')
            ->where('level', $course->level)
            ->whereIn('id', $ids)
            ->get();

        abort_if($questions->count() !== $ids->count(), 422, 'The exam question set changed. Please retake the exam.');

        $score = 0;
        foreach ($questions as $question) {
            if (($answers[$question->id] ?? '') === $question->correct_choice) {
                $score++;
            }
        }

        $total = $questions->count();
        $percentage = (int) round(($score / max(1, $total)) * 100);
        $passed = $percentage >= 70;

        $attempt = CourseExamAttempt::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
            'passed' => $passed,
            'attempted_at' => now(),
        ]);

        if ($passed) {
            CourseEnrollment::where('user_id', $request->user()->id)
                ->where('course_id', $course->id)
                ->update(['completed_at' => now()]);

            Certificate::firstOrCreate(
                ['user_id' => $request->user()->id, 'course_id' => $course->id],
                [
                    'code' => 'KN-'.strtoupper($course->level).'-'.strtoupper(Str::random(10)),
                    'course_exam_attempt_id' => $attempt->id,
                    'score' => $percentage,
                    'issued_at' => now(),
                ]
            );
        }

        return redirect()->route('courses.exam.result', [$course, $attempt]);
    }

    public function result(Request $request, Course $course, CourseExamAttempt $attempt): View
    {
        abort_unless($attempt->user_id === $request->user()->id && $attempt->course_id === $course->id, 403);

        $certificate = Certificate::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->first();

        return view('courses.exam-result', compact('course', 'attempt', 'certificate'));
    }

    public function certificate(Certificate $certificate): View
    {
        $certificate->load(['user', 'course']);
        return view('certificates.show', compact('certificate'));
    }
}
