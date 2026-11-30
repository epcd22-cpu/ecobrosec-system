<?php
require_once 'config.php';

$ext_checks = [
    'mbstring' => ['name' => 'mbstring', 'desc' => 'Manejo de strings UTF-8', 'ok' => extension_loaded('mbstring')],
    'curl' => ['name' => 'curl', 'desc' => 'Peticiones HTTP al OpenVox', 'ok' => extension_loaded('curl')],
    'pdo_mysql' => ['name' => 'pdo_mysql', 'desc' => 'Conexión a MySQL', 'ok' => extension_loaded('pdo_mysql')],
    'json' => ['name' => 'json', 'desc' => 'Parseo de respuestas JSON', 'ok' => extension_loaded('json')],
    'openssl' => ['name' => 'openssl', 'desc' => 'Conexiones seguras', 'ok' => extension_loaded('openssl')],
];

$func_checks = [
    'getDB' => function_exists('getDB'),
    'getPuertosActivos' => function_exists('getPuertosActivos'),
    'obtenerPuerto' => function_exists('obtenerPuerto'),
    'consultarPuerto' => function_exists('consultarPuerto'),
    'enviarSMS' => function_exists('enviarSMS'),
    'procesarCSV' => function_exists('procesarCSV'),
    'limpiarTexto' => function_exists('limpiarTexto'),
    'dividirMensaje' => function_exists('dividirMensaje'),
    'puertoRealOpenVox' => function_exists('puertoRealOpenVox'),
    'debugLog' => function_exists('debugLog'),
];

$db_check = false; $db_error = '';
$puertos_activos = [];
try {
    $pdo = getDB();
    $db_check = true;
    $puertos_activos = getPuertosActivos();
} catch (Exception $e) {
    $db_error = $e->getMessage();
}

$tunel_check = testConexionOpenVox();
$test_limpiar = limpiarTexto('María José - Prueba');
$test_limpiar_ok = ($test_limpiar === 'Maria Jose - Prueba');

$test_puerto_6 = puertoRealOpenVox(6);
$test_puerto_7 = puertoRealOpenVox(7);
$test_puerto_11 = puertoRealOpenVox(11);
$test_puerto_ok = ($test_puerto_6 === '2.6' && $test_puerto_7 === '2.7' && $test_puerto_11 === '3.11');

$php_version = phpversion();
$php_ok = version_compare($php_version, '7.4.0', '>=');

