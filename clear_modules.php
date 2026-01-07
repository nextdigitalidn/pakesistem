<?php

/**
 * Script untuk menghapus semua modul yang sudah dibeli dari database
 * 
 * Usage: php clear_modules.php
 */

// Connect directly to database without Laravel bootstrap
$config = require __DIR__ . '/config/database.php';
$db_config = $config['connections'][$config['default']];

$host = $db_config['host'];
$database = $db_config['database'];
$username = $db_config['username'];
$password = $db_config['password'];
$port = $db_config['port'] ?? 3306;

try {
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$database}", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . "\n");
}

echo "=== Menghapus Module Subscriptions ===\n";

try {
    $pdo->beginTransaction();
    
    // 1. Hapus semua module subscriptions (hard delete)
    $stmt = $pdo->exec("DELETE FROM module_subscriptions");
    echo "✓ Menghapus {$stmt} module subscriptions\n";
    
    // 2. Reset enabled_modules di business table
    // Hanya menyimpan default modules
    $default_modules = ['purchases', 'add_sale', 'pos_sale', 'stock_transfers', 'stock_adjustment', 'expenses'];
    $default_modules_json = json_encode($default_modules);
    
    // Update semua business dengan default modules
    $stmt = $pdo->prepare("UPDATE business SET enabled_modules = ? WHERE enabled_modules IS NOT NULL AND enabled_modules != 'null' AND enabled_modules != '[]'");
    $stmt->execute([$default_modules_json]);
    $updated_count = $stmt->rowCount();
    
    // Update business dengan enabled_modules NULL atau empty
    $stmt = $pdo->prepare("UPDATE business SET enabled_modules = ? WHERE enabled_modules IS NULL OR enabled_modules = 'null' OR enabled_modules = '[]'");
    $stmt->execute([$default_modules_json]);
    $updated_count += $stmt->rowCount();
    
    echo "✓ Update enabled_modules untuk {$updated_count} business\n";
    
    $pdo->commit();
    
    echo "\n=== Selesai ===\n";
    echo "✓ Semua module subscriptions telah dihapus\n";
    echo "✓ Enabled modules telah di-reset ke default modules\n";
    echo "\nSilakan refresh halaman atau logout/login untuk melihat perubahan.\n";
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    exit(1);
}

