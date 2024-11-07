<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EndUser;
use App\Models\SiteConfig;
use Illuminate\Support\Facades\Response;
use App\Models\Quiz;
use App\Models\TestSubmission;
use App\Models\TestAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizCredit;
use App\Models\TestCredit;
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

class AdminDashboardController extends Controller
{
    //
    function login(Request $request)
    {

        $attr = $request->validate([
            'email' => 'required|string|email|',
            'password' => 'required|string|min:6'
          ]);
          
    $validator = Validator::make($request->all(), [
        'email' => 'required|string|email|',
        'password' => 'required|string|min:6',
    ]);

    if($validator->fails()){
        // return response(['status'=>0,'error' => $validator->errors()],422);
        return response([
            'error' => $validator->errors()
        ], 500);

    }

    $uCHeck = User::where('email' ,$request->email)->first();
    if($uCHeck == null){
        return response(['message'=> __('The email address you entered is not registered.')],500);
    }
  
            if (!Auth::attempt($attr)) {
                    return response([
                        'message' => ['These credentials do not match our records.']
                    ], 404);
          }
          else{
           $user = Auth::id();
           $user = User::find($user);
           if($user->type == 'super_admin'){
            return redirect('/admin/dashboard');
           }
           else{
            return redirect('/');
           }
        
      }
    }



    public function index(){
        $site_config_settings = SiteConfig::all();
        $users = EndUser::orderBy('id','desc')->limit(10)->get();  
        $payments = Payment::orderBy('id','desc')->limit(10)->get();  
        $credits = QuizCredit::orderBy('id','desc')->limit(10)->get();  
        $settings = SiteConfig::orderBy('id','desc')->limit(10)->get();  
        // $bookings = Booking::orderBy('id','desc')->limit(10)->get();
    
  
        return view('admin.dashboard',compact('site_config_settings','users','settings','payments','credits'));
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
        foreach ($checkCreditTestAttempts as $key => $test_credit) {
            if($test_credit->is_complete){
                $isReportGenerated += 1;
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
//     @if ($user->admin_status == 'active')
//     <td><span class="badge badge-success">Active</span></td>
// @elseif($user->admin_status == 'pending')
//     <td><span class="badge badge-info">Pending</span></td>
// @elseif($user->admin_status == 'deactive')
//     <td><span class="badge badge-warning">Not Active</span></td>
// @endif
    $user = EndUser::orderBy('id','desc');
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

  


    ->rawColumns(['action','name','user_id','phone','gender','status'])

    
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
            return '<div style="color:white"> 
            <a href="'.route('admin.quiz.show_all_questions',$quiz->id).'" class="badge badge-primary">View Questions</a>
            <a href="'.route('admin.quiz.edit.show',$quiz->id).'" class="badge badge-primary">Edit</a>
        
        <div>';  
        })
    
        ->rawColumns(['action','title','type','accepted_percentage','allowed_time'])
    
        
        ->make(true);
    }




    public function ajaxListPayments($id = null){
        $payment = Payment::orderBy('id','desc');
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
    
        ->rawColumns(['action','user','amount','created_by'])
    
        
        ->make(true);
    }





    
    public function ajaxListQuizCredits($id = null){
        $quiz = QuizCredit::orderBy('id','desc');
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
                    $testStatus = "Pending";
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
                    $testStatus = "Pending";
                }     
            }
            else{
                $testStatus = "";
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
            return '<div style="color:white"> 
      
            <a href="'.route('admin.quiz.edit.content',$quiz->id).'" class="badge badge-primary">Edit</a>
        <div>';  
        })

        ->rawColumns(['content_name','content_data','action'])
    
        
        ->make(true);
    }






public function showEditUser($id){
   
    $user = EndUser::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.users.edit',compact('user','site_config_settings'));
}




public function assignCredit($user_id){
    $user = EndUser::find($user_id);
$site_config_settings = SiteConfig::all();
$quizes = Quiz::all();
    return view('admin.users.assign_credit',compact('user','quizes','user_id','site_config_settings'));
}






public function showEditSetting($id){
   
    $setting = SiteConfig::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.settings.edit',compact('setting','site_config_settings'));
}



public function showEditQuiz($id){
   
    $quiz = Quiz::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.quiz.edit',compact('quiz','site_config_settings'));
}



