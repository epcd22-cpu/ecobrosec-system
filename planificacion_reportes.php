<?php
// ==================================================
// REPORTES IVR - COBROSEC (Capacidad por Puertos)
// ==================================================
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_ivr.php';

// 🔥 FORZAR GATEWAY 2
$gateway_id = 2;

$cfg = ivr_config_all($gateway_id);
$hoy = date('Y-m-d');
$modo = $_GET['modo'] ?? 'semana';

switch ($modo) {
    case 'hoy':  $fechaIni = $hoy; $fechaFin = $hoy; break;
    case 'mes':  $fechaIni = date('Y-m-01'); $fechaFin = date('Y-m-t'); break;
    case 'rango':
        $fechaIni = $_GET['desde'] ?? date('Y-m-d', strtotime('monday this week'));
        $fechaFin = $_GET['hasta'] ?? date('Y-m-d', strtotime('sunday this week'));
        break;
    default:
        $modo = 'semana';
        $fechaIni = date('Y-m-d', strtotime('monday this week'));
        $fechaFin = date('Y-m-d', strtotime('sunday this week'));
}
if ($fechaIni > $fechaFin) [$fechaIni, $fechaFin] = [$fechaFin, $fechaIni];

$cedenteFiltro = $_GET['cedente'] ?? 'todos';

// 🔥 CONFIGURACIÓN DE PUERTOS Y MULTIPLICADOR
// Leemos lo que hay en la BD por defecto, pero permitimos que el usuario lo cambie por URL
$puertosBD = ivr_get_puertos_numero($gateway_id);
$multiplicadorBD = ivr_get_multiplicador($gateway_id);

$puertosManual = isset($_GET['puertos_manual']) ? (int)$_GET['puertos_manual'] : $puertosBD;
if ($puertosManual < 0) $puertosManual = 0;

$capacidadManual = $puertosManual * $multiplicadorBD; 

// Autorización de cada día
$autorizadosPorFecha = [];
$cursor = new DateTime($fechaIni);
$finDT  = new DateTime($fechaFin);
$diasAutorizados = 0;

while ($cursor <= $finDT) {
    $fec = $cursor->format('Y-m-d');
    $diaIso = (int)$cursor->format('N');
    $aut = ivr_autoriza_dia($diaIso, $cfg);
    $autorizadosPorFecha[$fec] = $aut ? 1 : 0;
    if ($aut) $diasAutorizados++;
    $cursor->modify('+1 day');
}

// ═══════════════════════════════════════════════════════════
// LEER DATOS DESDE LOS ARCHIVOS JSON
// ═══════════════════════════════════════════════════════════
$archivo_plan = __DIR__ . '/datos_planificacion_gw2.json'; // Forzado GW2
$archivo_real = __DIR__ . '/datos_envio_real_gw2.json'; // Forzado GW2

$dataPlan = file_exists($archivo_plan) ? json_decode(file_get_contents($archivo_plan), true) ?: [] : [];
$dataReal = file_exists($archivo_real) ? json_decode(file_get_contents($archivo_real), true) ?: [] : [];

$cedentes = ivr_get_cedentes();
$cedentesNombre = [];
foreach ($cedentes as $c) $cedentesNombre[$c['codigo']] = $c['nombre'];

$porDia     = [];
$porCedente = [];
$totPlan    = 0;
$totReal    = 0;

$cursor = new DateTime($fechaIni);
while ($cursor <= $finDT) {
    $fec = $cursor->format('Y-m-d');
    $porDia[$fec] = ['fecha'=>$fec, 'plan'=>0, 'real'=>0, 'plan_ti'=>0, 'real_ti'=>0, 'plan_rf'=>0, 'real_rf'=>0];
    $cursor->modify('+1 day');
}

