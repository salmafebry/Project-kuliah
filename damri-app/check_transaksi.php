<?php
$pdo = new PDO('mysql:host=127.0.0.1;dbname=damri_app', 'root', '');
$r = $pdo->query('SELECT id, kode_pembayaran, status FROM transaksis ORDER BY id DESC LIMIT 5');
foreach ($r as $row) {
    echo $row['id'] . ' | ' . $row['kode_pembayaran'] . ' | ' . $row['status'] . PHP_EOL;
}
