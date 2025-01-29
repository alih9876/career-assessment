<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EndUser;
use App\Models\SiteConfig;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Response;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Models\Quiz;
use App\Models\City;
use App\Models\TestSubmission;
use App\Models\TestAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizCredit;
use App\Models\TestCredit;
use Illuminate\Support\Facades\Crypt;
use App\Models\TestResultData;
use App\Models\Payment;
use Carbon\Carbon;
use Dompdf\Options;
// use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\App;
use Datatables;
use DB;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;

class AdminDashboardController extends Controller
{
    //
    function login(Request $request)
    {

        $attr = $request->validate([
            'email' => 'required|string|email|',
            'password' => 'required|string'
          ]);
          
    $validator = Validator::make($request->all(), [
        'email' => 'required|string|email|',
        'password' => 'required|string',
    ]);

    if($validator->fails()){
        // return response(['status'=>0,'error' => $validator->errors()],422);
        return response([
            'error' => $validator->errors()
        ], 500);

    }

   
    $uCHeck = User::where('email' ,$request->email)->first();
   
    if($uCHeck == null){
        return response(['message'=> __('The email address you entered is not registered.')],302);
    }
  
  
            if (!Auth::attempt($attr)) {
                // return redirect('/');
                    return response([
                        'message' => ['These credentials do not match our records.']
                    ], 302);
          }
          else{
           $user = Auth::id();
           $user = User::find($user);

            // Get the authenticated user
            $user = Auth::user();
            // Store user object and role in session
       
            session([
                'user' => $user,
                'user_type' => $user->type,
                'user_role' => $user->role,
                'user_city_id' => $user->city_id,
            ]);

         
           if($user->type == 'super_admin'){
            return redirect('/admin/dashboard');
           }
           else if($user->type == 'admin'){
            return redirect('/admin/dashboard');
           }
           else{
            return redirect('/');
           }
        
      }
    }



    public function index(){
        $site_config_settings = SiteConfig::all();

        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
         
            if($userRole == 1) { // Super Admin
                $users = EndUser::orderBy('id','desc')->limit(10)->get(); 
                $usersList = EndUser::orderBy('id','desc')->get(); 
            }
            else{
                $userCityID = session('user_city_id');
                $users = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->limit(10)->get(); 
                $usersList = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->limit(10)->get(); 
            }
        }
        $userIDs = array();
        if(!$usersList->isEmpty()){
            foreach ($usersList as $key => $value) {
                $userIDs[] = $value->id;
            }
            $userIDs = array_unique($userIDs);
        }
    
      

        // $payments = Payment::orderBy('id','desc')->limit(10)->get();  
        // $credits = QuizCredit::orderBy('id','desc')->limit(10)->get();  
        // $settings = SiteConfig::orderBy('id','desc')->limit(10)->get();  
        // $bookings = Booking::orderBy('id','desc')->limit(10)->get();
    
        $payments = Payment::whereIn('user_id',$userIDs)->orderBy('id','desc')->limit(10)->get();  
        $credits = QuizCredit::whereIn('user_id',$userIDs)->orderBy('id','desc')->limit(10)->get();  
        $settings = SiteConfig::orderBy('id','desc')->limit(10)->get(); 
        $currentMonth = Carbon::now()->month;
        if(session()->has('user')) {
          
      
            $us = session('user');
            $userRole = session('user_role');
            if($userRole == 1) { // Super Admin
                $totalSuperAdmins = User::where('role',1)->count();
                $totalAdmins = User::where('role',2)->count();
                $totalActiveStudents = EndUser::where('is_paid',1)->count();
                $totalPendingStudents = EndUser::where('is_paid',0)->count();
                $totalAmount = Payment::where('month', $currentMonth)->sum('total_amount');
            }
            else{       // Admin
                $userIDsList = array();

                $totalSuperAdmins = 0;
                $totalAdmins = User::where('role',1)->count();

                $userCityID = session('user_city_id');
                $usersList = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->get(); 
                if(!$usersList->isEmpty()){
                    foreach ($usersList as $key => $value) {
                        $userIDsList[] = $value->id;
                    }
                    $userIDsList = array_unique($userIDsList);
                }

                $totalActiveStudents = EndUser::whereIn('id',$userIDsList)->where('is_paid',1)->count();
                $totalPendingStudents = EndUser::whereIn('id',$userIDsList)->where('is_paid',0)->count();
                $totalAmount = Payment::whereIn('id',$userIDsList)->where('month', $currentMonth)->sum('total_amount');
            }
        }
  
        return view('admin.dashboard',compact('site_config_settings','currentMonth','totalAmount','totalPendingStudents','totalActiveStudents','users','totalSuperAdmins','totalAdmins','settings','payments','credits'));
    }



    public function destroyuser(Request $request)
    {
        $userCredits = QuizCredit::where('user_id',$request->id)->get();   
        $userAttempts = TestAttempt::where('user_id',$request->id)->get();   
        $userSubmissions = TestSubmission::where('user_id',$request->id)->get();   
        if(!$userSubmissions->isEmpty()){
            foreach ($userSubmissions as $key => $submission) {
             $submission->delete();
            }
        }
        if(!$userAttempts->isEmpty()){
            foreach ($userAttempts as $key => $attempt) {
             $attempt->delete();
            }
        }
        if(!$userCredits->isEmpty()){
            foreach ($userCredits as $key => $credit) {
                $testCredits = TestCredit::where('credit_id',$credit->id)->get();   
                if(!$testCredits->isEmpty()){
                    foreach ($testCredits as $key => $tst_credit) {
                     $tst_credit->delete();
                    }
                }
             $credit->delete();
            }
        }
    
        $user = EndUser::find($request->id);    
        if($user){
             if($user->delete()){
                
                return response()->json([
                    'success' => true,
                    'message' => 'User Deeted Successfully!'
                ]);
             } 
            
            return response()->json([
                'success' => false,
                'message' => 'something went wrong'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'user not found'
        ]);
    }



    public function destroysetting(Request $request)
    {
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission this operation.');
            }
        }

        $site = SiteConfig::find($request->id);    
        if($site){
             if($site->delete()){
                
                return response()->json([
                    'success' => true,
                    'message' => 'Setting Deleted Successfully!'
                ]);
             } 
            
            return response()->json([
                'success' => false,
                'message' => 'something went wrong'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'user not found'
        ]);
    }



    
    public function destroyQuizCredit(Request $request)
    {
        $creditAttempts = TestAttempt::where('credit_id',$request->id)->get();   
        $creditSubmissions = TestSubmission::where('credit_id',$request->id)->get();   
        $creditTests = TestCredit::where('credit_id',$request->id)->get();   
        if(!$creditSubmissions->isEmpty()){
            foreach ($creditSubmissions as $key => $submission) {
             $submission->delete();
            }
        }
        if(!$creditAttempts->isEmpty()){
            foreach ($creditAttempts as $key => $attempt) {
             $attempt->delete();
            }
        }
        if(!$creditTests->isEmpty()){
            foreach ($creditTests as $key => $credit) {
             $credit->delete();
            }
        }
        $credit = QuizCredit::find($request->id);    
        if($credit){
             if($credit->delete()){
                
                return response()->json([
                    'success' => true,
                    'message' => 'Credit Deleted Successfully!'
                ]);
             } 
            
            return response()->json([
                'success' => false,
                'message' => 'something went wrong'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Credit not found'
        ]);
    }







    public function showuser($id)
    {
        $user = EndUser::find($id);
        $site_config_settings = SiteConfig::all();
        return view('admin.users.show',compact('user','site_config_settings'));
    }



    public function showPayment($id)
    {
        $payment = Payment::find($id);
        $site_config_settings = SiteConfig::all();
        return view('admin.payment.show',compact('payment','site_config_settings'));
    }




    public function showsetting($id)
    {
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
            }
        }

        $setting = SiteConfig::find($id);
        $site_config_settings = SiteConfig::all();
        return view('admin.settings.show',compact('setting','site_config_settings'));
    }



    public function showQuizQuestion($id)
    {
        $quiz_q = QuizQuestion::find($id);
        $site_config_settings = SiteConfig::all();
        return view('admin.quiz_question.show',compact('quiz_q','site_config_settings'));
    }



    


function showAllUsers($number = 25){
    $slug = 1;
    $baseUrl = URL::to('/');
    $users = EndUser::all();
    $users = EndUser::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.users.showAll',compact('users','slug','baseUrl','site_config_settings'));
}



function showAllSettings($number = 10){
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
        // Check role for access control
        if($userRole != 1) { // Super Admin
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
        }
    }

    $slug = 1;
    $baseUrl = URL::to('/');
    $settings = SiteConfig::all();
    $settings = SiteConfig::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.settings.showAll',compact('settings','slug','baseUrl','site_config_settings'));
}



function showAllQuizes($number = 10){
    $slug = 1;
    $baseUrl = URL::to('/');
    $quizes = Quiz::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.quiz.showAll',compact('quizes','slug','baseUrl','site_config_settings'));
}


function showAllPayments($number = 10){
    $slug = 1;
    $baseUrl = URL::to('/');
    $payments = Payment::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.payment.showAll',compact('payments','slug','baseUrl','site_config_settings'));
}




