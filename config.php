<?php
// ==================================================
// CONFIGURACIÓN SMS - COBROSEC
// Sistema de envío masivo vía OpenVox + FortiGate
// v9: Dos subdominios, misma IP, distintos puertos:
//     gw1.cobrosec.ec:80  → 192.168.5.202
//     gw2.cobrosec.ec:443 → 192.168.5.203
// ==================================================

define('GATEWAY_IP', 'gw1.cobrosec.ec');
define('GATEWAY_PUERTO', '80');
define('GATEWAY_USUARIO', 'api_user');
define('GATEWAY_PASSWORD', 'Cobros*001');

define('DB_HOST', 'localhost');
define('DB_USER', 'cobrosec_admin');
define('DB_PASS', 'Cobros*001');
define('DB_NAME', 'cobrosec_sistema_mensajes');

define('PUERTOS_ACTIVOS', '6,7');

define('TIMEOUT_SMS', 60);
define('TIMEOUT_ESCANEO', 8);
define('DELAY_ENTRE_SMS', 3000000);
define('MAX_FALLOS_PUERTO', 3);
define('MAX_REINTENTOS', 2);

define('NORMALIZAR_TEXTO', true);
define('MAX_LONGITUD_SMS', 160);

define('SISTEMA_NOMBRE', 'Sistema SMS - COBROSEC');
define('SISTEMA_URL', 'https://cobrosec.ec/rem_system/sistema-sms/');

define('CARPETA_UPLOADS', __DIR__ . '/uploads/');
define('CARPETA_REPORTES', __DIR__ . '/reportes/');
define('CARPETA_CACHE', __DIR__ . '/cache/');

if (!is_dir(CARPETA_UPLOADS)) mkdir(CARPETA_UPLOADS, 0755, true);
if (!is_dir(CARPETA_REPORTES)) mkdir(CARPETA_REPORTES, 0755, true);
if (!is_dir(CARPETA_CACHE)) mkdir(CARPETA_CACHE, 0755, true);

@set_time_limit(1800);
@ini_set('max_execution_time', 1800);
@ini_set('memory_limit', '256M');

// ==================================================
// NORMALIZACIÓN DE TEXTO
// ==================================================

function limpiarTexto($texto) {
    if (!NORMALIZAR_TEXTO) return $texto;
    
    $reemplazos = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'à' => 'a', 'è' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u',
        'À' => 'A', 'È' => 'E', 'Ì' => 'I', 'Ò' => 'O', 'Ù' => 'U',
        'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
        'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O', 'Ü' => 'U',
        'ñ' => 'n', 'Ñ' => 'N',
        'ç' => 'c', 'Ç' => 'C',
        '¿' => '?', '¡' => '!',
        '–' => '-', '—' => '-', '…' => '...',
        '€' => 'EUR', '×' => 'x', '÷' => '/',
    ];
    
    $texto = str_replace(array_keys($reemplazos), array_values($reemplazos), $texto);
    $texto = preg_replace('/[\r\n\t]+/', ' ', $texto);
    $texto = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $texto);
    $texto = preg_replace('/\s+/', ' ', $texto);
    
    return trim($texto);
}

function contarCaracteresSMS($texto) {
    return mb_strlen(limpiarTexto($texto), 'UTF-8');
}

function dividirMensaje($texto, $max = 160) {
    $texto = limpiarTexto($texto);
    if (mb_strlen($texto, 'UTF-8') <= $max) return [$texto];
    
    $partes = [];
    $longitud = mb_strlen($texto, 'UTF-8');
    $offset = 0;
    
    while ($offset < $longitud) {
        $partes[] = mb_substr($texto, $offset, $max, 'UTF-8');
        $offset += $max;
    }
    return $partes;
}

// ==================================================
// CONEXIÓN A LA BASE DE DATOS
// ==================================================

function getDB() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Error de conexión a BD: " . $e->getMessage());
    }
}

