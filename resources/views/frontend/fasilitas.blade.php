@extends('layouts.frontend')

@section('title', 'Informasi Fasilitas - Diandra Daycare')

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

    <!-- 1. HERO INFORMASI FASILITAS (FULL-BLEED) -->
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
                Sarana & Prasarana
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-[44px] font-extrabold text-[#182238] leading-[1.16] tracking-tight max-w-3xl mx-auto">
                <span class="dd-word" style="--i: 0;">Fasilitas</span>
                <span class="dd-word text-[#1D63DC]" style="--i: 1;">Diandra</span>
                <span class="dd-word text-[#E11D48]" style="--i: 2;">Daycare</span>
            </h1>

            <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Ruang bermain, istirahat, makan, dan perawatan harian yang bersih serta ramah anak untuk mendukung tumbuh kembang si kecil dengan nyaman.
            </p>
        </div>

        <!-- Wave Divider halus menuju kanvas putih -->
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 leading-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-8 md:h-12" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="#FFFFFF">
                <path d="M0,45 C240,85 480,0 720,40 C960,80 1200,10 1440,45 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- KANVAS UTAMA PUTIH MENYAMBUNG (4 KARTU FASILITAS + KARTU CTA) -->
    <div class="relative w-full bg-white pt-14 pb-16 md:pt-20 md:pb-24 flex flex-col gap-12 md:gap-16">
        <!-- Dekorasi halus di latar -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-20 w-72 h-72 rounded-full bg-[#DCEEFF]/45 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-24 bottom-12 w-80 h-80 rounded-full bg-[#FCE7F3]/50 blur-3xl"></div>
        </div>

        <!-- 2. GRID 4 KARTU FASILITAS -->
        <section class="relative z-10 w-full max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">

                <!-- 01: Ruang Bermain Indoor -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-sm overflow-hidden" style="transition-delay: 60ms;">
                    <div class="h-1.5 w-full bg-[#1D63DC]"></div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-5">
                            <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#DCEEFF] text-[#1D63DC]">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                                </svg>
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#DCEEFF]/70 text-[11px] font-extrabold text-[#1D63DC]">
                                01
                            </span>
                        </div>

                        <h2 class="text-base md:text-[17px] font-extrabold text-[#1D63DC] leading-snug">
                            Ruang Bermain Indoor
                        </h2>
                        <p class="text-xs md:text-[13px] text-slate-600 mt-2.5 leading-relaxed flex-1">
                            Area bermain aman lengkap dengan perosotan anak, balok susun, puzzle, dan mainan edukatif.
                        </p>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-[#F0F7FF] text-[#1D63DC] text-[10.5px] font-bold">Perosotan</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#F0F7FF] text-[#1D63DC] text-[10.5px] font-bold">Balok & Puzzle</span>
                        </div>
                    </div>
                </article>

                <!-- 02: Kamar Tidur Nyaman -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#FCE7F3] shadow-sm overflow-hidden" style="transition-delay: 140ms;">
                    <div class="h-1.5 w-full bg-[#E11D48]"></div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-5">
                            <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#FCE7F3] text-[#E11D48]">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#FCE7F3]/80 text-[11px] font-extrabold text-[#E11D48]">
                                02
                            </span>
                        </div>

                        <h2 class="text-base md:text-[17px] font-extrabold text-[#E11D48] leading-snug">
                            Kamar Tidur Nyaman
                        </h2>
                        <p class="text-xs md:text-[13px] text-slate-600 mt-2.5 leading-relaxed flex-1">
                            Ruang istirahat dan tidur siang terpisah untuk bayi dan anak yang bersih serta tenang.
                        </p>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-[#FFF1F5] text-[#E11D48] text-[10.5px] font-bold">Ruang Terpisah</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#FFF1F5] text-[#E11D48] text-[10.5px] font-bold">Bersih & Tenang</span>
                        </div>
                    </div>
                </article>

                <!-- 03: Area Makan & ASI/MPASI -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#FEF3C7] shadow-sm overflow-hidden" style="transition-delay: 220ms;">
                    <div class="h-1.5 w-full bg-[#DF9E38]"></div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-5">
                            <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#D97706]">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16a8 8 0 01-16 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 19h8"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 7c0-1 .5-1.5 1-2s1-1 1-2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 7c0-1 .5-1.5 1-2s1-1 1-2"/>
                                </svg>
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#FEF3C7]/90 text-[11px] font-extrabold text-[#D97706]">
                                03
                            </span>
                        </div>

                        <h2 class="text-base md:text-[17px] font-extrabold text-[#D97706] leading-snug">
                            Area Makan & ASI/MPASI
                        </h2>
                        <p class="text-xs md:text-[13px] text-slate-600 mt-2.5 leading-relaxed flex-1">
                            Penyimpanan ASI higienis dan penyajian MPASI, snack sehat, serta makan siang bergizi.
                        </p>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-[10.5px] font-bold">ASI Higienis</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#FFFBEB] text-[#B45309] text-[10.5px] font-bold">MPASI & Snack</span>
                        </div>
                    </div>
                </article>

                <!-- 04: Kamar Mandi & Toilet Training -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#D1FAE5] shadow-sm overflow-hidden" style="transition-delay: 300ms;">
                    <div class="h-1.5 w-full bg-[#3F7D58]"></div>
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex items-center justify-between mb-5">
                            <span class="dd-icon-badge inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#E6F4EC] text-[#3F7D58]">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0z"/>
                                </svg>
                            </span>
                            <span class="px-2.5 py-1 rounded-full bg-[#E6F4EC] text-[11px] font-extrabold text-[#3F7D58]">
                                04
                            </span>
                        </div>

                        <h2 class="text-base md:text-[17px] font-extrabold text-[#3F7D58] leading-snug">
                            Kamar Mandi & Toilet Training
                        </h2>
                        <p class="text-xs md:text-[13px] text-slate-600 mt-2.5 leading-relaxed flex-1">
                            Fasilitas mandi sore hangat dan pembiasaan toilet training sesuai tahapan usia anak.
                        </p>

                        <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-1 rounded-full bg-[#F2F9F5] text-[#3F7D58] text-[10.5px] font-bold">Mandi Hangat</span>
                            <span class="px-2.5 py-1 rounded-full bg-[#F2F9F5] text-[#3F7D58] text-[10.5px] font-bold">Toilet Training</span>
                        </div>
                    </div>
                </article>

            </div>
        </section>

        <!-- 3. CTA PENUTUP (KARTU PUTIH SEJAJAR GRID, TANPA GARIS PEMISAH) -->
        <div class="relative z-10 w-full max-w-6xl mx-auto px-6 dd-reveal">
            <div class="bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-[0_14px_34px_-20px_rgba(24,34,56,0.18)] px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                        Biaya & Paket
                    </span>
                    <h2 class="text-xl md:text-2xl font-extrabold text-[#182238] leading-snug">
                        Ingin melihat rincian paket penitipan dan biaya bulanan?
                    </h2>
                    <p class="text-xs md:text-sm text-slate-600">
                        Tersedia pilihan Paket Bulanan Regular dan Paket Mingguan sesuai kebutuhan ayah bunda.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('biaya') }}"
                       class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                        <span>Lihat Rincian Biaya</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('galeri') }}"
                       class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold">
                        <span>Lihat Galeri</span>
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
