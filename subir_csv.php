<?php
// public/subir_csv.php
// Sistema de envío masivo desde CSV - 3 Pasos
// v5: Estilo SMS + fix selector .paso

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

ini_set('upload_max_filesize', '20M');
ini_set('post_max_size', '20M');
ini_set('max_execution_time', '300');
ini_set('memory_limit', '256M');

require_once __DIR__ . '/../config/mail_config.php';
require_once __DIR__ . '/../src/MailSender.php';

$usuario_actual = $_SESSION['empleado_usuario'] ?? $_SESSION['usuario'] ?? 'admin';

// ═══════════════════════════════════════════════════════════
// FUNCIONES
// ═══════════════════════════════════════════════════════════
function buscarColumna($headers, $posibles) {
    foreach ($headers as $idx => $header) {
        $h = strtolower(trim($header));
        foreach ($posibles as $b) {
            $bc = strtolower(trim($b));
            if ($h === $bc || strpos($h, $bc) !== false || strpos($bc, $h) !== false) return $idx;
        }
    }
    return false;
}

function leerCSVDesdeTexto($texto) {
    $datos = [];
    if (empty($texto)) return $datos;
    $texto = str_replace(["\r\n", "\r"], "\n", $texto);
    $handle = fopen('php://memory', 'r+');
    fwrite($handle, $texto);
    rewind($handle);
    $primera = fgets($handle);
    rewind($handle);
    $delim = (strpos($primera, ';') !== false && strpos($primera, ',') === false) ? ';' : ',';
    $headers = fgetcsv($handle, 0, $delim);
    if (!$headers) { fclose($handle); return $datos; }
    $headers = array_map('trim', array_map('strtolower', $headers));
    $c_correo = false; $c_nombre = false; $c_ci = false; $c_ref = false; $c_tel = false; $c_ceje = false;
    foreach ($headers as $idx => $h) {
        if ($h === 'correo' || $h === 'email' || $h === 'mail') $c_correo = $idx;
        elseif ($h === 'nombre' || $h === 'cliente' || $h === 'deudor') $c_nombre = $idx;
        elseif ($h === 'ci' || $h === 'cedula' || $h === 'identificacion') $c_ci = $idx;
        elseif ($h === 'referencia' || $h === 'ref' || $h === 'operacion') $c_ref = $idx;
        elseif (strpos($h, 'telefono') !== false || strpos($h, 'celular') !== false || strpos($h, 'contacto') !== false) $c_tel = $idx;
        elseif (strpos($h, 'correo_ejecutivo') !== false || strpos($h, 'email_ejecutivo') !== false || strpos($h, 'ejecutivo') !== false) $c_ceje = $idx;
    }
    if ($c_correo === false && count($headers) > 0) $c_correo = 0;
    while (($row = fgetcsv($handle, 0, $delim)) !== false) {
        if (empty(array_filter($row))) continue;
        $correo = ($c_correo !== false && isset($row[$c_correo])) ? trim($row[$c_correo]) : '';
        if (empty($correo)) foreach ($row as $v) if (filter_var(trim($v), FILTER_VALIDATE_EMAIL)) { $correo = trim($v); break; }
        if (empty($correo) && isset($row[0])) $correo = trim($row[0]);
        if (empty($correo) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) continue;
        $fila = [
            'correo' => $correo,
            'nombre' => ($c_nombre !== false && isset($row[$c_nombre])) ? trim($row[$c_nombre]) : '',
            'ci' => ($c_ci !== false && isset($row[$c_ci])) ? trim($row[$c_ci]) : '',
            'referencia' => ($c_ref !== false && isset($row[$c_ref])) ? trim($row[$c_ref]) : '',
            'telefono' => ($c_tel !== false && isset($row[$c_tel])) ? trim($row[$c_tel]) : '',
            'correo_ejecutivo' => ($c_ceje !== false && isset($row[$c_ceje])) ? trim($row[$c_ceje]) : ''
        ];
        if (empty($fila['nombre'])) $fila['nombre'] = explode('@', $correo)[0];
        $datos[] = $fila;
    }
    fclose($handle);
    return $datos;
}

function reemplazarVariables($texto, $fila) {
    $vars = [
        '{NOMBRE}' => $fila['nombre'] ?? '', '{CORREO}' => $fila['correo'] ?? '',
        '{CI}' => $fila['ci'] ?? '', '{REFERENCIA}' => $fila['referencia'] ?? '',
        '{TELEFONO_EJECUTIVO}' => $fila['telefono'] ?? '', '{TELEFONOS_EJECUTIVO}' => $fila['telefono'] ?? '',
        '{CORREO_EJECUTIVO}' => $fila['correo_ejecutivo'] ?? '',
        '{FECHA}' => date('d/m/Y'), '{EMPRESA}' => 'COBROSEC',
    ];
    return str_replace(array_keys($vars), array_values($vars), $texto);
}

function procesarEnvioAutomatico($sender, $datos, $asunto, $conn, $campana_id, $plantilla_id = null) {
    $enviados = 0; $errores = 0; $total = count($datos);
    $plantilla_cuerpo = '';
    if ($plantilla_id) {
        $stmt = $conn->prepare("SELECT cuerpo FROM plantillas_correo WHERE id = ?");
        $stmt->execute([$plantilla_id]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($p) $plantilla_cuerpo = $p['cuerpo'];
    }
    foreach ($datos as $i => $fila) {
        $destino = $fila['correo'];
        $asunto_final = !empty($asunto) ? $asunto : 'Comunicado importante';
        $mensaje = !empty($plantilla_cuerpo)
            ? reemplazarVariables($plantilla_cuerpo, $fila)
            : "Estimado(a) " . ($fila['nombre'] ?: 'Cliente') . ",\n\nNos comunicamos...\n\nAtentamente,\nCOBROSEC";
        $r = $sender->enviarCorreo($destino, $asunto_final, $mensaje);
        $estado = $r['success'] ? 'enviado' : 'error';
        $err = $r['success'] ? null : $r['error'];
        $stmt = $conn->prepare("UPDATE detalle_campana SET estado = ?, mensaje_error = ?, fecha_envio = NOW() WHERE campana_id = ? AND destinatario = ?");
        $stmt->execute([$estado, $err, $campana_id, $destino]);
        if ($r['success']) $enviados++; else $errores++;
        $prog = round((($i + 1) / $total) * 100, 1);
        $stmt = $conn->prepare("UPDATE campanas_envio SET enviados = ?, errores = ?, progreso = ? WHERE id = ?");
        $stmt->execute([$enviados, $errores, $prog, $campana_id]);
        if (($i + 1) % 10 == 0) sleep(2); else usleep(200000);
    }
    return ['total' => $total, 'enviados' => $enviados, 'errores' => $errores];
}

// ═══════════════════════════════════════════════════════════
// CONEXIÓN BD
// ═══════════════════════════════════════════════════════════
$conn = null; $db = null; $mensaje_error = null; $mensaje_exito = null; $cuentas_disponibles = [];
try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    $cuentas_disponibles = $db->getCuentasActivas();
} catch (Throwable $e) {
    $conn = null;
    $mensaje_error = 'Error de conexión: ' . $e->getMessage();
}

