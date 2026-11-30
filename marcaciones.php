<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Control de Marcaciones
 * Ubicación: /rem_system/modules/RRHH1/marcaciones.php
 * v8: Integración de Justificaciones + PRG (Post/Redirect/Get) para evitar reenvío de datos.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/_permisos_horario_helpers.php';

$puedeTab = [
    'usuario'   => rrhh_puede('rrhh.marcaciones.mi_asistencia'),
    'empleados' => rrhh_puede('rrhh.marcaciones.empleados'),
    'detalle'   => rrhh_puede('rrhh.marcaciones.detalle'),
];

if (!array_filter($puedeTab)) {
    rrhh_exigir('rrhh.ver_mi_asistencia');
}

$pdo         = rrhh_db();
$uid         = rrhh_usuario_id();
$esAdmin     = rrhh_puede('rrhh.configurar');
$esSuper     = rrhh_puede('rrhh.ver_equipo');
$puedeEditar = rrhh_puede('rrhh.ajustar_marcaciones');
$csrf        = rrhh_csrf();

if (!function_exists('rrhh_dia_metrics')) {
    function rrhh_dia_metrics(array $marks, ?array $schedule = null): array {
        $valid = array_filter($marks, fn($m) => strtoupper((string)($m['estado'] ?? 'VALIDA')) !== 'ANULADA');
        usort($valid, fn($a, $b) => strcmp((string)$a['fecha_hora'], (string)$b['fecha_hora']));

        $byType = [];
        foreach ($valid as $m) $byType[(string)$m['tipo']] = $m;

        $entrada = $byType['ENTRADA']['fecha_hora']          ?? null;
        $salida  = $byType['SALIDA']['fecha_hora']           ?? null;
        $outAlm  = $byType['SALIDA_ALMUERZO']['fecha_hora']  ?? null;
        $inAlm   = $byType['REGRESO_ALMUERZO']['fecha_hora'] ?? null;

        $tieneAlmuerzo = true;
        if ($schedule !== null && array_key_exists('tiene_almuerzo', $schedule)) {
            $tieneAlmuerzo = (int)$schedule['tiene_almuerzo'] === 1;
        }

        $worked = 0;
        if ($entrada && $salida) {
            $worked = max(0, (strtotime($salida) - strtotime($entrada)) / 60);
            if ($tieneAlmuerzo && $outAlm && $inAlm) {
                $worked -= max(0, (strtotime($inAlm) - strtotime($outAlm)) / 60);
            }
        }

        $late = 0;
        if ($entrada && $schedule && !empty($schedule['hora_entrada'])) {
            $actual = rrhh_minutos(substr($entrada, 11, 5));
            $sched  = rrhh_minutos((string)$schedule['hora_entrada']);
            $tol    = (int)($schedule['tolerancia_minutos'] ?? 0);
            $late   = max(0, $actual - ($sched + $tol));
        }

        $expected = 0;
        if ($schedule && !empty($schedule['hora_entrada']) && !empty($schedule['hora_salida'])) {
            $e1 = rrhh_minutos((string)$schedule['hora_entrada']);
            $e2 = rrhh_minutos((string)$schedule['hora_salida']);
            if ($e2 < $e1) $e2 += 24 * 60;

            $descanso = (int)($schedule['descanso_minutos'] ?? 0);
            if (!$tieneAlmuerzo) $descanso = 0;

            $expected = max(0, $e2 - $e1 - $descanso);
        }

        $extra = max(0, (int)round($worked) - $expected);
        $thr   = (int)($schedule['minutos_extra_minimo'] ?? 15);
        if ($extra < $thr) $extra = 0;

        return [
            'entrada' => $entrada, 'salida' => $salida,
            'salida_almuerzo' => $outAlm, 'regreso_almuerzo' => $inAlm,
            'min_trabajados' => (int)round($worked),
            'min_esperados'  => $expected,
            'min_extra'      => $extra,
            'min_atraso'     => $late,
            'completo'       => (bool)($entrada && $salida),
            'cantidad'       => count($valid),
            'tiene_almuerzo' => $tieneAlmuerzo,
        ];
    }
}

