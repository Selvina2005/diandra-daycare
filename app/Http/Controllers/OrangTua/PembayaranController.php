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
    /**
     * Query dasar tagihan milik orang tua yang sedang login
     * dan hanya untuk pendaftaran yang sudah berstatus Diterima.
     */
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
        int $idTagihan,
        string $orderId,
        string $paymentType,
        float $grossAmount,
        bool $isLunas,
        bool $isGagal
    ): string {
        $statusPembayaran = $isLunas ? 'Lunas' : ($isGagal ? 'Gagal' : 'Pending');

        DB::transaction(function () use ($idTagihan, $orderId, $paymentType, $grossAmount, $isLunas, $statusPembayaran) {
            if ($isLunas) {
                $updateTagihan = ['status_tagihan' => 'Lunas'];
                if (Schema::hasColumn('tagihan', 'updated_at')) {
                    $updateTagihan['updated_at'] = now();
                }

                Tagihan::where('id_tagihan', $idTagihan)->update($updateTagihan);
            }

            if (Schema::hasTable('pembayaran') && Schema::hasColumn('pembayaran', 'order_id')) {
                $payload = [];

                if (Schema::hasColumn('pembayaran', 'id_tagihan')) {
                    $payload['id_tagihan'] = $idTagihan;
                }
                if (Schema::hasColumn('pembayaran', 'order_id')) {
                    $payload['order_id'] = $orderId;
                }
                if (Schema::hasColumn('pembayaran', 'metode_pembayaran')) {
                    $payload['metode_pembayaran'] = $paymentType !== '' ? $paymentType : 'midtrans';
                } elseif (Schema::hasColumn('pembayaran', 'metode')) {
                    $payload['metode'] = $paymentType !== '' ? $paymentType : 'midtrans';
                }
                if (Schema::hasColumn('pembayaran', 'jumlah_bayar')) {
                    $payload['jumlah_bayar'] = $grossAmount;
                } elseif (Schema::hasColumn('pembayaran', 'nominal')) {
                    $payload['nominal'] = $grossAmount;
                }
                if (Schema::hasColumn('pembayaran', 'status_pembayaran')) {
                    $payload['status_pembayaran'] = $statusPembayaran;
                } elseif (Schema::hasColumn('pembayaran', 'status')) {
                    $payload['status'] = $statusPembayaran;
                }
                if ($isLunas) {
                    if (Schema::hasColumn('pembayaran', 'tanggal_bayar')) {
                        $payload['tanggal_bayar'] = now();
                    } elseif (Schema::hasColumn('pembayaran', 'tanggal_pembayaran')) {
                        $payload['tanggal_pembayaran'] = now();
                    } elseif (Schema::hasColumn('pembayaran', 'paid_at')) {
                        $payload['paid_at'] = now();
                    }
                }
                if (Schema::hasColumn('pembayaran', 'updated_at')) {
                    $payload['updated_at'] = now();
                }

                if (! empty($payload)) {
                    $existing = DB::table('pembayaran')->where('order_id', $orderId)->first();

                    if ($existing) {
                        DB::table('pembayaran')
                            ->where('order_id', $orderId)
                            ->update($payload);
                    } else {
                        if (Schema::hasColumn('pembayaran', 'created_at') && ! isset($payload['created_at'])) {
                            $payload['created_at'] = now();
                        }
                        DB::table('pembayaran')->insert($payload);
                    }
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

            $tagihanBulanIni = [
                'id_tagihan'  => $tagihanAktif->id_tagihan,
                'no_tagihan'  => $tagihanAktif->no_invoice,
                'periode'     => $periodeAwal ? $periodeAwal->translatedFormat('F Y') : '-',
                'status'      => $tagihanAktif->status_tagihan,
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
                ?? $trx->created_at
                ?? ($periodeAwal ? $periodeAwal->format('Y-m-d') : '-');

            return [
                'id_tagihan' => $row->id_tagihan,
                'no_tagihan' => $row->no_invoice,
                'order_id'   => $trx->order_id ?? null,
                'tanggal'    => $rawTanggal !== '-' ? substr((string) $rawTanggal, 0, 10) : '-',
                'periode'    => $teksPeriode,
                'paket'      => $row->nama_anak . ' · ' . $row->jenis_tagihan,
                'metode'     => $trx->metode_pembayaran ?? $trx->metode ?? '-',
                'nominal'    => (float) $row->jumlah_tagihan,
                'status'     => $row->status_tagihan,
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
                'detail'    => 'Mendukung pembayaran VA BCA, Mandiri, BNI, BRI, dan bank lainnya melalui Midtrans.',
            ],
            [
                'id'        => 'kartu_kredit_debit',
                'nama'      => 'Kartu Kredit/Debit',
                'deskripsi' => 'Cocok untuk pembayaran bulanan via kartu Visa / Mastercard',
                'detail'    => 'Mendukung pembayaran kartu Visa / Mastercard melalui payment gateway.',
            ],
            [
                'id'        => 'qris',
                'nama'      => 'QRIS / Pembayaran Instan',
                'deskripsi' => 'Scan kode QR dari aplikasi bank atau e-wallet',
                'detail'    => 'Mendukung GoPay, OVO, DANA, ShopeePay, dan seluruh aplikasi mobile banking berlogo QRIS.',
            ],
        ];

        return view('orangtua.pembayaran.rincian-pembayaran', compact('rincian', 'metodePembayaran'));
    }

    public function pilihBank(Request $request): View
    {
        $banks = [
            ['code' => 'seabank', 'name' => 'SeaBank'],
            ['code' => 'bca',     'name' => 'Bank BCA'],
            ['code' => 'mandiri', 'name' => 'Bank Mandiri'],
            ['code' => 'bni',     'name' => 'Bank BNI'],
            ['code' => 'bri',     'name' => 'Bank BRI'],
            ['code' => 'lainnya', 'name' => 'Bank Lainnya'],
        ];

        $selectedBank = $request->query('bank', 'bri');

        return view('orangtua.pembayaran.pilih-bank', compact('banks', 'selectedBank'));
    }

    public function instruksi(Request $request): View
    {
        $userId   = (int) auth()->id();
        $bankCode = $request->query('bank', 'bri');
        $invoice  = trim((string) $request->query('invoice', ''));

        $mapBank = [
            'seabank' => 'SeaBank',
            'bca'     => 'Bank BCA',
            'mandiri' => 'Bank Mandiri',
            'bni'     => 'Bank BNI',
            'bri'     => 'Bank BRI',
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

    // Midtrans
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

        $metode = $request->input('metode_pembayaran', 'transfer_bank');
        $bank   = $request->input('bank', 'bri');

        $enabledPayments = match ($metode) {
            'qris'               => ['qris'],
            'kartu_kredit_debit' => ['credit_card'],
            default              => in_array($bank, ['bca', 'mandiri', 'bni', 'bri'], true)
                ? [$bank . '_va']
                : ['bank_transfer'],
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

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
                'no_invoice' => $tagihan->no_invoice ?? null,
                'nominal'    => $grossAmount,
            ]);
        } catch (\Throwable $e) {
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
                'message' => 'Gagal mengecek status transaksi ke Midtrans.',
            ], 422);
        }

        $transactionStatus = (string) ($statusArr['transaction_status'] ?? '');
        $fraudStatus       = (string) ($statusArr['fraud_status'] ?? '');
        $paymentType       = (string) ($statusArr['payment_type'] ?? 'midtrans');
        $grossAmount       = (float) ($statusArr['gross_amount'] ?? 0);
        $orderId           = (string) ($statusArr['order_id'] ?? $validated['order_id']);

        $isLunas = $transactionStatus === 'settlement'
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
            $isLunas,
            $isGagal
        );

        return response()->json([
            'ok'                 => true,
            'order_id'           => $orderId,
            'transaction_status' => $transactionStatus,
            'status_tagihan'     => $statusDb,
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

        if ($idTagihan !== null) {
            $isLunas = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus !== 'challenge');

            $isGagal = in_array($transactionStatus, ['cancel', 'deny', 'expire'], true);

            $this->simpanStatusTransaksi(
                $idTagihan,
                $orderId,
                $paymentType,
                (float) $grossAmount,
                $isLunas,
                $isGagal
            );
        }

        return response()->json(['message' => 'OK']);
    }
}
