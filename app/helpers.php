<?php
use App\Models\User;
use App\Models\Quiz;
use App\Models\QuestionOption;
use App\Models\TestCredit;
use App\Models\TestSubmission;
use Illuminate\Support\Facades\Cache;
use Twilio\Rest\Client;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Str;
use App\Models\SiteConfig;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image as Image; //to use Intervention/image  see this docomentation http://image.intervention.io/getting_started/installation


function settings($key)
{
$get_setting = SiteConfig::where('name',$key)->first();
if($get_setting){
$value = $get_setting->value;
}
else{
    $value = null;
}
// dd($value);
return $value;
	// static $settings;
	// if(is_null($settings))
	// {
	// 	$settings = Cache::remember('config', 24*60, function() {
	// 		return SiteConfig::all()->pluck('value', 'name')->toArray();
	// 	});
	// }
	// return (is_array($key)) ? array_only($settings, $key) : (isset($settings[$key]) ? $settings[$key] : '');
}



function getQuizName($quiz_id)
{

$get_quiz = Quiz::where('id',$quiz_id)->first();
$value = $get_quiz->title;
return $value;

}



function getCoreTestOptionInfo($label,$question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->where('label',$label)->first();
if($get_info){
$value = $get_info->value;
$value_ur = $get_info->value_ur;
}
else{
    $value = '';
    $value_ur = '';  
}

$data = [
'value' => $value,
'value_ur' => $value_ur,
];
// dd($data);
return $data;

}




function get3dTestSideAInfo($side_index,$question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->where('label','Side A')->first();
if($get_info){
$value = json_decode($get_info->value);
$value_ur = json_decode($get_info->value_ur);
$value_answer = $value[$side_index-1];
$value_ur_answer = $value_ur[$side_index-1];
}
else{
    $value_answer = '';
    $value_ur_answer = '';  
}

$data = [
'value' => $value_answer,
'value_ur' => $value_ur_answer,
];
// dd($data);
return $data;

}


function get3dTestAllAnswers($question_id)
{
$data = array();
$get_info = TestSubmission::where('question_id',$question_id)->get();
// dd($get_info);
if(!$get_info->isEmpty()){
    return $get_info;
}
else{
return null;
}

}






function getSpatialTestAllAnswers($question_id)
{
$data = array();
$get_info = TestSubmission::where('question_id',$question_id)->get();
// dd($get_info);
if(!$get_info->isEmpty()){
    return $get_info;
}
else{
return null;
}

}



function getSpatialTestAllAnswerOptions($question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->get();
// dd($get_info);
if(!$get_info->isEmpty()){
    return $get_info;
}
else{
return null;
}

}




function getTestsCount($credit_id)
{
    $CheckCountTest = TestCredit::where('credit_id',$credit_id)->get();
    $CheckCountTestInfo = $CheckCountTest->count();
    return $CheckCountTestInfo;

}





function get3dTestSideA($side_index,$question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->where('label','Side A')->first();
if($get_info){
$value = json_decode($get_info->value);
$value_ur = json_decode($get_info->value_ur);
$value_answer = $value[$side_index-1];
$value_ur_answer = $value_ur[$side_index-1];
}
else{
    $value_answer = '';
    $value_ur_answer = '';  
}

$data = [
'value' => $value_answer,
'value_ur' => $value_ur_answer,
];
// dd($data);
return $data;

}





function get3dTestSideBInfo($side_index,$question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->where('label','Side B')->first();
if($get_info){
$value = json_decode($get_info->value);
$value_ur = json_decode($get_info->value_ur);
$value_answer = $value[$side_index-1];
$value_ur_answer = $value_ur[$side_index-1];
}
else{
    $value_answer = '';
    $value_ur_answer = '';  
}

$data = [
'value' => $value_answer,
'value_ur' => $value_ur_answer,
];
// dd($data);
return $data;

}






function get3dTestSideCInfo($side_index,$question_id)
{
$data = array();
$get_info = QuestionOption::where('question_id',$question_id)->where('label','Side C')->first();
if($get_info){
$value = json_decode($get_info->value);
$value_ur = json_decode($get_info->value_ur);
$value_answer = $value[$side_index-1];
$value_ur_answer = $value_ur[$side_index-1];
}
else{
    $value_answer = '';
    $value_ur_answer = '';  
}

$data = [
'value' => $value_answer,
'value_ur' => $value_ur_answer,
];
// dd($data);
return $data;

}






