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

//login Admin
use App\Http\Controllers\AdminAuthController;
//login Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
Route::get('/dashboard', function () {
    abort_unless(auth()->user()->role === 'admin', 403);
    return view('admin.dashboard');
})->name('dashboard');
});





use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
