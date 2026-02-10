<?php

use Illuminate\Support\Facades\Route;
// Wajib tambah baris ini agar AlvinController dikenali!
use App\Http\Controllers\AlvinController;

// Route untuk Halaman Beranda (menggunakan View)
Route::get('/', function () {
    return view('beranda'); 
});

// Route untuk Halaman Profil (hanya teks polos)
Route::get('/profil', function () {
    return "Ini adalah halaman profil si Alvin.";
});

// Route untuk Halaman Belajar (menggunakan Controller)
Route::get('/belajar', [AlvinController::class, 'belajar'])->name('halaman.belajar');