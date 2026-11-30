<?php
require_once __DIR__ . '/../../sistema-sms/config.php';

echo "--- PRUEBA 1: Conectar a cobrosec_db ---\n";
try {
    $pdo2 = new PDO("mysql:host=" . DB_HOST . ";dbname=cobrosec_db;charset=utf8mb4", DB_USER, DB_PASS);
    $stmt = $pdo2->query("SELECT * FROM nomina_trabajadores LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Conexión exitosa y tabla encontrada en cobrosec_db.\n";
    echo "Columnas de la tabla: " . implode(", ", array_keys($row)) . "\n";
    echo "Primer registro: " . json_encode($row) . "\n";
} catch (Exception $e) {
    echo "❌ Error en cobrosec_db: " . $e->getMessage() . "\n";
}

echo "\n--- PRUEBA 2: Conectar a cobrosec_sistema_mensajes ---\n";
try {
    $pdo3 = new PDO("mysql:host=" . DB_HOST . ";dbname=cobrosec_sistema_mensajes;charset=utf8mb4", DB_USER, DB_PASS);
    $stmt = $pdo3->query("SELECT * FROM nomina_trabajadores LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Conexión exitosa y tabla encontrada en cobrosec_sistema_mensajes.\n";
    echo "Columnas de la tabla: " . implode(", ", array_keys($row)) . "\n";
    echo "Primer registro: " . json_encode($row) . "\n";
} catch (Exception $e) {
    echo "❌ Error en cobrosec_sistema_mensajes: " . $e->getMessage() . "\n";
}
