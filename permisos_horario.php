<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Permisos de Horario
 * Ubicación: /rem_system/modules/RRHH1/permisos_horario.php
 * v1.1: Restringido a solicitudes de ENTRADA o SALIDA (se eliminó AMBOS)
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';
require_once __DIR__ . '/_permisos_horario_helpers.php';

rrhh_exigir('rrhh.permisos');

$pdo     = rrhh_db();
$uid     = rrhh_usuario_id();
$puedeSolicitar = rrhh_puede('rrhh.permisos.solicitar');
$puedeAprobar   = rrhh_puede('rrhh.permisos.aprobar');
$csrf    = rrhh_csrf();
$flash   = '';
$err     = false;

// ═══════════════════════════════════════════════════════
// POST: crear / cancelar / aprobar / rechazar
// ═══════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        rrhh_check_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'crear') {
            if (!$puedeSolicitar) throw new RuntimeException('Sin permiso para solicitar.');
            $fecha   = (string)($_POST['fecha'] ?? '');
            $tipo    = strtoupper((string)($_POST['tipo'] ?? ''));
            $he      = trim((string)($_POST['hora_entrada'] ?? ''));
            $hs      = trim((string)($_POST['hora_salida'] ?? ''));
            $motivo  = trim((string)($_POST['motivo'] ?? ''));
            $detalle = trim((string)($_POST['detalle'] ?? ''));

            if ($motivo === '') throw new RuntimeException('El motivo es obligatorio.');

            $r = rrhh_ph_crear(
                $uid, $fecha, $tipo,
                $tipo === 'ENTRADA' ? $he : null,
                $tipo === 'SALIDA'  ? $hs : null,
                $motivo, $detalle
            );
            if (!$r['ok']) throw new RuntimeException($r['error']);
            $flash = 'Solicitud enviada. Queda pendiente de aprobación por Jefatura.';
        }

        if ($action === 'cancelar') {
            $id = (int)($_POST['id'] ?? 0);
            $r = rrhh_ph_cancelar($id, $uid);
            if (!$r['ok']) throw new RuntimeException($r['error']);
            $flash = 'Solicitud cancelada.';
        }

        if ($action === 'aprobar') {
            if (!$puedeAprobar) throw new RuntimeException('Sin permiso para aprobar.');
            $id = (int)($_POST['id'] ?? 0);
            $com = trim((string)($_POST['comentario'] ?? ''));
            $r = rrhh_ph_aprobar($id, $uid, $com);
            if (!$r['ok']) throw new RuntimeException($r['error']);
            $flash = 'Solicitud aprobada.';
        }

        if ($action === 'rechazar') {
            if (!$puedeAprobar) throw new RuntimeException('Sin permiso para rechazar.');
            $id  = (int)($_POST['id'] ?? 0);
            $mot = trim((string)($_POST['motivo'] ?? ''));
            $r = rrhh_ph_rechazar($id, $uid, $mot);
            if (!$r['ok']) throw new RuntimeException($r['error']);
            $flash = 'Solicitud rechazada.';
        }

        if ($flash !== '') {
            $_SESSION['rrhh_flash'] = $flash;
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    } catch (Throwable $e) {
        $flash = $e->getMessage();
        $err   = true;
    }
}

if (!empty($_SESSION['rrhh_flash'])) {
    $flash = (string)$_SESSION['rrhh_flash'];
    unset($_SESSION['rrhh_flash']);
}

// ═══════════════════════════════════════════════════════
// TABS
// ═══════════════════════════════════════════════════════
$tabs_disponibles = [];
if ($puedeSolicitar) $tabs_disponibles['mios']     = 'Mis permisos';
if ($puedeAprobar)   $tabs_disponibles['aprobar']  = 'Aprobar / Rechazar';

if (!$tabs_disponibles) {
    rrhh_exigir('rrhh.permisos.solicitar');
}
$tab = (string)($_GET['tab'] ?? '');
if (!array_key_exists($tab, $tabs_disponibles)) {
    $tab = array_key_first($tabs_disponibles);
}

