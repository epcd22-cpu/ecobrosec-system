<?php
// ==================================================
// puertos.php — Gestión de puertos OpenVox (Gateway)
// v12: Estilo Dark + LEDs Brillantes + Puertos de Red RJ45
// ==================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/permisos.php';

if (!tiene_permiso('sms.puertos')) {
    header('Location: index.php?err=sin_permiso');
    exit;
}

// ═══════════════════════════════════════════════════════════
// LEER GATEWAYS DESDE LA BASE DE DATOS
// ═══════════════════════════════════════════════════════════
$GATEWAYS = [];
try {
    $pdo = getDB();
    $stmt = $pdo->query("SELECT * FROM gateways ORDER BY prioridad ASC, id ASC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $r['rango_ini']   = 1;
        $r['rango_fin']   = 40;
        $r['usuario_api'] = $r['usuario_api'] ?? 'api_user';
        $r['tunel']       = $r['tunel_host'] . ':' . $r['tunel_port'];
        $GATEWAYS[] = $r;
    }
} catch (Exception $e) {
    $GATEWAYS = [];
}

// ═══════════════════════════════════════════════════════════
// ESTADO DE CADA GATEWAY
// ═══════════════════════════════════════════════════════════
if (!function_exists('gateway_estado')) {
    function gateway_estado($gw) {
        $tunel = $gw['tunel'] ?? '';
        if (!$tunel) return ['ok' => false, 'msg' => 'Sin túnel'];
        list($host, $port) = explode(':', $tunel);
        $fp = @fsockopen($host, (int)$port, $errno, $errstr, 1.5);
        if ($fp) { fclose($fp); return ['ok' => true, 'msg' => 'Conectado']; }
        return ['ok' => false, 'msg' => 'Desconectado'];
    }
}

// ═══════════════════════════════════════════════════════════
// CARGAR PUERTOS DE BD
// ═══════════════════════════════════════════════════════════
$puertos_config = [];
if (function_exists('getPuertosConfigurados')) {
    try { $puertos_config = getPuertosConfigurados(); }
    catch (Exception $e) { $puertos_config = []; }
}

$config_por_gateway = [];
foreach ($puertos_config as $p) {
    $gw_id = (int)($p['gateway_id'] ?? 1);
    $pnum  = (int)$p['puerto'];
    $config_por_gateway[$gw_id][$pnum] = $p;
}

$stats_global = ['total' => 0, 'activos' => 0, 'listos' => 0];
foreach ($puertos_config as $p) {
    $stats_global['total']++;
    if (($p['activo'] ?? 0) == 1) $stats_global['activos']++;
    if (($p['estado'] ?? '') === 'listo') $stats_global['listos']++;
}

