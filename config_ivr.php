<?php
/**
 * COBROSEC · Módulo IVR · Configuración base
 * v3.1: Multi-gateway + IVR sin requerir activo=1
 */

// ⚠ Capturar errores fatales como JSON (útil para debug)
register_shutdown_function(function() {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (!headers_sent()) header('Content-Type: application/json; charset=utf-8', true, 500);
        echo json_encode([
            'ok' => false,
            'msg' => 'FATAL: ' . $err['message'],
            'file' => basename($err['file']),
            'line' => $err['line']
        ]);
    }
});

function ivr_db(): PDO {
    static $conn = null;
    if ($conn === null) {
        try {
            $conn = new PDO(
                'mysql:host=localhost;dbname=cobrosec_sistema_mensajes;charset=utf8mb4',
                'cobrosec_admin',
                'Cobros*001',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            $conn->exec("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
        } catch (PDOException $e) {
            die(json_encode(['ok' => false, 'msg' => 'Error BD: ' . $e->getMessage()]));
        }
    }
    return $conn;
}

date_default_timezone_set('America/Guayaquil');

define('IVR_MULTIPLICADOR_DEFAULT', 1000);
define('IVR_PUERTOS_NUMERO_DEFAULT', 0);
define('IVR_GATEWAY_DEFAULT', 1);

// ============================================================
// HELPERS SEMANA
// ============================================================
function ivr_semana_actual(): array {
    $hoy = new DateTime('now');
    return [
        'anio'   => (int)$hoy->format('o'),
        'semana' => (int)$hoy->format('W'),
        'inicio' => (clone $hoy)->modify('monday this week')->format('Y-m-d'),
        'fin'    => (clone $hoy)->modify('sunday this week')->format('Y-m-d'),
    ];
}

function ivr_rango_semana(int $anio, int $semana): array {
    $dto = new DateTime();
    $dto->setISODate($anio, $semana, 1);
    $inicio = $dto->format('Y-m-d');
    $dto->modify('+6 days');
    return ['inicio' => $inicio, 'fin' => $dto->format('Y-m-d')];
}

function ivr_dias_semana(string $inicio): array {
    $dias = [];
    $dto = new DateTime($inicio);
    for ($i = 0; $i < 7; $i++) {
        $dias[] = [
            'fecha'   => $dto->format('Y-m-d'),
            'dia_iso' => (int)$dto->format('N'),
            'nombre'  => ['', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'][(int)$dto->format('N')],
            'num_dia' => (int)$dto->format('j'),
            'mes'     => ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'][(int)$dto->format('n')],
        ];
        $dto->modify('+1 day');
    }
    return $dias;
}

// ============================================================
// CONFIG (por gateway)
// ============================================================
function ivr_config_all(int $gateway_id = 1): array {
    $pdo = ivr_db();
    $st = $pdo->prepare("SELECT clave, valor FROM planificacion_config WHERE gateway_id = ?");
    $st->execute([$gateway_id]);
    $rows = $st->fetchAll();
    $cfg = [];
    foreach ($rows as $r) $cfg[$r['clave']] = $r['valor'];
    return $cfg;
}

function ivr_config_set(string $clave, $valor, int $gateway_id = 1): void {
    $pdo = ivr_db();
    $st = $pdo->prepare(
        "INSERT INTO planificacion_config (gateway_id, clave, valor) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE valor = VALUES(valor)"
    );
    $st->execute([$gateway_id, $clave, (string)$valor]);
}

// ============================================================
// BLOQUEO
// ============================================================
function ivr_semana_bloqueada(int $gateway_id = 1): bool {
    $cfg = ivr_config_all($gateway_id);
    return (int)($cfg['semana_bloqueada'] ?? 0) === 1;
}
function ivr_set_bloqueo_semana(int $valor, int $gateway_id = 1): void {
    ivr_config_set('semana_bloqueada', $valor === 1 ? 1 : 0, $gateway_id);
}

// ============================================================
// PUERTOS DISPONIBLES (por gateway)
// ============================================================
function ivr_get_puertos_disponibles(int $gateway_id = 1): array {
    $pdo = ivr_db();
    try {
        $st = $pdo->prepare(
            "SELECT puerto, estado, activo
               FROM puertos_config
              WHERE estado = 'listo' AND gateway_id = ?
              ORDER BY puerto ASC"
        );
        $st->execute([$gateway_id]);
        return $st->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

// ============================================================
// CAPACIDAD GLOBAL
// ============================================================
function ivr_get_puertos_numero(int $gateway_id = 1): int {
    $cfg = ivr_config_all($gateway_id);
    $n = (int)($cfg['puertos_numero_ivr'] ?? IVR_PUERTOS_NUMERO_DEFAULT);
    return $n >= 0 ? $n : 0;
}
function ivr_set_puertos_numero(int $n, int $gateway_id = 1): void {
    ivr_config_set('puertos_numero_ivr', max(0, $n), $gateway_id);
}

function ivr_get_multiplicador(int $gateway_id = 1): int {
    $cfg = ivr_config_all($gateway_id);
    $n = (int)($cfg['multiplicador_ivr'] ?? IVR_MULTIPLICADOR_DEFAULT);
    return $n > 0 ? $n : IVR_MULTIPLICADOR_DEFAULT;
}
function ivr_set_multiplicador(int $n, int $gateway_id = 1): void {
    ivr_config_set('multiplicador_ivr', max(1, $n), $gateway_id);
}

function ivr_get_capacidad_global(int $gateway_id = 1): int {
    return ivr_get_puertos_numero($gateway_id) * ivr_get_multiplicador($gateway_id);
}

// ============================================================
// CAPACIDAD POR DÍA
// ============================================================
function ivr_get_capacidad_dia(string $fecha, int $gateway_id = 1): array {
    $pdo = ivr_db();
    try {
        $st = $pdo->prepare(
            "SELECT puertos, multiplicador, capacidad
               FROM ivr_capacidad_historica
              WHERE fecha = ? AND gateway_id = ? LIMIT 1"
        );
        $st->execute([$fecha, $gateway_id]);
        $row = $st->fetch();
        if ($row) {
            return [
                'puertos'       => (int)$row['puertos'],
                'multiplicador' => (int)$row['multiplicador'],
                'capacidad'     => (int)$row['capacidad'],
                'historico'     => true,
            ];
        }

        $cfg = ivr_config_all($gateway_id);
        if ((int)($cfg['dia_cerrado_' . $fecha] ?? 0) === 1) {
            $puertos = ivr_get_puertos_numero($gateway_id);
            $mult    = ivr_get_multiplicador($gateway_id);
            $cap     = $puertos * $mult;

            $ins = $pdo->prepare(
                "INSERT INTO ivr_capacidad_historica (gateway_id, fecha, puertos, multiplicador, capacidad)
                 VALUES (?, ?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE
                    puertos = VALUES(puertos),
                    multiplicador = VALUES(multiplicador),
                    capacidad = VALUES(capacidad)"
            );
            $ins->execute([$gateway_id, $fecha, $puertos, $mult, $cap]);

            return [
                'puertos'       => $puertos,
                'multiplicador' => $mult,
                'capacidad'     => $cap,
                'historico'     => true,
            ];
        }
    } catch (Exception $e) {}

    $puertos = ivr_get_puertos_numero($gateway_id);
    $mult    = ivr_get_multiplicador($gateway_id);
    return [
        'puertos'       => $puertos,
        'multiplicador' => $mult,
        'capacidad'     => $puertos * $mult,
        'historico'     => false,
    ];
}

function ivr_get_capacidad_semana(string $inicio, string $fin, int $gateway_id = 1): array {
    $dias = ivr_dias_semana($inicio);
    $out = [];
    foreach ($dias as $d) {
        $out[$d['fecha']] = ivr_get_capacidad_dia($d['fecha'], $gateway_id);
    }
    return $out;
}

function ivr_congelar_capacidad_dia(string $fecha, int $gateway_id = 1): void {
    $pdo = ivr_db();
    $puertos = ivr_get_puertos_numero($gateway_id);
    $mult    = ivr_get_multiplicador($gateway_id);
    $cap     = $puertos * $mult;

    $st = $pdo->prepare(
        "INSERT INTO ivr_capacidad_historica (gateway_id, fecha, puertos, multiplicador, capacidad)
         VALUES (?, ?, ?, ?, ?)
         ON DUPLICATE KEY UPDATE
            puertos = VALUES(puertos),
            multiplicador = VALUES(multiplicador),
            capacidad = VALUES(capacidad)"
    );
    $st->execute([$gateway_id, $fecha, $puertos, $mult, $cap]);
}

function ivr_descongelar_capacidad_dia(string $fecha, int $gateway_id = 1): void {
    $pdo = ivr_db();
    $st = $pdo->prepare("DELETE FROM ivr_capacidad_historica WHERE fecha = ? AND gateway_id = ?");
    $st->execute([$fecha, $gateway_id]);
}

// ============================================================
// CEDENTES
// ============================================================
function ivr_get_cedentes(): array {
    $pdo = ivr_db();
    return $pdo->query(
        "SELECT id, codigo, nombre, cupo_diario, activo
           FROM cedentes
          WHERE activo = 1
          ORDER BY id ASC"
    )->fetchAll();
}

// ============================================================
// PLANIFICACIÓN
// ============================================================
function ivr_get_planificacion_semana(string $inicio, string $fin, int $gateway_id = 1): array {
    $pdo = ivr_db();
    $st = $pdo->prepare(
        "SELECT id, fecha, cedente_codigo, cedente_tipo, meta_asignada, cargados
           FROM planificacion_diaria
          WHERE fecha BETWEEN ? AND ? AND gateway_id = ?"
    );
    $st->execute([$inicio, $fin, $gateway_id]);
    $out = [];
    foreach ($st->fetchAll() as $r) {
        $out[$r['cedente_codigo']][$r['fecha']] = $r;
    }
    return $out;
}

function ivr_normalizar_tipo(string $tipo): string {
    $t = strtoupper(trim($tipo));
    if ($t === 'T' || $t === 'TI') return 'TI';
    return 'RF';
}

function ivr_guardar_celda(string $fecha, string $codigo, string $tipo, int $cantidad, int $gateway_id = 1): void {
    $pdo = ivr_db();
    $tipo = ivr_normalizar_tipo($tipo);

    $st = $pdo->prepare("SELECT id FROM planificacion_diaria WHERE fecha = ? AND cedente_codigo = ? AND gateway_id = ? LIMIT 1");
    $st->execute([$fecha, $codigo, $gateway_id]);
    $id = $st->fetchColumn();

    if ($id) {
        $up = $pdo->prepare("UPDATE planificacion_diaria SET meta_asignada = ?, cedente_tipo = ? WHERE id = ?");
        $up->execute([$cantidad, $tipo, $id]);
    } else {
        $in = $pdo->prepare("INSERT INTO planificacion_diaria (fecha, cedente_codigo, cedente_tipo, meta_asignada, cargados, gateway_id) VALUES (?, ?, ?, ?, 0, ?)");
        $in->execute([$fecha, $codigo, $tipo, $cantidad, $gateway_id]);
    }
}

function ivr_guardar_real(string $fecha, string $codigo, string $tipo, int $cantidad, int $gateway_id = 1): void {
    $pdo = ivr_db();
    $tipo = ivr_normalizar_tipo($tipo);
    $cantidad = max(0, $cantidad);

    $st = $pdo->prepare("SELECT id FROM planificacion_diaria WHERE fecha = ? AND cedente_codigo = ? AND gateway_id = ? LIMIT 1");
    $st->execute([$fecha, $codigo, $gateway_id]);
    $id = $st->fetchColumn();

    if ($id) {
        $up = $pdo->prepare("UPDATE planificacion_diaria SET cargados = ? WHERE id = ?");
        $up->execute([$cantidad, $id]);
    } else if ($cantidad > 0) {
        $in = $pdo->prepare("INSERT INTO planificacion_diaria (fecha, cedente_codigo, cedente_tipo, meta_asignada, cargados, gateway_id) VALUES (?, ?, ?, 0, ?, ?)");
        $in->execute([$fecha, $codigo, $tipo, $cantidad, $gateway_id]);
    }
}

function ivr_cerrar_dia(string $fecha, int $gateway_id = 1): void {
    ivr_congelar_capacidad_dia($fecha, $gateway_id);
    ivr_config_set('dia_cerrado_' . $fecha, '1', $gateway_id);
}

function ivr_abrir_dia(string $fecha, int $gateway_id = 1): void {
    ivr_descongelar_capacidad_dia($fecha, $gateway_id);
    ivr_config_set('dia_cerrado_' . $fecha, '0', $gateway_id);
}

function ivr_dia_cerrado(string $fecha, int $gateway_id = 1): bool {
    $cfg = ivr_config_all($gateway_id);
    return (int)($cfg['dia_cerrado_' . $fecha] ?? 0) === 1;
}

function ivr_totales_semana(string $inicio, string $fin, int $gateway_id = 1): array {
    $pdo = ivr_db();
    $st = $pdo->prepare(
        "SELECT fecha, cedente_codigo, cedente_tipo, meta_asignada, cargados
           FROM planificacion_diaria
          WHERE fecha BETWEEN ? AND ? AND gateway_id = ?"
    );
    $st->execute([$inicio, $fin, $gateway_id]);

    $planPorDia = []; $realPorDia = [];
    $totalTiPlan = 0; $totalRfPlan = 0; $totalTiReal = 0; $totalRfReal = 0;

    foreach ($st->fetchAll() as $r) {
        $plan = (int)$r['meta_asignada'];
        $real = (int)$r['cargados'];
        $fec  = $r['fecha'];
        $tipo = ivr_normalizar_tipo($r['cedente_tipo']);

        $planPorDia[$fec] = ($planPorDia[$fec] ?? 0) + $plan;
        $realPorDia[$fec] = ($realPorDia[$fec] ?? 0) + $real;

        if ($tipo === 'TI') { $totalTiPlan += $plan; $totalTiReal += $real; }
        else                { $totalRfPlan += $plan; $totalRfReal += $real; }
    }

    return [
        'plan_por_dia'  => $planPorDia,
        'real_por_dia'  => $realPorDia,
        'total_plan'    => $totalTiPlan + $totalRfPlan,
        'total_real'    => $totalTiReal + $totalRfReal,
        'total_ti_plan' => $totalTiPlan,
        'total_rf_plan' => $totalRfPlan,
        'total_ti_real' => $totalTiReal,
        'total_rf_real' => $totalRfReal,
    ];
}

// ============================================================
// TIPO Y AUTORIZACIÓN
// ============================================================
function ivr_tipo_por_dia(int $diaIso, array $cfg): string {
    $diasTitulares = [1, 3, 5];
    if (!empty($cfg['dia_titular_default'])) {
        $partes = preg_split('/\s*,\s*/', trim((string)$cfg['dia_titular_default']));
        $parsed = [];
        foreach ($partes as $p) {
            $n = (int)$p;
            if ($n >= 1 && $n <= 7) $parsed[] = $n;
        }
        if (count($parsed) > 0) $diasTitulares = $parsed;
    }
    if ($diaIso === 6 || $diaIso === 7) return 'RF';
    return in_array($diaIso, $diasTitulares, true) ? 'TI' : 'RF';
}

function ivr_autoriza_dia(int $diaIso, array $cfg): bool {
    if ($diaIso === 6) return (int)($cfg['semana_actual_autoriza_sab'] ?? 0) === 1;
    if ($diaIso === 7) return (int)($cfg['semana_actual_autoriza_dom'] ?? 0) === 1;
    return true;
}

// ============================================================
// RESUMEN
// ============================================================
function ivr_resumen_semana(string $inicio, string $fin, int $anio, int $semana, int $gateway_id = 1): array {
    $pdo = ivr_db();
    $st = $pdo->prepare(
        "SELECT fecha, cedente_codigo, cedente_tipo, meta_asignada, cargados
           FROM planificacion_diaria
          WHERE fecha BETWEEN ? AND ? AND gateway_id = ?"
    );
    $st->execute([$inicio, $fin, $gateway_id]);
    $rows = $st->fetchAll();

    $cfg = ivr_config_all($gateway_id);
    $cedentes = [];
    foreach (ivr_get_cedentes() as $c) {
        $cedentes[$c['codigo']] = [
            'codigo'=>$c['codigo'], 'nombre'=>$c['nombre'],
            'plan_ti'=>0, 'plan_rf'=>0, 'real_ti'=>0, 'real_rf'=>0,
        ];
    }

    $dias = ivr_dias_semana($inicio);
    $porDia = [];
    foreach ($dias as $d) {
        $porDia[$d['fecha']] = [
            'fecha'=>$d['fecha'], 'nombre'=>$d['nombre'],
            'tipo'=>ivr_tipo_por_dia($d['dia_iso'], $cfg),
            'plan'=>0, 'real'=>0,
        ];
    }

    $totPlanTi=0; $totPlanRf=0; $totRealTi=0; $totRealRf=0;

    foreach ($rows as $r) {
        $plan = (int)$r['meta_asignada']; $real = (int)$r['cargados'];
        $cod  = $r['cedente_codigo']; $fec = $r['fecha'];
        $tipo = ivr_normalizar_tipo($r['cedente_tipo']);

        if (isset($cedentes[$cod])) {
            if ($tipo === 'TI') { $cedentes[$cod]['plan_ti'] += $plan; $cedentes[$cod]['real_ti'] += $real; }
            else                { $cedentes[$cod]['plan_rf'] += $plan; $cedentes[$cod]['real_rf'] += $real; }
        }
        if (isset($porDia[$fec])) { $porDia[$fec]['plan'] += $plan; $porDia[$fec]['real'] += $real; }
        if ($tipo === 'TI') { $totPlanTi += $plan; $totRealTi += $real; }
        else                { $totPlanRf += $plan; $totRealRf += $real; }
    }

    return [
        'total_plan'    => $totPlanTi + $totPlanRf,
        'total_real'    => $totRealTi + $totRealRf,
        'plan_ti'       => $totPlanTi, 'plan_rf' => $totPlanRf,
        'real_ti'       => $totRealTi, 'real_rf' => $totRealRf,
        'autoriza_sab'  => ivr_autoriza_dia(6, $cfg),
        'autoriza_dom'  => ivr_autoriza_dia(7, $cfg),
        'por_cedente'   => array_values($cedentes),
        'por_dia'       => array_values($porDia),
    ];
}

// ============================================================
// JSON
// ============================================================
function ivr_validar_json(): void {
    if (!headers_sent()) header('Content-Type: application/json; charset=utf-8');
}
function ivr_json(array $data): void {
    ivr_validar_json();
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}