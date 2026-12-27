@extends('layouts.orangtua')

@section('title', 'Pembayaran - Diandra Daycare')

@section('content')
@php
    $data = is_array($pembayaran ?? null) ? $pembayaran : (array) ($pembayaran ?? []);

    $bankKode = strtolower((string) ($data['bank_kode'] ?? $data['bank'] ?? request('bank', 'bri')));
    $bankNama = $data['bank_nama']
        ?? $data['payment_type']
        ?? match ($bankKode) {
            'bca'     => 'Bank BCA',
            'bni'     => 'Bank BNI',
            'mandiri' => 'Bank Mandiri',
            'permata' => 'Bank Permata',
            'qris'    => 'QRIS',
            default   => 'Bank BRI',
        };

    $noRekening = $data['no_rekening']
        ?? $data['va_number']
        ?? $data['bill_key']
        ?? '-';

    $totalBayar = (int) ($data['total_bayar']
        ?? $data['jumlah_bayar']
        ?? $data['jumlah_tagihan']
        ?? $data['gross_amount']
        ?? 0);

    $noTagihan = $data['no_tagihan']
        ?? $data['no_invoice']
        ?? request('invoice', '-');

    $orderId = $data['order_id']
        ?? $data['midtrans_order_id']
        ?? ($noTagihan !== '-' ? $noTagihan : '');

    $statusBayar = strtolower((string) ($data['status_pembayaran'] ?? $data['status_tagihan'] ?? 'pending'));

    $jatuhTempoFormatted = '-';
    $jamJatuhTempo = '-';
    if (!empty($data['jatuh_tempo']) || !empty($data['expiry_time'])) {
        try {
            $dt = \Illuminate\Support\Carbon::parse($data['jatuh_tempo'] ?? $data['expiry_time'])
                ->timezone('Asia/Jakarta');
            $jatuhTempoFormatted = 'Jatuh tempo ' . $dt->translatedFormat('j F Y');
            $jamJatuhTempo = $dt->format('H.i') . ' WIB';
        } catch (\Throwable $e) {
            $jatuhTempoFormatted = (string) ($data['jatuh_tempo'] ?? $data['expiry_time']);
            $jamJatuhTempo = (string) ($data['jam_jatuh_tempo'] ?? '');
        }
    } else {
        $jatuhTempoFormatted = $data['jatuh_tempo_teks'] ?? 'Menunggu jadwal jatuh tempo';
        $jamJatuhTempo = $data['jam_jatuh_tempo'] ?? '-';
    }

    $sisaWaktu = $data['sisa_waktu'] ?? 'Menunggu konfirmasi Midtrans';

    $petunjuk = [
        'Petunjuk Pembayaran mBanking' => [
            "Buka aplikasi mobile banking {$bankNama} lalu pilih menu Transfer / Virtual Account.",
            'Masukkan nomor Virtual Account/kode pembayaran yang tertera di atas.',
            'Pastikan nominal sesuai total tagihan, lalu selesaikan konfirmasi pembayaran.',
        ],
        'Petunjuk Transfer ATM' => [
            'Masukkan kartu ATM dan PIN Anda.',
            'Pilih Transaksi Lainnya > Transfer > ke Rekening Bank/Virtual Account.',
            'Masukkan nomor tujuan dan nominal, lalu simpan bukti transaksi.',
        ],
        'Petunjuk Transfer Mini ATM / EDC' => [
            'Kunjungi agen atau cabang terdekat dengan membawa nomor tujuan pembayaran.',
            'Informasikan nominal tagihan dan pastikan nama penerima sesuai Diandra Daycare.',
        ],
        'Petunjuk Transfer Setor Tunai' => [
            'Datang ke cabang bank terdekat bila kanal mendukung setor tunai.',
            'Cantumkan nomor tujuan serta referensi invoice ' . ($noTagihan !== '-' ? $noTagihan : 'tagihan Anda') . '.',
        ],
    ];

    $actionCekStatus = \Illuminate\Support\Facades\Route::has('orangtua.pembayaran.cek-status')
        ? route('orangtua.pembayaran.cek-status')
        : route('orangtua.pembayaran.riwayat');
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-8 px-4 flex items-start justify-center">
    <div class="w-full max-w-md bg-white rounded-3xl border-t-4 border-[#D84F7D] shadow-md p-5 sm:p-6 space-y-4">

        {{-- TOPBAR --}}
        <div class="relative flex items-center justify-center pb-2">
            <a href="{{ route('orangtua.pembayaran.pilih-bank', ['bank' => $bankKode, 'invoice' => $noTagihan !== '-' ? $noTagihan : null]) }}"
               class="absolute left-0 text-[#D84F7D] hover:opacity-80">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <div class="text-center">
                <h1 class="text-sm font-extrabold text-slate-800">Pembayaran</h1>
                @if ($noTagihan !== '-')
                    <p class="font-mono text-[10px] text-slate-500">{{ $noTagihan }}</p>
                @endif
            </div>
        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="bg-[#FAF5EB] rounded-2xl px-4 py-3.5 flex items-center justify-between gap-3">
            <span class="text-xs font-semibold text-slate-700">Total Pembayaran</span>
            <span class="text-xs font-extrabold text-[#D99B26] whitespace-nowrap tabular-nums">
                Rp {{ number_format($totalBayar, 0, ',', '.') }}
            </span>
        </div>

        {{-- BAYAR DALAM --}}
        <div class="bg-[#FAF5EB] rounded-2xl px-4 py-3.5 flex items-start justify-between gap-3">
            <span class="text-xs font-semibold text-slate-700">Bayar dalam</span>
            <div class="text-right">
                <p class="text-[11px] font-bold text-[#D99B26]">{{ $sisaWaktu }}</p>
                <p class="text-[10px] font-semibold text-slate-600 mt-0.5">{{ $jatuhTempoFormatted }}</p>
                <p class="text-[10px] font-bold text-slate-700">{{ $jamJatuhTempo }}</p>
            </div>
        </div>

        {{-- DETAIL REKENING / VA --}}
        <div class="bg-[#FAF5EB] rounded-2xl p-4 space-y-2.5">
            <div class="flex items-center justify-between pb-2 border-b border-[#EAD9B7]">
                <h2 class="text-xs font-extrabold text-slate-800">{{ $bankNama }}</h2>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ in_array($statusBayar, ['lunas', 'settlement', 'capture']) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                    {{ strtoupper($statusBayar) }}
                </span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-[10px] text-slate-500">No. Rekening / VA</span>
                @if ($noRekening !== '-')
                    <button type="button"
                            onclick="salinRekening(@js($noRekening))"
                            id="btn-salin"
                            class="text-[11px] font-bold text-[#16A34A] hover:underline">
                        Salin
                    </button>
                @endif
            </div>

            <div id="no-rekening" class="text-sm font-extrabold tracking-wide text-[#D99B26] pb-2 border-b border-slate-200 break-all">
                {{ $noRekening }}
            </div>

            <p class="text-[10px] font-semibold text-[#16A34A]">
                Verifikasi status otomatis melalui notifikasi/API Midtrans setelah pembayaran terkonfirmasi.
            </p>

            <p class="text-[10px] text-slate-600 leading-relaxed">
                Pastikan nominal sesuai tagihan Diandra Daycare. Status tagihan di dashboard admin akan berubah menjadi Lunas setelah transaksi terverifikasi.
            </p>

            <p class="text-[10px] font-bold text-slate-800 pt-1">
                Kanal aktif: {{ $bankNama }}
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

        {{-- CEK STATUS / KEMBALI --}}
        <form action="{{ $actionCekStatus }}" method="{{ \Illuminate\Support\Facades\Route::has('orangtua.pembayaran.cek-status') ? 'POST' : 'GET' }}">
            @if (\Illuminate\Support\Facades\Route::has('orangtua.pembayaran.cek-status'))
                @csrf
            @endif
            <input type="hidden" name="no_tagihan" value="{{ $noTagihan }}">
            <input type="hidden" name="order_id" value="{{ $orderId }}">
            <input type="hidden" name="nominal" value="{{ $totalBayar }}">
            <button type="submit"
                    class="w-full bg-[#D84F7D] hover:bg-[#C43E6D] text-white text-xs font-extrabold py-3.5 rounded-xl shadow-sm transition">
                {{ in_array($statusBayar, ['lunas', 'settlement', 'capture']) ? 'Lihat Riwayat Pembayaran' : 'Cek Status Pembayaran' }}
            </button>
        </form>

    </div>
</div>

<script>
    function salinRekening(text) {
        if (!text || text === '-') return;

        const btn = document.getElementById('btn-salin');
        const original = btn.textContent;

        const onDone = () => {
            btn.textContent = 'Tersalin';
            setTimeout(() => btn.textContent = original, 1500);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onDone).catch(() => fallbackCopy(text, onDone));
        } else {
            fallbackCopy(text, onDone);
        }
    }

    function fallbackCopy(text, onDone) {
        const area = document.createElement('textarea');
        area.value = text;
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        try {
            document.execCommand('copy');
            onDone();
        } finally {
            document.body.removeChild(area);
        }
    }

    function togglePetunjuk(btn) {
        const body = btn.nextElementSibling;
        const icon = btn.querySelector('.petunjuk-icon');
        body.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>
@endsection