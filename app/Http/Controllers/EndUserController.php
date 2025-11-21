<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EndUser;
use App\Models\Quiz;
use App\Models\City;
use App\Models\TestAttempt;
use App\Models\TestCredit;
use App\Models\TestSubmission;
use App\Models\QuizCredit;
use App\Models\CompleteAttempt;
use App\Models\QuizQuestion;
use App\Imports\TestDataImport;
use App\Models\QuestionOption;
use Illuminate\Support\Facades\Crypt;
use App\Models\SiteConfig;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Twilio\Rest\Client;
use Maatwebsite\Excel\Excel;
use Dompdf\Options;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\View;

class EndUserController extends Controller
{
    //
    private $excel;
    function __construct(Excel $excel)
    {
        $this->excel=$excel;
    }

    public function testReportSend(Request $request )
    {
        $encryptedCreditId = Crypt::encrypt(45);
        $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
     
        $variables = [
            '1' => 'Ali Hassan Shah',
            '2' => $customURL,
           ];
           $userPhone = '+923125577435'; 
        if(env('APP_ENV') == 'local'){
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
        }
        else{
            $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
        }
        if($response_one){ //Report Sent
            echo "Report Message Sent Successfully";
        }
        else{
            echo "Report Message Not Sent";
        }
    }
    public function testTwilio(Request $request )
    {
      
        $lang = get_lang($request);
            $random_password = rand(100000,999999);
            $random_user_id = rand(1,9999999);
            $name = explode(' ',$request->name);
            $FirstName = strtolower($name[0]);
            $random_user_name = $FirstName.'_'.$random_user_id;

            $messages_body_one = "Dear ".$request->name.",\nYour Registration Has Been Successfully Done.\nUser ID:  ".$random_user_name."\nPassword:  ".$random_password;   
            // $variables = [
            //     '1' => '4,0000',
            //     '2' => "Meezan Bank",
            //     '3' => "Muhammad Mugheer Ashraf",
            //     '4' => "IBAN A/c # : ",
            //     '5' => "PK25 MEZN 0003 150103965329 and A/C # 03150103965329",
            //     '6' => "+923035450050",
            //     '7' => "123",
            //     '8' => "m Nouman",
            //     '9' => "+923035450050",
            //    ];
               
            //    $variables = [
            //     '1' => $request->name,
            //     '2' => "https://portal.iae-d.com",
            //     '3' => $random_user_name,
            //     '4' => (String)$random_password
            //    ];

            $variables = [
                '1' => 'Ali Hassan Shah',
               ];
            
        $response_one = send_whatsapp_message($request->phone,$messages_body_one, "HX7b7057f9b64f30b4da4a6cc5b077ab79", $variables);
        return response()->json(["status"=>true, 'data'=>$response_one]);

    }
    public function userSignupApi(Request $request )
    {

    
        try {
            $lang = get_lang($request);
       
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
                'city_id.required' => __('The city ID field is required',[],$lang),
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
                return response(['status'=>0,'error' => $validator->errors()],302);
            }

            $checkCity = City::where('id',$request->city_id)->first();
            if($checkCity ==  null){
                return response(['status'=>0,'error' => __('Given City ID Does Not Exists',[],$lang)],302);   
            }
          
            $gender = $request->gender;
            if($gender != 'Male' && $gender != 'Female'){
                return response(['status'=>0,'error' => __('Invalid gender value. It must be either Male Or Female',[],$lang)],302);
            }

            if(isset($request->email)){
            $check_existing_user = EndUser::where('name',$request->name)->where('email',$request->email)->where('phone',$request->phone)->first();
            }
            else{
            $check_existing_user = EndUser::where('name',$request->name)->where('phone',$request->phone)->first();   
            }

            if( $check_existing_user){
                return response(['status'=>0,'error' => __('User With Given Name Already Exists.',[],$lang)],500); 
            }
            $random_password = rand(100000,999999);
            $updated_password=Hash::make($random_password);

            $name = explode(' ',$request->name);
            $FirstName = strtolower($name[0]);
            $random_user_id = rand(1,9999999);
            // $random_user_name = $request->name.'_'.$random_user_id;
            $random_user_name = $FirstName.'_'.$random_user_id;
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
// $messages_body_one = "Dear ".$request->name.",\nYour Registration Has Been Successfully Done.\nUser ID:  ".$random_user_name."\n
// Password:  ".$random_password;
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
                // $response_two = send_whatsapp_message($request->phone,$messages_body_two);

                $messages_body_three = "";
$messages_body_three = "";
$variables = [
    '1' => $request->name,
   ];

$response_three = send_whatsapp_message($request->phone,$messages_body_three, "HX5c7017a060c6fe1fe6da01f28a21d15b", $variables);
            }
          
            $user = new EndUser;
            $user->name = $request->name;
            $user->user_name =  $random_user_name;
            $user->password =  $updated_password;
            $user->father_name = $request->father_name;
            $user->age = $request->age;
            $user->gender = $request->gender;
            // $user->grade = $request->grade;
            $user->phone = $request->phone;
            // $user->city = $request->city;
            $user->city_id = $request->city_id;
            $user->is_paid = 0;
            $user->created_at = Carbon::now();
            if(isset($request->institute)){
                $user->institute = $request->institute;
            }
            if(isset($request->email)){
                $user->email = $request->email;
            }
            $user->save();
            
