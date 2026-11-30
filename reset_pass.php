<?php
// ⚠️ BORRAR ESTE ARCHIVO DESPUÉS DE USARLO
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pdo = new PDO(
    "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
    "cobrosec_admin",
    "Cobros*001",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// Resetear admin y mgomez a "cobrosec2026"
$nueva_pass = 'cobrosec2026';
$hash = password_hash($nueva_pass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE usuarios_sistema SET password_hash = ? WHERE usuario IN ('admin', 'mgomez')");
$stmt->execute([$hash]);

echo "<h2>✅ Contraseña reseteada</h2>";
echo "<p>Usuarios actualizados: <b>admin</b> y <b>mgomez</b></p>";
echo "<p>Nueva contraseña: <code>" . $nueva_pass . "</code></p>";
echo "<p>Ahora ve a <a href='login_empleados.php'>login_empleados.php</a></p>";
echo "<p style='color:red;font-weight:bold'>⚠️ BORRA este archivo (reset_pass.php) ahora mismo</p>";