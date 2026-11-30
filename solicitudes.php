<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Solicitudes RRHH
 * Ubicación: /rem_system/modules/RRHH1/solicitudes.php
 * Bandeja de aprobación de vacaciones, permisos y justificaciones.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

rrhh_exigir('rrhh.solicitudes');

$pdo       = rrhh_db();
$uid       = rrhh_usuario_id();
$esAdmin   = rrhh_puede('rrhh.configurar');
$supervisor = rrhh_puede('rrhh.aprobar_solicitudes');
$csrf      = rrhh_csrf();
$flash     = '';
$err       = false;

/* ═══════════════════════════════════════════════════════
   ACCIONES POST
   ═══════════════════════════════════════════════════════ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        rrhh_check_csrf();
        $action = (string)($_POST['action'] ?? '');

        // ─── Crear solicitud (el propio usuario) ───
        if ($action === 'create') {
            $empId   = (int)($_POST['usuario_id'] ?? $uid);
            $tipoUi  = (string)($_POST['tipo'] ?? '');
            $desde   = (string)($_POST['fecha_desde'] ?? '');
            $hasta   = (string)($_POST['fecha_hasta'] ?? $desde);
            $motivo  = trim((string)($_POST['motivo'] ?? ''));

            if ($empId <= 0) throw new RuntimeException('Usuario inválido.');
            if ($desde === '' || $motivo === '') throw new RuntimeException('Complete fecha y motivo.');
            if ($hasta === '') $hasta = $desde;

            if ($tipoUi === 'PERMISO') {
                $tipo = 'PERMISO';
            } elseif ($tipoUi === 'JUSTIFICACION') {
                $tipo = 'JUSTIFICACION_ASISTENCIA';
            } else {
                $tipo = 'PERMISO';
            }

            $pdo->prepare("
                INSERT INTO rrhh_solicitudes
                (usuario_id, tipo, fecha_desde, fecha_hasta, dias_solicitados, motivo)
                VALUES (?, ?, ?, ?, 0, ?)
            ")->execute([$empId, $tipo, $desde, $hasta, $motivo]);

            $flash = 'Solicitud enviada.';
        }

        // ─── Resolver (aprobar/rechazar) ───
        if ($action === 'resolve') {
            if (!$supervisor) throw new RuntimeException('No tiene permiso para aprobar solicitudes.');

            $id         = (int)($_POST['id'] ?? 0);
            $accion     = (string)($_POST['resolver'] ?? '');
            $comentario = trim((string)($_POST['comentario'] ?? ''));

            if ($id <= 0) throw new RuntimeException('Solicitud inválida.');

            if ($accion === 'APROBAR') {
                $estado = 'APROBADO';
            } elseif ($accion === 'RECHAZAR') {
                $estado = 'RECHAZADO';
            } else {
                throw new RuntimeException('Acción inválida.');
            }

            $pdo->beginTransaction();

            $st = $pdo->prepare("SELECT * FROM rrhh_solicitudes WHERE id = ? FOR UPDATE");
            $st->execute([$id]);
            $sol = $st->fetch();
            if (!$sol) throw new RuntimeException('Solicitud no encontrada.');
            if ((string)$sol['estado'] !== 'PENDIENTE') {
                throw new RuntimeException('La solicitud ya fue procesada.');
            }

            // Actualizar estado
            $pdo->prepare("
                UPDATE rrhh_solicitudes
                SET estado = ?,
                    resuelto_por_usuario_id = ?,
                    resuelto_en = NOW(),
                    comentario_aprobador = ?
                WHERE id = ?
            ")->execute([$estado, $uid, $comentario, $id]);

            // Si se aprueba una solicitud que consume vacaciones
            if ($accion === 'APROBAR') {
                $dias  = (float)($sol['dias_solicitados'] ?? 0);
                $tipoS = (string)($sol['tipo'] ?? '');
                $empId = (int)$sol['usuario_id'];

                $consumeVacaciones = ($tipoS === 'VACACIONES') || ($tipoS === 'PERMISO' && $dias > 0);

                if ($consumeVacaciones && $dias > 0) {
                    // No duplicar movimiento
                    $stChk = $pdo->prepare("SELECT id FROM rrhh_vacaciones_movimientos WHERE solicitud_id = ? LIMIT 1");
                    $stChk->execute([$id]);
                    $ya = (bool)$stChk->fetchColumn();

                    if (!$ya) {
                        $detalle = ($tipoS === 'PERMISO'
                            ? 'Permiso con cargo a vacaciones'
                            : 'Vacaciones aprobadas') . ' · solicitud #' . $id;

                        $pdo->prepare("
                            INSERT INTO rrhh_vacaciones_movimientos
                            (usuario_id, fecha, tipo, dias, solicitud_id, detalle)
                            VALUES (?, CURDATE(), 'USO', ?, ?, ?)
                        ")->execute([$empId, -abs($dias), $id, $detalle]);

                        // Recalcular saldo cacheado
                        $stBal = $pdo->prepare("
                            SELECT COALESCE(SUM(dias), 0)
                            FROM rrhh_vacaciones_movimientos
                            WHERE usuario_id = ?
                        ");
                        $stBal->execute([$empId]);
                        $saldo = (float)$stBal->fetchColumn();

                        $pdo->prepare("
                            UPDATE usuarios_sistema
                            SET dias_vacaciones_acumulados = ?
                            WHERE id_usuario = ?
                        ")->execute([$saldo, $empId]);
                    }
                }
            }

            $pdo->commit();
            $flash = 'Solicitud ' . strtolower($estado) . '.';
        }

        if ($flash !== '') {
            $_SESSION['rrhh_flash'] = $flash;
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

    } catch (Throwable $e) {
        if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
        $flash = $e->getMessage();
        $err   = true;
    }
}

if (!empty($_SESSION['rrhh_flash'])) {
    $flash = (string)$_SESSION['rrhh_flash'];
    unset($_SESSION['rrhh_flash']);
}

/* ═══════════════════════════════════════════════════════
   DATOS DEL USUARIO ACTUAL
   ═══════════════════════════════════════════════════════ */

