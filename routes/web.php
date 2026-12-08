<?php

use App\Http\Controllers\OrangTua\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

// Route form pendaftaran online (Orang Tua)
Route::prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/batal', [PendaftaranController::class, 'batal'])->name('pendaftaran.batal');
});