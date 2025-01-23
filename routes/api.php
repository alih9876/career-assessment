<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EndUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });




Route::post('signup', [EndUserController::class, 'userSignupApi'])->name('signup');

Route::post('test_twilio', [EndUserController::class, 'testTwilio'])->name('test_twilio');

Route::post('login', [EndUserController::class, 'userLoginApi'])->name('login');

Route::get('get_cities', [EndUserController::class, 'getCities'])->name('getCities');

Route::post('import_personality_test_data', [EndUserController::class, 'importPersonality'])->name('importPersonality');

Route::group([
    'middleware' => 'auth:sanctum'
  ], function () {
    Route::get('get_test_list', [EndUserController::class, 'getTestLists'])->name('getTestLists');
    Route::get('get_completed_test_list', [EndUserController::class, 'getCompletedTestLists'])->name('getCompletedTestLists');
    Route::get('get_resume_test_list', [EndUserController::class, 'getResumeTestLists'])->name('getResumeTestLists');
    Route::post('start_test', [EndUserController::class, 'startTest'])->name('startTest');
    Route::post('store_timer_current_time', [EndUserController::class, 'storeTimerTime'])->name('storeTimerTime');
    Route::post('mark_test_as_complete', [EndUserController::class, 'markAsComplete'])->name('markAsComplete');
    Route::post('mark_test_as_unfinished', [EndUserController::class, 'markAsUnFinished'])->name('markAsUnFinished');
    Route::post('submit_question', [EndUserController::class, 'submitQuestion'])->name('submitQuestion');
    Route::post('resume_test', [EndUserController::class, 'resumeTest'])->name('resumeTest');
    Route::post('get_test_questions_list', [EndUserController::class, 'getTestQuestionLists'])->name('getTestQuestionLists');
    Route::get('get_user_test_attempts', [EndUserController::class, 'getUserTestAttempts'])->name('getUserTestAttempts');
    Route::post('get_user_test_submissions', [EndUserController::class, 'getUserTestSubmissions'])->name('getUserTestSubmissions');
    Route::post('get_resume_test_questions_list', [EndUserController::class, 'getResumeTestQuestionLists'])->name('getResumeTestQuestionLists');
    Route::post('end_test_time', [EndUserController::class, 'endTestTime'])->name('endTestTime');




    Route::post('get_user_test_submissions', [EndUserController::class, 'getUserTestSubmissions'])->name('getUserTestSubmissions');
    
  });


