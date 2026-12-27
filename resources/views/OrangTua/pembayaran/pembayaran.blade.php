@extends('layouts.orangtua')

@section('title', 'Pembayaran - Diandra Daycare')

@section('content')
@php
    $pendaftaranData = is_array($pendaftaran ?? null) ? $pendaftaran : (array) ($pendaftaran ?? []);
    $tagihanData     = is_array($tagihan ?? null) ? $tagihan : (array) ($tagihan ?? []);

    $statusPendaftaran = (string) ($pendaftaranData['status'] ?? $pendaftaranData['status_pendaftaran'] ?? 'Menunggu');

    $rawStatusTagihan = (string) ($tagihanData['status'] ?? $tagihanData['status_tagihan'] ?? 'Belum Lunas');
    $statusNormalized = strtolower(trim($rawStatusTagihan));
    $isLunas = in_array($statusNormalized, ['lunas', 'settlement', 'capture', 'paid'], true);
    $statusTagihan = $isLunas ? 'Lunas' : ($rawStatusTagihan !== '' ? $rawStatusTagihan : 'Belum Lunas');

    $idTagihan = $tagihanData['id_tagihan'] ?? $tagihanData['id'] ?? null;
    $noTagihan = (string) ($tagihanData['no_tagihan'] ?? $tagihanData['no_invoice'] ?? '-');
    $hasTagihan = !empty($idTagihan) && $noTagihan !== '-' && $noTagihan !== '';

    $invoiceBukanMilikUser = (bool) ($invoiceBukanMilikUser ?? false);

    $biayaPaketBulanan = (int) ($tagihanData['biaya_paket_bulanan']
        ?? $tagihanData['biaya_layanan']
        ?? $tagihanData['jumlah_tagihan']
        ?? 0);

    $totalTagihan = (int) ($tagihanData['total']
        ?? $tagihanData['total_pembayaran']
        ?? $tagihanData['jumlah_tagihan']
        ?? $biayaPaketBulanan);

    $jatuhTempoRaw = $tagihanData['jatuh_tempo'] ?? $tagihanData['periode_akhir'] ?? null;
    $jatuhTempoTampil = '-';
    if (!empty($jatuhTempoRaw)) {
        try {
            $jatuhTempoTampil = \Illuminate\Support\Carbon::parse($jatuhTempoRaw)
                ->timezone('Asia/Jakarta')
                ->translatedFormat('d F Y');
        } catch (\Throwable $e) {
            $jatuhTempoTampil = (string) $jatuhTempoRaw;
        }
    }

    $badgeStatusClass = match (true) {
        $isLunas => 'text-emerald-700 bg-emerald-50 border border-emerald-200',
        in_array($statusNormalized, ['belum lunas', 'pending', 'menunggu pembayaran'], true)
            => 'text-amber-700 bg-amber-50 border border-amber-200',
        in_array($statusNormalized, ['gagal', 'expire', 'expired', 'cancel', 'deny'], true)
            => 'text-red-700 bg-red-50 border border-red-200',
        default => 'text-slate-600 bg-slate-100 border border-slate-200',
    };

    $riwayatUrl = \Illuminate\Support\Facades\Route::has('orangtua.pembayaran.riwayat')
        ? route('orangtua.pembayaran.riwayat', $hasTagihan ? ['invoice' => $noTagihan] : [])
        : '#';
@endphp

