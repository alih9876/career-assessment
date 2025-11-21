<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\EndUserController;
use App\Http\Controllers\ScheduleJobController;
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


Route::get('test_report_send', [EndUserController::class, 'testReportSend'])->name('test_report_send');
Route::get('/check_and_send_test_report',[ScheduleJobController::class,'check_and_send_test_report'])->name('check_and_send_test_report');

    Route::post('/loginn',[AdminDashboardController::class,'login'])->name('loginn');
    Route::post('/logout',[AdminDashboardController::class,'logout'])->name('logout');
  

    session(['layout' => 'vertical']);
    Route::get('/admin/dashboard', [AdminDashboardController::class,'index'])->name('admin.dashboard');


    Route::get('/admin/show/admin_users',[AdminDashboardController::class,'showAllAdminUsers'])->name('admin.user.show.all_admins');
    Route::get('/admin/admin_user/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListAdminUser'])->name('admin.ajax.list.admin_user');
    Route::get('/admin/new/admin_user', [AdminDashboardController::class,'showAddAdminUser'])->name('admin.admin_user.add.show');
    Route::post('/admin/store/admin_user', [AdminDashboardController::class,'createAdminUser'])->name('admin.admin_user.add');
    Route::delete('/admin/delete/admin_user',[AdminDashboardController::class,'destroyadminuser'])->name('admin.admin_user.delete');
    Route::get('/admin/edit/admin_user/{id}', [AdminDashboardController::class,'showEditAdminUser'])->name('admin.admin_user.edit.show');
    Route::post('/admin/updatee/admin_user/{id}', [AdminDashboardController::class,'updateAdminUser'])->name('admin.admin_user.update');   



    Route::delete('/admin/delete/user',[AdminDashboardController::class,'destroyuser'])->name('admin.user.delete');
    Route::get('/admin/new/user', [AdminDashboardController::class,'showAddUser'])->name('admin.user.add.show');
 
    Route::get('/admin/show/user/{id}',[AdminDashboardController::class,'showuser'])->name('admin.user.show');
    Route::get('/admin/show/users',[AdminDashboardController::class,'showAllUsers'])->name('admin.user.show.all');
    Route::get('/admin/user/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListUser'])->name('admin.ajax.list.user');
    Route::get('/admin/edit/user/{id}', [AdminDashboardController::class,'showEditUser'])->name('admin.user.edit.show');
    Route::get('/admin/user/assign_credit/{id}', [AdminDashboardController::class,'assignCredit'])->name('admin.user.assign.credit');
    Route::post('/admin/store/user/credit', [AdminDashboardController::class,'storeCredit'])->name('admin.user.store.credit');
    Route::post('/admin/store/user', [AdminDashboardController::class,'createUser'])->name('admin.user.add');
    Route::post('/admin/updatee/user/{id}', [AdminDashboardController::class,'updateUser'])->name('admin.user.update');   
    
    

    Route::get('/admin/show/settings',[AdminDashboardController::class,'showAllSettings'])->name('admin.setting.show.all');
    Route::get('/admin/settings/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListSettings'])->name('admin.ajax.list.settings');
    Route::get('/admin/show/setting/{id}',[AdminDashboardController::class,'showsetting'])->name('admin.setting.show');
    Route::get('/admin/edit/setting/{id}', [AdminDashboardController::class,'showEditSetting'])->name('admin.setting.edit.show');
    Route::delete('/admin/delete/setting',[AdminDashboardController::class,'destroysetting'])->name('admin.setting.delete');
    Route::delete('/admin/delete/quiz_credit',[AdminDashboardController::class,'destroyQuizCredit'])->name('admin.quiz_credit.delete');
   
    Route::post('/admin/updatee/setting/{id}', [AdminDashboardController::class,'updateSetting'])->name('admin.setting.update');  
    
    
    Route::get('/admin/quiz/view_user_test_answer/{id}/{id2}/{id3}', [AdminDashboardController::class,'viewUserTestAnswer'])->name('admin.quiz.view.user.test_answer');
    Route::get('/admin/quiz/show_all_user_submissions/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListUserSubmissions'])->name('admin.quiz.showAllUserSubmissions');
    Route::get('/admin/quiz/view_user_submission/{id}', [AdminDashboardController::class,'viewUserSubmissions'])->name('admin.quiz.view.user.submission');
    Route::get('/admin/quiz/Ajaxlistusers/{id?}', [AdminDashboardController::class,'ajaxQuizListUser'])->name('admin.quiz.ajax.list.user');
    Route::get('/admin/show/quizes/submissions',[AdminDashboardController::class,'showAllQuizesSubmissions'])->name('admin.quiz.show.all.submissions');
    Route::get('/admin/show/quizes',[AdminDashboardController::class,'showAllQuizes'])->name('admin.quiz.show.all');
    Route::get('/admin/show/quizes/credits',[AdminDashboardController::class,'showAllQuizCredits'])->name('admin.quiz.show.all_credits');
    Route::get('/admin/quiz_credits/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListQuizCredits'])->name('admin.ajax.list.quiz_credits');
    Route::get('/admin/show/showAllQuestions/{id?}',[AdminDashboardController::class,'showAllQuizQuestions'])->name('admin.quiz.show_all_questions');
    Route::get('/admin/quiz_questions/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListQuizQuestions'])->name('admin.ajax.list.quiz_questions');
    Route::get('/admin/quizes/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListQuizes'])->name('admin.ajax.list.quiz');
    Route::get('/admin/edit/quiz/{id}', [AdminDashboardController::class,'showEditQuiz'])->name('admin.quiz.edit.show');
    Route::post('/admin/updatee/quiz/{id}', [AdminDashboardController::class,'updateQuiz'])->name('admin.quiz.update'); 
    Route::get('/admin/show/quiz_question/{id}',[AdminDashboardController::class,'showQuizQuestion'])->name('admin.quiz_question.show'); 


    Route::get('/admin/test_report_whatsapp_link',[AdminDashboardController::class,'testReportWhatsApp'])->name('admin.test_report_whatsapp_link');
    Route::get('/admin/test_report_whatsapp_link2',[AdminDashboardController::class,'testReportWhatsApp2'])->name('admin.test_report_whatsapp_link2');

    Route::get('/admin/show/payments',[AdminDashboardController::class,'showAllPayments'])->name('admin.payment.show.all');
    Route::get('/admin/payments/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListPayments'])->name('admin.ajax.list.payment');
    Route::get('/admin/show/payment/{id}',[AdminDashboardController::class,'showPayment'])->name('admin.payment.show');
    Route::get('/admin/user/view_credit/{id}', [AdminDashboardController::class,'viewUserCredit'])->name('admin.user.view.credit');
    Route::get('/admin/user/generate_report/{id}', [AdminDashboardController::class,'generateUserReport'])->name('admin.user.generate.report');
    Route::get('/admin/user/send_report/{id}', [AdminDashboardController::class,'sendUserReport'])->name('admin.user.send.report');



    Route::get('/admin/user_credits/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListUserCredits'])->name('admin.ajax.list.user_credits');

    

    Route::get('/admin/user/view_all_credits/{id}', [AdminDashboardController::class,'viewUserAllCredit'])->name('admin.user.view.all_credits');
    Route::get('/admin/user_all_credits/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListUserAllCredits'])->name('admin.ajax.list.user_all_credits');
    Route::get('/admin/show/content/tests',[AdminDashboardController::class,'showAllContentTests'])->name('admin.quiz.show.all.content.tests');
    Route::get('/admin/content/TestLists/{id?}', [AdminDashboardController::class,'ajaxContentTestList'])->name('admin.content.test.list');
    Route::get('/admin/test/view_all_contents/{id}', [AdminDashboardController::class,'viewAllTestContents'])->name('admin.test.view.all_contents');
    Route::get('/admin/test_all_contents/Ajaxlist/{id?}', [AdminDashboardController::class,'ajaxListTestAllContents'])->name('admin.ajax.test_all_contents');
    Route::get('/admin/edit/quiz/content/{id}', [AdminDashboardController::class,'showEditQuizContent'])->name('admin.quiz.edit.content');
    Route::post('/admin/updatee/quiz_content/{id}', [AdminDashboardController::class,'updateQuizContent'])->name('admin.quiz.content.update'); 
// Route::post('/loginn', 'AdminDashboardController@login')->name('loginn');


Route::get('generate-report/{credit_id}', [AdminDashboardController::class,'generateCreditReport'])->name('generate-report');
Route::post('check-password', [AdminDashboardController::class,'checkPassword'])->name('check-password');
