@extends('layouts.frontend')

@section('title', 'Profil - Diandra Daycare')

@section('content')
<div class="max-w-4xl mx-auto px-6 py-10 space-y-7">

    <!-- 1. TENTANG LEMBAGA -->
    <section class="bg-[#E3F1FD] rounded-3xl p-8 md:p-10">
        <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
            TENTANG LEMBAGA
        </span>
        <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-1.5">
            Profil & Visi Misi Diandra Daycare
        </h1>
        <p class="text-xs md:text-sm text-slate-600 mt-3 leading-relaxed max-w-2xl">
            Diandra Daycare berada di bawah naungan <strong class="font-bold text-[#182238]">CV Diandra Amanah Cendekia</strong>, berlokasi di Mejing Wetan No. 309 RT 003 RW 004, Ambarketawang, Gamping, Sleman, DIY. Kami hadir sebagai mitra orang tua dalam memberikan pengasuhan yang hangat, edukatif, dan aman.
        </p>
    </section>

    <!-- 2. VISI DIANDRA DAYCARE -->
    <section class="bg-[#FCE7F3] rounded-3xl p-8 md:p-10">
        <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48] mb-4">
            VISI DIANDRA DAYCARE
        </span>
        <div class="bg-white rounded-2xl border-l-[5px] border-[#E11D48] px-6 py-5 shadow-2xs">
            <p class="text-base md:text-lg font-extrabold text-[#182238] leading-relaxed">
                "Menjadi lembaga pengasuhan anak yang Aman, Nyaman, dan Terpercaya dalam mendampingi tumbuh kembang anak agar sehat, ceria, mandiri, dan berakhlak mulia."
            </p>
        </div>
    </section>

    <!-- 3. MISI DIANDRA DAYCARE -->
    <section class="bg-[#FDF2D6] rounded-3xl p-8 md:p-10">
        <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
            MISI DIANDRA DAYCARE
        </span>
        <h2 class="text-xl md:text-2xl font-extrabold text-[#182238] mt-1 mb-6">
            Komitmen Pelayanan Harian
        </h2>

        <div class="grid md:grid-cols-2 gap-4">
            <!-- Misi 1 -->
            <div class="bg-white rounded-2xl p-6 shadow-2xs">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#E11D48] text-white text-[11px] font-bold mb-3">
                    Misi 1
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Menyediakan tempat penitipan anak dengan lingkungan yang aman, nyaman dan terpercaya agar bertumbuh dan berkembang optimal
                </p>
            </div>

            <!-- Misi 2 -->
            <div class="bg-white rounded-2xl p-6 shadow-2xs">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#1D63DC] text-white text-[11px] font-bold mb-3">
                    Misi 2
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Menjadi mitra orang tua dalam mengasuh dan mendidik anak agar menjadi generasi yang kreatif, cerdas dan berbudi pekerti luhur.
                </p>
            </div>

            <!-- Misi 3 -->
            <div class="bg-white rounded-2xl p-6 shadow-2xs">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#DF9E38] text-white text-[11px] font-bold mb-3">
                    Misi 3
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Menjadi rumah kedua bagi anak untuk memberikan pendampingan tumbuh kembang anak agar mandiri, agamis, dan belajar bersosialisasi.
                </p>
            </div>

            <!-- Misi 4 -->
            <div class="bg-white rounded-2xl p-6 shadow-2xs">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#648272] text-white text-[11px] font-bold mb-3">
                    Misi 4
                </span>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Sarana fasilitas dan metode pembelajaran serta permainan yang edukatif untuk menumbuhkan kemampuan kognitif yaitu kemampuan berpikir, belajar, dan memahami berbagai aspek lingkungan sekitarnya yang mendukung tumbuh kembang anak.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection