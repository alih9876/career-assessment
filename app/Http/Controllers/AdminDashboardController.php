<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\EndUser;
use App\Models\SiteConfig;
use Carbon\Carbon;
// use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\App;
use Datatables;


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
        // $bookings = Booking::orderBy('id','desc')->limit(10)->get();
    
  
        return view('admin.dashboard',compact('site_config_settings','users'));
    }



    public function destroyuser(Request $request)
    {
        $user = EndUser::find($request->id);    
        if($user){
             if($user->delete()){
                
                return response()->json([
                    'success' => true,
                    'message' => 'User Deleted Successfully!'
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



    public function showuser($id)
    {
        $user = EndUser::find($id);
        $site_config_settings = SiteConfig::all();
        return view('admin.users.show',compact('user','site_config_settings'));
    }


function showAllUsers($number = 25){
    $slug = 1;
    $baseUrl = URL::to('/');
    $users = EndUser::all();
    $users = EndUser::paginate($number);
    $site_config_settings = SiteConfig::all();
    return view('admin.users.showAll',compact('users','slug','baseUrl','site_config_settings'));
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


    ->addColumn('action', function(EndUser $user){         
                return '<div style="color:white"> 
                            <a href="'.route('admin.user.show',$user->id).'" class="badge badge-primary">View</a>
                            <a href="'.route('admin.user.edit.show',$user->id).'" class="badge badge-primary">Edit</a>
                            <a data-id='.$user->id.' href="#" class="badge badge-danger delete-user">Delete</a>
                             
                        <div>';
    
    })

  


    ->rawColumns(['action','name','user_id','phone','gender','status'])

    
    ->make(true);
}




public function showEditUser($id){
   
    $user = EndUser::find($id);
$site_config_settings = SiteConfig::all();
    return view('admin.users.edit',compact('user','site_config_settings'));
}


public function showAddUser(){
  
    $site_config_settings = SiteConfig::all();
    return view('admin.users.add',compact('site_config_settings'));
    // return view('admin.category.add');
}

public function createUser(Request $request){
        
    // $permissions = array();
    // $permissions = $request->permission;
    $lang = App::getLocale();
  
  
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
            $payment_instruction = SiteConfig::where('name','payment_instructions_en')->first();
            $test_instruction = SiteConfig::where('name','test_guidelines_en')->first();
            if($payment_instruction){
                $pay_instruction = $payment_instruction['value'];
            }
            else{
                $pay_instruction = null;  
            }

            if($test_instruction){
                $te_instruction = $test_instruction['value'];
            }
            else{
                $te_instruction = null;  
            }

        }
        else{
            $payment_instruction = SiteConfig::where('name','payment_instructions_ur')->first(); 
            $test_instruction = SiteConfig::where('name','test_guidelines_ur')->first();
            if($payment_instruction){
                $pay_instruction = $payment_instruction['value'];
            }
            else{
                $pay_instruction = null;
            }

            if($test_instruction){
                $te_instruction = $test_instruction['value'];
            }
            else{
                $te_instruction = null;  
            }
        }
        if($pay_instruction != null){
            $response_two = send_whatsapp_message($request->phone,$pay_instruction);
        }
        if($te_instruction != null){
            $response_three = send_whatsapp_message($request->phone,$te_instruction);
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


    function logout(Request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
