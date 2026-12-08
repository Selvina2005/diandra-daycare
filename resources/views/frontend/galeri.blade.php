@extends('layouts.frontend')

@section('title', 'Galeri - Diandra Daycare')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12">

    <!-- KONTAINER UTAMA GALERI -->
    <section class="bg-[#E6EFEA] rounded-[28px] p-7 md:p-10 space-y-7">

        <!-- Header & Tombol Lokasi -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="max-w-lg">
                <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
                    MOMEN TUMBUH DAN BELAJAR
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-1">
                    Cerita Seru Keseharian Anak
                </h1>
                <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                    Setiap hari menjadi kesempatan bagi anak untuk bermain, bereksplorasi, belajar hal baru, dan tumbuh bersama teman-temannya.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('kontak') }}"
                   class="inline-block px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold border-b-2 border-[#9A3412] transition">
                    Lihat Alamat & Lokasi →
                </a>
            </div>
        </div>

        <!-- Grid 4 Kartu Kegiatan -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Kartu 1: Sensorik -->
            <div class="bg-white rounded-2xl p-3.5 shadow-sm flex flex-col">
                <img src="{{ asset('images/galeri-1.jpg') }}"
                     onerror="this.src='https://placehold.co/400x300/E6EFEA/4E6B5C?text=Kegiatan+Sensorik'"
                     alt="Eksplorasi Warna & Tekstur"
                     class="w-full aspect-[4/3] object-cover rounded-xl mb-3">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6EFEA] text-[#4E6B5C] text-[10px] font-bold">
                        Sensorik
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">
                        Pagi • 08.30 WIB
                    </span>
                </div>
                <h2 class="text-xs font-extrabold text-[#182238] leading-snug">
                    Eksplorasi Warna & Tekstur
                </h2>
                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                    Stimulasi motorik halus dan koordinasi tangan melalui permainan terarah.
                </p>
            </div>

            <!-- Kartu 2: Kreativitas -->
            <div class="bg-white rounded-2xl p-3.5 shadow-sm flex flex-col">
                <img src="{{ asset('images/galeri-2.jpg') }}"
                     onerror="this.src='https://placehold.co/400x300/FDF2D6/B45309?text=Kegiatan+Kreativitas'"
                     alt="Kreasi Gambar & Kolase"
                     class="w-full aspect-[4/3] object-cover rounded-xl mb-3">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FDF2D6] text-[#B45309] text-[10px] font-bold">
                        Kreativitas
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">
                        Pagi • 09.30 WIB
                    </span>
                </div>
                <h2 class="text-xs font-extrabold text-[#182238] leading-snug">
                    Kreasi Gambar & Kolase
                </h2>
                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                    Melatih imajinasi, fokus, dan rasa percaya diri anak melalui karya sederhana.
                </p>
            </div>

            <!-- Kartu 3: Kemandirian -->
            <div class="bg-white rounded-2xl p-3.5 shadow-sm flex flex-col">
                <img src="{{ asset('images/galeri-3.jpg') }}"
                     onerror="this.src='https://placehold.co/400x300/FCE7F3/E11D48?text=Kegiatan+Kemandirian'"
                     alt="Makan Siang & Cuci Tangan"
                     class="w-full aspect-[4/3] object-cover rounded-xl mb-3">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[10px] font-bold">
                        Kemandirian
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">
                        Siang • 11.30 WIB
                    </span>
                </div>
                <h2 class="text-xs font-extrabold text-[#182238] leading-snug">
                    Makan Siang & Cuci Tangan
                </h2>
                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                    Pembiasaan hidup bersih, berdoa sebelum makan, dan makan secara mandiri.
                </p>
            </div>

            <!-- Kartu 4: Bahasa & Sosial -->
            <div class="bg-white rounded-2xl p-3.5 shadow-sm flex flex-col">
                <img src="{{ asset('images/galeri-4.jpg') }}"
                     onerror="this.src='https://placehold.co/400x300/FEF3C7/D97706?text=Bahasa+%26+Sosial'"
                     alt="Circle Time & Cerita Anak"
                     class="w-full aspect-[4/3] object-cover rounded-xl mb-3">
                <div class="flex items-center justify-between gap-1 mb-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEF3C7] text-[#D97706] text-[10px] font-bold">
                        Bahasa & Sosial
                    </span>
                    <span class="text-[10px] font-medium text-slate-400">
                        Sore • 15.30 WIB
                    </span>
                </div>
                <h2 class="text-xs font-extrabold text-[#182238] leading-snug">
                    Circle Time & Cerita Anak
                </h2>
                <p class="text-[11px] text-slate-500 mt-1.5 leading-relaxed">
                    Mengembangkan kosakata, kemampuan menyimak, dan berbagi bersama teman.
                </p>
            </div>

        </div>
    </section>

</div>
@endsection