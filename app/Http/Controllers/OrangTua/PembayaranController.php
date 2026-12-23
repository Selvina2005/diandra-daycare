<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Midtrans\Config;
use Midtrans\Snap;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $pendaftaran = [
            'no_registrasi' => 'REG-2026-014',
            'nama_anak'     => 'Nayla Khaira Putri',
            'orang_tua'     => 'Bunda Rina Amelia',
            'kelompok'      => 'Toddler (2 - 3 Thn)',
            'status'        => 'Diterima', // 'Diterima' | 'Ditolak' | 'Menunggu'
        ];

        $tagihan = [
            'no_tagihan'          => 'INV-2026-001',
            'judul'               => 'Registrasi Awal & Paket Bulan Pertama',
            'status'              => 'Menunggu Pembayaran',
            'jatuh_tempo'         => '10 Desember 2026',
            'biaya_pendaftaran'   => 500000,
            'paket_bulanan_nama'  => 'Paket Bulanan Full Day',
            'paket_bulanan_jam'   => '07.00 - 17.00',
            'biaya_paket_bulanan' => 1500000,
        ];

        $tagihan['total'] = $tagihan['biaya_pendaftaran'] + $tagihan['biaya_paket_bulanan'];

        return view('orangtua.pembayaran.pembayaran', compact('pendaftaran', 'tagihan'));
    }

    public function riwayat(Request $request): View
{
    $totalTerbayar = 4950000;

    $tagihanBulanIni = [
        'periode'     => 'Desember 2026',
        'status'      => 'Menunggu Pembayaran',
        'jatuh_tempo' => '10 Desember 2026',
        'total'       => 1150000,
    ];

    $riwayat = [
        [
            'no_tagihan' => 'INV-2026-1201',
            'tanggal'    => '2026-12-03',
            'periode'    => 'Desember 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BCA',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-1101',
            'tanggal'    => '2026-11-02',
            'periode'    => 'November 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BCA',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-1004',
            'tanggal'    => '2026-10-03',
            'periode'    => 'Oktober 2026',
            'paket'      => 'Bulanan Full Day (07.00 - 17.00 WIB)',
            'metode'     => 'Transfer BSI',
            'nominal'    => 1650000,
            'status'     => 'Lunas',
        ],
        [
            'no_tagihan' => 'INV-2026-0820',
            'tanggal'    => '2026-08-04',
            'periode'    => 'Agustus 2026',
            'paket'      => 'Bulanan Half Day (07.00 - 12.30 WIB)',
            'metode'     => 'Transfer Mandiri',
            'nominal'    => 1200000,
            'status'     => 'Lunas',
        ],
    ];

    return view('orangtua.pembayaran.riwayat-pembayaran', compact('riwayat', 'totalTerbayar', 'tagihanBulanIni'));
}

public function rincian(Request $request): View
{
    $rincian = [
        'paket_nama'        => 'Regular Full Day',
        'kategori_anak'     => 'Baby',
        'biaya_pendaftaran' => 500000,
        'biaya_layanan'     => 1500000,
        'total_pembayaran'  => 2000000,
        'catatan'           => 'Alya - Regular Full Day',
    ];

    $metodePembayaran = [
        [
            'id'        => 'transfer_bank',
            'nama'      => 'Transfer Bank',
            'deskripsi' => 'Verifikasi manual oleh admin setelah unggah bukti',
            'detail'    => 'Silakan transfer ke rekening BCA / Mandiri / BSI Diandra Daycare yang akan tampil di tahap berikutnya.',
        ],
        [
            'id'        => 'kartu_kredit_debit',
            'nama'      => 'Kartu Kredit/Debit',
            'deskripsi' => 'Cocok untuk pembayaran bulanan via m-Banking / ATM',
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
    $bankCode = $request->query('bank', 'bri');
    $mapBank = [
        'seabank' => 'SeaBank',
        'bca'     => 'Bank BCA',
        'mandiri' => 'Bank Mandiri',
        'bni'     => 'Bank BNI',
        'bri'     => 'Bank BRI',
        'lainnya' => 'Bank Lainnya',
    ];

    $pembayaran = [
        'bank_nama'       => $mapBank[$bankCode] ?? 'Bank BRI',
        'no_rekening'     => '128 1238 2342 1234',
        'total_bayar'     => 3000000,
        'sisa_waktu'      => '23 jam 59 menit 29 detik',
        'jatuh_tempo'     => 'Jatuh tempo 5 Desember 2026',
        'jam_jatuh_tempo' => '23.48',
        'no_tagihan'      => 'INV-2026-001',
    ];

    return view('orangtua.pembayaran.instruksi-pembayaran', compact('pembayaran'));
}

public function berhasil(Request $request): View
{
    $nominal = (int) $request->input('nominal', 2000000);

    return view('orangtua.pembayaran.pembayaran-berhasil', compact('nominal'));
}
//midtrans
public function buatSnapToken(Request $request)
{
    Config::$serverKey    = config('midtrans.server_key');
    Config::$isProduction = (bool) config('midtrans.is_production');
    Config::$isSanitized  = (bool) config('midtrans.is_sanitized');
    Config::$is3ds        = (bool) config('midtrans.is_3ds');

    $metode = $request->input('metode_pembayaran', 'transfer_bank');
    $bank   = $request->input('bank', 'bri');

    $enabledPayments = match ($metode) {
        'qris'               => ['qris'],
        'kartu_kredit_debit' => ['credit_card'],
        default              => in_array($bank, ['bca', 'mandiri', 'bni', 'bri'], true)
            ? [$bank . '_va']
            : ['bank_transfer'],
    };

    $orderId     = 'DIANDRA-' . auth()->id() . '-' . now()->format('YmdHis');
    $grossAmount = (int) $request->input('nominal', 2000000);

    $params = [
        'transaction_details' => [
            'order_id'     => $orderId,
            'gross_amount' => $grossAmount,
        ],
        'enabled_payments' => $enabledPayments,
        'customer_details' => [
            'first_name' => auth()->user()->name ?? 'Orang Tua',
            'email'      => auth()->user()->email ?? 'orangtua@example.com',
        ],
    ];

    try {
        $snapToken = Snap::getSnapToken($params);

        return response()->json([
            'snap_token' => $snapToken,
            'order_id'   => $orderId,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Gagal membuat transaksi Midtrans: ' . $e->getMessage(),
        ], 500);
    }
}

public function callback(Request $request)
{
    $serverKey = config('midtrans.server_key');
    $hashed    = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

    if ($hashed !== $request->signature_key) {
        return response()->json(['message' => 'Invalid signature'], 403);
    }

    $status = $request->transaction_status;

    if (in_array($status, ['capture', 'settlement'], true)) {
        // TODO: Update status pembayaran di database menjadi 'lunas' berdasarkan $request->order_id
    } elseif (in_array($status, ['cancel', 'deny', 'expire'], true)) {
        // TODO: Update status pembayaran di database menjadi 'gagal' / 'kadaluarsa'
    }

    return response()->json(['message' => 'OK']);
}

}