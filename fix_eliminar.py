import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

backend_code = """<?php
// /rem_system/modules/ivr/api_campana_accion.php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDB();
$in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$id = (int)($in['id'] ?? 0);
$accion = $in['accion'] ?? '';

if (!$id || !in_array($accion, ['pausar', 'reanudar', 'eliminar'])) {
    die(json_encode(['ok' => false, 'error' => 'Datos inválidos']));
}

try {
    if ($accion === 'eliminar') {
        $pdo->beginTransaction();
        // 1. Borrar todos los números (detalles) de esta campaña
        $stmt = $pdo->prepare("DELETE FROM ivr_detalles WHERE campana_id = ?");
        $stmt->execute([$id]);
        
        // 2. Borrar la campaña
        $stmt = $pdo->prepare("DELETE FROM ivr_campanas WHERE id = ?");
        $stmt->execute([$id]);
        
        $pdo->commit();
        die(json_encode(['ok' => true, 'mensaje' => 'Campaña eliminada permanentemente']));
    }

    $nuevo_estado = ($accion === 'pausar') ? 'pausada' : 'ejecutando';
    $stmt = $pdo->prepare("UPDATE ivr_campanas SET estado = ? WHERE id = ?");
    $stmt->execute([$nuevo_estado, $id]);

    echo json_encode(['ok' => true, 'mensaje' => "Campaña $nuevo_estado"]);
    
} catch (Exception $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    echo json_encode(['ok' => false, 'error' => 'Error al eliminar: ' . $e->getMessage()]);
}
?>"""

with open(os.path.join(BASE_DIR, "api_campana_accion.php"), "w") as f:
    f.write(backend_code)
print("✅ ¡Archivo api_campana_accion.php actualizado para borrado real!")