function procesarJson($data, $esReal, &$porDia, &$porCedente, &$totPlan, &$totReal, $fechaIni, $fechaFin, $cedenteFiltro, $cedentesNombre) {
    foreach ($data as $fec => $cedentesData) {
        if ($fec < $fechaIni || $fec > $fechaFin) continue;
        foreach ($cedentesData as $cod => $tipos) {
            if ($cedenteFiltro !== 'todos' && $cod !== $cedenteFiltro) continue;
            $ti = (int)($tipos['TI'] ?? 0);
            $rf = (int)($tipos['RF'] ?? 0);
            $total = $ti + $rf;
            if ($total == 0) continue;

            if (!isset($porDia[$fec])) {
                $porDia[$fec] = ['fecha'=>$fec, 'plan'=>0, 'real'=>0, 'plan_ti'=>0, 'real_ti'=>0, 'plan_rf'=>0, 'real_rf'=>0];
            }
            
            if ($esReal) {
                $porDia[$fec]['real'] += $total;
                $porDia[$fec]['real_ti'] += $ti;
                $porDia[$fec]['real_rf'] += $rf;
                $totReal += $total;
            } else {
                $porDia[$fec]['plan'] += $total;
                $porDia[$fec]['plan_ti'] += $ti;
                $porDia[$fec]['plan_rf'] += $rf;
                $totPlan += $total;
            }

            if (!isset($porCedente[$cod])) {
                $nom = $cedentesNombre[$cod] ?? $cod;
                $porCedente[$cod] = ['codigo'=>$cod, 'nombre'=>$nom, 'plan'=>0, 'real'=>0, 'plan_ti'=>0, 'real_ti'=>0, 'plan_rf'=>0, 'real_rf'=>0];
            }
            if ($esReal) {
                $porCedente[$cod]['real'] += $total;
                $porCedente[$cod]['real_ti'] += $ti;
                $porCedente[$cod]['real_rf'] += $rf;
            } else {
                $porCedente[$cod]['plan'] += $total;
                $porCedente[$cod]['plan_ti'] += $ti;
                $porCedente[$cod]['plan_rf'] += $rf;
            }
        }
    }
}

procesarJson($dataPlan, false, $porDia, $porCedente, $totPlan, $totReal, $fechaIni, $fechaFin, $cedenteFiltro, $cedentesNombre);
procesarJson($dataReal, true, $porDia, $porCedente, $totPlan, $totReal, $fechaIni, $fechaFin, $cedenteFiltro, $cedentesNombre);
ksort($porDia);

$capacidadTotal = $capacidadManual * $diasAutorizados;
$totFaltante = $capacidadTotal - $totReal;
$totCumpl    = $capacidadTotal > 0 ? round(($totReal / $capacidadTotal) * 100, 1) : 0;
if ($totCumpl > 100) $totCumpl = 100;

