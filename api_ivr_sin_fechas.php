<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Guayaquil');

$pdo = getDB();

// Consulta forzada sin fechas ni horas
$sql = "SELECT d.id as detalle_id, d.telefono, d.datos_json, 
        COALESCE(c.texto_custom, p.texto, 'Hola, le hablamos de COBROSEC.') as texto, 
        p.voz, d.campana_id, c.nombre as nombre_campana
        FROM ivr_detalles d 
        JOIN ivr_campanas c ON d.campana_id = c.id 
        LEFT JOIN ivr_plantillas p ON c.plantilla_id = p.id
        WHERE d.estado = 'pendiente' AND c.estado = 'ejecutando' 
        ORDER BY c.prioridad ASC, d.id ASC 
        LIMIT 5";

$stmt = $pdo->prepare($sql); 
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$rows) { 
    die(json_encode(['ok' => false, 'mensaje' => 'No hay números pendientes (Consulta sin fechas falló).'])); 
}

$llamadas = []; $ids = [];
foreach ($rows as $row) {
    $texto_final = $row['texto']; 
    $datos = json_decode($row['datos_json'], true) ?: [];
    foreach ($datos as $key => $val) { 
        $val_formateado = mb_convert_case($val, MB_CASE_TITLE, "UTF-8");
        $texto_final = preg_replace('/\\{' . preg_quote($key, '/') . '\\}/i', $val_formateado, $texto_final);
    }
    $llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz']];
    $ids[] = $row['detalle_id'];
}

$ids_string = implode(',', $ids);
$pdo->exec("UPDATE ivr_detalles SET estado = 'procesado', fecha_procesado = NOW() WHERE id IN ($ids_string)");

echo json_encode(['ok' => true, 'llamadas' => $llamadas]);
?>