$st = $pdo->prepare("
    SELECT id_usuario, cedula, nombre, apellido
    FROM usuarios_sistema
    WHERE id_usuario = ? LIMIT 1
");
$st->execute([$uid]);
$yo = $st->fetch() ?: null;

/* ═══════════════════════════════════════════════════════
   FILTROS Y CONSULTAS
   ═══════════════════════════════════════════════════════ */

$estadoFiltro = (string)($_GET['estado'] ?? 'PENDIENTE');
$tipoFiltro   = (string)($_GET['tipo'] ?? 'TODOS');

if (!in_array($estadoFiltro, ['PENDIENTE','APROBADO','RECHAZADO','TODOS'], true)) {
    $estadoFiltro = 'PENDIENTE';
}
if (!in_array($tipoFiltro, ['VACACIONES','PERMISO','JUSTIFICACION_ASISTENCIA','TODOS'], true)) {
    $tipoFiltro = 'TODOS';
}

$where  = [];
$params = [];

if (!$supervisor) {
    $where[]  = "s.usuario_id = ?";
    $params[] = $uid;
}
if ($estadoFiltro !== 'TODOS') {
    $where[]  = "s.estado = ?";
    $params[] = $estadoFiltro;
}
if ($tipoFiltro !== 'TODOS') {
    $where[]  = "s.tipo = ?";
    $params[] = $tipoFiltro;
}

$sql = "
    SELECT s.*, u.cedula, u.nombre, u.apellido,
           r.nombre AS resuelto_nombre, r.apellido AS resuelto_apellido
    FROM rrhh_solicitudes s
    INNER JOIN usuarios_sistema u ON u.id_usuario = s.usuario_id
    LEFT JOIN usuarios_sistema r ON r.id_usuario = s.resuelto_por_usuario_id
";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY CASE WHEN s.estado = 'PENDIENTE' THEN 0 ELSE 1 END, s.id DESC";

$st = $pdo->prepare($sql);
$st->execute($params);
$solicitudes = $st->fetchAll();

// Contadores de la bandeja del supervisor
$pendientesCount = 0;
if ($supervisor) {
    $pendientesCount = (int)$pdo->query("
        SELECT COUNT(*) FROM rrhh_solicitudes WHERE estado = 'PENDIENTE'
    ")->fetchColumn();
}

rrhh_header('Solicitudes RRHH',
    $supervisor ? 'Bandeja de aprobación y seguimiento.' : 'Permisos y justificaciones personales.',
    'fa-file-alt');
?>

<style>
.sol-fixed-user { display: flex; align-items: flex-end; gap: 10px; margin-bottom: 12px; }
.sol-fixed-user label { display: block; font-size: 10px; color: #7b8895; margin-bottom: 3px; }
.sol-fixed-user input { max-width: 220px; background: #f4f6f8 !important; color: #687582 !important; }
.sol-lock { font-size: 11px; color: #77838f; padding-bottom: 7px; }

.sol-action { display: flex; align-items: center; gap: 4px; flex-wrap: nowrap; }
.sol-action input { min-width: 130px; max-width: 180px; height: 30px;
                    padding: 0 8px; border: 1px solid #d7dfe6; border-radius: 5px; font-size: 11px; }
.sol-action button { min-width: 30px; height: 30px; padding: 0 8px; border-radius: 5px;
                     border: 1px solid #d7dfe6; background: #fff; cursor: pointer; font-size: 11px; }
.sol-action button.ok:hover { background: #e6f4ec; border-color: #2f7d4a; color: #2f7d4a; }
.sol-action button.no:hover { background: #fcf3f4; border-color: #a64d55; color: #a64d55; }

.sol-badge { padding: 3px 8px; border-radius: 5px; font-size: 10px; font-weight: 700; }
.sol-badge.pend { background: #fdf3e3; color: #a57d1a; }
.sol-badge.ok   { background: #e6f4ec; color: #2f7d4a; }
.sol-badge.rej  { background: #fcf3f4; color: #a64d55; }

.sol-table td { padding: 7px 8px !important; font-size: 11px; vertical-align: middle; }
.sol-table th { padding: 8px !important; font-size: 10px; text-transform: uppercase; letter-spacing: .04em; }
</style>

<?php if ($flash !== ''): ?>
    <div class="alert alert-<?= $err ? 'error' : 'exito' ?>">
        <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
        <?= h($flash) ?>
    </div>
<?php endif; ?>

<!-- Datos del usuario actual -->
<?php if (!$esAdmin && $yo): ?>
<div class="ui-card">
    <div class="sol-fixed-user">
        <div>
            <label>Cédula</label>
            <input class="ui-input" type="text" value="<?= h($yo['cedula']) ?>" readonly>
        </div>
        <div class="sol-lock">
            <i class="fas fa-lock"></i> Usuario de la sesión
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Formulario nueva solicitud -->
<?php if (!$supervisor): ?>
<div class="ui-card">
    <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Nueva solicitud</h2>
    <form method="post" style="display:grid;grid-template-columns:1fr 1fr 1fr 2fr auto;gap:10px;align-items:flex-end">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="create">

        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Tipo</label>
            <select name="tipo" style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
                <option value="PERMISO">Permiso</option>
                <option value="JUSTIFICACION">Justificación de asistencia</option>
            </select>
        </div>

        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Desde</label>
            <input type="date" name="fecha_desde" required
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
        </div>

        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Hasta</label>
            <input type="date" name="fecha_hasta"
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
        </div>

        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Motivo</label>
            <input type="text" name="motivo" required
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
        </div>

        <button class="ui-btn primary"><i class="fas fa-paper-plane"></i> Enviar</button>
    </form>
</div>
<?php endif; ?>

<!-- Filtros -->
<div class="ui-card" style="margin-bottom:12px">
    <form method="get" style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap">
        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Estado</label>
            <select name="estado" style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
                <option value="PENDIENTE" <?= $estadoFiltro === 'PENDIENTE' ? 'selected' : '' ?>>Pendientes</option>
                <option value="APROBADO"  <?= $estadoFiltro === 'APROBADO'  ? 'selected' : '' ?>>Aprobadas</option>
                <option value="RECHAZADO" <?= $estadoFiltro === 'RECHAZADO' ? 'selected' : '' ?>>Rechazadas</option>
                <option value="TODOS"     <?= $estadoFiltro === 'TODOS'     ? 'selected' : '' ?>>Todas</option>
            </select>
        </div>
        <div>
            <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Tipo</label>
            <select name="tipo" style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
                <option value="TODOS"     <?= $tipoFiltro === 'TODOS'     ? 'selected' : '' ?>>Todos</option>
                <option value="VACACIONES" <?= $tipoFiltro === 'VACACIONES' ? 'selected' : '' ?>>Vacaciones</option>
                <option value="PERMISO"   <?= $tipoFiltro === 'PERMISO'   ? 'selected' : '' ?>>Permisos</option>
                <option value="JUSTIFICACION_ASISTENCIA" <?= $tipoFiltro === 'JUSTIFICACION_ASISTENCIA' ? 'selected' : '' ?>>Justificaciones</option>
            </select>
        </div>
        <button class="ui-btn primary"><i class="fas fa-filter"></i> Filtrar</button>
        <a class="ui-btn secondary" href="?">Limpiar</a>

        <?php if ($supervisor && $pendientesCount > 0): ?>
            <div style="margin-left:auto;padding:6px 12px;background:#fdf3e3;border:1px solid #f0dfb5;border-radius:6px;font-size:11px;color:#a57d1a">
                <i class="fas fa-bell"></i>
                <strong><?= $pendientesCount ?></strong> pendiente<?= $pendientesCount > 1 ? 's' : '' ?>
            </div>
        <?php endif; ?>
    </form>
</div>

<!-- Bandeja -->
<div class="ui-card">
    <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Bandeja de solicitudes</h2>
    <div style="overflow-x:auto">
        <table class="ui-table sol-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empleado</th>
                    <th>Tipo</th>
                    <th style="text-align:center">Desde</th>
                    <th style="text-align:center">Hasta</th>
                    <th style="text-align:center">Días</th>
                    <th>Motivo</th>
                    <th style="text-align:center">Estado</th>
                    <?php if ($supervisor): ?><th style="text-align:center">Resolver</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
            <?php if (!$solicitudes): ?>
                <tr><td colspan="<?= $supervisor ? 9 : 8 ?>" style="text-align:center;padding:24px;color:#7b8895">
                    No hay solicitudes que coincidan con el filtro.
                </td></tr>
            <?php endif; ?>
            <?php foreach ($solicitudes as $s):
                $estado = (string)$s['estado'];
                $badgeCls = $estado === 'PENDIENTE' ? 'pend' : ($estado === 'APROBADO' ? 'ok' : 'rej');
                $badgeTxt = $estado === 'PENDIENTE' ? 'PENDIENTE' : ($estado === 'APROBADO' ? 'APROBADA' : 'RECHAZADA');
            ?>
                <tr>
                    <td><strong>#<?= (int)$s['id'] ?></strong></td>
                    <td>
                        <strong><?= h(trim($s['nombre'] . ' ' . $s['apellido'])) ?></strong><br>
                        <span style="color:#7b8895;font-size:10px"><?= h($s['cedula']) ?></span>
                    </td>
                    <td><?= h($s['tipo']) ?></td>
                    <td style="text-align:center"><?= h($s['fecha_desde']) ?></td>
                    <td style="text-align:center"><?= h($s['fecha_hasta']) ?></td>
                    <td style="text-align:center">
                        <?= ((float)$s['dias_solicitados'] > 0)
                            ? number_format((float)$s['dias_solicitados'], 2, ',', '.')
                            : '—' ?>
                    </td>
                    <td style="font-size:10px;color:#7b8895;max-width:220px"><?= h($s['motivo']) ?></td>
                    <td style="text-align:center">
                        <span class="sol-badge <?= $badgeCls ?>"><?= $badgeTxt ?></span>
                        <?php if ($estado !== 'PENDIENTE' && $s['resuelto_nombre']): ?>
                            <br><span style="font-size:9px;color:#a0aab5">
                                por <?= h(trim($s['resuelto_nombre'] . ' ' . $s['resuelto_apellido'])) ?>
                            </span>
                        <?php endif; ?>
                    </td>
                    <?php if ($supervisor): ?>
                    <td>
                        <?php if ($estado === 'PENDIENTE'): ?>
                            <form method="post" class="sol-action">
                                <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                                <input type="hidden" name="action" value="resolve">
                                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                <input name="comentario" placeholder="Comentario (opcional)">
                                <button name="resolver" value="APROBAR" class="ok" title="Aprobar">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button name="resolver" value="RECHAZAR" class="no" title="Rechazar">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <span style="color:#a0aab5">—</span>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php rrhh_footer(); ?>