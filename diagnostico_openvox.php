<?php
require_once 'config.php';

// Activar errores
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==================================================
// FUNCIÓN PARA PROBAR UN ENDPOINT
// ==================================================
function probarEndpoint($url, $metodo = 'GET', $post_data = null) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_HEADER, false);
    
    if ($metodo == 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
    }
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);
    
    return [
        'url' => $url,
        'metodo' => $metodo,
        'httpCode' => $httpCode,
        'response' => $response,
        'error' => $error,
        'contentType' => $contentType,
        'response_length' => strlen($response)
    ];
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico OpenVox - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #eef3fc; padding: 24px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 24px; box-shadow: 0 4px 20px rgba(26,74,138,0.06); }
        h1 { color: #1a2a4a; margin-bottom: 8px; }
        h2 { color: #1a2a4a; margin: 24px 0 12px; font-size: 18px; border-bottom: 2px solid #dce5f5; padding-bottom: 8px; }
        .subtitle { color: #5a7a9a; margin-bottom: 24px; }
        .test-row { display: grid; grid-template-columns: 50px 1fr 80px 100px 100px; gap: 8px; align-items: center; padding: 10px 12px; border-radius: 8px; margin-bottom: 6px; font-size: 13px; }
        .test-row.header { background: #1a2a4a; color: white; font-weight: 600; }
        .test-row.success { background: #d1fae5; border-left: 4px solid #22c55e; }
        .test-row.fail { background: #fef2f2; border-left: 4px solid #ef4444; }
        .test-row.info { background: #f0f9ff; border-left: 4px solid #3b82f6; }
        .test-row code { background: rgba(0,0,0,0.05); padding: 2px 6px; border-radius: 4px; font-size: 11px; word-break: break-all; }
        .badge { padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; display: inline-block; }
        .badge-success { background: #22c55e; color: white; }
        .badge-danger { background: #ef4444; color: white; }
        .badge-warning { background: #f59e0b; color: white; }
        .badge-info { background: #3b82f6; color: white; }
        pre { background: #1a1a2e; color: #e2e8f0; padding: 12px; border-radius: 8px; overflow-x: auto; font-size: 11px; max-height: 150px; overflow-y: auto; margin-top: 8px; }
        .btn { display: inline-block; padding: 10px 24px; background: #1a2a4a; color: white; text-decoration: none; border-radius: 40px; font-weight: 600; border: none; cursor: pointer; font-family: 'Inter', sans-serif; margin-right: 8px; }
        .btn:hover { background: #2a3a5a; }
        .btn-success { background: #22c55e; }
        .btn-danger { background: #ef4444; }
        .resumen { background: #f8fbff; padding: 20px; border-radius: 12px; border: 2px solid #22c55e; margin-bottom: 24px; }
        .resumen h3 { color: #065f46; margin-bottom: 12px; }
        .resumen .dato { font-size: 14px; margin-bottom: 6px; }
        .resumen .dato strong { color: #1a2a4a; }
        .info-box { background: #fef3c7; padding: 16px; border-radius: 8px; border-left: 4px solid #f59e0b; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-microscope"></i> Diagnóstico Completo del OpenVox</h1>
        <p class="subtitle">Probando todos los endpoints y parámetros posibles para encontrar el correcto</p>

        <?php
        $telefono_prueba = '0979358368';
        $mensaje_prueba = 'Test COBROSEC ' . date('H:i:s');
        $password_enc = urlencode(GATEWAY_PASSWORD);
        $mensaje_enc = urlencode($mensaje_prueba);
        $base = "http://" . GATEWAY_IP . ":" . GATEWAY_PUERTO;
        
        $endpoints_a_probar = [
            // Endpoint 1: /sendsms con GET (el que usa el código actual)
            [
                'nombre' => '/sendsms (GET) - Params originales',
                'url' => "$base/sendsms?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&report=JSON&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 2: /sendsms sin report
            [
                'nombre' => '/sendsms (GET) - Sin report',
                'url' => "$base/sendsms?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 3: /cgi/WebCGI.exe
            [
                'nombre' => '/cgi/WebCGI.exe (GET)',
                'url' => "$base/cgi/WebCGI.exe?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 4: /cgi/WebCGI.exe con Number/Message
            [
                'nombre' => '/cgi/WebCGI.exe (GET) - Number/Message',
                'url' => "$base/cgi/WebCGI.exe?username=" . GATEWAY_USUARIO . "&password=$password_enc&Number=$telefono_prueba&Message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 5: POST a /sendsms
            [
                'nombre' => '/sendsms (POST)',
                'url' => "$base/sendsms",
                'metodo' => 'POST',
                'post' => "username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1"
            ],
            // Endpoint 6: POST a /cgi/WebCGI.exe
            [
                'nombre' => '/cgi/WebCGI.exe (POST)',
                'url' => "$base/cgi/WebCGI.exe",
                'metodo' => 'POST',
                'post' => "username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1"
            ],
            // Endpoint 7: /cgi-bin/sendsms
            [
                'nombre' => '/cgi-bin/sendsms (GET)',
                'url' => "$base/cgi-bin/sendsms?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 8: /api/sendsms
            [
                'nombre' => '/api/sendsms (GET)',
                'url' => "$base/api/sendsms?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 9: Parámetros alternativos
            [
                'nombre' => '/sendsms (GET) - user/pass/phone/msg',
                'url' => "$base/sendsms?user=" . GATEWAY_USUARIO . "&pass=$password_enc&phone=$telefono_prueba&msg=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
            // Endpoint 10: Raíz con parámetros
            [
                'nombre' => '/ (GET) - Params en raíz',
                'url' => "$base/?username=" . GATEWAY_USUARIO . "&password=$password_enc&phonenumber=$telefono_prueba&message=$mensaje_enc&port=1",
                'metodo' => 'GET'
            ],
        ];
        
        $resultados = [];
        $endpoint_funcional = null;
        
        foreach ($endpoints_a_probar as $ep) {
            $post_data = isset($ep['post']) ? $ep['post'] : null;
            $res = probarEndpoint($ep['url'], $ep['metodo'], $post_data);
            $res['nombre'] = $ep['nombre'];
            $resultados[] = $res;
            
            // Si encontramos un 200, guardamos el endpoint funcional
            if ($res['httpCode'] == 200 && empty($res['error']) && $endpoint_funcional === null) {
                $endpoint_funcional = $ep;
            }
        }
        
        // ==========================================
        // MOSTRAR RESULTADOS
        // ==========================================
        ?>
        
        <h2>📊 Resultados de las Pruebas</h2>
        
        <div class="test-row header">
            <div>#</div>
            <div>Endpoint / URL</div>
            <div>Método</div>
            <div>HTTP</div>
            <div>Bytes</div>
        </div>
        
        <?php foreach ($resultados as $i => $r): 
            $clase = 'info';
            if ($r['httpCode'] == 200) $clase = 'success';
            elseif ($r['httpCode'] >= 400) $clase = 'fail';
        ?>
        <div class="test-row <?= $clase ?>">
            <div><strong><?= $i + 1 ?></strong></div>
            <div>
                <strong><?= htmlspecialchars($r['nombre']) ?></strong><br>
                <code><?= htmlspecialchars(substr($r['url'], 0, 100)) ?>...</code>
            </div>
            <div><?= $r['metodo'] ?></div>
            <div>
                <span class="badge badge-<?= $r['httpCode'] == 200 ? 'success' : ($r['httpCode'] >= 400 ? 'danger' : 'warning') ?>">
                    <?= $r['httpCode'] ?>
                </span>
            </div>
            <div><?= $r['response_length'] ?> b</div>
        </div>
        
        <?php if ($r['httpCode'] != 400 && !empty($r['response'])): ?>
        <pre><?= htmlspecialchars(substr($r['response'], 0, 500)) ?></pre>
        <?php endif; ?>
        
        <?php endforeach; ?>
        
        <?php if ($endpoint_funcional): ?>
        <div class="resumen">
            <h3><i class="fas fa-check-circle"></i> ✅ Endpoint Funcional Encontrado</h3>
            <div class="dato"><strong>Nombre:</strong> <?= htmlspecialchars($endpoint_funcional['nombre']) ?></div>
            <div class="dato"><strong>Método:</strong> <?= $endpoint_funcional['metodo'] ?></div>
            <div class="dato"><strong>URL Base:</strong> <code><?= htmlspecialchars(explode('?', $endpoint_funcional['url'])[0]) ?></code></div>
        </div>
        <?php else: ?>
        <div class="info-box">
            <strong>⚠️ No se encontró un endpoint funcional (HTTP 200).</strong><br>
            Esto puede significar que:<br>
            1. El OpenVox requiere autenticación diferente<br>
            2. El túnel SSH no está redirigiendo al puerto correcto<br>
            3. El OpenVox está en un puerto/path diferente<br>
            4. Se requiere configuración adicional en el OpenVox
        </div>
        <?php endif; ?>
        
        <h2>🔍 Información Adicional</h2>
        
        <?php
        // Probar la raíz del OpenVox
        $test_raiz = probarEndpoint("$base/");
        echo '<div class="test-row ' . ($test_raiz['httpCode'] == 200 ? 'success' : 'info') . '">';
        echo '<div><strong>R</strong></div>';
        echo '<div><strong>GET /</strong><br><code>' . htmlspecialchars("$base/") . '</code></div>';
        echo '<div>GET</div>';
        echo '<div><span class="badge badge-' . ($test_raiz['httpCode'] == 200 ? 'success' : 'warning') . '">' . $test_raiz['httpCode'] . '</span></div>';
        echo '<div>' . $test_raiz['response_length'] . ' b</div>';
        echo '</div>';
        
        if (!empty($test_raiz['response'])) {
            echo '<pre>' . htmlspecialchars(substr($test_raiz['response'], 0, 800)) . '</pre>';
        }
        ?>
        
        <br><br>
        <a href="index.php" class="btn"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
        <a href="diagnostico_openvox.php" class="btn btn-success"><i class="fas fa-sync"></i> Volver a Probar</a>
    </div>
</body>
</html>