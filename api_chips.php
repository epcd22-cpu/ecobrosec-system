<?php
// ==================================================
// API CHIPS - Operaciones CRUD (con JOIN a nómina)
// v4.1: Plan SMS + Minutos, cantidades, importación y exportación
// ==================================================
require_once 'config.php';
session_start();

header('Content-Type: application/json; charset=utf-8');

$pdo = getDB();
$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

// ═══════════════════════════════════════════════════════════════
// HELPER: Buscar ejecutivo en la nómina por nombre
// ═══════════════════════════════════════════════════════════════
function buscarCedulaEjecutivo($pdo, $nombre) {
    $nombre = trim($nombre);
    if ($nombre === '') return null;
    $stmt = $pdo->prepare("SELECT cedula FROM nomina_trabajadores WHERE UPPER(TRIM(nombre)) COLLATE utf8mb4_general_ci = UPPER(TRIM(?)) COLLATE utf8mb4_general_ci AND activo = 1 LIMIT 1");
    $stmt->execute([$nombre]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ? $row['cedula'] : null;
}

// ═══════════════════════════════════════════════════════════════
// HELPER: Generar código automático
// ═══════════════════════════════════════════════════════════════
function generarCodigoAutomatico($pdo) {
    $maxId = (int)$pdo->query("SELECT COALESCE(MAX(id), 0) FROM chips")->fetchColumn();
    return 'CHIP-' . str_pad((string)($maxId + 1), 4, '0', STR_PAD_LEFT);
}

// ═══════════════════════════════════════════════════════════════
// HELPER: Normalizar número
// ═══════════════════════════════════════════════════════════════
function normalizarNumero($numero) {
    $numero = preg_replace('/[^0-9]/', '', trim((string)$numero));
    if ($numero === '') return '';
    if (strlen($numero) === 9 && $numero[0] === '9') return '0' . $numero;
    return $numero;
}

// ═══════════════════════════════════════════════════════════════
// LISTAR CHIPS
// ═══════════════════════════════════════════════════════════════
if ($accion === 'listar') {
    $where = [];
    $params = [];
    if (!empty($_GET['buscar'])) {
        $where[] = "(c.numero LIKE ? OR c.codigo LIKE ? OR c.ejecutivo LIKE ? OR c.detalle_uso LIKE ? OR c.notas LIKE ? OR c.cedula_ejecutivo LIKE ? OR n.nombre LIKE ?)";
        $buscar = '%' . $_GET['buscar'] . '%';
        for ($i = 0; $i < 7; $i++) $params[] = $buscar;
    }
    if (!empty($_GET['cedula'])) { $where[] = "c.cedula_ejecutivo = ?"; $params[] = $_GET['cedula']; }
    if (!empty($_GET['ejecutivo'])) { $where[] = "(c.ejecutivo = ? OR n.nombre = ?)"; $params[] = $_GET['ejecutivo']; $params[] = $_GET['ejecutivo']; }
    if (!empty($_GET['operadora'])) { $where[] = "c.operadora = ?"; $params[] = $_GET['operadora']; }
    if (!empty($_GET['propietario'])) { $where[] = "c.propietario = ?"; $params[] = $_GET['propietario']; }
    if (!empty($_GET['activo'])) { $where[] = "c.activo_equipo = ?"; $params[] = $_GET['activo'] == 'si' ? 1 : 0; }
    if (!empty($_GET['plan_sms'])) { $where[] = "c.plan_sms = ?"; $params[] = $_GET['plan_sms'] == 'si' ? 1 : 0; }
    if (!empty($_GET['tipo_uso'])) { $where[] = "c.tipo_uso = ?"; $params[] = $_GET['tipo_uso']; }
    if (!empty($_GET['solo_sistema']) && $_GET['solo_sistema'] == '1') { $where[] = "(c.ejecutivo IS NULL OR c.ejecutivo = '')"; }
    if (!empty($_GET['solo_ejecutivos']) && $_GET['solo_ejecutivos'] == '1') { $where[] = "(c.ejecutivo IS NOT NULL AND c.ejecutivo != '')"; }

    $where_sql = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";
    try {
        $stmt = $pdo->prepare("SELECT c.*, n.nombre AS nombre_nomina, n.cargo AS cargo_nomina, n.oficina AS oficina_nomina, n.email AS email_nomina, n.telefono AS telefono_nomina FROM chips c LEFT JOIN nomina_trabajadores n ON n.cedula COLLATE utf8mb4_general_ci = c.cedula_ejecutivo COLLATE utf8mb4_general_ci $where_sql ORDER BY c.id ASC");
        $stmt->execute($params);
        echo json_encode(['success' => true, 'chips' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ═══════════════════════════════════════════════════════════════
// OBTENER Y SUGERIR CÓDIGO
// ═══════════════════════════════════════════════════════════════
if ($accion === 'obtener') {
    try {
        $stmt = $pdo->prepare("SELECT * FROM chips WHERE id = ?");
        $stmt->execute([intval($_GET['id'] ?? 0)]);
        echo json_encode(['success' => true, 'chip' => $stmt->fetch(PDO::FETCH_ASSOC)]);
    } catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
    exit;
}
if ($accion === 'sugerir_codigo') {
    try { echo json_encode(['success' => true, 'codigo' => generarCodigoAutomatico($pdo)]); } 
    catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
    exit;
}

// ═══════════════════════════════════════════════════════════════
// CREAR CHIP
// ═══════════════════════════════════════════════════════════════
if ($accion === 'crear') {
    $numero = normalizarNumero($_POST['numero'] ?? '');
    $codigo = trim($_POST['codigo'] ?? '');
    $tipo_uso = strtoupper(trim($_POST['tipo_uso'] ?? 'PERSONAL'));
    $ejecutivo = trim($_POST['ejecutivo'] ?? '');
    $detalle_uso = trim($_POST['detalle_uso'] ?? '');
    $activo_equipo = isset($_POST['activo_equipo']) ? 1 : 0;
    $propietario = $_POST['propietario'] ?? 'EMPRESA';
    $operadora = trim($_POST['operadora'] ?? '');
    $plan_sms = isset($_POST['plan_sms']) ? 1 : 0;
    $tiene_plan_minutos = isset($_POST['tiene_plan_minutos']) ? 1 : 0;
    $cant_mensajes = intval($_POST['cant_mensajes'] ?? 0);
    $cant_minutos = intval($_POST['cant_minutos'] ?? 0);
    $categoria = $_POST['categoria'] ?? 'TEL_EMPRESA';
    $notas = trim($_POST['notas'] ?? '');

    if ($numero === '') { echo json_encode(['success' => false, 'error' => 'El número es obligatorio']); exit; }
    if (!in_array($tipo_uso, ['PERSONAL', 'SISTEMA', 'AUTOMATICO'], true)) $tipo_uso = 'PERSONAL';
    if ($tipo_uso === 'PERSONAL' && $ejecutivo === '') { echo json_encode(['success' => false, 'error' => 'Los chips personales requieren un ejecutivo']); exit; }

    $cedula_ejecutivo = null;
    if ($ejecutivo !== '') {
        $cedula_ejecutivo = buscarCedulaEjecutivo($pdo, $ejecutivo);
        if (!$cedula_ejecutivo) { echo json_encode(['success' => false, 'error' => 'El ejecutivo no existe en la nómina']); exit; }
    }

    if ($codigo === '') $codigo = generarCodigoAutomatico($pdo);
    $stmt = $pdo->prepare("SELECT id FROM chips WHERE codigo = ?");
    $stmt->execute([$codigo]);
    if ($stmt->fetch()) { echo json_encode(['success' => false, 'error' => 'El código ya está en uso']); exit; }

    try {
        $stmt = $pdo->prepare("INSERT INTO chips (numero, codigo, tipo_uso, ejecutivo, cedula_ejecutivo, detalle_uso, activo_equipo, propietario, operadora, plan_sms, tiene_plan_minutos, cant_mensajes, cant_minutos, categoria, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$numero, $codigo, $tipo_uso, $ejecutivo !== '' ? $ejecutivo : null, $cedula_ejecutivo, $detalle_uso, $activo_equipo, $propietario, $operadora, $plan_sms, $tiene_plan_minutos, $cant_mensajes, $cant_minutos, $categoria, $notas]);
        echo json_encode(['success' => true, 'id' => $pdo->lastInsertId(), 'codigo' => $codigo, 'mensaje' => 'Chip creado correctamente']);
    } catch (Exception $e) { echo json_encode(['success' => false, 'error' => 'Error al crear: ' . $e->getMessage()]); }
    exit;
}

// ═══════════════════════════════════════════════════════════════
// EDITAR CHIP
// ═══════════════════════════════════════════════════════════════
if ($accion === 'editar') {
    $id = intval($_POST['id'] ?? 0);
    $numero = normalizarNumero($_POST['numero'] ?? '');
    $codigo = trim($_POST['codigo'] ?? '');
    $tipo_uso = strtoupper(trim($_POST['tipo_uso'] ?? 'PERSONAL'));
    $ejecutivo = trim($_POST['ejecutivo'] ?? '');
    $detalle_uso = trim($_POST['detalle_uso'] ?? '');
    $activo_equipo = isset($_POST['activo_equipo']) ? 1 : 0;
    $propietario = $_POST['propietario'] ?? 'EMPRESA';
    $operadora = trim($_POST['operadora'] ?? '');
    $plan_sms = isset($_POST['plan_sms']) ? 1 : 0;
    $tiene_plan_minutos = isset($_POST['tiene_plan_minutos']) ? 1 : 0;
    $cant_mensajes = intval($_POST['cant_mensajes'] ?? 0);
    $cant_minutos = intval($_POST['cant_minutos'] ?? 0);
    $categoria = $_POST['categoria'] ?? 'TEL_EMPRESA';
    $notas = trim($_POST['notas'] ?? '');

    if ($id <= 0 || $numero === '') { echo json_encode(['success' => false, 'error' => 'Datos incompletos']); exit; }
    if (!in_array($tipo_uso, ['PERSONAL', 'SISTEMA', 'AUTOMATICO'], true)) $tipo_uso = 'PERSONAL';
    if ($tipo_uso === 'PERSONAL' && $ejecutivo === '') { echo json_encode(['success' => false, 'error' => 'Los chips personales requieren un ejecutivo']); exit; }

    $cedula_ejecutivo = null;
    if ($ejecutivo !== '') {
        $cedula_ejecutivo = buscarCedulaEjecutivo($pdo, $ejecutivo);
        if (!$cedula_ejecutivo) { echo json_encode(['success' => false, 'error' => 'El ejecutivo no existe en la nómina']); exit; }
    }

    if ($codigo === '') {
        $stmt = $pdo->prepare("SELECT codigo FROM chips WHERE id = ?");
        $stmt->execute([$id]);
        $codigo = (string)$stmt->fetchColumn();
        if ($codigo === '') $codigo = generarCodigoAutomatico($pdo);
    }
    $stmt = $pdo->prepare("SELECT id FROM chips WHERE codigo = ? AND id != ?");
    $stmt->execute([$codigo, $id]);
    if ($stmt->fetch()) { echo json_encode(['success' => false, 'error' => 'El código ya está en uso por otro chip']); exit; }

    try {
        $stmt = $pdo->prepare("UPDATE chips SET numero = ?, codigo = ?, tipo_uso = ?, ejecutivo = ?, cedula_ejecutivo = ?, detalle_uso = ?, activo_equipo = ?, propietario = ?, operadora = ?, plan_sms = ?, tiene_plan_minutos = ?, cant_mensajes = ?, cant_minutos = ?, categoria = ?, notas = ? WHERE id = ?");
        $stmt->execute([$numero, $codigo, $tipo_uso, $ejecutivo !== '' ? $ejecutivo : null, $cedula_ejecutivo, $detalle_uso, $activo_equipo, $propietario, $operadora, $plan_sms, $tiene_plan_minutos, $cant_mensajes, $cant_minutos, $categoria, $notas, $id]);
        echo json_encode(['success' => true, 'mensaje' => 'Chip actualizado correctamente']);
    } catch (Exception $e) { echo json_encode(['success' => false, 'error' => 'Error al editar: ' . $e->getMessage()]); }
    exit;
}

// ═══════════════════════════════════════════════════════════════
// ELIMINAR CHIP
// ═══════════════════════════════════════════════════════════════
if ($accion === 'eliminar') {
    $id = intval($_POST['id'] ?? 0);
    if ($id <= 0) { echo json_encode(['success' => false, 'error' => 'ID inválido']); exit; }
    try {
        $stmt = $pdo->prepare("DELETE FROM chips WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'mensaje' => 'Chip eliminado']);
    } catch (Exception $e) { echo json_encode(['success' => false, 'error' => 'Error al eliminar: ' . $e->getMessage()]); }
    exit;
}

// ═══════════════════════════════════════════════════════════════
// IMPORTAR MÚLTIPLES CHIPS (desde CSV)
// ═══════════════════════════════════════════════════════════════
if ($accion === 'importar') {
    if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) { echo json_encode(['success' => false, 'error' => 'Error al subir el archivo']); exit; }
    $contenido = file_get_contents($_FILES['archivo']['tmp_name']);
    if (substr($contenido, 0, 3) === "\xEF\xBB\xBF") $contenido = substr($contenido, 3);
    $contenido = str_replace(["\r\n", "\r"], "\n", $contenido);
    $tmp = $_FILES['archivo']['tmp_name'] . '.clean';
    file_put_contents($tmp, $contenido);

    $importados = 0; $errores = 0; $sin_nomina = 0;
    if (($handle = fopen($tmp, 'r')) !== false) {
        $primera = fgets($handle); rewind($handle);
        $del = (strpos($primera, ';') !== false) ? ';' : ',';
        $encabezados = array_map(fn($h) => strtolower(trim((string)$h)), fgetcsv($handle, 0, $del) ?: []);

        while (($fila = fgetcsv($handle, 0, $del)) !== false) {
            $fila = array_pad($fila, count($encabezados), '');
            $reg = [];
            foreach ($encabezados as $i => $col) { $reg[$col] = trim((string)($fila[$i] ?? '')); }
            $reg['numero'] = normalizarNumero($reg['numero'] ?? '');
            if ($reg['numero'] === '') { $errores++; continue; }

            $tipo_uso = strtoupper($reg['tipo_uso'] ?? 'PERSONAL');
            if (!in_array($tipo_uso, ['PERSONAL', 'SISTEMA', 'AUTOMATICO'], true)) $tipo_uso = 'PERSONAL';
            $ejecutivo = trim((string)($reg['ejecutivo'] ?? ''));
            $cedula_ejecutivo = null;

            if ($tipo_uso === 'PERSONAL') {
                if ($ejecutivo === '') { $errores++; continue; }
                $cedula_ejecutivo = buscarCedulaEjecutivo($pdo, $ejecutivo);
                if (!$cedula_ejecutivo) { $sin_nomina++; continue; }
            } elseif ($ejecutivo !== '') {
                $cedula_ejecutivo = buscarCedulaEjecutivo($pdo, $ejecutivo);
            }

            $codigo = trim((string)($reg['codigo'] ?? ''));
            if ($codigo === '') $codigo = generarCodigoAutomatico($pdo);

            try {
                $stmt = $pdo->prepare("INSERT INTO chips (numero, codigo, tipo_uso, ejecutivo, cedula_ejecutivo, detalle_uso, activo_equipo, propietario, operadora, plan_sms, tiene_plan_minutos, cant_mensajes, cant_minutos, categoria, notas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE codigo = VALUES(codigo), tipo_uso = VALUES(tipo_uso), ejecutivo = VALUES(ejecutivo), cedula_ejecutivo = VALUES(cedula_ejecutivo), detalle_uso = VALUES(detalle_uso), activo_equipo = VALUES(activo_equipo), propietario = VALUES(propietario), operadora = VALUES(operadora), plan_sms = VALUES(plan_sms), tiene_plan_minutos = VALUES(tiene_plan_minutos), cant_mensajes = VALUES(cant_mensajes), cant_minutos = VALUES(cant_minutos), categoria = VALUES(categoria), notas = VALUES(notas)");
                $stmt->execute([$reg['numero'], $codigo, $tipo_uso, $ejecutivo !== '' ? $ejecutivo : null, $cedula_ejecutivo, $reg['detalle_uso'] ?? '', !empty($reg['activo_equipo']) && strtoupper($reg['activo_equipo']) === 'SI' ? 1 : 0, strtoupper($reg['propietario'] ?? 'EMPRESA'), $reg['operadora'] ?? '', !empty($reg['plan_sms']) && strtoupper($reg['plan_sms']) === 'SI' ? 1 : 0, !empty($reg['tiene_plan_minutos']) && strtoupper($reg['tiene_plan_minutos']) === 'SI' ? 1 : 0, !empty($reg['cant_mensajes']) ? intval($reg['cant_mensajes']) : 0, !empty($reg['cant_minutos']) ? intval($reg['cant_minutos']) : 0, $reg['categoria'] ?? 'TEL_EMPRESA', $reg['notas'] ?? '']);
                $importados++;
            } catch (Exception $e) { $errores++; }
        }
        fclose($handle); @unlink($tmp);
    }
    echo json_encode(['success' => true, 'importados' => $importados, 'errores' => $errores, 'sin_nomina' => $sin_nomina]);
    exit;
}

// ═══════════════════════════════════════════════════════════════
// ESTADÍSTICAS Y EXPORTAR CSV
// ═══════════════════════════════════════════════════════════════
if ($accion === 'stats') {
    try {
        $stats = [];
        $stats['general'] = $pdo->query("SELECT COUNT(*) as total, SUM(activo_equipo) as activos, SUM(plan_sms) as con_sms, COUNT(DISTINCT operadora) as operadoras, COUNT(DISTINCT ejecutivo) as ejecutivos FROM chips")->fetch(PDO::FETCH_ASSOC);
        $stats['por_operadora']  = $pdo->query("SELECT operadora, COUNT(*) as total FROM chips WHERE operadora != '' GROUP BY operadora ORDER BY total DESC")->fetchAll(PDO::FETCH_ASSOC);
        $stats['por_ejecutivo']  = $pdo->query("SELECT ejecutivo, COUNT(*) as total FROM chips WHERE ejecutivo IS NOT NULL AND ejecutivo != '' GROUP BY ejecutivo ORDER BY total DESC")->fetchAll(PDO::FETCH_ASSOC);
        $stats['por_propietario']= $pdo->query("SELECT propietario, COUNT(*) as total FROM chips GROUP BY propietario")->fetchAll(PDO::FETCH_ASSOC);
        $stats['por_tipo_uso']   = $pdo->query("SELECT tipo_uso, COUNT(*) as total FROM chips GROUP BY tipo_uso")->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'stats' => $stats]);
    } catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
    exit;
}

if ($accion === 'exportar') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="chips_' . date('Y-m-d') . '.csv"');
    echo "\xEF\xBB\xBF";
    $output = fopen('php://output', 'w');
    fwrite($output, "sep=;\n");
    fputcsv($output, ['ID', 'Número', 'Código', 'Tipo de Uso', 'Ejecutivo', 'Cédula Ejecutivo', 'Detalle de uso', 'Activo equipo', 'Propietario', 'Operadora', 'Plan SMS', 'Cant. Mensajes', 'Plan Minutos', 'Cant. Minutos', 'Categoría', 'Notas'], ';');
    $stmt = $pdo->query("SELECT * FROM chips ORDER BY id ASC");
    while ($chip = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [$chip['id'], $chip['numero'], $chip['codigo'] ?? '', $chip['tipo_uso'] ?? 'PERSONAL', $chip['ejecutivo'] ?? '', $chip['cedula_ejecutivo'] ?? '', $chip['detalle_uso'], $chip['activo_equipo'] ? 'SI' : 'NO', $chip['propietario'], $chip['operadora'], $chip['plan_sms'] ? 'SI' : 'NO', $chip['cant_mensajes'] ?? 0, $chip['tiene_plan_minutos'] ? 'SI' : 'NO', $chip['cant_minutos'] ?? 0, $chip['categoria'], $chip['notas']], ';');
    }
    fclose($output);
    exit;
}

echo json_encode(['success' => false, 'error' => 'Acción no reconocida: ' . $accion]);
?>