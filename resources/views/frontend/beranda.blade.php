@extends('layouts.frontend')

@section('title', 'Beranda - Diandra Daycare')

@push('styles')
<style>
    /* === ANIMASI LATAR & HERO === */
    @keyframes ddFloatSlow {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(2deg); }
    }

    @keyframes ddKenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.06); }
    }

    /* === ANIMASI JUDUL HERO SAAT BARU DIBUKA === */
    @keyframes ddWordPop {
        0% {
            opacity: 0;
            transform: translateY(28px) scale(0.9);
        }
        65% {
            opacity: 1;
            transform: translateY(-5px) scale(1.03);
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

    /* Animasi gerak-gerak saat kursor berada di atas tombol */
    @keyframes ddBtnHoverDance {
        0%   { transform: translateY(-3px) scale(1.04) rotate(0deg); }
        25%  { transform: translateY(-6px) scale(1.055) rotate(-1.5deg); }
        50%  { transform: translateY(-3px) scale(1.045) rotate(1.5deg); }
        75%  { transform: translateY(-5px) scale(1.055) rotate(-1deg); }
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

    .dd-ken-burns {
        animation: ddKenBurns 18s ease-in-out alternate infinite;
    }

    .dd-word {
        display: inline-block;
        opacity: 0;
        transform: translateY(28px) scale(0.9);
        animation: ddWordPop 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        animation-delay: calc(var(--i) * 0.1s + 0.1s);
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
        box-shadow: 0 18px 36px -18px rgba(24, 34, 56, 0.22);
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
        box-shadow: 0 16px 28px -10px rgba(24, 34, 56, 0.32);
    }

    .dd-btn:hover::after,
    .dd-btn:focus-visible::after {
        animation: ddShine 1.35s ease-in-out infinite;
    }

    .dd-btn:active {
        animation: none;
        transform: translateY(0) scale(0.95);
        box-shadow: 0 6px 14px -6px rgba(24, 34, 56, 0.3);
    }

    /* Tombol utama berdenyut pelan saat diam, lalu ikut bergoyang saat di-hover */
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

    /* Panah pada tombol & tautan */
    .dd-arrow {
        display: inline-block;
        animation: ddArrowNudge 1.6s ease-in-out infinite;
        transition: transform 0.2s ease;
    }

    .dd-btn:hover .dd-arrow,
    .dd-btn:focus-visible .dd-arrow,
    .dd-link-arrow:hover .dd-arrow,
    .dd-link-arrow:focus-visible .dd-arrow {
        animation: ddArrowHop 0.55s ease-in-out infinite;
    }

    .dd-link-arrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: transform 0.25s ease, color 0.25s ease;
    }

    .dd-link-arrow:hover,
    .dd-link-arrow:focus-visible {
        transform: translateX(4px);
    }

    /* Hormati pengaturan reduced motion perangkat */
    @media (prefers-reduced-motion: reduce) {
        .dd-float,
        .dd-ken-burns,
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
        .dd-link-arrow:hover .dd-arrow,
        .dd-link-arrow:focus-visible .dd-arrow {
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
        .dd-btn-cta:active,
        .dd-link-arrow:hover,
        .dd-link-arrow:focus-visible {
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="w-full overflow-x-clip">

    <!-- 1. HERO FULL-BLEED (beranda.jpeg) -->
    <section class="relative w-full min-h-[460px] md:min-h-[560px] flex items-center overflow-hidden bg-[#182238]">
        <img
            src="{{ asset('images/beranda.jpeg') }}"
            alt="Suasana Diandra Daycare"
            class="dd-ken-burns absolute inset-0 w-full h-full object-cover object-center"
            onerror="this.onerror=null;this.src='{{ asset('images/logodiandradaycare.png') }}';this.classList.remove('dd-ken-burns','object-cover');this.classList.add('object-contain','p-12','opacity-25');"
        >

        <!-- Overlay gradasi agar teks jelas tapi sisi kanan foto tetap terbuka -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#182238]/90 via-[#182238]/60 to-[#182238]/15"></div>
        <div class="dd-float pointer-events-none absolute -right-24 -bottom-24 w-80 h-80 rounded-full bg-[#E11D48]/20 blur-3xl"></div>

        <div class="relative z-10 max-w-6xl w-full mx-auto px-6 py-16 md:py-24">
            <div class="max-w-2xl space-y-5 text-white">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-[11px] font-extrabold tracking-wider uppercase text-[#FDE68A]">
                    Rumah Kedua Si Kecil
                </span>

                <h1 class="text-3xl sm:text-4xl md:text-[48px] font-extrabold leading-[1.15] tracking-tight">
                    <span class="dd-word" style="--i: 0;">Bertumbuh,</span>
                    <span class="dd-word" style="--i: 1;">Bermain</span>
                    <span class="dd-word" style="--i: 2;">dan</span>
                    <span class="dd-word" style="--i: 3;">Belajar</span>
                    <span class="dd-word" style="--i: 4;">Dengan</span>
                    <span class="dd-word" style="--i: 5;">Penuh</span>
                    <span class="dd-word" style="--i: 6;">Ceria</span>
                </h1>

                <p class="text-sm md:text-base text-slate-100/90 leading-relaxed max-w-xl">
                    Lingkungan nyaman, aman, dan menyenangkan untuk menemani tumbuh kembang buah hati ayah bunda setiap hari.
                </p>

                <div class="flex flex-wrap items-center gap-3.5 pt-2">
                    <a href="{{ route('parent.login') }}"
                       class="dd-btn dd-btn-cta px-6 py-3 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-lg">
                        <span>Daftar Sekarang</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                    <a href="{{ route('profil') }}"
                       class="dd-btn px-6 py-3 rounded-xl bg-white/95 hover:bg-white text-[#182238] text-xs md:text-sm font-bold shadow-lg">
                        <span>Profil Daycare</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. KEUNGGULAN LAYANAN (SPLIT EDITORIAL) -->
    <section class="relative w-full bg-gradient-to-b from-[#FFF9FB] via-white to-[#F7FAFF] py-16 md:py-24">
        <!-- Wrapper terpisah agar dekorasi terpotong rapi tanpa mengganggu lg:sticky -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -left-24 top-20 w-72 h-72 rounded-full bg-[#FCE7F3]/80 blur-2xl"></div>
            <div class="dd-float absolute -right-24 bottom-12 w-80 h-80 rounded-full bg-[#DCEEFF]/70 blur-2xl" style="animation-delay: -3s;"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 grid lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <!-- Kolom Kiri (Sticky Heading) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4 dd-reveal">
                <span class="block text-xs font-extrabold tracking-[0.18em] uppercase text-[#E11D48]">
                    Keunggulan Layanan
                </span>

                <h2 class="text-3xl md:text-4xl font-extrabold text-[#182238] leading-[1.15]">
                    Keunggulan Bergabung Bersama Kami
                </h2>

                <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                    Bunda dan Ayahanda tenang saja, kami menghadirkan pendampingan penuh kasih, stimulasi terarah, dan komunikasi transparan untuk si kecil.
                </p>

                <div class="pt-2">
                    <a href="{{ route('layanan') }}"
                       class="dd-link-arrow text-sm font-bold text-[#1D63DC] hover:text-[#E11D48]">
                        <span>Lihat Semua Layanan</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan (Grid Kartu Beraksen Border Pastel) -->
            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-5 items-stretch">
                <div class="dd-reveal dd-card h-full bg-white rounded-3xl p-6 border-2 border-[#DCEEFF] shadow-xs" style="transition-delay: 60ms;">
                    <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-full bg-[#DCEEFF] text-[#1D63DC] mb-3">01</span>
                    <h3 class="text-base font-extrabold text-[#1D63DC]">Setiap Hari Penuh Cerita</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Kami mendampingi si kecil belajar mandiri, bersosialisasi, dan bereksplorasi lewat aktivitas edukatif.
                    </p>
                </div>

                <div class="dd-reveal dd-card h-full bg-white rounded-3xl p-6 border-2 border-[#FCE7F3] shadow-xs" style="transition-delay: 140ms;">
                    <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] mb-3">02</span>
                    <h3 class="text-base font-extrabold text-[#E11D48]">Pengasuhan Penuh Kasih</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Memberikan kenyamanan, kehangatan, dan keamanan layaknya berada di rumah sendiri.
                    </p>
                </div>

                <div class="dd-reveal dd-card h-full bg-white rounded-3xl p-6 border-2 border-[#FEF3C7] shadow-xs" style="transition-delay: 220ms;">
                    <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-full bg-[#FEF3C7] text-[#D97706] mb-3">03</span>
                    <h3 class="text-base font-extrabold text-[#D97706]">Belajar Sambil Bermain</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Stimulasi motorik halus, motorik kasar, dan sensorik yang dirancang sesuai tahap usia.
                    </p>
                </div>

                <div class="dd-reveal dd-card h-full bg-white rounded-3xl p-6 border-2 border-slate-200 shadow-xs" style="transition-delay: 300ms;">
                    <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-[#182238] mb-3">04</span>
                    <h3 class="text-base font-extrabold text-[#182238]">Komunikasi Terbuka</h3>
                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Laporan harian aktivitas si kecil dan pembaruan informasi langsung untuk orang tua.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. INFORMASI LAYANAN (FULL-BLEED) -->
    <section class="relative w-full bg-gradient-to-b from-[#EAF4FC] via-[#EFF6FD] to-[#E2F0FC] border-t border-sky-100 py-16 md:py-20">
        <!-- Dekorasi halus -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="dd-float absolute -right-20 top-10 w-64 h-64 rounded-full bg-white/60 blur-2xl"></div>
            <div class="dd-float absolute -left-20 bottom-6 w-64 h-64 rounded-full bg-[#FCE7F3]/60 blur-2xl" style="animation-delay: -2.5s;"></div>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-6 space-y-10">
            <!-- Header Section -->
            <div class="text-center max-w-2xl mx-auto space-y-3 dd-reveal">
                <span class="block text-xs font-extrabold tracking-[0.18em] uppercase text-[#E11D48]">
                    Informasi Layanan
                </span>

                <h2 class="text-3xl md:text-4xl font-extrabold text-[#182238] leading-tight">
                    Layanan Diandra Daycare
                </h2>

                <p class="text-sm md:text-base text-slate-600 leading-relaxed">
                    Program pengasuhan berdasarkan usia, fasilitas pendukung, dan pilihan paket untuk si kecil. Klik tombol di tiap bagian untuk melihat detail lengkapnya.
                </p>
            </div>

            <!-- 3 Kartu Layanan -->
            <div class="grid md:grid-cols-3 gap-6 items-stretch">
                <!-- Card 1: Program & Jadwal Usia -->
                <div class="dd-reveal dd-card bg-white rounded-3xl p-7 border-2 border-[#DCEEFF] shadow-sm flex flex-col h-full" style="transition-delay: 60ms;">
                    <span class="inline-flex w-fit items-center text-[11px] font-extrabold tracking-wide uppercase px-3 py-1 rounded-full bg-[#DCEEFF] text-[#1D63DC] mb-4">
                        Layanan & Jadwal
                    </span>

                    <h3 class="text-xl font-extrabold text-[#182238]">Kelompok Usia</h3>

                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Pendampingan dan jadwal aktivitas harian disesuaikan dengan tahap tumbuh kembang si kecil:
                    </p>

                    <ul class="mt-4 mb-6 flex-1 space-y-2.5 text-xs md:text-sm text-slate-700">
                        <li class="flex items-center justify-between gap-2 pb-2 border-b border-slate-100">
                            <span class="font-bold text-[#1D63DC]">Baby</span>
                            <span class="text-slate-500 font-medium">3 bln – 2 thn</span>
                        </li>
                        <li class="flex items-center justify-between gap-2 pb-2 border-b border-slate-100">
                            <span class="font-bold text-[#E11D48]">Toddler</span>
                            <span class="text-slate-500 font-medium">>2 – 4 thn</span>
                        </li>
                        <li class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#D97706]">Pre-School</span>
                            <span class="text-slate-500 font-medium">>4 – 6 thn</span>
                        </li>
                    </ul>

                    <a href="{{ route('layanan') }}"
                       class="dd-btn mt-auto w-full py-3 px-4 rounded-xl bg-[#1D63DC] hover:bg-[#1751b5] text-white text-xs md:text-sm font-bold shadow-xs">
                        <span>Detail Layanan & Jadwal</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                </div>

                <!-- Card 2: Fasilitas Daycare -->
                <div class="dd-reveal dd-card bg-white rounded-3xl p-7 border-2 border-[#FCE7F3] shadow-sm flex flex-col h-full" style="transition-delay: 140ms;">
                    <span class="inline-flex w-fit items-center text-[11px] font-extrabold tracking-wide uppercase px-3 py-1 rounded-full bg-[#FCE7F3] text-[#E11D48] mb-4">
                        Fasilitas
                    </span>

                    <h3 class="text-xl font-extrabold text-[#182238]">Ruang Aman & Nyaman</h3>

                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Sarana bermain dan belajar dirancang untuk mendukung kenyamanan si kecil layaknya di rumah sendiri:
                    </p>

                    <ul class="mt-4 mb-6 flex-1 space-y-2.5 text-xs md:text-sm text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#E11D48] shrink-0"></span>
                            <span>Area bermain indoor yang bersih dan ramah anak</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#E11D48] shrink-0"></span>
                            <span>Ruang edukasi untuk stimulasi motorik dan sensorik</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#E11D48] shrink-0"></span>
                            <span>Suasana pengasuhan hangat dan aman setiap hari</span>
                        </li>
                    </ul>

                    <a href="{{ route('fasilitas') }}"
                       class="dd-btn mt-auto w-full py-3 px-4 rounded-xl bg-[#E11D48] hover:bg-[#be123c] text-white text-xs md:text-sm font-bold shadow-xs">
                        <span>Detail Fasilitas</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
                    </a>
                </div>

                <!-- Card 3: Paket & Biaya -->
                <div class="dd-reveal dd-card bg-white rounded-3xl p-7 border-2 border-[#FEF3C7] shadow-sm flex flex-col h-full" style="transition-delay: 220ms;">
                    <span class="inline-flex w-fit items-center text-[11px] font-extrabold tracking-wide uppercase px-3 py-1 rounded-full bg-[#FEF3C7] text-[#D97706] mb-4">
                        Biaya & Paket
                    </span>

                    <h3 class="text-xl font-extrabold text-[#182238]">Pilihan Paket Fleksibel</h3>

                    <p class="text-xs md:text-sm text-slate-600 mt-2 leading-relaxed">
                        Tersedia pilihan paket penitipan dan pengasuhan yang dapat disesuaikan dengan kebutuhan ayah bunda:
                    </p>

                    <ul class="mt-4 mb-6 flex-1 space-y-2.5 text-xs md:text-sm text-slate-700">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#DF9E38] shrink-0"></span>
                            <span>Paket Bulanan Regular dan Paket Mingguan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#DF9E38] shrink-0"></span>
                            <span>Rincian biaya pendaftaran dan tagihan bulanan yang jelas</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 rounded-full bg-[#DF9E38] shrink-0"></span>
                            <span>Pemantauan status dan riwayat pembayaran secara digital</span>
                        </li>
                    </ul>

                    <a href="{{ route('biaya') }}"
                       class="dd-btn mt-auto w-full py-3 px-4 rounded-xl bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs md:text-sm font-bold shadow-xs">
                        <span>Detail Biaya & Paket</span>
                        <span class="dd-arrow" aria-hidden="true">→</span>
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
        }, { threshold: 0.14, rootMargin: '0px 0px -40px 0px' });

        targets.forEach((el) => observer.observe(el));
    });
</script>
@endpush
