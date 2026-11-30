<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Oficinas
 * Ubicación: /rem_system/modules/RRHH1/oficinas.php
 * Estilo idéntico a EDMA · CRUD de oficinas con geocercas.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

rrhh_exigir('rrhh.configurar');

$pdo     = rrhh_db();
$csrf    = rrhh_csrf();
$flash   = '';
$err     = false;
$esAjax  = (($_GET['ajax'] ?? '') === '1');

/* ═══════════════════════════════════════════════════════
   AJAX
   ═══════════════════════════════════════════════════════ */

if ($esAjax && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($in)) $in = [];

    $action = (string)($in['action'] ?? '');

    try {
        if ($action === 'save') {
            $id       = (int)($in['id'] ?? 0);
            $nombre   = trim((string)($in['nombre'] ?? ''));
            $ciudad   = trim((string)($in['ciudad'] ?? ''));
            $dir      = trim((string)($in['direccion'] ?? ''));
            $tel      = trim((string)($in['telefono'] ?? ''));
            $lat      = isset($in['latitud'])  && $in['latitud']  !== '' ? (float)$in['latitud']  : null;
            $lon      = isset($in['longitud']) && $in['longitud'] !== '' ? (float)$in['longitud'] : null;
            $radio    = max(1, (int)($in['radio_metros'] ?? 100));
            $precision = max(1, (int)($in['precision_max_metros'] ?? 200));
            $geo      = !empty($in['geocerca_activa']) ? 1 : 0;

            if ($nombre === '') throw new RuntimeException('El nombre es obligatorio.');
            if ($lat !== null && ($lat < -90 || $lat > 90)) throw new RuntimeException('Latitud fuera de rango.');
            if ($lon !== null && ($lon < -180 || $lon > 180)) throw new RuntimeException('Longitud fuera de rango.');

            $pdo->beginTransaction();

            try {
                if ($id > 0) {
                    $pdo->prepare("
                        UPDATE oficinas
                        SET nombre = ?, ciudad = ?, direccion = ?, telefono = ?,
                            latitud = ?, longitud = ?
                        WHERE id = ?
                    ")->execute([
                        $nombre, $ciudad ?: null, $dir ?: null, $tel ?: null,
                        $lat, $lon, $id
                    ]);
                    $oficinaId = $id;
                } else {
                    $pdo->prepare("
                        INSERT INTO oficinas (nombre, ciudad, direccion, telefono, latitud, longitud, activo)
                        VALUES (?, ?, ?, ?, ?, ?, 1)
                    ")->execute([
                        $nombre, $ciudad ?: null, $dir ?: null, $tel ?: null,
                        $lat, $lon
                    ]);
                    $oficinaId = (int)$pdo->lastInsertId();
                }

                // Sincronizar con rrhh_ubicaciones
                $stU = $pdo->prepare("SELECT id FROM rrhh_ubicaciones WHERE tipo = 'OFICINA' AND oficina_id = ? LIMIT 1");
                $stU->execute([$oficinaId]);
                $ubicacionId = (int)$stU->fetchColumn();

                if ($ubicacionId > 0) {
                    $pdo->prepare("
                        UPDATE rrhh_ubicaciones
                        SET nombre = ?, latitud = ?, longitud = ?,
                            radio_metros = ?, precision_max_metros = ?, geocerca_activa = ?
                        WHERE id = ?
                    ")->execute([
                        $nombre, $lat, $lon,
                        $radio, $precision, $geo,
                        $ubicacionId
                    ]);
                } else {
                    $pdo->prepare("
                        INSERT INTO rrhh_ubicaciones
                        (tipo, oficina_id, nombre, latitud, longitud,
                         radio_metros, precision_max_metros, geocerca_activa, activo)
                        VALUES ('OFICINA', ?, ?, ?, ?, ?, ?, ?, 1)
                    ")->execute([
                        $oficinaId, $nombre, $lat, $lon,
                        $radio, $precision, $geo
                    ]);
                }

                $pdo->commit();
                rrhh_json([
                    'ok' => true,
                    'mensaje' => ($id > 0 ? 'Oficina actualizada.' : 'Oficina creada.'),
                    'id' => $oficinaId
                ]);

            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
        }

        if ($action === 'toggle') {
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok' => false, 'mensaje' => 'ID inválido.'], 422);

            $st = $pdo->prepare("SELECT activo FROM oficinas WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $actual = $st->fetchColumn();
            if ($actual === false) rrhh_json(['ok' => false, 'mensaje' => 'Oficina no encontrada.'], 404);

            $nuevo = ((int)$actual === 1) ? 0 : 1;

            $pdo->beginTransaction();
            try {
                $pdo->prepare("UPDATE oficinas SET activo = ? WHERE id = ?")->execute([$nuevo, $id]);
                $pdo->prepare("UPDATE rrhh_ubicaciones SET activo = ? WHERE tipo = 'OFICINA' AND oficina_id = ?")
                    ->execute([$nuevo, $id]);
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }

            rrhh_json(['ok' => true, 'mensaje' => $nuevo ? 'Activada.' : 'Desactivada.']);
        }

        if ($action === 'delete') {
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok' => false, 'mensaje' => 'ID inválido.'], 422);

            $st = $pdo->prepare("SELECT COUNT(*) FROM usuarios_sistema WHERE oficina_id = ?");
            $st->execute([$id]);
            $enUso = (int)$st->fetchColumn();

            if ($enUso > 0) {
                rrhh_json(['ok' => false, 'mensaje' => "No se puede eliminar: hay $enUso usuario(s) asignado(s). Desactívela mejor."], 422);
            }

            $pdo->beginTransaction();
            try {
                $pdo->prepare("DELETE FROM rrhh_ubicaciones WHERE tipo = 'OFICINA' AND oficina_id = ?")->execute([$id]);
                $pdo->prepare("DELETE FROM oficinas WHERE id = ?")->execute([$id]);
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }

            rrhh_json(['ok' => true, 'mensaje' => 'Oficina eliminada.']);
        }

        rrhh_json(['ok' => false, 'mensaje' => 'Acción no válida.'], 404);

    } catch (Throwable $e) {
        rrhh_json(['ok' => false, 'mensaje' => $e->getMessage()], 500);
    }
}

