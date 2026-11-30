<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config_ivr.php';

$raw   = file_get_contents('php://input');
$body  = json_decode($raw, true) ?: [];
$accion = $body['accion'] ?? '';

$gateway_id = (int)($body['gateway'] ?? 2); // Forzado a 2
if ($gateway_id <= 0) $gateway_id = 2;

$archivo_plan = __DIR__ . '/datos_planificacion_gw' . $gateway_id . '.json';
$archivo_real = __DIR__ . '/datos_envio_real_gw' . $gateway_id . '.json';

try {
    switch ($accion) {
        case 'guardar_planificacion':
            $datos = file_exists($archivo_plan) ? json_decode(file_get_contents($archivo_plan), true) ?: [] : [];
            
            $fecha  = (string)($body['fecha']  ?? '');
            $codigo = (string)($body['codigo'] ?? '');
            $cantTI = (int)($body['cant_ti'] ?? 0);
            $cantRF = (int)($body['cant_rf'] ?? 0);
            
            if (!$fecha || !$codigo) { echo json_encode(['ok'=>false, 'msg'=>'Faltan datos']); exit; }

            $datos[$fecha][$codigo] = ['TI' => $cantTI, 'RF' => $cantRF];
            file_put_contents($archivo_plan, json_encode($datos, JSON_PRETTY_PRINT));
            echo json_encode(['ok'=>true]); exit;
            break;

        case 'guardar_envio_real':
            $datos = file_exists($archivo_real) ? json_decode(file_get_contents($archivo_real), true) ?: [] : [];
            
            $fecha  = (string)($body['fecha']  ?? '');
            $codigo = (string)($body['codigo'] ?? '');
            $cantTI = (int)($body['cant_ti'] ?? 0);
            $cantRF = (int)($body['cant_rf'] ?? 0);
            
            if (!$fecha || !$codigo) { echo json_encode(['ok'=>false, 'msg'=>'Faltan datos']); exit; }

            $datos[$fecha][$codigo] = ['TI' => $cantTI, 'RF' => $cantRF];
            file_put_contents($archivo_real, json_encode($datos, JSON_PRETTY_PRINT));
            echo json_encode(['ok'=>true]); exit;
            break;

        case 'guardar_bloqueo_dia':
            $fecha = (string)($body['fecha'] ?? '');
            $bloqueado = (int)($body['bloqueado'] ?? 0);
            
            if ($bloqueado === 1) { ivr_cerrar_dia($fecha, $gateway_id); } 
            else { ivr_abrir_dia($fecha, $gateway_id); }
            
            echo json_encode(['ok'=>true]); exit;
            break;

        case 'guardar_capacidad':
            $datos = file_exists($archivo_plan) ? json_decode(file_get_contents($archivo_plan), true) ?: [] : [];
            
            $puertos = (int)($body['puertos'] ?? 0);
            $multiplicador = (int)($body['multiplicador'] ?? 0);
            $capacidad = $puertos * $multiplicador;
            
            $datos['config_capacidad'] = [
                'puertos' => $puertos,
                'multiplicador' => $multiplicador,
                'capacidad_diaria' => $capacidad,
                'actualizado_en' => date('Y-m-d H:i:s')
            ];
            
            file_put_contents($archivo_plan, json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
            echo json_encode(['ok'=>true, 'capacidad'=>$capacidad]); exit;
            break;

        default:
            echo json_encode(['ok'=>false, 'msg'=>'Acción no reconocida: ' . $accion]); exit;
    }
} catch (Throwable $e) {
    echo json_encode(['ok'=>false, 'msg'=>'ERROR: ' . $e->getMessage()]); exit;
}