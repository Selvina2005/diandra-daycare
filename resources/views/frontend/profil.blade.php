@extends('layouts.frontend')

@section('title', 'Profil & Visi Misi - Diandra Daycare')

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

    @keyframes ddWiggle {
        0%, 100% { transform: rotate(0deg) scale(1); }
        30% { transform: rotate(-8deg) scale(1.08); }
        60% { transform: rotate(8deg) scale(1.08); }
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
        box-shadow: 0 20px 38px -18px rgba(24, 34, 56, 0.22);
    }

    .dd-card:hover .dd-icon-badge {
        animation: ddWiggle 0.55s ease;
    }

    .dd-accent-strip {
        height: 5px;
        background: linear-gradient(90deg, #1D63DC, #E11D48, #DF9E38, #10B981);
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

    <!-- 1. HERO PROFIL (FULL-BLEED) -->
    <section class="relative w-full bg-gradient-to-br from-[#EAF4FC] via-[#FFF6FA] to-[#FEF7E6] pt-14 pb-20 md:pt-20 md:pb-24">
        <!-- Dekorasi latar lembut -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 -top-16 w-72 h-72 rounded-full bg-[#DCEEFF]/80 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-20 top-10 w-80 h-80 rounded-full bg-[#FCE7F3]/85 blur-3xl"></div>
            <div class="dd-float absolute left-1/3 -bottom-16 w-64 h-64 rounded-full bg-[#FEF3C7]/75 blur-3xl" style="animation-delay: -2s;"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Kolom Kiri: Pengantar Lembaga -->
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-pink-100 shadow-sm text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                    <span class="h-2 w-2 rounded-full bg-[#E11D48] animate-pulse"></span>
                    Tentang Lembaga
                </span>

                <h1 class="text-3xl sm:text-4xl md:text-[44px] font-extrabold text-[#182238] leading-[1.16] tracking-tight">
                    <span class="dd-word" style="--i: 0;">Profil</span>
                    <span class="dd-word text-[#E11D48]" style="--i: 1;">&</span>
                    <span class="dd-word" style="--i: 2;">Visi</span>
                    <span class="dd-word" style="--i: 3;">Misi</span>
                    <span class="dd-word text-[#1D63DC]" style="--i: 4;">Diandra</span>
                    <span class="dd-word text-[#E11D48]" style="--i: 5;">Daycare</span>
                </h1>

                <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-xl">
                    Diandra Daycare berlokasi di Mejing Wetan No. 309 RT 003 RW 004, Ambarketawang, Gamping, Sleman, DIY. Kami hadir sebagai mitra orang tua dalam memberikan pengasuhan yang hangat, edukatif, dan aman.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="#visi-misi"
                       class="dd-btn px-6 py-3 rounded-xl bg-[#1D63DC] hover:bg-[#1751b5] text-white text-xs md:text-sm font-bold shadow-md">
                        <span>Lihat Visi & Misi</span>
                        <span class="dd-arrow" aria-hidden="true">↓</span>
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="dd-btn px-6 py-3 rounded-xl bg-white hover:bg-pink-50 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold shadow-sm">
                        <span>Hubungi Kami</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Kartu Identitas Singkat -->
            <div class="lg:col-span-5 dd-reveal">
                <div class="dd-float bg-white/95 backdrop-blur-sm rounded-3xl shadow-xl border border-white overflow-hidden">
                    <div class="dd-accent-strip w-full"></div>
                    <div class="p-6 md:p-7 space-y-5">
                        <!-- Logo & Nama -->
                        <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
                            <div class="w-16 h-16 rounded-2xl bg-white p-2 flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/logodiandradaycare.png') }}"
                                     alt="Logo Diandra Daycare"
                                     class="w-full h-full object-contain">
                            </div>
                            <div>
                                <p class="text-lg font-extrabold leading-tight text-[#182238]">
                                    <span class="text-[#1D63DC]">Dian</span><span class="text-[#E11D48]">dra</span> Daycare
                                </p>
                                <p class="text-xs font-bold text-[#D97706] mt-0.5">Aman, Nyaman, Terpercaya</p>
                            </div>
                        </div>

                        <!-- Ringkasan Info -->
                        <ul class="space-y-3.5 text-xs md:text-sm">
                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#DCEEFF] text-[#1D63DC] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-bold text-[#182238]">Lokasi</p>
                                    <p class="text-slate-600 leading-snug mt-0.5">Ambarketawang, Gamping, Sleman, DIY</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#FCE7F3] text-[#E11D48] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-bold text-[#182238]">Jam Operasional</p>
                                    <p class="text-slate-600 mt-0.5">Senin – Jumat, 07.00 – 17.30 WIB</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-xl bg-[#FEF3C7] text-[#D97706] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="font-bold text-[#182238]">Telepon</p>
                                    <p class="text-slate-600 mt-0.5">0274-4546632 / 08122743466</p>
                                </div>
                            </li>
                        </ul>

                        <!-- Badge Kelompok Usia -->
                        <div class="pt-3 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-xl bg-[#DCEEFF]/70 py-2 px-1">
                                <p class="text-xs font-extrabold text-[#1D63DC]">Baby</p>
                                <p class="text-[10px] text-slate-600 mt-0.5">3–24 bln</p>
                            </div>
                            <div class="rounded-xl bg-[#FCE7F3]/80 py-2 px-1">
                                <p class="text-xs font-extrabold text-[#E11D48]">Toddler</p>
                                <p class="text-[10px] text-slate-600 mt-0.5">2–4 thn</p>
                            </div>
                            <div class="rounded-xl bg-[#FEF3C7]/80 py-2 px-1">
                                <p class="text-xs font-extrabold text-[#D97706]">Pre-School</p>
                                <p class="text-[10px] text-slate-600 mt-0.5">4–6 thn</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave Divider halus menuju Visi -->
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 leading-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-8 md:h-12" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="#FFFFFF">
                <path d="M0,45 C240,85 480,0 720,40 C960,80 1200,10 1440,45 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- 2. VISI DIANDRA DAYCARE (SHOWCASE FULL-BLEED) -->
    <section id="visi-misi" class="relative w-full bg-white py-14 md:py-20 scroll-mt-20">
        <div class="max-w-5xl mx-auto px-6 dd-reveal">
            <div class="relative bg-gradient-to-br from-[#FFF9FB] via-[#FFFFFF] to-[#F2F8FF] rounded-[32px] border-2 border-[#FCE7F3] shadow-sm overflow-hidden px-7 py-10 md:px-14 md:py-14 text-center">
                <!-- Pita warna di bagian atas kartu -->
                <div class="dd-accent-strip absolute top-0 left-0 right-0"></div>

                <!-- Tanda kutip dekoratif -->
                <span class="pointer-events-none select-none absolute -top-2 left-6 md:left-10 text-[110px] md:text-[140px] leading-none font-serif text-[#FCE7F3]" aria-hidden="true">“</span>
                <span class="pointer-events-none select-none absolute -bottom-10 right-6 md:right-10 text-[110px] md:text-[140px] leading-none font-serif text-[#DCEEFF]" aria-hidden="true">”</span>

                <div class="relative z-10 max-w-3xl mx-auto space-y-5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FCE7F3] text-[11px] font-extrabold tracking-[0.18em] uppercase text-[#E11D48]">
                        Visi Diandra Daycare
                    </span>

                    <blockquote class="text-xl sm:text-2xl md:text-[28px] font-extrabold text-[#182238] leading-[1.45]">
                        “Menjadi lembaga pengasuhan anak yang
                        <span class="text-[#1D63DC]">Aman</span>,
                        <span class="text-[#E11D48]">Nyaman</span>, dan
                        <span class="text-[#D97706]">Terpercaya</span>
                        dalam mendampingi tumbuh kembang anak agar sehat, ceria, mandiri, dan berakhlak mulia.”
                    </blockquote>

                    <!-- Nilai utama dari Visi -->
                    <div class="flex flex-wrap items-center justify-center gap-2.5 pt-2">
                        <span class="px-3.5 py-1.5 rounded-full bg-[#DCEEFF]/80 text-[#1D63DC] text-xs font-bold">Sehat</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-[#FCE7F3]/90 text-[#E11D48] text-xs font-bold">Ceria</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-[#FEF3C7]/90 text-[#D97706] text-xs font-bold">Mandiri</span>
                        <span class="px-3.5 py-1.5 rounded-full bg-slate-100 text-[#182238] text-xs font-bold">Berakhlak Mulia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. MISI DIANDRA DAYCARE (SPLIT EDITORIAL + KARTU 2x2) -->
    <section class="relative w-full bg-gradient-to-b from-[#FFF9FB] via-[#FDFBFF] to-[#F4F8FF] py-16 md:py-24">
        <!-- Wrapper dekorasi terpisah agar lg:sticky tidak terganggu -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-20 w-72 h-72 rounded-full bg-[#FCE7F3]/75 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-24 bottom-12 w-80 h-80 rounded-full bg-[#DCEEFF]/80 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Kolom Kiri (Sticky Heading) -->
            <div class="lg:col-span-4 lg:sticky lg:top-24 space-y-4 dd-reveal">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#DCEEFF] text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#1D63DC]">
                    Misi Diandra Daycare
                </span>

                <h2 class="text-3xl md:text-[36px] font-extrabold text-[#182238] leading-[1.16]">
                    Komitmen Pelayanan Harian
                </h2>

                <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                    Empat pilar utama yang menjadi pegangan kami setiap hari dalam mendampingi tumbuh kembang buah hati ayah bunda.
                </p>
            </div>

            <!-- Kolom Kanan (Grid 4 Kartu Misi) -->
            <div class="lg:col-span-8 grid sm:grid-cols-2 gap-5 items-stretch">
                <!-- Misi 1 -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl p-6 md:p-7 border-2 border-[#DCEEFF] shadow-sm" style="transition-delay: 60ms;">
                    <div class="flex items-center justify-between mb-4">
                        <span class="dd-icon-badge inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-[#DCEEFF] text-[#1D63DC]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-[#DCEEFF]/70 text-[11px] font-extrabold text-[#1D63DC]">
                            Misi 1
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-[#1D63DC]">Lingkungan Aman & Nyaman</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2.5 leading-relaxed flex-1">
                        Menyediakan tempat penitipan anak dengan lingkungan yang aman, nyaman, dan terpercaya agar bertumbuh dan berkembang optimal.
                    </p>
                </article>

                <!-- Misi 2 -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl p-6 md:p-7 border-2 border-[#FCE7F3] shadow-sm" style="transition-delay: 140ms;">
                    <div class="flex items-center justify-between mb-4">
                        <span class="dd-icon-badge inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-[#FCE7F3] text-[#E11D48]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-[#FCE7F3]/80 text-[11px] font-extrabold text-[#E11D48]">
                            Misi 2
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-[#E11D48]">Mitra Terbaik Orang Tua</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2.5 leading-relaxed flex-1">
                        Menjadi mitra orang tua dalam mengasuh dan mendidik anak agar menjadi generasi yang kreatif, cerdas, dan berbudi pekerti luhur.
                    </p>
                </article>

                <!-- Misi 3 -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl p-6 md:p-7 border-2 border-[#FEF3C7] shadow-sm" style="transition-delay: 220ms;">
                    <div class="flex items-center justify-between mb-4">
                        <span class="dd-icon-badge inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-[#FEF3C7] text-[#D97706]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z"/>
                            </svg>
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-[#FEF3C7]/90 text-[11px] font-extrabold text-[#D97706]">
                            Misi 3
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-[#D97706]">Rumah Kedua Si Kecil</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2.5 leading-relaxed flex-1">
                        Menjadi rumah kedua bagi anak untuk memberikan pendampingan tumbuh kembang anak agar mandiri, agamis, dan belajar bersosialisasi.
                    </p>
                </article>

                <!-- Misi 4 -->
                <article class="dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl p-6 md:p-7 border-2 border-slate-200 shadow-sm" style="transition-delay: 300ms;">
                    <div class="flex items-center justify-between mb-4">
                        <span class="dd-icon-badge inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-slate-100 text-[#182238]">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-[11px] font-extrabold text-[#182238]">
                            Misi 4
                        </span>
                    </div>
                    <h3 class="text-base font-extrabold text-[#182238]">Sarana & Pembelajaran Edukatif</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2.5 leading-relaxed flex-1">
                        Sarana fasilitas dan metode pembelajaran serta permainan yang edukatif untuk menumbuhkan kemampuan kognitif yaitu kemampuan berpikir, belajar, dan memahami berbagai aspek lingkungan sekitarnya yang mendukung tumbuh kembang anak.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <!-- CTA PENUTUP (KARTU PUTIH SEJAJAR GRID, TANPA BACKGROUND GRADIENT) -->
<section class="relative w-full bg-white pb-16 md:pb-24 pt-4">
    <div class="max-w-6xl mx-auto px-6 dd-reveal">
        <div class="bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-[0_14px_34px_-20px_rgba(24,34,56,0.18)] px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-1.5">
                <span class="block text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                    Siap Bergabung?
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#182238] leading-snug">
                    Kenali Program & Daftarkan Si Kecil
                </h2>
                <p class="text-xs md:text-sm text-slate-600">
                    Lihat rincian layanan, jadwal aktivitas, fasilitas, dan paket biaya Diandra Daycare.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="{{ route('parent.login') }}"
                   class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                    <span>Daftar Sekarang</span>
                    <span class="dd-arrow" aria-hidden="true">→</span>
                </a>
                <a href="{{ route('layanan') }}"
                   class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#1D63DC] border border-[#DCEEFF] text-xs md:text-sm font-bold">
                    <span>Lihat Layanan</span>
                </a>
            </div>
        </div>
    </div>
</section>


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