            return response()->json(["status"=>true , 'user_id' => $user->id, "message"=> __("Registration Successful. Please Check Your WhatsApp For Your UserID and Password and test and payment details",[],$lang)]);

        } catch (\Throwable $th) {
            dd($th);
            return response(['status'=>0,'error' =>__("Registration UnSuccessful",[],$lang) ],500);
        }
     

    }




    public function userLoginApi(Request $request )
    {
        try {
            $lang = get_lang($request);
            $messages = [
                'userid.required' => __('The userID Field Is Required',[],$lang),
                'password.required' => __('The Password Field Is Required',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'userid' => 'required|string|max:255',
                'password' => 'required|string|max:255',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
            // $user=Auth::guard('api');
            // dd($user);
            $givenUserID = $request->userid;
            $givenPassword = $request->password;
            // $updated_password=Hash::make($givenPassword);
            $uCHeckUserID = EndUser::where('user_name' ,$givenUserID)->first();
            if($uCHeckUserID){
                $hashed_password = $uCHeckUserID->password;     
                if (Hash::check($givenPassword, $hashed_password)) {
                    $accessToken= $uCHeckUserID->createToken('Carrier')->plainTextToken;
                    $HasCredit = QuizCredit::where('user_id',$uCHeckUserID->id)->where('completed',0)->first();
                    if($HasCredit){
                        $hasCredit = true;
                    }
                    else{
                        $hasCredit = false;
                    }
                 
                    return response(['status' => 1,'data'=>$uCHeckUserID,'hasTestCredits'=> $hasCredit,'token'=>$accessToken]);
                
                }
                else{
                    return response(['status' => 0,'message'=>__('Credentials are not correct',[],$lang)]); 
                }
            }
            else{
                return response(['status' => 0,'message'=>__('Credentials are not correct',[],$lang)]); 
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }




    public function startTest(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
                'credit_id.required' => __('The Credit_id field is required',[],$lang),
                'credit_id.numeric' => __('The Credit_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
                'credit_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            $test_id = $request->test_id;
            $credit_id = $request->credit_id;
        
            // echo $credit_id;
            $check_credit = QuizCredit::where('id',$credit_id)->first();
            if($check_credit == null){
                return response(['status' => 0,'message'=>__('Given Credit_id does not exists in records',[],$lang)]);    
            }

            $check_quiz_id = Quiz::where('id',$test_id)->first();
            if($check_quiz_id == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);    
            }


            $check_quiz_question = QuizQuestion::where('quiz_id',$test_id)->first();
            if($check_quiz_question == null){
                return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
            }


            //////////////////////
            $check_test_credit = QuizCredit::where('id',$credit_id)->where('user_id',$user_id)->first();
            if($check_test_credit == null){
                return response(['status' => 0,'message'=>__('Invalid Credit For Current User',[],$lang)]);  
            }
            else{
            $check_test_credit_user = TestCredit::where('test_id',$test_id)->where('credit_id',$credit_id)->first();
             if($check_test_credit_user == null){
                return response(['status' => 0,'message'=>__('Invalid Credit For Current Test',[],$lang)]);  
            }
            $check_quiz =TestCredit::where('test_id',$test_id)->where('credit_id',$credit_id)->where('used',0)->first();
            if($check_quiz == null){
                return response(['status' => 0,'message'=>__('Given Test Credit Is Already Used',[],$lang)]);    
            }
            }

           


/////////////////////////////////////////////


            $check_attempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)->where('credit_id',$credit_id)->first();
            if($check_attempt){
                return response(['status' => 0,'message'=>__('Test Already Started',[],$lang)]);  
            }

            $check_quiz_questions_count = QuizQuestion::where('quiz_id',$test_id)->get();
            // dd($check_quiz_questions_count->count());
            
            $check_quiz_time = Quiz::where('id',$test_id)->first();
            $allowed_time = $check_quiz_time->allowed_time;
            if($allowed_time){
            }
            else{
                $allowed_time = 30;
            }
            $start_time = time();
            $test_duration = $allowed_time * 60;
            $end_time = $start_time + $test_duration;
            $question_id=$check_quiz_question->id;
            // dd($test_duration);
            $check_quiz_questions_count = QuizQuestion::where('quiz_id',$test_id)->get();
            $totalTestQuestions = $check_quiz_questions_count->count();
        
            $test = new TestAttempt;
            $test->test_id = $test_id;
            $test->user_id =  $user_id;
            $test->credit_id =  $credit_id;
            $test->question_id =  $question_id;
            $test->start_time =  $start_time;
            // $test->current_time =  $start_time;
            $test->end_time =  $end_time;
            $test->is_complete =  0;
            $test->total_questions =  $check_quiz_questions_count->count();
            $test->questions_submitted =  0;
         
            $test->save();
       
            $check_test_credit_user->used = 1;
            $check_test_credit_user->update();
            $check_test_credit->used = 1;
            $check_test_credit->update();
            // $check_quiz->used = 1;
            // $check_quiz->update();
       
            $result = $this->getTestQuestionLists($request);
        //   dd($result->original);

          
            return response(['status' => 1,'attempt_id'=>$test->id,'total_questions'=>$totalTestQuestions,'data'=> $result->original['data']]);  
        
        } catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }


    public function getTestQuestionLists(Request $request)
    {
        try {
            $lang = get_lang($request);
        
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
            ],$messages);
            $data_array = array();
            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
            $user_id = Auth::id();
            $test_id = $request->test_id;
            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);      
            }
            // return response(['status' => $test_id]);  

            // $check_user = QuizCredit::where('user_id',$user_id)->latest()->first();
            // if($check_user == null){
            //     return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            // }
            // else{
            // $CreditID = $check_user->id;
            // $check_user_credit = TestCredit::where('credit_id',$CreditID)->where('test_id',$test_id)->latest()->first();
            //    if($check_user_credit == null){
            //     return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            //     }   
            // }

            $check_user = QuizCredit::where('user_id',$user_id)->get();
            if($check_user->isEmpty()){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            }
            else{
                $existCheck = 0;
                foreach ($check_user as $key => $valuetmp) {
                    $CreditID = $valuetmp->id;
                    $check_user_credit = TestCredit::where('credit_id',$CreditID)->where('test_id',$test_id)->latest()->first();
                    if($check_user_credit){
                        $existCheck = 1;  
                    }
                }
                if($existCheck == 0){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);   
                } 
            }

            $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)->get();
            if( $check_quiz_questions->isEmpty()){
                return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
            }
         
            $testType=$check_quiz_exists->test_type;
                // return response(['status' => 0,'message'=>__( "AASDSDAS",[],$lang)]);  
            foreach ($check_quiz_questions as $key => $question) {
                $check_question_options = QuestionOption::where('question_id',$question->id)->get();
                $options_array = array();
                if(!$check_question_options->isEmpty()){
                    $optionsMainArray = array();
                    foreach ($check_question_options as $key => $option) {

                        if($option->type == 'Text'){
                            $option_type = 'Text';
                            if($lang == 'en'){
                                $option_value = $option->value;
                            }
                            else{
                                $option_value = $option->value_ur;
                            }
                        }
                        else{
                            $option_type = 'Image Path';
                            if($lang == 'en'){
                                if($testType == 'Multiple_Radio_Type' || $testType == 'multiple_radio_type' || $testType == 'Multiple_radio_type'){
                                    $optionArray = json_decode($option->value,true);
                                    foreach ($optionArray as $key => $arr) {
                                        $temp = asset($arr);
                                        $optionsMainArray[] =$temp;
                                    }
                                    $option_value = $optionsMainArray;
                                }
                                else{
                                    $option_value = asset($option->value);
                                }   
                            }
                            else{
                                if($testType == 'Multiple_Radio_Type' || $testType == 'multiple_radio_type' || $testType == 'Multiple_radio_type'){
                                    $optionArray = json_decode($option->value_ur,true);
                                    foreach ($optionArray as $key => $arr) {
                                        $temp = asset($arr);
                                        $optionsMainArray[] =$temp;
                                    }
                                    $option_value = $optionsMainArray;
                                }
                                else{
                                    $option_value = asset($option->value_ur);
                                } 
                            }
                        }

                        $options_array[] = [
                            'id'=>$option->id,
                            'label'=>$option->label,
                            'type'=>$option->type,
                            'value'=>$option_value,
                        ];
                        $optionsMainArray = [];
                    }
                }
                else{
                    $options_array = array();
                }
    
                if($question->type == 'Text'){
                    $question_type = 'Text';
                    if($lang == 'en'){
                        $question_title = $question->question;
                    }
                    else{
                        $question_title = $question->question_ur;
                    }
                }
                else{
                    $question_type = 'Image Path';
                    if($lang == 'en'){
                        $question_title = asset($question->question);
                    }
                    else{
                        $question_title = asset($question->question_ur);
                    }
                }

               
                $data_array[] = [
                    'question_id'=>$question->id,
                    'question_type'=>$question_type,
                    'question_title'=>$question_title,
                    'options'=>$options_array,
                ];
                // dd( $data_array);
            }
            return response(['status' => 1,'data'=>$data_array]);  
        } catch (\Throwable $th) {
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }




    public function submitQuestion(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                // 'test_id.required' => __('The Test_id field is required',[],$lang),
                // 'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
                'attempt_id.required' => __('The Attempt_id field is required',[],$lang),
                'attempt_id.numeric' => __('The Attempt_id field must be numeric',[],$lang),
                'question_id.required' => __('The Question_id field is required',[],$lang),
                'question_id.numeric' => __('The Question_id field must be numeric',[],$lang),
                // 'option_id.required' => __('The Option_id field is required',[],$lang),
                // 'option_id.numeric' => __('The Option_id field must be numeric',[],$lang),
            ];
       
            $validator = Validator::make($request->all(), [
                // 'test_id' => 'required|numeric',
                'attempt_id' => 'required|numeric',
                'question_id' => 'required|numeric',
                // 'option_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            $attempt_id = $request->attempt_id;
            $question_id = $request->question_id;
            $option_id = $request->option_id;
            $get_attempt = TestAttempt::where('id',$attempt_id)->first();
            if($get_attempt == null){
                return response(['status' => 0,'message'=>__('Given Attempt_id does not exists in records',[],$lang)]);      
            }
            $credit_id = $get_attempt->credit_id;
            $test_id = $get_attempt->test_id;

            $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->first();
            if($check_user_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Attempt For Current User',[],$lang)]);  
            }


            $check_quiz_question = QuizQuestion::where('quiz_id',$test_id)->first();
            if($check_quiz_question == null){
                return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
            }

            $check_question_exists = QuizQuestion::where('id',$question_id)->first();
            if($check_question_exists == null){
                return response(['status' => 0,'message'=>__('Given Question_id does not exists in records',[],$lang)]);  
            }

            $check_question_test = QuizQuestion::where('id',$question_id)->where('quiz_id',$test_id)->first();
            if($check_question_test == null){
                return response(['status' => 0,'message'=>__('Invalid Question_id For Current Test',[],$lang)]);  
            }

        
      
            $check_submit = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)->where('credit_id',$credit_id)
            ->where('question_id',$question_id)->first();
        
            if($check_submit){
                return response(['status' => 0,'message'=>__('Question Already Submitted',[],$lang)]);  
            }
     
            $check_question_position = QuizQuestion::where('id',$question_id)->where('quiz_id',$test_id)->pluck('id')->first();
     
            $allQuestionValues = QuizQuestion::where('quiz_id',$test_id)->pluck('id');
            $positionNumber = $allQuestionValues->search($check_question_position);
            $positionNumber += 1;
          

            $get_test_info = Quiz::where('id',$test_id)->first();
      
            if($get_test_info->test_type == 'MCQs Type' || $get_test_info->test_type == 'mcqs_type' || $get_test_info->test_type == 'MCQS_type'){
                $net_user_answer = null;
                $messages = [
                    'option_id.required' => __('The Option_id field is required',[],$lang),
                    'option_id.numeric' => __('The Option_id field must be numeric',[],$lang),
                ];
                $validator = Validator::make($request->all(), [
                    'option_id' => 'required|numeric',
                ],$messages);
    
                if($validator->fails()){
                    return response(['status'=>0,'error' => $validator->errors()],500);
                }
                $check_option_exists = QuestionOption::where('id',$option_id)->first();
                if($check_option_exists == null){
                    return response(['status' => 0,'message'=>__('Given Option_id does not exists in records',[],$lang)]);  
                }
                $check_question_option = QuestionOption::where('id',$option_id)->where('question_id',$question_id)->first();
                if($check_question_option == null){
                    return response(['status' => 0,'message'=>__('Invalid Option_id For Current Question',[],$lang)]);  
                }
    
            }
            else if($get_test_info->test_type == 'User_Based' || $get_test_info->test_type == 'User_based' || $get_test_info->test_type == 'user_based'){
                $option_id = null;
                $messages = [
                    'user_answer.required' => __('The User Answer field is required',[],$lang),
                ];
                $validator = Validator::make($request->all(), [
                    'user_answer' => 'required',
                ],$messages);
    
                if($validator->fails()){
                    return response(['status'=>0,'error' => $validator->errors()],500);
                }
                $net_user_answer = $request->user_answer;
            }
            else if($get_test_info->test_type == 'Multiple_CheckBox_Type' || $get_test_info->test_type == 'Multiple_checkBox_type' || $get_test_info->test_type == 'multiple_checkBox_type'){
                $option_id = null;
                $messages = [
                    'multiple_answers.required' => __('The Multiple Answers field is required',[],$lang),
                ];
                $validator = Validator::make($request->all(), [
                    'multiple_answers' => 'required',
                ],$messages);
    
                if($validator->fails()){
                    return response(['status'=>0,'error' => $validator->errors()],500);
                }
                $multiple_answers = $request->multiple_answers;
               
                $filteredArray = array_filter($multiple_answers, function ($value) {
                    return $value !== null;
                });
         
                if($positionNumber == 1){
                if (count($filteredArray) < 10) {
                    return response(['status' => 0,'message'=>__('Please Select At Least 10 From Given Options',[],$lang)]);  
                }
                $response_data = array();
                foreach ($multiple_answers as $key => $value) {
                    $check_questions_options_core = QuestionOption::where('question_id',$question_id)
                    ->where('label',$value)->first();
                         
                    if($lang == 'en'){
                        $response_data[] = [
                            'id'=>$check_questions_options_core->id,
                            'label'=>$value,
                            'type'=>$check_questions_options_core->type,
                            'value'=>$check_questions_options_core->value,
                        ];
                    }
                    else{
                        $response_data[] = [
                            'id'=>$check_questions_options_core->id,
                            'label'=>$value,
                            'type'=>$check_questions_options_core->type,
                            'value'=>$check_questions_options_core->value_ur,
                        ];
                    }
                }
            
                // foreach ($multiple_answers as $key => $value) {
                //     $response_data['Option: '.$key+1] = $value;
                //     }
               
            }
            else if($positionNumber == 2){
                if (count($filteredArray) < 5) {
                    return response(['status' => 0,'message'=>__('Please Select At Least 5 From Given Selected Options',[],$lang)]);  
                }
            }
                // dd($multiple_answers);
          
                $net_user_answer = json_encode($multiple_answers); 
            }

            else if($get_test_info->test_type == 'Multiple_Radio_Type' || $get_test_info->test_type == 'multiple_radio_type' || $get_test_info->test_type == 'Multiple_radio_type'){
                $option_id = null;
                $messages = [
                    'multiple_answers.required' => __('The Multiple Answers field is required',[],$lang),
                ];
                $validator = Validator::make($request->all(), [
                    'multiple_answers' => 'required',
                ],$messages);
    
                if($validator->fails()){
                    return response(['status'=>0,'error' => $validator->errors()],500);
                }
                $multiple_answers = $request->multiple_answers;
               
                $filteredArray = array_filter($multiple_answers, function ($value) {
                    return $value !== null;
                });
                if (count($filteredArray) < 3) {
                    return response(['status' => 0,'message'=>__('Please Select Required Option For Each Three Sides',[],$lang)]);  
                }
                // dd($multiple_answers);
                $net_user_answer = json_encode($multiple_answers); 
            }
            else if($get_test_info->test_type == 'Multiple_Radio_Type_2' || $get_test_info->test_type == 'multiple_radio_type_2' || $get_test_info->test_type == 'Multiple_radio_type_2'){
                $option_id = null;
                $messages = [
                    'multiple_answers.required' => __('The Multiple Answers field is required',[],$lang),
                ];
                $validator = Validator::make($request->all(), [
                    'multiple_answers' => 'required',
                ],$messages);
    
                if($validator->fails()){
                    return response(['status'=>0,'error' => $validator->errors()],500);
                }
                $multiple_answers = $request->multiple_answers;
               
                $filteredArray = array_filter($multiple_answers, function ($value) {
                    return $value !== null;
                });
                if (count($filteredArray) < 5) {
                    return response(['status' => 0,'message'=>__('Please Select Required Option Of Either "Y" OR "N" For Each Five Options',[],$lang)]);  
                }
                // dd($multiple_answers);
                $net_user_answer = json_encode($multiple_answers); 
            }

        

          

     
  
         
         
          
         
            if($test_id != 6 && $test_id != 7){ 
                $NetCheck = 0;
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                // $test = new TestSubmission;
                // $test->test_id = $test_id;
                // $test->user_id =  $user_id;
                // $test->credit_id =  $credit_id;
                // $test->question_id =  $question_id;
                // $test->option_id =  $option_id;
                // $test->user_answer =  $net_user_answer;
                // $test->save();
                }
                else{
                    $NetCheck = 0; 
                    $NetCheckError = __("Given Question Already Has Been Submitted(Line: 808)",[],$lang); 
                    return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500); 
                }
            }
       
            $check_right_answer = QuestionOption::where('id',$option_id)->first();
       
     
          
            $TestCompletion = 0;
            $get_submitted_questions_count =  $check_user_attempt->questions_submitted;
            $get_total_questions_count =  $check_user_attempt->total_questions;
            $get_submitted_questions_count += 1;
          
            // $check_user_attempt->questions_submitted = 15;
            // $check_user_attempt->update();
            // dd($check_user_attempt);
            $isfinished = 0;
            $submit_percentage = null;
    
         
            if($get_total_questions_count == $get_submitted_questions_count){
                $getQuizAcceptedPercentage = Quiz::where('id',$test_id)->first();
                $QuizAcceptedPercentage =  $getQuizAcceptedPercentage->accepted_percentage;
                $submit_percentage = ($get_submitted_questions_count/$get_total_questions_count)*100;
                $submit_percentage = (int)$submit_percentage;
          
                // if($submit_percentage == $QuizAcceptedPercentage){   // FINISHED TEST
                if($submit_percentage == 100){   // FINISHED TEST
                    $isfinished = 1;
                    $check_user_attempt->is_unfinished = 0;
                }
                else{     //UNFINISHED TEST
                    $isfinished = 0;
                    $check_user_attempt->is_unfinished = 1;
                }
                $check_user_attempt->is_complete = 1;
                $TestCompletion = 1;

            }
       
        
        
         
            if($test_id == 1){   // Personality Test
                $NetCheck = 1;
                $IsCorrect = 0; 
                $EES = $check_user_attempt->EES;
                $IES = $check_user_attempt->IES;
                $SES = $check_user_attempt->SES;
                $NES = $check_user_attempt->NES;
                $TES = $check_user_attempt->TES;
                $FES = $check_user_attempt->FES;
                $JES = $check_user_attempt->JES;
                $PES = $check_user_attempt->PES;
                $EI = null;
                $SN = null;
                $TF = null;
                $JP = null;
                $Personality_Report_Type = null;
                if($EES == null){
                    $EES = 0;
                }
                if($IES == null){
                    $IES = 0;
                }
                if($SES == null){
                    $SES = 0;
                }
                if($NES == null){
                    $NES = 0;
                }
                if($TES == null){
                    $TES = 0;
                }
                if($FES == null){
                    $FES = 0;
                }
                if($JES == null){
                    $JES = 0;
                }
                if($PES == null){
                    $PES = 0;
                }
          
                if($get_submitted_questions_count == 1){// Personality Test Question 1
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 2){// Personality Test Question 2
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 3){// Personality Test Question 3
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 4){// Personality Test Question 4
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 5){// Personality Test Question 5
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 6){// Personality Test Question 6
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 7){// Personality Test Question 7
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 8){// Personality Test Question 8
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 9){// Personality Test Question 9
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 10){// Personality Test Question 10
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 11){// Personality Test Question 11
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 12){// Personality Test Question 12
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 13){// Personality Test Question 13
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 14){// Personality Test Question 14
                 
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 15){// Personality Test Question 15
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 16){// Personality Test Question 16
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 17){// Personality Test Question 17
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 18){// Personality Test Question 18
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 19){// Personality Test Question 19
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 20){// Personality Test Question 20
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 21){// Personality Test Question 21
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 22){// Personality Test Question 22
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 23){// Personality Test Question 23
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 24){// Personality Test Question 24
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 25){// Personality Test Question 25
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 26){// Personality Test Question 26
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 27){// Personality Test Question 27
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 28){// Personality Test Question 28
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 29){// Personality Test Question 29
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 30){// Personality Test Question 30
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 31){// Personality Test Question 31
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 32){// Personality Test Question 32
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 33){// Personality Test Question 33
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 34){// Personality Test Question 34
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 35){// Personality Test Question 35
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 36){// Personality Test Question 36
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 37){// Personality Test Question 37
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 38){// Personality Test Question 38
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 39){// Personality Test Question 39
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 40){// Personality Test Question 40
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 41){// Personality Test Question 41
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 42){// Personality Test Question 42
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 43){// Personality Test Question 43
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 44){// Personality Test Question 44
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 45){// Personality Test Question 45
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 46){// Personality Test Question 46
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 47){// Personality Test Question 47
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 48){// Personality Test Question 48
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 49){// Personality Test Question 49
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 50){// Personality Test Question 50
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 51){// Personality Test Question 51
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 52){// Personality Test Question 52
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 53){// Personality Test Question 53
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 54){// Personality Test Question 54
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 55){// Personality Test Question 55
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 56){// Personality Test Question 56
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 57){// Personality Test Question 57
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 58){// Personality Test Question 58
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 59){// Personality Test Question 59
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 60){// Personality Test Question 60
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }
                }
                else if($get_submitted_questions_count == 61){// Personality Test Question 61
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $EES += 1;
                    }
                    else if($optionValue === 'B'){
                        $IES += 1;
                    }
                }
                else if($get_submitted_questions_count == 62){// Personality Test Question 62
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $SES += 1;
                    }
                    else if($optionValue === 'B'){
                        $NES += 1;
                    }
                }
                else if($get_submitted_questions_count == 63){// Personality Test Question 63
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $TES += 1;
                    }
                    else if($optionValue === 'B'){
                        $FES += 1;
                    }
                }
                else if($get_submitted_questions_count == 64){// Personality Test Question 64 Last
                         $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    if($optionValue === 'A'){
                        $JES += 1;
                    }
                    else if($optionValue === 'B'){
                        $PES += 1;
                    }

                   if($EES === 0){
                        $EI = null;
                   }
                   else if($EES >$IES){
                    $EI = 'E';
                    }
                    else if($EES === $IES){
                        $EI = 'A1';
                    }
                    else{
                        $EI = 'I'; 
                    }

                    if($SES > $NES){
                        $SN = 'S';
                   }
                    else if($SES === $NES){
                        $SN = 'A2';
                    }
                    else{
                        $SN = 'N';
                    }
                
                    if($TES > $FES){
                        $TF = 'T';
                   }
                    else if($TES === $FES){
                        $TF = 'A3';
                    }
                    else{
                        $TF = 'F';
                    }

                    if($JES > $PES){
                        $JP = 'J';
                   }
                    else if($JES === $PES){
                        $JP = 'A4';
                    }
                    else{
                        $JP = 'P';
                    }


                    //Reporting Type
                    if($EES === 0 && $IES === 0){
                       $Personality_Report_Type = null; 
                    }
                    else{
                        if($EI === 'A1'){
                            if($SN === 'A2'){
                                $Personality_Report_Type = 'AG'; 
                            }
                            else if($TF === 'A3'){
                                $Personality_Report_Type = 'AG'; 
                            }
                            else{
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    $Personality_Report_Type = 'A1'; 
                                }
                            }
                        }
                        else if($SN === 'A2'){
                            if($TF === 'A3'){
                                $Personality_Report_Type = 'AG'; 
                            }
                            else{
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    $Personality_Report_Type = 'A2'; 
                                }  
                            }
                        }
                        else if($TF === 'A3'){
                            if($JP === 'A4'){
                                $Personality_Report_Type = 'AG'; 
                            }
                            else{
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    $Personality_Report_Type = 'A3';
                                }  
                            }
                        }
                        else{
                            if($JP === 'A4'){
                                $Personality_Report_Type = 'A4'; 
                            }
                            else{
                                $Personality_Report_Type = $EI.$SN.$TF.$JP;
                            }
                        }
                    }



                    $check_user_attempt->submission_percentage = $submit_percentage;
                    if($isfinished){
                        $check_user_attempt->is_unfinished = 0; 
                    }
                    else{
                        $check_user_attempt->is_unfinished = 1; 
                        $EES= null;
                        $IES= null;
                        $SES= null;
                        $NES= null;
                        $TES= null;
                        $FES= null;
                        $JES= null;
                        $PES= null;
                        $EI= null;
                        $SN= null;
                        $TF= null;
                        $JP= null;
                        $Personality_Report_Type= null;
                    }
                }
                else{
                    $NetCheck = 0; 
                    $NetCheckError = __("Something Went Wrong(Line: 1720)",[],$lang); 
                    return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500); 
                }

               

                $check_user_attempt->EES = $EES;
                $check_user_attempt->IES = $IES;
                $check_user_attempt->SES = $SES;
                $check_user_attempt->NES = $NES;
                $check_user_attempt->TES = $TES;
                $check_user_attempt->FES = $FES;
                $check_user_attempt->JES = $JES;
                $check_user_attempt->PES = $PES;
                $check_user_attempt->EI = $EI;
                $check_user_attempt->SN = $SN;
                $check_user_attempt->TF = $TF;
                $check_user_attempt->JP = $JP;
                $check_user_attempt->Personality_Report_Type = $Personality_Report_Type;
            }
            else if($test_id == 2){   // Emotional Test
                $NetCheck = 1;
                $IsCorrect = 0;
                $selfAwareness = $check_user_attempt->self_awareness;
                $selfConfidence = $check_user_attempt->self_confidence;
                $selfControl = $check_user_attempt->self_control;
                $empaty = $check_user_attempt->empaty;
                $motivation = $check_user_attempt->motivation;
                $socialCompetence = $check_user_attempt->social_competence;
                $eiTotal = $check_user_attempt->ei_total;
                $selfAwarenessLevel = null;
                $selfConfidenceLevel = null;
                $selfControlLevel = null;
                $empathyLevel = null;
                $motivationLevel = null;
                $socialCompetenceLevel = null;
                $selfAwarenessPercentage = null;
                $selfConfidencePercentage = null;
                $selfControlPercentage = null;
                $empathyPercentage = null;
                $motivationPercentage = null;
                $socialCompetencePercentage = null;
                $eiLevel = null;
                if($selfConfidence == null){
                    $selfConfidence = 0;
                }
                if($selfControl == null){
                    $selfControl = 0;
                }
                if($empaty == null){
                    $empaty = 0;
                }
                if($motivation == null){
                    $motivation = 0;
                }
                if($socialCompetence == null){
                    $socialCompetence = 0;
                }
                if($eiTotal == null){
                    $eiTotal = 0;
                }
                if($selfAwareness == null){
                    $selfAwareness = 0;
                }
              
                if($get_submitted_questions_count == 1){// Emotional Test Question 1
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfAwareness += $optionValue;
                }
                else if($get_submitted_questions_count == 2){// Emotional Test Question 2
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfConfidence += $optionValue;
                }
                else if($get_submitted_questions_count == 3){// Emotional Test Question 3
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfControl += $optionValue;
                }
                else if($get_submitted_questions_count == 4){// Emotional Test Question 4
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $empaty += $optionValue;
                }
                else if($get_submitted_questions_count == 5){// Emotional Test Question 5
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $motivation += $optionValue;
                }
                else if($get_submitted_questions_count == 6){// Emotional Test Question 6
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $socialCompetence += $optionValue;
                }
                else if($get_submitted_questions_count == 7){// Emotional Test Question 7
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfAwareness += $optionValue;
                }
                else if($get_submitted_questions_count == 8){// Emotional Test Question 8
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfConfidence += $optionValue;
                }
                else if($get_submitted_questions_count == 9){// Emotional Test Question 9
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfControl += $optionValue;
                }
                else if($get_submitted_questions_count == 10){// Emotional Test Question 10
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $empaty += $optionValue;
                }
                else if($get_submitted_questions_count == 11){// Emotional Test Question 11
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $motivation += $optionValue;
                }
                else if($get_submitted_questions_count == 12){// Emotional Test Question 12
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $socialCompetence += $optionValue;
                }
                else if($get_submitted_questions_count == 13){// Emotional Test Question 13
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfAwareness += $optionValue;
                }
                else if($get_submitted_questions_count == 14){// Emotional Test Question 14
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfConfidence += $optionValue;
                }
                else if($get_submitted_questions_count == 15){// Emotional Test Question 15
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfControl += $optionValue;
                }
                else if($get_submitted_questions_count == 16){// Emotional Test Question 16
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $empaty += $optionValue;
                }
                else if($get_submitted_questions_count == 17){// Emotional Test Question 17
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $motivation += $optionValue;
                }
                else if($get_submitted_questions_count == 18){// Emotional Test Question 18
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $socialCompetence += $optionValue;
                }
                else if($get_submitted_questions_count == 19){// Emotional Test Question 19
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfAwareness += $optionValue;
                }
                else if($get_submitted_questions_count == 20){// Emotional Test Question 20
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfConfidence += $optionValue;
                }
                else if($get_submitted_questions_count == 21){// Emotional Test Question 21
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfControl += $optionValue;
                }
                else if($get_submitted_questions_count == 22){// Emotional Test Question 22
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $empaty += $optionValue;
                }
                else if($get_submitted_questions_count == 23){// Emotional Test Question 23
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $motivation += $optionValue;
                }
                else if($get_submitted_questions_count == 24){// Emotional Test Question 24
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $socialCompetence += $optionValue;
                }
                else if($get_submitted_questions_count == 25){// Emotional Test Question 25
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfAwareness += $optionValue;
                }
                else if($get_submitted_questions_count == 26){// Emotional Test Question 26
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfConfidence += $optionValue;
                }
                else if($get_submitted_questions_count == 27){// Emotional Test Question 27
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $selfControl += $optionValue;
                }
                else if($get_submitted_questions_count == 28){// Emotional Test Question 28
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $empaty += $optionValue;
                }
                else if($get_submitted_questions_count == 29){// Emotional Test Question 29
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $motivation += $optionValue;
                }
                else if($get_submitted_questions_count == 30){// Emotional Test Question 30 Last
                    $NetCheck = 1;
                    $IsCorrect = 0; 
                    $optionValue = $check_right_answer->label;
                    $optionValue = (int)$optionValue;
                    $socialCompetence += $optionValue;

                
                   if($selfAwareness < 18){
                        $selfAwarenessLevel = "Low";
                   }
                   else if($selfAwareness < 22){
                    $selfAwarenessLevel = "Medium";
                    }
                    else{
                        $selfAwarenessLevel = "High";
                    }

                    if($selfConfidence < 18){
                        $selfConfidenceLevel = "Low";
                   }
                   else if($selfConfidence < 22){
                    $selfConfidenceLevel = "Medium";
                    }
                    else{
                        $selfConfidenceLevel = "High";
                    }
                
                    if($selfControl < 18){
                        $selfControlLevel = "Low";
                   }
                   else if($selfControl < 22){
                    $selfControlLevel = "Medium";
                    }
                    else{
                        $selfControlLevel = "High";
                    }

                    if($empaty < 18){
                        $empathyLevel = "Low";
                   }
                   else if($empaty < 22){
                    $empathyLevel = "Medium";
                    }
                    else{
                        $empathyLevel = "High";
                    }

                    if($motivation < 18){
                        $motivationLevel = "Low";
                   }
                   else if($motivation < 22){
                    $motivationLevel = "Medium";
                    }
                    else{
                        $motivationLevel = "High";
                    }


                    if($socialCompetence < 18){
                        $socialCompetenceLevel = "Low";
                   }
                   else if($socialCompetence < 22){
                    $socialCompetenceLevel = "Medium";
                    }
                    else{
                        $socialCompetenceLevel = "High";
                    }


                    if($eiTotal < 81){
                        $eiLevel = "Low";
                   }
                   else if($eiTotal < 101){
                    $eiLevel = "Medium";
                    }
                    else{
                        $eiLevel = "High";
                    }


                    $selfAwarenessPercentage = ($selfAwareness/25)*100;
                    $selfConfidencePercentage = ($selfConfidence/25)*100;
                    $selfControlPercentage = ($selfControl/25)*100;
                    $empathyPercentage = ($empaty/25)*100;
                    $motivationPercentage = ($motivation/25)*100;
                    $socialCompetencePercentage = ($socialCompetence/25)*100;



                $check_user_attempt->submission_percentage = $submit_percentage;
                if($isfinished){
                    $check_user_attempt->is_unfinished = 0; 
                }
                else{
                    $check_user_attempt->is_unfinished = 1; 
                    $selfAwareness = null;
                    $selfConfidence = null;
                    $selfControl = null;
                    $empaty = null;
                    $motivation = null;
                    $socialCompetence = null;
                    $eiTotal = null;
                    $selfAwarenessLevel = null;
                    $selfConfidenceLevel = null;
                    $selfControlLevel = null;
                    $empathyLevel = null;
                    $motivationLevel = null;
                    $socialCompetenceLevel = null;
                    $eiLevel = null;
                    $selfAwarenessPercentage = null;
                    $selfConfidencePercentage = null;
                    $selfControlPercentage = null;
                    $empathyPercentage = null;
                    $motivationPercentage = null;
                    $socialCompetencePercentage = null;
                }

                }
                else{
                    $NetCheck = 0; 
                    $NetCheckError = __("Something Went Wrong(Line: 2079)",[],$lang); 
                    return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500); 
                }

               
                $eiTotal = $selfAwareness+$selfConfidence+$selfControl+$empaty+$motivation+$socialCompetence;
                $check_user_attempt->self_awareness = $selfAwareness;
                $check_user_attempt->self_confidence = $selfConfidence;
                $check_user_attempt->self_control = $selfControl;
                $check_user_attempt->empaty = $empaty;
                $check_user_attempt->motivation = $motivation;
                $check_user_attempt->social_competence = $socialCompetence;
                $check_user_attempt->ei_total = $eiTotal;
                $check_user_attempt->self_awareness_level = $selfAwarenessLevel;
                $check_user_attempt->self_confidence_level = $selfConfidenceLevel;
                $check_user_attempt->self_control_level = $selfControlLevel;
                $check_user_attempt->empathy_level = $empathyLevel;
                $check_user_attempt->motivation_level = $motivationLevel;
                $check_user_attempt->social_competence_level = $socialCompetenceLevel;
                $check_user_attempt->ei_level = $eiLevel;
                $check_user_attempt->self_awareness_percent = $selfAwarenessPercentage;
                $check_user_attempt->self_confidence_percent = $selfConfidencePercentage;
                $check_user_attempt->self_control_percent = $selfControlPercentage;
                $check_user_attempt->empaty_percent = $empathyPercentage;
                $check_user_attempt->motivation_percent = $motivationPercentage;
                $check_user_attempt->social_competence_percent = $socialCompetencePercentage;
            }
            else if($test_id == 3){   // Visual Test
                $NetCheck = 1;
                $IsCorrect = 0;
                $vrObtained = $check_user_attempt->vr_obtained;
                $vrTotal = 24;
                $vrReportLevel = null;
                $vrLevel = null;
                $vrPercent = null;
                if($vrObtained == null){
                    $vrObtained = 0;
                }
                if($get_submitted_questions_count == 1){// Visual Test Question 1
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 2){// Visual Test Question 2
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "B"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 3){// Visual Test Question 3
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 4){// Visual Test Question 4
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "E"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 5){// Visual Test Question 5
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 6){// Visual Test Question 6
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 7){// Visual Test Question 7
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 8){// Visual Test Question 8
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 9){// Visual Test Question 9
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 10){// Visual Test Question 10
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 11){// Visual Test Question 11
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "B"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 12){// Visual Test Question 12
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 13){// Visual Test Question 13
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 14){// Visual Test Question 14
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 15){// Visual Test Question 15
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 16){// Visual Test Question 16
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 17){// Visual Test Question 17
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 18){// Visual Test Question 18
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 19){// Visual Test Question 19
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 20){// Visual Test Question 20
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "B"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 21){// Visual Test Question 21
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "D"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 22){// Visual Test Question 22
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 23){// Visual Test Question 23
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "A"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 24){// Visual Test Question 24 Last
                    $NetCheck = 1;
                    $optionLabel = $check_right_answer->label;
                    if($optionLabel === "C"){
                        $vrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }

                   if($vrObtained < 16){
                        $vrReportLevel = "Low";
                   }
                   else if($vrObtained < 18){
                    $vrReportLevel = "Medium";
                    }
                   else if($vrObtained < 20){
                        $vrReportLevel = "High";
                    }
                    else{
                        $vrReportLevel = "Exceptional";
                    }

                    if($vrObtained < 17){
                        $vrLevel = "Medium";
                   }
                   else{
                    $vrLevel = "High";
                    }
                    $vrPercent = ($vrObtained/$vrTotal)*100;


                      $check_user_attempt->submission_percentage = $submit_percentage;
                if($isfinished){
                    $check_user_attempt->is_unfinished = 0; 
                }
                else{
                    $check_user_attempt->is_unfinished = 1; 
                    $vrObtained = null;
                    $vrTotal = null;
                    $vrReportLevel = null;
                    $vrLevel = null;
                    $vrPercent = null;
                }
                }
                else{
                    $NetCheck = 0; 
                    $NetCheckError = __("Something Went Wrong(Line: 2402)",[],$lang); 
                    return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);  
                }

              

                $check_user_attempt->vr_obtained = $vrObtained;
                $check_user_attempt->vr_total = $vrTotal;
                $check_user_attempt->vr_report_level = $vrReportLevel;
                $check_user_attempt->vr_level = $vrLevel;
                $check_user_attempt->vr_percent = $vrPercent;
            }
            else if($test_id == 4){   //FIgure WORK TEST
                    $NetCheck = 1;
                    $IsCorrect = 0;
                    $fwObtained = $check_user_attempt->fw_obtained;
                    $fwTotal = 30;
                    $fwReportLevel = null;
                    $fwLevel = null;
                    $fwPercent = null;
                    if($fwObtained == null){
                        $fwObtained = 0;
                    }
                    if($get_submitted_questions_count == 1){// Figure Test Question 1
                        $NetCheck = 1;
                        if($net_user_answer === "5"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                 
                    else if($get_submitted_questions_count == 2){// Figure Test Question 2
                        $NetCheck = 1;
                        if($net_user_answer === "4"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 3){// Visual Test Question 3
                        $NetCheck = 1;
                        if($net_user_answer === "2"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 4){// Visual Test Question 4
                        $NetCheck = 1;
                        if($net_user_answer === "1.3"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 5){// Visual Test Question 5
                        $NetCheck = 1;
                        if($net_user_answer === "3"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 6){// Visual Test Question 6
                        $NetCheck = 1;
                        if($net_user_answer === "50"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 7){// Figure Test Question 7
                        $NetCheck = 1;
                        if($net_user_answer === "2"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 8){// Figure Test Question 8
                        $NetCheck = 1;
                        if($net_user_answer === "4"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 9){// Figure Test Question 9
                        $NetCheck = 1;
                        if($net_user_answer === "130"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 10){// Figure Test Question 10
                        $NetCheck = 1;
                        if($net_user_answer === "3"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 11){// Figure Test Question 11
                        $NetCheck = 1;
                        if($net_user_answer === "4"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 12){// Figure Test Question 12
                        $NetCheck = 1;
                        if($net_user_answer === "5.27"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 13){// Figure Test Question 13
                        $NetCheck = 1;
                        if($net_user_answer === "13"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 14){// Figure Test Question 14
                        $NetCheck = 1;
                        if($net_user_answer === "0.11"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 15){// Figure Test Question 15
                        $NetCheck = 1;
                        if($net_user_answer === "22.5"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 16){// Figure Test Question 16
                        $NetCheck = 1;
                        if($net_user_answer === "6"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 17){// Figure Test Question 17
                        $NetCheck = 1;
                        if($net_user_answer === "2.89"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 18){// Figure Test Question 18
                        $NetCheck = 1;
                        if($net_user_answer === "0.64"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 19){// Figure Test Question 19
                        $NetCheck = 1;
                        if($net_user_answer === "7.5"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 20){// Figure Test Question 20
                        $NetCheck = 1;
                        if($net_user_answer === "45"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 21){// Figure Test Question 21
                        $NetCheck = 1;
                        if($net_user_answer === "1.0625"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 22){// Figure Test Question 22
                        $NetCheck = 1;
                        if($net_user_answer === "0.0014"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 23){// Figure Test Question 23
                        $NetCheck = 1;
                        if($net_user_answer === "493"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 24){// Figure Test Question 24
                        $NetCheck = 1;
                        if($net_user_answer === "4.9"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 25){// Figure Test Question 25
                        $NetCheck = 1;
                        if($net_user_answer === "0.75"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 26){// Figure Test Question 26
                        $NetCheck = 1;
                        if($net_user_answer === "0.3"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 27){// Figure Test Question 27
                        $NetCheck = 1;
                        if($net_user_answer === "0.25"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 28){// Figure Test Question 28
                        $NetCheck = 1;
                        if($net_user_answer === "8"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 29){// Figure Test Question 29
                        $NetCheck = 1;
                        if($net_user_answer === "400"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
                    }
                    else if($get_submitted_questions_count == 30){// Figure Test Question 30 Last
                        $NetCheck = 1;
                        if($net_user_answer === "315"){
                            $fwObtained += 1;
                            $IsCorrect = 1;
                        }
                        else{
                            $IsCorrect = 0; 
                        }
    
                       if($fwObtained < 16){
                            $fwReportLevel = "Low";
                       }
                       else if($fwObtained < 19){
                        $fwReportLevel = "Medium";
                        }
                       else if($fwObtained < 23){
                            $fwReportLevel = "High";
                        }
                        else{
                            $fwReportLevel = "Exceptional";
                        }
    
                        if($fwObtained < 19){
                            $fwLevel = "Medium";
                       }
                       else{
                        $fwLevel = "High";
                        }
                    $fwPercent = ($fwObtained/$fwTotal)*100;



                     $check_user_attempt->submission_percentage = $submit_percentage;
                    if($isfinished){
                        $check_user_attempt->is_unfinished = 0; 
                    }
                    else{
                        $check_user_attempt->is_unfinished = 1; 
                        $fwObtained = null;
                        $fwTotal = null;
                        $fwReportLevel = null;
                        $fwLevel = null;
                        $fwPercent = null;
                    }
                    }
                    else{
                        $NetCheck = 0; 
                        $NetCheckError = __("Something Went Wrong(Line: 2746)",[],$lang); 
                        return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);   
                    }

                   

                    $check_user_attempt->fw_obtained = $fwObtained;
                    $check_user_attempt->fw_total = $fwTotal;
                    $check_user_attempt->fw_report_level = $fwReportLevel;
                    $check_user_attempt->fw_level = $fwLevel;
                    $check_user_attempt->fw_percent = $fwPercent;
            }
        else if($test_id == 5){   //Numerical TEST
                $NetCheck = 1;
                $IsCorrect = 0;
                $nrObtained = $check_user_attempt->nr_obtained;
                $nrTotal = 20;
                $nrReportLevel = null;
                $nrLevel = null;
                $nrPercent = null;
                if($nrObtained == null){
                    $nrObtained = 0;
                }
                if($get_submitted_questions_count == 1){// Numerical Test Question 1
                    $NetCheck = 1;
                    if($net_user_answer === "3"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
             
                else if($get_submitted_questions_count == 2){// NUMERICAL Test Question 2
                    $NetCheck = 1;
                    if($net_user_answer === "8"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 3){// NUMERICAL Test Question 3
                    $NetCheck = 1;
                    if($net_user_answer === "3"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 4){// NUMERICAL Test Question 4
                    $NetCheck = 1;
                    if($net_user_answer === "16"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 5){// NUMERICAL Test Question 5
                    $NetCheck = 1;
                    if($net_user_answer === "8"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 6){// Numerical Test Question 6
                    $NetCheck = 1;
                    if($net_user_answer === "18"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 7){// Numerical Test Question 7
                    $NetCheck = 1;
                    if($net_user_answer === "12"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 8){// Numerical Test Question 8
                    $NetCheck = 1;
                    if($net_user_answer === "8"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 9){// Numerical Test Question 9
                    $NetCheck = 1;
                    if($net_user_answer === "34"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 10){// Numerical Test Question 10
                    $NetCheck = 1;
                    if($net_user_answer === "19"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 11){// Numerical Test Question 11
                    $NetCheck = 1;
                    if($net_user_answer === "16"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 12){// Numerical Test Question 12
                    $NetCheck = 1;
                    if($net_user_answer === "20"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 13){// Numerical Test Question 13
                    $NetCheck = 1;
                    if($net_user_answer === "10"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 14){// Numerical Test Question 14
                    $NetCheck = 1;
                    if($net_user_answer === "19"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 15){// Numerical Test Question 15
                    $NetCheck = 1;
                    if($net_user_answer === "16"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 16){// Numerical Test Question 16
                    $NetCheck = 1;
                    if($net_user_answer === "9"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 17){// Numerical Test Question 17
                    $NetCheck = 1;
                    if($net_user_answer === "9"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 18){// Numerical Test Question 18
                    $NetCheck = 1;
                    if($net_user_answer === "24"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 19){// Numerical Test Question 19
                    $NetCheck = 1;
                    if($net_user_answer === "5"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                }
                else if($get_submitted_questions_count == 20){// Numerical Test Question 20 Last
                    $NetCheck = 1;
                    if($net_user_answer === "31"){
                        $nrObtained += 1;
                        $IsCorrect = 1;
                    }
                    else{
                        $IsCorrect = 0; 
                    }
                  
                   if($nrObtained < 11){
                        $nrReportLevel = "Low";
                   }
                   else if($nrObtained < 14){
                    $nrReportLevel = "Medium";
                    }
                   else if($nrObtained < 16){
                        $nrReportLevel = "High";
                    }
                    else{
                        $nrReportLevel = "Exceptional";
                    }

                    if($nrObtained < 14){
                        $nrLevel = "Medium";
                   }
                   else{
                    $nrLevel = "High";
                    }
                    $nrPercent = ($nrObtained/$nrTotal)*100;

                     $check_user_attempt->submission_percentage = $submit_percentage;
                if($isfinished){
                    $check_user_attempt->is_unfinished = 0; 
                }
                else{
                    $check_user_attempt->is_unfinished = 1; 
                    $nrObtained = null;
                    $nrTotal = null;
                    $nrReportLevel = null;
                    $nrLevel = null;
                    $nrPercent = null;
                }
                }
                else{
                    $NetCheck = 0; 
                    $NetCheckError = __("Something Went Wrong(Line: 2990)",[],$lang); 
                    return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);   
                }

               

                $check_user_attempt->nr_obtained = $nrObtained;
                $check_user_attempt->nr_total = $nrTotal;
                $check_user_attempt->nr_report_level = $nrReportLevel;
                $check_user_attempt->nr_level = $nrLevel;
                $check_user_attempt->nr_percent = $nrPercent;
        }
    else if($test_id == 6){   //Spatial TEST
        $IsCorrect = 0;
            $NetCheck = 0;
            $spatialObtained = $check_user_attempt->spatial_obtained;
            $spatialTotal = 65;
            $spatialReportLevel = null;
            $spatialLevel = null;
            $spatialPercent = null;
            if($spatialObtained == null){
                $spatialObtained = 0;
            }
            if($get_submitted_questions_count === 1){// Spatial Test Question 1
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 1
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 2
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 3
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 4
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 5
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 2){// Spatial Test Question 2
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 6
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 7
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 8
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 9
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 10
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 3){// Spatial Test Question 3
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 11
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 12
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 13
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 14
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 15
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 4){// Spatial Test Question 4
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 16
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 17
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 18
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 19
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 20
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 5){// Spatial Test Question 5
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 21
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 22
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 23
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 24
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 25
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 6){// Spatial Test Question 6
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 26
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 27
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 28
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 29
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 30
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 7){// Spatial Test Question 7
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 31
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 32
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 33
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 34
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 35
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 8){// Spatial Test Question 8
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 36
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 37
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 38
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 39
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 40
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 9){// Spatial Test Question 9
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 41
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 42
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 43
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 44
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 45
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 10){// Spatial Test Question 10
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 46
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 47
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 48
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 49
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 50
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 11){// Spatial Test Question 11
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 51
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 52
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 53
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 54
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 55
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 12){// Spatial Test Question 12
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 56
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 57
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 58
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 59
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 60
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }
            }
            else if($get_submitted_questions_count === 13){// Spatial Test Question 13 Last
                $submittedArray = json_decode($net_user_answer);
                $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
                if($CheckSubmission == null){
                    $NetCheck = 1;
                foreach ($submittedArray as $key => $sub_ans) {
                    $test_spatial = new TestSubmission;
                    $test_spatial->test_id = $test_id;
                    $test_spatial->user_id =  $user_id;
                    $test_spatial->credit_id =  $credit_id;
                    $test_spatial->question_id =  $question_id;
                    $test_spatial->option_id =  $option_id;
                    $test_spatial->user_answer =  $sub_ans;
                    if($key+1 === 1){   //Question 61
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 2){   //Question 62
                        if($sub_ans === "N" || $sub_ans === "n" || $sub_ans === "نہیں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 3){   //Question 63
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 4){   //Question 64
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                    else if($key+1 === 5){   //Question 65
                        if($sub_ans === "Y" || $sub_ans === "y" || $sub_ans === "ہاں"){
                            $spatialObtained += 1;
                            $test_spatial->is_correct = 1;
                        }
                        else{
                            $test_spatial->is_correct = 0;
                        }
                    }
                       $test_spatial->save();
                }
            }

         
                if($spatialObtained < 34){
                    $spatialReportLevel = "Low";
               }
               else if($spatialObtained < 41){
                $spatialReportLevel = "Medium";
                }
               else if($spatialObtained < 47){
                    $spatialReportLevel = "High";
                }
                else{
                    $spatialReportLevel = "Exceptional";
                }

                if($spatialObtained < 14){
                    $spatialLevel = "Medium";
               }
               else{
                $spatialLevel = "High";
                }
                $spatialPercent = ($spatialObtained/$spatialTotal)*100;

                   $check_user_attempt->submission_percentage = $submit_percentage;
            if($isfinished){
                $check_user_attempt->is_unfinished = 0; 
            }
            else{
                $check_user_attempt->is_unfinished = 1; 
                $spatialObtained = null;
                $spatialTotal = null;
                $spatialReportLevel = null;
                $spatialLevel = null;
                $spatialPercent = null;
            }
            }
         
            $check_user_attempt->spatial_obtained = $spatialObtained;
            $check_user_attempt->spatial_total = $spatialTotal;
            $check_user_attempt->spatial_report_level = $spatialReportLevel;
            $check_user_attempt->spatial_level = $spatialLevel;
            $check_user_attempt->spatial_percent = $spatialPercent;
    }
    else if($test_id == 7){   //3D TEST
        $IsCorrect = 0;
        $NetCheck = 0;
        $threeObtained = $check_user_attempt->three_d_obtained;
        $threeTotal = 30;
        $threeReportLevel = null;
        $threeLevel = null;
        $threePercent = null;
        if($threeObtained == null){
            $threeObtained = 0;
        }
        if($get_submitted_questions_count === 1){// 3D TEST Question 1
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 1
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 2
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 3
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 2){// 3D TEST Question 2
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 4
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 5
                    if($sub_ans === "1"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 6
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 3){// 3D TEST Question 3
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 7
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 8
                    if($sub_ans === "1"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 9
                    if($sub_ans === "1"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 4){// 3D TEST Question 4
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 10
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 11
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 12
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 5){// 3D TEST Question 5
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 13
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 14
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 15
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 6){// 3D TEST Question 6
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 16
                    if($sub_ans === "1"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 17
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 18
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 7){// 3D TEST Question 7
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 19
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 20
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 21
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 8){// 3D TEST Question 8
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 22
                    if($sub_ans === "2"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 23
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 24
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 9){// 3D TEST Question 9
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 25
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 26
                    if($sub_ans === "4"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 27
                    if($sub_ans === "1"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
        }
        elseif($get_submitted_questions_count === 10){// 3D TEST Question 10 LAST
            $submittedArray = json_decode($net_user_answer);
            $CheckSubmission = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
            ->where('credit_id',$credit_id)->where('question_id',$question_id)->first();
            if($CheckSubmission == null){
                $NetCheck = 1;
            foreach ($submittedArray as $key => $sub_ans) {
                $test_three_d = new TestSubmission;
                $test_three_d->test_id = $test_id;
                $test_three_d->user_id =  $user_id;
                $test_three_d->credit_id =  $credit_id;
                $test_three_d->question_id =  $question_id;
                $test_three_d->option_id =  $option_id;
                $test_three_d->user_answer =  $sub_ans;
                if($key+1 === 1){   //Question 28
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 2){   //Question 29
                    if($sub_ans === "3"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                else if($key+1 === 3){   //Question 30
                    if($sub_ans === "5"){
                        $threeObtained += 1;
                        $test_three_d->is_correct = 1;
                    }
                    else{
                        $test_three_d->is_correct = 0;
                    }
                }
                   $test_three_d->save();
            }
        }
      
            if($threeObtained < 16){
                $threeReportLevel = "Low";
           }
           else if($threeObtained < 19){
            $threeReportLevel = "Medium";
            }
           else if($threeObtained < 23){
                $threeReportLevel = "High";
            }
            else{
                $threeReportLevel = "Exceptional";
            }

            if($threeObtained < 19){
                $threeLevel = "Medium";
           }
           else{
            $threeLevel = "High";
            }
            $threePercent = ($threeObtained/$threeTotal)*100;
            $check_user_attempt->submission_percentage = $submit_percentage;
            if($isfinished){
                $check_user_attempt->is_unfinished = 0; 
            }
            else{
                $check_user_attempt->is_unfinished = 1; 
                $threeObtained = null;
                $threeTotal = null;
                $threeReportLevel = null;
                $threeLevel = null;
                $threePercent = null;
            }
        }
        $check_user_attempt->three_d_obtained = $threeObtained;
        $check_user_attempt->three_d_total = $threeTotal;
        $check_user_attempt->three_d_report_level = $threeReportLevel;
        $check_user_attempt->three_d_level = $threeLevel;
        $check_user_attempt->three_d_percent = $threePercent;
     
       
              
    }
    else if($test_id == 8){   // Carrier Test
        $NetCheck = 1;
        $IsCorrect = 0;
        $As = $check_user_attempt->As;
        $Bs = $check_user_attempt->Bs;
        $Cs = $check_user_attempt->Cs;
        $Ds = $check_user_attempt->Ds;
        $Es = $check_user_attempt->Es;
        $Fs = $check_user_attempt->Fs;
        $Gs = $check_user_attempt->Gs;
        $Hs = $check_user_attempt->Hs;
        $Is = $check_user_attempt->Is;
        $Js = $check_user_attempt->Js;
        $Ks = $check_user_attempt->Ks;
        $A = $check_user_attempt->A;
        $B = $check_user_attempt->B;
        $C = $check_user_attempt->C;
        $D = $check_user_attempt->D;
        $E = $check_user_attempt->E;
        $F = $check_user_attempt->F;
        $G = $check_user_attempt->G;
        $H = $check_user_attempt->H;
        $I = $check_user_attempt->I;
        $J = $check_user_attempt->J;
        $K = $check_user_attempt->K;
        if($As == null){
            $As = 0;
        }
        if($Bs == null){
            $Bs = 0;
        }
        if($Cs == null){
            $Cs = 0;
        }
        if($Ds == null){
            $Ds = 0;
        }
        if($Es == null){
            $Es = 0;
        }
        if($Fs == null){
            $Fs = 0;
        }
        if($Gs == null){
            $Gs = 0;
        }
        if($Hs == null){
            $Hs = 0;
        }
        if($Is == null){
            $Is = 0;
        }
        if($Js == null){
            $Js = 0;
        }
        if($Ks == null){
            $Ks = 0;
        }
      
        if($get_submitted_questions_count == 1){// Carrier Test Question 1
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }
            else if($optionValue === 'E'){
                $Es += 1;
            }
        }
        else if($get_submitted_questions_count == 2){// Carrier Test Question 2
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }
            else if($optionValue === 'J'){
                $Js += 1;
            }
        }
        else if($get_submitted_questions_count == 3){// Carrier Test Question 3
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }
            else if($optionValue === 'B'){
                $Bs += 1;
            }
        }
        else if($get_submitted_questions_count == 4){// Carrier Test Question 4
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }
            else if($optionValue === 'C'){
                $Cs += 1;
            }
        }
        else if($get_submitted_questions_count == 5){// Carrier Test Question 5
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'D'){
                $Ds += 1;
            }
            else if($optionValue === 'G'){
                $Gs += 1;
            }
        }
        else if($get_submitted_questions_count == 6){// Carrier Test Question 6
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }
            else if($optionValue === 'A'){
                $As += 1;
            }
        }
        else if($get_submitted_questions_count == 7){// Carrier Test Question 7
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }
            else if($optionValue === 'H'){
                $Hs += 1;
            }
        }
        else if($get_submitted_questions_count == 8){// Carrier Test Question 8
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'E'){
                $Es += 1;
            }
            else if($optionValue === 'G'){
                $Gs += 1;
            }
           
        }
        else if($get_submitted_questions_count == 9){// Carrier Test Question 9
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }
            else if($optionValue === 'D'){
                $Ds += 1;
            }    
        }
        else if($get_submitted_questions_count == 10){// Carrier Test Question 10
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'C'){
                $Cs += 1;
            }
            else if($optionValue === 'D'){
                $Ds += 1;
            }    
        }
        else if($get_submitted_questions_count == 11){// Carrier Test Question 11
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }
            else if($optionValue === 'H'){
                $Hs += 1;
            }    
        }
        else if($get_submitted_questions_count == 12){// Carrier Test Question 12
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }
            else if($optionValue === 'E'){
                $Es += 1;
            }    
        }
        else if($get_submitted_questions_count == 13){// Carrier Test Question 13
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'K'){
                $Ks += 1;
            }
            else if($optionValue === 'G'){
                $Gs += 1;
            }    
        }
        else if($get_submitted_questions_count == 14){// Carrier Test Question 14
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'E'){
                $Es += 1;
            }
            else if($optionValue === 'D'){
                $Ds += 1;
            }    
        }
        else if($get_submitted_questions_count == 15){// Carrier Test Question 15
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }
            else if($optionValue === 'B'){
                $Bs += 1;
            }    
        }
        else if($get_submitted_questions_count == 16){// Carrier Test Question 16
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'C'){
                $Cs += 1;
            }
            else if($optionValue === 'D'){
                $Ds += 1;
            }    
        }
        else if($get_submitted_questions_count == 17){// Carrier Test Question 17
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }
            else if($optionValue === 'I'){
                $Is += 1;
            }    
        }
        else if($get_submitted_questions_count == 18){// Carrier Test Question 18
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'F'){
                $Fs += 1;
            }
            else if($optionValue === 'H'){
                $Hs += 1;
            }    
        }
        else if($get_submitted_questions_count == 19){// Carrier Test Question 19
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }   
            else if($optionValue === 'F'){
                $Fs += 1;
            }  
        }
        else if($get_submitted_questions_count == 20){// Carrier Test Question 20
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'I'){
                $Is += 1;
            }   
            else if($optionValue === 'E'){
                $Es += 1;
            }  
        }
        else if($get_submitted_questions_count == 21){// Carrier Test Question 21
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'C'){
                $Cs += 1;
            }   
            else if($optionValue === 'J'){
                $Js += 1;
            }  
        }
        else if($get_submitted_questions_count == 22){// Carrier Test Question 22
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }   
            else if($optionValue === 'D'){
                $Ds += 1;
            }  
        }
        else if($get_submitted_questions_count == 23){// Carrier Test Question 23
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }   
            else if($optionValue === 'G'){
                $Gs += 1;
            }  
        }
        else if($get_submitted_questions_count == 24){// Carrier Test Question 24
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }   
            else if($optionValue === 'C'){
                $Cs += 1;
            }  
        }
        else if($get_submitted_questions_count == 25){// Carrier Test Question 25
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }   
            else if($optionValue === 'K'){
                $Ks += 1;
            }  
        }
        else if($get_submitted_questions_count == 26){// Carrier Test Question 26
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }   
            else if($optionValue === 'D'){
                $Ds += 1;
            }  
        }
        else if($get_submitted_questions_count == 27){// Carrier Test Question 27
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'C'){
                $Cs += 1;
            }   
            else if($optionValue === 'B'){
                $Bs += 1;
            }  
        }
        else if($get_submitted_questions_count == 28){// Carrier Test Question 28
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }   
            else if($optionValue === 'A'){
                $As += 1;
            }  
        }
        else if($get_submitted_questions_count == 29){// Carrier Test Question 29
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'K'){
                $Ks += 1;
            }   
            else if($optionValue === 'I'){
                $Is += 1;
            }  
        }
        else if($get_submitted_questions_count == 30){// Carrier Test Question 30
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }   
            else if($optionValue === 'E'){
                $Es += 1;
            }  
        }
        else if($get_submitted_questions_count === 31){// Carrier Test Question 31
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'A'){
                $As += 1;
            }   
            else if($optionValue === 'I'){
                $Is += 1;
            }  
        }
        else if($get_submitted_questions_count == 32){// Carrier Test Question 32
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }   
            else if($optionValue === 'F'){
                $Fs += 1;
            }  
        }
        else if($get_submitted_questions_count == 33){// Carrier Test Question 33
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'G'){
                $Gs += 1;
            }   
            else if($optionValue === 'K'){
                $Ks += 1;
            }  
        }
        else if($get_submitted_questions_count == 34){// Carrier Test Question 34
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'D'){
                $Ds += 1;
            }   
            else if($optionValue === 'K'){
                $Ks += 1;
            }  
        }
        else if($get_submitted_questions_count == 35){// Carrier Test Question 35
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'F'){
                $Fs += 1;
            }   
            else if($optionValue === 'E'){
                $Es += 1;
            }  
        }
        else if($get_submitted_questions_count == 36){// Carrier Test Question 36
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }   
            else if($optionValue === 'A'){
                $As += 1;
            }  
        }
        else if($get_submitted_questions_count == 37){// Carrier Test Question 37
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }   
            else if($optionValue === 'A'){
                $As += 1;
            }  
        }
        else if($get_submitted_questions_count == 38){// Carrier Test Question 38
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }   
            else if($optionValue === 'I'){
                $Is += 1;
            }  
        }
        else if($get_submitted_questions_count == 39){// Carrier Test Question 39
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }   
            else if($optionValue === 'D'){
                $Ds += 1;
            }  
        }
        else if($get_submitted_questions_count == 40){// Carrier Test Question 40
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'F'){
                $Fs += 1;
            }  
            else if($optionValue === 'H'){
                $Hs += 1;
            }    
        }
        else if($get_submitted_questions_count == 41){// Carrier Test Question 41
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }  
            else if($optionValue === 'I'){
                $Is += 1;
            }    
        }
        else if($get_submitted_questions_count == 42){// Carrier Test Question 42
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'K'){
                $Ks += 1;
            }    
        }
        else if($get_submitted_questions_count == 43){// Carrier Test Question 43
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'C'){
                $Cs += 1;
            }  
            else if($optionValue === 'F'){
                $Fs += 1;
            }    
        }
        else if($get_submitted_questions_count == 44){// Carrier Test Question 44
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'H'){
                $Hs += 1;
            }  
            else if($optionValue === 'F'){
                $Fs += 1;
            }    
        }
        else if($get_submitted_questions_count == 45){// Carrier Test Question 45
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'I'){
                $Is += 1;
            }  
            else if($optionValue === 'B'){
                $Bs += 1;
            }    
        }
        else if($get_submitted_questions_count == 46){// Carrier Test Question 46
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'K'){
                $Ks += 1;
            }  
            else if($optionValue === 'C'){
                $Cs += 1;
            }    
        }
        else if($get_submitted_questions_count == 47){// Carrier Test Question 47
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'E'){
                $Es += 1;
            }    
        }
        else if($get_submitted_questions_count == 48){// Carrier Test Question 48
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'I'){
                $Is += 1;
            }    
        }
        else if($get_submitted_questions_count == 49){// Carrier Test Question 49
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'K'){
                $Ks += 1;
            }  
            else if($optionValue === 'E'){
                $Es += 1;
            }    
        }
        else if($get_submitted_questions_count == 50){// Carrier Test Question 50
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'F'){
                $Fs += 1;
            }  
            else if($optionValue === 'H'){
                $Hs += 1;
            }    
        }
        else if($get_submitted_questions_count == 51){// Carrier Test Question 51
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'B'){
                $Bs += 1;
            }  
            else if($optionValue === 'C'){
                $Cs += 1;
            }    
        }
        else if($get_submitted_questions_count == 52){// Carrier Test Question 52
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'I'){
                $Is += 1;
            }  
            else if($optionValue === 'K'){
                $Ks += 1;
            }    
        }
        else if($get_submitted_questions_count == 53){// Carrier Test Question 53
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'D'){
                $Ds += 1;
            }  
            else if($optionValue === 'F'){
                $Fs += 1;
            }    
        }
        else if($get_submitted_questions_count == 54){// Carrier Test Question 54
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'D'){
                $Ds += 1;
            }  
            else if($optionValue === 'C'){
                $Cs += 1;
            }    
        }
        else if($get_submitted_questions_count == 55){// Carrier Test Question 55
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'E'){
                $Es += 1;
            }  
            else if($optionValue === 'F'){
                $Fs += 1;
            }    
        }
        else if($get_submitted_questions_count == 56){// Carrier Test Question 56
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'E'){
                $Es += 1;
            }  
            else if($optionValue === 'C'){
                $Cs += 1;
            }    
        }
        else if($get_submitted_questions_count == 57){// Carrier Test Question 57
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'K'){
                $Ks += 1;
            }  
            else if($optionValue === 'I'){
                $Is += 1;
            }    
        }
        else if($get_submitted_questions_count == 58){// Carrier Test Question 58
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'H'){
                $Hs += 1;
            }    
        }
        else if($get_submitted_questions_count == 59){// Carrier Test Question 59
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'I'){
                $Is += 1;
            }    
        }
        
        else if($get_submitted_questions_count == 60){// Carrier Test Question 60 Last
            $IsCorrect = 0; 
            $optionValue = $check_right_answer->label;
            if($optionValue === 'J'){
                $Js += 1;
            }  
            else if($optionValue === 'K'){
                $Ks += 1;
            }    
            $A = $As/11;
            $B = $Bs/11;
            $C = $Cs/11;
            $D = $Ds/11;
            $E = $Es/11;
            $F = $Fs/10;
            $G = $Gs/10;
            $H = $Hs/12;
            $I = $Is/11;
            $J = $Js/11;
            $K = $Ks/11;

            $check_user_attempt->submission_percentage = $submit_percentage;
            if($isfinished){
                $check_user_attempt->is_unfinished = 0; 
            }
            else{
                $check_user_attempt->is_unfinished = 1; 
                $As = null;
                $Bs = null;
                $Cs = null;
                $Ds = null;
                $Es = null;
                $Fs = null;
                $Gs = null;
                $Hs = null;
                $Is = null;
                $Js = null;
                $Ks = null;
                $A = null;
                $B = null;
                $C = null;
                $D = null;
                $E = null;
                $F = null;
                $G = null;
                $H = null;
                $I = null;
                $J = null;
                $K = null;
            }
        }
        else{
            $NetCheck = 0; 
            $NetCheckError = __("Something Went Wrong(Line: 5033)",[],$lang); 
            return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);   
        }
           
        $check_user_attempt->As = $As;
        $check_user_attempt->Bs = $Bs;
        $check_user_attempt->Cs = $Cs;
        $check_user_attempt->Ds = $Ds;
        $check_user_attempt->Es = $Es;
        $check_user_attempt->Fs = $Fs;
        $check_user_attempt->Gs = $Gs;
        $check_user_attempt->Hs = $Hs;
        $check_user_attempt->Is = $Is;
        $check_user_attempt->Js = $Js;
        $check_user_attempt->Ks = $Ks;
        $check_user_attempt->A = $A;
        $check_user_attempt->B = $B;
        $check_user_attempt->C = $C;
        $check_user_attempt->D = $D;
        $check_user_attempt->E = $E;
        $check_user_attempt->F = $F;
        $check_user_attempt->G = $G;
        $check_user_attempt->H = $H;
        $check_user_attempt->I = $I;
        $check_user_attempt->J = $J;
        $check_user_attempt->K = $K;
    }
    else if($test_id == 9){
        $IsCorrect = 0;
        if($get_total_questions_count == $get_submitted_questions_count){
        $check_user_attempt->submission_percentage = $submit_percentage;
            if($isfinished){
                $check_user_attempt->is_unfinished = 0; 
            }
            else{
                $check_user_attempt->is_unfinished = 1; 
            }
        }
        // Core Value Test
   
    }
    else{
        $NetCheck = 0; 
        $NetCheckError = __("Undefined Variable test_id(Line: 4855)",[],$lang); 
        return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);
    }
 
        if($NetCheck){
           
            $check_user_attempt->question_id = $question_id;
            $check_user_attempt->questions_submitted = $get_submitted_questions_count;
            $check_user_attempt->update();
            // dd($IsCorrect);
            if($test_id !== 6 && $test_id !== 7){  // Means tests are not spatial and 3d then it enters in condition
                if($NetCheck){
                    $test = new TestSubmission;
                    $test->test_id = $test_id;
                    $test->user_id =  $user_id;
                    $test->credit_id =  $credit_id;
                    $test->question_id =  $question_id;
                    $test->option_id =  $option_id;
                    $test->user_answer =  $net_user_answer;
                    // $test->save();
                    $test->is_correct = $IsCorrect;
                    $test->save();
                }
            }

            if($get_total_questions_count == $get_submitted_questions_count){
                $check_submit_test_credit = TestCredit::where('test_id',$test_id)->where('credit_id',$credit_id)
                ->where('used',1)->first();
                $check_submit_test_credit->completed = 1;
                if($isfinished){
                    $check_submit_test_credit->finished = 1;
                }
                else{
                    $check_submit_test_credit->finished = 0;
                }
                $check_submit_test_credit->update();
                $isNetWholeCompletedCheck = 0;
                $isNetWholeCompleted = 0;
                $isNetWholeFinishedCheck = 0;
                $isNetWholeFinished = 0;
                $check_submit_test_credit_list = TestCredit::where('credit_id',$credit_id)
                ->get();
                if(!$check_submit_test_credit_list->isEmpty()){
                    $ALLTESTS = Quiz::orderBy('id','DESC')->get();
                    $ALLTESTSCOUNT =  $ALLTESTS->count();
                    $TOTALCOUNT = $check_submit_test_credit_list->count();
                    if($TOTALCOUNT != $ALLTESTSCOUNT){
                        $TOTALCOUNT = $ALLTESTSCOUNT;
                    }
                    foreach ($check_submit_test_credit_list as $key => $creditList) {
                        if($creditList->completed){
                            $isNetWholeCompleted += 1;
                        }
                        if($creditList->finished){
                            $isNetWholeFinished += 1;
                        }
                    }
                    if($TOTALCOUNT == $isNetWholeCompleted){
                        $isNetWholeCompletedCheck = 1;
                    }
                    if($TOTALCOUNT == $isNetWholeFinished){
                        $isNetWholeFinishedCheck = 1;
                    }
                }
                if($isNetWholeCompletedCheck){   //USER Has Completed ALL 9 Tests Whether Passed Or Fail
                    if($isNetWholeFinishedCheck){ //USER Has Fully Attempted ALL 9 Tests Whether Passed Or Fail
                        $check_submit_quiz_credit = QuizCredit::where('id',$credit_id)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 1;
                        $check_submit_quiz_credit->update();


                        /////////////////////////////////////////////////
                        $completeAttempt = new CompleteAttempt;
                        $completeAttempt->user_id = $user_id;
                        $completeAttempt->credit_id = $credit_id;
                        $completeAttempt->status = 1;
                        $completeAttempt->completed_at = Carbon::now();
                        $completeAttempt->created_at = Carbon::now();
                        $completeAttempt->save();
                        /////////////////////////////////////////////////

                        ///////////////////////////////////
                    // $pdfReportData = generateReportData($credit_id);
                    $getUserID = QuizCredit::where('id',$credit_id)->first();
                    $userID = $getUserID->user_id;
                    // $getUserName = EndUser::where('id',$userID)->first();
                    // $userName = $getUserName->name;
                    // $userPhone = $getUserName->phone;
                    // $encryptedCreditId = Crypt::encrypt($credit_id);
                    // $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);

                    // $variables = [
                    //     '1' => $userName,
                    //     '2' => $customURL,
                    // ];
                 
                    // if(env('APP_ENV') == 'local'){
                    //     $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    // }
                    // else{
                    //     $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    // }
                    ///////////////////////////////////
                    }
                    else{ //USER Has Not Fully Attempted ALL 9 Tests Whether Passed Or Fail
                        $check_submit_quiz_credit = QuizCredit::where('id',$credit_id)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 0;
                        $check_submit_quiz_credit->update();
                        ///////////////////////////////////



                          /////////////////////////////////////////////////
                        //   $completeAttempt = new CompleteAttempt;
                        //   $completeAttempt->user_id = $user_id;
                        //   $completeAttempt->credit_id = $credit_id;
                        //   $completeAttempt->status = 0;
                        //   $completeAttempt->completed_at = Carbon::now();
                        //   $completeAttempt->created_at = Carbon::now();
                        //   $completeAttempt->save();
                          /////////////////////////////////////////////////


                        $get_unfininished_test_attempts = TestCredit::where('credit_id',$credit_id)
                        ->where('finished',0)->get();
                        if(!$get_unfininished_test_attempts->isEmpty()){
                            $lang = get_lang($request);
                            foreach ($get_unfininished_test_attempts as $key => $un_attempt) {
                                $unFinishedTestsArray[] = $lang=="en"?$un_attempt->test?->title:$un_attempt->test?->title_ur;
                                $unFinishedTestsString = implode('\n',$unFinishedTestsArray);
                            }
                        }
                        else{
                            $unFinishedTestsArray = array();
                            $unFinishedTestsString = "";
                        }
                      
                    $getUserID = QuizCredit::where('id',$credit_id)->first();
                    $userID = $getUserID->user_id;
                    $getUserName = EndUser::where('id',$userID)->first();
                    $userName = $getUserName->name;
                    $userPhone = $getUserName->phone;
                
                    $variables = [
                     '1' => $userName,
                     '2' => settings('payment_number'),
                     '3' => $unFinishedTestsString,
                    ];
                     if(env('APP_ENV') == 'local'){
                         $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                     }
                     else{
                         $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                     }
                    ///////////////////////////////////
                    }
                    
                } 
            }
        }
        else{
            $NetCheckError = __("Question Not Submitted Something Went Wrong(Line: 4939)",[],$lang); 
            return response(['status' => 0,'message'=>__($NetCheckError,[],$lang)],500);  
        }
         
            if($get_test_info->test_type == 'Multiple_CheckBox_Type' || $get_test_info->test_type == 'Multiple_checkBox_type' || $get_test_info->test_type == 'multiple_checkBox_type'){
                if($positionNumber == 1){
                return response(['status' => 1,'message'=>__('Question Submitted Successfully',[],$lang),'data'=>$response_data],200);  
                }
                else{
                    return response(['status' => 1,'message'=>__('Question Submitted Successfully',[],$lang)],200);   
                }
            }
            else{
                return response(['status' => 1,'message'=>__('Question Submitted Successfully',[],$lang)],200);  
            }
         
        
        } catch (\Throwable $th) {
   
         
            return response(['status' => 0,'message'=>__($th->getMessage(),[],$lang)],500); 
        }
    }




    public function endTestTime(Request $request)
    {
        try {
         
            $TestCompletion = 0;
            $lang = get_lang($request);
            $messages = [
                'attempt_id.required' => __('The Attempt_id field is required',[],$lang),
                'attempt_id.numeric' => __('The Attempt_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'attempt_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
       
            $user_id = Auth::id();
            $attempt_id = $request->attempt_id;
            $get_attempt = TestAttempt::where('id',$attempt_id)->first();
            if($get_attempt == null){
                return response(['status' => 0,'message'=>__('Given Attempt_id does not exists in records',[],$lang)]);      
            }
            $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->first();
            if($check_user_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Attempt For Current User',[],$lang)]);  
            }
            $isComplete = $check_user_attempt->is_complete;
            if($isComplete){    //Test Already Completed Before Timer Ends
                return response(['status' => 1,'message'=>__('Given Test Already Completed Before End Test Time',[],$lang)]);  
            }
            else{
                $testID =  $check_user_attempt->test_id;
                $creditID =  $check_user_attempt->credit_id;
                $testAllowedPercentage =  $check_user_attempt->test->accepted_percentage;
                $testTotalQuestions =  $check_user_attempt->total_questions;
                $testSubmittedQuestions =  $check_user_attempt->questions_submitted;
                $average = ($testSubmittedQuestions/$testTotalQuestions)*100;
                $average = (int)$average;
                // if($average >= $testAllowedPercentage){  // Test Is Finished After End Time
                if($average == 100){  // Test Is Finished After End Time
                    $check_user_attempt->is_complete = 1;
                    $check_user_attempt->is_unfinished = 0;
                    $TestCompletion = 1;
                    $TestFinished = 1;


                    $check_submit_test_credit = TestCredit::where('test_id',$testID)->where('credit_id',$creditID)
                    ->where('used',1)->first();
                    $check_submit_test_credit->completed = 1;
                    if($TestFinished){
                    $check_submit_test_credit->finished = 1;
                    }
                    else{
                    $check_submit_test_credit->finished = 0;
                    }
                    $check_submit_test_credit->update();
                    $isNetWholeCompletedCheck = 0;
                    $isNetWholeCompleted = 0;
                    $isNetWholeFinishedCheck = 0;
                    $isNetWholeFinished = 0;
                    $check_submit_test_credit_list = TestCredit::where('credit_id',$creditID)
                    ->get();
                    if(!$check_submit_test_credit_list->isEmpty()){
                        $ALLTESTS = Quiz::orderBy('id','DESC')->get();
                        $ALLTESTSCOUNT =  $ALLTESTS->count();
                        $TOTALCOUNT = $check_submit_test_credit_list->count();
                        if($TOTALCOUNT != $ALLTESTSCOUNT){
                            $TOTALCOUNT = $ALLTESTSCOUNT;
                        }
                        foreach ($check_submit_test_credit_list as $key => $creditList) {
                            if($creditList->completed){
                                $isNetWholeCompleted += 1;
                            }
                            if($creditList->finished){
                                $isNetWholeFinished += 1;
                            }
                        }
                        if($TOTALCOUNT == $isNetWholeCompleted){
                            $isNetWholeCompletedCheck =1;
                        }
                        if($TOTALCOUNT == $isNetWholeFinished){
                            $isNetWholeFinishedCheck =1;
                        }
                    }
                    if($isNetWholeCompletedCheck){
                        if($isNetWholeFinishedCheck){
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 1;
                        $check_submit_quiz_credit->update();



                          /////////////////////////////////////////////////
                          $checkOLD = CompleteAttempt::where('user_id',$user_id)->where('credit_id',$creditID)->first();
                          if($checkOLD){
                            $checkOLD->user_id = $user_id;
                            $checkOLD->credit_id = $creditID;
                            $checkOLD->status = 1;
                            $checkOLD->completed_at = Carbon::now();
                            $checkOLD->updated_at = Carbon::now();
                            $checkOLD->update();
                          }
                          else{
                            $completeAttempt = new CompleteAttempt;
                            $completeAttempt->user_id = $user_id;
                            $completeAttempt->credit_id = $creditID;
                            $completeAttempt->status = 1;
                            $completeAttempt->completed_at = Carbon::now();
                            $completeAttempt->created_at = Carbon::now();
                            $completeAttempt->save();
                          }
                       
                          /////////////////////////////////////////////////

                          
                            ///////////////////////////////////
                    // $pdfReportData = generateReportData($creditID);
                    $getUserID = QuizCredit::where('id',$creditID)->first();
                    $userID = $getUserID->user_id;
                    // $getUserName = EndUser::where('id',$userID)->first();
                    // $userName = $getUserName->name;
                    // $userPhone = $getUserName->phone;
                    // $encryptedCreditId = Crypt::encrypt($creditID);
                    // $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
                
                    // $variables = [
                    //     '1' => $userName,
                    //     '2' => $customURL,
                    //    ];
                 
                    //     if(env('APP_ENV') == 'local'){
                    //         $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    //     }
                    //     else{
                    //         $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    //     }
                    ///////////////////////////////////
                        }
                        else{
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 0;
                        $check_submit_quiz_credit->update();
                        
                          /////////////////////////////////////////////////
                        //   $checkOLD = CompleteAttempt::where('user_id',$user_id)->where('credit_id',$creditID)->first();
                        //   if($checkOLD){
                        //     $checkOLD->user_id = $user_id;
                        //     $checkOLD->credit_id = $creditID;
                        //     $checkOLD->status = 0;
                        //     $checkOLD->completed_at = Carbon::now();
                        //     $checkOLD->updated_at = Carbon::now();
                        //     $checkOLD->update();
                        //   }
                        //   else{
                        //     $completeAttempt = new CompleteAttempt;
                        //     $completeAttempt->user_id = $user_id;
                        //     $completeAttempt->credit_id = $creditID;
                        //     $completeAttempt->status = 0;
                        //     $completeAttempt->completed_at = Carbon::now();
                        //     $completeAttempt->created_at = Carbon::now();
                        //     $completeAttempt->save();
                        //   }
                       
                          /////////////////////////////////////////////////


                           $get_unfininished_test_attempts = TestCredit::where('credit_id',$creditID)
                        ->where('finished',0)->get();
                        if(!$get_unfininished_test_attempts->isEmpty()){
                            $lang = get_lang($request);
                            foreach ($get_unfininished_test_attempts as $key => $un_attempt) {
                                $unFinishedTestsArray[] = $lang=="en"?$un_attempt->test?->title:$un_attempt->test?->title_ur;
                                $unFinishedTestsString = implode('\n',$unFinishedTestsArray);
                            }
                        }
                        else{
                            $unFinishedTestsArray = array();
                            $unFinishedTestsString = "";
                        }

                            $getUserID = QuizCredit::where('id',$creditID)->first();
                            $userID = $getUserID->user_id;
                            $getUserName = EndUser::where('id',$userID)->first();
                            $userName = $getUserName->name;
                            $userPhone = $getUserName->phone;

                       $variables = [
                        '1' => $userName,
                        '2' => settings('payment_number'),
                        '3' => $unFinishedTestsString,
                       ];
                        if(env('APP_ENV') == 'local'){
                            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                        }
                        else{
                            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                        }
                        }        
                    }
                    if($testID == 1){   //Personality Test
                        $EES = $check_user_attempt->EES;
                        $IES = $check_user_attempt->IES;
                        $SES = $check_user_attempt->SES;
                        $NES = $check_user_attempt->NES;
                        $TES = $check_user_attempt->TES;
                        $FES = $check_user_attempt->FES;
                        $JES = $check_user_attempt->JES;
                        $PES = $check_user_attempt->PES;
                        $EI = null;
                        $SN = null;
                        $TF = null;
                        $JP = null;
                        $Personality_Report_Type = null;
                          
                        if($EES === 0){
                            $EI = null;
                       }
                       else if($EES >$IES){
                        $EI = 'E';
                        }
                        else if($EES === $IES){
                            $EI = 'A1';
                        }
                        else{
                            $EI = 'I'; 
                        }
    
                        if($SES > $NES){
                            $SN = 'S';
                       }
                        else if($SES === $NES){
                            $SN = 'A2';
                        }
                        else{
                            $SN = 'N';
                        }
                    
                        if($TES > $FES){
                            $TF = 'T';
                       }
                        else if($TES === $FES){
                            $TF = 'A3';
                        }
                        else{
                            $TF = 'F';
                        }
    
                        if($JES > $PES){
                            $JP = 'J';
                       }
                        else if($JES === $PES){
                            $JP = 'A4';
                        }
                        else{
                            $JP = 'P';
                        }
    
    
                        //Reporting Type
                        if($EES === 0 && $IES === 0){
                           $Personality_Report_Type = null; 
                        }
                        else{
                            if($EI === 'A1'){
                                if($SN === 'A2'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else if($TF === 'A3'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A1'; 
                                    }
                                }
                            }
                            else if($SN === 'A2'){
                                if($TF === 'A3'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A2'; 
                                    }  
                                }
                            }
                            else if($TF === 'A3'){
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A3';
                                    }  
                                }
                            }
                            else{
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'A4'; 
                                }
                                else{
                                    $Personality_Report_Type = $EI.$SN.$TF.$JP;
                                }
                            }
                        }
                        $check_user_attempt->EES = $EES;
                        $check_user_attempt->IES = $IES;
                        $check_user_attempt->SES = $SES;
                        $check_user_attempt->NES = $NES;
                        $check_user_attempt->TES = $TES;
                        $check_user_attempt->FES = $FES;
                        $check_user_attempt->JES = $JES;
                        $check_user_attempt->PES = $PES;
                        $check_user_attempt->EI = $EI;
                        $check_user_attempt->SN = $SN;
                        $check_user_attempt->TF = $TF;
                        $check_user_attempt->JP = $JP;
                        $check_user_attempt->Personality_Report_Type = $Personality_Report_Type;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 2){   //Emotional Test
                        $selfAwareness = $check_user_attempt->self_awareness;
                        $selfConfidence = $check_user_attempt->self_confidence;
                        $selfControl = $check_user_attempt->self_control;
                        $empaty = $check_user_attempt->empaty;
                        $motivation = $check_user_attempt->motivation;
                        $socialCompetence = $check_user_attempt->social_competence;
                        $eiTotal = $check_user_attempt->ei_total;
                        $selfAwarenessLevel = null;
                        $selfConfidenceLevel = null;
                        $selfControlLevel = null;
                        $empathyLevel = null;
                        $motivationLevel = null;
                        $socialCompetenceLevel = null;
                        $selfAwarenessPercentage = null;
                        $selfConfidencePercentage = null;
                        $selfControlPercentage = null;
                        $empathyPercentage = null;
                        $motivationPercentage = null;
                        $socialCompetencePercentage = null;
                        $eiLevel = null;              
                          
                        if($selfAwareness < 18){
                            $selfAwarenessLevel = "Low";
                       }
                       else if($selfAwareness < 22){
                        $selfAwarenessLevel = "Medium";
                        }
                        else{
                            $selfAwarenessLevel = "High";
                        }
    
                        if($selfConfidence < 18){
                            $selfConfidenceLevel = "Low";
                       }
                       else if($selfConfidence < 22){
                        $selfConfidenceLevel = "Medium";
                        }
                        else{
                            $selfConfidenceLevel = "High";
                        }
                    
                        if($selfControl < 18){
                            $selfControlLevel = "Low";
                       }
                       else if($selfControl < 22){
                        $selfControlLevel = "Medium";
                        }
                        else{
                            $selfControlLevel = "High";
                        }
    
                        if($empaty < 18){
                            $empathyLevel = "Low";
                       }
                       else if($empaty < 22){
                        $empathyLevel = "Medium";
                        }
                        else{
                            $empathyLevel = "High";
                        }
    
                        if($motivation < 18){
                            $motivationLevel = "Low";
                       }
                       else if($motivation < 22){
                        $motivationLevel = "Medium";
                        }
                        else{
                            $motivationLevel = "High";
                        }
    
    
                        if($socialCompetence < 18){
                            $socialCompetenceLevel = "Low";
                       }
                       else if($socialCompetence < 22){
                        $socialCompetenceLevel = "Medium";
                        }
                        else{
                            $socialCompetenceLevel = "High";
                        }
    
    
                        if($eiTotal < 81){
                            $eiLevel = "Low";
                       }
                       else if($eiTotal < 101){
                        $eiLevel = "Medium";
                        }
                        else{
                            $eiLevel = "High";
                        }
    
    
                        $selfAwarenessPercentage = ($selfAwareness/25)*100;
                        $selfConfidencePercentage = ($selfConfidence/25)*100;
                        $selfControlPercentage = ($selfControl/25)*100;
                        $empathyPercentage = ($empaty/25)*100;
                        $motivationPercentage = ($motivation/25)*100;
                        $socialCompetencePercentage = ($socialCompetence/25)*100;
    
                        $eiTotal = $selfAwareness+$selfConfidence+$selfControl+$empaty+$motivation+$socialCompetence;
                        $check_user_attempt->self_awareness = $selfAwareness;
                        $check_user_attempt->self_confidence = $selfConfidence;
                        $check_user_attempt->self_control = $selfControl;
                        $check_user_attempt->empaty = $empaty;
                        $check_user_attempt->motivation = $motivation;
                        $check_user_attempt->social_competence = $socialCompetence;
                        $check_user_attempt->ei_total = $eiTotal;
                        $check_user_attempt->self_awareness_level = $selfAwarenessLevel;
                        $check_user_attempt->self_confidence_level = $selfConfidenceLevel;
                        $check_user_attempt->self_control_level = $selfControlLevel;
                        $check_user_attempt->empathy_level = $empathyLevel;
                        $check_user_attempt->motivation_level = $motivationLevel;
                        $check_user_attempt->social_competence_level = $socialCompetenceLevel;
                        $check_user_attempt->ei_level = $eiLevel;
                        $check_user_attempt->self_awareness_percent = $selfAwarenessPercentage;
                        $check_user_attempt->self_confidence_percent = $selfConfidencePercentage;
                        $check_user_attempt->self_control_percent = $selfControlPercentage;
                        $check_user_attempt->empaty_percent = $empathyPercentage;
                        $check_user_attempt->motivation_percent = $motivationPercentage;
                        $check_user_attempt->social_competence_percent = $socialCompetencePercentage;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 3){   //Visual Test
                        $vrObtained = $check_user_attempt->vr_obtained;
                        $vrTotal = $check_user_attempt->vr_total;
                        $vrReportLevel = null;
                        $vrLevel = null;
                        $vrPercent = null;                  
                          
                        if($vrObtained < 16){
                            $vrReportLevel = "Low";
                       }
                       else if($vrObtained < 18){
                        $vrReportLevel = "Medium";
                        }
                       else if($vrObtained < 20){
                            $vrReportLevel = "High";
                        }
                        else{
                            $vrReportLevel = "Exceptional";
                        }
    
                        if($vrObtained < 17){
                            $vrLevel = "Medium";
                       }
                       else{
                        $vrLevel = "High";
                        }
                        $vrPercent = ($vrObtained/$vrTotal)*100;
                    
                        $check_user_attempt->vr_obtained = $vrObtained;
                        $check_user_attempt->vr_total = $vrTotal;
                        $check_user_attempt->vr_report_level = $vrReportLevel;
                        $check_user_attempt->vr_level = $vrLevel;
                        $check_user_attempt->vr_percent = $vrPercent;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 4){   //Figure Test
                        $fwObtained = $check_user_attempt->fw_obtained;
                        $fwTotal = $check_user_attempt->fw_total;
                        $fwReportLevel = null;
                        $fwLevel = null;
                        $fwPercent = null;                  
                          
                        if($fwObtained < 16){
                            $fwReportLevel = "Low";
                       }
                       else if($fwObtained < 19){
                        $fwReportLevel = "Medium";
                        }
                       else if($fwObtained < 23){
                            $fwReportLevel = "High";
                        }
                        else{
                            $fwReportLevel = "Exceptional";
                        }
    
                        if($fwObtained < 19){
                            $fwLevel = "Medium";
                       }
                       else{
                        $fwLevel = "High";
                        }
                        $fwPercent = ($fwObtained/$fwTotal)*100;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->fw_obtained = $fwObtained;
                        $check_user_attempt->fw_total = $fwTotal;
                        $check_user_attempt->fw_report_level = $fwReportLevel;
                        $check_user_attempt->fw_level = $fwLevel;
                        $check_user_attempt->fw_percent = $fwPercent;
                        $check_user_attempt->update();    
        }
                    else if($testID == 5){   //Numerical Test
                        $nrObtained = $check_user_attempt->nr_obtained;
                        $nrTotal = $check_user_attempt->nr_total;
                        $nrReportLevel = null;
                        $nrLevel = null;
                        $nrPercent = null;                  
                          
                        if($nrObtained < 11){
                            $nrReportLevel = "Low";
                       }
                       else if($nrObtained < 14){
                        $nrReportLevel = "Medium";
                        }
                       else if($nrObtained < 16){
                            $nrReportLevel = "High";
                        }
                        else{
                            $nrReportLevel = "Exceptional";
                        }
    
                        if($nrObtained < 14){
                            $nrLevel = "Medium";
                       }
                       else{
                        $nrLevel = "High";
                        }
                        $nrPercent = ($nrObtained/$nrTotal)*100;

                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->nr_obtained = $nrObtained;
                        $check_user_attempt->nr_total = $nrTotal;
                        $check_user_attempt->nr_report_level = $nrReportLevel;
                        $check_user_attempt->nr_level = $nrLevel;
                        $check_user_attempt->nr_percent = $nrPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 6){   //Spatial Test
                        $spatialObtained = $check_user_attempt->spatial_obtained;
                        $spatialTotal = $check_user_attempt->spatial_total;
                        $spatialReportLevel = null;
                        $spatialLevel = null;
                        $spatialPercent = null;                  
                          
                            if($spatialObtained < 34){
                                    $spatialReportLevel = "Low";
                                }
                            else if($spatialObtained < 41){
                                            $spatialReportLevel = "Medium";
                                 }
                                        else if($spatialObtained < 47){
                                        $spatialReportLevel = "High";
                                    }
                                        else{
                                    $spatialReportLevel = "Exceptional";
                                    }

                                    if($spatialObtained < 14){
                                $spatialLevel = "Medium";
                                    }
                                    else{
                                        $spatialLevel = "High";
                                            }
                                $spatialPercent = ($spatialObtained/$spatialTotal)*100;

                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->spatial_obtained = $spatialObtained;
                        $check_user_attempt->spatial_total = $spatialTotal;
                        $check_user_attempt->spatial_report_level = $spatialReportLevel;
                        $check_user_attempt->spatial_level = $spatialLevel;
                        $check_user_attempt->spatial_percent = $spatialPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 7){   //3D TEST
                        $threeObtained = $check_user_attempt->three_d_obtained;
                        $threeTotal = $check_user_attempt->three_d_total;
                        $threeReportLevel = null;
                        $threeLevel = null;
                        $threePercent = null;                  
                            if($threeObtained < 16){
                                $threeReportLevel = "Low";
                           }
                           else if($threeObtained < 19){
                            $threeReportLevel = "Medium";
                            }
                           else if($threeObtained < 23){
                                $threeReportLevel = "High";
                            }
                            else{
                                $threeReportLevel = "Exceptional";
                            }
                
                            if($threeObtained < 19){
                                $threeLevel = "Medium";
                           }
                           else{
                            $threeLevel = "High";
                            }
                            $threePercent = ($threeObtained/$threeTotal)*100;
                            $check_user_attempt->submission_percentage = $average;
                           
                        $check_user_attempt->three_d_obtained = $threeObtained;
                        $check_user_attempt->three_d_total = $threeTotal;
                        $check_user_attempt->three_d_report_level = $threeReportLevel;
                        $check_user_attempt->three_d_level = $threeLevel;
                        $check_user_attempt->three_d_percent = $threePercent;  
                        $check_user_attempt->update();    
                    }
                    else if($testID == 8){   //CARRIER TEST
                            $As = $check_user_attempt->As;
                            $Bs = $check_user_attempt->Bs;
                            $Cs = $check_user_attempt->Cs;
                            $Ds = $check_user_attempt->Ds;
                            $Es = $check_user_attempt->Es;
                            $Fs = $check_user_attempt->Fs;
                            $Gs = $check_user_attempt->Gs;
                            $Hs = $check_user_attempt->Hs;
                            $Is = $check_user_attempt->Is;
                            $Js = $check_user_attempt->Js;
                            $Ks = $check_user_attempt->Ks;
                            $A = $check_user_attempt->A;
                            $B = $check_user_attempt->B;
                            $C = $check_user_attempt->C;
                            $D = $check_user_attempt->D;
                            $E = $check_user_attempt->E;
                            $F = $check_user_attempt->F;
                            $G = $check_user_attempt->G;
                            $H = $check_user_attempt->H;
                            $I = $check_user_attempt->I;
                            $J = $check_user_attempt->J;
                            $K = $check_user_attempt->K;             
                            $A = $As/11;
                            $B = $Bs/11;
                            $C = $Cs/11;
                            $D = $Ds/11;
                            $E = $Es/11;
                            $F = $Fs/10;
                            $G = $Gs/10;
                            $H = $Hs/12;
                            $I = $Is/11;
                            $J = $Js/11;
                            $K = $Ks/11;
                    
                            $check_user_attempt->As = $As;
                            $check_user_attempt->Bs = $Bs;
                            $check_user_attempt->Cs = $Cs;
                            $check_user_attempt->Ds = $Ds;
                            $check_user_attempt->Es = $Es;
                            $check_user_attempt->Fs = $Fs;
                            $check_user_attempt->Gs = $Gs;
                            $check_user_attempt->Hs = $Hs;
                            $check_user_attempt->Is = $Is;
                            $check_user_attempt->Js = $Js;
                            $check_user_attempt->Ks = $Ks;
                            $check_user_attempt->A = $A;
                            $check_user_attempt->B = $B;
                            $check_user_attempt->C = $C;
                            $check_user_attempt->D = $D;
                            $check_user_attempt->E = $E;
                            $check_user_attempt->F = $F;
                            $check_user_attempt->G = $G;
                            $check_user_attempt->H = $H;
                            $check_user_attempt->I = $I;
                            $check_user_attempt->J = $J;
                            $check_user_attempt->K = $K;
                            $check_user_attempt->submission_percentage = $average;
                            $check_user_attempt->update();    
                    }
                    elseif($testID == 9){   //CORE TEST
                        $check_user_attempt->submission_percentage = $average;      
                        $check_user_attempt->update();    
                    }
                }
                else{   // Test Is UnFinished After End Time
                    $check_user_attempt->is_complete = 1;
                    $check_user_attempt->is_unfinished = 1;
                    $TestCompletion = 1;
                    $TestFinished = 0;








                    $check_submit_test_credit = TestCredit::where('test_id',$testID)->where('credit_id',$creditID)
                    ->where('used',1)->first();
                    $check_submit_test_credit->completed = 1;
                    if($TestFinished){
                    $check_submit_test_credit->finished = 1;
                    }
                    else{
                    $check_submit_test_credit->finished = 0;
                    }
                    $check_submit_test_credit->update();
                    $isNetWholeCompletedCheck = 0;
                    $isNetWholeCompleted = 0;
                    $isNetWholeFinishedCheck = 0;
                    $isNetWholeFinished = 0;
                    $check_submit_test_credit_list = TestCredit::where('credit_id',$creditID)
                    ->get();
                    if(!$check_submit_test_credit_list->isEmpty()){
                        $ALLTESTS = Quiz::orderBy('id','DESC')->get();
                        $ALLTESTSCOUNT =  $ALLTESTS->count();
                        $TOTALCOUNT = $check_submit_test_credit_list->count();
                        if($TOTALCOUNT != $ALLTESTSCOUNT){
                            $TOTALCOUNT = $ALLTESTSCOUNT;
                        }
                        foreach ($check_submit_test_credit_list as $key => $creditList) {
                            if($creditList->completed){
                                $isNetWholeCompleted += 1;
                            }
                            if($creditList->finished){
                                $isNetWholeFinished += 1;
                            }
                        }
                        if($TOTALCOUNT == $isNetWholeCompleted){
                            $isNetWholeCompletedCheck =1;
                        }
                        if($TOTALCOUNT == $isNetWholeFinished){
                            $isNetWholeFinishedCheck =1;
                        }
                    }
                    if($isNetWholeCompletedCheck){
                        if($isNetWholeFinishedCheck){
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 1;
                        $check_submit_quiz_credit->update();


                          /////////////////////////////////////////////////
                          $checkOLD = CompleteAttempt::where('user_id',$user_id)->where('credit_id',$creditID)->first();
                          if($checkOLD){
                            $checkOLD->user_id = $user_id;
                            $checkOLD->credit_id = $creditID;
                            $checkOLD->status = 1;
                            $checkOLD->completed_at = Carbon::now();
                            $checkOLD->updated_at = Carbon::now();
                            $checkOLD->update();
                          }
                          else{
                            $completeAttempt = new CompleteAttempt;
                            $completeAttempt->user_id = $user_id;
                            $completeAttempt->credit_id = $creditID;
                            $completeAttempt->status = 1;
                            $completeAttempt->completed_at = Carbon::now();
                            $completeAttempt->created_at = Carbon::now();
                            $completeAttempt->save();
                          }
                       
                          /////////////////////////////////////////////////


                            ///////////////////////////////////
                    // $pdfReportData = generateReportData($creditID);
                    $getUserID = QuizCredit::where('id',$creditID)->first();
                    $userID = $getUserID->user_id;
                    // $getUserName = EndUser::where('id',$userID)->first();
                    // $userName = $getUserName->name;
                    // $userPhone = $getUserName->phone;
                    // $encryptedCreditId = Crypt::encrypt($creditID);
                    // $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
                

                    // $variables = [
                    //     '1' => $userName,
                    //     '2' => $customURL,
                    //    ];
                 
                    //     if(env('APP_ENV') == 'local'){
                    //         $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    //     }
                    //     else{
                    //         $response_one = send_whatsapp_message_for_report($userPhone, "HX158dd803d65de15fd4764e346edb9288", $variables);
                    //     }
                    ///////////////////////////////////
                        }
                        else{
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->finished = 0;
                        $check_submit_quiz_credit->update();



                          /////////////////////////////////////////////////
                        //   $checkOLD = CompleteAttempt::where('user_id',$user_id)->where('credit_id',$creditID)->first();
                        //   if($checkOLD){
                        //     $checkOLD->user_id = $user_id;
                        //     $checkOLD->credit_id = $creditID;
                        //     $checkOLD->status = 0;
                        //     $checkOLD->completed_at = Carbon::now();
                        //     $checkOLD->updated_at = Carbon::now();
                        //     $checkOLD->update();
                        //   }
                        //   else{
                        //     $completeAttempt = new CompleteAttempt;
                        //     $completeAttempt->user_id = $user_id;
                        //     $completeAttempt->credit_id = $creditID;
                        //     $completeAttempt->status = 0;
                        //     $completeAttempt->completed_at = Carbon::now();
                        //     $completeAttempt->created_at = Carbon::now();
                        //     $completeAttempt->save();
                        //   }
                       
                          /////////////////////////////////////////////////


                        
                           $get_unfininished_test_attempts = TestCredit::where('credit_id',$creditID)
                        ->where('finished',0)->get();
                        if(!$get_unfininished_test_attempts->isEmpty()){
                            $lang = get_lang($request);
                            foreach ($get_unfininished_test_attempts as $key => $un_attempt) {
                                $unFinishedTestsArray[] = $lang=="en"?$un_attempt->test?->title:$un_attempt->test?->title_ur;
                                $unFinishedTestsString = implode('\n',$unFinishedTestsArray);
                            }
                        }
                        else{
                            $unFinishedTestsArray = array();
                            $unFinishedTestsString = "";
                        }

                            $getUserID = QuizCredit::where('id',$creditID)->first();
                            $userID = $getUserID->user_id;
                            $getUserName = EndUser::where('id',$userID)->first();
                            $userName = $getUserName->name;
                            $userPhone = $getUserName->phone;

                            $variables = [
                                '1' => $userName,
                                '2' => settings('payment_number'),
                                '3' => $unFinishedTestsString,
                               ];
                 
                        if(env('APP_ENV') == 'local'){
                            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                        }
                        else{
                            $response_one = send_whatsapp_message_for_report($userPhone, "HX4ec81ba8221898774a63bf8ffc867bba", $variables);
                        }
                        }        
                    }
                    if($testID == 1){   //Personality Test
                        $EES = $check_user_attempt->EES;
                        $IES = $check_user_attempt->IES;
                        $SES = $check_user_attempt->SES;
                        $NES = $check_user_attempt->NES;
                        $TES = $check_user_attempt->TES;
                        $FES = $check_user_attempt->FES;
                        $JES = $check_user_attempt->JES;
                        $PES = $check_user_attempt->PES;
                        $EI = null;
                        $SN = null;
                        $TF = null;
                        $JP = null;
                        $Personality_Report_Type = null;
                         
    
    
                        $check_user_attempt->EES = $EES;
                        $check_user_attempt->IES = $IES;
                        $check_user_attempt->SES = $SES;
                        $check_user_attempt->NES = $NES;
                        $check_user_attempt->TES = $TES;
                        $check_user_attempt->FES = $FES;
                        $check_user_attempt->JES = $JES;
                        $check_user_attempt->PES = $PES;
                        $check_user_attempt->EI = $EI;
                        $check_user_attempt->SN = $SN;
                        $check_user_attempt->TF = $TF;
                        $check_user_attempt->JP = $JP;
                        $check_user_attempt->Personality_Report_Type = $Personality_Report_Type;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 2){   //Emotional Test
                        $selfAwareness = $check_user_attempt->self_awareness;
                        $selfConfidence = $check_user_attempt->self_confidence;
                        $selfControl = $check_user_attempt->self_control;
                        $empaty = $check_user_attempt->empaty;
                        $motivation = $check_user_attempt->motivation;
                        $socialCompetence = $check_user_attempt->social_competence;
                        $eiTotal = $check_user_attempt->ei_total;
                        $selfAwarenessLevel = null;
                        $selfConfidenceLevel = null;
                        $selfControlLevel = null;
                        $empathyLevel = null;
                        $motivationLevel = null;
                        $socialCompetenceLevel = null;
                        $selfAwarenessPercentage = null;
                        $selfConfidencePercentage = null;
                        $selfControlPercentage = null;
                        $empathyPercentage = null;
                        $motivationPercentage = null;
                        $socialCompetencePercentage = null;
                        $eiLevel = null;              

                        $eiTotal = $selfAwareness+$selfConfidence+$selfControl+$empaty+$motivation+$socialCompetence;
                        $check_user_attempt->self_awareness = $selfAwareness;
                        $check_user_attempt->self_confidence = $selfConfidence;
                        $check_user_attempt->self_control = $selfControl;
                        $check_user_attempt->empaty = $empaty;
                        $check_user_attempt->motivation = $motivation;
                        $check_user_attempt->social_competence = $socialCompetence;
                        $check_user_attempt->ei_total = $eiTotal;
                        $check_user_attempt->self_awareness_level = $selfAwarenessLevel;
                        $check_user_attempt->self_confidence_level = $selfConfidenceLevel;
                        $check_user_attempt->self_control_level = $selfControlLevel;
                        $check_user_attempt->empathy_level = $empathyLevel;
                        $check_user_attempt->motivation_level = $motivationLevel;
                        $check_user_attempt->social_competence_level = $socialCompetenceLevel;
                        $check_user_attempt->ei_level = $eiLevel;
                        $check_user_attempt->self_awareness_percent = $selfAwarenessPercentage;
                        $check_user_attempt->self_confidence_percent = $selfConfidencePercentage;
                        $check_user_attempt->self_control_percent = $selfControlPercentage;
                        $check_user_attempt->empaty_percent = $empathyPercentage;
                        $check_user_attempt->motivation_percent = $motivationPercentage;
                        $check_user_attempt->social_competence_percent = $socialCompetencePercentage;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 3){   //Visual Test
                        $vrObtained = $check_user_attempt->vr_obtained;
                        $vrTotal = $check_user_attempt->vr_total;
                        $vrReportLevel = null;
                        $vrLevel = null;
                        $vrPercent = null;                  
                          
                        $check_user_attempt->vr_obtained = $vrObtained;
                        $check_user_attempt->vr_total = $vrTotal;
                        $check_user_attempt->vr_report_level = $vrReportLevel;
                        $check_user_attempt->vr_level = $vrLevel;
                        $check_user_attempt->vr_percent = $vrPercent;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 4){   //Figure Test
                        $fwObtained = $check_user_attempt->fw_obtained;
                        $fwTotal = $check_user_attempt->fw_total;
                        $fwReportLevel = null;
                        $fwLevel = null;
                        $fwPercent = null;                  
                          
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->fw_obtained = $fwObtained;
                        $check_user_attempt->fw_total = $fwTotal;
                        $check_user_attempt->fw_report_level = $fwReportLevel;
                        $check_user_attempt->fw_level = $fwLevel;
                        $check_user_attempt->fw_percent = $fwPercent;
                        $check_user_attempt->update();    
        }
                    else if($testID == 5){   //Numerical Test
                        $nrObtained = $check_user_attempt->nr_obtained;
                        $nrTotal = $check_user_attempt->nr_total;
                        $nrReportLevel = null;
                        $nrLevel = null;
                        $nrPercent = null;                  
                          
                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->nr_obtained = $nrObtained;
                        $check_user_attempt->nr_total = $nrTotal;
                        $check_user_attempt->nr_report_level = $nrReportLevel;
                        $check_user_attempt->nr_level = $nrLevel;
                        $check_user_attempt->nr_percent = $nrPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 6){   //Spatial Test
                        $spatialObtained = $check_user_attempt->spatial_obtained;
                        $spatialTotal = $check_user_attempt->spatial_total;
                        $spatialReportLevel = null;
                        $spatialLevel = null;
                        $spatialPercent = null;    
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->spatial_obtained = $spatialObtained;
                        $check_user_attempt->spatial_total = $spatialTotal;
                        $check_user_attempt->spatial_report_level = $spatialReportLevel;
                        $check_user_attempt->spatial_level = $spatialLevel;
                        $check_user_attempt->spatial_percent = $spatialPercent;  
                        $check_user_attempt->update();    
                    }  
                    elseif($testID == 7){   //3D TEST
                     
                        $threeObtained = $check_user_attempt->three_d_obtained;
                        $threeTotal = $check_user_attempt->three_d_total;
                        $threeReportLevel = null;
                        $threeLevel = null;
                        $threePercent = null;                  
                            $check_user_attempt->submission_percentage = $average;     
                        $check_user_attempt->three_d_obtained = $threeObtained;
                        $check_user_attempt->three_d_total = $threeTotal;
                        $check_user_attempt->three_d_report_level = $threeReportLevel;
                        $check_user_attempt->three_d_level = $threeLevel;
                        $check_user_attempt->three_d_percent = $threePercent;  
                    
                        $check_user_attempt->update();    
                    }
                    else if($testID == 8){   //CARRIER TEST
                        $As = $check_user_attempt->As;
                        $Bs = $check_user_attempt->Bs;
                        $Cs = $check_user_attempt->Cs;
                        $Ds = $check_user_attempt->Ds;
                        $Es = $check_user_attempt->Es;
                        $Fs = $check_user_attempt->Fs;
                        $Gs = $check_user_attempt->Gs;
                        $Hs = $check_user_attempt->Hs;
                        $Is = $check_user_attempt->Is;
                        $Js = $check_user_attempt->Js;
                        $Ks = $check_user_attempt->Ks;
                        $A = $check_user_attempt->A;
                        $B = $check_user_attempt->B;
                        $C = $check_user_attempt->C;
                        $D = $check_user_attempt->D;
                        $E = $check_user_attempt->E;
                        $F = $check_user_attempt->F;
                        $G = $check_user_attempt->G;
                        $H = $check_user_attempt->H;
                        $I = $check_user_attempt->I;
                        $J = $check_user_attempt->J;
                        $K = $check_user_attempt->K;             

                        $check_user_attempt->As = $As;
                        $check_user_attempt->Bs = $Bs;
                        $check_user_attempt->Cs = $Cs;
                        $check_user_attempt->Ds = $Ds;
                        $check_user_attempt->Es = $Es;
                        $check_user_attempt->Fs = $Fs;
                        $check_user_attempt->Gs = $Gs;
                        $check_user_attempt->Hs = $Hs;
                        $check_user_attempt->Is = $Is;
                        $check_user_attempt->Js = $Js;
                        $check_user_attempt->Ks = $Ks;
                        $check_user_attempt->A = $A;
                        $check_user_attempt->B = $B;
                        $check_user_attempt->C = $C;
                        $check_user_attempt->D = $D;
                        $check_user_attempt->E = $E;
                        $check_user_attempt->F = $F;
                        $check_user_attempt->G = $G;
                        $check_user_attempt->H = $H;
                        $check_user_attempt->I = $I;
                        $check_user_attempt->J = $J;
                        $check_user_attempt->K = $K;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
                }
                elseif($testID == 9){   //CORE TEST
                    $check_user_attempt->submission_percentage = $average;      
                    $check_user_attempt->update();    
                }

                }
             
                return response(['status' => 1,'message'=>__('Test Time Ended.',[],$lang)]);  
            }
          
        }
        catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }

    }



    public function testAttemptCheck($attempt_id)
    {
        try {
         
            $TestCompletion = 0;
            $user_id = Auth::id();
            $get_attempt = TestAttempt::where('id',$attempt_id)->first();
            if($get_attempt == null){
                return response(['status' => 0,'message'=>__('Given Attempt_id does not exists in records',[])]);      
            }
            $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->first();
            if($check_user_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Attempt For Current User',[])]);  
            }
            $isComplete = $check_user_attempt->is_complete;
       
            if($isComplete && $check_user_attempt->submission_percentage){    //Test Already Completed Before Timer Ends
                return response(['status' => 1,'message'=>__('Given Test Already Completed Before End Test Time',[])]);  
            }
            else{
             
                $testID =  $check_user_attempt->test_id;
                $creditID =  $check_user_attempt->credit_id;
                $testAllowedPercentage =  $check_user_attempt->test->accepted_percentage;
                $testTotalQuestions =  $check_user_attempt->total_questions;
                $testSubmittedQuestions =  $check_user_attempt->questions_submitted;
                $average = ($testSubmittedQuestions/$testTotalQuestions)*100;
                $average = (int)$average;
             
                if($average >= $testAllowedPercentage){  // Test Is Finished After End Time
                
                    $check_user_attempt->is_complete = 1;
                    $check_user_attempt->is_unfinished = 0;
                    $TestCompletion = 1;
                    $check_submit_test_credit = TestCredit::where('test_id',$testID)->where('credit_id',$creditID)
                    ->where('used',1)->first();
                    $check_submit_test_credit->completed = 1;
                    $check_submit_test_credit->update();
                    $isNetWholeCompletedCheck = 0;
                    $isNetWholeCompleted = 0;
                    $check_submit_test_credit_list = TestCredit::where('credit_id',$creditID)
                    ->get();
                    if(!$check_submit_test_credit_list->isEmpty()){
                        $TOTALCOUNT = $check_submit_test_credit_list->count();
                        foreach ($check_submit_test_credit_list as $key => $creditList) {
                            if($creditList->completed){
                                $isNetWholeCompleted += 1;
                            }
                        }
                        if($TOTALCOUNT == $isNetWholeCompleted){
                            $isNetWholeCompletedCheck =1;
                        }
                    }
                    if($isNetWholeCompletedCheck){
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->update();
                    }
                 
                    if($testID == 1){   //Personality Test
                        $EES = $check_user_attempt->EES;
                        $IES = $check_user_attempt->IES;
                        $SES = $check_user_attempt->SES;
                        $NES = $check_user_attempt->NES;
                        $TES = $check_user_attempt->TES;
                        $FES = $check_user_attempt->FES;
                        $JES = $check_user_attempt->JES;
                        $PES = $check_user_attempt->PES;
                        $EI = null;
                        $SN = null;
                        $TF = null;
                        $JP = null;
                        $Personality_Report_Type = null;
                          
                        if($EES === 0){
                            $EI = null;
                       }
                       else if($EES >$IES){
                        $EI = 'E';
                        }
                        else if($EES === $IES){
                            $EI = 'A1';
                        }
                        else{
                            $EI = 'I'; 
                        }
    
                        if($SES > $NES){
                            $SN = 'S';
                       }
                        else if($SES === $NES){
                            $SN = 'A2';
                        }
                        else{
                            $SN = 'N';
                        }
                    
                        if($TES > $FES){
                            $TF = 'T';
                       }
                        else if($TES === $FES){
                            $TF = 'A3';
                        }
                        else{
                            $TF = 'F';
                        }
    
                        if($JES > $PES){
                            $JP = 'J';
                       }
                        else if($JES === $PES){
                            $JP = 'A4';
                        }
                        else{
                            $JP = 'P';
                        }
    
    
                        //Reporting Type
                        if($EES === 0 && $IES === 0){
                           $Personality_Report_Type = null; 
                        }
                        else{
                            if($EI === 'A1'){
                                if($SN === 'A2'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else if($TF === 'A3'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A1'; 
                                    }
                                }
                            }
                            else if($SN === 'A2'){
                                if($TF === 'A3'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A2'; 
                                    }  
                                }
                            }
                            else if($TF === 'A3'){
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'AG'; 
                                }
                                else{
                                    if($JP === 'A4'){
                                        $Personality_Report_Type = 'AG'; 
                                    }
                                    else{
                                        $Personality_Report_Type = 'A3';
                                    }  
                                }
                            }
                            else{
                                if($JP === 'A4'){
                                    $Personality_Report_Type = 'A4'; 
                                }
                                else{
                                    $Personality_Report_Type = $EI.$SN.$TF.$JP;
                                }
                            }
                        }
                        $check_user_attempt->EES = $EES;
                        $check_user_attempt->IES = $IES;
                        $check_user_attempt->SES = $SES;
                        $check_user_attempt->NES = $NES;
                        $check_user_attempt->TES = $TES;
                        $check_user_attempt->FES = $FES;
                        $check_user_attempt->JES = $JES;
                        $check_user_attempt->PES = $PES;
                        $check_user_attempt->EI = $EI;
                        $check_user_attempt->SN = $SN;
                        $check_user_attempt->TF = $TF;
                        $check_user_attempt->JP = $JP;
                        $check_user_attempt->Personality_Report_Type = $Personality_Report_Type;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 2){   //Emotional Test
                        $selfAwareness = $check_user_attempt->self_awareness;
                        $selfConfidence = $check_user_attempt->self_confidence;
                        $selfControl = $check_user_attempt->self_control;
                        $empaty = $check_user_attempt->empaty;
                        $motivation = $check_user_attempt->motivation;
                        $socialCompetence = $check_user_attempt->social_competence;
                        $eiTotal = $check_user_attempt->ei_total;
                        $selfAwarenessLevel = null;
                        $selfConfidenceLevel = null;
                        $selfControlLevel = null;
                        $empathyLevel = null;
                        $motivationLevel = null;
                        $socialCompetenceLevel = null;
                        $selfAwarenessPercentage = null;
                        $selfConfidencePercentage = null;
                        $selfControlPercentage = null;
                        $empathyPercentage = null;
                        $motivationPercentage = null;
                        $socialCompetencePercentage = null;
                        $eiLevel = null;              
                          
                        if($selfAwareness < 18){
                            $selfAwarenessLevel = "Low";
                       }
                       else if($selfAwareness < 22){
                        $selfAwarenessLevel = "Medium";
                        }
                        else{
                            $selfAwarenessLevel = "High";
                        }
    
                        if($selfConfidence < 18){
                            $selfConfidenceLevel = "Low";
                       }
                       else if($selfConfidence < 22){
                        $selfConfidenceLevel = "Medium";
                        }
                        else{
                            $selfConfidenceLevel = "High";
                        }
                    
                        if($selfControl < 18){
                            $selfControlLevel = "Low";
                       }
                       else if($selfControl < 22){
                        $selfControlLevel = "Medium";
                        }
                        else{
                            $selfControlLevel = "High";
                        }
    
                        if($empaty < 18){
                            $empathyLevel = "Low";
                       }
                       else if($empaty < 22){
                        $empathyLevel = "Medium";
                        }
                        else{
                            $empathyLevel = "High";
                        }
    
                        if($motivation < 18){
                            $motivationLevel = "Low";
                       }
                       else if($motivation < 22){
                        $motivationLevel = "Medium";
                        }
                        else{
                            $motivationLevel = "High";
                        }
    
    
                        if($socialCompetence < 18){
                            $socialCompetenceLevel = "Low";
                       }
                       else if($socialCompetence < 22){
                        $socialCompetenceLevel = "Medium";
                        }
                        else{
                            $socialCompetenceLevel = "High";
                        }
    
    
                        if($eiTotal < 81){
                            $eiLevel = "Low";
                       }
                       else if($eiTotal < 101){
                        $eiLevel = "Medium";
                        }
                        else{
                            $eiLevel = "High";
                        }
    
    
                        $selfAwarenessPercentage = ($selfAwareness/25)*100;
                        $selfConfidencePercentage = ($selfConfidence/25)*100;
                        $selfControlPercentage = ($selfControl/25)*100;
                        $empathyPercentage = ($empaty/25)*100;
                        $motivationPercentage = ($motivation/25)*100;
                        $socialCompetencePercentage = ($socialCompetence/25)*100;
    
                        $eiTotal = $selfAwareness+$selfConfidence+$selfControl+$empaty+$motivation+$socialCompetence;
                        $check_user_attempt->self_awareness = $selfAwareness;
                        $check_user_attempt->self_confidence = $selfConfidence;
                        $check_user_attempt->self_control = $selfControl;
                        $check_user_attempt->empaty = $empaty;
                        $check_user_attempt->motivation = $motivation;
                        $check_user_attempt->social_competence = $socialCompetence;
                        $check_user_attempt->ei_total = $eiTotal;
                        $check_user_attempt->self_awareness_level = $selfAwarenessLevel;
                        $check_user_attempt->self_confidence_level = $selfConfidenceLevel;
                        $check_user_attempt->self_control_level = $selfControlLevel;
                        $check_user_attempt->empathy_level = $empathyLevel;
                        $check_user_attempt->motivation_level = $motivationLevel;
                        $check_user_attempt->social_competence_level = $socialCompetenceLevel;
                        $check_user_attempt->ei_level = $eiLevel;
                        $check_user_attempt->self_awareness_percent = $selfAwarenessPercentage;
                        $check_user_attempt->self_confidence_percent = $selfConfidencePercentage;
                        $check_user_attempt->self_control_percent = $selfControlPercentage;
                        $check_user_attempt->empaty_percent = $empathyPercentage;
                        $check_user_attempt->motivation_percent = $motivationPercentage;
                        $check_user_attempt->social_competence_percent = $socialCompetencePercentage;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 3){   //Visual Test
                        $vrObtained = $check_user_attempt->vr_obtained;
                        $vrTotal = $check_user_attempt->vr_total;
                        $vrReportLevel = null;
                        $vrLevel = null;
                        $vrPercent = null;                  
                          
                        if($vrObtained < 16){
                            $vrReportLevel = "Low";
                       }
                       else if($vrObtained < 18){
                        $vrReportLevel = "Medium";
                        }
                       else if($vrObtained < 20){
                            $vrReportLevel = "High";
                        }
                        else{
                            $vrReportLevel = "Exceptional";
                        }
    
                        if($vrObtained < 17){
                            $vrLevel = "Medium";
                       }
                       else{
                        $vrLevel = "High";
                        }
                        $vrPercent = ($vrObtained/$vrTotal)*100;
                    
                        $check_user_attempt->vr_obtained = $vrObtained;
                        $check_user_attempt->vr_total = $vrTotal;
                        $check_user_attempt->vr_report_level = $vrReportLevel;
                        $check_user_attempt->vr_level = $vrLevel;
                        $check_user_attempt->vr_percent = $vrPercent;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 4){   //Figure Test
                        $fwObtained = $check_user_attempt->fw_obtained;
                        $fwTotal = $check_user_attempt->fw_total;
                        $fwReportLevel = null;
                        $fwLevel = null;
                        $fwPercent = null;                  
                          
                        if($fwObtained < 16){
                            $fwReportLevel = "Low";
                       }
                       else if($fwObtained < 19){
                        $fwReportLevel = "Medium";
                        }
                       else if($fwObtained < 23){
                            $fwReportLevel = "High";
                        }
                        else{
                            $fwReportLevel = "Exceptional";
                        }
    
                        if($fwObtained < 19){
                            $fwLevel = "Medium";
                       }
                       else{
                        $fwLevel = "High";
                        }
                        $fwPercent = ($fwObtained/$fwTotal)*100;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->fw_obtained = $fwObtained;
                        $check_user_attempt->fw_total = $fwTotal;
                        $check_user_attempt->fw_report_level = $fwReportLevel;
                        $check_user_attempt->fw_level = $fwLevel;
                        $check_user_attempt->fw_percent = $fwPercent;
                        $check_user_attempt->update();    
        }
                    else if($testID == 5){   //Numerical Test
                        $nrObtained = $check_user_attempt->nr_obtained;
                        $nrTotal = $check_user_attempt->nr_total;
                        $nrReportLevel = null;
                        $nrLevel = null;
                        $nrPercent = null;                  
                          
                        if($nrObtained < 11){
                            $nrReportLevel = "Low";
                       }
                       else if($nrObtained < 14){
                        $nrReportLevel = "Medium";
                        }
                       else if($nrObtained < 16){
                            $nrReportLevel = "High";
                        }
                        else{
                            $nrReportLevel = "Exceptional";
                        }
    
                        if($nrObtained < 14){
                            $nrLevel = "Medium";
                       }
                       else{
                        $nrLevel = "High";
                        }
                        $nrPercent = ($nrObtained/$nrTotal)*100;

                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->nr_obtained = $nrObtained;
                        $check_user_attempt->nr_total = $nrTotal;
                        $check_user_attempt->nr_report_level = $nrReportLevel;
                        $check_user_attempt->nr_level = $nrLevel;
                        $check_user_attempt->nr_percent = $nrPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 6){   //Spatial Test
                        $spatialObtained = $check_user_attempt->spatial_obtained;
                        $spatialTotal = $check_user_attempt->spatial_total;
                        $spatialReportLevel = null;
                        $spatialLevel = null;
                        $spatialPercent = null;                  
                          
                            if($spatialObtained < 34){
                                    $spatialReportLevel = "Low";
                                }
                            else if($spatialObtained < 41){
                                            $spatialReportLevel = "Medium";
                                 }
                                        else if($spatialObtained < 47){
                                        $spatialReportLevel = "High";
                                    }
                                        else{
                                    $spatialReportLevel = "Exceptional";
                                    }

                                    if($spatialObtained < 14){
                                $spatialLevel = "Medium";
                                    }
                                    else{
                                        $spatialLevel = "High";
                                            }
                                $spatialPercent = ($spatialObtained/$spatialTotal)*100;

                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->spatial_obtained = $spatialObtained;
                        $check_user_attempt->spatial_total = $spatialTotal;
                        $check_user_attempt->spatial_report_level = $spatialReportLevel;
                        $check_user_attempt->spatial_level = $spatialLevel;
                        $check_user_attempt->spatial_percent = $spatialPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 7){   //3D TEST
                        $threeObtained = $check_user_attempt->three_d_obtained;
                        $threeTotal = $check_user_attempt->three_d_total;
                        $threeReportLevel = null;
                        $threeLevel = null;
                        $threePercent = null;                  
                            if($threeObtained < 16){
                                $threeReportLevel = "Low";
                           }
                           else if($threeObtained < 19){
                            $threeReportLevel = "Medium";
                            }
                           else if($threeObtained < 23){
                                $threeReportLevel = "High";
                            }
                            else{
                                $threeReportLevel = "Exceptional";
                            }
                
                            if($threeObtained < 19){
                                $threeLevel = "Medium";
                           }
                           else{
                            $threeLevel = "High";
                            }
                            $threePercent = ($threeObtained/$threeTotal)*100;
                            $check_user_attempt->submission_percentage = $average;
                           
                        $check_user_attempt->three_d_obtained = $threeObtained;
                        $check_user_attempt->three_d_total = $threeTotal;
                        $check_user_attempt->three_d_report_level = $threeReportLevel;
                        $check_user_attempt->three_d_level = $threeLevel;
                        $check_user_attempt->three_d_percent = $threePercent;  
                        $check_user_attempt->update();    
                    }
                    else if($testID == 8){   //CARRIER TEST
                            $As = $check_user_attempt->As;
                            $Bs = $check_user_attempt->Bs;
                            $Cs = $check_user_attempt->Cs;
                            $Ds = $check_user_attempt->Ds;
                            $Es = $check_user_attempt->Es;
                            $Fs = $check_user_attempt->Fs;
                            $Gs = $check_user_attempt->Gs;
                            $Hs = $check_user_attempt->Hs;
                            $Is = $check_user_attempt->Is;
                            $Js = $check_user_attempt->Js;
                            $Ks = $check_user_attempt->Ks;
                            $A = $check_user_attempt->A;
                            $B = $check_user_attempt->B;
                            $C = $check_user_attempt->C;
                            $D = $check_user_attempt->D;
                            $E = $check_user_attempt->E;
                            $F = $check_user_attempt->F;
                            $G = $check_user_attempt->G;
                            $H = $check_user_attempt->H;
                            $I = $check_user_attempt->I;
                            $J = $check_user_attempt->J;
                            $K = $check_user_attempt->K;             
                            $A = $As/11;
                            $B = $Bs/11;
                            $C = $Cs/11;
                            $D = $Ds/11;
                            $E = $Es/11;
                            $F = $Fs/10;
                            $G = $Gs/10;
                            $H = $Hs/12;
                            $I = $Is/11;
                            $J = $Js/11;
                            $K = $Ks/11;
                    
                            $check_user_attempt->As = $As;
                            $check_user_attempt->Bs = $Bs;
                            $check_user_attempt->Cs = $Cs;
                            $check_user_attempt->Ds = $Ds;
                            $check_user_attempt->Es = $Es;
                            $check_user_attempt->Fs = $Fs;
                            $check_user_attempt->Gs = $Gs;
                            $check_user_attempt->Hs = $Hs;
                            $check_user_attempt->Is = $Is;
                            $check_user_attempt->Js = $Js;
                            $check_user_attempt->Ks = $Ks;
                            $check_user_attempt->A = $A;
                            $check_user_attempt->B = $B;
                            $check_user_attempt->C = $C;
                            $check_user_attempt->D = $D;
                            $check_user_attempt->E = $E;
                            $check_user_attempt->F = $F;
                            $check_user_attempt->G = $G;
                            $check_user_attempt->H = $H;
                            $check_user_attempt->I = $I;
                            $check_user_attempt->J = $J;
                            $check_user_attempt->K = $K;
                            $check_user_attempt->submission_percentage = $average;
                            $check_user_attempt->update();    
                    }
                    elseif($testID == 9){   //CORE TEST
                        $check_user_attempt->submission_percentage = $average;      
                        $check_user_attempt->update();    
                    }
                }
                else{   // Test Is UnFinished After End Time
                    $check_user_attempt->is_complete = 1;
                    $check_user_attempt->is_unfinished = 1;
                    $TestCompletion = 1;
                    $check_submit_test_credit = TestCredit::where('test_id',$testID)->where('credit_id',$creditID)
                    ->where('used',1)->first();
                    $check_submit_test_credit->completed = 1;
                    $check_submit_test_credit->update();
                    $isNetWholeCompletedCheck = 0;
                    $isNetWholeCompleted = 0;
                    $check_submit_test_credit_list = TestCredit::where('credit_id',$creditID)
                    ->get();
                    if(!$check_submit_test_credit_list->isEmpty()){
                        $TOTALCOUNT = $check_submit_test_credit_list->count();
                        foreach ($check_submit_test_credit_list as $key => $creditList) {
                            if($creditList->completed){
                                $isNetWholeCompleted += 1;
                            }
                        }
                        if($TOTALCOUNT == $isNetWholeCompleted){
                            $isNetWholeCompletedCheck =1;
                        }
                    }
                    if($isNetWholeCompletedCheck){
                        $check_submit_quiz_credit = QuizCredit::where('id',$creditID)->where('user_id',$user_id)->where('used',1)->first(); 
                        $check_submit_quiz_credit->completed = 1;
                        $check_submit_quiz_credit->update();
                    }
                    if($testID == 1){   //Personality Test
                        $EES = $check_user_attempt->EES;
                        $IES = $check_user_attempt->IES;
                        $SES = $check_user_attempt->SES;
                        $NES = $check_user_attempt->NES;
                        $TES = $check_user_attempt->TES;
                        $FES = $check_user_attempt->FES;
                        $JES = $check_user_attempt->JES;
                        $PES = $check_user_attempt->PES;
                        $EI = null;
                        $SN = null;
                        $TF = null;
                        $JP = null;
                        $Personality_Report_Type = null;
                         
    
    
                        $check_user_attempt->EES = $EES;
                        $check_user_attempt->IES = $IES;
                        $check_user_attempt->SES = $SES;
                        $check_user_attempt->NES = $NES;
                        $check_user_attempt->TES = $TES;
                        $check_user_attempt->FES = $FES;
                        $check_user_attempt->JES = $JES;
                        $check_user_attempt->PES = $PES;
                        $check_user_attempt->EI = $EI;
                        $check_user_attempt->SN = $SN;
                        $check_user_attempt->TF = $TF;
                        $check_user_attempt->JP = $JP;
                        $check_user_attempt->Personality_Report_Type = $Personality_Report_Type;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 2){   //Emotional Test
                        $selfAwareness = $check_user_attempt->self_awareness;
                        $selfConfidence = $check_user_attempt->self_confidence;
                        $selfControl = $check_user_attempt->self_control;
                        $empaty = $check_user_attempt->empaty;
                        $motivation = $check_user_attempt->motivation;
                        $socialCompetence = $check_user_attempt->social_competence;
                        $eiTotal = $check_user_attempt->ei_total;
                        $selfAwarenessLevel = null;
                        $selfConfidenceLevel = null;
                        $selfControlLevel = null;
                        $empathyLevel = null;
                        $motivationLevel = null;
                        $socialCompetenceLevel = null;
                        $selfAwarenessPercentage = null;
                        $selfConfidencePercentage = null;
                        $selfControlPercentage = null;
                        $empathyPercentage = null;
                        $motivationPercentage = null;
                        $socialCompetencePercentage = null;
                        $eiLevel = null;              

                        $eiTotal = $selfAwareness+$selfConfidence+$selfControl+$empaty+$motivation+$socialCompetence;
                        $check_user_attempt->self_awareness = $selfAwareness;
                        $check_user_attempt->self_confidence = $selfConfidence;
                        $check_user_attempt->self_control = $selfControl;
                        $check_user_attempt->empaty = $empaty;
                        $check_user_attempt->motivation = $motivation;
                        $check_user_attempt->social_competence = $socialCompetence;
                        $check_user_attempt->ei_total = $eiTotal;
                        $check_user_attempt->self_awareness_level = $selfAwarenessLevel;
                        $check_user_attempt->self_confidence_level = $selfConfidenceLevel;
                        $check_user_attempt->self_control_level = $selfControlLevel;
                        $check_user_attempt->empathy_level = $empathyLevel;
                        $check_user_attempt->motivation_level = $motivationLevel;
                        $check_user_attempt->social_competence_level = $socialCompetenceLevel;
                        $check_user_attempt->ei_level = $eiLevel;
                        $check_user_attempt->self_awareness_percent = $selfAwarenessPercentage;
                        $check_user_attempt->self_confidence_percent = $selfConfidencePercentage;
                        $check_user_attempt->self_control_percent = $selfControlPercentage;
                        $check_user_attempt->empaty_percent = $empathyPercentage;
                        $check_user_attempt->motivation_percent = $motivationPercentage;
                        $check_user_attempt->social_competence_percent = $socialCompetencePercentage;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 3){   //Visual Test
                        $vrObtained = $check_user_attempt->vr_obtained;
                        $vrTotal = $check_user_attempt->vr_total;
                        $vrReportLevel = null;
                        $vrLevel = null;
                        $vrPercent = null;                  
                          
                        $check_user_attempt->vr_obtained = $vrObtained;
                        $check_user_attempt->vr_total = $vrTotal;
                        $check_user_attempt->vr_report_level = $vrReportLevel;
                        $check_user_attempt->vr_level = $vrLevel;
                        $check_user_attempt->vr_percent = $vrPercent;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
        }
                    else if($testID == 4){   //Figure Test
                        $fwObtained = $check_user_attempt->fw_obtained;
                        $fwTotal = $check_user_attempt->fw_total;
                        $fwReportLevel = null;
                        $fwLevel = null;
                        $fwPercent = null;                  
                          
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->fw_obtained = $fwObtained;
                        $check_user_attempt->fw_total = $fwTotal;
                        $check_user_attempt->fw_report_level = $fwReportLevel;
                        $check_user_attempt->fw_level = $fwLevel;
                        $check_user_attempt->fw_percent = $fwPercent;
                        $check_user_attempt->update();    
        }
                    else if($testID == 5){   //Numerical Test
                        $nrObtained = $check_user_attempt->nr_obtained;
                        $nrTotal = $check_user_attempt->nr_total;
                        $nrReportLevel = null;
                        $nrLevel = null;
                        $nrPercent = null;                  
                          
                            $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->nr_obtained = $nrObtained;
                        $check_user_attempt->nr_total = $nrTotal;
                        $check_user_attempt->nr_report_level = $nrReportLevel;
                        $check_user_attempt->nr_level = $nrLevel;
                        $check_user_attempt->nr_percent = $nrPercent;  
                        $check_user_attempt->update();    
        }
                    else if($testID == 6){   //Spatial Test
                        $spatialObtained = $check_user_attempt->spatial_obtained;
                        $spatialTotal = $check_user_attempt->spatial_total;
                        $spatialReportLevel = null;
                        $spatialLevel = null;
                        $spatialPercent = null;    
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->spatial_obtained = $spatialObtained;
                        $check_user_attempt->spatial_total = $spatialTotal;
                        $check_user_attempt->spatial_report_level = $spatialReportLevel;
                        $check_user_attempt->spatial_level = $spatialLevel;
                        $check_user_attempt->spatial_percent = $spatialPercent;  
                        $check_user_attempt->update();    
                    }  
                    elseif($testID == 7){   //3D TEST
                     
                        $threeObtained = $check_user_attempt->three_d_obtained;
                        $threeTotal = $check_user_attempt->three_d_total;
                        $threeReportLevel = null;
                        $threeLevel = null;
                        $threePercent = null;                  
                            $check_user_attempt->submission_percentage = $average;     
                        $check_user_attempt->three_d_obtained = $threeObtained;
                        $check_user_attempt->three_d_total = $threeTotal;
                        $check_user_attempt->three_d_report_level = $threeReportLevel;
                        $check_user_attempt->three_d_level = $threeLevel;
                        $check_user_attempt->three_d_percent = $threePercent;  
                    
                        $check_user_attempt->update();    
                    }
                    else if($testID == 8){   //CARRIER TEST
                        $As = $check_user_attempt->As;
                        $Bs = $check_user_attempt->Bs;
                        $Cs = $check_user_attempt->Cs;
                        $Ds = $check_user_attempt->Ds;
                        $Es = $check_user_attempt->Es;
                        $Fs = $check_user_attempt->Fs;
                        $Gs = $check_user_attempt->Gs;
                        $Hs = $check_user_attempt->Hs;
                        $Is = $check_user_attempt->Is;
                        $Js = $check_user_attempt->Js;
                        $Ks = $check_user_attempt->Ks;
                        $A = $check_user_attempt->A;
                        $B = $check_user_attempt->B;
                        $C = $check_user_attempt->C;
                        $D = $check_user_attempt->D;
                        $E = $check_user_attempt->E;
                        $F = $check_user_attempt->F;
                        $G = $check_user_attempt->G;
                        $H = $check_user_attempt->H;
                        $I = $check_user_attempt->I;
                        $J = $check_user_attempt->J;
                        $K = $check_user_attempt->K;             

                        $check_user_attempt->As = $As;
                        $check_user_attempt->Bs = $Bs;
                        $check_user_attempt->Cs = $Cs;
                        $check_user_attempt->Ds = $Ds;
                        $check_user_attempt->Es = $Es;
                        $check_user_attempt->Fs = $Fs;
                        $check_user_attempt->Gs = $Gs;
                        $check_user_attempt->Hs = $Hs;
                        $check_user_attempt->Is = $Is;
                        $check_user_attempt->Js = $Js;
                        $check_user_attempt->Ks = $Ks;
                        $check_user_attempt->A = $A;
                        $check_user_attempt->B = $B;
                        $check_user_attempt->C = $C;
                        $check_user_attempt->D = $D;
                        $check_user_attempt->E = $E;
                        $check_user_attempt->F = $F;
                        $check_user_attempt->G = $G;
                        $check_user_attempt->H = $H;
                        $check_user_attempt->I = $I;
                        $check_user_attempt->J = $J;
                        $check_user_attempt->K = $K;
                        $check_user_attempt->submission_percentage = $average;
                        $check_user_attempt->update();    
                }
                elseif($testID == 9){   //CORE TEST
                    $check_user_attempt->submission_percentage = $average;      
                    $check_user_attempt->update();    
                }

                }
             
                return response(['status' => 1,'message'=>__('Test Time Ended.',[])]);  
            }
          
        }
        catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[])]); 
        }

    }
    public function resumeTest(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
                'attempt_id.required' => __('The Attempt_id field is required',[],$lang),
                'attempt_id.numeric' => __('The Attempt_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
                'attempt_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            $test_id = $request->test_id;
            $attempt_id = $request->attempt_id;
        
        //   dd($test_id);

            $get_attempt = TestAttempt::where('id',$attempt_id)->first();
            if($get_attempt == null){
                return response(['status' => 0,'message'=>__('Given Attempt_id does not exists in records',[],$lang)]);      
            }

            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);      
            }
            $getTestType = $check_quiz_exists->test_type; 
            $credit_id = $get_attempt->credit_id;
         

            $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->where('test_id',$test_id)->first();
            if($check_user_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Attempt For Current User',[],$lang)]);  
            }
            $checktestStatus = $check_user_attempt->is_complete;
            if( $checktestStatus){
                $TestStatus = 'Completed';
            }
            else{
                $TestStatus = 'Not Completed';
            }
            $test_id = $check_user_attempt->test_id;
            $is_complete = $check_user_attempt->is_complete;
            $is_unfinished = $check_user_attempt->is_unfinished;
            $start_time =  $check_user_attempt->start_time;
            $elapsed_time =  $check_user_attempt->current_time;
            $end_time =  $check_user_attempt->end_time;
            $elapsed_question_id =  $check_user_attempt->question_id;
            if($is_complete){
                return response(['status' => 0,'message'=>__('Test Already Completed By User',[],$lang)]);    
            }
            // if($is_unfinished){
            //     return response(['status' => 0,'message'=>__('Test Time Already Expired',[],$lang)]);    
            // }
       
            if($getTestType == 'Multiple_CheckBox_Type' || $getTestType == 'Multiple_checkBox_type' || $getTestType == 'multiple_checkBox_type'){
                if($check_user_attempt->questions_submitted == 1){
                    $check_user_submission =TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                    ->where('credit_id',$credit_id)->first();
                    $question_one_id=  $check_user_submission['question_id'];
                    $question_one_answers = $check_user_submission['user_answer'];

                    $check_user_submission_question =TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                    ->where('credit_id',$credit_id)->where('question_id',$elapsed_question_id)->first();
                    if($check_user_submission_question){
                        $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,$question_one_answers,$question_one_id,1);
                    }
                    else{
                        $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,$question_one_answers,$question_one_id,0);
                    }
                }
                else{
                    $check_user_submission_question =TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                    ->where('credit_id',$credit_id)->where('question_id',$elapsed_question_id)->first();
                    if($check_user_submission_question){
                        $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,null,null,1);   
                    }
                    else{
                        $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,null,null,0);   
                    }
                }
            }
            else{
           
                $check_user_submission_question =TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)
                ->where('credit_id',$credit_id)->where('question_id',$elapsed_question_id)->first();
            
                if($check_user_submission_question){
                    $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,null,null,1); 
                }
                else{
               
                    $result = $this->getResumeTestQuestionLists($request,$elapsed_question_id,$attempt_id,null,null,0);   
                }
             
            }
            // $result = $this->getTestQuestionLists($request);
         
        //   dd($result->original['data']);
            $check_quiz_questions_count = QuizQuestion::where('quiz_id',$test_id)->get();
            $totalTestQuestions =  $check_quiz_questions_count->count();
            $totalTestQuestionsSubmit = $check_user_attempt->questions_submitted;
            // $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->first();
           
            // $get_attempt->question_id = 97;
            // $get_attempt->update();
