<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JarakWaktu;

class JarakWaktuSeeder extends Seeder
{
    public function run()
    {
        // Clean old data first
        JarakWaktu::truncate();

        /**
         * Data jarak & waktu antar titik berdasarkan rute TMB/DAMRI Bandung.
         * Nama titik harus SAMA PERSIS dengan titik_lokasi di tabel lokasis.
         *
         * Koridor 1 : Terminal Cibiru ↔ Terminal Cibeureum (via Soekarno Hatta)
         * Koridor 2 : Terminal Cicaheum ↔ Terminal Cibeureum (Elang)
         * Koridor 3 : Terminal Cicaheum ↔ Shelter Sarijadi
         * Koridor 4 : Simpang Antapani ↔ Terminal Leuwi Panjang
         * Koridor 5 : Stasiun Hall Bandung ↔ Terminal Antapani
         * Feeder 1  : Stasiun Hall Bandung ↔ Gunung Batu
         * Feeder 2  : Summarecon Mall Bandung ↔ Terminal Cibeureum (Elang)
         */
        $data = [

            // =====================================================
            // KORIDOR 1: Cibiru → Cibeureum (via Soekarno Hatta)
            // =====================================================
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Cimincrang',                        'jarak' => '3.5', 'waktu' => '0 Jam 10 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Soekarno Hatta (RS Al Islam)',      'jarak' => '6.2', 'waktu' => '0 Jam 18 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Soekarno Hatta (Metro)',            'jarak' => '8.1', 'waktu' => '0 Jam 24 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Soekarno Hatta (LPKIA)',            'jarak' => '10.2','waktu' => '0 Jam 30 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Simpang Soekarno Hatta - Kopo',    'jarak' => '13.5','waktu' => '0 Jam 40 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Soekarno Hatta (Caringin)',        'jarak' => '16.0','waktu' => '0 Jam 48 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Jend. Sudirman (Holis)',           'jarak' => '19.5','waktu' => '0 Jam 58 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Rajawali Barat',                   'jarak' => '22.0','waktu' => '1 Jam 5 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibiru',                    'titik_tujuan' => 'Terminal Cibeureum (Elang)',       'jarak' => '24.0','waktu' => '1 Jam 10 Menit',  'status' => 'Aktif'],
            // Balik: Cibeureum → Cibiru
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Rajawali Barat',                   'jarak' => '2.0', 'waktu' => '0 Jam 6 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Jend. Sudirman (Holis)',           'jarak' => '4.5', 'waktu' => '0 Jam 14 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Simpang Soekarno Hatta - Kopo',   'jarak' => '8.0', 'waktu' => '0 Jam 25 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Soekarno Hatta (LPKIA)',          'jarak' => '11.5','waktu' => '0 Jam 35 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Soekarno Hatta (Metro)',          'jarak' => '13.8','waktu' => '0 Jam 42 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Soekarno Hatta (RS Al Islam)',    'jarak' => '15.8','waktu' => '0 Jam 48 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Cimincrang',                      'jarak' => '18.5','waktu' => '0 Jam 56 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Terminal Cibiru',                 'jarak' => '24.0','waktu' => '1 Jam 10 Menit',  'status' => 'Aktif'],

            // =====================================================
            // KORIDOR 2: Cicaheum → Cibeureum (pergi, via Asia Afrika)
            // =====================================================
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'H. Ibrahim Adjie (Kiaracondong)', 'jarak' => '3.2', 'waktu' => '0 Jam 10 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Jl. Jakarta (Kiara Artha)',       'jarak' => '5.5', 'waktu' => '0 Jam 17 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Kembang Sepatu',                  'jarak' => '7.0', 'waktu' => '0 Jam 21 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Samoja',                          'jarak' => '8.5', 'waktu' => '0 Jam 26 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Asia Afrika (Alun-Alun)',         'jarak' => '11.2','waktu' => '0 Jam 35 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Jend. Sudirman (Pusat)',          'jarak' => '12.5','waktu' => '0 Jam 39 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Rajawali Barat',                  'jarak' => '17.8','waktu' => '0 Jam 55 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Terminal Cibeureum (Elang)',      'jarak' => '20.5','waktu' => '1 Jam 4 Menit',   'status' => 'Aktif'],
            // Balik: Cibeureum → Cicaheum (via Otista, Braga, Veteran)
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Suniaraja',                       'jarak' => '5.5', 'waktu' => '0 Jam 17 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Kebon Jati',                      'jarak' => '6.2', 'waktu' => '0 Jam 19 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Otto Iskandardinata',             'jarak' => '9.0', 'waktu' => '0 Jam 28 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Stasiun Timur (Cikudapateuh)',    'jarak' => '9.8', 'waktu' => '0 Jam 30 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Braga',                           'jarak' => '11.5','waktu' => '0 Jam 36 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Veteran',                         'jarak' => '13.0','waktu' => '0 Jam 41 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Terminal Cicaheum',               'jarak' => '20.5','waktu' => '1 Jam 4 Menit',   'status' => 'Aktif'],
            // Antar halte tengah Koridor 2
            ['titik_berangkat' => 'Asia Afrika (Alun-Alun)',            'titik_tujuan' => 'Terminal Cibeureum (Elang)',      'jarak' => '9.3', 'waktu' => '0 Jam 29 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Asia Afrika (Alun-Alun)',            'titik_tujuan' => 'Terminal Cicaheum',               'jarak' => '11.2','waktu' => '0 Jam 35 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Jend. Sudirman (Pusat)',             'titik_tujuan' => 'Terminal Cibeureum (Elang)',      'jarak' => '7.5', 'waktu' => '0 Jam 24 Menit',  'status' => 'Aktif'],

            // =====================================================
            // KORIDOR 3: Cicaheum → Sarijadi
            // =====================================================
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'P.H.H. Mustofa',                  'jarak' => '1.5', 'waktu' => '0 Jam 5 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Surapati',                         'jarak' => '4.8', 'waktu' => '0 Jam 15 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Cikapayang',                       'jarak' => '7.2', 'waktu' => '0 Jam 22 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Dr. Djunjunan (Pasteur)',          'jarak' => '10.8','waktu' => '0 Jam 32 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Surya Sumantri',                   'jarak' => '12.5','waktu' => '0 Jam 38 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Lemahneundeut',                    'jarak' => '14.0','waktu' => '0 Jam 43 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cicaheum',                  'titik_tujuan' => 'Shelter Sarijadi (Sarimanis)',     'jarak' => '16.5','waktu' => '0 Jam 50 Menit',  'status' => 'Aktif'],
            // Balik: Sarijadi → Cicaheum
            ['titik_berangkat' => 'Shelter Sarijadi (Sarimanis)',       'titik_tujuan' => 'Lemahneundeut',                    'jarak' => '2.5', 'waktu' => '0 Jam 8 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Shelter Sarijadi (Sarimanis)',       'titik_tujuan' => 'Surya Sumantri',                   'jarak' => '4.0', 'waktu' => '0 Jam 12 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Shelter Sarijadi (Sarimanis)',       'titik_tujuan' => 'Dr. Djunjunan (Pasteur)',          'jarak' => '5.7', 'waktu' => '0 Jam 17 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Shelter Sarijadi (Sarimanis)',       'titik_tujuan' => 'Surapati',                         'jarak' => '11.7','waktu' => '0 Jam 35 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Shelter Sarijadi (Sarimanis)',       'titik_tujuan' => 'Terminal Cicaheum',                'jarak' => '16.5','waktu' => '0 Jam 50 Menit',  'status' => 'Aktif'],

