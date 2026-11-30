<?php
declare(strict_types=1);
/**
 * RRHH · COBROSEC · Configuración v9
 * Sistema de semanas + feriados trabajables + separación ver/editar
 * v9: quitar día específico del editor semanal.
 */
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

$puedeTab = [
    'personal'    => rrhh_puede('rrhh.config.personal'),
    'horarios'    => rrhh_puede('rrhh.config.horarios'),
    'calendario'  => rrhh_puede('rrhh.config.dias'),
    'ubicaciones' => rrhh_puede('rrhh.config.ubicaciones'),
];
if (!array_filter($puedeTab)) rrhh_exigir('rrhh.configurar');

$pdo    = rrhh_db();
$csrf   = rrhh_csrf();
$uid    = rrhh_usuario_id();
$accion = (string)($_GET['accion'] ?? '');
$esAjax = (($_GET['ajax'] ?? '') === '1');
$tab    = (string)($_GET['tab'] ?? 'personal');
if (!array_key_exists($tab, $puedeTab)) $tab = 'personal';
if (empty($puedeTab[$tab])) { foreach ($puedeTab as $k => $ok) { if ($ok) { $tab = $k; break; } } }

$puedeEditarPersonal    = rrhh_puede('rrhh.config.personal.editar');
$puedeEditarHorarios    = rrhh_puede('rrhh.config.horarios.editar');
$puedeEditarDias        = rrhh_puede('rrhh.config.dias.editar');
$puedeEditarUbicaciones = rrhh_puede('rrhh.config.ubicaciones.editar');

$semanaId = (int)($_GET['semana_id'] ?? 0);
$semanaActual = null; $asigSemana = []; $firmasSemana = []; $puedeEditar = false; $supervisores = []; $matriz = [];
$semanaAnteriorId = 0; $semanaSiguienteId = 0;

if ($tab === 'horarios') {
    if ($semanaId > 0) {
        $st = $pdo->prepare("SELECT * FROM rrhh_semanas WHERE id = ? LIMIT 1");
        $st->execute([$semanaId]);
        $semanaActual = $st->fetch() ?: null;
    } else {
        $st = $pdo->query("SELECT * FROM rrhh_semanas WHERE estado IN ('PREPARACION','PENDIENTE_JEFE') ORDER BY id DESC LIMIT 1");
        $semanaActual = $st->fetch() ?: null;
        if (!$semanaActual) {
            $st = $pdo->query("SELECT * FROM rrhh_semanas WHERE estado = 'APLICADA' ORDER BY id DESC LIMIT 1");
            $semanaActual = $st->fetch() ?: null;
        }
    }
    if ($semanaActual) {
        $semanaId = (int)$semanaActual['id'];

        $st = $pdo->prepare("SELECT id FROM rrhh_semanas WHERE (anio < ? OR (anio = ? AND num_semana < ?)) ORDER BY anio DESC, num_semana DESC LIMIT 1");
        $st->execute([$semanaActual['anio'], $semanaActual['anio'], $semanaActual['num_semana']]);
        $semanaAnteriorId = (int)($st->fetchColumn() ?: 0);

        $st = $pdo->prepare("SELECT id FROM rrhh_semanas WHERE (anio > ? OR (anio = ? AND num_semana > ?)) ORDER BY anio ASC, num_semana ASC LIMIT 1");
        $st->execute([$semanaActual['anio'], $semanaActual['anio'], $semanaActual['num_semana']]);
        $semanaSiguienteId = (int)($st->fetchColumn() ?: 0);

        $st = $pdo->prepare("SELECT a.*, h.nombre AS horario_nombre, h.hora_entrada, h.hora_salida, h.tiene_almuerzo FROM rrhh_asignaciones_semana a INNER JOIN rrhh_horarios h ON h.id = a.horario_id WHERE a.semana_id = ? AND a.activo = 1 ORDER BY a.usuario_id, a.id");
        $st->execute([$semanaId]);
        $asigSemana = $st->fetchAll();

        $st = $pdo->prepare("SELECT f.*, u.nombre, u.apellido, u.id_usuario FROM rrhh_horario_firmas f INNER JOIN usuarios_sistema u ON u.id_usuario = f.id_supervisor WHERE f.semana_id = ? ORDER BY f.fecha_firma ASC");
        $st->execute([$semanaId]);
        $firmasSemana = $st->fetchAll();

        $rolActual = rrhh_usuario_rol();
        $estadoSem = $semanaActual['estado'];
        if ($rolActual === 'jefatura_general' || $rolActual === 'administrador') $puedeEditar = true;
        elseif ($rolActual === 'supervisor' && $estadoSem === 'PREPARACION') {
            $yaFirme = false;
            foreach ($firmasSemana as $f) if ((int)$f['id_supervisor'] === rrhh_usuario_id()) { $yaFirme = true; break; }
            $puedeEditar = !$yaFirme;
        } elseif ($rolActual === 'jefe_operaciones' && $estadoSem === 'PENDIENTE_JEFE') $puedeEditar = true;

        if (!$puedeEditarHorarios) $puedeEditar = false;

        $supervisores = $pdo->query("SELECT id_usuario, nombre, apellido FROM usuarios_sistema WHERE rol = 'supervisor' AND estado = 'activo' ORDER BY apellido ASC, nombre ASC")->fetchAll();
    }
}

