<?php
set_time_limit(300); // Permite que el script tarde hasta 5 minutos si es un CSV gigante
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();

$nombre = trim($_POST['nombre_campana'] ?? '');
$cedente = trim($_POST['cedente'] ?? '');
$ejecutivo = trim($_POST['ejecutivo'] ?? '');
$prioridad = (int)($_POST['prioridad'] ?? 2);
$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);
$texto_custom = trim($_POST['texto_custom'] ?? '');
if ($texto_custom === '') $texto_custom = null;
$inicio = $_POST['inicio'] ?? date('Y-m-d').' 08:00:00';
$fin = $_POST['fin'] ?? date('Y-m-d').' 20:00:00';
$estado = isset($_POST['activar_ahora']) ? 'ejecutando' : 'pausada';

$dial_seg = (int)($_POST['dial_seg'] ?? 5);
$intervalo_seg = (int)($_POST['intervalo_seg'] ?? 20);
$timeout_timbrado = (int)($_POST['timeout_timbrado'] ?? 25);
$max_concurrentes = (int)($_POST['max_concurrentes'] ?? 3);

$fecha_inicio = date('Y-m-d', strtotime($inicio)); $hora_inicio = date('H:i:s', strtotime($inicio));
$fecha_fin = date('Y-m-d', strtotime($fin)); $hora_fin = date('H:i:s', strtotime($fin));

if (!$nombre || !$plantilla_id || empty($_FILES['csv']['tmp_name'])) { die(json_encode(['ok' => false, 'error' => 'Faltan datos o CSV.'])); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO ivr_campanas (nombre, cedente, ejecutivo, prioridad, plantilla_id, texto_custom, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado, dial_seg, intervalo_seg, timeout_timbrado, max_concurrentes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $cedente, $ejecutivo, $prioridad, $plantilla_id, $texto_custom, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $estado, $dial_seg, $intervalo_seg, $timeout_timbrado, $max_concurrentes]);
    $campana_id = $pdo->lastInsertId();
    
    $file = $_FILES['csv']['tmp_name']; 
    $handle = fopen($file, "r");
    $primera_fila = fgetcsv($handle, 1000, ",");
    
    // AQUÍ ESTÁ LA MAGIA: Limpiamos el BOM invisible de la primera columna
    if (isset($primera_fila[0])) {
        $primera_fila[0] = preg_replace('/^\xEF\xBB\xBF/', '', $primera_fila[0]);
        $primera_fila[0] = trim($primera_fila[0]);
    }
    
    $encabezados = array_map(function($h) { return strtolower(trim($h)); }, $primera_fila);
    $stmt_insert = $pdo->prepare("INSERT INTO ivr_detalles (campana_id, telefono, nombre, datos_json) VALUES (?, ?, ?, ?)");
    
    $insertados = 0;
    while (($fila = fgetcsv($handle, 1000, ",")) !== false) {
        $registro = []; 
        foreach ($encabezados as $i => $col) { 
            $registro[$col] = trim($fila[$i] ?? ''); 
        }
        
        $telefono = preg_replace('/[^0-9]/', '', $registro['telefono'] ?? '');
        if (strlen($telefono) < 9) continue;
        if (strlen($telefono) == 9 && substr($telefono, 0, 1) == '9') $telefono = '0' . $telefono;
        
        $stmt_insert->execute([$campana_id, $telefono, $registro['nombre'] ?? 'Cliente', json_encode($registro)]);
        $insertados++;
    }
    fclose($handle); $pdo->commit();
    
    $mensaje_estado = ($estado === 'ejecutando') ? 'iniciada' : 'guardada en pausa';
    echo json_encode(['ok' => true, 'mensaje' => "Campaña '$nombre' $mensaje_estado con $insertados números."]);
} catch (Exception $e) { $pdo->rollBack(); echo json_encode(['ok' => false, 'error' => $e->getMessage()]); }
?>
