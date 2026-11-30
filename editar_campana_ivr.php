<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();

$id = (int)($_POST['id'] ?? 0);
$fecha_fin = $_POST['fecha_fin'] ?? date('Y-m-d');
$hora_fin = $_POST['hora_fin'] ?? '20:00:00';
$intervalo = (int)($_POST['intervalo_seg'] ?? 20);
$concurrentes = (int)($_POST['max_concurrentes'] ?? 3);
$timeout = (int)($_POST['timeout_timbrado'] ?? 25);

if ($id <= 0) { die(json_encode(['ok' => false, 'error' => 'ID inválido'])); }

try {
    $stmt = $pdo->prepare("UPDATE ivr_campanas 
                           SET fecha_fin = ?, hora_fin = ?, intervalo_seg = ?, max_concurrentes = ?, timeout_timbrado = ? 
                           WHERE id = ?");
    $stmt->execute([$fecha_fin, $hora_fin, $intervalo, $concurrentes, $timeout, $id]);
    echo json_encode(['ok' => true, 'mensaje' => 'Campaña actualizada correctamente.']);
} catch (Exception $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
