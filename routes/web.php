<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AdminLessonController;
use App\Http\Controllers\VocabularyController;
use App\Http\Controllers\AdminVocabularyController;
use App\Http\Controllers\KanjiController;
use App\Http\Controllers\AdminKanjiController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\QuizEngineController;
use App\Http\Controllers\AdminQuizController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PersonalNoteController;
use App\Http\Controllers\LearningDashboardController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AdminCurriculumController;
use App\Http\Controllers\PlacementTestController;
use App\Http\Controllers\DictionaryController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\CommunityProfileController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/premium', fn () => redirect()->route('courses.index'))->name('premium');
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/certificate/verify/{code}', [CertificateController::class,'verify'])->name('certificates.verify');
Route::post('/stripe/webhook', [PaymentController::class,'webhook'])->name('payments.webhook');

Route::get('/placement-test', [PlacementTestController::class, 'index'])->name('placement-test.index');
Route::post('/placement-test', [PlacementTestController::class, 'submit'])->name('placement-test.submit');
Route::get('/placement-test/result', [PlacementTestController::class, 'result'])->name('placement-test.result');
Route::get('/placement-test/skip', [PlacementTestController::class, 'skip'])->name('placement-test.skip');

Route::get('/japan-life', [\App\Http\Controllers\JapanArticleController::class,'index'])->name('japan-life.index');
Route::get('/japan-life/{article}', [\App\Http\Controllers\JapanArticleController::class,'show'])->name('japan-life.show');

Route::get('/dictionary', [DictionaryController::class, 'index'])->name('dictionary.index');
Route::get('/dictionary/search', [DictionaryController::class, 'search'])->name('dictionary.search');
Route::get('/dictionary/word', [DictionaryController::class, 'wordDetail'])->name('dictionary.word');