public function showEditQuizContent($id){
   
    $testContent = TestResultData::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.quiz.edit_content',compact('testContent','site_config_settings'));
}




public function showAddUser(){
  
    $site_config_settings = SiteConfig::all();
    return view('admin.users.add',compact('site_config_settings'));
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
        return redirect('/admin/user/assign_credit/'.$end_user_id)->with('message', 'Please Check At Least One Quiz!');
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
        // 'free'  => $free_credit,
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
        
    // $permissions = array();
    // $permissions = $request->permission;
    $lang = App::getLocale();
  
  
    $messages = [
        'name.required' => __('The name field is required',[],$lang),
        'father_name.required' => __('The father name field is required',[],$lang),
        'age.required' => __('The age field is required',[],$lang),
        'gender.required' => __('The gender field is required',[],$lang),
        'grade.required' => __('The grade field is required',[],$lang),
        'phone.required' => __('The phone number field is required',[],$lang),
        'phone.regex' => __('The phone number must start with + sign',[],$lang),
        // 'digits_between' => __('The phone number must be between 10 and 11 digits.',[],$lang),
        // 'digits' => __("the phone number must be 12 digits",[],$lang),
        'city.required' => __('The city field is required',[],$lang),
    ];
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'father_name' => 'required|string|max:255',
        'age' => 'required|numeric',
        'gender' => 'required|string|max:255',
        'grade' => 'required|string|max:255',
        'phone' => 'required|string|regex:/^\+[1-9][0-9]*$/',
        'city' => 'required|string|max:255',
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
        'grade'  => $request->grade,
        'phone'  => $request->phone,
        'city'  => $request->city,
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
    $user->grade                       = $request->grade;
    $user->phone                       = $request->phone;
    $user->city                       = $request->city;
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
    $userIDs = TestSubmission::all();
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
     
        $colors_array = array();
        $percentage_array = array();
        $percentage_level_array = array();
        $colors_array_numerical = array();
        $percentage_array_numerical = array();
        $percentage_level_array_numerical = array();
        $colors_array_figure = array();
        $percentage_array_figure = array();
        $percentage_level_array_figure = array();
        $colors_array_visual = array();
        $percentage_array_visual = array();
        $percentage_level_array_visual = array();
        $colors_array_spatial = array();
        $percentage_array_spatial = array();
        $percentage_level_array_spatial = array();
        $colors_array_three = array();
        $percentage_array_three = array();
        $percentage_level_array_three = array();
      
        $isPersonality = 0;
        $isEmotional = 0;
        $isCarrier = 0;
        $isNumerical = 0;
        $isFigure = 0;
        $isVisual = 0;
        $isSpatial = 0;
        $isThree = 0;


    

        // $options = new Options();
        // $options->set('isRemoteEnabled', true);
        $data = ['foo' => 'bar']; // Data to pass to the view
        $ReportDate = date('d/m/Y');
        $checkPersonality = TestCredit::where('test_id',1)->where('credit_id',$credit_id)->first();
        $checkPersonalityTestAttempt = TestAttempt::where('test_id',1)->where('credit_id',$credit_id)->first();

    if($checkPersonalityTestAttempt){
        $checkPersonalityType = $checkPersonalityTestAttempt->Personality_Report_Type;
        $isPersonalityUnFinished = $checkPersonalityTestAttempt->is_unfinished;
        $data['isPersonalityUnFinished'] = $isPersonalityUnFinished;
      
        if($checkPersonalityType === 'INTP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','INTP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'A1'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','A1_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'A2'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','A2_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'A3'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','A3_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'A4'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','A4_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'AG'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','AG_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ENTP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ENTP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ENFJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ENFJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ENFP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ENFP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ENTJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ENTJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ESFJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ESFJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ESFP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ESFP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ESTJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ESTJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ESTP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ESTP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'INFJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','INFJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'INFP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','INFP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'INTJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','INTJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'INTP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','INTP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ISFJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ISFJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ISFP'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ISFP_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
        else if($checkPersonalityType === 'ISTJ'){
            $dataPersonality = TestResultData::where('test_id',1)->where('content_name',$checkPersonalityType)->first();
            $dataPersonalityProfession = TestResultData::where('test_id',1)->where('content_name','ISTJ_Profession')->first();
            $dataPersonalityProfessionArray =  explode(';',$dataPersonalityProfession->content_data);
            $data['personalityTestContent'] = $dataPersonality->content_data;
            $data['personalityTestProfessions'] = $dataPersonalityProfessionArray;
        }
    
        $cleanArray = array_map(function($value) {
            return str_replace(["\r", "\n"], '', $value); // Remove \r and \n characters
        }, $dataPersonalityProfessionArray);
        $data['personalityTestProfessions'] = $cleanArray;
        // dd( $data['personalityTestProfessions']);
        $randPersonality = rand(6,10);
        $sections = explode('<strong>', $dataPersonality->content_data);
      
        $managementPlanSection = null;
        $improvementAreaSection = null;
        $definationSection = null;
        $professionSection = null;
        $traitAreaSection = null;
        foreach ($sections as $section) {
            if (strpos($section, 'Management Plan for Personality') !== false) {
                $managementPlanSection = $section;
                break;
            }
        }
        foreach ($sections as $section) {
        
            if (strpos($section, 'Areas of Improvement of Your Personality') !== false) {
                $improvementAreaSection = $section;
                break;
            }
            else if(strpos($section, 'Improvement Areas of Your Personality') !== false){
                $improvementAreaSection = $section;
                break;
            }
        }
        foreach ($sections as $section) {
            if (strpos($section, 'Traits & Strengths of Your Personality') !== false) {
                $traitAreaSection = $section;
                break;
            }
        }
        foreach ($sections as $section) {
            if (strpos($section, 'Definition of Personality') !== false) {
                $definationSection = $section;
                break;
            }
        }
        foreach ($sections as $section) {
            if (strpos($section, 'Suitable Professions According to Your Personality') !== false) {
                $professionSection = $section;
                break;
            }
        }
  
///////////////////////////////////////////////////////////////////////
if($definationSection){
    $content = explode('Definition of Personality</strong>', $definationSection);
    $content1 = $content[1];
}
///////////////////////////////////////////////////////////////////

if($professionSection){
    $content = explode('Suitable Professions According to Your Personality</strong>', $professionSection);
    $content4 = $content[1];
}
////////////////////////////////////////////////////////////////
$bulletPoints = [];
if ($traitAreaSection) {
    preg_match_all('/⦁\s*(.*?)\n/', $traitAreaSection, $matches);
    // Remove empty matches and trim whitespace
    $bulletPoints = array_map('trim', array_filter($matches[1]));
}
$randomBulletPoints = array_rand($bulletPoints, min($randPersonality, count($bulletPoints)));
$selectedBulletPoints2 = [];
foreach ($randomBulletPoints as $index) {
    $selectedBulletPoints2[] = $bulletPoints[$index];
}
$selectedBulletPoints2String = null;
foreach ($selectedBulletPoints2 as $key => $Point2) {
    $selectedBulletPoints2String .= $key+1 .'. '.$Point2.'<br>';
}

//////////////////////////////////////////////////////////////////////////
$bulletPoints = [];
if ($improvementAreaSection) {
    preg_match_all('/⦁\s*(.*?)\n/', $improvementAreaSection, $matches);
    // Remove empty matches and trim whitespace
    $bulletPoints = array_map('trim', array_filter($matches[1]));
}
$randomBulletPoints = array_rand($bulletPoints, min($randPersonality, count($bulletPoints)));
$selectedBulletPoints3 = [];
foreach ($randomBulletPoints as $index) {
    $selectedBulletPoints3[] = $bulletPoints[$index];
}
$selectedBulletPoints3String = null;
foreach ($selectedBulletPoints3 as $key => $Point3) {
    $selectedBulletPoints3String .= $key+1 .'. '.$Point3.'<br>';
}
/////////////////////////////////////////////////////////////////////////
$bulletPoints = [];
if ($managementPlanSection) {
    preg_match_all('/\d+\.\s*(.*?)\n/', $managementPlanSection, $matches);
    // Remove empty matches and trim whitespace
    $bulletPoints = array_map('trim', array_filter($matches[1]));
}
$randomBulletPoints = array_rand($bulletPoints, min($randPersonality, count($bulletPoints)));
$selectedBulletPoints5 = [];
foreach ($randomBulletPoints as $index) {
    $selectedBulletPoints5[] = $bulletPoints[$index];
}
$selectedBulletPoints5String = null;
foreach ($selectedBulletPoints5 as $key => $Point5) {
    $selectedBulletPoints5String .= $key+1 .'. '.$Point5.'<br>';
}
        $personalityContentString =
        '<strong>Definition of Personality</strong>'
        .$content1.'<br>'
        .'<strong>Traits & Strengths of Your Personality</strong><br>'
        .$selectedBulletPoints2String.'<br>'
        .'<strong>Improvement Areas of Your Personality</strong><br>'
        .$selectedBulletPoints3String.'<br>'
        .'<strong>Suitable Professions According to Your Personality</strong>'
        .$content4.'<br>'
        .'<strong>Management Plan for Personality</strong><br>'
        .$selectedBulletPoints5String.'<br>';

        // dd($personalityContentString);
        $data['personalityTestContent'] = $personalityContentString;
        //    dd($data['personalityTestProfessions']);
        // dd($selectedBulletPoints2);
   
        // <ol align="left" style="margin-top: -10pt">
        // foreach ($data['personalityTestProfessions'] as $key => $value) { 
          
        // <li style="font-size:18pt; font-width: 600; padding: 0 20pt;"></li>

  
    
        if($checkPersonality){
            $isPersonality = 1;
        }
        else{
            $isPersonality = 0;   
        }

    }






        $checkEmotional = TestCredit::where('test_id',2)->where('credit_id',$credit_id)->first();
    if($checkEmotional){
        $checkEmotionalTestAttempt = TestAttempt::where('test_id',2)->where('credit_id',$credit_id)->first();
        $checkEmotionalLevel = $checkEmotionalTestAttempt->ei_level;
        $isEmotionalUnFinished = $checkEmotionalTestAttempt->is_unfinished;
        $data['isEmotionalUnFinished'] = $isEmotionalUnFinished;
     
        $dataEmotional = TestResultData::where('test_id',2)->where('content_name', $checkEmotionalLevel)->first();
        $colors_array = array();
        $percentage_array = array();
        $percentage_level_array = array();
        $colors_array_2 = array();
        $percentage_array_2 = array();
        $percentage_level_array_2 = array();
        $colors_array_numerical = array();
        $percentage_array_numerical = array();
        $percentage_level_array_numerical = array();
        $colors_array_figure = array();
        $percentage_array_figure = array();
        $percentage_level_array_figure = array();
        $colors_array_visual = array();
        $percentage_array_visual = array();
        $percentage_level_array_visual = array();
        $colors_array_spatial = array();
        $percentage_array_spatial = array();
        $percentage_level_array_spatial = array();
        $colors_array_three = array();
        $percentage_array_three = array();
        $percentage_level_array_three = array();

        $randEmotional = rand(6,10);
        $recordsEmotional = preg_split('/\d+\.\s*/', $dataEmotional->content_data, -1, PREG_SPLIT_NO_EMPTY);
        shuffle( $recordsEmotional);
        $selectedRecordsEmotional = array_slice($recordsEmotional, 0, $randEmotional);
        $data['emotionalTestContent'] = $selectedRecordsEmotional;
        // dd($data['emotionalTestContent']);
        // $data['emotionalTestContent'] = $dataEmotional->content_data;
        if($checkEmotionalTestAttempt->self_awareness_level === 'Low'){
            $colors_array[] = '#FF0000';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_awareness_percent;   
            $percentage_level_array[] = 'Low';   
        } 
        else if($checkEmotionalTestAttempt->self_awareness_level === 'Medium'){
            $colors_array[] = '#0000FF';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_awareness_percent;   
            $percentage_level_array[] = 'Medium';   
        }
        else if($checkEmotionalTestAttempt->self_awareness_level === 'High'){
            $colors_array[] = '#008000'; 
            $percentage_array[] = $checkEmotionalTestAttempt->self_awareness_percent;    
            $percentage_level_array[] = 'High';    
        }

        if($checkEmotionalTestAttempt->self_confidence_level === 'Low'){
            $colors_array[] = '#FF0000';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_confidence_percent;  
            $percentage_level_array[] = 'Low';    
        }
        else if($checkEmotionalTestAttempt->self_confidence_level === 'Medium'){
            $colors_array[] = '#0000FF';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_confidence_percent;   
            $percentage_level_array[] = 'Medium';   
        }
        else if($checkEmotionalTestAttempt->self_confidence_level === 'High'){
            $colors_array[] = '#008000';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_confidence_percent;   
            $percentage_level_array[] = 'High';   
        }


        if($checkEmotionalTestAttempt->self_control_level === 'Low'){
            $colors_array[] = '#FF0000';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_control_percent; 
            $percentage_level_array[] = 'Low';     
        }
        else if($checkEmotionalTestAttempt->self_control_level === 'Medium'){
            $colors_array[] = '#0000FF';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_control_percent; 
            $percentage_level_array[] = 'Medium';     
        }
        else if($checkEmotionalTestAttempt->self_control_level === 'High'){
            $colors_array[] = '#008000';   
            $percentage_array[] = $checkEmotionalTestAttempt->self_control_percent;   
            $percentage_level_array[] = 'High';   
        }

        if($checkEmotionalTestAttempt->empathy_level === 'Low'){
            $colors_array[] = '#FF0000';  
            $percentage_array[] = $checkEmotionalTestAttempt->empaty_percent;    
            $percentage_level_array[] = 'Low';   
        }
        else if($checkEmotionalTestAttempt->empathy_level === 'Medium'){
            $colors_array[] = '#0000FF';   
            $percentage_array[] = $checkEmotionalTestAttempt->empaty_percent;   
            $percentage_level_array[] = 'Medium';    
        }
        else if($checkEmotionalTestAttempt->empathy_level === 'High'){
            $colors_array[] = '#008000'; 
            $percentage_array[] = $checkEmotionalTestAttempt->empaty_percent;  
            $percentage_level_array[] = 'High';       
        }

        if($checkEmotionalTestAttempt->motivation_level === 'Low'){
            $colors_array[] = '#FF0000'; 
            $percentage_array[] = $checkEmotionalTestAttempt->motivation_percent; 
            $percentage_level_array[] = 'Low';        
        }
        else if($checkEmotionalTestAttempt->motivation_level === 'Medium'){
            $colors_array[] = '#0000FF';  
            $percentage_array[] = $checkEmotionalTestAttempt->motivation_percent;    
            $percentage_level_array[] = 'Medium';    
        }
        else if($checkEmotionalTestAttempt->motivation_level === 'High'){
            $colors_array[] = '#008000'; 
            $percentage_array[] = $checkEmotionalTestAttempt->motivation_percent;      
            $percentage_level_array[] = 'High';   
        }


        if($checkEmotionalTestAttempt->social_competence_level === 'Low'){
            $colors_array[] = '#FF0000';  
            $percentage_array[] = $checkEmotionalTestAttempt->social_competence_percent;     
            $percentage_level_array[] = 'Low';   
        }
        else if($checkEmotionalTestAttempt->social_competence_level === 'Medium'){
            $colors_array[] = '#0000FF';   
            $percentage_array[] = $checkEmotionalTestAttempt->social_competence_percent;     
            $percentage_level_array[] = 'Medium';   
        }
        else if($checkEmotionalTestAttempt->social_competence_level === 'High'){
            $colors_array[] = '#008000'; 
            $percentage_array[] = $checkEmotionalTestAttempt->social_competence_percent;  
            $percentage_level_array[] = 'High';        
        }
        $data['colorArray'] = $colors_array;
        $data['percentageArray'] = $percentage_array;
        $data['percentageLevelArray'] = $percentage_level_array;
        // dd($percentage_array);
        $selfAwarenessLevel = $checkEmotionalTestAttempt->self_awareness_level;
        // dd($dataEmotional);
        if($checkEmotional){
            $isEmotional = 1;
        }
        else{
            $isEmotional = 0;   
        }
    }


        $checkCarrier = TestCredit::where('test_id',8)->where('credit_id',$credit_id)->first();
        if($checkCarrier){
            $isCarrier = 1;
        }
        else{
            $isCarrier = 0;   
        }

        
        $checkNumerical = TestCredit::where('test_id',5)->where('credit_id',$credit_id)->first();
        $checkNumericalTestAttempt = TestAttempt::where('test_id',5)->where('credit_id',$credit_id)->first();
        if($checkNumericalTestAttempt){
        $checkNumericalLevel = $checkNumericalTestAttempt->nr_level;
        $isNumericalUnFinished = $checkNumericalTestAttempt->is_unfinished;
        $data['isNumericalUnFinished'] = $isNumericalUnFinished;
        if($checkNumericalLevel === 'Medium'){
            $colors_array_2[] = '#0000FF';   
            $percentage_array_2[] = $checkNumericalTestAttempt->nr_percent;   
            $percentage_level_array_2[] = 'Medium';   
            $colors_array_numerical[] = '#0000FF';   
            $percentage_array_numerical[] = $checkNumericalTestAttempt->nr_percent;   
            $percentage_level_array_numerical[] = 'Medium';   
        }
        else if($checkNumericalLevel === 'High'){
            $colors_array_2[] = '#008000'; 
            $percentage_array_2[] = $checkNumericalTestAttempt->nr_percent;    
            $percentage_level_array_2[] = 'High';    
            $colors_array_numerical[] = '#008000';    
            $percentage_array_numerical[] = $checkNumericalTestAttempt->nr_percent;   
            $percentage_level_array_numerical[] = 'High';   
        }
        $dataNumerical = TestResultData::where('test_id',5)->where('content_name', $checkNumericalLevel)->first();
        $randNumerical = rand(6,10);
        $recordsNumerical = preg_split('/\d+\.\s*/', $dataNumerical->content_data, -1, PREG_SPLIT_NO_EMPTY);
        shuffle( $recordsNumerical);
        $selectedRecordsNumerical = array_slice($recordsNumerical, 0, $randNumerical);
        $data['numericalTestContent'] = $selectedRecordsNumerical;
  
        // $data['numericalTestContent'] = $dataNumerical->content_data;
        if($checkNumerical){
            $isNumerical = 1;
        }
        else{
            $isNumerical = 0;   
        }
    }



        $checkVisual = TestCredit::where('test_id',3)->where('credit_id',$credit_id)->first();
        $checkVisualTestAttempt = TestAttempt::where('test_id',3)->where('credit_id',$credit_id)->first();
        if($checkVisualTestAttempt){
        $checkVisualLevel = $checkVisualTestAttempt->vr_level;
        $isVisualUnFinished = $checkVisualTestAttempt->is_unfinished;
        $data['isVisualUnFinished'] = $isVisualUnFinished;
        if($checkVisualLevel === 'Medium'){
            $colors_array_2[] = '#0000FF';   
            $percentage_array_2[] = $checkVisualTestAttempt->vr_percent;   
            $percentage_level_array_2[] = 'Medium';  
            $colors_array_visual[] = '#0000FF';   
            $percentage_array_visual[] = $checkVisualTestAttempt->vr_percent;   
            $percentage_level_array_visual[] = 'Medium';   
        }
        else if($checkVisualLevel === 'High'){
            $colors_array_2[] = '#008000'; 
            $percentage_array_2[] = $checkVisualTestAttempt->vr_percent;    
            $percentage_level_array_2[] = 'High';
            $colors_array_visual[] = '#008000';  
            $percentage_array_visual[] = $checkVisualTestAttempt->vr_percent;   
            $percentage_level_array_visual[] = 'High';      
        }
        $dataVisual = TestResultData::where('test_id',3)->where('content_name', $checkVisualLevel)->first();
        $randVisual = rand(6,10);
        $recordsVisual = preg_split('/\d+\.\s*/', $dataVisual->content_data, -1, PREG_SPLIT_NO_EMPTY);
        shuffle( $recordsVisual);
        $selectedRecordsVisual = array_slice($recordsVisual, 0, $randVisual);
        $data['visualTestContent'] = $selectedRecordsVisual;
  
     
        if($checkVisual){
            $isVisual = 1;
        }
        else{
            $isVisual = 0;   
        }
    }


        $checkSpatial = TestCredit::where('test_id',6)->where('credit_id',$credit_id)->first();
        $checkSpatialTestAttempt = TestAttempt::where('test_id',6)->where('credit_id',$credit_id)->first();
        if($checkSpatialTestAttempt){
        $checkSpatialLevel = $checkSpatialTestAttempt->spatial_level;
        $isSpatialUnFinished = $checkSpatialTestAttempt->is_unfinished;
        $data['isSpatialUnFinished'] = $isSpatialUnFinished;
        if($checkSpatialLevel === 'Medium'){
            $colors_array_2[] = '#0000FF';   
            $percentage_array_2[] = $checkSpatialTestAttempt->spatial_percent;   
            $percentage_level_array_2[] = 'Medium';  
            $colors_array_spatial[] = '#0000FF';   
            $percentage_array_spatial[] = $checkSpatialTestAttempt->spatial_percent;   
            $percentage_level_array_spatial[] = 'Medium';  
             
        }
        else if($checkSpatialLevel === 'High'){
            $colors_array_2[] = '#008000'; 
            $percentage_array_2[] = $checkSpatialTestAttempt->spatial_percent;    
            $percentage_level_array_2[] = 'High'; 
            $colors_array_spatial[] = '#008000'; 
            $percentage_array_spatial[] = $checkSpatialTestAttempt->spatial_percent;   
            $percentage_level_array_spatial[] = 'High';     
        }
        $dataSpatial = TestResultData::where('test_id',6)->where('content_name', $checkSpatialLevel)->first();
        $randSpatial = rand(6,10);
        $recordsSpatial = preg_split('/\d+\.\s*/', $dataSpatial->content_data, -1, PREG_SPLIT_NO_EMPTY);
  
        // shuffle( $recordsSpatial);
        // dd($recordsSpatial);
        
        $selectedRecordsSpatial = array_slice($recordsSpatial, 0, $randSpatial);
        $selectedRecordsSpatial[1] = $selectedRecordsSpatial[0] . $selectedRecordsSpatial[1];
        unset( $selectedRecordsSpatial[0]);
        $data['spatialTestContent'] = $selectedRecordsSpatial;
        //   dd($data['spatialTestContent']);
        // dd($data['spatialTestContent']);
        if($checkSpatial){
            $isSpatial = 1;
        }
        else{
            $isSpatial = 0;   
        }
    }


        $checkthree = TestCredit::where('test_id',7)->where('credit_id',$credit_id)->first();
        $checkThreeTestAttempt = TestAttempt::where('test_id',7)->where('credit_id',$credit_id)->first();
        if($checkThreeTestAttempt){
        $checkThreeLevel = $checkThreeTestAttempt->three_d_level;
        $isThreeUnFinished = $checkThreeTestAttempt->is_unfinished;
        $data['isThreeUnFinished'] = $isThreeUnFinished;
        if($checkThreeLevel === 'Medium'){
            $colors_array_2[] = '#0000FF';   
            $percentage_array_2[] = $checkThreeTestAttempt->three_d_percent;   
            $percentage_level_array_2[] = 'Medium';  
            $colors_array_three[] = '#0000FF';   
            $percentage_array_three[] = $checkThreeTestAttempt->three_d_percent;   
            $percentage_level_array_three[] = 'Medium';   
        }
        else if($checkThreeLevel === 'High'){
            $colors_array_2[] = '#008000'; 
            $percentage_array_2[] = $checkThreeTestAttempt->three_d_percent;    
            $percentage_level_array_2[] = 'High'; 
            $colors_array_three[] = '#008000';   
            $percentage_array_three[] = $checkThreeTestAttempt->three_d_percent;   
            $percentage_level_array_three[] = 'High';     
        }
        $dataThree = TestResultData::where('test_id',7)->where('content_name', $checkThreeLevel)->first();
    
        $stringWithoutDefinition = preg_replace('/\s*Definition of Pareidolia\s*/', '', $dataThree->content_data);
        $boldString = preg_replace('/(\d+\.)\s*(.*)/', '$1 $2', $stringWithoutDefinition);
        $data['threeTestContent'] =  $boldString;
        // dd($boldString);
        if($checkthree){
            $isThree = 1;
        }
        else{
            $isThree = 0;   
        }
    }

        $checkFigure = TestCredit::where('test_id',4)->where('credit_id',$credit_id)->first();
        $checkFigureTestAttempt = TestAttempt::where('test_id',4)->where('credit_id',$credit_id)->first();
        if($checkFigureTestAttempt){
        $checkFigureLevel = $checkFigureTestAttempt->fw_level;
        $isFigureUnFinished = $checkFigureTestAttempt->is_unfinished;
        $data['isFigureUnFinished'] = $isFigureUnFinished;
        if($checkFigureLevel === 'Medium'){
            $colors_array_2[] = '#0000FF';   
            $percentage_array_2[] = $checkFigureTestAttempt->fw_percent;   
            $percentage_level_array_2[] = 'Medium';   
            $colors_array_figure[] = '#0000FF';   
            $percentage_array_figure[] = $checkFigureTestAttempt->fw_percent;   
            $percentage_level_array_figure[] = 'Medium';   
        }
        else if($checkFigureLevel === 'High'){
            $colors_array_2[] = '#008000'; 
            $percentage_array_2[] = $checkFigureTestAttempt->fw_percent;    
            $percentage_level_array_2[] = 'High';
            $colors_array_figure[] = '#008000';   
            $percentage_array_figure[] = $checkFigureTestAttempt->fw_percent;   
            $percentage_level_array_figure[] = 'High';       
        }
        $dataFigure = TestResultData::where('test_id',4)->where('content_name', $checkFigureLevel)->first();
        $randFigure = rand(6,10);
        $recordsFigure = preg_split('/\d+\.\s*/', $dataFigure->content_data, -1, PREG_SPLIT_NO_EMPTY);
        shuffle( $recordsFigure);
        $selectedRecordsFigure = array_slice($recordsFigure, 0, $randFigure);
        $data['figureTestContent'] = $selectedRecordsFigure;
        if($checkFigure){
            $isFigure = 1;
        }
        else{
            $isFigure = 0;   
        }
    }
     
  
        $data['colorArray'] = $colors_array;
        $data['percentageArray'] = $percentage_array;
        $data['percentageLevelArray'] = $percentage_level_array;
        $data['colorArray2'] = $colors_array_2;
        $data['percentageArray2'] = $percentage_array_2;
        $data['percentageLevelArray2'] = $percentage_level_array_2;
        $data['colorArrayNumerical'] = $colors_array_numerical;
        $data['percentageArrayNumerical'] = $percentage_array_numerical;
        $data['percentageLevelArrayNumerical'] = $percentage_level_array_numerical;
        $data['colorArrayFigure'] = $colors_array_figure;
        $data['percentageArrayFigure'] = $percentage_array_figure;
        $data['percentageLevelArrayFigure'] = $percentage_level_array_figure;
        $data['colorArrayVisual'] = $colors_array_visual;
        $data['percentageArrayVisual'] = $percentage_array_visual;
        $data['percentageLevelArrayVisual'] = $percentage_level_array_visual;
        $data['colorArraySpatial'] = $colors_array_spatial;
        $data['percentageArraySpatial'] = $percentage_array_spatial;
        $data['percentageLevelArraySpatial'] = $percentage_level_array_spatial;
        $data['colorArrayThree'] = $colors_array_three;
        $data['percentageArrayThree'] = $percentage_array_three;
        $data['percentageLevelArrayThree'] = $percentage_level_array_three;
        // dd($percentage_level_array_numerical);

        $getUserID = QuizCredit::where('id',$credit_id)->first();
        $userID = $getUserID->user_id;
        $getUserName = EndUser::where('id',$userID)->first();
        $userName = $getUserName->name;
        $userPhone = $getUserName->phone;
        $data['userName'] = $userName;
        $data['isPersonality'] = $isPersonality;
        $data['isEmotional'] = $isEmotional;
     
        $data['isCarrier'] = $isCarrier;
        $data['isNumerical'] = $isNumerical;
        $data['isFigure'] = $isFigure;
        $data['isVisual'] = $isVisual;
        $data['isSpatial'] = $isSpatial;
        $data['isThree'] = $isThree;
        $data['reportDate'] = $ReportDate;
    
        $html = view('admin.users.generateReport2',["data" => $data])->render();

      
        $pdf = new Dompdf();
        $storePath = asset("assets/reports/report_user_$userID.pdf");
        $storeFile = "report_user_$userID.pdf";
      $pdf->loadHtml(view('admin.users.generateReport2',["data" => $data]));
      $pdf->set_option('chroot',public_path());
      $pdf->set_option('isJavascriptEnabled',true);
      $pdf->setPaper('A4', 'portrait');
      $pdf->render();
    //   $pdf->stream("report")
    //   $pdf->output();
      file_put_contents("assets/reports/report_user_$userID.pdf",$pdf->output());
        $htmlPath = '<a target="_blank" href='.$storePath.'>'.$storeFile.'</a>';
      $variables = [
        '1' => $userName,
        '2' => $storePath,
       ];
 
        if(env('APP_ENV') == 'local'){
        
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
       
        }
        else{
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
        
        }
        

        return response()
        ->view('admin.users.printReportPreview', ['previewHtml' => $html]);

    

      
   
     
    }
    function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
