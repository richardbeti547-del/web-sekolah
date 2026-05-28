<?php

use Illuminate\Support\Facades\Route;

// Rute untuk halaman utama pengumuman sekolah
Route::get('/', function () {
    return view('pengumuman');
});
// Rute untuk halaman detail pengumuman
Route::get('/detail-libur', function () {
    return view('detail_pengumuman');
});
// Rute untuk halaman detail ujian komputer
Route::get('/detail-ujian', function () {
    return view('detail_ujian');
});