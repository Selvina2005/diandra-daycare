<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Anak Online - Diandra Daycare</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FDF8EE;
        }
        .rainbow-bar {
            height: 6px;
            background: repeating-linear-gradient(
                90deg,
                #EF4444 0px, #EF4444 22px,
                #F59E0B 22px, #F59E0B 44px,
                #10B981 44px, #10B981 66px,
                #3B82F6 66px, #3B82F6 88px,
                #EC4899 88px, #EC4899 110px
            );
        }
        .submit-btn-grad {
            background: linear-gradient(180deg, #FBBF24 0%, #F59E0B 100%);
        }
        .submit-btn-grad:hover {
            background: linear-gradient(180deg, #F59E0B 0%, #D97706 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-slate-800 antialiased">

    <!-- Top Rainbow Bar + Navbar -->
    <header class="bg-white shadow-[0_2px_10px_rgba(15,23,42,0.04)] sticky top-0 z-50">
        <div class="rainbow-bar w-full"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                <!-- Logo -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-100 via-amber-100 to-sky-100 border border-slate-200/80 flex items-center justify-center shadow-xs overflow-hidden">
                        <img src="{{ asset('images/logo-diandra.png') }}" alt="Logo Diandra Daycare"
                            class="w-full h-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="hidden font-extrabold text-sm tracking-tight text-pink-600 items-center justify-center">dd</span>
                    </div>
                    <div class="leading-none">
                        <span class="font-extrabold text-lg sm:text-xl text-[#E1306C] tracking-tight block">diandra</span>
                        <span class="text-[11px] font-bold text-amber-500 tracking-wide">daycare</span>
                    </div>
                </a>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-2 lg:gap-4 text-xs lg:text-sm font-semibold text-slate-600">
                    <a href="{{ route('beranda') }}" class="px-3.5 py-2 rounded-full hover:text-slate-900 hover:bg-slate-100 transition">
                        Beranda
                    </a>
                    <a href="{{ route('orangtua.pendaftaran.create') }}"
                        class="px-5 py-2 rounded-full bg-[#E1306C] hover:bg-[#C8235B] text-white font-bold shadow-xs transition">
                        Form Pendaftaran
                    </a>
                    <a href="#" class="px-3.5 py-2 rounded-full hover:text-slate-900 hover:bg-slate-100 transition">
                        Riwayat Pembayaran
                    </a>
                </nav>

                <!-- Desktop User Pill & Keluar -->
                <div class="hidden md:flex items-center gap-2.5 shrink-0">
                    <div class="flex items-center gap-2 bg-white border border-slate-200/90 pl-1.5 pr-3.5 py-1 rounded-full shadow-2xs">
                        <span class="w-7 h-7 rounded-full bg-[#0284C7] text-white text-[11px] font-extrabold flex items-center justify-center">
                            BA
                        </span>
                        <span class="text-xs font-bold text-slate-700">Halo, Bunda</span>
                    </div>

                    <a href="{{ route('orangtua.pendaftaran.batal') }}"
                        class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-full shadow-2xs transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                        </svg>
                        <span>Keluar</span>
                    </a>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobileMenu" class="hidden md:hidden pt-3 pb-2 mt-3 border-t border-slate-100 space-y-2">
                <a href="{{ route('beranda') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Beranda
                </a>
                <a href="{{ route('orangtua.pendaftaran.create') }}" class="block px-4 py-2 rounded-xl text-sm font-bold bg-[#E1306C] text-white">
                    Form Pendaftaran
                </a>
                <a href="#" class="block px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Riwayat Pembayaran
                </a>

                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between gap-2 px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#0284C7] text-white text-[11px] font-extrabold flex items-center justify-center">BA</span>
                        <span class="text-xs font-bold text-slate-700">Halo, Bunda</span>
                    </div>
                    <a href="{{ route('orangtua.pendaftaran.batal') }}"
                        class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-full transition">
                        <span>Keluar</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="w-full max-w-[820px] mx-auto px-4 sm:px-6 pt-8 sm:pt-10 pb-12">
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
                            <select
                                id="paket_layanan"
                                name="paket_layanan"
                                class="w-full rounded-xl border {{ $errors->has('paket_layanan') ? 'border-[#EF4444] bg-[#FEF2F2]/40' : 'border-slate-200 bg-white' }} px-3.5 py-2.5 text-xs sm:text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-amber-400/70 focus:border-amber-400 transition"
                            >
                                <option value="">-- Pilih Paket --</option>
                                @foreach($paketLayanan as $paket)
                                    <option value="{{ $paket }}" {{ old('paket_layanan') === $paket ? 'selected' : '' }}>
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
                        href="{{ route('orangtua.pendaftaran.batal') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs sm:text-sm transition"
                    >
                        Batal
                    </a>
                </div>
            </form>

            <!-- Notifikasi Berhasil Dikirim -->
            @if (session('success'))
                <div role="status" class="mt-6 bg-[#ECFDF5] border border-[#34D399] rounded-xl px-4 py-3.5 text-[#065F46]">
                    <p class="text-xs sm:text-[13px] font-extrabold text-[#047857]">
                        Notifikasi: Pendaftaran Berhasil Dikirim!
                    </p>
                    <p class="text-xs text-[#065F46] mt-0.5 leading-relaxed">
                        {{ session('success') }}
                    </p>
                </div>
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-[#152238] text-white py-9 mt-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- Brand & Alamat -->
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-white text-[#E1306C] flex items-center justify-center font-extrabold text-xs shrink-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('images/logo-diandra.png') }}" alt="Diandra Daycare"
                        class="w-full h-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span class="hidden">diandra</span>
                </div>
                <div>
                    <p class="text-xs font-extrabold tracking-wider uppercase text-white">
                        DIANDRA DAYCARE
                    </p>
                    <p class="text-[11px] sm:text-xs text-slate-300 mt-1 leading-relaxed">
                        Mejing Wetan No. 309 RT 003 RW 004, Ambarketawang, Gamping, Sleman, DIY
                    </p>
                    <p class="text-[11px] sm:text-xs text-slate-300 mt-0.5">
                        Telp. 0274-4546632 / 08122743466
                    </p>
                </div>
            </div>

            <!-- Jam Operasional Card -->
            <div class="w-full md:w-auto md:max-w-[380px] bg-[#22324D] border border-white/10 rounded-xl px-4 py-3.5">
                <p class="text-xs font-bold text-[#FBBF24] mb-1">
                    Aman, Nyaman, Terpercaya
                </p>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Jam Operasional Senin – Jumat pukul 07.00 – 17.30 WIB. Menerima kelas Baby (3–24 bulan), Toddler (2–4 tahun), dan Pre-School (4–6 tahun).
                </p>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>