function showAllQuizCredits($number = 10){
    $slug = 1;
    $baseUrl = URL::to('/');
    $quiz_credits = QuizCredit::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.quiz_credit.showAll',compact('quiz_credits','slug','baseUrl','site_config_settings'));
}



function showAllQuizQuestions($quiz_id = null){
    $slug = 1;
    $baseUrl = URL::to('/');
    $quiz_questions = QuizQuestion::where('quiz_id',$quiz_id)->paginate(10);
    $site_config_settings = SiteConfig::all();
    return view('admin.quiz_question.showAll',compact('quiz_questions','quiz_id','slug','baseUrl','site_config_settings'));
}




function viewUserCredit($credit_id = null){
    $slug = 1;
    $baseUrl = URL::to('/');
    $isReportGenerated = 0;
    $isReportGeneratedCheck = 0;
    $checkCreditTestAttempts = TestAttempt::where('credit_id',$credit_id)->get();
    if(!$checkCreditTestAttempts->isEmpty()){
          $checkCount = TestCredit::where('credit_id',$credit_id)->get();
          $checkCountUpdated = $checkCount->count();
        foreach ($checkCreditTestAttempts as $key => $test_credit_attempt) {
            if($test_credit_attempt->is_complete){
                if(!$test_credit_attempt->is_unfinished){
                    $isReportGenerated += 1;
                }    
            }
        }
        if($checkCountUpdated == $isReportGenerated){
            $isReportGeneratedCheck = 1;
        }
    }
    else{
        $isReportGenerated = 0;
    }
    //   dd($isReportGeneratedCheck);
    // $user_credits = Payment::where('user_id',$user_id)->paginate(10);
    $site_config_settings = SiteConfig::all();
    return view('admin.users.showAllCredits',compact('credit_id','isReportGenerated','isReportGeneratedCheck','slug','baseUrl','site_config_settings'));
}



function viewUserAllCredit($user_id = null){
    $slug = 1;
    $baseUrl = URL::to('/');
    $user_credits = Payment::where('user_id',$user_id)->paginate(10);
    $site_config_settings = SiteConfig::all();
    // return view('admin.users.showAllCredits',compact('user_credits','user_id','slug','baseUrl','site_config_settings'));
    return view('admin.users.showAllUserCredits',compact('user_credits','user_id','slug','baseUrl','site_config_settings'));
}



function viewAllTestContents($test_id = null){
    $slug = 1;
    $baseUrl = URL::to('/');
    $test_contents = TestResultData::where('test_id',$test_id)->paginate(10);
    $site_config_settings = SiteConfig::all();
    // return view('admin.users.showAllCredits',compact('user_credits','user_id','slug','baseUrl','site_config_settings'));
    return view('admin.users.showAllTestContents',compact('test_contents','test_id','slug','baseUrl','site_config_settings'));
}






public function ajaxListUser($id = null){

    if(session()->has('user')) {
        $usr = session('user');
        $userRole = session('user_role');
     
        if($userRole == 1) { // Super Admin
            $user = EndUser::orderBy('id','desc');
        }
        else{
            $userCityID = session('user_city_id');
            $user = EndUser::where('city_id',$userCityID)->orderBy('id','desc');
        }
    }
    
   

    return Datatables::of($user)
    ->addColumn('name', function(EndUser $user){
        return '<div style="color:white">
        <a href="'.route('admin.user.show',$user->id).'">'.$user->name.'</a>
        <div>
        ';
    })
    ->addColumn('user_id', function(EndUser $user){
        return '<div style="color:black">
        '.$user->user_name.'
        <div>
        ';
    })
    ->addColumn('phone', function(EndUser $user){
        return '<div style="color:black">
        '.$user->phone.'
        <div>
        ';
    })
    ->addColumn('city', function(EndUser $user){
        return '<div style="color:black">
        '.$user->city?->name.'
        <div>
        ';
    })
    ->addColumn('gender', function(EndUser $user){
        return '<div style="color:black">
        '.$user->gender.'
        <div>
        ';
    })

    ->addColumn('status', function(EndUser $user){
        if($user->is_paid)
        {
        return '<span class="badge badge-success">Active</span>';
        }
        else{
        return '<span class="badge badge-danger">InActive</span>';  
        }
    })

    // <a href="'.route('admin.user.view.credit',$user->id).'" class="badge badge-primary">View Credits</a>
    ->addColumn('action', function(EndUser $user){  
        return '<div style="color:white"> 
        <a href="'.route('admin.user.show',$user->id).'" class="badge badge-primary">View</a>
        <a href="'.route('admin.user.edit.show',$user->id).'" class="badge badge-primary">Edit</a>
        <a data-id='.$user->id.' href="#" class="badge badge-danger delete-user">Delete</a>
        <a href="'.route('admin.user.assign.credit',$user->id).'" class="badge badge-primary">Assign Credit</a>
        <a href="'.route('admin.user.view.all_credits',$user->id).'" class="badge badge-primary">View Credits</a>
         
            <div>';

        // if($user->is_paid){       
        //         return '<div style="color:white"> 
        //                     <a href="'.route('admin.user.show',$user->id).'" class="badge badge-primary">View</a>
        //                     <a href="'.route('admin.user.edit.show',$user->id).'" class="badge badge-primary">Edit</a>
        //                     <a data-id='.$user->id.' href="#" class="badge badge-danger delete-user">Delete</a>
                             
        //                 <div>';
        // }
        // else{
        //     return '<div style="color:white"> 
        //     <a href="'.route('admin.user.show',$user->id).'" class="badge badge-primary">View</a>
        //     <a href="'.route('admin.user.edit.show',$user->id).'" class="badge badge-primary">Edit</a>
        //     <a data-id='.$user->id.' href="#" class="badge badge-danger delete-user">Delete</a>
        //     <a href="'.route('admin.user.assign.credit',$user->id).'" class="badge badge-primary">Assign Credit</a>
             
        //         <div>';
        // }
    
    })

  


    ->rawColumns(['action','name','user_id','phone','city','gender','status'])

    
    ->make(true);

}



