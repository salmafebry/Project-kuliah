<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lokasi;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        // Clean old data first
        Lokasi::truncate();

        // Based on official TMB/Damri route data with accurate GPS coordinates
        $data = [

            // =====================================================
            // === Koridor 1: Cibiru - Cibeureum (via Soekarno Hatta) ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. AH. Nasution',
                'titik_lokasi'  => 'Terminal Cibiru',
                'latitude'      => -6.9142,
                'longitude'     => 107.7174,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Cimincrang',
                'latitude'      => -6.9368,
                'longitude'     => 107.7008,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Soekarno Hatta (RS Al Islam)',
                'latitude'      => -6.9452,
                'longitude'     => 107.6801,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Soekarno Hatta (Metro)',
                'latitude'      => -6.9470,
                'longitude'     => 107.6620,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Soekarno Hatta (LPKIA)',
                'latitude'      => -6.9505,
                'longitude'     => 107.6478,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Simpang Soekarno Hatta - Kopo',
                'latitude'      => -6.9525,
                'longitude'     => 107.6182,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Soekarno Hatta (Caringin)',
                'latitude'      => -6.9504,
                'longitude'     => 107.5998,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Jend. Sudirman',
                'titik_lokasi'  => 'Jend. Sudirman (Holis)',
                'latitude'      => -6.9310,
                'longitude'     => 107.5800,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Rajawali Barat',
                'titik_lokasi'  => 'Rajawali Barat',
                'latitude'      => -6.9195,
                'longitude'     => 107.5745,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Elang Raya',
                'titik_lokasi'  => 'Terminal Cibeureum (Elang)',
                'latitude'      => -6.9128,
                'longitude'     => 107.5699,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Koridor 2: Cicaheum - Cibeureum ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Jend. Ahmad Yani',
                'titik_lokasi'  => 'Terminal Cicaheum',
                'latitude'      => -6.9014,
                'longitude'     => 107.6559,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. H. Ibrahim Adjie',
                'titik_lokasi'  => 'H. Ibrahim Adjie (Kiaracondong)',
                'latitude'      => -6.9248,
                'longitude'     => 107.6499,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Jakarta',
                'titik_lokasi'  => 'Jl. Jakarta (Kiara Artha)',
                'latitude'      => -6.9362,
                'longitude'     => 107.6440,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Kembang Sepatu',
                'titik_lokasi'  => 'Kembang Sepatu',
                'latitude'      => -6.9350,
                'longitude'     => 107.6360,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Samoja',
                'titik_lokasi'  => 'Samoja',
                'latitude'      => -6.9310,
                'longitude'     => 107.6285,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Asia Afrika',
                'titik_lokasi'  => 'Asia Afrika (Alun-Alun)',
                'latitude'      => -6.9218,
                'longitude'     => 107.6052,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Jend. Sudirman',
                'titik_lokasi'  => 'Jend. Sudirman (Pusat)',
                'latitude'      => -6.9198,
                'longitude'     => 107.5985,
                'status'        => 'Aktif',
            ],
            // Rute balik Koridor 2
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Otto Iskandardinata',
                'titik_lokasi'  => 'Otto Iskandardinata',
                'latitude'      => -6.9225,
                'longitude'     => 107.6098,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Stasiun Timur',
                'titik_lokasi'  => 'Stasiun Timur (Cikudapateuh)',
                'latitude'      => -6.9209,
                'longitude'     => 107.6120,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Perintis Kemerdekaan',
                'titik_lokasi'  => 'Perintis Kemerdekaan',
                'latitude'      => -6.9173,
                'longitude'     => 107.6142,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Braga',
                'titik_lokasi'  => 'Braga',
                'latitude'      => -6.9148,
                'longitude'     => 107.6087,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Lembong',
                'titik_lokasi'  => 'Lembong',
                'latitude'      => -6.9140,
                'longitude'     => 107.6059,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Veteran',
                'titik_lokasi'  => 'Veteran',
                'latitude'      => -6.9101,
                'longitude'     => 107.6090,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Kebon Jati',
                'titik_lokasi'  => 'Kebon Jati',
                'latitude'      => -6.9172,
                'longitude'     => 107.5891,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Suniaraja',
                'titik_lokasi'  => 'Suniaraja',
                'latitude'      => -6.9190,
                'longitude'     => 107.5866,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Rajawali Timur',
                'titik_lokasi'  => 'Rajawali Timur',
                'latitude'      => -6.9175,
                'longitude'     => 107.5770,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Koridor 3: Cicaheum - Sarijadi ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. P.H.H. Mustofa',
                'titik_lokasi'  => 'P.H.H. Mustofa',
                'latitude'      => -6.9042,
                'longitude'     => 107.6460,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Surapati',
                'titik_lokasi'  => 'Surapati',
                'latitude'      => -6.8987,
                'longitude'     => 107.6315,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Cikapayang',
                'titik_lokasi'  => 'Cikapayang',
                'latitude'      => -6.8942,
                'longitude'     => 107.6198,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Dr. Djunjunan',
                'titik_lokasi'  => 'Dr. Djunjunan (Pasteur)',
                'latitude'      => -6.8892,
                'longitude'     => 107.5996,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Surya Sumantri',
                'titik_lokasi'  => 'Surya Sumantri',
                'latitude'      => -6.8842,
                'longitude'     => 107.5930,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Lemahneundeut',
                'titik_lokasi'  => 'Lemahneundeut',
                'latitude'      => -6.8786,
                'longitude'     => 107.5870,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Sarimanah',
                'titik_lokasi'  => 'Shelter Sarijadi (Sarimanis)',
                'latitude'      => -6.8705,
                'longitude'     => 107.5840,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Koridor 4: Simpang Antapani - Leuwipanjang ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Terusan Jakarta',
                'titik_lokasi'  => 'Simpang Antapani',
                'latitude'      => -6.9018,
                'longitude'     => 107.6690,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Laswi',
                'titik_lokasi'  => 'Laswi',
                'latitude'      => -6.9215,
                'longitude'     => 107.6420,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Pelajar Pejuang 45',
                'titik_lokasi'  => 'Pelajar Pejuang 45',
                'latitude'      => -6.9290,
                'longitude'     => 107.6302,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. BKR',
                'titik_lokasi'  => 'BKR',
                'latitude'      => -6.9350,
                'longitude'     => 107.6220,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Peta',
                'titik_lokasi'  => 'Peta',
                'latitude'      => -6.9391,
                'longitude'     => 107.6105,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Raya Kopo',
                'titik_lokasi'  => 'Raya Kopo',
                'latitude'      => -6.9489,
                'longitude'     => 107.6030,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Soekarno Hatta',
                'titik_lokasi'  => 'Terminal Leuwi Panjang',
                'latitude'      => -6.9604,
                'longitude'     => 107.5850,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Koridor 5: Stasiun Hall - Terminal Antapani ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Kebon Kawung',
                'titik_lokasi'  => 'Stasiun Hall Bandung',
                'latitude'      => -6.9133,
                'longitude'     => 107.5897,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. L.L.R.E. Martadinata',
                'titik_lokasi'  => 'L.L.R.E. Martadinata (Riau)',
                'latitude'      => -6.9071,
                'longitude'     => 107.6120,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Merdeka',
                'titik_lokasi'  => 'Merdeka',
                'latitude'      => -6.9101,
                'longitude'     => 107.6060,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Tamblong',
                'titik_lokasi'  => 'Tamblong',
                'latitude'      => -6.9162,
                'longitude'     => 107.6075,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Terusan Jakarta',
                'titik_lokasi'  => 'Terminal Antapani',
                'latitude'      => -6.9004,
                'longitude'     => 107.6684,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Feeder 1: Stasiun Hall - Gunung Batu ===
            // =====================================================
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Wastukencana',
                'titik_lokasi'  => 'Wastukencana',
                'latitude'      => -6.9087,
                'longitude'     => 107.5990,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Pajajaran',
                'titik_lokasi'  => 'Pajajaran',
                'latitude'      => -6.9025,
                'longitude'     => 107.5958,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Cihampelas',
                'titik_lokasi'  => 'Cihampelas',
                'latitude'      => -6.8972,
                'longitude'     => 107.5990,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. DR. Abdul Rivai',
                'titik_lokasi'  => 'DR. Abdul Rivai',
                'latitude'      => -6.8898,
                'longitude'     => 107.5996,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Dr. Otten',
                'titik_lokasi'  => 'Dr. Otten',
                'latitude'      => -6.8860,
                'longitude'     => 107.5985,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Pasteur',
                'titik_lokasi'  => 'Pasteur',
                'latitude'      => -6.8870,
                'longitude'     => 107.5950,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Sukaraja II',
                'titik_lokasi'  => 'Sukaraja II',
                'latitude'      => -6.8838,
                'longitude'     => 107.5921,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Gunung Batu',
                'titik_lokasi'  => 'Gunung Batu',
                'latitude'      => -6.8798,
                'longitude'     => 107.5878,
                'status'        => 'Aktif',
            ],

            // =====================================================
            // === Feeder 2: Summarecon Mall - Cibeureum ===
            // =====================================================
            [
                'area'          => 'Kab. Bandung',
                'nama_jalan'    => 'Jl. Grand Bulevar',
                'titik_lokasi'  => 'Summarecon Mall Bandung',
                'latitude'      => -6.9598,
                'longitude'     => 107.7512,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Gedebage Raya',
                'titik_lokasi'  => 'Gedebage Raya',
                'latitude'      => -6.9540,
                'longitude'     => 107.7290,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Gedebage Selatan',
                'titik_lokasi'  => 'Gedebage Selatan',
                'latitude'      => -6.9580,
                'longitude'     => 107.7100,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Bulevar Barat',
                'titik_lokasi'  => 'Bulevar Barat',
                'latitude'      => -6.9562,
                'longitude'     => 107.7480,
                'status'        => 'Aktif',
            ],
            [
                'area'          => 'Kota Bandung',
                'nama_jalan'    => 'Jl. Magna Raya',
                'titik_lokasi'  => 'Magna Raya',
                'latitude'      => -6.9560,
                'longitude'     => 107.7350,
                'status'        => 'Aktif',
            ],
        ];

        foreach ($data as $item) {
            Lokasi::create($item);
        }
    }
}