$uploads_size = 0;
if (is_dir(CARPETA_UPLOADS)) {
    foreach (glob(CARPETA_UPLOADS . '*') as $f) { if (is_file($f)) $uploads_size += filesize($f); }
}
$log_size = file_exists(__DIR__ . '/debug.log') ? filesize(__DIR__ . '/debug.log') : 0;

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificar Sistema - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        /* ====== Ajustes específicos de la pantalla ====== */

        /* Stats bar */
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:700px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
        .stat-icon.indigo{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.red{background:#fcf3f4;color:#a64d55}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-info .v{font-size:17px;font-weight:700;font-family:'Consolas',monospace;line-height:1;color:#173a5e}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;font-weight:700;margin-top:3px;letter-spacing:.05em}

        /* Card head */
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea;gap:10px;flex-wrap:wrap}
        .card-head h3{margin:0;color:#465d73;font-size:13px;font-weight:650;display:flex;align-items:center;gap:6px}
        .card-head h3 i{color:#526b82;font-size:12px}

        /* Check items */
        .check-item{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 12px;border-radius:7px;margin-bottom:6px;border:1px solid}
        .check-item.ok{background:#f2f9f4;border-color:#c8e0d2}
        .check-item.fail{background:#fcf3f4;border-color:#f3d3d6}
        .check-item.warn{background:#fdf3e3;border-color:#f0d9b0}
        .check-left{display:flex;align-items:center;gap:10px;flex:1}
        .check-icon{width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;flex-shrink:0;color:#fff}
        .check-item.ok .check-icon{background:#50715e}
        .check-item.fail .check-icon{background:#a64d55}
        .check-item.warn .check-icon{background:#c58b1a}
        .check-name{font-size:11px;font-weight:700;color:#405469;font-family:'Consolas',monospace}
        .check-desc{font-size:10px;color:#7b8895;margin-top:2px}

        /* Badges */
        .badge{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:5px;font-size:9.5px;font-weight:700;font-family:'Consolas',monospace;text-transform:uppercase}
        .badge-ok{background:#50715e;color:#fff}
        .badge-err{background:#a64d55;color:#fff}
        .badge-warn{background:#c58b1a;color:#fff}

        /* Info rows */
        .info-row{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e8edf2;font-size:11px}
        .info-row:last-child{border-bottom:none}
        .info-row .k{color:#7b8895;font-weight:600}
        .info-row .v{color:#173a5e;font-weight:700;font-family:'Consolas',monospace}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>
    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;max-width:1200px">

        <!-- PAGE TITLE -->
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-heartbeat"></i></div>
            <div>
                <h1>Verificar Sistema</h1>
                <p>Estado completo de PHP, extensiones, funciones y conexión</p>
            </div>
        </div>

        <?php 
        $total_checks = count($ext_checks) + count($func_checks) + 5;
        $passed = 0;
        foreach ($ext_checks as $c) if ($c['ok']) $passed++;
        foreach ($func_checks as $c) if ($c) $passed++;
        if ($php_ok) $passed++;
        if ($db_check) $passed++;
        if ($tunel_check) $passed++;
        if ($test_limpiar_ok) $passed++;
        if ($test_puerto_ok) $passed++;
        $health_pct = round(($passed / $total_checks) * 100);
        ?>
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon <?= $health_pct >= 90 ? 'green' : ($health_pct >= 60 ? 'amber' : 'red') ?>"><i class="fas fa-shield-alt"></i></div>
                <div class="stat-info"><div class="v"><?= $health_pct ?>%</div><div class="l">Estado general</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-check-double"></i></div>
                <div class="stat-info"><div class="v"><?= $passed ?>/<?= $total_checks ?></div><div class="l">Checks OK</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon <?= $tunel_check ? 'green' : 'red' ?>"><i class="fas fa-plug"></i></div>
                <div class="stat-info"><div class="v"><?= $tunel_check ? 'OK' : 'FAIL' ?></div><div class="l">Túnel SSH</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-microchip"></i></div>
                <div class="stat-info"><div class="v"><?= count($puertos_activos) ?></div><div class="l">Puertos activos</div></div>
            </div>
        </div>

        <!-- INFO SISTEMA -->
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-info-circle"></i> Información del Sistema</h3>
            </div>
            <div class="info-row"><span class="k">Versión PHP</span><span class="v"><?= $php_version ?></span></div>
            <div class="info-row"><span class="k">Servidor</span><span class="v"><?= php_uname('s') ?> <?= php_uname('r') ?></span></div>
            <div class="info-row"><span class="k">Memoria límite</span><span class="v"><?= ini_get('memory_limit') ?></span></div>
            <div class="info-row"><span class="k">Time limit</span><span class="v"><?= ini_get('max_execution_time') ?>s</span></div>
            <div class="info-row"><span class="k">Tamaño logs</span><span class="v"><?= number_format($log_size / 1024, 2) ?> KB</span></div>
            <div class="info-row"><span class="k">Archivos subidos</span><span class="v"><?= number_format($uploads_size / 1024, 2) ?> KB</span></div>
        </div>

        <!-- EXTENSIONES PHP -->
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-puzzle-piece"></i> Extensiones PHP</h3>
            </div>
            <?php foreach ($ext_checks as $c): ?>
                <div class="check-item <?= $c['ok'] ? 'ok' : 'fail' ?>">
                    <div class="check-left">
                        <div class="check-icon"><i class="fas fa-<?= $c['ok'] ? 'check' : 'times' ?>"></i></div>
                        <div>
                            <div class="check-name"><?= $c['name'] ?></div>
                            <div class="check-desc"><?= $c['desc'] ?></div>
                        </div>
                    </div>
                    <span class="badge <?= $c['ok'] ? 'badge-ok' : 'badge-err' ?>"><?= $c['ok'] ? 'OK' : 'FALTA' ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- FUNCIONES -->
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-code"></i> Funciones del Sistema</h3>
            </div>
            <?php foreach ($func_checks as $name => $ok): ?>
                <div class="check-item <?= $ok ? 'ok' : 'fail' ?>">
                    <div class="check-left">
                        <div class="check-icon"><i class="fas fa-<?= $ok ? 'check' : 'times' ?>"></i></div>
                        <div>
                            <div class="check-name"><?= $name ?>()</div>
                            <div class="check-desc">Función de config.php</div>
                        </div>
                    </div>
                    <span class="badge <?= $ok ? 'badge-ok' : 'badge-err' ?>"><?= $ok ? 'DEFINIDA' : 'FALTA' ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CONEXIONES -->
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-link"></i> Conexiones</h3>
            </div>
            
            <div class="check-item <?= $db_check ? 'ok' : 'fail' ?>">
                <div class="check-left">
                    <div class="check-icon"><i class="fas fa-<?= $db_check ? 'check' : 'times' ?>"></i></div>
                    <div>
                        <div class="check-name">Base de Datos MySQL</div>
                        <div class="check-desc"><?= $db_check ? 'Conexión exitosa a ' . DB_NAME : htmlspecialchars($db_error) ?></div>
                    </div>
                </div>
                <span class="badge <?= $db_check ? 'badge-ok' : 'badge-err' ?>"><?= $db_check ? 'OK' : 'ERROR' ?></span>
            </div>

            <div class="check-item <?= $tunel_check ? 'ok' : 'fail' ?>">
                <div class="check-left">
                    <div class="check-icon"><i class="fas fa-<?= $tunel_check ? 'check' : 'times' ?>"></i></div>
                    <div>
                        <div class="check-name">Túnel SSH al OpenVox</div>
                        <div class="check-desc"><?= $tunel_check ? 'Túnel activo en ' . GATEWAY_IP . ':' . GATEWAY_PUERTO : 'Sin conexión. Verifica que plink.exe esté corriendo.' ?></div>
                    </div>
                </div>
                <span class="badge <?= $tunel_check ? 'badge-ok' : 'badge-err' ?>"><?= $tunel_check ? 'ACTIVO' : 'CAÍDO' ?></span>
            </div>

            <div class="check-item <?= $test_limpiar_ok ? 'ok' : 'fail' ?>">
                <div class="check-left">
                    <div class="check-icon"><i class="fas fa-<?= $test_limpiar_ok ? 'check' : 'times' ?>"></i></div>
                    <div>
                        <div class="check-name">Normalización de texto</div>
                        <div class="check-desc">'María José - Prueba' → '<?= htmlspecialchars($test_limpiar) ?>'</div>
                    </div>
                </div>
                <span class="badge <?= $test_limpiar_ok ? 'badge-ok' : 'badge-err' ?>"><?= $test_limpiar_ok ? 'OK' : 'FALLO' ?></span>
            </div>

            <div class="check-item <?= $test_puerto_ok ? 'ok' : 'fail' ?>">
                <div class="check-left">
                    <div class="check-icon"><i class="fas fa-<?= $test_puerto_ok ? 'check' : 'times' ?>"></i></div>
                    <div>
                        <div class="check-name">Conversión de puerto real</div>
                        <div class="check-desc">API 6 → <?= $test_puerto_6 ?> | API 7 → <?= $test_puerto_7 ?> | API 11 → <?= $test_puerto_11 ?></div>
                    </div>
                </div>
                <span class="badge <?= $test_puerto_ok ? 'badge-ok' : 'badge-err' ?>"><?= $test_puerto_ok ? 'OK' : 'FALLO' ?></span>
            </div>
        </div>

        <!-- PUERTOS ACTIVOS -->
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-broadcast-tower"></i> Puertos Activos (<?= count($puertos_activos) ?>)</h3>
            </div>
            <?php if (empty($puertos_activos)): ?>
                <div class="check-item warn">
                    <div class="check-left">
                        <div class="check-icon"><i class="fas fa-exclamation"></i></div>
                        <div>
                            <div class="check-name">Sin puertos activos</div>
                            <div class="check-desc">Ve a puertos.php para escanear y activar canales.</div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div style="display:flex;gap:7px;flex-wrap:wrap;padding:6px 0">
                    <?php foreach ($puertos_activos as $p): ?>
                        <span class="badge badge-ok" style="font-size:11px;padding:5px 12px">
                            Puerto <?= puertoRealOpenVox($p) ?>
                            <span style="opacity:.7;font-weight:500;margin-left:4px">(API: <?= $p ?>)</span>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:11px">
            <a href="check.php" class="ui-btn primary"><i class="fas fa-sync"></i> Recargar</a>
            <a href="index.php" class="ui-btn"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
        </div>
    </div>
</body>
</html>