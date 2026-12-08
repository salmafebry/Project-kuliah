<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=damri_app', 'root', '');

// Cek apakah sudah ada transaksi test
$cek = $pdo->query("SELECT id FROM transaksis WHERE kode_pembayaran = 'PAY-TEST001' LIMIT 1")->fetch();

if ($cek) {
    echo "EXISTING_ID=" . $cek['id'];
} else {
    $stmt = $pdo->prepare("INSERT INTO transaksis 
        (bus, jam, id_user, titik_berangkat, titik_tujuan, jarak, cuan_supir, penumpang_bayar, 
         status, qr_url, qr_reference, jam_berangkat, jam_sampai, buffer_time, kode_pembayaran, 
         is_scanned, created_at, updated_at)
        VALUES 
        ('01 - Koridor 1: Cibiru-Cibeureum', '06:39', 'USR-TEST', 
         'Jl. Soekarno Hatta', 'Jl. Jend. Sudirman', 
         9.0, 7000, 8000, 'completed', 
         '', 'REF-TEST001', '05:44', '06:39', '30', 'PAY-TEST001',
         0, NOW(), NOW())");
    $stmt->execute();
    echo "NEW_ID=" . $pdo->lastInsertId();
}
