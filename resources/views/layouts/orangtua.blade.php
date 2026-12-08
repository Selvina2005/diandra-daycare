<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Area Orang Tua - Diandra Daycare')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FDF8EE;
        }
        .rainbow-bar {
            height: 6px;
            background: repeating-linear-gradient(
                90deg,
                #EF4444 0px, #EF4444 22px,
                #F59E0B 22px, #F59E0B 44px,
                #10B981 44px, #10B981 66px,
                #3B82F6 66px, #3B82F6 88px,
                #EC4899 88px, #EC4899 110px
            );
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between text-slate-800 antialiased">

    <!-- Top Rainbow Bar + Navbar -->
    <header class="bg-white shadow-[0_2px_10px_rgba(15,23,42,0.04)] sticky top-0 z-50">
        <div class="rainbow-bar w-full"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3">
            <div class="flex items-center justify-between gap-3">
                <!-- Logo -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 shrink-0">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-100 via-amber-100 to-sky-100 border border-slate-200/80 flex items-center justify-center shadow-xs overflow-hidden">
                        <img src="{{ asset('images/logo-diandra.png') }}" alt="Logo Diandra Daycare"
                            class="w-full h-full object-cover"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <span class="hidden font-extrabold text-sm tracking-tight text-pink-600 items-center justify-center">dd</span>
                    </div>
                    <div class="leading-none">
                        <span class="font-extrabold text-lg sm:text-xl text-[#E1306C] tracking-tight block">diandra</span>
                        <span class="text-[11px] font-bold text-amber-500 tracking-wide">daycare</span>
                    </div>
                </a>

                <!-- Mobile Menu Toggle -->
                <button type="button" id="mobileMenuBtn" aria-label="Buka menu navigasi"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-2 lg:gap-4 text-xs lg:text-sm font-semibold text-slate-600">
                    <a href="{{ route('beranda') }}"
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('beranda') ? 'bg-[#E1306C] text-white font-bold shadow-xs' : 'hover:text-slate-900 hover:bg-slate-100' }}">
                        Beranda
                    </a>
                    <a href="{{ url('/orangtua/pendaftaran/create') }}"
                       class="px-5 py-2 rounded-full transition {{ request()->is('orangtua/pendaftaran*') ? 'bg-[#E1306C] hover:bg-[#C8235B] text-white font-bold shadow-xs' : 'hover:text-slate-900 hover:bg-slate-100' }}">
                        Form Pendaftaran
                    </a>
                    <a href="{{ url('/orangtua/pembayaran/riwayat') }}"
                       class="px-3.5 py-2 rounded-full transition {{ request()->is('orangtua/pembayaran*') ? 'bg-[#E1306C] text-white font-bold shadow-xs' : 'hover:text-slate-900 hover:bg-slate-100' }}">
                        Riwayat Pembayaran
                    </a>
                </nav>

                <!-- Desktop User Pill & Keluar -->
                <div class="hidden md:flex items-center gap-2.5 shrink-0">
                    <div class="flex items-center gap-2 bg-white border border-slate-200/90 pl-1.5 pr-3.5 py-1 rounded-full shadow-2xs">
                        <span class="w-7 h-7 rounded-full bg-[#0284C7] text-white text-[11px] font-extrabold flex items-center justify-center uppercase">
                            {{ auth()->check() ? substr(auth()->user()->name, 0, 2) : 'BA' }}
                        </span>
                        <span class="text-xs font-bold text-slate-700">
                            Halo, {{ auth()->check() ? auth()->user()->name : 'Bunda' }}
                        </span>
                    </div>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-full shadow-2xs transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobileMenu" class="hidden md:hidden pt-3 pb-2 mt-3 border-t border-slate-100 space-y-2">
                <a href="{{ route('beranda') }}"
                   class="block px-3.5 py-2 rounded-xl text-sm {{ request()->routeIs('beranda') ? 'font-bold bg-[#E1306C] text-white' : 'font-semibold text-slate-600 hover:bg-slate-50' }}">
                    Beranda
                </a>
                <a href="{{ url('/orangtua/pendaftaran/create') }}"
                   class="block px-4 py-2 rounded-xl text-sm {{ request()->is('orangtua/pendaftaran*') ? 'font-bold bg-[#E1306C] text-white' : 'font-semibold text-slate-600 hover:bg-slate-50' }}">
                    Form Pendaftaran
                </a>
                <a href="{{ url('/orangtua/pembayaran/riwayat') }}"
                   class="block px-3.5 py-2 rounded-xl text-sm {{ request()->is('orangtua/pembayaran*') ? 'font-bold bg-[#E1306C] text-white' : 'font-semibold text-slate-600 hover:bg-slate-50' }}">
                    Riwayat Pembayaran
                </a>

                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between gap-2 px-1">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-[#0284C7] text-white text-[11px] font-extrabold flex items-center justify-center uppercase">
                            {{ auth()->check() ? substr(auth()->user()->name, 0, 2) : 'BA' }}
                        </span>
                        <span class="text-xs font-bold text-slate-700">
                            Halo, {{ auth()->check() ? auth()->user()->name : 'Bunda' }}
                        </span>
                    </div>
                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-1 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-full transition">
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#152238] text-white py-9 mt-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- Brand & Alamat -->
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-white text-[#E1306C] flex items-center justify-center font-extrabold text-xs shrink-0 shadow-sm overflow-hidden p-1">
                    <img src="{{ asset('images/logo-diandra.png') }}" alt="Diandra Daycare"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span class="hidden">diandra</span>
                </div>
                <div>
                    <p class="text-xs font-extrabold tracking-wider uppercase text-white">
                        DIANDRA DAYCARE
                    </p>
                    <p class="text-[11px] sm:text-xs text-slate-300 mt-1 leading-relaxed">
                        Mejing Wetan No. 309 RT 003 RW 004, Ambarketawang, Gamping, Sleman, DIY
                    </p>
                    <p class="text-[11px] sm:text-xs text-slate-300 mt-0.5">
                        Telp. 0274-4546632 / 08122743466
                    </p>
                </div>
            </div>

            <!-- Jam Operasional Card -->
            <div class="w-full md:w-auto md:max-w-[380px] bg-[#22324D] border border-white/10 rounded-xl px-4 py-3.5">
                <p class="text-xs font-bold text-[#FBBF24] mb-1">
                    Aman, Nyaman, Terpercaya
                </p>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Jam Operasional Senin – Jumat pukul 07.00 – 17.30 WIB. Menerima kelas Baby (3–24 bulan), Toddler (2–4 tahun), dan Pre-School (4–6 tahun).
                </p>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>
</html>