<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['bus' => 'Margahayu - Ledeng', 'jam' => '5:30', 'id_user' => '20260115-A', 'titik_berangkat' => 'Terminal Rancabolang', 'titik_tujuan' => 'Pasar Rancabolang', 'jarak' => 0.9, 'cuan_supir' => 2000, 'penumpang_bayar' => 3000],
            ['bus' => 'Riung Dago', 'jam' => '5:35', 'id_user' => '20260117-A', 'titik_berangkat' => 'Pasar Rancabolang', 'titik_tujuan' => 'MIM Soekarno Hatta', 'jarak' => 1.9, 'cuan_supir' => 2000, 'penumpang_bayar' => 3000],
            ['bus' => 'Margahayu - Ledeng', 'jam' => '5:45', 'id_user' => '20260115-B', 'titik_berangkat' => 'Pasar Rancabolang', 'titik_tujuan' => 'SMKN 7 Bandung', 'jarak' => 1.5, 'cuan_supir' => 2000, 'penumpang_bayar' => 3000],
            ['bus' => 'Margahayu - Ledeng', 'jam' => '6:00', 'id_user' => '20260115-F', 'titik_berangkat' => 'Pasar Rancabolang', 'titik_tujuan' => 'Dinas Ketenagakerjaan', 'jarak' => 3.1, 'cuan_supir' => 3000, 'penumpang_bayar' => 4000],
            ['bus' => 'Margahayu - Ledeng', 'jam' => '6:10', 'id_user' => '20260201-A', 'titik_berangkat' => 'Pasar Rancabolang', 'titik_tujuan' => 'RS. Elizabeth', 'jarak' => 4.0, 'cuan_supir' => 3000, 'penumpang_bayar' => 4000],
            ['bus' => 'Riung Dago', 'jam' => '6:07', 'id_user' => '20260201-G', 'titik_berangkat' => 'MIM Soekarno Hatta', 'titik_tujuan' => 'UNINUS', 'jarak' => 3.0, 'cuan_supir' => 3000, 'penumpang_bayar' => 4000],
            ['bus' => 'Margahayu - Ledeng', 'jam' => '6:14', 'id_user' => '20260201-B', 'titik_berangkat' => 'UNINUS', 'titik_tujuan' => 'Borma Kiaracondong', 'jarak' => 3.5, 'cuan_supir' => 3000, 'penumpang_bayar' => 4000],
            ['bus' => 'Riung Dago', 'jam' => '6:25', 'id_user' => '20260321-A', 'titik_berangkat' => 'Borma Kiaracondong', 'titik_tujuan' => 'Apotek K24 Ibrahim Adjie', 'jarak' => 3.1, 'cuan_supir' => 3000, 'penumpang_bayar' => 4000],
            ['bus' => 'Riung Dago', 'jam' => '6:35', 'id_user' => '20260311-B', 'titik_berangkat' => 'Borma Kiaracondong', 'titik_tujuan' => 'PT Daese Garmin', 'jarak' => 5.2, 'cuan_supir' => 5000, 'penumpang_bayar' => 6000],
            ['bus' => 'Riung Dago', 'jam' => '6:48', 'id_user' => '20260311-D', 'titik_berangkat' => 'MIM Soekarno Hatta', 'titik_tujuan' => 'Graha Pos Jl. Banda', 'jarak' => 12.0, 'cuan_supir' => 7000, 'penumpang_bayar' => 8000],
        ];

        foreach ($data as $item) {
            \App\Models\Transaksi::create($item);
        }
    }
}
