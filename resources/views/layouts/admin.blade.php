<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengelola') — Diandra Daycare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-[#1E293B] antialiased">
    <div class="min-h-screen flex">
        {{-- Sidebar --}}
        <aside class="w-64 bg-[#0F1D32] text-white flex-shrink-0 flex flex-col px-4 py-6">
            <div class="flex justify-center mb-8">
                <div class="w-28 h-28 rounded-full bg-white p-2 flex items-center justify-center shadow-md overflow-hidden">
                    <img
                        src="{{ asset('images/logodiandradaycare.png') }}"
                        alt="Logo Diandra Daycare"
                        class="w-full h-full object-contain"
                    >
                </div>
            </div>

            <nav class="space-y-2 text-sm font-medium flex-1">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1D63C1] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}"
                >
                    <span>Dashboard</span>
                </a>

                <a
                    href="{{ route('admin.pendaftaran.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.pendaftaran.*') ? 'bg-[#1D63C1] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}"
                >
                    <span>Data Pendaftaran</span>
                </a>

                <a
    href="{{ route('admin.anak.index') }}"
    class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.anak.*') ? 'bg-[#1D63C1] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}"
>
    <span>Data Anak</span>
</a>

                <a
                    href="{{ route('admin.tagihan.index') }}"
                    class="flex items-center gap-3 rounded-xl px-4 py-3 transition {{ request()->routeIs('admin.tagihan.*') ? 'bg-[#1D63C1] text-white font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}"
                >
                    <span>Tagihan & Pembayaran</span>
                </a>


                <form action="{{ route('admin.logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-[#E8334A] hover:bg-rose-600 text-white font-semibold px-4 py-3 transition"
                    >
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        {{-- Area Konten --}}
        <div class="flex-1 min-w-0 px-6 lg:px-10 py-6 space-y-6">
            <header class="rounded-2xl bg-[#FBF3D9] px-6 py-4 flex flex-wrap items-center justify-between gap-4 border border-[#F3E5B5]">
                <div class="text-lg font-bold text-[#0F1D32]">Panel Pengelola</div>
                <div class="rounded-full bg-[#E8F1FD] text-[#1D63C1] text-xs sm:text-sm font-semibold px-4 py-1.5">
                    Admin Aktif: {{ auth()->user()->nama_lengkap ?? auth()->user()->name ?? 'Pengelola Diandra' }}
                </div>
            </header>

            <main>
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
