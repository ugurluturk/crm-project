<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;

class CarilerController extends Controller
{       
    

      public function form(Request $request){

        $firma_kodu = $request->input('firma_kodu');
        $firma_unvan = $request->input('firma_unvan');
        $firma_tel = $request->input('firma_tel');
        $firma_email = $request->input('firma_email');
        $sicil_no = $request->input('sicil_no');
        $firma_vkn = $request->input('firma_vkn');
        $id = $request->input('id');

        if($id){
            $data = array('firma_kodu'=>$firma_kodu,'firma_unvan'=>$firma_unvan,'sicil_no'=>$sicil_no,'firma_tel'=>$firma_tel, 'firma_email'=>$firma_email, 'firma_vkn'=>$firma_vkn);
            DB::table('cariler')->where('id',$id)->update($data);
            return redirect()->back()->with('success', 'Güncellendi...');
        }else{
            $time = date('Y-m-d H:i:s');
            $data = array('firma_kodu'=>$firma_kodu,'firma_unvan'=>$firma_unvan,'sicil_no'=>$sicil_no,'firma_tel'=>$firma_tel,'firma_email'=>$firma_email,'firma_vkn'=>$firma_vkn, 'created_at'=>$time);
            DB::table('cariler')->insert($data);
            return redirect()->back()->with('success', 'Kaydınız Başarıyla Oluşturuldu...');
        }
     }

     public function sendMailcariler(Request $request){
        $myCheckboxes = $request->checkedVal;
        $sablon = DB::select("select * from sablonlar where id = $request->sablon_id");
        $sablon_html = $sablon[0]->sablon;
        for ($i = 0; $i < count($myCheckboxes); $i++) {
          $cari_id = $myCheckboxes[$i];
          $data= DB::select("select `c`.sicil_no, `c`.firma_unvan,`c`.firma_tel,`c`.firma_email from `cariler` `c`
          where `c`.id = $cari_id 
          ");
          if($data){
          $firma_unvan = $data[0]->firma_unvan;
          $firma_tel = $data[0]->firma_tel;
          $firma_email = $data[0]->firma_email;
       
          $healthy = ["{firma_unvan}", "{tel}", "{mail}"];
          $yummy   = [$firma_unvan, $firma_tel,$firma_email];
          $newPhrase = str_replace($healthy, $yummy, $sablon_html);
          $mailData = array('content'=>$newPhrase);


         Mail::send('mail', $mailData, function($message) use($firma_email)
          
          {

            
            $toplumail = explode(",", $firma_email);

             $message->setTo($toplumail, 'Metin Keser Mailing');

            $message->subject ('Metin Keser Mail');
            
             $message->from('bey@metinkeser.com','Metin Keser');
          });
        }
         
        }
        return redirect()->back()->with('success','Başarıyla Gönderildi');
       
      }

    public function get(){
        $data = DB::select('select * FROM `cariler`');
        $sablonlar = DB::select('select * FROM `sablonlar`');
        return view('cariler',compact('data','sablonlar'));
    }
    public function show($id){
        $data = DB::select("select * FROM `dosyalar` WHERE cari_id = $id");
        return view('carilerDetay',compact('id','data'));
    }
    public function delete(Request $request){
        $id = $request->input('id');
        $data = DB::table('cariler')->where('id', '=', $id )->delete();
        return redirect()->back()->with('success', 'Başarıyla Silindi...');

    }
    
}
