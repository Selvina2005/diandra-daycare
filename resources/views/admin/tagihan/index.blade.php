@extends('layouts.admin')

@section('title', 'Tagihan & Pembayaran')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0F1D32]">Tagihan & Pembayaran</h1>
        <p class="mt-1 text-sm text-slate-500">Buat tagihan dan pantau status pembayaran otomatis Midtrans.</p>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-[#EF4444]">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
        {{-- Garis aksen biru atas kartu --}}
        <div class="h-1.5 w-full bg-[#1D63C1]"></div>

        <div class="flex flex-col gap-6 p-6 sm:p-8">
            {{-- Toolbar --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <form action="{{ route('admin.tagihan.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama, invoice, jenis, atau periode"
                           class="w-full sm:w-72 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 placeholder:text-slate-400 transition focus:border-[#1D63C1] focus:outline-none focus:ring-2 focus:ring-[#1D63C1]/15">

                    <button type="submit"
                            class="rounded-xl bg-[#1D63C1] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1752A3] cursor-pointer">
                        Cari
                    </button>

                    @if ($search !== '')
                        <a href="{{ route('admin.tagihan.index') }}"
                           class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </form>

                <a href="{{ route('admin.tagihan.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-[#F59E0B] px-6 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#D97706]">
                    + Buat Tagihan
                </a>
            </div>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] table-fixed text-left text-sm">
                    <thead>
                        <tr class="bg-[#1D63C1] text-white">
                            <th class="w-[28%] rounded-l-xl px-6 py-3.5 font-semibold">Nama Anak</th>
                            <th class="w-[24%] px-6 py-3.5 font-semibold">Periode</th>
                            <th class="w-[20%] px-6 py-3.5 font-semibold">Nominal</th>
                            <th class="w-[15%] px-6 py-3.5 text-center font-semibold">Status</th>
                            <th class="w-[13%] rounded-r-xl px-6 py-3.5 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($tagihan as $item)
                            @php
                                $awal = $item->periode_awal?->copy()->locale('id');
                                $akhir = $item->periode_akhir?->copy()->locale('id');
                                if ($awal && $akhir && $awal->format('Y-m') === $akhir->format('Y-m')) {
                                    $periodeTeks = $awal->translatedFormat('F Y');
                                } elseif ($awal && $akhir) {
                                    $periodeTeks = $awal->translatedFormat('M Y') . ' – ' . $akhir->translatedFormat('M Y');
                                } else {
                                    $periodeTeks = '-';
                                }

                                $statusTeks = $item->status_tagihan === 'Lunas' ? 'Lunas' : 'Belum Lunas';
                                $badgeClass = $statusTeks === 'Lunas'
                                    ? 'bg-[#1EA84A] text-white'
                                    : 'bg-[#F5B041] text-white';
                            @endphp
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-[#0F1D32]">{{ $item->nama_anak ?? '-' }}</div>
                                    @if ($item->no_invoice)
                                        <div class="mt-0.5 font-mono text-xs text-slate-400">{{ $item->no_invoice }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-700">{{ $periodeTeks }}</div>
                                    @if ($item->jenis_tagihan)
                                        <div class="mt-0.5 text-xs text-slate-400">{{ $item->jenis_tagihan }}</div>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#0F1D32]">
                                    Rp {{ number_format((float) $item->jumlah_tagihan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex min-w-[96px] items-center justify-center rounded-full px-3.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                        {{ $statusTeks }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.tagihan.show', $item->id_tagihan) }}"
                                       class="inline-flex items-center justify-center rounded-full border border-[#CFE0FB] bg-[#E8F1FD] px-4 py-1 text-xs font-semibold text-[#1D63C1] transition hover:bg-[#D5E6FD]">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-sm text-slate-500">
                                    <p>Data tagihan tidak ditemukan</p>
                                    @if ($search !== '')
                                        <a href="{{ route('admin.tagihan.index') }}"
                                           class="mt-2 inline-block text-xs font-semibold text-[#1D63C1] hover:underline">
                                            Kembali ke daftar tagihan pembayaran
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between text-xs text-slate-500">
                <span>Menampilkan {{ $tagihan->count() }} data • Halaman {{ $tagihan->currentPage() }}</span>
                @if ($tagihan->hasPages())
                    <div>{{ $tagihan->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