public function ajaxListSettings($id = null){
        $setting = SiteConfig::orderBy('id','desc');
        return Datatables::of($setting)
        ->addColumn('name', function(SiteConfig $setting){
            return '<div style="color:white">
            <a href="'.route('admin.setting.show',$setting->id).'">'.$setting->name.'</a>
            <div>
            ';
        })
        ->addColumn('type', function(SiteConfig $setting){
            return '<div style="color:black">
            '.$setting->type.'
            <div>
            ';
        })
        ->addColumn('description', function(SiteConfig $setting){
            return '<div style="color:black">
            '.$setting->description.'
            <div>
            ';
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    
        ->addColumn('action', function(SiteConfig $setting){  
                if($setting->name == 'test_guidelines_ur' || $setting->name == 'test_guidelines_en' || $setting->name == 'payment_instructions_ur'
                || $setting->name == 'payment_instructions_en' || $setting->name == 'test_guidelines_audio' || $setting->name == 'test_guidelines_video'){       
                    return '<div style="color:white"> 
                                <a href="'.route('admin.setting.show',$setting->id).'" class="badge badge-primary">View</a>
                                <a href="'.route('admin.setting.edit.show',$setting->id).'" class="badge badge-primary">Edit</a>
                            <div>';
                }
                else{
                    return '<div style="color:white"> 
                    <a href="'.route('admin.setting.show',$setting->id).'" class="badge badge-primary">View</a>
                    <a href="'.route('admin.setting.edit.show',$setting->id).'" class="badge badge-primary">Edit</a>
                
                <div>';  
                }
        
        })
    
      
        ->rawColumns(['action','name','type','description'])
    
        
        ->make(true);
    }
    


    public function ajaxListQuizes($id = null){
        $quiz = Quiz::orderBy('id','desc');
        return Datatables::of($quiz)
        ->addColumn('title', function(Quiz $quiz){
            return '<div style="color:white">
            <a href="'.route('admin.quiz.show_all_questions',$quiz->id).'">'.$quiz->title.'</a>
            <div>
            ';
        })
        ->addColumn('type', function(Quiz $quiz){
            return '<div style="color:black">
            '.$quiz->type.'
            <div>
            ';
        })
        ->addColumn('accepted_percentage', function(Quiz $quiz){
            return '<div style="color:black">
            '.$quiz->accepted_percentage.'
            <div>
            ';
        })
        ->addColumn('allowed_time', function(Quiz $quiz){
            return '<div style="color:black">
            '.$quiz->allowed_time.' min
            <div>
            ';
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    
        ->addColumn('action', function(Quiz $quiz){  
            if(session()->has('user')) {
                $user = session('user');
                $userRole = session('user_role');
                // Check role for access control
                if($userRole == 1) {
                    return '<div style="color:white"> 
                    <a href="'.route('admin.quiz.show_all_questions',$quiz->id).'" class="badge badge-primary">View Questions</a>
                    <a href="'.route('admin.quiz.edit.show',$quiz->id).'" class="badge badge-primary">Edit</a>
                
                    <div>';  
                }
                else{
                    return '<div style="color:white"> 
                        <a href="'.route('admin.quiz.show_all_questions',$quiz->id).'" class="badge badge-primary">View Questions</a>  
                    <div>';  
                }
            }
        })
    
        ->rawColumns(['action','title','type','accepted_percentage','allowed_time'])
    
        
        ->make(true);
    }




    public function ajaxListPayments($id = null){

        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
         
            if($userRole == 1) { // Super Admin
                $usersList = EndUser::orderBy('id','desc')->get(); 
            }
            else{
                $userCityID = session('user_city_id');
                $usersList = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->limit(10)->get(); 
            }
        }
        $userIDs = array();
        if(!$usersList->isEmpty()){
            foreach ($usersList as $key => $value) {
                $userIDs[] = $value->id;
            }
            $userIDs = array_unique($userIDs);
        }

        // $payment = Payment::orderBy('id','desc');
        $payment = Payment::whereIn('user_id',$userIDs)->orderBy('id','desc');

        return Datatables::of($payment)
        ->addColumn('user', function(Payment $payment){
            return '<div style="color:white">
            <a href="'.route('admin.user.show',$payment->user_id).'">'.$payment->user->name.'</a>
            <div>
            ';
        })
        ->addColumn('amount', function(Payment $payment){
            return '<div style="color:black">
            '.$payment->total_amount.'
            <div>
            ';
        })
        ->addColumn('month', function(Payment $payment){
            // return '<div style="color:black">
            // '.$payment->month.'
            // <div>
            // ';
            return '<div style="color:black">'.\Carbon\Carbon::parse($payment->created_at)->format('F').'<div>'; // January
        })
        ->addColumn('created_at', function(Payment $payment){
            // return '<div style="color:black">
            // '.$payment->created_at.'
            // <div>
            // ';
            return '<div style="color:black">'.\Carbon\Carbon::parse($payment->created_at)->format('d-m-Y').'<div>'; // 29-01-2025
        })
        ->addColumn('created_by', function(Payment $payment){
            return '<div style="color:black">
            '.$payment->creator->name.'
            <div>
            ';
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
        // <a href="'.route('admin.quiz.edit.show',$payment->id).'" class="badge badge-primary">Edit</a>
        ->addColumn('action', function(Payment $payment){  
            return '<div style="color:white"> 
            <a href="'.route('admin.payment.show',$payment->id).'" class="badge badge-primary">View Detail</a>
        <div>';  
        })
    
        ->rawColumns(['action','user','amount','month','created_at','created_by'])
    
        
        ->make(true);
    }





    
    public function ajaxListQuizCredits($id = null){
        
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
         
            if($userRole == 1) { // Super Admin
                $usersList = EndUser::orderBy('id','desc')->get(); 
            }
            else{
                $userCityID = session('user_city_id');
                $usersList = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->limit(10)->get(); 
            }
        }
        $userIDs = array();
        if(!$usersList->isEmpty()){
            foreach ($usersList as $key => $value) {
                $userIDs[] = $value->id;
            }
            $userIDs = array_unique($userIDs);
        }


        // $quiz = QuizCredit::orderBy('id','desc');
        $quiz = QuizCredit::whereIn('user_id',$userIDs)->orderBy('id','desc');


        return Datatables::of($quiz)
        ->addColumn('user', function(QuizCredit $quiz){
            return '<div style="color:black">
            '.$quiz->user->name.'
            <div>
            ';
        })
     
        ->addColumn('used', function(QuizCredit $quiz){
            if($quiz->used){
            return '<div style="color:black">
            Yes
            <div>
            ';
            }
            else{
                return '<div style="color:black">
            No
            <div>
            ';  
            }
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    
        ->addColumn('free', function(QuizCredit $quiz){
            if($quiz->free){
            return '<div style="color:black">
            Yes
            <div>
            ';
            }
            else{
                return '<div style="color:black">
                No
                <div>
                ';  
            }
        })
        ->addColumn('complete', function(QuizCredit $quiz){
            if($quiz->completed){
            return '<div style="color:black">
            Yes
            <div>
            ';
            }
            else{
                return '<div style="color:black">
                No
                <div>
                ';  
            }
        })
        ->addColumn('total_tests', function(QuizCredit $quiz){
            $CheckCountTest = TestCredit::where('credit_id',$quiz->id)->get();
            $CheckCountTestInfo = $CheckCountTest->count();
            return '<div style="color:black">
            '.$CheckCountTestInfo.'
            <div>
            ';
        })

        ->addColumn('created_by', function(QuizCredit $quiz){
            return '<div style="color:black">
            '.$quiz->creator->name.'
            <div>
            ';
        })
        ->addColumn('action', function(QuizCredit $quiz){  
            return '<div style="color:white"> 
            <a data-id='.$quiz->id.' href="#" class="badge badge-danger delete-credit">Delete</a>
        
        <div>';  
        })

        ->rawColumns(['created_by','used','free','user','complete','total_tests','action'])
    
        
        ->make(true);
    }




    
    public function ajaxListQuizQuestions($quiz_id = null){
        // $quiz = Quiz::orderBy('id','desc');
        $quiz = QuizQuestion::where('quiz_id',$quiz_id)->orderBy('id','desc');
        return Datatables::of($quiz)
        ->addColumn('question', function(QuizQuestion $quiz){
            return '<div style="color:black">
                '.$quiz->question.'
            <div>
            ';
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    
        ->addColumn('action', function(QuizQuestion $quiz){  
            return '<div style="color:white"> 
            <a href="'.route('admin.quiz_question.show',$quiz->id).'" class="badge badge-primary">View</a>
         
        <div>';  
        })
    
        ->rawColumns(['action','question'])
    
        
        ->make(true);
    }




    public function ajaxListUserCredits($credit_id = null){
        $userCredit = QuizCredit::where('id',$credit_id)->first();
        $user_id = $userCredit->user_id;
        // $quiz = QuizCredit::where('user_id',$user_id)->orderBy('id','desc');
        $quiz = TestCredit::where('credit_id',$credit_id)->orderBy('id','desc');
        return Datatables::of($quiz)
        ->addColumn('quiz', function(TestCredit $quiz){
            return '<div style="color:black">
            '.$quiz->test->title.'
            <div>
            ';
        })
        ->addColumn('quizPercent', function(TestCredit $quiz){
            return '<div style="color:black">
            '.$quiz->test->accepted_percentage.'%
            <div>
            ';
        })
        ->addColumn('isCompleted', function(TestCredit $quiz) use ($user_id){
            $testID = $quiz->test_id;
            $creditID = $quiz->credit_id;
            $TestStatus = TestAttempt::where('user_id',$user_id)->where('test_id',$testID)->where('credit_id',$creditID)->first();
            if($TestStatus){
                $is_complete = $TestStatus->is_complete;
                if($TestStatus->total_questions == $TestStatus->questions_submitted){
                    if($is_complete){
                        $testStatus = "Completed"; 
                    }
                    else{
                        $testStatus = "Not Completed";
                    }
                }
                else{
                    if($is_complete){
                        $testStatus = "Completed"; 
                    }
                    else{
                        $testStatus = "Pending";
                    }
                }
            }
            else{
                $testStatus = "Pending";
            }
            return '<div style="color:black">
            '.$testStatus.'
            <div>
            ';
        })
        ->addColumn('isFinished', function(TestCredit $quiz) use ($user_id){
            $testID = $quiz->test_id;
            $creditID = $quiz->credit_id;
            $TestStatus = TestAttempt::where('user_id',$user_id)->where('test_id',$testID)->where('credit_id',$creditID)->first();
            if($TestStatus){
                $is_unfinished = $TestStatus->is_unfinished;
                if($TestStatus->total_questions == $TestStatus->questions_submitted){
                    if($is_unfinished){
                        $testStatus = "UnFinished"; 
                    }
                    else{
                        $testStatus = "Finished";
                    }
                }
                else{
                    if($is_unfinished){
                        $testStatus = "UnFinished"; 
                    }
                    else{
                        $testStatus = "Pending";
                    }
                }     
            }
            else{
                $testStatus = "Pending";
            }
            return '<div style="color:black">
            '.$testStatus.'
            <div>
            ';
        })
        ->addColumn('Percentage', function(TestCredit $quiz) use ($user_id){
            $testID = $quiz->test_id;
            $creditID = $quiz->credit_id;
            $TestStatus = TestAttempt::where('user_id',$user_id)->where('test_id',$testID)->where('credit_id',$creditID)->first();
            if($TestStatus){
                $percentage = $TestStatus->submission_percentage;
                if($percentage){
                    $testPercentage =  $percentage.'%'; 
                }
                else{
                    $testPercentage = "";
                }
            }
            else{
                $testPercentage = "";
            }
            return '<div style="color:black">
            '.$testPercentage.'
            <div>
            ';
        })

        ->addColumn('action', function(TestCredit $quiz) use($user_id){  
            return '<div style="color:white"> 
            <a href="'.route('admin.quiz.view.user.test_answer',[
                'id' => $quiz->test_id,
                'id2' => $quiz->credit_id,
                'id3' => $user_id
            ]).'" class="badge badge-primary">View Answers</a>
             
                <div>';
    
        
        })
    

    
        ->rawColumns(['quiz','isCompleted','action','isFinished','Percentage','quizPercent'])
    
        
        ->make(true);
    }



    
    public function ajaxListUserAllCredits($user_id = null){
        // $quiz = Quiz::orderBy('id','desc');
        $quiz = QuizCredit::where('user_id',$user_id)->orderBy('id','desc');
        return Datatables::of($quiz)
        ->addColumn('credit', function(QuizCredit $quiz){
            return '<div style="color:black">
            '.$quiz->id.'
            <div>
            ';
        })
    
        ->addColumn('used', function(QuizCredit $quiz){
            if($quiz->used){
            return '<div style="color:black">
            Yes
            <div>
            ';
            }
            else{
                return '<div style="color:black">
            No
            <div>
            ';  
            }
        })
     

        ->addColumn('free', function(QuizCredit $quiz){
            if($quiz->free){
            return '<div style="color:black">
            Yes
            <div>
            ';
            }
            else{
                return '<div style="color:black">
                No
                <div>
                ';  
            }
        })

        ->addColumn('total_test', function(QuizCredit $quiz){
            $CheckCountTest = TestCredit::where('credit_id',$quiz->id)->get();
            $CheckCountTestInfo = $CheckCountTest->count();
            return '<div style="color:black">
            '.$CheckCountTestInfo.'
            <div>
            ';
        })

        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    

        ->addColumn('created_by', function(QuizCredit $quiz){
            return '<div style="color:black">
            '.$quiz->creator->name.'
            <div>
            ';
        })

    
        ->addColumn('action', function(QuizCredit $quiz){  
            return '<div style="color:white"> 
            <a href="'.route('admin.user.view.credit',$quiz->id).'" class="badge badge-primary">View Credit Tests</a>
         
        <div>';  
        })

        ->rawColumns(['created_by','used','free','total_test','credit','action'])
    
        
        ->make(true);
    }





        
    public function ajaxListTestAllContents($test_id = null){
        // $quiz = Quiz::orderBy('id','desc');
        $quiz = TestResultData::where('test_id',$test_id)->orderBy('id','asc');
        // dd($test_id);
        return Datatables::of($quiz)
        ->addColumn('content_name', function(TestResultData $quiz){
            return '<div style="color:black">
            '.$quiz->content_name.'
            <div>
            ';
        })
        ->addColumn('content_data', function(TestResultData $quiz){
            return '<div style="color:black">
            '.$quiz->content_data.'
            <div>
            ';
        })

    
    
        ->addColumn('action', function(TestResultData $quiz){  
            if(session()->has('user')) {
                $user = session('user');
                $userRole = session('user_role');
                // Check role for access control
                if($userRole == 1) {
                    return '<div style="color:white"> 
                    <a href="'.route('admin.quiz.edit.content',$quiz->id).'" class="badge badge-primary">Edit</a>
                    <div>';  
                }
            }

          
        })

        ->rawColumns(['content_name','content_data','action'])
    
        
        ->make(true);
    }






public function showEditUser($id){
   
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
     
        if($userRole == 1) { // Super Admin
            $cities = City::all();
        }
        else{
            $userCityID = session('user_city_id');
            $cities = City::where('id',$userCityID)->get();
        }
    }

  
    $user = EndUser::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.users.edit',compact('user','cities','site_config_settings'));
}




public function assignCredit($user_id){
    $user = EndUser::find($user_id);
$site_config_settings = SiteConfig::all();
$quizes = Quiz::all();
    return view('admin.users.assign_credit',compact('user','quizes','user_id','site_config_settings'));
}






public function showEditSetting($id){
   
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
        // Check role for access control
        if($userRole != 1) { // Super Admin
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
        }
    }

    $setting = SiteConfig::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.settings.edit',compact('setting','site_config_settings'));
}



public function showEditQuiz($id){
   
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
        }
    }

    $quiz = Quiz::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.quiz.edit',compact('quiz','site_config_settings'));
}



public function showEditQuizContent($id){
   
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
        }
    }

    $testContent = TestResultData::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.quiz.edit_content',compact('testContent','site_config_settings'));
}




