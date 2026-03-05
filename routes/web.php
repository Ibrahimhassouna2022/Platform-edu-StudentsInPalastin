<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisteredStudentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\SubscriptionController;
 
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

#################
# home page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

########################


// --- Authenticated Routes ---

// The auth middleware prevents unauthenticated users from accessing the dashboard or my-quizzes 
// by redirecting them to the login page.
Route::middleware(['auth', 'device.check'])->group(function () {

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
   
    // Quiz Routes 
    Route::get('/my-quizzes', [App\Http\Controllers\ProfileController::class, 'myQuizzes'])->name('profile.myQuizzes');

    // Profile Routes 
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   
    // Quiz Execution
    Route::get('/quiz/{id}/take', [App\Http\Controllers\QuizAttemptController::class, 'show'])->name('student.quiz.take');
    Route::post('/quiz/{id}/submit', [App\Http\Controllers\QuizAttemptController::class, 'submit'])->name('student.quiz.submit');
    Route::get('/quiz/attempt/{id}/results', [App\Http\Controllers\QuizAttemptController::class, 'results'])->name('student.quiz.results');

 
});

// --- Courses  ---
// Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
// Route::get('/courses/{id}', [CourseController::class, 'show'])->name('course.show'); // Keep {id} to match common usage
Route::resource('courses',CourseController::class);

//------& Lessons ----------
Route::get('/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');


// Subscription
// this route 
Route::post('/courses/{course}/subscribe', [SubscriptionController::class, 'store'])
    ->name('subscriptions.create')
    ->middleware('auth');

// --- Quiz & Question Management (Unprotected) ---

    // Quiz Management
    Route::get('/quiz/{quiz}/edit', [QuizController::class, 'edit'])->name('teacher.quizzes.edit');
    Route::put('/quiz/{id}', [QuizController::class, 'update'])->name('quiz.update');

    // Question Management
    Route::get('/quiz/{quiz}/questions/create', [QuestionController::class, 'create'])->name('questions.create');
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store'); 
    Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    Route::put('/questions/{id}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('questions.destroy');
  
    Route::post('/teacher/students/{student}/reset-device',
    [TeacherDashboardController::class, 'resetDevice']
        )->name('students.resetDevice');
// --- Teacher Dashboard Prefix ---
// --- Teacher Dashboard Prefix ---
Route::prefix('teacher')->name('teacher.')->group(function () {
    // prefix teacher for all routes in this group. 
    // Dashboard
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');
    
    // Student Management
    Route::get('/student/{id}', [TeacherDashboardController::class, 'showStudent'])->name('student.show');
    Route::get('/student/{id}/report', [TeacherDashboardController::class, 'studentReport'])->name('student.report');
    Route::get('/export-students', [TeacherDashboardController::class, 'exportStudents'])->name('export.students');


    // Actions
    Route::post('/unlock-course', [TeacherDashboardController::class, 'unlockCourse'])->name('unlock.course');
    Route::post('/renew-subscription', [TeacherDashboardController::class, 'renewSubscription'])->name('renew.subscription');
    Route::delete('/subscription/{id}', [TeacherDashboardController::class, 'removeSubscription'])->name('subscription.remove');
    
    // Course Overview
    Route::get('/courses', [TeacherDashboardController::class, 'coursesOverview'])->name('courses');
    
    // Quiz Creation & Listing
    Route::get('/quiz/create', [TeacherDashboardController::class, 'createQuiz'])->name('quiz.create');
    Route::post('/quiz/store', [QuizController::class, 'store'])->name('quiz.store');
    Route::get('/quizzes/manage', [QuizController::class, 'index'])->name('quizzes.index');
    Route::delete('/quizzes/{id}', [QuizController::class, 'destroy'])->name('quizzes.destroy');

    // المكتبة والرفع
    Route::get('/videos', [TeacherDashboardController::class, 'videosIndex'])->name('videos');
    Route::get('/videos/upload', [TeacherDashboardController::class, 'uploadVideoForm'])->name('upload.video.form');
    Route::post('/videos/create', [TeacherDashboardController::class, 'createBunnyVideo'])->name('videos.create');
    Route::post('/videos/store-info', [TeacherDashboardController::class, 'storeVideoInfo'])->name('videos.store_info');
    Route::post('/videos/{id}/sync-status', [TeacherDashboardController::class, 'syncVideoStatus'])->name('videos.sync_status');
    Route::delete('/videos/{id}', [TeacherDashboardController::class, 'destroyVideo'])->name('videos.destroy');

});


#-----------------More Scurity--------

// --- Guest Routes ---
//if user is logged in and try to access login or register, redirect to welcome page
Route::middleware('custom.guest')->group(function () {
// The guest middleware prevents authenticated users from accessing the login or register pages.
    Route::get('/register', [RegisteredStudentController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredStudentController::class, 'store'])->name('register-save');;
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);

    // Forgot Password
    Route::get('forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [App\Http\Controllers\Auth\PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // Reset Password
    Route::get('reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])
        ->name('password.store');
}); 
    