@extends('layouts.orangtua')

@section('title', 'Beranda Orang Tua - Diandra Daycare')

@section('content')
<style>
    @keyframes floatSlow {
        0%, 100% { transform: translateY(0px) translateX(0px); }
        50% { transform: translateY(-14px) translateX(6px); }
    }

    @keyframes floatReverse {
        0%, 100% { transform: translateY(0px) translateX(0px); }
        50% { transform: translateY(12px) translateX(-8px); }
    }

    @keyframes heroFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes stepHighlight {
        0%, 26%, 100% {
            transform: translateY(0);
            border-color: rgb(241 245 249);
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
        }
        6%, 20% {
            transform: translateY(-6px);
            border-color: var(--step-color);
            box-shadow: 0 14px 28px -10px var(--step-glow);
        }
    }

    @keyframes badgePulse {
        0%, 26%, 100% { transform: scale(1); }
        8%, 18% { transform: scale(1.12); }
    }

    @keyframes barSweep {
        0% { transform: scaleX(0); opacity: 1; }
        20% { transform: scaleX(1); opacity: 1; }
        26%, 100% { transform: scaleX(0); opacity: 0; }
    }

    @keyframes arrowNudge {
        0%, 100% { transform: translateX(0); }
        50% { transform: translateX(5px); }
    }

    @keyframes dotActive {
        0%, 26%, 100% { opacity: 0.35; transform: scale(1); }
        6%, 20% { opacity: 1; transform: scale(1.25); }
    }

    .animate-float-slow {
        animation: floatSlow 7s ease-in-out infinite;
    }

    .animate-float-reverse {
        animation: floatReverse 9s ease-in-out infinite;
    }

    .hero-enter {
        animation: heroFadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .hero-enter-delay-1 { animation-delay: 0.1s; }
    .hero-enter-delay-2 { animation-delay: 0.2s; }
    .hero-enter-delay-3 { animation-delay: 0.3s; }

    .guide-reveal {
        transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        transition-delay: var(--reveal-delay, 0ms);
    }

    .guide-reveal.guide-pre {
        opacity: 0;
        transform: translateY(24px);
    }

    .guide-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .guide-card {
        position: relative;
        overflow: hidden;
        animation: stepHighlight 8s ease-in-out infinite;
        animation-delay: var(--step-delay, 0s);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s ease,
                    border-color 0.28s ease;
    }

    .guide-badge {
        animation: badgePulse 8s ease-in-out infinite;
        animation-delay: var(--step-delay, 0s);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .guide-bar {
        transform-origin: left center;
        transform: scaleX(0);
        animation: barSweep 8s ease-in-out infinite;
        animation-delay: var(--step-delay, 0s);
        transition: transform 0.35s ease, opacity 0.25s ease;
    }

    .guide-dot {
        animation: dotActive 8s ease-in-out infinite;
        animation-delay: var(--step-delay, 0s);
    }

    .arrow-nudge {
        display: inline-block;
        animation: arrowNudge 1.8s ease-in-out infinite;
    }

    /* Hentikan giliran otomatis saat user mengarahkan kursor ke area kartu */
    .guide-grid:hover .guide-card,
    .guide-grid:hover .guide-badge,
    .guide-grid:hover .guide-bar {
        animation: none;
    }

    .guide-card:hover {
        transform: translateY(-7px);
        border-color: var(--step-color);
        box-shadow: 0 18px 34px -12px var(--step-glow);
    }

    .guide-card:hover .guide-badge {
        transform: scale(1.14) rotate(-5deg);
    }

    .guide-card:hover .guide-bar {
        transform: scaleX(1);
        opacity: 1;
    }

    @media (prefers-reduced-motion: reduce) {
        .animate-float-slow,
        .animate-float-reverse,
        .hero-enter,
        .guide-card,
        .guide-badge,
        .guide-bar,
        .guide-dot,
        .arrow-nudge {
            animation: none !important;
        }
        .guide-reveal.guide-pre {
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>

<!-- Section 1: Hero Selamat Datang (tanpa gambar) -->
<section class="relative w-full overflow-hidden bg-gradient-to-br from-[#1E3A5F] via-[#274C77] to-[#36648B]">
    <!-- Dekorasi lingkaran lembut bergerak pelan -->
    <div class="pointer-events-none hidden sm:block absolute -top-16 -right-16 w-72 h-72 rounded-full bg-white/10 animate-float-slow"></div>
    <div class="pointer-events-none hidden sm:block absolute bottom-[-70px] right-48 w-64 h-64 rounded-full bg-[#E5B04D]/20 animate-float-reverse"></div>
    <div class="pointer-events-none hidden md:block absolute top-14 right-72 w-24 h-24 rounded-full bg-[#E1306C]/20 animate-float-slow"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
        <div class="max-w-2xl">
            <span class="hero-enter inline-flex items-center rounded-full bg-[#E3EC8A] px-3.5 py-1 text-[10px] sm:text-[11px] font-extrabold tracking-[0.08em] text-[#243B1E] uppercase mb-5">
                Portal Orang Tua
            </span>

            <h1 class="hero-enter hero-enter-delay-1 text-3xl sm:text-[46px] font-extrabold text-white tracking-tight leading-[1.15]">
                Selamat Datang, Ayah & Bunda!
            </h1>

            <p class="hero-enter hero-enter-delay-2 text-sm sm:text-base text-slate-200 mt-4 leading-relaxed max-w-xl">
                Pantau status pendaftaran ananda, lakukan konfirmasi pembayaran layanan penitipan bulanan maupun harian, serta cek riwayat pembayaran dengan praktis dalam satu tempat.
            </p>

            <div class="hero-enter hero-enter-delay-3 mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('orangtua.pendaftaran.create') }}"
                   class="inline-flex items-center gap-2 bg-[#E5B04D] hover:bg-[#D49D3A] text-white font-bold text-xs sm:text-sm px-6 py-3 rounded-full shadow-sm hover:shadow-md hover:-translate-y-0.5 transition">
                    <span>Daftar Sekarang</span>
                    <span class="arrow-nudge" aria-hidden="true">→</span>
                </a>
                <a href="{{ route('orangtua.pembayaran.riwayat') }}"
                   class="inline-flex items-center justify-center bg-white hover:bg-slate-100 text-[#1E293B] font-bold text-xs sm:text-sm px-6 py-3 rounded-full shadow-sm hover:-translate-y-0.5 transition">
                    Riwayat Pembayaran
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Panduan Praktis Pembayaran 01-04 (dengan animasi berurutan & hover) -->
<section class="relative w-full overflow-hidden bg-[#FCF6F8] py-16 sm:py-24">
    <!-- Aksen latar lembut bergerak -->
    <div class="pointer-events-none hidden sm:block absolute -top-12 left-10 w-44 h-44 rounded-full bg-[#FDE4EC]/70 animate-float-slow"></div>
    <div class="pointer-events-none hidden sm:block absolute -bottom-16 right-12 w-56 h-56 rounded-full bg-[#E3F0FB]/70 animate-float-reverse"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Kolom Kiri -->
            <div class="lg:col-span-5 guide-reveal" style="--reveal-delay: 0ms;">
                <p class="text-[11px] font-extrabold tracking-[0.08em] text-[#E1306C] uppercase mb-2.5">
                    Panduan Praktis Orang Tua
                </p>
                <h2 class="text-2xl sm:text-[34px] font-extrabold text-[#1E293B] tracking-tight leading-tight">
                    4 Langkah Mudah Konfirmasi Pembayaran
                </h2>
                <p class="text-sm text-slate-500 mt-4 leading-relaxed">
                    Ikuti langkah singkat berikut untuk mengecek rincian tagihan, menyelesaikan transaksi, dan memantau status pembayaran ananda secara langsung.
                </p>

                <!-- Indikator alur 1-2-3-4 sinkron dengan animasi kartu -->
                <div class="mt-6 flex items-center gap-2" aria-hidden="true">
                    <span class="guide-dot w-2.5 h-2.5 rounded-full bg-[#1D72C8]" style="--step-delay: 0s;"></span>
                    <span class="w-4 h-0.5 bg-slate-200 rounded-full"></span>
                    <span class="guide-dot w-2.5 h-2.5 rounded-full bg-[#E1306C]" style="--step-delay: 2s;"></span>
                    <span class="w-4 h-0.5 bg-slate-200 rounded-full"></span>
                    <span class="guide-dot w-2.5 h-2.5 rounded-full bg-[#D98A16]" style="--step-delay: 4s;"></span>
                    <span class="w-4 h-0.5 bg-slate-200 rounded-full"></span>
                    <span class="guide-dot w-2.5 h-2.5 rounded-full bg-[#059669]" style="--step-delay: 6s;"></span>
                </div>

                <a href="{{ route('orangtua.pembayaran.riwayat') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-bold text-[#1D72C8] hover:text-[#15579C] mt-6 transition">
                    <span>Buka Riwayat Pembayaran</span>
                    <span class="arrow-nudge" aria-hidden="true">→</span>
                </a>
            </div>

            <!-- Kolom Kanan: Grid 2x2 Kartu Bernomor -->
            <div class="lg:col-span-7 guide-grid grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- 01 -->
                <div class="guide-reveal" style="--reveal-delay: 80ms;">
                    <div class="guide-card h-full bg-white rounded-2xl p-6 border border-slate-100 shadow-sm cursor-default"
                         style="--step-delay: 0s; --step-color: #93C5FD; --step-glow: rgba(29, 114, 200, 0.25);">
                        <span class="guide-badge inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#EAF3FF] text-[#1D72C8] text-xs font-extrabold mb-4">
                            01
                        </span>
                        <h3 class="text-base font-extrabold text-[#1D72C8] mb-2">
                            Cek Tagihan
                        </h3>
                        <p class="text-xs sm:text-[13px] text-slate-500 leading-relaxed">
                            Buka menu Riwayat Pembayaran setelah pendaftaran Diterima dan periksa rincian tagihan ananda.
                        </p>
                        <div class="guide-bar absolute bottom-0 left-0 right-0 h-1 bg-[#1D72C8]"></div>
                    </div>
                </div>

                <!-- 02 -->
                <div class="guide-reveal" style="--reveal-delay: 180ms;">
                    <div class="guide-card h-full bg-white rounded-2xl p-6 border border-slate-100 shadow-sm cursor-default"
                         style="--step-delay: 2s; --step-color: #F9A8D4; --step-glow: rgba(225, 48, 108, 0.24);">
                        <span class="guide-badge inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#FDECF1] text-[#E1306C] text-xs font-extrabold mb-4">
                            02
                        </span>
                        <h3 class="text-base font-extrabold text-[#E1306C] mb-2">
                            Pilih Metode Pembayaran
                        </h3>
                        <p class="text-xs sm:text-[13px] text-slate-500 leading-relaxed">
                            Klik Bayar Sekarang, lalu pilih metode Transfer Bank (VA) atau QRIS sesuai kebutuhan.
                        </p>
                        <div class="guide-bar absolute bottom-0 left-0 right-0 h-1 bg-[#E1306C]"></div>
                    </div>
                </div>

                <!-- 03 -->
                <div class="guide-reveal" style="--reveal-delay: 280ms;">
                    <div class="guide-card h-full bg-white rounded-2xl p-6 border border-slate-100 shadow-sm cursor-default"
                         style="--step-delay: 4s; --step-color: #FCD34D; --step-glow: rgba(217, 138, 22, 0.25);">
                        <span class="guide-badge inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#FEF4E0] text-[#D98A16] text-xs font-extrabold mb-4">
                            03
                        </span>
                        <h3 class="text-base font-extrabold text-[#D98A16] mb-2">
                            Selesaikan Pembayaran
                        </h3>
                        <p class="text-xs sm:text-[13px] text-slate-500 leading-relaxed">
                            Bayar sesuai nominal lewat m-Banking, ATM, atau e-Wallet lalu tunggu proses verifikasi.
                        </p>
                        <div class="guide-bar absolute bottom-0 left-0 right-0 h-1 bg-[#D98A16]"></div>
                    </div>
                </div>

                <!-- 04 -->
                <div class="guide-reveal" style="--reveal-delay: 380ms;">
                    <div class="guide-card h-full bg-white rounded-2xl p-6 border border-slate-100 shadow-sm cursor-default"
                         style="--step-delay: 6s; --step-color: #6EE7B7; --step-glow: rgba(5, 150, 105, 0.24);">
                        <span class="guide-badge inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#E6F6EF] text-[#059669] text-xs font-extrabold mb-4">
                            04
                        </span>
                        <h3 class="text-base font-extrabold text-[#1E293B] mb-2">
                            Cek Riwayat Pembayaran
                        </h3>
                        <p class="text-xs sm:text-[13px] text-slate-500 leading-relaxed">
                            Pantau status di Riwayat Pembayaran hingga berubah menjadi Lunas dan simpan buktinya.
                        </p>
                        <div class="guide-bar absolute bottom-0 left-0 right-0 h-1 bg-[#059669]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const items = document.querySelectorAll('.guide-reveal');
        if (!('IntersectionObserver' in window) || !items.length) return;

        items.forEach(el => el.classList.add('guide-pre'));

        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    entry.target.classList.remove('guide-pre');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        items.forEach(el => observer.observe(el));
    });
</script>
@endsection