Route::middleware(['auth','verified'])->group(function () {
    Route::get('/materials/{material}/download', [\App\Http\Controllers\CourseMaterialController::class,'download'])->name('materials.download');
    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/{teacher}', [TeacherController::class, 'show'])->name('teachers.show');
    Route::get('/dashboard', [LearningDashboardController::class, 'index'])->name('dashboard');
    Route::get('/progress', [ProgressController::class,'index'])->name('progress.index');
    Route::get('/lessons', [LessonController::class, 'index'])->name('lessons.index');
    Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');
    Route::get('/vocabulary', [VocabularyController::class, 'index'])->name('vocabulary.index');
    Route::get('/kanji', [KanjiController::class, 'index'])->name('kanji.index');
    Route::get('/kanji/{kanji}', [KanjiController::class, 'show'])->name('kanji.show');
    Route::get('/quiz', [QuizEngineController::class, 'index'])->name('quiz');
    Route::post('/quiz', [QuizEngineController::class, 'submit'])->name('quiz.submit');

    Route::get('/account', [AccountController::class, 'show'])->name('account.show');
    Route::get('/account/edit', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/account', [AccountController::class, 'update'])->name('account.update');
    Route::get('/community/users/{user}', [CommunityProfileController::class,'show'])->name('community.profile');

    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{favorite}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    Route::get('/notes', [PersonalNoteController::class, 'index'])->name('notes.index');
    Route::post('/notes', [PersonalNoteController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{note}', [PersonalNoteController::class, 'destroy'])->name('notes.destroy');

    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/activate', [CourseController::class,'activate'])->name('courses.activate');
    Route::post('/lessons/{lesson}/complete', [CourseController::class, 'complete'])->name('lessons.complete');
    Route::get('/lessons/{lesson}/exam', [ExamController::class,'lesson'])->name('lesson-exam.show');
    Route::post('/lessons/{lesson}/exam', [ExamController::class,'submitLesson'])->name('lesson-exam.submit');
    Route::get('/courses/{course}/final-exam', [ExamController::class,'final'])->name('final-exam.show');
    Route::post('/courses/{course}/final-exam', [ExamController::class,'submitFinal'])->name('final-exam.submit');

    Route::get('/certificates', [CertificateController::class,'index'])->name('certificates.index');
    Route::get('/certificates/{certificate}', [CertificateController::class,'show'])->name('certificates.show');
    Route::get('/certificates/{certificate}/download', [CertificateController::class,'download'])->name('certificates.download');

    Route::get('/checkout/{course}', [PaymentController::class,'checkout'])->name('payments.checkout');
    Route::post('/checkout/{course}', [PaymentController::class,'create'])->name('payments.create');
    Route::get('/checkout/{course}/success', [PaymentController::class,'success'])->name('payments.success');

    Route::get('/teacher/profile/edit', [TeacherController::class,'edit'])->name('teacher.edit');
    Route::patch('/teacher/profile', [TeacherController::class,'update'])->name('teacher.update');
    Route::post('/teachers/{teacher}/request', [TeacherController::class,'request'])->name('teachers.request');
    Route::get('/tutor-requests', [TeacherController::class,'requests'])->name('tutor.requests');
    Route::patch('/tutor-requests/{tutorRequest}', [TeacherController::class,'updateRequest'])->name('tutor.requests.update');

    Route::get('/friends', [FriendshipController::class,'index'])->name('friends.index');
    Route::post('/friends/{user}', [FriendshipController::class,'store'])->name('friends.store');
    Route::patch('/friends/request/{friendship}', [FriendshipController::class,'accept'])->name('friends.accept');
    Route::delete('/friends/{friendship}', [FriendshipController::class,'destroy'])->name('friends.destroy');

    Route::get('/community', [PostController::class,'index'])->name('community.index');
    Route::post('/community/posts', [PostController::class,'store'])->name('community.posts.store');
    Route::delete('/community/posts/{post}', [PostController::class,'destroy'])->name('community.posts.destroy');
    Route::post('/community/posts/{post}/like', [PostController::class,'like'])->name('community.posts.like');
    Route::delete('/community/posts/{post}/like', [PostController::class,'unlike'])->name('community.posts.unlike');
    Route::post('/community/posts/{post}/comments', [PostController::class,'comment'])->name('community.comments.store');

    Route::get('/messages', [MessageController::class,'index'])->name('messages.index');
    Route::get('/messages/{user}', [MessageController::class,'show'])->name('messages.show');
    Route::post('/messages/{user}', [MessageController::class,'store'])->name('messages.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth','verified', EnsureUserIsAdmin::class])->group(function () {
    Route::post('/materials/course/{course}', [\App\Http\Controllers\CourseMaterialController::class,'storeCourse'])->name('materials.course.store');
    Route::post('/materials/lesson/{lesson}', [\App\Http\Controllers\CourseMaterialController::class,'storeLesson'])->name('materials.lesson.store');
    Route::delete('/materials/{material}', [\App\Http\Controllers\CourseMaterialController::class,'destroy'])->name('materials.destroy');
    Route::get('/japan-life', [\App\Http\Controllers\JapanArticleController::class,'adminIndex'])->name('japan-life.index');
    Route::get('/japan-life/create', [\App\Http\Controllers\JapanArticleController::class,'create'])->name('japan-life.create');
    Route::post('/japan-life', [\App\Http\Controllers\JapanArticleController::class,'store'])->name('japan-life.store');
    Route::get('/japan-life/{article}/edit', [\App\Http\Controllers\JapanArticleController::class,'edit'])->name('japan-life.edit');
    Route::put('/japan-life/{article}', [\App\Http\Controllers\JapanArticleController::class,'update'])->name('japan-life.update');
    Route::delete('/japan-life/{article}', [\App\Http\Controllers\JapanArticleController::class,'destroy'])->name('japan-life.destroy');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/lessons', [AdminLessonController::class, 'index'])->name('lessons');
    Route::post('/lessons', [AdminLessonController::class, 'store'])->name('lessons.store');
    Route::delete('/lessons/{lesson}', [AdminLessonController::class, 'destroy'])->name('lessons.destroy');
    Route::get('/vocabulary', [AdminVocabularyController::class, 'index'])->name('vocabulary');
    Route::post('/vocabulary', [AdminVocabularyController::class, 'store'])->name('vocabulary.store');
    Route::get('/vocabulary/{vocabulary}/edit', [AdminVocabularyController::class, 'edit'])->name('vocabulary.edit');
    Route::put('/vocabulary/{vocabulary}', [AdminVocabularyController::class, 'update'])->name('vocabulary.update');
    Route::delete('/vocabulary/{vocabulary}', [AdminVocabularyController::class, 'destroy'])->name('vocabulary.destroy');
    Route::get('/kanji', [AdminKanjiController::class, 'index'])->name('kanji');
    Route::post('/kanji', [AdminKanjiController::class, 'store'])->name('kanji.store');
    Route::delete('/kanji/{kanji}', [AdminKanjiController::class, 'destroy'])->name('kanji.destroy');
    Route::get('/quiz', [AdminQuizController::class, 'index'])->name('quiz');
    Route::post('/quiz', [AdminQuizController::class, 'store'])->name('quiz.store');
    Route::delete('/quiz/{question}', [AdminQuizController::class, 'destroy'])->name('quiz.destroy');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/teachers/{teacher}/approve', [TeacherController::class,'approve'])->name('teachers.approve');
    Route::get('/curriculum', [AdminCurriculumController::class, 'index'])->name('curriculum');
    Route::post('/curriculum/courses', [AdminCurriculumController::class, 'storeCourse'])->name('curriculum.courses.store');
    Route::get('/curriculum/courses/{course}', [AdminCurriculumController::class, 'showCourse'])->name('curriculum.courses.show');
    Route::put('/curriculum/courses/{course}', [AdminCurriculumController::class, 'updateCourse'])->name('curriculum.courses.update');
    Route::delete('/curriculum/courses/{course}', [AdminCurriculumController::class, 'destroyCourse'])->name('curriculum.courses.destroy');
    Route::post('/curriculum/courses/{course}/sections', [AdminCurriculumController::class, 'storeSection'])->name('curriculum.courses.sections.store');
    Route::get('/curriculum/sections/{section}', [AdminCurriculumController::class, 'showSection'])->name('curriculum.sections.show');
    Route::put('/curriculum/sections/{section}', [AdminCurriculumController::class, 'updateSection'])->name('curriculum.sections.update');
    Route::delete('/curriculum/sections/{section}', [AdminCurriculumController::class, 'destroySection'])->name('curriculum.sections.destroy');
    Route::post('/curriculum/sections/{section}/modules', [AdminCurriculumController::class, 'storeModule'])->name('curriculum.sections.modules.store');
    Route::get('/curriculum/modules/{module}', [AdminCurriculumController::class, 'showModule'])->name('curriculum.modules.show');
    Route::put('/curriculum/modules/{module}', [AdminCurriculumController::class, 'updateModule'])->name('curriculum.modules.update');
    Route::delete('/curriculum/modules/{module}', [AdminCurriculumController::class, 'destroyModule'])->name('curriculum.modules.destroy');
    Route::post('/curriculum/modules/{module}/lessons', [AdminCurriculumController::class, 'storeLesson'])->name('curriculum.modules.lessons.store');
    Route::get('/curriculum/lessons/{lesson}/edit', [AdminCurriculumController::class, 'editLesson'])->name('curriculum.lessons.edit');
    Route::put('/curriculum/lessons/{lesson}', [AdminCurriculumController::class, 'updateLesson'])->name('curriculum.lessons.update');
    Route::delete('/curriculum/lessons/{lesson}', [AdminCurriculumController::class, 'destroyLesson'])->name('curriculum.lessons.destroy');
    Route::post('/curriculum/move', [AdminCurriculumController::class, 'move'])->name('curriculum.move');
});

require __DIR__.'/auth.php';
