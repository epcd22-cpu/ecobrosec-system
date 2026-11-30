<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();

$telefono = $_POST['telefono'] ?? '';
$estado = $_POST['estado'] ?? 'UNKNOWN';
$duracion = (int)($_POST['duracion'] ?? 0);

if (empty($telefono)) {
    die(json_encode(['ok' => false, 'error' => 'Falta el teléfono']));
}

try {
    // Permitimos actualizar SIEMPRE, sin importar si ya tenía un estado
    $stmt = $pdo->prepare("UPDATE ivr_detalles 
                           SET estado_llamada = ?, duracion_llamada = ? 
                           WHERE telefono = ? AND estado = 'procesado'");
    $stmt->execute([$estado, $duracion, $telefono]);
    echo json_encode(['ok' => true, 'actualizados' => $stmt->rowCount()]);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
