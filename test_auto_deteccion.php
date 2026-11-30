<?php
require_once 'config.php';

// Si se pide forzar re-escaneo, borrar estado
if (isset($_GET['reset'])) {
    @unlink(CARPETA_CACHE . 'puertos_estado.json');
    @unlink(CARPETA_CACHE . 'puerto_contador.txt');
    @unlink(__DIR__ . '/debug.log');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Auto-Detección de Puertos - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #eef3fc; padding: 24px; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 24px; box-shadow: 0 4px 20px rgba(26,74,138,0.06); }
        h1 { color: #1a2a4a; margin-bottom: 20px; font-size: 22px; }
        .card { background: #f8fbff; padding: 20px; border-radius: 12px; border: 1px solid #dce5f5; margin-bottom: 16px; }
        .card h3 { color: #1a2a4a; margin-bottom: 12px; font-size: 15px; }
        .puerto-badge { display: inline-block; padding: 8px 16px; margin: 4px; border-radius: 20px; background: #22c55e; color: white; font-weight: 600; font-size: 14px; }
        .puerto-badge.dead { background: #ef4444; }
        .puerto-badge.unknown { background: #f59e0b; }
        .btn { display: inline-block; padding: 10px 24px; background: #1a2a4a; color: white; text-decoration: none; border-radius: 40px; font-weight: 600; margin-right: 8px; margin-top: 12px; border: none; cursor: pointer; font-family: 'Inter', sans-serif; font-size: 14px; }
        .btn:hover { background: #2a3a5a; }
        .btn-warn { background: #f59e0b; }
        .btn-ok { background: #22c55e; }
        pre { background: #1a1a2e; color: #e2e8f0; padding: 12px; border-radius: 8px; overflow-x: auto; font-size: 12px; max-height: 300px; overflow-y: auto; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 8px 12px; text-align: left; border-bottom: 1px solid #dce5f5; }
        th { background: #eef3fc; font-weight: 700; color: #1a2a4a; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-brain"></i> Auto-Aprendizaje de Puertos</h1>

        <div class="card">
            <h3>⚙️ Configuración</h3>
            <p><strong>OpenVox:</strong> <?= GATEWAY_IP ?>:<?= GATEWAY_PUERTO ?></p>
            <p><strong>Rango de escaneo:</strong> <?= PUERTOS_MIN ?> - <?= PUERTOS_MAX ?></p>
            <p><strong>Fallos antes de descartar:</strong> <?= MAX_FALLOS_PUERTO ?></p>
            <p><strong>Re-verificar después de:</strong> <?= REVERIFICAR_DESPUES ?>s</p>
        </div>

        <div class="card">
            <h3>🎯 Acciones</h3>
            <a href="test_auto_deteccion.php" class="btn"><i class="fas fa-sync"></i> Recargar</a>
            <a href="?reset=1" class="btn btn-warn" onclick="return confirm('¿Borrar aprendizaje y empezar de cero?')">
                <i class="fas fa-redo"></i> Reset Total
            </a>
        </div>

        <?php
        // Ejecutar escaneo inicial si es necesario
        $inicio = microtime(true);
        escaneoInicialRapido();
        $tiempo = round((microtime(true) - $inicio) * 1000);
        
        $estado = getEstadoPuertos();
        $listos = getPuertosListos();
        ?>

        <div class="grid">
            <div class="card">
                <h3>✅ Puertos LISTOS (<?= count($listos) ?>)</h3>
                <?php if (empty($listos)): ?>
                    <p style="color:#ef4444;"><strong>⚠️ No hay puertos disponibles</strong></p>
                <?php else: ?>
                    <?php foreach ($listos as $p): ?>
                        <span class="puerto-badge"><i class="fas fa-check"></i> Puerto <?= $p ?></span>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>⏱️ Rendimiento</h3>
                <p><strong>Última ejecución:</strong> <?= $tiempo ?> ms</p>
                <p><strong>Total de puertos conocidos:</strong> <?= count($estado) ?></p>
            </div>
        </div>

        <?php if (!empty($estado)): ?>
        <div class="card">
            <h3>📊 Estado Aprendido de cada Puerto</h3>
            <table>
                <thead>
                    <tr>
                        <th>Puerto</th>
                        <th>Estado</th>
                        <th>Éxitos</th>
                        <th>Fallos</th>
                        <th>Último uso</th>
                        <th>Razón</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($estado as $puerto => $info): ?>
                        <tr>
                            <td><strong><?= $puerto ?></strong></td>
                            <td>
                                <?php if ($info['estado'] === 'listo'): ?>
                                    <span style="color:#22c55e; font-weight:600;">✅ LISTO</span>
                                <?php elseif ($info['estado'] === 'sin_sim'): ?>
                                    <span style="color:#ef4444; font-weight:600;">❌ SIN SIM</span>
                                <?php else: ?>
                                    <span style="color:#f59e0b; font-weight:600;">⚠️ <?= htmlspecialchars($info['estado']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><?= $info['exitos'] ?? 0 ?></td>
                            <td><?= $info['fallos'] ?? 0 ?></td>
                            <td><small><?= htmlspecialchars($info['ultimo_uso'] ?? '-') ?></small></td>
                            <td><small><?= htmlspecialchars($info['razon'] ?? '') ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <div class="card">
            <h3>🔮 Próximos 10 envíos usarán:</h3>
            <?php if (empty($listos)): ?>
                <p style="color:#ef4444;">Sin puertos disponibles</p>
            <?php else: ?>
                <?php 
                $usados = [];
                for ($i = 0; $i < 10; $i++) {
                    $p = obtenerPuertoParaEnviar();
                    $usados[] = $p;
                }
                // Resetear contador para no afectar pruebas reales
                file_put_contents(CARPETA_CACHE . 'puerto_contador.txt', 0);
                ?>
                <?php foreach ($usados as $p): ?>
                    <span class="puerto-badge" style="background:#3b82f6;"><?= $p ?></span>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <div class="card">
            <h3>📝 Últimos Logs (30 líneas)</h3>
            <?php
            $log = __DIR__ . '/debug.log';
            if (file_exists($log)) {
                $lineas = array_slice(file($log, FILE_IGNORE_NEW_LINES), -30);
                echo '<pre>' . htmlspecialchars(implode("\n", $lineas)) . '</pre>';
            } else {
                echo '<p>Sin logs aún.</p>';
            }
            ?>
        </div>

        <a href="index.php" class="btn"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
    </div>
</body>
</html>