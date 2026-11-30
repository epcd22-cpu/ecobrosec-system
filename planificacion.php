<?php
header('Content-Type: text/html; charset=utf-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_ivr.php';

// FORZAMOS EL GATEWAY 2
$gateway_id = 2;

$GATEWAYS = [];
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT id, nombre, ip, tunel_port, activo FROM gateways WHERE activo = 1 ORDER BY prioridad ASC, id ASC");
    $GATEWAYS = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { $GATEWAYS = []; }

$gateway_nombre = 'Gateway 2';
foreach ($GATEWAYS as $gw) {
    if ((int)$gw['id'] === 2) { $gateway_nombre = $gw['nombre']; break; }
}

$cfg = ivr_config_all($gateway_id);
$hoy_anio   = (int)date('o');
$hoy_semana = (int)date('W');
$anio   = isset($_GET['anio'])   ? (int)$_GET['anio']   : $hoy_anio;
$semana = isset($_GET['semana']) ? (int)$_GET['semana'] : $hoy_semana;

$rango = ivr_rango_semana($anio, $semana);
$dias  = ivr_dias_semana($rango['inicio']);

$cedentes  = ivr_get_cedentes();

// LEER PLANIFICACIÓN (Del Gateway 2)
$archivo_plan = __DIR__ . '/datos_planificacion_gw2.json';
$plan = [];
$datos_json = [];
if (file_exists($archivo_plan)) {
    $datos_json = json_decode(file_get_contents($archivo_plan), true) ?: [];
    foreach ($datos_json as $fecha => $cedentes_data) {
        if ($fecha === 'config_capacidad') continue; // Ignorar la configuración
        foreach ($cedentes_data as $codigo => $tipos) {
            $plan[$codigo][$fecha] = ['TI' => $tipos['TI'] ?? 0, 'RF' => $tipos['RF'] ?? 0];
        }
    }
}

// LEER ENVÍO REAL (Del Gateway 2)
$archivo_real = __DIR__ . '/datos_envio_real_gw2.json';
$real = [];
if (file_exists($archivo_real)) {
    $datos_json_real = json_decode(file_get_contents($archivo_real), true) ?: [];
    foreach ($datos_json_real as $fecha => $cedentes_data) {
        foreach ($cedentes_data as $codigo => $tipos) {
            $real[$codigo][$fecha] = ['TI' => $tipos['TI'] ?? 0, 'RF' => $tipos['RF'] ?? 0];
        }
    }
}

$puertosDisponibles = ivr_get_puertos_disponibles($gateway_id);
$chipsDetectados    = count($puertosDisponibles);
$puertosNumero      = ivr_get_puertos_numero($gateway_id);
if ($puertosNumero <= 0) $puertosNumero = $chipsDetectados;

$multiplicador      = ivr_get_multiplicador($gateway_id);

// LEER CONFIGURACIÓN DE CAPACIDAD GUARDADA
if (isset($datos_json['config_capacidad'])) {
    $puertosNumero = (int)($datos_json['config_capacidad']['puertos'] ?? $puertosNumero);
    $multiplicador = (int)($datos_json['config_capacidad']['multiplicador'] ?? $multiplicador);
}

$capacidadGlobal    = $puertosNumero * $multiplicador;

$capacidadSemanal = 0;
$estadoBloqueos = []; 

foreach ($dias as $d) {
    $bloqueado = ivr_dia_cerrado($d['fecha'], $gateway_id);
    if ($d['dia_iso'] === '6' && (int)($cfg['semana_actual_autoriza_sab'] ?? 0) === 1) { $bloqueado = false; }
    if ($d['dia_iso'] === '7' && (int)($cfg['semana_actual_autoriza_dom'] ?? 0) === 1) { $bloqueado = false; }
    $estadoBloqueos[$d['fecha']] = $bloqueado;
    if ($bloqueado) { $capacidadSemanal += $capacidadGlobal; }
}

$dtPrev = new DateTime($rango['inicio']); $dtPrev->modify('-7 days');
$dtNext = new DateTime($rango['inicio']); $dtNext->modify('+7 days');

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planificaci&oacute;n IVR - Gateway 2</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    
    <style>
        .contenedor-resumen-planificacion { display: flex; gap: 12px; margin-bottom: 15px; max-width: 600px; }
        .tarjeta-resumen { display: flex; align-items: center; gap: 8px; background-color: #ffffff; border: 1px solid #e2e8f0; border-left: 3px solid #173a5e; border-radius: 6px; padding: 6px 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .tarjeta-resumen .label { font-size: 9px; color: #64748b; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0; }
        .tarjeta-resumen .valor { font-size: 15px; color: #173a5e; font-weight: 800; font-family: 'Consolas', monospace; }
        .tarjeta-resumen .unidad { font-size: 10px; font-weight: 600; color: #475569; }
        .cal-tabla{width:100%;border-collapse:collapse;font-size:11px;table-layout:fixed}
        .cal-tabla th,.cal-tabla td{padding:1px 1px; border:1px solid #d5dde5;text-align:center;vertical-align:middle}
        .cal-tabla th{color:#2a3b4d;background:#e8eef4;font-size:9px;font-weight:700;text-transform:uppercase;white-space:nowrap; vertical-align: top;}
        .cal-tabla th.ced{text-align:left;padding-left:8px;width:160px; vertical-align: middle;}
        .cal-tabla td.ced{text-align:left;font-weight:700;color:#1a2a3a;padding-left:8px;background:#f2f6fa;font-size:10px}
        .cal-tabla td.ced small{display:block;color:#5a6a7a;font-weight:600;font-size:8px;margin-top:0px; line-height:1.1;}
        .btn-candado { background: #fff; border: 1px solid #d0dae6; border-radius: 3px; cursor: pointer; font-size: 9px; padding: 1px 4px; margin-top: 3px; display: inline-flex; align-items: center; justify-content: center; color: #b02a37; transition: all 0.2s; }
        .btn-candado:hover { background: #f8f9fa; }
        .btn-candado.desbloqueado { color: #198754; border-color: #badbcc; background: #d1e7dd; }
        .celda-flex { display: flex; flex-direction: column; gap: 0px; align-items:center; }
        .bloque-tipo { display: flex; justify-content: center; width: 100%; max-width: 50px; border-radius: 2px; padding: 0px; margin: 0px; }
        .bloque-tipo.ti { background: #eef2f7; border: 1px solid #d0dae6; }
        .bloque-tipo.rf { background: #fdf8ee; border: 1px solid #eadcc2; }
        .cal-input{ width: 100%; max-width: 45px; padding: 0; border:none !important; background:transparent !important; outline:none !important; text-align:center; font-size:11px; font-family:'Consolas','JetBrains Mono',monospace; font-weight:700; color:#0d1b2a; line-height: 1.0; }
        .cal-input::-webkit-outer-spin-button, .cal-input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0;}
        .cal-input.plan{color:#c0392b; font-weight:800; font-size:11px;}
        .cal-input.real{color:#173a5e; font-weight:700; font-size:11px;}
        .cal-input:focus:not(:disabled){background:#fff !important; box-shadow:0 0 0 1.5px rgba(82,107,130,.4) !important; border-radius:2px !important;}
        .cal-input:disabled{background:transparent !important; color:#8896a4 !important;}
        .td-total-sem { background: #f8f9fa; width: 50px; padding: 1px 0px !important; } 
        .td-total-sem .num { font-family: 'Consolas', monospace; font-weight: 800; font-size: 10px; display: block; text-align: center; line-height: 1.0;}
        .td-total-sem .num.ti { color: #0D2F61; border-bottom: 1px dashed #d5dde5; padding-bottom: 1px; margin-bottom: 1px;}
        .td-total-sem .num.rf { color: #BD8823; }
        .td-total-sem.real { background: #f4f9f6; }
        tr.fila-tot td { background: #f4f6f8; font-weight: 700; font-size: 10px; color: #1a2a3a; padding: 2px 1px;}
        tr.fila-tot td.num-total { text-align: right; padding-right: 8px !important; font-family: 'Consolas', monospace; font-weight: 800; font-size: 12px; color: #0d1b2a; background: #dde6ef;}
        tr.fila-tot.real td.num-total { background: #cce3d5; color: #1e5c3a;}
        tr.fila-tot td.num.excedido-dia { color: #ffffff !important; background: #dc3545 !important; }
        .zona-titulo { background: #173a5e; color: white; padding: 6px 12px; font-weight: 700; font-size: 11px; text-transform: uppercase; border-radius: 6px 6px 0 0; margin-top: 15px; margin-bottom: 0; display: flex; align-items: center; gap: 8px;}
        .zona-titulo.real { background: #50715e; }
        .btn-guardar { background: #0284c7; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(2,132,199,.3); transition: all 0.2s; }
        .btn-guardar:hover { background: #0369a1; }
        .btn-guardar.exito { background: #198754 !important; box-shadow: 0 2px 4px rgba(25,135,84,.3); }
        .btn-real { background: #50715e; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 700; font-size: 13px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(80,113,94,.3); transition: all 0.2s; margin-bottom: 15px;}
        .btn-real:hover { background: #3e5a4a; }
        .btn-real.exito { background: #198754 !important; }
        .config-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
        .rrui-field label { display: block; font-size: 11px; font-weight: 700; color: #465d73; margin-bottom: 5px; text-transform: uppercase; }
        .rrui-field input { width: 100%; padding: 8px 12px; border: 1px solid #d7dfe6; border-radius: 6px; font-size: 13px; font-family: 'Consolas', monospace; font-weight: 700; color: #173a5e; background: #fff; outline: none; transition: border-color .15s; }
        .rrui-field input:focus { border-color: #526b82; box-shadow: 0 0 0 2px rgba(82,107,130,.2); }
        .cap-kpi-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:11px;margin-top:16px}
        .cap-kpi{background:#fff;border:1px solid #dfe5ea;border-radius:8px;padding:14px;text-align:center; box-shadow:0 1px 3px rgba(0,0,0,.05)}
        .cap-kpi.destacado{background:#173a5e;border-color:#173a5e;color:#fff}
        .cap-kpi .label{font-size:9px;font-weight:700;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px}
        .cap-kpi.destacado .label{color:rgba(255,255,255,.7)}
        .cap-kpi .value{font-size:24px;font-weight:700;color:#173a5e;font-family:'Consolas',monospace;line-height:1}
        .cap-kpi.destacado .value{color:#f0b859}
        .ui-btn.primary { background: #526b82; color: #fff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; }
        .ui-btn.primary:hover { background: #3c5266; }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">
        
        <div class="rrhh-page-title" style="display:flex; align-items:center; gap:12px; margin-bottom:20px;">
            <div class="rrhh-page-icon" style="width:40px; height:40px; background:#eaf3fb; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#173a5e; font-size:18px;"><i class="fas fa-phone-volume"></i></div>
            <div>
                <h1 style="margin:0; font-size:18px; color:#173a5e;">Planificaci&oacute;n de Producci&oacute;n IVR</h1>
                <p style="margin:2px 0 0; font-size:11px; color:#7b8895;"><?= date('d M', strtotime($rango['inicio'])) ?> &mdash; <?= date('d M Y', strtotime($rango['fin'])) ?> &middot; SEMANA <?= $semana ?> &middot; <?= $anio ?> &middot; <b><?= htmlspecialchars($gateway_nombre) ?></b></p>
            </div>
            <div style="margin-left:auto;display:flex;gap:6px;">
                <a class="ui-btn" href="?anio=<?= $dtPrev->format('o') ?>&semana=<?= $dtPrev->format('W') ?>#plan" style="background:#fff; border:1px solid #d7dfe6; padding:6px 12px; border-radius:6px; text-decoration:none; color:#465d73; font-size:11px; font-weight:700;"><i class="fas fa-chevron-left"></i> Anterior</a>
                <a class="ui-btn" href="?anio=<?= $dtNext->format('o') ?>&semana=<?= $dtNext->format('W') ?>#plan" style="background:#fff; border:1px solid #d7dfe6; padding:6px 12px; border-radius:6px; text-decoration:none; color:#465d73; font-size:11px; font-weight:700;">Siguiente <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>

        <div class="ui-tabs" style="display:flex; gap:4px; margin-bottom:16px; border-bottom:1px solid #dbe4ee;">
            <a class="ui-tab" data-tab="capacidad" href="#capacidad" style="padding:8px 14px; text-decoration:none; color:#607286; font-size:12px; font-weight:700; border-radius:6px 6px 0 0; display:inline-flex; align-items:center; gap:6px;"><i class="fas fa-sliders-h"></i> Capacidad</a>
            <a class="ui-tab" data-tab="plan" href="#plan" style="padding:8px 14px; text-decoration:none; color:#607286; font-size:12px; font-weight:700; border-radius:6px 6px 0 0; display:inline-flex; align-items:center; gap:6px;"><i class="fas fa-calendar-alt"></i> Planificaci&oacute;n</a>
        </div>

        <div id="tab-capacidad" class="ui-card" style="display:none; background:#fff; border-radius:8px; border:1px solid #dfe5ea; padding:20px;">
            <h3 style="margin:0 0 15px;color:#465d73;font-size:14px;font-weight:700">
                <i class="fas fa-sliders-h" style="color:#526b82"></i> Configuraci&oacute;n de Capacidad &middot; <?= htmlspecialchars($gateway_nombre) ?>
            </h3>
            <div class="config-grid">
                <div class="rrui-field">
                    <label>Puertos a utilizar (Manual)</label>
                    <input type="number" id="inputPuertos" value="<?= $puertosNumero ?>" min="0" oninput="recalcularCapacidad()">
                </div>
                <div class="rrui-field">
                    <label>IVRs por puerto al d&iacute;a</label>
                    <input type="number" id="inputMultiplicador" value="<?= $multiplicador ?>" min="1" step="100" oninput="recalcularCapacidad()">
                </div>
            </div>
            <div class="cap-kpi-grid">
                <div class="cap-kpi"><div class="label">Puertos</div><div class="value" id="capPuertos"><?= $puertosNumero ?></div></div>
                <div class="cap-kpi"><div class="label">IVRs por puerto</div><div class="value" id="capMult"><?= number_format($multiplicador) ?></div></div>
                <div class="cap-kpi destacado"><div class="label">Capacidad diaria</div><div class="value" id="capTotal"><?= number_format($capacidadGlobal) ?></div></div>
            </div>
            <div style="margin-top:20px">
                <button type="button" class="ui-btn primary" onclick="guardarCapacidad()"><i class="fas fa-save"></i> Guardar capacidad</button>
            </div>
        </div>

        <div id="tab-plan" class="ui-card" style="display:none; background:transparent; border:none; padding:0;">
            <div class="contenedor-resumen-planificacion" style="display:flex; justify-content:space-between; align-items:center; max-width:100%; margin-bottom: 15px;">
                <div style="display:flex; gap:12px;">
                    <div class="tarjeta-resumen">
                        <div class="label">Capacidad Diaria (M&aacute;x)</div>
                        <div class="valor"><?= number_format($capacidadGlobal) ?> <span class="unidad">IVRs</span></div>
                    </div>
                    <div class="tarjeta-resumen">
                        <div class="label">Capacidad Semanal</div>
                        <div class="valor"><?= number_format($capacidadSemanal) ?> <span class="unidad">IVRs</span></div>
                    </div>
                </div>
                <button type="button" class="btn-guardar" id="btnGuardarPlan" onclick="guardarPlanificacion()">
                    <i class="fas fa-save"></i> Guardar Planificaci&oacute;n
                </button>
            </div>

            <div class="zona-titulo" style="margin-top:0">
                <i class="fas fa-pen"></i> Zona de Planificaci&oacute;n
            </div>
            <div style="overflow-x:auto; border:1px solid #d5dde5; border-top:none; background:#fff; margin-bottom:20px;">
                <table class="cal-tabla" id="tabla-plan">
                    <thead>
                        <tr>
                            <th class="ced">CEDENTE</th>
                            <?php foreach ($dias as $d): 
                                $bloqueado = $estadoBloqueos[$d['fecha']];
                            ?>
                                <th>
                                    <?= $d['nombre'] ?> <?= $d['num_dia'] ?><br><small><?= $d['mes'] ?></small>
                                    <br>
                                    <button type="button" class="btn-candado <?= $bloqueado ? '' : 'desbloqueado' ?>" data-fecha="<?= $d['fecha'] ?>" onclick="toggleBloqueoDia(this)">
                                        <i class="fas fa-<?= $bloqueado ? 'lock' : 'lock-open' ?>"></i>
                                    </button>
                                </th>
                            <?php endforeach; ?>
                            <th>TOTAL SEM.</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-plan">
                        <?php foreach ($cedentes as $c): 
                            $sumTi = 0; $sumRf = 0;
                        ?>
                            <tr data-codigo="<?= htmlspecialchars($c['codigo']) ?>">
                                <td class="ced"><?= htmlspecialchars($c['nombre']) ?><small><?= htmlspecialchars($c['codigo']) ?></small></td>
                                <?php foreach ($dias as $d):
                                    $tiPlan = $plan[$c['codigo']][$d['fecha']]['TI'] ?? 0;
                                    $rfPlan = $plan[$c['codigo']][$d['fecha']]['RF'] ?? 0;
                                    
                                    $sumTi += $tiPlan;
                                    $sumRf += $rfPlan;

                                    $estaBloqueado = $estadoBloqueos[$d['fecha']];
                                ?>
                                    <td>
                                        <div class="celda-flex">
                                            <div class="bloque-tipo ti">
                                                <input type="number" class="cal-input plan" data-fecha="<?= $d['fecha'] ?>" data-tipo="TI" value="<?= $tiPlan ?: '' ?>" placeholder="0" <?= $estaBloqueado ? 'disabled' : '' ?>>
                                            </div>
                                            <div class="bloque-tipo rf">
                                                <input type="number" class="cal-input plan" data-fecha="<?= $d['fecha'] ?>" data-tipo="RF" value="<?= $rfPlan ?: '' ?>" placeholder="0" <?= $estaBloqueado ? 'disabled' : '' ?>>
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                                <td class="td-total-sem">
                                    <span class="num ti" data-total-ti-fila><?= number_format($sumTi) ?></span>
                                    <span class="num rf" data-total-rf-fila><?= number_format($sumRf) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fila-tot">
                            <td class="ced">TOTAL PLANIFICADO</td>
                            <?php foreach ($dias as $d): ?>
                                <td class="num" style="text-align:center" data-plan-dia="<?= $d['fecha'] ?>">0</td>
                            <?php endforeach; ?>
                            <td class="num-total" data-gran-total-plan>0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="zona-titulo real" style="margin-bottom: 15px;">
                <i class="fas fa-check-double"></i> Zona de Env&iacute;o Real
            </div>
            <div style="overflow-x:auto; border:1px solid #d5dde5; border-top:none; background:#fff; margin-bottom:20px;">
                <table class="cal-tabla" id="tabla-real">
                    <thead>
                        <tr>
                            <th class="ced">CEDENTE</th>
                            <?php foreach ($dias as $d): 
                                $bloqueado = $estadoBloqueos[$d['fecha']];
                            ?>
                                <th>
                                    <?= $d['nombre'] ?> <?= $d['num_dia'] ?><br><small><?= $d['mes'] ?></small>
                                    <br>
                                    <button type="button" class="btn-candado <?= $bloqueado ? '' : 'desbloqueado' ?>" data-fecha="<?= $d['fecha'] ?>" onclick="toggleBloqueoDia(this)">
                                        <i class="fas fa-<?= $bloqueado ? 'lock' : 'lock-open' ?>"></i>
                                    </button>
                                </th>
                            <?php endforeach; ?>
                            <th>TOTAL SEM.</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-real">
                        <?php foreach ($cedentes as $c): 
                            $sumTiReal = 0; $sumRfReal = 0;
                        ?>
                            <tr data-codigo-real="<?= htmlspecialchars($c['codigo']) ?>">
                                <td class="ced"><?= htmlspecialchars($c['nombre']) ?><small><?= htmlspecialchars($c['codigo']) ?></small></td>
                                <?php foreach ($dias as $d):
                                    $tiReal = $real[$c['codigo']][$d['fecha']]['TI'] ?? 0;
                                    $rfReal = $real[$c['codigo']][$d['fecha']]['RF'] ?? 0;
                                    
                                    $sumTiReal += $tiReal;
                                    $sumRfReal += $rfReal;

                                    $estaBloqueado = $estadoBloqueos[$d['fecha']];
                                ?>
                                    <td>
                                        <div class="celda-flex">
                                            <div class="bloque-tipo ti">
                                                <input type="number" class="cal-input real" data-fecha="<?= $d['fecha'] ?>" data-tipo="TI" value="<?= $tiReal ?: '' ?>" placeholder="0" <?= $estaBloqueado ? 'disabled' : '' ?>>
                                            </div>
                                            <div class="bloque-tipo rf">
                                                <input type="number" class="cal-input real" data-fecha="<?= $d['fecha'] ?>" data-tipo="RF" value="<?= $rfReal ?: '' ?>" placeholder="0" <?= $estaBloqueado ? 'disabled' : '' ?>>
                                            </div>
                                        </div>
                                    </td>
                                <?php endforeach; ?>
                                <td class="td-total-sem real">
                                    <span class="num ti" data-total-ti-real-fila><?= number_format($sumTiReal) ?></span>
                                    <span class="num rf" data-total-rf-real-fila><?= number_format($sumRfReal) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="fila-tot real">
                            <td class="ced">TOTAL ENVIADO</td>
                            <?php foreach ($dias as $d): ?>
                                <td class="num" style="text-align:center" data-real-dia="<?= $d['fecha'] ?>">0</td>
                            <?php endforeach; ?>
                            <td class="num-total" data-gran-total-real>0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <button type="button" class="btn-real" id="btnGuardarReal" onclick="guardarEnvioReal()">
                <i class="fas fa-save"></i> Guardar Env&iacute;o Real
            </button>
        </div>
    </div>

    <div class="alerta-toast" id="alerta"></div>

    <script>
    const GATEWAY_ID = 2;
    const CAPACIDAD_DIARIA = <?= (int)$capacidadGlobal ?>;

    function fmt(n){ return (n||0).toLocaleString('es-EC'); }
    function toast(msg, tipo='ok'){
        const a = document.getElementById('alerta');
        if(a) { a.textContent = msg; a.className = 'alerta-toast ' + tipo + ' show'; setTimeout(()=> a.classList.remove('show'), 6000); }
    }

    function activarTab(id) {
        document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
        document.querySelectorAll('.ui-tab').forEach(t => { t.classList.remove('active'); t.style.background = 'transparent'; t.style.color = '#607286'; });
        var card = document.getElementById('tab-' + id);
        var btn = document.querySelector('.ui-tab[data-tab="' + id + '"]');
        if (card) card.style.display = 'block';
        if (btn) { btn.classList.add('active'); btn.style.background = '#eaf3fb'; btn.style.color = '#0f6cbd'; btn.style.border = '1px solid #d6e4ef'; btn.style.borderBottomColor = '#eaf3fb'; }
    }
    document.querySelectorAll('.ui-tab').forEach(function(tab) {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            var id = this.getAttribute('data-tab');
            history.replaceState(null, '', '#' + id);
            activarTab(id);
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        var inicial = (window.location.hash || '').replace('#', '') || 'plan';
        activarTab(inicial);
        recalcularTotalesGlobales();
    });

    function recalcularCapacidad(){
        const p = parseInt(document.getElementById('inputPuertos').value) || 0;
        const m = parseInt(document.getElementById('inputMultiplicador').value) || 0;
        document.getElementById('capPuertos').textContent = p;
        document.getElementById('capMult').textContent = fmt(m);
        document.getElementById('capTotal').textContent = fmt(p * m);
    }

    async function guardarCapacidad(){
        const p = parseInt(document.getElementById('inputPuertos').value) || 0;
        const m = parseInt(document.getElementById('inputMultiplicador').value) || 0;
        if (m <= 0) { toast('❌ IVRs por puerto inválidos', 'err'); return; }
        try{
            const r = await fetch('api_planificacion.php', {
                method:'POST', headers:{'Content-Type':'application/json'},
                body: JSON.stringify({accion:'guardar_capacidad', puertos: p, multiplicador: m, gateway: GATEWAY_ID})
            });
            const j = await r.json();
            if (j.ok) { toast(`✅ Capacidad: ${fmt(j.capacidad)} IVRs/día`); setTimeout(() => location.reload(), 700); }
            else toast('❌ ' + j.msg, 'err');
        } catch(e){ toast('Error de red', 'err'); }
    }

    async function toggleBloqueoDia(btn) {
        const fecha = btn.dataset.fecha;
        const bloqueadoActual = btn.classList.contains('desbloqueado') ? false : true;
        const nuevoEstado = !bloqueadoActual; 

        try {
            const r = await fetch('api_planificacion.php', {
                method: 'POST', headers: {'Content-Type':'application/json'},
                body: JSON.stringify({accion: 'guardar_bloqueo_dia', fecha: fecha, bloqueado: nuevoEstado ? 1 : 0, gateway: GATEWAY_ID})
            });
            const j = await r.json();
            
            if (j.ok) {
                toast(nuevoEstado ? 'Día bloqueado' : 'Día habilitado');
                setTimeout(() => location.reload(), 600); 
            } else {
                toast('❌ ' + j.msg, 'err');
            }
        } catch(e) {
            toast('Error de red al guardar candado', 'err');
        }
    }

    document.querySelectorAll('.cal-input').forEach(inp => {
        inp.addEventListener('input', e => {
            recalcularFila(e.target);
            recalcularTotalesGlobales();
        });
    });

    function recalcularFila(inp) {
        const tr = inp.closest('tr');
        let sumaTI = 0;
        let sumaRF = 0;
        
        tr.querySelectorAll('.cal-input').forEach(i => {
            let val = parseInt(i.value || '0', 10) || 0;
            if (i.dataset.tipo === 'TI') sumaTI += val;
            if (i.dataset.tipo === 'RF') sumaRF += val;
        });
        
        const tdTotal = tr.querySelector('.td-total-sem');
        if (tdTotal) {
            const spanTi = tdTotal.querySelector('[data-total-ti-fila], [data-total-ti-real-fila]');
            const spanRf = tdTotal.querySelector('[data-total-rf-fila], [data-total-rf-real-fila]');
            if (spanTi) spanTi.textContent = fmt(sumaTI);
            if (spanRf) spanRf.textContent = fmt(sumaRF);
        }
    }

    function recalcularTotalesGlobales() {
        let granTotalPlan = 0;
        const totalesDiasPlan = {};
        
        document.querySelectorAll('#tbody-plan .cal-input').forEach(inp => {
            let val = parseInt(inp.value || '0', 10) || 0;
            let f = inp.dataset.fecha;
            if (!totalesDiasPlan[f]) totalesDiasPlan[f] = 0;
            totalesDiasPlan[f] += val;
            granTotalPlan += val;
        });
        
        for (let f in totalesDiasPlan) {
            let td = document.querySelector('[data-plan-dia="' + f + '"]');
            if (td) {
                td.textContent = fmt(totalesDiasPlan[f]);
                if (totalesDiasPlan[f] > CAPACIDAD_DIARIA) td.classList.add('excedido-dia');
                else td.classList.remove('excedido-dia');
            }
        }
        let granTdPlan = document.querySelector('[data-gran-total-plan]');
        if (granTdPlan) granTdPlan.textContent = fmt(granTotalPlan);

        let granTotalReal = 0;
        const totalesDiasReal = {};
        
        document.querySelectorAll('#tbody-real .cal-input').forEach(inp => {
            let val = parseInt(inp.value || '0', 10) || 0;
            let f = inp.dataset.fecha;
            if (!totalesDiasReal[f]) totalesDiasReal[f] = 0;
            totalesDiasReal[f] += val;
            granTotalReal += val;
        });
        
        for (let f in totalesDiasReal) {
            let td = document.querySelector('[data-real-dia="' + f + '"]');
            if (td) {
                td.textContent = fmt(totalesDiasReal[f]);
                if (totalesDiasReal[f] > CAPACIDAD_DIARIA) td.classList.add('excedido-dia');
                else td.classList.remove('excedido-dia');
            }
        }
        let granTdReal = document.querySelector('[data-gran-total-real]');
        if (granTdReal) granTdReal.textContent = fmt(granTotalReal);
    }

    async function guardarPlanificacion() {
        const btn = document.getElementById('btnGuardarPlan');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;
        btn.classList.remove('exito');

        let errores = 0;
        let mensajeError = '';

        const inputsPlan = document.querySelectorAll('#tbody-plan tr');
        for (let tr of inputsPlan) {
            const codigo = tr.dataset.codigo;
            if(!codigo) continue;
            
            const fechas = new Set();
            tr.querySelectorAll('.cal-input').forEach(i => fechas.add(i.dataset.fecha));

            for (let fecha of fechas) {
                const inpTI = tr.querySelector(`.cal-input.plan[data-fecha="${fecha}"][data-tipo="TI"]`);
                const inpRF = tr.querySelector(`.cal-input.plan[data-fecha="${fecha}"][data-tipo="RF"]`);
                
                const cantTI = inpTI ? (parseInt(inpTI.value) || 0) : 0;
                const cantRF = inpRF ? (parseInt(inpRF.value) || 0) : 0;

                try {
                    const r = await fetch('api_planificacion.php', {
                        method:'POST', headers:{'Content-Type':'application/json'},
                        body: JSON.stringify({
                            accion: 'guardar_planificacion', fecha, codigo, cant_ti: cantTI, cant_rf: cantRF, gateway: GATEWAY_ID
                        })
                    });
                    const j = await r.json();
                    if (!j.ok) { errores++; mensajeError = j.msg; break; }
                    await new Promise(resolve => setTimeout(resolve, 20));
                } catch(e) { errores++; mensajeError = "Error de red."; break; }
            }
            if (errores > 0) break;
        }

        if (errores === 0) {
            btn.innerHTML = '<i class="fas fa-check"></i> ¡Guardado!';
            btn.classList.add('exito');
            toast('✅ Planificación guardada');
            setTimeout(() => { btn.innerHTML = originalHtml; btn.disabled = false; btn.classList.remove('exito'); location.reload(); }, 1500);
        } else {
            toast('❌ ' + mensajeError, 'err');
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    }

    async function guardarEnvioReal() {
        const btn = document.getElementById('btnGuardarReal');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;
        btn.classList.remove('exito');

        let errores = 0;
        let mensajeError = '';

        const inputsReal = document.querySelectorAll('#tbody-real tr');
        for (let tr of inputsReal) {
            const codigo = tr.dataset.codigoReal;
            if(!codigo) continue;
            
            const fechas = new Set();
            tr.querySelectorAll('.cal-input').forEach(i => fechas.add(i.dataset.fecha));

            for (let fecha of fechas) {
                const inpTI = tr.querySelector(`.cal-input.real[data-fecha="${fecha}"][data-tipo="TI"]`);
                const inpRF = tr.querySelector(`.cal-input.real[data-fecha="${fecha}"][data-tipo="RF"]`);
                
                const cantTI = inpTI ? (parseInt(inpTI.value) || 0) : 0;
                const cantRF = inpRF ? (parseInt(inpRF.value) || 0) : 0;

                try {
                    const r = await fetch('api_planificacion.php', {
                        method:'POST', headers:{'Content-Type':'application/json'},
                        body: JSON.stringify({
                            accion: 'guardar_envio_real', fecha, codigo, cant_ti: cantTI, cant_rf: cantRF, gateway: GATEWAY_ID
                        })
                    });
                    const j = await r.json();
                    if (!j.ok) { errores++; mensajeError = j.msg; break; }
                    await new Promise(resolve => setTimeout(resolve, 20));
                } catch(e) { errores++; mensajeError = "Error de red."; break; }
            }
            if (errores > 0) break;
        }

        if (errores === 0) {
            btn.innerHTML = '<i class="fas fa-check"></i> ¡Guardado!';
            btn.classList.add('exito');
            toast('✅ Envío real guardado');
            setTimeout(() => { btn.innerHTML = originalHtml; btn.disabled = false; btn.classList.remove('exito'); location.reload(); }, 1500);
        } else {
            toast('❌ ' + mensajeError, 'err');
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        }
    }
    </script>
</body>
</html>