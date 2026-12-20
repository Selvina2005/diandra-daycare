@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Detail Pendaftaran</h1>
        <a href="{{ route('admin.pendaftaran.index') }}" class="text-sm font-semibold text-slate-600 hover:underline">
            Kembali ke Daftar
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4 text-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><span class="text-slate-500">No. Registrasi:</span> <strong>{{ $data->no_registrasi ?? '-' }}</strong></div>
            <div><span class="text-slate-500">Status Saat Ini:</span> <strong>{{ $data->status_pendaftaran ?? 'Menunggu' }}</strong></div>
            <div><span class="text-slate-500">Nama Orang Tua:</span> <strong>{{ $data->nama_orangtua }}</strong></div>
            <div><span class="text-slate-500">No. Telepon:</span> <strong>{{ $data->no_telpon ?? '-' }}</strong></div>
            <div class="sm:col-span-2"><span class="text-slate-500">Alamat:</span> <strong>{{ $data->alamat ?? '-' }}</strong></div>
            <div><span class="text-slate-500">Nama Anak:</span> <strong>{{ $data->nama_anak }}</strong></div>
            <div><span class="text-slate-500">Tanggal Lahir:</span> <strong>{{ $data->tanggal_lahir }}</strong></div>
            <div><span class="text-slate-500">Jenis Kelamin:</span> <strong>{{ $data->jenis_kelamin ?? '-' }}</strong></div>
            <div><span class="text-slate-500">Kelompok Kelas:</span> <strong>{{ $data->kelompok_kelas ?? '-' }}</strong></div>
            <div><span class="text-slate-500">Paket Layanan:</span> <strong>{{ $data->paket_layanan }}</strong></div>
            <div><span class="text-slate-500">Tanggal Daftar:</span> <strong>{{ $data->tanggal_daftar ?? '-' }}</strong></div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-4">
            @if($data->berkas_kk)
                <a href="{{ asset('storage/' . $data->berkas_kk) }}" target="_blank"
                   class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Berkas KK
                </a>
            @endif
            @if($data->berkas_akta)
                <a href="{{ asset('storage/' . $data->berkas_akta) }}" target="_blank"
                   class="rounded-xl border border-slate-300 px-4 py-2 font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Berkas Akta
                </a>
            @endif
        </div>
    </div>

    <form action="{{ route('admin.pendaftaran.updateStatus', $data->id_pendaftaran) }}" method="POST"
          class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label for="status_pendaftaran" class="block text-sm font-semibold text-slate-700 mb-2">
                Ubah Status Pendaftaran
            </label>
            <select id="status_pendaftaran" name="status_pendaftaran" required
                    class="w-full sm:w-64 rounded-xl border border-slate-300 px-3 py-2 text-sm">
                <option value="Diterima" {{ old('status_pendaftaran', $data->status_pendaftaran) === 'Diterima' ? 'selected' : '' }}>
                    Diterima
                </option>
                <option value="Ditolak" {{ old('status_pendaftaran', $data->status_pendaftaran) === 'Ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>
            @error('status_pendaftaran')
                <p class="mt-1 text-xs text-[#EF4444]">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-3">
            <button type="submit"
                    class="rounded-xl bg-[#F59E0B] hover:bg-amber-600 px-5 py-2.5 text-sm font-bold text-white transition">
                Simpan
            </button>
            <a href="{{ route('admin.pendaftaran.index') }}"
               class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
