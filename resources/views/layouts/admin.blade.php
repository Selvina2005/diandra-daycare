<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Diandra Daycare')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-[#FDF7EB]/60 text-slate-800 flex min-h-screen">

    <!-- SIDEBAR ADMIN -->
    <aside class="w-64 bg-gradient-to-b from-[#162036] via-[#1E2B47] to-[#243456] text-slate-100 flex flex-col p-6 sticky top-0 h-screen shadow-2xl border-r border-slate-800">

        <!-- Logo & Nama -->
        <div class="flex items-center gap-3 mb-8 pb-4 border-b border-slate-700/80">
            <div class="w-11 h-11 bg-white rounded-2xl shadow-lg flex items-center justify-center p-1.5 flex-shrink-0">
                <img src="{{ asset('images/logodiandradaycare.png') }}" alt="Logo Diandra" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="block text-base font-extrabold tracking-wide text-white leading-tight">
                    Diandra Daycare
                </span>
                <span class="block text-[11px] font-semibold text-amber-400">
                    Panel Admin
                </span>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="flex-1 space-y-1.5 text-sm font-medium">
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400 mb-3 px-3">
                Main Menu
            </p>

            <!-- Dashboard -->
            <a href="{{ url('/admin/dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/dashboard*') ? 'bg-pink-500 text-white font-bold shadow-md' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z">
                    </path>
                </svg>
                Dashboard
            </a>

            <!-- Kelola Anak & Pendaftaran -->
            <a href="{{ url('/admin/anak') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/anak*') ? 'bg-pink-500 text-white font-bold shadow-md' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Data Anak
            </a>

            <!-- Tagihan -->
            <a href="{{ url('/admin/tagihan') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/tagihan*') ? 'bg-pink-500 text-white font-bold shadow-md' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Tagihan
            </a>

            <!-- Pembayaran -->
            <a href="{{ url('/admin/pembayaran') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/pembayaran*') ? 'bg-pink-500 text-white font-bold shadow-md' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                    </path>
                </svg>
                Pembayaran
            </a>

            <!-- Data User / Orang Tua -->
            <a href="{{ url('/admin/user') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->is('admin/user*') ? 'bg-pink-500 text-white font-bold shadow-md' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-1' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5V4H2v16h5m10 0v-2a4 4 0 00-8 0v2m8 0H9m4-8a4 4 0 100-8 4 4 0 000 8z">
                    </path>
                </svg>
                Data User
            </a>
        </nav>

        <!-- Logout -->
        <div class="pt-6 mt-4 border-t border-slate-700/80">
            <form action="{{ url('/admin/logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:bg-red-500 hover:text-white transition-all duration-200 w-full text-sm font-semibold">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA & FOOTER RINGKAS -->
    <div class="flex-1 flex flex-col min-h-screen">
        <main class="flex-1 p-6 md:p-8">
            @yield('content')
        </main>

        <footer class="px-8 py-4 border-t border-amber-100 text-xs text-slate-400 flex justify-between items-center">
            <span>© {{ date('Y') }} Diandra Daycare — Sistem Manajemen Penitipan Anak</span>
            <span>Admin Panel</span>
        </footer>
    </div>

</body>
</html>