            // =====================================================
            // KORIDOR 4: Simpang Antapani → Terminal Leuwi Panjang
            // =====================================================
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'Laswi',                            'jarak' => '3.8', 'waktu' => '0 Jam 12 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'Pelajar Pejuang 45',               'jarak' => '5.5', 'waktu' => '0 Jam 17 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'BKR',                              'jarak' => '6.8', 'waktu' => '0 Jam 21 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'Peta',                             'jarak' => '8.5', 'waktu' => '0 Jam 26 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'Raya Kopo',                        'jarak' => '11.0','waktu' => '0 Jam 34 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Simpang Antapani',                   'titik_tujuan' => 'Terminal Leuwi Panjang',           'jarak' => '15.2','waktu' => '0 Jam 47 Menit',  'status' => 'Aktif'],
            // Balik: Leuwi Panjang → Simpang Antapani
            ['titik_berangkat' => 'Terminal Leuwi Panjang',             'titik_tujuan' => 'Raya Kopo',                        'jarak' => '4.2', 'waktu' => '0 Jam 13 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Leuwi Panjang',             'titik_tujuan' => 'Peta',                             'jarak' => '6.7', 'waktu' => '0 Jam 20 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Leuwi Panjang',             'titik_tujuan' => 'BKR',                              'jarak' => '8.4', 'waktu' => '0 Jam 26 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Leuwi Panjang',             'titik_tujuan' => 'Pelajar Pejuang 45',               'jarak' => '9.7', 'waktu' => '0 Jam 30 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Leuwi Panjang',             'titik_tujuan' => 'Simpang Antapani',                 'jarak' => '15.2','waktu' => '0 Jam 47 Menit',  'status' => 'Aktif'],

            // =====================================================
            // KORIDOR 5: Stasiun Hall → Terminal Antapani
            // =====================================================
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Merdeka',                          'jarak' => '1.5', 'waktu' => '0 Jam 5 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Lembong',                          'jarak' => '2.5', 'waktu' => '0 Jam 8 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Tamblong',                         'jarak' => '3.0', 'waktu' => '0 Jam 9 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Asia Afrika (Alun-Alun)',          'jarak' => '3.5', 'waktu' => '0 Jam 11 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'L.L.R.E. Martadinata (Riau)',     'jarak' => '2.2', 'waktu' => '0 Jam 7 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Terminal Antapani',                'jarak' => '11.5','waktu' => '0 Jam 36 Menit',  'status' => 'Aktif'],
            // Balik
            ['titik_berangkat' => 'Terminal Antapani',                  'titik_tujuan' => 'Stasiun Hall Bandung',             'jarak' => '11.5','waktu' => '0 Jam 36 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Antapani',                  'titik_tujuan' => 'Veteran',                          'jarak' => '9.0', 'waktu' => '0 Jam 28 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Antapani',                  'titik_tujuan' => 'Braga',                            'jarak' => '9.8', 'waktu' => '0 Jam 30 Menit',  'status' => 'Aktif'],

            // =====================================================
            // FEEDER 1: Stasiun Hall → Gunung Batu
            // =====================================================
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Wastukencana',                     'jarak' => '1.2', 'waktu' => '0 Jam 4 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Pajajaran',                        'jarak' => '2.5', 'waktu' => '0 Jam 8 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Cihampelas',                       'jarak' => '3.5', 'waktu' => '0 Jam 11 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'DR. Abdul Rivai',                  'jarak' => '4.5', 'waktu' => '0 Jam 14 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Dr. Otten',                        'jarak' => '5.2', 'waktu' => '0 Jam 16 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Pasteur',                          'jarak' => '5.8', 'waktu' => '0 Jam 18 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Sukaraja II',                      'jarak' => '6.5', 'waktu' => '0 Jam 20 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Stasiun Hall Bandung',               'titik_tujuan' => 'Gunung Batu',                      'jarak' => '8.0', 'waktu' => '0 Jam 25 Menit',  'status' => 'Aktif'],
            // Balik
            ['titik_berangkat' => 'Gunung Batu',                        'titik_tujuan' => 'Sukaraja II',                      'jarak' => '1.5', 'waktu' => '0 Jam 5 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Gunung Batu',                        'titik_tujuan' => 'Dr. Djunjunan (Pasteur)',          'jarak' => '2.2', 'waktu' => '0 Jam 7 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Gunung Batu',                        'titik_tujuan' => 'Cihampelas',                       'jarak' => '4.5', 'waktu' => '0 Jam 14 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Gunung Batu',                        'titik_tujuan' => 'Wastukencana',                     'jarak' => '5.8', 'waktu' => '0 Jam 18 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Gunung Batu',                        'titik_tujuan' => 'Stasiun Hall Bandung',             'jarak' => '8.0', 'waktu' => '0 Jam 25 Menit',  'status' => 'Aktif'],

            // =====================================================
            // FEEDER 2: Summarecon Mall → Cibeureum (via Soekarno Hatta)
            // =====================================================
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Bulevar Barat',                    'jarak' => '1.5', 'waktu' => '0 Jam 5 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Gedebage Raya',                    'jarak' => '2.8', 'waktu' => '0 Jam 9 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Gedebage Selatan',                 'jarak' => '4.5', 'waktu' => '0 Jam 14 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Soekarno Hatta (RS Al Islam)',     'jarak' => '9.2', 'waktu' => '0 Jam 27 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Jend. Sudirman (Pusat)',           'jarak' => '20.5','waktu' => '1 Jam 2 Menit',   'status' => 'Aktif'],
            ['titik_berangkat' => 'Summarecon Mall Bandung',            'titik_tujuan' => 'Terminal Cibeureum (Elang)',       'jarak' => '29.5','waktu' => '1 Jam 30 Menit',  'status' => 'Aktif'],
            // Balik
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Gedebage Selatan',                 'jarak' => '25.0','waktu' => '1 Jam 16 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Magna Raya',                       'jarak' => '26.5','waktu' => '1 Jam 20 Menit',  'status' => 'Aktif'],
            ['titik_berangkat' => 'Terminal Cibeureum (Elang)',         'titik_tujuan' => 'Summarecon Mall Bandung',          'jarak' => '29.5','waktu' => '1 Jam 30 Menit',  'status' => 'Aktif'],
        ];

        foreach ($data as $item) {
            JarakWaktu::create($item);
        }
    }
}
