@extends('layouts.orangtua')

@section('title', 'berandaorangtua - Diandra Daycare')

@section('content')
@php
    $namaTampil = $namaUser ?? (auth()->check() ? (auth()->user()->name ?? auth()->user()->nama_lengkap ?? 'Bunda') : 'Bunda Alya');
@endphp

<div class="w-full max-w-5xl mx-auto px-4 sm:px-6 pt-8 sm:pt-10 pb-12 space-y-6">
    <!-- Hero Selamat Datang -->
    <section class="relative overflow-hidden rounded-3xl bg-[#FCEEF2] border border-[#F8DCE4] px-6 py-8 sm:px-10 sm:py-10 shadow-[0_8px_24px_rgba(15,23,42,0.03)]">
        <!-- Dekorasi lingkaran lembut -->
        <div class="pointer-events-none hidden sm:block absolute -top-10 right-20 w-28 h-28 rounded-full bg-[#F5D0B5]/75"></div>
        <div class="pointer-events-none hidden sm:block absolute -bottom-12 left-[46%] w-28 h-28 rounded-full bg-[#D8E2F3]/85"></div>

       <h1 class="text-2xl sm:text-[34px] font-extrabold text-[#1E293B] tracking-tight leading-snug">
    Selamat Datang, Ayah &amp; Bunda!
</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-2.5 leading-relaxed">
                Pantau status keaktifan ananda, lakukan konfirmasi pembayaran layanan penitipan bulanan maupun harian, serta unduh kuitansi resmi dengan praktis dalam satu tempat.
            </p>

            <div class="mt-6">
                <a href="{{ route('orangtua.pendaftaran.create') }}"
                   class="inline-flex items-center justify-center bg-[#E1306C] hover:bg-[#C8235B] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-full shadow-[0_6px_16px_rgba(225,48,108,0.28)] transition">
                    Daftar sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Panduan Praktis Orang Tua -->
    <section class="rounded-3xl bg-[#E8F5EE] border border-[#D3ECDE] px-6 py-7 sm:px-8 sm:py-8 shadow-[0_8px_24px_rgba(15,23,42,0.03)]">
        <p class="text-[10px] sm:text-[11px] font-extrabold tracking-[0.08em] text-[#059669] uppercase mb-1">
            PANDUAN PRAKTIS ORANG TUA
        </p>
        <h2 class="text-lg sm:text-2xl font-extrabold text-[#1E293B] tracking-tight mb-5">
            4 Langkah Mudah Konfirmasi Pembayaran
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Langkah 1 -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-900/5 shadow-2xs">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#E11D48] text-white text-xs font-extrabold mb-3">
                    1
                </span>
                <h3 class="text-sm font-extrabold text-[#1E293B] mb-1.5">
                    Cek Tagihan
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Buka menu Tagihan setelah pendaftaran Diterima dan cek rincian tagihan ananda.
                </p>
            </div>

            <!-- Langkah 2 -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-900/5 shadow-2xs">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#2563EB] text-white text-xs font-extrabold mb-3">
                    2
                </span>
                <h3 class="text-sm font-extrabold text-[#1E293B] mb-1.5">
                    Pilih Metode Pembayaran
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Klik Bayar Sekarang, lalu pilih metode Transfer Bank (VA) atau QRIS sesuai kebutuhan.
                </p>
            </div>

            <!-- Langkah 3 -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-900/5 shadow-2xs">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#D97706] text-white text-xs font-extrabold mb-3">
                    3
                </span>
                <h3 class="text-sm font-extrabold text-[#1E293B] mb-1.5">
                    Selesaikan Pembayaran
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Bayar sesuai nominal lewat m-Banking, ATM, atau e-Wallet dan tunggu proses verifikasi.
                </p>
            </div>

            <!-- Langkah 4 -->
            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-900/5 shadow-2xs">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-md bg-[#059669] text-white text-xs font-extrabold mb-3">
                    4
                </span>
                <h3 class="text-sm font-extrabold text-[#1E293B] mb-1.5">
                    Cek Riwayat Pembayaran
                </h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pantau status pembayaran di Riwayat Pembayaran hingga berstatus Lunas dan simpan struknya.
                </p>
            </div>
        </div>
    </section>
</div>
@endsection