public function showAddUser(){
  
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
        }
    }

    $cities = City::all();
    $site_config_settings = SiteConfig::all();
    return view('admin.users.add',compact('site_config_settings','cities'));
    // return view('admin.category.add');
}


public function storeCredit(Request $request){  
    $lang = App::getLocale();
    $free_credit = (int)$request->free_credit;
    $end_user_id = (int)$request->end_user_id;
 
  
    if($free_credit == null || !$free_credit){
        $messages = [
            'value_file.required' => __('The Receipt file field is required',[],$lang),
            'value_file.mimes' => __('The Receipt file field should be either png,jpeg or jpg',[],$lang),
            'value_file.max' => __('The Receipt file field should be less than 6mb',[],$lang),
            'amount.required' => __('The amount field is required',[],$lang),
            'amount.numeric' => __('The amount field should be numeric',[],$lang),
        ];
        $validator = Validator::make($request->all(), [
            'value_file' => 'required|mimes:png,jpeg,jpg|max:6048',
            'amount' => 'required|numeric',
        ],$messages);
    
        if($validator->fails()){
            return redirect('/admin/user/assign_credit/'.$end_user_id)->with('message', $validator->errors());
            // return response(['status'=>0,'error' => $validator->errors()],500);
        }
    
    }
   
    $selected_quiz = $request->selected_quiz;
    if($selected_quiz == null || empty($selected_quiz)){
        return redirect('/admin/user/assign_credit/'.$end_user_id)->with('message', 'Please Select Quiz For Credit!');
    }
    else{
        $quizes = Quiz::orderBy('id','DESC')->get();
        $quizzes_count = $quizes->count();
        $selected_quiz_count = count($selected_quiz);
        if($selected_quiz_count != $quizzes_count){
            return redirect('/admin/user/assign_credit/'.$end_user_id)->with('message', 'Please Select All Quizzes For Credit!');
        }
    }
    $total_amount = $request->amount;
    if( $total_amount){
        $updated_amount = (int)$total_amount;
    }
    else{
        $updated_amount = null;
    }
    $created_by = Auth::id();
 
    
    $credit = QuizCredit::create([
        'user_id'  => $end_user_id,
        // 'used' => 0,
        'free'  => $free_credit,
        'created_at'=>Carbon::now(),
        'created_by'=>$created_by,
    ]);
    foreach ($selected_quiz as $key => $quiz_id) {
        $test_credit = TestCredit::create([
            'test_id'  => (int)$quiz_id,
            'credit_id'  => $credit->id,
            'used' => 0,
            'free'  => $free_credit,
            'created_at'=>Carbon::now(),
        ]);
    }
    if($free_credit == null || !$free_credit){
        $json_quizes = json_encode($selected_quiz);
        if($request->hasFile('value_file')){
            $media_file =  storeMedia($request,'value_file');
            // Delete previous image from folder
            // $filepath = $setting->value;
            // deleteMedia($filepath); // Calling delete function
            $value_path  = $media_file;
       
        }
        else{
            return redirect('/admin/user/assign_credit/'.$end_user_id)->with('message', 'The receipt file field is required!');  
        }
    
        $payment = Payment::create([
            'user_id'  => $end_user_id,
            'quizes' => $json_quizes,
            'receipt_file' => $value_path,
            'total_amount' => $updated_amount,
            'created_by'=>$created_by,
            'created_at'=>Carbon::now(),
            'month'  => Carbon::now()->month, // Extracting month number
        ]);
    }
    $check_user = EndUser::where('id',$end_user_id)->first();
    $mobile_phone = $check_user->phone;

    if( $check_user){
        $user_name = $check_user->name;
    }
    else{
        $user_name = 'User';
    }
    if($lang == 'en'){
        // $free_instruction =settings('free_credits_message_en');
        // $paid_instruction =settings('paid_credits_message_en');
        if($free_credit == null || !$free_credit){
            $paid_instruction = "";
            $paid_variables = [
                '1' => $user_name,
                '2' => env('TWILIO_WEBSITE'),
            ];
            $response_paid = send_whatsapp_message($mobile_phone,$paid_instruction, "HXeb170e06a7f361859ddb025fb44c2cb5", $paid_variables);
            $test_guide = "";
            $guide_variables = [
                '1' => $user_name,
            ];
            
            $response_guide = send_whatsapp_message($mobile_phone,$test_guide, "HX7b7057f9b64f30b4da4a6cc5b077ab79", $guide_variables);
        }
        else{
            $free_instruction = "";
            $free_variables = [
                '1' => $user_name,
                '2' => env('TWILIO_WEBSITE'),
            ];
  
            $response_free = send_whatsapp_message($mobile_phone,$free_instruction, "HXfb642c79d99b90b8240771565b6635f8", $free_variables);
            $test_guide = "";
            $guide_variables = [
                '1' => $user_name,
            ];
            
            $response_guide = send_whatsapp_message($mobile_phone,$test_guide, "HX7b7057f9b64f30b4da4a6cc5b077ab79", $guide_variables);
        }
    }
    else{
        if($free_credit == null || !$free_credit){
            $paid_instruction = "";
            $paid_variables = [
                '1' => $user_name,
                '2' => env('TWILIO_WEBSITE'),
            ];
            $response_paid = send_whatsapp_message($mobile_phone,$paid_instruction, "HX6f351ee05487fa3bd5e2e3145ba45f65", $paid_variables);
            $test_guide = "";
            $guide_variables = [
                '1' => $user_name,
            ];
            
            $response_guide = send_whatsapp_message($mobile_phone,$test_guide, "HX5c7017a060c6fe1fe6da01f28a21d15b", $guide_variables);
        }
        else{
            $free_instruction = "";
            $free_variables = [
                '1' => $user_name,
                '2' => env('TWILIO_WEBSITE'),
            ];
            $response_free = send_whatsapp_message($mobile_phone,$free_instruction, "HXb909f62031e3d62cef9168b10f8b7b85", $free_variables);
            $test_guide = "";
            $guide_variables = [
                '1' => $user_name,
            ];
            
            $response_guide = send_whatsapp_message($mobile_phone,$test_guide, "HX5c7017a060c6fe1fe6da01f28a21d15b", $guide_variables);
        }
   
    }
  
  
    
    $check_user->is_paid = 1;
    $check_user->update();
  
    return redirect('/admin/show/users');   
  
}

