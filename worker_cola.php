<?php
@set_time_limit(120);
@ini_set('max_execution_time', 120);

require_once 'config.php';

// Si viene de un Cron Job, no pedimos JSON ni verificamos sesión estricta
$es_cron = isset($_GET['cron']) && $_GET['cron'] === '1';

if (!$es_cron) {
    header('Content-Type: application/json; charset=utf-8');
    if (session_status() === PHP_SESSION_NONE) session_start();
}

$campana_id = intval($_GET['campana_id'] ?? 0);
$lote = intval($_GET['lote'] ?? 5);

if ($campana_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID inválido']);
    exit;
}

if ($lote < 1) $lote = 5;
if ($lote > 20) $lote = 20;

try {
    $pdo = getDB();
    
    // Verificar campaña
    $stmt = $pdo->prepare("SELECT * FROM campanas WHERE id = ?");
    $stmt->execute([$campana_id]);
    $campana = $stmt->fetch();
    
    if (!$campana) {
        echo json_encode(['success' => false, 'error' => 'Campaña no encontrada']);
        exit;
    }
    
    $gateway_id = (int)($campana['gateway_id'] ?? 1);
    $gw_data = obtenerDatosGateway($gateway_id);
    
    if (!$gw_data) {
        echo json_encode(['success' => false, 'error' => "Gateway #$gateway_id no disponible"]);
        exit;
    }
    
    if ($campana['estado'] === 'en_cola') {
        $pdo->prepare("UPDATE campanas SET estado = 'ejecutando', fecha_ejecucion = NOW() WHERE id = ?")->execute([$campana_id]);
    }
    
    // Obtener pendientes
    $stmt = $pdo->prepare("SELECT id, telefono, nombre, mensaje FROM campana_detalles 
                           WHERE campana_id = ? AND estado = 'pendiente' 
                           ORDER BY id ASC LIMIT ?");
    $stmt->bindValue(1, $campana_id, PDO::PARAM_INT);
    $stmt->bindValue(2, $lote, PDO::PARAM_INT);
    $stmt->execute();
    $detalles = $stmt->fetchAll();
    
    if (empty($detalles)) {
        // Finalizar campaña si ya no hay pendientes
        $stmt = $pdo->prepare("SELECT COUNT(*) as total, 
            SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as exitosos, 
            SUM(CASE WHEN estado = 'fallido' THEN 1 ELSE 0 END) as fallidos 
            FROM campana_detalles WHERE campana_id = ?");
        $stmt->execute([$campana_id]);
        $stats = $stmt->fetch();
        
        if ($stats['total'] > 0) {
            $pdo->prepare("UPDATE campanas SET estado = 'completada', total_envios = ?, exitosos = ?, fallidos = ?, fecha_ejecucion = NOW() WHERE id = ?")
                ->execute([$stats['total'], $stats['exitosos'], $stats['fallidos'], $campana_id]);
            actualizarReporteDiario(date('Y-m-d'), $stats['exitosos'], $stats['fallidos']);
        }
        
        echo json_encode(['success' => true, 'completado' => true, 'stats' => $stats]);
        exit;
    }
    
    // Procesar lote
    $lote_ok = 0; $lote_fail = 0; $detalles_procesados = [];
    
    foreach ($detalles as $index => $detalle) {
        if ($index > 0) usleep(DELAY_ENTRE_SMS);
        
        $intentos = 0;
        $resultado = null;
        
        while ($intentos < MAX_REINTENTOS) {
            $intentos++;
            $resultado = enviarSMS($detalle['telefono'], $detalle['mensaje'], $campana_id, $detalle['id'], $gateway_id);
            if ($resultado['success']) break;
            if ($intentos < MAX_REINTENTOS) sleep(1);
        }
        
        $puerto_real = puertoRealOpenVox($resultado['puerto'] ?? '?');
        
        if ($resultado['success']) { $lote_ok++; } else { $lote_fail++; }
        
        $detalles_procesados[] = [
            'id' => (int)$detalle['id'],
            'telefono' => $detalle['telefono'],
            'nombre' => $detalle['nombre'] ?: '',
            'estado' => $resultado['success'] ? 'enviado' : 'fallido',
            'puerto' => $puerto_real,
            'error' => $resultado['success'] ? '' : ($resultado['error'] ?: 'Error')
        ];
    }
    
    // Stats actualizadas
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, 
        SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as exitosos, 
        SUM(CASE WHEN estado = 'fallido' THEN 1 ELSE 0 END) as fallidos, 
        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes 
        FROM campana_detalles WHERE campana_id = ?");
    $stmt->execute([$campana_id]);
    $stats = $stmt->fetch();
    
    $pdo->prepare("UPDATE campanas SET exitosos = ?, fallidos = ?, total_envios = ? WHERE id = ?")
        ->execute([$stats['exitosos'], $stats['fallidos'], $stats['total'], $campana_id]);
    
    $completado = ($stats['pendientes'] == 0);
    if ($completado) {
        $pdo->prepare("UPDATE campanas SET estado = 'completada' WHERE id = ?")->execute([$campana_id]);
    }
    
    echo json_encode([
        'success' => true,
        'completado' => $completado,
        'detalles' => $detalles_procesados,
        'stats' => [
            'total' => (int)$stats['total'],
            'exitosos' => (int)$stats['exitosos'],
            'fallidos' => (int)$stats['fallidos'],
            'pendientes' => (int)$stats['pendientes']
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>