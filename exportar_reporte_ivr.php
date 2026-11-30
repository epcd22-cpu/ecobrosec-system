<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/config_ivr.php';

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
        $fechaIni = date('Y-m-d', strtotime('monday this week'));
        $fechaFin = date('Y-m-d', strtotime('sunday this week'));
}
if ($fechaIni > $fechaFin) [$fechaIni, $fechaFin] = [$fechaFin, $fechaIni];

$cedenteFiltro = $_GET['cedente'] ?? 'todos';

$pdo = ivr_db();
$sql = "SELECT pd.fecha, pd.cedente_codigo, pd.cedente_tipo,
               pd.meta_asignada, pd.cargados,
               c.nombre AS cedente_nombre
          FROM planificacion_diaria pd
          LEFT JOIN cedentes c ON c.codigo = pd.cedente_codigo
         WHERE pd.fecha BETWEEN :ini AND :fin";
$params = ['ini' => $fechaIni, 'fin' => $fechaFin];
if ($cedenteFiltro !== 'todos') {
    $sql .= " AND pd.cedente_codigo = :cod";
    $params['cod'] = $cedenteFiltro;
}
$sql .= " ORDER BY pd.fecha ASC, c.id ASC";

$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$nombreArchivo = 'reporte_ivr_' . $fechaIni . '_a_' . $fechaFin . '.csv';
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF";
$out = fopen('php://output', 'w');

fputcsv($out, ['REPORTE IVR - COBROSEC']);
fputcsv($out, ['Desde:', $fechaIni, 'Hasta:', $fechaFin]);
fputcsv($out, ['Cedente:', $cedenteFiltro === 'todos' ? 'Todos' : $cedenteFiltro]);
fputcsv($out, []);

fputcsv($out, ['=== DETALLE POR DÍA ===']);
fputcsv($out, ['Fecha', 'Día', 'Plan TI', 'Real TI', 'Plan RF', 'Real RF', 'Plan Total', 'Real Total', 'Faltante', 'Cumplimiento %']);

$porDia = [];
$totPlan = 0; $totReal = 0;

foreach ($rows as $r) {
    $plan = (int)$r['meta_asignada'];
    $real = (int)$r['cargados'];
    $fec  = $r['fecha'];
    $tipo = ivr_normalizar_tipo($r['cedente_tipo']);

    $totPlan += $plan; $totReal += $real;

    if (!isset($porDia[$fec])) {
        $porDia[$fec] = ['plan_ti'=>0, 'real_ti'=>0, 'plan_rf'=>0, 'real_rf'=>0, 'plan'=>0, 'real'=>0];
    }
    $porDia[$fec]['plan'] += $plan;
    $porDia[$fec]['real'] += $real;
    if ($tipo === 'TI') { $porDia[$fec]['plan_ti'] += $plan; $porDia[$fec]['real_ti'] += $real; }
    else                { $porDia[$fec]['plan_rf'] += $plan; $porDia[$fec]['real_rf'] += $real; }
}
ksort($porDia);

$dias = ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'];
foreach ($porDia as $f => $d) {
    $falt = $d['plan'] - $d['real'];
    $pct  = $d['plan'] > 0 ? round(($d['real'] / $d['plan']) * 100, 1) : 0;
    fputcsv($out, [
        $f, $dias[(int)date('w', strtotime($f))],
        $d['plan_ti'], $d['real_ti'],
        $d['plan_rf'], $d['real_rf'],
        $d['plan'], $d['real'],
        $falt, $pct . '%'
    ]);
}

$faltTotal = $totPlan - $totReal;
$pctTotal = $totPlan > 0 ? round(($totReal / $totPlan) * 100, 1) : 0;
fputcsv($out, ['TOTAL', '',
    array_sum(array_column($porDia, 'plan_ti')), array_sum(array_column($porDia, 'real_ti')),
    array_sum(array_column($porDia, 'plan_rf')), array_sum(array_column($porDia, 'real_rf')),
    $totPlan, $totReal, $faltTotal, $pctTotal . '%'
]);

fputcsv($out, []); fputcsv($out, []);

fputcsv($out, ['=== DETALLE POR CEDENTE ===']);
fputcsv($out, ['Código', 'Cedente', 'Plan TI', 'Real TI', 'Plan RF', 'Real RF', 'Plan Total', 'Real Total', 'Faltante', 'Cumplimiento %']);

$porCedente = [];
foreach ($rows as $r) {
    $plan = (int)$r['meta_asignada'];
    $real = (int)$r['cargados'];
    $cod  = $r['cedente_codigo'];
    $nom  = $r['cedente_nombre'] ?: $cod;
    $tipo = ivr_normalizar_tipo($r['cedente_tipo']);

    if (!isset($porCedente[$cod])) {
        $porCedente[$cod] = ['nombre'=>$nom, 'plan_ti'=>0, 'real_ti'=>0, 'plan_rf'=>0, 'real_rf'=>0, 'plan'=>0, 'real'=>0];
    }
    $porCedente[$cod]['plan'] += $plan;
    $porCedente[$cod]['real'] += $real;
    if ($tipo === 'TI') { $porCedente[$cod]['plan_ti'] += $plan; $porCedente[$cod]['real_ti'] += $real; }
    else                { $porCedente[$cod]['plan_rf'] += $plan; $porCedente[$cod]['real_rf'] += $real; }
}

foreach ($porCedente as $cod => $c) {
    $falt = $c['plan'] - $c['real'];
    $pct  = $c['plan'] > 0 ? round(($c['real'] / $c['plan']) * 100, 1) : 0;
    fputcsv($out, [
        $cod, $c['nombre'],
        $c['plan_ti'], $c['real_ti'],
        $c['plan_rf'], $c['real_rf'],
        $c['plan'], $c['real'],
        $falt, $pct . '%'
    ]);
}

fputcsv($out, ['TOTAL', '',
    array_sum(array_column($porCedente, 'plan_ti')), array_sum(array_column($porCedente, 'real_ti')),
    array_sum(array_column($porCedente, 'plan_rf')), array_sum(array_column($porCedente, 'real_rf')),
    $totPlan, $totReal, $faltTotal, $pctTotal . '%'
]);

fclose($out);
exit;