@extends('layouts.orangtua')

@section('title', 'Formulir Pendaftaran Anak Online - Diandra Daycare')

@section('content')
<style>
    .submit-btn-grad {
        background: linear-gradient(180deg, #FBBF24 0%, #F59E0B 100%);
    }
    .submit-btn-grad:hover {
        background: linear-gradient(180deg, #F59E0B 0%, #D97706 100%);
    }
</style>

<div class="w-full max-w-[820px] mx-auto px-4 sm:px-6 pt-8 sm:pt-10 pb-12">
    <!-- Notifikasi Berhasil Dikirim (dipindah ke bagian atas) -->
    @if (session('success'))
        <div role="status" class="mb-5 bg-[#ECFDF5] border border-[#34D399] rounded-xl px-4 py-3.5 text-[#065F46]">
            <p class="text-xs sm:text-[13px] font-extrabold text-[#047857]">
                Notifikasi: Pendaftaran Berhasil Dikirim!
            </p>
            <p class="text-xs text-[#065F46] mt-0.5 leading-relaxed">
                {{ session('success') }}
            </p>
        </div>
    @endif

    <!-- Heading -->
    <div class="mb-5">
        <p class="text-[11px] font-extrabold tracking-[0.08em] text-[#E1306C] uppercase mb-1.5">
            PENDAFTARAN PESERTA DIDIK BARU
        </p>
        <h1 class="text-2xl sm:text-[32px] font-extrabold text-[#1E293B] leading-tight tracking-tight">
            Formulir Pendaftaran Anak Online
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1.5">
            Silakan lengkapi data orang tua/wali, data anak, dan unggah berkas persyaratan pendaftaran.
        </p>
    </div>

    <!-- Validation Banner -->
    @if ($errors->any())
        <div role="alert" class="mb-5 bg-[#FEF2F2] border border-[#FCA5A5] rounded-xl px-4 py-3.5 text-[#DC2626]">
            <p class="text-xs sm:text-[13px] font-bold leading-snug">
                Pesan Validasi: Mohon lengkapi seluruh kolom wajib (*) dan unggah berkas persyaratan pendaftaran sebelum mengirim formulir.
            </p>
            <ul class="mt-2 list-disc list-inside text-xs text-[#B91C1C] space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-[#EFE7D6] shadow-[0_8px_28px_rgba(15,23,42,0.04)] p-5 sm:p-7 md:p-8">
        <form action="{{ route('orangtua.pendaftaran.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf

            <!-- Bagian Data Orang Tua -->
            <section class="mb-7">
                <h2 class="text-sm sm:text-[15px] font-bold text-[#0284C7] pb-2.5 border-b border-slate-100 mb-4">
                    Data Orang Tua / Wali
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nama_orangtua" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Lengkap Orang Tua / Wali <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama_orangtua"
                            name="nama_orangtua"
                            value="{{ old('nama_orangtua') }}"
                            placeholder="Contoh: Siti Rahmawati"
                            class="w-full rounded-xl border {{ $errors->has('nama_orangtua') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                        @error('nama_orangtua')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telpon" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nomor WhatsApp Aktif <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="text"
                            id="no_telpon"
                            name="no_telpon"
                            value="{{ old('no_telpon') }}"
                            placeholder="Contoh: 081234567890"
                            inputmode="numeric"
                            class="w-full rounded-xl border {{ $errors->has('no_telpon') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                        @error('no_telpon')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Alamat Lengkap Domisili <span class="text-[#EF4444]">*</span>
                    </label>
                    <input
                        type="text"
                        id="alamat"
                        name="alamat"
                        value="{{ old('alamat') }}"
                        placeholder="Contoh: Gamping, Sleman, DIY"
                        class="w-full rounded-xl border {{ $errors->has('alamat') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                    >
                    @error('alamat')
                        <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            <!-- Bagian Data Anak -->
            <section class="mb-7">
                <h2 class="text-sm sm:text-[15px] font-bold text-[#E1306C] pb-2.5 border-b border-slate-100 mb-4">
                    Data Anak &amp; Pilihan Kelas
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="nama_anak" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Lengkap Anak <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama_anak"
                            name="nama_anak"
                            value="{{ old('nama_anak') }}"
                            placeholder="Contoh: Muhammad Rafa"
                            class="w-full rounded-xl border {{ $errors->has('nama_anak') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                        @error('nama_anak')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Tanggal Lahir Anak <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}"
                            max="{{ date('Y-m-d') }}"
                            class="w-full rounded-xl border {{ $errors->has('tanggal_lahir') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                        @error('tanggal_lahir')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="kelompok_kelas" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Pilih Kelas Usia <span class="text-[#EF4444]">*</span>
                        </label>
                        <select
                            id="kelompok_kelas"
                            name="kelompok_kelas"
                            class="w-full rounded-xl border {{ $errors->has('kelompok_kelas') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                            <option value="">-- Pilih Kelompok Kelas --</option>
                            @foreach($kelompokKelas as $kelas)
                                <option value="{{ $kelas }}" {{ old('kelompok_kelas') === $kelas ? 'selected' : '' }}>
                                    {{ $kelas }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelompok_kelas')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="paket_layanan" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Paket Layanan <span class="text-[#EF4444]">*</span>
                        </label>
                        @php
                            $opsiPaketLayanan = [
                                'Reguler Full Day',
                                'Reguler Half Day',
                                'After School',
                                'Insidental/Harian',
                            ];
                            $selectedPaket = old('paket_layanan');
                        @endphp
                        <select
                            id="paket_layanan"
                            name="paket_layanan"
                            class="w-full rounded-xl border {{ $errors->has('paket_layanan') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                        >
                            <option value="">-- Pilih Paket --</option>
                            @foreach($opsiPaketLayanan as $paket)
                                <option value="{{ $paket }}" {{ $selectedPaket === $paket ? 'selected' : '' }}>
                                    {{ $paket }}
                                </option>
                            @endforeach
                        </select>
                        @error('paket_layanan')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Jenis Kelamin
                    </label>
                    <select
                        id="jenis_kelamin"
                        name="jenis_kelamin"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                    >
                        <option value="">-- Pilih Jenis Kelamin (Opsional) --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </section>

            <!-- Bagian Berkas Persyaratan Pendaftaran -->
            <section class="mb-6">
                <h2 class="text-sm sm:text-[15px] font-bold text-[#059669] pb-2.5 border-b border-slate-100 mb-4">
                    Unggah Berkas Persyaratan Pendaftaran
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="berkas_kk" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Unggah Kartu Keluarga (KK) <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="file"
                            id="berkas_kk"
                            name="berkas_kk"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full rounded-xl border {{ $errors->has('berkas_kk') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border file:border-slate-300 file:bg-slate-100 file:text-slate-700 file:text-xs file:font-semibold hover:file:bg-slate-200 transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Format: .pdf, .jpg, .png (Maks. 2 MB)</p>
                        @error('berkas_kk')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="berkas_akta" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Unggah Akta Kelahiran Anak <span class="text-[#EF4444]">*</span>
                        </label>
                        <input
                            type="file"
                            id="berkas_akta"
                            name="berkas_akta"
                            accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full rounded-xl border {{ $errors->has('berkas_akta') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3 py-2 text-xs text-slate-600 file:mr-3 file:py-1 file:px-3 file:rounded-md file:border file:border-slate-300 file:bg-slate-100 file:text-slate-700 file:text-xs file:font-semibold hover:file:bg-slate-200 transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1.5">Format: .pdf, .jpg, .png (Maks. 2 MB)</p>
                        @error('berkas_akta')
                            <p class="text-[11px] font-medium text-[#EF4444] mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <!-- Tombol Submit & Batal -->
            <div class="pt-1 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <button
                    type="submit"
                    class="w-full sm:w-auto submit-btn-grad text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-xl shadow-[0_4px_12px_rgba(245,158,11,0.35)] transition cursor-pointer"
                >
                    Kirim Formulir Pendaftaran
                </button>

                <a
                    href="{{ route('beranda') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection