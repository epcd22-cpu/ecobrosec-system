<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Horarios
 * Ubicación: /rem_system/modules/RRHH1/horarios.php
 * Plantillas de hora (turnos) que luego se asignan a usuarios.
 * v2: checkbox "tiene almuerzo" → 2 o 4 marcaciones
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

rrhh_exigir('rrhh.gestionar_horarios');

$pdo     = rrhh_db();
$csrf    = rrhh_csrf();
$esAdmin = rrhh_puede('rrhh.configurar');
$flash   = '';
$err     = false;
$esAjax  = (($_GET['ajax'] ?? '') === '1');

/* ═══════════════════════════════════════════════════════
   ACCIONES POST
   ═══════════════════════════════════════════════════════ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        rrhh_check_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'save') {
            $id      = (int)($_POST['id'] ?? 0);
            $nombre  = trim((string)($_POST['nombre'] ?? ''));
            $entrada = (string)($_POST['hora_entrada'] ?? '');
            $salida  = (string)($_POST['hora_salida'] ?? '');
            $tol     = max(0, (int)($_POST['tolerancia_minutos'] ?? 5));
            $desc    = max(0, (int)($_POST['descanso_minutos'] ?? 60));
            $extra   = max(0, (int)($_POST['minutos_extra_minimo'] ?? 15));
            $tieneAlmuerzo = (isset($_POST['tiene_almuerzo']) && $_POST['tiene_almuerzo'] === '1') ? 1 : 0;

            if ($tieneAlmuerzo === 0) $desc = 0;

            if ($nombre === '' || $entrada === '' || $salida === '') {
                throw new RuntimeException('Complete nombre, hora de entrada y hora de salida.');
            }

            if ($id > 0) {
                $pdo->prepare("
                    UPDATE rrhh_horarios
                    SET nombre = ?, hora_entrada = ?, hora_salida = ?,
                        tolerancia_minutos = ?, descanso_minutos = ?,
                        minutos_extra_minimo = ?, tiene_almuerzo = ?
                    WHERE id = ?
                ")->execute([$nombre, $entrada, $salida, $tol, $desc, $extra, $tieneAlmuerzo, $id]);
                $flash = 'Horario actualizado.';
            } else {
                $pdo->prepare("
                    INSERT INTO rrhh_horarios
                    (nombre, hora_entrada, hora_salida, tolerancia_minutos,
                     descanso_minutos, minutos_extra_minimo, tiene_almuerzo, activo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 1)
                ")->execute([$nombre, $entrada, $salida, $tol, $desc, $extra, $tieneAlmuerzo]);
                $flash = 'Horario creado.';
            }
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Horario inválido.');

            $st = $pdo->prepare("SELECT COUNT(*) FROM rrhh_asignaciones_laborales WHERE horario_id = ?");
            $st->execute([$id]);
            $deps = (int)$st->fetchColumn();

            $st = $pdo->prepare("SELECT COUNT(*) FROM rrhh_horario_excepciones WHERE horario_id = ?");
            $st->execute([$id]);
            $deps += (int)$st->fetchColumn();

            if ($deps > 0) {
                $pdo->prepare("UPDATE rrhh_horarios SET activo = 0 WHERE id = ?")->execute([$id]);
                $flash = 'El horario tiene asignaciones: quedó inactivo para conservar historial.';
            } else {
                $pdo->prepare("DELETE FROM rrhh_horarios WHERE id = ?")->execute([$id]);
                $flash = 'Horario eliminado.';
            }
        }

        if ($action === 'reactivate') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) throw new RuntimeException('Horario inválido.');
            $pdo->prepare("UPDATE rrhh_horarios SET activo = 1 WHERE id = ?")->execute([$id]);
            $flash = 'Horario reactivado.';
        }

    } catch (Throwable $e) {
        $flash = $e->getMessage();
        $err   = true;
    }
}

if ($esAjax && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code($err ? 422 : 200);
    echo json_encode(['ok' => !$err, 'mensaje' => $flash], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ═══════════════════════════════════════════════════════
   LISTADO
   ═══════════════════════════════════════════════════════ */

