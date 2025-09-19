<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class PostController extends Controller
{
    public function form(Request $request){

        $vergikodu = $request->input('vergi_kodu');
        $aciklama = $request->input('description');
        $id = $request->input('id');
        if($id){
            $data = array('vergi_kodu'=>$vergikodu,'description'=>$aciklama);
            DB::table('vergi_kodu')->where('id',$id)->update($data);
            return redirect()->back()->with('success', 'Güncellendi...');
        }else{
            $time = date('Y-m-d H:i:s');
            $data = array('vergi_kodu'=>$vergikodu,'description'=>$aciklama,'created_at'=>$time);
            DB::table('vergi_kodu')->insert($data);
            return redirect()->back()->with('success', 'Kaydınız Başarıyla Oluşturuldu...');
        }
     }
    public function get(){
        $data = DB::select('select * FROM `vergi_kodu`');
        return view('vergi_kodu',compact('data'));
    }
    
    public function delete(Request $request){
        $id = $request->input('id');
        $data = DB::table('vergi_kodu')->where('id', '=', $id )->delete();
        return redirect()->back()->with('success', 'Başarıyla Silindi...');

    }

    
}
