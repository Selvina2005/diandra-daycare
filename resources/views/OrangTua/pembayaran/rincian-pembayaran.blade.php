@extends('layouts.orangtua')

@section('title', 'Rincian Pembayaran - Diandra Daycare')

@section('content')
@php
    $rincian = $rincian ?? [
        'id_tagihan'        => null,
        'no_tagihan'        => '-',
        'paket_nama'        => '-',
        'kategori_anak'     => '-',
        'biaya_pendaftaran' => 0,
        'biaya_layanan'     => 0,
        'total_pembayaran'  => 0,
        'catatan'           => '-',
    ];

    $metodePembayaran = $metodePembayaran ?? [
        [
            'id'        => 'transfer_bank',
            'nama'      => 'Transfer Bank',
            'deskripsi' => 'Virtual Account otomatis via Midtrans Snap',
            'detail'    => 'BCA, Mandiri, BNI, dan BRI Virtual Account langsung di popup Midtrans.',
        ],
        [
            'id'        => 'kartu_kredit_debit',
            'nama'      => 'Kartu Kredit/Debit',
            'deskripsi' => 'Pembayaran kartu Visa / Mastercard',
            'detail'    => 'Diproses aman melalui Midtrans Snap dengan 3DS.',
        ],
        [
            'id'        => 'qris',
            'nama'      => 'QRIS / Pembayaran Instan',
            'deskripsi' => 'Scan kode QR dari aplikasi bank atau e-wallet',
            'detail'    => 'GoPay, OVO, DANA, ShopeePay, dan mobile banking berlogo QRIS.',
        ],
    ];

    $isProduction = (bool) (config('midtrans.is_production') ?? config('services.midtrans.is_production', false));
    $snapJsUrl    = $isProduction
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey    = config('midtrans.client_key') ?: config('services.midtrans.client_key');
@endphp