public function createUser(Request $request){
        
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
        }
    }


    // $permissions = array();
    // $permissions = $request->permission;
    $lang = App::getLocale();
  
  
    $messages = [
        'name.required' => __('The name field is required',[],$lang),
        'father_name.required' => __('The father name field is required',[],$lang),
        'age.required' => __('The age field is required',[],$lang),
        'gender.required' => __('The gender field is required',[],$lang),
        // 'grade.required' => __('The grade field is required',[],$lang),
        'phone.required' => __('The phone number field is required',[],$lang),
        'phone.regex' => __('The phone number must start with + sign',[],$lang),
        // 'digits_between' => __('The phone number must be between 10 and 11 digits.',[],$lang),
        // 'digits' => __("the phone number must be 12 digits",[],$lang),
        'city_id.required' => __('The city id field is required',[],$lang),
        'city_id.required' => __('The city id field must be numeric',[],$lang),
    ];
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'father_name' => 'required|string|max:255',
        'age' => 'required|numeric',
        'gender' => 'required|string|max:255',
        // 'grade' => 'required|string|max:255',
        'phone' => 'required|string|regex:/^\+[1-9][0-9]*$/',
        'city_id' => 'required|numeric',
    ],$messages);

    if($validator->fails()){
        return redirect('/admin/new/user')->with('message', $validator->errors());
        // return response(['status'=>0,'error' => $validator->errors()],500);
    }


    $new_name = $request->name;
    $new_phone = $request->phone;
    $new_email = $request->email;
    
    if(isset($request->email)){
        $check_existing_user = EndUser::where('name',$request->name)->where('email',$request->email)->where('phone',$request->phone)->first();
        }
        else{
        $check_existing_user = EndUser::where('name',$request->name)->where('phone',$request->phone)->first();   
        }
        if($check_existing_user){
            return redirect('/admin/new/user')->with('message', 'User With Given Name,Email and Mobile Already Exists!');
        }

        $random_password = rand(100000,999999);
        $updated_password=Hash::make($random_password);

        $name = explode(' ',$request->name);
        
        $FirstName = strtolower($name[0]);
       
        $random_user_id = rand(1,9999999);
        $random_user_name = $FirstName.'_'.$random_user_id;
        // dd($random_user_name);
        while (true) {
            $check = EndUser::where('user_name',$random_user_name)->first();
            if($check){
                 $random_user_id = rand(1,9999999);
                 $random_user_name = $request->name.'_'.$random_user_id;
            }
            else{
                 break;
            }
         }
    


$messages_body_one = "Dear ".$request->name.",
Your Registration Has Been Successfully Done.
User ID:  ".$random_user_name."
Password:  ".$random_password;
      
$variables = [
    '1' => $request->name,
    '2' => env('TWILIO_WEBSITE'),
    '3' => $random_user_name,
    '4' => (String)$random_password
   ];

$response_one = send_whatsapp_message($request->phone,$messages_body_one, "HX8866b4ce859d2acade3e3f89868b5c9f", $variables);
// $response_one = send_whatsapp_message($request->phone,$messages_body_one);

        if($lang == 'en'){
               $messages_body_two = "";
               $variables = [
                '1' => settings('test_payment'),
                '2' => "Meezan Bank",
                '3' => "Muhammad Mugheer Ashraf",
                '4' => "IBAN A/c # : ",
                '5' => "PK25 MEZN 0003 150103965329 and A/C # 03150103965329",
                '6' => settings('payment_number'),
                '7' => $random_user_name,
                '8' => $request->name,
                '9' => settings('payment_number'),
               ];
            
            $response_two = send_whatsapp_message($request->phone,$messages_body_two, "HXd846590c1a9626136e1713f9edacac0e", $variables);
            // $response_two = send_whatsapp_message($request->phone,$messages_body_two);

            $messages_body_three = "";
            $variables = [
                '1' => $request->name,
               ];
            
            $response_three = send_whatsapp_message($request->phone,$messages_body_three, "HX7b7057f9b64f30b4da4a6cc5b077ab79", $variables);
            // $response_three = send_whatsapp_message($request->phone,$messages_body_three);
        }
        else{
$messages_body_two = "";
$variables = [
    '1' => settings('test_payment'),
    '2' => "Meezan Bank",
    '3' => "Muhammad Mugheer Ashraf",
    '4' => "IBAN A/c # : ",
    '5' => "PK25 MEZN 0003 150103965329 and A/C # 03150103965329",
    '6' => settings('payment_number'),
    '7' => $random_user_name,
    '8' => $request->name,
    '9' => settings('payment_number'),
   ];
   $response_two = send_whatsapp_message($request->phone,$messages_body_two, "HXfed816ffee9bd5a0442709021ecea38a", $variables);
//   $response_two = send_whatsapp_message($request->phone,$messages_body_two);

                $messages_body_three = "";
                $variables = [
                    '1' => $request->name,
                   ];
                
                $response_three = send_whatsapp_message($request->phone,$messages_body_three, "HX5c7017a060c6fe1fe6da01f28a21d15b", $variables);
                // $response_three = send_whatsapp_message($request->phone,$messages_body_three);
        }
      

        // dd($messages_body_one);

    $user = EndUser::create([
        'name'  => $request->name,
        'father_name'  => $request->father_name,
        'age'  => $request->age,
        'user_name'  =>  $random_user_name,
        'password'  => $updated_password,
        'is_paid' => 0,
        'created_at'=>Carbon::now(),
        'gender'  => $request->gender,
        // 'grade'  => $request->grade,
        'phone'  => $request->phone,
        'city_id'  => $request->city_id,
        'email'  => $request->email,
        'institute'  => $request->institute,
    ]);
  
    if($user->id){
        return redirect('/admin/show/users');   
    }
    // $user->attachRole($request->role);
    // foreach($permissions as $permission){
    //     $user->attachPermission($permission);
    // }
   
}









public function updateUser(Request $request, $id)
{
    $lang = App::getLocale();
    $user = EndUser::find($id);
    $old_name = $user->name;
    $old_phone = $user->phone;
    $old_email = $user->email;
    $new_name = $request->name;
    $new_phone = $request->phone;
    $new_email = $request->email;
    if($old_name == $new_name && $old_phone == $new_phone && $old_email == $new_email){
     
    }
    else{
      
        if(isset($request->email)){
        $check_existing_user = EndUser::where('name',$request->name)->where('email',$request->email)->where('phone',$request->phone)->first();
        }
        else{
        $check_existing_user = EndUser::where('name',$request->name)->where('phone',$request->phone)->first();   
        }
        if($check_existing_user){
            // dd("Aliii");
            return redirect('/admin/edit/user/'.$id)->with('message', 'User With Given Name,Email and Mobile Already Exists!');
        }
    }
    $date = \Carbon\Carbon::now()->toDateTimeString();

    $user->name                       = $request->name;
    $user->father_name                       = $request->father_name;
    $user->age                       = $request->age;
    $user->gender                       = $request->gender;
    // $user->grade                       = $request->grade;
    $user->phone                       = $request->phone;
    $user->city_id                       = $request->city_id;
    if($request->email){
        $user->email                       = $request->email;
    }
    if($request->institute){
        $user->institute                       = $request->institute;
    }
    
    $user->save();
    return redirect('/admin/show/users');
   
    
    

}





