<?php
// ==================================================
// api_gateway.php — API para activar/desactivar gateways
// ==================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/permisos.php';

header('Content-Type: application/json; charset=utf-8');

if (!tiene_permiso('sms.puertos')) {
    echo json_encode(['success' => false, 'error' => 'Sin permiso']);
    exit;
}

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

try {
    $pdo = getDB();
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error de BD']);
    exit;
}

// ═══════════════════════════════════════════════════════════
// TOGGLE — Activar/Desactivar gateway
// ═══════════════════════════════════════════════════════════
if ($accion === 'toggle') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'ID inválido']);
        exit;
    }

    try {
        // Leer estado actual
        $stmt = $pdo->prepare("SELECT activo, nombre FROM gateways WHERE id = ?");
        $stmt->execute([$id]);
        $gw = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$gw) {
            echo json_encode(['success' => false, 'error' => 'Gateway no encontrado']);
            exit;
        }

        $nuevo = $gw['activo'] ? 0 : 1;

        $stmt = $pdo->prepare("UPDATE gateways SET activo = ? WHERE id = ?");
        $stmt->execute([$nuevo, $id]);

        echo json_encode([
            'success' => true,
            'activo'  => $nuevo,
            'mensaje' => $nuevo
                ? "✅ {$gw['nombre']} activado"
                : "⏸ {$gw['nombre']} desactivado"
        ]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ═══════════════════════════════════════════════════════════
// LISTAR — Devuelve todos los gateways (útil para debugging)
// ═══════════════════════════════════════════════════════════
if ($accion === 'listar') {
    try {
        $stmt = $pdo->query("SELECT * FROM gateways ORDER BY prioridad ASC, id ASC");
        $gws = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'gateways' => $gws]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Acción no reconocida: ' . $accion]);