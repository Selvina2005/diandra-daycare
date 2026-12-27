<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MidtransController extends Controller
{
    public function createTransaction(Request $request)
    {
        $validated = $request->validate([
            'order_id'     => ['required', 'string'],
            'gross_amount' => ['required', 'numeric', 'min:1'],
            'id_tagihan'   => ['nullable', 'integer'],
            'customer'     => ['nullable', 'array'],
        ]);

        $serverKey    = config('midtrans.server_key');
        $isProduction = (bool) config('midtrans.is_production', false);

        if (empty($serverKey)) {
            return response()->json([
                'message' => 'MIDTRANS_SERVER_KEY belum terbaca. Cek .env lalu jalankan php artisan config:clear.',
            ], 500);
        }

        $url = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id'     => $validated['order_id'],
                'gross_amount' => (int) round($validated['gross_amount']),
            ],
        ];

        if (!empty($validated['customer'])) {
            $payload['customer_details'] = $validated['customer'];
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($url, $payload);

        if ($response->failed()) {
            return response()->json($response->json(), $response->status());
        }

        // Catat transaksi awal di tabel pembayaran (jika id_tagihan dikirim)
        if (!empty($validated['id_tagihan'])) {
            DB::table('pembayaran')->updateOrInsert(
                ['order_id' => $validated['order_id']],
                [
                    'id_tagihan'        => $validated['id_tagihan'],
                    'jumlah_bayar'      => (int) round($validated['gross_amount']),
                    'status_pembayaran' => 'pending',
                    'updated_at'        => now(),
                    'created_at'        => now(),
                ]
            );
        }

        return response()->json([
            'token'        => $response->json('token'),
            'redirect_url' => $response->json('redirect_url'),
        ]);
    }

    public function handleNotification(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        $orderId       = (string) $request->input('order_id');
        $statusCode    = (string) $request->input('status_code');
        $grossAmount   = (string) $request->input('gross_amount');
        $signatureKey  = (string) $request->input('signature_key');
        $txStatus      = (string) $request->input('transaction_status');
        $fraudStatus   = (string) $request->input('fraud_status');
        $paymentType   = (string) $request->input('payment_type');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $mappedStatus = match ($txStatus) {
            'capture' => ($fraudStatus === 'challenge') ? 'pending' : 'lunas',
            'settlement' => 'lunas',
            'pending' => 'pending',
            'expire' => 'expired',
            'cancel', 'deny' => 'gagal',
            default => 'pending',
        };

        $this->sinkronStatusPembayaran($orderId, $mappedStatus, $paymentType, (int) round((float) $grossAmount));

        return response()->json(['message' => 'OK']);
    }

    public function verifyStatus(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string'],
        ]);

        $serverKey    = config('midtrans.server_key');
        $isProduction = (bool) config('midtrans.is_production', false);

        $baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->get("{$baseUrl}/v2/{$validated['order_id']}/status");

        if ($response->failed()) {
            return response()->json($response->json(), $response->status());
        }

        $data        = $response->json();
        $txStatus    = (string) ($data['transaction_status'] ?? '');
        $fraudStatus = (string) ($data['fraud_status'] ?? '');
        $paymentType = (string) ($data['payment_type'] ?? '');
        $grossAmount = (int) round((float) ($data['gross_amount'] ?? 0));

        $mappedStatus = match ($txStatus) {
            'capture' => ($fraudStatus === 'challenge') ? 'pending' : 'lunas',
            'settlement' => 'lunas',
            'pending' => 'pending',
            'expire' => 'expired',
            'cancel', 'deny' => 'gagal',
            default => 'pending',
        };

        $this->sinkronStatusPembayaran($validated['order_id'], $mappedStatus, $paymentType, $grossAmount);

        return response()->json([
            'order_id' => $validated['order_id'],
            'status'   => $mappedStatus,
        ]);
    }

    private function sinkronStatusPembayaran(string $orderId, string $status, string $paymentType, int $grossAmount): void
    {
        DB::transaction(function () use ($orderId, $status, $paymentType, $grossAmount) {
            $pembayaran = DB::table('pembayaran')->where('order_id', $orderId)->first();

            if ($pembayaran) {
                DB::table('pembayaran')
                    ->where('order_id', $orderId)
                    ->update([
                        'status_pembayaran' => $status,
                        'metode_pembayaran' => $paymentType ?: $pembayaran->metode_pembayaran,
                        'tanggal_bayar'     => $status === 'lunas' ? now() : $pembayaran->tanggal_bayar,
                        'updated_at'        => now(),
                    ]);
            }

            // Cocokkan ke tagihan baik lewat id_tagihan maupun no_invoice
            $tagihan = null;
            if ($pembayaran && !empty($pembayaran->id_tagihan)) {
                $tagihan = Tagihan::where('id_tagihan', $pembayaran->id_tagihan)->first();
            }
            if (!$tagihan) {
                $tagihan = Tagihan::where('no_invoice', $orderId)->first();
            }

            if ($tagihan && $status === 'lunas' && $tagihan->status_tagihan !== 'Lunas') {
                $tagihan->update(['status_tagihan' => 'Lunas']);

                if (!$pembayaran) {
                    DB::table('pembayaran')->insert([
                        'id_tagihan'        => $tagihan->id_tagihan,
                        'order_id'          => $orderId,
                        'jumlah_bayar'      => $grossAmount ?: (int) $tagihan->jumlah_tagihan,
                        'metode_pembayaran' => $paymentType,
                        'status_pembayaran' => 'lunas',
                        'tanggal_bayar'     => now(),
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ]);
                }
            }
        });
    }
}