@extends('layouts.admin')

@section('title', 'Detail Tagihan')

@section('content')
@php
    $rawStatusTagihan = (string) ($tagihan->status_tagihan ?? 'Belum Lunas');
    $statusTagihan = match ($rawStatusTagihan) {
        'Lunas'               => 'Lunas',
        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
        default               => 'Belum Lunas',
    };

    $badgeTagihan = match ($statusTagihan) {
        'Lunas'               => 'bg-[#1EA84A] text-white',
        'Menunggu Verifikasi' => 'bg-[#1D63C1] text-white',
        default               => 'bg-[#F5B041] text-white',
    };
@endphp

<div class="space-y-5">
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#0F1D32]">
                Detail Tagihan {{ $tagihan->no_invoice ?? '#' . $tagihan->id_tagihan }}
            </h1>
            <p class="mt-0.5 text-sm text-slate-600">
                Rincian tagihan, metode pembayaran Midtrans, dan verifikasi status pembayaran oleh admin.
            </p>
        </div>

        <div class="flex items-center gap-2.5">
            @if ($statusTagihan !== 'Lunas')
                <a href="{{ route('admin.tagihan.edit', $tagihan->id_tagihan) }}"
                   class="rounded-xl bg-[#F59E0B] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#D97706]">
                    Edit Tagihan
                </a>
            @endif
            <a href="{{ route('admin.tagihan.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-[#EF4444]">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-100 border-t-4 border-t-[#1D63C1] bg-white p-6 shadow-sm">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 text-sm">
            <div>
                <span class="block text-xs font-medium text-slate-500">No. Invoice</span>
                <strong class="mt-1 block font-mono text-[#0F1D32]">{{ $tagihan->no_invoice ?? '-' }}</strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Jenis Tagihan</span>
                <strong class="mt-1 block text-[#0F1D32]">{{ $tagihan->jenis_tagihan ?? '-' }}</strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Nama Anak</span>
                <strong class="mt-1 block text-base text-[#0F1D32]">{{ $tagihan->nama_anak ?? '-' }}</strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Kelompok Kelas / Status Anak</span>
                <strong class="mt-1 block text-[#0F1D32]">
                    {{ $tagihan->kelompok_kelas ?? '-' }} ({{ $tagihan->status_anak ?? 'Aktif' }})
                </strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Paket Layanan</span>
                <strong class="mt-1 block text-[#0F1D32]">{{ $tagihan->paket_layanan ?? '-' }}</strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Periode Tagihan</span>
                <strong class="mt-1 block text-[#0F1D32]">
                    {{ $tagihan->periode_awal?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}
                    –
                    {{ $tagihan->periode_akhir?->copy()->locale('id')->translatedFormat('d F Y') ?? '-' }}
                </strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Nominal Tagihan</span>
                <strong class="mt-1 block text-base text-[#0F1D32]">
                    Rp {{ number_format((float) $tagihan->jumlah_tagihan, 0, ',', '.') }}
                </strong>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Status Pembayaran</span>
                <span class="mt-1 inline-flex items-center rounded-full px-3.5 py-1 text-xs font-semibold {{ $badgeTagihan }}">
                    {{ $statusTagihan }}
                </span>
            </div>
            <div>
                <span class="block text-xs font-medium text-slate-500">Metode Pembayaran (Midtrans)</span>
                <strong class="mt-1 block text-[#0F1D32]">
                    {{ $riwayatPembayaran->first()?->metode_pembayaran ?? 'Belum memilih metode' }}
                </strong>
            </div>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white p-6 shadow-sm space-y-4">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-base font-bold text-[#0F1D32]">Riwayat Transaksi Pembayaran</h2>
            <span class="text-xs text-slate-500">Status gateway masuk ke Menunggu Konfirmasi, lalu diverifikasi admin</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-[#1D63C1] text-white">
                        <th class="rounded-l-xl px-4 py-3 font-semibold">Order ID</th>
                        <th class="px-4 py-3 font-semibold">Metode Pembayaran (Midtrans)</th>
                        <th class="px-4 py-3 font-semibold">Nominal</th>
                        <th class="px-4 py-3 text-center font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Waktu Transaksi</th>
                        <th class="rounded-r-xl px-4 py-3 text-center font-semibold">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($riwayatPembayaran as $bayar)
                        @php
                            $rawBayar = (string) ($bayar->status_pembayaran ?? 'Pending');
                            $lowerBayar = strtolower($rawBayar);

                            $statusBayar = match (true) {
                                in_array($lowerBayar, ['lunas', 'diterima', 'settlement'], true) => 'Lunas',
                                in_array($lowerBayar, ['menunggu konfirmasi', 'menunggu_konfirmasi', 'menunggu'], true) => 'Menunggu Konfirmasi',
                                $lowerBayar === 'ditolak' => 'Ditolak',
                                in_array($lowerBayar, ['gagal', 'expire', 'cancel', 'deny'], true) => 'Gagal',
                                default => 'Pending',
                            };

                            $badgeBayar = match ($statusBayar) {
                                'Lunas'               => 'bg-[#1EA84A] text-white',
                                'Menunggu Konfirmasi' => 'bg-[#1D63C1] text-white',
                                'Ditolak', 'Gagal'    => 'bg-[#EF4444] text-white',
                                default               => 'bg-[#F5B041] text-white',
                            };

                            $bisaDiproses = $statusBayar !== 'Lunas';
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5 font-mono text-xs text-slate-800">{{ $bayar->id_order }}</td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $bayar->metode_pembayaran ?? '-' }}</td>
                            <td class="px-4 py-3.5 font-semibold text-[#0F1D32]">
                                Rp {{ number_format((float) $bayar->nominal_pembayaran, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $badgeBayar }}">
                                    {{ $statusBayar }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">
                                {{ $bayar->waktu_transaksi ? \Illuminate\Support\Carbon::parse($bayar->waktu_transaksi)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if ($bisaDiproses)
                                    <div class="inline-flex items-center justify-center gap-2">
                                        <form action="{{ route('admin.tagihan.pembayaran.konfirmasi', $bayar->id_pembayaran) }}"
                                              method="POST"
                                              onsubmit="return confirm('Konfirmasi pembayaran ini menjadi Lunas?');">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-lg bg-[#1EA84A] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#15803D]">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        @if ($statusBayar !== 'Ditolak')
                                            <form action="{{ route('admin.tagihan.pembayaran.tolak', $bayar->id_pembayaran) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Tolak pembayaran ini?');">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-[#EF4444] px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-[#DC2626]">
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-xs font-medium text-slate-400">Terverifikasi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                Belum ada transaksi pembayaran untuk tagihan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection