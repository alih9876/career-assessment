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

Route::post('login', [EndUserController::class, 'userLoginApi'])->name('login');


Route::group([
    'middleware' => 'auth:sanctum'
  ], function () {
    Route::get('get_test_list', [EndUserController::class, 'getTestLists'])->name('getTestLists');
    Route::post('start_test', [EndUserController::class, 'startTest'])->name('startTest');
    Route::post('submit_question', [EndUserController::class, 'submitQuestion'])->name('submitQuestion');
    Route::post('get_test_questions_list', [EndUserController::class, 'getTestQuestionLists'])->name('getTestQuestionLists');
  });