// ==================================================
// ESQUEMA HTTP/HTTPS SEGÚN PUERTO
// ✅ v9: puerto 443 → HTTPS, resto → HTTP
// ==================================================

if (!function_exists('esquemaPorPuerto')) {
    function esquemaPorPuerto($puerto) {
        return ((int)$puerto === 443) ? 'https' : 'http';
    }
}

// ==================================================
// CONVERTIR PUERTO API → PUERTO REAL OPENVOX
// ==================================================

function puertoRealOpenVox($puerto_api) {
    $puerto = intval($puerto_api);
    if ($puerto <= 0) return (string)$puerto_api;
    $modulo = (int)ceil($puerto / 4);
    return $modulo . '.' . $puerto;
}

// ==================================================
// MULTI-GATEWAY: obtener datos de conexión por gateway
// ==================================================

if (!function_exists('obtenerDatosGateway')) {
    function obtenerDatosGateway($gateway_id) {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT tunel_host, tunel_port, usuario_api, password_api FROM gateways WHERE id = ?");
            $stmt->execute([(int)$gateway_id]);
            $gw = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$gw) return null;
            return [
                'host' => $gw['tunel_host'] ?: GATEWAY_IP,
                'port' => (int)($gw['tunel_port'] ?: GATEWAY_PUERTO),
                'user' => $gw['usuario_api'] ?: GATEWAY_USUARIO,
                'pass' => $gw['password_api'] ?: GATEWAY_PASSWORD
            ];
        } catch (Exception $e) {
            return null;
        }
    }
}

// ==================================================
// GESTIÓN DE PUERTOS
// ==================================================

function asegurarTablaPuertos() {
    try {
        $pdo = getDB();
        $pdo->exec("CREATE TABLE IF NOT EXISTS puertos_config (
            id INT AUTO_INCREMENT PRIMARY KEY,
            puerto INT NOT NULL,
            gateway_id INT NOT NULL DEFAULT 1,
            activo TINYINT(1) DEFAULT 0,
            estado VARCHAR(50) DEFAULT 'desconocido',
            operadora VARCHAR(50) DEFAULT '',
            senal INT DEFAULT 0,
            resultado_raw VARCHAR(255) DEFAULT '',
            ultima_verificacion DATETIME NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uk_gateway_puerto (gateway_id, puerto)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        return true;
    } catch (Exception $e) {
        return false;
    }
}

function getPuertosActivos($gateway_id = null) {
    try {
        asegurarTablaPuertos();
        $pdo = getDB();
        
        if ($gateway_id !== null) {
            $stmt = $pdo->prepare("SELECT puerto FROM puertos_config WHERE activo = 1 AND gateway_id = ? ORDER BY puerto ASC");
            $stmt->execute([(int)$gateway_id]);
        } else {
            $stmt = $pdo->query("SELECT puerto FROM puertos_config WHERE activo = 1 ORDER BY puerto ASC");
        }
        $puertos = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($puertos)) {
            $default = array_filter(array_map('trim', explode(',', PUERTOS_ACTIVOS)));
            return array_values($default);
        }
        return $puertos;
    } catch (Exception $e) {
        $default = array_filter(array_map('trim', explode(',', PUERTOS_ACTIVOS)));
        return array_values($default);
    }
}

