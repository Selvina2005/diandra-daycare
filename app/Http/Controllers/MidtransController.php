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
            'order_id'          => ['required', 'string', 'max:100'],
            'gross_amount'      => ['required', 'numeric', 'min:1'],
            'id_tagihan'        => ['nullable', 'integer'],
            'no_invoice'        => ['nullable', 'string', 'max:100'],
            'metode_pembayaran' => ['nullable', 'string', 'max:50'],
            'bank'              => ['nullable', 'string', 'max:30'],
            'customer'          => ['nullable', 'array'],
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

        $grossAmount = (int) round($validated['gross_amount']);

        $payload = [
            'transaction_details' => [
                'order_id'     => $validated['order_id'],
                'gross_amount' => $grossAmount,
            ],
        ];

        if (!empty($validated['customer'])) {
            $payload['customer_details'] = $validated['customer'];
        }

        // Arahkan kanal pembayaran sesuai pilihan di rincian-pembayaran
        $metode = $validated['metode_pembayaran'] ?? null;
        $bank   = strtolower((string) ($validated['bank'] ?? ''));

        if ($metode === 'transfer_bank') {
            $bankMap = [
                'bca'     => 'bca_va',
                'bni'     => 'bni_va',
                'bri'     => 'bri_va',
                'mandiri' => 'echannel',
                'permata' => 'permata_va',
                'cimb'    => 'cimb_va',
            ];

            if (isset($bankMap[$bank])) {
                $payload['enabled_payments'] = [$bankMap[$bank]];
            } else {
                $payload['enabled_payments'] = ['bca_va', 'bni_va', 'bri_va', 'echannel', 'permata_va', 'cimb_va'];
            }
        } elseif ($metode === 'kartu_kredit_debit') {
            $payload['enabled_payments'] = ['credit_card'];
        } elseif ($metode === 'qris') {
            $payload['enabled_payments'] = ['qris', 'gopay', 'shopeepay'];
        }

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->post($url, $payload);

        if ($response->failed()) {
            return response()->json($response->json(), $response->status());
        }

        $idTagihan = $validated['id_tagihan'] ?? null;
        if (!$idTagihan && !empty($validated['no_invoice'])) {
            $idTagihan = Tagihan::where('no_invoice', $validated['no_invoice'])->value('id_tagihan');
        }

        if (!empty($idTagihan)) {
            $now      = now();
            $existing = DB::table('pembayaran')->where('order_id', $validated['order_id'])->first();

            if ($existing) {
                DB::table('pembayaran')
                    ->where('order_id', $validated['order_id'])
                    ->update([
                        'id_tagihan'        => $idTagihan,
                        'jumlah_bayar'      => $grossAmount,
                        'metode_pembayaran' => $bank ?: $existing->metode_pembayaran,
                        'status_pembayaran' => $existing->status_pembayaran === 'lunas' ? 'lunas' : 'pending',
                        'updated_at'        => $now,
                    ]);
            } else {
                DB::table('pembayaran')->insert([
                    'id_tagihan'        => $idTagihan,
                    'order_id'          => $validated['order_id'],
                    'jumlah_bayar'      => $grossAmount,
                    'metode_pembayaran' => $bank ?: $metode,
                    'status_pembayaran' => 'pending',
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);
            }
        }

        $snapToken = $response->json('token');

        return response()->json([
            'token'        => $snapToken,
            'snap_token'   => $snapToken,
            'order_id'     => $validated['order_id'],
            'no_invoice'   => $validated['no_invoice'] ?? null,
            'redirect_url' => $response->json('redirect_url'),
        ]);
    }

    public function handleNotification(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        if (empty($serverKey)) {
            return response()->json(['message' => 'Server key not configured'], 500);
        }

        $orderId      = (string) $request->input('order_id');
        $statusCode   = (string) $request->input('status_code');
        $grossAmount  = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');
        $txStatus     = (string) $request->input('transaction_status');
        $fraudStatus  = (string) $request->input('fraud_status');
        $paymentType  = (string) $request->input('payment_type');

        if ($orderId === '' || $signatureKey === '') {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (!hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $mappedStatus = $this->mapTransactionStatus($txStatus, $fraudStatus);

        $this->sinkronStatusPembayaran(
            $orderId,
            $mappedStatus,
            $paymentType,
            (int) round((float) $grossAmount)
        );

        return response()->json(['message' => 'OK']);
    }

    public function verifyStatus(Request $request)
    {
        $validated = $request->validate([
            'order_id' => ['required', 'string', 'max:100'],
        ]);

        $serverKey    = config('midtrans.server_key');
        $isProduction = (bool) config('midtrans.is_production', false);

        if (empty($serverKey)) {
            return response()->json([
                'message' => 'MIDTRANS_SERVER_KEY belum terbaca.',
            ], 500);
        }

        $baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(20)
            ->get("{$baseUrl}/v2/{$validated['order_id']}/status");

        if ($response->failed()) {
            return response()->json($response->json(), $response->status());
        }

        $data        = $response->json();
        $txStatus    = (string) ($data['transaction_status'] ?? '');
        $fraudStatus = (string) ($data['fraud_status'] ?? '');
        $paymentType = (string) ($data['payment_type'] ?? '');
        $grossAmount = (int) round((float) ($data['gross_amount'] ?? 0));

        $mappedStatus = $this->mapTransactionStatus($txStatus, $fraudStatus);

        $this->sinkronStatusPembayaran(
            $validated['order_id'],
            $mappedStatus,
            $paymentType,
            $grossAmount
        );

        return response()->json([
            'order_id' => $validated['order_id'],
            'status'   => $mappedStatus,
        ]);
    }

    private function mapTransactionStatus(string $txStatus, string $fraudStatus): string
    {
        return match ($txStatus) {
            'capture'        => ($fraudStatus === 'challenge') ? 'pending' : 'lunas',
            'settlement'     => 'lunas',
            'pending'        => 'pending',
            'expire'         => 'expired',
            'cancel', 'deny' => 'gagal',
            default          => 'pending',
        };
    }

    private function sinkronStatusPembayaran(string $orderId, string $status, string $paymentType, int $grossAmount): void
    {
        DB::transaction(function () use ($orderId, $status, $paymentType, $grossAmount) {
            $pembayaran = DB::table('pembayaran')->where('order_id', $orderId)->first();

            // Cegah notifikasi lama/out-of-order menurunkan status yang sudah lunas
            $finalStatus = ($pembayaran && $pembayaran->status_pembayaran === 'lunas' && $status !== 'lunas')
                ? 'lunas'
                : $status;

            if ($pembayaran) {
                DB::table('pembayaran')
                    ->where('order_id', $orderId)
                    ->update([
                        'status_pembayaran' => $finalStatus,
                        'metode_pembayaran' => $paymentType ?: $pembayaran->metode_pembayaran,
                        'tanggal_bayar'     => $finalStatus === 'lunas'
                            ? ($pembayaran->tanggal_bayar ?? now())
                            : $pembayaran->tanggal_bayar,
                        'updated_at'        => now(),
                    ]);
            }

            $tagihan = null;
            if ($pembayaran && !empty($pembayaran->id_tagihan)) {
                $tagihan = Tagihan::where('id_tagihan', $pembayaran->id_tagihan)->first();
            }
            if (!$tagihan) {
                $tagihan = Tagihan::where('no_invoice', $orderId)->first();
            }

            if ($tagihan && $finalStatus === 'lunas' && $tagihan->status_tagihan !== 'Lunas') {
                $tagihan->update(['status_tagihan' => 'Lunas']);

                if (!$pembayaran) {
                    $now = now();
                    DB::table('pembayaran')->insert([
                        'id_tagihan'        => $tagihan->id_tagihan,
                        'order_id'          => $orderId,
                        'jumlah_bayar'      => $grossAmount ?: (int) $tagihan->jumlah_tagihan,
                        'metode_pembayaran' => $paymentType,
                        'status_pembayaran' => 'lunas',
                        'tanggal_bayar'     => $now,
                        'created_at'        => $now,
                        'updated_at'        => $now,
                    ]);
                }
            }
        });
    }
}