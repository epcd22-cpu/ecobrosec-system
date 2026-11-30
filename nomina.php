<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Nómina de Trabajadores
 * Ubicación: /rem_system/sistema-sms/nomina.php
 * Display: nombre tal como está en la BD
 * Orden: clickeable en columna nombre (A-Z / Z-A)
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../modules/RRHH1/_comun.php';
require_once __DIR__ . '/../modules/RRHH1/_permisos.php';
require_once __DIR__ . '/../modules/RRHH1/_layout.php';

rrhh_exigir('rrhh.nomina');

$pdo  = getDB();
$uid  = rrhh_usuario_id();
$csrf = rrhh_csrf();

/* ═══════════════════════════════════════════════════════
   HELPERS DE ORDEN
   ═══════════════════════════════════════════════════════ */

function nomina_orden_actual(): string {
    $o = (string)($_GET['orden'] ?? 'nombre_asc');
    return in_array($o, ['nombre_asc', 'nombre_desc'], true) ? $o : 'nombre_asc';
}

function nomina_orden_direccion(): string {
    return nomina_orden_actual() === 'nombre_desc' ? 'DESC' : 'ASC';
}

function nomina_orden_toggle(): string {
    return nomina_orden_actual() === 'nombre_asc' ? 'nombre_desc' : 'nombre_asc';
}

function nomina_link_orden(): string {
    $params = $_GET;
    $params['orden'] = nomina_orden_toggle();
    return '?' . http_build_query($params);
}

/* ═══════════════════════════════════════════════════════
   EXPORT CSV
   ═══════════════════════════════════════════════════════ */

if (($_GET['export'] ?? '') === 'csv') {
    $q       = trim((string)($_GET['q'] ?? ''));
    $oficina = trim((string)($_GET['oficina'] ?? ''));
    $cargo   = trim((string)($_GET['cargo'] ?? ''));
    $activoF = (string)($_GET['activo'] ?? '');
    $dir     = nomina_orden_direccion();

    $where  = [];
    $params = [];

    if ($q !== '') {
        $where[]  = "(cedula LIKE ? OR nombre LIKE ? OR email LIKE ? OR telefono LIKE ?)";
        $like = '%' . $q . '%';
        $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
    }
    if ($oficina !== '') { $where[] = "oficina = ?"; $params[] = $oficina; }
    if ($cargo   !== '') { $where[] = "cargo = ?";   $params[] = $cargo; }
    if ($activoF === '0' || $activoF === '1') { $where[] = "activo = ?"; $params[] = (int)$activoF; }

    $sql = "SELECT cedula, nombre, email, telefono, oficina, cargo, activo FROM nomina_trabajadores";
    if ($where) $sql .= " WHERE " . implode(' AND ', $where);
    $sql .= " ORDER BY nombre $dir";

    $st = $pdo->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll();

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="nomina_trabajadores_' . date('Y-m-d') . '.csv"');
    header('Cache-Control: no-store');

    echo "\xEF\xBB\xBF";

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nombre completo', 'Cédula', 'Email', 'Teléfono', 'Empresa', 'Cargo', 'Estado']);
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['nombre'],
            $r['cedula'],
            $r['email'] ?? '',
            $r['telefono'] ?? '',
            $r['oficina'] ?? '',
            $r['cargo'] ?? '',
            ((int)$r['activo'] === 1) ? 'Activo' : 'Inactivo',
        ]);
    }
    fclose($out);
    exit;
}

/* ═══════════════════════════════════════════════════════
   AJAX · CRUD
   ═══════════════════════════════════════════════════════ */

