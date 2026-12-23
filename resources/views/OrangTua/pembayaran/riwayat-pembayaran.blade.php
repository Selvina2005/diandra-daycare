@extends('layouts.orangtua')

@section('title', 'Riwayat Pembayaran & Tagihan - Diandra Daycare')

@section('content')
@php
    $totalTerbayar = $totalTerbayar ?? 4950000;

    $tagihanBulanIni = $tagihanBulanIni ?? [
        'no_tagihan'  => 'INV-2026-1202',
        'periode'     => 'Desember 2026',
        'status'      => 'Menunggu Pembayaran',
        'jatuh_tempo' => '10 Desember 2026',
        'total'       => 1150000,
    ];

    $statusTagihan = $tagihanBulanIni['status'] ?? 'Menunggu Pembayaran';
    $tagihanBadgeClass = match ($statusTagihan) {
        'Lunas'                                => 'bg-[#E6F4EA] text-[#2E7D32]',
        'Pending', 'Menunggu Pembayaran'         => 'bg-[#FEF3C7] text-[#B45309]',
        'Gagal', 'Kadaluarsa', 'Dibatalkan'    => 'bg-red-100 text-red-700',
        default                                => 'bg-slate-100 text-slate-600',
    };

    $riwayatItems = !empty($riwayat) ? $riwayat : [
        [
            'no_tagihan' => 'INV-2026-1201',
            'order_id'   => null,
            'tanggal'    => '2026-12-03',
            'periode'    => 'Desember 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BCA',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-1101',
            'order_id'   => null,
            'tanggal'    => '2026-11-02',
            'periode'    => 'November 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BCA',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-1004',
            'order_id'   => null,
            'tanggal'    => '2026-10-03',
            'periode'    => 'Oktober 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BSI',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-0820',
            'order_id'   => null,
            'tanggal'    => '2026-08-04',
            'periode'    => 'Agustus 2026',
            'paket'      => 'Bulanan Half Day (07.00 - 12.30 WIB)',
            'metode'     => 'Transfer Mandiri',
            'nominal'    => 1200000,
            'status'     => 'Lunas',
        ],
    ];
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-8 px-4">
    <div class="max-w-5xl mx-auto bg-white rounded-3xl border border-[#F1E8D8] shadow-sm p-6 sm:p-8">

        {{-- HEADER --}}
        <div class="mb-7">
            <span class="inline-block text-[10px] font-bold bg-[#E6F1E6] text-[#2F6F44] px-3 py-1 rounded-full">
                Riwayat Pembayaran
            </span>

            <h1 class="text-2xl font-extrabold text-slate-800 mt-3">
                Riwayat Pembayaran & Tagihan
            </h1>

            <p class="text-xs text-slate-500 mt-1">
                Pantau status pembayaran bulanan, verifikasi otomatis Midtrans, dan pratinjau struk.
            </p>
        </div>

        {{-- KARTU RINGKASAN --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">

            {{-- TOTAL TERBAYAR --}}
            <div class="bg-white rounded-2xl border-2 border-[#3B82C4] p-5 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="inline-block text-[9px] font-extrabold tracking-wide uppercase bg-[#FCEAF0] text-[#D84F7D] px-3 py-1 rounded-full">
                        TOTAL TERBAYAR (LUNAS)
                    </span>

                    <div class="text-2xl font-extrabold text-slate-800 mt-4">
                        Rp {{ number_format($totalTerbayar, 0, ',', '.') }}
                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        Akumulasi pembayaran terverifikasi lunas.
                    </p>
                </div>
            </div>

            {{-- TAGIHAN BULAN INI --}}
            <div class="bg-white rounded-2xl border-2 border-[#E05284] p-5 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[9px] font-extrabold tracking-wide uppercase bg-[#FCEAF0] text-[#D84F7D] px-3 py-1 rounded-full">
                            TAGIHAN BULAN INI
                        </span>

                        <span class="text-[10px] font-bold px-3 py-1 rounded-full {{ $tagihanBadgeClass }}">
                            {{ $statusTagihan }}
                        </span>
                    </div>

                    <h2 class="text-base font-extrabold text-slate-800 mt-3">
                        Periode {{ $tagihanBulanIni['periode'] }}
                    </h2>

                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        @if ($statusTagihan === 'Lunas')
                            Tagihan periode ini sudah terverifikasi lunas.
                        @else
                            Jatuh tempo pada tanggal <strong class="text-slate-700">{{ $tagihanBulanIni['jatuh_tempo'] }}</strong>.
                            Selesaikan pembayaran lewat Midtrans Snap.
                        @endif
                    </p>
                </div>

                <div class="mt-4 pt-3 flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[10px] text-slate-400">Total Tagihan</p>
                        <p class="text-lg font-extrabold text-[#D84F7D]">
                            Rp {{ number_format($tagihanBulanIni['total'], 0, ',', '.') }}
                        </p>
                    </div>

                    @if ($statusTagihan !== 'Lunas')
                        <a href="{{ route('orangtua.pembayaran.index', ['invoice' => $tagihanBulanIni['no_tagihan'] ?? null]) }}"
                           class="bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-xs font-bold px-4 py-2 rounded-full shadow-sm transition inline-flex items-center gap-1.5 whitespace-nowrap">
                            {{ $statusTagihan === 'Pending' ? 'Lanjutkan Bayar' : 'Bayar Sekarang' }}
                            <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
            </div>

        </div>

        {{-- TAB PILL --}}
        <div class="mb-4">
            <span class="inline-block bg-[#2575B8] text-white text-xs font-bold px-4 py-2 rounded-full shadow-sm">
                Riwayat Pembayaran
            </span>
        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="overflow-x-auto rounded-2xl border border-[#EFE6D8] bg-[#FAF6EE]/60">
            <table class="w-full text-left border-collapse min-w-[700px]">
                <thead>
                    <tr class="bg-[#F4ECE0] text-[11px] font-semibold text-slate-600 border-b border-[#EAE0D0]">
                        <th class="py-3.5 px-4">No. Invoice</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Periode & Paket</th>
                        <th class="py-3.5 px-4">Metode</th>
                        <th class="py-3.5 px-4">Nominal</th>
                        <th class="py-3.5 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EFE6D8] bg-white text-xs">
                    @foreach ($riwayatItems as $item)
                        @php
                            $status = $item['status'] ?? 'Menunggu Pembayaran';
                            $badgeClass = match ($status) {
                                'Lunas'                             => 'bg-[#E6F4EA] text-[#2E7D32] border border-[#C8E6C9]',
                                'Pending', 'Menunggu Pembayaran'      => 'bg-[#FEF3C7] text-[#B45309] border border-[#FDE68A]',
                                'Gagal', 'Kadaluarsa', 'Dibatalkan' => 'bg-red-50 text-red-700 border border-red-200',
                                default                             => 'bg-slate-100 text-slate-600 border border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#FDFBF7] transition">
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-slate-800">{{ $item['no_tagihan'] }}</div>
                                @if (!empty($item['order_id']))
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $item['order_id'] }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-slate-500 whitespace-nowrap">
                                {{ $item['tanggal'] }}
                            </td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $item['periode'] ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $item['paket'] ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-4 text-slate-600 whitespace-nowrap">
                                {{ $item['metode'] ?? '-' }}
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-800 whitespace-nowrap">
                                Rp {{ number_format($item['nominal'] ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-block text-[10px] font-bold px-3 py-1 rounded-full {{ $badgeClass }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection