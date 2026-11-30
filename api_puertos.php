<?php
require_once 'config.php';

@set_time_limit(120);
@ini_set('max_execution_time', 120);

header('Content-Type: application/json');

$accion = $_GET['accion'] ?? '';

define('MAX_PUERTOS', 40);

// ==================================================
// HELPERS MULTI-GATEWAY
// ==================================================

function getTunnelDeGateway($pdo, $gw_id, $solo_activos = true) {
    try {
        $sql = "SELECT tunel_host, tunel_port, activo, usuario_api, password_api FROM gateways WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([(int)$gw_id]);
        $gw = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$gw) return null;
        if ($solo_activos && (int)$gw['activo'] !== 1) return null;

        return [
            'host' => $gw['tunel_host'] ?: '127.0.0.1',
            'port' => (int)$gw['tunel_port'],
            'user' => $gw['usuario_api'] ?: GATEWAY_USUARIO,
            'pass' => $gw['password_api'] ?: GATEWAY_PASSWORD
        ];
    } catch (Exception $e) {
        return null;
    }
}

function consultarPuertoEnGateway($puerto, $gw_host, $gw_port, $gw_user, $gw_pass) {
    // ✅ v9: HTTP para puerto 80, HTTPS para puerto 443 (FortiGate)
    $esquema = ((int)$gw_port === 443) ? 'https' : 'http';
    $url = $esquema . "://" . $gw_host . ":" . $gw_port .
           "/sendsms?username=" . urlencode($gw_user) .
           "&password=" . urlencode($gw_pass) .
           "&phonenumber=0000000000" .
           "&message=x" .
           "&port=" . $puerto .
           "&report=JSON" .
           "&timeout=0";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
    if ($esquema === 'https') {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($error !== '' || $httpCode != 200 || empty($response)) {
        return [
            'puerto' => $puerto,
            'estado' => 'no_disponible',
            'operadora' => '',
            'senal' => 0,
            'resultado_raw' => $error ?: "HTTP $httpCode"
        ];
    }

    $data = json_decode($response, true);
    $resultado = 'unknown';

    // ✅ v9.1: parser robusto — acepta inglés (report/result) y español (informe/resultado)
    if (is_array($data)) {
        $report = $data['report'] ?? $data['informe'] ?? null;
        if (is_array($report)) {
            foreach ($report as $pd) {
                if (!is_array($pd)) continue;
                foreach ($pd as $items) {
                    if (!is_array($items)) continue;
                    foreach ($items as $item) {
                        if (!is_array($item)) continue;
                        $r = $item['result'] ?? $item['resultado'] ?? null;
                        if ($r !== null && $r !== '') $resultado = $r;
                    }
                }
            }
        }
    }

    if ($resultado === 'unknown') {
        debugLog("RAW sin parser GW P$puerto: " . substr($response, 0, 300));
    }

    // ✅ MAPEO DE ESTADOS
    $rl = strtolower(trim($resultado));
    $estado = 'desconocido';

    if (in_array($rl, [
        'sending', 'success', 'ok', 'ready', 'queued', 'accepted',
        'enviando', 'listo', 'exitoso'
    ])) {
        $estado = 'listo';
    } elseif (in_array($rl, [
        'not ready',
        'no está listo',
        'no esta listo',
        'no listo'
    ])) {
        $estado = 'no_disponible';
    }

    return [
        'puerto' => $puerto,
        'estado' => $estado,
        'operadora' => '',
        'senal' => 0,
        'resultado_raw' => $resultado
    ];
}

// ==================================================
// ESCANEAR LOTE DE PUERTOS
// ==================================================
if ($accion === 'escanear') {
    $desde = max(1, intval($_GET['desde'] ?? 1));
    $hasta = min(MAX_PUERTOS, intval($_GET['hasta'] ?? 4));
    $gw_id = intval($_GET['gateway'] ?? 1);

    if ($hasta < $desde) {
        echo json_encode(['success' => true, 'desde' => $desde, 'hasta' => $hasta, 'encontrados' => 0, 'puertos' => []]);
        exit;
    }

    try { $pdo = getDB(); } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error de BD']);
        exit;
    }

    $tunel = getTunnelDeGateway($pdo, $gw_id, true);
    if (!$tunel) {
        echo json_encode(['success' => false, 'error' => "Gateway #$gw_id no disponible", 'gateway' => $gw_id]);
        exit;
    }

    $resultados = [];
    $encontrados = 0;

    for ($puerto = $desde; $puerto <= $hasta; $puerto++) {
        $inicio = microtime(true);
        $info = consultarPuertoEnGateway($puerto, $tunel['host'], $tunel['port'], $tunel['user'], $tunel['pass']);
        $tiempo_ms = round((microtime(true) - $inicio) * 1000);

        if ($info['estado'] === 'listo') $encontrados++;
        $activo = ($info['estado'] === 'listo') ? 1 : 0;

        try {
            $stmt = $pdo->prepare("INSERT INTO puertos_config 
                (puerto, gateway_id, estado, operadora, senal, resultado_raw, activo, ultima_verificacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW()) 
                ON DUPLICATE KEY UPDATE 
                    estado = VALUES(estado),
                    activo = VALUES(activo),
                    resultado_raw = VALUES(resultado_raw),
                    ultima_verificacion = NOW()");
            $stmt->execute([
                $puerto, $gw_id, $info['estado'], $info['operadora'],
                $info['senal'], $info['resultado_raw'], $activo
            ]);
        } catch (Exception $e) {}

        $resultados[] = [
            'puerto' => $puerto,
            'gateway' => $gw_id,
            'estado' => $info['estado'],
            'resultado_raw' => $info['resultado_raw'],
            'tiempo_ms' => $tiempo_ms,
            'activo' => $activo
        ];
    }

    echo json_encode([
        'success' => true,
        'gateway' => $gw_id,
        'desde' => $desde,
        'hasta' => $hasta,
        'encontrados' => $encontrados,
        'puertos' => $resultados
    ]);
    exit;
}

// ==================================================
// ESCANEAR UN PUERTO
// ==================================================
if ($accion === 'escanear_uno') {
    $puerto = intval($_GET['puerto'] ?? 0);
    $gw_id = intval($_GET['gateway'] ?? 1);

    if ($puerto < 1 || $puerto > MAX_PUERTOS) {
        echo json_encode(['success' => false, 'error' => 'Puerto inválido']);
        exit;
    }

    try { $pdo = getDB(); } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Error de BD']);
        exit;
    }

    $tunel = getTunnelDeGateway($pdo, $gw_id, true);
    if (!$tunel) {
        echo json_encode(['success' => false, 'error' => "Gateway #$gw_id no disponible"]);
        exit;
    }

    $info = consultarPuertoEnGateway($puerto, $tunel['host'], $tunel['port'], $tunel['user'], $tunel['pass']);
    $activo = ($info['estado'] === 'listo') ? 1 : 0;

    try {
        $stmt = $pdo->prepare("INSERT INTO puertos_config 
            (puerto, gateway_id, estado, operadora, senal, resultado_raw, activo, ultima_verificacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW()) 
            ON DUPLICATE KEY UPDATE 
                estado = VALUES(estado), activo = VALUES(activo),
                resultado_raw = VALUES(resultado_raw), ultima_verificacion = NOW()");
        $stmt->execute([
            $puerto, $gw_id, $info['estado'], $info['operadora'],
            $info['senal'], $info['resultado_raw'], $activo
        ]);
    } catch (Exception $e) {}

    echo json_encode([
        'success' => true, 'puerto' => $info['puerto'], 'gateway' => $gw_id,
        'estado' => $info['estado'], 'resultado_raw' => $info['resultado_raw'], 'activo' => $activo
    ]);
    exit;
}

// ==================================================
// GUARDAR SELECCIÓN
// ==================================================
if ($accion === 'guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $seleccionados = $input['puertos'] ?? [];

    try {
        $pdo = getDB();
        $pdo->beginTransaction();

        $gateways_involucrados = [];
        $lista_pares = [];

        foreach ($seleccionados as $item) {
            if (is_array($item)) {
                $p = (int)($item['puerto'] ?? 0);
                $g = (int)($item['gateway'] ?? 1);
            } else {
                $p = (int)$item; $g = 1;
            }
            if ($p > 0) {
                $gateways_involucrados[$g] = true;
                $lista_pares[] = ['g' => $g, 'p' => $p];
            }
        }

        if (empty($gateways_involucrados)) $gateways_involucrados[1] = true;

        $gw_ids = array_keys($gateways_involucrados);
        $ph = implode(',', array_fill(0, count($gw_ids), '?'));
        $stmt = $pdo->prepare("UPDATE puertos_config SET activo = 0 WHERE gateway_id IN ($ph)");
        $stmt->execute($gw_ids);

        if (!empty($lista_pares)) {
            $stmt = $pdo->prepare("UPDATE puertos_config SET activo = 1 WHERE gateway_id = ? AND puerto = ?");
            foreach ($lista_pares as $par) $stmt->execute([$par['g'], $par['p']]);
        }

        $pdo->commit();
        echo json_encode(['success' => true, 'activos' => count($lista_pares), 'gateways' => $gw_ids]);
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

// ==================================================
// ELIMINAR / LIMPIAR
// ==================================================
if ($accion === 'eliminar') {
    $puerto = intval($_GET['puerto'] ?? 0);
    $gw_id = intval($_GET['gateway'] ?? 1);
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("DELETE FROM puertos_config WHERE puerto = ? AND gateway_id = ?");
        $stmt->execute([$puerto, $gw_id]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) { echo json_encode(['success' => false]); }
    exit;
}

if ($accion === 'limpiar') {
    $gw_id = intval($_GET['gateway'] ?? 0);
    try {
        $pdo = getDB();
        if ($gw_id > 0) {
            $stmt = $pdo->prepare("UPDATE puertos_config SET activo = 0 WHERE gateway_id = ?");
            $stmt->execute([$gw_id]);
        } else {
            $pdo->exec("UPDATE puertos_config SET activo = 0");
        }
        echo json_encode(['success' => true]);
    } catch (Exception $e) { echo json_encode(['success' => false]); }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Acción no reconocida: ' . $accion]);
?>