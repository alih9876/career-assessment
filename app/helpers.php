<?php
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Twilio\Rest\Client;


function get_lang($request){
    $lang = "en";
    if($request->header('Accept-Language')=="ur")
    {
        $lang = $request->header('Accept-Language');
    }
    return $lang;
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