if (($_GET['ajax'] ?? '') === '1' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($in)) $in = [];

    $accion = (string)($in['accion'] ?? '');

    try {
        if ($accion === 'save') {
            $id       = (int)($in['id'] ?? 0);
            $cedula   = trim((string)($in['cedula'] ?? ''));
            $nombre   = trim((string)($in['nombre'] ?? ''));
            $email    = trim((string)($in['email'] ?? ''));
            $telefono = trim((string)($in['telefono'] ?? ''));
            $oficina  = trim((string)($in['oficina'] ?? ''));
            $cargo    = trim((string)($in['cargo'] ?? ''));
            $activo   = !empty($in['activo']) ? 1 : 0;
            $notas    = trim((string)($in['notas'] ?? ''));

            if ($cedula === '' || $nombre === '') {
                rrhh_json(['ok'=>false,'mensaje'=>'Cédula y nombre son obligatorios.'], 422);
            }

            if ($id <= 0) {
                $st = $pdo->prepare("SELECT id FROM nomina_trabajadores WHERE cedula = ? LIMIT 1");
                $st->execute([$cedula]);
                if ($st->fetchColumn()) {
                    rrhh_json(['ok'=>false,'mensaje'=>'Ya existe un trabajador con esa cédula.'], 422);
                }

                $pdo->prepare("
                    INSERT INTO nomina_trabajadores
                    (cedula, nombre, email, telefono, oficina, cargo, activo, notas)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([$cedula, $nombre, $email ?: null, $telefono ?: null,
                             $oficina ?: null, $cargo ?: null, $activo, $notas ?: null]);

                rrhh_json(['ok'=>true, 'mensaje'=>'Trabajador creado.', 'id'=>(int)$pdo->lastInsertId()]);
            }

            $pdo->prepare("
                UPDATE nomina_trabajadores
                SET cedula = ?, nombre = ?, email = ?, telefono = ?,
                    oficina = ?, cargo = ?, activo = ?, notas = ?
                WHERE id = ?
            ")->execute([$cedula, $nombre, $email ?: null, $telefono ?: null,
                         $oficina ?: null, $cargo ?: null, $activo, $notas ?: null, $id]);

            rrhh_json(['ok'=>true, 'mensaje'=>'Trabajador actualizado.']);
        }

        if ($accion === 'toggle_activo') {
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);

            $st = $pdo->prepare("SELECT activo FROM nomina_trabajadores WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $actual = $st->fetchColumn();
            if ($actual === false) rrhh_json(['ok'=>false,'mensaje'=>'Trabajador no encontrado.'], 404);

            $nuevo = ((int)$actual === 1) ? 0 : 1;
            $pdo->prepare("UPDATE nomina_trabajadores SET activo = ? WHERE id = ?")
                ->execute([$nuevo, $id]);

            rrhh_json(['ok'=>true, 'mensaje'=> $nuevo ? 'Activado.' : 'Desactivado.']);
        }

        if ($accion === 'delete') {
            $id = (int)($in['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok'=>false,'mensaje'=>'ID inválido.'], 422);

            $pdo->prepare("DELETE FROM nomina_trabajadores WHERE id = ?")->execute([$id]);
            rrhh_json(['ok'=>true, 'mensaje'=>'Trabajador eliminado.']);
        }

        rrhh_json(['ok'=>false,'mensaje'=>'Acción no válida.'], 404);

    } catch (Throwable $e) {
        rrhh_json(['ok'=>false,'mensaje'=>$e->getMessage()], 500);
    }
}

/* ═══════════════════════════════════════════════════════
   FILTROS Y CONSULTA
   ═══════════════════════════════════════════════════════ */

$q       = trim((string)($_GET['q'] ?? ''));
$oficina = trim((string)($_GET['oficina'] ?? ''));
$cargo   = trim((string)($_GET['cargo'] ?? ''));
$activoF = (string)($_GET['activo'] ?? '');
$orden   = nomina_orden_actual();
$dir     = nomina_orden_direccion();

$where  = [];
$params = [];

