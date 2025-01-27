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
use App\Models\TestAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizCredit;
use App\Models\TestResultData;
use App\Models\EndUser;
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
        // return $message->body;
        return true;
     
    } catch(Twilio\Exceptions\RestException $ex){
        return false;
        dd($ex);
        return $ex; }
        catch(Exception $e){
            return false;
            dd($e);
            return $e; }
    
      
}



 function generateReportData($credit_id){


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

    // $checkSpatialTestAttempt->question_id = 260;
    // $checkSpatialTestAttempt->is_complete = 0;
    // $checkSpatialTestAttempt->questions_submitted= 12;
    // $checkSpatialTestAttempt->spatial_obtained= null;
    // $checkSpatialTestAttempt->spatial_total= null;
    // $checkSpatialTestAttempt->spatial_report_level= null;
    // $checkSpatialTestAttempt->spatial_level= null;
    // $checkSpatialTestAttempt->spatial_percent= null;
    // $checkSpatialTestAttempt->submission_percentage= null;
    // $checkSpatialTestAttempt->update();
  

    // $get_info = TestSubmission::where('credit_id',$credit_id)->where('test_id',6)->orderBy('id','DESC')->get();
    // $get_info = TestSubmission::where('credit_id',$credit_id)->where('test_id',6)->where('question_id',261)->orderBy('id','DESC')->get();
    // $get_info = TestSubmission::where('credit_id',$credit_id)->where('test_id',6)->where('question_id',261)->delete();
    // dd($get_info);
 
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

    return $data;
}


?>