// --- PROCESAR FORMULARIOS (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $flashMsg = '';
    $flashErr = false;

    try {
        rrhh_check_csrf();
        $action = (string)($_POST['action'] ?? '');

        if (!$puedeEditar && in_array($action, ['edit','anular','crear_asistencia','eliminar'], true)) {
            throw new RuntimeException('No tiene permiso para modificar marcaciones.');
        }
        if (in_array($action, ['crear_asistencia','edit','anular','eliminar'], true)
            && !rrhh_puede('rrhh.marcaciones.detalle')) {
            throw new RuntimeException('Sin permiso para gestionar marcaciones.');
        }

        if ($action === 'crear_asistencia') {
            $uidManual = (int)($_POST['usuario_id'] ?? 0);
            $tipo      = (string)($_POST['tipo'] ?? '');
            $fh        = (string)($_POST['fecha_hora'] ?? '');
            $motivo    = trim((string)($_POST['motivo'] ?? ''));

            if ($uidManual <= 0 || $fh === '' || $motivo === '') {
                throw new RuntimeException('Complete usuario, fecha/hora y motivo.');
            }
            if (!in_array($tipo, ['ENTRADA','SALIDA_ALMUERZO','REGRESO_ALMUERZO','SALIDA'], true)) {
                throw new RuntimeException('Tipo inválido.');
            }

            $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $fh);
            if (!$dt) throw new RuntimeException('Fecha/hora inválida.');

            $fecha     = $dt->format('Y-m-d');
            $fechaHora = $dt->format('Y-m-d H:i:s');

            $st = $pdo->prepare("
                SELECT COUNT(*) FROM rrhh_marcaciones
                WHERE usuario_id = ? AND fecha = ? AND tipo = ? AND estado <> 'ANULADA'
            ");
            $st->execute([$uidManual, $fecha, $tipo]);
            if ((int)$st->fetchColumn() > 0) {
                throw new RuntimeException('Ese usuario ya tiene una marcación de ese tipo en esa fecha.');
            }

            $pdo->prepare("
                INSERT INTO rrhh_marcaciones
                (usuario_id, fecha, fecha_hora, tipo, origen, observacion, estado, editado_por_usuario_id)
                VALUES (?, ?, ?, ?, 'MANUAL_ADMIN', ?, 'VALIDA', ?)
            ")->execute([$uidManual, $fecha, $fechaHora, $tipo, $motivo, $uid]);

            $flashMsg = 'Asistencia creada manualmente.';
        }

        if ($action === 'edit') {
            $id     = (int)($_POST['id'] ?? 0);
            $tipo   = (string)($_POST['tipo'] ?? '');
            $fh     = (string)($_POST['fecha_hora'] ?? '');
            $motivo = trim((string)($_POST['motivo'] ?? ''));

            if ($id <= 0) throw new RuntimeException('Marcación inválida.');
            if ($motivo === '') throw new RuntimeException('Indique motivo del ajuste.');

            $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $fh);
            if (!$dt) throw new RuntimeException('Fecha/hora inválida.');

            $pdo->prepare("
                UPDATE rrhh_marcaciones
                SET tipo = ?, fecha_hora = ?, fecha = ?, motivo_ajuste = ?,
                    editado_por_usuario_id = ?, fecha_ajuste = NOW()
                WHERE id = ?
            ")->execute([$tipo, $dt->format('Y-m-d H:i:s'), $dt->format('Y-m-d'), $motivo, $uid, $id]);

            $flashMsg = 'Marcación corregida.';
        }

        if ($action === 'anular') {
            $id     = (int)($_POST['id'] ?? 0);
            $motivo = trim((string)($_POST['motivo'] ?? ''));
            if ($id <= 0 || $motivo === '') throw new RuntimeException('Datos incompletos.');

            $pdo->prepare("
                UPDATE rrhh_marcaciones
                SET estado = 'ANULADA', motivo_ajuste = ?,
                    editado_por_usuario_id = ?, fecha_ajuste = NOW()
                WHERE id = ?
            ")->execute([$motivo, $uid, $id]);

            $flashMsg = 'Marcación anulada.';
        }

        if ($action === 'eliminar') {
            if (!$esAdmin) throw new RuntimeException('Solo Administrador puede eliminar.');
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('ID inválido.');
            $pdo->prepare("DELETE FROM rrhh_marcaciones WHERE id = ?")->execute([$id]);
            $flashMsg = 'Marcación eliminada definitivamente.';
        }

    } catch (Throwable $e) {
        $flashMsg = $e->getMessage();
        $flashErr = true;
    }

    // 🔥 PATRÓN PRG: Guardamos en sesión y redirigimos SIEMPRE
    $_SESSION['rrhh_flash'] = $flashMsg;
    $_SESSION['rrhh_flash_err'] = $flashErr;
    header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
    exit;
}

// --- RECUPERAR MENSAJES FLASH ---
$flash = '';
$err   = false;
if (!empty($_SESSION['rrhh_flash'])) {
    $flash = (string)$_SESSION['rrhh_flash'];
    $err = (bool)($_SESSION['rrhh_flash_err'] ?? false);
    unset($_SESSION['rrhh_flash']);
    unset($_SESSION['rrhh_flash_err']);
}

$tab = (string)($_GET['tab'] ?? 'usuario');
if (!array_key_exists($tab, $puedeTab)) $tab = 'usuario';
if (empty($puedeTab[$tab])) {
    foreach ($puedeTab as $k => $ok) { if ($ok) { $tab = $k; break; } }
}

$hoy = new DateTimeImmutable('today');

if ($tab === 'usuario') {
    $desde = (string)($_GET['desde'] ?? $hoy->modify('monday this week')->format('Y-m-d'));
    $hasta = (string)($_GET['hasta'] ?? $hoy->modify('sunday this week')->format('Y-m-d'));
} else {
    $desde = (string)($_GET['fecha'] ?? $hoy->format('Y-m-d'));
    $hasta = $desde;
}

$usuarioQ = trim((string)($_GET['usuario_q'] ?? ''));
$pagina   = max(1, (int)($_GET['pagina'] ?? 1));
$porPag   = 50;
$offset   = ($pagina - 1) * $porPag;

$usuarios = $pdo->query("
    SELECT id_usuario, cedula, nombre, apellido, estado
    FROM usuarios_sistema
    WHERE estado = 'activo'
    ORDER BY apellido ASC, nombre ASC
")->fetchAll();

$where  = ["m.fecha BETWEEN ? AND ?"];
$params = [$desde, $hasta];

if ($tab === 'usuario') {
    $where[]  = "m.usuario_id = ?";
    $params[] = $uid;
} else {
    if (!$esSuper) {
        $where[]  = "m.usuario_id = ?";
        $params[] = $uid;
    } elseif ($usuarioQ !== '') {
        $where[] = "(u.cedula LIKE ? OR u.nombre LIKE ? OR u.apellido LIKE ?)";
        $like = '%' . $usuarioQ . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
    }
}

$whereSql = implode(' AND ', $where);

$totalDetalle = 0;
if ($tab === 'detalle') {
    $st = $pdo->prepare("
        SELECT COUNT(*) FROM rrhh_marcaciones m
        LEFT JOIN usuarios_sistema u ON u.id_usuario = m.usuario_id
        WHERE $whereSql
    ");
    $st->execute($params);
    $totalDetalle = (int)$st->fetchColumn();
}

// Consulta principal
$sql = "
    SELECT m.*, u.cedula, u.nombre, u.apellido,
           ub.nombre AS ubicacion_nombre
    FROM rrhh_marcaciones m
    LEFT JOIN usuarios_sistema u ON u.id_usuario = m.usuario_id
    LEFT JOIN rrhh_ubicaciones ub ON ub.id = m.ubicacion_id
    WHERE $whereSql
    ORDER BY m.fecha DESC, m.fecha_hora DESC, m.id DESC
";

// Justificaciones (Protegido con Try/Catch)
$justificacionesMap = [];
try {
    $stmtJ = $pdo->prepare("
        SELECT usuario_id, fecha_justificada, tipo_justificacion, observacion_ejecutivo, archivo_ruta 
        FROM rrhh_justificaciones 
        WHERE estado = 'APROBADO' AND fecha_justificada BETWEEN ? AND ?
    ");
    $stmtJ->execute([$desde, $hasta]);
    foreach ($stmtJ->fetchAll() as $j) {
        $justificacionesMap[$j['usuario_id']][$j['fecha_justificada']] = $j;
    }
} catch (Throwable $e) {
    $justificacionesMap = [];
}

if ($tab === 'detalle') {
    $sql .= " LIMIT $porPag OFFSET $offset";
}
$st = $pdo->prepare($sql);
$st->execute($params);
$marcaciones = $st->fetchAll();

$porUsuarioDia = [];
foreach ($marcaciones as $m) {
    $porUsuarioDia[(int)$m['usuario_id']][(string)$m['fecha']][] = $m;
}

$usuariosVisibles = [];
if ($tab === 'usuario') {
    foreach ($usuarios as $u) {
        if ((int)$u['id_usuario'] === $uid) { $usuariosVisibles[] = $u; break; }
    }
} elseif ($tab === 'empleados') {
    foreach ($usuarios as $u) {
        if ($usuarioQ !== ''
            && stripos((string)$u['cedula'], $usuarioQ) === false
            && stripos((string)$u['nombre'], $usuarioQ) === false
            && stripos((string)$u['apellido'], $usuarioQ) === false) continue;
        $usuariosVisibles[] = $u;
    }
}

$filasResumen = [];
if ($tab !== 'detalle') {
    for ($d = new DateTimeImmutable($desde), $end = new DateTimeImmutable($hasta); $d <= $end; $d = $d->modify('+1 day')) {
        $fdia = $d->format('Y-m-d');
        if ($tab === 'usuario' && $fdia > $hoy->format('Y-m-d')) continue;

        foreach ($usuariosVisibles as $u) {
            $uidLoop = (int)$u['id_usuario'];
            $marcas  = $porUsuarioDia[$uidLoop][$fdia] ?? [];
            $horario = rrhh_horario_del_dia($uidLoop, $fdia);
            $metrics = rrhh_dia_metrics($marcas, $horario);

            if ($tab === 'usuario' && !$marcas && !$horario) continue;
            if ($tab === 'empleados' && !$marcas && !$horario && $fdia > $hoy->format('Y-m-d')) continue;

            $permisoDia = null;
            try {
                if (function_exists('rrhh_ph_aplicable')) {
                    $permisoDia = rrhh_ph_aplicable($uidLoop, $fdia);
                }
            } catch (Throwable $e) { $permisoDia = null; }

            $justificacion = $justificacionesMap[$uidLoop][$fdia] ?? null;

            $atrasoFinal = $metrics['min_atraso'];
            if ($justificacion) {
                $atrasoFinal = 0;
            }

            $filasResumen[] = [
                'fecha'          => $fdia,
                'usuario'        => $u,
                'horario'        => $horario,
                'entrada'        => $metrics['entrada'],
                'salida'         => $metrics['salida'],
                'out_alm'        => $metrics['salida_almuerzo'],
                'in_alm'         => $metrics['regreso_almuerzo'],
                'trabajados'     => $metrics['min_trabajados'],
                'atraso'         => $atrasoFinal,
                'completo'       => $metrics['completo'],
                'cantidad'       => $metrics['cantidad'],
                'tiene_almuerzo' => $metrics['tiene_almuerzo'],
                'permiso'        => $permisoDia,
                'justificacion'  => $justificacion,
            ];
        }
    }
    usort($filasResumen, fn($a, $b) => strcmp($b['fecha'], $a['fecha']));
}

rrhh_header('Control de Marcaciones', 'Historial, corrección y anulación de marcaciones.', 'fa-user-clock');
?>

<style>
.cm-tabs { display: flex; gap: 4px; margin-bottom: 12px; border-bottom: 1px solid #dbe4ee; }
.cm-tab  { padding: 7px 12px; text-decoration: none; color: #607286; font-size: 11px;
           font-weight: 650; border-radius: 7px 7px 0 0; display: inline-flex; align-items: center; gap: 5px; }
.cm-tab.on { background: #eaf3fb; color: #0f6cbd; border: 1px solid #d6e4ef;
             border-bottom-color: #eaf3fb; margin-bottom: -1px; }
.cm-filter { display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-end; }
.cm-filter label { display: block; font-size: 10px; color: #7b8895; margin-bottom: 3px; }
.cm-filter input { height: 34px; padding: 0 8px; border: 1px solid #d7dfe6;
                   border-radius: 6px; font-size: 11px; }
.cm-lock { background: #f4f7f9 !important; color: #7b8895 !important; }
.cm-table td { padding: 6px 8px !important; font-size: 11px; }
.cm-table th { padding: 8px !important; font-size: 10px; text-transform: uppercase;
               letter-spacing: .04em; }
.cm-actions { display: flex; gap: 4px; justify-content: center; }
.cm-icon-btn { width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center;
               justify-content: center; border-radius: 6px; border: 1px solid #d7dfe6;
               background: #fff; color: #526b82; cursor: pointer; font-size: 11px; }
.cm-icon-btn:hover { background: #eaf3fb; border-color: #0f6cbd; }
.cm-icon-btn.danger { color: #a64d55; border-color: #f3d3d6; }
.cm-icon-btn.danger:hover { background: #fcf3f4; border-color: #a64d55; }
.cm-icon-btn:disabled { opacity: .4; cursor: not-allowed; }
.cm-modal { display: none; position: fixed; inset: 0; z-index: 5000; background: rgba(0,0,0,.35);
            align-items: center; justify-content: center; padding: 18px; }
.cm-modal.visible { display: flex; }
.cm-dialog { width: min(560px, 100%); background: #fff; border-radius: 10px; padding: 18px;
             max-height: 92vh; overflow-y: auto; }
.cm-dialog h3 { margin: 0 0 12px; font-size: 15px; color: #294c72; }
.cm-dialog label { display: block; font-size: 11px; color: #7b8895; margin: 8px 0 3px; }
.cm-dialog input, .cm-dialog select, .cm-dialog textarea {
    width: 100%; padding: 8px 10px; border: 1px solid #d7dfe6; border-radius: 6px; font-size: 12px;
}
.cm-dialog textarea { min-height: 70px; resize: vertical; }
.cm-dialog-foot { display: flex; justify-content: flex-end; gap: 8px; margin-top: 14px;
                  padding-top: 12px; border-top: 1px solid #e0e5e9; }
.cm-pagination { display: flex; gap: 4px; justify-content: center; margin-top: 12px; }
.cm-page-btn { min-width: 32px; height: 32px; padding: 0 9px; border: 1px solid #d7dfe6;
               border-radius: 6px; background: #fff; color: #465d73; font-size: 11px;
               font-weight: 700; text-decoration: none; display: inline-flex;
               align-items: center; justify-content: center; }
.cm-page-btn.active { background: #526b82; color: #fff; border-color: #526b82; }
.cm-atraso-ok    { color: #2f7d4a; font-weight: 700; }
.cm-atraso-bad   { color: #a64d55; font-weight: 700; }
.cm-horario      { font-size: 10.5px; color: #5f7182; }
.cm-tag-alm      { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 9px;
                   font-weight: 700; letter-spacing: .03em; margin-top: 3px; }
.cm-tag-alm.si   { background: #fff4e3; color: #a57d1a; }
.cm-tag-alm.no   { background: #eef2f6; color: #6c7c8d; }
.cm-observacion  { display: inline-flex; align-items: center; gap: 3px;
                   padding: 2px 7px; border-radius: 4px;
                   background: #eaf3fb; color: #0f6cbd;
                   font-weight: 700; white-space: nowrap;
                   font-size: 10px; }
.cm-justificado  { display: inline-flex; align-items: center; gap: 3px;
                   padding: 2px 7px; border-radius: 4px;
                   background: #dcfce7; color: #166534;
                   font-weight: 700; white-space: nowrap;
                   font-size: 10px; text-decoration: none;}
</style>

<div class="cm-tabs">
    <?php if ($puedeTab['usuario']): ?>
        <a class="cm-tab <?= $tab === 'usuario' ? 'on' : '' ?>" href="?tab=usuario">
            <i class="fas fa-user-clock"></i> Mi asistencia
        </a>
    <?php endif; ?>
    <?php if ($puedeTab['empleados']): ?>
        <a class="cm-tab <?= $tab === 'empleados' ? 'on' : '' ?>" href="?tab=empleados">
            <i class="fas fa-users"></i> Asistencia empleados
        </a>
    <?php endif; ?>
    <?php if ($puedeTab['detalle']): ?>
        <a class="cm-tab <?= $tab === 'detalle' ? 'on' : '' ?>" href="?tab=detalle">
            <i class="fas fa-list"></i> Detalle de timbrajes
        </a>
    <?php endif; ?>
    
    <!-- 🔥 NUEVA PESTAÑA DE DOCUMENTOS -->
    <a class="cm-tab" href="justificaciones.php">
        <i class="fas fa-file-medical"></i> Mis Documentos
    </a>
</div>

<?php if ($flash !== ''): ?>
    <div class="alert alert-<?= $err ? 'error' : 'exito' ?>">
        <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
        <?= h($flash) ?>
    </div>
<?php endif; ?>

<div class="ui-card" style="margin-bottom:12px">
    <form method="get" class="cm-filter">
        <input type="hidden" name="tab" value="<?= h($tab) ?>">

        <?php if ($tab === 'usuario'): ?>
            <div>
                <label>Desde</label>
                <input type="date" name="desde" value="<?= h($desde) ?>">
            </div>
            <div>
                <label>Hasta</label>
                <input type="date" name="hasta" value="<?= h($hasta) ?>">
            </div>
            <div style="flex:1;min-width:180px">
                <label>Usuario</label>
                <input class="cm-lock" value="<?= h(rrhh_usuario_nombre()) ?>" readonly style="width:100%">
            </div>
        <?php else: ?>
            <div>
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?= h($desde) ?>">
            </div>
            <?php if ($esSuper): ?>
            <div style="flex:1;min-width:200px">
                <label>Usuario</label>
                <input name="usuario_q" value="<?= h($usuarioQ) ?>"
                       placeholder="Cédula, nombre o apellido" style="width:100%">
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <button type="submit" class="ui-btn primary">
            <i class="fas fa-filter"></i> Aplicar
        </button>
        <a href="?" class="ui-btn secondary"><i class="fas fa-times"></i></a>

        <?php if ($puedeEditar && $puedeTab['detalle']): ?>
            <button type="button" class="ui-btn primary" style="margin-left:auto" onclick="abrirCrear()">
                <i class="fas fa-plus"></i> Marcación manual
            </button>
        <?php endif; ?>
    </form>
</div>

<?php if ($tab === 'usuario' && $puedeTab['usuario']): ?>
<div class="ui-card">
    <h2 style="margin:0 0 10px;font-size:14px;color:#294c72">
        <?= $desde === $hasta
            ? date('d/m/Y', strtotime($desde))
            : date('d/m/Y', strtotime($desde)) . ' al ' . date('d/m/Y', strtotime($hasta)) ?>
    </h2>
    <div style="overflow-x:auto">
        <table class="ui-table cm-table">
            <thead><tr>
                <th>Fecha</th>
                <th>Horario</th>
                <th style="text-align:center">Entrada</th>
                <th style="text-align:center">Sal. alm.</th>
                <th style="text-align:center">Regreso</th>
                <th style="text-align:center">Salida</th>
                <th style="text-align:center">Atraso</th>
                <th style="text-align:center">Observación</th>
                <th style="text-align:center">Horas</th>
                <th style="text-align:center">Estado</th>
            </tr></thead>
            <tbody>
            <?php if (!$filasResumen): ?>
                <tr><td colspan="10" style="text-align:center;padding:24px;color:#7b8895">
                    Sin registros en el período.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($filasResumen as $r):
                $hh = fn($dt) => $dt ? substr($dt, 11, 5) : '—';
                $h = $r['horario'];
                $sinAlm = $h && array_key_exists('tiene_almuerzo', $h) && (int)$h['tiene_almuerzo'] === 0;
                $horarioTxt = $h
                    ? (string)($h['nombre'] ?? 'Sin nombre') . ' · '
                      . substr((string)$h['hora_entrada'], 0, 5) . ' a '
                      . substr((string)$h['hora_salida'], 0, 5)
                      . ($sinAlm ? ' · Sin almuerzo' : '')
                    : 'Sin horario';
                $permisoDia = $r['permiso'] ?? null;
                $just = $r['justificacion'] ?? null;
            ?>
                <tr>
                    <td><?= h($r['fecha']) ?></td>
                    <td class="cm-horario"><?= h($horarioTxt) ?></td>
                    <td style="text-align:center"><?= h($hh($r['entrada'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['out_alm'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['in_alm'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['salida'])) ?></td>
                    <td style="text-align:center" class="<?= (int)$r['atraso'] > 0 ? 'cm-atraso-bad' : 'cm-atraso-ok' ?>">
                        <?= (int)$r['atraso'] ?> min
                    </td>
                    <td style="text-align:center">
                        <?php if ($just): ?>
                            <a href="uploads/justificaciones/<?= h($just['archivo_ruta'] ?? '#') ?>" target="_blank" class="cm-justificado" title="<?= h($just['observacion_ejecutivo'] ?? '') ?>">
                                <i class="fas fa-check-circle"></i> <?= h($just['tipo_justificacion']) ?>
                            </a>
                        <?php elseif ($permisoDia): ?>
                            <span class="cm-observacion">
                                <i class="fas fa-clock-rotate-left"></i>
                                <?= h(rrhh_ph_descripcion($permisoDia)) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:#c8d1da">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center"><?= h(rrhh_fmt_minutos($r['trabajados'])) ?></td>
                    <td style="text-align:center"><?= $r['completo'] ? 'COMPLETO' : 'INCOMPLETO' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($tab === 'empleados' && $puedeTab['empleados']): ?>
<div class="ui-card">
    <h2 style="margin:0 0 10px;font-size:14px;color:#294c72">
        Asistencia empleados · <?= date('d/m/Y', strtotime($desde)) ?>
    </h2>
    <div style="overflow-x:auto">
        <table class="ui-table cm-table">
            <thead><tr>
                <th>Usuario</th>
                <th>Horario</th>
                <th style="text-align:center">Entrada</th>
                <th style="text-align:center">Sal. alm.</th>
                <th style="text-align:center">Regreso</th>
                <th style="text-align:center">Salida</th>
                <th style="text-align:center">Atraso</th>
                <th style="text-align:center">Observación</th>
                <th style="text-align:center">Horas</th>
                <th style="text-align:center">Estado</th>
            </tr></thead>
            <tbody>
            <?php if (!$filasResumen): ?>
                <tr><td colspan="10" style="text-align:center;padding:24px;color:#7b8895">
                    Sin registros para la fecha seleccionada.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($filasResumen as $r):
                $u = $r['usuario'];
                $hh = fn($dt) => $dt ? substr($dt, 11, 5) : '—';
                $h = $r['horario'];
                $sinAlm = $h && array_key_exists('tiene_almuerzo', $h) && (int)$h['tiene_almuerzo'] === 0;
                $horarioTxt = $h
                    ? (string)($h['nombre'] ?? 'Sin nombre') . ' · '
                      . substr((string)$h['hora_entrada'], 0, 5) . ' a '
                      . substr((string)$h['hora_salida'], 0, 5)
                      . ($sinAlm ? ' · Sin almuerzo' : '')
                    : 'Sin horario';
                $permisoDia = $r['permiso'] ?? null;
                $just = $r['justificacion'] ?? null;
            ?>
                <tr>
                    <td>
                        <strong><?= h(trim($u['nombre'] . ' ' . $u['apellido'])) ?></strong><br>
                        <span style="color:#7b8895;font-size:10px"><?= h($u['cedula']) ?></span>
                    </td>
                    <td class="cm-horario"><?= h($horarioTxt) ?></td>
                    <td style="text-align:center"><?= h($hh($r['entrada'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['out_alm'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['in_alm'])) ?></td>
                    <td style="text-align:center"><?= h($hh($r['salida'])) ?></td>
                    <td style="text-align:center" class="<?= (int)$r['atraso'] > 0 ? 'cm-atraso-bad' : 'cm-atraso-ok' ?>">
                        <?= (int)$r['atraso'] ?> min
                    </td>
                    <td style="text-align:center">
                        <?php if ($just): ?>
                            <a href="uploads/justificaciones/<?= h($just['archivo_ruta'] ?? '#') ?>" target="_blank" class="cm-justificado" title="<?= h($just['observacion_ejecutivo'] ?? '') ?>">
                                <i class="fas fa-check-circle"></i> <?= h($just['tipo_justificacion']) ?>
                            </a>
                        <?php elseif ($permisoDia): ?>
                            <span class="cm-observacion">
                                <i class="fas fa-clock-rotate-left"></i>
                                <?= h(rrhh_ph_descripcion($permisoDia)) ?>
                            </span>
                        <?php else: ?>
                            <span style="color:#c8d1da">—</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center"><?= h(rrhh_fmt_minutos($r['trabajados'])) ?></td>
                    <td style="text-align:center"><?= $r['completo'] ? 'COMPLETO' : 'INCOMPLETO' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php elseif ($tab === 'detalle' && $puedeTab['detalle']): ?>
<div class="ui-card">
    <h2 style="margin:0 0 10px;font-size:14px;color:#294c72">
        Timbrajes · <?= date('d/m/Y', strtotime($desde)) ?>
    </h2>
    <div style="overflow-x:auto">
        <table class="ui-table cm-table">
            <thead><tr>
                <th>Usuario</th><th>Ubicación</th>
                <th style="text-align:center">Tipo</th>
                <th style="text-align:center">Hora</th>
                <th style="text-align:center">Origen</th>
                <th style="text-align:center">Geocerca</th>
                <th style="text-align:center">Estado</th>
                <?php if ($puedeEditar): ?><th style="text-align:center">Acciones</th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php if (!$marcaciones): ?>
                <tr><td colspan="<?= $puedeEditar ? 8 : 7 ?>" style="text-align:center;padding:24px;color:#7b8895">
                    Sin timbrajes.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($marcaciones as $m):
                $anulada = strtoupper((string)$m['estado']) === 'ANULADA';
                $nombre  = trim(($m['nombre'] ?? '') . ' ' . ($m['apellido'] ?? ''));
            ?>
                <tr style="<?= $anulada ? 'opacity:.55' : '' ?>">
                    <td><?= h($nombre) ?></td>
                    <td><?= h($m['ubicacion_nombre'] ?? '—') ?></td>
                    <td style="text-align:center"><?= h($m['tipo']) ?></td>
                    <td style="text-align:center"><?= h(substr((string)$m['fecha_hora'], 11, 8)) ?></td>
                    <td style="text-align:center"><?= h($m['origen']) ?></td>
                    <td style="text-align:center">
                        <?= $m['distancia_oficina_metros'] !== null
                            ? h(number_format((float)$m['distancia_oficina_metros'], 1, ',', '.') . ' m')
                            : '—' ?>
                    </td>
                    <td style="text-align:center"><?= $anulada ? 'ANULADA' : 'VÁLIDA' ?></td>
                    <?php if ($puedeEditar): ?>
                    <td>
                        <div class="cm-actions">
                            <button type="button" class="cm-icon-btn" <?= $anulada ? 'disabled' : '' ?>
                                    onclick='editarMarca(<?= json_encode([
                                        "id" => (int)$m["id"],
                                        "nombre" => $nombre,
                                        "tipo" => (string)$m["tipo"],
                                        "fecha_hora" => str_replace(" ", "T", substr((string)$m["fecha_hora"], 0, 16))
                                    ], JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Corregir">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button type="button" class="cm-icon-btn danger" <?= $anulada ? 'disabled' : '' ?>
                                    onclick='anularMarca(<?= json_encode([
                                        "id" => (int)$m["id"],
                                        "nombre" => $nombre,
                                        "tipo" => (string)$m["tipo"],
                                        "fecha_hora" => (string)$m["fecha_hora"]
                                    ], JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Anular">
                                <i class="fas fa-ban"></i>
                            </button>
                            <?php if ($esAdmin): ?>
                            <button type="button" class="cm-icon-btn danger"
                                    onclick='eliminarMarca(<?= json_encode([
                                        "id" => (int)$m["id"],
                                        "nombre" => $nombre,
                                        "tipo" => (string)$m["tipo"],
                                        "fecha_hora" => (string)$m["fecha_hora"]
                                    ], JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Eliminar definitivamente">
                                <i class="fas fa-trash-can"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalDetalle > $porPag):
        $totalPag = max(1, (int)ceil($totalDetalle / $porPag));
        $qb = ['tab' => 'detalle', 'fecha' => $desde, 'usuario_q' => $usuarioQ];
    ?>
        <div class="cm-pagination">
            <?php if ($pagina > 1): $qb['pagina'] = $pagina - 1; ?>
                <a class="cm-page-btn" href="?<?= http_build_query($qb) ?>"><i class="fas fa-chevron-left"></i></a>
            <?php endif; ?>
            <?php
            $ini = max(1, $pagina - 2);
            $fin = min($totalPag, $pagina + 2);
            for ($p = $ini; $p <= $fin; $p++):
                $qb['pagina'] = $p;
            ?>
                <a class="cm-page-btn <?= $p === $pagina ? 'active' : '' ?>"
                   href="?<?= http_build_query($qb) ?>"><?= $p ?></a>
            <?php endfor; ?>
            <?php if ($pagina < $totalPag): $qb['pagina'] = $pagina + 1; ?>
                <a class="cm-page-btn" href="?<?= http_build_query($qb) ?>"><i class="fas fa-chevron-right"></i></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php else: ?>
    <div class="ui-card" style="padding:40px;text-align:center;color:#7b8895">
        <i class="fas fa-lock" style="font-size:32px;display:block;margin-bottom:12px;color:#c8d1da"></i>
        <p>No tenés permiso para acceder a esta sección.</p>
    </div>
<?php endif; ?>

<?php if ($puedeEditar && $puedeTab['detalle']): ?>
<div id="mCrear" class="cm-modal">
    <form method="post" class="cm-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="crear_asistencia">
        <h3>Crear marcación manual</h3>

        <label>Usuario</label>
        <select name="usuario_id" required>
            <option value="">Seleccione...</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= (int)$u['id_usuario'] ?>">
                    <?= h($u['cedula'] . ' · ' . $u['nombre'] . ' ' . $u['apellido']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tipo</label>
        <select name="tipo" required>
            <option value="ENTRADA">Entrada</option>
            <option value="SALIDA_ALMUERZO">Salida almuerzo</option>
            <option value="REGRESO_ALMUERZO">Regreso almuerzo</option>
            <option value="SALIDA">Salida</option>
        </select>

        <label>Fecha/hora</label>
        <input type="datetime-local" name="fecha_hora" value="<?= date('Y-m-d\TH:i') ?>" required>

        <label>Motivo</label>
        <textarea name="motivo" required
                  placeholder="Ej.: imposibilidad temporal de reconocimiento facial"></textarea>

        <div class="cm-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal('mCrear')">Cancelar</button>
            <button class="ui-btn primary"><i class="fas fa-save"></i> Crear</button>
        </div>
    </form>
</div>

<div id="mEditar" class="cm-modal">
    <form method="post" class="cm-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" id="edId">
        <h3>Corregir marcación</h3>

        <label>Usuario</label>
        <input id="edNombre" readonly class="cm-lock">

        <label>Tipo</label>
        <select name="tipo" id="edTipo" required>
            <option value="ENTRADA">Entrada</option>
            <option value="SALIDA_ALMUERZO">Salida almuerzo</option>
            <option value="REGRESO_ALMUERZO">Regreso almuerzo</option>
            <option value="SALIDA">Salida</option>
        </select>

        <label>Fecha/hora</label>
        <input type="datetime-local" name="fecha_hora" id="edFecha" required>

        <label>Motivo</label>
        <textarea name="motivo" required></textarea>

        <div class="cm-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal('mEditar')">Cancelar</button>
            <button class="ui-btn primary"><i class="fas fa-save"></i> Guardar</button>
        </div>
    </form>
</div>

<div id="mAnular" class="cm-modal">
    <form method="post" class="cm-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="anular">
        <input type="hidden" name="id" id="anId">
        <h3>Anular marcación</h3>

        <label>Usuario</label>
        <input id="anInfo" readonly class="cm-lock">

        <label>Motivo</label>
        <textarea name="motivo" required></textarea>

        <div class="cm-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal('mAnular')">Cancelar</button>
            <button class="ui-btn primary"><i class="fas fa-ban"></i> Anular</button>
        </div>
    </form>
</div>

<?php if ($esAdmin): ?>
<div id="mEliminar" class="cm-modal">
    <form method="post" class="cm-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="eliminar">
        <input type="hidden" name="id" id="elId">
        <h3>Eliminar marcación definitivamente</h3>

        <label>Usuario</label>
        <input id="elInfo" readonly class="cm-lock">

        <p style="font-size:11px;color:#7b8895;margin:10px 0">
            Esta acción no se puede deshacer.
        </p>

        <div class="cm-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal('mEliminar')">Cancelar</button>
            <button class="ui-btn primary" style="background:#a64d55;border-color:#a64d55">
                <i class="fas fa-trash-can"></i> Eliminar
            </button>
        </div>
    </form>
</div>
<?php endif; ?>
<?php endif; ?>

<script>
function abrirModal(id){ document.getElementById(id).classList.add('visible'); }
function cerrarModal(id){ document.getElementById(id).classList.remove('visible'); }

<?php if ($puedeEditar && $puedeTab['detalle']): ?>
function abrirCrear(){ abrirModal('mCrear'); }

function editarMarca(d){
    document.getElementById('edId').value = d.id;
    document.getElementById('edNombre').value = d.nombre;
    document.getElementById('edTipo').value = d.tipo;
    document.getElementById('edFecha').value = d.fecha_hora;
    abrirModal('mEditar');
}

function anularMarca(d){
    document.getElementById('anId').value = d.id;
    document.getElementById('anInfo').value = d.nombre + ' · ' + d.tipo + ' · ' + d.fecha_hora;
    abrirModal('mAnular');
}
<?php if ($esAdmin): ?>
function eliminarMarca(d){
    document.getElementById('elId').value = d.id;
    document.getElementById('elInfo').value = d.nombre + ' · ' + d.tipo + ' · ' + d.fecha_hora;
    abrirModal('mEliminar');
}
<?php endif; ?>
<?php endif; ?>

document.querySelectorAll('.cm-modal').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('visible'); });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.cm-modal.visible').forEach(m => m.classList.remove('visible'));
    }
});
</script>

<?php rrhh_footer(); ?>