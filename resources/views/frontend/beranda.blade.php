@extends('layouts.frontend')

@section('title', 'Beranda - Diandra Daycare')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">

    <!-- 1. HERO SECTION -->
    <section class="bg-gradient-to-r from-[#DCEEFF] via-[#EAF4FC] to-[#FDECE0] rounded-[28px] p-7 md:p-11 border border-white/80 shadow-xs grid md:grid-cols-12 gap-8 items-center">
        <!-- Kolom Kiri -->
        <div class="md:col-span-7 space-y-4">
            <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
                RUMAH KEDUA SI KECIL UNTUK
            </span>
            <h1 class="text-3xl md:text-[38px] font-extrabold text-[#182238] leading-[1.2]">
                Bertumbuh, Bermain dan Belajar Dengan Penuh Ceria
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed max-w-lg">
                Lingkungan nyaman dan menyenangkan untuk menemani buah hati ayah bunda
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('parent.login') }}" class="px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold shadow-2xs transition">
                    Daftar Sekarang
                </a>
                <a href="{{ route('profil') }}" class="px-6 py-2.5 rounded-lg bg-[#1D63DC] hover:bg-[#1751b5] text-white text-xs font-bold shadow-2xs transition">
                    Profil
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Kartu Banner Putih -->
        <div class="md:col-span-5">
            <div class="bg-white rounded-2xl p-3 shadow-md border border-white">
                <div class="rounded-xl overflow-hidden bg-gradient-to-b from-sky-200 via-sky-100 to-emerald-200 p-5 text-center relative">
                    <div class="bg-white/90 backdrop-blur-xs rounded-xl py-4 px-3 shadow-2xs">
                        <h3 class="text-lg font-extrabold text-[#182238]">
                            <span class="text-[#1D63DC]">Dian</span><span class="text-[#E11D48]">dra</span> Daycare
                        </h3>
                        <p class="text-[11px] font-bold text-[#DF9E38] mt-0.5">Aman, Nyaman, Terpercaya</p>
                        <img src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare" class="h-14 mx-auto mt-2 object-contain">
                    </div>
                </div>
                <p class="text-center text-[11px] font-bold text-[#E11D48] mt-2.5 mb-0.5">
                    Area Bermain Indoor & Ruang Edukasi Diandra Daycare
                </p>
            </div>
        </div>
    </section>

    <!-- 2. KEUNGGULAN LAYANAN -->
    <section class="bg-[#FCE7F3]/80 rounded-[28px] p-7 md:p-9 border border-pink-100">
        <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
            KEUNGGULAN LAYANAN
        </span>
        <h2 class="text-2xl font-extrabold text-[#182238] mt-1 mb-6">
            Pendampingan Penuh Kasih Setiap Hari
        </h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Card 1 -->
            <div class="bg-white rounded-2xl p-5 shadow-2xs border border-pink-50">
                <h3 class="text-sm font-extrabold text-[#1D63DC] leading-snug">Setiap Hari Penuh Cerita</h3>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Kami mendampingi si kecil belajar mandiri bersosialisasi dan bereksplorasi melalui aktivitas yang edukatif.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl p-5 shadow-2xs border border-pink-50">
                <h3 class="text-sm font-extrabold text-[#E11D48] leading-snug">Pengasuhan Penuh Kasih</h3>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Memberikan kenyamanan dan keamanan layaknya rumah sendiri.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl p-5 shadow-2xs border border-pink-50">
                <h3 class="text-sm font-extrabold text-[#D97706] leading-snug">Belajar Sambil Bermain</h3>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Stimulasi motorik dan sensorik yang menyenangkan.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-2xl p-5 shadow-2xs border border-pink-50">
                <h3 class="text-sm font-extrabold text-[#182238] leading-snug">Komunikasi Terbuka</h3>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Laporan harian aktivitas si kecil dan komunikasi dengan orang tua menggunakan aplikasi.
                </p>
            </div>
        </div>
    </section>

    <!-- 3. AKSES CEPAT INFORMASI -->
    <section class="bg-[#DCEEFF]/85 rounded-[28px] px-7 py-6 md:px-9 md:py-7 border border-sky-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
                AKSES CEPAT INFORMASI
            </span>
            <h2 class="text-xl md:text-2xl font-extrabold text-[#182238] mt-1">
                Kenali Profil, Jadwal Per Usia, Fasilitas & Biaya
            </h2>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('profil') }}" class="px-4 py-2.5 rounded-lg bg-white hover:bg-pink-50 text-[#182238] text-xs font-bold shadow-2xs border border-slate-100 transition">
                Profil
            </a>
            <a href="{{ route('layanan') }}" class="px-4 py-2.5 rounded-lg bg-white hover:bg-pink-50 text-[#182238] text-xs font-bold shadow-2xs border border-slate-100 transition">
                Informasi
            </a>
            <a href="{{ route('galeri') }}" class="px-4 py-2.5 rounded-lg bg-white hover:bg-pink-50 text-[#182238] text-xs font-bold shadow-2xs border border-slate-100 transition">
                Galeri
            </a>
            <a href="{{ route('kontak') }}" class="px-4 py-2.5 rounded-lg bg-white hover:bg-pink-50 text-[#182238] text-xs font-bold shadow-2xs border border-slate-100 transition">
                Kontak
            </a>
        </div>
    </section>

</div>
@endsection