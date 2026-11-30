<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=cobrosec_db;charset=utf8mb4", DB_USER, DB_PASS);
    echo "✅ Conexión exitosa a cobrosec_db\n\n";
    
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas encontradas:\n";
    print_r($tables);
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
}
