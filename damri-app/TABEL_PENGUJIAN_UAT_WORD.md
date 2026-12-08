# Tabel Pengujian UAT (Black Box Testing) - Damri-App

Dokumen ini berisi tabel skenario pengujian fungsionalitas aplikasi **Damri-App** untuk bagian **Admin**, **Penumpang (Passenger)**, dan **Supir (Driver)**. 

Format tabel di bawah ini telah disesuaikan agar memiliki baris bertingkat/tergabung (*merged cells* / *rowspan*) mirip dengan format laporan Tugas Akhir/Skripsi pada umumnya.

> [!TIP]
> **Cara Menyalin ke Microsoft Word dengan Rapi:**
> 1. Buka file [TABEL_PENGUJIAN_UAT_WORD.html](file:///c:/damri-app/TABEL_PENGUJIAN_UAT_WORD.html) menggunakan browser (Chrome, Edge, Firefox, dll).
> 2. Blok seluruh tabel dari browser tersebut (Ctrl+A atau seret mouse).
> 3. Salin (Ctrl+C).
> 4. Tempel (Ctrl+V) langsung pada dokumen Microsoft Word Anda. Format penggabungan sel (*rowspan*), garis pembatas, dan list langkah-langkah akan otomatis terbentuk dengan sangat rapi tanpa perlu ditata ulang.

---

<table style="width: 100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="border: 1px solid #000; padding: 8px; width: 5%; text-align: center;">No</th>
            <th style="border: 1px solid #000; padding: 8px; width: 20%; text-align: left;">Nama Pengujian</th>
            <th style="border: 1px solid #000; padding: 8px; width: 40%; text-align: left;">Langkah Pengujian</th>
            <th style="border: 1px solid #000; padding: 8px; width: 25%; text-align: left;">Hasil yang Diharapkan</th>
            <th style="border: 1px solid #000; padding: 8px; width: 10%; text-align: center;">Hasil Pengujian</th>
        </tr>
    </thead>
    <tbody>
        <!-- SECTION: OTENTIKASI & AKUN -->
        <tr style="background-color: #e6e6e6; font-weight: bold;">
            <td colspan="5" style="border: 1px solid #000; padding: 8px;">A. MODUL OTENTIKASI & AKUN</td>
        </tr>
        <!-- 1. Register Penumpang -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">1</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Registrasi Penumpang (Register)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Website Damri-App<br>
                2. Klik "Register"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan Halaman Register Penumpang</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Halaman Register<br>
                2. Isi Data Form (Nama, Email, Password, Konfirmasi Password)<br>
                3. Klik tombol "Register"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Berhasil Registrasi Akun dan dialihkan ke Dashboard Penumpang</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 2. Register Supir -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">2</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Registrasi Supir (Driver Register)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Website Damri-App<br>
                2. Akses halaman <code>/driver/register</code> atau Klik "Daftar sebagai Supir"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan Halaman Register Supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Halaman Register Supir<br>
                2. Isi Data Form (Nama, Email, No. HP, Password, Konfirmasi Password)<br>
                3. Klik tombol "Register"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Berhasil Registrasi Akun Supir dan dialihkan ke Dashboard Supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 3. Login -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">3</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Login (Semua User Role)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Website Damri-App<br>
                2. Klik "Login"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan Halaman Login</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka Halaman Login<br>
                2. Masukkan Kredensial (Email & Password)<br>
                3. Klik tombol "Sign In"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Berhasil Login dan diarahkan ke Dashboard sesuai Role masing-masing (Admin, Penumpang, Supir, Petugas)</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>

        <!-- SECTION: ADMIN -->
        <tr style="background-color: #e6e6e6; font-weight: bold;">
            <td colspan="5" style="border: 1px solid #000; padding: 8px;">B. MODUL ADMIN</td>
        </tr>
        <!-- 4. Manajemen Lokasi -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">4</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Manajemen Lokasi (Google Maps)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Master Data Lokasi" (<code>/lokasi</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan halaman peta Google Maps beserta daftar lokasi (halte)</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Klik "Tambah"<br>
                2. Isi data form (Nama Halte, Alamat)<br>
                3. Geser pin/marker merah di Google Maps untuk menentukan latitude & longitude<br>
                4. Klik tombol "Simpan"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Lokasi baru beserta koordinatnya berhasil disimpan dan muncul di daftar serta peta</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 5. Data Bus -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">5</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Manajemen Data Bus</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Master Data Bus" (<code>/bus</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan halaman daftar bus DAMRI yang terdaftar</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Klik "Tambah Bus" atau isi form data bus baru<br>
                2. Isi data form (Kode Bus, Nama Bus, Jam Operasional, Rute Terminal)<br>
                3. Klik tombol "Simpan"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Data bus baru berhasil ditambahkan ke database dan muncul di tabel master bus</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 6. Jarak & Waktu -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">6</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Manajemen Data Jarak & Waktu</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Master Jarak & Waktu" (<code>/jarak-waktu</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan tabel relasi jarak dan durasi perjalanan antar halte</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Klik "Tambah Data" atau isi form relasi<br>
                2. Pilih Halte Asal, Halte Tujuan, isi Jarak (km) dan Waktu Tempuh (menit)<br>
                3. Klik tombol "Simpan"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Relasi rute baru berhasil tersimpan dan siap digunakan untuk kalkulasi perjalanan</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 7. Harga / Tarif -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">7</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Manajemen Data Harga / Tarif</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Master Harga" (<code>/harga</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan daftar tarif ongkos bus aktif berdasarkan zona/rute</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Klik "Tambah/Ubah Tarif"<br>
                2. Masukkan tarif harga baru untuk rute tertentu<br>
                3. Klik tombol "Simpan"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Konfigurasi tarif baru berhasil disimpan dan diterapkan pada kalkulasi tiket penumpang</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 8. Persetujuan Refund -->
        <tr>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">8</td>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Persetujuan Refund Tiket Penumpang</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Permintaan Refund" (<code>/admin/refunds</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan daftar permintaan pengembalian dana tiket penumpang dengan status pending</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih salah satu transaksi pending<br>
                2. Klik tombol "Setujui"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Status refund berubah menjadi "Approved/Disetujui" dan notifikasi persetujuan muncul</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih salah satu transaksi pending<br>
                2. Klik tombol "Tolak"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Status refund berubah menjadi "Rejected/Ditolak" dan dana dibatalkan untuk dikembalikan</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 9. Penarikan Dana Supir -->
        <tr>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">9</td>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Persetujuan Penarikan Dana Supir (Withdrawal)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Admin<br>
                2. Buka menu "Penarikan Dana Supir" (<code>/admin/withdrawals</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan daftar pengajuan pencairan saldo oleh para supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih pengajuan saldo supir berstatus pending<br>
                2. Klik tombol "Setujui"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Status penarikan berubah menjadi "Approved/Disetujui" dan dana berhasil dicairkan</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih pengajuan saldo supir berstatus pending<br>
                2. Klik tombol "Tolak"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Status penarikan berubah menjadi "Rejected/Ditolak" dan nominal saldo dikembalikan ke akun supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>

        <!-- SECTION: PENUMPANG -->
        <tr style="background-color: #e6e6e6; font-weight: bold;">
            <td colspan="5" style="border: 1px solid #000; padding: 8px;">C. MODUL PENUMPANG (PASSENGER)</td>
        </tr>
        <!-- 10. Pencarian Bus -->
        <tr>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">10</td>
            <td rowspan="3" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pencarian Rute &amp; Bus DAMRI</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Penumpang<br>
                2. Buka Dashboard Penumpang (<code>/passenger</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan halaman utama pencarian tiket dengan pilihan Halte Asal dan Halte Tujuan</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih Halte Asal dan Halte Tujuan yang berbeda<br>
                2. Klik tombol "Cari Bus"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Sistem mencocokkan rute dan mengarahkan ke halaman <code>/passenger/bus</code> berisi daftar bus DAMRI yang tersedia</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pilih Halte Asal dan Halte Tujuan yang sama<br>
                2. Klik tombol "Cari Bus"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Sistem memblokir pencarian dan menampilkan pesan kesalahan: "Titik keberangkatan dan tujuan tidak boleh sama."</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 11. Cek Ongkos -->
        <tr>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">11</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Cek Ongkos &amp; Detail Rute</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pada halaman hasil pencarian bus, pilih armada DAMRI yang diinginkan<br>
                2. Klik tombol "Detail Bus / Cek Ongkos"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Mengarahkan ke halaman <code>/passenger/cek-ongkos/{id}</code> serta menampilkan detail rute, jarak, estimasi waktu, dan tarif ongkos per zona</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 12. Booking Tiket -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">12</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pemesanan / Booking Tiket</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Di halaman cek ongkos, klik tombol "Booking Tiket"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan halaman form booking tiket dengan ringkasan rute</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Isi data Nama Penumpang dan Jumlah Tiket<br>
                2. Klik tombol "Lanjutkan Pembayaran"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Transaksi booking terbuat di sistem dan dialihkan ke halaman pembayaran <code>/passenger/payment/{id}</code></td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 13. Pembayaran -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">13</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pembayaran Tiket Digital (Tripay Gateway)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Di halaman pembayaran, pilih metode pembayaran (misal Gopay atau QRIS)<br>
                2. Klik tombol "Bayar Sekarang"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Tripay menghasilkan kode bayar atau QR Code dinamis beserta petunjuk pembayaran</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Lakukan pembayaran/simulasi bayar tagihan
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Pembayaran berhasil terverifikasi, status transaksi berubah menjadi "Paid" (Lunas)</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 14. Receipt -->
        <tr>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">14</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Cetak Struk &amp; QR Code Tiket (Receipt)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka menu riwayat transaksi penumpang atau klik "Lihat Tiket" setelah transaksi lunas
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan halaman <code>/passenger/receipt/{id}</code> yang berisi ringkasan pembayaran dan QR Code unik tiket</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 15. Refund -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">15</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pengajuan Refund (Pembatalan Tiket)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka menu "Pengembalian Dana" (<code>/passenger/refund</code>)<br>
                2. Pilih tiket lunas/aktif yang belum digunakan
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan form pengajuan refund</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Isi bank/e-wallet tujuan transfer refund<br>
                2. Unggah bukti foto pendukung (misal identitas/bukti bayar)<br>
                3. Klik tombol "Ajukan Refund"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Permintaan refund terkirim ke antrean admin dengan status "Pending"</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 16. Tracking -->
        <tr>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">16</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pelacakan Bus Terkini (Real-time Tracking)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka struk tiket aktif di halaman Receipt (<code>/passenger/receipt/{id}</code>)<br>
                2. Klik tombol "Lacak Bus"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Mengarahkan ke halaman <code>/passenger/tracking/{id}</code> yang menampilkan Google Maps dengan lokasi bus real-time berdasarkan koordinat supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>

        <!-- SECTION: SUPIR -->
        <tr style="background-color: #e6e6e6; font-weight: bold;">
            <td colspan="5" style="border: 1px solid #000; padding: 8px;">D. MODUL SUPIR (DRIVER)</td>
        </tr>
        <!-- 17. Dashboard -->
        <tr>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">17</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Dashboard &amp; Status Supir</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Login sebagai Supir<br>
                2. Masuk ke halaman Dashboard Supir (<code>/driver</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan informasi total pendapatan, riwayat verifikasi, status bus, dan tombol operasional</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 18. Scan Tiket -->
        <tr>
            <td rowspan="4" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">18</td>
            <td rowspan="4" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Scan &amp; Verifikasi Tiket Penumpang</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka menu "Scan Tiket" di Dashboard Supir
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Kamera HP aktif di halaman <code>/driver/scan</code> bersiap memindai kode</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Arahkan kamera ke QR Code tiket digital milik penumpang
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Kamera berhasil membaca kode dan dialihkan ke halaman verifikasi <code>/driver/verify/{id}</code></td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Klik tombol "Verifikasi Tiket" pada detail tiket penumpang yang valid
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Status tiket berubah menjadi "Terverifikasi" (Verified) dan komisi langsung ditambahkan ke saldo supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Pindai tiket yang sudah kadaluarsa atau sudah digunakan sebelumnya
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Sistem menolak verifikasi dan memunculkan peringatan kesalahan</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <!-- 19. Withdraw -->
        <tr>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top;">19</td>
            <td rowspan="2" style="border: 1px solid #000; padding: 8px; vertical-align: top; font-weight: bold;">Pengajuan Penarikan Saldo (Withdrawal)</td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Buka menu "Tarik Dana" (<code>/driver/withdraw</code>)
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Menampilkan sisa saldo aktif, form tujuan transfer, dan riwayat penarikan supir</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
        <tr>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">
                1. Isi jumlah dana yang ingin dicairkan<br>
                2. Masukkan Nama Bank &amp; No Rekening/E-wallet tujuan<br>
                3. Klik tombol "Ajukan Penarikan"
            </td>
            <td style="border: 1px solid #000; padding: 8px; vertical-align: top;">Saldo dipotong sementara, dan pengajuan dengan status "Pending" masuk ke antrean persetujuan admin</td>
            <td style="border: 1px solid #000; padding: 8px; text-align: center; vertical-align: top; font-weight: bold; color: green;">Berhasil</td>
        </tr>
    </tbody>
</table>
