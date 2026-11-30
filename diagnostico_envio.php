<?php
require_once 'config.php';
session_start();

// ═══════════════════════════════════════════════════════════
// HELPERS MULTI-GATEWAY
// ═══════════════════════════════════════════════════════════
if (!function_exists('getTunnelDeGatewayDiag')) {
    function getTunnelDeGatewayDiag($gw_id) {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT tunel_host, tunel_port, activo, usuario_api, password_api FROM gateways WHERE id = ?");
            $stmt->execute([(int)$gw_id]);
            $gw = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$gw) return null;
            return [
                'host' => $gw['tunel_host'] ?: '127.0.0.1',
                'port' => (int)$gw['tunel_port'],
                'user' => $gw['usuario_api'] ?: GATEWAY_USUARIO,
                'pass' => $gw['password_api'] ?: GATEWAY_PASSWORD,
                'activo' => (int)$gw['activo']
            ];
        } catch (Exception $e) {
            return null;
        }
    }
}

// ═══════════════════════════════════════════════════════════
// CARGAR GATEWAYS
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
// PARÁMETROS
// ═══════════════════════════════════════════════════════════
$numeros_input  = isset($_GET['numeros']) ? trim($_GET['numeros']) : '';
$puerto_forzado = isset($_GET['puerto']) ? intval($_GET['puerto']) : 0;
$gw_forzado     = isset($_GET['gateway']) ? intval($_GET['gateway']) : 0;
$delay          = isset($_GET['delay']) ? max(1, intval($_GET['delay'])) : 5;
$plantilla      = isset($_GET['plantilla']) ? trim($_GET['plantilla']) : 'DIAGNOSTICO COBROSEC';
$ejecutar       = isset($_GET['ejecutar']) && $_GET['ejecutar'] == '1';

$numeros = [];
if (!empty($numeros_input)) {
    $numeros = array_filter(array_map('trim', explode(',', $numeros_input)));
    $numeros = array_map(fn($n) => preg_replace('/[^0-9]/', '', $n), $numeros);
    $numeros = array_filter($numeros, fn($n) => strlen($n) >= 10);
    $numeros = array_values($numeros);
}

// ═══════════════════════════════════════════════════════════
// CARGAR PUERTOS ACTIVOS AGRUPADOS POR GATEWAY
// ═══════════════════════════════════════════════════════════
$puertos_config = getPuertosConfigurados();
$puertos_activos_ids = array_map('strval', getPuertosActivos());
$puertos_activos_gw = [];

foreach ($puertos_config as $p) {
    if (!in_array((string)$p['puerto'], $puertos_activos_ids)) continue;
    if ($p['estado'] !== 'listo') continue;
    $gw_id = (int)($p['gateway_id'] ?? 1);
    $puertos_activos_gw[$gw_id][] = $p;
}

