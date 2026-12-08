<?php
//Login Orang Tua
use App\Http\Controllers\OrangtuaAuthController;
use App\Http\Controllers\OrangTua\PendaftaranController;
use Illuminate\Support\Facades\Route;

//Login Orang Tua
Route::get('/login', [OrangtuaAuthController::class, 'showLogin'])->name('parent.login');
Route::post('/login', [OrangtuaAuthController::class, 'login'])->name('parent.login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('parent.dashboard'))->name('parent.dashboard');
    Route::post('/logout', [OrangtuaAuthController::class, 'logout'])->name('parent.logout');

    // Route form pendaftaran online (Orang Tua)
Route::prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/batal', [PendaftaranController::class, 'batal'])->name('pendaftaran.batal');
});
});



Route::get('/', function () {
    return view('welcome');
})->name('beranda');

