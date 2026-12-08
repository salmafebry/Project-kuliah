# Dokumen Pengujian UAT (User Acceptance Testing) - Damri-App

Dokumen ini berisi tabel skenario pengujian fungsionalitas (Black Box Testing) pada aplikasi **Damri-App** secara lengkap. Pengujian mencakup hak akses **Pengunjung/Umum (Otentikasi)**, **Penumpang (Passenger)**, **Supir (Driver)**, **Admin**, dan **Petugas**.

Tabel di bawah ini dapat langsung disalin ke dalam Laporan Tugas Akhir / Skripsi Anda.

---

## Tabel Pengujian Sistem (Black Box Testing)

| No | Nama Pengujian | Langkah Pengujian | Hasil yang Diharapkan | Hasil Pengujian |
| :--- | :--- | :--- | :--- | :--- |
| **A** | **MODUL OTENTIKASI & AKUN** | | | |
| 1 | Registrasi Akun Penumpang | 1. Buka Halaman Register (`/register`) <br> 2. Isi data form (Nama, Email, Password, Konfirmasi Password) <br> 3. Klik tombol **"Register"** | Menampilkan halaman Dashboard Penumpang, data tersimpan di database dengan role `passenger`, dan pengguna otomatis masuk (logged-in). | **Berhasil** |
| 2 | Registrasi Akun Supir | 1. Buka Halaman Daftar Supir (`/driver/register`) <br> 2. Isi data form (Nama, Email, No. HP, Password, Konfirmasi Password) <br> 3. Klik tombol **"Register"** | Menampilkan halaman Dashboard Supir, data tersimpan di database dengan role `driver`, dan supir otomatis masuk. | **Berhasil** |
| 3 | Login Akun Penumpang | 1. Buka Halaman Login (`/login`) <br> 2. Masukkan Email & Password penumpang <br> 3. Centang checkbox **"Remember me"** <br> 4. Klik tombol **"Sign In"** | Sistem memverifikasi kredensial dan mengarahkan pengguna ke Halaman Utama Penumpang (`/passenger`). | **Berhasil** |
| 4 | Login Akun Supir | 1. Buka Halaman Login (`/login`) <br> 2. Masukkan Email & Password supir <br> 3. Centang checkbox **"Remember me"** <br> 4. Klik tombol **"Sign In"** | Sistem memverifikasi kredensial dan mengarahkan pengguna ke Dashboard Supir (`/driver`). | **Berhasil** |
| 5 | Login Akun Admin | 1. Buka Halaman Login (`/login`) <br> 2. Masukkan Email & Password admin <br> 3. Centang checkbox **"Remember me"** <br> 4. Klik tombol **"Sign In"** | Sistem memverifikasi kredensial dan mengarahkan pengguna ke Dashboard Admin bagian Master Data Lokasi (`/lokasi`). | **Berhasil** |
| 6 | Login Akun Petugas | 1. Buka Halaman Login (`/login`) <br> 2. Masukkan Email & Password petugas <br> 3. Centang checkbox **"Remember me"** <br> 4. Klik tombol **"Sign In"** | Sistem memverifikasi kredensial dan mengarahkan pengguna ke Dashboard Petugas bagian Riwayat Transaksi (`/riwayat-transaksi`). | **Berhasil** |
| 7 | Logout Pengguna | 1. Klik tombol dropdown profil di pojok kanan atas <br> 2. Klik tombol **"Logout"** | Sesi pengguna dihapus dari server dan sistem mengarahkan kembali ke Halaman Login (`/login`). | **Berhasil** |
| **B** | **MODUL PENUMPANG (PASSENGER)** | | | |
| 8 | Pencarian Bus DAMRI | 1. Buka Dashboard Penumpang (`/passenger`) <br> 2. Pilih Titik Berangkat (Halte Asal) <br> 3. Pilih Titik Tujuan (Halte Tujuan) <br> 4. Klik tombol **"Cari Bus"** | Sistem mencocokkan rute dan menampilkan daftar bus DAMRI yang melayani trayek tersebut di Halaman `/passenger/bus`. | **Berhasil** |
| 9 | Validasi Rute Sama | 1. Buka Dashboard Penumpang (`/passenger`) <br> 2. Pilih Titik Berangkat yang sama dengan Titik Tujuan <br> 3. Klik tombol **"Cari Bus"** | Sistem menolak pencarian dan menampilkan pesan error: *"Titik keberangkatan dan tujuan tidak boleh sama."* | **Berhasil** |
| 10 | Cek Ongkos & Rute | 1. Di halaman hasil pencarian bus, pilih salah satu bus <br> 2. Klik tombol detail bus | Sistem mengarahkan ke halaman `/passenger/cek-ongkos/{id}` dan menampilkan rute lengkap, jarak, estimasi waktu, serta tarif per zona. | **Berhasil** |
| 11 | Pemesanan / Booking Tiket | 1. Di halaman cek ongkos, klik **"Booking Tiket"** <br> 2. Isi Nama Penumpang & Jumlah Tiket <br> 3. Klik tombol **"Lanjutkan Pembayaran"** | Sistem mencatat draf pemesanan dan mengarahkan ke halaman pembayaran `/passenger/payment/{id}` dengan kode pembayaran unik. | **Berhasil** |
| 12 | Pembayaran Tiket Digital | 1. Di halaman pembayaran, pilih metode pembayaran (Gopay/QRIS) <br> 2. Klik **"Bayar Sekarang"** | Sistem memproses pembayaran via payment gateway (Tripay) dan mengubah status transaksi menjadi "Paid" (Dibayar). | **Berhasil** |
| 13 | Cetak Struk & QR Code Tiket | 1. Buka menu riwayat transaksi atau langsung setelah bayar <br> 2. Klik **"Lihat Tiket"** | Sistem menampilkan halaman Receipt (`/passenger/receipt/{id}`) yang berisi detail transaksi lengkap dan QR Code tiket. | **Berhasil** |
| 14 | Pengajuan Refund (Batal Tiket) | 1. Buka menu **"Pengembalian Dana"** (`/passenger/refund`) <br> 2. Pilih transaksi tiket <br> 3. Isi form retur (Bank/Gopay) & upload bukti foto <br> 4. Klik **"Ajukan Refund"** | Pengajuan refund tercatat di sistem dengan status awal **"Pending"** dan menunggu persetujuan admin. | **Berhasil** |
| 15 | Lacak Lokasi Bus (Tracking) | 1. Buka tiket aktif di halaman Receipt <br> 2. Klik tombol **"Lacak Bus"** | Sistem menampilkan peta Google Maps secara real-time yang melacak lokasi bus terkini berdasarkan koordinat GPS supir. | **Berhasil** |
| **C** | **MODUL ADMIN** | | | |
| 16 | Persetujuan Refund Penumpang | 1. Masuk ke halaman **"Permintaan Refund"** (`/admin/refunds`) <br> 2. Klik tombol **"Setujui"** pada salah satu pengajuan pending | Sistem memperbarui status pengajuan menjadi "Disetujui" (Approved) dan menampilkan notifikasi sukses kepada admin. | **Berhasil** |
| 17 | Penolakan Refund Penumpang | 1. Masuk ke halaman **"Permintaan Refund"** (`/admin/refunds`) <br> 2. Klik tombol **"Tolak"** pada salah satu pengajuan pending | Sistem memperbarui status pengajuan menjadi "Ditolak" (Rejected) dan menampilkan notifikasi kepada admin. | **Berhasil** |
| 18 | Persetujuan Penarikan Dana Supir | 1. Masuk ke halaman **"Penarikan Dana Supir"** (`/admin/withdrawals`) <br> 2. Klik tombol **"Setujui"** pada salah satu transaksi pending | Sistem memperbarui status pencairan saldo menjadi "Disetujui" (Approved), mencairkan dana, dan mencatat transaksi sukses. | **Berhasil** |
| 19 | Penolakan Penarikan Dana Supir | 1. Masuk ke halaman **"Penarikan Dana Supir"** (`/admin/withdrawals`) <br> 2. Klik tombol **"Tolak"** pada salah satu transaksi pending | Status berubah menjadi "Ditolak", dan sistem secara otomatis mengembalikan jumlah dana ke saldo supir terkait. | **Berhasil** |
| 20 | Manajemen Lokasi (Google Maps) | 1. Buka menu **"Master Data Lokasi"** (`/lokasi`) <br> 2. Klik **"Tambah"**, isi alamat, geser marker merah pada peta Google Maps untuk koordinat lat-long, lalu klik **"Simpan"** | Lokasi baru beserta titik koordinatnya berhasil disimpan dan muncul di tabel master lokasi. | **Berhasil** |
| 21 | Manajemen Data Bus | 1. Buka menu **"Master Data Bus"** (`/bus`) <br> 2. Isi data bus baru (Kode, Nama, Jam Operasional, Rute Terminal) <br> 3. Klik **"Simpan"** | Data bus baru berhasil ditambahkan, diubah, atau dihapus dari sistem. | **Berhasil** |
| 22 | Manajemen Data Jarak & Waktu | 1. Buka menu **"Master Jarak & Waktu"** (`/jarak-waktu`) <br> 2. Tambah data relasi antar halte asal dan tujuan beserta estimasi waktu perjalanan | Relasi jarak dan durasi perjalanan berhasil disimpan di database untuk kalkulasi rute penumpang. | **Berhasil** |
| 23 | Manajemen Data Harga / Tarif | 1. Buka menu **"Master Harga"** (`/harga`) <br> 2. Buat tarif harga baru berdasarkan zona atau tipe bus | Tarif ongkos bus berhasil terkonfigurasi di sistem. | **Berhasil** |
| **D** | **MODUL SUPIR (DRIVER)** | | | |
| 24 | Scan QR Code Tiket Penumpang | 1. Buka halaman **"Scan Bukti"** di Dashboard Supir (`/driver/scan`) <br> 2. Arahkan kamera ke QR Code pada tiket digital milik penumpang | Kamera memindai kode, mengubah status tiket menjadi "Terverifikasi", dan otomatis menambahkan komisi/cuan ke saldo supir. | **Berhasil** |
| 25 | Pengajuan Penarikan Saldo (Withdraw) | 1. Masuk ke menu **"Tarik Dana"** (`/driver/withdraw`) <br> 2. Masukkan nominal penarikan, detail bank/e-wallet, klik **"Ajukan"** | Saldo supir didebet sementara, dan pengajuan penarikan berstatus "Pending" masuk ke dashboard admin. | **Berhasil** |
| **E** | **MODUL PETUGAS** | | | |
| 26 | Monitoring Riwayat Transaksi | 1. Login sebagai petugas <br> 2. Masuk ke halaman **"Riwayat Transaksi"** (`/riwayat-transaksi`) | Petugas berhasil melihat daftar seluruh pemesanan tiket, status bayar, dan data penumpang secara real-time. | **Berhasil** |
| 27 | Monitoring Status Jalan Bus | 1. Buka menu **"Status Jalan"** (`/petugas/status`) | Petugas dapat memonitor posisi aktif armada bus yang sedang beroperasi di jalan raya. | **Berhasil** |
