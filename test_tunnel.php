<?php
require_once 'config.php';
require_once 'menu.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// ═══════════════════════════════════════════════════════════
// CARGAR GATEWAYS DESDE BD
// ═══════════════════════════════════════════════════════════
$GATEWAYS = [];
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM gateways ORDER BY prioridad ASC, id ASC");
    $GATEWAYS = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $GATEWAYS = [];
}

// ═══════════════════════════════════════════════════════════
// FUNCIÓN: test de túnel por gateway
// ═══════════════════════════════════════════════════════════
if (!function_exists('testTunelGateway')) {
    function testTunelGateway($host, $port) {
        $fp = @fsockopen($host, (int)$port, $errno, $errstr, 2);
        if ($fp) { fclose($fp); return true; }
        return false;
    }
}

// ═══════════════════════════════════════════════════════════
// CARGAR PUERTOS AGRUPADOS POR GATEWAY
// ═══════════════════════════════════════════════════════════
$puertos_config = getPuertosConfigurados();
$puertos_por_gw = [];
$activos_por_gw = [];

foreach ($puertos_config as $p) {
    $gw = (int)($p['gateway_id'] ?? 1);
    $puertos_por_gw[$gw][] = $p;
    if (($p['activo'] ?? 0) == 1) $activos_por_gw[$gw] = ($activos_por_gw[$gw] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test de Conexión - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .container{max-width:1100px;margin:0 auto}

        .test-card{background:#fff;padding:14px;border-radius:8px;border:1px solid #dfe5ea;margin-bottom:11px;border-left:4px solid #526b82}
        .test-card.success{border-left-color:#50715e}
        .test-card.error{border-left-color:#a64d55}
        .test-card.warning{border-left-color:#c58b1a}
        .test-card.info{border-left-color:#0f6cbd}
        .test-card.inactivo{border-left-color:#94a0af;opacity:.75}

        .test-card .label{font-weight:700;color:#465d73;font-size:11.5px;margin-bottom:9px;display:flex;align-items:center;gap:6px}
        .test-card .label i{color:#526b82;font-size:11px}

        .test-card .result{padding:11px;border-radius:6px;background:#f8f9fa;font-family:'Consolas',monospace;font-size:10.5px;line-height:1.6;color:#405469}

        .badge{display:inline-block;padding:2px 10px;border-radius:10px;font-size:9.5px;font-weight:700;font-family:'Consolas',monospace}
        .badge-success{background:#e6f4ec;color:#50715e}
        .badge-danger{background:#fcf3f4;color:#a64d55}
        .badge-warning{background:#fdf3e3;color:#c58b1a}
        .badge-info{background:#eaf3fb;color:#0f6cbd}
        .badge-muted{background:#eef2f6;color:#7b8895}

        .test-form{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
        .test-form input[type="text"]{padding:7px 12px;border:1px solid #d4dde5;border-radius:20px;font-size:11px;flex:1;min-width:180px;outline:none;font-family:"Segoe UI",Arial,sans-serif;color:#405469;background:#fff;transition:all .15s}
        .test-form input[type="text"]:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}

        pre{background:#2c3e50;color:#e2e8f0;padding:11px;border-radius:6px;overflow-x:auto;font-size:10px;max-height:250px;overflow-y:auto;white-space:pre-wrap;word-break:break-word;font-family:'Consolas',monospace;line-height:1.5;margin-top:6px}

        details summary{cursor:pointer;color:#0f6cbd;font-size:10.5px;padding:4px 0;font-weight:600}

        table.mini{width:100%;border-collapse:collapse;margin-top:9px;font-size:10.5px}
        table.mini th,table.mini td{padding:6px 10px;text-align:left;border-bottom:1px solid #e8edf2}
        table.mini th{background:#f6f8fa;font-weight:700;color:#66778b;font-size:9px;text-transform:uppercase;letter-spacing:.04em}
        table.mini tr:last-child td{border-bottom:none}

        .resultado-info{margin-bottom:9px;font-size:11px;color:#405469}
        .resultado-info strong{color:#173a5e}

        .actions-row{display:flex;gap:6px;flex-wrap:wrap;margin-top:14px}

        /* Header de gateway */
        .gw-header{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:9px}
        .gw-title{display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:700;color:#173a5e}
        .gw-title i{font-size:14px;color:#0f6cbd}
        .gw-info{display:flex;gap:12px;font-size:10px;color:#7b8895;flex-wrap:wrap}
        .gw-info code{background:#eef2f6;padding:1px 6px;border-radius:3px;color:#173a5e;font-weight:700}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-plug"></i></div>
            <div>
                <h1>Test de Conexión al OpenVox</h1>
                <p>Verificación de túneles, puertos y envío de prueba por gateway</p>
            </div>
        </div>

        <div class="container">

            <!-- ═══════════════════════════════════════════════════ -->
            <!-- TEST POR GATEWAY                                    -->
            <!-- ═══════════════════════════════════════════════════ -->
            <?php if (empty($GATEWAYS)): ?>
                <div class="test-card error">
                    <div class="label"><i class="fas fa-exclamation-circle"></i> Sin gateways configurados</div>
                    <div class="result">Agregá filas a la tabla <code>gateways</code>.</div>
                </div>
            <?php else: foreach ($GATEWAYS as $gw):
                $gw_id = (int)$gw['id'];
                $gw_activo = (int)($gw['activo'] ?? 1);
                $tunel_ok = testTunelGateway($gw['tunel_host'], $gw['tunel_port']);
                $puertos_gw = $puertos_por_gw[$gw_id] ?? [];
                $activos_gw = $activos_por_gw[$gw_id] ?? 0;
                $total_gw = count($puertos_gw);

                // Clase de la tarjeta
                if (!$gw_activo) $clase = 'inactivo';
                elseif ($tunel_ok) $clase = 'success';
                else $clase = 'error';
            ?>
            <div class="test-card <?= $clase ?>">
                <div class="gw-header">
                    <div class="gw-title">
                        <i class="fas fa-server"></i>
                        <?= htmlspecialchars($gw['nombre']) ?>
                        <?php if (!$gw_activo): ?>
                            <span class="badge badge-muted">INACTIVO</span>
                        <?php endif; ?>
                    </div>
                    <div class="gw-info">
                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($gw['ip']) ?>:<?= (int)$gw['puerto'] ?></span>
                        <span><i class="fas fa-link"></i> Túnel <code><?= htmlspecialchars($gw['tunel_host']) ?>:<?= (int)$gw['tunel_port'] ?></code></span>
                    </div>
                </div>

                <div class="result">
                    <!-- Test túnel -->
                    <div style="margin-bottom:9px">
                        <strong>Test 1 — Túnel SSH:</strong>
                        <?php if (!$gw_activo): ?>
                            <span class="badge badge-muted">⏸ GATEWAY DESACTIVADO</span>
                        <?php elseif ($tunel_ok): ?>
                            <span class="badge badge-success">✅ CONECTADO</span>
                            Túnel activo en <?= htmlspecialchars($gw['tunel_host']) ?>:<?= (int)$gw['tunel_port'] ?>
                        <?php else: ?>
                            <span class="badge badge-danger">❌ SIN CONEXIÓN</span>
                            No responde en <?= htmlspecialchars($gw['tunel_host']) ?>:<?= (int)$gw['tunel_port'] ?>
                        <?php endif; ?>
                    </div>

                    <!-- Puertos -->
                    <div style="margin-bottom:9px">
                        <strong>Test 2 — Puertos:</strong>
                        <?php if ($total_gw === 0): ?>
                            <span class="badge badge-warning">⚠️ SIN PUERTOS EN BD</span>
                        <?php else: ?>
                            <span class="badge badge-success"><?= $total_gw ?> conocidos</span>
                            <span class="badge badge-info"><?= $activos_gw ?> activos</span>
                        <?php endif; ?>
                    </div>

                    <!-- Tabla de puertos (colapsable si son muchos) -->
                    <?php if ($total_gw > 0): ?>
                    <details <?= $total_gw <= 8 ? 'open' : '' ?>>
                        <summary>Ver <?= $total_gw ?> puertos de <?= htmlspecialchars($gw['nombre']) ?></summary>
                        <table class="mini">
                            <thead>
                                <tr>
                                    <th style="width:70px">Puerto</th>
                                    <th style="width:80px">Real</th>
                                    <th>Estado</th>
                                    <th style="width:80px">Activo</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($puertos_gw as $p):
                                    $real = function_exists('puertoRealOpenVox') ? puertoRealOpenVox($p['puerto']) : '—';
                                ?>
                                <tr>
                                    <td><strong>P<?= $p['puerto'] ?></strong></td>
                                    <td><code><?= $real ?></code></td>
                                    <td>
                                        <?php if ($p['estado'] === 'listo'): ?>
                                            <span class="badge badge-success">✅ LISTO</span>
                                        <?php elseif ($p['estado'] === 'sin_sim'): ?>
                                            <span class="badge badge-danger">❌ SIN SIM</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning">⚠ <?= htmlspecialchars($p['estado']) ?></span>
                                        <?php endif; ?>
                                        <span style="color:#7b8895;font-size:9.5px;margin-left:6px"><?= htmlspecialchars(mb_substr($p['resultado_raw'] ?? '', 0, 60)) ?></span>
                                    </td>
                                    <td><?= $p['activo'] ? '<span class="badge badge-success">SÍ</span>' : '<span class="badge badge-warning">NO</span>' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </details>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; endif; ?>

            <!-- ═══════════════════════════════════════════════════ -->
            <!-- TEST 3: ENVÍO                                       -->
            <!-- ═══════════════════════════════════════════════════ -->
            <div class="test-card info">
                <div class="label"><i class="fas fa-paper-plane"></i> Test 3: Envío de Prueba</div>
                <div class="result">
                    <?php if (isset($_GET['test_numero']) && !empty($_GET['test_numero'])):
                        $num_test = preg_replace('/[^0-9]/', '', $_GET['test_numero']);
                        if (strlen($num_test) >= 10):
                            $resultado = enviarSMS($num_test, 'TEST COBROSEC ' . date('H:i:s'));
                    ?>
                        <div class="resultado-info">
                            <strong>Número:</strong> <?= htmlspecialchars($num_test) ?> |
                            <strong>Puerto:</strong> P<?= $resultado['puerto'] ?> |
                            <strong>Estado:</strong>
                            <?= $resultado['success'] ? '<span class="badge badge-success">EXITOSO</span>' : '<span class="badge badge-danger">FALLIDO</span>' ?>
                        </div>
                        <details>
                            <summary>Ver respuesta RAW</summary>
                            <pre><?= htmlspecialchars($resultado['raw']) ?></pre>
                        </details>
                    <?php else: ?>
                        <span class="badge badge-danger">Número inválido</span>
                    <?php endif; else: ?>
                        <p style="margin-bottom:9px;font-size:11px;color:#405469">Envía un SMS de prueba:</p>
                        <form method="GET" class="test-form">
                            <input type="text" name="test_numero" placeholder="Tu número" required>
                            <button type="submit" class="ui-btn primary">
                                <i class="fas fa-paper-plane"></i> Enviar
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ═══════════════════════════════════════════════════ -->
            <!-- LOGS                                                -->
            <!-- ═══════════════════════════════════════════════════ -->
            <div class="test-card info">
                <div class="label"><i class="fas fa-file-alt"></i> Logs Recientes</div>
                <div class="result">
                    <?php
                    $log_file = __DIR__ . '/debug.log';
                    if (file_exists($log_file)) {
                        $lineas = array_slice(file($log_file, FILE_IGNORE_NEW_LINES), -15);
                        echo '<pre>' . htmlspecialchars(implode("\n", $lineas)) . '</pre>';
                    } else {
                        echo 'Sin logs.';
                    }
                    ?>
                </div>
            </div>

            <!-- ACCIONES -->
            <div class="actions-row">
                <a href="index.php" class="ui-btn"><i class="fas fa-arrow-left"></i> Volver</a>
                <a href="puertos.php" class="ui-btn primary"><i class="fas fa-broadcast-tower"></i> Puertos</a>
                <a href="test_tunnel.php" class="ui-btn"><i class="fas fa-sync"></i> Recargar</a>
            </div>
        </div>
    </div>
</body>
</html>