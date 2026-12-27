@extends('layouts.orangtua')

@section('title', 'Riwayat Pembayaran - Diandra Daycare')

@section('content')
@php
    $riwayat = $riwayat ?? [];
    $totalTerbayar = (float) ($totalTerbayar ?? 0);
    $tagihanBulanIni = $tagihanBulanIni ?? null;
    $user = auth()->user();
    $namaAkun = $user->nama_lengkap ?? $user->name ?? 'Ayah & Bunda';
@endphp

<div class="min-h-screen bg-[#F7F4EE] py-10 px-4 sm:px-6">
    <div class="max-w-5xl mx-auto space-y-6">

        {{-- HEADER ASIMETRIS --}}
        <div class="bg-white rounded-3xl border border-[#E6DFD3] shadow-[0_14px_34px_-24px_rgba(24,48,79,0.28)] overflow-hidden">
            <div class="grid grid-cols-4 h-1">
                <div class="bg-[#24476E]"></div>
                <div class="bg-[#D84F7D]"></div>
                <div class="bg-[#E69F24]"></div>
                <div class="bg-[#2F9E6E]"></div>
            </div>

            <div class="p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                        <span class="text-[#24476E] bg-[#EAF1F8] px-2.5 py-0.5 rounded-md">Keuangan Orang Tua</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-600">{{ $namaAkun }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">
                        Riwayat Pembayaran
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500">
                        Rekap invoice aktif, status verifikasi, dan transaksi yang sudah lunas.
                    </p>
                </div>

                @if (!empty($tagihanBulanIni['no_tagihan']))
                    <a href="{{ route('orangtua.pembayaran.index', ['invoice' => $tagihanBulanIni['no_tagihan']]) }}"
                       class="group inline-flex items-center gap-3 bg-[#F7F4EE] hover:bg-[#FCEEF3] border border-[#E3DACB] hover:border-[#EAB8C9] rounded-2xl px-4 py-3 transition shrink-0">
                        <div class="text-left">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Invoice Aktif</span>
                            <span class="font-mono text-xs font-extrabold text-[#24476E] group-hover:text-[#C43E6D]">
                                {{ $tagihanBulanIni['no_tagihan'] }}
                            </span>
                        </div>
                        <span class="w-8 h-8 rounded-xl bg-white border border-slate-200/80 flex items-center justify-center text-xs font-bold text-slate-700 group-hover:translate-x-0.5 transition">
                            →
                        </span>
                    </a>
                @endif
            </div>
        </div>

        {{-- BENTO METRICS --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div class="md:col-span-5 bg-[#24476E] text-white rounded-3xl p-6 flex flex-col justify-between shadow-[0_16px_32px_-22px_rgba(36,71,110,0.55)]">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-200/90">
                        Total Terbayar
                    </span>
                    <span class="text-[11px] font-semibold bg-white/10 px-2.5 py-0.5 rounded-full">Lunas</span>
                </div>
                <div class="mt-6">
                    <p class="text-3xl font-extrabold tracking-tight tabular-nums">
                        Rp {{ number_format($totalTerbayar, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-300 mt-1.5">
                        Akumulasi transaksi terverifikasi.
                    </p>
                </div>
            </div>

            <div class="md:col-span-7 bg-white rounded-3xl border border-[#E6DFD3] p-6 flex flex-col justify-between shadow-[0_12px_28px_-22px_rgba(15,23,42,0.2)]">
                @if ($tagihanBulanIni)
                    @php $isBulanIniLunas = ($tagihanBulanIni['status'] ?? '') === 'Lunas'; @endphp
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full {{ $isBulanIniLunas ? 'bg-emerald-500' : 'bg-[#D84F7D]' }}"></span>
                            <span class="text-xs font-extrabold text-slate-800">Tagihan · {{ $tagihanBulanIni['periode'] }}</span>
                        </div>
                        <span class="text-[11px] font-bold px-3 py-0.5 rounded-full {{ $isBulanIniLunas ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $tagihanBulanIni['status'] }}
                        </span>
                    </div>

                    <div class="mt-5 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <p class="text-3xl font-extrabold tracking-tight text-slate-900 tabular-nums">
                                Rp {{ number_format($tagihanBulanIni['total'], 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Jatuh tempo <strong class="text-slate-700">{{ $tagihanBulanIni['jatuh_tempo'] }}</strong> · Midtrans Snap
                            </p>
                        </div>

                        @if (! $isBulanIniLunas)
                            <a href="{{ route('orangtua.pembayaran.index', ['invoice' => $tagihanBulanIni['no_tagihan']]) }}"
                               class="inline-flex items-center justify-center gap-2 bg-[#D84F7D] hover:bg-[#C13C69] text-white text-xs font-extrabold px-5 py-3 rounded-2xl shadow-[0_10px_20px_-10px_rgba(216,79,125,0.8)] transition shrink-0">
                                <span>Bayar Sekarang</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        @endif
                    </div>
                @else
                    <div>
                        <span class="text-xs font-extrabold text-slate-800">Tagihan Bulan Ini</span>
                        <p class="text-sm font-semibold text-slate-600 mt-3">Belum ada tagihan aktif</p>
                        <p class="text-xs text-slate-400 mt-1">Invoice akan muncul setelah pendaftaran diterima admin.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- LEDGER TABEL --}}
        <div class="bg-white rounded-3xl border border-[#E6DFD3] shadow-[0_14px_32px_-24px_rgba(15,23,42,0.2)] overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
                <h2 class="text-sm font-extrabold text-slate-900">Daftar Transaksi</h2>
                <span class="text-[11px] font-bold text-slate-500 bg-[#F7F4EE] px-3 py-1 rounded-full tabular-nums">
                    {{ count($riwayat) }} invoice
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-400 bg-[#FAF8F4] border-b border-slate-100">
                            <th class="py-3.5 px-6">Invoice</th>
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4">Periode & Paket</th>
                            <th class="py-3.5 px-4">Metode</th>
                            <th class="py-3.5 px-4">Nominal</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($riwayat as $item)
                            @php $isLunas = ($item['status'] ?? '') === 'Lunas'; @endphp
                            <tr class="hover:bg-[#FCF9F4] transition">
                                <td class="py-4 px-6 font-mono font-bold text-[#24476E] whitespace-nowrap">
                                    {{ $item['no_tagihan'] }}
                                </td>
                                <td class="py-4 px-4 text-slate-500 tabular-nums whitespace-nowrap">
                                    {{ $item['tanggal'] }}
                                </td>
                                <td class="py-4 px-4">
                                    <p class="font-bold text-slate-800">{{ $item['periode'] }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $item['paket'] }}</p>
                                </td>
                                <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                    {{ $item['metode'] }}
                                </td>
                                <td class="py-4 px-4 font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($item['nominal'], 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-full {{ $isLunas ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isLunas ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <a href="{{ route('orangtua.pembayaran.index', ['invoice' => $item['no_tagihan']]) }}"
                                       class="inline-flex items-center gap-1 text-[11px] font-extrabold px-3.5 py-1.5 rounded-xl transition {{ $isLunas ? 'text-slate-600 hover:bg-slate-100' : 'bg-[#24476E] hover:bg-[#1B3654] text-white' }}">
                                        <span>{{ $isLunas ? 'Detail' : 'Bayar' }}</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 px-6 text-center text-sm text-slate-500">
                                    Belum ada riwayat pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
