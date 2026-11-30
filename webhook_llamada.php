<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();

$db_id = (int)($_GET['db_id'] ?? 0);
$status = $_GET['status'] ?? 'UNKNOWN';
$duracion = (int)($_GET['duracion'] ?? 0);

if (!$db_id) {
    die(json_encode(['ok' => false, 'error' => 'Falta db_id']));
}

// Limpiamos el estado para que no haya errores de espacios (ej. "NOANSWER" -> "NO ANSWER")
$status_limpio = strtoupper(trim($status));
if (strpos($status_limpio, 'NOANSWER') !== false) {
    $status_limpio = 'NO ANSWER';
}

try {
    // Forzamos la actualización sin condiciones para que nunca falle
    $stmt = $pdo->prepare("UPDATE ivr_detalles 
                           SET estado_llamada = ?, duracion_llamada = ? 
                           WHERE id = ?");
    $stmt->execute([$status_limpio, $duracion, $db_id]);
    
    echo json_encode(['ok' => true, 'actualizados' => $stmt->rowCount()]);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
