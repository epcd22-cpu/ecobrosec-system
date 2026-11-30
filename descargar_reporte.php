<?php
// ═══════════════════════════════════════════════════════════════
// DEBUG (quitar después de verificar)
// ═══════════════════════════════════════════════════════════════
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
$debug = isset($_GET['debug']) && $_GET['debug'] == '1';

// Validar ID
if ($id <= 0) {
    if ($debug) die('❌ ID inválido');
    http_response_code(400);
    die('ID inválido');
}

try {
    $pdo = getDB();
    
    // ═══════════════════════════════════════════════════════════════
    // Obtener campaña
    // ═══════════════════════════════════════════════════════════════
    $stmt = $pdo->prepare("SELECT * FROM campanas WHERE id = ?");
    $stmt->execute([$id]);
    $campana = $stmt->fetch();
    
    if (!$campana) {
        if ($debug) die('❌ Campaña no encontrada en BD');
        http_response_code(404);
        die('Campaña no encontrada');
    }
    
    // ═══════════════════════════════════════════════════════════════
    // Obtener detalles - CORREGIDO: campana_id (sin ñ)
    // ═══════════════════════════════════════════════════════════════
    $stmt = $pdo->prepare("SELECT telefono, nombre, tel_eje, mensaje, estado, respuesta, fecha_envio 
                           FROM campana_detalles WHERE campana_id = ? ORDER BY id ASC");
    $stmt->execute([$id]);
    $detalles = $stmt->fetchAll();
    
} catch (Exception $e) {
    if ($debug) die('❌ Error BD: ' . $e->getMessage());
    http_response_code(500);
    die('Error: ' . $e->getMessage());
}

// Si es modo debug, mostrar info y salir
if ($debug) {
    echo "<h1>🔍 Debug del Reporte</h1>";
    echo "<p><strong>Campaña ID:</strong> {$campana['id']}</p>";
    echo "<p><strong>Nombre:</strong> {$campana['nombre']}</p>";
    echo "<p><strong>Total detalles:</strong> " . count($detalles) . "</p>";
    echo "<h2>Primeros 3 registros:</h2>";
    echo "<pre>" . print_r(array_slice($detalles, 0, 3), true) . "</pre>";
    echo "<p><a href='?id={$id}'>Descargar CSV sin debug</a></p>";
    exit;
}

// ═══════════════════════════════════════════════════════════════
// Nombre del archivo
// ═══════════════════════════════════════════════════════════════
$nombre_limpio = preg_replace('/[^A-Za-z0-9_-]/', '_', $campana['nombre']);
$nombre_limpio = substr($nombre_limpio, 0, 40);
$filename = "Reporte_" . $id . "_" . date('Y-m-d') . ".csv";

// ═══════════════════════════════════════════════════════════════
// Headers para descarga
// ═══════════════════════════════════════════════════════════════
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');
header('Cache-Control: must-revalidate, post-check=0, pre-check=0');

// BOM UTF-8 para Excel
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

// Le dice a Excel que use ; como separador
fwrite($output, "sep=;\n");

// ═══════════════════════════════════════════════════════════════
// ENCABEZADOS
// ═══════════════════════════════════════════════════════════════
fputcsv($output, [
    '#',
    'TELÉFONO',
    'NOMBRE',
    'TEL. EJECUTIVO',
    'MENSAJE',
    'ESTADO',
    'RESPUESTA',
    'FECHA DE ENVÍO'
], ';');

// ═══════════════════════════════════════════════════════════════
// DATOS
// ═══════════════════════════════════════════════════════════════
foreach ($detalles as $i => $d) {
    // Limpiar mensaje
    $mensaje = str_replace(["\r\n", "\r", "\n", "\t"], ' ', $d['mensaje'] ?? '');
    $mensaje = preg_replace('/\s+/', ' ', trim($mensaje));
    
    // Limpiar respuesta
    $respuesta = str_replace(["\r\n", "\r", "\n", "\t"], ' ', $d['respuesta'] ?? '');
    $respuesta = preg_replace('/\s+/', ' ', trim($respuesta));
    
    // Fecha formateada
    $fecha = !empty($d['fecha_envio']) 
        ? date('d/m/Y H:i:s', strtotime($d['fecha_envio'])) 
        : '';
    
    fputcsv($output, [
        $i + 1,
        $d['telefono'] ?? '',
        $d['nombre'] ?? '',
        $d['tel_eje'] ?? '',
        $mensaje,
        ucfirst($d['estado'] ?? ''),
        $respuesta,
        $fecha
    ], ';');
}

fclose($output);
exit;
?>