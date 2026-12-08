<?php

use Illuminate\Support\Facades\Route;
//Login Orang Tua
use App\Http\Controllers\OrangtuaAuthController;
// Halaman Informasi Daycare (Valen)
use App\Http\Controllers\HomeController;

// Halaman Informasi Daycare (Valen)
Route::get('/', [HomeController::class, 'beranda'])->name('beranda');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/fasilitas', [HomeController::class, 'fasilitas'])->name('fasilitas');
Route::get('/biaya', [HomeController::class, 'biaya'])->name('biaya');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

//Login Orang Tua
Route::get('/login', [OrangtuaAuthController::class, 'showLogin'])->name('parent.login');
Route::post('/login', [OrangtuaAuthController::class, 'login'])->name('parent.login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('parent.dashboard'))->name('parent.dashboard');
    Route::post('/logout', [OrangtuaAuthController::class, 'logout'])->name('parent.logout');
});






