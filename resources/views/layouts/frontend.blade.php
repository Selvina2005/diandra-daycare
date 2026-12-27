<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Diandra Daycare - Aman, Nyaman, Terpercaya')</title>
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
    @stack('styles')
</head>
<body class="text-slate-800 flex flex-col min-h-screen antialiased">

    <!-- TOP RAINBOW BAR + NAVBAR -->
    <header class="bg-white shadow-[0_2px_10px_rgba(15,23,42,0.04)] sticky top-0 z-50">
        <div class="rainbow-bar w-full"></div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('beranda') }}" class="flex items-center shrink-0">
                <img src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare" class="h-11 w-auto object-contain">
            </a>

            <!-- Menu Tengah -->
            <nav class="hidden md:flex items-center gap-2 text-xs font-bold text-[#182238]">
                <a href="{{ route('beranda') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('beranda') ? 'bg-[#FCE7F3] text-[#E1306C]' : 'hover:text-[#E1306C]' }}">
                    Beranda
                </a>
                <a href="{{ route('profil') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('profil') ? 'bg-[#FCE7F3] text-[#E1306C]' : 'hover:text-[#E1306C]' }}">
                    Profil
                </a>

                <!-- Dropdown Informasi -->
                <div class="relative" id="dropdown-wrapper">
                    <button type="button" onclick="toggleDropdown()"
                            class="px-3.5 py-2 rounded-lg flex items-center gap-1 transition focus:outline-none {{ request()->routeIs('layanan', 'fasilitas', 'biaya') ? 'bg-[#FCE7F3] text-[#E1306C]' : 'hover:text-[#E1306C]' }}">
                        <span>Informasi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="dropdown-menu" class="hidden absolute left-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-amber-100 py-2 z-50">
                        <a href="{{ route('layanan') }}" class="block px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('layanan') ? 'bg-pink-50 text-[#E1306C]' : 'text-slate-600 hover:bg-amber-50 hover:text-[#E1306C]' }}">
                            Informasi Layanan
                        </a>
                        <a href="{{ route('fasilitas') }}" class="block px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('fasilitas') ? 'bg-pink-50 text-[#E1306C]' : 'text-slate-600 hover:bg-amber-50 hover:text-[#E1306C]' }}">
                            Informasi Fasilitas
                        </a>
                        <a href="{{ route('biaya') }}" class="block px-4 py-2.5 text-xs font-semibold {{ request()->routeIs('biaya') ? 'bg-pink-50 text-[#E1306C]' : 'text-slate-600 hover:bg-amber-50 hover:text-[#E1306C]' }}">
                            Informasi Biaya
                        </a>
                    </div>
                </div>

                <a href="{{ route('galeri') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('galeri') ? 'bg-[#FCE7F3] text-[#E1306C]' : 'hover:text-[#E1306C]' }}">
                    Galeri
                </a>
                <a href="{{ route('kontak') }}"
                   class="px-3.5 py-2 rounded-lg transition {{ request()->routeIs('kontak') ? 'bg-[#FCE7F3] text-[#E1306C]' : 'hover:text-[#E1306C]' }}">
                    Kontak
                </a>
            </nav>

            <!-- Tombol Kanan -->
            <div class="hidden md:block">
                <a href="{{ route('parent.login') }}" class="px-5 py-2.5 rounded-lg bg-[#DF9E38] hover:bg-[#c98b2c] text-white text-xs font-bold shadow-2xs transition">
                    Daftar Sekarang
                </a>
            </div>

            <!-- Tombol Mobile -->
            <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Menu Mobile -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-slate-100 px-6 py-4 space-y-2 text-xs font-bold">
            <a href="{{ route('beranda') }}" class="block py-1.5 text-slate-700 hover:text-[#E1306C]">Beranda</a>
            <a href="{{ route('profil') }}" class="block py-1.5 text-slate-700 hover:text-[#E1306C]">Profil</a>
            <a href="{{ route('layanan') }}" class="block py-1.5 pl-3 text-slate-600 hover:text-[#E1306C]">• Informasi Layanan</a>
            <a href="{{ route('fasilitas') }}" class="block py-1.5 pl-3 text-slate-600 hover:text-[#E1306C]">• Informasi Fasilitas</a>
            <a href="{{ route('biaya') }}" class="block py-1.5 pl-3 text-slate-600 hover:text-[#E1306C]">• Informasi Biaya</a>
            <a href="{{ route('galeri') }}" class="block py-1.5 text-slate-700 hover:text-[#E1306C]">Galeri</a>
            <a href="{{ route('kontak') }}" class="block py-1.5 text-slate-700 hover:text-[#E1306C]">Kontak</a>
            <div class="pt-2">
                <a href="{{ route('parent.login') }}" class="block text-center w-full py-2.5 rounded-lg bg-[#DF9E38] text-white font-bold">
                    Daftar Sekarang
                </a>
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#152238] text-white py-9">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <!-- Brand & Alamat -->
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-white text-[#E1306C] flex items-center justify-center font-extrabold text-xs shrink-0 shadow-sm overflow-hidden p-1">
                    <img src="{{ asset('images/logodiandradaycare.png') }}" alt="Diandra Daycare"
                        class="w-full h-full object-contain"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                    <span class="hidden">diandra</span>
                </div>
                <div>
                    <p class="text-xs font-extrabold tracking-wider uppercase text-white">
                        DIANDRA DAYCARE
                    </p>
                    <p class="text-[11px] sm:text-xs text-slate-300 mt-1 leading-relaxed">
                        Mejing Wetan, Ambarketawang, Gamping, Sleman Regency, Special Region of Yogyakarta 55294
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
        function toggleDropdown() {
            document.getElementById('dropdown-menu').classList.toggle('hidden');
        }
        function toggleMobileMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
        window.addEventListener('click', function(e) {
            const wrapper = document.getElementById('dropdown-wrapper');
            const menu = document.getElementById('dropdown-menu');
            if (wrapper && !wrapper.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
