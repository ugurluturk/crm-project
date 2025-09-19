<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;

class LoginController extends Controller
{
   public function login(request $request){
       
    $email = $request->input('email');
    $password = $request->input('password');
    $pass = md5($password);

    $checkLogin = DB::table('users')->where(['email'=>$email,'password'=>$pass])->get();
    if(count($checkLogin)  >0)
    {
        $user_id = $checkLogin[0]->id;
        $user_name = $checkLogin[0]->name;
        Session::put('user_id', $user_id);
        Session::put('user_name', $user_name);
        return redirect()->intended('/dashboard');
    }
    else{
            return redirect()->back()->with('error', 'Email adresiniz veya parolanız hatalıdır.');
    }

   }
   public function setUser(){
       $user_id = session()->get('user_id');
       if($user_id){
        return redirect()->intended('/dashboard');
       }else{
        return redirect()->intended('/users/login');
       }
   }
   public function logout(){
    Session::flush();
    return  redirect()->intended('/');
  }


}
