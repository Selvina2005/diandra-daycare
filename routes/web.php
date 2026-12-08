<?php

//Login Orang Tua
use App\Http\Controllers\OrangtuaAuthController;

//Login Orang Tua
Route::get('/login', [OrangtuaAuthController::class, 'showLogin'])->name('parent.login');
Route::post('/login', [OrangtuaAuthController::class, 'login'])->name('parent.login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('parent.dashboard'))->name('parent.dashboard');
    Route::post('/logout', [OrangtuaAuthController::class, 'logout'])->name('parent.logout');
});







use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
