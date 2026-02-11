<?php

use Illuminate\Support\Facades\Route;

// 1. Alamat Halaman Utama
Route::get('/', function () {
    return view('welcome');
});

// 2. Alamat Halaman Panduan
Route::get('/panduan', function () {
    return view('panduan');
});

// 3. Alamat Halaman Contact
Route::get('/contact', function () {
    return view('contact');
});