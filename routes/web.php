<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// ===== Front end: bisa dibuka siapa saja =====
Route::get('/', function () {
    return view('home', [
        "title" => "Home",
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        "title" => "Profile",
        "name" => "Adelia eka rahmawati",
        "nim" => "13242520036",
        "prodi" => "Teknologi Informasi",
        "gambar" => "adel.jpeg",
    ]);
});

Route::get('/berita', [BeritaController::class, 'tampilberita']);
Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal']);

Route::get('/contact', function () {
    return view('contact', [
        "title" => "Contact",
    ]);
});

// ===== Login =====
Route::get('/login', [AuthController::class, 'form'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===== Backend: khusus admin =====
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('mahasiswa.create');
    Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('mahasiswa.insert');
    Route::get('/tampildata/{id}', [MahasiswaController::class, 'getMahasiswa'])->name('tampildata');
    Route::put('/updatemahasiswa/{id}', [MahasiswaController::class, 'updatemahasiswa'])->name('mahasiswa.update');
    Route::delete('/hapusmahasiswa/{id}', [MahasiswaController::class, 'hapusmahasiswa'])->name('mahasiswa.hapus');
});