<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Tagihan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PembayaranController extends Controller
{
    private const BANK_PAYMENT_MAP = [
        'bca'        => 'bca_va',
        'bca_va'     => 'bca_va',
        'bni'        => 'bni_va',
        'bni_va'     => 'bni_va',
        'bri'        => 'bri_va',
        'bri_va'     => 'bri_va',
        'mandiri'    => 'echannel',
        'echannel'   => 'echannel',
        'permata'    => 'permata_va',
        'permata_va' => 'permata_va',
        'cimb'       => 'cimb_va',
        'cimb_va'    => 'cimb_va',
    ];

    private function queryTagihanOrangTua(int $userId)
    {
        return Tagihan::query()
            ->join('anak', 'tagihan.id_anak', '=', 'anak.id_anak')
            ->join('pendaftaran', 'anak.id_pendaftaran', '=', 'pendaftaran.id_pendaftaran')
            ->where('pendaftaran.id_user', $userId)
            ->where('pendaftaran.status_pendaftaran', 'Diterima')
            ->select(
                'tagihan.*',
                'anak.nama_anak',
                'anak.kelompok_kelas',
                'anak.paket_layanan',
                'pendaftaran.id_pendaftaran',
                'pendaftaran.no_registrasi',
                'pendaftaran.nama_orangtua',
                'pendaftaran.status_pendaftaran'
            );
    }

    private function configureMidtrans(): ?string
    {
        $serverKey = config('midtrans.server_key') ?: config('services.midtrans.server_key');

        if (empty($serverKey)) {
            return null;
        }

        $isProduction = config('midtrans.is_production');
        if ($isProduction === null) {
            $isProduction = config('services.midtrans.is_production', false);
        }

        Config::$serverKey    = $serverKey;
        Config::$isProduction = (bool) $isProduction;
        Config::$isSanitized  = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds        = (bool) config('midtrans.is_3ds', true);

        return $serverKey;
    }

    private function simpanStatusTransaksi(
        ?int $idTagihan,
        string $orderId,
        string $paymentType,
        float $grossAmount,
        bool $isPaidGateway,
        bool $isGagal,
        string $gatewayStatus = ''
    ): string {
        $statusPembayaran = $isPaidGateway
            ? 'Menunggu Konfirmasi'
            : ($isGagal ? 'Gagal' : 'Pending');

        DB::transaction(function () use (
            $idTagihan,
            $orderId,
            $paymentType,
            $grossAmount,
            $isPaidGateway,
            $statusPembayaran,
            $gatewayStatus
        ) {
            $hasPembayaranOrder = Schema::hasTable('pembayaran') && Schema::hasColumn('pembayaran', 'id_order');
            $existing = $hasPembayaranOrder
                ? DB::table('pembayaran')->where('id_order', $orderId)->first()
                : null;

            $resolvedTagihanId = $idTagihan ?? ($existing->id_tagihan ?? null);

            $alreadyVerified = $existing && in_array($existing->status_pembayaran, ['Lunas', 'Diterima'], true);
            $finalStatus     = $alreadyVerified ? $existing->status_pembayaran : $statusPembayaran;

            if ($resolvedTagihanId && $isPaidGateway && ! $alreadyVerified && Schema::hasTable('tagihan')) {
                $updateTagihan = [
                    'status_tagihan' => 'Menunggu Verifikasi',
                ];

                if (Schema::hasColumn('tagihan', 'updated_at')) {
                    $updateTagihan['updated_at'] = now();
                }

                Tagihan::where('id_tagihan', $resolvedTagihanId)
                    ->where('status_tagihan', '!=', 'Lunas')
                    ->update($updateTagihan);
            }

            if ($hasPembayaranOrder && ($resolvedTagihanId || $existing)) {
                $payload = [
                    'id_tagihan'         => $resolvedTagihanId,
                    'id_order'           => $orderId,
                    'metode_pembayaran'  => $paymentType !== ''
                        ? $paymentType
                        : ($existing->metode_pembayaran ?? 'midtrans'),
                    'nominal_pembayaran' => $grossAmount > 0
                        ? $grossAmount
                        : (float) ($existing->nominal_pembayaran ?? 0),
                    'status_pembayaran'  => $finalStatus,
                ];

                if (Schema::hasColumn('pembayaran', 'status_midtrans') && $gatewayStatus !== '') {
                    $payload['status_midtrans'] = $gatewayStatus;
                }

                if (Schema::hasColumn('pembayaran', 'waktu_transaksi')) {
                    $payload['waktu_transaksi'] = $isPaidGateway
                        ? ($existing->waktu_transaksi ?? now())
                        : ($existing->waktu_transaksi ?? null);
                }

                if ($existing) {
                    DB::table('pembayaran')
                        ->where('id_order', $orderId)
                        ->update($payload);
                } else {
                    DB::table('pembayaran')->insert($payload);
                }
            }
        });

        return $statusPembayaran;
    }

    public function index(Request $request): View
    {
        $user    = auth()->user();
        $userId  = (int) auth()->id();
        $invoice = trim((string) $request->query('invoice', ''));
        $baseQuery = $this->queryTagihanOrangTua($userId);
        $tagihanRow = null;

        if ($invoice !== '') {
            $tagihanRow = (clone $baseQuery)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->first();
        } else {
            $tagihanRow = (clone $baseQuery)
                ->where('tagihan.status_tagihan', '!=', 'Lunas')
                ->orderByDesc('tagihan.periode_awal')
                ->orderByDesc('tagihan.id_tagihan')
                ->first()
                ?? (clone $baseQuery)
                    ->orderByDesc('tagihan.periode_awal')
                    ->orderByDesc('tagihan.id_tagihan')
                    ->first();
        }

        $pendaftaranRow = $tagihanRow ?? DB::table('pendaftaran')
            ->leftJoin('anak', 'pendaftaran.id_pendaftaran', '=', 'anak.id_pendaftaran')
            ->where('pendaftaran.id_user', $userId)
            ->select(
                'pendaftaran.id_pendaftaran',
                'pendaftaran.no_registrasi',
                'pendaftaran.nama_orangtua',
                'pendaftaran.status_pendaftaran',
                'anak.nama_anak',
                'anak.kelompok_kelas',
                'anak.paket_layanan'
            )
            ->orderByDesc('pendaftaran.id_pendaftaran')
            ->first();

        $statusPendaftaran = $pendaftaranRow->status_pendaftaran ?? 'Menunggu';
        $isDiterima        = $statusPendaftaran === 'Diterima';

        if (! $isDiterima) {
            $tagihanRow = null;
        }

        $pendaftaran = [
            'no_registrasi' => $pendaftaranRow->no_registrasi
                ?? ($pendaftaranRow ? 'REG-' . str_pad((string) $pendaftaranRow->id_pendaftaran, 3, '0', STR_PAD_LEFT) : '-'),
            'nama_anak'     => $pendaftaranRow->nama_anak ?? '-',
            'orang_tua'     => $pendaftaranRow->nama_orangtua
                ?? ($user->nama_lengkap ?? $user->name ?? 'Orang Tua'),
            'kelompok'      => $pendaftaranRow->kelompok_kelas ?? '-',
            'status'        => $statusPendaftaran,
        ];

        $nominal    = $tagihanRow ? (int) round((float) $tagihanRow->jumlah_tagihan) : 0;
        $jatuhTempo = $tagihanRow && $tagihanRow->periode_akhir
            ? Carbon::parse($tagihanRow->periode_akhir)->locale('id')->translatedFormat('d F Y')
            : '-';

        $tagihan = [
            'id_tagihan'          => $tagihanRow->id_tagihan ?? null,
            'no_tagihan'          => $tagihanRow->no_invoice ?? '-',
            'judul'               => $tagihanRow->jenis_tagihan ?? 'Belum Ada Tagihan',
            'status'              => $tagihanRow->status_tagihan ?? 'Belum Ada Tagihan',
            'jatuh_tempo'         => $jatuhTempo,
            'biaya_pendaftaran'   => 0,
            'paket_bulanan_nama'  => $tagihanRow
                ? ($tagihanRow->paket_layanan ?? $tagihanRow->jenis_tagihan)
                : '-',
            'paket_bulanan_jam'   => '-',
            'biaya_paket_bulanan' => $nominal,
            'total'               => $nominal,
        ];

        $invoiceBukanMilikUser = false;
        if ($invoice !== '' && ! $tagihanRow) {
            $invoiceBukanMilikUser = DB::table('tagihan')
                ->whereRaw('TRIM(UPPER(no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->exists();
        }

        return view('orangtua.pembayaran.pembayaran', compact(
            'pendaftaran',
            'tagihan',
            'invoiceBukanMilikUser'
        ));
    }

    public function riwayat(Request $request): View
    {
        $userId = (int) auth()->id();

        $tagihanList = $this->queryTagihanOrangTua($userId)
            ->orderByDesc('tagihan.periode_awal')
            ->orderByDesc('tagihan.id_tagihan')
            ->get();

        $tagihanIds = $tagihanList->pluck('id_tagihan')->all();

        $pembayaranMap = collect();
        if (! empty($tagihanIds)) {
            $pembayaranMap = DB::table('pembayaran')
                ->whereIn('id_tagihan', $tagihanIds)
                ->orderByDesc('id_pembayaran')
                ->get()
                ->unique('id_tagihan')
                ->keyBy('id_tagihan');
        }

        $totalTerbayar = (float) $tagihanList
            ->where('status_tagihan', 'Lunas')
            ->sum('jumlah_tagihan');

        $tagihanAktif = $tagihanList->first(fn ($item) => $item->status_tagihan !== 'Lunas')
            ?? $tagihanList->first();

        $tagihanBulanIni = null;
        if ($tagihanAktif) {
            $periodeAwal = $tagihanAktif->periode_awal
                ? Carbon::parse($tagihanAktif->periode_awal)->locale('id')
                : null;
            $periodeAkhir = $tagihanAktif->periode_akhir
                ? Carbon::parse($tagihanAktif->periode_akhir)->locale('id')
                : null;

            $trxAktif = $pembayaranMap->get($tagihanAktif->id_tagihan);

            $tagihanBulanIni = [
                'id_tagihan'  => $tagihanAktif->id_tagihan,
                'no_tagihan'  => $tagihanAktif->no_invoice,
                'periode'     => $periodeAwal ? $periodeAwal->translatedFormat('F Y') : '-',
                'status'      => $trxAktif->status_pembayaran ?? $tagihanAktif->status_tagihan,
                'jatuh_tempo' => $periodeAkhir ? $periodeAkhir->translatedFormat('d F Y') : '-',
                'total'       => (float) $tagihanAktif->jumlah_tagihan,
            ];
        }

        $riwayat = $tagihanList->map(function ($row) use ($pembayaranMap) {
            $trx = $pembayaranMap->get($row->id_tagihan);

            $periodeAwal = $row->periode_awal
                ? Carbon::parse($row->periode_awal)->locale('id')
                : null;
            $periodeAkhir = $row->periode_akhir
                ? Carbon::parse($row->periode_akhir)->locale('id')
                : null;

            $teksPeriode = $periodeAwal && $periodeAkhir
                ? $periodeAwal->translatedFormat('d M Y') . ' - ' . $periodeAkhir->translatedFormat('d M Y')
                : '-';

            $rawTanggal = $trx->tanggal_bayar
                ?? $trx->tanggal_pembayaran
                ?? $trx->paid_at
                ?? $trx->waktu_transaksi
                ?? $trx->created_at
                ?? ($periodeAwal ? $periodeAwal->format('Y-m-d') : '-');

            return [
                'id_tagihan' => $row->id_tagihan,
                'no_tagihan' => $row->no_invoice,
                'order_id'   => $trx->id_order ?? ($trx->order_id ?? null),
                'tanggal'    => $rawTanggal !== '-' ? substr((string) $rawTanggal, 0, 10) : '-',
                'periode'    => $teksPeriode,
                'paket'      => $row->nama_anak . ' · ' . $row->jenis_tagihan,
                'metode'     => $trx->metode_pembayaran ?? $trx->metode ?? '-',
                'nominal'    => (float) $row->jumlah_tagihan,
                'status'     => $trx->status_pembayaran ?? $row->status_tagihan,
            ];
        })->values()->all();

        return view('orangtua.pembayaran.riwayat-pembayaran', compact('riwayat', 'totalTerbayar', 'tagihanBulanIni'));
    }

    public function rincian(Request $request): View
    {
        $userId  = (int) auth()->id();
        $invoice = trim((string) $request->query('invoice', ''));

        $baseQuery = $this->queryTagihanOrangTua($userId);

        $tagihanRow = $invoice !== ''
            ? (clone $baseQuery)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->first()
            : (clone $baseQuery)
                ->where('tagihan.status_tagihan', '!=', 'Lunas')
                ->orderByDesc('tagihan.periode_awal')
                ->orderByDesc('tagihan.id_tagihan')
                ->first();

        $nominal = $tagihanRow ? (int) round((float) $tagihanRow->jumlah_tagihan) : 0;

        $rincian = [
            'id_tagihan'        => $tagihanRow->id_tagihan ?? null,
            'no_tagihan'        => $tagihanRow->no_invoice ?? '-',
            'paket_nama'        => $tagihanRow
                ? ($tagihanRow->paket_layanan ?? $tagihanRow->jenis_tagihan)
                : '-',
            'kategori_anak'     => $tagihanRow->kelompok_kelas ?? '-',
            'biaya_pendaftaran' => 0,
            'biaya_layanan'     => $nominal,
            'total_pembayaran'  => $nominal,
            'catatan'           => $tagihanRow
                ? ($tagihanRow->nama_anak . ' - ' . $tagihanRow->jenis_tagihan)
                : '-',
        ];

        $metodePembayaran = [
            [
                'id'        => 'transfer_bank',
                'nama'      => 'Transfer Bank',
                'deskripsi' => 'Pembayaran melalui Virtual Account bank',
                'detail'    => 'Mendukung pembayaran VA BCA, Mandiri, BNI, BRI, Permata, dan CIMB melalui Midtrans.',
            ],
            [
                'id'        => 'qris',
                'nama'      => 'QRIS / Pembayaran Instan',
                'deskripsi' => 'Pilih metode QRIS di popup Midtrans Snap lalu scan kode QR',
                'detail'    => 'Diproses melalui Midtrans Snap (QRIS / GoPay / ShopeePay Sandbox).',
            ],
        ];

        $banks = [
            ['code' => 'bca',     'name' => 'Bank BCA'],
            ['code' => 'bni',     'name' => 'Bank BNI'],
            ['code' => 'bri',     'name' => 'Bank BRI'],
            ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
            ['code' => 'permata', 'name' => 'Bank Permata'],
            ['code' => 'cimb',    'name' => 'CIMB Niaga'],
        ];

        $selectedBank   = 'bca';
        $selectedMetode = 'transfer_bank';

        return view('orangtua.pembayaran.rincian-pembayaran', compact(
            'rincian',
            'metodePembayaran',
            'banks',
            'selectedBank',
            'selectedMetode'
        ));
    }

    public function pilihBank(Request $request): View
    {
        $banks = [
            ['code' => 'bca',     'name' => 'Bank BCA'],
            ['code' => 'bni',     'name' => 'Bank BNI'],
            ['code' => 'bri',     'name' => 'Bank BRI'],
            ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
            ['code' => 'permata', 'name' => 'Bank Permata'],
            ['code' => 'cimb',    'name' => 'CIMB Niaga'],
        ];

        $rawBank      = strtolower(trim((string) $request->query('bank', 'bca')));
        $selectedBank = array_key_exists($rawBank, self::BANK_PAYMENT_MAP)
            ? str_replace('_va', '', $rawBank)
            : 'bca';

        return view('orangtua.pembayaran.pilih-bank', compact('banks', 'selectedBank'));
    }

    public function instruksi(Request $request): View
    {
        $userId   = (int) auth()->id();
        $bankCode = strtolower(trim((string) $request->query('bank', 'bri')));
        $invoice  = trim((string) $request->query('invoice', ''));

        $mapBank = [
            'seabank' => 'SeaBank',
            'bca'     => 'Bank BCA',
            'mandiri' => 'Bank Mandiri',
            'bni'     => 'Bank BNI',
            'bri'     => 'Bank BRI',
            'permata' => 'Bank Permata',
            'cimb'    => 'CIMB Niaga',
            'lainnya' => 'Bank Lainnya',
        ];

        $baseQuery = $this->queryTagihanOrangTua($userId);

        $tagihanRow = $invoice !== ''
            ? (clone $baseQuery)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->first()
            : (clone $baseQuery)
                ->where('tagihan.status_tagihan', '!=', 'Lunas')
                ->orderByDesc('tagihan.periode_awal')
                ->orderByDesc('tagihan.id_tagihan')
                ->first();

        $jatuhTempoText = $tagihanRow && $tagihanRow->periode_akhir
            ? 'Jatuh tempo ' . Carbon::parse($tagihanRow->periode_akhir)->locale('id')->translatedFormat('d F Y')
            : '-';

        $pembayaran = [
            'bank_nama'       => $mapBank[$bankCode] ?? 'Bank BRI',
            'no_rekening'     => '128 1238 2342 1234',
            'total_bayar'     => $tagihanRow ? (int) round((float) $tagihanRow->jumlah_tagihan) : 0,
            'sisa_waktu'      => '23 jam 59 menit 59 detik',
            'jatuh_tempo'     => $jatuhTempoText,
            'jam_jatuh_tempo' => '23.59',
            'no_tagihan'      => $tagihanRow->no_invoice ?? '-',
        ];

        return view('orangtua.pembayaran.instruksi-pembayaran', compact('pembayaran'));
    }

    public function berhasil(Request $request): View
    {
        $userId  = (int) auth()->id();
        $invoice = trim((string) ($request->query('invoice') ?? $request->input('no_tagihan', '')));
        $nominal = (int) $request->input('nominal', 0);

        if ($invoice !== '') {
            $tagihanRow = $this->queryTagihanOrangTua($userId)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->first();

            if ($tagihanRow) {
                $nominal = (int) round((float) $tagihanRow->jumlah_tagihan);
            }
        }

        return view('orangtua.pembayaran.pembayaran-berhasil', compact('nominal'));
    }

    public function buatSnapToken(Request $request): JsonResponse
    {
        $serverKey = $this->configureMidtrans();

        if (empty($serverKey)) {
            return response()->json([
                'message' => 'MIDTRANS_SERVER_KEY belum terkonfigurasi di .env.',
            ], 500);
        }

        $userId         = (int) auth()->id();
        $invoice        = trim((string) ($request->input('no_invoice') ?? $request->input('no_tagihan') ?? $request->input('invoice', '')));
        $idTagihanInput = $request->input('id_tagihan');

        $baseQuery = $this->queryTagihanOrangTua($userId);

        if ($idTagihanInput) {
            $tagihan = (clone $baseQuery)->where('tagihan.id_tagihan', (int) $idTagihanInput)->first();
        } elseif ($invoice !== '' && $invoice !== '-') {
            $tagihan = (clone $baseQuery)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper($invoice)])
                ->first();
        } else {
            $tagihan = (clone $baseQuery)
                ->where('tagihan.status_tagihan', '!=', 'Lunas')
                ->orderByDesc('tagihan.periode_awal')
                ->orderByDesc('tagihan.id_tagihan')
                ->first();
        }

        if ($tagihan && $tagihan->status_tagihan === 'Lunas') {
            return response()->json([
                'message' => 'Tagihan ini sudah berstatus Lunas.',
            ], 422);
        }

        $grossAmount = $tagihan
            ? (int) round((float) $tagihan->jumlah_tagihan)
            : (int) $request->input('nominal', 0);

        if ($grossAmount <= 0) {
            return response()->json([
                'message' => 'Nominal pembayaran tidak valid atau tagihan tidak ditemukan.',
            ], 422);
        }

        $metode = (string) $request->input('metode_pembayaran', 'transfer_bank');
        if ($metode === 'kartu_kredit_debit') {
            $metode = 'transfer_bank';
        }

        $bank = strtolower(trim((string) $request->input('bank', 'bca')));

        $bankChannel = null;
        if ($metode === 'transfer_bank') {
            if ($bank === '' || $bank === 'lainnya') {
                $bankChannel = 'bca_va';
            } elseif (! isset(self::BANK_PAYMENT_MAP[$bank])) {
                return response()->json([
                    'message' => 'Pilihan bank tidak valid.',
                ], 422);
            } else {
                $bankChannel = self::BANK_PAYMENT_MAP[$bank];
            }
        }

        $enabledPayments = match ($metode) {
            'qris'          => ['qris', 'gopay', 'shopeepay'],
            'transfer_bank' => [$bankChannel],
            default         => ['bca_va'],
        };

        $orderId = $tagihan
            ? 'DIANDRA-' . $tagihan->id_tagihan . '-' . now()->format('YmdHis')
            : 'DIANDRA-U' . $userId . '-' . now()->format('YmdHis');

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'enabled_payments' => $enabledPayments,
            'customer_details' => [
                'first_name' => auth()->user()->name ?? auth()->user()->nama_lengkap ?? 'Orang Tua',
                'email'      => auth()->user()->email ?? 'orangtua@example.com',
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            if ($tagihan && Schema::hasTable('pembayaran')) {
                $existing = Schema::hasColumn('pembayaran', 'id_order')
                    ? DB::table('pembayaran')->where('id_order', $orderId)->first()
                    : null;

                $dataPembayaran = [
                    'id_tagihan'         => $tagihan->id_tagihan,
                    'snap_token'         => $snapToken,
                    'metode_pembayaran'  => $metode === 'transfer_bank'
                        ? ($bank !== '' ? $bank : $bankChannel)
                        : 'qris',
                    'nominal_pembayaran' => $grossAmount,
                    'status_pembayaran'  => ($existing && in_array($existing->status_pembayaran, ['Lunas', 'Diterima', 'Menunggu Konfirmasi'], true))
                        ? $existing->status_pembayaran
                        : 'Pending',
                ];

                if (Schema::hasColumn('pembayaran', 'waktu_transaksi')) {
                    $dataPembayaran['waktu_transaksi'] = $existing->waktu_transaksi ?? null;
                }

                DB::table('pembayaran')->updateOrInsert(
                    ['id_order' => $orderId],
                    $dataPembayaran
                );
            }

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
                'no_invoice' => $tagihan->no_invoice ?? null,
                'nominal'    => $grossAmount,
            ]);
        } catch (\Throwable $e) {
            Log::error('Midtrans buatSnapToken gagal', [
                'order_id' => $orderId,
                'metode'   => $metode,
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function syncStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'order_id'   => ['required', 'string'],
            'no_invoice' => ['nullable', 'string'],
            'id_tagihan' => ['nullable'],
        ]);

        $serverKey = $this->configureMidtrans();
        if (empty($serverKey)) {
            return response()->json([
                'ok'      => false,
                'message' => 'MIDTRANS_SERVER_KEY belum terkonfigurasi.',
            ], 500);
        }

        try {
            $status    = Transaction::status($validated['order_id']);
            $statusArr = is_object($status) ? (array) $status : (array) $status;
        } catch (\Throwable $e) {
            Log::warning('Midtrans syncStatus gagal', [
                'order_id' => $validated['order_id'],
                'error'    => $e->getMessage(),
            ]);

            return response()->json([
                'ok'      => false,
                'message' => 'Gagal mengecek status transaksi ke Midtrans: ' . $e->getMessage(),
            ], 422);
        }

        $transactionStatus = (string) ($statusArr['transaction_status'] ?? '');
        $fraudStatus       = (string) ($statusArr['fraud_status'] ?? '');
        $paymentType       = (string) ($statusArr['payment_type'] ?? 'midtrans');
        $grossAmount       = (float) ($statusArr['gross_amount'] ?? 0);
        $orderId           = (string) ($statusArr['order_id'] ?? $validated['order_id']);

        $isPaidGateway = $transactionStatus === 'settlement'
            || ($transactionStatus === 'capture' && $fraudStatus !== 'challenge');
        $isGagal = in_array($transactionStatus, ['cancel', 'deny', 'expire'], true);

        $userId    = (int) auth()->id();
        $idTagihan = ! empty($validated['id_tagihan']) ? (int) $validated['id_tagihan'] : null;

        if (! $idTagihan && preg_match('/^DIANDRA-(\d+)-/', $orderId, $matches)) {
            $idTagihan = (int) $matches[1];
        }

        $tagihanRow = null;
        if ($idTagihan) {
            $tagihanRow = $this->queryTagihanOrangTua($userId)
                ->where('tagihan.id_tagihan', $idTagihan)
                ->first();
        } elseif (! empty($validated['no_invoice']) && $validated['no_invoice'] !== '-') {
            $tagihanRow = $this->queryTagihanOrangTua($userId)
                ->whereRaw('TRIM(UPPER(tagihan.no_invoice)) = ?', [mb_strtoupper(trim($validated['no_invoice']))])
                ->first();
            $idTagihan = $tagihanRow->id_tagihan ?? null;
        }

        if (! $tagihanRow || ! $idTagihan) {
            return response()->json([
                'ok'      => false,
                'message' => 'Tagihan tidak ditemukan untuk akun ini.',
            ], 404);
        }

        $statusDb = $this->simpanStatusTransaksi(
            $idTagihan,
            $orderId,
            $paymentType,
            $grossAmount,
            $isPaidGateway,
            $isGagal,
            $transactionStatus
        );

        return response()->json([
            'ok'                 => true,
            'order_id'           => $orderId,
            'transaction_status' => $transactionStatus,
            'status_pembayaran'  => $statusDb,
        ]);
    }

    public function callback(Request $request): JsonResponse
    {
        $serverKey = $this->configureMidtrans();

        if (empty($serverKey)) {
            return response()->json(['message' => 'Server key belum diatur'], 500);
        }

        $orderId      = (string) $request->input('order_id', '');
        $statusCode   = (string) $request->input('status_code', '');
        $grossAmount  = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        $hashed = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (! hash_equals($hashed, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus       = (string) $request->input('fraud_status', '');
        $paymentType       = (string) $request->input('payment_type', '');

        $idTagihan = null;
        if (preg_match('/^DIANDRA-(\d+)-/', $orderId, $matches)) {
            $idTagihan = (int) $matches[1];
        }

        $existing = (Schema::hasTable('pembayaran') && Schema::hasColumn('pembayaran', 'id_order'))
            ? DB::table('pembayaran')->where('id_order', $orderId)->first()
            : null;

        if ($idTagihan !== null || $existing !== null) {
            $isPaidGateway = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus !== 'challenge');

            $isGagal = in_array($transactionStatus, ['cancel', 'deny', 'expire'], true);

            $this->simpanStatusTransaksi(
                $idTagihan,
                $orderId,
                $paymentType,
                (float) $grossAmount,
                $isPaidGateway,
                $isGagal,
                $transactionStatus
            );
        }

        return response()->json(['message' => 'OK']);
    }
}