function getPuertosConfigurados() {
    try {
        asegurarTablaPuertos();
        $pdo = getDB();
        $stmt = $pdo->query("SELECT * FROM puertos_config ORDER BY gateway_id ASC, puerto ASC");
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// ==================================================
// ROTACIÓN DE PUERTOS
// ==================================================

if (!function_exists('obtenerPuertoParaNumero')) {
    function obtenerPuertoParaNumero($numero, $gateway_id = null) {
        static $indices_por_numero = [];
        static $contador_global = 0;

        $numero = preg_replace('/[^0-9]/', '', trim($numero));
        if (empty($numero)) return null;

        $puertos = getPuertosActivos($gateway_id);
        if (empty($puertos)) return null;

        $total_puertos = count($puertos);
        $key = ($gateway_id ?? 'all') . '_' . $numero;

        if (!isset($indices_por_numero[$key])) {
            $indices_por_numero[$key] = $contador_global % $total_puertos;
            $contador_global++;
        } else {
            $indices_por_numero[$key] = ($indices_por_numero[$key] + 1) % $total_puertos;
            $contador_global++;
        }
        return (string)$puertos[$indices_por_numero[$key]];
    }
}

if (!function_exists('obtenerPuerto')) {
    function obtenerPuerto($gateway_id = null) {
        static $contador = 0;
        $puertos = getPuertosActivos($gateway_id);
        if (empty($puertos)) return '6';
        $puerto = $puertos[$contador % count($puertos)];
        $contador++;
        return (string)$puerto;
    }
}

// ==================================================
// ESCANEO DE PUERTOS
// ✅ v9: HTTP para puerto 80, HTTPS para puerto 443
// ==================================================

function consultarPuerto($puerto) {
    $esquema = esquemaPorPuerto(GATEWAY_PUERTO);
    $url = $esquema . "://" . GATEWAY_IP . ":" . GATEWAY_PUERTO .
           "/sendsms?username=" . urlencode(GATEWAY_USUARIO) . 
           "&password=" . urlencode(GATEWAY_PASSWORD) . 
           "&phonenumber=0000000000" . 
           "&message=x" . 
           "&port=" . $puerto .
           "&report=JSON" .
           "&timeout=0";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, TIMEOUT_ESCANEO);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 6);
    if ($esquema === 'https') {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($error !== '' || $httpCode != 200 || empty($response)) {
        return ['puerto' => $puerto, 'estado' => 'sin_sim', 'operadora' => '', 'senal' => 0, 'resultado_raw' => $error ?: "HTTP $httpCode"];
    }
    
    $data = json_decode($response, true);
    $resultado = 'unknown';
    
    if (is_array($data) && isset($data['report'])) {
        foreach ($data['report'] as $pd) {
            if (!is_array($pd)) continue;
            foreach ($pd as $items) {
                if (!is_array($items)) continue;
                foreach ($items as $item) {
                    if (!is_array($item)) continue;
                    if (isset($item['result'])) $resultado = $item['result'];
                }
            }
        }
    }
    
    $rl = strtolower($resultado);
    $estado = 'desconocido';
    
    if (in_array($rl, ['sending', 'success', 'ok', 'ready', 'queued', 'accepted'])) {
        $estado = 'listo';
    } elseif ($rl === 'not ready') {
        $estado = 'sin_sim';
    }
    
    return ['puerto' => $puerto, 'estado' => $estado, 'operadora' => '', 'senal' => 0, 'resultado_raw' => $resultado];
}

// ==================================================
// ENVIAR SMS (multi-gateway)
// ✅ v9: HTTP para puerto 80, HTTPS para puerto 443
// ==================================================

function enviarSMS($numero, $mensaje, $campana_id = null, $detalle_id = null, $gateway_id = 1) {
    $numero = preg_replace('/[^0-9]/', '', trim($numero));
    
    if (empty($numero) || strlen($numero) < 10) {
        return ['success' => false, 'error' => 'Teléfono inválido', 'response' => '', 'puerto' => '0', 'id' => null, 'raw' => '', 'httpCode' => 0, 'url' => ''];
    }
    
    $mensaje_original = $mensaje;
    $mensaje = limpiarTexto($mensaje);
    
    if (empty($mensaje)) {
        return ['success' => false, 'error' => 'Mensaje vacío después de normalizar', 'response' => '', 'puerto' => '0', 'id' => null, 'raw' => '', 'httpCode' => 0, 'url' => ''];
    }
    
    $longitud = mb_strlen($mensaje, 'UTF-8');
    if ($longitud > MAX_LONGITUD_SMS) {
        debugLog("Mensaje largo ($longitud chars). Se dividirá en " . ceil($longitud / MAX_LONGITUD_SMS) . " SMS.");
        $partes = dividirMensaje($mensaje, MAX_LONGITUD_SMS);
    } else {
        $partes = [$mensaje];
    }
    
    $gw_data = obtenerDatosGateway($gateway_id);
    if (!$gw_data) {
        return ['success' => false, 'error' => "Gateway #$gateway_id no disponible", 'response' => '', 'puerto' => '0', 'id' => null, 'raw' => '', 'httpCode' => 0, 'url' => ''];
    }
    
    $puerto = obtenerPuertoParaNumero($numero, $gateway_id) ?? obtenerPuerto($gateway_id);
    $puerto_real = puertoRealOpenVox($puerto);
    $ultimo_resultado = null;
    $ultima_url = '';
    
    // ✅ v9: esquema según puerto
    $esquema = esquemaPorPuerto($gw_data['port']);
    
    foreach ($partes as $i => $parte) {
        $texto_final = (count($partes) > 1) ? "[" . ($i + 1) . "/" . count($partes) . "] $parte" : $parte;
        
        $url = $esquema . "://" . $gw_data['host'] . ":" . $gw_data['port'] .
               "/sendsms?" .
               "username=" . urlencode($gw_data['user']) . 
               "&password=" . urlencode($gw_data['pass']) . 
               "&phonenumber=" . $numero . 
               "&message=" . urlencode($texto_final) . 
               "&port=" . $puerto .
               "&report=JSON" .
               "&timeout=30";
        
        $ultima_url = $url;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, TIMEOUT_SMS);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        if ($esquema === 'https') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }
        
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $resultado_puerto = null;
        $mensaje_id = null;
        $raw_preview = '';
        
        if (!empty($response)) {
            $raw_preview = mb_substr($response, 0, 300);
            $data = json_decode($response, true);
            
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
                                if ($r !== null) $resultado_puerto = $r;
                                if (isset($item['id']) && $item['id'] !== 'null' && $item['id'] !== '') {
                                    $mensaje_id = $item['id'];
                                }
                            }
                        }
                    }
                } elseif (isset($data['status'])) {
                    $resultado_puerto = $data['status'];
                } elseif (isset($data['result'])) {
                    $resultado_puerto = $data['result'];
                } elseif (isset($data['message'])) {
                    $resultado_puerto = $data['message'];
                }
            } else {
                if (stripos($response, 'success') !== false) $resultado_puerto = 'success';
                elseif (stripos($response, 'sending') !== false) $resultado_puerto = 'sending';
                elseif (stripos($response, 'not ready') !== false) $resultado_puerto = 'not ready';
                elseif (stripos($response, 'Authentication') !== false) $resultado_puerto = 'auth_failed';
                elseif (stripos($response, 'error') !== false) $resultado_puerto = 'error';
            }
        }
        
        $success_parte = false;
        $detalle_error = '';
        
        if ($error !== '') {
            $detalle_error = 'Error conexión: ' . $error;
        } elseif ($httpCode != 200) {
            $detalle_error = 'HTTP ' . $httpCode;
        } elseif (empty($response)) {
            $detalle_error = 'Respuesta vacía del OpenVox';
        } elseif ($resultado_puerto === null) {
            $detalle_error = 'Respuesta desconocida: ' . $raw_preview;
        } else {
            $rl = strtolower(trim($resultado_puerto));
            if (in_array($rl, ['success', 'ok', 'ready', 'sending', 'queued', 'accepted'])) {
                $success_parte = true;
            } elseif ($rl === 'not ready') {
                $detalle_error = 'PUERTO NO LISTO (SIM sin saldo o bloqueada)';
            } elseif ($rl === 'auth_failed') {
                $detalle_error = 'Autenticación fallida con OpenVox';
            } else {
                $detalle_error = 'Respuesta OpenVox: "' . $resultado_puerto . '"';
            }
        }
        
        $ultimo_resultado = [
            'success'          => $success_parte,
            'response'         => $success_parte ? 'OK - ' . ($mensaje_id ? "ID: $mensaje_id" : 'Enviado') : $resultado_puerto,
            'error'            => $success_parte ? '' : $detalle_error,
            'httpCode'         => $httpCode,
            'puerto'           => $puerto,
            'puerto_real'      => $puerto_real,
            'id'               => $mensaje_id,
            'raw'              => $response,
            'url'              => $url,
            'gateway_id'       => $gateway_id,
            'mensaje_enviado'  => $texto_final,
            'mensaje_original' => $mensaje_original
        ];
        
        debugLog("SMS a $numero via GW$gateway_id P$puerto (real=$puerto_real): " . ($success_parte ? 'OK' : 'FALLO') 
                 . " | result=" . ($resultado_puerto ?: 'null')
                 . " | raw=" . substr($response ?: $error, 0, 150));
        
        if ($i < count($partes) - 1) sleep(1);
    }
    
    if ($campana_id && $detalle_id && $ultimo_resultado) {
        try {
            $pdo = getDB();
            $estado = $ultimo_resultado['success'] ? 'enviado' : 'fallido';
            $respuesta_log = $ultimo_resultado['success'] 
                ? ($ultimo_resultado['response'] . " [P$puerto_real] [GW$gateway_id]")
                : ($ultimo_resultado['error'] . " [P$puerto_real] [GW$gateway_id]");
            $stmt = $pdo->prepare("UPDATE campana_detalles SET estado = ?, respuesta = ?, fecha_envio = NOW() WHERE id = ?");
            $stmt->execute([$estado, $respuesta_log, $detalle_id]);
        } catch (Exception $e) {}
    }
    
    return $ultimo_resultado ?: [
        'success'      => false,
        'error'        => 'No se procesó ningún mensaje',
        'puerto'       => $puerto,
        'puerto_real'  => $puerto_real,
        'id'           => null,
        'raw'          => '',
        'httpCode'     => 0,
        'url'          => $ultima_url
    ];
}

