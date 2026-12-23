@extends('layouts.admin')

@section('title', 'Ubah Data Anak')

@section('content')
    <div class="space-y-5">
        <div>
            <h1 class="text-2xl font-bold text-[#0F1D32]">Ubah Data Anak</h1>
            <p class="text-sm text-slate-500 mt-0.5">Perbarui informasi anak terdaftar.</p>
        </div>

        <form
            action="{{ route('admin.anak.update', $anak->id_anak) }}"
            method="POST"
            class="rounded-3xl border-2 border-[#1D63C1] bg-white p-6 sm:p-8 shadow-sm space-y-5"
        >
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-sm">
                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Nama Anak</label>
                    <input
                        type="text"
                        name="nama_anak"
                        value="{{ old('nama_anak', $anak->nama_anak) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                    @error('nama_anak')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Tanggal Lahir</label>
                    <input
                        type="date"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir', $anak->tanggal_lahir ? \Illuminate\Support\Carbon::parse($anak->tanggal_lahir)->format('Y-m-d') : '') }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                    @error('tanggal_lahir')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Jenis Kelamin</label>
                    <select
                        name="jenis_kelamin"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin', $anak->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Status Anak</label>
                    <select
                        name="status_anak"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                        @foreach (['Aktif', 'Nonaktif', 'Lulus'] as $status)
                            <option value="{{ $status }}" @selected(old('status_anak', $anak->status_anak ?? 'Aktif') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                    @error('status_anak')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Kelompok Kelas</label>
                    <input
                        type="text"
                        name="kelompok_kelas"
                        value="{{ old('kelompok_kelas', $anak->kelompok_kelas) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                    @error('kelompok_kelas')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-medium text-[#0F1D32] mb-1">Paket Layanan</label>
                    <input
                        type="text"
                        name="paket_layanan"
                        value="{{ old('paket_layanan', $anak->paket_layanan) }}"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 focus:border-[#1D63C1] focus:outline-none"
                    >
                    @error('paket_layanan')
                        <p class="text-xs text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a
                    href="{{ route('admin.anak.show', $anak->id_anak) }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-xl bg-[#F59E0B] hover:bg-amber-600 px-5 py-2.5 text-sm font-semibold text-white"
                >
                    Simpan
                </button>
            </div>
        </form>
    </div>
@endsection