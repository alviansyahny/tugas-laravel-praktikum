<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Misal nanti kamu punya Model bernama Proyek
// use App\Models\Proyek; 

class AlvinController extends Controller
{
    // Fungsi yang sudah kamu buat
    public function belajar()
    {
        return view('belajar');
    }

    // Ini contoh FUNCTION BARU untuk mengambil data Model
    public function daftarProyek() 
    {
        // Di sini biasanya kita panggil Model, misal:
        // $proyek = Proyek::all(); 
        
        return view('proyek');
    }
}