<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function create(): View
    {
        $layanan = Pendaftaran::getLayanan();

        return view('OrangTua.create', [
            'kelompokKelas' => $layanan['kelompok_kelas'],
            'paketLayanan'  => $layanan['paket_layanan'],
        ]);
    }

    public function store(StorePendaftaranRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pathKK   = $request->file('berkas_kk')->store('berkas_pendaftaran/kk', 'public');
        $pathAkta = $request->file('berkas_akta')->store('berkas_pendaftaran/akta', 'public');
        $noReg    = Pendaftaran::generateNoRegistrasi();

        Pendaftaran::simpanPendaftaran([
            'id_user'            => Auth::id(),
            'no_registrasi'      => $noReg,
            'nama_orangtua'      => $validated['nama_orangtua'],
            'no_telpon'          => $validated['no_telpon'],
            'alamat'             => $validated['alamat'],
            'nama_anak'          => $validated['nama_anak'],
            'tanggal_lahir'      => $validated['tanggal_lahir'],
            'jenis_kelamin'      => $validated['jenis_kelamin'] ?? null,
            'kelompok_kelas'     => $validated['kelompok_kelas'],
            'paket_layanan'      => $validated['paket_layanan'],
            'berkas_kk'          => $pathKK,
            'berkas_akta'        => $pathAkta,
            'tanggal_daftar'     => now()->toDateString(),
            'status_pendaftaran' => 'Menunggu',
        ]);

        return redirect()
            ->route('orangtua.pendaftaran.create')
            ->with('success', "Pendaftaran berhasil dikirim dengan nomor registrasi {$noReg}. Data dan berkas persyaratan anak Anda sedang menunggu verifikasi Admin Diandra Daycare.");
    }

    public function batal(): RedirectResponse
    {
        return redirect()->route('beranda');
    }
}