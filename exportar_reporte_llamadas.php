<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$campana_id = $_GET['campana_id'] ?? 0;

$stmt = $pdo->prepare("SELECT c.nombre as campana, d.telefono, d.nombre, d.estado_llamada, d.duracion_llamada, d.fecha_procesado 
                       FROM ivr_detalles d 
                       JOIN ivr_campanas c ON d.campana_id = c.id 
                       WHERE d.campana_id = ? 
                       ORDER BY d.fecha_procesado DESC");
$stmt->execute([$campana_id]);
$detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filename = "Reporte_Campana_" . $campana_id . "_" . date('Ymd_His') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
// BOM para que Excel lea bien las tildes
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
// Cabeceras
fputcsv($output, array('Campaña', 'Teléfono', 'Nombre', 'Estado', 'Duración (seg)', 'Fecha/Hora'));

foreach ($detalles as $row) {
    $estado = strtoupper(trim($row['estado_llamada'] ?? 'PROCESANDO'));
    if ($estado === 'ANSWERED') $estado = 'CONTESTADA';
    elseif (strpos($estado, 'NOANSWER') !== false || strpos($estado, 'NO ANSWER') !== false) $estado = 'NO CONTESTADA';
    
    fputcsv($output, array(
        $row['campana'],
        $row['telefono'],
        $row['nombre'],
        $estado,
        $row['duracion_llamada'],
        $row['fecha_procesado']
    ));
}
fclose($output);
exit;
