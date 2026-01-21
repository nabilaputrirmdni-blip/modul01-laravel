<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
    // return view('welcome');
// });

Route::get('/', function () { 
return view('home'); 
}); 

Route::get('/profil', function () { 
$nama = 'Muhammad Husni Syahbani'; 
return view('profil', compact('nama')); 
}); 

Route::get('/jadwal', function () { 
return view('jadwal'); 
}); 

// Route kontak
Route::get('/kontak', function () {
    $email = 'MuhammadHusniSyahbani@email.com';
    $no_hp = '081234567890';
    return view('kontak', compact('email', 'no_hp'));
});