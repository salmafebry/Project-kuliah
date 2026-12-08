<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Harga;

class HargaSeeder extends Seeder
{
    public function run()
    {
        // Clean old data first
        Harga::truncate();

        // Official TMB fares from uptangkutan-bandung.id
        $data = [
            ['rentang_jarak' => 'Tarif Umum (Tunai)', 'harga' => 'Rp4,000', 'status' => 'Aktif'],
            ['rentang_jarak' => 'Tarif Pelajar (Tunai)', 'harga' => 'Rp2,000', 'status' => 'Aktif'],
            ['rentang_jarak' => 'Tarif Umum (QRIS)', 'harga' => 'Rp3,000', 'status' => 'Aktif'],
            ['rentang_jarak' => 'Tarif Pelajar (QRIS)', 'harga' => 'Rp1,000', 'status' => 'Aktif'],
        ];

        foreach ($data as $item) {
            Harga::create($item);
        }
    }
}
