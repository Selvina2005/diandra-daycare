@extends('layouts.orangtua')

@section('title', 'Rincian Pembayaran - Diandra Daycare')

@section('content')
@php
    $rincian = $rincian ?? [
        'paket_nama'         => 'Regular Full Day',
        'kategori_anak'      => 'Baby',
        'biaya_pendaftaran'  => 500000,
        'biaya_layanan'      => 1500000,
        'total_pembayaran'   => 2000000,
        'catatan'            => 'Alya - Regular Full Day',
    ];

    $metodePembayaran = $metodePembayaran ?? [
        [
            'id'        => 'transfer_bank',
            'nama'      => 'Transfer Bank',
            'deskripsi' => 'Virtual Account otomatis via Midtrans Snap',
            'detail'    => 'Mendukung BCA, Mandiri, BNI, dan BRI Virtual Account langsung di popup Midtrans.',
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
            'detail'    => 'Mendukung GoPay, OVO, DANA, ShopeePay, dan aplikasi mobile banking berlogo QRIS.',
        ],
    ];
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border-2 border-[#F0C88B] shadow-sm p-6 sm:p-8">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-6">
            <div>
                <span class="inline-block text-[9px] font-extrabold tracking-wide uppercase bg-[#FCEAF0] text-[#D84F7D] px-3 py-1 rounded-full">
                    RINCIAN PEMBAYARAN
                </span>

                <h1 class="text-xl font-extrabold text-slate-800 mt-2.5">
                    Rincian Pembayaran
                </h1>

                <p class="text-[11px] text-slate-400 mt-1">
                    Pilih metode pembayaran lalu lanjutkan ke Midtrans Snap
                </p>
            </div>

            <a href="{{ route('orangtua.pembayaran.index') }}"
               class="inline-flex items-center justify-center self-start bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-bold px-4 py-2 rounded-lg shadow-xs transition">
                Kembali
            </a>
        </div>

        {{-- KARTU RINCIAN PAKET LAYANAN --}}
        <div class="bg-white rounded-2xl border border-[#EFE6D8] border-t-2 border-t-[#8BC3D3] p-5 mb-6 shadow-xs">
            <h2 class="text-xs font-extrabold text-slate-800 mb-3">
                Rincian Paket Layanan
            </h2>

            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold text-slate-700">
                        {{ $rincian['paket_nama'] }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        Kategori Anak :
                    </p>
                    <p class="text-xs font-bold text-slate-700 mt-0.5">
                        {{ $rincian['kategori_anak'] }}
                    </p>
                </div>

                <div class="text-right">
                    <p class="text-xs font-extrabold text-slate-800 whitespace-nowrap">
                        Rp {{ number_format($rincian['biaya_layanan'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- FORM METODE & RINGKASAN --}}
        <form action="{{ route('orangtua.pembayaran.snap-token') }}" method="POST" id="form-rincian-pembayaran">
            @csrf

            <h2 class="text-xs font-extrabold text-slate-800 mb-3">
                Metode Pembayaran
            </h2>

            <div class="space-y-3 mb-6" id="metode-list">
                @foreach ($metodePembayaran as $index => $metode)
                    <div class="metode-card rounded-xl border transition overflow-hidden {{ $index === 0 ? 'bg-[#FCEAF0] border-[#E07A9F]' : 'bg-[#FFFDF9] border-[#EFE6D8]' }}"
                         data-id="{{ $metode['id'] }}">
                        <button type="button"
                                onclick="pilihMetode('{{ $metode['id'] }}')"
                                class="w-full text-left px-4 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-slate-800">
                                    {{ $metode['nama'] }}
                                </p>
                                <p class="text-[10px] text-slate-500 mt-0.5">
                                    {{ $metode['deskripsi'] }}
                                </p>
                            </div>

                            <svg class="metode-chevron w-4 h-4 text-[#D84F7D] shrink-0 transition-transform {{ $index === 0 ? 'rotate-180' : '' }}"
                                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="metode-detail px-4 pb-3.5 pt-0 text-[10px] text-slate-600 {{ $index === 0 ? '' : 'hidden' }}">
                            <div class="border-t border-[#E8C5D2] pt-2.5">
                                {{ $metode['detail'] }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <input type="hidden" name="metode_pembayaran" id="metode_pembayaran_input" value="{{ $metodePembayaran[0]['id'] }}">
            <input type="hidden" name="nominal" id="nominal_input" value="{{ (int) $rincian['total_pembayaran'] }}">

            {{-- KOTAK RINGKASAN PEMBAYARAN --}}
            <div class="bg-[#F6F1EA] rounded-2xl p-5 mb-6">
                <h3 class="text-xs font-extrabold text-slate-800 mb-3">
                    Rincian Pembayaran
                </h3>

                <div class="space-y-2 text-[11px]">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Biaya Pendaftaran</span>
                        <span class="font-bold text-slate-800 whitespace-nowrap">
                            Rp {{ number_format($rincian['biaya_pendaftaran'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3">
                        <span class="text-slate-500">Biaya Layanan</span>
                        <span class="font-bold text-slate-800 whitespace-nowrap">
                            Rp {{ number_format($rincian['biaya_layanan'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-3 pt-1">
                        <span class="text-slate-600 font-semibold">Total Pembayaran</span>
                        <span class="font-extrabold text-slate-800 whitespace-nowrap">
                            Rp {{ number_format($rincian['total_pembayaran'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div class="mt-4">
                    <label for="catatan" class="block text-[10px] text-slate-500 mb-1.5">
                        Catatan :
                    </label>
                    <input type="text"
                           id="catatan"
                           name="catatan"
                           value="{{ $rincian['catatan'] }}"
                           class="w-full sm:w-2/3 bg-white border border-[#E5DDD0] rounded-lg px-3.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#D84F7D]/30 focus:border-[#D84F7D]">
                </div>
            </div>

            <p id="snap-error-msg" class="hidden text-xs font-semibold text-red-600 mb-4"></p>

            {{-- TOMBOL AKSI --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('orangtua.pembayaran.index') }}"
                   class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-5 py-2.5 rounded-lg transition">
                    Batal
                </a>

                <button type="submit"
                        id="btn-lanjutkan-bayar"
                        class="bg-[#D84F7D] hover:bg-[#C43E6D] disabled:opacity-60 text-white text-xs font-bold px-6 py-2.5 rounded-lg shadow-sm transition inline-flex items-center gap-1.5">
                    <span>Lanjutkan Pembayaran</span>
                    <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>

    </div>
</div>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<script>
    function pilihMetode(id) {
        document.getElementById('metode_pembayaran_input').value = id;

        document.querySelectorAll('.metode-card').forEach(card => {
            const isSelected = card.dataset.id === id;
            const detail = card.querySelector('.metode-detail');
            const chevron = card.querySelector('.metode-chevron');

            if (isSelected) {
                card.classList.remove('bg-[#FFFDF9]', 'border-[#EFE6D8]');
                card.classList.add('bg-[#FCEAF0]', 'border-[#E07A9F]');
                detail.classList.remove('hidden');
                chevron.classList.add('rotate-180');
            } else {
                card.classList.remove('bg-[#FCEAF0]', 'border-[#E07A9F]');
                card.classList.add('bg-[#FFFDF9]', 'border-[#EFE6D8]');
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
                    metode_pembayaran: document.getElementById('metode_pembayaran_input').value,
                    nominal: Number(document.getElementById('nominal_input').value) || 2000000,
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
                    onSuccess: function (result) {
                        const url = new URL("{{ route('orangtua.pembayaran.berhasil') }}");
                        const orderId = result?.order_id || data.order_id;
                        if (orderId) {
                            url.searchParams.set('order_id', orderId);
                        }
                        window.location.href = url.toString();
                    },
                    onPending: function (result) {
                        const orderId = result?.order_id || data.order_id;
                        const msg = orderId
                            ? `Pembayaran menunggu penyelesaian (Order: ${orderId}). Cek di Riwayat Pembayaran.`
                            : 'Pembayaran menunggu penyelesaian. Cek di Riwayat Pembayaran.';
                        alert(msg);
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