if ($q !== '') {
    $where[]  = "(cedula LIKE ? OR nombre LIKE ? OR email LIKE ? OR telefono LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($oficina !== '') { $where[] = "oficina = ?"; $params[] = $oficina; }
if ($cargo   !== '') { $where[] = "cargo = ?";   $params[] = $cargo; }
if ($activoF === '0' || $activoF === '1') { $where[] = "activo = ?"; $params[] = (int)$activoF; }

$sql = "SELECT * FROM nomina_trabajadores";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY nombre $dir";

$st = $pdo->prepare($sql);
$st->execute($params);
$trabajadores = $st->fetchAll();

$oficinasUnicas = $pdo->query("
    SELECT DISTINCT oficina FROM nomina_trabajadores
    WHERE oficina IS NOT NULL AND oficina <> ''
    ORDER BY oficina
")->fetchAll(PDO::FETCH_COLUMN);

$cargosUnicos = $pdo->query("
    SELECT DISTINCT cargo FROM nomina_trabajadores
    WHERE cargo IS NOT NULL AND cargo <> ''
    ORDER BY cargo
")->fetchAll(PDO::FETCH_COLUMN);

$totales = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) AS activos,
        SUM(CASE WHEN activo = 0 THEN 1 ELSE 0 END) AS inactivos
    FROM nomina_trabajadores
")->fetch();

rrhh_header('Nómina de Trabajadores', 'Listado completo del personal con filtros y exportación.', 'fa-user-tie');
?>

<style>
.nom-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
@media (max-width: 600px) { .nom-kpis { grid-template-columns: 1fr; } }
.nom-kpi {
    padding: 12px 14px; background: #fff; border: 1px solid #dfe5ea;
    border-radius: 10px; position: relative; overflow: hidden;
}
.nom-kpi::before {
    content: ""; position: absolute; top: 0; left: 0;
    width: 3px; height: 100%; background: #526b82;
}
.nom-kpi.ok::before  { background: #2f7d4a; }
.nom-kpi.off::before { background: #a64d55; }
.nom-kpi .label {
    font-size: 9.5px; text-transform: uppercase; color: #7b8895;
    font-weight: 700; letter-spacing: .05em;
}
.nom-kpi .value {
    font-family: 'Consolas', monospace; font-size: 24px;
    font-weight: 700; color: #173a5e; line-height: 1.1; margin-top: 4px;
}

.nom-filter {
    display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-end;
    padding: 12px 14px; background: #fff; border: 1px solid #dfe5ea;
    border-radius: 10px; margin-bottom: 14px;
}
.nom-filter .field { display: flex; flex-direction: column; }
.nom-filter label {
    font-size: 9.5px; text-transform: uppercase; color: #7b8895;
    font-weight: 700; letter-spacing: .05em; margin-bottom: 3px;
}
.nom-filter input, .nom-filter select {
    height: 34px; padding: 0 10px; border: 1px solid #d7dfe6;
    border-radius: 6px; font-size: 11px; background: #fff; color: #405469;
}
.nom-filter input:focus, .nom-filter select:focus {
    border-color: #526b82; outline: none;
}

/* ═══ Tabla ═══ */
.nom-table { width: 100%; border-collapse: collapse; }
.nom-table th {
    padding: 8px 10px !important; font-size: 10px; text-transform: uppercase;
    letter-spacing: .04em; text-align: left; background: #f7f9fb;
    border-bottom: 1px solid #dfe5ea; color: #7b8895; font-weight: 700;
}
.nom-table td {
    padding: 8px 10px !important; font-size: 11px; color: #405469;
    border-bottom: 1px solid #eef2f6;
}
.nom-table tr:hover td { background: #fafbfd; }
.nom-table tr.inactivo td { opacity: .55; }

/* ═══ Header ordenable ═══ */
.nom-th-sort { display: inline-flex; align-items: center; gap: 5px; text-decoration: none; color: #7b8895; transition: color .12s; }
.nom-th-sort:hover { color: #294c72; }
.nom-th-sort.active { color: #294c72; font-weight: 700; }
.nom-th-sort .arrow { display: inline-flex; align-items: center; font-size: 9px; opacity: .35; transition: opacity .12s; }
.nom-th-sort:hover .arrow { opacity: .8; }
.nom-th-sort.active .arrow { opacity: 1; color: #c58b1a; }

.nom-nombre {
    font-weight: 700; color: #294c72; font-size: 12px;
    letter-spacing: .02em; line-height: 1.35;
}

.nom-cedula {
    font-family: 'Consolas', monospace; font-weight: 700; color: #465d73;
}
.nom-email { font-size: 10px; color: #7b8895; }

.nom-badge {
    display: inline-block; padding: 3px 8px; border-radius: 5px;
    font-size: 10px; font-weight: 700;
}
.nom-badge.on  { background: #e6f4ec; color: #2f7d4a; }
.nom-badge.off { background: #fcf3f4; color: #a64d55; }

.nom-actions { display: flex; gap: 4px; justify-content: flex-end; }
.nom-icon-btn {
    width: 28px; height: 28px; padding: 0;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: 6px; border: 1px solid #d7dfe6;
    background: #fff; color: #526b82; cursor: pointer; font-size: 11px;
    transition: all .12s;
}
.nom-icon-btn:hover { background: #eaf3fb; border-color: #0f6cbd; }
.nom-icon-btn.danger { color: #a64d55; border-color: #f3d3d6; }
.nom-icon-btn.danger:hover { background: #fcf3f4; border-color: #a64d55; }

.nom-modal {
    display: none; position: fixed; inset: 0; z-index: 5000;
    background: rgba(0,0,0,.35); align-items: center; justify-content: center; padding: 18px;
}
.nom-modal.visible { display: flex; }
.nom-dialog {
    width: min(680px, 100%); background: #fff; border-radius: 10px;
    padding: 20px; max-height: 92vh; overflow-y: auto;
}
.nom-dialog h3 { margin: 0 0 14px; font-size: 15px; color: #294c72; }
.nom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
@media (max-width: 600px) { .nom-grid { grid-template-columns: 1fr; } }
.nom-grid .full { grid-column: 1 / -1; }
.nom-grid label {
    display: block; font-size: 10px; text-transform: uppercase;
    color: #7b8895; font-weight: 700; margin-bottom: 3px;
}
.nom-grid input, .nom-grid select, .nom-grid textarea {
    width: 100%; padding: 8px 10px; border: 1px solid #d7dfe6;
    border-radius: 6px; font-size: 12px; font-family: inherit;
}
.nom-grid textarea { resize: vertical; min-height: 60px; }
.nom-dialog-foot {
    display: flex; justify-content: flex-end; gap: 8px;
    margin-top: 16px; padding-top: 14px; border-top: 1px solid #e0e5e9;
}

.nom-hint {
    font-size: 10px; color: #94a0af; margin-top: 4px; display: block;
    text-transform: none; letter-spacing: 0; font-weight: 400;
}
.nom-hint code {
    background: #f4f7fa; padding: 1px 5px; border-radius: 3px;
    font-family: 'Consolas', monospace; font-size: 10px; color: #405469;
}

.nom-check-line {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 0; font-size: 12px; color: #405469;
}
.nom-check-line input[type=checkbox] { width: auto; }
</style>

<!-- KPIs -->
<div class="nom-kpis">
    <div class="nom-kpi">
        <div class="label">Total trabajadores</div>
        <div class="value"><?= (int)$totales['total'] ?></div>
    </div>
    <div class="nom-kpi ok">
        <div class="label">Activos</div>
        <div class="value"><?= (int)$totales['activos'] ?></div>
    </div>
    <div class="nom-kpi off">
        <div class="label">Inactivos</div>
        <div class="value"><?= (int)$totales['inactivos'] ?></div>
    </div>
</div>

<!-- Barra de filtros -->
<form method="get" class="nom-filter">
    <input type="hidden" name="orden" value="<?= h($orden) ?>">
    <div class="field" style="flex:1;min-width:220px">
        <label>Buscar</label>
        <input type="text" name="q" value="<?= h($q) ?>" placeholder="Cédula, nombre, email o teléfono">
    </div>
    <div class="field" style="min-width:180px">
        <label>Empresa</label>
        <select name="oficina">
            <option value="">Todas</option>
            <?php foreach ($oficinasUnicas as $o): ?>
                <option value="<?= h($o) ?>" <?= $oficina === $o ? 'selected' : '' ?>><?= h($o) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field" style="min-width:180px">
        <label>Cargo</label>
        <select name="cargo">
            <option value="">Todos</option>
            <?php foreach ($cargosUnicos as $c): ?>
                <option value="<?= h($c) ?>" <?= $cargo === $c ? 'selected' : '' ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="field" style="min-width:130px">
        <label>Estado</label>
        <select name="activo">
            <option value=""  <?= $activoF === ''  ? 'selected' : '' ?>>Todos</option>
            <option value="1" <?= $activoF === '1' ? 'selected' : '' ?>>Activos</option>
            <option value="0" <?= $activoF === '0' ? 'selected' : '' ?>>Inactivos</option>
        </select>
    </div>
    <button type="submit" class="ui-btn primary"><i class="fas fa-filter"></i> Filtrar</button>
    <a href="?" class="ui-btn secondary"><i class="fas fa-times"></i> Limpiar</a>
    <a href="?export=csv&<?= http_build_query(['q'=>$q,'oficina'=>$oficina,'cargo'=>$cargo,'activo'=>$activoF,'orden'=>$orden]) ?>"
       class="ui-btn secondary"><i class="fas fa-download"></i> Exportar CSV</a>
    <button type="button" class="ui-btn primary" style="margin-left:auto" onclick="nuevoTrabajador()">
        <i class="fas fa-plus"></i> Nuevo
    </button>
</form>

<!-- Tabla -->
<div class="ui-card">
    <div style="overflow-x:auto">
        <table class="nom-table">
            <thead>
    <tr>
        <th>Cédula</th>
        <th>
            <a href="<?= h(nomina_link_orden()) ?>" class="nom-th-sort <?= $orden !== 'nombre_asc' && $orden !== 'nombre_desc' ? '' : 'active' ?>">
                Nombre completo
            </a>
        </th>
        <th>Contacto</th>
        <th>Empresa</th>
        <th>Cargo</th>
        <th style="text-align:center">Estado</th>
        <th style="text-align:right">Acciones</th>
    </tr>
</thead>
            <tbody>
            <?php if (!$trabajadores): ?>
                <tr>
                    <td colspan="7" style="text-align:center;padding:24px;color:#7b8895">
                        No hay trabajadores que coincidan con los filtros.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($trabajadores as $t):
                $activo = (int)$t['activo'] === 1;
                $data = [
                    'id'       => (int)$t['id'],
                    'cedula'   => (string)$t['cedula'],
                    'nombre'   => (string)$t['nombre'],
                    'email'    => (string)($t['email'] ?? ''),
                    'telefono' => (string)($t['telefono'] ?? ''),
                    'oficina'  => (string)($t['oficina'] ?? ''),
                    'cargo'    => (string)($t['cargo'] ?? ''),
                    'activo'   => $activo ? 1 : 0,
                    'notas'    => (string)($t['notas'] ?? ''),
                ];
            ?>
                <tr class="<?= $activo ? '' : 'inactivo' ?>">
                    <td class="nom-cedula"><?= h($t['cedula']) ?></td>
                    <td>
                        <div class="nom-nombre"><?= h($t['nombre']) ?></div>
                    </td>
                    <td>
                        <?php if ($t['email']): ?>
                            <div class="nom-email"><i class="fas fa-envelope"></i> <?= h($t['email']) ?></div>
                        <?php endif; ?>
                        <?php if ($t['telefono']): ?>
                            <div class="nom-email"><i class="fas fa-phone"></i> <?= h($t['telefono']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?= h($t['oficina'] ?? '—') ?></td>
                    <td><?= h($t['cargo'] ?? '—') ?></td>
                    <td style="text-align:center">
                        <?php if ($activo): ?>
                            <span class="nom-badge on"><i class="fas fa-check"></i> Activo</span>
                        <?php else: ?>
                            <span class="nom-badge off"><i class="fas fa-times"></i> Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="nom-actions">
                            <button type="button" class="nom-icon-btn"
                                    onclick='editarTrabajador(<?= json_encode($data, JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Editar">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button type="button" class="nom-icon-btn <?= $activo ? 'danger' : '' ?>"
                                    onclick="toggleActivo(<?= (int)$t['id'] ?>, <?= $activo ? 1 : 0 ?>)"
                                    title="<?= $activo ? 'Desactivar' : 'Activar' ?>">
                                <i class="fas <?= $activo ? 'fa-ban' : 'fa-rotate-left' ?>"></i>
                            </button>
                            <button type="button" class="nom-icon-btn danger"
                                    onclick="eliminarTrabajador(<?= (int)$t['id'] ?>, '<?= h(addslashes((string)$t['nombre'])) ?>')"
                                    title="Eliminar">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal crear/editar -->
<div id="mNomina" class="nom-modal">
    <div class="nom-dialog">
        <h3 id="nomTitulo">Nuevo trabajador</h3>
        <input type="hidden" id="nomId" value="0">

        <div class="nom-grid">
            <div>
                <label>Cédula *</label>
                <input type="text" id="nomCedula" maxlength="10" required
                       style="font-family:'Consolas',monospace">
            </div>
            <div>
                <label>Teléfono</label>
                <input type="text" id="nomTelefono" maxlength="20">
            </div>

            <div class="full">
                <label>Nombre completo *</label>
                <input type="text" id="nomNombre" required maxlength="150"
                       placeholder="NOMBRES APELLIDOS" style="text-transform:uppercase">
                <span class="nom-hint">
                    Formato: <code>NOMBRES APELLIDOS</code> — Ej: <code>MARCELO VLADIMIR GRANIZO BASTIDAS</code>
                </span>
            </div>

            <div class="full">
                <label>Email</label>
                <input type="email" id="nomEmail" maxlength="150">
            </div>

            <div>
                <label>Empresa / Área</label>
                <input type="text" id="nomOficina" maxlength="60"
                       placeholder="COBROSEC, EDMA, ADMINISTRATIVO...">
            </div>
            <div>
                <label>Cargo</label>
                <input type="text" id="nomCargo" maxlength="80"
                       placeholder="GESTOR TELEFONICO, JEFE...">
            </div>

            <div class="full">
                <label>Notas internas <small style="text-transform:none;color:#94a0af;font-weight:400">(no se muestran en la tabla)</small></label>
                <textarea id="nomNotas" rows="3"
                          placeholder="Datos adicionales internos..."></textarea>
            </div>

            <div class="full">
                <label class="nom-check-line">
                    <input type="checkbox" id="nomActivo" checked>
                    <span>Trabajador activo</span>
                </label>
            </div>
        </div>

        <div class="nom-dialog-foot">
            <button type="button" class="ui-btn secondary" onclick="cerrarModal()">Cancelar</button>
            <button type="button" class="ui-btn primary" id="nomBtnGuardar" onclick="guardarTrabajador()">
                <i class="fas fa-save"></i> Guardar
            </button>
        </div>
    </div>
</div>

<script>
function abrirModal()   { document.getElementById('mNomina').classList.add('visible'); }
function cerrarModal()  { document.getElementById('mNomina').classList.remove('visible'); }

function nuevoTrabajador() {
    document.getElementById('nomId').value = '0';
    document.getElementById('nomTitulo').textContent = 'Nuevo trabajador';
    document.getElementById('nomCedula').value = '';
    document.getElementById('nomNombre').value = '';
    document.getElementById('nomEmail').value = '';
    document.getElementById('nomTelefono').value = '';
    document.getElementById('nomOficina').value = '';
    document.getElementById('nomCargo').value = '';
    document.getElementById('nomNotas').value = '';
    document.getElementById('nomActivo').checked = true;
    abrirModal();
}

function editarTrabajador(d) {
    document.getElementById('nomId').value = d.id;
    document.getElementById('nomTitulo').textContent = 'Editar trabajador';
    document.getElementById('nomCedula').value = d.cedula;
    document.getElementById('nomNombre').value = d.nombre;
    document.getElementById('nomEmail').value = d.email;
    document.getElementById('nomTelefono').value = d.telefono;
    document.getElementById('nomOficina').value = d.oficina;
    document.getElementById('nomCargo').value = d.cargo;
    document.getElementById('nomNotas').value = d.notas;
    document.getElementById('nomActivo').checked = d.activo === 1;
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

async function guardarTrabajador() {
    const btn = document.getElementById('nomBtnGuardar');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

    try {
        await api({
            accion:    'save',
            id:        Number(document.getElementById('nomId').value),
            cedula:    document.getElementById('nomCedula').value.trim(),
            nombre:    document.getElementById('nomNombre').value.trim(),
            email:     document.getElementById('nomEmail').value.trim(),
            telefono:  document.getElementById('nomTelefono').value.trim(),
            oficina:   document.getElementById('nomOficina').value.trim(),
            cargo:     document.getElementById('nomCargo').value.trim(),
            notas:     document.getElementById('nomNotas').value.trim(),
            activo:    document.getElementById('nomActivo').checked ? 1 : 0,
        });
        location.reload();
    } catch (e) {
        alert(e.message);
        btn.disabled = false;
        btn.innerHTML = orig;
    }
}

async function toggleActivo(id, activoActual) {
    const accion = activoActual === 1 ? '¿Desactivar' : '¿Activar';
    if (!confirm(accion + ' este trabajador?')) return;
    try {
        await api({ accion: 'toggle_activo', id: id });
        location.reload();
    } catch (e) { alert(e.message); }
}

async function eliminarTrabajador(id, nombre) {
    if (!confirm('¿Eliminar DEFINITIVAMENTE a ' + nombre + '?\n\nEsta acción no se puede deshacer.')) return;
    try {
        await api({ accion: 'delete', id: id });
        location.reload();
    } catch (e) { alert(e.message); }
}

document.getElementById('nomCedula').addEventListener('input', function() {
    this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
});

document.getElementById('nomNombre').addEventListener('input', function() {
    const pos = this.selectionStart;
    this.value = this.value.toUpperCase().replace(/[ÁÀÄÂÃ]/g, 'A')
                                              .replace(/[ÉÈËÊ]/g, 'E')
                                              .replace(/[ÍÌÏÎ]/g, 'I')
                                              .replace(/[ÓÒÖÔÕ]/g, 'O')
                                              .replace(/[ÚÙÜÛ]/g, 'U');
    this.setSelectionRange(pos, pos);
});

document.getElementById('mNomina').addEventListener('click', e => {
    if (e.target.id === 'mNomina') cerrarModal();
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') cerrarModal();
});
</script>

<?php rrhh_footer(); ?>