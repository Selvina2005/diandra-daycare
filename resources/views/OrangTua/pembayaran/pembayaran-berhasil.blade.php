@extends('layouts.orangtua')

@section('title', 'Pembayaran Berhasil - Diandra Daycare')

@section('content')
@php
    $data = is_array($pembayaran ?? null) ? $pembayaran : (array) ($pembayaran ?? []);

    $nominalRaw = $nominal
        ?? $data['total_bayar']
        ?? $data['jumlah_bayar']
        ?? $data['jumlah_tagihan']
        ?? $data['gross_amount']
        ?? request('nominal')
        ?? session('pembayaran_terakhir.nominal')
        ?? 0;

    $nominal = (int) preg_replace('/[^\d]/', '', (string) $nominalRaw);

    $noInvoice = $no_invoice
        ?? $data['no_tagihan']
        ?? $data['no_invoice']
        ?? request('invoice')
        ?? session('pembayaran_terakhir.no_invoice')
        ?? null;

    $orderId = $order_id
        ?? $data['order_id']
        ?? request('order_id')
        ?? session('pembayaran_terakhir.order_id')
        ?? null;

    $statusTagihan = $status_tagihan
        ?? $data['status_tagihan']
        ?? session('pembayaran_terakhir.status_tagihan')
        ?? null;
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-12 px-4 flex items-center justify-center">
    <div class="w-full max-w-xs bg-white rounded-3xl border-t-4 border-[#D84F7D] shadow-md px-6 py-10 text-center">

        <div class="w-16 h-16 mx-auto rounded-full bg-[#5E7454] text-white flex items-center justify-center shadow-sm">
            <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-base font-extrabold text-[#D84F7D] mt-5">
            Pembayaran Berhasil
        </h1>

        <p class="text-sm font-bold text-slate-700 mt-3 pb-4 border-b border-slate-200 tabular-nums">
            Rp {{ number_format($nominal, 0, ',', '.') }}
        </p>

        @if ($noInvoice || $orderId || $statusTagihan)
            <div class="mt-4 space-y-1 text-[11px] text-slate-500">
                @if ($noInvoice)
                    <p>Invoice: <span class="font-mono font-bold text-slate-700">{{ $noInvoice }}</span></p>
                @endif
                @if ($orderId && $orderId !== $noInvoice)
                    <p>Order ID: <span class="font-mono font-bold text-slate-700">{{ $orderId }}</span></p>
                @endif
                @if ($statusTagihan)
                    <p>Status: <span class="font-bold text-emerald-700">{{ $statusTagihan }}</span></p>
                @endif
            </div>
        @endif

        <a href="{{ route('orangtua.pembayaran.riwayat') }}"
           class="mt-6 inline-flex items-center justify-center w-full bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-[11px] font-extrabold tracking-wider uppercase py-3 rounded-lg shadow-sm transition">
            KEMBALI
        </a>

    </div>
</div>
@endsection