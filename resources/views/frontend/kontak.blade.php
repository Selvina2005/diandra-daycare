@extends('layouts.frontend')

@section('title', 'Kontak & FAQ - Diandra Daycare')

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
        transform: translateY(-5px);
        box-shadow: 0 20px 38px -18px rgba(24, 34, 56, 0.2);
    }

    .dd-info-row:hover .dd-icon-badge {
        animation: ddWiggle 0.55s ease;
    }

    /* === AKORDEON FAQ HALUS === */
    .dd-faq-item {
        transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
    }

    .dd-faq-item:hover {
        border-color: #BFDBFE;
    }

    .dd-faq-item.is-open {
        border-color: #93C5FD;
        box-shadow: 0 14px 30px -20px rgba(29, 99, 220, 0.28);
    }

    .dd-faq-panel {
        display: grid;
        grid-template-rows: 0fr;
        opacity: 0;
        transition: grid-template-rows 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                    opacity 0.28s ease;
    }

    .dd-faq-item.is-open .dd-faq-panel {
        grid-template-rows: 1fr;
        opacity: 1;
    }

    .dd-faq-toggle {
        transition: background-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
    }

    .dd-faq-item.is-open .dd-faq-toggle {
        background-color: #DCEEFF;
        color: #1D63DC;
    }

    .dd-faq-bar-v {
        transform-origin: center;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }

    .dd-faq-item.is-open .dd-faq-bar-v {
        transform: rotate(90deg) scaleY(0);
        opacity: 0;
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
        .dd-info-row:hover .dd-icon-badge {
            animation: none !important;
        }
        .dd-word,
        .dd-reveal {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .dd-faq-panel,
        .dd-faq-bar-v,
        .dd-faq-toggle {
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
@php
    $faqList = [
        [
            'question' => 'Berapa rentang usia anak yang dapat dititipkan di Diandra Daycare?',
            'answer' => 'Kami menerima anak kelas Baby (3–24 bulan), Toddler (2–4 tahun), hingga Pre-School (4–6 tahun) sesuai ketersediaan kuota masing-masing kelompok.',
        ],
        [
            'question' => 'Bagaimana jam operasional dan pilihan paket layanan yang tersedia?',
            'answer' => 'Jam operasional reguler adalah Senin – Jumat pukul 07.00 – 17.30 WIB. Tersedia pula penitipan Sabtu, Minggu, dan hari libur dengan sistem By Appointment (08.00 – 15.00 WIB).',
        ],
        [
            'question' => 'Apa saja dokumen yang perlu disiapkan saat pendaftaran?',
            'answer' => 'Silakan hubungi admin melalui WhatsApp untuk mendapatkan daftar persyaratan dokumen terbaru atau langsung lengkapi formulir pendaftaran melalui menu Daftar Sekarang.',
        ],
        [
            'question' => 'Apa saja paket layanan penitipan yang tersedia?',
            'answer' => 'Tersedia paket Reguler Full Day, Reguler Half Day, After School, serta Insidental/Harian. Rincian tarif pendaftaran dan biaya bulanan dapat dilihat di halaman Informasi Biaya.',
        ],
    ];
@endphp

<div class="w-full overflow-x-clip">

    <!-- 1. HERO KONTAK & LOKASI (FULL-BLEED) -->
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
                Hubungi Kami
            </span>

            <h1 class="text-3xl sm:text-4xl md:text-[44px] font-extrabold text-[#182238] leading-[1.16] tracking-tight max-w-3xl mx-auto">
                <span class="dd-word" style="--i: 0;">Kontak</span>
                <span class="dd-word text-[#E11D48]" style="--i: 1;">&</span>
                <span class="dd-word" style="--i: 2;">Lokasi</span>
                <span class="dd-word text-[#1D63DC]" style="--i: 3;">Diandra</span>
                <span class="dd-word text-[#E11D48]" style="--i: 4;">Daycare</span>
            </h1>

            <p class="text-sm md:text-base text-slate-600 leading-relaxed max-w-2xl mx-auto">
                Temukan alamat lengkap, jam operasional, kontak WhatsApp admin, serta jawaban dari pertanyaan yang sering diajukan orang tua.
            </p>
        </div>

        <!-- Wave Divider halus menuju kanvas putih -->
        <div class="pointer-events-none absolute bottom-0 left-0 right-0 leading-none overflow-hidden" aria-hidden="true">
            <svg class="w-full h-8 md:h-12" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="#FFFFFF">
                <path d="M0,45 C240,85 480,0 720,40 C960,80 1200,10 1440,45 L1440,80 L0,80 Z"/>
            </svg>
        </div>
    </section>

    <!-- KANVAS UTAMA PUTIH MENYAMBUNG (KONTAK + PETA + FAQ + CTA) -->
    <div class="relative w-full bg-white pt-14 pb-16 md:pt-20 md:pb-24 flex flex-col gap-16 md:gap-20">
        <!-- Dekorasi halus di latar -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-24 w-72 h-72 rounded-full bg-[#DCEEFF]/45 blur-3xl"></div>
            <div class="dd-float-rev absolute -right-24 top-[48%] w-80 h-80 rounded-full bg-[#FCE7F3]/50 blur-3xl"></div>
        </div>

        <!-- 2. INFORMASI KONTAK & PETA LOKASI -->
        <section class="relative z-10 w-full max-w-6xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

                <!-- Kolom Kiri: Kartu Detail Kontak -->
                <article class="lg:col-span-5 dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-sm overflow-hidden" style="transition-delay: 60ms;">
                    <div class="h-1.5 w-full bg-[#1D63DC]"></div>
                    <div class="p-6 md:p-8 flex flex-col flex-1 gap-6">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#DCEEFF]/80 text-[10.5px] font-extrabold tracking-[0.14em] uppercase text-[#1D63DC]">
                                Informasi Kontak
                            </span>
                            <h2 class="text-2xl font-extrabold text-[#182238] mt-3">
                                Kontak Kami
                            </h2>
                            <p class="text-xs md:text-sm text-slate-500 mt-1">
                                Jangan ragu menghubungi admin untuk konsultasi maupun kunjungan lokasi.
                            </p>
                        </div>

                        <ul class="space-y-5 flex-1">
                            <!-- Alamat -->
                            <li class="dd-info-row flex items-start gap-3.5">
                                <span class="dd-icon-badge w-10 h-10 rounded-2xl bg-[#DCEEFF] text-[#1D63DC] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-extrabold tracking-[0.12em] uppercase text-[#1D63DC]">
                                        Alamat Lengkap
                                    </p>
                                    <p class="text-sm font-semibold text-[#182238] leading-relaxed mt-1">
                                        Mejing Wetan, Ambarketawang, Gamping, Sleman Regency, Special Region of Yogyakarta 55294
                                    </p>
                                </div>
                            </li>

                            <!-- Jam Operasional -->
                            <li class="dd-info-row flex items-start gap-3.5">
                                <span class="dd-icon-badge w-10 h-10 rounded-2xl bg-[#FCE7F3] text-[#E11D48] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-extrabold tracking-[0.12em] uppercase text-[#E11D48]">
                                        Jam Operasional
                                    </p>
                                    <p class="text-sm font-semibold text-[#182238] mt-1">
                                        Senin – Jumat: 07.00 – 17.30 WIB
                                    </p>
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                                        Sabtu, Minggu & Hari Libur: By Appointment (08.00 – 15.00 WIB)
                                    </p>
                                </div>
                            </li>

                            <!-- Telepon / WhatsApp -->
                            <li class="dd-info-row flex items-start gap-3.5">
                                <span class="dd-icon-badge w-10 h-10 rounded-2xl bg-[#FEF3C7] text-[#D97706] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.49a1 1 0 01-.5 1.21l-2.26 1.13a11.04 11.04 0 005.52 5.52l1.13-2.26a1 1 0 011.21-.5l4.49 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/>
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-extrabold tracking-[0.12em] uppercase text-[#D97706]">
                                        Telepon / WhatsApp Admin
                                    </p>
                                    <div class="mt-1 flex flex-col gap-0.5">
                                        <a href="https://wa.me/628122743466" target="_blank" rel="noopener noreferrer"
                                           class="text-sm font-extrabold text-[#182238] hover:text-[#1D63DC] transition tabular-nums w-fit">
                                            +62 812-2743-466
                                        </a>
                                        <a href="tel:02744546632"
                                           class="text-xs font-semibold text-slate-500 hover:text-[#1D63DC] transition tabular-nums w-fit">
                                            Telepon: 0274-4546632
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <!-- Tombol Aksi -->
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-3">
                            <a href="{{ route('parent.login') }}"
                               class="dd-btn dd-btn-cta flex-1 min-w-[140px] py-3 px-4 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                                <span>Daftar Sekarang</span>
                                <span class="dd-arrow" aria-hidden="true">→</span>
                            </a>
                            <a href="https://wa.me/628122743466" target="_blank" rel="noopener noreferrer"
                               class="dd-btn flex-1 min-w-[140px] py-3 px-4 rounded-xl bg-[#3F7D58] hover:bg-[#326447] text-white text-xs md:text-sm font-bold shadow-sm">
                                <span>WhatsApp Admin</span>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Kolom Kanan: Kartu Peta Lokasi -->
                <article class="lg:col-span-7 dd-reveal dd-card h-full flex flex-col bg-white rounded-3xl border-2 border-[#FCE7F3] shadow-sm overflow-hidden" style="transition-delay: 140ms;">
                    <div class="h-1.5 w-full bg-gradient-to-r from-[#E11D48] via-[#F43F5E] to-[#DF9E38]"></div>
                    <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-lg md:text-xl font-extrabold text-[#182238] leading-tight">
                                    Peta Lokasi
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    Mejing Wetan, Ambarketawang, Gamping, Sleman 55294
                                </p>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] text-[11px] font-extrabold whitespace-nowrap">
                                Google Maps
                            </span>
                        </div>

                        <!-- Embed Google Maps -->
                        <div class="relative flex-1 min-h-[280px] md:min-h-[340px] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100">
                            <iframe
                                src="https://maps.google.com/maps?q=Diandra%20Daycare,%20Mejing%20Wetan,%20Ambarketawang,%20Gamping,%20Sleman%20Regency,%20Special%20Region%20of%20Yogyakarta%2055294&t=&z=17&ie=UTF8&iwloc=&output=embed"
                                title="Peta Lokasi Diandra Daycare"
                                class="w-full h-full min-h-[280px] md:min-h-[340px] border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                            </iframe>
                        </div>

                        <!-- Tombol Buka Google Maps -->
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <p class="text-xs text-slate-500">
                                Klik tombol di samping untuk petunjuk arah menuju lokasi daycare.
                            </p>
                            <a href="https://maps.app.goo.gl/22uMymo4ctwgXMhM9"
                               target="_blank" rel="noopener noreferrer"
                               class="dd-btn shrink-0 px-5 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-sm">
                                <span>Detail Lokasi Diandra Daycare</span>
                                <span class="dd-arrow" aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>

            </div>
        </section>

        <!-- 3. FAQ / TANYA JAWAB -->
        <section class="relative z-10 w-full max-w-6xl mx-auto px-6 space-y-8">
            <div class="max-w-2xl space-y-2.5 dd-reveal">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#E6F4EC] text-[11px] font-extrabold tracking-[0.14em] uppercase text-[#3F7D58]">
                    FAQ / Tanya Jawab
                </span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#182238]">
                    Pertanyaan yang Sering Diajukan
                </h2>
                <p class="text-xs md:text-sm text-slate-500 leading-relaxed">
                    Informasi seputar layanan, jam operasional, pendaftaran, dan pembayaran di Diandra Daycare.
                </p>
            </div>

            <div class="space-y-3.5" id="dd-faq-list">
                @foreach ($faqList as $index => $faq)
                    <div class="dd-reveal dd-faq-item {{ $index === 0 ? 'is-open' : '' }} bg-white rounded-2xl border-2 border-slate-100 shadow-sm overflow-hidden"
                         style="transition-delay: {{ $index * 60 }}ms;">
                        <button type="button"
                                class="dd-faq-trigger w-full px-6 py-5 flex items-center justify-between gap-4 text-left cursor-pointer focus:outline-none"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-controls="faq-panel-{{ $index }}">
                            <span class="text-sm md:text-[15px] font-extrabold text-[#182238] leading-snug">
                                {{ $faq['question'] }}
                            </span>
                            <span class="dd-faq-toggle w-8 h-8 rounded-full bg-[#E6F4EC] text-[#3F7D58] flex items-center justify-center shrink-0" aria-hidden="true">
                                <svg class="w-4 h-4" viewBox="0 0 16 16" fill="none">
                                    <path d="M3.5 8h9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                    <path class="dd-faq-bar-v" d="M8 3.5v9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </span>
                        </button>

                        <div id="faq-panel-{{ $index }}" class="dd-faq-panel">
                            <div class="overflow-hidden">
                                <div class="px-6 pb-5 pt-0 text-xs md:text-sm text-slate-600 leading-relaxed border-t border-slate-100">
                                    <p class="pt-4">{{ $faq['answer'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- 4. CTA PENUTUP (KARTU PUTIH SEJAJAR GRID, TANPA GARIS PEMISAH) -->
        <div class="relative z-10 w-full max-w-6xl mx-auto px-6 dd-reveal">
            <div class="bg-white rounded-3xl border-2 border-[#DCEEFF] shadow-[0_14px_34px_-20px_rgba(24,34,56,0.18)] px-7 py-8 md:px-10 md:py-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="space-y-1.5">
                    <span class="block text-[11px] font-extrabold tracking-[0.16em] uppercase text-[#E11D48]">
                        Masih Ada Pertanyaan?
                    </span>
                    <h2 class="text-xl md:text-2xl font-extrabold text-[#182238] leading-snug">
                        Konsultasikan kebutuhan si kecil bersama tim kami
                    </h2>
                    <p class="text-xs md:text-sm text-slate-600">
                        Tanyakan ketersediaan kuota kelas atau lihat rincian biaya sebelum mendaftar.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('parent.login') }}"
                       class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-md">
                        <span>Daftar Sekarang</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('biaya') }}"
                       class="dd-btn px-5 py-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#182238] border border-slate-200 text-xs md:text-sm font-bold">
                        <span>Lihat Biaya</span>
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
        } else {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.14, rootMargin: '0px 0px -30px 0px' });

            targets.forEach((el) => observer.observe(el));
        }

        // Logika akordeon FAQ (satu terbuka dalam satu waktu)
        const faqItems = document.querySelectorAll('.dd-faq-item');
        faqItems.forEach((item) => {
            const trigger = item.querySelector('.dd-faq-trigger');
            if (!trigger) return;

            trigger.addEventListener('click', () => {
                const isOpen = item.classList.contains('is-open');

                faqItems.forEach((other) => {
                    other.classList.remove('is-open');
                    const otherTrigger = other.querySelector('.dd-faq-trigger');
                    if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
                });

                if (!isOpen) {
                    item.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                }
            });
        });
    });
</script>
@endpush
