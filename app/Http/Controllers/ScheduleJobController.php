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

class ScheduleJobController extends Controller
{
    public function check_and_send_test_report()
    {
        $getList = CompleteAttempt::where('report_sent',0)->where('status',1)->get();
        if(!$getList->isEmpty()){
            $true = 0;
            foreach ($getList as $key => $list) {
                $completedAt = Carbon::parse($list->completed_at);
                $currentTime = Carbon::now();
                $differenceInMinutes = $currentTime->diffInMinutes($completedAt);
                // If you need to know if the time is in past or future
                $differenceInMinutesFuture = $currentTime->diffInMinutes($completedAt, false);
                // dd($differenceInMinutes);
                if($differenceInMinutes == 61){  // Past One Hour
                    $true = 1;
                    $getUserName = EndUser::where('id',$list->user_id)->first();
                    $userName = $getUserName->name;
                    $userPhone = $getUserName->phone;
                    $encryptedCreditId = Crypt::encrypt($list->credit_id);
                    $customURL = route('generate-report',['credit_id' => $encryptedCreditId]);
                 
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
                    if($response_one){ //Report Sent
                        $list->report_sent = 1;
                        $list->update();
                    }
                } 
            }
            if($true){
                return "Required Reports Sent";
            }
            else{
                return "Time Difference Is Less Than 1 hour Still";
            }
        }
        else{
            return "No Records In Table";
        }
      
    }

}
