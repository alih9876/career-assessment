<?php
use App\Models\User;
use App\Models\Quiz;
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
$value = $get_setting->value;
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


function send_whatsapp_message($to_phone,$message_body){
   
    try {
        $twilioSid = env('TWILIO_SID');
        $twilioAuthToken = env('TWILIO_AUTH_TOKE');
        $twilioPhoneNumber = env('TWILIO_PHONE_NUMBER');
        
        $twilio = new Client($twilioSid, $twilioAuthToken);
        $message = $twilio->messages
        ->create("whatsapp:" . $to_phone, // recipient's WhatsApp number
                 [
                     "from" => "whatsapp:" . $twilioPhoneNumber,
                     "body" => $message_body,
                 ]
        );
        // dd( $message->sid);
        return $message->sid;
    } catch(Twilio\Exceptions\RestException $ex){
        dd($ex);
        return $ex; }
        catch(Exception $e){
            dd($e);
            return $e; }
    
      
}



?>