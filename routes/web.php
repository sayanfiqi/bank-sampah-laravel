<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SampahController;

Route::get('/', function () {
    return redirect('/sampah');
});

Route::resource('sampah', SampahController::class);