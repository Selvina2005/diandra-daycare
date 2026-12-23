@extends('layouts.admin')

@section('title', 'Buat Tagihan')

@section('content')
<div class="max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Buat Tagihan Baru</h1>
        <p class="mt-0.5 text-sm text-slate-600">Nomor invoice dibuat otomatis dan status awal tagihan diatur ke <strong>Belum Lunas</strong>.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-100 border-t-4 border-t-[#1D63C1] bg-white p-6 shadow-sm">
        <form action="{{ route('admin.tagihan.store') }}" method="POST" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="id_anak" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Pilih Anak *</label>
                <select id="id_anak" name="id_anak"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    <option value="">-- Pilih Anak Aktif yang Sudah Diterima --</option>
                    @foreach ($anakList as $anak)
                        <option value="{{ $anak->id_anak }}" {{ (string) old('id_anak') === (string) $anak->id_anak ? 'selected' : '' }}>
                            {{ $anak->nama_anak }}{{ $anak->kelompok_kelas ? ' – ' . $anak->kelompok_kelas : '' }} ({{ $anak->paket_layanan }})
                        </option>
                    @endforeach
                </select>
                @error('id_anak')
                    <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                @enderror
                @if ($anakList->isEmpty())
                    <p class="mt-1 text-xs text-amber-600">Belum ada data anak berstatus Diterima pada tabel anak.</p>
                @endif
            </div>

            <div>
                <label for="jenis_tagihan" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Jenis Tagihan *</label>
                <select id="jenis_tagihan" name="jenis_tagihan"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    <option value="">-- Pilih Jenis Tagihan --</option>
                    @foreach ($jenisTagihanList as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_tagihan') === $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_tagihan')
                    <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="periode_awal" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Periode Awal *</label>
                    <input type="date" id="periode_awal" name="periode_awal" value="{{ old('periode_awal') }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    @error('periode_awal')
                        <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="periode_akhir" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Periode Akhir *</label>
                    <input type="date" id="periode_akhir" name="periode_akhir" value="{{ old('periode_akhir') }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    @error('periode_akhir')
                        <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="jumlah_tagihan" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Nominal Tagihan (Rp) *</label>
                <input type="number" id="jumlah_tagihan" name="jumlah_tagihan" min="0.01" step="0.01"
                       value="{{ old('jumlah_tagihan') }}" placeholder="Contoh: 1500000"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                @error('jumlah_tagihan')
                    <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-xl bg-[#F59E0B] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#D97706] cursor-pointer">
                    Simpan Tagihan
                </button>
                <a href="{{ route('admin.tagihan.index') }}"
                   class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
