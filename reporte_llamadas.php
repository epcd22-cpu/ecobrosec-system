<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();
$rutas_menu = [__DIR__ . '/../../menu.php', __DIR__ . '/../../sistema-sms/menu.php'];
$menu_path = '';
foreach ($rutas_menu as $ruta) { if (file_exists($ruta)) { $menu_path = $ruta; break; } }

$campana_id = $_GET['campana_id'] ?? null;

// SI HAY ID DE CAMPAÑA -> VISTA DETALLE (TABLA)
if ($campana_id) {
    $stmt = $pdo->prepare("SELECT nombre, fecha_inicio, ejecutivo, cedente FROM ivr_campanas WHERE id = ?");
    $stmt->execute([$campana_id]);
    $camp_info = $stmt->fetch(PDO::FETCH_ASSOC);
    $detalles = $pdo->query("SELECT telefono, nombre, estado_llamada, duracion_llamada, fecha_procesado FROM ivr_detalles WHERE campana_id = $campana_id ORDER BY fecha_procesado DESC")->fetchAll(PDO::FETCH_ASSOC);
} 
// SINO -> VISTA DASHBOARD (GRÁFICOS Y FILTROS)
else {
    $fecha_desde = $_GET['desde'] ?? date('Y-m-01');
    $fecha_hasta = $_GET['hasta'] ?? date('Y-m-d');
    $buscar = $_GET['buscar'] ?? '';
    $filtro_cedente = $_GET['cedente'] ?? '';
    $estado_filtro = $_GET['estado'] ?? 'todos';

    $lista_cedentes = $pdo->query("SELECT DISTINCT cedente FROM ivr_campanas WHERE cedente IS NOT NULL AND cedente != ''")->fetchAll(PDO::FETCH_COLUMN);

    $where = "WHERE c.fecha_inicio BETWEEN '$fecha_desde' AND '$fecha_hasta'";
    if ($buscar) $where .= " AND c.nombre LIKE '%$buscar%'";
    if ($filtro_cedente) $where .= " AND c.cedente = '$filtro_cedente'";
    if ($estado_filtro !== 'todos') $where .= " AND c.estado = '$estado_filtro'";

    $kpi_campanas = $pdo->query("SELECT COUNT(c.id) FROM ivr_campanas c $where")->fetchColumn();
    $kpi_llamadas = $pdo->query("SELECT COUNT(d.id) FROM ivr_detalles d JOIN ivr_campanas c ON d.campana_id = c.id $where")->fetchColumn();
    $kpi_exitos = $pdo->query("SELECT COUNT(d.id) FROM ivr_detalles d JOIN ivr_campanas c ON d.campana_id = c.id $where AND d.estado_llamada = 'ANSWERED'")->fetchColumn();
    $kpi_fallos = $kpi_llamadas - $kpi_exitos;
    $tasa_exito = ($kpi_llamadas > 0) ? round(($kpi_exitos / $kpi_llamadas) * 100, 1) : 0;

    $top_campanas = $pdo->query("SELECT c.id, c.nombre, c.fecha_inicio, c.cedente, COUNT(d.id) as total FROM ivr_campanas c LEFT JOIN ivr_detalles d ON c.id = d.campana_id $where GROUP BY c.id ORDER BY total DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    $estados_camp = $pdo->query("SELECT estado, COUNT(*) as cantidad FROM ivr_campanas c $where GROUP BY estado")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<?php if ($menu_path) include $menu_path; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    body { background-color: #f4f6f9; font-family: "Segoe UI", Arial, sans-serif; color: #4a5768; }
    .cobrosec-container { max-width: 1300px; margin: 0 auto; padding: 25px 20px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-title h1 { font-size: 24px; font-weight: 800; color: #1e293b; margin: 0 0 5px 0; }
    .filter-bar { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; gap: 15px; align-items: flex-end; margin-bottom: 25px; flex-wrap: wrap; }
    .form-group { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 140px; }
    .form-label { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .form-control { padding: 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; }
    .btn { padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
    .btn-primary { background: #294c72; color: white; } .btn-success { background: #10b981; color: white; } .btn-outline { background: white; border: 1px solid #cbd5e1; color: #475569; }
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 25px; }
    .kpi-card { background: white; padding: 20px; border-radius: 12px; border-left: 5px solid; display: flex; align-items: center; gap: 15px; }
    .kpi-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 20px; }
    .kpi-info h3 { margin: 0; font-size: 24px; font-weight: 800; } .kpi-info p { margin: 0; font-size: 12px; color: #64748b; font-weight: 600; text-transform: uppercase; }
    .kpi-blue { border-color: #3b82f6; } .kpi-blue .kpi-icon { background: #eff6ff; color: #3b82f6; }
    .kpi-yellow { border-color: #f59e0b; } .kpi-yellow .kpi-icon { background: #fffbeb; color: #f59e0b; }
    .kpi-green { border-color: #10b981; } .kpi-green .kpi-icon { background: #ecfdf5; color: #10b981; }
    .kpi-red { border-color: #ef4444; } .kpi-red .kpi-icon { background: #fef2f2; color: #ef4444; }
    .charts-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 25px; }
    .chart-card { background: white; padding: 20px; border-radius: 12px; }
    .chart-title { font-size: 14px; font-weight: 700; margin: 0 0 15px 0; }
    .chart-container { position: relative; height: 200px; width: 100%; }
    .top-list { background: white; border-radius: 12px; padding: 20px; }
    .top-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #f1f5f9; }
    .top-rank { width: 25px; height: 25px; border-radius: 6px; background: #f8fafc; display: flex; justify-content: center; align-items: center; font-weight: 700; font-size: 12px; }
    .top-rank.rank-1 { background: #fef3c7; color: #d97706; }
    .top-info { flex: 1; padding-left: 15px; }
    .top-name { font-weight: 700; font-size: 13px; } .top-date { font-size: 11px; color: #94a3b8; }
    .top-value { font-weight: 800; color: #294c72; font-size: 16px; margin-right: 10px; }
    .btn-sm { padding: 5px 12px; font-size: 11px; background: #f1f5f9; border-radius: 6px; color: #475569; text-decoration: none; font-weight: 600; }
    .table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; }
    .table th { background: #f8fafc; color: #94a0af; font-size: 11px; padding: 15px 20px; text-align: left; text-transform: uppercase; }
    .table td { padding: 15px 20px; border-bottom: 1px solid #e8edf2; font-size: 13px; font-weight: 600; }
    .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
    .res-ok { background: #e6f4ec; color: #50715e; } .res-warn { background: #fdf3e3; color: #c58b1a; } .res-bad { background: #fcf3f4; color: #a64d55; }
</style>
<div class="cobrosec-container">
    <?php if ($campana_id): ?>
        <!-- DETALLE -->
        <div class="page-header">
            <div class="page-title">
                <h1>Detalle de Campaña</h1>
                <p><strong><?= htmlspecialchars($camp_info['nombre']) ?></strong> | <?= $camp_info['ejecutivo'] ?> | <?= $camp_info['cedente'] ?></p>
            </div>
            <div style="display:flex; gap:10px;">
                <a href="exportar_reporte_llamadas.php?campana_id=<?= $campana_id ?>" class="btn btn-success">Descargar CSV</a>
                <a href="reporte_llamadas.php" class="btn btn-outline">Volver al Dashboard</a>
            </div>
        </div>
        <table class="table">
            <thead><tr><th>TELÉFONO</th><th>NOMBRE</th><th>RESULTADO</th><th>DURACIÓN</th><th>FECHA/HORA</th></tr></thead>
            <tbody>
                <?php foreach ($detalles as $d): 
                    $est = strtoupper(trim($d['estado_llamada'] ?? ''));
                    $cls = 'res-warn'; $txt = 'Procesando...';
                    if ($est === 'ANSWERED') { $cls = 'res-ok'; $txt = 'Contestada'; }
                    elseif (strpos($est, 'NOANSWER') !== false || strpos($est, 'NO ANSWER') !== false) { $cls = 'res-warn'; $txt = 'No Contestada'; }
                    elseif ($est === 'BUSY' || $est === 'FAILED' || $est === 'CONGESTION') { $cls = 'res-bad'; $txt = 'Fallida/Ocupada'; }
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($d['telefono']) ?></strong></td>
                    <td><?= htmlspecialchars($d['nombre'] ?? 'Desconocido') ?></td>
                    <td><span class="badge <?= $cls ?>"><?= $txt ?></span></td>
                    <td><?= (int)$d['duracion_llamada'] ?> seg</td>
                    <td><?= $d['fecha_procesado'] ? date('d/m/Y H:i', strtotime($d['fecha_procesado'])) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$detalles): ?><tr><td colspan="5" style="text-align:center;">No hay números.</td></tr><?php endif; ?>
            </tbody>
        </table>
    <?php else: ?>
        <!-- DASHBOARD -->
        <div class="page-header"><div class="page-title"><h1>Reportes y Estadísticas</h1><p>Análisis visual de campañas</p></div></div>
        <form class="filter-bar" method="GET">
            <div class="form-group"><label class="form-label">Desde</label><input type="date" name="desde" class="form-control" value="<?= $fecha_desde ?>"></div>
            <div class="form-group"><label class="form-label">Hasta</label><input type="date" name="hasta" class="form-control" value="<?= $fecha_hasta ?>"></div>
            <div class="form-group"><label class="form-label">Cedente</label>
                <select name="cedente" class="form-control">
                    <option value="">Todos</option>
                    <?php foreach ($lista_cedentes as $ced): ?><option value="<?= $ced ?>" <?= $filtro_cedente == $ced ? 'selected' : '' ?>><?= $ced ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" style="flex: 2;"><label class="form-label">Buscar</label><input type="text" name="buscar" class="form-control" value="<?= htmlspecialchars($buscar) ?>"></div>
            <button type="submit" class="btn btn-primary">Aplicar</button>
            <a href="reporte_llamadas.php" class="btn btn-outline">Reset</a>
        </form>
        <div class="kpi-grid">
            <div class="kpi-card kpi-blue"><div class="kpi-icon">C</div><div class="kpi-info"><h3><?= number_format($kpi_campanas) ?></h3><p>Campañas</p></div></div>
            <div class="kpi-card kpi-yellow"><div class="kpi-icon">L</div><div class="kpi-info"><h3><?= number_format($kpi_llamadas) ?></h3><p>Llamadas</p></div></div>
            <div class="kpi-card kpi-green"><div class="kpi-icon">E</div><div class="kpi-info"><h3><?= number_format($kpi_exitos) ?></h3><p>Contestadas</p></div></div>
            <div class="kpi-card kpi-red"><div class="kpi-icon">X</div><div class="kpi-info"><h3><?= number_format($kpi_fallos) ?></h3><p>No Contestadas</p></div></div>
        </div>
        <div class="charts-grid">
            <div class="chart-card"><h4 class="chart-title">Distribución de Llamadas</h4><div class="chart-container"><canvas id="chartDist"></canvas></div></div>
            <div class="chart-card"><h4 class="chart-title">Estado de Campañas</h4><div class="chart-container"><canvas id="chartEst"></canvas></div></div>
            <div class="chart-card"><h4 class="chart-title">Tasa de Éxito</h4><div class="chart-container"><canvas id="chartEx"></canvas></div></div>
        </div>
        <div class="top-list">
            <h4 class="chart-title">TOP 5 Campañas</h4>
            <?php foreach ($top_campanas as $i => $tc): ?>
                <div class="top-item">
                    <div class="top-rank <?= $i == 0 ? 'rank-1' : '' ?>"><?= $i + 1 ?></div>
                    <div class="top-info"><div class="top-name"><?= htmlspecialchars($tc['nombre']) ?></div><div class="top-date"><?= $tc['cedente'] ?> · <?= date('d/m/Y', strtotime($tc['fecha_inicio'])) ?></div></div>
                    <div><span class="top-value"><?= $tc['total'] ?></span><a href="reporte_llamadas.php?campana_id=<?= $tc['id'] ?>" class="btn-sm">Ver Detalle</a></div>
                </div>
            <?php endforeach; ?>
        </div>
        <script>
            new Chart(document.getElementById('chartDist'), { type: 'doughnut', data: { labels: ['Contestadas', 'No Contestadas'], datasets: [{ data: [<?= $kpi_exitos ?>, <?= $kpi_fallos ?>], backgroundColor: ['#10b981', '#ef4444'], borderWidth: 0, cutout: '75%' }] }, options: { responsive: true, maintainAspectRatio: false } });
            new Chart(document.getElementById('chartEst'), { type: 'doughnut', data: { labels: <?= json_encode(array_column($estados_camp, 'estado')) ?>, datasets: [{ data: <?= json_encode(array_column($estados_camp, 'cantidad')) ?>, backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'], borderWidth: 0, cutout: '75%' }] }, options: { responsive: true, maintainAspectRatio: false } });
            new Chart(document.getElementById('chartEx'), { type: 'doughnut', data: { labels: ['Éxito', 'Fallo'], datasets: [{ data: [<?= $tasa_exito ?>, <?= 100 - $tasa_exito ?>], backgroundColor: ['#10b981', '#f1f5f9'], borderWidth: 0, cutout: '85%' }] }, options: { responsive: true, maintainAspectRatio: false } });
        </script>
    <?php endif; ?>
</div>