// ═══════════════════════════════════════════════════════════
// PROCESAR JSON (antes de HTML)
// ═══════════════════════════════════════════════════════════
$accion_post = $_POST['accion'] ?? '';
$acciones_json = ['guardar_archivo_temporal', 'crear_plantilla', 'editar_plantilla', 'eliminar_plantilla'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($accion_post, $acciones_json)) {
    header('Content-Type: application/json; charset=utf-8');
    if ($conn === null) { echo json_encode(['success' => false, 'error' => 'Sin conexión']); exit; }

    if ($accion_post === 'guardar_archivo_temporal') {
        if (isset($_FILES['archivo_csv']) && $_FILES['archivo_csv']['error'] === UPLOAD_ERR_OK) {
            $content = file_get_contents($_FILES['archivo_csv']['tmp_name']);
            if ($content !== false) {
                $_SESSION['archivo_csv_temporal'] = $content;
                echo json_encode(['success' => true]);
            } else echo json_encode(['success' => false, 'error' => 'Error al leer el archivo']);
        } else echo json_encode(['success' => false, 'error' => 'Código: ' . ($_FILES['archivo_csv']['error'] ?? '?')]);
        exit;
    }

    if ($accion_post === 'crear_plantilla') {
        $n = trim($_POST['nombre'] ?? ''); $c = trim($_POST['cuerpo'] ?? '');
        if (empty($n) || empty($c)) { echo json_encode(['success' => false, 'error' => 'Nombre y cuerpo obligatorios']); exit; }
        try {
            $stmt = $conn->prepare("INSERT INTO plantillas_correo (nombre, asunto, cuerpo, usuario) VALUES (?, '', ?, ?)");
            $stmt->execute([$n, $c, $usuario_actual]);
            $id = $conn->lastInsertId();
            $stmt = $conn->prepare("SELECT id, nombre, cuerpo, created_at FROM plantillas_correo WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'plantilla' => $stmt->fetch(PDO::FETCH_ASSOC)]);
        } catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
        exit;
    }

    if ($accion_post === 'editar_plantilla') {
        $id = $_POST['id'] ?? null; $n = trim($_POST['nombre'] ?? ''); $c = trim($_POST['cuerpo'] ?? '');
        if (!$id || empty($n) || empty($c)) { echo json_encode(['success' => false, 'error' => 'Campos obligatorios']); exit; }
        try {
            $stmt = $conn->prepare("UPDATE plantillas_correo SET nombre = ?, asunto = '', cuerpo = ? WHERE id = ? AND usuario = ?");
            $stmt->execute([$n, $c, $id, $usuario_actual]);
            $stmt = $conn->prepare("SELECT id, nombre, cuerpo, created_at FROM plantillas_correo WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'plantilla' => $stmt->fetch(PDO::FETCH_ASSOC)]);
        } catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
        exit;
    }

    if ($accion_post === 'eliminar_plantilla') {
        $id = $_POST['id'] ?? null;
        if (!$id) { echo json_encode(['success' => false, 'error' => 'ID no proporcionado']); exit; }
        try {
            $stmt = $conn->prepare("DELETE FROM plantillas_correo WHERE id = ? AND usuario = ?");
            $stmt->execute([$id, $usuario_actual]);
            echo json_encode(['success' => true]);
        } catch (Exception $e) { echo json_encode(['success' => false, 'error' => $e->getMessage()]); }
        exit;
    }
}

// ═══════════════════════════════════════════════════════════
// PROCESAR HTML ACTIONS (redirect)
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $conn !== null) {
    $campana_id = $_POST['campana_id'] ?? null;

    if ($accion_post === 'eliminar' && $campana_id) {
        $conn->prepare("DELETE FROM detalle_campana WHERE campana_id = ?")->execute([$campana_id]);
        $conn->prepare("DELETE FROM campanas_envio WHERE id = ?")->execute([$campana_id]);
        $mensaje_exito = 'Campaña eliminada correctamente';
    }
    if ($accion_post === 'detener' && $campana_id) {
        $conn->prepare("UPDATE campanas_envio SET estado = 'detenido' WHERE id = ?")->execute([$campana_id]);
        $mensaje_exito = 'Campaña detenida';
    }
    if ($accion_post === 'iniciar' && $campana_id) {
        $stmt = $conn->prepare("SELECT * FROM campanas_envio WHERE id = ?");
        $stmt->execute([$campana_id]);
        $camp = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($camp) {
            $conn->prepare("UPDATE campanas_envio SET estado = 'procesando', fecha_inicio = NOW() WHERE id = ?")->execute([$campana_id]);
            $datos = leerCSVDesdeTexto($camp['archivo_csv']);
            if (!empty($datos)) {
                try {
                    $sender = new MailSender($camp['cuenta_id'] ?? null);
                    procesarEnvioAutomatico($sender, $datos, $camp['asunto'] ?? '', $conn, $campana_id, $camp['plantilla_id'] ?? null);
                    $conn->prepare("UPDATE campanas_envio SET estado = 'completado', progreso = 100, fecha_fin = NOW() WHERE id = ?")->execute([$campana_id]);
                    $mensaje_exito = 'Campaña completada exitosamente';
                } catch (Exception $e) {
                    $mensaje_error = $e->getMessage();
                    $conn->prepare("UPDATE campanas_envio SET estado = 'error' WHERE id = ?")->execute([$campana_id]);
                }
            } else {
                $mensaje_error = 'No se encontraron datos';
                $conn->prepare("UPDATE campanas_envio SET estado = 'error' WHERE id = ?")->execute([$campana_id]);
            }
        }
    }
    if ($accion_post === 'guardar_campana') {
        $nombre_doc = $_POST['nombre_documento'] ?? '';
        $cuenta_id = $_POST['cuenta_id'] ?? null;
        $asunto = $_POST['asunto'] ?? '';
        $plantilla_id = $_POST['plantilla_id'] ?? null;
        $cuerpo_editado = $_POST['cuerpo_editado'] ?? '';
        $csv_data = $_SESSION['archivo_csv_temporal'] ?? null;
        if ($csv_data) {
            $cuenta_email = '';
            foreach ($cuentas_disponibles as $c) if ($c['id'] == $cuenta_id) { $cuenta_email = $c['email']; break; }
            $datos = leerCSVDesdeTexto($csv_data);
            if (empty($datos)) {
                $mensaje_error = 'No se pudieron leer datos del CSV.';
            } else {
                if (!empty($cuerpo_editado) && $plantilla_id) {
                    $conn->prepare("UPDATE plantillas_correo SET cuerpo = ? WHERE id = ?")->execute([$cuerpo_editado, $plantilla_id]);
                }
                $stmt = $conn->prepare("INSERT INTO campanas_envio (nombre_documento, usuario, cuenta_email, cuenta_id, total, estado, progreso, archivo_csv, asunto, plantilla_id, created_at) VALUES (?, ?, ?, ?, ?, 'pendiente', 0, ?, ?, ?, NOW())");
                $stmt->execute([$nombre_doc, $usuario_actual, $cuenta_email, $cuenta_id, count($datos), $csv_data, $asunto, $plantilla_id]);
                $nid = $conn->lastInsertId();
                $stmt = $conn->prepare("INSERT INTO detalle_campana (campana_id, destinatario, nombre, estado) VALUES (?, ?, ?, 'pendiente')");
                foreach ($datos as $f) $stmt->execute([$nid, $f['correo'], $f['nombre'] ?? '']);
                unset($_SESSION['archivo_csv_temporal']);
                header("Location: ?page=1&page_plantillas=1");
                exit;
            }
        } else $mensaje_error = 'No se encontró el archivo CSV.';
    }
}

// ═══════════════════════════════════════════════════════════
// SIDEBAR + DATOS
// ═══════════════════════════════════════════════════════════
$__menu = $_SERVER['DOCUMENT_ROOT'] . '/rem_system/sistema-sms/menu.php';
if (file_exists($__menu)) require_once $__menu;

$campanas = []; $plantillas = []; $total_plantillas = 0; $total_paginas_plantillas = 1; $pagina_plantillas = 1;

$pagina_actual = max(1, (int)($_GET['page'] ?? 1));
$por_pag = 6;
$offset = ($pagina_actual - 1) * $por_pag;
$total_campanas = 0; $total_paginas_campanas = 1;

if ($conn !== null) {
    try {
        $total_campanas = (int)$conn->query("SELECT COUNT(*) FROM campanas_envio")->fetchColumn();
        $total_paginas_campanas = max(1, ceil($total_campanas / $por_pag));
        if ($pagina_actual > $total_paginas_campanas) { $pagina_actual = $total_paginas_campanas; $offset = ($pagina_actual - 1) * $por_pag; }
        $campanas = $conn->query("SELECT c.*, (SELECT COUNT(*) FROM detalle_campana WHERE campana_id=c.id AND estado='enviado') as enviados_real, (SELECT COUNT(*) FROM detalle_campana WHERE campana_id=c.id AND estado='error') as errores_real FROM campanas_envio c ORDER BY c.id DESC LIMIT $por_pag OFFSET $offset")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { $campanas = []; }

    $pagina_plantillas = max(1, (int)($_GET['page_plantillas'] ?? 1));
    $por_pag_pl = 6;
    $offset_pl = ($pagina_plantillas - 1) * $por_pag_pl;
    try {
        $stmt = $conn->prepare("SELECT COUNT(*) FROM plantillas_correo WHERE usuario = ? AND activo = 1");
        $stmt->execute([$usuario_actual]);
        $total_plantillas = (int)$stmt->fetchColumn();
        $total_paginas_plantillas = max(1, ceil($total_plantillas / $por_pag_pl));
        if ($pagina_plantillas > $total_paginas_plantillas) { $pagina_plantillas = $total_paginas_plantillas; $offset_pl = ($pagina_plantillas - 1) * $por_pag_pl; }
        $stmt = $conn->prepare("SELECT id, nombre, cuerpo, created_at FROM plantillas_correo WHERE usuario = ? AND activo = 1 ORDER BY id DESC LIMIT $por_pag_pl OFFSET $offset_pl");
        $stmt->execute([$usuario_actual]);
        $plantillas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) { $plantillas = []; }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Campañas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/rem_system/sistema-sms/formatos.css">
    <style>
        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-error { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }
        .alert-exito { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }

        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 11px; padding-bottom: 9px; border-bottom: 1px solid #dfe5ea; }
        .card-head h3 { margin: 0; color: #465d73; font-size: 13px; font-weight: 650; display: flex; align-items: center; gap: 6px; }
        .card-head h3 i { color: #526b82; font-size: 12px; }

        .sms-table { width: 100%; border-collapse: collapse; font-size: 11px; font-family: "Segoe UI", Arial, sans-serif; }
        .sms-table thead th { background: #f8f9fa; color: #7b8895; font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; padding: 8px 10px; text-align: left; border-bottom: 1px solid #dfe5ea; }
        .sms-table tbody td { padding: 8px 10px; border-bottom: 1px solid #eef2f6; color: #405469; vertical-align: middle; }
        .sms-table tbody tr:hover td { background: #f8f9fa; }

        .st { display: inline-flex; align-items: center; gap: 4px; padding: 3px 9px; border-radius: 20px; font-size: 9.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .02em; }
        .st-pendiente { background: #eef0f2; color: #7b8895; }
        .st-procesando { background: #fdf3e3; color: #c58b1a; }
        .st-completado { background: #e6f4ec; color: #50715e; }
        .st-detenido { background: #fcf3f4; color: #a64d55; }
        .st-error { background: #fcf3f4; color: #a64d55; }

        .mini-bar { width: 90px; height: 6px; background: #eef2f6; border-radius: 20px; overflow: hidden; display: inline-block; vertical-align: middle; }
        .mini-bar > div { height: 100%; border-radius: 20px; }
        .mini-bar .b-ok { background: #50715e; }
        .mini-bar .b-run { background: #0f6cbd; }
        .mini-bar .b-err { background: #a64d55; }

        .btn { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border: none; border-radius: 6px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .12s; text-decoration: none; }
        .btn-primary { background: #526b82; color: #fff; }
        .btn-primary:hover { background: #435a70; }
        .btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .btn-secondary:hover { background: #dfe5ea; }
        .btn-success { background: #50715e; color: #fff; }
        .btn-success:hover { background: #40594b; }
        .btn-sm { padding: 4px 10px; font-size: 10px; border-radius: 5px; }
        .btn-sm-play { background: #e6f4ec; color: #50715e; }
        .btn-sm-play:hover { background: #c8e0d2; }
        .btn-sm-stop { background: #fdf3e3; color: #c58b1a; }
        .btn-sm-stop:hover { background: #f8e8c8; }
        .btn-sm-del { background: #fcf3f4; color: #a64d55; }
        .btn-sm-del:hover { background: #f3d3d6; }
        .btn-sm-down { background: #eaf3fb; color: #0f6cbd; }
        .btn-sm-down:hover { background: #d4e6f6; }

        .field { margin-bottom: 11px; }
        .field label { display: block; font-size: 10px; font-weight: 700; color: #7b8895; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 4px; }
        .field label .req { color: #a64d55; margin-left: 2px; }
        .field input, .field textarea, .field select { width: 100%; padding: 8px 11px; border: 1px solid #dfe5ea; border-radius: 7px; font-family: "Segoe UI", Arial, sans-serif; font-size: 11.5px; color: #405469; background: #fff; transition: border-color .12s, box-shadow .12s; }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: #526b82; outline: none; box-shadow: 0 0 0 3px rgba(82,107,130,.08); }
        .field textarea { min-height: 100px; resize: vertical; line-height: 1.5; }

        .pag { display: flex; justify-content: center; align-items: center; gap: 5px; margin-top: 14px; flex-wrap: wrap; }
        .pag a, .pag span { display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 9px; border-radius: 6px; font-size: 11px; font-weight: 600; text-decoration: none; color: #526b82; background: #f8f9fa; border: 1px solid #dfe5ea; }
        .pag a:hover { background: #eef2f6; }
        .pag .active { background: #526b82; color: #fff; border-color: #526b82; }
        .pag .disabled { opacity: .5; pointer-events: none; }

        .modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,.4); z-index: 9999; justify-content: center; align-items: center; padding: 20px; }
        .modal-bg.active { display: flex; }
        .modal-box { background: #fff; border-radius: 10px; max-width: 640px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,.2); }
        .modal-head { padding: 14px 20px; border-bottom: 1px solid #dfe5ea; display: flex; justify-content: space-between; align-items: center; }
        .modal-head h3 { font-size: 13px; font-weight: 700; color: #465d73; margin: 0; display: flex; align-items: center; gap: 6px; }
        .modal-head .close { background: none; border: none; font-size: 20px; color: #7b8895; cursor: pointer; padding: 0 6px; }
        .modal-head .close:hover { color: #a64d55; }
        .modal-body { padding: 20px; }
        .modal-foot { padding: 12px 20px; border-top: 1px solid #dfe5ea; display: flex; justify-content: flex-end; gap: 8px; background: #f8f9fa; }

        .steps { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 16px; padding: 9px 12px; background: #f8f9fa; border-radius: 7px; font-size: 10.5px; color: #7b8895; }
        .steps .step { display: flex; align-items: center; gap: 5px; }
        .steps .step .n { display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 50%; background: #eef2f6; color: #7b8895; font-size: 10px; font-weight: 700; }
        .steps .step.active { color: #526b82; font-weight: 700; }
        .steps .step.active .n { background: #526b82; color: #fff; }
        .steps .step.done .n { background: #50715e; color: #fff; }

        /* ⬅️ FIX: selector .paso sin ".steps " delante */
        .paso { display: none; }
        .paso.active { display: block; }

        .drop { border: 2px dashed #dfe5ea; border-radius: 7px; padding: 20px 14px; text-align: center; cursor: pointer; background: #fafbfc; transition: all .15s; }
        .drop:hover { border-color: #526b82; background: #f6f8fa; }
        .drop.dragover { border-color: #526b82; background: #eaf3fb; }
        .drop.has-file { border-color: #50715e; background: #f2f9f4; border-style: solid; }
        .drop.has-error { border-color: #a64d55; background: #fcf3f4; }
        .drop .icon { width: 40px; height: 40px; margin: 0 auto 8px; border-radius: 8px; background: #fff; border: 1px solid #dfe5ea; display: flex; align-items: center; justify-content: center; font-size: 15px; color: #526b82; }
        .drop.has-file .icon { background: #50715e; color: #fff; border-color: #50715e; }
        .drop .txt-main { font-size: 11.5px; font-weight: 700; color: #465d73; margin-bottom: 3px; }
        .drop .txt-sub { font-size: 10px; color: #7b8895; }
        .drop .file-name { margin-top: 9px; padding: 4px 10px; background: #fff; border-radius: 5px; font-size: 10.5px; font-weight: 700; color: #50715e; display: none; align-items: center; gap: 5px; justify-content: center; border: 1px solid #c8e0d2; font-family: 'Consolas', monospace; }
        .drop.has-file .file-name { display: inline-flex; }

        .pl-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 1px solid #dfe5ea; border-radius: 7px; margin-bottom: 7px; cursor: pointer; transition: all .12s; }
        .pl-item:hover { border-color: #526b82; background: #f6f8fa; }
        .pl-item.selected { border-color: #50715e; background: #f2f9f4; }
        .pl-item .radio { width: 16px; height: 16px; border: 2px solid #dfe5ea; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .pl-item.selected .radio { border-color: #50715e; }
        .pl-item.selected .radio::after { content: ''; width: 8px; height: 8px; background: #50715e; border-radius: 50%; }
        .pl-item .info { flex: 1; min-width: 0; }
        .pl-item .info .n { font-weight: 700; font-size: 11.5px; color: #465d73; }
        .pl-item .info .p { font-size: 10px; color: #7b8895; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .var-bar { display: flex; gap: 5px; flex-wrap: wrap; padding: 8px 10px; background: #f8f9fa; border: 1px dashed #dfe5ea; border-radius: 7px; margin-bottom: 8px; }
        .var-bar .lbl { font-size: 9px; color: #7b8895; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; align-self: center; margin-right: 3px; }
        .var-pill { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; background: #fff; border: 1px solid #d4dde5; border-radius: 5px; font-size: 10px; font-weight: 700; color: #465d73; cursor: pointer; transition: all .12s; font-family: 'Consolas', monospace; user-select: none; }
        .var-pill:hover { background: #eaf3fb; border-color: #0f6cbd; color: #0f6cbd; }

        .preview-box { background: #f8f9fa; border-radius: 7px; padding: 11px; margin-top: 11px; border: 1px solid #dfe5ea; }
        .preview-box .lbl { font-size: 9px; color: #7b8895; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; display: flex; align-items: center; gap: 4px; margin-bottom: 6px; }
        .preview-box .body { font-size: 11.5px; color: #405469; line-height: 1.5; word-break: break-word; min-height: 34px; }
        .preview-box .body .hl { background: #fdf3e3; padding: 1px 4px; border-radius: 3px; font-weight: 700; color: #c58b1a; }

        .empty-mini { text-align: center; padding: 30px 16px; color: #94a0af; font-size: 11px; }
        .empty-mini i { font-size: 26px; color: #c8d1da; display: block; margin-bottom: 8px; }

        @media (max-width: 700px) {
            .modal-box { max-width: 100%; }
            .rrhh-page-title { flex-wrap: wrap; }
        }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

    <!-- PAGE TITLE -->
    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas fa-bullhorn"></i></div>
        <div>
            <h1>Mis Campañas</h1>
            <p>COBROSEC · Gestión de envíos masivos</p>
        </div>
        <div style="display:flex;gap:7px;margin-left:auto">
            <button class="btn btn-primary" onclick="abrirModalCrear()">
                <i class="fas fa-plus"></i> Crear Campaña
            </button>
        </div>
    </div>

    <?php if ($mensaje_error): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($mensaje_error) ?></div>
    <?php endif; ?>
    <?php if ($mensaje_exito): ?>
        <div class="alert alert-exito"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($mensaje_exito) ?></div>
    <?php endif; ?>

    <!-- TABLA CAMPAÑAS -->
    <div class="ui-card">
        <div class="card-head">
            <h3><i class="fas fa-list"></i> Todas las Campañas</h3>
            <span style="font-size:9.5px;color:#7b8895;font-weight:700">
                <?= $total_campanas ?> campañas · Página <?= $pagina_actual ?>/<?= $total_paginas_campanas ?>
            </span>
        </div>

        <?php if ($total_campanas == 0): ?>
            <div class="empty-mini">
                <i class="fas fa-inbox"></i>
                <p>No hay campañas registradas</p>
                <p style="margin-top:4px;color:#94a0af">Haz clic en <strong>"Crear Campaña"</strong> para comenzar</p>
            </div>
        <?php else: ?>
            <div style="overflow-x:auto">
                <table class="sms-table">
                    <thead>
                        <tr>
                            <th>Documento</th>
                            <th>Usuario</th>
                            <th>Cuenta</th>
                            <th>Progreso</th>
                            <th>Estado</th>
                            <th>Plantilla</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($campanas)): ?>
                            <tr><td colspan="8" style="text-align:center;color:#94a0af;padding:16px;">Sin datos</td></tr>
                        <?php else: foreach ($campanas as $c):
                            $tot = (int)($c['total'] ?? 0);
                            $env = (int)($c['enviados_real'] ?? 0);
                            $err = (int)($c['errores_real'] ?? 0);
                            $prog = (int)($c['progreso'] ?? 0);
                            $est = $c['estado'] ?? 'pendiente';
                            $pl_nombre = 'Sin asignar';
                            if (!empty($c['plantilla_id'])) foreach ($plantillas as $p) if ($p['id'] == $c['plantilla_id']) { $pl_nombre = $p['nombre']; break; }
                            $st_class = match($est) { 'procesando'=>'st-procesando', 'completado'=>'st-completado', 'detenido'=>'st-detenido', 'error'=>'st-error', default=>'st-pendiente' };
                            $bar_class = match($est) { 'procesando'=>'b-run', 'completado'=>'b-ok', 'detenido'=>'b-err', 'error'=>'b-err', default=>'b-run' };
                        ?>
                        <tr>
                            <td><strong style="color:#465d73"><?= htmlspecialchars($c['nombre_documento'] ?? '—') ?></strong></td>
                            <td><?= htmlspecialchars($c['usuario'] ?? 'admin') ?></td>
                            <td style="font-size:10px;color:#7b8895"><?= htmlspecialchars($c['cuenta_email'] ?? '') ?></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <div class="mini-bar"><div class="<?= $bar_class ?>" style="width:<?= min($prog,100) ?>%"></div></div>
                                    <span style="font-size:10px;font-weight:700"><?= min($prog,100) ?>%</span>
                                </div>
                                <div style="font-size:9px;color:#94a0af;margin-top:1px"><?= $env+$err ?>/<?= $tot ?></div>
                            </td>
                            <td><span class="st <?= $st_class ?>"><?= ucfirst($est) ?></span></td>
                            <td>
                                <?php if (!empty($c['plantilla_id'])): ?>
                                    <span style="font-size:10px;color:#50715e;font-weight:700"><i class="fas fa-check"></i> <?= htmlspecialchars($pl_nombre) ?></span>
                                <?php else: ?>
                                    <span style="font-size:10px;color:#94a0af"><i class="fas fa-minus"></i> Sin asignar</span>
                                <?php endif; ?>
                            </td>
                            <td style="font-size:10px;color:#7b8895"><?= date('d/m/Y H:i', strtotime($c['created_at'] ?? 'now')) ?></td>
                            <td>
                                <div style="display:flex;gap:3px;flex-wrap:wrap">
                                    <?php if ($est == 'pendiente' && !empty($c['plantilla_id'])): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="campana_id" value="<?= $c['id'] ?>">
                                            <button type="submit" name="accion" value="iniciar" class="btn btn-sm btn-sm-play" title="Iniciar"><i class="fas fa-play"></i></button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($est == 'procesando'): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="campana_id" value="<?= $c['id'] ?>">
                                            <button type="submit" name="accion" value="detener" class="btn btn-sm btn-sm-stop" title="Detener"><i class="fas fa-stop"></i></button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($est != 'procesando'): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="campana_id" value="<?= $c['id'] ?>">
                                            <button type="submit" name="accion" value="eliminar" class="btn btn-sm btn-sm-del"
                                                    onclick="return confirm('¿Eliminar la campaña <?= htmlspecialchars($c['nombre_documento'] ?? '') ?>?')" title="Eliminar"><i class="fas fa-trash"></i></button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="descargar_csv.php?descargar=<?= $c['id'] ?>" class="btn btn-sm btn-sm-down" target="_blank" title="Descargar CSV"><i class="fas fa-download"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_paginas_campanas > 1): ?>
                <div class="pag">
                    <?php if ($pagina_actual > 1): ?>
                        <a href="?page=<?= $pagina_actual-1 ?>&page_plantillas=<?= $pagina_plantillas ?>"><i class="fas fa-chevron-left"></i></a>
                    <?php else: ?><span class="disabled"><i class="fas fa-chevron-left"></i></span><?php endif; ?>

                    <?php for ($i=1; $i<=$total_paginas_campanas; $i++): ?>
                        <?php if ($i==$pagina_actual): ?><span class="active"><?= $i ?></span>
                        <?php else: ?><a href="?page=<?= $i ?>&page_plantillas=<?= $pagina_plantillas ?>"><?= $i ?></a><?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($pagina_actual < $total_paginas_campanas): ?>
                        <a href="?page=<?= $pagina_actual+1 ?>&page_plantillas=<?= $pagina_plantillas ?>"><i class="fas fa-chevron-right"></i></a>
                    <?php else: ?><span class="disabled"><i class="fas fa-chevron-right"></i></span><?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <!-- FOOTER -->
    <div class="ui-card" style="text-align:center;padding:12px;font-size:10px;color:#94a0af">
        <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong style="color:#526b82">COBROSEC</strong> · Sistema de Campañas
    </div>

</div>

<!-- ═══════════════════════════════════════════════════════════ -->
<!-- MODAL CREAR CAMPAÑA -->
<!-- ═══════════════════════════════════════════════════════════ -->
<div class="modal-bg" id="modalCrearCampana">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-plus-circle" style="color:#526b82"></i> Crear Campaña</h3>
            <button class="close" onclick="cerrarModalCrear()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="steps">
                <span class="step active" id="s1"><span class="n">1</span> Datos</span>
                <span style="color:#c8d1da">→</span>
                <span class="step" id="s2"><span class="n">2</span> Plantilla</span>
                <span style="color:#c8d1da">→</span>
                <span class="step" id="s3"><span class="n">3</span> Editar</span>
            </div>

            <!-- PASO 1 -->
            <div class="paso active" id="paso1">
                <form id="formDatosCampana" enctype="multipart/form-data">
                    <div class="field">
                        <label>Nombre del documento <span class="req">*</span></label>
                        <input type="text" name="nombre_documento" id="nombre_documento" placeholder="Ej: Campaña_Agosto2026" required>
                    </div>
                    <div class="field">
                        <label>Cuenta remitente <span class="req">*</span></label>
                        <select name="cuenta_id" id="cuenta_id" required>
                            <option value="">— Seleccionar —</option>
                            <?php foreach ($cuentas_disponibles as $cu): ?>
                                <option value="<?= $cu['id'] ?>"><?= htmlspecialchars($cu['nombre_mostrar'] ?? $cu['email']) ?> (<?= htmlspecialchars($cu['email']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field">
                        <label>Asunto <span class="req">*</span></label>
                        <input type="text" name="asunto" id="asunto" placeholder="Ej: Regularización de su cuenta" required>
                    </div>
                    <div class="field">
                        <label>Archivo CSV <span class="req">*</span></label>
                        <div class="drop" id="dropZoneModal">
                            <div class="icon"><i class="fas fa-cloud-upload-alt"></i></div>
                            <div class="txt-main">Arrastra el CSV o haz clic para seleccionar</div>
                            <div class="txt-sub">Formato: .csv · Máx 20 MB</div>
                            <div class="txt-sub" style="margin-top:4px">Campos: CORREO, NOMBRE, CI, REFERENCIA, TELEFONO_EJECUTIVO, CORREO_EJECUTIVO</div>
                            <div class="file-name" id="nombreArchivoSeleccionado"><i class="fas fa-check-circle"></i> <span id="nombreArchivoTexto"></span></div>
                        </div>
                        <input type="file" name="archivo_csv" id="fileInputModal" accept=".csv" style="display:none" required>
                    </div>
                    <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                        <button type="button" class="btn btn-secondary" onclick="cerrarModalCrear()">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="btnPaso1" onclick="irPaso2()">Siguiente <i class="fas fa-arrow-right"></i></button>
                    </div>
                </form>
            </div>

            <!-- PASO 2 -->
            <div class="paso" id="paso2">
                <p style="font-size:11px;color:#7b8895;margin-bottom:12px">Selecciona la plantilla para esta campaña</p>
                <div id="listaPlantillas">
                    <?php if ($total_plantillas == 0): ?>
                        <div class="empty-mini">
                            <i class="fas fa-file-alt"></i>
                            <p>Sin plantillas creadas</p>
                            <button class="btn btn-primary" style="margin-top:8px" onclick="cerrarModalCrear(); abrirModalCrearPlantilla();"><i class="fas fa-plus"></i> Crear plantilla</button>
                        </div>
                    <?php else: foreach ($plantillas as $p): ?>
                        <div class="pl-item" data-id="<?= $p['id'] ?>" data-nombre="<?= htmlspecialchars($p['nombre']) ?>" data-cuerpo="<?= htmlspecialchars($p['cuerpo']) ?>" onclick="seleccionarPlantilla(this)">
                            <div class="radio"></div>
                            <div class="info">
                                <div class="n"><?= htmlspecialchars($p['nombre']) ?></div>
                                <div class="p"><?= htmlspecialchars(substr($p['cuerpo'],0,80)) ?>...</div>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="irPaso1()"><i class="fas fa-arrow-left"></i> Atrás</button>
                    <button type="button" class="btn btn-secondary" onclick="cerrarModalCrear()">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnIrPaso3" disabled onclick="irPaso3()">Siguiente <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- PASO 3 -->
            <div class="paso" id="paso3">
                <p style="font-size:11px;color:#7b8895;margin-bottom:10px">Plantilla: <strong id="plSelNombre" style="color:#465d73">—</strong></p>
                <form id="formGuardarCampana" method="POST">
                    <input type="hidden" name="accion" value="guardar_campana">
                    <input type="hidden" name="nombre_documento" id="h_nombre">
                    <input type="hidden" name="cuenta_id" id="h_cuenta">
                    <input type="hidden" name="asunto" id="h_asunto">
                    <input type="hidden" name="plantilla_id" id="h_plid">

                    <div class="field">
                        <label>Asunto</label>
                        <input type="text" id="asunto_correo" readonly>
                    </div>

                    <div class="field">
                        <label>Cuerpo del mensaje</label>
                        <div class="var-bar">
                            <span class="lbl">Insertar:</span>
                            <span class="var-pill" onclick="insVar('{NOMBRE}')">{NOMBRE}</span>
                            <span class="var-pill" onclick="insVar('{CI}')">{CI}</span>
                            <span class="var-pill" onclick="insVar('{CORREO}')">{CORREO}</span>
                            <span class="var-pill" onclick="insVar('{REFERENCIA}')">{REFERENCIA}</span>
                            <span class="var-pill" onclick="insVar('{TELEFONO_EJECUTIVO}')">{TELEFONO_EJECUTIVO}</span>
                            <span class="var-pill" onclick="insVar('{CORREO_EJECUTIVO}')">{CORREO_EJECUTIVO}</span>
                            <span class="var-pill" onclick="insVar('{FECHA}')">{FECHA}</span>
                            <span class="var-pill" onclick="insVar('{EMPRESA}')">{EMPRESA}</span>
                        </div>
                        <textarea name="cuerpo_editado" id="cuerpo_editado" rows="6" style="font-family:Consolas,monospace;font-size:11px"></textarea>
                    </div>

                    <div class="preview-box">
                        <div class="lbl"><i class="fas fa-eye"></i> Vista previa</div>
                        <div class="body" id="vistaPrevia"><span style="color:#94a0af;font-style:italic">Aquí verás el mensaje personalizado...</span></div>
                    </div>

                    <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                        <button type="button" class="btn btn-secondary" onclick="irPaso2()"><i class="fas fa-arrow-left"></i> Atrás</button>
                        <button type="button" class="btn btn-secondary" onclick="cerrarModalCrear()">Cancelar</button>
                        <button type="submit" class="btn btn-success" id="btnGuardarCampana"><i class="fas fa-save"></i> Guardar Campaña</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════════ -->
<!-- MODAL CREAR PLANTILLA -->
<!-- ═══════════════════════════════════════════════════════════ -->
<div class="modal-bg" id="modalCrearPlantilla">
    <div class="modal-box">
        <div class="modal-head">
            <h3 id="mpTitulo"><i class="fas fa-plus-circle" style="color:#526b82"></i> Crear Plantilla</h3>
            <button class="close" onclick="cerrarModalCrearPlantilla()">&times;</button>
        </div>
        <div class="modal-body">
            <form id="formCrearPlantilla" onsubmit="return false">
                <input type="hidden" id="plantilla_id" value="">
                <input type="hidden" id="accion_plantilla" value="crear_plantilla">
                <div class="field">
                    <label>Nombre <span class="req">*</span></label>
                    <input type="text" id="plantilla_nombre" placeholder="Ej: Regularización de Deuda">
                </div>
                <div class="field">
                    <label>Cuerpo del mensaje <span class="req">*</span></label>
                    <textarea id="plantilla_cuerpo" rows="6" style="font-family:Consolas,monospace;font-size:11px"></textarea>
                </div>
                <div class="modal-foot" style="margin:14px -20px -20px;border-radius:0 0 10px 10px">
                    <button type="button" class="btn btn-secondary" onclick="cerrarModalCrearPlantilla()">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnGuardarPl" onclick="guardarPlantilla()"><i class="fas fa-save"></i> Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var pasoActual = 1;
var plSelId = null;

function abrirModalCrear() {
    document.getElementById('modalCrearCampana').classList.add('active');
    document.body.style.overflow = 'hidden';
    irPaso1();
    document.getElementById('formDatosCampana').reset();
    resetDrop();
    ['h_nombre','h_cuenta','h_asunto','h_plid'].forEach(id => document.getElementById(id).value = '');
}
function cerrarModalCrear() {
    document.getElementById('modalCrearCampana').classList.remove('active');
    document.body.style.overflow = 'auto';
}
function resetDrop() {
    var d = document.getElementById('dropZoneModal');
    d.classList.remove('has-file','has-error');
    document.getElementById('nombreArchivoSeleccionado').style.display = 'none';
    document.getElementById('nombreArchivoTexto').textContent = '';
    document.getElementById('fileInputModal').value = '';
}
function irPaso1() { pasoActual=1; document.querySelectorAll('.paso').forEach(el=>el.classList.remove('active')); document.getElementById('paso1').classList.add('active'); inds(1); }

function irPaso2() {
    var f = document.getElementById('fileInputModal');
    var n = document.getElementById('nombre_documento').value.trim();
    var c = document.getElementById('cuenta_id').value;
    var a = document.getElementById('asunto').value.trim();
    if (!n) { alert('⚠️ Ingresa nombre del documento'); return; }
    if (!c) { alert('⚠️ Selecciona una cuenta'); return; }
    if (!a) { alert('⚠️ Ingresa asunto'); return; }
    if (!f.files || !f.files.length) { alert('⚠️ Selecciona un CSV'); return; }
    var ext = f.files[0].name.split('.').pop().toLowerCase();
    if (ext !== 'csv') { alert('⚠️ Solo archivos .csv'); return; }

    document.getElementById('h_nombre').value = n;
    document.getElementById('h_cuenta').value = c;
    document.getElementById('h_asunto').value = a;

    var btn = document.getElementById('btnPaso1');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo...';

    var fd = new FormData();
    fd.append('archivo_csv', f.files[0]);
    fd.append('accion', 'guardar_archivo_temporal');

    fetch(window.location.href, { method: 'POST', body: fd })
    .then(r => {
        var ct = r.headers.get('content-type');
        if (ct && ct.indexOf('application/json') !== -1) return r.json();
        return r.text().then(t => { console.error(t.substring(0,500)); throw new Error('Respuesta no JSON'); });
    })
    .then(d => {
        btn.disabled = false;
        btn.innerHTML = 'Siguiente <i class="fas fa-arrow-right"></i>';
        if (d.success) {
            pasoActual = 2;
            document.querySelectorAll('.paso').forEach(el => el.classList.remove('active'));
            document.getElementById('paso2').classList.add('active');
            inds(2);
            document.querySelectorAll('.pl-item').forEach(el => el.classList.remove('selected'));
            document.getElementById('btnIrPaso3').disabled = true;
            plSelId = null;
        } else alert('❌ ' + (d.error || 'Error al subir'));
    })
    .catch(e => {
        btn.disabled = false;
        btn.innerHTML = 'Siguiente <i class="fas fa-arrow-right"></i>';
        alert('❌ ' + e.message);
    });
}

function irPaso3() {
    if (!plSelId) { alert('⚠️ Selecciona una plantilla'); return; }
    document.getElementById('h_plid').value = plSelId;
    var pl = document.querySelector('.pl-item.selected');
    if (pl) {
        document.getElementById('plSelNombre').textContent = pl.dataset.nombre;
        document.getElementById('asunto_correo').value = document.getElementById('h_asunto').value;
        document.getElementById('cuerpo_editado').value = pl.dataset.cuerpo;
        updPreview();
    }
    pasoActual = 3;
    document.querySelectorAll('.paso').forEach(el => el.classList.remove('active'));
    document.getElementById('paso3').classList.add('active');
    inds(3);
}

function inds(p) {
    [1,2,3].forEach(i => {
        var el = document.getElementById('s' + i);
        el.classList.remove('active','done');
        var lbl = i === 1 ? 'Datos' : i === 2 ? 'Plantilla' : 'Editar';
        if (i < p) { el.classList.add('done'); el.innerHTML = '<span class="n">✓</span> ' + lbl; }
        else if (i === p) { el.classList.add('active'); el.innerHTML = '<span class="n">' + i + '</span> ' + lbl; }
        else { el.innerHTML = '<span class="n">' + i + '</span> ' + lbl; }
    });
}

function seleccionarPlantilla(el) {
    document.querySelectorAll('.pl-item').forEach(x => x.classList.remove('selected'));
    el.classList.add('selected');
    plSelId = el.dataset.id;
    document.getElementById('btnIrPaso3').disabled = false;
}

function insVar(v) {
    var ta = document.getElementById('cuerpo_editado');
    var s = ta.selectionStart, e = ta.selectionEnd;
    ta.value = ta.value.substring(0, s) + v + ta.value.substring(e);
    ta.focus();
    ta.selectionStart = ta.selectionEnd = s + v.length;
    updPreview();
}
function updPreview() {
    var c = document.getElementById('cuerpo_editado').value || 'Aquí verás el mensaje personalizado...';
    document.getElementById('vistaPrevia').innerHTML = c.replace(/\{([^}]+)\}/g, '<span class="hl">{$1}</span>');
}
document.getElementById('cuerpo_editado').addEventListener('input', updPreview);

document.getElementById('formGuardarCampana').addEventListener('submit', function(e) {
    e.preventDefault();
    var b = document.getElementById('btnGuardarCampana');
    b.disabled = true;
    b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    fetch(window.location.href, { method: 'POST', body: new FormData(this) })
    .then(r => r.text())
    .then(d => {
        if (d.includes('page=1') || d.includes('Campaña creada')) {
            window.location.href = window.location.pathname + '?page=1&page_plantillas=1';
        } else {
            alert('❌ Error al guardar');
            b.disabled = false;
            b.innerHTML = '<i class="fas fa-save"></i> Guardar Campaña';
        }
    })
    .catch(e => { b.disabled = false; b.innerHTML = '<i class="fas fa-save"></i> Guardar Campaña'; alert('❌ ' + e); });
});

(function() {
    var d = document.getElementById('dropZoneModal');
    var f = document.getElementById('fileInputModal');
    var n = document.getElementById('nombreArchivoSeleccionado');
    var t = document.getElementById('nombreArchivoTexto');
    if (!d) return;
    d.addEventListener('click', e => { if (!e.target.closest('.btn')) f.click(); });
    f.addEventListener('change', function() {
        if (this.files && this.files.length) {
            t.textContent = this.files[0].name;
            n.style.display = 'inline-flex';
            d.classList.add('has-file');
            d.classList.remove('has-error');
        } else resetDrop();
    });
    d.addEventListener('dragover', e => { e.preventDefault(); d.classList.add('dragover'); });
    d.addEventListener('dragleave', e => { e.preventDefault(); d.classList.remove('dragover'); });
    d.addEventListener('drop', e => {
        e.preventDefault(); d.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            f.files = e.dataTransfer.files;
            f.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
})();

function abrirModalCrearPlantilla() {
    document.getElementById('plantilla_id').value = '';
    document.getElementById('accion_plantilla').value = 'crear_plantilla';
    document.getElementById('plantilla_nombre').value = '';
    document.getElementById('plantilla_cuerpo').value = '';
    document.getElementById('mpTitulo').innerHTML = '<i class="fas fa-plus-circle" style="color:#526b82"></i> Crear Plantilla';
    document.getElementById('modalCrearPlantilla').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function cerrarModalCrearPlantilla() {
    document.getElementById('modalCrearPlantilla').classList.remove('active');
    document.body.style.overflow = 'auto';
}
function guardarPlantilla() {
    var n = document.getElementById('plantilla_nombre').value.trim();
    var c = document.getElementById('plantilla_cuerpo').value.trim();
    var id = document.getElementById('plantilla_id').value;
    var acc = document.getElementById('accion_plantilla').value;
    if (!n || !c) { alert('⚠️ Nombre y cuerpo obligatorios'); return; }
    var b = document.getElementById('btnGuardarPl');
    var orig = b.innerHTML;
    b.disabled = true;
    b.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    var fd = new FormData();
    fd.append('accion', acc); fd.append('nombre', n); fd.append('cuerpo', c);
    if (id) fd.append('id', id);
    fetch(window.location.href, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(d => {
        b.disabled = false; b.innerHTML = orig;
        if (d.success) { cerrarModalCrearPlantilla(); window.location.reload(); }
        else alert('❌ ' + (d.error || 'Error'));
    })
    .catch(e => { b.disabled = false; b.innerHTML = orig; alert('❌ ' + e); });
}

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') { cerrarModalCrearPlantilla(); cerrarModalCrear(); }
});
document.getElementById('modalCrearPlantilla').addEventListener('click', function(e) { if (e.target === this) cerrarModalCrearPlantilla(); });
document.getElementById('modalCrearCampana').addEventListener('click', function(e) { if (e.target === this) cerrarModalCrear(); });

<?php if (!empty($campanas)): ?>
let hayProc = <?= json_encode(!empty(array_filter($campanas, fn($c) => $c['estado'] === 'procesando'))) ?>;
if (hayProc) setTimeout(() => { window.location.href = window.location.pathname + '?page=<?= $pagina_actual ?>&page_plantillas=<?= $pagina_plantillas ?>'; }, 5000);
<?php endif; ?>
</script>

</body>
</html>