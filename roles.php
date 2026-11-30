<?php
// ============================================================
// roles.php — Vista Matriz + Por Usuario
// v13.2: Matriz comparativa + categoría "Permisos de horario"
// ============================================================

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/permisos.php';

if (usuario_rol() !== 'administrador') {
    header('Location: index.php?err=sin_permiso');
    exit;
}

$msg_ok = null;
$msg_err = null;
$tab_activo = $_GET['tab'] ?? 'matriz';
$uid_sel    = (int)($_GET['uid'] ?? 0);

// ═══════════════════════════════════════════════════════════
// GUARDAR
// ═══════════════════════════════════════════════════════════
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'guardar_matriz') {
        $nuevo = [];
        foreach ($GLOBALS['ROLES_DISPONIBLES'] as $rol) {
            if ($rol === 'administrador') { $nuevo[$rol] = ['*']; continue; }
            $modulos = $_POST['modulos'][$rol] ?? [];
            $nuevo[$rol] = array_values(array_filter(
                $modulos,
                fn($m) => isset($GLOBALS['MODULOS_DISPONIBLES'][$m])
            ));
        }
        if (guardar_permisos($nuevo)) {
            $GLOBALS['PERMISOS'] = $nuevo;
            $msg_ok = 'Permisos guardados correctamente';
        } else {
            $msg_err = 'No se pudo escribir permisos.json';
        }
        $tab_activo = 'matriz';
    }

    if ($accion === 'guardar_usuario') {
        $uid = (int)($_POST['uid'] ?? 0);
        $raw = $_POST['override'] ?? [];
        $overrides = [];
        foreach ($raw as $mod => $val) {
            if ($val === '' || $val === null) continue;
            if ($val === '1') $overrides[$mod] = 1;
            elseif ($val === '0') $overrides[$mod] = 0;
        }
        if (guardar_permisos_usuario($uid, $overrides)) {
            $msg_ok = 'Permisos del usuario guardados';
        } else {
            $msg_err = 'No se pudieron guardar los permisos del usuario';
        }
        $tab_activo = 'usuarios';
        $uid_sel = $uid;
    }
}

$modulos   = $GLOBALS['MODULOS_DISPONIBLES'];
$roles     = $GLOBALS['ROLES_DISPONIBLES'];
$permisos  = $GLOBALS['PERMISOS'];

// ═══════════════════════════════════════════════════════════
// AGRUPACIÓN POR CATEGORÍA
// ═══════════════════════════════════════════════════════════
$grupos = [];
foreach ($modulos as $key => $info) {
    if (strpos($key, 'rrhh.config.') === 0)          $cat = 'rrhh_config_tabs';
    elseif (strpos($key, 'rrhh.vacaciones.') === 0)  $cat = 'rrhh_vacaciones_tabs';
    elseif (strpos($key, 'rrhh.marcaciones.') === 0) $cat = 'rrhh_marcaciones_tabs';
    elseif (strpos($key, 'rrhh.dias.') === 0)        $cat = 'rrhh_dias_tabs';
    elseif ($key === 'rrhh.permisos' || strpos($key, 'rrhh.permisos.') === 0) $cat = 'rrhh_permisos_tabs';
    else                                             $cat = explode('.', $key)[0];
    $grupos[$cat][] = ['key' => $key, 'nombre' => $info[0], 'icono' => $info[1]];
}

$orden_grupos = [
    'sms'                   => 1,
    'correo'                => 2,
    'ivr'                   => 3,
    'rrhh'                  => 4,
    'rrhh_config_tabs'      => 5,
    'rrhh_vacaciones_tabs'  => 6,
    'rrhh_marcaciones_tabs' => 7,
    'rrhh_dias_tabs'        => 8,
    'rrhh_permisos_tabs'    => 9,
    'usuarios'              => 10,
    'cuenta'                => 11,
];
uksort($grupos, function($a, $b) use ($orden_grupos) {
    return ($orden_grupos[$a] ?? 999) <=> ($orden_grupos[$b] ?? 999);
});

