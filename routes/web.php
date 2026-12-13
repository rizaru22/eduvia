<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\ParticipantAuthController;
use App\Http\Controllers\Auth\TeacherAuthController;
use App\Http\Controllers\Auth\TeacherInvitationController;
use App\Http\Controllers\Marketing\HomeController;
use App\Http\Controllers\Participant\AssignmentSubmissionController;
use App\Http\Controllers\Participant\CourseCatalogController;
use App\Http\Controllers\Participant\DashboardController as ParticipantDashboardController;
use App\Http\Controllers\Participant\EnrollmentController as ParticipantEnrollmentController;
use App\Http\Controllers\Participant\QuizController as ParticipantQuizController;
use App\Http\Controllers\Teacher\AssignmentController as TeacherAssignmentController;
use App\Http\Controllers\Teacher\CourseController as TeacherCourseController;
use App\Http\Controllers\Teacher\CourseOutlineController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\EnrollmentController as TeacherEnrollmentController;
use App\Http\Controllers\Teacher\MaterialController as TeacherMaterialController;
use App\Http\Controllers\Teacher\SessionController as TeacherSessionController;
use App\Http\Controllers\Teacher\QuizController as TeacherQuizController;
use App\Http\Controllers\Teacher\QuizResultsController as TeacherQuizResultsController;
use App\Http\Controllers\Teacher\SubmissionController as TeacherSubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::view('/privacy-policy', 'legal.privacy-policy')->name('privacy-policy');
Route::view('/terms', 'legal.terms')->name('terms');

Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    Route::get('/register', [ParticipantAuthController::class, 'registerForm'])->name('participant.register');
    Route::post('/register', [ParticipantAuthController::class, 'register'])->middleware('throttle:participant-register')->name('participant.register.store');
    Route::get('/login', [ParticipantAuthController::class, 'loginForm'])->name('participant.login');
    Route::post('/login', [ParticipantAuthController::class, 'login'])->middleware('throttle:participant-login')->name('participant.login.store');

    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/login', [TeacherAuthController::class, 'create'])->name('login');
        Route::post('/login', [TeacherAuthController::class, 'store'])->middleware('throttle:teacher-login')->name('login.store');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    });
});

Route::get('/password/reset/{token}', [TeacherInvitationController::class, 'edit'])->name('password.reset');
Route::post('/password/reset', [TeacherInvitationController::class, 'update'])->name('password.update');

Route::middleware(['auth', 'participant'])->prefix('participant')->name('participant.')->group(function () {
    Route::post('/logout', [ParticipantAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', ParticipantDashboardController::class)->name('dashboard');
    Route::get('/courses', [CourseCatalogController::class, 'index'])->name('courses.index');
    Route::post('/sessions/{session}/enroll', [ParticipantEnrollmentController::class, 'store'])->middleware('throttle:participant-enroll-code')->name('sessions.enroll');
    Route::get('/enrollments', [ParticipantEnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/{enrollment}', [ParticipantEnrollmentController::class, 'show'])->name('enrollments.show');
    Route::get('/enrollments/{enrollment}/certificate', [ParticipantEnrollmentController::class, 'certificate'])->name('enrollments.certificate');
    Route::post('/enrollments/{enrollment}/materials/{material}/toggle', [ParticipantEnrollmentController::class, 'toggleMaterial'])->name('materials.toggle');
    Route::get('/enrollments/{enrollment}/quizzes/{quiz}', [ParticipantQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/enrollments/{enrollment}/quizzes/{quiz}/attempts', [ParticipantQuizController::class, 'start'])->name('quizzes.start');
    Route::get('/quiz-attempts/{attempt}', [ParticipantQuizController::class, 'attempt'])->name('quizzes.attempts.show');
    Route::post('/quiz-attempts/{attempt}', [ParticipantQuizController::class, 'submit'])->name('quizzes.attempts.submit');
    Route::post('/enrollments/{enrollment}/assignments/{assignment}', [AssignmentSubmissionController::class, 'store'])->name('assignments.submit');
});

Route::middleware(['auth', 'teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::post('/logout', [TeacherAuthController::class, 'destroy'])->name('logout');
    Route::get('/', TeacherDashboardController::class)->name('dashboard');
    Route::resource('courses', TeacherCourseController::class)->except('show');
    Route::get('/courses/{course}/outline', [CourseOutlineController::class, 'show'])->name('courses.outline');
    Route::post('/courses/{course}/outline/reorder', [CourseOutlineController::class, 'reorder'])->name('courses.outline.reorder');
    Route::resource('sessions', TeacherSessionController::class)->except('show');
    Route::post('/sessions/{session}/verification-code', [TeacherSessionController::class, 'regenerateVerificationCode'])->name('sessions.verification-code');
    Route::resource('materials', TeacherMaterialController::class)->except('show');
    Route::resource('quizzes', TeacherQuizController::class)->except('show');
    Route::get('/quizzes/{quiz}', [TeacherQuizController::class, 'show'])->name('quizzes.show');
    Route::post('/quizzes/{quiz}/questions', [TeacherQuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::put('/quizzes/{quiz}/questions/{question}', [TeacherQuizController::class, 'updateQuestion'])->name('quizzes.questions.update');
    Route::delete('/quizzes/{quiz}/questions/{question}', [TeacherQuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');
    Route::get('/quiz-results', [TeacherQuizResultsController::class, 'index'])->name('quiz-results.index');
    Route::get('/quiz-results/{attempt}', [TeacherQuizResultsController::class, 'show'])->name('quiz-results.show');
    Route::resource('assignments', TeacherAssignmentController::class)->except('show');
    Route::get('/submissions', [TeacherSubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions/{submission}/review', [TeacherSubmissionController::class, 'review'])->name('submissions.review');
    Route::post('/enrollments/{enrollment}/result', [TeacherEnrollmentController::class, 'setResult'])->name('enrollments.result');
    Route::get('/enrollments', [TeacherEnrollmentController::class, 'index'])->name('enrollments.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/users/{user}/invitation', [UserController::class, 'sendInvitation'])->name('users.invitation');
    Route::resource('users', UserController::class)->except('show');
    Route::resource('courses', CourseController::class)->except('show');
    Route::resource('sessions', SessionController::class)->except('show');
    Route::post('/sessions/{session}/verification-code', [SessionController::class, 'regenerateVerificationCode'])->name('sessions.verification-code');
    Route::resource('materials', MaterialController::class)->except('show');
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
});



