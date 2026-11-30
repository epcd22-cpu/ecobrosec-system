<?php
require_once 'config.php';
session_start();

$pdo = getDB();

// ═══════════════════════════════════════════════════════════════
// AJAX: Obtener detalle de campaña individual
// ═══════════════════════════════════════════════════════════════
if (isset($_GET['ajax']) && $_GET['ajax'] === 'detalle') {
    header('Content-Type: application/json; charset=utf-8');
    
    $id = intval($_GET['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'error' => 'ID inválido']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM campanas WHERE id = ?");
        $stmt->execute([$id]);
        $campana = $stmt->fetch();
        
        if (!$campana) {
            echo json_encode(['success' => false, 'error' => 'Campaña no encontrada']);
            exit;
        }
        
        $stmt = $pdo->prepare("SELECT id, telefono, nombre, tel_eje, mensaje, estado, respuesta, fecha_envio 
                               FROM campana_detalles WHERE campana_id = ? ORDER BY id ASC LIMIT 2000");
        $stmt->execute([$id]);
        $detalles = $stmt->fetchAll();
        
        $enviados = 0; $fallidos = 0; $pendientes = 0;
        foreach ($detalles as $d) {
            if ($d['estado'] === 'enviado') $enviados++;
            elseif ($d['estado'] === 'fallido') $fallidos++;
            else $pendientes++;
        }
        
        echo json_encode([
            'success' => true,
            'campana' => $campana,
            'detalles' => $detalles,
            'contadores' => [
                'enviados' => $enviados,
                'fallidos' => $fallidos,
                'pendientes' => $pendientes,
                'total' => count($detalles)
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// FILTROS
$fecha_desde = isset($_GET['desde']) && !empty($_GET['desde']) ? $_GET['desde'] : null;
$fecha_hasta = isset($_GET['hasta']) && !empty($_GET['hasta']) ? $_GET['hasta'] : date('Y-m-d');
$filtro_estado = $_GET['estado'] ?? 'todas';

$where = ["DATE(c.fecha_creacion) <= ?"];
$params = [$fecha_hasta];

if ($fecha_desde) {
    $where[] = "DATE(c.fecha_creacion) >= ?";
    $params[] = $fecha_desde;
}

if ($filtro_estado !== 'todas') {
    $where[] = "c.estado = ?";
    $params[] = $filtro_estado;
}

$where_sql = "WHERE " . implode(' AND ', $where);

// ESTADÍSTICAS
try {
    $stmt = $pdo->prepare("SELECT 
        COUNT(*) as total_campanas,
        COALESCE(SUM(c.total_envios), 0) as total_envios,
        COALESCE(SUM(c.exitosos), 0) as total_exitosos,
        COALESCE(SUM(c.fallidos), 0) as total_fallidos
        FROM campanas c $where_sql");
    $stmt->execute($params);
    $stats_general = $stmt->fetch();
} catch (Exception $e) {
    $stats_general = ['total_campanas' => 0, 'total_envios' => 0, 'total_exitosos' => 0, 'total_fallidos' => 0];
}

$tasa_exito = $stats_general['total_envios'] > 0 
    ? round(($stats_general['total_exitosos'] / $stats_general['total_envios']) * 100, 2) 
    : 0;

// DISTRIBUCIÓN POR ESTADO
try {
    $stmt = $pdo->prepare("SELECT c.estado, COUNT(*) as total FROM campanas c $where_sql GROUP BY c.estado");
    $stmt->execute($params);
    $distribucion_estados = $stmt->fetchAll();
} catch (Exception $e) {
    $distribucion_estados = [];
}

// TOP 5
try {
    $stmt = $pdo->prepare("SELECT c.id, c.nombre, c.total_envios, c.exitosos, c.fallidos, c.fecha_creacion
        FROM campanas c $where_sql
        ORDER BY c.total_envios DESC LIMIT 5");
    $stmt->execute($params);
    $top_campanas = $stmt->fetchAll();
} catch (Exception $e) {
    $top_campanas = [];
}

$sms_exitosos = (int)$stats_general['total_exitosos'];
$sms_fallidos = (int)$stats_general['total_fallidos'];

// LISTA CON PAGINADO
$pagina = max(1, intval($_GET['pagina'] ?? 1));
$por_pagina = 10;
$offset = ($pagina - 1) * $por_pagina;

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM campanas c $where_sql");
    $stmt->execute($params);
    $total_campanas = (int)$stmt->fetchColumn();
    $total_paginas = max(1, ceil($total_campanas / $por_pagina));
    
    if ($pagina > $total_paginas) {
        $pagina = $total_paginas;
        $offset = ($pagina - 1) * $por_pagina;
    }
    
    $stmt = $pdo->prepare("SELECT c.* FROM campanas c $where_sql ORDER BY c.id DESC LIMIT $por_pagina OFFSET $offset");
    $stmt->execute($params);
    $campanas = $stmt->fetchAll();
} catch (Exception $e) {
    $total_campanas = 0;
    $total_paginas = 1;
    $campanas = [];
}

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* ====== Ajustes específicos de la pantalla ====== */

        /* Filtros */
        .filters-card{background:#fff;border-radius:8px;padding:12px 14px;border:1px solid #e0e5e9;margin-bottom:11px}
        .filters-row{display:flex;align-items:flex-end;gap:10px;flex-wrap:wrap}
        .filter-group{display:flex;flex-direction:column;gap:4px;flex:1;min-width:140px}
        .filter-label{font-size:9px;font-weight:700;color:#6b7987;text-transform:uppercase;letter-spacing:.02em}
        .filter-input,.filter-select{padding:7px 10px;border:1px solid #d4dde5;border-radius:6px;font-size:11px;font-family:"Segoe UI",Arial,sans-serif;color:#405469;background:#fff;outline:none;transition:all .15s}
        .filter-input:focus,.filter-select:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .filter-select{cursor:pointer;font-weight:600}
        .filter-actions{display:flex;gap:6px}

        /* Stats bar */
        .stats-bar{display:grid;grid-template-columns:repeat(5,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:1100px){.stats-bar{grid-template-columns:repeat(3,1fr)}}
        @media (max-width:700px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
        .stat-icon.blue{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.gold{background:#fdf3e3;color:#c58b1a}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.red{background:#fcf3f4;color:#a64d55}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-info .v{font-size:17px;font-weight:700;font-family:'Consolas',monospace;line-height:1;color:#173a5e}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;font-weight:700;letter-spacing:.05em;margin-top:3px}

        /* Charts grid */
        .charts-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:11px;margin-bottom:11px}
        @media (max-width:1100px){.charts-grid{grid-template-columns:1fr 1fr}}
        @media (max-width:700px){.charts-grid{grid-template-columns:1fr}}

        /* Card */
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea;gap:10px;flex-wrap:wrap}
        .card-head h3{margin:0;color:#465d73;font-size:11.5px;font-weight:700;display:flex;align-items:center;gap:6px;text-transform:uppercase;letter-spacing:.04em}
        .card-head h3 i{color:#526b82;font-size:11px}

        .chart-circle-wrap{position:relative;height:220px;display:flex;align-items:center;justify-content:center}

        .chart-info{display:flex;justify-content:center;gap:14px;margin-top:11px;padding-top:9px;border-top:1px solid #dfe5ea;flex-wrap:wrap}
        .chart-info-item{display:flex;align-items:center;gap:6px;font-size:10.5px}
        .chart-info-dot{width:9px;height:9px;border-radius:3px;flex-shrink:0}
        .chart-info-label{color:#7b8895;font-weight:600}
        .chart-info-value{color:#405469;font-weight:700;font-family:'Consolas',monospace}

        /* Top 5 */
        .top-item{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #e8edf2}
        .top-item:last-child{border-bottom:none}
        .top-rank{width:24px;height:24px;border-radius:6px;background:#465d73;color:#fff;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;font-family:'Consolas',monospace;flex-shrink:0}
        .top-rank.gold{background:#c58b1a}
        .top-rank.silver{background:#7b8895}
        .top-rank.bronze{background:#8c6515}
        .top-info{flex:1;min-width:0}
        .top-nombre{font-size:11px;font-weight:700;color:#465d73;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .top-meta{font-size:10px;color:#94a0af;margin-top:1px;font-family:'Consolas',monospace}
        .top-count{font-size:13px;font-weight:700;color:#c58b1a;font-family:'Consolas',monospace}

        /* Leyenda interpretación */
        .interp-item{display:flex;gap:10px;align-items:flex-start;margin-bottom:11px}
        .interp-icon{width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px}
        .interp-icon.blue{background:#eaf3fb;color:#0f6cbd}
        .interp-icon.gold{background:#fdf3e3;color:#c58b1a}
        .interp-icon.amber{background:#fdf3e3;color:#c58b1a}
        .interp-title{font-size:11px;font-weight:700;color:#465d73;margin-bottom:2px}
        .interp-desc{font-size:10.5px;color:#7b8895;line-height:1.5}

        /* Lista campañas */
        .campanas-list{background:#fff;border-radius:8px;border:1px solid #dfe5ea;overflow:hidden}
        .campanas-list-header{padding:11px 14px;border-bottom:1px solid #dfe5ea;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
        .campanas-list-title{font-size:11.5px;font-weight:700;color:#465d73;display:flex;align-items:center;gap:6px;text-transform:uppercase;letter-spacing:.04em}
        .campanas-list-title i{color:#526b82}
        .campanas-list-title .badge-count{background:#526b82;color:#fff;padding:1px 7px;border-radius:4px;font-size:9.5px;font-family:'Consolas',monospace;font-weight:700;margin-left:3px}

        .campana-row{display:grid;grid-template-columns:55px 1fr 130px 140px 140px 100px;gap:12px;padding:11px 14px;align-items:center;border-bottom:1px solid #e8edf2;cursor:pointer;transition:background .12s;position:relative}
        @media (max-width:1200px){.campana-row{grid-template-columns:55px 1fr 130px 140px 100px}.campana-row .col-fecha{display:none}}
        @media (max-width:900px){.campana-row{grid-template-columns:1fr 100px;gap:8px}.campana-row > *:not(.col-info):not(.col-acciones){display:none}}
        .campana-row:last-child{border-bottom:none}
        .campana-row:hover{background:#f9fafb}
        .campana-row::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:#dfe5ea}
        .campana-row.en_cola::before{background:#526b82}
        .campana-row.ejecutando::before{background:#c58b1a}
        .campana-row.pausada::before{background:#7b8895}
        .campana-row.completada::before{background:#50715e}

        .col-id{font-family:'Consolas',monospace;font-weight:700;font-size:11.5px;color:#526b82}
        .col-info .nombre{font-size:11.5px;font-weight:700;color:#465d73;line-height:1.3;margin-bottom:2px}
        .col-info .meta{font-size:10px;color:#94a0af;font-family:'Consolas',monospace}

        .badge-status{font-size:9px;font-weight:700;padding:3px 8px;border-radius:5px;text-transform:uppercase;letter-spacing:.04em;font-family:'Consolas',monospace;display:inline-flex;align-items:center;gap:3px}
        .badge-status.en_cola{background:#eaf3fb;color:#0f6cbd}
        .badge-status.ejecutando{background:#fdf3e3;color:#c58b1a}
        .badge-status.pausada{background:#eff1f4;color:#7b8895}
        .badge-status.completada{background:#e6f4ec;color:#50715e}

        .mini-stat{text-align:center}
        .mini-stat .v{font-size:12px;font-weight:700;font-family:'Consolas',monospace}
        .mini-stat .l{font-size:8px;color:#94a0af;text-transform:uppercase;font-weight:700;margin-top:1px;letter-spacing:.04em}
        .mini-stat.ok .v{color:#50715e}
        .mini-stat.fail .v{color:#a64d55}
        .mini-stat.total .v{color:#526b82}

        .col-acciones{display:flex;gap:5px;justify-content:flex-end}
        .btn-action{width:28px;height:28px;border-radius:6px;border:1px solid #dfe5ea;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:11px;transition:all .12s;text-decoration:none;background:#f4f7f9;color:#465d73}
        .btn-view:hover{background:#eaf3fb;color:#0f6cbd;border-color:#0f6cbd}
        .btn-csv{background:#e6f4ec;color:#50715e;border-color:#c8e0d2}
        .btn-csv:hover{background:#50715e;color:#fff;border-color:#50715e}

        /* Empty */
        .empty{text-align:center;padding:40px 20px}
        .empty-icon{width:50px;height:50px;margin:0 auto 11px;border-radius:10px;background:#f6f8fa;display:flex;align-items:center;justify-content:center;color:#526b82;font-size:20px}
        .empty h3{font-size:12.5px;color:#465d73;margin-bottom:5px;font-weight:700}
        .empty p{font-size:10.5px;color:#7b8895}

        /* Paginación */
        .pagination{display:flex;align-items:center;justify-content:center;gap:4px;padding:11px;border-top:1px solid #dfe5ea;flex-wrap:wrap}
        .page-btn{min-width:30px;height:30px;border-radius:6px;border:1px solid #d7dfe6;background:#fff;color:#465d73;font-family:'Consolas',monospace;font-weight:700;font-size:11px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:all .12s;padding:0 8px}
        .page-btn:hover:not(.disabled):not(.active){background:#f4f7f9;color:#526b82;border-color:#526b82}
        .page-btn.active{background:#526b82;color:#fff;border-color:#526b82}
        .page-btn.disabled{opacity:.4;cursor:not-allowed;pointer-events:none}

        /* Modal */
        .modal-overlay{position:fixed;inset:0;background:rgba(31,48,64,.65);backdrop-filter:blur(4px);display:none;align-items:center;justify-content:center;z-index:9999;padding:16px}
        .modal-overlay.active{display:flex}
        .modal{background:#fff;border-radius:10px;width:100%;max-width:1100px;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;box-shadow:0 18px 50px rgba(31,48,64,.25);border:1px solid #dfe5ea}
        .modal-header{padding:14px 20px;border-bottom:1px solid #dfe5ea;background:#fafbfc;display:flex;justify-content:space-between;align-items:flex-start;gap:12px}
        .modal-icon{width:38px;height:38px;border-radius:9px;background:#eaf3fb;color:#0f6cbd;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
        .modal-title{font-size:13px;font-weight:700;margin-top:1px;color:#465d73}
        .modal-subtitle{font-size:10.5px;color:#7b8895;margin-top:3px;font-family:'Consolas',monospace}
        .modal-close{width:30px;height:30px;border-radius:6px;background:#fff;border:1px solid #dfe5ea;color:#7b8895;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:11px;transition:all .12s}
        .modal-close:hover{background:#fcf3f4;color:#a64d55;border-color:#a64d55}
        .modal-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:#dfe5ea;border-bottom:1px solid #dfe5ea}
        .mstat{background:#fff;padding:11px 14px}
        .mstat .v{font-size:15px;font-weight:700;font-family:'Consolas',monospace;color:#173a5e}
        .mstat .l{font-size:9px;color:#7b8895;text-transform:uppercase;font-weight:700;margin-top:2px;letter-spacing:.04em}
        .modal-body{flex:1;overflow-y:auto}
        .detalle-table{width:100%;border-collapse:collapse;font-size:10.5px}
        .detalle-table thead{position:sticky;top:0;background:#f6f8fa}
        .detalle-table th{padding:9px 12px;text-align:left;font-size:9px;text-transform:uppercase;letter-spacing:.04em;color:#66778b;font-weight:700;border-bottom:1px solid #dfe5ea}
        .detalle-table td{padding:9px 12px;border-bottom:1px solid #e8edf2}
        .detalle-table .tel{font-family:'Consolas',monospace;font-weight:700;color:#465d73}
        .detalle-table .msg{max-width:320px;color:#405469;font-size:10.5px}
        .estado-pill{display:inline-flex;align-items:center;gap:3px;padding:2px 7px;border-radius:4px;font-size:9px;font-weight:700;font-family:'Consolas',monospace;text-transform:uppercase}
        .estado-pill.enviado{background:#e6f4ec;color:#50715e}
        .estado-pill.fallido{background:#fcf3f4;color:#a64d55}
        .estado-pill.pendiente{background:#fdf3e3;color:#c58b1a}
        .modal-footer{padding:11px 20px;border-top:1px solid #dfe5ea;background:#fafbfc;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
        .modal-footer .info{font-size:10.5px;color:#7b8895;font-family:'Consolas',monospace}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;max-width:1600px">

        <!-- PAGE TITLE -->
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-chart-pie"></i></div>
            <div>
                <h1>Reportes y Estadísticas</h1>
                <p>Análisis visual de todas las campañas</p>
            </div>
        </div>

        <!-- FILTROS -->
        <div class="filters-card">
            <form method="GET">
                <div class="filters-row">
                    <div class="filter-group">
                        <label class="filter-label">Desde (opcional)</label>
                        <input type="date" name="desde" class="filter-input" value="<?= htmlspecialchars($fecha_desde ?? '') ?>">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Hasta</label>
                        <input type="date" name="hasta" class="filter-input" value="<?= htmlspecialchars($fecha_hasta) ?>">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Estado</label>
                        <select name="estado" class="filter-select">
                            <option value="todas" <?= $filtro_estado === 'todas' ? 'selected' : '' ?>>Todas</option>
                            <option value="completada" <?= $filtro_estado === 'completada' ? 'selected' : '' ?>>Completadas</option>
                            <option value="ejecutando" <?= $filtro_estado === 'ejecutando' ? 'selected' : '' ?>>Ejecutando</option>
                            <option value="en_cola" <?= $filtro_estado === 'en_cola' ? 'selected' : '' ?>>En cola</option>
                            <option value="pausada" <?= $filtro_estado === 'pausada' ? 'selected' : '' ?>>Pausadas</option>
                        </select>
                    </div>
                    <div class="filter-actions">
                        <button type="submit" class="ui-btn primary"><i class="fas fa-filter"></i> Aplicar</button>
                        <a href="reportes.php" class="ui-btn"><i class="fas fa-redo"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <!-- STATS GLOBALES -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon blue"><i class="fas fa-bullhorn"></i></div>
                <div class="stat-info"><div class="v"><?= number_format($stats_general['total_campanas']) ?></div><div class="l">Campañas</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon gold"><i class="fas fa-paper-plane"></i></div>
                <div class="stat-info"><div class="v"><?= number_format($stats_general['total_envios']) ?></div><div class="l">SMS enviados</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info"><div class="v"><?= number_format($stats_general['total_exitosos']) ?></div><div class="l">Exitosos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon red"><i class="fas fa-times"></i></div>
                <div class="stat-info"><div class="v"><?= number_format($stats_general['total_fallidos']) ?></div><div class="l">Fallidos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-percentage"></i></div>
                <div class="stat-info"><div class="v"><?= $tasa_exito ?>%</div><div class="l">Tasa éxito</div></div>
            </div>
        </div>

        <!-- GRÁFICOS CIRCULARES -->
        <div class="charts-grid">

            <!-- GRÁFICO 1 -->
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-chart-pie"></i> Distribución de SMS</h3>
                </div>
                <div class="chart-circle-wrap">
                    <canvas id="chartSMS"></canvas>
                </div>
                <div class="chart-info">
                    <div class="chart-info-item">
                        <div class="chart-info-dot" style="background:#50715e"></div>
                        <span class="chart-info-label">Exitosos:</span>
                        <span class="chart-info-value"><?= number_format($sms_exitosos) ?></span>
                    </div>
                    <div class="chart-info-item">
                        <div class="chart-info-dot" style="background:#a64d55"></div>
                        <span class="chart-info-label">Fallidos:</span>
                        <span class="chart-info-value"><?= number_format($sms_fallidos) ?></span>
                    </div>
                </div>
            </div>

            <!-- GRÁFICO 2 -->
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-chart-doughnut"></i> Estado de Campañas</h3>
                </div>
                <div class="chart-circle-wrap">
                    <canvas id="chartEstados"></canvas>
                </div>
                <div class="chart-info" id="estados-info"></div>
            </div>

            <!-- GRÁFICO 3 -->
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-gauge-high"></i> Tasa de Éxito Global</h3>
                </div>
                <div class="chart-circle-wrap">
                    <canvas id="chartTasa"></canvas>
                </div>
                <div class="chart-info">
                    <div class="chart-info-item" style="width:100%;justify-content:center">
                        <span class="chart-info-label">Objetivo: 90%</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOP 5 + LEYENDA -->
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:11px;margin-bottom:11px">
            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-trophy"></i> Top 5 campañas</h3>
                </div>
                <?php if (empty($top_campanas)): ?>
                    <p style="text-align:center;color:#94a0af;font-size:11px;padding:16px">Sin datos</p>
                <?php else: ?>
                    <?php foreach ($top_campanas as $i => $t): 
                        $rank_class = $i === 0 ? 'gold' : ($i === 1 ? 'silver' : ($i === 2 ? 'bronze' : ''));
                    ?>
                        <div class="top-item">
                            <div class="top-rank <?= $rank_class ?>"><?= $i + 1 ?></div>
                            <div class="top-info">
                                <div class="top-nombre"><?= htmlspecialchars($t['nombre']) ?></div>
                                <div class="top-meta">#<?= $t['id'] ?> · <?= date('d/m/Y', strtotime($t['fecha_creacion'])) ?></div>
                            </div>
                            <div class="top-count"><?= number_format($t['total_envios']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="ui-card">
                <div class="card-head">
                    <h3><i class="fas fa-circle-info"></i> Interpretación de gráficos</h3>
                </div>
                <div class="interp-item">
                    <div class="interp-icon blue"><i class="fas fa-chart-pie"></i></div>
                    <div>
                        <div class="interp-title">Distribución de SMS</div>
                        <div class="interp-desc">Porcentaje de SMS exitosos vs fallidos en el rango seleccionado.</div>
                    </div>
                </div>
                <div class="interp-item">
                    <div class="interp-icon gold"><i class="fas fa-chart-doughnut"></i></div>
                    <div>
                        <div class="interp-title">Estado de Campañas</div>
                        <div class="interp-desc">Cantidad de campañas según su estado: completadas, ejecutando, en cola o pausadas.</div>
                    </div>
                </div>
                <div class="interp-item" style="margin-bottom:0">
                    <div class="interp-icon amber"><i class="fas fa-gauge-high"></i></div>
                    <div>
                        <div class="interp-title">Tasa de Éxito</div>
                        <div class="interp-desc">Porcentaje global de SMS entregados correctamente. Objetivo: 90% o superior.</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- LISTA DE CAMPAÑAS -->
        <div class="campanas-list">
            <div class="campanas-list-header">
                <div class="campanas-list-title">
                    <i class="fas fa-list"></i> Todas las campañas
                    <span class="badge-count"><?= number_format($total_campanas) ?></span>
                </div>
                <a href="exportar_general.php?desde=<?= urlencode($fecha_desde ?? '') ?>&hasta=<?= urlencode($fecha_hasta) ?>&estado=<?= urlencode($filtro_estado) ?>" class="ui-btn primary">
                    <i class="fas fa-file-csv"></i> Exportar CSV
                </a>
            </div>

            <?php if (empty($campanas)): ?>
                <div class="empty">
                    <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                    <h3>Sin campañas</h3>
                    <p>No hay campañas en el rango seleccionado</p>
                </div>
            <?php else: ?>
                <?php foreach ($campanas as $c): 
                    $total = (int)$c['total_envios'];
                    $exitosos = (int)$c['exitosos'];
                    $fallidos = (int)$c['fallidos'];
                    $estado_icon = [
                        'en_cola' => 'clock', 'ejecutando' => 'spinner fa-spin',
                        'pausada' => 'pause', 'completada' => 'check-circle'
                    ][$c['estado']] ?? 'circle';
                ?>
                <div class="campana-row <?= $c['estado'] ?>" onclick="verDetalle(<?= $c['id'] ?>)">
                    <div class="col-id">#<?= $c['id'] ?></div>
                    <div class="col-info">
                        <div class="nombre"><?= htmlspecialchars($c['nombre']) ?></div>
                        <div class="meta"><?= htmlspecialchars($c['usuario_creacion'] ?? 'sistema') ?></div>
                    </div>
                    <div>
                        <span class="badge-status <?= $c['estado'] ?>">
                            <i class="fas fa-<?= $estado_icon ?>"></i> <?= strtoupper($c['estado']) ?>
                        </span>
                    </div>
                    <div class="col-fecha">
                        <div style="font-size:10px;color:#94a0af;font-family:'Consolas',monospace">
                            <?= date('d/m/Y H:i', strtotime($c['fecha_creacion'])) ?>
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px">
                        <div class="mini-stat total"><div class="v"><?= $total ?></div><div class="l">Total</div></div>
                        <div class="mini-stat ok"><div class="v"><?= $exitosos ?></div><div class="l">OK</div></div>
                        <div class="mini-stat fail"><div class="v"><?= $fallidos ?></div><div class="l">Fail</div></div>
                    </div>
                    <div class="col-acciones" onclick="event.stopPropagation()">
                        <button class="btn-action btn-view" onclick="verDetalle(<?= $c['id'] ?>)" title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </button>
                        <a href="descargar_reporte.php?id=<?= $c['id'] ?>" class="btn-action btn-csv" title="Descargar CSV">
                            <i class="fas fa-download"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- PAGINACIÓN -->
            <?php if ($total_paginas > 1): 
                $qp = $_GET;
            ?>
            <div class="pagination">
                <?php $qp['pagina'] = 1; ?>
                <a href="?<?= http_build_query($qp) ?>" class="page-btn <?= $pagina <= 1 ? 'disabled' : '' ?>"><i class="fas fa-angle-double-left"></i></a>
                <?php $qp['pagina'] = max(1, $pagina - 1); ?>
                <a href="?<?= http_build_query($qp) ?>" class="page-btn <?= $pagina <= 1 ? 'disabled' : '' ?>"><i class="fas fa-angle-left"></i></a>
                
                <?php 
                $inicio = max(1, $pagina - 2);
                $fin = min($total_paginas, $pagina + 2);
                if ($inicio > 1): 
                    $qp['pagina'] = 1;
                ?>
                    <a href="?<?= http_build_query($qp) ?>" class="page-btn">1</a>
                    <?php if ($inicio > 2): ?><span style="color:#7b8895">…</span><?php endif; ?>
                <?php endif; ?>
                <?php for ($i = $inicio; $i <= $fin; $i++): 
                    $qp['pagina'] = $i;
                ?>
                    <a href="?<?= http_build_query($qp) ?>" class="page-btn <?= $i === $pagina ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                <?php if ($fin < $total_paginas): 
                    if ($fin < $total_paginas - 1): ?><span style="color:#7b8895">…</span><?php endif;
                    $qp['pagina'] = $total_paginas;
                ?>
                    <a href="?<?= http_build_query($qp) ?>" class="page-btn"><?= $total_paginas ?></a>
                <?php endif; ?>
                
                <?php $qp['pagina'] = min($total_paginas, $pagina + 1); ?>
                <a href="?<?= http_build_query($qp) ?>" class="page-btn <?= $pagina >= $total_paginas ? 'disabled' : '' ?>"><i class="fas fa-angle-right"></i></a>
                <?php $qp['pagina'] = $total_paginas; ?>
                <a href="?<?= http_build_query($qp) ?>" class="page-btn <?= $pagina >= $total_paginas ? 'disabled' : '' ?>"><i class="fas fa-angle-double-right"></i></a>
                <span style="padding:0 9px;font-size:10.5px;color:#7b8895;font-family:'Consolas',monospace">Página <?= $pagina ?> de <?= $total_paginas ?></span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- MODAL DE DETALLE -->
    <div class="modal-overlay" id="modalOverlay" onclick="if(event.target===this) cerrarModal()">
        <div class="modal">
            <div class="modal-header">
                <div style="display:flex;gap:11px;align-items:flex-start;flex:1;min-width:0">
                    <div class="modal-icon"><i class="fas fa-file-invoice"></i></div>
                    <div style="flex:1;min-width:0">
                        <div style="font-size:9.5px;font-family:'Consolas',monospace;font-weight:700;color:#c58b1a" id="modalId">#—</div>
                        <div class="modal-title" id="modalTitle">Cargando...</div>
                        <div class="modal-subtitle" id="modalSubtitle">—</div>
                    </div>
                </div>
                <button class="modal-close" onclick="cerrarModal()"><i class="fas fa-times"></i></button>
            </div>

            <div class="modal-stats" id="modalStats" style="display:none">
                <div class="mstat"><div class="v" id="mTotal">—</div><div class="l">Total</div></div>
                <div class="mstat"><div class="v" id="mExitosos" style="color:#50715e">—</div><div class="l">Enviados</div></div>
                <div class="mstat"><div class="v" id="mFallidos" style="color:#a64d55">—</div><div class="l">Fallidos</div></div>
                <div class="mstat"><div class="v" id="mTasa" style="color:#c58b1a">—</div><div class="l">Éxito</div></div>
            </div>

            <div class="modal-body" id="modalBody">
                <div style="padding:40px;text-align:center;color:#7b8895;font-size:11px">
                    <i class="fas fa-spinner fa-spin" style="font-size:26px;color:#526b82;margin-bottom:10px;display:block"></i>
                    Cargando detalle...
                </div>
            </div>

            <div class="modal-footer" id="modalFooter" style="display:none">
                <div class="info" id="modalFooterInfo">—</div>
                <div style="display:flex;gap:6px">
                    <button class="ui-btn" onclick="cerrarModal()"><i class="fas fa-times"></i> Cerrar</button>
                    <a href="#" id="btnDescargarModal" class="ui-btn primary"><i class="fas fa-download"></i> Descargar CSV</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ═══════════════════════════════════════════
        // CONFIGURACIÓN GLOBAL CHART.JS
        // ═══════════════════════════════════════════
        Chart.defaults.font.family = "'Segoe UI', Arial, sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = '#7b8895';
        
        const chartColors = {
            blue: '#526b82',
            blueDark: '#465d73',
            gold: '#c58b1a',
            green: '#50715e',
            red: '#a64d55',
            slate: '#7b8895'
        };
        
        const tooltipConfig = {
            backgroundColor: '#2c3e50',
            padding: 11,
            titleFont: { size: 12, family: "'Segoe UI', sans-serif", weight: '600' },
            bodyFont: { size: 11, family: 'Consolas, monospace', weight: '600' },
            cornerRadius: 6,
            displayColors: true,
            boxPadding: 5,
            callbacks: {
                label: function(context) {
                    const label = context.label || '';
                    const value = context.parsed || 0;
                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                    const pct = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                    return ` ${label}: ${value.toLocaleString()} (${pct}%)`;
                }
            }
        };
        
        // GRÁFICO 1: DONA
        const smsExitosos = <?= $sms_exitosos ?>;
        const smsFallidos = <?= $sms_fallidos ?>;
        
        if (smsExitosos + smsFallidos > 0) {
            new Chart(document.getElementById('chartSMS'), {
                type: 'doughnut',
                data: {
                    labels: ['Exitosos', 'Fallidos'],
                    datasets: [{
                        data: [smsExitosos, smsFallidos],
                        backgroundColor: [chartColors.green, chartColors.red],
                        borderColor: '#ffffff', borderWidth: 4, hoverOffset: 12
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, cutout: '68%',
                    plugins: { legend: { display: false }, tooltip: tooltipConfig },
                    animation: { animateRotate: true, animateScale: true, duration: 1200, easing: 'easeOutQuart' }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw: function(chart) {
                        const { width, height, ctx } = chart;
                        ctx.restore();
                        const total = smsExitosos + smsFallidos;
                        const pct = total > 0 ? ((smsExitosos / total) * 100).toFixed(1) : 0;
                        ctx.font = "600 24px 'Segoe UI', sans-serif";
                        ctx.fillStyle = chartColors.blueDark;
                        ctx.textAlign = "center";
                        ctx.textBaseline = "middle";
                        ctx.fillText(pct + '%', width / 2, height / 2 - 5);
                        ctx.font = "600 9px 'Segoe UI', sans-serif";
                        ctx.fillStyle = chartColors.slate;
                        ctx.fillText('TASA ÉXITO', width / 2, height / 2 + 15);
                        ctx.save();
                    }
                }]
            });
        } else {
            document.getElementById('chartSMS').parentNode.innerHTML = 
                '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#7b8895;font-size:11px">Sin datos</div>';
        }
        
        // GRÁFICO 2: PIE
        const distribucionEstados = <?= json_encode($distribucion_estados) ?>;
        
        if (distribucionEstados && distribucionEstados.length > 0) {
            const estadoLabels = {
                'completada': 'Completadas', 'ejecutando': 'Ejecutando',
                'en_cola': 'En Cola', 'pausada': 'Pausadas', 'cancelada': 'Canceladas'
            };
            const estadoColors = {
                'completada': chartColors.green, 'ejecutando': chartColors.gold,
                'en_cola': chartColors.blue, 'pausada': chartColors.slate, 'cancelada': chartColors.red
            };
            
            const labels = distribucionEstados.map(d => estadoLabels[d.estado] || d.estado);
            const data = distribucionEstados.map(d => parseInt(d.total));
            const colors = distribucionEstados.map(d => estadoColors[d.estado] || chartColors.slate);
            
            new Chart(document.getElementById('chartEstados'), {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{ data: data, backgroundColor: colors, borderColor: '#ffffff', borderWidth: 3, hoverOffset: 12 }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 10,
                                font: { size: 10, family: "'Segoe UI', sans-serif", weight: '600' },
                                usePointStyle: true, pointStyle: 'circle',
                                boxWidth: 7, boxHeight: 7, color: chartColors.slate
                            }
                        },
                        tooltip: tooltipConfig
                    },
                    animation: { animateRotate: true, animateScale: true, duration: 1200, easing: 'easeOutQuart' }
                }
            });
            
            let infoHtml = '';
            distribucionEstados.forEach(d => {
                const color = estadoColors[d.estado] || chartColors.slate;
                const label = estadoLabels[d.estado] || d.estado;
                infoHtml += `
                    <div class="chart-info-item">
                        <div class="chart-info-dot" style="background:${color}"></div>
                        <span class="chart-info-value">${d.total}</span>
                        <span class="chart-info-label">${label}</span>
                    </div>
                `;
            });
            document.getElementById('estados-info').innerHTML = infoHtml;
        } else {
            document.getElementById('chartEstados').parentNode.innerHTML = 
                '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#7b8895;font-size:11px">Sin datos</div>';
        }
        
        // GRÁFICO 3: GAUGE
        const tasaExito = <?= $tasa_exito ?>;
        
        new Chart(document.getElementById('chartTasa'), {
            type: 'doughnut',
            data: {
                labels: ['Éxito', 'Restante'],
                datasets: [{
                    data: [tasaExito, Math.max(0, 100 - tasaExito)],
                    backgroundColor: [
                        tasaExito >= 90 ? chartColors.green : (tasaExito >= 70 ? chartColors.gold : chartColors.red),
                        '#e5ecf5'
                    ],
                    borderColor: '#ffffff', borderWidth: 4,
                    circumference: 270, rotation: 225, hoverOffset: 0
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '78%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        ...tooltipConfig,
                        callbacks: {
                            label: function(context) {
                                if (context.dataIndex === 0) return ` Tasa: ${context.parsed.toFixed(1)}%`;
                                return null;
                            }
                        }
                    }
                },
                animation: { animateRotate: true, duration: 1500, easing: 'easeOutQuart' }
            },
            plugins: [{
                id: 'gaugeText',
                beforeDraw: function(chart) {
                    const { width, height, ctx } = chart;
                    ctx.restore();
                    ctx.font = "600 26px 'Segoe UI', sans-serif";
                    ctx.fillStyle = tasaExito >= 90 ? chartColors.green : (tasaExito >= 70 ? chartColors.gold : chartColors.red);
                    ctx.textAlign = "center";
                    ctx.textBaseline = "middle";
                    ctx.fillText(tasaExito + '%', width / 2, height / 2 + 3);
                    ctx.font = "600 9px 'Segoe UI', sans-serif";
                    ctx.fillStyle = chartColors.slate;
                    ctx.fillText('TASA DE ÉXITO', width / 2, height / 2 + 24);
                    ctx.save();
                }
            }]
        });
        
        // ═══════════════════════════════════════════
        // VER DETALLE
        // ═══════════════════════════════════════════
        async function verDetalle(id) {
            const overlay = document.getElementById('modalOverlay');
            overlay.classList.add('active');
            
            document.getElementById('modalId').textContent = '#' + id;
            document.getElementById('modalTitle').textContent = 'Cargando...';
            document.getElementById('modalSubtitle').textContent = '—';
            document.getElementById('modalStats').style.display = 'none';
            document.getElementById('modalFooter').style.display = 'none';
            document.getElementById('modalBody').innerHTML = `
                <div style="padding:40px;text-align:center;color:#7b8895;font-size:11px">
                    <i class="fas fa-spinner fa-spin" style="font-size:26px;color:#526b82;margin-bottom:10px;display:block"></i>
                    Cargando detalle...
                </div>
            `;
            
            try {
                const resp = await fetch(`reportes.php?ajax=detalle&id=${id}`);
                const data = await resp.json();
                
                if (!data.success) {
                    document.getElementById('modalBody').innerHTML = `
                        <div style="padding:40px;text-align:center;color:#a64d55;font-size:11px">
                            <i class="fas fa-exclamation-circle" style="font-size:32px;margin-bottom:10px;display:block"></i>
                            ${escapeHtml(data.error || 'Error')}
                        </div>
                    `;
                    return;
                }
                
                const { campana, detalles, contadores } = data;
                const total = contadores.total;
                const tasa = total > 0 ? ((contadores.enviados / total) * 100).toFixed(1) : 0;
                
                document.getElementById('modalTitle').textContent = campana.nombre;
                document.getElementById('modalSubtitle').textContent = new Date(campana.fecha_creacion).toLocaleString('es-EC');
                document.getElementById('mTotal').textContent = total.toLocaleString();
                document.getElementById('mExitosos').textContent = contadores.enviados.toLocaleString();
                document.getElementById('mFallidos').textContent = contadores.fallidos.toLocaleString();
                document.getElementById('mTasa').textContent = tasa + '%';
                document.getElementById('modalStats').style.display = 'grid';
                
                let html = '';
                if (detalles.length === 0) {
                    html = '<div style="padding:40px;text-align:center;color:#7b8895;font-size:11px">Sin registros</div>';
                } else {
                    html = '<table class="detalle-table"><thead><tr>';
                    html += '<th style="width:40px">#</th>';
                    html += '<th style="width:110px">Teléfono</th>';
                    html += '<th style="width:140px">Nombre</th>';
                    html += '<th>Mensaje</th>';
                    html += '<th style="width:90px">Estado</th>';
                    html += '<th style="width:130px">Fecha</th>';
                    html += '</tr></thead><tbody>';
                    
                    detalles.forEach((d, i) => {
                        const ec = ['enviado','fallido','pendiente'].includes(d.estado) ? d.estado : 'pendiente';
                        const fecha = d.fecha_envio 
                            ? new Date(d.fecha_envio).toLocaleString('es-EC', { day:'2-digit', month:'2-digit', year:'2-digit', hour:'2-digit', minute:'2-digit' })
                            : '—';
                        
                        html += '<tr>';
                        html += `<td style="color:#7b8895;font-family:'Consolas',monospace;font-size:10px">${i+1}</td>`;
                        html += `<td class="tel">${escapeHtml(d.telefono || '—')}</td>`;
                        html += `<td>${escapeHtml(d.nombre || '—')}</td>`;
                        html += `<td class="msg">${escapeHtml(d.mensaje || '')}</td>`;
                        html += `<td><span class="estado-pill ${ec}">${escapeHtml(d.estado || '—')}</span></td>`;
                        html += `<td style="font-family:'Consolas',monospace;font-size:10px;color:#7b8895">${fecha}</td>`;
                        html += '</tr>';
                    });
                    html += '</tbody></table>';
                }
                
                document.getElementById('modalBody').innerHTML = html;
                document.getElementById('modalFooterInfo').textContent = `${detalles.length} registros`;
                document.getElementById('btnDescargarModal').href = `descargar_reporte.php?id=${id}`;
                document.getElementById('modalFooter').style.display = 'flex';
            } catch (e) {
                document.getElementById('modalBody').innerHTML = `
                    <div style="padding:40px;text-align:center;color:#a64d55;font-size:11px">
                        <i class="fas fa-exclamation-circle" style="font-size:32px;margin-bottom:10px;display:block"></i>
                        Error: ${escapeHtml(e.message)}
                    </div>
                `;
            }
        }
        
        function cerrarModal() {
            document.getElementById('modalOverlay').classList.remove('active');
        }
        
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') cerrarModal();
        });
        
        function escapeHtml(t) {
            if (t === null || t === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(t);
            return d.innerHTML;
        }
    </script>
</body>
</html>