<div class="min-h-screen bg-[#FDF8EE] py-9 px-4 sm:px-6">
    <div class="max-w-4xl mx-auto space-y-6">

        {{-- NOTIFIKASI PENDAFTARAN DITERIMA --}}
        @if ($statusPendaftaran === 'Diterima')
            <div class="bg-[#EFF5E9] border border-[#D8E7CF] rounded-2xl p-5 shadow-[0_6px_20px_-14px_rgba(22,101,52,0.25)]">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex gap-3.5 items-start">
                        <div class="bg-[#D5E8CA] rounded-full w-9 h-9 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-emerald-800" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <div>
                            <span class="inline-block text-[10px] font-extrabold tracking-wide uppercase bg-[#D5E8CA] text-emerald-900 px-2.5 py-0.5 rounded-full">
                                Pendaftaran Diterima
                            </span>

                            <h2 class="text-sm sm:text-base font-extrabold text-slate-800 mt-1.5">
                                Selamat! Pendaftaran Ananda {{ $pendaftaranData['nama_anak'] ?? '-' }} Telah Disetujui
                            </h2>

                            <p class="text-xs text-slate-600 mt-0.5">
                                {{ $isLunas ? 'Administrasi pembayaran ananda sudah tercatat lunas.' : 'Silakan selesaikan pembayaran tagihan ananda untuk melengkapi administrasi.' }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white/90 rounded-xl border border-[#DCE8D5] px-4 py-3 min-w-[210px] space-y-1.5 text-xs">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">No. Registrasi</span>
                            <b class="font-mono text-[11px] text-slate-800">{{ $pendaftaranData['no_registrasi'] ?? '-' }}</b>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Kelompok</span>
                            <b class="text-slate-800">{{ $pendaftaranData['kelompok'] ?? $pendaftaranData['kelompok_kelas'] ?? '-' }}</b>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500">Status</span>
                            <b class="text-emerald-700">{{ $statusPendaftaran }}</b>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- JUDUL DAN TOMBOL RIWAYAT --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900">
                    Detail Tagihan Pembayaran
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                    Periksa rincian tagihan ananda sebelum melanjutkan ke pemilihan metode pembayaran.
                </p>
            </div>

            <a href="{{ $riwayatUrl }}"
               class="inline-flex items-center justify-center bg-white border border-[#E6DDD0] rounded-xl px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-[#FAF6F0] shadow-xs transition shrink-0">
                Lihat Riwayat Pembayaran
            </a>
        </div>

        {{-- KARTU UTAMA DETAIL TAGIHAN + RINGKASAN ANANDA --}}
        <div class="bg-white rounded-2xl border border-[#E8B5C5] shadow-[0_10px_26px_-18px_rgba(216,79,125,0.35)] overflow-hidden">
            <div class="h-1.5 bg-[#D84F7D]"></div>

            <div class="p-6">
                @if ($hasTagihan)
                    <div class="flex flex-wrap items-center gap-2 mb-2.5">
                        <span class="text-[10px] font-extrabold tracking-wide uppercase text-[#C4436F] bg-[#FCEAF0] rounded-full px-3 py-1">
                            {{ $tagihanData['judul'] ?? $tagihanData['jenis_tagihan'] ?? 'TAGIHAN' }}
                        </span>

                        <span class="text-[10px] font-bold rounded-full px-3 py-1 {{ $badgeStatusClass }}">
                            {{ $statusTagihan }}
                        </span>
                    </div>

                    <h2 class="text-lg font-extrabold text-slate-900">
                        {{ $tagihanData['judul'] ?? $tagihanData['jenis_tagihan'] ?? 'Tagihan Daycare' }}
                    </h2>

                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Jatuh tempo pada tanggal <strong class="text-slate-700">{{ $jatuhTempoTampil }}</strong>.
                        @if (! $isLunas)
                            Lanjutkan untuk memilih metode pembayaran melalui Midtrans.
                        @endif
                    </p>

                    {{-- RINCIAN BIAYA --}}
                    <div class="border-t border-dashed border-slate-200 mt-5 pt-4 space-y-3.5 text-xs">
                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <p class="font-medium text-slate-600">
                                    {{ $tagihanData['paket_bulanan_nama'] ?? $tagihanData['paket_layanan'] ?? $tagihanData['jenis_tagihan'] ?? '-' }}
                                </p>
                                @if (!empty($tagihanData['paket_bulanan_jam']) && $tagihanData['paket_bulanan_jam'] !== '-')
                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                        ({{ $tagihanData['paket_bulanan_jam'] }})
                                    </p>
                                @endif
                            </div>

                            <b class="text-slate-800 tabular-nums whitespace-nowrap">
                                Rp {{ number_format($biayaPaketBulanan, 0, ',', '.') }}
                            </b>
                        </div>

                        <div class="flex justify-between items-center gap-4">
                            <span class="text-slate-500">No. Invoice</span>
                            <b class="font-mono text-[11px] text-slate-800">{{ $noTagihan }}</b>
                        </div>
                    </div>

                    {{-- RINGKASAN ANANDA --}}
                    <div class="border-t border-dashed border-slate-200 mt-5 pt-4">
                        <h3 class="text-[11px] font-extrabold uppercase tracking-wide text-slate-700 mb-3">
                            Ringkasan Ananda
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs bg-[#FAF7F2] border border-[#EFE6D8] rounded-xl p-3.5">
                            <div>
                                <span class="block text-[11px] text-slate-400">Nama Anak</span>
                                <b class="text-slate-800 mt-0.5 block">{{ $pendaftaranData['nama_anak'] ?? '-' }}</b>
                            </div>

                            <div>
                                <span class="block text-[11px] text-slate-400">Orang Tua / Wali</span>
                                <b class="text-slate-800 mt-0.5 block">{{ $pendaftaranData['orang_tua'] ?? $pendaftaranData['nama_orang_tua'] ?? '-' }}</b>
                            </div>

                            <div>
                                <span class="block text-[11px] text-slate-400">Tahap Saat Ini</span>
                                <b class="text-slate-800 mt-0.5 block">
                                    {{ $isLunas ? 'Pembayaran Lunas' : 'Menunggu Pembayaran' }}
                                </b>
                            </div>
                        </div>
                    </div>

                    {{-- TOTAL DAN TOMBOL LANJUT --}}
                    <div class="border-t border-slate-200 mt-6 pt-4">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                            <div>
                                <p class="text-[11px] font-medium text-slate-500 mb-1">Total Tagihan</p>
                                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#D84F7D] tabular-nums">
                                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                                </h2>
                            </div>

                            @if (! $isLunas)
                                <a href="{{ route('orangtua.pembayaran.rincian', ['invoice' => $noTagihan, 'id_tagihan' => $idTagihan]) }}"
                                   class="bg-[#D84F7D] hover:bg-[#C43E6D] text-white rounded-xl px-5 py-3 text-xs font-extrabold shadow-[0_8px_18px_-6px_rgba(216,79,125,0.65)] transition inline-flex items-center justify-center gap-2 shrink-0">
                                    <span>Bayar Sekarang</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/>
                                    </svg>
                                </a>
                            @else
                                <div class="flex items-center gap-2">
                                    <span class="bg-emerald-100 text-emerald-800 rounded-xl px-4 py-2.5 text-xs font-extrabold">
                                        Sudah Lunas
                                    </span>
                                    <a href="{{ $riwayatUrl }}"
                                       class="bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-50 rounded-xl px-4 py-2.5 text-xs font-bold transition">
                                        Cek Riwayat
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @elseif ($invoiceBukanMilikUser)
                    <div class="py-10 text-center">
                        <h2 class="text-sm font-extrabold text-slate-800">Tagihan Tidak Sesuai Akun</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Invoice yang diminta tidak terdaftar pada akun yang sedang login atau pendaftaran belum berstatus Diterima.
                        </p>
                    </div>
                @elseif ($statusPendaftaran !== 'Diterima')
                    <div class="py-10 text-center">
                        <h2 class="text-sm font-extrabold text-slate-800">Menunggu Persetujuan Pendaftaran</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Tagihan akan aktif setelah admin menyetujui pendaftaran ananda dan menerbitkan invoice.
                        </p>
                    </div>
                @else
                    <div class="py-10 text-center">
                        <h2 class="text-sm font-extrabold text-slate-800">Belum Ada Tagihan Aktif</h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Tagihan akan muncul setelah admin menerbitkan invoice untuk ananda.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        {{-- INFORMASI PENDAFTARAN DITOLAK (HANYA MUNCUL JIKA DITOLAK) --}}
        @if ($statusPendaftaran === 'Ditolak')
            <div class="bg-white rounded-2xl border border-[#E8A5A5] p-5 shadow-xs">
                <div class="flex items-center gap-2 mb-2">
                    <span class="w-5 h-5 rounded-full bg-red-50 flex items-center justify-center">
                        <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>
                    </span>
                    <span class="text-[10px] font-extrabold tracking-wide uppercase text-[#C75B5B]">
                        Informasi Status
                    </span>
                </div>

                <h3 class="text-xs font-extrabold text-slate-800 mb-2">
                    Pendaftaran Ditolak
                </h3>

                <div class="bg-[#FFFAFA] border border-[#F7E5E5] rounded-xl p-3">
                    <p class="text-xs leading-relaxed text-slate-600">
                        Status pendaftaran ananda saat ini Ditolak, sehingga tagihan tidak ditampilkan. Silakan ajukan ulang pendaftaran atau hubungi admin.
                    </p>
                </div>
            </div>
        @endif

    </div>
</div>
@endsection