/* ═══════════════════════════════════════════════════════
   LISTADO
   ═══════════════════════════════════════════════════════ */

$oficinas = $pdo->query("
    SELECT o.*,
           u.radio_metros,
           u.precision_max_metros,
           u.geocerca_activa,
           (SELECT COUNT(*) FROM usuarios_sistema us WHERE us.oficina_id = o.id) AS usuarios_count
    FROM oficinas o
    LEFT JOIN rrhh_ubicaciones u ON u.tipo = 'OFICINA' AND u.oficina_id = o.id
    ORDER BY o.activo DESC, o.ciudad ASC, o.nombre ASC
")->fetchAll();

$usuario_actual = rrhh_usuario_actual();
$admin_nombre = $usuario_actual
    ? trim(($usuario_actual['nombre'] ?? '') . ' ' . ($usuario_actual['apellido'] ?? ''))
    : 'Administrador';

rrhh_header('Gestión de Oficinas', 'Administrador: ' . $admin_nombre, 'fa-building');
?>

<style>
/* ═══════════════════════════════════════════════════
   TABLA ESTILO EDMA
   ═══════════════════════════════════════════════════ */
.ofi-table { width: 100%; border-collapse: collapse; font-size: 11px; }
.ofi-table thead th {
    background: #f7f9fb;
    color: #7b8895;
    font-size: 9.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .05em;
    padding: 9px 10px;
    text-align: left;
    border-bottom: 1px solid #dfe5ea;
    white-space: nowrap;
}
.ofi-table tbody td {
    padding: 9px 10px;
    border-bottom: 1px solid #eef2f6;
    color: #405469;
    vertical-align: middle;
}
.ofi-table tbody tr:hover td { background: #f8f9fa; }
.ofi-table tbody tr.inactivo td { opacity: .55; }

/* Columna # */
.ofi-num {
    font-family: 'Consolas', monospace;
    font-weight: 700;
    color: #465d73;
    font-size: 11px;
    text-align: center;
    width: 36px;
}

/* Columna nombre */
.ofi-nombre {
    font-weight: 700;
    color: #294c72;
    font-size: 11.5px;
    white-space: nowrap;
}

/* Celdas de datos */
.ofi-cell {
    font-size: 10.5px;
    color: #5f7182;
    white-space: nowrap;
}
.ofi-cell.mono {
    font-family: 'Consolas', monospace;
    font-size: 10px;
}
.ofi-cell.empty {
    color: #a0aab5;
    font-style: italic;
}

/* Badges */
.ofi-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 8px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}
.ofi-badge.geo-on  { background: #edf8f0; color: #2f7d4a; }
.ofi-badge.geo-off { background: #f3f5f7; color: #7c8996; }
.ofi-badge.activo  { background: #edf8f0; color: #2f7d4a; }
.ofi-badge.inactivo { background: #fcf3f4; color: #a64d55; }

.ofi-badge i { font-size: 9px; }

/* Botones de acción */
.ofi-actions { display: flex; gap: 4px; justify-content: flex-end; }
.ofi-btn {
    width: 28px; height: 28px; padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    border: 1px solid #d7dfe6;
    background: #fff;
    color: #526b82;
    cursor: pointer;
    font-size: 11px;
    transition: all .12s;
}
.ofi-btn:hover { background: #eaf3fb; border-color: #0f6cbd; color: #0f6cbd; }
.ofi-btn.danger { color: #a64d55; border-color: #f3d3d6; }
.ofi-btn.danger:hover { background: #fcf3f4; border-color: #a64d55; }
.ofi-btn.warning { color: #c58b1a; border-color: #f0dfb5; }
.ofi-btn.warning:hover { background: #fdf3e3; border-color: #c58b1a; }

/* Modales */
.ofi-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 5000;
    background: rgba(0,0,0,.35);
    align-items: center;
    justify-content: center;
    padding: 18px;
}
.ofi-modal.visible { display: flex; }
.ofi-dialog {
    width: min(680px, 100%);
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    max-height: 92vh;
    overflow-y: auto;
}
.ofi-dialog h3 { margin: 0 0 14px; font-size: 15px; color: #294c72; }
.ofi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.ofi-grid .full { grid-column: 1 / -1; }
.ofi-grid label {
    display: block;
    font-size: 10px;
    text-transform: uppercase;
    color: #7b8895;
    font-weight: 700;
    margin-bottom: 3px;
}
.ofi-grid input {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #d7dfe6;
    border-radius: 6px;
    font-size: 12px;
    font-family: inherit;
}
.ofi-grid input.mono { font-family: 'Consolas', monospace; }
.ofi-dialog-foot {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 16px;
    padding-top: 14px;
    border-top: 1px solid #e0e5e9;
}
.ofi-hint {
    font-size: 10px;
    color: #94a0af;
    margin-top: 4px;
    text-transform: none;
    letter-spacing: 0;
    font-weight: 400;
}
.ofi-seccion {
    grid-column: 1 / -1;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    color: #526b82;
    letter-spacing: .05em;
    padding-top: 8px;
    margin-top: 4px;
    border-top: 1px solid #eef2f6;
}
.ofi-toggle-line {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    background: #f8fafb;
    border-radius: 8px;
    border: 1px solid #eef2f6;
    grid-column: 1 / -1;
}
.ofi-toggle-line label {
    margin: 0;
    text-transform: none;
    letter-spacing: 0;
    font-size: 12px;
    color: #405469;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
}
.ofi-toggle-line input[type=checkbox] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #526b82;
}

/* Header con botón */
.ofi-head-actions {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 12px;
}
</style>

<?php if ($flash !== ''): ?>
    <div class="alert alert-<?= $err ? 'error' : 'exito' ?>">
        <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
        <?= h($flash) ?>
    </div>
<?php endif; ?>

<div class="ui-card">
    <div class="ofi-head-actions">
        <button type="button" class="ui-btn primary" onclick="nuevaOficina()">
            <i class="fas fa-plus"></i> Nueva Oficina
        </button>
    </div>

    <div style="overflow-x:auto">
        <table class="ofi-table">
            <thead>
                <tr>
                    <th style="text-align:center">#</th>
                    <th>Nombre</th>
                    <th>Ciudad</th>
                    <th>Dirección</th>
                    <th>Teléfono</th>
                    <th>Latitud</th>
                    <th>Longitud</th>
                    <th style="text-align:center">Radio</th>
                    <th style="text-align:center">Geocerca</th>
                    <th style="text-align:center">Estado</th>
                    <th>Fecha creación</th>
                    <th style="text-align:center">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$oficinas): ?>
                <tr>
                    <td colspan="12" style="text-align:center;padding:28px;color:#7b8895">
                        No hay oficinas configuradas.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($oficinas as $i => $o):
                $activo = (int)$o['activo'] === 1;
                $conGeo = $o['latitud'] !== null && $o['longitud'] !== null;
                $geoActiva = !empty($o['geocerca_activa']);
                $radio = (int)($o['radio_metros'] ?? 100);
                $precision = (int)($o['precision_max_metros'] ?? 200);

                $data = [
                    'id'        => (int)$o['id'],
                    'nombre'    => (string)$o['nombre'],
                    'ciudad'    => (string)($o['ciudad'] ?? ''),
                    'direccion' => (string)($o['direccion'] ?? ''),
                    'telefono'  => (string)($o['telefono'] ?? ''),
                    'latitud'   => $conGeo ? number_format((float)$o['latitud'], 7, '.', '')  : '',
                    'longitud'  => $conGeo ? number_format((float)$o['longitud'], 7, '.', '') : '',
                    'radio_metros' => $radio,
                    'precision_max_metros' => $precision,
                    'geocerca_activa' => $geoActiva ? 1 : 0,
                ];
            ?>
                <tr class="<?= $activo ? '' : 'inactivo' ?>">
                    <td class="ofi-num"><?= $i + 1 ?></td>
                    <td class="ofi-nombre"><?= h($o['nombre']) ?></td>
                    <td class="ofi-cell <?= $o['ciudad'] ? '' : 'empty' ?>">
                        <?= h($o['ciudad'] ?: '—') ?>
                    </td>
                    <td class="ofi-cell <?= $o['direccion'] ? '' : 'empty' ?>">
                        <?= h($o['direccion'] ?: '—') ?>
                    </td>
                    <td class="ofi-cell <?= $o['telefono'] ? '' : 'empty' ?>">
                        <?= h($o['telefono'] ?: '—') ?>
                    </td>
                    <td class="ofi-cell mono">
                        <?= $conGeo ? h(number_format((float)$o['latitud'], 6, '.', '')) : '<span class="empty">—</span>' ?>
                    </td>
                    <td class="ofi-cell mono">
                        <?= $conGeo ? h(number_format((float)$o['longitud'], 6, '.', '')) : '<span class="empty">—</span>' ?>
                    </td>
                    <td class="ofi-cell mono" style="text-align:center">
                        <?= $radio ?> m
                    </td>
                    <td style="text-align:center">
                        <?php if ($geoActiva): ?>
                            <span class="ofi-badge geo-on"><i class="fas fa-check-circle"></i> Activa</span>
                        <?php else: ?>
                            <span class="ofi-badge geo-off"><i class="fas fa-circle"></i> Off</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center">
                        <?php if ($activo): ?>
                            <span class="ofi-badge activo"><i class="fas fa-check-circle"></i> Activo</span>
                        <?php else: ?>
                            <span class="ofi-badge inactivo"><i class="fas fa-times-circle"></i> Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="ofi-cell">
                        <?= !empty($o['created_at'])
                            ? h(date('d/m/Y', strtotime((string)$o['created_at'])))
                            : '—' ?>
                    </td>
                    <td>
                        <div class="ofi-actions">
                            <button type="button" class="ofi-btn"
                                    onclick='editarOficina(<?= json_encode($data, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="ofi-btn <?= $activo ? 'warning' : 'warning' ?>"
                                    onclick="toggleOficina(<?= (int)$o['id'] ?>, <?= $activo ? 1 : 0 ?>)"
                                    title="<?= $activo ? 'Desactivar' : 'Activar' ?>">
                                <i class="fas <?= $activo ? 'fa-power-off' : 'fa-rotate-left' ?>"></i>
                            </button>
                            <button type="button" class="ofi-btn danger"
                                    onclick="eliminarOficina(<?= (int)$o['id'] ?>, '<?= h(addslashes($o['nombre'])) ?>')"
                                    title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL CREAR/EDITAR -->
<div id="mOficina" class="ofi-modal">
    <div class="ofi-dialog">
        <h3 id="ofiTitulo">Nueva Oficina</h3>
        <input type="hidden" id="ofiId" value="0">

        <div class="ofi-grid">
            <div class="ofi-seccion">Datos de la oficina</div>

            <div class="full">
                <label>Nombre *</label>
                <input type="text" id="ofiNombre" required
                       placeholder="Ej: Quito Aloag 1">
            </div>
            <div>
                <label>Ciudad</label>
                <input type="text" id="ofiCiudad" placeholder="Ej: Quito">
            </div>
            <div>
                <label>Teléfono</label>
                <input type="text" id="ofiTelefono" placeholder="Ej: 02-234-5678">
            </div>
            <div class="full">
                <label>Dirección</label>
                <input type="text" id="ofiDireccion" placeholder="Ej: Av. Simón Bolívar y Aloag">
            </div>

            <div class="ofi-seccion">Coordenadas GPS</div>

            <div>
                <label>Latitud</label>
                <input type="text" id="ofiLat" class="mono" placeholder="-0.4688620">
                <div class="ofi-hint">Decimal entre -90 y 90</div>
            </div>
            <div>
                <label>Longitud</label>
                <input type="text" id="ofiLon" class="mono" placeholder="-78.5834930">
                <div class="ofi-hint">Decimal entre -180 y 180</div>
            </div>

            <div class="ofi-seccion">Geocerca</div>

            <div>
                <label>Radio geocerca (m)</label>
                <input type="number" id="ofiRadio" value="100" min="1" max="9999">
                <div class="ofi-hint">Distancia permitida desde el centro</div>
            </div>
            <div>
                <label>Precisión máxima (m)</label>
                <input type="number" id="ofiPrecision" value="200" min="1" max="9999">
                <div class="ofi-hint">Error GPS máximo aceptado</div>
            </div>

            <div class="ofi-toggle-line">
                <input type="checkbox" id="ofiGeo" checked>
                <label for="ofiGeo">Activar geocerca (bloquea marcajes fuera del radio)</label>
            </div>
        </div>

        <div class="ofi-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal()">Cancelar</button>
            <button type="button" class="ui-btn primary" id="ofiBtnGuardar" onclick="guardarOficina()">
                <i class="fas fa-save"></i> Guardar
            </button>
        </div>
    </div>
</div>

<script>
function abrirModal()  { document.getElementById('mOficina').classList.add('visible'); }
function cerrarModal() { document.getElementById('mOficina').classList.remove('visible'); }

function nuevaOficina() {
    document.getElementById('ofiId').value = '0';
    document.getElementById('ofiTitulo').textContent = 'Nueva Oficina';
    document.getElementById('ofiNombre').value = '';
    document.getElementById('ofiCiudad').value = '';
    document.getElementById('ofiTelefono').value = '';
    document.getElementById('ofiDireccion').value = '';
    document.getElementById('ofiLat').value = '';
    document.getElementById('ofiLon').value = '';
    document.getElementById('ofiRadio').value = 100;
    document.getElementById('ofiPrecision').value = 200;
    document.getElementById('ofiGeo').checked = true;
    abrirModal();
}

function editarOficina(d) {
    document.getElementById('ofiId').value = d.id;
    document.getElementById('ofiTitulo').textContent = 'Editar Oficina';
    document.getElementById('ofiNombre').value = d.nombre;
    document.getElementById('ofiCiudad').value = d.ciudad;
    document.getElementById('ofiTelefono').value = d.telefono;
    document.getElementById('ofiDireccion').value = d.direccion;
    document.getElementById('ofiLat').value = d.latitud;
    document.getElementById('ofiLon').value = d.longitud;
    document.getElementById('ofiRadio').value = d.radio_metros || 100;
    document.getElementById('ofiPrecision').value = d.precision_max_metros || 200;
    document.getElementById('ofiGeo').checked = Number(d.geocerca_activa) === 1;
    abrirModal();
}

async function api(payload) {
    const r = await fetch(window.location.pathname + '?ajax=1', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const t = await r.text();
    if (!t.trim()) throw new Error('Respuesta vacía.');
    let j;
    try { j = JSON.parse(t); } catch (e) { throw new Error('Respuesta no JSON: ' + t.slice(0, 200)); }
    if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error del servidor.');
    return j;
}

async function guardarOficina() {
    const btn = document.getElementById('ofiBtnGuardar');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

    try {
        await api({
            action:    'save',
            id:        Number(document.getElementById('ofiId').value),
            nombre:    document.getElementById('ofiNombre').value.trim(),
            ciudad:    document.getElementById('ofiCiudad').value.trim(),
            telefono:  document.getElementById('ofiTelefono').value.trim(),
            direccion: document.getElementById('ofiDireccion').value.trim(),
            latitud:   document.getElementById('ofiLat').value.trim(),
            longitud:  document.getElementById('ofiLon').value.trim(),
            radio_metros: Number(document.getElementById('ofiRadio').value),
            precision_max_metros: Number(document.getElementById('ofiPrecision').value),
            geocerca_activa: document.getElementById('ofiGeo').checked ? 1 : 0,
        });
        location.reload();
    } catch (e) {
        alert(e.message);
        btn.disabled = false;
        btn.innerHTML = orig;
    }
}

async function toggleOficina(id, activoActual) {
    const accion = activoActual === 1 ? '¿Desactivar' : '¿Activar';
    if (!confirm(accion + ' esta oficina?')) return;
    try {
        await api({ action: 'toggle', id: id });
        location.reload();
    } catch (e) { alert(e.message); }
}

async function eliminarOficina(id, nombre) {
    if (!confirm('¿Eliminar DEFINITIVAMENTE a "' + nombre + '"?\n\nEsta acción no se puede deshacer.')) return;
    try {
        await api({ action: 'delete', id: id });
        location.reload();
    } catch (e) { alert(e.message); }
}

document.getElementById('mOficina').addEventListener('click', e => {
    if (e.target.id === 'mOficina') cerrarModal();
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') cerrarModal();
});
</script>

<?php rrhh_footer(); ?>