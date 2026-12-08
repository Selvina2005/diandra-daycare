@extends('layouts.frontend')

@section('title', 'Informasi Biaya - Diandra Daycare')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12 space-y-8">

    <!-- 1. HEADER JUDUL -->
    <div class="text-center max-w-lg mx-auto">
        <span class="inline-block px-3.5 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-bold">
            Informasi Tarif Resmi
        </span>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-3">
            Detail Biaya Layanan Penitipan
        </h1>
        <p class="text-xs text-slate-500 mt-2 leading-relaxed">
            Rincian biaya pendaftaran dan tarif penitipan anak di Diandra Daycare sesuai jenis layanan dan kategori usia.
        </p>
    </div>

    <!-- 2. GRID 4 PAKET UTAMA -->
    <section class="grid md:grid-cols-2 gap-6">

        <!-- Paket 1: Reguler Full Day -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border-l-4 border-dashed border-[#1D63DC] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-[#182238]">Reguler Full Day</h2>
                    <span class="px-3 py-1 rounded-full bg-[#FDF2D6] text-[#B45309] text-[11px] font-bold">
                        Pendaftaran: Rp 500.000
                    </span>
                </div>

                <div class="bg-[#F8FAFC] border border-slate-100 rounded-2xl p-4 mt-4 space-y-2.5">
                    <span class="block text-[11px] font-semibold text-slate-400">
                        Biaya Penitipan / Bulan
                    </span>
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <span class="font-semibold text-slate-600">Baby</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 1.500.000 / bln</span>
                    </div>
                    <div class="border-t border-slate-100 pt-2.5 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-600">Toddler</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 1.200.000 / bln</span>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('parent.login') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Pilih Paket
                </a>
            </div>
        </div>

        <!-- Paket 2: Reguler Half Day -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border-l-4 border-dashed border-[#1D63DC] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-[#182238]">Reguler Half Day</h2>
                    <span class="px-3 py-1 rounded-full bg-[#FDF2D6] text-[#B45309] text-[11px] font-bold">
                        Pendaftaran: Rp 500.000
                    </span>
                </div>

                <div class="bg-[#F8FAFC] border border-slate-100 rounded-2xl p-4 mt-4 space-y-2.5">
                    <span class="block text-[11px] font-semibold text-slate-400">
                        Biaya Penitipan / Bulan
                    </span>
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <span class="font-semibold text-slate-600">Baby</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 1.000.000 / bln</span>
                    </div>
                    <div class="border-t border-slate-100 pt-2.5 flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-600">Toddler</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 800.000 / bln</span>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('parent.login') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Pilih Paket
                </a>
            </div>
        </div>

        <!-- Paket 3: After School -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border-l-4 border-[#1D63DC] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-[#182238]">After School</h2>
                    <span class="px-3 py-1 rounded-full bg-[#FDF2D6] text-[#B45309] text-[11px] font-bold">
                        Pendaftaran: Rp 500.000
                    </span>
                </div>

                <div class="bg-[#F8FAFC] border border-slate-100 rounded-2xl p-4 mt-4 space-y-2.5">
                    <span class="block text-[11px] font-semibold text-slate-400">
                        Biaya Penitipan
                    </span>
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <span class="font-semibold text-slate-600">Layanan Sekolah</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 800.000 / bln</span>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('parent.login') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Pilih Paket
                </a>
            </div>
        </div>

        <!-- Paket 4: Insidental/Harian -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border-l-4 border-[#1D63DC] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-[#182238]">Insidental/Harian</h2>
                    <span class="px-3 py-1 rounded-full bg-[#FDF2D6] text-[#B45309] text-[11px] font-bold">
                        Harian Fleksibel
                    </span>
                </div>

                <div class="bg-[#F8FAFC] border border-slate-100 rounded-2xl p-4 mt-4 space-y-2.5">
                    <span class="block text-[11px] font-semibold text-slate-400">
                        Biaya Penitipan
                    </span>
                    <div class="flex items-center justify-between text-xs pt-0.5">
                        <span class="font-semibold text-slate-600">Tarif Harian</span>
                        <span class="font-extrabold text-[#E11D48]">Rp 125.000 / hari</span>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('parent.login') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Pilih Paket
                </a>
            </div>
        </div>

    </section>

    <!-- 3. LAYANAN SABTU, MINGGU & HARI LIBUR -->
    <section class="bg-white rounded-2xl p-6 md:p-7 shadow-sm border-l-4 border-[#E11D48] flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <h2 class="text-base font-extrabold text-[#182238]">
                Layanan Sabtu, Minggu & Hari Libur
            </h2>
            <p class="text-xs text-slate-500 mt-1.5">
                Diandra Daycare juga menerima penitipan pada hari Sabtu dan hari Minggu/hari libur.
            </p>
            <div class="flex flex-wrap items-center gap-2.5 mt-4">
                <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-bold">
                    By Appointment
                </span>
                <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-bold">
                    Jam Penitipan: 08.00 – 15.00
                </span>
            </div>
        </div>

        <div class="bg-[#FDF6DC] rounded-2xl px-5 py-4 md:w-80 shrink-0 space-y-2.5">
            <div class="flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-600">Hari Sabtu</span>
                <span class="font-extrabold text-[#E11D48]">Rp 125.000 / hr</span>
            </div>
            <div class="border-t border-amber-200/60 pt-2.5 flex items-center justify-between text-xs">
                <span class="font-semibold text-slate-600">Minggu / Hari Libur</span>
                <span class="font-extrabold text-[#E11D48]">Rp 150.000 / hr</span>
            </div>
        </div>
    </section>

</div>
@endsection