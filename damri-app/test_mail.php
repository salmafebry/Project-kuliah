<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    config(['mail.mailers.smtp.password' => env('MAIL_PASSWORD')]);
    config(['mail.mailers.smtp.username' => env('MAIL_USERNAME')]);

    // Explicitly override to ensure we test the exact env values

    \Illuminate\Support\Facades\Mail::raw('Tes koneksi SMTP', function ($msg) {
        $msg->to('salmafebryatha@gmail.com')
            ->subject('Test SMTP from CLI');
    });
    echo "\n=== BERHASIL! ===\nKredensial benar, email terkirim.\n";
} catch (\Exception $e) {
    echo "\n=== GAGAL! ===\nERROR: " . $e->getMessage() . "\n";
}
