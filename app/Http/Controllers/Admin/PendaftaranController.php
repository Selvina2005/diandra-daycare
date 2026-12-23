<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $pendaftaran = Pendaftaran::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_anak', 'like', "%{$search}%")
                  ->orWhere('nama_orangtua', 'like', "%{$search}%");
            });
        })
        ->orderByDesc('tanggal_daftar')
        ->orderByDesc('id_pendaftaran')
        ->paginate(10)
        ->withQueryString();

        return view('Admin.pendaftaran.index', compact('pendaftaran', 'search'));
    }

    public function show(int $id): View
    {
        $data = Pendaftaran::findOrFail($id);

        return view('Admin.pendaftaran.show', compact('data'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'status_pendaftaran' => 'required|in:Diterima,Ditolak',
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pendaftaran = Pendaftaran::findOrFail($id);

            $pendaftaran->update([
                'status_pendaftaran' => $validated['status_pendaftaran'],
            ]);

            // Otomatis salin ke tabel anak jika status Diterima dan tabel anak sudah ada
            if ($validated['status_pendaftaran'] === 'Diterima' && Schema::hasTable('anak')) {
                $exists = DB::table('anak')
                    ->where('id_pendaftaran', $pendaftaran->id_pendaftaran)
                    ->exists();

                if (!$exists) {
                    $kelompokKelas = 'Pre-School';
                    if (!empty($pendaftaran->tanggal_lahir)) {
                        $usiaTahun = Carbon::parse($pendaftaran->tanggal_lahir)->age;
                        if ($usiaTahun < 2) {
                            $kelompokKelas = 'Baby';
                        } elseif ($usiaTahun <= 4) {
                            $kelompokKelas = 'Toddler';
                        }
                    }

                    $dataAnak = [
                        'id_pendaftaran' => $pendaftaran->id_pendaftaran,
                        'nama_anak'      => $pendaftaran->nama_anak,
                        'tanggal_lahir'  => $pendaftaran->tanggal_lahir,
                        'jenis_kelamin'  => $pendaftaran->jenis_kelamin ?? 'Tidak disebutkan',
                        'paket_layanan'  => $pendaftaran->paket_layanan,
                    ];

                    if (Schema::hasColumn('anak', 'kelompok_kelas')) {
                        $dataAnak['kelompok_kelas'] = $kelompokKelas;
                    }

                    if (Schema::hasColumn('anak', 'status_anak')) {
                        $dataAnak['status_anak'] = 'Aktif';
                    }

                    DB::table('anak')->insert($dataAnak);
                }
            }
        });

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