// dd($get_attempt);
            return response(['status' => 1,'attempt_id'=>$attempt_id,'test_status'=>$TestStatus,'total_questions'=>$totalTestQuestions,'submitted_questions'=>$totalTestQuestionsSubmit,'start_time(Unix-TimeStamp)'=>$start_time,
            'elapsed_time(h:i:s)'=>$elapsed_time,'elapsed_question_id'=>$elapsed_question_id,'end_time(Unix-TimeStamp)'=>$end_time,'data'=> $result->original['data']]);   
        } catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }



    public function getResumeTestQuestionLists(Request $request,$elapsed_question_id,$attempt_id,$core_test_question_one = null,$core_test_question_one_id =  null,$isSubmitted = 0)
    {
        try {
            // dd($elapsed_question_id);
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
            ],$messages);
            $data_array = array();
            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
          
            $user_id = Auth::id();
            $test_id = $request->test_id;
            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);      
            }
         
         
            // $check_quiz = QuizCredit::where('user_id',$user_id)->where('quiz_id',$test_id)->latest()->first();
            // if($check_quiz == null){
            //     return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            // }

            // return response(['status'=>  $CreditID]);
            // $check_user = QuizCredit::where('user_id',$user_id)->latest()->first();
            $check_user = QuizCredit::where('user_id',$user_id)->get();
            if($check_user->isEmpty()){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            }
            else{
                $existCheck = 0;
                foreach ($check_user as $key => $valuetmp) {
                    $CreditID = $valuetmp->id;
                    $check_user_credit = TestCredit::where('credit_id',$CreditID)->where('test_id',$test_id)->latest()->first();
                    if($check_user_credit){
                        $existCheck = 1;  
                    }
                }
                if($existCheck == 0){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);   
                } 
            }
      
            $getTestType = $check_quiz_exists->test_type; 
            // return response(['status' => 1,'data'=>$getTestType]);  
            // $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)->get();
       
            if($getTestType == 'Multiple_CheckBox_Type' || $getTestType == 'Multiple_checkBox_type' || $getTestType == 'multiple_checkBox_type'){
                if($isSubmitted == 1){
                    $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)
                    ->where('id','>',$elapsed_question_id)->get();
                    if( $check_quiz_questions->isEmpty()){
                        return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
                    }
                }
                else{
                    $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)
                    ->where('id','>=',$elapsed_question_id)->get();
                    if( $check_quiz_questions->isEmpty()){
                        return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
                    } 
                }
            }
            else{
                if($isSubmitted == 1){
                    $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)
                        ->where('id','>',$elapsed_question_id)->get();
                    if( $check_quiz_questions->isEmpty()){
                        // $check_user_attempt =TestAttempt::where('attempt_id',$attempt_id)->where('user_id',$user_id)->where('test_id',$test_id)->first();
                        return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
                    }
                }
                else{
                     $check_quiz_questions = QuizQuestion::where('quiz_id',$test_id)
                        ->where('id','>=',$elapsed_question_id)->get();
                    if( $check_quiz_questions->isEmpty()){
                        // $check_user_attempt =TestAttempt::where('attempt_id',$attempt_id)->where('user_id',$user_id)->where('test_id',$test_id)->first();
                        return response(['status' => 0,'message'=>__('No Questions in database for current test yet',[],$lang)]);  
                    }
                }
            }
          
         
         
         

            $testType = $check_quiz_exists->test_type;
            foreach ($check_quiz_questions as $key => $question) {
                $check_question_options = QuestionOption::where('question_id',$question->id)->get();
                $options_array = array();
                if(!$check_question_options->isEmpty()){
                    foreach ($check_question_options as $key => $option) {
                        if($option->type == 'Text'){
                            $option_type = 'Text';
                            if($lang == 'en'){
                                $option_value = $option->value;
                            }
                            else{
                                $option_value = $option->value_ur;
                            }
                        }
                        else{
                            $option_type = 'Image Path';
                            if($lang == 'en'){
                                if($testType == 'Multiple_Radio_Type' || $testType == 'multiple_radio_type' || $testType == 'Multiple_radio_type'){
                                    $optionArray = json_decode($option->value,true);
                                    foreach ($optionArray as $key => $arr) {
                                        $temp = asset($arr);
                                        $optionsMainArray[] =$temp;
                                    }
                                    $option_value = $optionsMainArray;
                                }
                                else{
                                    $option_value = asset($option->value);
                                }
                              
                            }
                            else{
                                if($testType == 'Multiple_Radio_Type' || $testType == 'multiple_radio_type' || $testType == 'Multiple_radio_type'){
                                    $optionArray = json_decode($option->value,true);
                                    foreach ($optionArray as $key => $arr) {
                                        $temp = asset($arr);
                                        $optionsMainArray[] =$temp;
                                    }
                                    $option_value = $optionsMainArray;
                                }
                                else{
                                    $option_value = asset($option->value_ur);
                                }
                               
                            }
                        }

                        $options_array[] = [
                            'id'=>$option->id,
                            'label'=>$option->label,
                            'type'=>$option->type,
                            'value'=>$option_value,
                        ];
                        $optionsMainArray = [];
                    }
                }
                else{
                    $options_array = array();
                }
            
                if($question->type == 'Text'){
                    $question_type = 'Text';
                    if($lang == 'en'){
                        $question_title = $question->question;
                    }
                    else{
                        $question_title = $question->question_ur;
                    }
                }
                else{
                    $question_type = 'Image Path';
                    if($lang == 'en'){
                        $question_title = asset($question->question);
                    }
                    else{
                        $question_title = asset($question->question_ur);
                    }
                }

                if($core_test_question_one != null){
                    $core_test_question_one_array = json_decode($core_test_question_one);
                    foreach ($core_test_question_one_array as $key => $value) {
                        $check_questions_options_core = QuestionOption::where('question_id',$core_test_question_one_id)
                        ->where('label',$value)->first();
                             
                        if($lang == 'en'){
                            $options_array[] = [
                                'id'=>$check_questions_options_core->id,
                                'label'=>$value,
                                'type'=>$check_questions_options_core->type,
                                'value'=>$check_questions_options_core->value,
                            ];
                        }
                        else{
                            $options_array[] = [
                                'id'=>$check_questions_options_core->id,
                                'label'=>$value,
                                'type'=>$check_questions_options_core->type,
                                'value'=>$check_questions_options_core->value_ur,
                            ];
                        }
                    }
                    $data_array[] = [
                        'question_id'=>$question->id,
                        'question_type'=>$question_type,
                        'question_title'=>$question_title,
                        'options'=>$options_array,
                    ];
                }
                else{
                    $data_array[] = [
                        'question_id'=>$question->id,
                        'question_type'=>$question_type,
                        'question_title'=>$question_title,
                        'options'=>$options_array,
                    ];
                }   
            }
            return response(['status' => 1,'data'=>$data_array]);  
            // return response([$check_questions_options_core]);   
        } catch (\Throwable $th) {
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }



    public function getUserTestAttempts(Request $request )
    {
        try {
            $lang = get_lang($request);
            $user_id = Auth::id();
            $getAttempts = TestAttempt::where('user_id',$user_id)->get();
            if(!$getAttempts->isEmpty()){
                return response(['status' => 1,'data'=>$getAttempts]);  
            }
            else{
                return response(['status' => 1,'message'=>"No Data Found"]);    
            }
        } catch (\Throwable $th) {
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }





    public function getUserTestSubmissions(Request $request )
    {
        try {
        
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
                'credit_id.required' => __('The Credit_id field is required',[],$lang),
                'credit_id.numeric' => __('The Credit_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
                'credit_id' => 'required|numeric',
            ],$messages);
            $data_array = array();
            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
            $test_id = $request->test_id;
            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);      
            }
            $credit_id = $request->credit_id;
            $check_quiz_credits = QuizCredit::where('id',$credit_id)->first();
            if($check_quiz_credits == null){
                return response(['status' => 0,'message'=>__('Given Credit_id does not exists in records',[],$lang)]);      
            }

            $user_id = Auth::id();
            $getAttemptSubmissions = TestSubmission::where('user_id',$user_id)->where('test_id',$test_id)->where('credit_id',$credit_id)->get();
            if(!$getAttemptSubmissions->isEmpty()){
                return response(['status' => 1,'data'=>$getAttemptSubmissions]);  
            }
            else{
                return response(['status' => 1,'message'=>"No Data Found"]);    
            }
        } catch (\Throwable $th) {
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }






    public function getCompletedTestLists(Request $request )
    {
try {
  

        $lang = get_lang($request);
        $result_array = array();
        $user_id = Auth::id();
        $completedCreditIDs = array();
        $allCreditUsers =QuizCredit::where('user_id',$user_id)->where('used',1)->get();
        if(!$allCreditUsers->isEmpty()){
            foreach ($allCreditUsers as $key => $credit) {
                $checkCompletedTestCredit =TestCredit::where('credit_id',$credit->id)->where('used',1)->where('completed',1)->first();
                if($checkCompletedTestCredit){
                    $completedCreditIDs[] = $credit->id;
                }
            }
        }
 
        if(!empty($completedCreditIDs)){
            $completedCreditIDs = array_unique($completedCreditIDs);
            foreach ($completedCreditIDs as $key => $creditID) {
                $creditTestDetails = array();
                $checkCreditCompletedAttempts = TestAttempt::where('user_id',$user_id)->where('credit_id',$creditID)
                                                ->where('is_complete',1)->get();
                                             
                if(!$checkCreditCompletedAttempts->isEmpty()){
                    // $creditTestDetails = array();
                    foreach ($checkCreditCompletedAttempts as $key => $value1) {
                        $checkSubmitPercentage = $value1->submission_percentage;
                   
                        if($checkSubmitPercentage == null || $checkSubmitPercentage == 0){
                        
                            $checkAttemptID = $value1->id;
                            $response = $this->testAttemptCheck($checkAttemptID);
                        
                        }
                    
                        $testMarkingDetails = array();
                        $dateTimeStart = \DateTime::createFromFormat('U', $value1->start_time);
                        $formattedDateTimeStart = $dateTimeStart->format('d-m-Y H:i:sa');
                        $dateTimeEnd = \DateTime::createFromFormat('U', $value1->end_time);
                        $formattedDateTimeEnd = $dateTimeEnd->format('d-m-Y H:i:sa');
                        $TimeStart = $value1->start_time;
                        $TimeEnd = $value1->end_time;
                        $TimeElapsed = $value1->current_time;
                        $timeParts = explode(':',  $TimeElapsed);
                        $hours = intval($timeParts[0]);
                        $minutes = intval($timeParts[1]);
                        $seconds = intval($timeParts[2]);
                        $elapsedInSeconds = $hours * 3600 + $minutes * 60 + $seconds;
                        $currentTimeUpdated = $TimeStart + $elapsedInSeconds;
                        $dateTimeCurrent = \DateTime::createFromFormat('U', $currentTimeUpdated);
                        $formattedDateTimeCurrent = $dateTimeCurrent->format('d-m-Y H:i:sa');
                        // dd($formattedDateTimeCurrent);
                        if($value1->is_unfinished){
                            $testStatus = "UnFinished";
                        }
                        else{
                            $testStatus = "Finished";
                        }
                     

                        $creditTestDetails[] =[
                            'attempt_id' => $value1->id,
                            'test_id' => $value1->test_id,
                            'test_title' => $value1->test->title,
                            // 'test_type' => $value1->test->type,
                            'test_allowed_time(min)' => $value1->test->allowed_time,
                            'test_total_questions' => $value1->total_questions,
                            'test_attempted_questions' => $value1->questions_submitted,
                            'test_attempted_percentage(%)' => $value1->submission_percentage,
                            'test_started' => $formattedDateTimeStart,
                            'test_ended' => $formattedDateTimeCurrent,
                            'test_status' => $testStatus,
                            // 'test_marking_details' =>  $testMarkingDetails,
                        ];
                    }
                }
          
                $creditDetail = QuizCredit::where('id',$creditID)->first();
                if($creditDetail['used']){
                    $used = "Yes";
                }
                else{
                    $used = "No";
                }

                if($creditDetail['free']){
                    $free = "Yes";
                }
                else{
                    $free = "No";
                }

                $result_array[] =[
                    'credit_id' => $creditID,
                    'credit_used' => $used,
                    'credit_free' => $free,
                    'credit_test_details' =>  $creditTestDetails,  
                ];
                // dd($value1);
            }
            return response(['status' => 1,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]);  
        }

     
} catch (\Throwable $th) {
    dd($th);
    // return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
    return response(['status' => 0,'message'=>__($th->getMessage(),[],$lang)],500); 
}
     
    }


    public function getCities(Request $request )
    {
        try {
            $result_array = array();
            $lang = get_lang($request);
            $allCities = City::all();
            if(!$allCities->isEmpty()){
                foreach ($allCities as $key => $city) {
                    $result_array[] = [
                        'id' => $city->id,
                        'name' => $city->name,
                    ];
                }
                return response(['status' => 1,'cities'=>$result_array]);  
            }
            else{
                return response(['status' => 1,'message'=>__('No Cities Found',[],$lang),'cities'=>$result_array]); 
            }
            

        } catch (\Throwable $th) {
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }

    public function getTestLists(Request $request )
    {
try {
        $lang = get_lang($request);
        $allTests = Quiz::all();
     
        $result_array = array();
        $user_id = Auth::id();
     
        $HasCredit = QuizCredit::where('user_id',$user_id)->where('completed',0)->first();
        if($HasCredit){
            $hasCredit = true;
        }
        else{
            $hasCredit = false;
        }

        if(!$allTests->isEmpty()){
            foreach ($allTests as $key => $test) {
                // $check_credit = QuizCredit::where('quiz_id',$test->id)->where('user_id',$user_id)->where('used',0)->latest()->first();
                $check_credit = QuizCredit::where('user_id',$user_id)->where('completed',0)
                ->whereHas('test_credits', function ($innerQuery){
                })->first();
                // $check_credit = QuizCredit::where('user_id',$user_id)->orderBy('id','desc')->get();
                // $check_credit = QuizCredit::orderBy('id','desc')->get();
                // dd($check_credit);
                if($check_credit){
                    $check_credit_2 = TestCredit::where('test_id',$test->id)->where('credit_id',$check_credit->id)->where('used',0)->first();
                    // $check_credit_2 = TestCredit::orderBy('id','desc')->get();
                  
                    if($check_credit_2){
                    $credit_id =  $check_credit->id;
                    $credit_array_data = array();
                    $credit_ids = array();
                    $check_test_credit_user = TestCredit::where('test_id',$test->id)->where('credit_id',$credit_id)->first();
                    if($check_test_credit_user){
                        $credit_ids[] = $credit_id;
                        
                    if($check_test_credit_user->used){
                        $is_used = "Yes";
                    }
                    else{
                        $is_used = "No";
                    }

                    if($check_test_credit_user->free){
                        $is_free = "Yes";
                    }
                    else{
                        $is_free = "No";
                    }


                    if($check_test_credit_user->completed){
                        $isComplete = "Completed";
                    }
                    else{
                        $isComplete = "Not Completed";
                    }

                    $credit_array_data[] =[
                        'id' => $credit_id,
                        'used' => $is_used,
                        'free' => $is_free,
                        'status' => $isComplete,
                
                    ];
                    }

                    $check_test_credit_availability = TestCredit::where('test_id',$test->id)->whereIn('credit_id',$credit_ids)->first();
           
                    if($check_test_credit_availability){
                    if($lang == 'en'){
                        $test_title = $test->title;
                        $test_desc = $test->description;
                        $test_inst = $test->instruction;
                    }
                    else{
                        $test_title = $test->title_ur;
                        $test_desc = $test->description_ur;
                        $test_inst = $test->instruction_ur;
                    }
                    $check_quiz_questions_count = QuizQuestion::where('quiz_id',$test->id)->get();
                    $totalTestQuestions = $check_quiz_questions_count->count();

                    $result_array[] =[
                        'test_id' => $test->id,
                        'test_title' => $test_title,
                        'total_questions' => $totalTestQuestions,
                        'test_description' => $test_desc,
                        'test_instruction' => $test_inst,
                        'test_type' => $test->type,
                        'test_layout_type' => $test->test_type,
                        'accepted_percentage' => $test->accepted_percentage,
                        'allowed_time(min)' => $test->allowed_time,
                        'test_credits' => $credit_array_data,
                    
                    ];
                  
                    }
                }
                else{

                }

            }
            }
            // dd($result_array);
            return response(['status' => 1,'hasTestCredits'=>$hasCredit,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]); 
        }
     
} catch (\Throwable $th) {
   dd($th);
    return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
}
     
    }





    public function getTestListsBackUp(Request $request )
    {
try {
        $lang = get_lang($request);
        $allTests = Quiz::all();
     
        $result_array = array();
        $user_id = Auth::id();
      
        if(!$allTests->isEmpty()){
            foreach ($allTests as $key => $test) {
                // $check_credit = QuizCredit::where('quiz_id',$test->id)->where('user_id',$user_id)->where('used',0)->latest()->first();
                $check_credit = QuizCredit::where('user_id',$user_id)->where('used',0)->get();
          
                if(!$check_credit->isEmpty()){
                    $credit_array_data = array();
                    $credit_ids = array();
                    foreach ($check_credit as $key => $credit) {
                        $check_test_credit_user = TestCredit::where('test_id',$test->id)->where('credit_id',$credit->id)->first();
                        if($check_test_credit_user){
                            // dd($check_test_credit_user->used);
                            $credit_ids[] = $credit->id;
                            
                        if($check_test_credit_user->used){
                            $is_used = "Yes";
                        }
                        else{
                            $is_used = "No";
                        }
    
                        if($check_test_credit_user->free){
                            $is_free = "Yes";
                        }
                        else{
                            $is_free = "No";
                        }


                        if($check_test_credit_user->completed){
                            $isComplete = "Completed";
                        }
                        else{
                            $isComplete = "Not Completed";
                        }

                        $credit_array_data[] =[
                            'id' => $credit->id,
                            'used' => $is_used,
                            'free' => $is_free,
                            'status' => $isComplete,
                            // 'used' => $check_test_credit_user->used,
                            // 'free' => $check_test_credit_user->free
                        ];
                        }
                    }
                  
                    $check_test_credit_availability = TestCredit::where('test_id',$test->id)->whereIn('credit_id',$credit_ids)->first();
               
                    if($check_test_credit_availability){
                    if($lang == 'en'){
                        $test_title = $test->title;
                        $test_desc = $test->description;
                        $test_inst = $test->instruction;
                    }
                    else{
                        $test_title = $test->title_ur;
                        $test_desc = $test->description_ur;
                        $test_inst = $test->instruction_ur;
                    }
                    $check_quiz_questions_count = QuizQuestion::where('quiz_id',$test->id)->get();
                    $totalTestQuestions = $check_quiz_questions_count->count();

                    $result_array[] =[
                        'test_id' => $test->id,
                        'test_title' => $test_title,
                        'total_questions' => $totalTestQuestions,
                        'test_description' => $test_desc,
                        'test_instruction' => $test_inst,
                        'test_type' => $test->type,
                        'test_layout_type' => $test->test_type,
                        'accepted_percentage' => $test->accepted_percentage,
                        'allowed_time(min)' => $test->allowed_time,
                        'test_credits' => $credit_array_data,
                        // 'used' => $is_used,
                        // 'free' => $is_free,
                    ];
                    }
                }
            
            }
          
            return response(['status' => 1,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]); 
        }
     
} catch (\Throwable $th) {
   dd($th);
    return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
}
     
    }



    public function getResumeTestLists(Request $request )
    {
try {
        $lang = get_lang($request);
        $allTests = Quiz::all();
        $result_array = array();
        $user_id = Auth::id();
        if(!$allTests->isEmpty()){
            $user_id = Auth::id();
            foreach ($allTests as $key => $test) {
              $check_credit = QuizCredit::where('user_id',$user_id)->where('used',1)->latest()->first();
              if($check_credit){
                $creditIDs = array();
                $check_credit_test = TestCredit::where('test_id',$test->id)->where('credit_id',$check_credit->id)->where('used',1)->first();
                if($check_credit_test){
                    $creditIDs[] = $check_credit->id; 
                }
                $creditIDs = array_unique($creditIDs);
                if(!empty($creditIDs)){
                    $credit_array_data = array();
                    $credit_ids = array();
                    $mainStatus = 'Not Completed';
                    foreach ($creditIDs as $key => $credit_id) {
                        $check_remaining_test = TestAttempt::where('test_id',$test->id)->where('user_id',$user_id)
                        ->where('credit_id',$credit_id)->first();
  
                        
                    if($check_remaining_test){
                                if(!$check_remaining_test->is_complete){
                                 
                                    $check_test_credit_user = TestCredit::where('test_id',$test->id)->where('credit_id',$credit_id)->first();
                                    if($check_test_credit_user){
                                    $credit_ids[] = $credit_id;
                             
                                $TestStatus = $check_remaining_test->is_complete;
                                if($TestStatus){
                                    $Status = 'Completed';
                                    $mainStatus ='Completed';
                                }
                                else{
                                    $Status = 'Not Completed';
                                    $mainStatus ='Not Completed';
                                }
                            if($check_test_credit_user->used){
                                $is_used = "Yes";
                            }
                            else{
                                $is_used = "No";
                            }
        
                            if($check_test_credit_user->free){
                                $is_free = "Yes";
                            }
                            else{
                                $is_free = "No";
                            }
                            $credit_array_data[] =[
                                'id' => $credit_id,
                                'attempt_id' => $check_remaining_test->id,
                                'test_status' =>  $Status,
                                'used' => $is_used,
                                'free' => $is_free,       
                            ];
                        }
                            }
                    } 
                    }
                 
                    $check_test_credit_availability = TestCredit::where('test_id',$test->id)->whereIn('credit_id',$credit_ids)->first();
                    if($check_test_credit_availability){
                    if($lang == 'en'){
                        $test_title = $test->title;
                        $test_desc = $test->description;
                        $test_inst = $test->instruction;
                    }
                    else{
                        $test_title = $test->title_ur;
                        $test_desc = $test->description_ur;
                        $test_inst = $test->instruction_ur;
                    }

                    if(!empty( $credit_array_data)){
                    $result_array[] =[
                        'test_id' => $test->id,
                        'test_title' => $test_title,
                        'test_status' => $mainStatus,
                        'test_description' => $test_desc,
                        'test_instruction' => $test_inst,
                        'test_type' => $test->type,
                        'test_layout_type' => $test->test_type,
                        'accepted_percentage' => $test->accepted_percentage,
                        'allowed_time(min)' => $test->allowed_time,
                        'test_credits' => $credit_array_data,
                    ];
                    }
                }
             
                }
              }
              else{

              }              
            }
            // dd($result_array);
            // dd($result_array);
            return response(['status' => 1,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]); 
        }
     
} catch (\Throwable $th) {
   dd($th);
    return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
}
     
    }







    public function getResumeTestListsBackUp(Request $request )
    {
try {
        $lang = get_lang($request);
        $allTests = Quiz::all();
        $result_array = array();
        $user_id = Auth::id();
        if(!$allTests->isEmpty()){
            $user_id = Auth::id();
            foreach ($allTests as $key => $test) {
            //   $check_credit = QuizCredit::where('quiz_id',$test->id)->where('user_id',$user_id)->where('used',1)->get();
            
              $check_credit = QuizCredit::where('user_id',$user_id)->get();
           
              if(!$check_credit->isEmpty()){
                $creditIDs = array();
              
                foreach ($check_credit as $key => $valuetemp) {
                    $check_credit_test = TestCredit::where('test_id',$test->id)->where('credit_id',$valuetemp->id)->where('used',1)->first();
                    if($check_credit_test){
                    $creditIDs[] = $valuetemp->id; 
                    }
                }
               
                $creditIDs = array_unique($creditIDs);
               
                if(!empty($creditIDs)){
                 
                    $credit_array_data = array();
                    $credit_ids = array();
                    $mainStatus = 'Not Completed';
                    foreach ($creditIDs as $key => $credit_id) {
                        $check_remaining_test = TestAttempt::where('test_id',$test->id)->where('user_id',$user_id)
                        ->where('credit_id',$credit_id)->first();
  
                        
                    if($check_remaining_test){
                                if(!$check_remaining_test->is_complete){
                                 
                                    $check_test_credit_user = TestCredit::where('test_id',$test->id)->where('credit_id',$credit_id)->first();
                                    if($check_test_credit_user){
                                    $credit_ids[] = $credit_id;
                             
                                $TestStatus = $check_remaining_test->is_complete;
                                if($TestStatus){
                                    $Status = 'Completed';
                                    $mainStatus ='Completed';
                                }
                                else{
                                    $Status = 'Not Completed';
                                    $mainStatus ='Not Completed';
                                }
                            if($check_test_credit_user->used){
                                $is_used = "Yes";
                            }
                            else{
                                $is_used = "No";
                            }
        
                            if($check_test_credit_user->free){
                                $is_free = "Yes";
                            }
                            else{
                                $is_free = "No";
                            }
                            $credit_array_data[] =[
                                'id' => $credit_id,
                                'attempt_id' => $check_remaining_test->id,
                                'test_status' =>  $Status,
                                'used' => $is_used,
                                'free' => $is_free,       
                            ];
                        }
                            }
                    } 
                    }
                 
                    $check_test_credit_availability = TestCredit::where('test_id',$test->id)->whereIn('credit_id',$credit_ids)->first();
                    if($check_test_credit_availability){
                    if($lang == 'en'){
                        $test_title = $test->title;
                        $test_desc = $test->description;
                        $test_inst = $test->instruction;
                    }
                    else{
                        $test_title = $test->title_ur;
                        $test_desc = $test->description_ur;
                        $test_inst = $test->instruction_ur;
                    }

                    ////////
                 
                    if(!empty( $credit_array_data)){
                    $result_array[] =[
                        'test_id' => $test->id,
                        'test_title' => $test_title,
                        'test_status' => $mainStatus,
                        'test_description' => $test_desc,
                        'test_instruction' => $test_inst,
                        'test_type' => $test->type,
                        'test_layout_type' => $test->test_type,
                        'accepted_percentage' => $test->accepted_percentage,
                        'allowed_time(min)' => $test->allowed_time,
                        'test_credits' => $credit_array_data,
                    ];
                    }
                }
             
                }
           
                }
              
            }
            // dd($result_array);
            // dd($result_array);
            return response(['status' => 1,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]); 
        }
     
} catch (\Throwable $th) {
   dd($th);
    return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
}
     
    }









    public function getResumeTestLists2(Request $request )
    {
try {
        $lang = get_lang($request);
        $allTests = Quiz::all();
        $result_array = array();
        $user_id = Auth::id();
        if(!$allTests->isEmpty()){
            foreach ($allTests as $key => $test) {
            //   $check_credit = QuizCredit::where('quiz_id',$test->id)->where('user_id',$user_id)->where('used',1)->get();
              $check_credit = QuizCredit::where('user_id',$user_id)->where('used',1)->get();
              if(!$check_credit->isEmpty()){
                $mainStatus = 'Not Completed';
                    $credit_array_data = array();
                    $credit_ids = array();
                    foreach ($check_credit as $key => $credit) {
                        $check_remaining_test = TestAttempt::where('test_id',$test->id)->where('user_id',$user_id)
                        ->where('credit_id',$credit->id)->first();
  
                    if($check_remaining_test){
                                if(!$check_remaining_test->is_complete){
                                    $check_test_credit_user = TestCredit::where('test_id',$test->id)->where('credit_id',$credit->id)->first();
                                    if($check_test_credit_user){
                                    $credit_ids[] = $credit->id;
                             
                                $TestStatus = $check_remaining_test->is_complete;
                                if($TestStatus){
                                    $Status = 'Completed';
                                    $mainStatus ='Completed';
                                }
                                else{
                                    $Status = 'Not Completed';
                                    $mainStatus ='Not Completed';
                                }
                            if($check_test_credit_user->used){
                                $is_used = "Yes";
                            }
                            else{
                                $is_used = "No";
                            }
        
                            if($check_test_credit_user->free){
                                $is_free = "Yes";
                            }
                            else{
                                $is_free = "No";
                            }
                            $credit_array_data[] =[
                                'id' => $credit->id,
                                'attempt_id' => $check_remaining_test->id,
                                'test_status' =>  $Status,
                                'used' => $is_used,
                                'free' => $is_free,       
                            ];
                        }
                            }
                    } 
                    }
                    
                    $check_test_credit_availability = TestCredit::where('test_id',$test->id)->whereIn('credit_id',$credit_ids)->first();
                    if($check_test_credit_availability){
                    if($lang == 'en'){
                        $test_title = $test->title;
                        $test_desc = $test->description;
                        $test_inst = $test->instruction;
                    }
                    else{
                        $test_title = $test->title_ur;
                        $test_desc = $test->description_ur;
                        $test_inst = $test->instruction_ur;
                    }

                    ////////
                    if(!empty( $credit_array_data)){
                    $result_array[] =[
                        'test_id' => $test->id,
                        'test_title' => $test_title,
                        'test_status' => $mainStatus,
                        'test_description' => $test_desc,
                        'test_instruction' => $test_inst,
                        'test_type' => $test->type,
                        'test_layout_type' => $test->test_type,
                        'accepted_percentage' => $test->accepted_percentage,
                        'allowed_time(min)' => $test->allowed_time,
                        'test_credits' => $credit_array_data,
                    ];
                    }
                }
                }
             
            }
            return response(['status' => 1,'data'=>$result_array]);  
        }
        else{
            return response(['status' => 1,'message'=>__('No Data Found',[],$lang),'data'=>$result_array]); 
        }
     
} catch (\Throwable $th) {
   dd($th);
    return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
}
     
    }





    public function storeTimerTime(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                // 'test_id.required' => __('The Test_id field is required',[],$lang),
                // 'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
                'attempt_id.required' => __('The Attempt_id field is required',[],$lang),
                'attempt_id.numeric' => __('The Attempt_id field must be numeric',[],$lang),
                'elapsed_time.required' => __('The Elapsed time field is required',[],$lang),
                'elapsed_time.date_format' => __('The Elapsed time field must be in (H:i:s) format',[],$lang),
           
            ];
            $validator = Validator::make($request->all(), [
                // 'test_id' => 'required|numeric',
                'attempt_id' => 'required|numeric',
                'elapsed_time' => 'required|date_format:H:i:s',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            // $test_id = $request->test_id;
            $attempt_id = $request->attempt_id;
            $elapsed_time = $request->elapsed_time;
        

            $get_attempt = TestAttempt::where('id',$attempt_id)->first();
            if($get_attempt == null){
                return response(['status' => 0,'message'=>__('Given Attempt_id does not exists in records',[],$lang)]);      
            }
            $credit_id = $get_attempt->credit_id;
         

            $check_user_attempt =TestAttempt::where('id',$attempt_id)->where('user_id',$user_id)->first();
            if($check_user_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Attempt For Current User',[],$lang)]);  
            }
            $test_id = $check_user_attempt->test_id;

            $check_user_attempt->current_time = $elapsed_time;
            $check_user_attempt->update();
          
            return response(['status' => 1,'message'=>__('Timer Elapsed Time Stored Succesfully',[],$lang)]);    
        
        } catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }



    
    public function markAsComplete(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            $test_id = $request->test_id;
        
        
            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);  
            }

            $check_quiz = QuizCredit::where('user_id',$user_id)->where('quiz_id',$test_id)->latest()->first();
            if($check_quiz == null){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            }
            $credit_id =  $check_quiz->id;
          
         
            $check_attempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)->where('credit_id',$credit_id)->first();
            if($check_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current Test Attempt',[],$lang)]);  
            }

            $is_unfinished =   $check_attempt->is_unfinished;
            if($is_unfinished){
                return response(['status' => 0,'message'=>__('Test Already Marked As UnFinished',[],$lang)]);   
            }

            $check_attempt->is_complete = 1;
            $check_attempt->update();
          
            return response(['status' => 1,'message'=>__('Test Marked As Completed By User Succesfully',[],$lang)]);    
        
        } catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }




        
    public function markAsUnFinished(Request $request)
    {
        try {
            $lang = get_lang($request);
            $messages = [
                'test_id.required' => __('The Test_id field is required',[],$lang),
                'test_id.numeric' => __('The Test_id field must be numeric',[],$lang),
            ];
            $validator = Validator::make($request->all(), [
                'test_id' => 'required|numeric',
            ],$messages);

            if($validator->fails()){
                return response(['status'=>0,'error' => $validator->errors()],500);
            }
        
            $user_id = Auth::id();
            $test_id = $request->test_id;
        
        
            $check_quiz_exists = Quiz::where('id',$test_id)->first();
            if($check_quiz_exists == null){
                return response(['status' => 0,'message'=>__('Given Test_id does not exists in records',[],$lang)]);  
            }

            $check_quiz = QuizCredit::where('user_id',$user_id)->where('quiz_id',$test_id)->latest()->first();
            if($check_quiz == null){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current User',[],$lang)]);    
            }
            $credit_id =  $check_quiz->id;
          
         
            $check_attempt = TestAttempt::where('user_id',$user_id)->where('test_id',$test_id)->where('credit_id',$credit_id)->first();
            if($check_attempt == null){
                return response(['status' => 0,'message'=>__('Invalid Test_id For Current Test Attempt',[],$lang)]);  
            }
            $is_complete =   $check_attempt->is_complete;
            if($is_complete){
                return response(['status' => 0,'message'=>__('Test Already Marked As Completed',[],$lang)]);   
            }
            $check_attempt->is_unfinished = 1;
            $check_attempt->update();
          
            return response(['status' => 1,'message'=>__('Test Marked As UnFinished By User Succesfully',[],$lang)]);    
        
        } catch (\Throwable $th) {
   
            dd($th);
            return response(['status' => 0,'message'=>__('SomeThing Went Wrong',[],$lang)]); 
        }
    }



    public function importPersonality(Excel $excel,Request $request)
    {

        if(!$request->hasFile('file')){
            $response['status'] = false;
            $response['message'] = 'Please upload excel file';
            return response()->json($response);
        }

        $file=$request->file;

        $import= new TestDataImport();
        $this->excel->import($import,$file);

        $totals=$import->gettotal();
        $counts=$import->getcount();
        $skips=$import->geterror();
        $message=$import->getmessage();

        if($skips > 0){
            $response['status'] = true;
            $response['message'] = 'Test Data Imported Successfully. TOTAL ROWS:-'.$totals.'. ROWS ACCEPTED:-'.$counts.'. ROWS REJECTED:-'.$skips;
            return response()->json($response);
        }
            else{
                $response['status'] = true;
            $response['message'] = 'Test Data Imported Successfully. TOTAL ROWS:-'.$totals.'. ROWS ACCEPTED:-'.$counts.'. ROWS REJECTED:-'.$skips;
            return response()->json($response);
        }

        // dd($file);
    }

}