if ($esAjax && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($in)) $in = [];

    $permisoDe = [
        'save_personal' => 'rrhh.config.personal.editar',
        'add_nonwork' => 'rrhh.config.dias.editar',
        'remove_nonwork' => 'rrhh.config.dias.editar',
        'toggle_se_trabaja' => 'rrhh.config.dias.editar',
        'add_ubicacion_autorizada' => 'rrhh.config.ubicaciones.editar',
        'remove_ubicacion_autorizada' => 'rrhh.config.ubicaciones.editar',
        'save_geocerca' => 'rrhh.config.ubicaciones.editar',
        'save_ubicacion' => 'rrhh.config.ubicaciones.editar',
        'toggle_ubicacion' => 'rrhh.config.ubicaciones.editar',
    ];

    if (!isset($permisoDe[$accion])) rrhh_json(['ok'=>false,'mensaje'=>'Acción no válida.'], 404);
    if (!rrhh_puede($permisoDe[$accion])) rrhh_json(['ok'=>false,'mensaje'=>'Sin permiso para editar.'], 403);

    try {
        if ($accion === 'save_personal') {
            $usuarioId = (int)($in['usuario_id'] ?? 0);
            $modalidad = (string)($in['modalidad'] ?? 'OFICINA');
            $extraAcum = !empty($in['horas_extra_acumulables']) ? 1 : 0;
            if ($usuarioId <= 0) rrhh_json(['ok'=>false,'mensaje'=>'Usuario inválido.'], 422);
            if (!in_array($modalidad, ['OFICINA','CAMPO','TELETRABAJO','HIBRIDO'], true)) rrhh_json(['ok'=>false,'mensaje'=>'Modalidad inválida.'], 422);
            $pdo->prepare("UPDATE usuarios_sistema SET modalidad = ?, horas_extra_acumulables = ? WHERE id_usuario = ?")->execute([$modalidad, $extraAcum, $usuarioId]);
            rrhh_json(['ok'=>true,'mensaje'=>'Datos guardados.']);
        }
        if ($accion === 'add_ubicacion_autorizada') {
            $usuarioId = (int)($in['usuario_id'] ?? 0); $ubicacionId = (int)($in['ubicacion_id'] ?? 0); $esOficina = !empty($in['es_oficina']);
            if ($usuarioId <= 0 || $ubicacionId <= 0) rrhh_json(['ok'=>false,'mensaje'=>'Datos incompletos.'], 422);
            $ubicacionRealId = 0; $tipoAsig = 'BASE';
            if ($esOficina) {
                $st = $pdo->prepare("SELECT id FROM rrhh_ubicaciones WHERE tipo = 'OFICINA' AND oficina_id = ? LIMIT 1"); $st->execute([$ubicacionId]);
                $realId = (int)$st->fetchColumn();
                if ($realId > 0) $ubicacionRealId = $realId;
                else {
                    $stOfi = $pdo->prepare("SELECT nombre, latitud, longitud FROM oficinas WHERE id = ? LIMIT 1"); $stOfi->execute([$ubicacionId]); $ofi = $stOfi->fetch();
                    if (!$ofi) rrhh_json(['ok'=>false,'mensaje'=>'Oficina no encontrada.'], 404);
                    $pdo->prepare("INSERT INTO rrhh_ubicaciones (tipo, oficina_id, nombre, latitud, longitud, radio_metros, precision_max_metros, geocerca_activa, activo) VALUES ('OFICINA', ?, ?, ?, ?, 100, 200, 1, 1)")->execute([$ubicacionId, $ofi['nombre'], $ofi['latitud'], $ofi['longitud']]);
                    $ubicacionRealId = (int)$pdo->lastInsertId();
                }
            } else {
                $st = $pdo->prepare("SELECT tipo FROM rrhh_ubicaciones WHERE id = ? AND activo = 1 LIMIT 1"); $st->execute([$ubicacionId]); $tipo = $st->fetchColumn();
                if (!$tipo) rrhh_json(['ok'=>false,'mensaje'=>'Ubicación inválida.'], 404);
                $tipoAsig = $tipo === 'DOMICILIO' ? 'DOMICILIO' : ($tipo === 'OFICINA' ? 'BASE' : 'OTRA'); $ubicacionRealId = $ubicacionId;
            }
            $pdo->prepare("INSERT INTO rrhh_usuario_ubicaciones (usuario_id, ubicacion_id, tipo_asignacion, activo) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE activo = 1, tipo_asignacion = VALUES(tipo_asignacion)")->execute([$usuarioId, $ubicacionRealId, $tipoAsig]);
            rrhh_json(['ok'=>true,'mensaje'=>'Ubicación autorizada.']);
        }
        if ($accion === 'remove_ubicacion_autorizada') {
            $usuarioId = (int)($in['usuario_id'] ?? 0); $ubicacionId = (int)($in['ubicacion_id'] ?? 0);
            if ($usuarioId <= 0 || $ubicacionId <= 0) rrhh_json(['ok'=>false,'mensaje'=>'Datos incompletos.'], 422);
            $pdo->prepare("UPDATE rrhh_usuario_ubicaciones SET activo = 0 WHERE usuario_id = ? AND ubicacion_id = ?")->execute([$usuarioId, $ubicacionId]);
            rrhh_json(['ok'=>true,'mensaje'=>'Ubicación quitada.']);
        }
        if ($accion === 'save_geocerca') {
            $id = (int)($in['id'] ?? 0); $radio = max(1, (int)($in['radio_metros'] ?? 20)); $precision = max(1, (int)($in['precision_max_metros'] ?? 30)); $geo = !empty($in['geocerca_activa']) ? 1 : 0;
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);
            $st = $pdo->prepare("SELECT id FROM rrhh_ubicaciones WHERE tipo = 'OFICINA' AND oficina_id = ? LIMIT 1"); $st->execute([$id]);
            if ((bool)$st->fetchColumn()) $pdo->prepare("UPDATE rrhh_ubicaciones SET radio_metros = ?, precision_max_metros = ?, geocerca_activa = ? WHERE tipo = 'OFICINA' AND oficina_id = ?")->execute([$radio, $precision, $geo, $id]);
            else $pdo->prepare("UPDATE rrhh_ubicaciones SET radio_metros = ?, precision_max_metros = ?, geocerca_activa = ? WHERE id = ? AND tipo <> 'OFICINA'")->execute([$radio, $precision, $geo, $id]);
            rrhh_json(['ok'=>true,'mensaje'=>'Geocerca actualizada.']);
        }
        if ($accion === 'save_ubicacion') {
            $id = (int)($in['id'] ?? 0); $tipo = (string)($in['tipo'] ?? ''); $usuarioId = (int)($in['usuario_id'] ?? 0); $nombre = trim((string)($in['nombre'] ?? ''));
            $lat = $in['latitud'] !== '' && $in['latitud'] !== null ? (float)$in['latitud'] : null;
            $lon = $in['longitud'] !== '' && $in['longitud'] !== null ? (float)$in['longitud'] : null;
            $radio = max(1, (int)($in['radio_metros'] ?? 20)); $precision = max(1, (int)($in['precision_max_metros'] ?? 30)); $geo = !empty($in['geocerca_activa']) ? 1 : 0;
            if (!in_array($tipo, ['DOMICILIO','EXTERNO'], true)) rrhh_json(['ok'=>false,'mensaje'=>'Tipo inválido.'], 422);
            if ($nombre === '') rrhh_json(['ok'=>false,'mensaje'=>'Ingrese un nombre.'], 422);
            if ($tipo === 'EXTERNO') $geo = 0;
            if ($id > 0) {
                $pdo->prepare("UPDATE rrhh_ubicaciones SET tipo = ?, usuario_id = ?, nombre = ?, latitud = ?, longitud = ?, radio_metros = ?, precision_max_metros = ?, geocerca_activa = ? WHERE id = ? AND tipo <> 'OFICINA'")->execute([$tipo, $usuarioId ?: null, $nombre, $lat, $lon, $radio, $precision, $geo, $id]);
                rrhh_json(['ok'=>true,'mensaje'=>'Ubicación actualizada.']);
            } else {
                $pdo->prepare("INSERT INTO rrhh_ubicaciones (tipo, usuario_id, nombre, latitud, longitud, radio_metros, precision_max_metros, geocerca_activa, activo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)")->execute([$tipo, $usuarioId ?: null, $nombre, $lat, $lon, $radio, $precision, $geo]);
                rrhh_json(['ok'=>true,'mensaje'=>'Ubicación creada.']);
            }
        }
        if ($accion === 'toggle_ubicacion') {
            $id = (int)($in['id'] ?? 0); $activo = !empty($in['activo']) ? 1 : 0;
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);
            $pdo->prepare("UPDATE rrhh_ubicaciones SET activo = ? WHERE id = ? AND tipo <> 'OFICINA'")->execute([$activo, $id]);
            rrhh_json(['ok'=>true,'mensaje'=>$activo?'Reactivada.':'Deshabilitada.']);
        }
        if ($accion === 'add_nonwork') {
            $fecha = (string)($in['fecha'] ?? ''); $uidAsig = (int)($in['usuario_id'] ?? 0); $desc = trim((string)($in['descripcion'] ?? ''));
            if ($fecha === '' || $desc === '') rrhh_json(['ok'=>false,'mensaje'=>'Complete fecha y descripción.'], 422);
            $pdo->prepare("INSERT INTO rrhh_dias_no_laborables (fecha, usuario_id, descripcion, activo) VALUES (?, ?, ?, 1)")->execute([$fecha, $uidAsig ?: null, $desc]);
            rrhh_json(['ok'=>true,'mensaje'=>'Día no laborable agregado.']);
        }
        if ($accion === 'remove_nonwork') {
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);
            $pdo->prepare("UPDATE rrhh_dias_no_laborables SET activo = 0 WHERE id = ?")->execute([$id]);
            rrhh_json(['ok'=>true,'mensaje'=>'Día no laborable eliminado.']);
        }
        if ($accion === 'toggle_se_trabaja') {
            $id      = (int)($in['id'] ?? 0);
            $trabaja = !empty($in['se_trabaja']) ? 1 : 0;
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);
            $cols = rrhh_columnas('rrhh_dias_no_laborables');
            if (!isset($cols['se_trabaja'])) {
                rrhh_json(['ok'=>false,'mensaje'=>'Falta la columna se_trabaja. Ejecutá el ALTER TABLE.'], 500);
            }
            $pdo->prepare("UPDATE rrhh_dias_no_laborables SET se_trabaja = ? WHERE id = ?")->execute([$trabaja, $id]);
            rrhh_json(['ok'=>true, 'mensaje' => $trabaja ? 'Feriado trabajable.' : 'Feriado bloqueado.']);
        }
        rrhh_json(['ok'=>false,'mensaje'=>'Acción no válida.'], 404);
    } catch (Throwable $e) { rrhh_json(['ok'=>false,'mensaje'=>$e->getMessage()], 500); }
}

$usuarios = $pdo->query("SELECT id_usuario, cedula, nombre, apellido, modalidad, horas_extra_acumulables FROM usuarios_sistema WHERE estado = 'activo' ORDER BY apellido ASC, nombre ASC")->fetchAll();
$horarios = $pdo->query("SELECT id, nombre, hora_entrada, hora_salida FROM rrhh_horarios WHERE activo = 1 ORDER BY hora_entrada ASC")->fetchAll();

$oficinasLista = [];
if (rrhh_tabla_existe('oficinas')) $oficinasLista = $pdo->query("SELECT id, nombre, ciudad, activo FROM oficinas WHERE activo = 1 ORDER BY ciudad ASC, nombre ASC")->fetchAll();

$ubicaciones = $pdo->query("SELECT u.*, e.nombre AS empleado_nombre FROM rrhh_ubicaciones u LEFT JOIN usuarios_sistema e ON e.id_usuario = u.usuario_id WHERE u.tipo <> 'OFICINA' ORDER BY u.activo DESC, FIELD(u.tipo, 'DOMICILIO', 'EXTERNO'), u.nombre ASC")->fetchAll();

$oficinasOficiales = [];
if (rrhh_tabla_existe('oficinas')) $oficinasOficiales = $pdo->query("SELECT o.*, u.radio_metros, u.precision_max_metros, u.geocerca_activa FROM oficinas o LEFT JOIN rrhh_ubicaciones u ON u.tipo = 'OFICINA' AND u.oficina_id = o.id ORDER BY o.activo DESC, o.ciudad ASC, o.nombre ASC")->fetchAll();

$ubicPorUsuario = [];
foreach ($pdo->query("SELECT uu.usuario_id, uu.ubicacion_id, u.nombre, u.tipo FROM rrhh_usuario_ubicaciones uu INNER JOIN rrhh_ubicaciones u ON u.id = uu.ubicacion_id WHERE uu.activo = 1 AND u.activo = 1 ORDER BY u.nombre")->fetchAll() as $row) $ubicPorUsuario[(int)$row['usuario_id']][] = $row;

$colsDiasNoLab = rrhh_columnas('rrhh_dias_no_laborables');
$tieneSeTrabaja = isset($colsDiasNoLab['se_trabaja']);
$colSeTrabaja = $tieneSeTrabaja ? 'd.se_trabaja' : '0 AS se_trabaja';