// ==================================================
// PROCESAR CSV
// ==================================================

function procesarCSV($archivo, $plantilla) {
    $datos = [];
    
    if (!file_exists($archivo)) return ['error' => '❌ Archivo CSV no existe'];
    
    $contenido = file_get_contents($archivo);
    if (empty($contenido)) return ['error' => '❌ El archivo está vacío'];
    
    if (substr($contenido, 0, 3) === "\xEF\xBB\xBF") {
        $contenido = substr($contenido, 3);
        debugLog("CSV: BOM eliminado");
    }
    
    if (!mb_check_encoding($contenido, 'UTF-8')) {
        $contenido = mb_convert_encoding($contenido, 'UTF-8', 'ISO-8859-1');
        debugLog("CSV: convertido de Latin-1 a UTF-8");
    }
    
    $contenido = str_replace(["\r\n", "\r"], "\n", $contenido);
    
    $tmp_clean = $archivo . '.clean';
    file_put_contents($tmp_clean, $contenido);
    
    if (($handle = fopen($tmp_clean, 'r')) !== false) {
        $primera_linea = fgets($handle);
        rewind($handle);
        
        $del_coma = substr_count($primera_linea, ',');
        $del_pc = substr_count($primera_linea, ';');
        $del_tab = substr_count($primera_linea, "\t");
        
        if ($del_tab > $del_coma && $del_tab > $del_pc) $delimitador = "\t";
        elseif ($del_pc > $del_coma) $delimitador = ';';
        else $delimitador = ',';
        
        $encabezados = fgetcsv($handle, 0, $delimitador);
        
        if (!$encabezados) {
            fclose($handle);
            @unlink($tmp_clean);
            return ['error' => '❌ No se pudo leer el encabezado del CSV'];
        }
        
        $encabezados = array_map(function($h) {
            $h = trim($h);
            $h = preg_replace('/^\xEF\xBB\xBF/', '', $h);
            return strtolower($h);
        }, $encabezados);
        
        if (!in_array('telefono', $encabezados)) {
            fclose($handle);
            @unlink($tmp_clean);
            return ['error' => '❌ El CSV debe tener columna "telefono". Encontradas: ' . implode(', ', $encabezados)];
        }
        
        $fila_num = 0;
        while (($fila = fgetcsv($handle, 0, $delimitador)) !== false) {
            $fila_num++;
            if (count($fila) === 1 && trim($fila[0]) === '') continue;
            $fila = array_pad($fila, count($encabezados), '');
            
            $registro = [];
            foreach ($encabezados as $i => $col) {
                $registro[$col] = trim($fila[$i] ?? '');
            }
            
            $telefono = preg_replace('/[^0-9]/', '', $registro['telefono'] ?? '');
            if (strlen($telefono) < 10) continue;
            
            $mensaje = $plantilla;
            foreach ($registro as $k => $v) {
                $mensaje = str_replace('{' . $k . '}', $v, $mensaje);
            }
            $mensaje = limpiarTexto($mensaje);
            
            $datos[] = [
                'telefono' => $telefono,
                'nombre' => $registro['nombre'] ?? '',
                'tel_eje' => $registro['tel_eje'] ?? '',
                'mensaje' => $mensaje,
                'datos' => $registro
            ];
        }
        
        fclose($handle);
        @unlink($tmp_clean);
    }
    
    return $datos;
}

