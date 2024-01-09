<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // return view('welcome');
    return view('auth.login');
});



    Route::post('/loginn',[AdminDashboardController::class,'login'])->name('loginn');
    Route::post('/logout',[AdminDashboardController::class,'logout'])->name('logout');
  

    session(['layout' => 'vertical']);
    Route::get('/admin/dashboard', [AdminDashboardController::class,'index'])->name('admin.dashboard');
    Route::delete('/admin/delete/user',[AdminDashboardController::class,'destroyuser'])->name('admin.user.delete');
    Route::get('/admin/new/user', [AdminDashboardController::class,'showAddUser'])->name('admin.user.add.show');
 
    Route::get('/admin/show/user/{id}',[AdminDashboardController::class,'showuser'])->name('admin.user.show');
    Route::get('/admin/show/users',[AdminDashboardController::class,'showAllUsers'])->name('admin.user.show.all');
    Route::get('/admin/user/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListUser'])->name('admin.ajax.list.user');
    Route::get('/admin/edit/user/{id}', [AdminDashboardController::class,'showEditUser'])->name('admin.user.edit.show');
    Route::post('/admin/store/user', [AdminDashboardController::class,'createUser'])->name('admin.user.add');
    Route::post('/admin/updatee/user/{id}', [AdminDashboardController::class,'updateUser'])->name('admin.user.update');    


// Route::post('/loginn', 'AdminDashboardController@login')->name('loginn');
