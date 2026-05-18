<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampahController;

Route::get('/', function () {
    return view('home');
});

Route::view('/profil', 'profil');
Route::view('/kontak', 'kontak');

Route::resource('sampah', SampahController::class);