@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $totalPendaftaran = \App\Models\Pendaftaran::count();
    $terbaru = \App\Models\Pendaftaran::orderByDesc('id_pendaftaran')
        ->take(5)
        ->get();
    $totalAnak = \Illuminate\Support\Facades\Schema::hasTable('anak')
        ? \Illuminate\Support\Facades\DB::table('anak')->count()
        : 0;
    $tagihanBelumLunas = \Illuminate\Support\Facades\Schema::hasTable('tagihan')
        ? \Illuminate\Support\Facades\DB::table('tagihan')->where('status_tagihan', '!=', 'Lunas')->count()
        : 0;
@endphp


<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Dashboard</h1>
        <p class="text-sm text-slate-500">Ringkasan aktivitas pengelolaan daycare.</p>
    </div>

    {{-- 3 Kartu Ringkasan --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#EC4899] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center font-bold">
                P
            </div>
            <div>
                <div class="text-xs text-slate-500">Pendaftaran masuk</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $totalPendaftaran }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#1D63C1] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 text-[#1D63C1] flex items-center justify-center font-bold">
                A
            </div>
            <div>
                <div class="text-xs text-slate-500">Anak terdaftar</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $totalAnak }}</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm border-t-4 border-[#F59E0B] border-x border-b border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                T
            </div>
            <div>
                <div class="text-xs text-slate-500">Tagihan belum lunas</div>
                <div class="text-2xl font-bold text-[#0F1D32]">{{ $tagihanBelumLunas }}</div>
            </div>
        </div>
    </div>

    {{-- Grid Bawah: Pendaftaran Terbaru & Rekap Pembayaran --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <section class="xl:col-span-7 rounded-2xl bg-white p-6 shadow-sm border-t-4 border-[#1D63C1] border-x border-b border-slate-100">
            <div class="text-[11px] font-bold tracking-wider uppercase text-[#1D63C1]">Aktivitas Masuk</div>
            <h2 class="text-lg font-bold text-[#0F1D32] mb-4">Pendaftaran terbaru</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-[#1D63C1] text-white">
                            <th class="px-4 py-2.5 rounded-l-xl font-semibold">Nama anak</th>
                            <th class="px-4 py-2.5 font-semibold">Tanggal</th>
                            <th class="px-4 py-2.5 rounded-r-xl font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($terbaru as $item)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-[#0F1D32]">{{ $item->nama_anak }}</td>
                                <td class="px-4 py-3 text-slate-500">
                                    {{ $item->tanggal_daftar ? \Illuminate\Support\Carbon::parse($item->tanggal_daftar)->translatedFormat('d F Y') : '-' }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @php $status = $item->status_pendaftaran ?? 'Menunggu'; @endphp
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold text-white
                                        {{ $status === 'Diterima' ? 'bg-[#16A34A]' : ($status === 'Ditolak' ? 'bg-[#C81E3A]' : 'bg-[#F59E0B]') }}">
                                        {{ $status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-6 text-center text-slate-500">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="xl:col-span-5 rounded-2xl bg-white p-6 shadow-sm border-t-4 border-[#15803D] border-x border-b border-slate-100 flex flex-col justify-between">
            <div>
                <div class="text-[11px] font-bold tracking-wider uppercase text-[#E11D48]">Grafik Keuangan</div>
                <h2 class="text-lg font-bold text-[#0F1D32]">Rekap Pembayaran</h2>
                <p class="text-sm font-medium text-slate-700 text-center mt-4">Kelola pembayaran</p>
            </div>
            <div class="my-8 rounded-xl border border-dashed border-slate-200 bg-slate-50/70 p-8 text-center text-xs text-slate-500">
                Grafik pembayaran akan tampil otomatis setelah modul pembayaran/tagihan dihubungkan ke Chart.js.
            </div>
        </section>
    </div>
</div>
@endsection
