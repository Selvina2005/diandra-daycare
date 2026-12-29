@extends('layouts.orangtua')
@section('title', 'Rincian Pembayaran - Diandra Daycare')
@section('content')
@php
    $rincianData = is_array($rincian ?? null) ? $rincian : (array) ($rincian ?? []);
    $idTagihan        = $rincianData['id_tagihan'] ?? $rincianData['id'] ?? null;
    $noTagihan        = (string) ($rincianData['no_tagihan'] ?? $rincianData['no_invoice'] ?? '-');
    $paketNama        = (string) ($rincianData['paket_nama'] ?? $rincianData['jenis_tagihan'] ?? '-');
    $kategoriAnak     = (string) ($rincianData['kategori_anak'] ?? $rincianData['kelompok_kelas'] ?? '-');
    $biayaPendaftaran = (int) ($rincianData['biaya_pendaftaran'] ?? 0);
    $biayaLayanan     = (int) ($rincianData['biaya_layanan'] ?? $rincianData['jumlah_tagihan'] ?? 0);
    $totalPembayaran  = (int) ($rincianData['total_pembayaran'] ?? ($biayaPendaftaran + $biayaLayanan));
    $catatan          = (string) ($rincianData['catatan'] ?? '');

    $metodeList = collect($metodePembayaran ?? [
        ['id' => 'transfer_bank', 'nama' => 'Transfer Bank', 'deskripsi' => 'Pembayaran melalui Virtual Account bank', 'detail' => 'BCA, Mandiri, BNI, BRI, Permata, dan CIMB VA via Midtrans Snap.'],
        ['id' => 'qris', 'nama' => 'QRIS / Pembayaran Instan', 'deskripsi' => 'Pilih metode QRIS di popup Midtrans Snap lalu scan kode QR', 'detail' => 'Mendukung QRIS / e-wallet yang aktif di Midtrans Snap.'],
    ])->reject(fn ($item) => (string) (data_get($item, 'id') ?? '') === 'kartu_kredit_debit')
      ->map(fn ($item) => [
          'id'        => (string) (data_get($item, 'id') ?? 'transfer_bank'),
          'nama'      => (string) (data_get($item, 'nama') ?? 'Pembayaran'),
          'deskripsi' => (string) (data_get($item, 'deskripsi') ?? ''),
          'detail'    => (string) (data_get($item, 'detail') ?? ''),
      ])->values();

    $banksList = collect($banks ?? [
        ['code' => 'bca',     'name' => 'Bank BCA'],
        ['code' => 'bni',     'name' => 'Bank BNI'],
        ['code' => 'bri',     'name' => 'Bank BRI'],
        ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
        ['code' => 'permata', 'name' => 'Bank Permata'],
        ['code' => 'cimb',    'name' => 'CIMB Niaga'],
    ])->map(fn ($bank) => [
        'code' => (string) (data_get($bank, 'code') ?? ''),
        'name' => (string) (data_get($bank, 'name') ?? ''),
    ])->filter(fn ($b) => $b['code'] !== '' && $b['name'] !== '')->values();

    $bankAktif     = (string) ($selectedBank ?? ($banksList->first()['code'] ?? 'bca'));
    $namaBankAktif = $banksList->firstWhere('code', $bankAktif)['name'] ?? ($banksList->first()['name'] ?? 'Bank BCA');
    $metodeAwal    = (string) ($selectedMetode ?? ($metodeList->first()['id'] ?? 'transfer_bank'));
    if ($metodeAwal === 'kartu_kredit_debit') {
        $metodeAwal = 'transfer_bank';
    }

    $isProduction = (bool) (config('midtrans.is_production') ?? config('services.midtrans.is_production', false));
    $snapJsUrl    = $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
    $clientKey    = (string) (config('midtrans.client_key') ?: config('services.midtrans.client_key') ?: '');

    $snapTokenUrl = route('orangtua.pembayaran.snap-token');
    $berhasilUrl  = route('orangtua.pembayaran.berhasil');
    $riwayatUrl   = route('orangtua.pembayaran.riwayat');
    $kembaliUrl   = route('orangtua.pembayaran.index', $noTagihan !== '-' ? ['invoice' => $noTagihan] : []);
    $syncUrl      = \Illuminate\Support\Facades\Route::has('orangtua.pembayaran.sync-status')
        ? route('orangtua.pembayaran.sync-status')
        : null;
@endphp

