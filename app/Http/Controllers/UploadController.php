<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Mail;
class UploadController extends Controller
{
  public function delete(Request $request){
    $id = $request->input('id');
    $data = DB::table('dosyalar')->where('id', '=', $id )->delete();
    return redirect()->back()->with('success', 'Başarıyla Silindi...');

}

    public function getPdfs(){
        $data = DB::select("select `d`.vergi_kodu,`d`.dosya_name,`d`.dosya_path,`c`.firma_unvan,`c`.sicil_no,`c`.firma_vkn,`d`.id,`d`.created_at from `dosyalar` `d`
        LEFT JOIN `cariler` `c` on `c`.id = `d`.cari_id where `d`.status=0
        ORDER BY `d`.id DESC
        ");
        $datalar = DB::select("select `d`.vergi_kodu,`d`.dosya_name,`d`.dosya_path,`c`.firma_unvan,`c`.sicil_no,`c`.firma_vkn,`d`.id,`d`.created_at from `dosyalar` `d`
        LEFT JOIN `cariler` `c` on `c`.id = `d`.cari_id where `d`.status=1
        ORDER BY `d`.id DESC
        ");
        $sablonlar = DB::select('select * FROM `sablonlar`');
        return view('upload',compact('data','sablonlar','datalar'));
    }

    public function pdf(Request $request){
      $uploadedFile = $request->file('file');
      $parser = new \Smalot\PdfParser\Parser();
      foreach($uploadedFile as $file){
          $new_name = '/'.time().'-'.rand(). '.' . $file->getClientOriginalExtension();
          $original_name = $file->getClientOriginalName();
          $path =base_path()."/public/pdfs";
          $file->move( $path , $new_name);

          $pdf    = $parser->parseFile("pdfs/$new_name");
          $details  = $pdf->getPages();
          foreach ($details as $page) {
           $vkn = "";
           $vknCode = "";
              $string =  mb_convert_encoding($page->getText(), "UTF-8");
              $data =  mb_strtolower($string, 'UTF-8');
              if (strpos($data, 'numarasi') !== false) {
                $result=preg_match_all('/(?<=(numarasi))(\s\w*)/',$data,$matches);
                $vknParse = $matches[0];
                $vkn=implode(" ",$vknParse);
              }
              if (strpos($data, 'ana vergi kodu') !== false) {
                $result=preg_match_all('/(?<=(ana vergi kodu))(\s\w*)/',$data,$matches);
                $vknCodeParse = $matches[0];
                $vknCode=implode(" ",$vknCodeParse);
              }
              if (strpos($data, 'toplam') !== false) {
                $newData= str_replace(",","_",$data);
                $result=preg_match_all('/(?<=\btoplam\s)(?:[\w-]+)/',$newData,$matches);
                $toplamParse = $matches[0];
                $toplam=implode(" ",$toplamParse);
                $total_fiyat = str_replace("_",".",$toplam);
              }
              if (strpos($data, 'sicil') !== false) {
                $newData= str_replace(",","_",$data);
                $result=preg_match_all('~(?<!\S)\S{28}(?!\S)~',$newData,$matches);
                $sicil = $matches[0];
                $sicil_no=implode(" ",$sicil);
                $sicil_no_code=trim($sicil_no,"\t");
              }else{
                $sicil_no_code = 0;
              }
              $new_string= trim($vkn,"\t");
              $new_string_code=trim($vknCode,"\t");
              $data_vergi = DB::select("select * from vergi_kodu where vergi_kodu='$new_string_code'");
              $time = date('Y-m-d H:i:s');
              if($sicil_no_code == 0){
                $data = DB::select("select * from cariler where firma_vkn='$new_string'");
                if($data){
                   if($data_vergi){
                    $cari_id = $data[0]->id;
                    $vergi_kodu_id = $data_vergi[0]->id;
                      $data = array('cari_id'=>$cari_id,'vergi_kodu_id'=>$vergi_kodu_id,'vergi_kodu'=>$new_string_code,
                      'dosya_name'=>$original_name,'dosya_path'=>$new_name,'toplam_tutar' => $total_fiyat, 'created_at'=>$time);
                      DB::table('dosyalar')->insert($data);
      
                    }else{
                      return redirect()->back()->with('error', 'Vergi Kimlik Numarası Kayıtlı Değil. Lütfen İlk Önce VKN No Ekleyiniz!!!');
                    }    
                }else{
                    return redirect()->back()->with('error', 'Müşteri Kayıtlı Değil.Lütfen İlk Önce Müşteri Ekleyiniz!!!');
                }
              }else{
                $data = DB::select("select * from cariler where sicil_no='$sicil_no_code'");
                if($data){
                  $cari_id = $data[0]->id;
                  DB::table('dosyalar')->insert([
                    'cari_id'=>$cari_id,
                    'dosya_name'=>$original_name,
                    'dosya_path'=>$new_name,
                    'created_at'=>$time
                  ]);
                }else{
                  return redirect()->back()->with('error', 'Bu sicil numarasına ait kayıt bulunamadı!!!');
                }
               
              }
               
             
            }
  
      }
      return redirect()->back()->with('success', 'Başarıyla Eklendi.');

    }
    public function singleUpload(Request $request){
      $uploadedFile = $request->file('file');
      $parser = new \Smalot\PdfParser\Parser();
      foreach($uploadedFile as $file){
          $new_name = '/'.time().'-'.rand(). '.' . $file->getClientOriginalExtension();
          $original_name = $file->getClientOriginalName();
          $path =base_path()."/../public_html/pdfs";
          $file->move( $path , $new_name);

          $pdf    = $parser->parseFile("pdfs/$new_name");
          $details  = $pdf->getPages();
          foreach ($details as $page) {
           
              $string =  mb_convert_encoding($page->getText(), "UTF-8");
              $data =  mb_strtolower($string, 'UTF-8');
    
        if (strpos($data, 'sicil') !== false) {
          $newData= str_replace(",","_",$data);
          $result=preg_match_all('~(?<!\S)\S{28}(?!\S)~',$newData,$matches);
          $sicil = $matches[0];
          $sicil_no=implode(" ",$sicil);
        }
        print_r($sicil_no);

       /* if (strpos($data, 'numarasi') !== false) {
          $result=preg_match_all('/(?<=(numarasi))(\s\w*)/',$data,$matches);
          $vknParse = $matches[0];
          $vkn=implode(" ",$vknParse);
        }
        $new_string=trim($vkn,"\t");
        $new_string_code=trim($vknCode,"\t");*/

      }
    }

    }
    public function sendMailMulti(Request $request){
      $myCheckboxes = $request->checkedVal;
      $sablon = DB::select("select * from sablonlar where id = $request->sablon_id");
      $sablon_html = $sablon[0]->sablon;
     // dd(count($myCheckboxes));
      for ($i = 0; $i < count($myCheckboxes); $i++) {
        $dosya_id = $myCheckboxes[$i];
        $data= DB::select("select `v`.description,`d`.cari_id,`d`.dosya_path,`d`.toplam_tutar,`c`.sicil_no, `c`.firma_unvan,`c`.firma_tel,`c`.firma_email from `dosyalar` `d`
        LEFT JOIN `cariler` `c` on `c`.id = `d`.cari_id
        LEFT JOIN `vergi_kodu` `v` on `v`.id = `d`.vergi_kodu_id
        where `d`.id = $dosya_id 
        ");
        if($data){
        $firma_unvan = $data[0]->firma_unvan;
        $firma_tel = $data[0]->firma_tel;
        $firma_email = $data[0]->firma_email;
        $dosya_path = $data[0]->dosya_path;
        $description = $data[0]->description;
        $toplam_tutar = $data[0]->toplam_tutar;
        DB::table('dosyalar')->where('id',$dosya_id)->update(['status' => 1]);
        $healthy = ["{firma_unvan}", "{tel}", "{mail}","{vergi_turu}","{toplam_tutar}"];
        $yummy   = [$firma_unvan, $firma_tel,$firma_email,$description,$toplam_tutar];
        $newPhrase = str_replace($healthy, $yummy, $sablon_html);
        //$path =base_path()."/../public_html/pdfs";
        $mailData = array('content'=>$newPhrase);
        Mail::send('mail', $mailData, function($message) use($dosya_path,$firma_email) {
          $toplumail = explode(",", $firma_email);

          $message->setTo($toplumail, 'Metin Keser Mailing');

         $message->subject ('Metin Keser Mail');
         
          $message->from('bey@metinkeser.com','Metin Keser');
        });
      }
       
      }
      return redirect()->back()->with('success','Başarıyla Gönderildi');
     
    }
    
  
}
