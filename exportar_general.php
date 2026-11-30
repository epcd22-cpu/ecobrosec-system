<?php
require_once 'config.php';

$pdo = getDB();

$fecha_desde = isset($_GET['desde']) && !empty($_GET['desde']) ? $_GET['desde'] : null;
$fecha_hasta = isset($_GET['hasta']) && !empty($_GET['hasta']) ? $_GET['hasta'] : date('Y-m-d');
$filtro_estado = $_GET['estado'] ?? 'todas';

$where = ["DATE(c.fecha_creacion) <= ?"];
$params = [$fecha_hasta];

if ($fecha_desde) {
    $where[] = "DATE(c.fecha_creacion) >= ?";
    $params[] = $fecha_desde;
}

if ($filtro_estado !== 'todas') {
    $where[] = "c.estado = ?";
    $params[] = $filtro_estado;
}

$where_sql = "WHERE " . implode(' AND ', $where);

$stmt = $pdo->prepare("SELECT c.* FROM campanas c $where_sql ORDER BY c.id DESC");
$stmt->execute($params);
$campanas = $stmt->fetchAll();

$filename = "Reporte_General_" . date('Y-m-d_H-i') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');
fwrite($output, "sep=;\n");

fputcsv($output, [
    '#',
    'NOMBRE DE CAMPAÑA',
    'ESTADO',
    'FECHA CREACIÓN',
    'FECHA EJECUCIÓN',
    'TOTAL ENVIOS',
    'EXITOSOS',
    'FALLIDOS',
    'TASA DE ÉXITO',
    'USUARIO'
], ';');

foreach ($campanas as $c) {
    $total = (int)$c['total_envios'];
    $tasa = $total > 0 ? round(($c['exitosos'] / $total) * 100, 2) . '%' : '0%';
    
    fputcsv($output, [
        $c['id'],
        $c['nombre'],
        strtoupper($c['estado']),
        date('d/m/Y H:i:s', strtotime($c['fecha_creacion'])),
        $c['fecha_ejecucion'] ? date('d/m/Y H:i:s', strtotime($c['fecha_ejecucion'])) : '',
        $total,
        (int)$c['exitosos'],
        (int)$c['fallidos'],
        $tasa,
        $c['usuario_creacion'] ?? 'sistema'
    ], ';');
}

fclose($output);
exit;
?>