$diasNoLab = $pdo->query("
    SELECT d.*, $colSeTrabaja, 
           u.nombre AS empleado_nombre, u.apellido AS empleado_apellido
    FROM rrhh_dias_no_laborables d
    LEFT JOIN usuarios_sistema u ON u.id_usuario = d.usuario_id
    WHERE d.activo = 1
    ORDER BY d.fecha DESC, d.id DESC
    LIMIT 200
")->fetchAll();

$diasSemana = [1=>'Lunes', 2=>'Martes', 3=>'Miércoles', 4=>'Jueves', 5=>'Viernes', 6=>'Sábado', 7=>'Domingo'];

if ($tab === 'horarios' && $semanaActual) {
    foreach ($usuarios as $u) $matriz[(int)$u['id_usuario']] = array_fill(1, 7, []);
    foreach ($asigSemana as $a) {
        $dias = array_map('intval', array_filter(explode(',', (string)$a['dias_semana'])));
        foreach ($dias as $d) if ($d >= 1 && $d <= 7) $matriz[(int)$a['usuario_id']][$d][] = $a;
    }
}

rrhh_header('Configuración RRHH', 'Personal, semana laboral, días no laborables y ubicaciones.', 'fa-cog');
?>

<style>
.cfg-tabs{display:flex;gap:4px;margin-bottom:12px;border-bottom:1px solid #dbe4ee;flex-wrap:wrap}
.cfg-tab{padding:7px 12px;text-decoration:none;color:#607286;font-size:11px;font-weight:650;border-radius:7px 7px 0 0;display:inline-flex;align-items:center;gap:5px}
.cfg-tab.on{background:#eaf3fb;color:#0f6cbd;border:1px solid #d6e4ef;border-bottom-color:#eaf3fb;margin-bottom:-1px}
.cfg-table td{padding:6px 8px!important;font-size:11px}
.cfg-table th{padding:8px!important;font-size:10px;text-transform:uppercase;letter-spacing:.04em}
.cfg-select{padding:4px 6px;border:1px solid #d7dfe6;border-radius:5px;font-size:11px;min-width:100px}
.cfg-select:disabled{background:#f4f7f9;color:#7b8895;cursor:not-allowed}
.cfg-week{width:100%;border-collapse:collapse}
.cfg-week th{padding:6px 4px!important;font-size:10px;text-transform:uppercase;text-align:center;background:#f7f9fb}
.cfg-week th:first-child{text-align:left;padding-left:10px!important;min-width:200px}
.cfg-week td{padding:4px 3px!important;border:1px solid #eef2f6;vertical-align:top}
.cfg-daycell{min-height:34px}
.cfg-shift{display:flex;align-items:center;justify-content:space-between;gap:4px;padding:3px 5px;background:#eaf3fb;color:#1d5079;border-radius:5px;font-size:10px;font-weight:600;margin:1px 0}
.cfg-shift-time{flex:1;text-align:center}
.cfg-shift-x{background:transparent;border:0;color:#7b8895;cursor:pointer;font-size:9px;padding:0 2px}
.cfg-shift-x:hover{color:#a64d55}
.cfg-day-plus{width:100%;min-height:22px;border:1px dashed #d7dfe6;background:transparent;color:#b6c2ce;border-radius:4px;cursor:pointer;font-size:11px;padding:0}
.cfg-day-plus:hover{border-color:#526b82;color:#526b82;background:#f8fafb}
.cfg-modal{display:none;position:fixed;inset:0;z-index:5000;background:rgba(0,0,0,.35);align-items:center;justify-content:center;padding:18px}
.cfg-modal.visible{display:flex}
.cfg-dialog{width:min(680px,100%);background:#fff;border-radius:10px;padding:18px;max-height:92vh;overflow-y:auto}
.cfg-dialog h3{margin:0 0 12px;font-size:15px;color:#294c72}
.cfg-dialog label{display:block;font-size:11px;color:#7b8895;margin:8px 0 3px}
.cfg-dialog input,.cfg-dialog select,.cfg-dialog textarea{width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px}
.cfg-dialog-foot{display:flex;justify-content:flex-end;gap:8px;margin-top:14px;padding-top:12px;border-top:1px solid #e0e5e9}
.cfg-grid2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.cfg-loc-list{display:flex;flex-wrap:wrap;gap:4px;align-items:center}
.cfg-loc-counter{padding:4px 10px;background:#eaf3fb;color:#0f6cbd;border:1px solid #cfe4f5;border-radius:5px;font-size:10.5px;font-weight:700;display:inline-flex;align-items:center;gap:5px;cursor:pointer;font-family:inherit;transition:all .12s}
.cfg-loc-counter:hover{background:#d4e6f6;border-color:#0f6cbd}
.cfg-loc-counter i{font-size:10px}
.cfg-loc-counter.empty{background:#f4f5f6;color:#94a0af;border-color:#e8edf2;cursor:default;font-weight:600}
.cfg-loc-counter.empty:hover{background:#f4f5f6;border-color:#e8edf2}
.cfg-dias-check{display:flex;gap:6px;flex-wrap:wrap}
.cfg-dias-check label{display:inline-flex;align-items:center;gap:4px;background:#f4f7f9;padding:5px 9px;border-radius:6px;font-size:11px;color:#465d73;cursor:pointer;margin:0}
.cfg-dias-check input[type=checkbox]{width:auto;margin:0}
.cfg-loc-status{padding:3px 7px;border-radius:4px;font-size:10px;font-weight:700}
.cfg-loc-status.on{background:#e6f4ec;color:#2f7d4a}
.ubic-table{width:100%;border-collapse:collapse;font-size:11px}
.ubic-table thead th{background:#f7f9fb;color:#7b8895;font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;padding:9px 10px;text-align:left;border-bottom:1px solid #dfe5ea;white-space:nowrap}
.ubic-table tbody td{padding:8px 10px;border-bottom:1px solid #eef2f6;color:#405469;vertical-align:middle}
.ubic-table tbody tr:hover td{background:#f8f9fa}
.ubic-nombre{font-weight:700;color:#294c72;font-size:11.5px;white-space:nowrap}
.ubic-readonly{width:100%;padding:5px 8px;border:1px solid #e8edf2;border-radius:5px;background:#f8f9fa;color:#7b8895;font-family:'Consolas',monospace;font-size:10px;cursor:not-allowed;text-align:center}
.ubic-input{width:100%;padding:5px 8px;border:1px solid #d7dfe6;border-radius:5px;background:#fff;color:#294c72;font-family:'Consolas',monospace;font-size:10.5px;font-weight:600;text-align:center;transition:all .12s;min-width:60px}
.ubic-input:focus{border-color:#526b82;outline:none;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
.ubic-input:disabled{background:#f4f7f9;color:#a9b4be;cursor:not-allowed}
.ubic-check{width:13px!important;height:13px!important;cursor:pointer;accent-color:#526b82;margin:0;vertical-align:middle}
.ubic-check:disabled{cursor:not-allowed;opacity:.6}
.cfg-table input[type=checkbox],.cfg-dialog input[type=checkbox],input[type=checkbox].js-extra,input[type=checkbox].js-off-geo,input[type=checkbox].js-esp-geo,input[type=checkbox].at-dia{width:13px!important;height:13px!important;min-width:13px!important;min-height:13px!important;margin:0!important;cursor:pointer;accent-color:#526b82;vertical-align:middle}
.cfg-table input[type=checkbox]:disabled,.cfg-dialog input[type=checkbox]:disabled{opacity:.55;cursor:not-allowed}
.ubic-badge{display:inline-flex;align-items:center;gap:4px;font-size:10px;font-weight:600;color:#2f7d4a}
.ubic-badge::before{content:"";width:6px;height:6px;border-radius:50%;background:#50715e}
.ubic-actions{display:flex;gap:4px;justify-content:flex-end}
.ubic-btn{width:28px;height:28px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;border:1px solid #d7dfe6;background:#fff;color:#526b82;cursor:pointer;font-size:11px;transition:all .12s}
.ubic-btn:hover{background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
.ubic-btn.danger{color:#a64d55;border-color:#f3d3d6}
.ubic-btn.danger:hover{background:#fcf3f4;border-color:#a64d55}
.ubic-panel{margin-bottom:14px}
.ubic-head{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px;flex-wrap:wrap}
.ubic-head h2{margin:0;font-size:13px;color:#294c72;font-weight:700}
.ubic-head .note{display:block;font-size:10px;color:#7b8895;margin-top:2px;font-weight:400}
.cfg-empty{padding:48px 24px;text-align:center;color:#7b8895}
.cfg-empty i{font-size:36px;display:block;margin-bottom:12px;color:#c8d1da}
.cfg-empty p{margin:0;font-size:12px}
.card-head-flex{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap}
.card-head-flex h2{margin:0;font-size:14px;color:#294c72}
.btn-asignar-global{padding:8px 14px;background:#526b82;color:#fff;border:0;border-radius:6px;font-size:11.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:inherit;transition:all .12s}
.btn-asignar-global:hover{background:#435a70}
.hor-semana-bar{background:#fff;border:1px solid #dfe5ea;border-radius:10px;padding:14px 18px;margin-bottom:14px;display:flex;flex-direction:column;gap:12px}
.hor-semana-nav{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.hor-nav-btn{width:34px;height:34px;border-radius:7px;border:1px solid #d7dfe6;background:#fff;color:#526b82;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:12px;transition:all .12s;text-decoration:none}
.hor-nav-btn:hover{background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
.hor-nav-btn:disabled{opacity:.35;cursor:not-allowed}
.hor-nav-btn:disabled:hover{background:#fff;border-color:#d7dfe6;color:#526b82}
.hor-semana-info{display:flex;flex-direction:column;gap:2px;min-width:180px}
.hor-semana-label{font-size:9.5px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700}
.hor-semana-fechas{font-size:15px;font-weight:700;color:#294c72}
.hor-semana-num{font-size:10px;color:#7b8895;font-family:'Consolas',monospace}
.hor-btn-historial{margin-left:auto;padding:8px 14px;border-radius:7px;border:1px solid #d7dfe6;background:#fff;color:#526b82;font-size:11px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:inherit;transition:all .12s}
.hor-btn-historial:hover{background:#eaf3fb;border-color:#0f6cbd;color:#0f6cbd}
.hor-estado-bar{display:flex;align-items:center;gap:12px;padding:10px 14px;border-radius:8px;font-size:11.5px;flex-wrap:wrap}
.hor-estado-bar.est-borrador{background:#eaf3fb;border:1px solid #cfe4f5}
.hor-estado-bar.est-pendiente{background:#fdf3e3;border:1px solid #ecd4a1}
.hor-estado-bar.est-aplicada{background:#e6f4ec;border:1px solid #c8e0d2}
.hor-estado-bar.est-cerrada{background:#eef2f6;border:1px solid #d7dfe6}
.hor-estado-badge{font-weight:700;font-size:12px;font-family:'Consolas',monospace}
.hor-estado-detalle{color:#5f7182;font-size:11px}
.hor-firmas-bar{display:flex;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 12px;background:#f8f9fa;border-radius:7px;border:1px solid #eef2f6}
.hor-firmas-label{font-size:10px;font-weight:700;color:#7b8895;text-transform:uppercase;letter-spacing:.05em}
.hor-firma{display:inline-flex;align-items:center;gap:5px;padding:5px 10px;border-radius:6px;font-size:11px;font-weight:600}
.hor-firma.firmada{background:#e6f4ec;color:#2f7d4a}
.hor-firma.firmada i{color:#2f7d4a}
.hor-firma.pendiente{background:#fcf3f4;color:#a64d55}
.hor-firma.pendiente i{color:#a64d55}
.hor-firma small{font-size:9.5px;color:#7b8895;font-weight:400;margin-left:3px}
.hor-acciones-bar{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.hor-btn{padding:8px 14px;border-radius:7px;font-size:11.5px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-family:inherit;transition:all .12s;border:1px solid}
.hor-btn.primary{background:#526b82;border-color:#526b82;color:#fff}
.hor-btn.primary:hover{background:#435a70;border-color:#435a70}
.hor-btn.warn{background:#fdf3e3;border-color:#ecd4a1;color:#a57d1a}
.hor-btn.warn:hover{background:#fceac8}
.hor-btn.danger{background:#fcf3f4;border-color:#f3d3d6;color:#a64d55}
.hor-btn.danger:hover{background:#f9e0e2}
.hor-info-text{font-size:11px;color:#5f7182;display:inline-flex;align-items:center;gap:6px}
.readonly-badge{padding:5px 12px;background:#f4f7f9;color:#7b8895;border-radius:6px;font-size:10.5px;font-weight:600;display:inline-flex;align-items:center;gap:5px}
.nw-toggle{display:inline-flex;align-items:center;gap:6px;cursor:pointer;font-size:11px;font-weight:600;padding:4px 10px;border-radius:6px;transition:all .12s;user-select:none}
.nw-toggle.si{background:#e6f4ec;color:#2f7d4a;border:1px solid #c8e0d2}
.nw-toggle.no{background:#fcf3f4;color:#a64d55;border:1px solid #f3d3d6}
.nw-toggle input[type=checkbox]{width:14px!important;height:14px!important;margin:0!important;cursor:pointer;accent-color:#526b82}
.nw-toggle:not(label){cursor:default}
.nw-toggle-label{white-space:nowrap}
</style>

<!-- TABS -->
<div class="cfg-tabs">
    <?php if ($puedeTab['personal']): ?><a class="cfg-tab <?= $tab==='personal'?'on':'' ?>" href="?tab=personal"><i class="fas fa-id-card"></i> Personal</a><?php endif; ?>
    <?php if ($puedeTab['horarios']): ?><a class="cfg-tab <?= $tab==='horarios'?'on':'' ?>" href="?tab=horarios"><i class="fas fa-calendar-week"></i> Horarios</a><?php endif; ?>
    <?php if ($puedeTab['calendario']): ?><a class="cfg-tab <?= $tab==='calendario'?'on':'' ?>" href="?tab=calendario"><i class="fas fa-calendar-xmark"></i> Días no laborables</a><?php endif; ?>
    <?php if ($puedeTab['ubicaciones']): ?><a class="cfg-tab <?= $tab==='ubicaciones'?'on':'' ?>" href="?tab=ubicaciones"><i class="fas fa-location-dot"></i> Ubicaciones y geocercas</a><?php endif; ?>
</div>

<?php if ($tab === 'personal' && $puedeTab['personal']): ?>
<div class="ui-card">
    <div class="card-head-flex">
        <h2>Personal activo</h2>
        <?php if ($puedeEditarPersonal): ?>
            <button type="button" class="btn-asignar-global" onclick="abrirModalAsignar()"><i class="fas fa-location-dot"></i> Asignar ubicación</button>
        <?php else: ?>
            <span class="readonly-badge"><i class="fas fa-eye"></i> Solo lectura</span>
        <?php endif; ?>
    </div>
    <div style="overflow-x:auto">
        <table class="ui-table cfg-table">
            <thead><tr><th>Empleado</th><th style="text-align:center">Modalidad</th><th style="text-align:center">Horas extra</th><th>Ubicaciones autorizadas</th><th style="text-align:center">Estado</th></tr></thead>
            <tbody>
            <?php if (!$usuarios): ?><tr><td colspan="5" style="text-align:center;padding:20px;color:#7b8895">No hay usuarios activos.</td></tr><?php endif; ?>
            <?php foreach ($usuarios as $u): $uidLoop = (int)$u['id_usuario']; $locs = $ubicPorUsuario[$uidLoop] ?? []; ?>
                <tr data-usuario="<?= $uidLoop ?>">
                    <td><strong><?= h(trim($u['apellido'].' '.$u['nombre'])) ?></strong><br><span style="color:#7b8895;font-size:10px"><?= h($u['cedula']) ?></span></td>
                    <td style="text-align:center">
                        <select class="cfg-select js-modalidad" data-usuario="<?= $uidLoop ?>" <?= !$puedeEditarPersonal?'disabled':'' ?>>
                            <?php foreach (['OFICINA'=>'Oficina','CAMPO'=>'Campo','TELETRABAJO'=>'Teletrabajo','HIBRIDO'=>'Híbrido'] as $k=>$v): ?>
                                <option value="<?= $k ?>" <?= $u['modalidad']===$k?'selected':'' ?>><?= $v ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td style="text-align:center">
                        <label style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:#465d73">
                            <input type="checkbox" class="js-extra" data-usuario="<?= $uidLoop ?>" <?= !empty($u['horas_extra_acumulables'])?'checked':'' ?> <?= !$puedeEditarPersonal?'disabled':'' ?>>
                            <span><?= !empty($u['horas_extra_acumulables'])?'Acumula':'No acumula' ?></span>
                        </label>
                    </td>
                    <td>
                        <div class="cfg-loc-list">
                            <?php if (count($locs) > 0): ?>
                                <button type="button" class="cfg-loc-counter js-ver-locs" data-usuario="<?= $uidLoop ?>" data-empleado="<?= h(trim($u['apellido'].' '.$u['nombre'])) ?>" data-locs='<?= h(json_encode($locs, JSON_UNESCAPED_UNICODE)) ?>'>
                                    <i class="fas fa-location-dot"></i> <?= count($locs) ?> ubicación<?= count($locs)!==1?'es':'' ?>
                                </button>
                            <?php else: ?>
                                <span class="cfg-loc-counter empty"><i class="fas fa-location-dot"></i> Sin ubicaciones</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td style="text-align:center"><span class="cfg-loc-status on">ACTIVO</span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($puedeEditarPersonal): ?>
<div id="mAsignarUbic" class="cfg-modal"><div class="cfg-dialog" style="max-width:520px">
    <h3 style="display:flex;align-items:center;gap:8px"><i class="fas fa-location-dot" style="color:#0f6cbd"></i> Asignar ubicación a ejecutivo</h3>
    <label>Ejecutivo</label>
    <select id="asUsuario"><option value="">— Seleccione un ejecutivo —</option>
        <?php foreach ($usuarios as $u): ?><option value="<?= (int)$u['id_usuario'] ?>"><?= h($u['apellido'].' '.$u['nombre']) ?> · <?= h($u['cedula']) ?></option><?php endforeach; ?>
    </select>
    <label>Ubicación / Oficina</label>
    <select id="asUbicacion"><option value="">— Seleccione una ubicación —</option>
        <?php if (!empty($oficinasLista)): ?><optgroup label="🏢 Oficinas"><?php foreach ($oficinasLista as $o): ?><option value="<?= (int)$o['id'] ?>" data-tipo="OFICINA"><?= h($o['nombre']) ?><?= $o['ciudad']?' · '.h($o['ciudad']):'' ?></option><?php endforeach; ?></optgroup><?php endif; ?>
        <?php $ubicActivas = array_filter($ubicaciones, fn($x) => (int)$x['activo'] === 1); if (!empty($ubicActivas)): ?>
        <optgroup label="🏠 Domicilios y externos"><?php foreach ($ubicActivas as $u): ?><option value="<?= (int)$u['id'] ?>" data-tipo="<?= h($u['tipo']) ?>"><?= h($u['nombre']) ?> · <?= h($u['tipo']) ?><?= $u['empleado_nombre']?' ('.h($u['empleado_nombre']).')':'' ?></option><?php endforeach; ?></optgroup>
        <?php endif; ?>
    </select>
    <div class="cfg-dialog-foot"><button type="button" class="ui-btn secondary" onclick="cerrarModal('mAsignarUbic')">Cancelar</button><button type="button" class="ui-btn primary" id="btnConfirmarAsig" onclick="confirmarAsignar()"><i class="fas fa-check"></i> Asignar</button></div>
</div></div>
<?php endif; ?>

<div id="mVerLocs" class="cfg-modal"><div class="cfg-dialog" style="max-width:520px">
    <h3 style="display:flex;align-items:center;gap:8px"><i class="fas fa-location-dot" style="color:#0f6cbd"></i> Ubicaciones autorizadas</h3>
    <p id="vlEmpleado" style="margin:0 0 14px;font-size:11.5px;color:#7b8895;font-weight:600"></p>
    <div id="vlLista"></div>
    <div class="cfg-dialog-foot"><button type="button" class="ui-btn secondary" onclick="cerrarModal('mVerLocs')">Cerrar</button></div>
</div></div>

<?php elseif ($tab === 'horarios' && $puedeTab['horarios']): ?>

<?php if (!$semanaActual): ?>
    <div class="ui-card"><div class="cfg-empty"><i class="fas fa-calendar-xmark"></i><p>No hay semanas creadas. El sistema crea una nueva automáticamente los viernes.</p></div></div>
<?php else: ?>
<?php
$rolActual = rrhh_usuario_rol();
$estadoSem = $semanaActual['estado'];
$estadoConfig = [
    'PREPARACION' => ['emoji'=>'🔵','label'=>'BORRADOR','class'=>'est-borrador'],
    'PENDIENTE_JEFE' => ['emoji'=>'🟡','label'=>'PENDIENTE JEFE','class'=>'est-pendiente'],
    'APLICADA' => ['emoji'=>'🟢','label'=>'APLICADA','class'=>'est-aplicada'],
    'CERRADA' => ['emoji'=>'🔒','label'=>'CERRADA','class'=>'est-cerrada'],
];
$est = $estadoConfig[$estadoSem] ?? $estadoConfig['PREPARACION'];
?>
<div class="hor-semana-bar">
    <div class="hor-semana-nav">
        <button type="button" class="hor-nav-btn" onclick="irSemana(<?= $semanaAnteriorId ?>)" <?= $semanaAnteriorId === 0 ? 'disabled' : '' ?> title="Semana anterior">
            <i class="fas fa-chevron-left"></i>
        </button>
        <div class="hor-semana-info">
            <span class="hor-semana-label">Semana</span>
            <span class="hor-semana-fechas"><?= date('d/m', strtotime($semanaActual['fecha_inicio'])) ?> – <?= date('d/m', strtotime($semanaActual['fecha_fin'])) ?></span>
            <span class="hor-semana-num">W<?= (int)$semanaActual['num_semana'] ?> · <?= (int)$semanaActual['anio'] ?></span>
        </div>
        <button type="button" class="hor-nav-btn" onclick="irSemana(<?= $semanaSiguienteId ?>)" <?= $semanaSiguienteId === 0 ? 'disabled' : '' ?> title="Semana siguiente">
            <i class="fas fa-chevron-right"></i>
        </button>
        <button type="button" class="hor-btn-historial" onclick="abrirHistorial()"><i class="fas fa-history"></i> Historial</button>
    </div>
    <div class="hor-estado-bar <?= $est['class'] ?>">
        <span class="hor-estado-badge"><?= $est['emoji'] ?> <?= $est['label'] ?></span>
        <?php if ($estadoSem === 'PENDIENTE_JEFE' && $semanaActual['fecha_aprobacion']): ?><span class="hor-estado-detalle">Aprobado el <?= date('d/m H:i', strtotime($semanaActual['fecha_aprobacion'])) ?></span><?php endif; ?>
        <?php if ($estadoSem === 'PREPARACION'): ?><span class="hor-estado-detalle">Supervisores editando la semana del <?= date('d/m', strtotime($semanaActual['fecha_inicio'])) ?></span><?php endif; ?>
        <?php if (!$puedeEditarHorarios): ?><span class="readonly-badge" style="margin-left:auto"><i class="fas fa-eye"></i> Solo lectura</span><?php endif; ?>
    </div>
    <?php if ($estadoSem === 'PREPARACION' || $estadoSem === 'PENDIENTE_JEFE'): ?>
    <div class="hor-firmas-bar">
        <span class="hor-firmas-label">Firmas:</span>
        <?php foreach ($supervisores as $sup): $firmo = false; $fechaFirma = null;
            foreach ($firmasSemana as $f) if ((int)$f['id_supervisor'] === (int)$sup['id_usuario']) { $firmo = true; $fechaFirma = $f['fecha_firma']; break; }
        ?>
            <span class="hor-firma <?= $firmo?'firmada':'pendiente' ?>">
                <?php if ($firmo): ?><i class="fas fa-check-circle"></i> <?= h(trim($sup['apellido'].' '.$sup['nombre'])) ?><small><?= date('d/m H:i', strtotime($fechaFirma)) ?></small>
                <?php else: ?><i class="fas fa-clock"></i> <?= h(trim($sup['apellido'].' '.$sup['nombre'])) ?><small>pendiente</small><?php endif; ?>
            </span>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="hor-acciones-bar">
        <?php if ($rolActual === 'supervisor' && $estadoSem === 'PREPARACION'):
            $yaFirme = false; foreach ($firmasSemana as $f) if ((int)$f['id_supervisor'] === rrhh_usuario_id()) { $yaFirme = true; break; }
            if (!$yaFirme): ?>
                <button type="button" class="hor-btn primary" onclick="firmarSupervisor()"><i class="fas fa-check"></i> Terminar mi parte</button>
            <?php else: ?>
                <span class="hor-info-text"><i class="fas fa-check-circle" style="color:#50715e"></i> Ya firmaste. Esperando al otro supervisor...</span>
            <?php endif; ?>
        <?php endif; ?>
        <?php if ($rolActual === 'jefe_operaciones' && $estadoSem === 'PREPARACION'): ?>
            <button type="button" class="hor-btn warn" onclick="forzarAvance()"><i class="fas fa-forward"></i> Forzar avance</button>
        <?php endif; ?>
        <?php if ($rolActual === 'jefe_operaciones' && $estadoSem === 'PENDIENTE_JEFE'): ?>
            <button type="button" class="hor-btn primary" onclick="aprobarJefe()"><i class="fas fa-check"></i> Aprobar y enviar a Jefatura</button>
            <button type="button" class="hor-btn danger" onclick="rechazarJefe()"><i class="fas fa-times"></i> Rechazar</button>
        <?php endif; ?>
        <?php if (($rolActual === 'jefatura_general' || $rolActual === 'administrador') && $estadoSem === 'APLICADA'): ?>
            <button type="button" class="hor-btn primary" onclick="guardarJefatura()"><i class="fas fa-save"></i> Guardar cambios</button>
        <?php endif; ?>
    </div>
</div>

<div class="ui-card">
    <?php if (!$usuarios): ?><p style="text-align:center;padding:20px;color:#7b8895">No hay usuarios activos.</p>
    <?php elseif (!$horarios): ?><p style="text-align:center;padding:20px;color:#a64d55">No hay horarios creados. Andá a <a href="horarios.php">Horarios</a> y creá al menos uno.</p>
    <?php else: ?>
    <div style="overflow-x:auto">
        <table class="cfg-week"><thead><tr><th>Empleado</th><?php foreach ($diasSemana as $d): ?><th><?= $d ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): $uidLoop = (int)$u['id_usuario']; ?>
            <tr data-usuario="<?= $uidLoop ?>">
                <td><strong style="font-size:11px"><?= h(trim($u['apellido'].' '.$u['nombre'])) ?></strong><br><span style="color:#7b8895;font-size:10px"><?= h($u['cedula']) ?></span></td>
                <?php foreach ($diasSemana as $dNum => $dNombre): $turnos = $matriz[$uidLoop][$dNum] ?? []; ?>
                    <td class="cfg-daycell">
                        <?php foreach ($turnos as $t): ?>
                            <div class="cfg-shift">
                                <span class="cfg-shift-time"><?= h(substr((string)$t['hora_entrada'],0,5)) ?>–<?= h(substr((string)$t['hora_salida'],0,5)) ?></span>
                                <?php if ($puedeEditar): ?>
                                    <button type="button" class="cfg-shift-x js-quitar-turno" 
                                            data-id="<?= (int)$t['id'] ?>" 
                                            data-dia="<?= (int)$dNum ?>">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($puedeEditar): ?><button type="button" class="cfg-day-plus js-agregar-turno" data-usuario="<?= $uidLoop ?>" data-dia="<?= $dNum ?>"><i class="fas fa-plus"></i></button><?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody></table>
    </div>
    <?php endif; ?>
</div>

<?php if ($puedeEditar): ?>
<div id="mAddTurno" class="cfg-modal"><div class="cfg-dialog">
    <h3>Asignar turno</h3>
    <input type="hidden" id="atUsuario" value="">
    <input type="hidden" id="atSemana" value="<?= (int)$semanaId ?>">
    <p style="margin:0 0 12px;font-size:11px;color:#7b8895" id="atUsuarioTxt"></p>
    <label>Horario</label>
    <select id="atHorario"><option value="">Seleccione...</option>
        <?php foreach ($horarios as $h): ?><option value="<?= (int)$h['id'] ?>"><?= h($h['nombre']) ?> · <?= h(substr((string)$h['hora_entrada'],0,5)) ?>–<?= h(substr((string)$h['hora_salida'],0,5)) ?></option><?php endforeach; ?>
    </select>
    <label>Días de la semana</label>
    <div class="cfg-dias-check">
        <?php foreach ($diasSemana as $dNum => $dNombre): ?><label><input type="checkbox" class="at-dia" value="<?= $dNum ?>"><?= $dNombre ?></label><?php endforeach; ?>
    </div>
    <div class="cfg-dialog-foot"><button type="button" class="ui-btn secondary" onclick="cerrarModal('mAddTurno')">Cancelar</button><button type="button" class="ui-btn primary" onclick="agregarTurno()"><i class="fas fa-plus"></i> Asignar</button></div>
</div></div>
<?php endif; ?>

<div id="mHistorial" class="cfg-modal"><div class="cfg-dialog" style="max-width:720px">
    <h3><i class="fas fa-history" style="color:#0f6cbd"></i> Historial de semanas</h3>
    <div id="historialLista" style="max-height:60vh;overflow-y:auto"><p style="text-align:center;padding:20px;color:#7b8895">Cargando...</p></div>
    <div class="cfg-dialog-foot"><button type="button" class="ui-btn secondary" onclick="cerrarModal('mHistorial')">Cerrar</button></div>
</div></div>

<?php endif; ?>

<?php elseif ($tab === 'calendario' && $puedeTab['calendario']): ?>
<div class="ui-card">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;flex-wrap:wrap">
        <h2 style="margin:0;font-size:14px;color:#294c72">Días no laborables / excepciones</h2>
        <?php if (!$puedeEditarDias): ?>
            <span class="readonly-badge"><i class="fas fa-eye"></i> Solo lectura</span>
        <?php endif; ?>
    </div>
    <p style="margin:0 0 14px;font-size:11px;color:#7b8895">
        Los días marcados aquí NO generan falta. Dejá el empleado vacío para aplicar a toda la empresa.
        <?php if ($puedeEditarDias): ?>Marcá "Se trabaja" si el feriado es trabajable (no bloquea la marcación).<?php endif; ?>
    </p>

    <?php if ($puedeEditarDias): ?>
    <form onsubmit="return addNonWork(event)" style="display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px">
        <div><label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Fecha</label><input type="date" id="nwFecha" required style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px"></div>
        <div style="min-width:220px"><label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Empleado (opcional)</label><select id="nwUsuario" style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px;width:100%"><option value="0">Toda la empresa</option><?php foreach ($usuarios as $u): ?><option value="<?= (int)$u['id_usuario'] ?>"><?= h($u['cedula'].' · '.$u['apellido'].' '.$u['nombre']) ?></option><?php endforeach; ?></select></div>
        <div style="flex:1;min-width:220px"><label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Descripción</label><input type="text" id="nwDesc" required placeholder="Ej.: Feriado local" style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px;width:100%"></div>
        <button class="ui-btn primary"><i class="fas fa-plus"></i> Agregar</button>
    </form>
    <?php endif; ?>

    <div style="overflow-x:auto">
        <table class="ui-table cfg-table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Aplica a</th>
                    <th>Descripción</th>
                    <th style="text-align:center">¿Se trabaja?</th>
                    <th style="text-align:center">Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$diasNoLab): ?>
                <tr><td colspan="5" style="text-align:center;padding:20px;color:#7b8895">
                    No hay días no laborables registrados.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($diasNoLab as $d):
                $trabaja = (int)($d['se_trabaja'] ?? 0) === 1;
            ?>
                <tr>
                    <td><strong><?= h($d['fecha']) ?></strong></td>
                    <td>
                        <?= $d['usuario_id']
                            ? h(trim(($d['empleado_nombre'] ?? '') . ' ' . ($d['empleado_apellido'] ?? '')))
                            : '<i style="color:#7b8895">Toda la empresa</i>' ?>
                    </td>
                    <td><?= h($d['descripcion']) ?></td>
                    <td style="text-align:center">
                        <?php if ($puedeEditarDias): ?>
                            <label class="nw-toggle <?= $trabaja ? 'si' : 'no' ?>">
                                <input type="checkbox" class="js-toggle-trabaja"
                                       data-id="<?= (int)$d['id'] ?>"
                                       <?= $trabaja ? 'checked' : '' ?>>
                                <span class="nw-toggle-label">
                                    <?= $trabaja ? '✅ Se trabaja' : '🚫 No se trabaja' ?>
                                </span>
                            </label>
                        <?php else: ?>
                            <span class="nw-toggle <?= $trabaja ? 'si' : 'no' ?>" style="opacity:.85">
                                <span class="nw-toggle-label">
                                    <?= $trabaja ? '✅ Se trabaja' : '🚫 No se trabaja' ?>
                                </span>
                            </span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center">
                        <?php if ($puedeEditarDias): ?>
                            <button type="button" class="ui-btn icon danger js-remove-nw"
                                    data-id="<?= (int)$d['id'] ?>" title="Eliminar">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        <?php else: ?>
                            <span style="color:#cbd5e1;font-size:11px">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($tab === 'ubicaciones' && $puedeTab['ubicaciones']): ?>
<div class="ui-card ubic-panel">
    <div class="ubic-head">
        <div><h2>Oficinas oficiales</h2><span class="note">Nombre y coordenadas son datos maestros. Aquí solo se modifica radio, precisión y activación de geocerca.</span></div>
        <div style="display:flex;gap:8px;align-items:center">
            <?php if (!$puedeEditarUbicaciones): ?><span class="readonly-badge"><i class="fas fa-eye"></i> Solo lectura</span><?php endif; ?>
            <a href="oficinas.php" class="ui-btn secondary" style="font-size:11px"><i class="fas fa-building"></i> Gestión de Oficinas</a>
        </div>
    </div>
    <div style="overflow-x:auto"><table class="ubic-table">
        <thead><tr><th>Oficina</th><th style="text-align:center">Latitud</th><th style="text-align:center">Longitud</th><th style="text-align:center">Radio M</th><th style="text-align:center">Precisión</th><th style="text-align:center">Geocerca</th><th style="text-align:center">Estado</th></tr></thead>
        <tbody>
        <?php if (!$oficinasOficiales): ?><tr><td colspan="7" style="text-align:center;padding:24px;color:#7b8895">No hay oficinas registradas.</td></tr><?php endif; ?>
        <?php foreach ($oficinasOficiales as $o): $conGeo = $o['latitud'] !== null && $o['longitud'] !== null; $radio = (int)($o['radio_metros'] ?? 100); $prec = (int)($o['precision_max_metros'] ?? 200); $geoAct = !empty($o['geocerca_activa']); $activo = (int)$o['activo'] === 1; ?>
            <tr data-oficina="<?= (int)$o['id'] ?>">
                <td class="ubic-nombre"><?= h($o['nombre']) ?></td>
                <td><input type="text" class="ubic-readonly" readonly value="<?= $conGeo?h(number_format((float)$o['latitud'],7,'.','')):'—' ?>"></td>
                <td><input type="text" class="ubic-readonly" readonly value="<?= $conGeo?h(number_format((float)$o['longitud'],7,'.','')):'—' ?>"></td>
                <td style="width:80px"><input type="number" class="ubic-input js-off-radio" value="<?= $radio ?>" min="1" max="9999" <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="width:80px"><input type="number" class="ubic-input js-off-prec" value="<?= $prec ?>" min="1" max="9999" <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="text-align:center"><input type="checkbox" class="ubic-check js-off-geo" <?= $geoAct?'checked':'' ?> <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="text-align:center"><span class="ubic-badge js-off-badge"><?= $activo?'Sin cambios':'Inactiva' ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>

<div class="ui-card ubic-panel">
    <div class="ubic-head">
        <div><h2>Ubicaciones especiales</h2><span class="note">Domicilios y ubicaciones externas. Eliminar deshabilita; nunca borra el histórico.</span></div>
        <?php if ($puedeEditarUbicaciones): ?>
            <button type="button" class="ui-btn primary" onclick="nuevaUbic('DOMICILIO')"><i class="fas fa-plus"></i> Nueva ubicación</button>
        <?php else: ?>
            <span class="readonly-badge"><i class="fas fa-eye"></i> Solo lectura</span>
        <?php endif; ?>
    </div>
    <div style="overflow-x:auto"><table class="ubic-table">
        <thead><tr><th>Nombre</th><th>Tipo</th><th>Empleado</th><th style="text-align:center">Latitud</th><th style="text-align:center">Longitud</th><th style="text-align:center">Radio</th><th style="text-align:center">Precisión</th><th style="text-align:center">Geocerca</th><th style="text-align:center">Acción</th></tr></thead>
        <tbody>
        <?php if (!$ubicaciones): ?><tr><td colspan="9" style="text-align:center;padding:24px;color:#7b8895">No hay ubicaciones especiales.</td></tr><?php endif; ?>
        <?php foreach ($ubicaciones as $u): $conGeo = $u['latitud'] !== null && $u['longitud'] !== null; $radio = (int)($u['radio_metros'] ?? 20); $prec = (int)($u['precision_max_metros'] ?? 30); $geoAct = !empty($u['geocerca_activa']); ?>
            <tr data-ubic="<?= (int)$u['id'] ?>">
                <td class="ubic-nombre"><?= h($u['nombre']) ?></td>
                <td style="font-size:10px;color:#5f7182"><?= h($u['tipo']) ?></td>
                <td style="font-size:10px;color:#5f7182"><?= h($u['empleado_nombre'] ?: 'General') ?></td>
                <td><input type="text" class="ubic-readonly" readonly value="<?= $conGeo?h(number_format((float)$u['latitud'],7,'.','')):'—' ?>"></td>
                <td><input type="text" class="ubic-readonly" readonly value="<?= $conGeo?h(number_format((float)$u['longitud'],7,'.','')):'—' ?>"></td>
                <td style="width:70px"><input type="number" class="ubic-input js-esp-radio" value="<?= $radio ?>" min="1" max="9999" <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="width:70px"><input type="number" class="ubic-input js-esp-prec" value="<?= $prec ?>" min="1" max="9999" <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="text-align:center"><input type="checkbox" class="ubic-check js-esp-geo" <?= $geoAct?'checked':'' ?> <?= !$puedeEditarUbicaciones?'disabled':'' ?>></td>
                <td style="text-align:center">
                    <?php if ($puedeEditarUbicaciones): ?>
                        <div class="ubic-actions">
                            <button type="button" class="ubic-btn js-edit-ubic" data-ubic='<?= h(json_encode(["id"=>(int)$u["id"],"tipo"=>$u["tipo"],"usuario_id"=>(int)$u["usuario_id"],"nombre"=>$u["nombre"],"latitud"=>$u["latitud"],"longitud"=>$u["longitud"],"radio_metros"=>(int)$u["radio_metros"],"precision_max_metros"=>(int)$u["precision_max_metros"],"geocerca_activa"=>(int)$u["geocerca_activa"]], JSON_UNESCAPED_UNICODE)) ?>'><i class="fas fa-edit"></i></button>
                            <button type="button" class="ubic-btn danger js-toggle-ubic" data-id="<?= (int)$u['id'] ?>" data-activo="<?= (int)$u['activo'] ?>"><i class="fas fa-trash"></i></button>
                        </div>
                    <?php else: ?>
                        <span style="color:#cbd5e1;font-size:11px">—</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>

<?php if ($puedeEditarUbicaciones): ?>
<div id="mUbic" class="cfg-modal"><div class="cfg-dialog">
    <h3 id="ubTitulo">Nueva ubicación</h3>
    <input type="hidden" id="ubId" value="0">
    <label>Tipo</label><select id="ubTipo"><option value="DOMICILIO">Domicilio</option><option value="EXTERNO">Externo (sin geocerca)</option></select>
    <label>Empleado (opcional)</label><select id="ubUsuario"><option value="0">Sin asignar</option><?php foreach ($usuarios as $u): ?><option value="<?= (int)$u['id_usuario'] ?>"><?= h($u['cedula'].' · '.$u['apellido'].' '.$u['nombre']) ?></option><?php endforeach; ?></select>
    <label>Nombre</label><input type="text" id="ubNombre" placeholder="Ej.: Casa Elvis">
    <div class="cfg-grid2">
        <div><label>Latitud</label><input type="text" id="ubLat" placeholder="-0.123456"></div>
        <div><label>Longitud</label><input type="text" id="ubLon" placeholder="-78.123456"></div>
        <div><label>Radio geocerca (m)</label><input type="number" id="ubRadio" value="20" min="1" max="999"></div>
        <div><label>Precisión GPS máxima (m)</label><input type="number" id="ubPrecision" value="30" min="1" max="999"></div>
    </div>
    <label style="display:flex;align-items:center;gap:6px;margin-top:10px"><input type="checkbox" id="ubGeo" checked style="width:auto"> Activar geocerca</label>
    <div class="cfg-dialog-foot"><button type="button" class="ui-btn secondary" onclick="cerrarModal('mUbic')">Cancelar</button><button type="button" class="ui-btn primary" onclick="guardarUbic()"><i class="fas fa-save"></i> Guardar</button></div>
</div></div>
<?php endif; ?>

<?php else: ?>
<div class="ui-card"><div class="cfg-empty"><i class="fas fa-lock"></i><p>No tenés permiso para esta sección.</p></div></div>
<?php endif; ?>

<script>
const CSRF = <?= json_encode($csrf) ?>;
const SEMANA_ACTUAL = <?= (int)($semanaId ?? 0) ?>;
const PUEDE_EDITAR_PERSONAL = <?= $puedeEditarPersonal ? 'true' : 'false' ?>;
const PUEDE_EDITAR_HORARIOS = <?= $puedeEditarHorarios ? 'true' : 'false' ?>;
const PUEDE_EDITAR_DIAS = <?= $puedeEditarDias ? 'true' : 'false' ?>;
const PUEDE_EDITAR_UBICACIONES = <?= $puedeEditarUbicaciones ? 'true' : 'false' ?>;

function abrirModal(id){ document.getElementById(id).classList.add('visible'); }
function cerrarModal(id){ document.getElementById(id).classList.remove('visible'); }

async function api(accion, payload) {
    const r = await fetch(window.location.pathname + '?ajax=1&accion=' + accion, {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload||{})});
    const t = await r.text(); if (!t.trim()) throw new Error('Respuesta vacía.');
    let j; try { j = JSON.parse(t); } catch(e) { throw new Error('Respuesta no JSON: ' + t.slice(0,200)); }
    if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error.'); return j;
}
async function apiHorario(accion, payload) {
    const r = await fetch('api_horario.php?accion=' + accion, {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload||{})});
    const t = await r.text(); if (!t.trim()) throw new Error('Respuesta vacía.');
    let j; try { j = JSON.parse(t); } catch(e) { throw new Error('Respuesta no JSON: ' + t.slice(0,200)); }
    if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error.'); return j;
}

/* PERSONAL */
if (PUEDE_EDITAR_PERSONAL) {
    document.querySelectorAll('.js-modalidad').forEach(sel => sel.addEventListener('change', () => guardarPersonal(sel.dataset.usuario)));
    document.querySelectorAll('.js-extra').forEach(chk => chk.addEventListener('change', function() {
        this.nextElementSibling.textContent = this.checked ? 'Acumula' : 'No acumula';
        guardarPersonal(this.dataset.usuario);
    }));
}
async function guardarPersonal(usuarioId) {
    if (!PUEDE_EDITAR_PERSONAL) return;
    const fila = document.querySelector('tr[data-usuario="'+usuarioId+'"]'); if (!fila) return;
    const modalidad = fila.querySelector('.js-modalidad').value; const extra = fila.querySelector('.js-extra').checked;
    try { await api('save_personal', {usuario_id:Number(usuarioId),modalidad:modalidad,horas_extra_acumulables:extra?1:0}); }
    catch (e) { alert('Error: ' + e.message); }
}
function abrirModalAsignar() { if (!PUEDE_EDITAR_PERSONAL) return; document.getElementById('asUsuario').value=''; document.getElementById('asUbicacion').value=''; abrirModal('mAsignarUbic'); }
async function confirmarAsignar() {
    if (!PUEDE_EDITAR_PERSONAL) return;
    const usuarioId = Number(document.getElementById('asUsuario').value);
    const opt = document.getElementById('asUbicacion').options[document.getElementById('asUbicacion').selectedIndex];
    if (!usuarioId) { alert('Seleccione un ejecutivo.'); return; }
    if (!opt || !opt.value) { alert('Seleccione una ubicación.'); return; }
    const btn = document.getElementById('btnConfirmarAsig'); btn.disabled = true; const orig = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Asignando...';
    try { await api('add_ubicacion_autorizada', {usuario_id:usuarioId,ubicacion_id:Number(opt.value),es_oficina:opt.dataset.tipo==='OFICINA'?1:0}); location.reload(); }
    catch (e) { alert(e.message); btn.disabled = false; btn.innerHTML = orig; }
}
document.querySelectorAll('.js-ver-locs').forEach(b => b.addEventListener('click', () => {
    const usuarioId = b.dataset.usuario; const empleado = b.dataset.empleado || ''; const locs = JSON.parse(b.dataset.locs || '[]');
    document.getElementById('vlEmpleado').textContent = empleado;
    const cont = document.getElementById('vlLista');
    if (!locs.length) cont.innerHTML = '<p style="text-align:center;color:#7b8895;padding:20px;font-size:11.5px">Sin ubicaciones.</p>';
    else cont.innerHTML = '<table style="width:100%;border-collapse:collapse;font-size:11.5px"><thead><tr><th style="text-align:left;padding:8px;border-bottom:1px solid #eef2f6;font-size:9.5px;color:#7b8895;text-transform:uppercase">Ubicación</th><th style="text-align:left;padding:8px;border-bottom:1px solid #eef2f6;font-size:9.5px;color:#7b8895;text-transform:uppercase">Tipo</th>'+(PUEDE_EDITAR_PERSONAL?'<th style="text-align:center;padding:8px;border-bottom:1px solid #eef2f6;width:50px">Acción</th>':'')+'</tr></thead><tbody>' + locs.map(l => '<tr><td style="padding:8px;border-bottom:1px solid #eef2f6;color:#294c72;font-weight:600"><i class="fas fa-location-dot" style="color:#7b8895;margin-right:4px;font-size:10px"></i>'+l.nombre+'</td><td style="padding:8px;border-bottom:1px solid #eef2f6;color:#5f7182;font-size:10.5px">'+l.tipo+'</td>'+(PUEDE_EDITAR_PERSONAL?'<td style="padding:8px;border-bottom:1px solid #eef2f6;text-align:center"><button type="button" class="ubic-btn danger" style="width:24px;height:24px;font-size:10px" onclick="quitarLocDesdeModal('+usuarioId+','+l.ubicacion_id+')"><i class="fas fa-times"></i></button></td>':'')+'</tr>').join('') + '</tbody></table>';
    abrirModal('mVerLocs');
}));
async function quitarLocDesdeModal(usuarioId, ubicacionId) {
    if (!PUEDE_EDITAR_PERSONAL) return;
    if (!confirm('¿Quitar esta ubicación autorizada?')) return;
    try { await api('remove_ubicacion_autorizada', {usuario_id:Number(usuarioId),ubicacion_id:Number(ubicacionId)}); location.reload(); }
    catch (e) { alert(e.message); }
}

/* HORARIOS */
if (PUEDE_EDITAR_HORARIOS) {
    document.querySelectorAll('.js-agregar-turno').forEach(b => b.addEventListener('click', () => {
        document.getElementById('atUsuario').value = b.dataset.usuario;
        const dia = b.dataset.dia;
        document.querySelectorAll('.at-dia').forEach(c => c.checked = (c.value === dia));
        document.getElementById('atHorario').value = '';
        const nombres = {1:'Lunes',2:'Martes',3:'Miércoles',4:'Jueves',5:'Viernes',6:'Sábado',7:'Domingo'};
        const empleadoTxt = b.closest('tr').querySelector('td strong').textContent;
        document.getElementById('atUsuarioTxt').textContent = empleadoTxt + ' · ' + nombres[dia];
        abrirModal('mAddTurno');
    }));

    // ✅ NUEVO v9: quitar solo el día específico del turno
    document.querySelectorAll('.js-quitar-turno').forEach(b => b.addEventListener('click', async () => {
        const id  = Number(b.dataset.id);
        const dia = Number(b.dataset.dia);
        const nombres = {1:'Lunes',2:'Martes',3:'Miércoles',4:'Jueves',5:'Viernes',6:'Sábado',7:'Domingo'};
        if (!confirm('¿Quitar este turno solo del ' + (nombres[dia] || 'día') + '?')) return;
        try { await apiHorario('quitar_dia_asignacion', {id: id, dia: dia}); location.reload(); }
        catch (e) { alert(e.message); }
    }));
}
async function agregarTurno() {
    if (!PUEDE_EDITAR_HORARIOS) return;
    const usuarioId = Number(document.getElementById('atUsuario').value);
    const horarioId = Number(document.getElementById('atHorario').value);
    const semanaId = Number(document.getElementById('atSemana').value);
    const dias = [...document.querySelectorAll('.at-dia:checked')].map(x => Number(x.value));
    if (!horarioId) { alert('Seleccione un horario.'); return; }
    if (!dias.length) { alert('Seleccione al menos un día.'); return; }
    try { await apiHorario('agregar_asignacion', {semana_id:semanaId,usuario_id:usuarioId,horario_id:horarioId,dias:dias}); location.reload(); }
    catch (e) { alert(e.message); }
}

async function firmarSupervisor() {
    if (!confirm('¿Estás seguro? Una vez firmes, no vas a poder editar más esta semana.')) return;
    try { const j = await apiHorario('firmar_supervisor', {semana_id:SEMANA_ACTUAL}); alert('✅ ' + j.mensaje); location.reload(); }
    catch (e) { alert('Error: ' + e.message); }
}
async function forzarAvance() {
    if (!confirm('¿Forzar el avance sin esperar a que todos firmen?')) return;
    try { const j = await apiHorario('forzar_avance', {semana_id:SEMANA_ACTUAL}); alert('✅ ' + j.mensaje); location.reload(); }
    catch (e) { alert('Error: ' + e.message); }
}
async function aprobarJefe() {
    if (!confirm('¿Aprobar esta semana?')) return;
    try { const j = await apiHorario('aprobar_jefe', {semana_id:SEMANA_ACTUAL}); alert('✅ ' + j.mensaje); location.reload(); }
    catch (e) { alert('Error: ' + e.message); }
}
async function rechazarJefe() {
    const motivo = prompt('¿Por qué rechazás? (opcional)'); if (motivo === null) return;
    try { const j = await apiHorario('rechazar_jefe', {semana_id:SEMANA_ACTUAL,motivo:motivo}); alert('✅ ' + j.mensaje); location.reload(); }
    catch (e) { alert('Error: ' + e.message); }
}
async function guardarJefatura() {
    try { const j = await apiHorario('guardar_jefatura', {semana_id:SEMANA_ACTUAL}); alert('✅ ' + j.mensaje); location.reload(); }
    catch (e) { alert('Error: ' + e.message); }
}

function irSemana(semanaId) {
    if (!semanaId || semanaId <= 0) return;
    window.location.href = '?tab=horarios&semana_id=' + semanaId;
}

async function abrirHistorial() {
    abrirModal('mHistorial');
    const cont = document.getElementById('historialLista');
    cont.innerHTML = '<p style="text-align:center;padding:20px;color:#7b8895"><i class="fas fa-spinner fa-spin"></i> Cargando...</p>';
    try {
        const j = await apiHorario('listar_semanas');
        if (!j.semanas || !j.semanas.length) { cont.innerHTML = '<p style="text-align:center;padding:20px;color:#7b8895">No hay semanas.</p>'; return; }
        const estadoColor = {'PREPARACION':'#0f6cbd','PENDIENTE_JEFE':'#c58b1a','APLICADA':'#2f7d4a','CERRADA':'#7b8895'};
        cont.innerHTML = j.semanas.map(s => '<div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;border-bottom:1px solid #eef2f6;gap:10px"><div><div style="font-weight:700;color:#294c72;font-size:12px">Semana '+s.anio+' W'+s.num_semana+'</div><div style="color:#7b8895;font-size:10.5px">'+s.fecha_inicio+' → '+s.fecha_fin+'</div></div><div style="display:flex;align-items:center;gap:10px"><span style="font-size:10px;font-weight:700;color:'+estadoColor[s.estado]+';text-transform:uppercase">'+s.estado+'</span><a href="?tab=horarios&semana_id='+s.id+'" class="hor-nav-btn"><i class="fas fa-eye"></i></a></div></div>').join('');
    } catch (e) { cont.innerHTML = '<p style="text-align:center;padding:20px;color:#a64d55">Error: ' + e.message + '</p>'; }
}

/* CALENDARIO */
if (PUEDE_EDITAR_DIAS) {
    document.querySelectorAll('.js-remove-nw').forEach(b => b.addEventListener('click', async () => {
        if (!confirm('¿Eliminar este día no laborable?')) return;
        try { await api('remove_nonwork', {id:Number(b.dataset.id)}); location.reload(); }
        catch (e) { alert(e.message); }
    }));

    document.querySelectorAll('.js-toggle-trabaja').forEach(chk => {
        chk.addEventListener('change', async function() {
            const id = Number(this.dataset.id);
            const trabaja = this.checked ? 1 : 0;
            const label = this.parentElement;

            label.classList.toggle('si', trabaja === 1);
            label.classList.toggle('no', trabaja === 0);
            label.querySelector('.nw-toggle-label').textContent = 
                trabaja ? '✅ Se trabaja' : '🚫 No se trabaja';

            try {
                await api('toggle_se_trabaja', { id, se_trabaja: trabaja });
            } catch (e) {
                this.checked = !this.checked;
                label.classList.toggle('si');
                label.classList.toggle('no');
                label.querySelector('.nw-toggle-label').textContent = 
                    this.checked ? '✅ Se trabaja' : '🚫 No se trabaja';
                alert('Error: ' + e.message);
            }
        });
    });
}

async function addNonWork(ev) {
    ev.preventDefault();
    if (!PUEDE_EDITAR_DIAS) return false;
    try { await api('add_nonwork', {fecha:document.getElementById('nwFecha').value,usuario_id:Number(document.getElementById('nwUsuario').value),descripcion:document.getElementById('nwDesc').value}); location.reload(); }
    catch (e) { alert(e.message); } return false;
}

/* UBICACIONES */
if (PUEDE_EDITAR_UBICACIONES) {
    document.querySelectorAll('tr[data-oficina]').forEach(row => {
        const oficinaId = row.dataset.oficina;
        const radioInput = row.querySelector('.js-off-radio'); const precInput = row.querySelector('.js-off-prec');
        const geoCheck = row.querySelector('.js-off-geo'); const badge = row.querySelector('.js-off-badge');
        if (!radioInput || !precInput || !geoCheck) return;
        async function guardar() {
            badge.textContent = 'Guardando...'; badge.style.color = '#c58b1a';
            try {
                await api('save_geocerca', {id:Number(oficinaId),radio_metros:Number(radioInput.value),precision_max_metros:Number(precInput.value),geocerca_activa:geoCheck.checked?1:0});
                badge.textContent = 'Guardado'; badge.style.color = '#2f7d4a';
                setTimeout(() => { badge.textContent = 'Sin cambios'; badge.style.color = '#2f7d4a'; }, 1500);
            } catch (e) { badge.textContent = 'Error'; badge.style.color = '#a64d55'; alert(e.message); }
        }
        radioInput.addEventListener('change', guardar); precInput.addEventListener('change', guardar); geoCheck.addEventListener('change', guardar);
    });
    document.querySelectorAll('tr[data-ubic]').forEach(row => {
        const ubicId = row.dataset.ubic;
        const radioInput = row.querySelector('.js-esp-radio'); const precInput = row.querySelector('.js-esp-prec');
        const geoCheck = row.querySelector('.js-esp-geo');
        if (!radioInput || !precInput || !geoCheck) return;
        async function guardar() {
            try { await api('save_geocerca', {id:Number(ubicId),radio_metros:Number(radioInput.value),precision_max_metros:Number(precInput.value),geocerca_activa:geoCheck.checked?1:0}); }
            catch (e) { alert(e.message); }
        }
        radioInput.addEventListener('change', guardar); precInput.addEventListener('change', guardar); geoCheck.addEventListener('change', guardar);
    });
    document.querySelectorAll('.js-edit-ubic').forEach(b => b.addEventListener('click', () => {
        const d = JSON.parse(b.dataset.ubic);
        document.getElementById('ubId').value = d.id;
        document.getElementById('ubTitulo').textContent = 'Editar ubicación';
        document.getElementById('ubTipo').value = d.tipo;
        document.getElementById('ubUsuario').value = String(d.usuario_id || 0);
        document.getElementById('ubNombre').value = d.nombre || '';
        document.getElementById('ubLat').value = d.latitud !== null ? d.latitud : '';
        document.getElementById('ubLon').value = d.longitud !== null ? d.longitud : '';
        document.getElementById('ubRadio').value = d.radio_metros;
        document.getElementById('ubPrecision').value = d.precision_max_metros;
        document.getElementById('ubGeo').checked = Number(d.geocerca_activa) === 1;
        abrirModal('mUbic');
    }));
    document.querySelectorAll('.js-toggle-ubic').forEach(b => b.addEventListener('click', async () => {
        const activo = Number(b.dataset.activo) === 1 ? 0 : 1;
        if (!confirm(activo ? '¿Reactivar?' : '¿Deshabilitar?')) return;
        try { await api('toggle_ubicacion', {id:Number(b.dataset.id),activo:activo}); location.reload(); }
        catch (e) { alert(e.message); }
    }));
}
function nuevaUbic(tipoDefault) {
    if (!PUEDE_EDITAR_UBICACIONES) return;
    document.getElementById('ubId').value = '0';
    document.getElementById('ubTitulo').textContent = 'Nueva ubicación';
    document.getElementById('ubTipo').value = tipoDefault || 'DOMICILIO';
    document.getElementById('ubUsuario').value = '0';
    document.getElementById('ubNombre').value = '';
    document.getElementById('ubLat').value = ''; document.getElementById('ubLon').value = '';
    document.getElementById('ubRadio').value = 20; document.getElementById('ubPrecision').value = 30;
    document.getElementById('ubGeo').checked = true;
    abrirModal('mUbic');
}
async function guardarUbic() {
    if (!PUEDE_EDITAR_UBICACIONES) return;
    try {
        await api('save_ubicacion', {id:Number(document.getElementById('ubId').value),tipo:document.getElementById('ubTipo').value,usuario_id:Number(document.getElementById('ubUsuario').value),nombre:document.getElementById('ubNombre').value,latitud:document.getElementById('ubLat').value,longitud:document.getElementById('ubLon').value,radio_metros:Number(document.getElementById('ubRadio').value),precision_max_metros:Number(document.getElementById('ubPrecision').value),geocerca_activa:document.getElementById('ubGeo').checked?1:0});
        location.reload();
    } catch (e) { alert(e.message); }
}

document.querySelectorAll('.cfg-modal').forEach(m => m.addEventListener('click', e => { if (e.target === m) m.classList.remove('visible'); }));
document.addEventListener('keydown', e => { if (e.key === 'Escape') document.querySelectorAll('.cfg-modal.visible').forEach(m => m.classList.remove('visible')); });
</script>

<?php rrhh_footer(); ?>