$horarios = $pdo->query("
    SELECT * FROM rrhh_horarios
    ORDER BY activo DESC, hora_entrada ASC, id ASC
")->fetchAll();

rrhh_header('Horarios', 'Defina plantillas de turnos. Los días se asignan luego en Configuración RRHH.', 'fa-business-time');
?>

<style>
.hor-head { display: flex; align-items: center; justify-content: space-between; gap: 10px;
            margin-bottom: 12px; flex-wrap: wrap; }
.hor-head h2 { margin: 0; font-size: 14px; color: #294c72; font-weight: 700; }

.hor-table { width: 100%; border-collapse: collapse; font-size: 11px; }
.hor-table thead th {
    background: #f7f9fb; color: #7b8895; font-size: 9.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .05em; padding: 9px 10px;
    text-align: left; border-bottom: 1px solid #dfe5ea; white-space: nowrap;
}
.hor-table tbody td { padding: 9px 10px; border-bottom: 1px solid #eef2f6;
                      color: #405469; vertical-align: middle; }
.hor-table tbody tr:hover td { background: #f8f9fa; }
.hor-table tbody tr.inactivo td { opacity: .55; }

.hor-nombre { font-weight: 700; color: #294c72; font-size: 11.5px; white-space: nowrap; }
.hor-cell { font-family: 'Consolas', monospace; font-size: 11px; color: #5f7182; }

.hor-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px;
             border-radius: 5px; font-size: 10px; font-weight: 700; white-space: nowrap; }
.hor-badge.activo   { background: #edf8f0; color: #2f7d4a; }
.hor-badge.inactivo { background: #fcf3f4; color: #a64d55; }

.hor-badge-alm { display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px;
                 border-radius: 5px; font-size: 10px; font-weight: 700; white-space: nowrap; }
.hor-badge-alm.si { background: #fff4e3; color: #a57d1a; }
.hor-badge-alm.no { background: #eef2f6; color: #6c7c8d; }

.hor-actions { display: flex; gap: 4px; justify-content: flex-end; }
.hor-btn { width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center;
           justify-content: center; border-radius: 6px; border: 1px solid #d7dfe6;
           background: #fff; color: #526b82; cursor: pointer; font-size: 11px;
           transition: all .12s; }
.hor-btn:hover { background: #eaf3fb; border-color: #0f6cbd; color: #0f6cbd; }
.hor-btn.danger { color: #a64d55; border-color: #f3d3d6; }
.hor-btn.danger:hover { background: #fcf3f4; border-color: #a64d55; }

.hor-modal { display: none; position: fixed; inset: 0; z-index: 5000;
             background: rgba(0,0,0,.4); align-items: center; justify-content: center;
             padding: 18px; }
.hor-modal.visible { display: flex; }
.hor-dialog { width: min(1080px, 100%); background: #fff; border-radius: 10px;
              padding: 22px 24px; max-height: 92vh; overflow-y: auto;
              box-shadow: 0 18px 50px rgba(0,0,0,.2); }
.hor-dialog h3 { margin: 0 0 6px; font-size: 17px; color: #294c72; font-weight: 700; }
.hor-dialog .hor-subtitle { margin: 0 0 18px; font-size: 12px; color: #7b8895;
                            font-weight: 400; line-height: 1.5; }

.hor-grid { display: grid; grid-template-columns: 2.2fr 1fr 1fr 0.9fr 0.9fr 0.8fr;
            gap: 10px; margin-bottom: 8px; }
@media (max-width: 900px) { .hor-grid { grid-template-columns: 1fr 1fr; } }

.hor-field { display: flex; flex-direction: column; }
.hor-field label { display: block; font-size: 9.5px; color: #7b8895;
                   text-transform: uppercase; letter-spacing: .05em;
                   font-weight: 700; margin-bottom: 5px; }
.hor-field input { width: 100%; padding: 9px 11px; border: 1px solid #d7dfe6;
                   border-radius: 6px; font-size: 12px; font-family: inherit;
                   color: #294c72; transition: all .12s; background: #fff; }
.hor-field input:focus { border-color: #526b82; outline: none;
                         box-shadow: 0 0 0 3px rgba(82,107,130,.12); }
.hor-field input[type=time], .hor-field input[type=number] {
    text-align: center; font-family: 'Consolas', monospace; font-weight: 600; }
.hor-field input:disabled { background: #f4f7f9; color: #a9b4be; cursor: not-allowed; }

.hor-almuerzo-box { margin-top: 14px; padding: 12px 14px; background: #f8fafc;
                    border: 1px solid #e3e9ef; border-radius: 8px; }
.hor-check { display: flex; align-items: flex-start; gap: 10px; cursor: pointer;
             font-size: 12px; color: #294c72; font-weight: 600; user-select: none; margin: 0; }
.hor-check input[type=checkbox] { width: 18px; height: 18px; accent-color: #526b82;
                                  cursor: pointer; flex-shrink: 0; margin: 2px 0 0; }
.hor-check .hint { display: block; font-weight: 400; font-size: 10.5px; color: #7b8895;
                   margin-top: 3px; line-height: 1.5; }

.hor-dialog-foot { display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px;
                   padding-top: 14px; border-top: 1px solid #eef2f6; }

.hor-btn-cancel { padding: 9px 18px; border-radius: 7px; border: 1px solid #d7dfe6;
                  background: #fff; color: #526b82; font-size: 12px; font-weight: 700;
                  cursor: pointer; transition: all .12s; font-family: inherit; }
.hor-btn-cancel:hover { background: #f4f7f9; }

.hor-btn-save { padding: 9px 18px; border-radius: 7px; border: 1px solid #526b82;
                background: #526b82; color: #fff; font-size: 12px; font-weight: 700;
                cursor: pointer; transition: all .12s; display: inline-flex;
                align-items: center; gap: 6px; font-family: inherit; }
.hor-btn-save:hover { background: #435a70; }
.hor-btn-save:disabled { opacity: .6; cursor: not-allowed; }
</style>

<div class="ui-card">
    <div class="hor-head">
        <h2>Horarios configurados</h2>
        <button type="button" class="ui-btn primary" onclick="nuevoHorario()">
            <i class="fas fa-plus"></i> Nuevo horario
        </button>
    </div>

    <?php if ($flash !== ''): ?>
        <div class="alert alert-<?= $err ? 'error' : 'exito' ?>" style="margin-bottom:10px">
            <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
            <?= h($flash) ?>
        </div>
    <?php endif; ?>

    <div style="overflow-x:auto">
        <table class="hor-table">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Entrada</th>
                    <th>Salida</th>
                    <th>Almuerzo</th>
                    <th>Jornada neta</th>
                    <th>Estado</th>
                    <th style="text-align:right">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$horarios): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:24px;color:#7b8895">
                        No hay horarios configurados.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($horarios as $h):
                $activo   = (int)($h['activo'] ?? 1) === 1;
                $tieneAlm = array_key_exists('tiene_almuerzo', $h)
                                ? ((int)$h['tiene_almuerzo'] === 1)
                                : true;

                $e1 = rrhh_minutos((string)$h['hora_entrada']);
                $e2 = rrhh_minutos((string)$h['hora_salida']);
                if ($e2 < $e1) $e2 += 1440;
                $descAplicable = $tieneAlm ? (int)($h['descanso_minutos'] ?? 0) : 0;
                $neta = max(0, $e2 - $e1 - $descAplicable);

                $data = [
                    'id'             => (int)$h['id'],
                    'nombre'         => (string)$h['nombre'],
                    'entrada'        => substr((string)$h['hora_entrada'], 0, 5),
                    'salida'         => substr((string)$h['hora_salida'], 0, 5),
                    'desc'           => (int)($h['descanso_minutos'] ?? 0),
                    'tol'            => (int)($h['tolerancia_minutos'] ?? 0),
                    'extra'          => (int)($h['minutos_extra_minimo'] ?? 15),
                    'tiene_almuerzo' => $tieneAlm ? 1 : 0,
                ];
            ?>
                <tr class="<?= $activo ? '' : 'inactivo' ?>">
                    <td class="hor-nombre"><?= h($h['nombre']) ?></td>
                    <td class="hor-cell"><?= h(substr((string)$h['hora_entrada'], 0, 5)) ?></td>
                    <td class="hor-cell"><?= h(substr((string)$h['hora_salida'], 0, 5)) ?></td>
                    <td>
                        <?php if ($tieneAlm): ?>
                            <span class="hor-badge-alm si"><i class="fas fa-utensils"></i> 4 marcaciones</span>
                        <?php else: ?>
                            <span class="hor-badge-alm no"><i class="fas fa-minus"></i> Sin almuerzo</span>
                        <?php endif; ?>
                    </td>
                    <td class="hor-cell"><strong><?= h(rrhh_fmt_minutos($neta)) ?></strong></td>
                    <td>
                        <?php if ($activo): ?>
                            <span class="hor-badge activo">ACTIVO</span>
                        <?php else: ?>
                            <span class="hor-badge inactivo">INACTIVO</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="hor-actions">
                            <?php if ($activo): ?>
                                <button type="button" class="hor-btn"
                                        onclick='editarHorario(<?= json_encode($data, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                        title="Editar">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <form method="post" style="display:contents"
                                      onsubmit="return confirm('¿Retirar este horario? Si tiene dependencias quedará inactivo.')">
                                    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                                    <button type="submit" class="hor-btn danger" title="Eliminar / desactivar">
                                        <i class="fas fa-trash-can"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="post" style="display:contents">
                                    <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
                                    <input type="hidden" name="action" value="reactivate">
                                    <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
                                    <button type="submit" class="hor-btn" title="Reactivar">
                                        <i class="fas fa-rotate-left"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════
     MODAL NUEVO/EDITAR HORARIO
     ═══════════════════════════════════════════════════ -->
<div id="mHorario" class="hor-modal">
    <form method="post" class="hor-dialog" onsubmit="return guardarHorario(event)">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" id="hId" value="0">

        <h3 id="hTitulo">Nuevo horario</h3>
        <p class="hor-subtitle">Defina la plantilla de turno. Los días se asignan luego desde Configuración RRHH.</p>

        <div class="hor-grid">
            <div class="hor-field">
                <label>Nombre</label>
                <input type="text" id="hNombre" name="nombre" required
                       placeholder="Ej.: Turno mañana">
            </div>
            <div class="hor-field">
                <label>Entrada</label>
                <input type="time" id="hEntrada" name="hora_entrada" required>
            </div>
            <div class="hor-field">
                <label>Salida</label>
                <input type="time" id="hSalida" name="hora_salida" required>
            </div>
            <div class="hor-field">
                <label>Descanso min</label>
                <input type="number" id="hDesc" name="descanso_minutos" value="60" min="0" max="240">
            </div>
            <div class="hor-field">
                <label>Tolerancia min.</label>
                <input type="number" id="hTol" name="tolerancia_minutos" value="5" min="0" max="60">
            </div>
            <div class="hor-field">
                <label>Mín. extra</label>
                <input type="number" id="hExtra" name="minutos_extra_minimo" value="15" min="0" max="120">
            </div>
        </div>

        <div class="hor-almuerzo-box">
            <label class="hor-check" for="hTieneAlmuerzo">
                <input type="checkbox" id="hTieneAlmuerzo" name="tiene_almuerzo" value="1" checked>
                <span>
                    Este horario tiene almuerzo
                    <span class="hint">
                        <strong>Marcado:</strong> el empleado marca 4 veces (Entrada · Salida almuerzo · Regreso almuerzo · Salida).<br>
                        <strong>Desmarcado:</strong> solo marca 2 veces (Entrada · Salida).
                    </span>
                </span>
            </label>
        </div>

        <div class="hor-dialog-foot">
            <button type="button" class="hor-btn-cancel" onclick="cerrarHorario()">Cancelar</button>
            <button type="submit" class="hor-btn-save" id="hBtnGuardar">
                <i class="fas fa-save"></i> Guardar
            </button>
        </div>
    </form>
</div>

<script>
function nuevoHorario(){
    document.getElementById('hId').value = '0';
    document.getElementById('hTitulo').textContent = 'Nuevo horario';
    document.getElementById('hNombre').value = '';
    document.getElementById('hEntrada').value = '';
    document.getElementById('hSalida').value = '';
    document.getElementById('hDesc').value = 60;
    document.getElementById('hTol').value = 5;
    document.getElementById('hExtra').value = 15;
    document.getElementById('hTieneAlmuerzo').checked = true;
    aplicarEstadoAlmuerzo();
    document.getElementById('mHorario').classList.add('visible');
}

function editarHorario(d){
    document.getElementById('hId').value = d.id;
    document.getElementById('hTitulo').textContent = 'Editar horario';
    document.getElementById('hNombre').value = d.nombre;
    document.getElementById('hEntrada').value = d.entrada;
    document.getElementById('hSalida').value = d.salida;
    document.getElementById('hDesc').value = d.desc;
    document.getElementById('hTol').value = d.tol;
    document.getElementById('hExtra').value = d.extra;
    document.getElementById('hTieneAlmuerzo').checked = Number(d.tiene_almuerzo) === 1;
    aplicarEstadoAlmuerzo();
    document.getElementById('mHorario').classList.add('visible');
}

function cerrarHorario(){
    document.getElementById('mHorario').classList.remove('visible');
}

function aplicarEstadoAlmuerzo(){
    const chk  = document.getElementById('hTieneAlmuerzo');
    const desc = document.getElementById('hDesc');
    if (!chk || !desc) return;
    if (chk.checked) {
        desc.disabled = false;
    } else {
        desc.disabled = true;
        desc.value = 0;
    }
}

document.getElementById('hTieneAlmuerzo').addEventListener('change', aplicarEstadoAlmuerzo);

async function guardarHorario(ev){
    ev.preventDefault();
    const form = ev.target;
    const btn  = document.getElementById('hBtnGuardar');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

    const fd = new FormData(form);
    if (!document.getElementById('hTieneAlmuerzo').checked) {
        fd.set('tiene_almuerzo', '0');
    }
    try {
        const r = await fetch(window.location.pathname + '?ajax=1', { method: 'POST', body: fd });
        const j = await r.json();
        if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error al guardar.');
        location.reload();
    } catch (e) {
        alert(e.message);
        btn.disabled = false;
        btn.innerHTML = orig;
    }
    return false;
}

document.getElementById('mHorario').addEventListener('click', e => {
    if (e.target.id === 'mHorario') cerrarHorario();
});

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') cerrarHorario();
});
</script>

<?php rrhh_footer(); ?>