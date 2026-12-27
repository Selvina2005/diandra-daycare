<?php

use App\Http\Controllers\Admin\AnakController;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaranController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrangtuaAuthController;
use App\Http\Controllers\OrangTua\PembayaranController;
use App\Http\Controllers\OrangTua\PendaftaranController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\MidtransController;

// Halaman Informasi Daycare (Valen)
Route::get('/beranda', [HomeController::class, 'beranda'])->name('beranda');
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
Route::get('/layanan', [HomeController::class, 'layanan'])->name('layanan');
Route::get('/fasilitas', [HomeController::class, 'fasilitas'])->name('fasilitas');
Route::get('/biaya', [HomeController::class, 'biaya'])->name('biaya');
Route::get('/galeri', [HomeController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

// Login & Register Orang Tua
Route::get('/login', [OrangtuaAuthController::class, 'showLogin'])->name('parent.login');
Route::post('/login', [OrangtuaAuthController::class, 'login'])->name('parent.login.submit');
Route::get('/register', [OrangtuaAuthController::class, 'showRegister'])->name('parent.register');
Route::post('/register', [OrangtuaAuthController::class, 'register'])->name('parent.register.submit');

// Login Google Orang Tua
Route::get('/auth/google', function () {
    return Socialite::driver('google')->redirect();
})->name('auth.google');

Route::get('/auth/google/callback', function () {
    try {
        $googleUser = Socialite::driver('google')->user();
    } catch (\Throwable $e) {
        return redirect()->route('parent.login')->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
    }

    $email = $googleUser->getEmail();
    if (!$email) {
        return redirect()->route('parent.login')->with('error', 'Email akun Google tidak tersedia.');
    }

    $user = User::where('email', $email)->first();

    if ($user && ($user->role ?? null) === 'admin') {
        return redirect()->route('parent.login')->with('error', 'Akun admin tidak dapat login lewat Google di halaman orang tua.');
    }

    if (!$user) {
        $user = User::create([
            'id_google' => $googleUser->getId(),
            'nama_lengkap' => $googleUser->getName() ?? $googleUser->getNickname() ?? 'Orang Tua',
            'email' => $email,
            'password' => Str::random(24),
            'role' => 'orangtua',
        ]);
    } elseif (empty($user->id_google)) {
        $user->update(['id_google' => $googleUser->getId()]);
    }

    Auth::login($user, true);

    return redirect()->route('orangtua.berandaorangtua');
})->name('auth.google.callback');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [OrangtuaAuthController::class, 'logout'])->name('parent.logout');

    Route::prefix('orangtua')->name('orangtua.')->group(function () {
        Route::get('/berandaorangtua', function () {
            $user = Auth::user();
            $namaUser = $user->nama_lengkap ?? $user->name ?? 'Bunda';

            return view('OrangTua.berandaorangtua', compact('user', 'namaUser'));
        })->name('berandaorangtua');

        // Route form pendaftaran online (Orang Tua)
        Route::get('/pendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
        Route::get('/pendaftaran/batal', [PendaftaranController::class, 'batal'])->name('pendaftaran.batal');

        // Pembayaran orang tua
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/riwayat', [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
        Route::get('/pembayaran/rincian', [PembayaranController::class, 'rincian'])->name('pembayaran.rincian');
        Route::get('/pembayaran/pilih-bank', [PembayaranController::class, 'pilihBank'])->name('pembayaran.pilih-bank');
        Route::get('/pembayaran/instruksi', [PembayaranController::class, 'instruksi'])->name('pembayaran.instruksi');
        Route::match(['get', 'post'], '/pembayaran/berhasil', [PembayaranController::class, 'berhasil'])
            ->name('pembayaran.berhasil');
        Route::post('/pembayaran/snap-token', [PembayaranController::class, 'buatSnapToken'])
            ->name('pembayaran.snap-token');
    });
});

// Midtrans callback
Route::post('/midtrans/callback', [PembayaranController::class, 'callback'])
    ->name('midtrans.callback');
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
        Route::post('/create-transaction', [MidtransController::class, 'createTransaction']);

//login Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            abort_unless(Auth::user()->role === 'admin', 403);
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