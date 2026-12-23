@extends('layouts.frontend')

@section('title', 'Informasi Biaya - Diandra Daycare')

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

    @keyframes ddWiggle {
        0%, 100% { transform: rotate(0deg) scale(1); }
        30% { transform: rotate(-8deg) scale(1.08); }
        60% { transform: rotate(8deg) scale(1.08); }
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

    .dd-card {
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.3s ease,
                    border-color 0.3s ease;
    }

    .dd-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 38px -18px rgba(24, 34, 56, 0.2);
    }

    .dd-card:hover .dd-icon-badge {
        animation: ddWiggle 0.55s ease;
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
        .dd-btn-cta,
        .dd-arrow,
        .dd-btn:hover,
        .dd-btn:focus-visible,
        .dd-btn-cta:hover,
        .dd-btn-cta:focus-visible,
        .dd-btn:hover::after,
        .dd-btn:focus-visible::after,
        .dd-btn:hover .dd-arrow,
        .dd-btn:focus-visible .dd-arrow,
        .dd-card:hover .dd-icon-badge {
            animation: none !important;
        }
        .dd-word,
        .dd-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .dd-card:hover,
        .dd-btn:active,
        .dd-btn-cta:active {
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="w-full overflow-x-clip">

    <!-- 1. HERO INFORMASI BIAYA (FULL-BLEED) -->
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
                Informasi Tarif Resmi
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-[44px] font-extrabold text-[#182238] leading-[1.16] tracking-tight max-w-3xl mx-auto">
                <span class="dd-word" style="--i: 0;">Detail</span>
                <span class="dd-word text-[#1D63DC]" style="--i: 1;">Biaya</span>
                <span class="dd-word" style="--i: 2;">Layanan</span>
                <span class="dd-word text-[#E11D48]" style="--i: 3;">Penitipan</span>
            </h1>

            <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Rincian biaya pendaftaran dan tarif penitipan anak di Diandra Daycare sesuai jenis layanan dan kategori usia.
            </p>
        </div>

        <!-- Wave Divider halus menuju kanvas putih -->
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 leading-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-8 md:h-12" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="#FFFFFF">
                <path d="M0,45 C240,85 480,0 720,40 C960,80 1200,10 1440,45 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- KANVAS UTAMA PUTIH MENYAMBUNG (PAKET 2x2 + LAYANAN AKHIR PEKAN + CTA) -->
    <div class="relative w-full bg-white pt-14 pb-16 md:pt-20 md:pb-24 flex flex-col gap-10 md:gap-12">
        <!-- Dekorasi halus di latar -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-24 w-72 h-72 rounded-full bg-[#DCEEFF]/45 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-24 top-[42%] w-80 h-80 rounded-full bg-[#FCE7F3]/50 blur-3xl"></div>
        </div>

        <!-- 2. GRID 2x2 PAKET PENITIPAN UTAMA -->
        <section class="relative z-10 w-full max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">

                <!-- Paket 1: Reguler Full Day -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-sm overflow-hidden" style="transition-delay: 60ms;">
                    <div class="h-1.5 w-full bg-[#1D63DC]"></div>
                    <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#DCEEFF] text-[#1D63DC] shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-tight">Reguler Full Day</h2>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">Penitipan bulanan penuh</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-extrabold whitespace-nowrap">
                                Pendaftaran: Rp 500.000
                            </span>
                        </div>

                        <div class="rounded-2xl bg-[#F4F9FF] border border-[#DCEEFF]/80 p-4 space-y-3 flex-1">
                            <p class="text-[11px] font-bold tracking-wide uppercase text-slate-500">
                                Biaya Penitipan / Bulan
                            </p>
                            <ul class="divide-y divide-[#DCEEFF]">
                                <li class="flex items-center justify-between gap-3 pb-2.5 text-sm">
                                    <span class="font-bold text-[#182238]">Baby</span>
                                    <span class="font-extrabold text-[#1D63DC] tabular-nums whitespace-nowrap">
                                        Rp 1.500.000 <span class="text-xs font-semibold text-slate-500">/ bln</span>
                                    </span>
                                </li>
                                <li class="flex items-center justify-between gap-3 pt-2.5 text-sm">
                                    <span class="font-bold text-[#182238]">Toddler</span>
                                    <span class="font-extrabold text-[#1D63DC] tabular-nums whitespace-nowrap">
                                        Rp 1.200.000 <span class="text-xs font-semibold text-slate-500">/ bln</span>
                                    </span>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('parent.login') }}"
                           class="dd-btn mt-auto w-full py-3 px-5 rounded-xl bg-[#1D63DC] hover:bg-[#1751b5] text-white text-xs md:text-sm font-bold shadow-xs">
                            <span>Pilih Paket</span>
                            <span class="dd-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                <!-- Paket 2: Reguler Half Day -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#FEF3C7] shadow-sm overflow-hidden" style="transition-delay: 140ms;">
                    <div class="h-1.5 w-full bg-[#DF9E38]"></div>
                    <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#D97706] shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-tight">Reguler Half Day</h2>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">Penitipan bulanan setengah hari</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-extrabold whitespace-nowrap">
                                Pendaftaran: Rp 500.000
                            </span>
                        </div>

                        <div class="rounded-2xl bg-[#FFFDF4] border border-[#FDE68A]/80 p-4 space-y-3 flex-1">
                            <p class="text-[11px] font-bold tracking-wide uppercase text-slate-500">
                                Biaya Penitipan / Bulan
                            </p>
                            <ul class="divide-y divide-[#FDE68A]/80">
                                <li class="flex items-center justify-between gap-3 pb-2.5 text-sm">
                                    <span class="font-bold text-[#182238]">Baby</span>
                                    <span class="font-extrabold text-[#B45309] tabular-nums whitespace-nowrap">
                                        Rp 1.000.000 <span class="text-xs font-semibold text-slate-500">/ bln</span>
                                    </span>
                                </li>
                                <li class="flex items-center justify-between gap-3 pt-2.5 text-sm">
                                    <span class="font-bold text-[#182238]">Toddler</span>
                                    <span class="font-extrabold text-[#B45309] tabular-nums whitespace-nowrap">
                                        Rp 800.000 <span class="text-xs font-semibold text-slate-500">/ bln</span>
                                    </span>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('parent.login') }}"
                           class="dd-btn mt-auto w-full py-3 px-5 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-xs">
                            <span>Pilih Paket</span>
                            <span class="dd-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                <!-- Paket 3: After School -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#D1FAE5] shadow-sm overflow-hidden" style="transition-delay: 220ms;">
                    <div class="h-1.5 w-full bg-[#3F7D58]"></div>
                    <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#E6F4EC] text-[#3F7D58] shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-tight">After School</h2>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">Pendampingan pulang sekolah</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#FEF3C7] text-[#B45309] text-[11px] font-extrabold whitespace-nowrap">
                                Pendaftaran: Rp 500.000
                            </span>
                        </div>

                        <div class="rounded-2xl bg-[#F4FAF6] border border-[#D1FAE5] p-4 space-y-3 flex-1">
                            <p class="text-[11px] font-bold tracking-wide uppercase text-slate-500">
                                Biaya Penitipan
                            </p>
                            <div class="flex items-center justify-between gap-3 text-sm pt-0.5">
                                <span class="font-bold text-[#182238]">Layanan Sekolah</span>
                                <span class="font-extrabold text-[#3F7D58] tabular-nums whitespace-nowrap">
                                    Rp 800.000 <span class="text-xs font-semibold text-slate-500">/ bln</span>
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('parent.login') }}"
                           class="dd-btn mt-auto w-full py-3 px-5 rounded-xl bg-[#3F7D58] hover:bg-[#326447] text-white text-xs md:text-sm font-bold shadow-xs">
                            <span>Pilih Paket</span>
                            <span class="dd-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

                <!-- Paket 4: Insidental/Harian -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#FCE7F3] shadow-sm overflow-hidden" style="transition-delay: 300ms;">
                    <div class="h-1.5 w-full bg-[#E11D48]"></div>
                    <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#FCE7F3] text-[#E11D48] shrink-0">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-tight">Insidental/Harian</h2>
                                    <p class="text-[11px] font-medium text-slate-500 mt-0.5">Sesuai kebutuhan harian</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-extrabold whitespace-nowrap">
                                Harian Fleksibel
                            </span>
                        </div>

                        <div class="rounded-2xl bg-[#FFF6F9] border border-[#FBCFE8]/80 p-4 space-y-3 flex-1">
                            <p class="text-[11px] font-bold tracking-wide uppercase text-slate-500">
                                Biaya Penitipan
                            </p>
                            <div class="flex items-center justify-between gap-3 text-sm pt-0.5">
                                <span class="font-bold text-[#182238]">Tarif Harian</span>
                                <span class="font-extrabold text-[#E11D48] tabular-nums whitespace-nowrap">
                                    Rp 125.000 <span class="text-xs font-semibold text-slate-500">/ hari</span>
                                </span>
                            </div>
                        </div>

                        <a href="{{ route('parent.login') }}"
                           class="dd-btn mt-auto w-full py-3 px-5 rounded-xl bg-[#E11D48] hover:bg-[#be123c] text-white text-xs md:text-sm font-bold shadow-xs">
                            <span>Pilih Paket</span>
                            <span class="dd-arrow" aria-hidden="true">→</span>
                        </a>
                    </div>
                </article>

            </div>
        </section>

        <!-- 3. LAYANAN SABTU, MINGGU & HARI LIBUR -->
        <section class="relative z-10 w-full max-w-6xl mx-auto px-6 dd-reveal">
            <article class="dd-card bg-white rounded-3xl border-2 border-[#FCE7F3] shadow-sm overflow-hidden">
                <div class="h-1.5 w-full bg-gradient-to-r from-[#E11D48] via-[#F43F5E] to-[#DF9E38]"></div>
                <div class="p-6 md:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <!-- Kiri: Keterangan & Jadwal -->
                    <div class="flex items-start gap-4 max-w-xl">
                        <span class="dd-icon-badge hidden sm:inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#FCE7F3] text-[#E11D48] shrink-0 mt-0.5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                            </svg>
                        </span>
                        <div class="space-y-3">
                            <div>
                                <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-snug">
                                    Layanan Sabtu, Minggu & Hari Libur
                                </h2>
                                <p class="text-xs md:text-sm text-slate-600 mt-1.5 leading-relaxed">
                                    Diandra Daycare juga menerima penitipan pada hari Sabtu dan hari Minggu/hari libur.
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-extrabold">
                                    By Appointment
                                </span>
                                <span class="px-3 py-1 rounded-full bg-[#FFF1F5] border border-[#FBCFE8] text-[#BE123C] text-[11px] font-bold">
                                    Jam Penitipan: 08.00 – 15.00
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Rincian Tarif Akhir Pekan -->
                    <div class="w-full lg:w-[340px] shrink-0 rounded-2xl bg-[#FFF6F9] border border-[#FBCFE8]/80 p-4 md:p-5">
                        <ul class="divide-y divide-[#FBCFE8]/80 text-sm">
                            <li class="flex items-center justify-between gap-4 pb-3">
                                <span class="font-bold text-[#182238]">Hari Sabtu</span>
                                <span class="font-extrabold text-[#E11D48] tabular-nums whitespace-nowrap">
                                    Rp 125.000 <span class="text-xs font-semibold text-slate-500">/ hr</span>
                                </span>
                            </li>
                            <li class="flex items-center justify-between gap-4 pt-3">
                                <span class="font-bold text-[#182238]">Minggu / Hari Libur</span>
                                <span class="font-extrabold text-[#E11D48] tabular-nums whitespace-nowrap">
                                    Rp 150.000 <span class="text-xs font-semibold text-slate-500">/ hr</span>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </article>
        </section>

        <!-- 4. CTA PENUTUP (KARTU PUTIH SEJAJAR GRID, TANPA GARIS PEMISAH) -->
        <div class="relative z-10 w-full max-w-6xl mx-auto px-6 dd-reveal">
            <div class="bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-[0_14px_34px_-20px_rgba(24,34,56,0.18)] px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                        Pendaftaran & Konsultasi
                    </span>
                    <h2 class="text-xl md:text-2xl font-extrabold text-[#182238] leading-snug">
                        Ada pertanyaan tentang paket atau jadwal akhir pekan?
                    </h2>
                    <p class="text-xs md:text-sm text-slate-600">
                        Langsung daftarkan si kecil atau hubungi kami untuk konfirmasi ketersediaan layanan.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('parent.login') }}"
                       class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                        <span>Daftar Sekarang</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold">
                        <span>Hubungi Kami</span>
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
        const targets = document.querySelectorAll('.dd-reveal');
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!('IntersectionObserver' in window) || prefersReduced) {
            targets.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });

        targets.forEach((el) => observer.observe(el));
    });
</script>
@endpush
