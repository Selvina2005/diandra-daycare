<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MidtransController extends Controller
{
    public function createTransaction(Request $request)
    {
        $validated = $request->validate([
            'order_id'     => ['required', 'string'],
            'gross_amount' => ['required', 'numeric', 'min:1'],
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

        return response()->json([
            'token'        => $response->json('token'),
            'redirect_url' => $response->json('redirect_url'),
        ]);
    }
}