<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TripayService
{
    private $apiKey;
    private $privateKey;
    private $merchantCode;
    private $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.tripay.api_key');
        $this->privateKey = config('services.tripay.private_key');
        $this->merchantCode = config('services.tripay.merchant_code');

        $isProduction = config('services.tripay.is_production');
        $this->baseUrl = $isProduction
            ? 'https://tripay.co.id/api'
            : 'https://tripay.co.id/api-sandbox';
    }

    /**
     * Create a QRIS Transaction
     */
    public function createQRISTransaction($params)
    {
        $merchantRef = $params['merchant_ref'] ?? 'REF-' . time();
        $amount = $params['amount'];

        $signature = hash_hmac('sha256', $this->merchantCode . $merchantRef . $amount, $this->privateKey);

        $payload = [
            'method' => 'QRIS2', // Updated to match active channel
            'merchant_ref' => $merchantRef,
            'amount' => $amount,
            'customer_name' => $params['customer_name'] ?? 'Penumpang Bus',
            'customer_email' => $params['customer_email'] ?? 'customer@example.com',
            'customer_phone' => $params['customer_phone'] ?? '081234567890',
            'order_items' => [
                [
                    'sku' => 'BUS-TRIP',
                    'name' => 'Perjalanan Bus: ' . ($params['route'] ?? 'Bdg'),
                    'price' => $amount,
                    'quantity' => 1,
                ]
            ],
            'return_url' => route('passenger.receipt', ['id' => $params['temp_id'] ?? 0]),
            'expired_time' => (time() + (24 * 60 * 60)), // 24 hours
            'signature' => $signature,
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey
            ])->post($this->baseUrl . '/transaction/create', $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()['data']
                ];
            }

            Log::error('Tripay Create Transaction Error: ' . $response->body());
            return [
                'success' => false,
                'message' => $response->json()['message'] ?? 'Gagal membuat transaksi ke Tripay'
            ];

        } catch (\Exception $e) {
            Log::error('Tripay Service Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Terjadi kesalahan sistem saat menghubungi Tripay'
            ];
        }
    }
}