$nombres_cat = [
    'sms'                    => 'SMS / Mensajes',
    'correo'                 => 'Correos',
    'ivr'                    => 'Planificación IVR',
    'rrhh'                   => 'RRHH · Páginas sin pestañas',
    'rrhh_config_tabs'       => 'RRHH · Pestañas de Configuración',
    'rrhh_vacaciones_tabs'   => 'RRHH · Pestañas de Vacaciones',
    'rrhh_marcaciones_tabs'  => 'RRHH · Pestañas de Marcaciones',
    'rrhh_dias_tabs'         => 'RRHH · Pestañas de Días Laborados',
    'rrhh_permisos_tabs'     => 'RRHH · Permisos de Horario',
    'usuarios'               => 'Usuarios',
    'cuenta'                 => 'Mi Cuenta',
];

$iconos_cat = [
    'sms'                    => 'fa-sms',
    'correo'                 => 'fa-envelope',
    'ivr'                    => 'fa-calendar-alt',
    'rrhh'                   => 'fa-file-lines',
    'rrhh_config_tabs'       => 'fa-cog',
    'rrhh_vacaciones_tabs'   => 'fa-umbrella-beach',
    'rrhh_marcaciones_tabs'  => 'fa-user-clock',
    'rrhh_dias_tabs'         => 'fa-calendar-check',
    'rrhh_permisos_tabs'     => 'fa-clock-rotate-left',
    'usuarios'               => 'fa-users',
    'cuenta'                 => 'fa-key',
];

$colores_cat = [
    'sms'                    => '#0f6cbd',
    'correo'                 => '#50715e',
    'ivr'                    => '#a64d55',
    'rrhh'                   => '#6d28d9',
    'rrhh_config_tabs'       => '#0f6cbd',
    'rrhh_vacaciones_tabs'   => '#c58b1a',
    'rrhh_marcaciones_tabs'  => '#50715e',
    'rrhh_dias_tabs'         => '#6d28d9',
    'rrhh_permisos_tabs'     => '#0f6cbd',
    'usuarios'               => '#526b82',
    'cuenta'                 => '#526b82',
];

$etiqueta_corta = [
    'administrador'            => 'Admin',
    'supervisor'               => 'Super',
    'jefe_operaciones'         => 'J.Ops',
    'jefatura_general'         => 'Jefat.',
    'asistente_administrativo' => 'Asist.',
    'ejecutivo'                => 'Ejec.',
];

