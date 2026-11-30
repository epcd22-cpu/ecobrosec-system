<?php
require_once 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$plantilla = isset($_POST['plantilla']) ? trim($_POST['plantilla']) : '';
$nombre_campana = isset($_POST['nombre_campana']) ? trim($_POST['nombre_campana']) : 'Campana ' . date('Y-m-d H:i');
$gateway_id = (int)($_POST['gateway_id'] ?? 1);

// Validar que el gateway exista y esté activo
try {
    $pdo_val = getDB();
    $stmt_val = $pdo_val->prepare("SELECT id FROM gateways WHERE id = ? AND activo = 1");
    $stmt_val->execute([$gateway_id]);
    if (!$stmt_val->fetchColumn()) {
        // Si no existe o está inactivo, usar el primero activo disponible
        $stmt_val = $pdo_val->query("SELECT id FROM gateways WHERE activo = 1 ORDER BY prioridad ASC, id ASC LIMIT 1");
        $gateway_id = (int)$stmt_val->fetchColumn() ?: 1;
    }
} catch (Exception $e) {
    $gateway_id = 1;
}

if (empty($plantilla)) {
    $_SESSION['mensaje'] = '❌ La plantilla esta vacia';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: index.php');
    exit;
}

if (!isset($_FILES['archivo_csv']) || $_FILES['archivo_csv']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['mensaje'] = '❌ Error al subir el CSV';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: index.php');
    exit;
}

$datos = procesarCSV($_FILES['archivo_csv']['tmp_name'], $plantilla);

if (isset($datos['error']) || empty($datos)) {
    $_SESSION['mensaje'] = $datos['error'] ?? '❌ CSV vacio';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: index.php');
    exit;
}

try {
    $pdo = getDB();
    
    $stmt = $pdo->prepare("INSERT INTO campanas (nombre, plantilla, usuario_creacion, gateway_id, estado, total_envios) VALUES (?, ?, ?, ?, 'en_cola', ?)");
    $stmt->execute([
        $nombre_campana, 
        $plantilla, 
        $_SESSION['empleado_usuario'] ?? 'sistema',
        $gateway_id,
        count($datos)
    ]);
    $campana_id = $pdo->lastInsertId();
    
    $stmt = $pdo->prepare("INSERT INTO campana_detalles (campana_id, telefono, nombre, tel_eje, mensaje, estado) 
                           VALUES (?, ?, ?, ?, ?, 'pendiente')");
    foreach ($datos as $r) {
        $stmt->execute([$campana_id, $r['telefono'], $r['nombre'], $r['tel_eje'], $r['mensaje']]);
    }
    
    debugLog("=== COLA CREADA: Campaña #$campana_id con " . count($datos) . " SMS vía GW$gateway_id ===");
    
    $_SESSION['mensaje'] = '✅ Campaña #' . $campana_id . ' creada con ' . count($datos) . ' SMS en GW' . $gateway_id . '. Presiona "Iniciar" para enviarla.';
    $_SESSION['tipo_mensaje'] = 'exito';
    
    header('Location: colas.php');
    exit;
    
} catch (Exception $e) {
    $_SESSION['mensaje'] = '❌ Error: ' . $e->getMessage();
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: index.php');
    exit;
}
?>