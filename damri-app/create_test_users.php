<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Create Admin
$admin = User::firstOrCreate(
    ['email' => 'admin@transmetro.id'],
    [
        'name' => 'Admin User',
        'password' => Hash::make('password'),
        'role' => 'admin'
    ]
);
echo "Admin created: admin@transmetro.id / password\n";

// Create Driver
$driver = User::firstOrCreate(
    ['email' => 'driver@transmetro.id'],
    [
        'name' => 'Driver User',
        'password' => Hash::make('password'),
        'role' => 'driver'
    ]
);
echo "Driver created: driver@transmetro.id / password\n";
