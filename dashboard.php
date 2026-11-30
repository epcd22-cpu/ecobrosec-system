<?php
// public/dashboard.php
// Dashboard del sistema COBROSEC - Correos

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== CONFIGURACIÓN =====
// Solo database.php (mail_config.php NO va aquí y causa duplicación de constantes)
require_once __DIR__ . '/../config/database.php';

// ===== SIDEBAR UNIFICADO (el mismo de empleados.php) =====
$__menu_path = $_SERVER['DOCUMENT_ROOT'] . '/rem_system/sistema-sms/menu.php';
if (file_exists($__menu_path)) {
    require_once $__menu_path;
}

$total_campanas = 0;
$total_plantillas = 0;
$total_enviados = 0;
$total_errores = 0;

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();

    $stmt = $conn->query("SELECT COUNT(*) as total FROM campanas_envio");
    $total_campanas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT COUNT(*) as total FROM plantillas_correo");
    $total_plantillas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    $stmt = $conn->query("SELECT
        SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as enviados,
        SUM(CASE WHEN estado = 'error' THEN 1 ELSE 0 END) as errores
        FROM detalle_campana");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_enviados = $stats['enviados'] ?? 0;
    $total_errores = $stats['errores'] ?? 0;

} catch (Exception $e) {
    // Ignorar errores
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Correos - Dashboard</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            transition: padding-left .25s ease;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 24px;
        }

        .card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 24px 36px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            background: #fafcff;
        }

        .card-header .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .card-header .brand .icon-box {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.3rem;
            box-shadow: 0 6px 18px rgba(14,165,233,0.25);
        }

        .card-header .brand h1 { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        .card-header .brand h1 span { color: #0ea5e9; }
        .card-header .brand small {
            display: block;
            font-size: 0.6rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-body { padding: 36px 36px 40px; }
        .card-body h2 { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 15px; }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card-stats {
            background: #f8fafc;
            padding: 25px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid #eef2f6;
        }

        .card-stats .number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #0f172a;
        }

        .card-stats .label {
            font-size: 0.85rem;
            color: #94a3b8;
            margin-top: 5px;
        }

        .card-stats .icon {
            font-size: 2rem;
            margin-bottom: 10px;
            display: block;
        }

        .card-stats .icon.blue { color: #0ea5e9; }
        .card-stats .icon.green { color: #22c55e; }
        .card-stats .icon.red { color: #ef4444; }
        .card-stats .icon.purple { color: #8b5cf6; }

        .quick-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 40px;
            border: none;
            font-family: 'Inter', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-action:hover { transform: translateY(-2px); }
        .btn-action.primary { background: #0ea5e9; color: white; }
        .btn-action.primary:hover { background: #0284c7; }
        .btn-action.success { background: #22c55e; color: white; }
        .btn-action.success:hover { background: #16a34a; }
        .btn-action.purple { background: #8b5cf6; color: white; }
        .btn-action.purple:hover { background: #7c3aed; }

        .info-list {
            list-style: none;
            padding: 0;
            font-size: 0.9rem;
            color: #475569;
        }
        .info-list li { padding: 5px 0; border-bottom: 1px solid #f1f5f9; }
        .info-list li:last-child { border-bottom: none; }
        .info-list strong { color: #0f172a; }

        @media (max-width: 700px) {
            .card-header { padding: 20px 24px; flex-direction: column; align-items: stretch; }
            .card-body { padding: 24px 20px 28px; }
            .dashboard-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 480px) { .dashboard-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<!-- El sidebar se cargó arriba con require_once -->

<div class="container">
    <div class="card">
        <div class="card-header">
            <div class="brand">
                <div class="icon-box"><i class="fas fa-chart-pie"></i></div>
                <div>
                    <h1><span>Dashboard</span></h1>
                    <small>COBROSEC · Resumen general</small>
                </div>
            </div>
        </div>
        <div class="card-body">
            <p style="color: #94a3b8; margin-bottom: 20px;">
                Resumen general de tu sistema de envíos
            </p>

            <div class="dashboard-grid">
                <div class="card-stats">
                    <span class="icon blue"><i class="fas fa-bullhorn"></i></span>
                    <div class="number"><?= $total_campanas ?></div>
                    <div class="label">Campañas</div>
                </div>

                <div class="card-stats">
                    <span class="icon purple"><i class="fas fa-file-alt"></i></span>
                    <div class="number"><?= $total_plantillas ?></div>
                    <div class="label">Plantillas</div>
                </div>

                <div class="card-stats">
                    <span class="icon green"><i class="fas fa-check-circle"></i></span>
                    <div class="number"><?= number_format($total_enviados) ?></div>
                    <div class="label">Correos Enviados</div>
                </div>

                <div class="card-stats">
                    <span class="icon red"><i class="fas fa-times-circle"></i></span>
                    <div class="number"><?= number_format($total_errores) ?></div>
                    <div class="label">Correos con Error</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2><i class="fas fa-rocket" style="color: #0ea5e9;"></i> Acciones Rápidas</h2>
            <div class="quick-actions">
                <a href="subir_csv.php" class="btn-action success">
                    <i class="fas fa-plus"></i> Nueva Campaña
                </a>
                <a href="reportes.php" class="btn-action primary">
                    <i class="fas fa-chart-bar"></i> Ver Reportes
                </a>
                <a href="gestionar_plantillas.php" class="btn-action purple">
                    <i class="fas fa-file-alt"></i> Gestionar Plantillas
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2><i class="fas fa-info-circle" style="color: #0ea5e9;"></i> Información del Sistema</h2>
            <ul class="info-list">
                <li><strong>📧 Versión:</strong> COBROSEC v1.0</li>
                <li><strong>📅 Último envío:</strong> <?= date('d/m/Y H:i:s') ?></li>
                <li><strong>👤 Usuario:</strong> <?= htmlspecialchars($nombre_gestor ?? 'Usuario') ?></li>
            </ul>
        </div>
    </div>

    <div class="card">
        <div style="padding:18px 36px;text-align:center;font-size:0.7rem;color:#94a3b8;background:#fafcff;">
            <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong>COBROSEC</strong> · Sistema de Campañas
        </div>
    </div>
</div>

</body>
</html>