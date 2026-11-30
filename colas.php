<?php
require_once 'config.php';
session_start();

$pdo = getDB();

// ACCIÓN: Cambiar estado de una campaña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $campana_id = intval($_POST['campana_id'] ?? 0);
    
    if ($_POST['accion'] === 'pausar' && $campana_id > 0) {
        $pdo->prepare("UPDATE campanas SET estado = 'pausada' WHERE id = ? AND estado = 'ejecutando'")->execute([$campana_id]);
        $_SESSION['mensaje'] = 'Campaña pausada';
        $_SESSION['tipo_mensaje'] = 'exito';
    } elseif ($_POST['accion'] === 'reanudar' && $campana_id > 0) {
        $pdo->prepare("UPDATE campanas SET estado = 'en_cola' WHERE id = ? AND estado = 'pausada'")->execute([$campana_id]);
        $_SESSION['mensaje'] = 'Campaña reanudada';
        $_SESSION['tipo_mensaje'] = 'exito';
    } elseif ($_POST['accion'] === 'eliminar' && $campana_id > 0) {
        $pdo->prepare("DELETE FROM campana_detalles WHERE campana_id = ?")->execute([$campana_id]);
        $pdo->prepare("DELETE FROM campanas WHERE id = ? AND estado IN ('en_cola', 'pausada', 'completada')")->execute([$campana_id]);
        $_SESSION['mensaje'] = 'Campaña eliminada';
        $_SESSION['tipo_mensaje'] = 'exito';
    }
    
    header('Location: colas.php?' . http_build_query($_GET));
    exit;
}

