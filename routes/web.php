<?php
//Login Orang Tua
use App\Http\Controllers\OrangtuaAuthController;
use App\Http\Controllers\OrangTua\PendaftaranController;
use Illuminate\Support\Facades\Route;

// Halaman Informasi Daycare (Valen)
use App\Http\Controllers\HomeController;
//login Admin
use App\Http\Controllers\AdminAuthController;
// admin kelola pendaftaran
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
//admin kelola data anak
use App\Http\Controllers\Admin\AnakController;

use App\Http\Controllers\Admin\TagihanController;



// Halaman Informasi Daycare (Valen)
Route::get('/beranda', [HomeController::class, 'beranda'])->name('beranda');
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
    Route::get('/orangtua/berandaorangtua', function () {
    $user = auth()->user();
    
    $namaUser = $user->name ?? $user->nama_lengkap ?? 'Bunda';

    return view('OrangTua.berandaorangtua', compact('user', 'namaUser'));
})->name('orangtua.berandaorangtua');

    Route::post('/logout', [OrangtuaAuthController::class, 'logout'])->name('parent.logout');

    // Route form pendaftaran online (Orang Tua)
    Route::prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/batal', [PendaftaranController::class, 'batal'])->name('pendaftaran.batal');
});
});

    // Pembayaran orang tua
    use App\Http\Controllers\OrangTua\PembayaranController;

    Route::middleware(['auth'])
        ->prefix('orangtua')
        ->name('orangtua.')
        ->group(function () {
            Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
            Route::get('/pembayaran/riwayat', [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
            Route::get('/pembayaran/rincian', [PembayaranController::class, 'rincian'])->name('pembayaran.rincian');
            Route::get('/pembayaran/pilih-bank', [PembayaranController::class, 'pilihBank'])->name('pembayaran.pilih-bank');
            Route::get('/pembayaran/instruksi', [PembayaranController::class, 'instruksi'])->name('pembayaran.instruksi');
            Route::match(['get', 'post'], '/pembayaran/berhasil', [PembayaranController::class, 'berhasil'])
                ->name('pembayaran.berhasil');
            //Mitrans
            Route::post('/pembayaran/snap-token', [PembayaranController::class, 'buatSnapToken'])
            ->name('pembayaran.snap-token');
        });
        //mitrans
        Route::post('/midtrans/callback', [PembayaranController::class, 'callback'])
        ->name('midtrans.callback');

//login Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            abort_unless(auth()->user()->role === 'admin', 403);
            return view('admin.dashboard');
        })->name('dashboard');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Kelola Data Pendaftaran (Admin)
        Route::get('/pendaftaran', [AdminPendaftaranController::class, 'index'])->name('pendaftaran.index');
        Route::get('/pendaftaran/{id}', [AdminPendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::patch('/pendaftaran/{id}/status', [AdminPendaftaranController::class, 'updateStatus'])->name('pendaftaran.updateStatus');


        // Kelola Tagihan & Pembayaran (Admin)
        Route::resource('tagihan', TagihanController::class)->except(['destroy']);

        // Kelola Data Anak (Admin)
        Route::get('/anak', [AnakController::class, 'index'])->name('anak.index');
        Route::get('/anak/{id}', [AnakController::class, 'show'])->name('anak.show');
        Route::get('/anak/{id}/edit', [AnakController::class, 'edit'])->name('anak.edit');
        Route::put('/anak/{id}', [AnakController::class, 'update'])->name('anak.update');
        Route::delete('/anak/{id}', [AnakController::class, 'destroy'])->name('anak.destroy');

    });
});

Route::get('/', function () {
    return view('welcome');
})->name('welcome');