function get_lang($request){
    $lang = "en";
    if($request->header('Accept-Language')=="ur")
    {
        $lang = $request->header('Accept-Language');
    }
    return $lang;
}

function deleteMedia($filepath){
        
                  
    File::delete($filepath);
        
}


function deleteImage($filepath){
        
                  
    File::delete($filepath);
        
}


function storeMedia(Request $request,$filename){
        
    if($request->hasFile($filename)) {          
       
        // Get filename with extension            
        $filenameWithExt = $request->file($filename)->getClientOriginalName();
   
        
        // Get just filename
        $fileOriginalname = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
        // Get just ext
        $extension = $request->file($filename)->getClientOriginalExtension();
        //Filename to store
        $stringWithoutSpaces = str_replace(' ', '', $fileOriginalname);
        $fileNameToStore = $stringWithoutSpaces. time().'.'.$extension;    
        // dd( $fileNameToStore);                  
        // Upload Image
    
        $file = request()->file($filename);
        //$file->store('/', ['disk' => 'uploaded_files']);

        
        $request->file($filename)->move(public_path("/uploaded_media_files"), $fileNameToStore);

        return 'uploaded_media_files/'.$fileNameToStore;
        
    }
}



function storeImage(Request $request,$filename){
        
    if($request->hasFile($filename)) {          
               
        $filenameWithExt = $request->file($filename)->getClientOriginalName();

        $fileOriginalname = pathinfo($filenameWithExt, PATHINFO_FILENAME);            
        // Get just ext
        $extension = $request->file($filename)->getClientOriginalExtension();
        //Filename to store
        $stringWithoutSpaces = str_replace(' ', '', $fileOriginalname);
        $fileNameToStore = $stringWithoutSpaces. time().'.'.$extension;    
     
        $file = request()->file($filename);
        //$file->store('/', ['disk' => 'uploaded_files']);
        $request->file($filename)->move(public_path("/images"), $fileNameToStore);

        return 'images/'.$fileNameToStore;
        
    }
}


function send_whatsapp_message($to_phone,$message_body = '', $sid = '', $variables = []){
   
    try {
        $twilioSid = env('TWILIO_SID');
        $twilioAuthToken = env('TWILIO_AUTH_TOKE');
        $twilioPhoneNumber = env('TWILIO_PHONE_NUMBER');
        $twilioMessageSID = env('TWILIO_MESSAGE_SERVICE_SID');
        $twilio = new Client($twilioSid, $twilioAuthToken);
    
        // $message = $twilio->messages->create("whatsapp:" . $to_phone, 
        //          [   
        //             "from" => "whatsapp:" . $twilioPhoneNumber,
        //             "body" => $message_body
        //          ]
                 
        // );
        $message = $twilio->messages->create("whatsapp:" . $to_phone, 
                 [   
                    "contentSid" => $sid,
                    "from" => "whatsapp:" . $twilioPhoneNumber,
                    // "body" => $message_body
                    "contentVariables" => json_encode($variables),  
                    "messagingServiceSid" => $twilioMessageSID,
                 ]
                 
        );
        // return $message;
        return $message->body;
     
    } catch(Twilio\Exceptions\RestException $ex){
        dd($ex);
        return $ex; }
        catch(Exception $e){
            dd($e);
            return $e; }
    
      
}



function send_whatsapp_message_for_report($to_phone, $sid = '', $variables = []){
   
    try {
      
        $twilioSid = env('TWILIO_SID');
        $twilioAuthToken = env('TWILIO_AUTH_TOKE');
        $twilioPhoneNumber = env('TWILIO_PHONE_NUMBER');
        $twilioMessageSID = env('TWILIO_MESSAGE_SERVICE_SID');
        $twilio = new Client($twilioSid, $twilioAuthToken);
    
        // $message = $twilio->messages->create("whatsapp:" . $to_phone, 
        //          [   
        //             "from" => "whatsapp:" . $twilioPhoneNumber,
        //             "body" => $message_body
        //          ]
                 
        // );
        $message = $twilio->messages->create("whatsapp:" . $to_phone, 
                 [   
                    "contentSid" => $sid,
                    "from" => "whatsapp:" . $twilioPhoneNumber,
                    "contentVariables" => json_encode($variables),  
                    "messagingServiceSid" => $twilioMessageSID,
                 ]
                 
        );
        // return $message;
        return $message->body;
     
    } catch(Twilio\Exceptions\RestException $ex){
        dd($ex);
        return $ex; }
        catch(Exception $e){
            dd($e);
            return $e; }
    
      
}


?>