<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Http;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$apiKey = config('services.tripay.api_key');
$baseUrl = config('services.tripay.is_production') ? 'https://tripay.co.id/api' : 'https://tripay.co.id/api-sandbox';

echo "Fetching Enabled Payment Channels...\n";

try {
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $apiKey
    ])->get($baseUrl . '/merchant/payment-channel');

    if ($response->successful()) {
        $channels = $response->json()['data'];
        foreach ($channels as $channel) {
            echo "Code: " . $channel['code'] . " | Name: " . $channel['name'] . " | Status: " . ($channel['active'] ? 'ACTIVE' : 'INACTIVE') . "\n";
        }
    } else {
        echo "Error: " . $response->body();
    }

} catch (\Exception $e) {
    echo "Exception: " . $e->getMessage();
}
