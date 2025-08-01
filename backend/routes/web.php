<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Admin\AdminQuestionController;
use App\Http\Controllers\Admin\AdminQuestionFormController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// routes/web.php
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Quiz Routes
Route::resource('quizzes', AdminQuizController::class);
Route::get('quizzes-form', [App\Http\Controllers\Admin\AdminQuestionFormController::class, 'create'])->name('quizzes-form');
Route::post('/quizzes-form/store', [AdminQuestionFormController::class, 'store'])->name('quizzes-form.store');
Route::post('quizzes-form/preview', [AdminQuestionFormController::class, 'preview'])->name('quizzes-form.preview');
Route::resource('quizzes.questions', AdminQuestionController::class);
Route::resource('questions', AdminQuestionController::class);

//Route::get('/admin_quiz_question/quiz-form', 'Admin\AdminQuizQuestionController@quizForm')->name('admin.quiz-form');
//Route::post('/admin_quiz_question/process-quiz', 'Admin\AdminQuizQuestionController@processQuiz')->name('admin.process-quiz');
//Route::post('/admin_quiz_question/store-quiz', 'Admin\AdminQuizQuestionController@storeQuiz')->name('admin.store-quiz');