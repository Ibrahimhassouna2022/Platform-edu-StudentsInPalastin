<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\SubscriptionController;
//  Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Route::resource('courses', CourseController::class);

// Route::resource('unites', UnitController::class);

// Route::resource('lessons', LessonController::class);

// Route::resource('quizzes', QuizController::class);

// في routes/api.php

// Routes للأسئلة
// Route::resource('questions', QuestionController::class);

// Routes إضافية
// Route::get('/quizzes/{quiz}/questions', [QuestionController::class, 'getQuizQuestions']);
// Route::post('/questions/{question}/copy', [QuestionController::class, 'copyQuestion']);

// // في routes/api.php

// Routes للإجابات
Route::resource('answers', AnswerController::class);

// // Routes إضافية
// Route::get('/questions/{question}/answers', [AnswerController::class, 'getQuestionAnswers']);
// Route::put('/answers/{answer}/correct', [AnswerController::class, 'setAsCorrect']);
// Route::get('/questions/{question}/correct-answers', [AnswerController::class, 'getCorrectAnswers']);