public function updateSetting(Request $request, $id)
{
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
        // Check role for access control
        if($userRole != 1) { // Super Admin
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
        }
    }
    
    $lang = App::getLocale();
    $messages = [
        'value_file.mimes' => __('The file field must be mp3,wav,mp4,mpg,jpg,jpeg,png',[],$lang),
        'value_file.max' => __('The file field must be less than 10mb',[],$lang),
    ];

    $validator = Validator::make($request->all(), [
        'value_file' => 'nullable|mimes:mp3,wav,mp4,mpg,jpg,jpeg,png|max:10048',
    ]);
    if($validator->fails()){
        return redirect('/admin/edit/setting/'.$id)->with('message', $validator->errors());
        // return response(['status'=>0,'error' => $validator->errors()],422);
    }

    $setting = SiteConfig::find($id);
    $date = \Carbon\Carbon::now()->toDateTimeString();
    $type = $setting->type;
    $value = null;
    if( $type == 'text' || $type == 'Text'){
        $value = $request->value_text;
    }
    else if( $type == 'audio' || $type == 'Audio' || $type == 'video' || $type == 'Video'){
        if($request->hasFile('value_file')){
            $media_file =  storeMedia($request,'value_file');
            // Delete previous image from folder
            $filepath = $setting->value;
            deleteMedia($filepath); // Calling delete function
            $value  = $media_file;
        }
    }
    else if($type == 'image' || $type == 'Image'){
        if($request->hasFile('value_file')){
            $media_file =  storeImage($request,'value_file');
            $filepath = $setting->value;
            deleteImage($filepath); // Calling delete function
            $value  = $media_file;
        }
    }
    if($value){
        $setting->value = $value;
        $setting->update();
    }
   
  
    return redirect('/admin/show/settings');
     

}




public function updateQuiz(Request $request, $id)
{
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
        }
    }

    $lang = App::getLocale();
    $messages = [
        'type.required' => __('The type field is required',[],$lang),
        'percentage.required' => __('The percentage field is required',[],$lang),
        'percentage.numeric' => __('The percentage field must be numeric',[],$lang),
        'allowed_time.required' => __('The Allowed Time field is required',[],$lang),
        'allowed_time.numeric' => __('The Allowed Time field must be numeric',[],$lang),
    ];

    $validator = Validator::make($request->all(), [
        'type' => 'required|string|max:255',
        'percentage' => 'required|numeric',
        'allowed_time' => 'required|numeric',
    ]);
    if($validator->fails()){
        return redirect('/admin/edit/quiz/'.$id)->with('message', $validator->errors());
        // return response(['status'=>0,'error' => $validator->errors()],422);
    }

    $quiz = Quiz::find($id);
    $date = \Carbon\Carbon::now()->toDateTimeString();
    $type = $request->type;
    $percentage = $request->percentage;
    $time = $request->allowed_time;
    $quiz->type = $type;
    $quiz->accepted_percentage = $percentage;
    $quiz->allowed_time = $time;
    $quiz->update();
  
    return redirect('/admin/show/quizes');
     
}





public function updateQuizContent(Request $request, $id)
{
    if(session()->has('user')) {
        $user = session('user');
        $userRole = session('user_role');
    
        // Check role for access control
        if($userRole != 1) {
            return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
        }
    }

    $lang = App::getLocale();
    $messages = [
        'content_data.required' => __('The Content Data field is required',[],$lang),
    ];

    $validator = Validator::make($request->all(), [
        'content_data' => 'required|string',
    ]);
    if($validator->fails()){
        return redirect('/admin/edit/quiz/content/'.$id)->with('message', $validator->errors());
        // return response(['status'=>0,'error' => $validator->errors()],422);
    }

    $testContent = TestResultData::find($id);
    $test_id=$testContent->test_id;
    $date = \Carbon\Carbon::now()->toDateTimeString();
    $contentData = $request->content_data;
    
    $testContent->content_data = $contentData;
    $testContent->updated_at = $date;
    $testContent->update();
  
    return redirect('/admin/test/view_all_contents/'.$test_id);
     
}



function showAllQuizesSubmissions($number = 25){
    $slug = 1;
    $baseUrl = URL::to('/');
    $users = EndUser::all();
    $users = EndUser::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.quiz.showAllSubmissionUsers',compact('users','slug','baseUrl','site_config_settings'));
    $site_config_settings = SiteConfig::all();
 
    // return view('admin.quiz.showAllSubmission',compact('site_config_settings'));
}





function showAllContentTests($number = 25){
    $slug = 1;
    $baseUrl = URL::to('/');
    $users = EndUser::all();
    $users = EndUser::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.quiz.showAllContentTests',compact('users','slug','baseUrl','site_config_settings'));
    $site_config_settings = SiteConfig::all();
 
    // return view('admin.quiz.showAllSubmission',compact('site_config_settings'));
}





