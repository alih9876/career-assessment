<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;


class AdminDashboardController extends Controller
{
    //
    function login(Request $request)
    {
    
    $attr = $request->validate([
      'email' => 'required|string|email|',
      'password' => 'required|string|min:6'
    ]);
            if (!Auth::attempt($attr)) {
                    return response([
                        'message' => ['These credentials do not match our records.']
                    ], 404);
          }
          else{
           $user = Auth::id();
           $user = User::find($user);
          if($user->hasRole('admin'))
           {
               return redirect('/admin/dashboard');
           }
           else{
            return redirect('/');
           }
      }
    }

}
