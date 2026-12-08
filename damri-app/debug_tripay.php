<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$apiKey = config('services.tripay.api_key');
$privateKey = config('services.tripay.private_key');
$merchantCode = config('services.tripay.merchant_code');
$isProduction = config('services.tripay.is_production');

echo "--- Tripay Debug Info ---\n";
echo "API Key Length: " . strlen($apiKey) . "\n";
echo "API Key First 4: " . substr($apiKey, 0, 4) . "\n";
echo "Private Key First 4: " . substr($privateKey, 0, 4) . "\n";
echo "Merchant Code: " . $merchantCode . "\n";
echo "Is Production: " . ($isProduction ? 'YES' : 'NO') . "\n";

$baseUrl = $isProduction ? 'https://tripay.co.id/api' : 'https://tripay.co.id/api-sandbox';
echo "Target URL: " . $baseUrl . "/transaction/create\n";

// Test Request
$merchantRef = 'TEST-' . time();
$amount = 10000;
$signature = hash_hmac('sha256', $merchantCode . $merchantRef . $amount, $privateKey);

$payload = [
    'method' => 'QRIS2',
    'merchant_ref' => $merchantRef,
    'amount' => $amount,
    'customer_name' => 'Debug User',
    'customer_email' => 'debug@example.com',
    'customer_phone' => '081234567890',
    'order_items' => [
        [
            'sku' => 'DEBUG-ITEM',
            'name' => 'Debug Item',
            'price' => $amount,
            'quantity' => 1,
        ]
    ],
    'return_url' => 'http://localhost',
    'expired_time' => (time() + (24 * 60 * 60)),
    'signature' => $signature,
];

echo "\nSending Request...\n";

echo "\n--- Attempt 1: Standard Bearer (Previously Failed) ---\n";
try {
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $apiKey
    ])->post($baseUrl . '/transaction/create', $payload);
    echo "Status: " . $response->status() . " | " . $response->body() . "\n";
} catch (\Exception $e) {
    echo $e->getMessage();
}

echo "\n--- Attempt 2: No Bearer Prefix ---\n";
try {
    $response = Http::withHeaders([
        'Authorization' => $apiKey
    ])->post($baseUrl . '/transaction/create', $payload);
    echo "Status: " . $response->status() . " | " . $response->body() . "\n";
} catch (\Exception $e) {
    echo $e->getMessage();
}

echo "\n--- Attempt 3: API Key in Query Param (Legacy) ---\n";
try {
    $response = Http::post($baseUrl . '/transaction/create?api_key=' . $apiKey, $payload);
    echo "Status: " . $response->status() . " | " . $response->body() . "\n";
} catch (\Exception $e) {
    echo $e->getMessage();
}