$mensaje = $_SESSION['mensaje'] ?? '';
$tipo_mensaje = $_SESSION['tipo_mensaje'] ?? 'info';
unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puertos GSM - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .alert { display: flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 8px; font-size: 11.5px; font-weight: 600; border-left: 3px solid; margin-bottom: 11px; }
        .alert-error { background: #fcf3f4; color: #a64d55; border-left-color: #a64d55; }
        .alert-exito { background: #f2f9f4; color: #50715e; border-left-color: #50715e; }
        .alert-info  { background: #eaf3fb; color: #1d5079; border-left-color: #0f6cbd; }

        /* ═══ CHASIS FÍSICO DEL GATEWAY (Tema Oscuro) ═══ */
        .gateway-card { 
            background: #1a1c23;
            border: 2px solid #333842; 
            border-radius: 6px; 
            margin-bottom: 24px; 
            overflow: hidden; 
            box-shadow: 
                0 12px 25px rgba(0,0,0,0.5), 
                inset 0 1px 1px rgba(255,255,255,0.1),
                inset 0 -2px 5px rgba(0,0,0,0.5); 
            transition: opacity .2s, box-shadow .2s;
        }
        .gateway-card:hover { 
            box-shadow: 
                0 15px 35px rgba(0,0,0,0.6), 
                inset 0 1px 1px rgba(255,255,255,0.1),
                inset 0 -2px 5px rgba(0,0,0,0.5); 
        }
        .gateway-card.gw-inactivo { opacity: .65; filter: grayscale(80%); }
        .gateway-card.gw-inactivo .gateway-body { pointer-events: none; }

        /* ═══ PANEL FRONTAL / CABECERA ═══ */
        .gateway-header { 
            padding: 16px 20px; 
            background: linear-gradient(180deg, #2a2e38 0%, #1e2229 100%);
            border-bottom: 2px solid #0f1115;
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            flex-wrap: wrap; 
            gap: 12px; 
            cursor: pointer; 
            user-select: none; 
            transition: background .15s;
            color: #fff;
        }
        .gateway-header:hover { background: linear-gradient(180deg, #323744 0%, #232831 100%); }
        .gateway-header.offline { background: linear-gradient(180deg, #4a2b2b 0%, #2b1616 100%); border-bottom-color: #1a0c0c; }
        .gateway-header.offline:hover { background: linear-gradient(180deg, #5a3535 0%, #381c1c 100%); }
        .gateway-header.inactivo { background: linear-gradient(180deg, #3b424d 0%, #2a2e38 100%); }

        .gateway-title { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 6px; flex-wrap: wrap; }
        .gateway-title i { color: #63b3ed; font-size: 16px; text-shadow: 0 0 10px rgba(99,179,237,0.5); }
        .gateway-header.offline .gateway-title i { color: #fc8181; text-shadow: 0 0 10px rgba(252,129,129,0.5); }

        .gateway-summary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-left: 10px;
            font-family: Consolas, monospace;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 4px;
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.05);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.6);
        }
        .gateway-summary .sm-ok   { color: #68d391; text-shadow: 0 0 5px rgba(104,211,145,0.5); }
        .gateway-summary .sm-warn { color: #f6e05e; text-shadow: 0 0 5px rgba(246,224,94,0.5); }
        .gateway-summary .sm-err  { color: #fc8181; text-shadow: 0 0 5px rgba(252,129,129,0.5); }
        .gateway-summary .sm-sep  { color: #4a5568; }

        .gateway-info { display: flex; gap: 16px; font-size: 11px; color: #a0aec0; flex-wrap: wrap; align-items: center; }
        .gateway-info span { display: inline-flex; align-items: center; gap: 6px; }
        .gateway-info i { color: #718096; font-size: 11px; }
        .gateway-info code { font-family: Consolas, monospace; background: rgba(0,0,0,0.5); padding: 3px 8px; border-radius: 4px; color: #90cdf4; font-weight: 700; font-size: 11px; border: 1px solid rgba(0,0,0,0.8); box-shadow: inset 0 1px 2px rgba(0,0,0,0.5); }

        .gateway-status { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.05); border-radius: 4px; font-size: 10.5px; font-weight: 700; color: #68d391; text-transform: uppercase; box-shadow: inset 0 1px 3px rgba(0,0,0,0.5); }
        .gateway-status .dot { width: 8px; height: 8px; background: #68d391; border-radius: 50%; animation: pulse-dot 2s infinite; box-shadow: 0 0 8px #68d391; }
        .gateway-status.offline { color: #fc8181; }
        .gateway-status.offline .dot { background: #fc8181; animation: pulse-dot-red 1.5s infinite; box-shadow: 0 0 8px #fc8181; }
        .gateway-status.inactivo { color: #a0aec0; }
        .gateway-status.inactivo .dot { background: #a0aec0; animation: none; box-shadow: none; }
        @keyframes pulse-dot { 0%,100% { opacity: 1; box-shadow: 0 0 8px #68d391; } 50% { opacity: .6; box-shadow: 0 0 2px #68d391; } }
        @keyframes pulse-dot-red { 0%,100% { opacity: 1; box-shadow: 0 0 8px #fc8181; } 50% { opacity: .6; box-shadow: 0 0 2px #fc8181; } }

        .btn-toggle-gw { display: inline-flex; align-items: center; gap: 5px; padding: 7px 14px; border-radius: 4px; font-size: 11px; font-weight: 700; cursor: pointer; transition: all .15s; border: 1px solid; font-family: "Segoe UI", Arial, sans-serif; box-shadow: 0 2px 5px rgba(0,0,0,0.5); }
        .btn-toggle-gw.activo { background: #276749; color: #fff; border-color: #22543d; }
        .btn-toggle-gw.activo:hover { background: #2f855a; }
        .btn-toggle-gw.inactivo { background: #9b2c2c; color: #fff; border-color: #742a2a; }
        .btn-toggle-gw.inactivo:hover { background: #c53030; }

        .gateway-toggle-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            color: #718096;
            transition: transform .25s ease;
            font-size: 14px;
            flex-shrink: 0;
        }
        .gateway-card.collapsed .gateway-toggle-icon {
            transform: rotate(-90deg);
        }

        .gateway-card.collapsed .gateway-body,
        .gateway-card.collapsed .gateway-stats,
        .gateway-card.collapsed .gateway-actions {
            display: none;
        }

        /* ═══ INTERIOR DEL CHASIS ═══ */
        .gateway-body { 
            padding: 16px 20px; 
            background: #111317; 
            box-shadow: inset 0 10px 20px rgba(0,0,0,0.6), inset 0 -2px 5px rgba(0,0,0,0.3); 
            border-bottom: 1px solid #333842;
        }

        .bloques-grid { display: grid; grid-template-columns: 1fr 1fr 1.2fr; gap: 12px; }
        @media (max-width: 1100px) { .bloques-grid { grid-template-columns: 1fr 1fr; } .bloques-grid .bloque-full { grid-column: 1 / -1; } }
        @media (max-width: 700px) { .bloques-grid { grid-template-columns: 1fr; } .bloques-grid .bloque-full { grid-column: 1; } }

        .bloque { background: #181b20; border: 1px solid #2d323b; border-radius: 4px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .bloque-header { padding: 8px 12px; background: #1f232a; border-bottom: 1px solid #2d323b; display: flex; align-items: center; justify-content: space-between; gap: 6px; }
        .bloque-header .titulo { font-size: 10px; font-weight: 700; color: #a0aec0; text-transform: uppercase; letter-spacing: .05em; display: flex; align-items: center; gap: 6px; }
        .bloque-header .titulo i { color: #718096; font-size: 10px; }
        .bloque-header .contador { font-family: Consolas, monospace; font-size: 10px; font-weight: 700; color: #718096; }

        .bloque-body { padding: 6px; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 6px; }

        /* ═══ PUERTOS (Estilo Placa Oscura) ═══ */
        .puerto { 
            position: relative; 
            padding: 6px 6px; 
            border-radius: 3px; 
            border: 1px solid #2d323b; 
            background: #22262e; 
            cursor: pointer; 
            transition: all .15s; 
            user-select: none; 
            display: flex; 
            flex-direction: column; 
            justify-content: flex-end;
            align-items: flex-start; 
            min-height: 42px;
            box-shadow: 
                inset 0 1px 1px rgba(255,255,255,0.05), 
                inset 0 -2px 4px rgba(0,0,0,0.4),
                0 1px 2px rgba(0,0,0,0.3); 
        }
        .puerto:hover { 
            border-color: #4a5568;
            background: #2a2f38;
        }

        /* ═══ LED REDONDO REALISTA (Esquina Superior Izquierda) ═══ */
        .puerto .led {
            position: absolute;
            top: 5px;
            left: 5px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #111317; /* Apagado oscuro */
            border: 1px solid #000;
            box-shadow: 
                inset 0 1px 2px rgba(255,255,255,0.1), 
                inset 0 -1px 3px rgba(0,0,0,0.8);
            transition: all 0.3s ease;
            z-index: 2;
        }

        /* 🟢 VERDE ENCENDIDO (Ultra Brillante) */
        .puerto.estado-listo .led {
            background: #4ade80;
            border-color: #22c55e;
            box-shadow: 
                0 0 8px #4ade80,
                0 0 16px #22c55e,
                0 0 24px rgba(34,197,94,0.8),
                inset 0 0 4px #fff;
            animation: pulse-led-green 2s infinite;
        }

        /* 🟠 NARANJA ENCENDIDO (Ultra Brillante) */
        .puerto.estado-desconocido .led {
            background: #fbbf24;
            border-color: #f59e0b;
            box-shadow: 
                0 0 8px #fbbf24,
                0 0 16px #f59e0b,
                0 0 24px rgba(245,158,11,0.8),
                inset 0 0 4px #fff;
            animation: pulse-led-orange 2s infinite;
        }

        /* 🔴 ROJO ENCENDIDO (Ultra Brillante) */
        .puerto.estado-sin_sim .led,
        .puerto.estado-no_disponible .led,
        .puerto.estado-vacio .led {
            background: #f87171;
            border-color: #ef4444;
            box-shadow: 
                0 0 8px #f87171,
                0 0 16px #ef4444,
                0 0 24px rgba(239,68,68,0.8),
                inset 0 0 4px #fff;
            animation: pulse-led-red 1.5s infinite;
        }

        /* 🔵 AZUL ESCANEANDO */
        .puerto.estado-escaneando .led {
            background: #38bdf8;
            border-color: #0ea5e9;
            box-shadow: 
                0 0 8px #38bdf8,
                0 0 16px #0ea5e9,
                0 0 24px rgba(14,165,233,0.8),
                inset 0 0 4px #fff;
            animation: blink-led 0.5s infinite;
        }

        /* ANIMACIONES DE PULSO (Más intensas) */
        @keyframes pulse-led-green {
            0%, 100% { box-shadow: 0 0 8px #4ade80, 0 0 16px #22c55e, 0 0 24px rgba(34,197,94,0.8), inset 0 0 4px #fff; }
            50% { box-shadow: 0 0 4px #4ade80, 0 0 8px #22c55e, 0 0 12px rgba(34,197,94,0.5), inset 0 0 2px #fff; }
        }
        @keyframes pulse-led-orange {
            0%, 100% { box-shadow: 0 0 8px #fbbf24, 0 0 16px #f59e0b, 0 0 24px rgba(245,158,11,0.8), inset 0 0 4px #fff; }
            50% { box-shadow: 0 0 4px #fbbf24, 0 0 8px #f59e0b, 0 0 12px rgba(245,158,11,0.5), inset 0 0 2px #fff; }
        }
        @keyframes pulse-led-red {
            0%, 100% { box-shadow: 0 0 8px #f87171, 0 0 16px #ef4444, 0 0 24px rgba(239,68,68,0.8), inset 0 0 4px #fff; }
            50% { box-shadow: 0 0 4px #f87171, 0 0 8px #ef4444, 0 0 12px rgba(239,68,68,0.5), inset 0 0 2px #fff; }
        }
        @keyframes blink-led {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.2; }
        }

        .puerto .num { 
            font-family: Consolas, monospace; 
            font-size: 11px; 
            font-weight: 700; 
            color: #e2e8f0; 
            line-height: 1; 
            margin-left: 16px; 
            margin-bottom: 2px;
        }
        .puerto .real { 
            font-family: Consolas, monospace; 
            font-size: 8.5px; 
            font-weight: 600; 
            color: #94a3b8; 
            line-height: 1; 
            letter-spacing: .02em; 
            margin-left: 16px;
        }
        .puerto .telefono { 
            font-family: Consolas, monospace; 
            font-size: 8.5px; 
            font-weight: 700; 
            color: #cbd5e0; 
            line-height: 1; 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
            max-width: calc(100% - 16px); 
            letter-spacing: -.01em; 
            margin-top: 2px; 
            margin-left: 16px;
        }
        .puerto .telefono.vacio { color: #475569; font-weight: 500; }

        .puerto .chip-check { 
            position: absolute; 
            top: 4px; 
            right: 4px; 
            width: 12px; 
            height: 12px; 
            cursor: pointer; 
            accent-color: #3b82f6; 
            margin: 0; 
            z-index: 2; 
        }

        .puerto.seleccionado { 
            border-color: #3b82f6; 
            border-width: 2px; 
            box-shadow: 
                inset 0 1px 1px rgba(255,255,255,0.05), 
                inset 0 -2px 4px rgba(0,0,0,0.4),
                0 0 0 2px rgba(59,130,246,.3); 
        }

        /* ═══ PUERTOS DE RED (RJ45) ═══ */
        .red-panel {
            display: flex;
            gap: 16px;
            background: #181b20;
            border: 1px solid #2d323b;
            border-radius: 4px;
            padding: 12px 16px;
            margin-top: 12px;
            align-items: center;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.5);
        }
        .red-panel-titulo {
            font-size: 10px;
            font-weight: 700;
            color: #718096;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-right: 16px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .rj45-port {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        
        .rj45-conector {
            width: 24px;
            height: 18px;
            background: #333842;
            border: 2px solid #1f232a;
            border-radius: 2px;
            position: relative;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.8);
            /* Simula la forma del conector RJ45 */
        }
        .rj45-conector::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            transform: translateX(-50%);
            width: 10px;
            height: 4px;
            background: #1f232a;
            border-radius: 1px;
        }

        .rj45-leds {
            display: flex;
            gap: 4px;
            position: absolute;
            top: 2px;
            right: 2px;
            transform: scale(0.6);
            transform-origin: top right;
        }
        .rj45-leds span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #111317;
            border: 1px solid #000;
        }
        .rj45-leds span.verde { background: #4ade80; box-shadow: 0 0 8px #22c55e; }
        .rj45-leds span.naranja { background: #fbbf24; box-shadow: 0 0 8px #f59e0b; animation: pulse-led-orange 2s infinite; }

        .rj45-label {
            font-family: Consolas, monospace;
            font-size: 9px;
            font-weight: 700;
            color: #a0aec0;
        }

        /* Botón de Reset Simulado */
        .rst-btn {
            width: 18px;
            height: 18px;
            background: #2d3748;
            border: 2px solid #1a202c;
            border-radius: 50%;
            box-shadow: inset 0 2px 4px rgba(255,255,255,0.1), inset 0 -2px 4px rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #4a5568;
            font-size: 8px;
            position: relative;
        }
        .rst-btn::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            right: 2px;
            bottom: 2px;
            border-radius: 50%;
            background: linear-gradient(180deg, #4a5568, #2d3748);
            border: 1px solid #1a202c;
        }

        .gateway-stats { padding: 12px 20px; background: #1a1c23; border-top: 1px solid #2d323b; display: flex; gap: 20px; flex-wrap: wrap; align-items: center; font-size: 11px; box-shadow: inset 0 1px 0 rgba(255,255,255,0.05); }
        .gw-stat { display: flex; align-items: center; gap: 6px; color: #a0aec0; font-weight: 700; }
        .gw-stat strong { color: #e2e8f0; font-family: Consolas, monospace; font-size: 13px; font-weight: 700; }
        .gw-stat.ok strong { color: #68d391; }
        .gw-stat.warn strong { color: #f6e05e; }
        .gw-stat.err strong { color: #fc8181; }
        .gw-stat i { font-size: 11px; color: #718096; }

        .gateway-actions { padding: 12px 20px 16px; background: #1a1c23; display: flex; gap: 8px; flex-wrap: wrap; align-items: center; border-top: 1px solid #2d323b; }
        .btn-accion { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border: 1px solid #4a5568; background: #2d3748; border-radius: 4px; font-size: 11px; font-weight: 700; color: #e2e8f0; cursor: pointer; transition: all .15s; font-family: "Segoe UI", Arial, sans-serif; box-shadow: 0 1px 2px rgba(0,0,0,0.3); }
        .btn-accion:hover { background: #4a5568; border-color: #718096; box-shadow: 0 2px 4px rgba(0,0,0,0.4); }
        .btn-accion.primary { background: #2563eb; color: #fff; border-color: #1d4ed8; }
        .btn-accion.primary:hover { background: #3b82f6; }
        .btn-accion i { font-size: 11px; }
        .btn-accion.espaciado { margin-left: auto; }

        .rango-selector { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px 5px 12px; border: 1px solid #4a5568; border-radius: 4px; background: #2d3748; font-size: 11px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.5); }
        .rango-selector label { color: #a0aec0; font-weight: 700; text-transform: uppercase; font-size: 10px; letter-spacing: .05em; }
        .rango-selector select { padding: 5px 8px; border: 1px solid #4a5568; border-radius: 3px; font-family: Consolas, monospace; font-size: 11px; color: #e2e8f0; background: #1a202c; }
        .rango-selector select:focus { outline: none; border-color: #3b82f6; }

        .sticky-footer { position: fixed; bottom: 0; left: var(--sb-w, 240px); right: 0; background: #1a1c23; border-top: 1px solid #2d323b; padding: 10px 24px; display: flex; justify-content: space-between; align-items: center; gap: 12px; z-index: 90; box-shadow: 0 -2px 8px rgba(0,0,0,0.5); transition: left .25s; }
        body.sidebar-collapsed .sticky-footer { left: var(--sb-w-collapsed, 60px); }
        body.sidebar-hidden .sticky-footer { left: 0; }
        @media (max-width: 1024px) { .sticky-footer { left: 0 !important; } }
        .sticky-footer .resumen { font-size: 11.5px; font-weight: 600; color: #a0aec0; }
        .sticky-footer .resumen strong { color: #fff; font-family: Consolas, monospace; font-size: 13px; font-weight: 700; }

        .scan-overlay { position: fixed; inset: 0; background: rgba(0,0,0,.7); z-index: 9999; display: none; justify-content: center; align-items: center; }
        .scan-overlay.active { display: flex; }
        .scan-box { background: #1a1c23; border: 1px solid #2d323b; border-radius: 12px; padding: 24px 32px; text-align: center; min-width: 300px; box-shadow: 0 20px 60px rgba(0,0,0,.8); }
        .scan-box .spinner { width: 40px; height: 40px; border: 3px solid #2d323b; border-top-color: #3b82f6; border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 12px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .scan-box .titulo { font-size: 13px; font-weight: 700; color: #fff; margin-bottom: 6px; }
        .scan-box .sub { font-size: 11px; color: #718096; font-family: Consolas, monospace; }
        .scan-box .barra { width: 100%; height: 6px; background: #2d323b; border-radius: 20px; margin-top: 12px; overflow: hidden; }
        .scan-box .barra > div { height: 100%; background: #3b82f6; border-radius: 20px; transition: width .25s; width: 0%; }

        .leyenda { display: flex; gap: 14px; flex-wrap: wrap; padding: 10px 16px; background: #1a1c23; border: 1px solid #2d323b; border-radius: 7px; font-size: 10.5px; color: #a0aec0; margin-bottom: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.3); }
        .leyenda-item { display: flex; align-items: center; gap: 5px; font-weight: 600; }
        .leyenda-item .dot { width: 10px; height: 10px; border-radius: 50%; border: 1px solid rgba(0,0,0,.5); }
        .leyenda-item .dot.listo          { background: #4ade80; box-shadow: 0 0 8px #22c55e; }
        .leyenda-item .dot.no_disponible  { background: #f87171; box-shadow: 0 0 8px #ef4444; }
        .leyenda-item .dot.desconocido    { background: #fbbf24; box-shadow: 0 0 8px #f59e0b; }
        .leyenda-item .dot.vacio          { background: #111317; box-shadow: inset 0 -1px 2px rgba(0,0,0,0.8); }
    </style>
</head>
<body class="has-cobrosec-sidebar">

<?php require_once 'menu.php'; ?>

<div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;padding-bottom:80px;">

    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas fa-broadcast-tower"></i></div>
        <div>
            <h1>Puertos GSM</h1>
            <p>COBROSEC · Gestión de puertos OpenVox (<?= count($GATEWAYS) ?> gateways)</p>
        </div>
        <div style="margin-left:auto;display:flex;gap:6px">
            <a href="index.php" class="btn-accion"><i class="fas fa-arrow-left"></i> Volver</a>
        </div>
    </div>

    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipo_mensaje === 'error' ? 'error' : ($tipo_mensaje === 'exito' ? 'exito' : 'info') ?>">
            <i class="fas fa-<?= $tipo_mensaje === 'error' ? 'exclamation-circle' : 'check-circle' ?>"></i>
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <div class="leyenda">
        <span class="leyenda-item"><span class="dot listo"></span> Listo / Activo</span>
        <span class="leyenda-item"><span class="dot desconocido"></span> Desconocido / Dañado</span>
        <span class="leyenda-item"><span class="dot no_disponible"></span> Sin SIM / No disponible</span>
        <span class="leyenda-item"><span class="dot vacio"></span> Apagado / Sin configurar</span>
        <span style="margin-left:auto;color:#718096;font-weight:500">
            <i class="fas fa-info-circle"></i> Click en el header para expandir/colapsar
        </span>
    </div>

    <?php foreach ($GATEWAYS as $gw):
        $gw_id = (int)$gw['id'];
        $gw_activo = (int)($gw['activo'] ?? 1);
        $estado = gateway_estado($gw);
        $clase_header = !$gw_activo ? 'inactivo' : ($estado['ok'] ? '' : 'offline');
        $clase_card = !$gw_activo ? 'gw-inactivo' : '';

        $config_gw = $config_por_gateway[$gw_id] ?? [];

        // Stats por gateway
        $gw_stats = ['activos' => 0, 'listos' => 0, 'sin_sim' => 0, 'desconocido' => 0, 'total' => 0];
        for ($i = 1; $i <= 40; $i++) {
            $gw_stats['total']++;
            $p = $config_gw[$i] ?? null;
            if ($p && ($p['activo'] ?? 0) == 1) $gw_stats['activos']++;
            if ($p) {
                $est = $p['estado'] ?? 'desconocido';
                if ($est === 'listo') $gw_stats['listos']++;
                elseif ($est === 'sin_sim' || $est === 'no_disponible') $gw_stats['sin_sim']++;
                elseif ($est === 'desconocido') $gw_stats['desconocido']++;
            }
        }

        $bloques = [
            ['titulo' => 'Bloque 1 · Puertos 1 - 12',  'puertos' => [12,11,10,9,  8,7,6,5,  4,3,2,1,   ], 'full' => false],
            ['titulo' => 'Bloque 2 · Puertos 13 - 24', 'puertos' => [28,27,26,25, 24,23,22,21,  20,19,18,17, 16,15,14,13], 'full' => false],
            ['titulo' => 'Bloque 3 · Puertos 25 - 40', 'puertos' => [40,39,38,37, 36,35,34,33, 32,31,30,29], 'full' => true],
        ];
    ?>
    <div class="gateway-card <?= $clase_card ?>" data-gateway-id="<?= $gw_id ?>">

        <div class="gateway-header <?= $clase_header ?>" onclick="toggleGatewayCard(this)">
            <div>
                <div class="gateway-title">
                    <i class="fas fa-server"></i>
                    <?= htmlspecialchars($gw['nombre']) ?> · <?= htmlspecialchars($gw['modelo'] ?? 'OpenVox') ?>
                    <span class="gateway-summary">
                        <span class="sm-ok">● <?= $gw_stats['listos'] ?> listos</span>
                        <span class="sm-sep">|</span>
                        <span class="sm-err">● <?= $gw_stats['sin_sim'] ?> no disp.</span>
                        <span class="sm-sep">|</span>
                        <span class="sm-warn">● <?= $gw_stats['desconocido'] ?> desc.</span>
                    </span>
                </div>
                <div class="gateway-info">
                    <span><i class="fas fa-map-marker-alt"></i> <code><?= htmlspecialchars($gw['ip']) ?>:<?= (int)$gw['puerto'] ?></code></span>
                    <span><i class="fas fa-link"></i> Túnel <code><?= htmlspecialchars($gw['tunel']) ?></code></span>
                    <span><i class="fas fa-user"></i> <code><?= htmlspecialchars($gw['usuario_api']) ?></code></span>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <div class="gateway-status <?= $clase_header ?>">
                    <span class="dot"></span>
                    <?= !$gw_activo ? 'Inactivo' : htmlspecialchars($estado['msg']) ?>
                </div>
                <button class="btn-toggle-gw <?= $gw_activo ? 'activo' : 'inactivo' ?>"
                        onclick="event.stopPropagation(); toggleGateway(<?= $gw_id ?>, <?= $gw_activo ?>)">
                    <i class="fas fa-<?= $gw_activo ? 'toggle-on' : 'toggle-off' ?>"></i>
                    <?= $gw_activo ? 'Desactivar' : 'Activar' ?>
                </button>
                <div class="gateway-toggle-icon">
                    <i class="fas fa-chevron-down"></i>
                </div>
            </div>
        </div>

        <div class="gateway-body">
            <div class="bloques-grid">
                <?php foreach ($bloques as $bl):
                    $orden = $bl['puertos'];
                    $cantidad = count($orden);
                ?>
                <div class="bloque <?= $bl['full'] ? 'bloque-full' : '' ?>">
                    <div class="bloque-header">
                        <div class="titulo">
                            <i class="fas fa-microchip"></i> <?= htmlspecialchars($bl['titulo']) ?>
                        </div>
                        <div class="contador"><?= $cantidad ?> puertos</div>
                    </div>
                    <div class="bloque-body">
                        <?php foreach ($orden as $i):
                            $p = $config_gw[$i] ?? null;
                            $activo = $p ? (int)$p['activo'] : 0;
                            $est = $p['estado'] ?? 'vacio';
                            $clase_estado = 'estado-' . $est;
                            $clase_sel = $activo ? 'seleccionado' : '';
                            $real = puertoRealOpenVox($i);
                            $tel = $p['numero'] ?? null;

                            $titulo_est = [
                                'listo'         => 'Listo',
                                'sin_sim'       => 'Sin SIM',
                                'no_disponible' => 'No disponible',
                                'desconocido'   => 'Desconocido',
                                'vacio'         => 'Apagado'
                            ][$est] ?? 'Apagado';
                            $titulo_full = "GW{$gw_id} · API {$i} → {$real} · {$titulo_est}";
                            if (!empty($tel)) $titulo_full .= " · 📞 {$tel}";
                        ?>
                        <div class="puerto <?= $clase_estado ?> <?= $clase_sel ?>"
                             data-puerto="<?= $i ?>"
                             data-gateway="<?= $gw_id ?>"
                             data-estado="<?= $est ?>"
                             data-activo="<?= $activo ?>"
                             title="<?= htmlspecialchars($titulo_full) ?>"
                             onclick="togglePuerto(this, event)">
                            <input type="checkbox"
                                   class="chip-check"
                                   data-puerto="<?= $i ?>"
                                   data-gateway="<?= $gw_id ?>"
                                   <?= $activo ? 'checked' : '' ?>
                                   onclick="event.stopPropagation(); togglePuerto(this.parentNode, event, true)">
                            
                            <!-- LED Redondo Realista -->
                            <span class="led"></span>
                            
                            <span class="num"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></span>
                            <span class="real"><?= $real ?></span>
                            <?php if (!empty($tel)): ?>
                                <span class="telefono"><?= htmlspecialchars($tel) ?></span>
                            <?php else: ?>
                                <span class="telefono vacio">—</span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Panel de Puertos de Red (RJ45) y RST -->
            <div class="red-panel">
                <div class="red-panel-titulo">
                    <i class="fas fa-network-wired"></i> Red
                </div>
                
                <!-- Puerto ETH0 -->
                <div class="rj45-port">
                    <div class="rj45-conector">
                        <div class="rj45-leds">
                            <span class="verde"></span>
                            <span class="naranja"></span>
                        </div>
                    </div>
                    <div class="rj45-label">ETH0</div>
                </div>

                <!-- Puerto ETH1 -->
                <div class="rj45-port">
                    <div class="rj45-conector">
                        <div class="rj45-leds">
                            <span class="verde"></span>
                            <span></span>
                        </div>
                    </div>
                    <div class="rj45-label">ETH1</div>
                </div>

                <!-- Botón RST -->
                <div class="rj45-port" style="margin-left: auto;">
                    <div class="rst-btn" title="Reiniciar Dispositivo">
                        <i class="fas fa-power-off" style="opacity: 0.5;"></i>
                    </div>
                    <div class="rj45-label" style="color: #ef4444; font-size: 8px;">RST</div>
                </div>
            </div>
        </div>

        <div class="gateway-stats">
            <span class="gw-stat ok"><i class="fas fa-plug"></i> Activos: <strong data-stat-activos="<?= $gw_id ?>"><?= $gw_stats['activos'] ?></strong></span>
            <span class="gw-stat ok"><i class="fas fa-check-circle"></i> Listos: <strong data-stat-listos="<?= $gw_id ?>"><?= $gw_stats['listos'] ?></strong></span>
            <span class="gw-stat err"><i class="fas fa-sim-card"></i> No disp.: <strong data-stat-sin-sim="<?= $gw_id ?>"><?= $gw_stats['sin_sim'] ?></strong></span>
            <span class="gw-stat warn"><i class="fas fa-question-circle"></i> Desconocidos: <strong data-stat-desc="<?= $gw_id ?>"><?= $gw_stats['desconocido'] ?></strong></span>
            <span class="gw-stat" style="margin-left:auto"><i class="fas fa-microchip"></i> Total: <strong><?= $gw_stats['total'] ?></strong></span>
        </div>

        <div class="gateway-actions">
            <div class="rango-selector">
                <label>Rango</label>
                <select id="rango-<?= $gw_id ?>">
                    <option value="todos">Todos</option>
                    <option value="1-12">1-12</option>
                    <option value="13-24">13-24</option>
                    <option value="25-40">25-40</option>
                </select>
            </div>
            <button class="btn-accion primary" onclick="escanear(<?= $gw_id ?>)"><i class="fas fa-search"></i> Escanear</button>
            <button class="btn-accion" onclick="marcarSoloListos(<?= $gw_id ?>)"><i class="fas fa-check"></i> Solo listos</button>
            <button class="btn-accion" onclick="desmarcarTodos(<?= $gw_id ?>)"><i class="fas fa-times"></i> Ninguno</button>
            <button class="btn-accion" onclick="limpiarTodo(<?= $gw_id ?>)"><i class="fas fa-broom"></i> Limpiar</button>
            <button class="btn-accion espaciado" onclick="guardarConfiguracion(<?= $gw_id ?>)" style="background:#276749;color:#fff;border-color:#22543d">
                <i class="fas fa-save"></i> Guardar GW<?= $gw_id ?>
            </button>
        </div>
    </div>
    <?php endforeach; ?>

    <?php if (empty($GATEWAYS)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            No hay gateways configurados. Agregá filas a la tabla <code>gateways</code>.
        </div>
    <?php endif; ?>

</div>

<div class="sticky-footer">
    <div class="resumen">
        Puertos activos seleccionados: <strong id="total-activos"><?= $stats_global['activos'] ?></strong>
        <span style="opacity:.5">·</span>
        <span style="color:#718096">Listos en red: <strong style="color:#68d391"><?= $stats_global['listos'] ?></strong></span>
    </div>
    <button class="btn-accion primary" onclick="guardarConfiguracion(0)">
        <i class="fas fa-save"></i> Guardar todo
    </button>
</div>

<div class="scan-overlay" id="scanOverlay">
    <div class="scan-box">
        <div class="spinner"></div>
        <div class="titulo">Escaneando puertos...</div>
        <div class="sub" id="scanProgreso">0 de 0</div>
        <div class="barra"><div id="scanBarra"></div></div>
    </div>
</div>

<script>
const LOTES = 4;

// ═══════════════════════════════════════════════════════════
// COLAPSAR / EXPANDIR GATEWAY CARD
// ═══════════════════════════════════════════════════════════
function toggleGatewayCard(headerEl) {
    const card = headerEl.closest('.gateway-card');
    if (!card) return;
    card.classList.toggle('collapsed');

    const gwId = card.dataset.gatewayId;
    if (gwId) {
        const key = 'gwCollapsed_' + gwId;
        try {
            if (card.classList.contains('collapsed')) {
                localStorage.setItem(key, '1');
            } else {
                localStorage.removeItem(key);
            }
        } catch(e) {}
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.gateway-card').forEach(card => {
        const gwId = card.dataset.gatewayId;
        if (!gwId) return;
        try {
            if (localStorage.getItem('gwCollapsed_' + gwId) === '1') {
                card.classList.add('collapsed');
            }
        } catch(e) {}
    });
});

// ═══════════════════════════════════════════════════════════
// TOGGLE GATEWAY (activar/desactivar)
// ═══════════════════════════════════════════════════════════
async function toggleGateway(gwId, estadoActual) {
    const accion = estadoActual == 1 ? 'desactivar' : 'activar';
    if (!confirm('¿' + (accion === 'activar' ? 'Activar' : 'Desactivar') + ' el Gateway ' + gwId + '?')) return;

    try {
        const formData = new FormData();
        formData.append('accion', 'toggle');
        formData.append('id', gwId);

        const r = await fetch('api_gateway.php', { method: 'POST', body: formData });
        const data = await r.json();

        if (data.success) {
            mostrarToast(data.mensaje, 'ok');
            setTimeout(() => location.reload(), 700);
        } else {
            mostrarToast('❌ ' + (data.error || 'Error'), 'err');
        }
    } catch (e) {
        console.error(e);
        mostrarToast('❌ Error de red', 'err');
    }
}

// ═══════════════════════════════════════════════════════════
// TOGGLE PUERTO
// ═══════════════════════════════════════════════════════════
function togglePuerto(el, event, desdeCheckbox) {
    if (event) event.stopPropagation();
    const estado = el.dataset.estado;
    if (estado === 'vacio') {
        mostrarToast('Este puerto está vacío. Escanéalo primero.', 'warn');
        return;
    }
    const checkbox = el.querySelector('.chip-check');
    const estabaActivo = el.classList.contains('seleccionado');
    if (estabaActivo) {
        el.classList.remove('seleccionado');
        checkbox.checked = false;
        el.dataset.activo = '0';
    } else {
        el.classList.add('seleccionado');
        checkbox.checked = true;
        el.dataset.activo = '1';
    }
    actualizarContadores();
}

// ═══════════════════════════════════════════════════════════
// CONTADORES
// ═══════════════════════════════════════════════════════════
function actualizarContadores() {
    let totalGlobal = 0;
    document.querySelectorAll('.puerto.seleccionado').forEach(p => totalGlobal++);
    document.getElementById('total-activos').textContent = totalGlobal;

    document.querySelectorAll('.gateway-card').forEach(card => {
        const gwId = card.dataset.gatewayId;
        const activos = card.querySelectorAll('.puerto.seleccionado').length;
        const listos  = card.querySelectorAll('.puerto.estado-listo').length;
        const sinSim  = card.querySelectorAll('.puerto.estado-sin_sim, .puerto.estado-no_disponible').length;
        const desc    = card.querySelectorAll('.puerto.estado-desconocido').length;

        const sAct = card.querySelector('[data-stat-activos="' + gwId + '"]');
        const sLis = card.querySelector('[data-stat-listos="' + gwId + '"]');
        const sSS  = card.querySelector('[data-stat-sin-sim="' + gwId + '"]');
        const sDe  = card.querySelector('[data-stat-desc="' + gwId + '"]');

        if (sAct) sAct.textContent = activos;
        if (sLis) sLis.textContent = listos;
        if (sSS)  sSS.textContent  = sinSim;
        if (sDe)  sDe.textContent  = desc;

        const summary = card.querySelector('.gateway-summary');
        if (summary) {
            summary.innerHTML =
                '<span class="sm-ok">● ' + listos + ' listos</span>' +
                '<span class="sm-sep">|</span>' +
                '<span class="sm-err">● ' + sinSim + ' no disp.</span>' +
                '<span class="sm-sep">|</span>' +
                '<span class="sm-warn">● ' + desc + ' desc.</span>';
        }
    });
}

// ═══════════════════════════════════════════════════════════
// ACCIONES POR GATEWAY
// ═══════════════════════════════════════════════════════════
function marcarSoloListos(gwId) {
    const card = document.querySelector('.gateway-card[data-gateway-id="' + gwId + '"]');
    if (!card) return;
    card.querySelectorAll('.puerto').forEach(p => {
        const estado = p.dataset.estado;
        const checkbox = p.querySelector('.chip-check');
        if (estado === 'listo') {
            p.classList.add('seleccionado');
            checkbox.checked = true;
            p.dataset.activo = '1';
        } else {
            p.classList.remove('seleccionado');
            checkbox.checked = false;
            p.dataset.activo = '0';
        }
    });
    actualizarContadores();
    mostrarToast('Marcados solo puertos listos en GW' + gwId, 'ok');
}

function desmarcarTodos(gwId) {
    const card = document.querySelector('.gateway-card[data-gateway-id="' + gwId + '"]');
    if (!card) return;
    card.querySelectorAll('.puerto').forEach(p => {
        p.classList.remove('seleccionado');
        p.querySelector('.chip-check').checked = false;
        p.dataset.activo = '0';
    });
    actualizarContadores();
}

function limpiarTodo(gwId) {
    if (!confirm('¿Limpiar todos los estados del Gateway ' + gwId + '?')) return;
    const card = document.querySelector('.gateway-card[data-gateway-id="' + gwId + '"]');
    if (!card) return;
    card.querySelectorAll('.puerto').forEach(p => {
        p.className = 'puerto estado-vacio';
        p.dataset.estado = 'vacio';
        p.dataset.activo = '0';
        p.querySelector('.chip-check').checked = false;
    });
    actualizarContadores();
}

// ═══════════════════════════════════════════════════════════
// ESCANEO
// ═══════════════════════════════════════════════════════════
async function escanear(gwId) {
    const sel = document.getElementById('rango-' + gwId);
    const rango = sel.value;
    let desde, hasta;
    if (rango === 'todos') { desde = 1; hasta = 40; }
    else { const p = rango.split('-').map(Number); desde = p[0]; hasta = p[1]; }
    if (!desde || !hasta || hasta < desde) { mostrarToast('Rango inválido', 'err'); return; }

    const overlay  = document.getElementById('scanOverlay');
    const progreso = document.getElementById('scanProgreso');
    const barra    = document.getElementById('scanBarra');
    overlay.classList.add('active');

    const card = document.querySelector('.gateway-card[data-gateway-id="' + gwId + '"]');
    if (!card) return;

    for (let i = desde; i <= hasta; i++) {
        const el = card.querySelector('.puerto[data-puerto="' + i + '"]');
        if (el) el.className = 'puerto estado-escaneando';
    }

    const totalRango = hasta - desde + 1;
    let hechos = 0, totalListos = 0, totalMarcados = 0, totalDesmarcados = 0;

    progreso.textContent = '0 de ' + totalRango;
    barra.style.width = '0%';

    for (let lote_ini = desde; lote_ini <= hasta; lote_ini += LOTES) {
        const lote_fin = Math.min(lote_ini + LOTES - 1, hasta);
        try {
            const url = 'api_puertos.php?accion=escanear&desde=' + lote_ini + '&hasta=' + lote_fin + '&gateway=' + gwId;
            const r = await fetch(url);
            const data = await r.json();
            (data.puertos || []).forEach(item => {
                const el = card.querySelector('.puerto[data-puerto="' + item.puerto + '"]');
                if (!el) return;
                const estabaActivo = el.dataset.activo === '1';
                aplicarEstado(el, item.estado);
                if (item.estado === 'listo') totalListos++;
                if (item.estado === 'listo' && !estabaActivo) totalMarcados++;
                if (item.estado !== 'listo' && estabaActivo) totalDesmarcados++;
            });
            hechos += (lote_fin - lote_ini + 1);
            progreso.textContent = hechos + ' de ' + totalRango;
            barra.style.width = (hechos / totalRango * 100) + '%';
        } catch (e) {
            console.error('Error en lote', lote_ini, lote_fin, e);
            for (let i = lote_ini; i <= lote_fin; i++) {
                const el = card.querySelector('.puerto[data-puerto="' + i + '"]');
                if (el) aplicarEstado(el, 'desconocido');
            }
            hechos += (lote_fin - lote_ini + 1);
            progreso.textContent = hechos + ' de ' + totalRango;
            barra.style.width = (hechos / totalRango * 100) + '%';
        }
        await new Promise(res => setTimeout(res, 250));
    }

    actualizarContadores();
    setTimeout(() => {
        overlay.classList.remove('active');
        mostrarToast('✅ GW' + gwId + ' · ' + totalRango + ' puertos · ' + totalListos + ' listos · ↑' + totalMarcados + ' · ↓' + totalDesmarcados, 'ok');
    }, 400);
}

function aplicarEstado(el, estado) {
    if (estado !== 'listo' && estado !== 'sin_sim' && estado !== 'no_disponible' && estado !== 'desconocido' && estado !== 'vacio') {
        estado = 'desconocido';
    }
    if (estado === 'listo')                                              el.className = 'puerto estado-listo';
    else if (estado === 'sin_sim' || estado === 'no_disponible')         el.className = 'puerto estado-no_disponible';
    else if (estado === 'desconocido')                                   el.className = 'puerto estado-desconocido';
    else                                                                 el.className = 'puerto estado-vacio';

    el.dataset.estado = estado;
    const checkbox = el.querySelector('.chip-check');
    const titulo = {
        listo: 'Listo',
        sin_sim: 'Sin SIM',
        no_disponible: 'No disponible',
        desconocido: 'Desconocido',
        vacio: 'Apagado'
    }[estado] || 'Apagado';
    el.title = 'API ' + el.dataset.puerto + ' · ' + titulo;

    if (estado === 'listo') {
        el.classList.add('seleccionado');
        el.dataset.activo = '1';
        if (checkbox) checkbox.checked = true;
    } else {
        el.classList.remove('seleccionado');
        el.dataset.activo = '0';
        if (checkbox) checkbox.checked = false;
    }
}

// ═══════════════════════════════════════════════════════════
// GUARDAR
// ═══════════════════════════════════════════════════════════
async function guardarConfiguracion(gwId) {
    const seleccionados = [];
    if (gwId === 0) {
        document.querySelectorAll('.puerto.seleccionado').forEach(p => {
            seleccionados.push({ puerto: parseInt(p.dataset.puerto), gateway: parseInt(p.dataset.gateway) });
        });
    } else {
        const card = document.querySelector('.gateway-card[data-gateway-id="' + gwId + '"]');
        if (!card) return;
        card.querySelectorAll('.puerto.seleccionado').forEach(p => {
            seleccionados.push({ puerto: parseInt(p.dataset.puerto), gateway: gwId });
        });
    }

    try {
        const r = await fetch('api_puertos.php?accion=guardar', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ puertos: seleccionados })
        });
        const data = await r.json();
        if (data.success) mostrarToast('✅ Configuración guardada (' + (data.activos || seleccionados.length) + ' activos)', 'ok');
        else mostrarToast('❌ ' + (data.error || 'Error al guardar'), 'err');
    } catch (e) {
        console.error(e);
        mostrarToast('❌ Error de red', 'err');
    }
}

// ═══════════════════════════════════════════════════════════
// TOAST
// ═══════════════════════════════════════════════════════════
function mostrarToast(msg, tipo) {
    let t = document.getElementById('toast-global');
    if (!t) {
        t = document.createElement('div');
        t.id = 'toast-global';
        t.style.cssText = 'position:fixed;top:20px;right:20px;padding:11px 16px;border-radius:8px;color:#fff;font-weight:600;font-size:12px;z-index:99999;box-shadow:0 6px 20px rgba(0,0,0,.2);transition:.25s;opacity:0;transform:translateY(-10px);max-width:380px';
        document.body.appendChild(t);
    }
    t.textContent = msg;
    t.style.background = tipo === 'err' ? '#a64d55' : (tipo === 'warn' ? '#c58b1a' : '#50715e');
    t.style.opacity = '1';
    t.style.transform = 'translateY(0)';
    clearTimeout(t._timer);
    t._timer = setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateY(-10px)'; }, 3500);
}
</script>

</body>
</html>