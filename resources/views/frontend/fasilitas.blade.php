@extends('layouts.frontend')

@section('title', 'Informasi Fasilitas - Diandra Daycare')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12 space-y-6">

    <!-- 1. KOTAK UTAMA SARANA & PRASARANA -->
    <section class="bg-[#E3F1FD] rounded-[28px] p-8 md:p-10">
        <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
            SARANA & PRASARANA
        </span>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-1 mb-6">
            Fasilitas Diandra Daycare
        </h1>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Kartu 1 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-[#1D63DC] leading-snug">
                    Ruang Bermain Indoor
                </h2>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Area bermain aman lengkap dengan perosotan anak, balok susun, puzzle, dan mainan edukatif.
                </p>
            </div>

            <!-- Kartu 2 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-[#E11D48] leading-snug">
                    Kamar Tidur Nyaman
                </h2>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Ruang istirahat dan tidur siang terpisah untuk bayi dan anak yang bersih serta tenang.
                </p>
            </div>

            <!-- Kartu 3 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-[#DF9E38] leading-snug">
                    Area Makan & ASI/MPASI
                </h2>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Penyimpanan ASI higienis dan penyajian MPASI, snack sehat, serta makan siang bergizi.
                </p>
            </div>

            <!-- Kartu 4 -->
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <h2 class="text-sm font-extrabold text-[#648272] leading-snug">
                    Kamar Mandi & Toilet Training
                </h2>
                <p class="text-xs text-slate-500 mt-2.5 leading-relaxed">
                    Fasilitas mandi sore hangat dan pembiasaan toilet training sesuai tahapan usia anak.
                </p>
            </div>
        </div>
    </section>

    <!-- 2. BARIS AJAKAN KE RINCIAN BIAYA -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 px-1 pt-1">
        <p class="text-xs font-semibold text-slate-600">
            Ingin melihat rincian paket penitipan dan biaya bulanan?
        </p>
        <a href="{{ route('biaya') }}"
           class="inline-block text-center px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold shadow-xs transition">
            Lihat Rincian Biaya
        </a>
    </div>

</div>
@endsection