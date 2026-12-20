@extends('layouts.orangtua')

@section('title', 'Pembayaran - Diandra Daycare')

@section('content')
@php
    $pembayaran = $pembayaran ?? [
        'bank_nama'       => 'Bank BRI',
        'no_rekening'     => '128 1238 2342 1234',
        'total_bayar'     => 3000000,
        'sisa_waktu'      => '23 jam 59 menit 29 detik',
        'jatuh_tempo'     => 'Jatuh tempo 5 Desember 2026',
        'jam_jatuh_tempo' => '23.48',
        'no_tagihan'      => 'INV-2026-001',
    ];

    $petunjuk = [
        'Petunjuk Pembayaran mBanking' => [
            'Buka aplikasi mobile banking bank Anda lalu pilih menu Transfer / Virtual Account.',
            'Masukkan nomor rekening/VA yang tertera di atas.',
            'Pastikan nominal sesuai total tagihan, lalu konfirmasi PIN.',
        ],
        'Petunjuk Transfer ATM' => [
            'Masukkan kartu ATM dan PIN Anda.',
            'Pilih Transaksi Lainnya > Transfer > ke Rekening Bank/VA.',
            'Masukkan nomor rekening tujuan dan nominal, lalu simpan struk.',
        ],
        'Petunjuk Transfer Mini ATM / EDC' => [
            'Kunjungi agen bank terdekat dengan membawa nomor rekening tujuan.',
            'Informasikan nominal pembayaran kepada petugas dan cek ulang nama penerima.',
        ],
        'Petunjuk Transfer Setor Tunai' => [
            'Datang ke cabang bank terdekat dan isi slip setor tunai.',
            'Cantumkan nomor rekening tujuan serta nama penerima yang sesuai.',
        ],
    ];
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-8 px-4 flex items-start justify-center">
    <div class="w-full max-w-md bg-white rounded-3xl border-t-4 border-[#D84F7D] shadow-md p-5 sm:p-6 space-y-4">

        {{-- TOPBAR --}}
        <div class="relative flex items-center justify-center pb-2">
            <a href="{{ route('orangtua.pembayaran.pilih-bank', ['bank' => request('bank', 'bri')]) }}"
               class="absolute left-0 text-[#D84F7D] hover:opacity-80">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-sm font-extrabold text-slate-800">Pembayaran</h1>
        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="bg-[#FAF5EB] rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3">
            <span class="text-xs font-semibold text-slate-700">Total Pembayaran</span>
            <span class="text-xs font-extrabold text-[#D99B26] whitespace-nowrap">
                Rp {{ number_format($pembayaran['total_bayar'], 0, ',', '.') }}
            </span>
        </div>

        {{-- BAYAR DALAM --}}
        <div class="bg-[#FAF5EB] rounded-2xl px-4 py-3.5 flex items-start justify-between gap-3">
            <span class="text-xs font-semibold text-slate-700">Bayar dalam</span>
            <div class="text-right">
                <p class="text-[11px] font-bold text-[#D99B26]">{{ $pembayaran['sisa_waktu'] }}</p>
                <p class="text-[10px] font-semibold text-slate-600 mt-0.5">{{ $pembayaran['jatuh_tempo'] }}</p>
                <p class="text-[10px] font-bold text-slate-700">{{ $pembayaran['jam_jatuh_tempo'] }}</p>
            </div>
        </div>

        {{-- DETAIL REKENING --}}
        <div class="bg-[#FAF5EB] rounded-2xl p-4 space-y-2.5">
            <h2 class="text-xs font-extrabold text-slate-800 pb-2 border-b border-[#EAD9B7]">
                {{ $pembayaran['bank_nama'] }}
            </h2>

            <div class="flex items-center justify-between">
                <span class="text-[10px] text-slate-500">No. Rekening</span>
                <button type="button"
                        onclick="salinRekening('{{ $pembayaran['no_rekening'] }}')"
                        id="btn-salin"
                        class="text-[11px] font-bold text-[#16A34A] hover:underline">
                    Salin
                </button>
            </div>

            <div id="no-rekening" class="text-sm font-extrabold tracking-wide text-[#D99B26] pb-2 border-b border-slate-200">
                {{ $pembayaran['no_rekening'] }}
            </div>

            <p class="text-[10px] font-semibold text-[#16A34A]">
                pemeriksaan verifikasi kurang dari 10 menit setelah pembayaran terinput
            </p>

            <p class="text-[10px] text-slate-600 leading-relaxed">
                Biaya admin ke Virtual Account bebas administrasi & tanpa potongan kembali dengan Diandra Daycare agar sama tetap sama
            </p>

            <p class="text-[10px] font-bold text-slate-800 pt-1">
                Hanya menerima dari {{ $pembayaran['bank_nama'] }}
            </p>
        </div>

        {{-- ACCORDION PETUNJUK --}}
        <div class="rounded-2xl border-t-4 border-[#D84F7D] bg-[#FAF5EB] px-4 py-2 divide-y divide-[#EADCC6]">
            @foreach ($petunjuk as $judul => $langkah)
                <div class="py-2.5">
                    <button type="button"
                            onclick="togglePetunjuk(this)"
                            class="w-full flex items-center justify-between text-left text-[11px] font-bold text-slate-800">
                        <span>{{ $judul }}</span>
                        <svg class="petunjuk-icon w-4 h-4 text-[#D84F7D] transition-transform shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <ol class="petunjuk-body hidden mt-2 pl-4 list-decimal space-y-1 text-[10px] text-slate-600">
                        @foreach ($langkah as $step)
                            <li>{{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
            @endforeach
        </div>

        {{-- TOMBOL OKE --}}
        <form action="{{ route('orangtua.pembayaran.berhasil') }}" method="POST">
            @csrf
            <input type="hidden" name="no_tagihan" value="{{ $pembayaran['no_tagihan'] }}">
            <input type="hidden" name="nominal" value="{{ $pembayaran['total_bayar'] }}">
            <button type="submit"
                    class="w-full bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-xs font-extrabold py-3.5 rounded-xl shadow-sm transition">
                OKE
            </button>
        </form>

    </div>
</div>

<script>
    function salinRekening(text) {
        navigator.clipboard?.writeText(text);
        const btn = document.getElementById('btn-salin');
        const original = btn.textContent;
        btn.textContent = 'Tersalin';
        setTimeout(() => btn.textContent = original, 1500);
    }

    function togglePetunjuk(btn) {
        const body = btn.nextElementSibling;
        const icon = btn.querySelector('.petunjuk-icon');
        body.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection