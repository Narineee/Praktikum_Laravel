<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('welcome');
});

//rute latihan baru
Route::get('/halo', function() {
    return "Halo! selamat datanga di praktikum laravel pertama anda.";
});

//rute dengan parameter
Route::get('/mahasiswa/{nia}', function($nama) {
    return "Selamat Datang, Mahasiswa: " . $nama;
});

Route::get('/profil', function() {
    return view('Profil', ['nama_user' => 'Hasnia']);
});

Route::get('/kalkulator/{angka1}/{angka2}', function($angka1, $angka2) {
    $hasil = $angka1 + $angka2;
    return "Hasil penjumlahan: ". $hasil;
});

Route::get('/barang', [BarangController::class, 'index']);
Route::get('/barang/detail/{nama}', [BarangController::class, 'detail']);