<div class="min-h-screen bg-[#F7F4EE] py-10 px-4 sm:px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl border border-[#E6DFD3] shadow-[0_16px_36px_-24px_rgba(24,48,79,0.28)] overflow-hidden">
        <div class="grid grid-cols-4 h-1">
            <div class="bg-[#24476E]"></div>
            <div class="bg-[#D84F7D]"></div>
            <div class="bg-[#E69F24]"></div>
            <div class="bg-[#2F9E6E]"></div>
        </div>

        <div class="p-6 sm:p-8 space-y-6">
            {{-- HEADER --}}
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="font-mono text-[11px] font-bold text-[#24476E] bg-[#EAF1F8] px-2.5 py-0.5 rounded-md">
                        {{ $rincian['no_tagihan'] ?? '-' }}
                    </span>
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-2">
                        Rincian Pembayaran
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pilih kanal pembayaran untuk membuka popup Midtrans Snap.
                    </p>
                </div>

                <a href="{{ route('orangtua.pembayaran.index', ['invoice' => ($rincian['no_tagihan'] ?? '-') !== '-' ? $rincian['no_tagihan'] : null]) }}"
                   class="text-xs font-bold text-slate-600 hover:text-slate-900 bg-[#F7F4EE] px-3.5 py-2 rounded-xl transition shrink-0">
                    ← Kembali
                </a>
            </div>

            {{-- RINGKASAN PAKET --}}
            <div class="bg-[#FAF8F4] rounded-2xl px-5 py-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold text-slate-900">{{ $rincian['paket_nama'] }}</p>
                    <p class="text-xs text-slate-500 mt-0.5">Kelompok {{ $rincian['kategori_anak'] }}</p>
                </div>
                <p class="text-base font-extrabold text-[#24476E] tabular-nums whitespace-nowrap">
                    Rp {{ number_format($rincian['biaya_layanan'] ?? 0, 0, ',', '.') }}
                </p>
            </div>

            {{-- FORM --}}
            <form action="{{ route('orangtua.pembayaran.snap-token') }}" method="POST" id="form-rincian-pembayaran" class="space-y-6">
                @csrf

                <div class="space-y-2.5" id="metode-list">
                    @foreach ($metodePembayaran as $index => $metode)
                        <div class="metode-card rounded-2xl border transition overflow-hidden {{ $index === 0 ? 'border-[#24476E] bg-[#F4F8FC]' : 'border-[#E6DFD3] bg-white' }}"
                             data-id="{{ $metode['id'] }}">
                            <button type="button"
                                    onclick="pilihMetode('{{ $metode['id'] }}')"
                                    class="w-full text-left px-4 py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="metode-dot w-2.5 h-2.5 rounded-full shrink-0 {{ $index === 0 ? 'bg-[#D84F7D]' : 'bg-slate-300' }}"></span>
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">{{ $metode['nama'] }}</p>
                                        <p class="text-[11px] text-slate-500">{{ $metode['deskripsi'] }}</p>
                                    </div>
                                </div>
                                <svg class="metode-chevron w-4 h-4 text-slate-500 shrink-0 transition-transform {{ $index === 0 ? 'rotate-180' : '' }}"
                                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div class="metode-detail px-10 pb-3.5 text-[11px] text-slate-600 {{ $index === 0 ? '' : 'hidden' }}">
                                {{ $metode['detail'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <input type="hidden" name="metode_pembayaran" id="metode_pembayaran_input" value="{{ $metodePembayaran[0]['id'] }}">
                <input type="hidden" name="nominal" id="nominal_input" value="{{ (int) ($rincian['total_pembayaran'] ?? 0) }}">
                <input type="hidden" name="id_tagihan" id="id_tagihan_input" value="{{ $rincian['id_tagihan'] ?? '' }}">
                <input type="hidden" name="no_invoice" id="no_invoice_input" value="{{ $rincian['no_tagihan'] ?? '' }}">

                {{-- TOTAL & CATATAN --}}
                <div class="border-t border-dashed border-slate-200 pt-5 space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Pendaftaran</span>
                        <b class="text-slate-800 tabular-nums">Rp {{ number_format($rincian['biaya_pendaftaran'] ?? 0, 0, ',', '.') }}</b>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Biaya Layanan</span>
                        <b class="text-slate-800 tabular-nums">Rp {{ number_format($rincian['biaya_layanan'] ?? 0, 0, ',', '.') }}</b>
                    </div>
                    <div class="flex justify-between items-baseline pt-2 border-t border-slate-100">
                        <span class="font-bold text-slate-900">Total Pembayaran</span>
                        <b class="text-xl font-extrabold text-[#24476E] tabular-nums">
                            Rp {{ number_format($rincian['total_pembayaran'] ?? 0, 0, ',', '.') }}
                        </b>
                    </div>

                    <div class="pt-2">
                        <label for="catatan" class="block text-[11px] text-slate-500 mb-1">Catatan</label>
                        <input type="text"
                               id="catatan"
                               name="catatan"
                               value="{{ $rincian['catatan'] ?? '' }}"
                               class="w-full bg-[#FAF8F4] border border-[#E6DFD3] rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:border-[#24476E]">
                    </div>
                </div>

                <p id="snap-error-msg" class="hidden text-xs font-semibold text-red-600"></p>

                <div class="flex items-center justify-end gap-3 pt-1">
                    <a href="{{ route('orangtua.pembayaran.index', ['invoice' => ($rincian['no_tagihan'] ?? '-') !== '-' ? $rincian['no_tagihan'] : null]) }}"
                       class="text-xs font-bold text-slate-600 hover:text-slate-900 px-4 py-2.5 rounded-xl transition">
                        Batal
                    </a>

                    <button type="submit"
                            id="btn-lanjutkan-bayar"
                            class="bg-[#D84F7D] hover:bg-[#C13C69] disabled:opacity-60 text-white text-xs font-extrabold px-6 py-3.5 rounded-2xl shadow-[0_10px_20px_-10px_rgba(216,79,125,0.8)] transition inline-flex items-center gap-2">
                        <span>Lanjutkan Pembayaran</span>
                        <span aria-hidden="true">→</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>

<script>
    function pilihMetode(id) {
        document.getElementById('metode_pembayaran_input').value = id;

        document.querySelectorAll('.metode-card').forEach(card => {
            const isSelected = card.dataset.id === id;
            const detail = card.querySelector('.metode-detail');
            const chevron = card.querySelector('.metode-chevron');
            const dot = card.querySelector('.metode-dot');

            if (isSelected) {
                card.classList.remove('border-[#E6DFD3]', 'bg-white');
                card.classList.add('border-[#24476E]', 'bg-[#F4F8FC]');
                dot.classList.remove('bg-slate-300');
                dot.classList.add('bg-[#D84F7D]');
                detail.classList.remove('hidden');
                chevron.classList.add('rotate-180');
            } else {
                card.classList.remove('border-[#24476E]', 'bg-[#F4F8FC]');
                card.classList.add('border-[#E6DFD3]', 'bg-white');
                dot.classList.remove('bg-[#D84F7D]');
                dot.classList.add('bg-slate-300');
                detail.classList.add('hidden');
                chevron.classList.remove('rotate-180');
            }
        });
    }

    (function () {
        const form = document.getElementById('form-rincian-pembayaran');
        const btn = document.getElementById('btn-lanjutkan-bayar');
        const btnLabel = btn.querySelector('span');
        const errorEl = document.getElementById('snap-error-msg');
        const originalText = btnLabel.textContent;

        function setLoading(loading) {
            btn.disabled = loading;
            btnLabel.textContent = loading ? 'Memproses...' : originalText;
        }

        function showError(msg) {
            errorEl.textContent = msg;
            errorEl.classList.remove('hidden');
        }

        function hideError() {
            errorEl.textContent = '';
            errorEl.classList.add('hidden');
        }

        async function syncTransactionStatus(orderId, noInvoice, idTagihan) {
            if (!orderId) return;

            try {
                await fetch("{{ route('orangtua.pembayaran.sync-status') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({
                        order_id: orderId,
                        no_invoice: noInvoice,
                        id_tagihan: idTagihan,
                    }),
                });
            } catch (err) {
                // Tetap lanjutkan navigasi agar user tidak terhenti
            }
        }

        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            hideError();

            if (typeof window.snap === 'undefined') {
                showError('Script Midtrans Snap belum termuat. Periksa koneksi atau MIDTRANS_CLIENT_KEY.');
                return;
            }

            setLoading(true);

            try {
                const payload = {
                    id_tagihan: document.getElementById('id_tagihan_input').value || null,
                    no_invoice: document.getElementById('no_invoice_input').value || '',
                    metode_pembayaran: document.getElementById('metode_pembayaran_input').value,
                    nominal: Number(document.getElementById('nominal_input').value) || 0,
                    catatan: document.getElementById('catatan').value,
                };

                const response = await fetch("{{ route('orangtua.pembayaran.snap-token') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await response.json();

                if (!response.ok || !data.snap_token) {
                    showError(data.message || 'Gagal membuat transaksi Midtrans.');
                    setLoading(false);
                    return;
                }

                window.snap.pay(data.snap_token, {
                    onSuccess: async function (result) {
                        const orderId = result?.order_id || data.order_id;
                        const noInvoice = data.no_invoice || document.getElementById('no_invoice_input').value;
                        const idTagihan = document.getElementById('id_tagihan_input').value || null;

                        await syncTransactionStatus(orderId, noInvoice, idTagihan);

                        const url = new URL("{{ route('orangtua.pembayaran.berhasil') }}");
                        if (orderId) url.searchParams.set('order_id', orderId);
                        if (noInvoice && noInvoice !== '-') url.searchParams.set('invoice', noInvoice);
                        window.location.href = url.toString();
                    },
                    onPending: async function (result) {
                        const orderId = result?.order_id || data.order_id;
                        const noInvoice = data.no_invoice || document.getElementById('no_invoice_input').value;
                        const idTagihan = document.getElementById('id_tagihan_input').value || null;

                        await syncTransactionStatus(orderId, noInvoice, idTagihan);

                        alert(orderId ? `Pembayaran menunggu penyelesaian (Order: ${orderId}).` : 'Pembayaran menunggu penyelesaian.');
                        window.location.href = "{{ route('orangtua.pembayaran.riwayat') }}";
                    },
                    onError: function () {
                        showError('Pembayaran gagal diproses oleh Midtrans. Silakan coba lagi.');
                        setLoading(false);
                    },
                    onClose: function () {
                        setLoading(false);
                    },
                });
            } catch (err) {
                showError('Terjadi kesalahan jaringan saat menghubungi server.');
                setLoading(false);
            }
        });
    })();
</script>
@endsection
