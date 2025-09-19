<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;

class CKEditorController extends Controller
{
    public function upload(Request $request)
    {
        
            $sablon = $request->input('sablon'); 
            $title = $request->input('title');
                $time = date('Y-m-d H:i:s');
                $data = array('sablon'=>$sablon,'title'=>$title,'created_at'=>$time);
                DB::table('sablonlar')->insert($data);
                return redirect()->intended('/dashboard/sablonlar')->with('success', 'Şablon Başarıyla Oluşturuldu...');
    }
    public function create(){
        return view('sablonlar.create');
    }
    public function get(){
        $sablonlar = DB::select('select * FROM `sablonlar`');
        return view('sablonlar.index',compact('sablonlar'));
    }
    public function show($id){
        $data = DB::select("select * FROM `sablonlar` WHERE id = $id");
        return view('sablonlar.edit',compact('id','data'));
    }
    public function goster($id){
        $data = DB::select("select * FROM `sablonlar` WHERE id = $id");
        return view('sablonlar.show',compact('id','data'));
    }
    public function update(Request $request){
        $sablon = $request->input('sablon'); 
        $title = $request->input('title');
        $id = $request->input('id');
        $data = array('sablon'=>$sablon,'title'=>$title);
        DB::table('sablonlar')->where('id',$id)->update($data);
        return redirect()->intended('/dashboard/sablonlar')->with('success', 'Şablon Güncellendi...');

    }
    public function delete(Request $request){
        $id = $request->input('id');
        $data = DB::table('sablonlar')->where('id', '=', $id )->delete();
        return redirect()->intended('/dashboard/sablonlar')->with('success', 'Şablon Silindi...');

    }

    
}