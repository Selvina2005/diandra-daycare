
@extends('layouts.orangtua')

@section('title', 'Pembayaran - Diandra Daycare')

@section('content')

<div class="min-h-screen bg-[#FDF8EE] py-8 px-4">

    <div class="max-w-5xl mx-auto">

        {{-- NOTIFIKASI PENDAFTARAN --}}
        <div class="bg-[#EFF5E9] border border-[#DDE9D5] rounded-2xl p-4 mb-7">

            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">

                <div class="flex gap-3 items-start">

                    <div class="bg-[#DCEBD6] rounded-full w-8 h-8 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-green-700" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>

                    <div>
                        <span class="text-[9px] font-bold bg-[#DCEBD6] text-green-800 px-2 py-1 rounded-full">
                            PENDAFTARAN DITERIMA
                        </span>

                        <h2 class="text-sm font-extrabold text-slate-800 mt-2">
                            Selamat! Pendaftaran Ananda Nayla Khaira Putri Telah Disetujui
                        </h2>

                        <p class="text-[10px] text-slate-500 mt-1">
                            Notifikasi persetujuan pendaftaran sudah aktif.
                            Silakan selesaikan pembayaran uang pertama untuk melengkapi jadwal masuk.
                        </p>
                    </div>
                </div>

                <div class="bg-white/80 rounded-xl border border-[#DDE9D5] p-3 min-w-[170px]">

                    <div class="flex justify-between text-[10px] mb-2 gap-3">
                        <span class="text-slate-500">No. Registrasi</span>
                        <b>REG-2026-014</b>
                    </div>

                    <div class="flex justify-between text-[10px] mb-2 gap-3">
                        <span class="text-slate-500">Kelompok</span>
                        <b>Toddler (2 - 3 Thn)</b>
                    </div>

                    <div class="flex justify-between text-[10px] gap-3">
                        <span class="text-slate-500">Status</span>
                        <b class="text-green-700">Diterima</b>
                    </div>

                </div>

            </div>
        </div>


        {{-- JUDUL DAN TOMBOL RIWAYAT --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">

            <div>
                <h1 class="text-xl font-extrabold text-slate-800">
                    Tagihan Pembayaran Pertama
                </h1>

                <p class="text-xs text-slate-500 mt-1">
                    Rincian biaya setelah pendaftaran anak berhasil diterima.
                </p>
            </div>

            <a href="{{ route('orangtua.pembayaran.riwayat') }}"
                class="bg-white border border-slate-200 rounded-lg px-4 py-2.5 text-[10px] font-bold text-slate-600 hover:bg-slate-50 shadow-sm text-center">
                Lihat Riwayat Pembayaran
            </a>

        </div>


        {{-- GRID PEMBAYARAN --}}
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

            {{-- KARTU TAGIHAN --}}
            <div class="lg:col-span-3 bg-white rounded-2xl border border-[#E8B5C5] shadow-sm overflow-hidden">

                <div class="h-1.5 bg-[#D84F7D]"></div>

                <div class="p-5">

                    <div class="flex items-center gap-2 mb-2">

                        <span class="text-[9px] font-extrabold text-[#CE527C] bg-[#FCEAF0] rounded-full px-3 py-1">
                            PEMBAYARAN PERTAMA
                        </span>

                        <span class="text-[9px] font-bold text-amber-700 bg-amber-100 rounded-full px-3 py-1">
                            Menunggu Pembayaran
                        </span>

                    </div>

                    <h2 class="text-base font-extrabold text-slate-800">
                        Registrasi Awal & Paket Bulan Pertama
                    </h2>

                    <p class="text-[10px] text-slate-400 mt-1">
                        Jatuh tempo pada tanggal 10 Desember 2026.
                        Segera lakukan transfer & konfirmasi.
                    </p>


                    {{-- RINCIAN BIAYA --}}
                    <div class="border-t border-dashed border-slate-200 mt-5 pt-4 space-y-4">

                        <div class="flex justify-between items-center gap-3">
                            <span class="text-[11px] text-slate-500">
                                Biaya Pendaftaran & Administrasi
                            </span>

                            <b class="text-[11px] text-slate-700 whitespace-nowrap">
                                Rp 500.000
                            </b>
                        </div>

                        <div class="flex justify-between items-center gap-3">

                            <div>
                                <p class="text-[11px] text-slate-500">
                                    Paket Bulanan Full Day
                                </p>

                                <p class="text-[9px] text-slate-400 mt-1">
                                    (07.00 - 17.00)
                                </p>
                            </div>

                            <b class="text-[11px] text-slate-700 whitespace-nowrap">
                                Rp 1.500.000
                            </b>

                        </div>

                        <div class="flex justify-between items-center gap-3">
                            <span class="text-[11px] text-slate-500">
                                No. Tagihan
                            </span>

                            <b class="text-[11px] text-slate-700">
                                INV-2026-001
                            </b>
                        </div>

                    </div>

                    {{-- TOTAL DAN TOMBOL BAYAR --}}
                    <div class="border-t border-slate-200 mt-5 pt-4">

                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">

                            <div>
                                <p class="text-[10px] text-slate-500 mb-1">
                                    Total Tagihan Pertama
                                </p>

                                <h2 class="text-2xl font-extrabold text-[#D84F7D]">
                                    Rp 2.000.000
                                </h2>
                            </div>

                            <button id="btn-bayar" type="button"
                                class="bg-[#D84F7D] hover:bg-[#C43E6D] disabled:opacity-60 text-white rounded-xl px-5 py-3 text-[10px] font-extrabold shadow-md transition flex items-center justify-center gap-2">

                                <span>Bayar Sekarang</span>

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                </svg>

                            </button>

                        </div>
                    </div>

                </div>
            </div>
            ...
        </div>

    </div>

</div>

            @push('scripts')
            <script src="https://app.sandbox.midtrans.com/snap/snap.js"
                    data-client-key="{{ config('midtrans.client_key') }}"></script>

            <script>
            document.getElementById('btn-bayar').addEventListener('click', async function () {
                const btn = this;
                const label = btn.querySelector('span');
                const originalText = label ? label.textContent : 'Bayar Sekarang';

                btn.disabled = true;
                if (label) label.textContent = 'Memproses...';

                try {
                    const response = await fetch("{{ route('orangtua.pembayaran.snap-token') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            metode_pembayaran: "transfer_bank",
                            bank: "bri",
                            nominal: 2000000,
                            no_tagihan: "INV-2026-001"
                        })
                    });

                    const data = await response.json();
                    if (!response.ok || !data.snap_token) {
                        alert(data.message || 'Gagal memulai pembayaran');
                        btn.disabled = false;
                        if (label) label.textContent = originalText;
                        return;
                    }

                    window.snap.pay(data.snap_token, {
                        onSuccess: function (result) {
                            const url = new URL("{{ route('orangtua.pembayaran.berhasil') }}");
                            if (result?.order_id || data.order_id) {
                                url.searchParams.set('order_id', result?.order_id || data.order_id);
                            }
                            window.location.href = url.toString();
                        },
                        onPending: function () {
                            alert('Menunggu pembayaran diselesaikan. Cek statusnya di Riwayat Pembayaran.');
                            btn.disabled = false;
                            if (label) label.textContent = originalText;
                        },
                        onError: function () {
                            alert('Pembayaran gagal.');
                            btn.disabled = false;
                            if (label) label.textContent = originalText;
                        },
                        onClose: function () {
                            btn.disabled = false;
                            if (label) label.textContent = originalText;
                        }
                    });
                } catch (err) {
                    alert('Terjadi kesalahan jaringan saat menghubungi server.');
                    btn.disabled = false;
                    if (label) label.textContent = originalText;
                }
            });
            </script>
            @endpush

            {{-- KOLOM KANAN --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- RINGKASAN ANAK --}}
                <div class="bg-white rounded-2xl border border-[#8BC3D3] p-4 shadow-sm">

                    <h3 class="text-xs font-extrabold text-slate-800 mb-4">
                        Ringkasan Ananda
                    </h3>

                    <div class="space-y-3">

                        <div class="flex justify-between gap-3">
                            <span class="text-[10px] text-slate-500">Nama Anak</span>
                            <b class="text-[10px] text-slate-700 text-right">Nayla Khaira Putri</b>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-[10px] text-slate-500">Orang Tua / Wali</span>
                            <b class="text-[10px] text-slate-700 text-right">Bunda Rina Amelia</b>
                        </div>

                        <div class="flex justify-between gap-3">
                            <span class="text-[10px] text-slate-500">Tahap Saat Ini</span>
                            <b class="text-[10px] text-slate-700 text-right">Bayar Uang Pertama</b>
                        </div>

                    </div>

                </div>


                {{-- INFORMASI PENDAFTARAN DITOLAK --}}
                <div class="bg-white rounded-2xl border border-[#E8A5A5] p-4 shadow-sm">

                    <div class="flex items-center gap-2 mb-3">

                        <span class="w-5 h-5 rounded-full bg-red-50 flex items-center justify-center">
                            <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                        </span>

                        <span class="text-[9px] font-extrabold text-[#C75B5B]">
                            REFERENSI STATUS DITOLAK
                        </span>

                    </div>

                    <h3 class="text-xs font-extrabold text-slate-800 mb-2">
                        Jika Pendaftaran Ditolak
                    </h3>

                    <div class="bg-[#FFFAFA] border border-[#F7E5E5] rounded-lg p-3">

                        <p class="text-[10px] leading-relaxed text-slate-500">
                            Jika status pendaftaran Ditolak, tagihan pertama tidak
                            dapat ditampilkan dan tampilan pengelolaan peserta
                            diarahkan untuk mengajukan ulang atau menghubungi admin.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
