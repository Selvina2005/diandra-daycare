@extends('layouts.admin')

@section('title', 'Edit Tagihan')

@section('content')
<div class="max-w-2xl space-y-5">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Edit Tagihan</h1>
        <p class="mt-0.5 text-sm text-slate-600">Admin hanya dapat mengubah jenis, periode, dan nominal tagihan yang berstatus Belum Lunas.</p>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-100 border-t-4 border-t-[#1D63C1] bg-white p-6 shadow-sm">
        <form action="{{ route('admin.tagihan.update', $tagihan->id_tagihan) }}" method="POST" class="space-y-4" novalidate>
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-sm font-semibold text-[#0F1D32]">No. Invoice</label>
                    <input type="text" value="{{ $tagihan->no_invoice ?? '-' }}" disabled
                           class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 font-mono text-sm text-slate-600">
                </div>
                <div>
                    <label class="mb-1 block text-sm font-semibold text-[#0F1D32]">Nama Anak</label>
                    <input type="text" value="{{ $tagihan->nama_anak ?? '-' }}" disabled
                           class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm text-slate-600">
                </div>
            </div>

            <div>
                <label for="jenis_tagihan" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Jenis Tagihan *</label>
                <select id="jenis_tagihan" name="jenis_tagihan"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    <option value="">-- Pilih Jenis Tagihan --</option>
                    @foreach ($jenisTagihanList as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_tagihan', $tagihan->jenis_tagihan) === $jenis ? 'selected' : '' }}>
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
                    <input type="date" id="periode_awal" name="periode_awal"
                           value="{{ old('periode_awal', $tagihan->periode_awal?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    @error('periode_awal')
                        <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="periode_akhir" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Periode Akhir *</label>
                    <input type="date" id="periode_akhir" name="periode_akhir"
                           value="{{ old('periode_akhir', $tagihan->periode_akhir?->format('Y-m-d')) }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                    @error('periode_akhir')
                        <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="jumlah_tagihan" class="mb-1 block text-sm font-semibold text-[#0F1D32]">Nominal Tagihan (Rp) *</label>
                <input type="number" id="jumlah_tagihan" name="jumlah_tagihan" min="0.01" step="0.01"
                       value="{{ old('jumlah_tagihan', (float) $tagihan->jumlah_tagihan) }}"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-700 focus:border-[#1D63C1] focus:outline-none">
                @error('jumlah_tagihan')
                    <p class="mt-1 text-xs font-medium text-[#EF4444]">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                        class="rounded-xl bg-[#F59E0B] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#D97706] cursor-pointer">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.tagihan.show', $tagihan->id_tagihan) }}"
                   class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