// AJAX: Obtener detalles de una campaña (para expandir)
if (isset($_GET['ajax']) && $_GET['ajax'] === 'detalles') {
    header('Content-Type: application/json; charset=utf-8');
    
    $campana_id = intval($_GET['campana_id'] ?? 0);
    
    if ($campana_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'ID inválido']);
        exit;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, telefono, nombre, tel_eje, estado, respuesta 
                               FROM campana_detalles 
                               WHERE campana_id = ? 
                               ORDER BY id ASC");
        $stmt->execute([$campana_id]);
        $detalles = $stmt->fetchAll();
        
        foreach ($detalles as &$d) {
            $d['puerto_real'] = '—';
            if ($d['estado'] === 'enviado' && !empty($d['respuesta'])) {
                if (preg_match('/\[P(\d+)\]/', $d['respuesta'], $m)) {
                    $d['puerto_real'] = puertoRealOpenVox($m[1]);
                }
            }
        }
        
        $stmt = $pdo->prepare("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as exitosos,
            SUM(CASE WHEN estado = 'fallido' THEN 1 ELSE 0 END) as fallidos,
            SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes
            FROM campana_detalles WHERE campana_id = ?");
        $stmt->execute([$campana_id]);
        $stats = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'detalles' => $detalles,
            'stats' => [
                'total' => (int)$stats['total'],
                'exitosos' => (int)$stats['exitosos'],
                'fallidos' => (int)$stats['fallidos'],
                'pendientes' => (int)$stats['pendientes']
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// PAGINACIÓN
$pagina = max(1, intval($_GET['pagina'] ?? 1));
$por_pagina = 10;
$offset = ($pagina - 1) * $por_pagina;

$filtro = $_GET['filtro'] ?? 'todas';
$where_estado = '';

if ($filtro === 'en_cola') $where_estado = "AND estado = 'en_cola'";
elseif ($filtro === 'ejecutando') $where_estado = "AND estado = 'ejecutando'";
elseif ($filtro === 'pausadas') $where_estado = "AND estado = 'pausada'";
elseif ($filtro === 'completadas') $where_estado = "AND estado = 'completada'";

$stmt = $pdo->query("SELECT COUNT(*) FROM campanas WHERE estado IN ('en_cola', 'ejecutando', 'pausada', 'completada') $where_estado");
$total_campanas = (int)$stmt->fetchColumn();
$total_paginas = max(1, ceil($total_campanas / $por_pagina));

if ($pagina > $total_paginas) {
    $pagina = $total_paginas;
    $offset = ($pagina - 1) * $por_pagina;
}

$sql = "SELECT c.*, 
    (SELECT COUNT(*) FROM campana_detalles cd WHERE cd.campana_id = c.id AND cd.estado = 'pendiente') as pendientes,
    (SELECT COUNT(*) FROM campana_detalles cd WHERE cd.campana_id = c.id AND cd.estado = 'enviado') as enviados,
    (SELECT COUNT(*) FROM campana_detalles cd WHERE cd.campana_id = c.id AND cd.estado = 'fallido') as fallidos
    FROM campanas c 
    WHERE c.estado IN ('en_cola', 'ejecutando', 'pausada', 'completada') $where_estado
    ORDER BY FIELD(c.estado, 'ejecutando', 'en_cola', 'pausada', 'completada'), c.id DESC 
    LIMIT $por_pagina OFFSET $offset";
$stmt = $pdo->query($sql);
$campanas = $stmt->fetchAll();

$stmt = $pdo->query("SELECT 
    SUM(CASE WHEN estado = 'en_cola' THEN 1 ELSE 0 END) as en_cola,
    SUM(CASE WHEN estado = 'ejecutando' THEN 1 ELSE 0 END) as ejecutando,
    SUM(CASE WHEN estado = 'pausada' THEN 1 ELSE 0 END) as pausadas,
    SUM(CASE WHEN estado = 'completada' THEN 1 ELSE 0 END) as completadas
    FROM campanas");
$stats = $stmt->fetch();

$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? 'info';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colas de Envio - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        /* ====== Ajustes específicos de la pantalla ====== */
        .alert{display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;font-size:11.5px;font-weight:600;border-left:3px solid;margin-bottom:11px}
        .alert-exito{background:#f2f9f4;color:#50715e;border-left-color:#50715e}
        .alert-error{background:#fcf3f4;color:#a64d55;border-left-color:#a64d55}
        .alert-info{background:#eaf3fb;color:#1d5079;border-left-color:#0f6cbd}
        .alert i{font-size:13px}

        /* Stats bar */
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        @media (max-width:700px){.stats-bar{grid-template-columns:repeat(2,1fr)}}
        .stat-item{background:#fff;padding:11px 14px;display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;cursor:pointer;transition:all .12s;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-item:hover{background:#f9fafb}
        .stat-item.active{background:#f6f8fa;border-color:#526b82}
        .stat-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
        .stat-icon.indigo{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-icon.red{background:#fcf3f4;color:#a64d55}
        .stat-info .v{font-size:17px;font-weight:700;font-family:'Consolas',monospace;line-height:1;color:#173a5e}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;letter-spacing:.05em;font-weight:700;margin-top:3px}

        /* Toolbar */
        .toolbar{background:#fff;border-radius:8px;padding:9px 11px;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:11px;border:1px solid #e0e5e9}
        .filtros{display:flex;gap:4px;flex-wrap:wrap}
        .filtro-btn{padding:5px 11px;border-radius:6px;border:1px solid #d7dfe6;background:#fff;color:#465d73;font:600 10.5px "Segoe UI",Arial,sans-serif;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:all .12s}
        .filtro-btn:hover{background:#f4f7f9}
        .filtro-btn.active{background:#526b82;color:#fff;border-color:#526b82}
        .filtro-btn.active i{color:#f0b859}
        .resultado-info{font-size:10.5px;color:#7b8895;font-weight:600}
        .resultado-info strong{color:#173a5e;font-weight:700}

        /* Lista de campañas */
        .campanas-list{background:#fff;border-radius:8px;overflow:hidden;border:1px solid #dfe5ea;margin-bottom:11px}
        .campana-wrap{border-bottom:1px solid #e8edf2}
        .campana-wrap:last-child{border-bottom:none}
        .campana-row{display:grid;grid-template-columns:60px 1fr 130px 180px 140px 160px;gap:12px;padding:11px 14px;align-items:center;transition:background .12s;position:relative;cursor:pointer}
        @media (max-width:1200px){.campana-row{grid-template-columns:60px 1fr 130px 180px 160px}.campana-row .col-fecha{display:none}}
        @media (max-width:900px){.campana-row{grid-template-columns:1fr;gap:8px;padding:11px}}
        .campana-row:hover{background:#f9fafb}
        .campana-row::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;background:#dfe5ea}
        .campana-wrap.en_cola .campana-row::before{background:#526b82}
        .campana-wrap.ejecutando .campana-row::before{background:#c58b1a;animation:pulseBar 1.5s infinite}
        .campana-wrap.pausada .campana-row::before{background:#7b8895}
        .campana-wrap.completada .campana-row::before{background:#50715e}
        @keyframes pulseBar{0%,100%{opacity:1}50%{opacity:.5}}

        .col-id{font-family:'Consolas',monospace;font-weight:700;font-size:11.5px;color:#465d73;display:flex;align-items:center;gap:5px}
        .expand-icon{font-size:9px;color:#7b8895;transition:transform .2s}
        .campana-wrap.expanded .expand-icon{transform:rotate(90deg);color:#0f6cbd}

        .col-info .nombre{font-size:11.5px;font-weight:700;color:#465d73;line-height:1.3;margin-bottom:2px}
        .col-info .meta{font-size:10px;color:#94a0af;font-family:'Consolas',monospace}

        .campana-status{font-size:9px;font-weight:700;padding:3px 9px;border-radius:5px;text-transform:uppercase;letter-spacing:.04em;font-family:'Consolas',monospace;display:inline-flex;align-items:center;gap:3px;white-space:nowrap}
        .campana-status.en_cola{background:#eaf3fb;color:#0f6cbd}
        .campana-status.ejecutando{background:#fdf3e3;color:#c58b1a}
        .campana-status.pausada{background:#eff1f4;color:#7b8895}
        .campana-status.completada{background:#e6f4ec;color:#50715e}

        .col-progreso{display:flex;flex-direction:column;gap:4px}
        .progress-bar{height:5px;background:#eff1f4;border-radius:10px;overflow:hidden}
        .progress-fill{height:100%;background:linear-gradient(90deg,#526b82,#c58b1a);border-radius:10px;transition:width .3s}
        .progress-text{font-size:9.5px;color:#7b8895;font-family:'Consolas',monospace;font-weight:600;display:flex;justify-content:space-between}

        .col-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:5px}
        .mini-stat{text-align:center;padding:3px 5px;background:#f8f9fa;border-radius:5px}
        .mini-stat .v{font-size:11.5px;font-weight:700;font-family:'Consolas',monospace;line-height:1}
        .mini-stat.ok .v{color:#50715e}
        .mini-stat.fail .v{color:#a64d55}
        .mini-stat.pend .v{color:#c58b1a}
        .mini-stat .l{font-size:7.5px;color:#7b8895;text-transform:uppercase;font-weight:700;margin-top:2px;letter-spacing:.03em}

        .col-acciones{display:flex;gap:5px;justify-content:flex-end}
        .btn-action{width:28px;height:28px;border-radius:6px;border:1px solid #dfe5ea;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:11px;transition:all .12s;text-decoration:none;background:#f4f7f9;color:#465d73}
        .btn-action:hover{background:#eaf3fb;color:#0f6cbd;border-color:#0f6cbd}
        .btn-play{background:#526b82;color:#fff;border-color:#526b82}
        .btn-play:hover{background:#435a70;color:#fff;border-color:#435a70}
        .btn-play:disabled{opacity:.5;cursor:not-allowed}
        .btn-view{background:#eaf3fb;color:#0f6cbd;border-color:#c8dcef}
        .btn-view:hover{background:#d6e8f7}
        .btn-delete{background:#fcf3f4;color:#a64d55;border-color:#f3d3d6}
        .btn-delete:hover{background:#f9e6e8}

        /* Panel expandible */
        .expand-panel{max-height:0;overflow:hidden;transition:max-height .4s ease;background:#f9fafb;border-top:1px solid #dfe5ea}
        .campana-wrap.expanded .expand-panel{max-height:700px}
        .expand-content{padding:14px}
        .expand-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:11px;gap:10px;flex-wrap:wrap}
        .expand-title{font-size:10.5px;font-weight:700;color:#465d73;display:flex;align-items:center;gap:6px;text-transform:uppercase;letter-spacing:.04em}
        .expand-title i{color:#526b82}
        .expand-title .badge{margin-left:3px;background:#526b82;color:#fff;padding:1px 7px;border-radius:4px;font-size:9px;font-family:'Consolas',monospace;font-weight:700}
        .expand-progress{display:flex;align-items:center;gap:10px;margin-bottom:11px;padding:9px 12px;background:#fff;border-radius:6px;border:1px solid #dfe5ea}
        .expand-progress .progress-bar{flex:1;height:6px}
        .expand-progress .progress-text{min-width:100px}

        /* Lista de SMS */
        .sms-list{max-height:400px;overflow-y:auto;border:1px solid #dfe5ea;border-radius:6px;background:#fff}
        .sms-list::-webkit-scrollbar{width:6px}
        .sms-list::-webkit-scrollbar-track{background:#f8f9fa}
        .sms-list::-webkit-scrollbar-thumb{background:#d1d5db;border-radius:10px}

        .sms-item{display:grid;grid-template-columns:36px 110px 1fr 70px 90px;gap:10px;padding:7px 11px;align-items:center;border-bottom:1px solid #e8edf2;transition:all .3s;font-size:10.5px}
        .sms-item:last-child{border-bottom:none}
        .sms-item.pendiente{background:#fff}
        .sms-item.enviando{background:#f6f8fa;border-left:3px solid #526b82;animation:pulseRow 1.2s ease-in-out infinite}
        @keyframes pulseRow{0%,100%{background:#f6f8fa}50%{background:#eaf3fb}}
        .sms-item.enviado{background:#f2f9f4;border-left:3px solid #50715e}
        .sms-item.fallido{background:#fcf3f4;border-left:3px solid #a64d55}

        .sms-check{width:20px;height:20px;border-radius:5px;border:1.5px solid #dfe5ea;background:#fff;display:flex;align-items:center;justify-content:center;font-size:9px;transition:all .3s;margin:0 auto}
        .sms-item.pendiente .sms-check{border-color:#dfe5ea;color:transparent}
        .sms-item.enviando .sms-check{border-color:#526b82;background:#eaf3fb;color:#526b82}
        .sms-item.enviando .sms-check i{animation:rotateIcon 1s linear infinite}
        @keyframes rotateIcon{from{transform:rotate(0)}to{transform:rotate(360deg)}}
        .sms-item.enviado .sms-check{border-color:#50715e;background:#50715e;color:#fff}
        .sms-item.fallido .sms-check{border-color:#a64d55;background:#a64d55;color:#fff}

        .sms-tel{font-family:'Consolas',monospace;font-weight:700;font-size:10.5px;color:#465d73}
        .sms-nombre{font-size:10.5px;color:#405469;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .sms-puerto{font-family:'Consolas',monospace;font-size:10px;font-weight:700;color:#526b82;text-align:center}
        .sms-item.enviado .sms-puerto{color:#50715e}
        .sms-item.fallido .sms-puerto{color:#a64d55}

        .sms-estado{font-size:8.5px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;font-family:'Consolas',monospace;padding:2px 7px;border-radius:4px;text-align:center;white-space:nowrap}
        .sms-item.pendiente .sms-estado{background:#eff1f4;color:#94a0af}
        .sms-item.enviando .sms-estado{background:#eaf3fb;color:#0f6cbd}
        .sms-item.enviado .sms-estado{background:#e6f4ec;color:#50715e}
        .sms-item.fallido .sms-estado{background:#fcf3f4;color:#a64d55}

        @media (max-width:700px){
            .sms-item{grid-template-columns:36px 1fr 80px;gap:8px}
            .sms-item .sms-nombre{display:none}
        }

        /* Empty */
        .empty{text-align:center;padding:40px 20px;background:#fff;border-radius:8px;border:1.5px dashed #dfe5ea}
        .empty-icon{width:52px;height:52px;margin:0 auto 12px;border-radius:12px;background:#f6f8fa;display:flex;align-items:center;justify-content:center;color:#526b82;font-size:22px}
        .empty h3{font-size:13px;color:#465d73;margin-bottom:5px;font-weight:700}
        .empty p{font-size:11px;color:#7b8895;margin-bottom:14px}

        /* Paginación */
        .pagination{display:flex;align-items:center;justify-content:center;gap:4px;padding:11px;background:#fff;border-radius:8px;border:1px solid #dfe5ea;flex-wrap:wrap}
        .page-btn{min-width:32px;height:32px;border-radius:6px;border:1px solid #d7dfe6;background:#fff;color:#465d73;font-family:'Consolas',monospace;font-weight:700;font-size:11px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;transition:all .12s;padding:0 9px}
        .page-btn:hover:not(.disabled):not(.active){background:#f4f7f9;color:#526b82;border-color:#526b82}
        .page-btn.active{background:#526b82;color:#fff;border-color:#526b82}
        .page-btn.disabled{opacity:.4;cursor:not-allowed;pointer-events:none}
        .page-info-text{padding:0 9px;font-size:10.5px;color:#7b8895;font-family:'Consolas',monospace;font-weight:600}

        /* Botón nueva campaña */
        .btn-new{background:#526b82;color:#fff;padding:0 14px;min-height:34px;height:34px;border-radius:8px;font:600 11px "Segoe UI",Arial,sans-serif;text-decoration:none;display:inline-flex;align-items:center;gap:6px;border:1px solid #526b82;transition:all .12s;white-space:nowrap}
        .btn-new:hover{background:#435a70;border-color:#435a70}
        .btn-new i{font-size:11px}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">

        <!-- PAGE TITLE -->
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-layer-group"></i></div>
            <div>
                <h1>Colas de Envio</h1>
                <p>Click en una campana para ver sus SMS en tiempo real</p>
            </div>
            <a href="index.php" class="btn-new" style="margin-left:auto">
                <i class="fas fa-plus"></i> Nueva Campana
            </a>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?= $tipo_mensaje === 'error' ? 'error' : ($tipo_mensaje === 'exito' ? 'exito' : 'info') ?>">
                <i class="fas fa-info-circle"></i> <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <!-- STATS -->
        <div class="stats-bar">
            <a href="?filtro=todas" class="stat-item <?= $filtro === 'todas' ? 'active' : '' ?>">
                <div class="stat-icon indigo"><i class="fas fa-list"></i></div>
                <div class="stat-info">
                    <div class="v"><?= ($stats['en_cola'] ?? 0) + ($stats['ejecutando'] ?? 0) + ($stats['pausadas'] ?? 0) + ($stats['completadas'] ?? 0) ?></div>
                    <div class="l">Todas</div>
                </div>
            </a>
            <a href="?filtro=en_cola" class="stat-item <?= $filtro === 'en_cola' ? 'active' : '' ?>">
                <div class="stat-icon indigo"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><div class="v"><?= (int)($stats['en_cola'] ?? 0) ?></div><div class="l">En cola</div></div>
            </a>
            <a href="?filtro=ejecutando" class="stat-item <?= $filtro === 'ejecutando' ? 'active' : '' ?>">
                <div class="stat-icon amber"><i class="fas fa-spinner"></i></div>
                <div class="stat-info"><div class="v"><?= (int)($stats['ejecutando'] ?? 0) ?></div><div class="l">Ejecutando</div></div>
            </a>
            <a href="?filtro=completadas" class="stat-item <?= $filtro === 'completadas' ? 'active' : '' ?>">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info"><div class="v"><?= (int)($stats['completadas'] ?? 0) ?></div><div class="l">Completadas</div></div>
            </a>
        </div>

        <!-- TOOLBAR -->
        <div class="toolbar">
            <div class="filtros">
                <a href="?filtro=todas" class="filtro-btn <?= $filtro === 'todas' ? 'active' : '' ?>"><i class="fas fa-list"></i> Todas</a>
                <a href="?filtro=en_cola" class="filtro-btn <?= $filtro === 'en_cola' ? 'active' : '' ?>"><i class="fas fa-clock"></i> En cola</a>
                <a href="?filtro=ejecutando" class="filtro-btn <?= $filtro === 'ejecutando' ? 'active' : '' ?>"><i class="fas fa-spinner"></i> Ejecutando</a>
                <a href="?filtro=pausadas" class="filtro-btn <?= $filtro === 'pausadas' ? 'active' : '' ?>"><i class="fas fa-pause"></i> Pausadas</a>
                <a href="?filtro=completadas" class="filtro-btn <?= $filtro === 'completadas' ? 'active' : '' ?>"><i class="fas fa-check"></i> Completadas</a>
            </div>
            <div class="resultado-info">
                Mostrando <strong><?= count($campanas) ?></strong> de <strong><?= $total_campanas ?></strong> campanas
            </div>
        </div>

        <!-- LISTA -->
        <?php if (empty($campanas)): ?>
            <div class="empty">
                <div class="empty-icon"><i class="fas fa-inbox"></i></div>
                <h3>No hay campanas</h3>
                <p>Crea tu primera campana desde el panel principal</p>
                <a href="index.php" class="btn-new" style="display:inline-flex;"><i class="fas fa-plus"></i> Crear campana</a>
            </div>
        <?php else: ?>
            <div class="campanas-list">
                <?php foreach ($campanas as $c): 
                    $total = (int)$c['total_envios'];
                    $enviados = (int)$c['enviados'];
                    $fallidos = (int)$c['fallidos'];
                    $pendientes = (int)$c['pendientes'];
                    $procesados = $enviados + $fallidos;
                    $pct = $total > 0 ? round(($procesados / $total) * 100) : 0;
                    
                    $estado_texto = [
                        'en_cola' => 'EN COLA', 'ejecutando' => 'ENVIANDO',
                        'pausada' => 'PAUSADA', 'completada' => 'COMPLETADA'
                    ][$c['estado']] ?? strtoupper($c['estado']);
                    
                    $estado_icon = [
                        'en_cola' => 'clock', 'ejecutando' => 'spinner fa-spin',
                        'pausada' => 'pause', 'completada' => 'check-circle'
                    ][$c['estado']] ?? 'circle';
                ?>
                <div class="campana-wrap <?= $c['estado'] ?>" 
                     id="wrap-<?= $c['id'] ?>"
                     data-campana-id="<?= $c['id'] ?>">
                    <div class="campana-row" onclick="toggleExpand(<?= $c['id'] ?>)">
                        <div class="col-id">
                            <i class="fas fa-chevron-right expand-icon"></i>
                            #<?= $c['id'] ?>
                        </div>
                        
                        <div class="col-info">
                            <div class="nombre"><?= htmlspecialchars($c['nombre']) ?></div>
                            <div class="meta"><?= date('d/m/Y H:i', strtotime($c['fecha_creacion'])) ?></div>
                        </div>
                        
                        <div>
                            <span class="campana-status <?= $c['estado'] ?>">
                                <i class="fas fa-<?= $estado_icon ?>"></i> <?= $estado_texto ?>
                            </span>
                        </div>
                        
                        <div class="col-progreso">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= $pct ?>%" id="prog-<?= $c['id'] ?>"></div>
                            </div>
                            <div class="progress-text">
                                <span id="prog-text-<?= $c['id'] ?>"><?= $procesados ?> / <?= $total ?></span>
                                <span id="prog-pct-<?= $c['id'] ?>"><?= $pct ?>%</span>
                            </div>
                        </div>
                        
                        <div class="col-stats">
                            <div class="mini-stat ok"><div class="v" id="st-ok-<?= $c['id'] ?>"><?= $enviados ?></div><div class="l">OK</div></div>
                            <div class="mini-stat fail"><div class="v" id="st-fail-<?= $c['id'] ?>"><?= $fallidos ?></div><div class="l">Fail</div></div>
                            <div class="mini-stat pend"><div class="v" id="st-pend-<?= $c['id'] ?>"><?= $pendientes ?></div><div class="l">Pend</div></div>
                        </div>
                        
                        <div class="col-acciones" onclick="event.stopPropagation()">
                            <?php if ($c['estado'] === 'en_cola' || $c['estado'] === 'pausada'): ?>
                                <button class="btn-action btn-play" 
                                        id="btn-play-<?= $c['id'] ?>"
                                        onclick="iniciarCampana(<?= $c['id'] ?>)" 
                                        title="Iniciar envio">
                                    <i class="fas fa-play"></i>
                                </button>
                            <?php elseif ($c['estado'] === 'ejecutando'): ?>
                                <button class="btn-action btn-play" disabled title="Enviando...">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($c['estado'] === 'completada'): ?>
                                <a href="reportes.php?campana_id=<?= $c['id'] ?>" class="btn-action btn-view" title="Ver reporte">
                                    <i class="fas fa-chart-bar"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if (in_array($c['estado'], ['en_cola', 'pausada', 'completada'])): ?>
                                <form method="POST" style="display:contents;">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="campana_id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn-action btn-delete" onclick="return confirm('Eliminar campana #<?= $c['id'] ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- PANEL EXPANDIBLE -->
                    <div class="expand-panel" id="panel-<?= $c['id'] ?>">
                        <div class="expand-content">
                            <div class="expand-header">
                                <div class="expand-title">
                                    <i class="fas fa-list-check"></i> Lista de SMS
                                    <span class="badge" id="badge-<?= $c['id'] ?>"><?= $total ?> SMS</span>
                                </div>
                                <div style="font-size:10px;color:#7b8895;">
                                    <i class="far fa-clock"></i> Actualizacion automatica
                                </div>
                            </div>
                            
                            <div class="expand-progress">
                                <span style="font-size:10px;font-weight:700;color:#7b8895;min-width:80px;">Progreso:</span>
                                <div class="progress-bar" style="flex:1;height:6px;">
                                    <div class="progress-fill" style="width: <?= $pct ?>%" id="prog2-<?= $c['id'] ?>"></div>
                                </div>
                                <span class="progress-text" id="prog2-text-<?= $c['id'] ?>"><?= $procesados ?> / <?= $total ?> (<?= $pct ?>%)</span>
                            </div>
                            
                            <div class="sms-list" id="sms-list-<?= $c['id'] ?>">
                                <div style="padding:16px;text-align:center;color:#7b8895;font-size:11px;">
                                    <i class="fas fa-spinner fa-spin"></i> Cargando lista de SMS...
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- PAGINACIÓN -->
        <?php if ($total_paginas > 1): 
            $query_params = $_GET;
        ?>
        <div class="pagination">
            <?php $query_params['pagina'] = 1; ?>
            <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= $pagina <= 1 ? 'disabled' : '' ?>">
                <i class="fas fa-angle-double-left"></i>
            </a>
            <?php $query_params['pagina'] = max(1, $pagina - 1); ?>
            <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= $pagina <= 1 ? 'disabled' : '' ?>">
                <i class="fas fa-angle-left"></i>
            </a>
            <?php 
            $inicio = max(1, $pagina - 2);
            $fin = min($total_paginas, $pagina + 2);
            if ($inicio > 1): 
                $query_params['pagina'] = 1;
            ?>
                <a href="?<?= http_build_query($query_params) ?>" class="page-btn">1</a>
                <?php if ($inicio > 2): ?><span class="page-info-text">…</span><?php endif; ?>
            <?php endif; ?>
            <?php for ($i = $inicio; $i <= $fin; $i++): 
                $query_params['pagina'] = $i;
            ?>
                <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= $i === $pagina ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($fin < $total_paginas): 
                if ($fin < $total_paginas - 1): ?><span class="page-info-text">…</span><?php endif;
                $query_params['pagina'] = $total_paginas;
            ?>
                <a href="?<?= http_build_query($query_params) ?>" class="page-btn"><?= $total_paginas ?></a>
            <?php endif; ?>
            <?php $query_params['pagina'] = min($total_paginas, $pagina + 1); ?>
            <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= $pagina >= $total_paginas ? 'disabled' : '' ?>">
                <i class="fas fa-angle-right"></i>
            </a>
            <?php $query_params['pagina'] = $total_paginas; ?>
            <a href="?<?= http_build_query($query_params) ?>" class="page-btn <?= $pagina >= $total_paginas ? 'disabled' : '' ?>">
                <i class="fas fa-angle-double-right"></i>
            </a>
            <span class="page-info-text">Pagina <?= $pagina ?> de <?= $total_paginas ?></span>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // ═══════════════════════════════════════════
        // ESTADO GLOBAL
        // ═══════════════════════════════════════════
        const campanasActivas = {};
        const LOTE_SIZE = 5;
        const DELAY_ENTRE_LOTES = 1200;

        // ═══════════════════════════════════════════
        // TOGGLE EXPAND
        // ═══════════════════════════════════════════
        async function toggleExpand(campanaId) {
            const wrap = document.getElementById('wrap-' + campanaId);
            
            if (wrap.classList.contains('expanded')) {
                wrap.classList.remove('expanded');
                return;
            }
            
            wrap.classList.add('expanded');
            
            const smsList = document.getElementById('sms-list-' + campanaId);
            if (smsList.dataset.loaded !== '1') {
                await cargarDetalles(campanaId);
            }
        }

        // ═══════════════════════════════════════════
        // CARGAR DETALLES VÍA AJAX
        // ═══════════════════════════════════════════
        async function cargarDetalles(campanaId) {
            const smsList = document.getElementById('sms-list-' + campanaId);
            
            try {
                const resp = await fetch(`colas.php?ajax=detalles&campana_id=${campanaId}&t=${Date.now()}`);
                const data = await resp.json();
                
                if (!data.success) {
                    smsList.innerHTML = `<div style="padding:16px;text-align:center;color:#a64d55;font-size:11px;">Error: ${data.error}</div>`;
                    return;
                }
                
                renderSMSList(campanaId, data.detalles);
                smsList.dataset.loaded = '1';
                actualizarStats(campanaId, data.stats);
                
            } catch (e) {
                smsList.innerHTML = `<div style="padding:16px;text-align:center;color:#a64d55;font-size:11px;">Error de conexion</div>`;
            }
        }

        // ═══════════════════════════════════════════
        // RENDER LISTA DE SMS
        // ═══════════════════════════════════════════
        function renderSMSList(campanaId, detalles) {
            const container = document.getElementById('sms-list-' + campanaId);
            
            if (!detalles || detalles.length === 0) {
                container.innerHTML = `<div style="padding:16px;text-align:center;color:#7b8895;font-size:11px;">Sin SMS en esta campana</div>`;
                return;
            }
            
            let html = '';
            detalles.forEach(d => {
                const estado = d.estado || 'pendiente';
                const iconMap = { 'enviado': 'check', 'fallido': 'times', 'pendiente': 'circle' };
                const textoMap = { 'enviado': 'Enviado', 'fallido': 'Fallido', 'pendiente': 'Pendiente' };
                const puerto = d.puerto_real || '—';
                
                html += `
                    <div class="sms-item ${estado}" id="sms-${campanaId}-${d.id}" data-sms-id="${d.id}" data-estado="${estado}">
                        <div class="sms-check"><i class="fas fa-${iconMap[estado] || 'circle'}"></i></div>
                        <div class="sms-tel">${escapeHtml(d.telefono)}</div>
                        <div class="sms-nombre">${escapeHtml(d.nombre || '—')}</div>
                        <div class="sms-puerto">${puerto}</div>
                        <div class="sms-estado">${textoMap[estado] || 'Pendiente'}</div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // ═══════════════════════════════════════════
        // INICIAR CAMPAÑA
        // ═══════════════════════════════════════════
        async function iniciarCampana(campanaId) {
            if (campanasActivas[campanaId]?.procesando) return;
            
            campanasActivas[campanaId] = { procesando: false, detenido: false, completado: false };
            
            const wrap = document.getElementById('wrap-' + campanaId);
            if (!wrap.classList.contains('expanded')) {
                wrap.classList.add('expanded');
            }
            
            const smsList = document.getElementById('sms-list-' + campanaId);
            if (smsList.dataset.loaded !== '1') {
                await cargarDetalles(campanaId);
            }
            
            const btn = document.getElementById('btn-play-' + campanaId);
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            }
            
            wrap.classList.remove('en_cola', 'pausada');
            wrap.classList.add('ejecutando');
            
            const statusEl = wrap.querySelector('.campana-status');
            if (statusEl) {
                statusEl.className = 'campana-status ejecutando';
                statusEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ENVIANDO';
            }
            
            procesarSiguiente(campanaId);
        }

        // ═══════════════════════════════════════════
        // PROCESAR SIGUIENTE LOTE
        // ═══════════════════════════════════════════
        async function procesarSiguiente(campanaId) {
            const estado = campanasActivas[campanaId];
            if (!estado || estado.procesando || estado.detenido || estado.completado) return;
            
            estado.procesando = true;
            marcarSiguientesPendientes(campanaId);
            
            try {
                const resp = await fetch(`worker_cola.php?campana_id=${campanaId}&lote=${LOTE_SIZE}&t=${Date.now()}`);
                const data = await resp.json();
                
                if (!data.success) {
                    estado.procesando = false;
                    setTimeout(() => procesarSiguiente(campanaId), 3000);
                    return;
                }
                
                actualizarStats(campanaId, data.stats);
                
                if (data.detalles) {
                    data.detalles.forEach(d => actualizarSMSItem(campanaId, d));
                }
                
                if (data.completado) {
                    estado.completado = true;
                    marcarCompletada(campanaId, data.stats);
                    estado.procesando = false;
                    return;
                }
                
                estado.procesando = false;
                setTimeout(() => procesarSiguiente(campanaId), DELAY_ENTRE_LOTES);
                
            } catch (e) {
                console.error('Error:', e);
                estado.procesando = false;
                setTimeout(() => procesarSiguiente(campanaId), 3000);
            }
        }

        // ═══════════════════════════════════════════
        // MARCAR SIGUIENTES COMO "ENVIANDO"
        // ═══════════════════════════════════════════
        function marcarSiguientesPendientes(campanaId) {
            const container = document.getElementById('sms-list-' + campanaId);
            if (!container) return;
            
            const items = container.querySelectorAll('.sms-item.pendiente');
            let count = 0;
            
            for (let i = 0; i < items.length && count < LOTE_SIZE; i++) {
                const item = items[i];
                item.classList.remove('pendiente');
                item.classList.add('enviando');
                item.dataset.estado = 'enviando';
                item.querySelector('.sms-check').innerHTML = '<i class="fas fa-spinner"></i>';
                item.querySelector('.sms-estado').textContent = 'Enviando';
                count++;
            }
        }

        // ═══════════════════════════════════════════
        // ACTUALIZAR UN SMS
        // ═══════════════════════════════════════════
        function actualizarSMSItem(campanaId, d) {
            const item = document.getElementById(`sms-${campanaId}-${d.id}`);
            if (!item) return;
            
            item.classList.remove('pendiente', 'enviando', 'enviado', 'fallido');
            item.classList.add(d.estado);
            item.dataset.estado = d.estado;
            
            const iconMap = { 'enviado': 'check', 'fallido': 'times', 'pendiente': 'circle' };
            const textoMap = { 'enviado': 'Enviado', 'fallido': 'Fallido', 'pendiente': 'Pendiente' };
            
            item.querySelector('.sms-check').innerHTML = `<i class="fas fa-${iconMap[d.estado] || 'circle'}"></i>`;
            item.querySelector('.sms-puerto').textContent = d.puerto || '—';
            item.querySelector('.sms-estado').textContent = textoMap[d.estado] || 'Pendiente';
            
            if (d.estado === 'fallido' && d.error) {
                item.title = 'Error: ' + d.error;
            }
            
            item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // ═══════════════════════════════════════════
        // ACTUALIZAR STATS DE LA FILA
        // ═══════════════════════════════════════════
        function actualizarStats(campanaId, stats) {
            const procesados = stats.exitosos + stats.fallidos;
            const pct = stats.total > 0 ? Math.round((procesados / stats.total) * 100) : 0;
            
            const prog = document.getElementById('prog-' + campanaId);
            if (prog) prog.style.width = pct + '%';
            
            const progText = document.getElementById('prog-text-' + campanaId);
            if (progText) progText.textContent = procesados + ' / ' + stats.total;
            
            const progPct = document.getElementById('prog-pct-' + campanaId);
            if (progPct) progPct.textContent = pct + '%';
            
            const stOk = document.getElementById('st-ok-' + campanaId);
            if (stOk) stOk.textContent = stats.exitosos;
            
            const stFail = document.getElementById('st-fail-' + campanaId);
            if (stFail) stFail.textContent = stats.fallidos;
            
            const stPend = document.getElementById('st-pend-' + campanaId);
            if (stPend) stPend.textContent = stats.pendientes;
            
            const prog2 = document.getElementById('prog2-' + campanaId);
            if (prog2) prog2.style.width = pct + '%';
            
            const prog2Text = document.getElementById('prog2-text-' + campanaId);
            if (prog2Text) prog2Text.textContent = `${procesados} / ${stats.total} (${pct}%)`;
        }

        // ═══════════════════════════════════════════
        // MARCAR COMPLETADA
        // ═══════════════════════════════════════════
        function marcarCompletada(campanaId, stats) {
            const wrap = document.getElementById('wrap-' + campanaId);
            wrap.classList.remove('en_cola', 'ejecutando', 'pausada');
            wrap.classList.add('completada');
            
            const statusEl = wrap.querySelector('.campana-status');
            if (statusEl) {
                statusEl.className = 'campana-status completada';
                statusEl.innerHTML = '<i class="fas fa-check-circle"></i> COMPLETADA';
            }
            
            const btn = document.getElementById('btn-play-' + campanaId);
            if (btn) {
                btn.outerHTML = `<a href="reportes.php?campana_id=${campanaId}" class="btn-action btn-view" title="Ver reporte"><i class="fas fa-chart-bar"></i></a>`;
            }
        }

        // ═══════════════════════════════════════════
        // UTILIDADES
        // ═══════════════════════════════════════════
        function escapeHtml(t) {
            if (t === null || t === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(t);
            return d.innerHTML;
        }
    </script>
</body>
</html>