<div class="min-h-screen bg-[#F7F4EE] py-10 px-4 sm:px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl border border-[#E6DFD3] overflow-hidden">
        <div class="p-6 sm:p-8 space-y-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="font-mono text-[11px] font-bold text-[#24476E] bg-[#EAF1F8] px-2.5 py-0.5 rounded-md">{{ $noTagihan }}</span>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-2">Rincian Pembayaran</h1>
                </div>
                <a href="{{ $kembaliUrl }}" class="text-xs font-bold text-slate-600 bg-[#F7F4EE] px-3.5 py-2 rounded-xl">← Kembali</a>
            </div>

            <div class="bg-[#FAF8F4] rounded-2xl px-5 py-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold text-slate-900">{{ $paketNama }}</p>
                    <p class="text-xs text-slate-500">Kelompok {{ $kategoriAnak }}</p>
                </div>
                <p class="text-base font-extrabold text-[#24476E]">Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</p>
            </div>

            <div id="form-rincian-pembayaran" class="space-y-6">
                <div class="space-y-2.5">
                    @foreach ($metodeList as $metode)
                        @php $isSelected = $metode['id'] === $metodeAwal; @endphp
                        <div role="button"
                             tabindex="0"
                             onclick="pilihMetode(@js($metode['id']))"
                             onkeydown="if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); pilihMetode(@js($metode['id'])); }"
                             data-id="{{ $metode['id'] }}"
                             class="metode-card w-full text-left cursor-pointer rounded-2xl border px-4 py-3.5 transition {{ $isSelected ? 'border-[#24476E] bg-[#F4F8FC]' : 'border-[#E6DFD3] bg-white' }}">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">{{ $metode['nama'] }}</p>
                                    @if ($metode['id'] === 'transfer_bank')
                                        <p class="text-[11px] text-slate-500">
                                            Virtual Account • <span id="selected-bank-label" class="font-bold text-slate-700">{{ $namaBankAktif }}</span>
                                            (<span id="selected-bank-code" class="font-mono uppercase">{{ $bankAktif }}</span>)
                                        </p>
                                    @else
                                        <p class="text-[11px] text-slate-500">{{ $metode['deskripsi'] }}</p>
                                    @endif
                                </div>

                                @if ($metode['id'] === 'transfer_bank')
                                    <button type="button"
                                            onclick="event.stopPropagation(); bukaModalBank();"
                                            class="text-xs font-extrabold text-[#D84F7D] bg-white border border-[#EAB8C9] px-3.5 py-2 rounded-xl hover:bg-[#FDF2F6] shrink-0">
                                        Pilih Bank
                                    </button>
                                @elseif ($metode['id'] === 'qris')
                                    <span class="text-[10px] font-extrabold uppercase tracking-wide text-[#24476E] bg-[#EAF1F8] px-2.5 py-1 rounded-full shrink-0">
                                        QRIS
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <input type="hidden" id="bank-pembayaran" value="{{ $bankAktif }}">
                @include('orangtua.pembayaran.pilih-bank', ['banks' => $banksList->all(), 'selectedBank' => $bankAktif])

                <input type="hidden" id="metode_pembayaran_input" value="{{ $metodeAwal }}">
                <input type="hidden" id="nominal_input" value="{{ $totalPembayaran }}">
                <input type="hidden" id="id_tagihan_input" value="{{ $idTagihan ?? '' }}">
                <input type="hidden" id="no_invoice_input" value="{{ $noTagihan !== '-' ? $noTagihan : '' }}">

                <div class="border-t border-dashed border-slate-200 pt-5 space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-900">Total Pembayaran</span>
                        <b class="text-xl font-extrabold text-[#24476E]">Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</b>
                    </div>
                    <input type="text" id="catatan" value="{{ $catatan }}" placeholder="Catatan (opsional)"
                           class="w-full bg-[#FAF8F4] border border-[#E6DFD3] rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700">
                </div>

                <p id="snap-error-msg" class="hidden text-xs font-semibold text-red-600"></p>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ $kembaliUrl }}" class="text-xs font-bold text-slate-600 px-4 py-2.5">Batal</a>
                    <button type="button"
                            id="btn-lanjutkan-bayar"
                            class="bg-[#D84F7D] hover:bg-[#C13C69] disabled:opacity-60 text-white text-xs font-extrabold px-6 py-3.5 rounded-2xl">
                        <span>Lanjutkan Pembayaran</span> →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@if ($clientKey !== '')
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
@endif

