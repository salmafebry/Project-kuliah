<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bus;

class BusSeeder extends Seeder
{
    public function run()
    {
        // Clean old data first
        Bus::truncate();

        // Data based on official Damri/TMB source
        $data = [
            // Koridor 1: Cibiru - Cibeureum
            [
                'nomor_kode_bus' => '01',
                'nama_bus' => 'Koridor 1: Cibiru - Cibeureum',
                'jam_operasional' => '05:30 - 16:30',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Terminal Cibiru',
                'nama_terminal_2' => 'Terminal Cibeureum (Elang)',
                'rute_terminal_1' => 'Terminal Cibiru - Cimincrang - Soekarno Hatta (RS Al Islam) - Soekarno Hatta (Metro) - Soekarno Hatta (LPKIA) - Simpang Soekarno Hatta - Kopo - Soekarno Hatta (Caringin) - Jend. Sudirman (Holis) - Rajawali Barat - Terminal Cibeureum (Elang)',
                'rute_terminal_2' => 'Terminal Cibeureum (Elang) - Rajawali Barat - Jend. Sudirman (Holis) - Soekarno Hatta (Caringin) - Simpang Soekarno Hatta - Kopo - Soekarno Hatta (LPKIA) - Soekarno Hatta (Metro) - Soekarno Hatta (RS Al Islam) - Cimincrang - Terminal Cibiru'
            ],
            // Koridor 2: Cicaheum - Cibeureum
            [
                'nomor_kode_bus' => '02',
                'nama_bus' => 'Koridor 2: Cicaheum - Cibeureum',
                'jam_operasional' => '05:30 - 17:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Terminal Cicaheum',
                'nama_terminal_2' => 'Terminal Cibeureum (Elang)',
                'rute_terminal_1' => 'Terminal Cicaheum - H. Ibrahim Adjie (Kiaracondong) - Jl. Jakarta (Kiara Artha) - Kembang Sepatu - Samoja - Asia Afrika (Alun-Alun) - Jend. Sudirman (Pusat) - Rajawali Barat - Terminal Cibeureum (Elang)',
                'rute_terminal_2' => 'Terminal Cibeureum (Elang) - Rajawali Timur - Kebon Jati - Suniaraja - Otto Iskandardinata - Stasiun Timur (Cikudapateuh) - Perintis Kemerdekaan - Braga - Lembong - Veteran - Terminal Cicaheum'
            ],
            // Koridor 3: Cicaheum - Sarijadi
            [
                'nomor_kode_bus' => '03',
                'nama_bus' => 'Koridor 3: Cicaheum - Sarijadi',
                'jam_operasional' => '05:00 - 16:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Terminal Cicaheum',
                'nama_terminal_2' => 'Shelter Sarijadi (Sarimanis)',
                'rute_terminal_1' => 'Terminal Cicaheum - P.H.H. Mustofa - Surapati - Cikapayang - Dr. Djunjunan (Pasteur) - Surya Sumantri - Lemahneundeut - Shelter Sarijadi (Sarimanis)',
                'rute_terminal_2' => 'Shelter Sarijadi (Sarimanis) - Lemahneundeut - Surya Sumantri - Dr. Djunjunan (Pasteur) - Cikapayang - Surapati - P.H.H. Mustofa - Terminal Cicaheum'
            ],
            // Koridor 4: Simpang Antapani - Leuwipanjang
            [
                'nomor_kode_bus' => '04',
                'nama_bus' => 'Koridor 4: Simpang Antapani - Leuwipanjang',
                'jam_operasional' => '05:30 - 15:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Simpang Antapani',
                'nama_terminal_2' => 'Terminal Leuwi Panjang',
                'rute_terminal_1' => 'Simpang Antapani - Laswi - Pelajar Pejuang 45 - BKR - Peta - Raya Kopo - Terminal Leuwi Panjang',
                'rute_terminal_2' => 'Terminal Leuwi Panjang - Raya Kopo - Peta - BKR - Pelajar Pejuang 45 - Laswi - Simpang Antapani'
            ],
            // Koridor 5: Stasiun Hall - Terminal Antapani
            [
                'nomor_kode_bus' => '05',
                'nama_bus' => 'Koridor 5: Stasiun Hall - Terminal Antapani',
                'jam_operasional' => '05:30 - 16:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Stasiun Hall Bandung',
                'nama_terminal_2' => 'Terminal Antapani',
                'rute_terminal_1' => 'Stasiun Hall Bandung - L.L.R.E. Martadinata (Riau) - Merdeka - Lembong - Tamblong - Asia Afrika (Alun-Alun) - Jend. Sudirman (Pusat) - Kebon Jati - Suniaraja - Terminal Antapani',
                'rute_terminal_2' => 'Terminal Antapani - Suniaraja - Otto Iskandardinata - Stasiun Timur (Cikudapateuh) - Perintis Kemerdekaan - Braga - Lembong - Veteran - Stasiun Hall Bandung'
            ],
            // Feeder 1: Stasiun Hall - Gunung Batu
            [
                'nomor_kode_bus' => 'F1',
                'nama_bus' => 'Feeder 1: Stasiun Hall - Gunung Batu',
                'jam_operasional' => '06:00 - 15:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Stasiun Hall Bandung',
                'nama_terminal_2' => 'Gunung Batu',
                'rute_terminal_1' => 'Stasiun Hall Bandung - Wastukencana - Pajajaran - Cihampelas - DR. Abdul Rivai - Dr. Otten - Pasteur - Dr. Djunjunan (Pasteur) - Sukaraja II - Gunung Batu',
                'rute_terminal_2' => 'Gunung Batu - Sukaraja II - Dr. Djunjunan (Pasteur) - Pasteur - Cihampelas - Wastukencana - Pajajaran - Kebon Jati - Suniaraja - Stasiun Hall Bandung'
            ],
            // Feeder 2: Summarecon Mall - Cibeureum
            [
                'nomor_kode_bus' => 'F2',
                'nama_bus' => 'Feeder 2: Summarecon Mall - Cibeureum',
                'jam_operasional' => '06:30 - 15:00',
                'status' => 'Aktif',
                'nama_terminal_1' => 'Summarecon Mall Bandung',
                'nama_terminal_2' => 'Terminal Cibeureum (Elang)',
                'rute_terminal_1' => 'Summarecon Mall Bandung - Bulevar Barat - Gedebage Raya - Gedebage Selatan - Soekarno Hatta (RS Al Islam) - Jend. Sudirman (Pusat) - Rajawali Barat - Terminal Cibeureum (Elang)',
                'rute_terminal_2' => 'Terminal Cibeureum (Elang) - Rajawali Barat - Jend. Sudirman (Pusat) - Soekarno Hatta (RS Al Islam) - Gedebage Selatan - Magna Raya - Bulevar Barat - Summarecon Mall Bandung'
            ],
        ];

        foreach ($data as $item) {
            Bus::create($item);
        }
    }
}
