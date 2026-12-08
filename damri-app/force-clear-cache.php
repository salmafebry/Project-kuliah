<?php
/**
 * AGGRESSIVE CACHE CLEANER
 * This will force delete ALL compiled views and restart the app
 */

echo "<h1>🔥 Aggressive Cache Cleaner</h1>";

// 1. Find storage path
$storagePaths = [
    __DIR__ . '/../storage/framework/views',
    __DIR__ . '/storage/framework/views',
    dirname(__DIR__) . '/storage/framework/views'
];

$viewPath = null;
foreach ($storagePaths as $path) {
    if (file_exists($path)) {
        $viewPath = $path;
        break;
    }
}

if (!$viewPath) {
    die("❌ ERROR: Folder storage/framework/views tidak ditemukan!");
}

echo "<p>📁 Found view cache: <code>$viewPath</code></p>";

// 2. Delete ALL compiled view files
$files = glob($viewPath . '/*');
$deleted = 0;

foreach ($files as $file) {
    if (is_file($file) && basename($file) !== '.gitignore') {
        if (unlink($file)) {
            $deleted++;
        }
    }
}

echo "<p>✅ <strong>Deleted $deleted compiled view files!</strong></p>";

// 3. Clear config cache
$configPath = dirname($viewPath) . '/cache';
if (file_exists($configPath)) {
    $configFiles = glob($configPath . '/*');
    $configDeleted = 0;
    foreach ($configFiles as $file) {
        if (is_file($file) && basename($file) !== '.gitignore') {
            if (unlink($file)) {
                $configDeleted++;
            }
        }
    }
    echo "<p>✅ Deleted $configDeleted config cache files!</p>";
}

// 4. Instructions
echo "<hr>";
echo "<h2>✅ Cache Cleared Successfully!</h2>";
echo "<p><strong>Sekarang lakukan ini:</strong></p>";
echo "<ol>";
echo "<li>Tekan <strong>Ctrl + Shift + Delete</strong> di browser</li>";
echo "<li>Pilih \"Cached images and files\"</li>";
echo "<li>Klik \"Clear data\"</li>";
echo "<li>Buka halaman ini: <a href='/passenger' target='_blank'><strong>transmetro.id/passenger</strong></a></li>";
echo "</ol>";
echo "<p style='color: red;'><strong>PENTING:</strong> Jangan lupa hapus file ini setelah selesai!</p>";