// ==================================================
// FUNCIONES DE CAMPAÑAS
// ==================================================

function crearCampana($nombre, $plantilla, $usuario = '', $gateway_id = 1) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO campanas (nombre, plantilla, usuario_creacion, gateway_id, estado) VALUES (?, ?, ?, ?, 'ejecutando')");
    $stmt->execute([$nombre, $plantilla, $usuario, $gateway_id]);
    return $pdo->lastInsertId();
}

function guardarDetallesCampana($campana_id, $datos) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO campana_detalles (campana_id, telefono, nombre, tel_eje, mensaje, estado) 
                           VALUES (?, ?, ?, ?, ?, 'pendiente')");
    foreach ($datos as $r) {
        $stmt->execute([$campana_id, $r['telefono'], $r['nombre'], $r['tel_eje'], $r['mensaje']]);
    }
}

function actualizarReporteDiario($fecha, $exitosos, $fallidos) {
    try {
        $pdo = getDB();
        $total = $exitosos + $fallidos;
        $stmt = $pdo->prepare("INSERT INTO reporte_diario (fecha, total_envios, exitosos, fallidos) 
                               VALUES (?, ?, ?, ?) 
                               ON DUPLICATE KEY UPDATE 
                               total_envios = total_envios + VALUES(total_envios),
                               exitosos = exitosos + VALUES(exitosos),
                               fallidos = fallidos + VALUES(fallidos)");
        $stmt->execute([$fecha, $total, $exitosos, $fallidos]);
    } catch (Exception $e) {}
}

function testConexionOpenVox() {
    $esquema = esquemaPorPuerto(GATEWAY_PUERTO);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $esquema . "://" . GATEWAY_IP . ":" . GATEWAY_PUERTO);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    if ($esquema === 'https') {
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    }
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ($httpCode > 0 && $httpCode < 500);
}

function debugLog($mensaje) {
    $log_file = __DIR__ . '/debug.log';
    if (file_exists($log_file) && filesize($log_file) > 1048576) {
        file_put_contents($log_file, "");
    }
    file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] $mensaje\n", FILE_APPEND);
}

// ==================================================
// CONFIGURACIÓN IVR / TTS (AGREGADO NUEVO)
// ==================================================

// Token de seguridad para comunicarse con Issabel (debe ser el mismo en ambos lados)
define('IVR_TTS_TOKEN', 'CobraSec_IVR_2026_TokenSeguro_xyz123');
define('IVR_TTS_URL',   'http://issabel.cobrosec.ec/api_ivr/regenerar_audio.php');

?>