<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EndUser;
use App\Models\SiteConfig;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Twilio\Rest\Client;

class EndUserController extends Controller
{
    //
    public function userSignupApi(Request $request )
    {
        try {
            $lang = get_lang($request);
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
                return response(['status'=>0,'error' => $validator->errors()],500);
            }

            $gender = $request->gender;
            if($gender != 'Male' && $gender != 'Female'){
                return response(['status'=>0,'error' => __('Invalid gender value. It must be either Male Or Female',[],$lang)],500);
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

            $random_user_id = rand(1,9999999);
            $random_user_name = $request->name.'_'.$random_user_id;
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
Password:  ".$random_password."";

            $response_one = send_whatsapp_message($request->phone,$messages_body_one);
            if($lang == 'en'){
                $pay_instruction =settings('payment_instructions_en');
                $te_instruction =settings('test_guidelines_en');

             
            }
            else{
                $pay_instruction =settings('payment_instructions_ur');
                $te_instruction =settings('test_guidelines_ur');
           
            }
            if($pay_instruction != null){
                $response_two = send_whatsapp_message($request->phone,$pay_instruction);
            }
            if($te_instruction != null){
                $response_three = send_whatsapp_message($request->phone,$te_instruction);
            }
            $user = new EndUser;
            $user->name = $request->name;
            $user->user_name =  $random_user_name;
            $user->password =  $updated_password;
            $user->father_name = $request->father_name;
            $user->age = $request->age;
            $user->gender = $request->gender;
            $user->grade = $request->grade;
            $user->phone = $request->phone;
            $user->city = $request->city;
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
                    // dd($accessToken);
                    return response(['status' => 1,'data'=>$uCHeckUserID,'token'=>$accessToken]);
                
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

}
