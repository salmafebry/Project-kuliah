<?php
$apiKey = 'iobbObsn39ITlpR8MmpDaiVfBNLo8pu4MFkQcVxf';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://tripay.co.id/api/merchant/payment-channel');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $apiKey]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$result = curl_exec($ch);
curl_close($ch);

$data = json_decode($result, true);
if (isset($data['data'])) {
    echo "=== Channel Aktif di Merchant T48450 ===" . PHP_EOL;
    foreach ($data['data'] as $channel) {
        $aktif = $channel['active'] ? '✓ AKTIF' : '✗ TIDAK AKTIF';
        echo $channel['code'] . ' | ' . $channel['name'] . ' | ' . $aktif . PHP_EOL;
    }
} else {
    echo "Response mentah: " . $result . PHP_EOL;
}