// ═══════════════════════════════════════════════════════
// DATOS
// ═══════════════════════════════════════════════════════
$reglas = rrhh_ph_reglas();

$misPermisos   = [];
$pendientes    = [];
$limiteMes     = 0;
$horarioHoy    = null;

if ($tab === 'mios' && $puedeSolicitar) {
    $misPermisos = rrhh_ph_listar_usuario($uid, 60);
    $limiteMes   = rrhh_ph_contar_permisos_mes($uid);
}
if ($tab === 'aprobar' && $puedeAprobar) {
    $pendientes = rrhh_ph_listar_pendientes(150);
}

rrhh_header('Permisos de Horario', 'Solicitud y aprobación de flexibilidad de entrada/salida.', 'fa-clock-rotate-left');
?>

<style>
.ph-tabs { display: flex; gap: 4px; margin-bottom: 12px; border-bottom: 1px solid #dbe4ee; }
.ph-tab  { padding: 7px 12px; text-decoration: none; color: #607286; font-size: 11px;
           font-weight: 650; border-radius: 7px 7px 0 0; display: inline-flex; align-items: center; gap: 5px; }
.ph-tab.on { background: #eaf3fb; color: #0f6cbd; border: 1px solid #d6e4ef;
             border-bottom-color: #eaf3fb; margin-bottom: -1px; }

.ph-info {
    background: #eaf3fb; padding: 11px 14px; border-radius: 8px;
    border-left: 3px solid #0f6cbd; font-size: 11px; line-height: 1.7;
    color: #1d5079; margin-bottom: 12px;
}
.ph-info strong { color: #0f6cbd; }
.ph-info ul { margin: 4px 0 0; padding-left: 20px; }
.ph-info li { margin: 2px 0; }

.ph-progress {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 14px; background: #f8f9fa; border: 1px solid #dfe5ea;
    border-radius: 8px; margin-bottom: 12px; font-size: 11.5px;
}
.ph-progress .bar {
    flex: 1; height: 8px; background: #eef2f6; border-radius: 20px;
    overflow: hidden; max-width: 300px;
}
.ph-progress .bar > div {
    height: 100%; background: #0f6cbd; border-radius: 20px;
    transition: width .25s;
}
.ph-progress .txt { font-weight: 700; color: #294c72; }
.ph-progress .txt span { color: #7b8895; font-weight: 500; }

.ph-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 18px; border: none; border-radius: 6px;
    font-family: inherit; font-size: 11.5px; font-weight: 700;
    cursor: pointer; transition: all .12s; text-decoration: none;
}
.ph-btn.primary { background: #0f6cbd; color: #fff; }
.ph-btn.primary:hover { background: #0d5ca0; }
.ph-btn.secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
.ph-btn.secondary:hover { background: #dfe5ea; }
.ph-btn.danger { background: #fcf3f4; color: #a64d55; border: 1px solid #f3d3d6; }
.ph-btn.danger:hover { background: #f8e5e7; }
.ph-btn.success { background: #50715e; color: #fff; }
.ph-btn.success:hover { background: #3f5c4c; }

.ph-table td { padding: 9px 10px !important; font-size: 11.5px; vertical-align: middle; }
.ph-table th { padding: 10px !important; font-size: 10px; text-transform: uppercase;
               letter-spacing: .04em; }
.ph-table tr.estado-rechazado { opacity: .75; }
.ph-table tr.estado-cancelado { opacity: .55; }

.ph-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 5px;
    font-size: 10.5px; font-weight: 700;
    font-family: 'Consolas', monospace;
}
.ph-badge.pendiente { background: #fdf3e3; color: #a57d1a; }
.ph-badge.aprobado  { background: #e6f4ec; color: #2f7d4a; }
.ph-badge.rechazado { background: #fcf3f4; color: #a64d55; }
.ph-badge.cancelado { background: #eef2f6; color: #7b8895; }

.ph-tipo { font-size: 11px; color: #405469; }
.ph-tipo strong { color: #294c72; }
.ph-tipo small { display: block; color: #7b8895; font-size: 10px; }

.ph-acciones { display: flex; gap: 4px; justify-content: center; }
.ph-icon-btn {
    width: 28px; height: 28px; padding: 0;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 6px; border: 1px solid #d7dfe6;
    background: #fff; color: #526b82; cursor: pointer; font-size: 11px;
    transition: all .12s;
}
.ph-icon-btn:hover { background: #eaf3fb; border-color: #0f6cbd; color: #0f6cbd; }
.ph-icon-btn.danger { color: #a64d55; border-color: #f3d3d6; }
.ph-icon-btn.danger:hover { background: #fcf3f4; border-color: #a64d55; }
.ph-icon-btn.success { color: #50715e; border-color: #c8e0d2; }
.ph-icon-btn.success:hover { background: #f2f9f4; border-color: #50715e; }

/* Modal */
.ph-modal { display: none; position: fixed; inset: 0; z-index: 5000;
            background: rgba(15,23,42,.45); align-items: center; justify-content: center;
            padding: 18px; }
.ph-modal.visible { display: flex; }
.ph-dialog {
    width: min(560px, 100%); background: #fff; border-radius: 10px;
    padding: 20px; max-height: 92vh; overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0,0,0,.3);
}
.ph-dialog h3 {
    margin: 0 0 14px; font-size: 15px; color: #294c72;
    display: flex; align-items: center; gap: 8px;
}
.ph-dialog label {
    display: block; font-size: 10.5px; color: #7b8895;
    margin: 10px 0 4px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .04em;
}
.ph-dialog input, .ph-dialog select, .ph-dialog textarea {
    width: 100%; padding: 9px 11px;
    border: 1px solid #d7dfe6; border-radius: 6px;
    font-size: 12px; font-family: inherit;
    color: #405469;
}
.ph-dialog input:focus, .ph-dialog select:focus, .ph-dialog textarea:focus {
    outline: none; border-color: #0f6cbd;
    box-shadow: 0 0 0 3px rgba(15,108,189,.08);
}
.ph-dialog textarea { min-height: 70px; resize: vertical; }
.ph-dialog-foot {
    display: flex; justify-content: flex-end; gap: 8px;
    margin-top: 16px; padding-top: 14px;
    border-top: 1px solid #e0e5e9;
}
.ph-horario-info {
    background: #f8f9fa; border: 1px solid #dfe5ea;
    border-radius: 8px; padding: 11px 13px;
    font-size: 11px; color: #405469; margin-top: 6px;
}
.ph-horario-info strong { color: #294c72; }
.ph-horario-info .rango { color: #7b8895; font-size: 10.5px; margin-top: 3px; display: block; }

.ph-empty {
    text-align: center; padding: 40px 20px;
    color: #94a0af; font-size: 12px;
}
.ph-empty i { font-size: 34px; color: #c8d1da; display: block; margin-bottom: 12px; }
</style>

<?php if ($flash !== ''): ?>
    <div class="alert alert-<?= $err ? 'error' : 'exito' ?>">
        <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
        <?= h($flash) ?>
    </div>
<?php endif; ?>

<div class="ph-tabs">
    <?php foreach ($tabs_disponibles as $key => $label):
        $icon = $key === 'aprobar' ? 'fa-check-double' : 'fa-clock';
    ?>
        <a class="ph-tab <?= $tab === $key ? 'on' : '' ?>" href="?tab=<?= $key ?>">
            <i class="fas <?= $icon ?>"></i> <?= h($label) ?>
            <?php if ($key === 'aprobar' && count($pendientes) > 0): ?>
                <span style="background:#a64d55;color:#fff;padding:1px 7px;border-radius:10px;font-size:9.5px;margin-left:4px">
                    <?= count($pendientes) ?>
                </span>
            <?php endif; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($tab === 'mios'): ?>

    <div class="ph-info">
        <strong><i class="fas fa-info-circle"></i> Reglas del permiso</strong>
        <ul>
            <li>Máximo <strong>1 hora</strong> por movimiento (entrada o salida).</li>
            <li>Solicitá el <strong>día anterior</strong> hasta las 20h00.</li>
            <li>Máximo <strong><?= (int)$reglas['max_permisos_mes'] ?> permisos</strong> al mes.</li>
            <li>Una vez usado, no se cuenta como atraso.</li>
            <li>Jefatura General es quien aprueba.</li>
        </ul>
    </div>

    <div class="ph-progress">
        <span class="txt">
            Permisos usados este mes: <strong><?= $limiteMes ?> / <?= (int)$reglas['max_permisos_mes'] ?></strong>
            <span>· <?= $reglas['max_permisos_mes'] - $limiteMes ?> disponibles</span>
        </span>
        <div class="bar">
            <div style="width: <?= min(100, $limiteMes / max(1, $reglas['max_permisos_mes']) * 100) ?>%"></div>
        </div>
        <?php if ($puedeSolicitar && $limiteMes < $reglas['max_permisos_mes']): ?>
            <button type="button" class="ph-btn primary" style="margin-left:auto" onclick="abrirModalNuevo()">
                <i class="fas fa-plus"></i> Solicitar permiso
            </button>
        <?php endif; ?>
    </div>

    <div class="ui-card">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">
            <i class="fas fa-list" style="color:#526b82;margin-right:6px"></i>
            Mis solicitudes recientes
        </h2>

        <div style="overflow-x:auto">
            <table class="ui-table ph-table">
                <thead><tr>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Horas</th>
                    <th>Motivo</th>
                    <th style="text-align:center">Estado</th>
                    <th style="text-align:center">Acciones</th>
                </tr></thead>
                <tbody>
                <?php if (!$misPermisos): ?>
                    <tr><td colspan="6" class="ph-empty">
                        <i class="fas fa-clock-rotate-left"></i>
                        Todavía no solicitaste ningún permiso.
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($misPermisos as $p):
                    $tipo = $p['tipo'];
                    $he   = $p['hora_entrada_nueva'] ? substr((string)$p['hora_entrada_nueva'], 0, 5) : null;
                    $hs   = $p['hora_salida_nueva']  ? substr((string)$p['hora_salida_nueva'], 0, 5)  : null;
                    $tipoLabel = [
                        'ENTRADA' => 'Entrada más tarde',
                        'SALIDA'  => 'Salida más temprano',
                    ][$tipo] ?? $tipo;
                ?>
                    <tr class="estado-<?= strtolower($p['estado']) ?>">
                        <td>
                            <strong><?= h(date('d/m/Y', strtotime((string)$p['fecha_permiso']))) ?></strong>
                        </td>
                        <td>
                            <span class="ph-tipo">
                                <strong><?= h($tipoLabel) ?></strong>
                            </span>
                        </td>
                        <td>
                            <span class="ph-tipo">
                                <?php if ($he): ?>
                                    → <strong><?= h($he) ?></strong><br>
                                <?php endif; ?>
                                <?php if ($hs): ?>
                                    ← <strong><?= h($hs) ?></strong>
                                <?php endif; ?>
                                <small><?= (int)$p['minutos_permiso'] ?> min</small>
                            </span>
                        </td>
                        <td style="max-width:220px">
                            <span style="font-size:11px;color:#405469"><?= h($p['motivo']) ?></span>
                            <?php if (!empty($p['motivo_rechazo'])): ?>
                                <br><small style="color:#a64d55;font-size:10px">Rechazo: <?= h($p['motivo_rechazo']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td style="text-align:center">
                            <span class="ph-badge <?= strtolower($p['estado']) ?>">
                                <?= h(rrhh_ph_estado_badge((string)$p['estado'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="ph-acciones">
                                <?php if ($p['estado'] === 'PENDIENTE'): ?>
                                    <button type="button" class="ph-icon-btn danger"
                                            onclick="cancelarPermiso(<?= (int)$p['id'] ?>)"
                                            title="Cancelar solicitud">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                <?php else: ?>
                                    <span style="color:#94a0af;font-size:10.5px">—</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($tab === 'aprobar'): ?>

    <div class="ph-info">
        <strong><i class="fas fa-info-circle"></i> Panel de aprobación · Jefatura General</strong>
        <ul>
            <li>Solo aprobás o rechazás solicitudes en estado <strong>PENDIENTE</strong>.</li>
            <li>Al aprobar, el permiso se aplica automáticamente ese día.</li>
            <li>Si rechazás, el empleado tendrá que marcar con su horario normal.</li>
        </ul>
    </div>

    <div class="ui-card">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">
            <i class="fas fa-check-double" style="color:#50715e;margin-right:6px"></i>
            Solicitudes pendientes
            <span style="font-weight:400;color:#7b8895;font-size:11px;margin-left:6px">
                (<?= count($pendientes) ?>)
            </span>
        </h2>

        <div style="overflow-x:auto">
            <table class="ui-table ph-table">
                <thead><tr>
                    <th>Empleado</th>
                    <th>Fecha permiso</th>
                    <th>Tipo / Horas</th>
                    <th>Motivo</th>
                    <th>Solicitado</th>
                    <th style="text-align:center">Acciones</th>
                </tr></thead>
                <tbody>
                <?php if (!$pendientes): ?>
                    <tr><td colspan="6" class="ph-empty">
                        <i class="fas fa-check-circle"></i>
                        No hay solicitudes pendientes.
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($pendientes as $p):
                    $tipoLabel = [
                        'ENTRADA' => 'Entrada más tarde',
                        'SALIDA'  => 'Salida más temprano',
                    ][$p['tipo']] ?? $p['tipo'];
                    $he = $p['hora_entrada_nueva'] ? substr((string)$p['hora_entrada_nueva'], 0, 5) : null;
                    $hs = $p['hora_salida_nueva']  ? substr((string)$p['hora_salida_nueva'], 0, 5)  : null;
                ?>
                    <tr>
                        <td>
                            <strong><?= h(trim($p['nombre'] . ' ' . $p['apellido'])) ?></strong><br>
                            <small style="color:#7b8895;font-size:10px"><?= h($p['cedula']) ?></small>
                        </td>
                        <td>
                            <strong><?= h(date('d/m/Y', strtotime((string)$p['fecha_permiso']))) ?></strong><br>
                            <small style="color:#7b8895;font-size:10px">
                                <?= h(rrhh_dias_semana_nombre($p['fecha_permiso']) ?: '') ?>
                            </small>
                        </td>
                        <td>
                            <span class="ph-tipo">
                                <strong><?= h($tipoLabel) ?></strong>
                                <?php if ($he): ?><br>→ <?= h($he) ?><?php endif; ?>
                                <?php if ($hs): ?><br>← <?= h($hs) ?><?php endif; ?>
                                <small><?= (int)$p['minutos_permiso'] ?> min</small>
                            </span>
                        </td>
                        <td style="max-width:220px">
                            <span style="font-size:11px;color:#405469"><?= h($p['motivo']) ?></span>
                            <?php if (!empty($p['detalle'])): ?>
                                <br><small style="color:#7b8895;font-size:10px"><?= h($p['detalle']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <small style="color:#7b8895;font-size:10.5px">
                                <?= h(date('d/m/Y H:i', strtotime((string)$p['solicitado_en']))) ?>
                            </small>
                        </td>
                        <td>
                            <div class="ph-acciones">
                                <button type="button" class="ph-icon-btn success"
                                        onclick="aprobarPermiso(<?= (int)$p['id'] ?>, '<?= h(addslashes(trim($p['nombre'] . ' ' . $p['apellido']))) ?>')"
                                        title="Aprobar">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button type="button" class="ph-icon-btn danger"
                                        onclick="rechazarPermiso(<?= (int)$p['id'] ?>, '<?= h(addslashes(trim($p['nombre'] . ' ' . $p['apellido']))) ?>')"
                                        title="Rechazar">
                                    <i class="fas fa-xmark"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>

<!-- ═══════════════════════════════════════════════════════
     MODAL: NUEVA SOLICITUD
     ═══════════════════════════════════════════════════════ -->
<div id="mNuevo" class="ph-modal">
    <form method="post" class="ph-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="crear">
        <h3><i class="fas fa-plus-circle" style="color:#0f6cbd"></i> Nueva solicitud de permiso</h3>

        <label>Fecha del permiso</label>
        <input type="date" name="fecha" id="phFecha" required
               min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
               onchange="cargarHorasDisponibles()">

        <div id="phHorarioInfo" class="ph-horario-info" style="display:none">
            <strong>Horario asignado:</strong> <span id="phHorarioNombre">—</span>
            <span class="rango" id="phHorarioRango">—</span>
        </div>

        <label>Tipo de permiso</label>
        <select name="tipo" id="phTipo" required onchange="actualizarCamposTipo()">
            <option value="ENTRADA">Entrada más tarde</option>
            <option value="SALIDA">Salida más temprano</option>
        </select>

        <div id="phWrapEntrada" style="display:none">
            <label>Nueva hora de entrada</label>
            <input type="time" name="hora_entrada" id="phHoraEntrada">
            <div class="ph-horario-info" id="phInfoEntrada"></div>
        </div>

        <div id="phWrapSalida" style="display:none">
            <label>Nueva hora de salida</label>
            <input type="time" name="hora_salida" id="phHoraSalida">
            <div class="ph-horario-info" id="phInfoSalida"></div>
        </div>

        <label>Motivo breve</label>
        <input type="text" name="motivo" maxlength="255" required
               placeholder="Ej.: Trámite personal en el banco">

        <label>Detalle adicional (opcional)</label>
        <textarea name="detalle" maxlength="500"
                  placeholder="Ej.: Turno médico en el IESS a las 08:00"></textarea>

        <div class="ph-dialog-foot">
            <button type="button" class="ph-btn secondary" onclick="cerrarModal('mNuevo')">Cancelar</button>
            <button class="ph-btn primary"><i class="fas fa-paper-plane"></i> Enviar solicitud</button>
        </div>
    </form>
</div>

<!-- ═══════════════════════════════════════════════════════
     MODAL: APROBAR
     ═══════════════════════════════════════════════════════ -->
<div id="mAprobar" class="ph-modal">
    <form method="post" class="ph-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="aprobar">
        <input type="hidden" name="id" id="phAprId">
        <h3><i class="fas fa-check-circle" style="color:#50715e"></i> Aprobar permiso</h3>

        <p style="margin:0 0 10px;font-size:12px;color:#405469">
            Vas a aprobar el permiso solicitado por <strong id="phAprNombre">—</strong>.
        </p>

        <label>Comentario (opcional)</label>
        <textarea name="comentario" maxlength="500"
                  placeholder="Ej.: Aprobado. Justificar con comprobante."></textarea>

        <div class="ph-dialog-foot">
            <button type="button" class="ph-btn secondary" onclick="cerrarModal('mAprobar')">Cancelar</button>
            <button class="ph-btn success"><i class="fas fa-check"></i> Aprobar</button>
        </div>
    </form>
</div>

<!-- ═══════════════════════════════════════════════════════
     MODAL: RECHAZAR
     ═══════════════════════════════════════════════════════ -->
<div id="mRechazar" class="ph-modal">
    <form method="post" class="ph-dialog">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="rechazar">
        <input type="hidden" name="id" id="phRecId">
        <h3><i class="fas fa-circle-xmark" style="color:#a64d55"></i> Rechazar permiso</h3>

        <p style="margin:0 0 10px;font-size:12px;color:#405469">
            Vas a rechazar el permiso solicitado por <strong id="phRecNombre">—</strong>.
        </p>

        <label>Motivo del rechazo</label>
        <textarea name="motivo" maxlength="500" required
                  placeholder="Ej.: No está justificado o hay sobrecarga de trabajo ese día."></textarea>

        <div class="ph-dialog-foot">
            <button type="button" class="ph-btn secondary" onclick="cerrarModal('mRechazar')">Cancelar</button>
            <button class="ph-btn danger"><i class="fas fa-xmark"></i> Rechazar</button>
        </div>
    </form>
</div>

<script>
const PH_API = 'api_permisos_horario.php';

function abrirModal(id){ document.getElementById(id).classList.add('visible'); }
function cerrarModal(id){ document.getElementById(id).classList.remove('visible'); }

// ─── Modal nueva solicitud ───
function abrirModalNuevo(){
    document.getElementById('phFecha').value = '';
    document.getElementById('phTipo').value = 'ENTRADA';
    document.getElementById('phHoraEntrada').value = '';
    document.getElementById('phHoraSalida').value = '';
    document.getElementById('phHorarioInfo').style.display = 'none';
    actualizarCamposTipo();
    abrirModal('mNuevo');
}

function actualizarCamposTipo(){
    const t = document.getElementById('phTipo').value;
    document.getElementById('phWrapEntrada').style.display = (t === 'ENTRADA') ? '' : 'none';
    document.getElementById('phWrapSalida').style.display  = (t === 'SALIDA')  ? '' : 'none';
}

async function cargarHorasDisponibles(){
    const fecha = document.getElementById('phFecha').value;
    if (!fecha) return;

    try {
        const r = await fetch(PH_API, {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ accion: 'horas_disponibles', fecha })
        });
        const j = await r.json();
        if (!j.ok) {
            document.getElementById('phHorarioInfo').style.display = 'none';
            document.getElementById('phInfoEntrada').textContent = '';
            document.getElementById('phInfoSalida').textContent = '';
            return;
        }

        const h = j.horas;
        document.getElementById('phHorarioNombre').textContent = h.horario.nombre || 'Horario';
        document.getElementById('phHorarioRango').textContent =
            h.entrada_original + ' a ' + h.salida_original;
        document.getElementById('phHorarioInfo').style.display = '';

        document.getElementById('phHoraEntrada').min = h.entrada_original;
        document.getElementById('phHoraEntrada').max = h.entrada_max;
        document.getElementById('phHoraSalida').min  = h.salida_min;
        document.getElementById('phHoraSalida').max  = h.salida_max;

        document.getElementById('phInfoEntrada').innerHTML =
            'Horario original: <strong>' + h.entrada_original + '</strong> · ' +
            'Máximo: <strong>' + h.entrada_max + '</strong>';
        document.getElementById('phInfoSalida').innerHTML =
            'Horario original: <strong>' + h.salida_original + '</strong> · ' +
            'Mínimo: <strong>' + h.salida_min + '</strong>';
    } catch(e) {
        console.error(e);
    }
}

// ─── Cancelar ───
function cancelarPermiso(id){
    if (!confirm('¿Cancelar esta solicitud?')) return;
    const form = document.createElement('form');
    form.method = 'POST';
    form.innerHTML = `
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="cancelar">
        <input type="hidden" name="id" value="${id}">
    `;
    document.body.appendChild(form);
    form.submit();
}

// ─── Aprobar / Rechazar ───
function aprobarPermiso(id, nombre){
    document.getElementById('phAprId').value = id;
    document.getElementById('phAprNombre').textContent = nombre;
    abrirModal('mAprobar');
}

function rechazarPermiso(id, nombre){
    document.getElementById('phRecId').value = id;
    document.getElementById('phRecNombre').textContent = nombre;
    abrirModal('mRechazar');
}

// ─── Cerrar modales con click fuera o ESC ───
document.querySelectorAll('.ph-modal').forEach(m => {
    m.addEventListener('click', e => {
        if (e.target === m) m.classList.remove('visible');
    });
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.ph-modal.visible').forEach(m => m.classList.remove('visible'));
    }
});
</script>

<?php rrhh_footer(); ?>