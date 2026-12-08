@extends('layouts.frontend')

@section('title', 'Informasi Layanan - Diandra Daycare')

@section('content')
@php
    $kelasBayi = [
        [
            'nama' => 'Kelas Baby',
            'usia' => 'Usia 3–6 Bulan',
            'border' => 'border-[#1D63DC]',
            'badge' => 'bg-[#E3F1FD] text-[#1D63DC]',
            'jam_warna' => 'text-[#1D63DC]',
            'jadwal' => [
                ['07.00 - 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.20 - 08.00', 'Stimulasi (mendengarkan doa, murotal, melatih motorik, bahasa)'],
                ['08.00 - 08.15', 'Berjemur'],
                ['08.15 - 08.30', 'Minum susu/asi'],
                ['08.30 - 10.00', 'Stimulasi (melatih motorik, mendengarkan cerita, sosialisasi)'],
                ['10.00 - 10.15', 'Minum susu/asi'],
                ['10.15 - 11.15', 'Istirahat (tidur siang)'],
                ['11.15 - 12.15', 'Minum susu/asi'],
                ['12.15 - 13.00', 'Mendengarkan murotal, bermain'],
                ['13.00 - 14.30', 'Tidur siang'],
                ['14.30 - 14.45', 'Minum susu/asi'],
                ['15.00 - 15.30', 'Mandi sore'],
                ['15.30 - 16.30', 'Bersosialisasi (mendengarkan lagu anak/tepuk tangan, dll)'],
                ['16.30 - 17.30', 'Minum susu/asi'],
            ],
        ],
        [
            'nama' => 'Kelas Baby',
            'usia' => 'Usia >6–12 Bulan',
            'border' => 'border-[#DF9E38]',
            'badge' => 'bg-[#FEF3C7] text-[#D97706]',
            'jam_warna' => 'text-[#D97706]',
            'jadwal' => [
                ['07.00 - 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.20 - 08.00', 'Stimulasi (mendengarkan doa, murotal, melatih motorik, bahasa)'],
                ['08.00 - 08.15', 'Berjemur'],
                ['08.15 - 08.30', 'Minum susu/asi'],
                ['08.30 - 10.00', 'Stimulasi (melatih motorik, mendengarkan cerita, sosialisasi)'],
                ['10.00 - 10.15', 'Minum susu/asi/MPASI'],
                ['10.15 - 11.15', 'Istirahat (tidur siang)'],
                ['11.15 - 12.15', 'Minum susu/asi'],
                ['12.15 - 13.00', 'Mendengarkan murotal, bermain'],
                ['13.00 - 14.30', 'Tidur siang'],
                ['14.30 - 14.45', 'Minum susu/asi/MPASI'],
                ['15.00 - 15.30', 'Mandi sore'],
                ['15.30 - 16.30', 'Bersosialisasi (mendengarkan lagu anak/tepuk tangan, dll)'],
                ['16.30 - 17.30', 'Minum susu/asi/MPASI'],
            ],
        ],
        [
            'nama' => 'Kelas Baby',
            'usia' => 'Usia 12–24 Bulan',
            'border' => 'border-[#E11D48]',
            'badge' => 'bg-[#FCE7F3] text-[#E11D48]',
            'jam_warna' => 'text-[#E11D48]',
            'jadwal' => [
                ['07.00 - 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.15 - 08.00', 'Berdoa'],
                ['08.00 - 08.30', 'Transisi (toilet training)'],
                ['08.30 - 09.00', 'Aktivitas pagi (berjemur dan senam bersama)'],
                ['09.00 - 10.00', 'Aktivitas motorik (bermain balok, puzzle, dll)'],
                ['10.00 - 10.30', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['10.30 - 11.30', 'Stimulasi permainan sensorik'],
                ['11.30 - 12.00', 'Sosialisasi, bermain bebas'],
                ['12.00 - 12.15', 'Merapikan mainan, membersihkan diri (cuci tangan, merapikan pakaian)'],
                ['12.15 - 13.00', 'Makan siang'],
                ['13.00 - 13.15', 'Beribadah siang'],
                ['13.15 - 13.30', 'Persiapan tidur'],
                ['13.30 - 15.00', 'Tidur siang'],
                ['15.00 - 15.15', 'Beribadah sore'],
                ['15.15 - 15.45', 'Aktivitas kreatif (menggambar, mewarnai, mendengarkan cerita)'],
                ['15.45 - 16.15', 'Mandi sore'],
                ['16.15 - 16.45', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['16.45 - 17.30', 'Bermain, melihat acara tv channel pendidikan anak (dengan pendampingan)'],
                ['17.30', 'Penjemputan'],
            ],
        ],
    ];

    $kelasAnak = [
        [
            'nama' => 'Kelas Toddler',
            'usia' => 'Usia 2–4 Tahun',
            'border' => 'border-[#648272]',
            'badge' => 'bg-[#E6EFEA] text-[#4E6B5C]',
            'jam_warna' => 'text-[#4E6B5C]',
            'jadwal' => [
                ['07.00 - 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.15 - 08.00', 'Berdoa'],
                ['08.00 - 08.30', 'Transisi (toilet training)'],
                ['08.30 - 09.00', 'Aktivitas pagi (berjemur dan senam bersama)'],
                ['09.00 - 10.00', 'Aktivitas motorik (bermain balok, puzzle, dll)'],
                ['10.00 - 10.30', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['10.30 - 11.30', 'Stimulasi permainan sensorik'],
                ['11.30 - 12.00', 'Sosialisasi, bermain bebas'],
                ['12.00 - 12.15', 'Merapikan mainan, membersihkan diri (cuci tangan, merapikan pakaian)'],
                ['12.15 - 13.00', 'Makan siang'],
                ['13.00 - 13.15', 'Beribadah siang'],
                ['13.15 - 13.30', 'Persiapan tidur'],
                ['13.30 - 15.00', 'Tidur siang'],
                ['15.00 - 15.15', 'Beribadah sore'],
                ['15.15 - 15.45', 'Aktivitas kreatif (menggambar, mewarnai, mendengarkan cerita)'],
                ['15.45 - 16.15', 'Mandi sore'],
                ['16.15 - 16.45', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['16.45 - 17.30', 'Bermain, melihat acara tv channel pendidikan anak (dengan pendampingan)'],
                ['17.30', 'Penjemputan'],
            ],
        ],
        [
            'nama' => 'Kelas Pre-School',
            'usia' => 'Usia 4–6 Tahun',
            'border' => 'border-[#1D63DC]',
            'badge' => 'bg-[#E3F1FD] text-[#1D63DC]',
            'jam_warna' => 'text-[#1D63DC]',
            'jadwal' => [
                ['07.00 - 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.15 - 08.00', 'Berdoa'],
                ['08.00 - 08.30', 'Transisi (toilet training)'],
                ['08.30 - 09.00', 'Aktivitas pagi (berjemur dan senam bersama)'],
                ['09.00 - 10.00', 'Aktivitas motorik (bermain balok, puzzle, dll)'],
                ['10.00 - 10.30', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['10.30 - 11.30', 'Stimulasi permainan sensorik'],
                ['11.30 - 12.00', 'Sosialisasi, bermain bebas'],
                ['12.00 - 12.15', 'Merapikan mainan, membersihkan diri (cuci tangan, merapikan pakaian)'],
                ['12.15 - 13.00', 'Makan siang'],
                ['13.00 - 13.15', 'Beribadah siang'],
                ['13.15 - 13.30', 'Persiapan tidur'],
                ['13.30 - 15.00', 'Tidur siang'],
                ['15.00 - 15.15', 'Beribadah sore'],
                ['15.15 - 15.45', 'Aktivitas kreatif (menggambar, mewarnai, mendengarkan cerita)'],
                ['15.45 - 16.15', 'Mandi sore'],
                ['16.15 - 16.45', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
                ['16.45 - 17.30', 'Belajar sederhana (berhitung, mengaji)'],
                ['17.30', 'Penjemputan'],
            ],
        ],
    ];
@endphp

<div class="max-w-6xl mx-auto px-6 py-10">
    <!-- KONTAINER UTAMA PINK LEMBUT -->
    <section class="bg-[#FCE7F3]/75 rounded-[28px] p-6 md:p-10 border border-pink-100 space-y-8">

        <!-- Judul Utama -->
        <div>
            <span class="block text-[11px] font-extrabold tracking-wider uppercase text-[#E11D48]">
                LAYANAN PENGASUHAN BERDASARKAN USIA
            </span>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#182238] mt-1">
                Jadwal Kegiatan Harian Setiap Kelas
            </h1>
            <p class="text-xs text-slate-600 mt-1.5">
                Seluruh kelas ditampilkan terpisah sesuai kelompok usia anak dari bayi 3 bulan hingga pre-school 6 tahun.
            </p>
        </div>

        <!-- BAGIAN 1: LAYANAN PERAWATAN BAYI -->
        <div class="space-y-5">
            <h2 class="text-center text-base md:text-lg font-extrabold text-[#1D63DC]">
                Layanan Perawatan Bayi (Usia 3 – 24 Bulan)
            </h2>

            <div class="grid lg:grid-cols-3 gap-5 items-start">
                @foreach ($kelasBayi as $kelas)
                    <div class="bg-white rounded-2xl p-5 shadow-2xs border-t-4 {{ $kelas['border'] }}">
                        <div class="flex items-center justify-between pb-3 mb-2 border-b border-slate-100">
                            <h3 class="text-sm font-extrabold text-[#182238]">{{ $kelas['nama'] }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $kelas['badge'] }}">
                                {{ $kelas['usia'] }}
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-[11px]">
                            @foreach ($kelas['jadwal'] as $item)
                                <div class="py-2 flex items-start gap-3">
                                    <span class="w-20 shrink-0 font-bold {{ $kelas['jam_warna'] }}">
                                        {{ $item[0] }}
                                    </span>
                                    <span class="text-slate-600 leading-relaxed">
                                        {{ $item[1] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- BAGIAN 2: LAYANAN TODDLER & PRE-SCHOOL -->
        <div class="space-y-5 pt-2">
            <h2 class="text-center text-base md:text-lg font-extrabold text-[#E11D48]">
                Layanan Toddler & Pre-School (Usia 2 – 6 Tahun)
            </h2>

            <div class="grid md:grid-cols-2 gap-5 items-start">
                @foreach ($kelasAnak as $kelas)
                    <div class="bg-white rounded-2xl p-5 shadow-2xs border-t-4 {{ $kelas['border'] }}">
                        <div class="flex items-center justify-between pb-3 mb-2 border-b border-slate-100">
                            <h3 class="text-sm font-extrabold text-[#182238]">{{ $kelas['nama'] }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $kelas['badge'] }}">
                                {{ $kelas['usia'] }}
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100 text-[11px]">
                            @foreach ($kelas['jadwal'] as $item)
                                <div class="py-2 flex items-start gap-3">
                                    <span class="w-20 shrink-0 font-bold {{ $kelas['jam_warna'] }}">
                                        {{ $item[0] }}
                                    </span>
                                    <span class="text-slate-600 leading-relaxed">
                                        {{ $item[1] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </section>
</div>
@endsection