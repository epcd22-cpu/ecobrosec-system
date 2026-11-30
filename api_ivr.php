<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Guayaquil');

$pdo = getDB();
$hoy = date('Y-m-d');

// 1. Obtener configuración de la campaña en ejecución
$stmt_cfg = $pdo->query("SELECT id, dial_seg, intervalo_seg, timeout_timbrado, max_concurrentes 
                         FROM ivr_campanas WHERE estado = 'ejecutando' LIMIT 1");
$campana = $stmt_cfg->fetch(PDO::FETCH_ASSOC);

if (!$campana) {
    die(json_encode(['ok' => false, 'mensaje' => 'No hay campañas en ejecución.']));
}

// 2. Leer cuántos espacios libres tiene el worker
$slots = isset($_GET['slots']) ? (int)$_GET['slots'] : (int)$campana['max_concurrentes'];
if ($slots <= 0) {
    // Si no hay espacio (slots=0), devolvemos la config pero sin llamadas.
    die(json_encode([
        'ok' => true, 
        'config' => [
            'dial_seg' => (int)$campana['dial_seg'],
            'intervalo_seg' => (int)$campana['intervalo_seg'],
            'timeout_timbrado' => (int)$campana['timeout_timbrado'],
            'max_concurrentes' => (int)$campana['max_concurrentes']
        ],
        'llamadas' => []
    ]));
}
if ($slots > (int)$campana['max_concurrentes']) {
    $slots = (int)$campana['max_concurrentes'];
}

// 3. Consulta blindada
$sql = "SELECT d.id as detalle_id, d.telefono, d.datos_json, d.intentos, 
        COALESCE(c.texto_custom, p.texto, 'Hola, le hablamos de COBROSEC.') as texto, 
        p.voz
        FROM ivr_detalles d 
        JOIN ivr_campanas c ON d.campana_id = c.id 
        LEFT JOIN ivr_plantillas p ON c.plantilla_id = p.id
        WHERE d.estado = 'pendiente' 
        AND c.estado = 'ejecutando' 
        AND d.intentos < 3
        AND d.telefono NOT IN (
            SELECT telefono FROM ivr_detalles 
            WHERE estado = 'procesado' AND DATE(fecha_procesado) = ?
        )
        GROUP BY d.telefono
        ORDER BY d.id ASC 
        LIMIT $slots";

$stmt = $pdo->prepare($sql); 
$stmt->execute([$hoy]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$rows) { 
    die(json_encode(['ok' => false, 'mensaje' => 'No hay números pendientes.'])); 
}

$llamadas = []; $ids = [];
foreach ($rows as $row) {
    $texto_final = $row['texto']; 
    $datos = json_decode($row['datos_json'], true) ?: [];
    foreach ($datos as $key => $val) { 
        $val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        $texto_final = preg_replace('/\{\s*' . preg_quote($key, '/') . '\s*\}/i', ' ' . $val_formateado . ' ', $texto_final);
    }
    $llamadas[] = [
        'numero' => $row['telefono'], 
        'texto' => trim(preg_replace('/\s+/', ' ', $texto_final)), 
        'voz' => $row['voz'], 
        'id' => $row['detalle_id']
    ];
    $ids[] = $row['detalle_id'];
}

// 4. Marcar como procesados E incrementar intentos
$ids_string = implode(',', $ids);
$pdo->exec("UPDATE ivr_detalles 
            SET estado = 'procesado', 
                intentos = intentos + 1, 
                ultimo_intento = NOW(), 
                fecha_procesado = NOW() 
            WHERE id IN ($ids_string)");

// 5. Devolver los números Y la configuración
echo json_encode([
    'ok' => true, 
    'config' => [
        'dial_seg' => (int)$campana['dial_seg'],
        'intervalo_seg' => (int)$campana['intervalo_seg'],
        'timeout_timbrado' => (int)$campana['timeout_timbrado'],
        'max_concurrentes' => (int)$campana['max_concurrentes']
    ],
    'llamadas' => $llamadas
]);