$total_chips_activos = 0;
foreach ($puertos_activos_gw as $arr) $total_chips_activos += count($arr);

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnostico de Envio - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:700px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.red{background:#fcf3f4;color:#a64d55}
        .stat-icon.indigo{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-info .v{font-size:17px;font-weight:700;font-family:'Consolas',monospace;line-height:1;color:#173a5e}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-top:3px}

        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea;gap:10px;flex-wrap:wrap}
        .card-head h3{margin:0;color:#465d73;font-size:13px;font-weight:650;display:flex;align-items:center;gap:6px}
        .card-head h3 i{color:#526b82;font-size:12px}

        .gw-section{background:#fafbfc;border:1px solid #dfe5ea;border-radius:8px;padding:12px;margin-bottom:11px;border-left:4px solid #0f6cbd}
        .gw-section.gw2{border-left-color:#50715e;background:#f8fbf9}
        .gw-header-diag{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:9px}
        .gw-title-diag{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:#173a5e}
        .gw-title-diag i{font-size:13px;color:#0f6cbd}
        .gw-section.gw2 .gw-title-diag i{color:#50715e}
        .gw-info-diag{display:flex;gap:10px;font-size:9.5px;color:#7b8895;flex-wrap:wrap}
        .gw-info-diag code{background:#eef2f6;padding:1px 6px;border-radius:3px;color:#173a5e;font-weight:700;font-size:9.5px}
        .gw-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:10px;font-size:9px;font-weight:700;font-family:'Consolas',monospace;text-transform:uppercase}
        .gw-badge.ok{background:#e6f4ec;color:#50715e}
        .gw-badge.err{background:#fcf3f4;color:#a64d55}
        .gw-badge.muted{background:#eef2f6;color:#7b8895}

        .chips-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:8px}
        .chip-card{background:#fff;border:2px solid #dfe5ea;border-radius:8px;padding:10px;cursor:pointer;transition:all .15s;position:relative;user-select:none}
        .chip-card:hover{border-color:#50715e}
        .chip-card.selected{border-color:#0f6cbd;background:#eaf3fb;box-shadow:0 0 0 2px rgba(15,108,189,.15)}
        .chip-card.auto-selected{border-color:#50715e;background:#f2f9f4}
        .chip-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
        .chip-num{font-size:18px;font-weight:700;color:#173a5e;font-family:'Consolas',monospace;line-height:1}
        .chip-label{font-size:8px;color:#94a0af;text-transform:uppercase;letter-spacing:.05em;font-weight:700}
        .chip-api{font-size:8px;color:#94a0af;font-family:'Consolas',monospace;margin-top:2px}
        .chip-check{width:18px;height:18px;border-radius:50%;border:1.5px solid #cbd5e1;background:#fff;display:flex;align-items:center;justify-content:center;color:transparent;font-size:9px;transition:all .12s}
        .chip-card.selected .chip-check{background:#0f6cbd;border-color:#0f6cbd;color:#fff}
        .chip-card.auto-selected .chip-check{background:#50715e;border-color:#50715e;color:#fff}
        .chip-status{display:inline-flex;align-items:center;gap:3px;padding:2px 6px;border-radius:4px;font-size:8.5px;font-weight:700;text-transform:uppercase;font-family:'Consolas',monospace}
        .chip-status.listo{background:#e6f4ec;color:#50715e}
        .chip-status.auto{background:#50715e;color:#fff}
        .chip-info{font-size:9.5px;color:#7b8895;margin-top:6px;font-family:'Consolas',monospace;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

        .no-chips{text-align:center;padding:18px;color:#7b8895}
        .no-chips i{font-size:24px;color:#dfe5ea;display:block;margin-bottom:9px}

        .info-box{background:#eaf3fb;padding:10px 14px;border-radius:7px;border-left:3px solid #0f6cbd;font-size:10.5px;line-height:1.6;color:#1d5079;margin-bottom:11px}
        .grid-form{display:grid;grid-template-columns:2fr 1fr 1fr;gap:10px}
        @media (max-width:700px){.grid-form{grid-template-columns:1fr}}

        .resultado-card{border-left:4px solid #cbd5e1;padding:14px;border-radius:8px;margin-bottom:11px;background:#fafbfc;border:1px solid #dfe5ea;border-left-width:4px}
        .resultado-card.ok{border-left-color:#50715e;background:#f2f9f4;border-color:#c8e0d2}
        .resultado-card.fail{border-left-color:#a64d55;background:#fcf3f4;border-color:#f3d3d6}
        .resultado-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;flex-wrap:wrap;gap:8px}
        .resultado-title{font-size:12.5px;font-weight:700;color:#465d73;display:flex;align-items:center;gap:7px}
        .resultado-title .num-orden{background:#526b82;color:#fff;width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-family:'Consolas',monospace;font-weight:700}
        .resultado-card.ok .num-orden{background:#50715e}
        .resultado-card.fail .num-orden{background:#a64d55}
        .resultado-badges{display:flex;gap:5px;flex-wrap:wrap}
        .badge{display:inline-flex;align-items:center;gap:3px;padding:3px 9px;border-radius:5px;font-size:9.5px;font-weight:700;font-family:'Consolas',monospace;text-transform:uppercase}
        .badge-ok{background:#e6f4ec;color:#50715e}
        .badge-err{background:#fcf3f4;color:#a64d55}
        .badge-info{background:#eaf3fb;color:#0f6cbd}
        .badge-gold{background:#fdf3e3;color:#c58b1a}
        .resultado-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:8px;margin-bottom:11px}
        .resultado-item{background:#fff;border:1px solid #dfe5ea;border-radius:6px;padding:8px 10px}
        .resultado-item .lbl{font-size:8.5px;color:#94a0af;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-bottom:3px}
        .resultado-item .val{font-size:12px;font-weight:700;color:#173a5e;font-family:'Consolas',monospace;word-break:break-all}
        .resultado-item.ok .val{color:#50715e}
        .resultado-item.err .val{color:#a64d55}

        .raw-section{background:#1e293b;border-radius:7px;overflow:hidden;margin-top:9px}
        .raw-header{background:#0f172a;color:#cbd5e1;padding:7px 12px;font-size:10px;font-weight:700;text-transform:uppercase;display:flex;align-items:center;justify-content:space-between}
        .raw-body{padding:12px;color:#e2e8f0;font-family:'Consolas',monospace;font-size:10.5px;line-height:1.6;max-height:220px;overflow:auto;white-space:pre-wrap;word-break:break-all;margin:0}
        .raw-body.empty{color:#64748b;font-style:italic}

        .url-box{background:#f8f9fa;border:1px solid #dfe5ea;border-radius:6px;padding:7px 10px;margin-bottom:8px;font-family:'Consolas',monospace;font-size:9.5px;color:#475569;word-break:break-all}
        .url-box .lbl{font-size:8.5px;color:#94a0af;font-weight:700;text-transform:uppercase;display:block;margin-bottom:2px}

        .espera-info{padding:8px 12px;background:#fdf3e3;border-radius:7px;margin:9px 0;font-size:10.5px;color:#8c6515;border-left:3px solid #c58b1a;text-align:center;font-weight:600}

        .summary-box{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;margin-bottom:11px}
        .summary-item{text-align:center;padding:11px;border-radius:7px;border:1px solid}
        .summary-item.total{background:#eaf3fb;border-color:#c8dcef}
        .summary-item.ok{background:#f2f9f4;border-color:#c8e0d2}
        .summary-item.fail{background:#fcf3f4;border-color:#f3d3d6}
        .summary-value{font-size:22px;font-weight:700;font-family:'Consolas',monospace;line-height:1}
        .summary-item.total .summary-value{color:#0f6cbd}
        .summary-item.ok .summary-value{color:#50715e}
        .summary-item.fail .summary-value{color:#a64d55}
        .summary-label{font-size:9px;color:#7b8895;text-transform:uppercase;font-weight:700;margin-top:5px}

        .sec-title{font-size:11px;font-weight:700;color:#465d73;text-transform:uppercase;margin:14px 0 9px;display:flex;align-items:center;gap:6px}
        .btn-block{width:100%}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;max-width:1200px">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-flask"></i></div>
            <div>
                <h1>Diagnostico de Envio</h1>
                <p>Selecciona el chip y gateway para enviar SMS de prueba</p>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon <?= $total_chips_activos > 0 ? 'green' : 'red' ?>"><i class="fas fa-microchip"></i></div>
                <div class="stat-info"><div class="v"><?= $total_chips_activos ?></div><div class="l">Chips activos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-server"></i></div>
                <div class="stat-info"><div class="v"><?= count($GATEWAYS) ?></div><div class="l">Gateways</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-list-ol"></i></div>
                <div class="stat-info"><div class="v"><?= count($numeros) ?></div><div class="l">Numeros</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><div class="v"><?= $delay ?>s</div><div class="l">Delay</div></div>
            </div>
        </div>

        <form method="GET" id="formDiagnostico">
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-sim-card"></i> Chips Disponibles por Gateway</h3>
                </div>

                <?php if ($total_chips_activos === 0): ?>
                    <div class="no-chips">
                        <i class="fas fa-satellite-dish"></i>
                        <p>No hay chips activos en ningún gateway.</p>
                        <a href="puertos.php" class="ui-btn primary" style="display:inline-flex"><i class="fas fa-broadcast-tower"></i> Ir a Puertos</a>
                    </div>
                <?php else: ?>

                    <?php foreach ($GATEWAYS as $gw):
                        $gw_id = (int)$gw['id'];
                        $gw_activo = (int)($gw['activo'] ?? 1);
                        $chips_gw = $puertos_activos_gw[$gw_id] ?? [];
                        if (empty($chips_gw)) continue;

                        $tunel = getTunnelDeGatewayDiag($gw_id);
                        $tunel_ok = false;
                        if ($tunel) {
                            $fp = @fsockopen($tunel['host'], $tunel['port'], $errno, $errstr, 1.5);
                            if ($fp) { fclose($fp); $tunel_ok = true; }
                        }
                    ?>
                    <div class="gw-section <?= $gw_id === 2 ? 'gw2' : '' ?>">
                        <div class="gw-header-diag">
                            <div class="gw-title-diag">
                                <i class="fas fa-server"></i>
                                <?= htmlspecialchars($gw['nombre']) ?>
                                <?php if ($tunel_ok): ?>
                                    <span class="gw-badge ok">● CONECTADO</span>
                                <?php else: ?>
                                    <span class="gw-badge err">● SIN TÚNEL</span>
                                <?php endif; ?>
                            </div>
                            <div class="gw-info-diag">
                                <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($gw['ip']) ?></span>
                                <span><i class="fas fa-link"></i> <code><?= htmlspecialchars($gw['tunel_host']) ?>:<?= (int)$gw['tunel_port'] ?></code></span>
                                <span><i class="fas fa-user"></i> <code><?= htmlspecialchars($tunel['user'] ?? '?') ?></code></span>
                            </div>
                        </div>

                        <div class="chips-grid">
                            <?php if (count($chips_gw) > 1): ?>
                            <div class="chip-card <?= ($puerto_forzado == 0 && $gw_forzado == $gw_id) ? 'auto-selected' : '' ?>"
                                 onclick="seleccionarChip(0, <?= $gw_id ?>, this)">
                                <div class="chip-top">
                                    <div>
                                        <div class="chip-num" style="font-size:15px">AUTO</div>
                                        <div class="chip-label">Rotacion GW<?= $gw_id ?></div>
                                    </div>
                                    <div class="chip-check"><i class="fas fa-check"></i></div>
                                </div>
                                <span class="chip-status auto"><i class="fas fa-random"></i> AUTOMATICO</span>
                                <div class="chip-info">
                                    <?= implode(' - ', array_map(fn($p) => puertoRealOpenVox($p['puerto']), $chips_gw)) ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <?php foreach ($chips_gw as $p):
                                $esta_sel = ($puerto_forzado == $p['puerto'] && $gw_forzado == $gw_id);
                                $real = puertoRealOpenVox($p['puerto']);
                            ?>
                            <div class="chip-card <?= $esta_sel ? 'selected' : '' ?>"
                                 onclick="seleccionarChip(<?= $p['puerto'] ?>, <?= $gw_id ?>, this)">
                                <div class="chip-top">
                                    <div>
                                        <div class="chip-num"><?= $real ?></div>
                                        <div class="chip-label">Puerto</div>
                                        <div class="chip-api">API: <?= $p['puerto'] ?></div>
                                    </div>
                                    <div class="chip-check"><i class="fas fa-check"></i></div>
                                </div>
                                <span class="chip-status listo"><i class="fas fa-check-circle"></i> ACTIVO</span>
                                <div class="chip-info"><?= htmlspecialchars(mb_substr($p['resultado_raw'] ?: 'Listo', 0, 18)) ?></div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <input type="hidden" name="puerto" id="puertoInput" value="<?= $puerto_forzado ?>">
                    <input type="hidden" name="gateway" id="gatewayInput" value="<?= $gw_forzado ?>">
                <?php endif; ?>
            </div>

            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-cog"></i> Configuración del Test</h3>
                </div>

                <div class="info-box">
                    <strong>Información:</strong> Este script envía SMS reales. Se aplica delay entre envíos.
                </div>

                <div class="rrui-field" style="margin-bottom:11px">
                    <label>Numeros de destino (separados por coma)</label>
                    <input type="text" name="numeros" class="rrui-input" placeholder="0979358368,0987654321" value="<?= htmlspecialchars($numeros_input) ?>" required>
                </div>

                <div class="rrui-field" style="margin-bottom:11px">
                    <label>Mensaje</label>
                    <textarea name="plantilla" class="rrui-input" style="min-height:70px;font-family:'Consolas',monospace;font-size:11px;padding:8px 10px"><?= htmlspecialchars($plantilla) ?></textarea>
                </div>

                <div class="grid-form">
                    <div class="rrui-field">
                        <label>Delay entre SMS (seg)</label>
                        <input type="number" name="delay" class="rrui-input" value="<?= $delay ?>" min="1" max="60">
                    </div>
                    <div class="rrui-field">
                        <label>Total de envios</label>
                        <input type="text" class="rrui-input" value="<?= count($numeros) ?> SMS" readonly style="background:#f5f7f9">
                    </div>
                    <div class="rrui-field">
                        <label>Tiempo estimado</label>
                        <input type="text" class="rrui-input" value="<?= count($numeros) > 0 ? (count($numeros) - 1) * $delay . 's' : '0s' ?>" readonly style="background:#f5f7f9">
                    </div>
                </div>

                <div style="margin-top:14px">
                    <input type="hidden" name="ejecutar" value="1">
                    <button type="submit" class="ui-btn primary btn-block" <?= $total_chips_activos === 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-paper-plane"></i> Enviar <?= count($numeros) > 0 ? count($numeros) : '' ?> SMS de Prueba
                    </button>
                </div>
            </div>
        </form>

        <?php if ($ejecutar && !empty($numeros)):
            $total_ok = 0; $total_fail = 0;
            $resumen_chips = [];
        ?>
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-chart-line"></i> Resultados del Envío</h3>
            </div>

            <?php foreach ($numeros as $index => $num):
                if ($index > 0) {
                    echo '<div class="espera-info"><i class="fas fa-clock"></i> Esperando ' . $delay . ' segundos...</div>';
                    flush(); sleep($delay);
                }

                $gw_id_uso = $gw_forzado > 0 ? $gw_forzado : 1;
                $tunel_uso = getTunnelDeGatewayDiag($gw_id_uso);
                $gw_host = $tunel_uso ? $tunel_uso['host'] : GATEWAY_IP;
                $gw_port = $tunel_uso ? $tunel_uso['port'] : GATEWAY_PUERTO;
                $gw_user = $tunel_uso ? $tunel_uso['user'] : GATEWAY_USUARIO;
                $gw_pass = $tunel_uso ? $tunel_uso['pass'] : GATEWAY_PASSWORD;

                $inicio = microtime(true);
                if ($puerto_forzado > 0) {
                    $resultado = enviarSMSConPuertoFijoLocal($num, $plantilla, $puerto_forzado, $gw_host, $gw_port, $gw_user, $gw_pass);
                } else {
                    $chips_para_rotar = $puertos_activos_gw[$gw_id_uso] ?? [];
                    if (empty($chips_para_rotar)) $chips_para_rotar = array_merge(...array_values($puertos_activos_gw));
                    $idx = $index % max(1, count($chips_para_rotar));
                    $puerto_auto = $chips_para_rotar[$idx]['puerto'] ?? 1;
                    $resultado = enviarSMSConPuertoFijoLocal($num, $plantilla, $puerto_auto, $gw_host, $gw_port, $gw_user, $gw_pass);
                }
                $tiempo = round((microtime(true) - $inicio) * 1000);
                $ok = $resultado['success'];
                if ($ok) $total_ok++; else $total_fail++;

                $p = $resultado['puerto'] ?? '?';
                $key_resumen = "GW{$gw_id_uso}-P{$p}";
                if (!isset($resumen_chips[$key_resumen])) $resumen_chips[$key_resumen] = ['ok'=>0,'fail'=>0,'tiempo'=>0,'gw'=>$gw_id_uso,'puerto'=>$p];
                if ($ok) $resumen_chips[$key_resumen]['ok']++; else $resumen_chips[$key_resumen]['fail']++;
                $resumen_chips[$key_resumen]['tiempo'] += $tiempo;

                $puerto_real_display = puertoRealOpenVox($p);
                $httpCode = $resultado['httpCode'] ?? 0;
                $raw = $resultado['raw'] ?? '';
                $url_called = $resultado['url'] ?? '';
            ?>

            <div class="resultado-card <?= $ok ? 'ok' : 'fail' ?>">
                <div class="resultado-header">
                    <div class="resultado-title">
                        <span class="num-orden"><?= $index + 1 ?></span>
                        <i class="fas fa-mobile-alt" style="color:#526b82"></i>
                        SMS a <strong><?= htmlspecialchars($num) ?></strong>
                    </div>
                    <div class="resultado-badges">
                        <span class="badge <?= $ok ? 'badge-ok' : 'badge-err' ?>">
                            <i class="fas fa-<?= $ok ? 'check-circle' : 'times-circle' ?>"></i>
                            <?= $ok ? 'EXITOSO' : 'FALLIDO' ?>
                        </span>
                        <span class="badge badge-info">
                            <i class="fas fa-server"></i> GW<?= $gw_id_uso ?>
                        </span>
                        <span class="badge badge-gold">
                            <i class="fas fa-broadcast-tower"></i> P<?= htmlspecialchars($p) ?>
                        </span>
                    </div>
                </div>

                <div class="resultado-grid">
                    <div class="resultado-item <?= $ok ? 'ok' : 'err' ?>">
                        <div class="lbl">Estado</div>
                        <div class="val"><?= $ok ? 'OK' : 'FALLO' ?></div>
                    </div>
                    <div class="resultado-item">
                        <div class="lbl">ID mensaje</div>
                        <div class="val"><?= htmlspecialchars($resultado['id'] ?? 'null') ?></div>
                    </div>
                    <div class="resultado-item">
                        <div class="lbl">Tiempo</div>
                        <div class="val"><?= $tiempo ?> ms</div>
                    </div>
                    <div class="resultado-item <?= $httpCode == 200 ? 'ok' : 'err' ?>">
                        <div class="lbl">HTTP</div>
                        <div class="val"><?= $httpCode ?: '—' ?></div>
                    </div>
                </div>

                <?php if (!$ok && !empty($resultado['error'])): ?>
                <div class="resultado-item err" style="margin-bottom:9px">
                    <div class="lbl">Motivo</div>
                    <div class="val" style="font-family:'Segoe UI',Arial,sans-serif;font-size:11.5px"><?= htmlspecialchars($resultado['error']) ?></div>
                </div>
                <?php endif; ?>

                <?php if (!empty($url_called)): ?>
                <div class="url-box">
                    <span class="lbl">URL llamada</span>
                    <?= htmlspecialchars($url_called) ?>
                </div>
                <?php endif; ?>

                <div class="raw-section">
                    <div class="raw-header">
                        <span><i class="fas fa-code"></i> Respuesta RAW</span>
                        <?php if ($httpCode): ?>
                            <span>HTTP <?= $httpCode ?></span>
                        <?php endif; ?>
                    </div>
                    <pre class="raw-body <?= empty($raw) ? 'empty' : '' ?>"><?= empty($raw) ? '(sin respuesta del OpenVox)' : htmlspecialchars($raw) ?></pre>
                </div>
            </div>
            <?php endforeach; ?>

            <div style="margin-top:14px;padding-top:14px;border-top:1px solid #dfe5ea">
                <div class="sec-title"><i class="fas fa-chart-simple"></i> Resumen</div>
                <div class="summary-box">
                    <div class="summary-item total">
                        <div class="summary-value"><?= count($numeros) ?></div>
                        <div class="summary-label">Total</div>
                    </div>
                    <div class="summary-item ok">
                        <div class="summary-value"><?= $total_ok ?></div>
                        <div class="summary-label">Exitosos</div>
                    </div>
                    <div class="summary-item fail">
                        <div class="summary-value"><?= $total_fail ?></div>
                        <div class="summary-label">Fallidos</div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <a href="index.php" class="ui-btn" style="margin-top:11px"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
    </div>

    <script>
        function seleccionarChip(puerto, gateway, el) {
            document.querySelectorAll('.chip-card').forEach(c => {
                c.classList.remove('selected');
                c.classList.remove('auto-selected');
            });
            if (puerto === 0) el.classList.add('auto-selected');
            else el.classList.add('selected');
            document.getElementById('puertoInput').value = puerto;
            document.getElementById('gatewayInput').value = gateway;
        }
    </script>
</body>
</html>

<?php
function enviarSMSConPuertoFijoLocal($numero, $mensaje, $puerto, $gw_host = null, $gw_port = null, $gw_user = null, $gw_pass = null) {
    $numero = preg_replace('/[^0-9]/', '', trim($numero));
    if (empty($numero) || strlen($numero) < 10) {
        return ['success'=>false,'error'=>'Telefono invalido','puerto'=>$puerto,'id'=>null,'raw'=>'','response'=>'','httpCode'=>0,'url'=>''];
    }

    $gw_host = $gw_host ?: GATEWAY_IP;
    $gw_port = $gw_port ?: GATEWAY_PUERTO;
    $gw_user = $gw_user ?: GATEWAY_USUARIO;
    $gw_pass = $gw_pass ?: GATEWAY_PASSWORD;

    $mensaje = limpiarTexto($mensaje);
    $partes = dividirMensaje($mensaje, MAX_LONGITUD_SMS);
    $ultimo = null;

    // ✅ v10: HTTP para puerto 80, HTTPS para puerto 443
    $esquema = ((int)$gw_port === 443) ? 'https' : 'http';

    foreach ($partes as $i => $parte) {
        $texto = (count($partes) > 1) ? "[" . ($i+1) . "/" . count($partes) . "] $parte" : $parte;

        $url = $esquema . "://" . $gw_host . ":" . $gw_port .
               "/sendsms?username=" . urlencode($gw_user) .
               "&password=" . urlencode($gw_pass) .
               "&phonenumber=" . $numero .
               "&message=" . urlencode($texto) .
               "&port=" . $puerto .
               "&report=JSON&timeout=30";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, TIMEOUT_SMS);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        if ($esquema === 'https') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $resultado_puerto = 'unknown';
        $mensaje_id = null;

        if (empty($error) && $httpCode == 200) {
            $data = json_decode($response, true);
            if (is_array($data)) {
                $report = $data['report'] ?? $data['informe'] ?? null;
                if (is_array($report)) {
                    foreach ($report as $pd) {
                        if (!is_array($pd)) continue;
                        foreach ($pd as $items) {
                            if (!is_array($items)) continue;
                            foreach ($items as $item) {
                                if (!is_array($item)) continue;
                                $r = $item['result'] ?? $item['resultado'] ?? null;
                                if ($r !== null) $resultado_puerto = $r;
                                if (isset($item['id']) && $item['id'] !== 'null') $mensaje_id = $item['id'];
                            }
                        }
                    }
                }
            }
        }

        $rl = strtolower(trim($resultado_puerto));
        $ok = in_array($rl, ['success', 'ok', 'ready', 'sending', 'queued', 'accepted', 'enviando', 'listo', 'exitoso']);

        $ultimo = [
            'success'  => $ok,
            'response' => ucfirst($resultado_puerto),
            'error'    => $ok ? '' : "Resultado: $resultado_puerto" . ($error ? " | curl: $error" : ""),
            'puerto'   => $puerto,
            'id'       => $mensaje_id,
            'raw'      => $response ?: '',
            'httpCode' => $httpCode,
            'url'      => $url
        ];

        if ($i < count($partes) - 1) sleep(1);
    }
    return $ultimo;
}
?>