public function ajaxQuizListUser($id = null){

    $userIDArray = array();

    if(session()->has('user')) {
        $us = session('user');
        $userRole = session('user_role');
     
        if($userRole == 1) { // Super Admin
            $usersList = EndUser::orderBy('id','desc')->get(); 
        }
        else{
            $userCityID = session('user_city_id');
            $usersList = EndUser::where('city_id',$userCityID)->orderBy('id','desc')->limit(10)->get(); 
        }
    }
    $userIDsList = array();
    if(!$usersList->isEmpty()){
        foreach ($usersList as $key => $value) {
            $userIDsList[] = $value->id;
        }
        $userIDsList = array_unique($userIDsList);
    }


    // $userIDs = TestSubmission::all();
    $userIDs = TestSubmission::whereIn('user_id',$userIDsList)->get();
    if(!$userIDs->isEmpty()){
        foreach ($userIDs as $key => $value) {
            $userIDArray[] = $value->user_id;
        }
    }
    $userIDArray = array_unique( $userIDArray);
    $user = EndUser::WhereIn('id',$userIDArray)->orderBy('id','desc');
    // dd($userIDArray);
     
        return Datatables::of($user)
        ->addColumn('name', function(EndUser $user){
            return '<div style="color:white">
            <a href="'.route('admin.user.view.all_credits',$user->id).'">'.$user->name.'</a>
            <div>
            ';
        })
        ->addColumn('user_id', function(EndUser $user){
            return '<div style="color:black">
            '.$user->user_name.'
            <div>
            ';
        })
        ->addColumn('phone', function(EndUser $user){
            return '<div style="color:black">
            '.$user->phone.'
            <div>
            ';
        })
        ->addColumn('gender', function(EndUser $user){
            return '<div style="color:black">
            '.$user->gender.'
            <div>
            ';
        })
    
    
    
    
        ->addColumn('action', function(EndUser $user){  
            return '<div style="color:white"> 
            <a href="'.route('admin.user.view.all_credits',$user->id).'" class="badge badge-primary">View Submissions</a>
             
                <div>';
                // return '<div style="color:white"> 
                // <a href="'.route('admin.quiz.view.user.submission',$user->id).'" class="badge badge-primary">View Submissions</a>
                 
                //     <div>';
    
        
        })
    
      
    
    
        ->rawColumns(['action','name','user_id','phone','gender'])
    
        
        ->make(true);
    
    }




    public function ajaxContentTestList($id = null){

        $testIDArray = array();
        $testIDs = TestResultData::all();
        if(!$testIDs->isEmpty()){
            foreach ($testIDs as $key => $value) {
                $testIDArray[] = $value->test_id;
            }
        }
        $testIDArray = array_unique( $testIDArray);
        // dd($testIDArray);
        $test = Quiz::WhereIn('id',$testIDArray)->orderBy('id','desc');
        // dd($userIDArray);
         
            return Datatables::of($test)
            ->addColumn('test', function(Quiz $test){
                return '<div style="color:black">
                '.$test->title.'
                <div>
                ';
            })
          

        
            ->addColumn('action', function(Quiz $test){  
                return '<div style="color:white"> 
                <a href="'.route('admin.test.view.all_contents',$test->id).'" class="badge badge-primary">View Content</a>
                 
                    <div>';
                    // return '<div style="color:white"> 
                    // <a href="'.route('admin.quiz.view.user.submission',$user->id).'" class="badge badge-primary">View Submissions</a>
                     
                    //     <div>';
        
            
            })
        
        
            ->rawColumns(['action','test'])
        
            
            ->make(true);
        
        }






    function viewUserSubmissions($user_id = null){
    
        $slug = 1;
        $baseUrl = URL::to('/');
        $site_config_settings = SiteConfig::all();
        return view('admin.quiz.showAllUserSubmissions',compact('user_id','slug','baseUrl','site_config_settings'));
    }

    

    public function ajaxListUserSubmissions($user_id = null){
        // $quiz = QuizCredit::where('user_id',$user_id)->orderBy('id','desc');
        // $quiz = QuizCredit::where('user_id',$user_id)->orderBy('id','desc');
     $i = 0;
        $userTestIDArray = array();
        $userCreditIDArray = array();
        // $userSubmission =TestSubmission::distinct('test_id','credit_id')->orderBy('id','desc');
        // $userSubmission = TestSubmission::select('test_id','credit_id')->distinct()->orderBy('id','desc');
        $userSubmission = TestSubmission::select('test_id','credit_id')->distinct()->orderBy('created_at','desc');
     
        // $userSubmission = TestSubmission::select(
        //     DB::raw('DISTINCT CONCAT(test_id,credit_id)'),
        //     'id',
        //     // Add other columns as needed
        // )->where('user_id',$user_id)->orderBy('id','desc');
        // if(!$userIDs->isEmpty()){
        //     foreach ($userIDs as $key => $value) {
        //         $userTestIDArray[] = $value->test_id;
        //         $userTestIDArray[] = $value->credit_id;
        //     }
        // }
        // $userIDArray = array_unique( $userIDArray);
        // $user = EndUser::WhereIn('id',$userIDArray)->orderBy('id','desc');
     
        return Datatables::of($userSubmission)
        ->with(compact('user_id'))
        // ->addColumn('submission_id', function(TestSubmission $userSubmission) use ($i){
        //     return '<div style="color:black">
        //     '.++$i.'
        //     <div>
        //     ';
        // })
        ->addColumn('quiz', function(TestSubmission $userSubmission){
            return '<div style="color:black">
            '.$userSubmission->test->title.'
            <div>
            ';
        })
        ->addColumn('credit', function(TestSubmission $userSubmission){
            return '<div style="color:black">
            '.$userSubmission->credit->id.'
            <div>
            ';
        })
        ->addColumn('action', function(TestSubmission $userSubmission) use($user_id){  
            return '<div style="color:white"> 
            <a href="'.route('admin.quiz.view.user.test_answer',[
                'id' => $userSubmission->test_id,
                'id2' => $userSubmission->credit_id,
                'id3' => $user_id
            ]).'" class="badge badge-primary">View Answers</a>
             
                <div>';
    
        
        })
        // <a data-id='.$setting->id.' href="#" class="badge badge-danger delete-setting">Delete</a>
    
     
     
        ->rawColumns(['action','credit','quiz'])
    
        
        ->make(true);
     
    }


    function viewUserTestAnswer($test_id = null,$credit_id = null, $user_id = null){
    
        $slug = 1;
        $baseUrl = URL::to('/');
        $site_config_settings = SiteConfig::all();
        if($test_id == 1){     //Personality Test
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showPersonalityTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 2){ //EmotionalIntelligenceTest
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            // dd($checkTestSubmissions);
            return view('admin.quiz.showEmotionalIntelligenceTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 3){ //Visual Reasoning Test
      
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
        
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showVisualReasoningTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 4){  //Figure Work Test
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showFigureWorkTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 5){  //Numerical Reasoning Test
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showNumericalReasoningTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 6){  //Spatial Recognition Test
            // $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            // ->where('credit_id',$credit_id)->get();
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->groupBy('question_id')->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showSpatialRecognitionTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 7){ //Three Dimensional (3-D) Test
            // $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            // ->where('credit_id',$credit_id)->get();
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->groupBy('question_id')->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            // dd($checkTestSubmissions);
            return view('admin.quiz.showThreeDimensionalTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 8){ //Career Test
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            $checkTestAttempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('is_complete',1)->first();
            return view('admin.quiz.showCareerTest',compact('checkTestSubmissions','checkTestAttempt','user_id','slug','baseUrl','site_config_settings'));
        }
        elseif($test_id == 9){ //Core Values Test
            $checkTestSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->get();
            return view('admin.quiz.showCoreValuesTest',compact('checkTestSubmissions','user_id','slug','baseUrl','site_config_settings'));
        }
       
    }

    public function generateUserReport($credit_id){
     
        $data = generateReportData($credit_id);
    
        $html = view('admin.users.generateReport2',["data" => $data])->render();

        return response()
        ->view('admin.users.printReportPreview', ['previewHtml' => $html]);
 
    }



    public function sendUserReport($credit_id){
     
        $data = generateReportData($credit_id);
    
        $html = view('admin.users.generateReport2',["data" => $data])->render();

        ////////////////////////////////
        $encryptedCreditId = Crypt::encrypt($credit_id);
        $getUserID = QuizCredit::where('id',$credit_id)->first();
        $userID = $getUserID->user_id;
        $getUserName = EndUser::where('id',$userID)->first();
        $userName = $getUserName->name;
        $userPhone = $getUserName->phone;
        $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
        // $userPhone = '+923035450050';
        // $userPhone = '+923125577435';

    //     $pdf = new Dompdf();
    //     $storePath = asset("assets/reports/report_user_$userID.pdf");
    //     $storeFile = "report_user_$userID.pdf";
    //   $pdf->loadHtml(view('admin.users.generateReport2',["data" => $data]));
    //   $pdf->set_option('chroot',public_path());
    //   $pdf->set_option('isJavascriptEnabled',true);
    //   $pdf->setPaper('A4', 'portrait');
    //   $pdf->render();
    //   file_put_contents("assets/reports/report_user_$userID.pdf",$pdf->output());

      $variables = [
        '1' => $userName,
        '2' => $customURL,
       ];
 
        if(env('APP_ENV') == 'local'){
        
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
       
        }
        else{
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);  
        }
        /////////////////////////////////

        return redirect('/admin/user/view_credit/'.$credit_id)->with('message', __('Message Sent Successfully'));

        // return response()
        // ->view('admin.users.printReportPreview', ['previewHtml' => $html]);
 
    }

    public function generateChartImage()
{
    // Define the chart options in PHP as an array
    $chartOptions = [
        'title' => ['text' => 'My Chart'],
        'xAxis' => ['categories' => ["Jan", "Feb", "Mar", "Apr"]],
        'series' => [
            ['type' => 'line', 'data' => [1, 3, 2, 4]],
            ['type' => 'line', 'data' => [5, 3, 4, 2]]
        ]
    ];

    // Convert options to JSON for Node.js script input
    $chartOptionsJson = escapeshellarg(json_encode($chartOptions));
    $outputPath = public_path('charts/my-chart.png');
    $cjsPath = public_path('js/export-chart.cjs');
    $nodePath = 'C:\\Program Files\\nodejs\\node.exe';  // Update this path as necessary
    // Use Symfony Process
    $process = new Process([
        $nodePath,
        base_path('public/js/export-chart.cjs'), 
        $chartOptionsJson, 
        $outputPath
    ]);
    // Run the process
    $process->run();

    if (!$process->isSuccessful()) {
        throw new \RuntimeException($process->getErrorOutput());
    }
    // Return the path of the generated chart
    return $outputPath;
}

    function testReportWhatsApp(){

        $credit_id = 203;
        $encryptedCreditId = Crypt::encrypt($credit_id);
        // $decryptedCreditId = Crypt::decrypt($encryptedCreditId);
        $data = generateReportData($credit_id);
        $html = view('admin.users.generateReport2',["data" => $data])->render();
        
        $getUserID = QuizCredit::where('id',$credit_id)->first();
        $userID = $getUserID->user_id;
        $getUserName = EndUser::where('id',$userID)->first();
        $userName = $getUserName->name;
        // $userPhone = '+923035450050';
        $userPhone = '+923125577435';
        $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
    
      
        $storePath = asset("assets/reports/report_user_$userID.pdf");
        $storeFile = "report_user_$userID.pdf";
        $storeFileHTML = "report_user_$userID.html";
 

        $variables = [
            '1' => $userName,
            '2' => $customURL,
           ];
     
            if(env('APP_ENV') == 'local'){
                $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
            }
            else{
                $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
            }
        dd("Done");


    }
   
    public function generateCreditReport(Request $request, $credit_id){
        try {
            $creditId = Crypt::decrypt($credit_id);
            
        } catch (\Exception $e) {
            abort(403, 'Unauthorized Access');
        }
        $credit = QuizCredit::where('id',$creditId)->first();
        if($credit != null){
            $userID = $credit->user?->user_name;
        }
        else{
            abort(403, 'Unauthorized Access'); 
        }
     
         // Check if the user is logged in by checking a session key
        if (Session::has('user_logged_in') && (Session::has('userID') && Session::get('userID') == $userID)) {
        $data = generateReportData($creditId);
        $html = view('admin.users.generateReport2',["data" => $data])->render();
        // Redirect to the print preview page in a new tab
        return response()
        ->view('admin.users.printReportPreview', ['previewHtml' => $html]);
        }
     
        // If the user is not logged in, return a view with a password modal
        return view('report.request_password', ['encrypted_credit_id' => $credit_id]);
    }

    public function checkPassword(Request $request)
    {
        $password = $request->input('password');
        $encrypted_credit_id = $request->input('encrypted_credit_id');
    
        try {
            // Decrypt the ID if needed for further checks
            $creditId = Crypt::decrypt($encrypted_credit_id);
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
        $credit = QuizCredit::where('id',$creditId)->first();
        if($credit != null){
            $userID = $credit->user?->user_name;
        }
        else{
            return response()->json(['success' => false]);
        }
     
        $uCHeckUserID = EndUser::where('user_name' ,$userID)->first();
        if($uCHeckUserID){
            $hashed_password = $uCHeckUserID->password;  
         
            if (Hash::check($password, $hashed_password)) {
             
                $encryptedCreditId = Crypt::encrypt($creditId);
                Session::put('user_logged_in', true);
                Session::put('userID', $userID);
                // Generate the URL to the print preview page
                $redirectUrl = route('generate-report',['credit_id' => $encryptedCreditId]);
                return response()->json(['success' => true, 'redirectUrl' => $redirectUrl]);
            }
            else{
                return response()->json(['success' => false]);
            }
        }
        else{
            return response()->json(['success' => false]);
        }
        // Return an error if the password is incorrect
        return response()->json(['success' => false]);
    }
    function testReportWhatsApp2(){
        $credit_id = 45;
        $get_unfininished_test_attempts = TestCredit::where('credit_id',$credit_id)
        ->where('finished',0)->get();
        if(!$get_unfininished_test_attempts->isEmpty()){
            $lang = "en";
            foreach ($get_unfininished_test_attempts as $key => $un_attempt) {
                $unFinishedTestsArray[] = $lang=="en"?$un_attempt->test?->title:$un_attempt->test?->title_ur;
                $unFinishedTestsString = implode('\n',$unFinishedTestsArray);
            }
        }
        else{
            $unFinishedTestsArray = array();
            $unFinishedTestsString = "";
        }
    //   dd($unFinishedTestsString);
    $getUserID = QuizCredit::where('id',$credit_id)->first();
    $userID = $getUserID->user_id;
    $getUserName = EndUser::where('id',$userID)->first();
    $userName = $getUserName->name;
    // $userPhone = $getUserName->phone;
    $userPhone = '+923125577435';
    // $userPhone = '+923035450050';

    $variables = [
        '1' => $userName,
        '2' => settings('payment_number'),
        '3' => $unFinishedTestsString,
       ];
    //    dd($variables);
        if(env('APP_ENV') == 'local'){
            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
        }
        else{
            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
        }
    }

    function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }













    function showAllAdminUsers($number = 25){
      
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
            }
        }
      
        $slug = 1;
        $login_user_id = Auth::id();
        $baseUrl = URL::to('/');
        $admin_users = User::where('id','<>',$login_user_id)->get();
        $admin_users = User::where('id','<>',$login_user_id)->paginate($number);
        $site_config_settings = SiteConfig::all();
     
     
        return view('admin.admin_users.showAll',compact('admin_users','slug','baseUrl','login_user_id','site_config_settings'));
    }

    
    public function ajaxListAdminUser($id = null){

        // $user = EndUser::orderBy('id','desc');
        if($id != null){
            $user = User::where('id','<>',$id)->orderBy('id','desc');
        }
        else{
            $user = User::orderBy('id','desc');
        }
    
        return Datatables::of($user)
        ->addColumn('name', function(User $user){
            // return '<div style="color:white">
            // <a href="'.route('admin.user.show',$user->id).'">'.$user->name.'</a>
            // <div>
            // ';
            return '<div style="color:black">
            '.$user->name.'
            <div>
            ';
        })
        ->addColumn('email', function(User $user){
            return '<div style="color:black">
            '.$user->email.'
            <div>
            ';
        })
        ->addColumn('city', function(User $user){
            return '<div style="color:black">
            '.$user->city?->name.'
            <div>
            ';
        })
        ->addColumn('role', function(User $user){
            if($user->role == 1){
                $role = __('Super Admin');
            }
            else{
                $role = __('Admin'); 
            }
            return '<div style="color:black">
            '.$role.'
            <div>
            ';
        })
    
    
        // <a href="'.route('admin.user.view.credit',$user->id).'" class="badge badge-primary">View Credits</a>
        ->addColumn('action', function(User $user){  
            return '<div style="color:white"> 
            <a href="'.route('admin.admin_user.edit.show',$user->id).'" class="badge badge-primary">Edit</a>
            <a data-id='.$user->id.' href="#" class="badge badge-danger delete-admin-user">Delete</a>
                <div>';
                // <a href="'.route('admin.user.show',$user->id).'" class="badge badge-primary">View</a>
                // <a href="'.route('admin.user.assign.credit',$user->id).'" class="badge badge-primary">Assign Credit</a>
                // <a href="'.route('admin.user.view.all_credits',$user->id).'" class="badge badge-primary">View Credits</a>
        
        })
    
    
        ->rawColumns(['action','name','email','city','role'])
    
        
        ->make(true);
    
    }



    public function destroyadminuser(Request $request)
    {
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
            }
        }

        $user = User::find($request->id);    
        if($user){
            if($user->delete()){
                return response()->json([
                    'success' => true,
                    'message' => 'Admin User Deleted Successfully!'
                ]);
             } 
            
            return response()->json([
                'success' => false,
                'message' => 'something went wrong'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'user not found'
        ]);
    }




    public function showAddAdminUser(){
  
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
            }
        }
        
        $site_config_settings = SiteConfig::all();
        $cities = City::all();
        return view('admin.admin_users.add',compact('site_config_settings','cities'));
        // return view('admin.category.add');
    }

    




    public function createAdminUser(Request $request){
        
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
            }
        }

        $lang = App::getLocale();
      
        $messages = [
            'name.required' => __('The name field is required',[],$lang),
            'email.required' => __('The email field is required',[],$lang),
            'email.email' => __('The email is invalid',[],$lang),
            'email.unique' => __('The email already exists',[],$lang),
            'role.required' => __('The role field is required',[],$lang),
            'role.numeric' => __('The role field must be numeric',[],$lang),
            'city_id.required' => __('The city field is required',[],$lang),
            'city_id.numeric' => __('The city field must be numeric',[],$lang),
            'password.required' => __('The password field is required',[],$lang),
            'password.confirmed' => __('The password and confirm password does not match',[],$lang),
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|numeric|in:1,2',
            'city_id' => 'required|numeric',
            'password' => 'required|string|confirmed',
        ],$messages);
    
        if($validator->fails()){
            return redirect('/admin/new/admin_user')->with('message', $validator->errors());
            // return response(['status'=>0,'error' => $validator->errors()],500);
        }
    
        $new_name = $request->name;
        $new_email = $request->email;
        $role = $request->role;
        $city_id = $request->city_id;
        $status = 'active';
        if($role == 1){
            $type = 'super_admin';
        }
        else{
            $type = 'admin'; 
        }
            $updated_password=Hash::make($request->password);
    
        $user = User::create([
            'name'  => $new_name,
            'email'  => $request->email,
            'password'  => $updated_password,
            'created_at'=>Carbon::now(),
            'city_id'  => $request->city_id,
            'status'  => $status,
            'type'  => $type,
            'role'  => $role,
        ]);
      
        if($user->id){
            return redirect('/admin/show/admin_users');   
        }
        // $user->attachRole($request->role);
        // foreach($permissions as $permission){
        //     $user->attachPermission($permission);
        // }
       
    }
    
    


    public function updateAdminUser(Request $request,$id){
        
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to perform this operation.');
            }
        }

        $lang = App::getLocale();
      
        $user = User::find($id);
        if($user == null){
            return redirect('/admin/edit/admin_user/'.$id)->with('message', 'User ID Already Exists!');
        }
        $messages = [
            'name.required' => __('The name field is required',[],$lang),
            'email.required' => __('The email field is required',[],$lang),
            'email.email' => __('The email is invalid',[],$lang),
            'email.unique' => __('The email already exists',[],$lang),
            'role.required' => __('The role field is required',[],$lang),
            'role.numeric' => __('The role field must be numeric',[],$lang),
            'city_id.required' => __('The city field is required',[],$lang),
            'city_id.numeric' => __('The city field must be numeric',[],$lang),
            // 'password.required' => __('The password field is required',[],$lang),
            // 'password.confirmed' => __('The password and confirm password does not match',[],$lang),
        ];
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|numeric|in:1,2',
            'city_id' => 'required|numeric',
            // 'password' => 'required|string|confirmed',
        ],$messages);
    
         // Add password validation only if password is provided
        if ($request->filled('password')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,'.$user->id,
                'role' => 'required|numeric|in:1,2',
                'city_id' => 'required|numeric',
                'password' => 'required|string|confirmed',
            ],$messages);
        }

        if($validator->fails()){
            return redirect('/admin/edit/admin_user/'.$id)->with('message', $validator->errors());
            // return response(['status'=>0,'error' => $validator->errors()],500);
        }
    
        $new_name = $request->name;
        $new_email = $request->email;
        $role = $request->role;
        $city_id = $request->city_id;
        $status = 'active';
        if($role == 1){
            $type = 'super_admin';
        }
        else{
            $type = 'admin'; 
        }

         // Update password only if provided
    if ($request->filled('password')) {
          $updated_password=Hash::make($request->password);
        $user->password = $updated_password;
    }  
    
    $user->name                       = $new_name;
    $user->role                       = $role;
    $user->city_id                       = $city_id;
    $user->type                       = $type;
    $user->email                       = $new_email;
   $user->updated_at =  Carbon::now();
    $user->update();
  
        if( $user->update()){
            return redirect('/admin/show/admin_users');   
        }
        // $user->attachRole($request->role);
        // foreach($permissions as $permission){
        //     $user->attachPermission($permission);
        // }
       
    }


    public function showEditAdminUser($id){
   
        if(session()->has('user')) {
            $user = session('user');
            $userRole = session('user_role');
            // Check role for access control
            if($userRole != 1) { // Super Admin
                return redirect('/admin/dashboard')->with('error', 'You do not have permission to access this page.');
            }
        }

        $user = User::find($id);
    $site_config_settings = SiteConfig::all();
    $cities = City::all();
        return view('admin.admin_users.edit',compact('user','site_config_settings','cities'));
    }
    


}
