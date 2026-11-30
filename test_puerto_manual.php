<?php
require_once 'config.php';

// Reset si se pide
if (isset($_GET['reset'])) {
    @unlink(CARPETA_CACHE . 'puertos_estado.json');
    @unlink(CARPETA_CACHE . 'puerto_contador.txt');
    @unlink(__DIR__ . '/debug.log');
    header('Location: test_puerto_manual.php');
    exit;
}

// Rango configurable
$desde = isset($_GET['desde']) ? max(1, intval($_GET['desde'])) : 1;
$hasta = isset($_GET['hasta']) ? min(32, intval($_GET['hasta'])) : 12;
$puertos_prueba = range($desde, $hasta);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test Manual de Puertos - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #eef3fc; padding: 24px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 24px; box-shadow: 0 4px 20px rgba(26,74,138,0.06); }
        h1 { color: #1a2a4a; margin-bottom: 8px; font-size: 22px; }
        .subtitle { color: #5a7a9a; margin-bottom: 20px; font-size: 14px; }
        .resumen { background: #f8fbff; padding: 16px; border-radius: 12px; margin-bottom: 20px; border: 2px solid #dce5f5; }
        .puerto { padding: 12px 16px; margin-bottom: 8px; border-radius: 8px; border-left: 4px solid #ccc; background: #f8fbff; }
        .puerto.listo { border-color: #22c55e; background: #d1fae5; }
        .puerto.muerto { border-color: #ef4444; background: #fef2f2; }
        .puerto .titulo { font-weight: 700; font-size: 14px; color: #1a2a4a; }
        .puerto .detalle { font-size: 12px; color: #5a7a9a; margin-top: 4px; }
        .puerto code { background: rgba(0,0,0,0.06); padding: 2px 6px; border-radius: 4px; font-size: 11px; }
        pre { background: #1a1a2e; color: #e2e8f0; padding: 10px; border-radius: 6px; font-size: 11px; overflow-x: auto; max-height: 200px; margin-top: 8px; }
        details summary { cursor: pointer; font-size: 12px; color: #3b82f6; margin-top: 6px; }
        .btn { display: inline-block; padding: 10px 20px; background: #1a2a4a; color: white; text-decoration: none; border-radius: 20px; margin-top: 12px; margin-right: 8px; font-size: 14px; font-weight: 600; }
        .btn:hover { background: #2a3a5a; }
        .btn-ok { background: #22c55e; }
        .btn-warn { background: #f59e0b; }
        .form-rango { display: flex; gap: 8px; align-items: center; margin-bottom: 20px; flex-wrap: wrap; }
        .form-rango input { padding: 8px 12px; border: 2px solid #dce5f5; border-radius: 20px; width: 80px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-microscope"></i> Test Manual de Puertos</h1>
        <p class="subtitle">Prueba cada puerto con /sendsms para ver qué devuelve exactamente el OpenVox.</p>

        <form class="form-rango" method="GET">
            <label>Desde: <input type="number" name="desde" value="<?= $desde ?>" min="1" max="32"></label>
            <label>Hasta: <input type="number" name="hasta" value="<?= $hasta ?>" min="1" max="32"></label>
            <button type="submit" class="btn" style="margin-top:0;"><i class="fas fa-play"></i> Probar</button>
            <a href="?reset=1" class="btn btn-warn" style="margin-top:0;" onclick="return confirm('¿Reset?')"><i class="fas fa-redo"></i> Reset</a>
        </form>

        <?php
        $listos = 0;
        $muertos = 0;
        $resultados = [];
        
        foreach ($puertos_prueba as $p) {
            $url = "http://" . GATEWAY_IP . ":" . GATEWAY_PUERTO . 
                   "/sendsms?username=" . GATEWAY_USUARIO . 
                   "&password=" . urlencode(GATEWAY_PASSWORD) . 
                   "&phonenumber=0000000000" . 
                   "&message=test" . 
                   "&port=" . $p .
                   "&report=JSON" .
                   "&timeout=1";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 4);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $response = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $clase = 'muerto';
            $estado_texto = '❌ MUERTO';
            $resultado_extraido = 'N/A';
            $id_extraido = 'null';
            
            if ($httpCode == 200 && !empty($response)) {
                $data = json_decode($response, true);
                if (is_array($data) && isset($data['report'])) {
                    foreach ($data['report'] as $pd) {
                        if (!is_array($pd)) continue;
                        foreach ($pd as $items) {
                            if (!is_array($items)) continue;
                            foreach ($items as $item) {
                                if (!is_array($item)) continue;
                                if (isset($item['result'])) $resultado_extraido = $item['result'];
                                if (isset($item['id'])) $id_extraido = $item['id'];
                            }
                        }
                    }
                    
                    if (strtolower($resultado_extraido) === 'not ready') {
                        $clase = 'muerto';
                        $estado_texto = '❌ SIN SIM (not ready)';
                        $muertos++;
                    } else {
                        $clase = 'listo';
                        $estado_texto = '✅ LISTO (' . $resultado_extraido . ')';
                        $listos++;
                    }
                }
            } else {
                $resultado_extraido = $error ?: "HTTP $httpCode";
                $muertos++;
            }
            
            $resultados[] = [
                'puerto' => $p,
                'clase' => $clase,
                'estado' => $estado_texto,
                'resultado' => $resultado_extraido,
                'id' => $id_extraido,
                'httpCode' => $httpCode,
                'response' => $response,
                'error' => $error
            ];
        }
        
        // Guardar los puertos LISTOS en el estado
        $estado = getEstadoPuertos();
        foreach ($resultados as $r) {
            $estado[$r['puerto']] = [
                'estado' => $r['clase'] === 'listo' ? 'listo' : 'sin_sim',
                'exitos' => 0,
                'fallos' => 0,
                'ultimo_uso' => date('Y-m-d H:i:s'),
                'razon' => $r['resultado']
            ];
        }
        guardarEstadoPuertos($estado);
        ?>
        
        <div class="resumen">
            <strong>Resumen del escaneo (<?= $desde ?>-<?= $hasta ?>):</strong>
            <span style="color:#22c55e; margin-left:12px;"><i class="fas fa-check-circle"></i> <?= $listos ?> listos</span>
            <span style="color:#ef4444; margin-left:12px;"><i class="fas fa-times-circle"></i> <?= $muertos ?> sin SIM</span>
        </div>

        <?php foreach ($resultados as $r): ?>
            <div class="puerto <?= $r['clase'] ?>">
                <div class="titulo">Puerto <?= $r['puerto'] ?>: <?= $r['estado'] ?></div>
                <div class="detalle">
                    Resultado: <code><?= htmlspecialchars($r['resultado']) ?></code> |
                    ID: <code><?= htmlspecialchars($r['id']) ?></code> |
                    HTTP: <code><?= $r['httpCode'] ?></code>
                </div>
                <details>
                    <summary>Ver respuesta completa</summary>
                    <pre><?= htmlspecialchars(substr($r['response'] ?: $r['error'], 0, 800)) ?></pre>
                </details>
            </div>
        <?php endforeach; ?>
        
        <div style="margin-top: 20px;">
            <a href="test_puerto_manual.php?desde=13&hasta=32" class="btn">Probar puertos 13-32</a>
            <a href="test_auto_deteccion.php" class="btn btn-ok">Ver panel de auto-detección</a>
            <a href="index.php" class="btn">Volver al Panel</a>
        </div>
    </div>
</body>
</html>
