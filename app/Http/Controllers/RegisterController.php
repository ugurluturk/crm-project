<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class RegisterController extends Controller
{
    public function store(request $request){
        $data = DB::select("select * from users where email = '$request->email'");
        if(!$data){
            if($request->password!=$request->confirm){
                return redirect()->back()->with('error', 'Parolalar Eşleşmedi!!');
            }
            else
            {
                $name = $request->input('name');
                $email = $request->input('email');
                $password = $request->input('password');
                $pass = md5($password);
    
                $data = array('name'=>$name,"email"=>$email,'password'=>$pass);
                
                DB::table('users')->insert($data);
                 
                return redirect()->back()->with('success', 'Üyeliğiniz Başarıyla Oluşturuldu...');
                
            }

        }else{
            return redirect()->back()->with('error', 'Böyle Bir Kullanıcı Vardır.');

        }
       

      


    }
}
