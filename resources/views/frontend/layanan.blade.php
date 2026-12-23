@extends('layouts.frontend')

@section('title', 'Informasi Layanan - Diandra Daycare')

@push('styles')
<style>
    /* === ANIMASI LATAR & HERO === */
    @keyframes ddFloatSlow {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }

    @keyframes ddFloatReverse {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(9px) rotate(-2deg); }
    }

    /* === ANIMASI JUDUL HERO SAAT BARU DIBUKA === */
    @keyframes ddWordPop {
        0% {
            opacity: 0;
            transform: translateY(24px) scale(0.92);
        }
        65% {
            opacity: 1;
            transform: translateY(-4px) scale(1.03);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes ddTabPop {
        0% {
            opacity: 0;
            transform: translateY(14px) scale(0.98);
        }
        100% {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* === ANIMASI TOMBOL === */
    @keyframes ddBtnPulse {
        0%, 100% {
            transform: translateY(0);
            box-shadow: 0 8px 20px -6px rgba(223, 158, 56, 0.55);
        }
        50% {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px -6px rgba(223, 158, 56, 0.78);
        }
    }

    @keyframes ddBtnHoverDance {
        0%   { transform: translateY(-3px) scale(1.04) rotate(0deg); }
        25%  { transform: translateY(-6px) scale(1.05) rotate(-1.4deg); }
        50%  { transform: translateY(-3px) scale(1.04) rotate(1.4deg); }
        75%  { transform: translateY(-5px) scale(1.05) rotate(-0.8deg); }
        100% { transform: translateY(-3px) scale(1.04) rotate(0deg); }
    }

    @keyframes ddShine {
        0%   { left: -120%; }
        60%  { left: 145%; }
        100% { left: 145%; }
    }

    @keyframes ddArrowNudge {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(4px); }
    }

    @keyframes ddArrowHop {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(7px); }
    }

    /* === UTILITAS ANIMASI === */
    .dd-float {
        animation: ddFloatSlow 7s ease-in-out infinite;
    }

    .dd-float-rev {
        animation: ddFloatReverse 8.5s ease-in-out infinite;
    }

    .dd-word {
        display: inline-block;
        opacity: 0;
        transform: translateY(24px) scale(0.92);
        animation: ddWordPop 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: calc(var(--i) * 0.09s + 0.08s);
        will-change: transform, opacity;
    }

    .dd-reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: opacity, transform;
    }

    .dd-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .dd-tab-enter {
        animation: ddTabPop 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .dd-card {
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s ease;
    }

    .dd-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 38px -18px rgba(24, 34, 56, 0.2);
    }

    /* Baris jadwal */
    .dd-row {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .dd-row:hover {
        transform: translateX(3px);
    }

    /* Filter pill usia */
    .dd-filter-btn {
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                    background-color 0.2s ease,
                    color 0.2s ease,
                    box-shadow 0.2s ease,
                    border-color 0.2s ease;
    }

    .dd-filter-btn:hover {
        transform: translateY(-2px) scale(1.03);
    }

    .dd-filter-btn.is-active {
        background-color: #182238;
        color: #FFFFFF;
        border-color: #182238;
        box-shadow: 0 10px 20px -10px rgba(24, 34, 56, 0.45);
    }

    /* === GAYA & INTERAKSI TOMBOL === */
    .dd-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        transform-origin: center;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1),
                    box-shadow 0.25s ease,
                    background-color 0.25s ease;
        will-change: transform;
    }

    .dd-btn::after {
        content: "";
        position: absolute;
        top: 0;
        left: -120%;
        width: 55%;
        height: 100%;
        background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.48), transparent);
        transform: skewX(-20deg);
        pointer-events: none;
    }

    .dd-btn:hover,
    .dd-btn:focus-visible {
        animation: ddBtnHoverDance 0.9s ease-in-out infinite;
        box-shadow: 0 16px 28px -10px rgba(24, 34, 56, 0.28);
    }

    .dd-btn:hover::after,
    .dd-btn:focus-visible::after {
        animation: ddShine 1.35s ease-in-out infinite;
    }

    .dd-btn:active {
        animation: none;
        transform: translateY(0) scale(0.95);
    }

    .dd-btn-cta {
        animation: ddBtnPulse 2.6s ease-in-out infinite;
    }

    .dd-btn-cta:hover,
    .dd-btn-cta:focus-visible {
        animation: ddBtnHoverDance 0.85s ease-in-out infinite;
        box-shadow: 0 18px 30px -8px rgba(223, 158, 56, 0.8);
    }

    .dd-btn-cta:active {
        animation: none;
        transform: translateY(0) scale(0.95);
    }

    .dd-arrow {
        display: inline-block;
        animation: ddArrowNudge 1.6s ease-in-out infinite;
    }

    .dd-btn:hover .dd-arrow,
    .dd-btn:focus-visible .dd-arrow {
        animation: ddArrowHop 0.55s ease-in-out infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .dd-float,
        .dd-float-rev,
        .dd-word,
        .dd-tab-enter,
        .dd-btn-cta,
        .dd-arrow,
        .dd-btn:hover,
        .dd-btn:focus-visible,
        .dd-btn-cta:hover,
        .dd-btn-cta:focus-visible,
        .dd-btn:hover::after,
        .dd-btn:focus-visible::after,
        .dd-btn:hover .dd-arrow,
        .dd-btn:focus-visible .dd-arrow {
            animation: none !important;
        }
        .dd-word,
        .dd-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .dd-card:hover,
        .dd-row:hover,
        .dd-filter-btn:hover,
        .dd-btn:active,
        .dd-btn-cta:active {
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $jadwalFullDay = [
        ['07.00 – 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
        ['07.15 – 08.00', 'Berdoa'],
        ['08.00 – 08.30', 'Transisi (toilet training)'],
        ['08.30 – 09.00', 'Aktivitas pagi (berjemur dan senam bersama)'],
        ['09.00 – 10.00', 'Aktivitas motorik (bermain balok, puzzle, dll)'],
        ['10.00 – 10.30', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
        ['10.30 – 11.30', 'Stimulasi permainan sensorik'],
        ['11.30 – 12.00', 'Sosialisasi, bermain bebas'],
        ['12.00 – 12.15', 'Menyiapkan makan, membersihkan diri (cuci tangan, merapikan pakaian)'],
        ['12.15 – 13.00', 'Makan siang'],
        ['13.00 – 13.15', 'Beribadah siang'],
        ['13.15 – 13.30', 'Persiapan tidur'],
        ['13.30 – 15.00', 'Tidur siang'],
        ['15.00 – 15.15', 'Beribadah sore'],
        ['15.15 – 15.45', 'Aktivitas kreatif (menggambar, mewarnai, mendengarkan cerita)'],
        ['15.45 – 16.15', 'Mandi sore'],
        ['16.15 – 16.45', 'Snack time/susu sambil mendengarkan murotal (bagi yang muslim)'],
        ['16.45 – 17.30', 'Bermain, melihat acara TV/channel pendidikan anak (dengan pendampingan)'],
        ['17.30', 'Penjemputan'],
    ];

    $jadwalPreSchool = $jadwalFullDay;
    $jadwalPreSchool[17] = ['16.45 – 17.30', 'Belajar membaca, berhitung, mengaji'];

    $babyClasses = [
        [
            'id' => 'baby-3-6',
            'title' => 'Kelas Baby',
            'age' => 'Usia 3–6 Bulan',
            'border' => 'border-[#DCEEFF]',
            'strip' => 'bg-[#1D63DC]',
            'badge' => 'bg-[#DCEEFF] text-[#1D63DC]',
            'time' => 'text-[#1D63DC] bg-[#F0F7FF]',
            'line' => 'bg-[#DCEEFF]',
            'dot' => 'bg-[#1D63DC]',
            'row_hover' => 'hover:bg-[#F5FAFF]',
            'items' => [
                ['07.00 – 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.20 – 08.00', 'Stimulasi (mendengarkan doa, murotal, melatih motorik, bahasa)'],
                ['08.00 – 08.15', 'Berjemur'],
                ['08.15 – 08.30', 'Minum susu/ASI'],
                ['08.30 – 10.00', 'Stimulasi (melatih motorik, mendengarkan cerita, sosialisasi)'],
                ['10.00 – 10.15', 'Minum susu/ASI'],
                ['10.15 – 11.15', 'Istirahat (tidur siang)'],
                ['11.15 – 12.15', 'Minum susu/ASI'],
                ['12.15 – 13.00', 'Mendengarkan murotal, bermain'],
                ['13.00 – 14.30', 'Tidur siang'],
                ['14.30 – 14.45', 'Minum susu/ASI'],
                ['15.00 – 15.30', 'Mandi sore'],
                ['15.30 – 16.30', 'Sesi relaksasi (mendengarkan lagu anak/tepuk tangan, dll)'],
                ['16.30 – 17.30', 'Minum susu/ASI'],
            ],
        ],
        [
            'id' => 'baby-6-12',
            'title' => 'Kelas Baby',
            'age' => 'Usia 6–12 Bulan',
            'border' => 'border-[#FEF3C7]',
            'strip' => 'bg-[#DF9E38]',
            'badge' => 'bg-[#FEF3C7] text-[#D97706]',
            'time' => 'text-[#B45309] bg-[#FFFBEB]',
            'line' => 'bg-[#FDE68A]',
            'dot' => 'bg-[#DF9E38]',
            'row_hover' => 'hover:bg-[#FFFDF5]',
            'items' => [
                ['07.00 – 07.15', 'Menyambut kedatangan anak (salam dan sapa, cek suhu tubuh)'],
                ['07.20 – 08.00', 'Stimulasi (mendengarkan doa, murotal, melatih motorik, bahasa)'],
                ['08.00 – 08.15', 'Berjemur'],
                ['08.15 – 08.30', 'Minum susu/ASI'],
                ['08.30 – 10.00', 'Stimulasi (melatih motorik, mendengarkan cerita, sosialisasi)'],
                ['10.00 – 10.15', 'Minum susu/ASI/MPASI'],
                ['10.15 – 11.15', 'Istirahat (tidur siang)'],
                ['11.15 – 12.15', 'Minum susu/ASI'],
                ['12.15 – 13.00', 'Mendengarkan murotal, bermain'],
                ['13.00 – 14.30', 'Tidur siang'],
                ['14.30 – 14.45', 'Minum susu/ASI/MPASI'],
                ['15.00 – 15.30', 'Mandi sore'],
                ['15.30 – 16.30', 'Sesi relaksasi (mendengarkan lagu anak/tepuk tangan, dll)'],
                ['16.30 – 17.30', 'Minum susu/ASI'],
            ],
        ],
        [
            'id' => 'baby-12-24',
            'title' => 'Kelas Baby',
            'age' => 'Usia 12–24 Bulan',
            'border' => 'border-[#FCE7F3]',
            'strip' => 'bg-[#E11D48]',
            'badge' => 'bg-[#FCE7F3] text-[#E11D48]',
            'time' => 'text-[#BE123C] bg-[#FFF1F5]',
            'line' => 'bg-[#FBCFE8]',
            'dot' => 'bg-[#E11D48]',
            'row_hover' => 'hover:bg-[#FFF7FA]',
            'items' => $jadwalFullDay,
        ],
    ];

    $toddlerPreSchoolClasses = [
        [
            'id' => 'toddler',
            'title' => 'Kelas Toddler',
            'age' => 'Usia 2–4 Tahun',
            'border' => 'border-[#CBD5E1]',
            'strip' => 'bg-[#182238]',
            'badge' => 'bg-[#E2E8F0] text-[#182238]',
            'time' => 'text-[#182238] bg-[#F1F5F9]',
            'line' => 'bg-[#CBD5E1]',
            'dot' => 'bg-[#182238]',
            'row_hover' => 'hover:bg-[#F8FAFC]',
            'items' => $jadwalFullDay,
        ],
        [
            'id' => 'preschool',
            'title' => 'Kelas Pre-School',
            'age' => 'Usia 4–6 Tahun',
            'border' => 'border-[#DCEEFF]',
            'strip' => 'bg-[#1D63DC]',
            'badge' => 'bg-[#DCEEFF] text-[#1D63DC]',
            'time' => 'text-[#1D63DC] bg-[#F0F7FF]',
            'line' => 'bg-[#DCEEFF]',
            'dot' => 'bg-[#1D63DC]',
            'row_hover' => 'hover:bg-[#F5FAFF]',
            'items' => $jadwalPreSchool,
        ],
    ];
@endphp

<div class="w-full overflow-x-clip">

    <!-- 1. HERO INFORMASI LAYANAN (FULL-BLEED) -->
    <section class="relative w-full bg-gradient-to-br from-[#EAF4FC] via-[#FFF6FA] to-[#FEF7E6] pt-14 pb-20 md:pt-20 md:pb-24">
        <!-- Dekorasi latar lembut -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 -top-16 w-72 h-72 rounded-full bg-[#DCEEFF]/80 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-20 top-10 w-80 h-80 rounded-full bg-[#FCE7F3]/85 blur-3xl"></div>
            <div class="dd-float absolute left-1/3 -bottom-16 w-64 h-64 rounded-full bg-[#FEF3C7]/75 blur-3xl" style="animation-delay: -2s;"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 text-center space-y-5">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-pink-100 shadow-sm text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                <span class="h-2 w-2 rounded-full bg-[#E11D48] animate-pulse"></span>
                Layanan Pengasuhan Berdasarkan Usia
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-[44px] font-extrabold text-[#182238] leading-[1.16] tracking-tight max-w-3xl mx-auto">
                <span class="dd-word" style="--i: 0;">Jadwal</span>
                <span class="dd-word" style="--i: 1;">Kegiatan</span>
                <span class="dd-word text-[#1D63DC]" style="--i: 2;">Harian</span>
                <span class="dd-word" style="--i: 3;">Setiap</span>
                <span class="dd-word text-[#E11D48]" style="--i: 4;">Kelas</span>
            </h1>

            <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Seluruh kelas ditampilkan terpisah sesuai kelompok usia anak dari bayi 3 bulan hingga pre-school 6 tahun.
            </p>

            <!-- Filter Cepat Kelompok Usia -->
            <div class="pt-3 flex flex-wrap items-center justify-center gap-2.5" role="group" aria-label="Filter kelompok usia">
                <button type="button" data-filter="all"
                        class="dd-filter-btn is-active px-4 py-2 rounded-full bg-white border border-slate-200 text-xs font-bold text-[#182238] shadow-sm cursor-pointer">
                    Semua Kelas
                </button>
                <button type="button" data-filter="baby-3-6"
                        class="dd-filter-btn px-4 py-2 rounded-full bg-white border border-[#DCEEFF] text-xs font-bold text-[#1D63DC] shadow-sm cursor-pointer">
                    Baby 3–6 Bln
                </button>
                <button type="button" data-filter="baby-6-12"
                        class="dd-filter-btn px-4 py-2 rounded-full bg-white border border-[#FDE68A] text-xs font-bold text-[#D97706] shadow-sm cursor-pointer">
                    Baby 6–12 Bln
                </button>
                <button type="button" data-filter="baby-12-24"
                        class="dd-filter-btn px-4 py-2 rounded-full bg-white border border-[#FBCFE8] text-xs font-bold text-[#E11D48] shadow-sm cursor-pointer">
                    Baby 12–24 Bln
                </button>
                <button type="button" data-filter="toddler"
                        class="dd-filter-btn px-4 py-2 rounded-full bg-white border border-slate-300 text-xs font-bold text-[#182238] shadow-sm cursor-pointer">
                    Toddler 2–4 Thn
                </button>
                <button type="button" data-filter="preschool"
                        class="dd-filter-btn px-4 py-2 rounded-full bg-white border border-[#DCEEFF] text-xs font-bold text-[#1D63DC] shadow-sm cursor-pointer">
                    Pre-School 4–6 Thn
                </button>
            </div>
        </div>

        <!-- Wave Divider halus menuju konten putih -->
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 leading-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-8 md:h-12" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="#FFFFFF">
                <path d="M0,45 C240,85 480,0 720,40 C960,80 1200,10 1440,45 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- KANVAS UTAMA PUTIH MENYAMBUNG (BABY + TODDLER/PRE-SCHOOL + CTA) -->
    <div class="relative w-full bg-white pt-14 pb-16 md:pt-20 md:pb-24 flex flex-col gap-16 md:gap-20">
        <!-- Dekorasi halus tersebar di satu kanvas agar tidak terpotong di tengah -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-[48%] w-72 h-72 rounded-full bg-[#FCE7F3]/50 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-24 top-[66%] w-80 h-80 rounded-full bg-[#DCEEFF]/55 blur-3xl"></div>
        </div>

        <!-- 2. LAYANAN PERAWATAN BAYI (USIA 3 – 24 BULAN) -->
        <section class="dd-schedule-section relative z-10 w-full">
            <div class="max-w-7xl mx-auto px-6 space-y-10">
                <!-- Header Section -->
                <div class="text-center max-w-2xl mx-auto space-y-2.5 dd-reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#DCEEFF]/80 text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#1D63DC]">
                        Usia 3 – 24 Bulan
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#182238]">
                        Layanan Perawatan Bayi
                    </h2>
                    <p class="text-xs md:text-sm text-slate-500">
                        Jadwal stimulasi, waktu istirahat, minum susu/ASI, serta pendampingan rutin sesuai tahap usia bayi.
                    </p>
                </div>

                <!-- Grid 3 Kartu Kelas Baby -->
                <div class="dd-schedule-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-stretch" data-default-cols="lg:grid-cols-3">
                    @foreach ($babyClasses as $index => $kelas)
                        <article data-group="{{ $kelas['id'] }}"
                                 class="dd-schedule-card dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 {{ $kelas['border'] }} shadow-sm overflow-hidden"
                                 style="transition-delay: {{ $index * 80 }}ms;">
                            <div class="h-1.5 w-full {{ $kelas['strip'] }}"></div>

                            <!-- Header Kartu -->
                            <div class="px-6 pt-5 pb-4 border-b border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-extrabold text-[#182238] leading-tight">{{ $kelas['title'] }}</h3>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">{{ count($kelas['items']) }} sesi kegiatan harian</p>
                                </div>
                                <span class="shrink-0 px-3 py-1 rounded-full text-[11px] font-extrabold {{ $kelas['badge'] }}">
                                    {{ $kelas['age'] }}
                                </span>
                            </div>

                            <!-- Daftar Timeline Kegiatan -->
                            <ol class="relative px-5 py-4 flex-1 space-y-1">
                                @foreach ($kelas['items'] as [$waktu, $kegiatan])
                                    <li class="dd-row relative flex items-start gap-3 rounded-xl px-2 py-2 {{ $kelas['row_hover'] }}">
                                        <!-- Garis timeline vertikal -->
                                        <div class="relative flex flex-col items-center self-stretch shrink-0 pt-1.5" aria-hidden="true">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $kelas['dot'] }} ring-4 ring-white z-10"></span>
                                            @if (! $loop->last)
                                                <span class="w-px flex-1 mt-1 -mb-3 {{ $kelas['line'] }}"></span>
                                            @endif
                                        </div>

                                        <!-- Jam & Kegiatan -->
                                        <div class="flex-1 min-w-0 grid grid-cols-[96px_1fr] gap-2.5 items-start">
                                            <span class="inline-block w-fit whitespace-nowrap px-2 py-0.5 rounded-md text-[10.5px] font-extrabold tabular-nums {{ $kelas['time'] }}">
                                                {{ $waktu }}
                                            </span>
                                            <p class="text-xs leading-relaxed text-slate-600 font-medium">
                                                {{ $kegiatan }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 3. LAYANAN TODDLER & PRE-SCHOOL (USIA 2 – 6 TAHUN) -->
        <section class="dd-schedule-section relative z-10 w-full">
            <div class="max-w-6xl mx-auto px-6 space-y-10">
                <!-- Header Section -->
                <div class="text-center max-w-2xl mx-auto space-y-2.5 dd-reveal">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FCE7F3] text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                        Usia 2 – 6 Tahun
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#182238]">
                        Layanan Toddler & Pre-School
                    </h2>
                    <p class="text-xs md:text-sm text-slate-500">
                        Program harian terarah untuk kemandirian, stimulasi motorik dan sensorik, kreativitas, serta pembiasaan ibadah.
                    </p>
                </div>

                <!-- Grid 2 Kartu (Toddler & Pre-School) -->
                <div class="dd-schedule-grid grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch" data-default-cols="md:grid-cols-2">
                    @foreach ($toddlerPreSchoolClasses as $index => $kelas)
                        <article data-group="{{ $kelas['id'] }}"
                                 class="dd-schedule-card dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 {{ $kelas['border'] }} shadow-sm overflow-hidden"
                                 style="transition-delay: {{ $index * 100 }}ms;">
                            <div class="h-1.5 w-full {{ $kelas['strip'] }}"></div>

                            <!-- Header Kartu -->
                            <div class="px-6 pt-5 pb-4 border-b border-slate-100 flex items-center justify-between gap-3">
                                <div>
                                    <h3 class="text-lg font-extrabold text-[#182238] leading-tight">{{ $kelas['title'] }}</h3>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">{{ count($kelas['items']) }} sesi kegiatan harian</p>
                                </div>
                                <span class="shrink-0 px-3 py-1 rounded-full text-[11px] font-extrabold {{ $kelas['badge'] }}">
                                    {{ $kelas['age'] }}
                                </span>
                            </div>

                            <!-- Daftar Timeline Kegiatan -->
                            <ol class="relative px-6 py-4 flex-1 space-y-1">
                                @foreach ($kelas['items'] as [$waktu, $kegiatan])
                                    <li class="dd-row relative flex items-start gap-3 rounded-xl px-2 py-2 {{ $kelas['row_hover'] }}">
                                        <div class="relative flex flex-col items-center self-stretch shrink-0 pt-1.5" aria-hidden="true">
                                            <span class="w-2.5 h-2.5 rounded-full {{ $kelas['dot'] }} ring-4 ring-white z-10"></span>
                                            @if (! $loop->last)
                                                <span class="w-px flex-1 mt-1 -mb-3 {{ $kelas['line'] }}"></span>
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0 grid grid-cols-[100px_1fr] gap-3 items-start">
                                            <span class="inline-block w-fit whitespace-nowrap px-2 py-0.5 rounded-md text-[10.5px] font-extrabold tabular-nums {{ $kelas['time'] }}">
                                                {{ $waktu }}
                                            </span>
                                            <p class="text-xs md:text-[13px] leading-relaxed text-slate-600 font-medium">
                                                {{ $kegiatan }}
                                            </p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- 4. CTA PENUTUP (KARTU PUTIH SEJAJAR GRID, TANPA GARIS PEMISAH) -->
        <div class="relative z-10 w-full max-w-6xl mx-auto px-6 dd-reveal">
            <div class="bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-[0_14px_34px_-20px_rgba(24,34,56,0.18)] px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                        Informasi Lainnya
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#182238]">
                        Lihat Fasilitas, Biaya & Daftar Sekarang
                    </h2>
                    <p class="text-xs md:text-sm text-slate-600">
                        Kenali sarana pendukung kami dan rincian paket penitipan untuk buah hati ayah bunda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('parent.login') }}"
                       class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                        <span>Daftar Sekarang</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('fasilitas') }}"
                       class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold">
                        <span>Fasilitas</span>
                    </a>
                    <a href="{{ route('biaya') }}"
                       class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold">
                        <span>Biaya</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const targets = document.querySelectorAll('.dd-reveal');

        if (!('IntersectionObserver' in window) || prefersReduced) {
            targets.forEach((el) => el.classList.add('is-visible'));
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -20px 0px' });

            targets.forEach((el) => observer.observe(el));
        }

        // Filter cepat kelompok usia
        const filterButtons = document.querySelectorAll('.dd-filter-btn');
        const cards = document.querySelectorAll('.dd-schedule-card');
        const sections = document.querySelectorAll('.dd-schedule-section');

        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const selected = btn.dataset.filter;

                filterButtons.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                cards.forEach((card) => {
                    const match = selected === 'all' || card.dataset.group === selected;
                    if (match) {
                        card.classList.remove('hidden', 'dd-tab-enter');
                        card.classList.add('is-visible');
                        if (!prefersReduced) {
                            void card.offsetWidth;
                            card.classList.add('dd-tab-enter');
                        }
                    } else {
                        card.classList.add('hidden');
                        card.classList.remove('dd-tab-enter');
                    }
                });

                sections.forEach((section) => {
                    const grid = section.querySelector('.dd-schedule-grid');
                    const visibleCount = section.querySelectorAll('.dd-schedule-card:not(.hidden)').length;

                    if (visibleCount === 0) {
                        section.classList.add('hidden');
                    } else {
                        section.classList.remove('hidden');
                        if (grid) {
                            if (selected === 'all') {
                                grid.classList.remove('max-w-2xl', 'mx-auto', '!grid-cols-1');
                            } else {
                                grid.classList.add('max-w-2xl', 'mx-auto', '!grid-cols-1');
                            }
                        }
                    }
                });
            });
        });
    });
</script>
@endpush
