<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);

// 1. Route /hello -> menampilkan teks
Route::get('/hello', function () {
    return "Hello Laravel!";
});

// 2. Route /about -> menampilkan nama dan NIM mahasiswa
Route::get('/about', function () {
    return "Nama: Adefriko Razzaqumullah | NIM: 245150707111022";
});

// 3. Route /home -> diarahkan ke HomeController@index
Route::get('/home', [HomeController::class, 'index']);