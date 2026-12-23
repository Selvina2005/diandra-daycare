<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anak;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnakController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
    }

    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $search = trim((string) $request->input('q', ''));

        $anakList = Anak::query()
            ->when($search !== '', fn ($q) => $q->where('nama_anak', 'like', "%{$search}%"))
            ->orderBy('nama_anak')
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-anak.index', compact('anakList', 'search'));
    }

    public function show(int $id): View
    {
        $this->ensureAdmin();

        $anak = Anak::with(['pendaftaran', 'tagihan'])->findOrFail($id);

        return view('admin.data-anak.show', compact('anak'));
    }

    public function edit(int $id): View
    {
        $this->ensureAdmin();

        $anak = Anak::findOrFail($id);

        return view('admin.data-anak.edit', compact('anak'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'nama_anak'      => ['required', 'string', 'max:100', 'regex:/^[\pL\s\'-]+$/u'],
            'tanggal_lahir'  => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin'  => ['nullable', 'in:Laki-laki,Perempuan'],
            'kelompok_kelas' => ['required', 'string', 'max:50'],
            'paket_layanan'  => ['required', 'string', 'max:50'],
            'status_anak'    => ['required', 'string', 'max:20', 'in:Aktif,Nonaktif,Lulus'],
        ], [
            'nama_anak.regex'               => 'Nama anak hanya boleh berisi huruf.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
        ], [
            'nama_anak'      => 'nama anak',
            'tanggal_lahir'  => 'tanggal lahir',
            'jenis_kelamin'  => 'jenis kelamin',
            'kelompok_kelas' => 'kelompok kelas',
            'paket_layanan'  => 'paket layanan',
            'status_anak'    => 'status anak',
        ]);

        $anak = Anak::findOrFail($id);
        $anak->update($validated);

        return redirect()
            ->route('admin.anak.show', $anak->id_anak)
            ->with('success', 'Data anak berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->ensureAdmin();

        $anak = Anak::findOrFail($id);
        $anak->delete();

        return redirect()
            ->route('admin.anak.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}