// ═══════════════════════════════════════════════════════════
// DATOS PARA "POR USUARIO"
// ═══════════════════════════════════════════════════════════
$lista_usuarios = permisos_lista_usuarios();
$overrides_sel = [];
$usuario_sel = null;
if ($uid_sel > 0) {
    $overrides_sel = permisos_overrides_usuario($uid_sel);
    foreach ($lista_usuarios as $u) {
        if ((int)$u['id_usuario'] === $uid_sel) { $usuario_sel = $u; break; }
    }
}

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Roles y Permisos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .rp-shell { padding: 16px 24px 40px 24px; }

        .rp-tabs {
            display: flex; gap: 4px; margin-bottom: 14px;
            border-bottom: 1px solid #dfe5ea;
        }
        .rp-tab {
            padding: 10px 18px; font-size: 12px; font-weight: 700;
            color: #7b8895; text-decoration: none;
            border-bottom: 2px solid transparent;
            display: flex; align-items: center; gap: 6px;
        }
        .rp-tab:hover { color: #526b82; }
        .rp-tab.active { color: #0f6cbd; border-bottom-color: #0f6cbd; }

        .rp-toolbar {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; background: #f8f9fa;
            border: 1px solid #dfe5ea; border-radius: 8px;
            margin-bottom: 12px;
        }
        .rp-search {
            flex: 1; max-width: 340px;
            padding: 8px 12px; border: 1px solid #dfe5ea;
            border-radius: 6px; font-size: 12px;
            font-family: inherit; color: #405469;
        }
        .rp-search:focus { outline: none; border-color: #0f6cbd;
            box-shadow: 0 0 0 3px rgba(15,108,189,.08); }
        .rp-toolbar-info {
            margin-left: auto; font-size: 10.5px; color: #7b8895;
            font-weight: 600;
        }

        .matrix-wrap {
            background: #fff;
            border: 1px solid #dfe5ea;
            border-radius: 8px;
            overflow: auto;
            max-height: calc(100vh - 260px);
        }
        .matrix {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 12px;
        }
        .matrix thead th {
            position: sticky;
            top: 0;
            background: #526b82;
            color: #fff;
            padding: 12px 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            text-align: center;
            white-space: nowrap;
            z-index: 10;
        }
        .matrix thead th:first-child {
            text-align: left;
            padding-left: 16px;
            min-width: 320px;
            left: 0;
            z-index: 20;
        }
        .matrix thead th.col-admin { background: #a64d55; }
        .matrix thead th.col-total { background: #294c72; }

        .matrix tr.cat-row td {
            background: #eaf3fb;
            padding: 8px 16px;
            font-size: 11px;
            font-weight: 700;
            color: #294c72;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-top: 2px solid #dfe5ea;
            cursor: pointer;
            user-select: none;
        }
        .matrix tr.cat-row:hover td { background: #dbe9f7; }
        .matrix tr.cat-row td.cat-info { text-align: right; font-size: 10px; color: #7b8895; }
        .matrix tr.cat-row .cat-icon { margin-right: 6px; }

        .matrix tbody tr.mod-row { transition: background .1s; }
        .matrix tbody tr.mod-row:hover td { background: #f8fbfd; }
        .matrix tbody tr.mod-row td {
            padding: 7px 16px;
            border-bottom: 1px solid #f0f4f8;
            color: #405469;
        }
        .matrix tbody tr.mod-row td:first-child {
            background: #fff;
            font-size: 11.5px;
            position: sticky;
            left: 0;
            z-index: 5;
        }
        .matrix tbody tr.mod-row:hover td:first-child { background: #f8fbfd; }
        .matrix tbody tr.mod-row td:first-child i {
            color: #94a0af; margin-right: 8px; font-size: 11px;
            width: 14px; text-align: center;
        }

        .matrix tbody tr.mod-row td.cell {
            text-align: center;
            border-left: 1px solid #f0f4f8;
        }
        .matrix tbody tr.mod-row td.cell-admin {
            background: #fdf3f4;
            border-left: 1px solid #f8e5e7;
        }

        .mchk {
            width: 20px; height: 20px;
            cursor: pointer;
            accent-color: #0f6cbd;
            transition: transform .1s;
        }
        .mchk:hover { transform: scale(1.15); }
        .mchk:disabled {
            cursor: not-allowed;
            opacity: .85;
            accent-color: #a64d55;
        }

        .matrix tfoot td {
            background: #f8f9fa;
            border-top: 2px solid #dfe5ea;
            padding: 12px 16px;
            font-size: 11.5px;
            font-weight: 700;
            color: #294c72;
            position: sticky;
            bottom: 0;
            z-index: 8;
        }
        .matrix tfoot td:first-child {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .05em;
            background: #f8f9fa;
            position: sticky;
            left: 0;
            z-index: 9;
        }
        .matrix tfoot td.cell { text-align: center; border-left: 1px solid #dfe5ea; }
        .matrix tfoot td.cell-admin { background: #fdf3f4; }

        .rp-actions {
            display: flex; gap: 8px; margin-top: 12px;
            align-items: center;
        }
        .rp-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 20px;
            border: none; border-radius: 6px;
            font-family: inherit;
            font-size: 12px; font-weight: 700;
            cursor: pointer; transition: all .12s;
            text-decoration: none;
        }
        .rp-btn-primary { background: #526b82; color: #fff; }
        .rp-btn-primary:hover { background: #435a70; }
        .rp-btn-danger { background: #fcf3f4; color: #a64d55; border: 1px solid #f3d3d6; }
        .rp-btn-danger:hover { background: #f8e5e7; }
        .rp-btn-secondary { background: #eef2f6; color: #526b82; border: 1px solid #dfe5ea; }
        .rp-btn-secondary:hover { background: #dfe5ea; }
        .rp-actions .badge-modified {
            margin-left: auto;
            font-size: 10.5px;
            color: #a64d55;
            font-weight: 700;
            display: none;
            align-items: center;
            gap: 6px;
        }
        .rp-actions .badge-modified.show { display: inline-flex; }

        .alert {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 14px; border-radius: 8px;
            font-size: 11.5px; font-weight: 600;
            border-left: 3px solid;
            margin-bottom: 11px;
        }
        .alert-ok  { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }
        .alert-err { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }

        .user-select-bar {
            display: flex; gap: 10px; align-items: flex-end;
            flex-wrap: wrap; padding: 12px 14px;
            background: #f8f9fa; border: 1px solid #dfe5ea;
            border-radius: 8px; margin-bottom: 12px;
        }
        .user-select-bar label {
            font-size: 9px; font-weight: 700; color: #7b8895;
            text-transform: uppercase; letter-spacing: .05em;
        }
        .user-select-bar select {
            padding: 7px 11px; border: 1px solid #dfe5ea;
            border-radius: 6px; font-family: inherit;
            font-size: 11.5px; color: #405469;
        }
        .ov-row {
            display: grid; grid-template-columns: 1fr 130px;
            gap: 10px; padding: 8px 14px;
            font-size: 11.5px; color: #405469;
            border-bottom: 1px solid #f4f8fb;
            align-items: center;
        }
        .ov-row:hover { background: #f8fbfd; }
        .ov-row .ov-name { display: flex; align-items: center; gap: 8px; }
        .ov-row .ov-name i { width: 14px; text-align: center; color: #7b8895; }
        .ov-row select {
            padding: 5px 8px; border: 1px solid #dfe5ea;
            border-radius: 5px; font-family: inherit;
            font-size: 10.5px; font-weight: 600;
            background: #fff; color: #405469;
        }
        .ov-row select.val-1 { border-color: #c8e0d2; background: #f2f9f4; color: #50715e; }
        .ov-row select.val-0 { border-color: #f3d3d6; background: #fcf3f4; color: #a64d55; }
        .ov-row .rol-info { font-size: 9.5px; color: #94a0af; margin-left: 4px; }
        .ov-row .rol-info.si { color: #50715e; }
        .ov-row .rol-info.no { color: #a64d55; }

        .ui-card {
            background: #fff; border: 1px solid #dfe5ea;
            border-radius: 8px; margin-bottom: 12px;
        }
        .ui-card-header {
            padding: 12px 16px; border-bottom: 1px solid #dfe5ea;
            display: flex; align-items: center; justify-content: space-between;
            gap: 10px; flex-wrap: wrap;
        }
        .ui-card-header h3 {
            margin: 0; font-size: 13px; font-weight: 700;
            color: #465d73; display: flex; align-items: center; gap: 8px;
        }
        .ui-card-header h3 i { color: #526b82; }
        .ui-card-body { padding: 0; }

        .cat-row .cat-chev {
            display: inline-block;
            margin-right: 6px;
            font-size: 9px;
            transition: transform .2s;
        }
        .cat-row.collapsed .cat-chev { transform: rotate(-90deg); }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<?php require_once __DIR__ . '/menu.php'; ?>

<div class="rp-shell">

    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas fa-shield-halved"></i></div>
        <div>
            <h1>Roles y Permisos</h1>
            <p>COBROSEC · Configura qué puede ver cada rol y cada usuario</p>
        </div>
    </div>

    <?php if ($msg_ok): ?>
        <div class="alert alert-ok"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($msg_ok) ?></div>
    <?php endif; ?>
    <?php if ($msg_err): ?>
        <div class="alert alert-err"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($msg_err) ?></div>
    <?php endif; ?>

    <div class="rp-tabs">
        <a href="?tab=matriz" class="rp-tab <?= $tab_activo === 'matriz' ? 'active' : '' ?>">
            <i class="fas fa-table-cells"></i> Matriz
        </a>
        <a href="?tab=usuarios" class="rp-tab <?= $tab_activo === 'usuarios' ? 'active' : '' ?>">
            <i class="fas fa-user"></i> Por Usuario
        </a>
    </div>

    <?php if ($tab_activo === 'matriz'): ?>
        <form method="POST" id="formMatriz">
            <input type="hidden" name="accion" value="guardar_matriz">

            <div class="rp-toolbar">
                <i class="fas fa-search" style="color:#7b8895;font-size:12px"></i>
                <input type="text" id="buscador" class="rp-search" placeholder="Buscar módulo...">
                <div class="rp-toolbar-info">
                    <i class="fas fa-info-circle"></i>
                    Click en los checkboxes para modificar permisos
                </div>
            </div>

            <div class="matrix-wrap">
                <table class="matrix" id="matrix">
                    <thead>
                        <tr>
                            <th>Módulo</th>
                            <?php foreach ($roles as $rol): ?>
                                <th class="col-<?= $rol === 'administrador' ? 'admin' : 'rol' ?>" title="<?= htmlspecialchars(etiquetaRol($rol)) ?>">
                                    <?= htmlspecialchars($etiqueta_corta[$rol] ?? $rol) ?>
                                </th>
                            <?php endforeach; ?>
                            <th class="col-total">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($grupos as $cat => $items):
                        $color = $colores_cat[$cat] ?? '#526b82';
                        $icono = $iconos_cat[$cat] ?? 'fa-folder';
                        $nombre_cat = $nombres_cat[$cat] ?? ucfirst($cat);
                        $totalGrupo = count($items);

                        $activosPorRol = [];
                        foreach ($roles as $rol) {
                            $permitidos = $permisos[$rol] ?? [];
                            $tieneTodos = in_array('*', $permitidos, true);
                            if ($rol === 'administrador') { $activosPorRol[$rol] = $totalGrupo; continue; }
                            $count = 0;
                            foreach ($items as $it) {
                                if ($tieneTodos || in_array($it['key'], $permitidos, true)) $count++;
                            }
                            $activosPorRol[$rol] = $count;
                        }
                        $totalActivosGrupo = 0;
                        foreach ($activosPorRol as $c) $totalActivosGrupo += $c;
                    ?>
                        <tr class="cat-row" data-cat="<?= $cat ?>" onclick="toggleCat(this)">
                            <td>
                                <i class="fas fa-chevron-down cat-chev"></i>
                                <i class="fas <?= $icono ?> cat-icon" style="color:<?= $color ?>"></i>
                                <?= htmlspecialchars($nombre_cat) ?>
                            </td>
                            <?php foreach ($roles as $rol): ?>
                                <td class="cell" style="text-align:center;font-family:Consolas,monospace;font-size:10.5px;color:#294c72">
                                    <span class="cat-count" data-cat="<?= $cat ?>" data-rol="<?= $rol ?>">
                                        <?= $activosPorRol[$rol] ?>/<?= $totalGrupo ?>
                                    </span>
                                </td>
                            <?php endforeach; ?>
                            <td class="cell" style="text-align:center;font-family:Consolas,monospace;font-size:10.5px">
                                <?= $totalActivosGrupo ?>
                            </td>
                        </tr>

                        <?php foreach ($items as $m):
                            $key = $m['key'];
                        ?>
                        <tr class="mod-row" data-cat="<?= $cat ?>" data-modulo="<?= htmlspecialchars(strtolower($m['nombre'])) ?>">
                            <td title="<?= htmlspecialchars($key) ?>">
                                <i class="fas <?= $m['icono'] ?>"></i>
                                <?= htmlspecialchars($m['nombre']) ?>
                            </td>
                            <?php foreach ($roles as $rol):
                                $permitidos = $permisos[$rol] ?? [];
                                $tieneTodos = in_array('*', $permitidos, true);
                                $esAdmin = ($rol === 'administrador');
                                $checked = $esAdmin || $tieneTodos || in_array($key, $permitidos, true);
                            ?>
                                <td class="cell <?= $esAdmin ? 'cell-admin' : '' ?>">
                                    <input type="checkbox"
                                           class="mchk"
                                           name="modulos[<?= $rol ?>][]"
                                           value="<?= htmlspecialchars($key) ?>"
                                           data-rol="<?= $rol ?>"
                                           data-cat="<?= $cat ?>"
                                           <?= $checked ? 'checked' : '' ?>
                                           <?= $esAdmin ? 'disabled' : '' ?>
                                           onchange="marcarModificado(); actualizarContadores();">
                                </td>
                            <?php endforeach; ?>
                            <td class="cell" style="text-align:center;font-family:Consolas,monospace;font-size:10.5px;color:#7b8895" data-total-modulo>
                                <?php
                                $tot = 0;
                                foreach ($roles as $rol) {
                                    $permitidos = $permisos[$rol] ?? [];
                                    $tieneTodos = in_array('*', $permitidos, true);
                                    if ($rol === 'administrador' || $tieneTodos || in_array($key, $permitidos, true)) $tot++;
                                }
                                echo $tot . '/' . count($roles);
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>TOTALES</td>
                            <?php foreach ($roles as $rol):
                                $permitidos = $permisos[$rol] ?? [];
                                $tieneTodos = in_array('*', $permitidos, true);
                                $count = 0;
                                foreach ($modulos as $key => $info) {
                                    if ($rol === 'administrador' || $tieneTodos || in_array($key, $permitidos, true)) $count++;
                                }
                            ?>
                                <td class="cell <?= $rol === 'administrador' ? 'cell-admin' : '' ?>" style="text-align:center;font-family:Consolas,monospace;font-size:12px;color:#294c72">
                                    <span class="total-rol" data-rol="<?= $rol ?>"><?= $count ?></span>/<?= count($modulos) ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="cell" style="text-align:center;font-size:11px">
                                <?= count($modulos) ?> módulos
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="rp-actions">
                <button type="submit" class="rp-btn rp-btn-primary">
                    <i class="fas fa-save"></i> Guardar cambios
                </button>
                <a href="?tab=matriz" class="rp-btn rp-btn-secondary" onclick="return confirm('¿Descartar cambios?')">
                    <i class="fas fa-rotate-left"></i> Resetear
                </a>
                <button type="button" class="rp-btn rp-btn-secondary" onclick="exportarCSV()">
                    <i class="fas fa-file-csv"></i> Exportar CSV
                </button>
                <span class="badge-modified" id="badgeModified">
                    <i class="fas fa-circle-exclamation"></i> Cambios sin guardar
                </span>
            </div>
        </form>
    <?php endif; ?>

    <?php if ($tab_activo === 'usuarios'): ?>
        <div class="user-select-bar">
            <div style="display:flex;flex-direction:column;gap:3px;min-width:280px">
                <label><i class="fas fa-user"></i> Seleccionar usuario</label>
                <select onchange="if(this.value) location.href='?tab=usuarios&uid='+this.value; else location.href='?tab=usuarios';">
                    <option value="">— Elegir usuario —</option>
                    <?php foreach ($lista_usuarios as $u): ?>
                        <option value="<?= $u['id_usuario'] ?>" <?= $uid_sel == $u['id_usuario'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($u['usuario']) ?> — <?= htmlspecialchars($u['nombre'] . ' ' . $u['apellido']) ?>
                            (<?= htmlspecialchars(etiquetaRol((string)$u['rol'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($usuario_sel): ?>
                <div style="font-size:10.5px;color:#7b8895">
                    Rol base: <strong style="color:#465d73"><?= htmlspecialchars(etiquetaRol((string)$usuario_sel['rol'])) ?></strong>
                    · ID #<?= (int)$usuario_sel['id_usuario'] ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (!$usuario_sel): ?>
            <div class="ui-card">
                <div style="padding:40px 20px;text-align:center;color:#94a0af;font-size:12px">
                    <i class="fas fa-user-check" style="font-size:32px;color:#c8d1da;display:block;margin-bottom:10px"></i>
                    Seleccioná un usuario para personalizar sus permisos
                </div>
            </div>
        <?php else:
            $rolBase = $usuario_sel['rol'];
            $permRol = $permisos[$rolBase] ?? [];
            $rolTieneTodo = in_array('*', $permRol, true);
        ?>
            <form method="POST">
                <input type="hidden" name="accion" value="guardar_usuario">
                <input type="hidden" name="uid" value="<?= (int)$usuario_sel['id_usuario'] ?>">

                <div class="ui-card">
                    <div class="ui-card-header">
                        <h3>
                            <i class="fas fa-user-cog"></i>
                            Permisos de <?= htmlspecialchars($usuario_sel['nombre'] . ' ' . $usuario_sel['apellido']) ?>
                        </h3>
                        <button type="submit" class="rp-btn rp-btn-primary">
                            <i class="fas fa-save"></i> Guardar
                        </button>
                    </div>
                    <div class="ui-card-body">
                        <div style="padding:12px 14px;background:#eaf3fb;font-size:10.5px;color:#1d5079;line-height:1.5;border-bottom:1px solid #dfe5ea">
                            <i class="fas fa-info-circle"></i>
                            <strong>Heredar</strong> = usa el permiso del rol base ·
                            <strong>Permitir</strong> = otorga acceso aunque el rol no lo tenga ·
                            <strong>Denegar</strong> = quita acceso aunque el rol sí lo tenga.
                        </div>

                        <?php foreach ($grupos as $cat => $items):
                            $color = $colores_cat[$cat] ?? '#526b82';
                            $icono = $iconos_cat[$cat] ?? 'fa-folder';
                            $nombre_cat = $nombres_cat[$cat] ?? ucfirst($cat);
                        ?>
                            <div style="background:#f8f9fa;padding:8px 14px;border-top:1px solid #dfe5ea;border-bottom:1px solid #dfe5ea;font-size:10.5px;font-weight:700;color:#294c72;text-transform:uppercase;letter-spacing:.04em">
                                <i class="fas <?= $icono ?>" style="color:<?= $color ?>;margin-right:6px"></i>
                                <?= htmlspecialchars($nombre_cat) ?>
                            </div>
                            <?php foreach ($items as $m):
                                $key = $m['key'];
                                $rolDa = $rolTieneTodo || in_array($key, $permRol, true);
                                $ovVal = $overrides_sel[$key] ?? null;
                            ?>
                                <div class="ov-row">
                                    <div class="ov-name">
                                        <i class="fas <?= $m['icono'] ?>"></i>
                                        <span><?= htmlspecialchars($m['nombre']) ?></span>
                                        <span class="rol-info <?= $rolDa ? 'si' : 'no' ?>">
                                            [rol: <?= $rolDa ? '✓' : '✗' ?>]
                                        </span>
                                    </div>
                                    <select name="override[<?= $key ?>]" class="val-<?= $ovVal === null ? 'x' : $ovVal ?>">
                                        <option value=""  <?= $ovVal === null ? 'selected' : '' ?>>Heredar</option>
                                        <option value="1" <?= $ovVal === 1 ? 'selected' : '' ?>>Permitir</option>
                                        <option value="0" <?= $ovVal === 0 ? 'selected' : '' ?>>Denegar</option>
                                    </select>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    <?php endif; ?>

    <div style="text-align:center;padding:16px;font-size:10px;color:#94a0af">
        <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong style="color:#526b82">COBROSEC</strong> · Roles y Permisos
    </div>
</div>

<script>
// ═══════════════════════════════════════════════════════════
// CONTADORES DINÁMICOS
// ═══════════════════════════════════════════════════════════
function actualizarContadores() {
    const totales = {};
    document.querySelectorAll('.mchk').forEach(chk => {
        const rol = chk.dataset.rol;
        if (!totales[rol]) totales[rol] = 0;
        if (chk.checked) totales[rol]++;
    });

    document.querySelectorAll('.total-rol').forEach(span => {
        const rol = span.dataset.rol;
        span.textContent = totales[rol] || 0;
    });

    document.querySelectorAll('.cat-count').forEach(span => {
        const cat = span.dataset.cat;
        const rol = span.dataset.rol;
        let activos = 0, total = 0;
        document.querySelectorAll('.mchk[data-cat="' + cat + '"][data-rol="' + rol + '"]').forEach(chk => {
            total++;
            if (chk.checked) activos++;
        });
        span.textContent = activos + '/' + total;
    });

    document.querySelectorAll('.mod-row').forEach(row => {
        let activos = 0, total = 0;
        row.querySelectorAll('.mchk').forEach(chk => {
            total++;
            if (chk.checked) activos++;
        });
        const cell = row.querySelector('[data-total-modulo]');
        if (cell) cell.textContent = activos + '/' + total;
    });
}

// ═══════════════════════════════════════════════════════════
// BADGE "CAMBIOS SIN GUARDAR" (sin beforeunload)
// ═══════════════════════════════════════════════════════════
let modificado = false;
function marcarModificado() {
    if (modificado) return;
    modificado = true;
    const badge = document.getElementById('badgeModified');
    if (badge) badge.classList.add('show');
}

// ═══════════════════════════════════════════════════════════
// COLAPSAR CATEGORÍAS
// ═══════════════════════════════════════════════════════════
function toggleCat(el) {
    const cat = el.dataset.cat;
    const estaColapsado = el.classList.toggle('collapsed');
    document.querySelectorAll('.mod-row[data-cat="' + cat + '"]').forEach(row => {
        row.style.display = estaColapsado ? 'none' : '';
    });
}

// ═══════════════════════════════════════════════════════════
// BUSCADOR
// ═══════════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', function() {
    const buscador = document.getElementById('buscador');
    if (!buscador) return;

    buscador.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        const catsVisibles = new Set();

        document.querySelectorAll('.mod-row').forEach(row => {
            const modulo = row.dataset.modulo || '';
            const visible = q === '' || modulo.includes(q);
            row.style.display = visible ? '' : 'none';
            if (visible) catsVisibles.add(row.dataset.cat);
        });

        document.querySelectorAll('.cat-row').forEach(row => {
            const cat = row.dataset.cat;
            const visible = q === '' ? true : catsVisibles.has(cat);
            row.style.display = visible ? '' : 'none';
        });
    });
});

// ═══════════════════════════════════════════════════════════
// EXPORTAR CSV
// ═══════════════════════════════════════════════════════════
function exportarCSV() {
    const roles = [];
    const rows = [];

    document.querySelectorAll('.matrix thead th').forEach(th => {
        roles.push(th.textContent.trim());
    });
    rows.push(roles);

    document.querySelectorAll('.matrix tbody tr').forEach(tr => {
        const cells = [];
        tr.querySelectorAll('td').forEach(td => {
            const chk = td.querySelector('.mchk');
            if (chk) {
                cells.push(chk.checked ? 'SI' : 'NO');
            } else {
                cells.push(td.textContent.trim().replace(/\s+/g, ' '));
            }
        });
        rows.push(cells);
    });

    const csv = rows.map(r => r.map(c => '"' + String(c).replace(/"/g, '""') + '"').join(',')).join('\n');
    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'cobrosec_permisos_' + new Date().toISOString().slice(0, 10) + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}
</script>

</body>
</html>