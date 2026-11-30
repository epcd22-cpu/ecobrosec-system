<?php
require_once 'config.php';
session_start();

$mensaje = $_SESSION['mensaje'] ?? null;
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? null;
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);

// Acción: encender o apagar túnel
$accion = $_GET['accion'] ?? '';
$resultado = '';

if ($accion === 'encender') {
    // Ejecutar script para encender el túnel
    $output = shell_exec('C:\tunel-sms.bat 2>&1');
    $_SESSION['mensaje'] = '✅ Túnel iniciado correctamente';
    $_SESSION['tipo_mensaje'] = 'success';
    header('Location: configuracion.php');
    exit;
}

if ($accion === 'apagar') {
    // Ejecutar script para apagar el túnel
    $output = shell_exec('C:\tunel-stop.bat 2>&1');
    $_SESSION['mensaje'] = '⏹️ Túnel detenido correctamente';
    $_SESSION['tipo_mensaje'] = 'success';
    header('Location: configuracion.php');
    exit;
}

// Verificar estado del túnel
$estado = 'INACTIVO';
$estado_output = shell_exec('C:\tunel-status.bat 2>&1');
if (trim($estado_output) === 'ACTIVO') {
    $estado = 'ACTIVO';
}

// Verificar conexión al OpenVox
$openvox_ok = false;
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://127.0.0.1:8080');
curl_setopt($ch, CURLOPT_TIMEOUT, 3);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);
curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
$openvox_ok = ($httpCode == 200);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración - Sistema SMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f0f2f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .header { background: white; padding: 25px 30px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .header h1 { font-size: 24px; color: #1a2332; display: flex; align-items: center; gap: 10px; }
        .header p { color: #6b7a8f; margin-top: 4px; }
        
        .card { background: white; padding: 25px 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 20px; }
        .card h2 { font-size: 16px; color: #1a2332; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        
        .status-indicator { display: flex; align-items: center; gap: 12px; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        .status-indicator.activo { background: #e8f5e9; border: 1px solid #a5d6a7; }
        .status-indicator.inactivo { background: #ffebee; border: 1px solid #ef9a9a; }
        .status-indicator .dot { width: 14px; height: 14px; border-radius: 50%; display: inline-block; }
        .status-indicator .dot.activo { background: #4CAF50; animation: pulse 2s infinite; }
        .status-indicator .dot.inactivo { background: #f44336; }
        .status-indicator .label { font-weight: 600; font-size: 16px; }
        .status-indicator .label.activo { color: #2e7d32; }
        .status-indicator .label.inactivo { color: #c62828; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
        
        .btn { padding: 12px 30px; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 8px; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: #4CAF50; color: white; }
        .btn-primary:hover { background: #43a047; box-shadow: 0 4px 12px rgba(76,175,80,0.3); }
        .btn-danger { background: #f44336; color: white; }
        .btn-danger:hover { background: #d32f2f; box-shadow: 0 4px 12px rgba(244,67,54,0.3); }
        .btn-secondary { background: #6b7a8f; color: white; }
        .btn-secondary:hover { background: #5a6a7f; }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
        
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top: 15px; }
        .info-item { background: #f8f9fa; padding: 12px 16px; border-radius: 8px; border: 1px solid #e0e4ea; }
        .info-item .label { font-size: 12px; color: #6b7a8f; font-weight: 600; text-transform: uppercase; }
        .info-item .value { font-size: 14px; color: #1a2332; margin-top: 2px; font-weight: 500; }
        .info-item .value.ok { color: #2e7d32; }
        .info-item .value.error { color: #c62828; }
        
        .alert { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-color: #4CAF50; }
        .alert-error { background: #ffebee; color: #c62828; border-color: #f44336; }
        .alert-info { background: #e3f2fd; color: #0d47a1; border-color: #2196f3; }
        
        .btn-group { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 10px; }
        
        @media (max-width: 600px) {
            .info-grid { grid-template-columns: 1fr; }
            .container { padding: 10px; }
            .header, .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚙️ Configuración del Sistema</h1>
            <p>Control del túnel SSH y estado del gateway</p>
        </div>

        <?php if ($mensaje): ?>
            <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <!-- Estado del Túnel -->
        <div class="card">
            <h2>🔐 Túnel SSH</h2>
            
            <div class="status-indicator <?php echo $estado === 'ACTIVO' ? 'activo' : 'inactivo'; ?>">
                <span class="dot <?php echo $estado === 'ACTIVO' ? 'activo' : 'inactivo'; ?>"></span>
                <span class="label <?php echo $estado === 'ACTIVO' ? 'activo' : 'inactivo'; ?>">
                    <?php echo $estado === 'ACTIVO' ? '🟢 Túnel Activo' : '🔴 Túnel Inactivo'; ?>
                </span>
            </div>

            <div class="btn-group">
                <?php if ($estado === 'ACTIVO'): ?>
                    <a href="configuracion.php?accion=apagar" class="btn btn-danger" onclick="return confirm('¿Estás seguro de detener el túnel?')">
                        ⏹️ Detener Túnel
                    </a>
                <?php else: ?>
                    <a href="configuracion.php?accion=encender" class="btn btn-primary">
                        ▶️ Iniciar Túnel
                    </a>
                <?php endif; ?>
                <a href="configuracion.php" class="btn btn-secondary">
                    🔄 Actualizar Estado
                </a>
            </div>
        </div>

        <!-- Estado del Gateway -->
        <div class="card">
            <h2>📡 Gateway OpenVox</h2>
            
            <div class="status-indicator <?php echo $openvox_ok ? 'activo' : 'inactivo'; ?>">
                <span class="dot <?php echo $openvox_ok ? 'activo' : 'inactivo'; ?>"></span>
                <span class="label <?php echo $openvox_ok ? 'activo' : 'inactivo'; ?>">
                    <?php echo $openvox_ok ? '🟢 Conectado' : '🔴 Desconectado'; ?>
                </span>
            </div>
        </div>

        <!-- Información -->
        <div class="card">
            <h2>📋 Información del Túnel</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="label">Puerto</div>
                    <div class="value">8080</div>
                </div>
                <div class="info-item">
                    <div class="label">Destino</div>
                    <div class="value">192.168.20.202:80</div>
                </div>
                <div class="info-item">
                    <div class="label">Servidor</div>
                    <div class="value">cobrosec@23.111.178.102</div>
                </div>
                <div class="info-item">
                    <div class="label">Estado</div>
                    <div class="value <?php echo $estado === 'ACTIVO' ? 'ok' : 'error'; ?>">
                        <?php echo $estado === 'ACTIVO' ? '✅ Activo' : '❌ Inactivo'; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enlaces -->
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="index.php" class="btn btn-secondary" style="text-decoration: none;">📱 Ir al Panel de Envío</a>
            <a href="test_tunnel.php" class="btn btn-secondary" style="text-decoration: none;">🔍 Probar Conexión</a>
        </div>
    </div>
</body>
</html>