function colorCumpl($pct) {
    if ($pct >= 95) return '#50715e';
    if ($pct >= 80) return '#c58b1a';
    return '#a64d55';
}
function fmtNum($n) { return number_format((int)$n); }
function nombreDia($fecha) { return ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'][(int)date('w', strtotime($fecha))]; }
function fechaBonita($fecha) { return date('d', strtotime($fecha)) . ' ' . ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'][(int)date('n', strtotime($fecha)) - 1]; }

// Datos gráfico
$chartLabels = []; $chartData = [];
$chartColors = ['#526b82','#c58b1a','#50715e','#a64d55','#0f6cbd','#8c6515','#6d28d9','#0e7490','#b91c1c','#15803d'];
foreach ($porCedente as $c) {
    $total = $c['real_ti'] + $c['real_rf'];
    if ($total > 0) { $chartLabels[] = $c['codigo']; $chartData[] = $total; }
}

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes IVR - Gateway 2</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .filtros-bar{background:#fff;border-radius:8px;padding:11px 14px;display:flex;gap:9px;align-items:center;flex-wrap:wrap;margin-bottom:11px;border:1px solid #e0e5e9}
        .filtro-btn{padding:6px 12px;border-radius:6px;border:1px solid #d7dfe6;background:#fff;color:#465d73;font:600 10.5px "Segoe UI",Arial,sans-serif;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:all .12s}
        .filtro-btn:hover{background:#f4f7f9}
        .filtro-btn.active{background:#526b82;color:#fff;border-color:#526b82}
        .filtro-btn.active i{color:#f0b859}
        .rango-fechas{display:flex;gap:6px;align-items:center;padding-left:9px;border-left:1px solid #dfe5ea}
        .rango-fechas label{font-size:9px;font-weight:700;color:#7b8895;text-transform:uppercase;letter-spacing:.04em}
        .rango-fechas input[type="date"],.rango-fechas input[type="number"],.rango-fechas select{padding:5px 8px;border:1px solid #d4dde5;border-radius:5px;font-family:"Segoe UI",Arial,sans-serif;font-size:11px;font-weight:600;color:#405469;background:#fff;outline:none}
        .rango-fechas input:focus,.rango-fechas select:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .btn-apply{background:#526b82;color:#fff;border:0;padding:6px 12px;border-radius:6px;font-weight:600;font-size:10.5px;cursor:pointer;font-family:"Segoe UI",Arial,sans-serif;display:inline-flex;align-items:center;gap:5px;transition:all .12s}
        .btn-apply:hover{background:#435a70}

        .kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(165px,1fr));gap:11px;margin-bottom:14px}
        .kpi-card{background:#fff;padding:13px 15px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .kpi-card::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .kpi-card.plan::before{background:#526b82}
        .kpi-card.capacidad::before{background:#7b8895}
        .kpi-card.real::before{background:#50715e}
        .kpi-card.falt::before{background:#a64d55}
        .kpi-card.cumpl::before{background:#c58b1a}
        .kpi-card .label{font-size:9.5px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700}
        .kpi-card .value{font-size:22px;font-weight:700;font-family:'Consolas',monospace;color:#173a5e;margin:6px 0 3px;line-height:1}
        .kpi-card.capacidad .value{color:#7b8895}
        .kpi-card.real .value{color:#50715e}
        .kpi-card.falt .value{color:#a64d55}
        .kpi-card.cumpl .value{color:#8c6515}
        .kpi-card .sub{font-size:10px;color:#7b8895;font-weight:500}

        .seccion{background:#fff;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);margin-bottom:14px;overflow:hidden}
        .seccion-header{padding:11px 16px;background:#f6f8fa;border-bottom:1px solid #dfe5ea;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
        .seccion-header h3{font-size:11.5px;font-weight:700;color:#465d73;text-transform:uppercase;letter-spacing:.05em;display:flex;align-items:center;gap:6px;margin:0}
        .seccion-header h3 i{color:#526b82;font-size:11px}
        .seccion-header .meta{font-size:10.5px;color:#7b8895;font-weight:600}

        .btn-export{background:#fff;color:#526b82;border:1px solid #d7dfe6;padding:7px 13px;border-radius:6px;font-weight:600;font-size:10.5px;cursor:pointer;font-family:"Segoe UI",Arial,sans-serif;display:inline-flex;align-items:center;gap:5px;transition:all .12s;text-decoration:none}
        .btn-export:hover{background:#f4f7f9}
        .btn-export.excel{color:#50715e;border-color:#c8e0d2}
        .btn-export.excel:hover{background:#f2f9f4}
        .btn-export.pdf{color:#a64d55;border-color:#f3d3d6}
        .btn-export.pdf:hover{background:#fcf3f4}

        table.rep{width:100%;border-collapse:collapse;font-size:10.5px}
        table.rep th,table.rep td{padding:7px 10px;text-align:right;border-bottom:1px solid #e8edf2;vertical-align:middle}
        table.rep th{background:#f6f8fa;color:#66778b;font-weight:700;font-size:9px;text-transform:uppercase;letter-spacing:.04em;white-space:nowrap}
        table.rep th:first-child,table.rep td:first-child{text-align:left}
        table.rep td.num{font-family:'Consolas',monospace;font-weight:700}
        table.rep tr:hover td{background:#fbfcfd}
        table.rep tfoot td{background:#f6f8fa;font-weight:700;color:#465d73;border-top:2px solid #dfe5ea;font-size:11px}
        table.rep td.pct{font-family:'Consolas',monospace;font-weight:700}
        table.rep td.capacidad{color:#7b8895}
        table.rep td.real{color:#50715e}
        table.rep td.falt{color:#a64d55}
        table.rep td.falt.ok{color:#50715e}

        table.rep tr.bloqueado td{background:#fafbfc !important;color:#c8d1da !important}
        table.rep tr.bloqueado td:first-child{color:#94a0af !important}
        table.rep tr.bloqueado td.num{color:#c8d1da !important}
        .lock-icon{font-size:10px;color:#c8d1da}

        .barra-cumpl{display:inline-block;width:54px;height:5px;background:#eff1f4;border-radius:4px;margin-left:5px;vertical-align:middle;overflow:hidden}
        .barra-cumpl>div{height:100%;border-radius:4px;transition:width .3s}

        .layout-chart{display:grid;grid-template-columns:340px 1fr;gap:0;align-items:stretch}
        @media (max-width:1024px){.layout-chart{grid-template-columns:1fr}}
        .chart-box{padding:16px;border-right:1px solid #dfe5ea;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#fafbfc}
        @media (max-width:1024px){.chart-box{border-right:0;border-bottom:1px solid #dfe5ea}}
        .chart-container{position:relative;width:100%;max-width:260px;height:260px}
        .chart-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none}
        .chart-center .ct-valor{font-size:22px;font-weight:700;font-family:'Consolas',monospace;color:#173a5e;line-height:1}
        .chart-center .ct-label{font-size:9px;font-weight:700;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;margin-top:3px}
        .chart-legend{margin-top:12px;display:flex;flex-direction:column;gap:5px;width:100%}
        .legend-item{display:flex;align-items:center;gap:7px;font-size:10.5px;font-weight:600;color:#405469}
        .legend-dot{width:11px;height:11px;border-radius:3px;flex-shrink:0}
        .legend-cod{font-weight:700;color:#465d73;min-width:36px;font-family:'Consolas',monospace}
        .legend-val{margin-left:auto;font-family:'Consolas',monospace;color:#7b8895;font-size:10px}
        .tabla-box{overflow-x:auto}

        .empty{text-align:center;padding:40px 20px;color:#7b8895}
        .empty i{font-size:32px;opacity:.3;margin-bottom:10px;display:block}
        .empty p{font-size:11.5px}

        @media print{
            .cobrosec-sidebar,.cobrosec-sidebar-toggle,.cobrosec-sidebar-reopen,
            .cobrosec-sidebar-overlay,.filtros-bar,.btn-export{display:none!important}
            .rrhh-shell{padding:0!important}
            body{background:#fff!important}
            .kpi-card,.seccion{box-shadow:none!important;border:1px solid #ccc!important}
        }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;max-width:1600px">

        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-chart-line"></i></div>
            <div>
                <h1>Reportes IVR - Gateway 2</h1>
                <p>Del <?= date('d M Y', strtotime($fechaIni)) ?> al <?= date('d M Y', strtotime($fechaFin)) ?></p>
            </div>
            <div style="margin-left:auto;display:flex;gap:6px">
                <a href="exportar_reporte_ivr.php?modo=<?= urlencode($modo) ?>&desde=<?= urlencode($fechaIni) ?>&hasta=<?= urlencode($fechaFin) ?>&cedente=<?= urlencode($cedenteFiltro) ?>" class="btn-export excel">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </a>
                <button class="btn-export pdf" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimir PDF
                </button>
            </div>
        </div>

        <form class="filtros-bar" method="GET" action="">
            <a href="?modo=hoy" class="filtro-btn <?= $modo === 'hoy' ? 'active' : '' ?>"><i class="fas fa-sun"></i> Hoy</a>
            <a href="?modo=semana" class="filtro-btn <?= $modo === 'semana' ? 'active' : '' ?>"><i class="fas fa-calendar-week"></i> Esta semana</a>
            <a href="?modo=mes" class="filtro-btn <?= $modo === 'mes' ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Este mes</a>
            
            <span class="rango-fechas">
                <label>Desde</label>
                <input type="date" name="desde" value="<?= htmlspecialchars($fechaIni) ?>">
                <label>Hasta</label>
                <input type="date" name="hasta" value="<?= htmlspecialchars($fechaFin) ?>">
                
                <label>N° Puertos</label>
                <input type="number" name="puertos_manual" value="<?= $puertosManual ?>" min="0" style="width:60px">
                
                <label>Cedente</label>
                <select name="cedente">
                    <option value="todos" <?= $cedenteFiltro === 'todos' ? 'selected' : '' ?>>Todos</option>
                    <?php foreach ($cedentes as $c): ?>
                        <option value="<?= htmlspecialchars($c['codigo']) ?>" <?= $cedenteFiltro === $c['codigo'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="hidden" name="modo" value="rango">
                <button type="submit" class="btn-apply"><i class="fas fa-filter"></i> Aplicar</button>
            </span>
        </form>

        <div class="kpi-grid">
            <div class="kpi-card plan">
                <div class="label">Planificado</div>
                <div class="value"><?= fmtNum($totPlan) ?></div>
                <div class="sub">Total en el período</div>
            </div>
            <div class="kpi-card capacidad">
                <div class="label">Capacidad</div>
                <div class="value"><?= fmtNum($capacidadTotal) ?></div>
                <div class="sub"><?= $diasAutorizados ?> día<?= $diasAutorizados !== 1 ? 's' : '' ?> autorizado<?= $diasAutorizados !== 1 ? 's' : '' ?> (<?= fmtNum($capacidadManual) ?>/día)</div>
            </div>
            <div class="kpi-card real">
                <div class="label">Enviado real</div>
                <div class="value"><?= fmtNum($totReal) ?></div>
                <div class="sub">Total en el período</div>
            </div>
            <div class="kpi-card falt">
                <div class="label">Faltante vs Capacidad</div>
                <div class="value"><?= $totFaltante < 0 ? '-' : '' ?><?= fmtNum(abs($totFaltante)) ?></div>
                <div class="sub">
                    <?php if ($totFaltante > 0): ?>Falta enviar para llenar el cupo
                    <?php elseif ($totFaltante < 0): ?>Excedido sobre la capacidad
                    <?php else: ?>Cupo completo<?php endif; ?>
                </div>
            </div>
            <div class="kpi-card cumpl">
                <div class="label">Cumplimiento</div>
                <div class="value" style="color:<?= colorCumpl($totCumpl) ?>"><?= $totCumpl ?>%</div>
                <div class="sub">Real vs Capacidad</div>
            </div>
        </div>

        <div class="seccion">
            <div class="seccion-header">
                <h3><i class="fas fa-calendar-day"></i> Detalle por día</h3>
                <span class="meta">
                    <?= count($porDia) ?> día<?= count($porDia) !== 1 ? 's' : '' ?> en el rango
                    · <?= $diasAutorizados ?> autorizado<?= $diasAutorizados !== 1 ? 's' : '' ?>
                </span>
            </div>

            <?php if (empty($porDia)): ?>
                <div class="empty"><i class="fas fa-inbox"></i><p>No hay datos en el período seleccionado</p></div>
            <?php else: ?>
                <div class="tabla-box">
                    <table class="rep">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Capacidad</th>
                                <th>Real TI</th>
                                <th>Real RF</th>
                                <th>Real Total</th>
                                <th>Faltante</th>
                                <th>Cumplimiento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($porDia as $f => $d):
                                $aut = $autorizadosPorFecha[$f] ?? 1;
                                $capacidadDia = $aut ? $capacidadManual : 0;
                                $faltDia = $aut ? ($capacidadDia - $d['real']) : 0;
                                $pctDia  = ($aut && $capacidadDia > 0) ? round(($d['real'] / $capacidadDia) * 100, 1) : 0;
                                if ($pctDia > 100) $pctDia = 100;
                                $col  = colorCumpl($pctDia);
                            ?>
                                <tr class="<?= !$aut ? 'bloqueado' : '' ?>">
                                    <td>
                                        <b><?= nombreDia($f) ?></b> · <?= fechaBonita($f) ?>
                                        <?php if (!$aut): ?><span class="lock-icon">🔒</span><?php endif; ?>
                                    </td>
                                    <td class="num capacidad">
                                        <?php if (!$aut): ?>—<?php else: ?><?= fmtNum($capacidadDia) ?><?php endif; ?>
                                    </td>
                                    <td class="num real"><?= fmtNum($d['real_ti']) ?></td>
                                    <td class="num real"><?= fmtNum($d['real_rf']) ?></td>
                                    <td class="num real"><b><?= fmtNum($d['real']) ?></b></td>
                                    <td class="num falt <?= $faltDia <= 0 ? 'ok' : '' ?>">
                                        <?php if (!$aut): ?>—<?php else: ?>
                                            <?= $faltDia > 0 ? '-' : ($faltDia < 0 ? '+' : '') ?><?= fmtNum(abs($faltDia)) ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pct" style="color:<?= $aut ? $col : '#c8d1da' ?>">
                                        <?php if (!$aut): ?>—<?php else: ?>
                                            <?= $pctDia ?>%
                                            <span class="barra-cumpl"><div style="width:<?= min(100, $pctDia) ?>%; background:<?= $col ?>"></div></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td>TOTAL</td>
                                <td class="num"><?= fmtNum($capacidadTotal) ?></td>
                                <td class="num"><?= fmtNum(array_sum(array_column($porDia, 'real_ti'))) ?></td>
                                <td class="num"><?= fmtNum(array_sum(array_column($porDia, 'real_rf'))) ?></td>
                                <td class="num"><?= fmtNum($totReal) ?></td>
                                <td class="num"><?= $totFaltante > 0 ? '-' : ($totFaltante < 0 ? '+' : '') ?><?= fmtNum(abs($totFaltante)) ?></td>
                                <td class="pct" style="color:<?= colorCumpl($totCumpl) ?>"><?= $totCumpl ?>%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="seccion">
            <div class="seccion-header">
                <h3><i class="fas fa-building"></i> Enviado por cedente</h3>
                <span class="meta"><?= count($porCedente) ?> cedente<?= count($porCedente) !== 1 ? 's' : '' ?> con registros</span>
            </div>

            <?php if (empty($porCedente)): ?>
                <div class="empty"><i class="fas fa-inbox"></i><p>No hay datos en el período seleccionado</p></div>
            <?php else:
                $totRealTi = array_sum(array_column($porCedente, 'real_ti'));
                $totRealRf = array_sum(array_column($porCedente, 'real_rf'));
                $totRealGen = $totRealTi + $totRealRf;
            ?>
                <div class="layout-chart">
                    <div class="chart-box">
                        <div class="chart-container">
                            <canvas id="chartCedentes"></canvas>
                            <div class="chart-center">
                                <div class="ct-valor"><?= fmtNum($totRealGen) ?></div>
                                <div class="ct-label">Total enviado</div>
                            </div>
                        </div>
                        <div class="chart-legend" id="legendCedentes"></div>
                    </div>
                    <div class="tabla-box">
                        <table class="rep">
                            <thead>
                                <tr>
                                    <th>Cedente</th>
                                    <th>Real TI</th>
                                    <th>Real RF</th>
                                    <th>Total Enviado</th>
                                    <th>% del Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($porCedente as $cod => $c):
                                    $realCed = $c['real_ti'] + $c['real_rf'];
                                    $pctPart = $totRealGen > 0 ? round(($realCed / $totRealGen) * 100, 1) : 0;
                                ?>
                                    <tr>
                                        <td><b style="color:#465d73"><?= htmlspecialchars($cod) ?></b> · <?= htmlspecialchars($c['nombre']) ?></td>
                                        <td class="num real"><?= fmtNum($c['real_ti']) ?></td>
                                        <td class="num real"><?= fmtNum($c['real_rf']) ?></td>
                                        <td class="num real"><b><?= fmtNum($realCed) ?></b></td>
                                        <td class="pct" style="color:#465d73">
                                            <?= $pctPart ?>%
                                            <span class="barra-cumpl"><div style="width:<?= min(100, $pctPart) ?>%; background:#526b82"></div></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td>TOTAL</td>
                                    <td class="num"><?= fmtNum($totRealTi) ?></td>
                                    <td class="num"><?= fmtNum($totRealRf) ?></td>
                                    <td class="num"><?= fmtNum($totRealGen) ?></td>
                                    <td class="pct" style="color:#465d73">100%</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    (function(){
        const labels = <?= json_encode($chartLabels, JSON_UNESCAPED_UNICODE) ?>;
        const data   = <?= json_encode($chartData,   JSON_UNESCAPED_UNICODE) ?>;
        const colors = <?= json_encode(array_slice($chartColors, 0, count($chartLabels)), JSON_UNESCAPED_UNICODE) ?>;
        if (!labels.length) return;

        const ctx = document.getElementById('chartCedentes').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: { labels: labels, datasets: [{ data: data, backgroundColor: colors, borderColor: '#ffffff', borderWidth: 3, hoverOffset: 8 }] },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '65%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#2c3e50', titleColor: '#fff', bodyColor: '#fff',
                        padding: 10, cornerRadius: 6,
                        titleFont: { family: 'Segoe UI', size: 12, weight: '600' },
                        bodyFont:  { family: 'Consolas', size: 11 },
                        callbacks: {
                            label: function(ctx){
                                const total = ctx.dataset.data.reduce((a,b) => a+b, 0);
                                const v = ctx.parsed;
                                const pct = total > 0 ? ((v / total) * 100).toFixed(1) : 0;
                                return `  ${v.toLocaleString('es-EC')}  (${pct}%)`;
                            }
                        }
                    }
                },
                animation: { animateRotate: true, animateScale: true, duration: 800 }
            }
        });

        const legendBox = document.getElementById('legendCedentes');
        const total = data.reduce((a,b) => a+b, 0);
        labels.forEach((lab, i) => {
            const val = data[i];
            const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
            const item = document.createElement('div');
            item.className = 'legend-item';
            item.innerHTML = `
                <span class="legend-dot" style="background:${colors[i]}"></span>
                <span class="legend-cod">${lab}</span>
                <span style="color:#7b8895;font-weight:500">${pct}%</span>
                <span class="legend-val">${val.toLocaleString('es-EC')}</span>
            `;
            legendBox.appendChild(item);
        });
    })();
    </script>
</body>
</html>