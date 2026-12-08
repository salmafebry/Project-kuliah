<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RiwayatTransaksi;

class RiwayatTransaksiSeeder extends Seeder
{
    public function run()
    {
        // Clear all existing transaction history
        RiwayatTransaksi::truncate();

        // Seed with TMB-relevant sample data
        $data = [
            [
                'bus' => 'Koridor 1: Cibiru - Cibeureum',
                'jam' => '06:00',
                'id_user' => '20260513-A',
                'titik_berangkat' => 'Terminal Cibiru',
                'titik_tujuan' => 'Metro Indah Mall',
                'jarak' => '5,2 km',
                'cuan_supir' => 'Rp4,000',
                'penumpang_bayar' => 'Rp4,900',
            ],
            [
                'bus' => 'Koridor 2: Cicaheum - Cibeureum',
                'jam' => '07:15',
                'id_user' => '20260513-B',
                'titik_berangkat' => 'Terminal Cicaheum',
                'titik_tujuan' => 'Stasiun Hall Bandung',
                'jarak' => '6,8 km',
                'cuan_supir' => 'Rp4,000',
                'penumpang_bayar' => 'Rp4,900',
            ],
            [
                'bus' => 'Koridor 3: Cicaheum - Sarijadi',
                'jam' => '08:30',
                'id_user' => '20260513-C',
                'titik_berangkat' => 'Terminal Cicaheum',
                'titik_tujuan' => 'Shelter Sarijadi',
                'jarak' => '9,3 km',
                'cuan_supir' => 'Rp4,000',
                'penumpang_bayar' => 'Rp4,900',
            ],
        ];

        foreach ($data as $item) {
            RiwayatTransaksi::create($item);
        }
    }
}
