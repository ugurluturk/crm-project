<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
});


Route::get('/users/login', function () {
    return view('login');
});

Route::get('/users/logout', 'LoginController@logout');

Route::get('/users/register', function () {
    return view('register');
});

Route::get('/dashboard/vergi_kodu', function () {
    return view('vergi_kodu');
});

Route::get('/dashboard/cariler', function () {
    return view('cariler');
});

Route::get('/dashboard/home', function () {
    return view('dashboard.table');
});

Route::get('/dashboard/sablonlar', function () {
    return view('sablonlar');
});


Route::get('/dashboard/single', function () {
    return view('single');
});

Route::get('/','LoginController@setUser');


Route::get('/dashboard/vergi_kodu','PostController@get');

Route::get('/dashboard/dosyalar','UploadController@get');

Route::get('/dashboard/cariler','CarilerController@get');

Route::get('/dashboard/cariler/{id}','CarilerController@show');

Route::get('/dashboard/dosyalar/{id}','UploadController@show');










Route::post('/login','LoginController@login');

Route::post('/register','RegisterController@store');

Route::post('/dashboard/vergi_kodu','PostController@form');

Route::post('/dashboard/cariler','CarilerController@form');

Route::post('/dashboard/upload','UploadController@form');

Route::post('/dashboard/cariler/sil','CarilerController@delete');

Route::post('/dashboard/dosyalar/sil','UploadController@delete');

Route::post('/dashboard/cariler/gonder','CarilerController@share');

Route::post('/dashboard/vergi_kodu/sil','PostController@delete');

Route::post('/dashboard/dosyalar/sil','UploadController@delete');

Route::post('/dashboard/dosyalar/update','UploadController@update');



Route::post('/dashboard/sablonlar/upload','CKEditorController@upload');
Route::post('/dashboard/sablonlar/sil','CKEditorController@delete');
Route::post('/dashboard/sablonlar/update','CKEditorController@update');
Route::get('/dashboard/sablonlar/edit/{id}','CKEditorController@show');
Route::get('/dashboard/sablonlar/ekle','CKEditorController@create');
Route::get('/dashboard/sablonlar','CKEditorController@get');
Route::get('/dashboard/sablonlar/show/{id}','CKEditorController@goster');



Route::post('/createcontact', 'ContactController@storeContact');
Route::get('/getcontacts', 'ContactController@getAllContacts');
Route::post('/dashboard/sablonlar', 'CKEditorController@upload')->name('ckeditor.image-upload');

Route::post('/sendMailcariler','CarilerController@sendMailcariler');
//Route::get('/dashboard/cariler','CarilerController@getPdfs');
/*Uploads Filess */
Route::get('/dashboard/uploads','UploadController@getPdfs');
Route::post('/dashboard/uploadPdf','UploadController@pdf');
Route::post('/sendMailMulti','UploadController@sendMailMulti');

Route::post('/single/upload','UploadController@singleUpload');
