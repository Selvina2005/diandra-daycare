<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagihanController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->pastikanAdmin();

        $search = trim((string) $request->query('search', ''));

        $bulanMap = [
            'januari' => 1, 'jan' => 1,
            'februari' => 2, 'feb' => 2,
            'maret' => 3, 'mar' => 3,
            'april' => 4, 'apr' => 4,
            'mei' => 5,
            'juni' => 6, 'jun' => 6,
            'juli' => 7, 'jul' => 7,
            'agustus' => 8, 'agu' => 8, 'agt' => 8,
            'september' => 9, 'sep' => 9,
            'oktober' => 10, 'okt' => 10,
            'november' => 11, 'nov' => 11,
            'desember' => 12, 'des' => 12,
        ];

        $tagihan = Tagihan::query()
            ->leftJoin('anak', 'tagihan.id_anak', '=', 'anak.id_anak')
            ->select('tagihan.*', 'anak.nama_anak')
            ->when($search !== '', function ($query) use ($search, $bulanMap) {
                $searchLower = mb_strtolower($search);

                $bulanCari = null;
                foreach ($bulanMap as $namaBulan => $angkaBulan) {
                    if (str_contains($searchLower, $namaBulan)) {
                        $bulanCari = $angkaBulan;
                        break;
                    }
                }

                $tahunCari = null;
                if (preg_match('/\b(20\d{2})\b/', $search, $matches)) {
                    $tahunCari = (int) $matches[1];
                }

                $query->where(function ($q) use ($search, $bulanCari, $tahunCari) {
                    $q->where('anak.nama_anak', 'like', "%{$search}%")
                        ->orWhere('tagihan.no_invoice', 'like', "%{$search}%")
                        ->orWhere('tagihan.jenis_tagihan', 'like', "%{$search}%")
                        ->orWhere('tagihan.periode_awal', 'like', "%{$search}%")
                        ->orWhere('tagihan.periode_akhir', 'like', "%{$search}%");

                    if ($bulanCari !== null && $tahunCari !== null) {
                        $q->orWhere(function ($qp) use ($bulanCari, $tahunCari) {
                            $qp->where(function ($q1) use ($bulanCari, $tahunCari) {
                                $q1->whereMonth('tagihan.periode_awal', $bulanCari)
                                    ->whereYear('tagihan.periode_awal', $tahunCari);
                            })->orWhere(function ($q2) use ($bulanCari, $tahunCari) {
                                $q2->whereMonth('tagihan.periode_akhir', $bulanCari)
                                    ->whereYear('tagihan.periode_akhir', $tahunCari);
                            });
                        });
                    } elseif ($bulanCari !== null) {
                        $q->orWhereMonth('tagihan.periode_awal', $bulanCari)
                            ->orWhereMonth('tagihan.periode_akhir', $bulanCari);
                    } elseif ($tahunCari !== null) {
                        $q->orWhereYear('tagihan.periode_awal', $tahunCari)
                            ->orWhereYear('tagihan.periode_akhir', $tahunCari);
                    }
                });
            })
            ->orderByDesc('tagihan.periode_awal')
            ->orderByDesc('tagihan.id_tagihan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tagihan.index', compact('tagihan', 'search'));
    }

    public function create(): View
    {
        $this->pastikanAdmin();

        $anakList = DB::table('anak')
            ->join('pendaftaran', 'anak.id_pendaftaran', '=', 'pendaftaran.id_pendaftaran')
            ->where('pendaftaran.status_pendaftaran', 'Diterima')
            ->where(function ($q) {
                $q->where('anak.status_anak', 'Aktif')
                    ->orWhereNull('anak.status_anak');
            })
            ->select('anak.id_anak', 'anak.nama_anak', 'anak.kelompok_kelas', 'anak.paket_layanan')
            ->orderBy('anak.nama_anak')
            ->get();

        $jenisTagihanList = Tagihan::getJenisTagihanOptions();

        return view('admin.tagihan.create', compact('anakList', 'jenisTagihanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->pastikanAdmin();

        $jenisTagihanList = Tagihan::getJenisTagihanOptions();

        $validated = $request->validate([
            'id_anak' => 'required|integer|exists:anak,id_anak',
            'jenis_tagihan' => ['required', 'string', 'max:50', Rule::in($jenisTagihanList)],
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'jumlah_tagihan' => 'required|numeric|gt:0',
        ], [
            'id_anak.required' => 'Pilih data anak terlebih dahulu.',
            'id_anak.exists' => 'Data anak yang dipilih tidak ditemukan.',
            'jenis_tagihan.required' => 'Pilih jenis tagihan terlebih dahulu.',
            'jenis_tagihan.in' => 'Jenis tagihan tidak valid.',
            'periode_awal.required' => 'Periode awal wajib diisi.',
            'periode_awal.date' => 'Format periode awal tidak valid.',
            'periode_akhir.required' => 'Periode akhir wajib diisi.',
            'periode_akhir.date' => 'Format periode akhir tidak valid.',
            'periode_akhir.after_or_equal' => 'Periode akhir tidak boleh lebih awal dari periode awal.',
            'jumlah_tagihan.required' => 'Jumlah tagihan wajib diisi.',
            'jumlah_tagihan.numeric' => 'Jumlah tagihan harus berupa angka.',
            'jumlah_tagihan.gt' => 'Jumlah tagihan harus lebih dari 0.',
        ]);

        $anakDiterima = DB::table('anak')
            ->join('pendaftaran', 'anak.id_pendaftaran', '=', 'pendaftaran.id_pendaftaran')
            ->where('anak.id_anak', $validated['id_anak'])
            ->where('pendaftaran.status_pendaftaran', 'Diterima')
            ->exists();

        if (! $anakDiterima) {
            return back()
                ->withInput()
                ->withErrors(['id_anak' => 'Tagihan hanya dapat dibuat untuk anak dengan pendaftaran berstatus Diterima.']);
        }

        $duplikat = Tagihan::where('id_anak', $validated['id_anak'])
            ->where('jenis_tagihan', $validated['jenis_tagihan'])
            ->whereDate('periode_awal', $validated['periode_awal'])
            ->whereDate('periode_akhir', $validated['periode_akhir'])
            ->exists();

        if ($duplikat) {
            return back()
                ->withInput()
                ->withErrors(['periode_awal' => 'Tagihan dengan jenis dan periode tersebut sudah tersedia untuk anak ini.']);
        }

        $noInvoice = Tagihan::generateNoInvoice();

        Tagihan::create([
            'id_anak' => $validated['id_anak'],
            'no_invoice' => $noInvoice,
            'jenis_tagihan' => $validated['jenis_tagihan'],
            'periode_awal' => $validated['periode_awal'],
            'periode_akhir' => $validated['periode_akhir'],
            'jumlah_tagihan' => $validated['jumlah_tagihan'],
            'status_tagihan' => 'Belum Lunas',
        ]);

        return redirect()
            ->route('admin.tagihan.index')
            ->with('success', "Tagihan {$noInvoice} berhasil dibuat dengan status Belum Lunas.");
    }

    public function show(int $id): View|RedirectResponse
    {
        $this->pastikanAdmin();

        try {
            $tagihan = Tagihan::query()
                ->leftJoin('anak', 'tagihan.id_anak', '=', 'anak.id_anak')
                ->select(
                    'tagihan.*',
                    'anak.nama_anak',
                    'anak.kelompok_kelas',
                    'anak.paket_layanan',
                    'anak.status_anak'
                )
                ->where('tagihan.id_tagihan', $id)
                ->first();

            if (! $tagihan) {
                return redirect()
                    ->route('admin.tagihan.index')
                    ->with('error', 'Gagal memuat detail tagihan.');
            }

            $riwayatPembayaran = DB::table('pembayaran')
                ->where('id_tagihan', $id)
                ->orderByDesc('id_pembayaran')
                ->get();

            return view('admin.tagihan.show', compact('tagihan', 'riwayatPembayaran'));
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('admin.tagihan.index')
                ->with('error', 'Gagal memuat detail tagihan.');
        }
    }

    public function edit(int $id): View|RedirectResponse
    {
        $this->pastikanAdmin();

        $tagihan = Tagihan::query()
            ->leftJoin('anak', 'tagihan.id_anak', '=', 'anak.id_anak')
            ->select('tagihan.*', 'anak.nama_anak')
            ->where('tagihan.id_tagihan', $id)
            ->first();

        if (! $tagihan) {
            return redirect()
                ->route('admin.tagihan.index')
                ->with('error', 'Gagal memuat detail tagihan.');
        }

        if ($tagihan->status_tagihan === 'Lunas') {
            return redirect()
                ->route('admin.tagihan.show', $tagihan->id_tagihan)
                ->with('error', 'Tagihan yang sudah Lunas tidak dapat diubah.');
        }

        $jenisTagihanList = Tagihan::getJenisTagihanOptions();

        return view('admin.tagihan.edit', compact('tagihan', 'jenisTagihanList'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->pastikanAdmin();

        $tagihan = Tagihan::find($id);

        if (! $tagihan) {
            return redirect()
                ->route('admin.tagihan.index')
                ->with('error', 'Gagal memuat detail tagihan.');
        }

        if ($tagihan->status_tagihan === 'Lunas') {
            return redirect()
                ->route('admin.tagihan.show', $tagihan->id_tagihan)
                ->with('error', 'Tagihan yang sudah Lunas tidak dapat diubah.');
        }

        $jenisTagihanList = Tagihan::getJenisTagihanOptions();

        $validated = $request->validate([
            'jenis_tagihan' => ['required', 'string', 'max:50', Rule::in($jenisTagihanList)],
            'periode_awal' => 'required|date',
            'periode_akhir' => 'required|date|after_or_equal:periode_awal',
            'jumlah_tagihan' => 'required|numeric|gt:0',
        ], [
            'jenis_tagihan.required' => 'Pilih jenis tagihan terlebih dahulu.',
            'jenis_tagihan.in' => 'Jenis tagihan tidak valid.',
            'periode_awal.required' => 'Periode awal wajib diisi.',
            'periode_awal.date' => 'Format periode awal tidak valid.',
            'periode_akhir.required' => 'Periode akhir wajib diisi.',
            'periode_akhir.date' => 'Format periode akhir tidak valid.',
            'periode_akhir.after_or_equal' => 'Periode akhir tidak boleh lebih awal dari periode awal.',
            'jumlah_tagihan.required' => 'Jumlah tagihan wajib diisi.',
            'jumlah_tagihan.numeric' => 'Jumlah tagihan harus berupa angka.',
            'jumlah_tagihan.gt' => 'Jumlah tagihan harus lebih dari 0.',
        ]);

        $duplikat = Tagihan::where('id_anak', $tagihan->id_anak)
            ->where('id_tagihan', '!=', $tagihan->id_tagihan)
            ->where('jenis_tagihan', $validated['jenis_tagihan'])
            ->whereDate('periode_awal', $validated['periode_awal'])
            ->whereDate('periode_akhir', $validated['periode_akhir'])
            ->exists();

        if ($duplikat) {
            return back()
                ->withInput()
                ->withErrors(['periode_awal' => 'Tagihan dengan jenis dan periode tersebut sudah digunakan untuk anak ini.']);
        }

        $tagihan->update($validated);

        return redirect()
            ->route('admin.tagihan.index')
            ->with('success', 'Data tagihan berhasil diperbarui.');
    }

    public function konfirmasiPembayaran(int $idPembayaran): RedirectResponse
    {
        $this->pastikanAdmin();

        $pembayaran = DB::table('pembayaran')->where('id_pembayaran', $idPembayaran)->first();
        if (! $pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($pembayaran) {
            $updateBayar = ['status_pembayaran' => 'Lunas'];
            if (Schema::hasColumn('pembayaran', 'waktu_konfirmasi')) {
                $updateBayar['waktu_konfirmasi'] = now();
            }
            if (Schema::hasColumn('pembayaran', 'dikonfirmasi_oleh')) {
                $updateBayar['dikonfirmasi_oleh'] = auth()->id();
            }

            DB::table('pembayaran')
                ->where('id_pembayaran', $pembayaran->id_pembayaran)
                ->update($updateBayar);

            $updateTagihan = ['status_tagihan' => 'Lunas'];
            if (Schema::hasColumn('tagihan', 'updated_at')) {
                $updateTagihan['updated_at'] = now();
            }

            Tagihan::where('id_tagihan', $pembayaran->id_tagihan)->update($updateTagihan);
        });

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi (Lunas).');
    }

    public function tolakPembayaran(Request $request, int $idPembayaran): RedirectResponse
    {
        $this->pastikanAdmin();

        $pembayaran = DB::table('pembayaran')->where('id_pembayaran', $idPembayaran)->first();
        if (! $pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        DB::transaction(function () use ($request, $pembayaran) {
            $updateBayar = ['status_pembayaran' => 'Ditolak'];
            if (Schema::hasColumn('pembayaran', 'catatan_admin')) {
                $updateBayar['catatan_admin'] = $request->input('catatan_admin');
            }
            if (Schema::hasColumn('pembayaran', 'dikonfirmasi_oleh')) {
                $updateBayar['dikonfirmasi_oleh'] = auth()->id();
            }

            DB::table('pembayaran')
                ->where('id_pembayaran', $pembayaran->id_pembayaran)
                ->update($updateBayar);

            $tagihan = Tagihan::find($pembayaran->id_tagihan);
            if ($tagihan && $tagihan->status_tagihan !== 'Lunas') {
                $updateTagihan = ['status_tagihan' => 'Belum Lunas'];
                if (Schema::hasColumn('tagihan', 'updated_at')) {
                    $updateTagihan['updated_at'] = now();
                }
                $tagihan->update($updateTagihan);
            }
        });

        return back()->with('success', 'Pembayaran ditolak dan tagihan dikembalikan ke Belum Lunas.');
    }
}