<script>
(function () {
    const SNAP_CONFIG = {
        clientKey: @json($clientKey),
        snapTokenUrl: @json($snapTokenUrl),
        berhasilUrl: @json($berhasilUrl),
        riwayatUrl: @json($riwayatUrl),
        syncUrl: @json($syncUrl),
        csrfToken: @json(csrf_token()),
    };

    let draftBankCode = document.getElementById('bank-pembayaran')?.value || 'bca';
    let draftBankName = document.getElementById('selected-bank-label')?.textContent?.trim() || 'Bank BCA';

    function showError(msg) {
        const el = document.getElementById('snap-error-msg');
        if (!el) return alert(msg);
        el.textContent = msg;
        el.classList.remove('hidden');
    }

    function hideError() {
        const el = document.getElementById('snap-error-msg');
        if (!el) return;
        el.textContent = '';
        el.classList.add('hidden');
    }

    function setLoading(loading) {
        const btn = document.getElementById('btn-lanjutkan-bayar');
        if (!btn) return;
        btn.disabled = loading;
        const label = btn.querySelector('span');
        if (label) label.textContent = loading ? 'Memproses...' : 'Lanjutkan Pembayaran';
    }

    window.sinkronTampilanBankModal = function (code) {
        document.querySelectorAll('.modal-bank-option').forEach(btn => {
            const active = btn.dataset.code === code;
            btn.classList.toggle('font-bold', active);
            btn.querySelector('.modal-bank-check')?.classList.toggle('hidden', !active);
        });
    };

    window.bukaModalBank = function () {
        window.pilihMetode('transfer_bank');
        const modal = document.getElementById('modal-pilih-bank');
        if (!modal) return;
        draftBankCode = document.getElementById('bank-pembayaran')?.value || draftBankCode;
        draftBankName = document.getElementById('selected-bank-label')?.textContent?.trim() || draftBankName;
        const sub = document.getElementById('modal-sub-bank-label');
        if (sub) sub.textContent = draftBankName;
        window.sinkronTampilanBankModal(draftBankCode);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.tutupModalBank = function () {
        const modal = document.getElementById('modal-pilih-bank');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    window.tutupModalBankBackdrop = function (e) {
        if (e.target.id === 'modal-pilih-bank') window.tutupModalBank();
    };

    window.pilihBankDiModal = function (el) {
        draftBankCode = el.dataset.code;
        draftBankName = el.dataset.name;
        const sub = document.getElementById('modal-sub-bank-label');
        if (sub) sub.textContent = draftBankName;
        window.sinkronTampilanBankModal(draftBankCode);
    };

    window.konfirmasiBankModal = function () {
        const inputBank = document.getElementById('bank-pembayaran');
        if (inputBank) inputBank.value = draftBankCode;
        const label = document.getElementById('selected-bank-label');
        const code = document.getElementById('selected-bank-code');
        if (label) label.textContent = draftBankName;
        if (code) code.textContent = draftBankCode;
        window.tutupModalBank();
    };

    window.pilihMetode = function (id) {
        hideError();
        const metodeInput = document.getElementById('metode_pembayaran_input');
        if (metodeInput) metodeInput.value = id;

        document.querySelectorAll('.metode-card').forEach(card => {
            const active = card.dataset.id === id;
            card.classList.toggle('border-[#24476E]', active);
            card.classList.toggle('bg-[#F4F8FC]', active);
            card.classList.toggle('border-[#E6DFD3]', !active);
            card.classList.toggle('bg-white', !active);
        });
    };

    window.diandraBayarSnap = async function () {
        hideError();

        if (!SNAP_CONFIG.clientKey) {
            showError('MIDTRANS_CLIENT_KEY kosong. Isi di .env lalu jalankan php artisan config:clear.');
            return;
        }
        if (!window.snap || typeof window.snap.pay !== 'function') {
            showError('snap.js belum termuat. Cek koneksi / adblocker lalu hard refresh (Ctrl+Shift+R).');
            return;
        }

        setLoading(true);

        try {
            const metode = document.getElementById('metode_pembayaran_input')?.value || 'transfer_bank';

            const res = await fetch(SNAP_CONFIG.snapTokenUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': SNAP_CONFIG.csrfToken,
                },
                body: JSON.stringify({
                    id_tagihan: document.getElementById('id_tagihan_input')?.value || null,
                    no_invoice: document.getElementById('no_invoice_input')?.value || '',
                    metode_pembayaran: metode,
                    nominal: Number(document.getElementById('nominal_input')?.value) || 0,
                    catatan: document.getElementById('catatan')?.value || '',
                    bank: metode === 'transfer_bank' ? (document.getElementById('bank-pembayaran')?.value || '') : '',
                }),
            });

            const raw = await res.text();
            let data = {};
            try { data = JSON.parse(raw); } catch (_) {}

            if (!res.ok || !data.snap_token) {
                throw new Error(data.message || ('Gagal ambil snap_token (HTTP ' + res.status + ')'));
            }

            window.snap.pay(data.snap_token, {
                onSuccess: async (result) => {
                    const orderId = result?.order_id || data.order_id;
                    const noInvoice = data.no_invoice || document.getElementById('no_invoice_input')?.value || '';
                    if (SNAP_CONFIG.syncUrl && orderId) {
                        await fetch(SNAP_CONFIG.syncUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': SNAP_CONFIG.csrfToken,
                            },
                            body: JSON.stringify({
                                order_id: orderId,
                                no_invoice: noInvoice,
                                id_tagihan: document.getElementById('id_tagihan_input')?.value || null,
                            }),
                        }).catch(() => {});
                    }
                    const url = new URL(SNAP_CONFIG.berhasilUrl);
                    if (orderId) url.searchParams.set('order_id', orderId);
                    if (noInvoice) url.searchParams.set('invoice', noInvoice);
                    window.location.href = url.toString();
                },
                onPending: () => {
                    window.location.href = SNAP_CONFIG.riwayatUrl;
                },
                onError: () => {
                    showError('Pembayaran gagal diproses Midtrans.');
                    setLoading(false);
                },
                onClose: () => {
                    setLoading(false);
                },
            });
        } catch (err) {
            showError(err?.message || 'Terjadi kesalahan saat memproses pembayaran.');
            setLoading(false);
        }
    };

    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('btn-lanjutkan-bayar');
        if (btn && !btn.dataset.snapBound) {
            btn.dataset.snapBound = '1';
            btn.addEventListener('click', window.diandraBayarSnap);
        }
    });
})();
</script>
@endsection