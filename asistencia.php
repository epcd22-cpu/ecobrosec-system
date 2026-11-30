<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Control de Asistencia
 * Ubicación: /rem_system/modules/RRHH1/asistencia.php
 * Timbraje facial con validación de horario, ubicación y geocerca.
 * v3: soporte se_trabaja → feriados trabajables no bloquean marcación.
 * v4: rrhh_horario_del_dia centralizada en _comun.php.
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

rrhh_exigir('rrhh.marcar');

$accion    = trim((string)($_GET['accion'] ?? ''));
$esAjax    = (($_GET['ajax'] ?? '') === '1');
$usuarioId = rrhh_usuario_id();

/* ═══════════════════════════════════════════════════════
   HELPERS
   ═══════════════════════════════════════════════════════ */

if (!function_exists('rrhh_ultima_marcacion')) {
    function rrhh_ultima_marcacion(int $uid): ?array {
        $st = rrhh_db()->prepare("
            SELECT * FROM rrhh_marcaciones
            WHERE usuario_id = ? AND estado = 'VALIDA'
            ORDER BY fecha_hora DESC, id DESC LIMIT 1
        ");
        $st->execute([$uid]);
        return $st->fetch() ?: null;
    }
}

if (!function_exists('rrhh_minutos_desde')) {
    function rrhh_minutos_desde(?array $m): ?int {
        if (!$m || empty($m['fecha_hora'])) return null;
        $ts = strtotime((string)$m['fecha_hora']);
        return $ts ? (int)floor((time() - $ts) / 60) : null;
    }
}

if (!function_exists('rrhh_resumen_hoy')) {
    function rrhh_resumen_hoy(int $uid): array {
        $st = rrhh_db()->prepare("
            SELECT tipo, fecha_hora
            FROM rrhh_marcaciones
            WHERE usuario_id = ? AND fecha = ? AND estado = 'VALIDA'
            ORDER BY fecha_hora ASC, id ASC
        ");
        $st->execute([$uid, date('Y-m-d')]);
        $map = ['ENTRADA'=>null, 'SALIDA_ALMUERZO'=>null, 'REGRESO_ALMUERZO'=>null, 'SALIDA'=>null];
        foreach ($st->fetchAll() as $r) {
            $t = strtoupper((string)$r['tipo']);
            if (array_key_exists($t, $map)) $map[$t] = (string)$r['fecha_hora'];
        }
        return ['fecha' => date('Y-m-d'), 'marcaciones' => $map, 'cantidad' => count(array_filter($map))];
    }
}

if (!function_exists('rrhh_tipo_esperado_hoy')) {
    function rrhh_tipo_esperado_hoy(int $uid, ?array $horario = null): string {
        $r = rrhh_resumen_hoy($uid);

        $tieneAlmuerzo = true;
        if ($horario !== null && array_key_exists('tiene_almuerzo', $horario)) {
            $tieneAlmuerzo = (int)$horario['tiene_almuerzo'] === 1;
        }

        $secuencia = $tieneAlmuerzo
            ? ['ENTRADA','SALIDA_ALMUERZO','REGRESO_ALMUERZO','SALIDA']
            : ['ENTRADA','SALIDA'];

        foreach ($secuencia as $t) {
            if (empty($r['marcaciones'][$t])) return $t;
        }
        return 'COMPLETO';
    }
}

if (!function_exists('rrhh_ubicaciones_autorizadas')) {
    function rrhh_ubicaciones_autorizadas(int $uid): array {
        $st = rrhh_db()->prepare("
            SELECT u.* FROM rrhh_usuario_ubicaciones uu
            INNER JOIN rrhh_ubicaciones u ON u.id = uu.ubicacion_id
            WHERE uu.usuario_id = ? AND uu.activo = 1 AND u.activo = 1
        ");
        $st->execute([$uid]);
        return $st->fetchAll();
    }
}

// ⚠️ rrhh_horario_del_dia() ahora vive en _comun.php (v4 unificada)

/* ═══════════════════════════════════════════════════════
   VERIFICAR DÍA NO LABORABLE (con se_trabaja)
   ═══════════════════════════════════════════════════════ */
if (!function_exists('rrhh_es_dia_no_laborable')) {
    function rrhh_es_dia_no_laborable(int $uid, string $fecha): array {
        $pdo = rrhh_db();

        if (rrhh_tabla_existe('rrhh_dias_no_laborables')) {
            $cols = rrhh_columnas('rrhh_dias_no_laborables');
            $tieneSeTrabaja = isset($cols['se_trabaja']);

            $sql = $tieneSeTrabaja
                ? "SELECT descripcion, se_trabaja FROM rrhh_dias_no_laborables
                   WHERE fecha = ? AND activo = 1
                     AND (usuario_id IS NULL OR usuario_id = ?)
                   LIMIT 1"
                : "SELECT descripcion, 0 AS se_trabaja FROM rrhh_dias_no_laborables
                   WHERE fecha = ? AND activo = 1
                     AND (usuario_id IS NULL OR usuario_id = ?)
                   LIMIT 1";

            $st = $pdo->prepare($sql);
            $st->execute([$fecha, $uid]);
            $row = $st->fetch();
            if ($row) {
                $trabaja = (int)($row['se_trabaja'] ?? 0) === 1;
                return [
                    'es'          => !$trabaja,
                    'tipo'        => 'feriado',
                    'descripcion' => (string)$row['descripcion'],
                    'trabajable'  => $trabaja,
                ];
            }
        }

        if (rrhh_tabla_existe('rrhh_feriados')) {
            $st = $pdo->prepare("
                SELECT descripcion FROM rrhh_feriados
                WHERE fecha = ? AND activo = 1 LIMIT 1
            ");
            $st->execute([$fecha]);
            $row = $st->fetch();
            if ($row) {
                return [
                    'es'          => true,
                    'tipo'        => 'feriado',
                    'descripcion' => (string)$row['descripcion'],
                    'trabajable'  => false,
                ];
            }
        }

        return ['es' => false, 'tipo' => null, 'descripcion' => null, 'trabajable' => false];
    }
}

if (!function_exists('rrhh_match_ubicacion')) {
    function rrhh_match_ubicacion(int $uid, ?float $lat, ?float $lon, ?float $precision): array {
        $loc = rrhh_ubicaciones_autorizadas($uid);
        $conCoords = array_values(array_filter($loc, fn($u) => $u['latitud'] !== null && $u['longitud'] !== null));

        if (!$conCoords) return ['required'=>false,'matched'=>null,'distance'=>null,'inside'=>null,'precision_ok'=>null];

        if ($lat === null || $lon === null) {
            $hayGeoActiva = (bool)array_filter($conCoords, fn($u) => !empty($u['geocerca_activa']));
            return ['required'=>$hayGeoActiva,'matched'=>null,'distance'=>null,
                    'inside'=>$hayGeoActiva ? false : null,'precision_ok'=>null];
        }

        $mejor = null; $mejorDist = null;
        foreach ($conCoords as $u) {
            $d = rrhh_haversine($lat, $lon, (float)$u['latitud'], (float)$u['longitud']);
            if ($mejorDist === null || $d < $mejorDist) { $mejorDist = $d; $mejor = $u; }
        }

        if (!$mejor) return ['required'=>false,'matched'=>null,'distance'=>null,'inside'=>null,'precision_ok'=>null];

        $required = !empty($mejor['geocerca_activa']);
        if (!$required) return ['required'=>false,'matched'=>$mejor,'distance'=>$mejorDist,'inside'=>null,'precision_ok'=>null];

        $maxPrec = (float)($mejor['precision_max_metros'] ?? 30);
        $precOk  = ($precision === null || $precision <= $maxPrec);
        $inside  = $precOk && $mejorDist <= (float)($mejor['radio_metros'] ?? 20);

        return ['required'=>true,'matched'=>$mejor,'distance'=>$mejorDist,'inside'=>$inside,'precision_ok'=>$precOk];
    }
}

/* ═══════════════════════════════════════════════════════
   AJAX
   ═══════════════════════════════════════════════════════ */

if ($esAjax && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($in)) $in = [];

    if ($accion === 'resumen') {
        $rostroId = (int)($in['rostro_id'] ?? 0);
        if ($rostroId <= 0) rrhh_json(['ok'=>false,'mensaje'=>'Rostro inválido.'], 422);
        $st = rrhh_db()->prepare("SELECT usuario_id FROM rrhh_rostros WHERE id = ? AND activo = 1 LIMIT 1");
        $st->execute([$rostroId]);
        $row = $st->fetch();
        if (!$row) rrhh_json(['ok'=>false,'mensaje'=>'Rostro no encontrado.'], 404);
        rrhh_json(['ok'=>true, 'resumen' => rrhh_resumen_hoy((int)$row['usuario_id'])]);
    }

    if ($accion === 'marcar') {
        $rostroId        = (int)($in['rostro_id'] ?? 0);
        $distanciaFacial = (float)($in['distancia_facial'] ?? 99);

        if ($rostroId <= 0 || $distanciaFacial >= 0.58) {
            rrhh_json(['ok'=>false,'mensaje'=>'Rostro no identificado con suficiente confianza.'], 403);
        }

        $st = rrhh_db()->prepare("
            SELECT r.id, r.usuario_id, u.nombre, u.apellido, u.cedula, u.estado
            FROM rrhh_rostros r
            INNER JOIN usuarios_sistema u ON u.id_usuario = r.usuario_id
            WHERE r.id = ? AND r.activo = 1 LIMIT 1
        ");
        $st->execute([$rostroId]);
        $rostro = $st->fetch();
        if (!$rostro) rrhh_json(['ok'=>false,'mensaje'=>'Enrolamiento facial no activo.'], 404);
        if (strtolower((string)$rostro['estado']) !== 'activo') {
            rrhh_json(['ok'=>false,'mensaje'=>'Usuario inactivo.'], 403);
        }

        $uid = (int)$rostro['usuario_id'];
        $hoy = date('Y-m-d');

        $noLab = rrhh_es_dia_no_laborable($uid, $hoy);
        if ($noLab['es']) {
            $msg = $noLab['tipo'] === 'feriado'
                ? 'Hoy es feriado: ' . $noLab['descripcion'] . '. No se requiere marcación.'
                : 'Hoy está configurado como día no laborable: ' . $noLab['descripcion'] . '. No se requiere marcación.';
            rrhh_json(['ok'=>false,'mensaje'=>$msg], 422);
        }

        $horario = rrhh_horario_del_dia($uid, $hoy);
        if (!$horario) {
            rrhh_json([
                'ok' => false,
                'mensaje' => 'No tiene un horario asignado para hoy. Contacte a su supervisor o a RRHH.'
            ], 422);
        }

        $tieneAlmuerzo = !array_key_exists('tiene_almuerzo', $horario)
            || (int)$horario['tiene_almuerzo'] === 1;

        $ultima     = rrhh_ultima_marcacion($uid);
        $mins       = rrhh_minutos_desde($ultima);
        $ultimoTipo = strtoupper((string)($ultima['tipo'] ?? ''));
        $minEspera  = ($ultimoTipo === 'SALIDA_ALMUERZO') ? 15 : 30;

        if ($mins !== null && $mins < $minEspera) {
            $faltan = max(1, $minEspera - $mins);
            rrhh_json(['ok'=>false,'mensaje'=>"Ya existe un timbraje reciente. Puede marcar en $faltan minuto(s)."], 409);
        }

        $tipo = strtoupper(trim((string)($in['tipo'] ?? '')));
        if (!in_array($tipo, ['ENTRADA','SALIDA_ALMUERZO','REGRESO_ALMUERZO','SALIDA'], true)) {
            rrhh_json(['ok'=>false,'mensaje'=>'Seleccione el tipo de marcación.'], 422);
        }

        $esperado = rrhh_tipo_esperado_hoy($uid, $horario);

        if ($esperado === 'COMPLETO') {
            $msg = $tieneAlmuerzo
                ? 'Ya completó las cuatro marcaciones del día.'
                : 'Ya completó las marcaciones del día (entrada y salida).';
            rrhh_json(['ok'=>false,'mensaje'=>$msg], 409);
        }
        if ($tipo !== $esperado) {
            $labels = ['ENTRADA'=>'Entrada','SALIDA_ALMUERZO'=>'Salida almuerzo',
                       'REGRESO_ALMUERZO'=>'Regreso almuerzo','SALIDA'=>'Salida'];
            rrhh_json(['ok'=>false,'mensaje'=>"La siguiente marcación válida es ".$labels[$esperado]."."], 409);
        }

        $geo       = is_array($in['geo'] ?? null) ? $in['geo'] : [];
        $lat       = isset($geo['lat'])       ? (float)$geo['lat']       : null;
        $lon       = isset($geo['lon'])       ? (float)$geo['lon']       : null;
        $precision = isset($geo['precision']) ? (float)$geo['precision'] : null;

        $match = rrhh_match_ubicacion($uid, $lat, $lon, $precision);

        if ($match['required']) {
            if ($lat === null || $lon === null) rrhh_json(['ok'=>false,'mensaje'=>'No se recibió ubicación GPS para validar la geocerca.'], 422);
            if (!$match['matched']) rrhh_json(['ok'=>false,'mensaje'=>'No se encontró una ubicación autorizada.'], 422);
            if (($match['precision_ok'] ?? true) === false) {
                $maxPrec = (float)($match['matched']['precision_max_metros'] ?? 30);
                rrhh_json(['ok'=>false,'mensaje'=>"GPS impreciso (".round((float)$precision,1)." m). Máx: ".$maxPrec." m."], 422);
            }
            if (!$match['inside']) {
                $radio = (float)($match['matched']['radio_metros'] ?? 20);
                rrhh_json(['ok'=>false,'mensaje'=>"Fuera de la geocerca de ".($match['matched']['nombre'] ?? 'la ubicación')
                         ." (".round((float)$match['distance'],1)." m / radio ".$radio." m)."], 422);
            }
        }

        $ahora    = date('Y-m-d H:i:s');
        $hoyFecha = date('Y-m-d');

        $pdo = rrhh_db();
        $pdo->prepare("
            INSERT INTO rrhh_marcaciones
            (usuario_id, fecha, fecha_hora, tipo, origen, ubicacion_id,
             latitud, longitud, precision_metros, distancia_oficina_metros,
             dentro_geocerca, biometria_verificada)
            VALUES (?, ?, ?, ?, 'ROSTRO', ?, ?, ?, ?, ?, ?, 1)
        ")->execute([
            $uid, $hoyFecha, $ahora, $tipo,
            $match['matched']['id'] ?? null,
            $lat, $lon, $precision,
            $match['distance'],
            $match['inside'] === null ? null : ($match['inside'] ? 1 : 0),
        ]);
        $marcacionId = (int)$pdo->lastInsertId();

        rrhh_json([
            'ok'   => true,
            'id'   => $marcacionId,
            'tipo' => $tipo,
            'hora' => date('H:i:s'),
            'persona' => [
                'nombre' => trim(($rostro['nombre'] ?? '').' '.($rostro['apellido'] ?? '')),
                'cedula' => (string)($rostro['cedula'] ?? ''),
            ],
            'horario' => [
                'nombre'         => $horario['nombre'] ?? null,
                'entrada'        => $horario['hora_entrada'] ?? null,
                'salida'         => $horario['hora_salida'] ?? null,
                'tiene_almuerzo' => $tieneAlmuerzo,
            ],
            'geocerca' => [
                'requerida'   => !empty($match['required']),
                'activa'      => !empty($match['matched']['geocerca_activa']),
                'distancia_m' => $match['distance'],
                'ubicacion'   => $match['matched']['nombre'] ?? null,
            ],
            'resumen' => rrhh_resumen_hoy($uid),
        ]);
    }

    rrhh_json(['ok'=>false,'mensaje'=>'Acción no válida.'], 404);
}

/* ═══════════════════════════════════════════════════════
   DATOS PARA LA VISTA
   ═══════════════════════════════════════════════════════ */

$fichas = [];
$st = rrhh_db()->query("SELECT id, usuario_id, descriptor_json FROM rrhh_rostros WHERE activo = 1 ORDER BY id");
foreach ($st->fetchAll() as $r) {
    $d = json_decode((string)$r['descriptor_json'], true);
    if (!is_array($d)) continue;
    $validos = [];
    foreach ($d as $desc) {
        if (!is_array($desc) || count($desc) !== 128) continue;
        $validos[] = array_map('floatval', $desc);
    }
    if (!$validos) continue;
    $fichas[] = ['id' => (int)$r['id'], 'usuario_id' => (int)$r['usuario_id'], 'descriptores' => $validos];
}

$resumenInicial = null;
if ($usuarioId > 0) {
    try { $resumenInicial = rrhh_resumen_hoy($usuarioId); } catch (Throwable $e) { $resumenInicial = null; }
}

$geoPuntos = [];
try {
    foreach (rrhh_ubicaciones_autorizadas($usuarioId) as $u) {
        if ($u['latitud'] === null || $u['longitud'] === null) continue;
        $geoPuntos[] = [
            'id'                   => (int)$u['id'],
            'nombre'               => (string)$u['nombre'],
            'tipo'                 => (string)$u['tipo'],
            'latitud'              => (float)$u['latitud'],
            'longitud'             => (float)$u['longitud'],
            'radio_metros'         => (float)$u['radio_metros'],
            'precision_max_metros' => (float)$u['precision_max_metros'],
            'geocerca_activa'      => (bool)$u['geocerca_activa'],
        ];
    }
} catch (Throwable $e) { $geoPuntos = []; }

$horarioHoy       = null;
$diaNoLaborable   = ['es' => false, 'tipo' => null, 'descripcion' => null, 'trabajable' => false];
$bloqueado        = false;
$motivoBloqueo    = '';
$tieneAlmuerzoHoy = true;
$avisoFeriadoTrabajable = '';

if ($usuarioId > 0) {
    try {
        $hoy = date('Y-m-d');
        $diaNoLaborable = rrhh_es_dia_no_laborable($usuarioId, $hoy);

        if ($diaNoLaborable['es']) {
            $bloqueado = true;
            $motivoBloqueo = $diaNoLaborable['tipo'] === 'feriado'
                ? 'Hoy es feriado: ' . $diaNoLaborable['descripcion']
                : 'Hoy es día no laborable: ' . $diaNoLaborable['descripcion'];
        } else {
            $horarioHoy = rrhh_horario_del_dia($usuarioId, $hoy);
            if (!$horarioHoy) {
                $bloqueado = true;
                $motivoBloqueo = 'No tiene un horario asignado para hoy. Contacte a RRHH.';
            } else {
                $tieneAlmuerzoHoy = !array_key_exists('tiene_almuerzo', $horarioHoy)
                    || (int)$horarioHoy['tiene_almuerzo'] === 1;

                if (!empty($diaNoLaborable['trabajable'])) {
                    $avisoFeriadoTrabajable = 'Hoy es feriado trabajable: ' . $diaNoLaborable['descripcion'] . '. Puede marcar normalmente.';
                }
            }
        }
    } catch (Throwable $e) {}
}

rrhh_header('Control de Asistencia', 'Timbraje facial con validación de permiso, precisión GPS y geocerca.', 'fa-clock');
?>

<style>
.att-grid { display: grid; grid-template-columns: 1.15fr .85fr; gap: 14px; }
@media (max-width: 980px) { .att-grid { grid-template-columns: 1fr; gap: 10px; } }

.att-clock { text-align: center; font-family: 'Consolas', 'Courier New', monospace;
             font-size: 38px; font-weight: 700; color: #1a3a5c; margin: 4px 0 12px;
             letter-spacing: .02em; line-height: 1.1; user-select: none; }
@media (max-width: 600px) { .att-clock { font-size: 34px; margin: 2px 0 10px; } }
@media (max-width: 380px) { .att-clock { font-size: 28px; } }

.att-camera-card { background: #fff; border: 1px solid #dfe5ea; border-radius: 10px; padding: 16px; }
@media (max-width: 600px) { .att-camera-card { padding: 12px; } }

.rrhh-camera-box { position: relative; aspect-ratio: 4/3; background: #dfe6ee;
                   border-radius: 12px; overflow: hidden; max-width: 520px; margin: 0 auto; }
@media (max-width: 600px) { .rrhh-camera-box { max-width: 100%; } }

.rrhh-camera-box video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
.rrhh-overlay { position: absolute; inset: 0; pointer-events: none; }
.rrhh-overlay svg { width: 100%; height: 100%; }
.rrhh-face-guide { fill: none; stroke: rgba(255,255,255,.8); stroke-width: 3; stroke-dasharray: 8 7; }
.rrhh-eye-guide  { fill: none; stroke: rgba(255,255,255,.6); stroke-width: 2; }
.rrhh-ring-bg    { fill: none; stroke: rgba(255,255,255,.2); stroke-width: 8; }
.rrhh-ring       { fill: none; stroke: #fff; stroke-width: 8; stroke-linecap: round;
                   transform: rotate(-90deg); transform-origin: 50% 50%; }
.rrhh-face-pct   { position: absolute; left: 50%; top: 50%; transform: translate(-50%,-50%);
                   color: #fff; font-size: 19px; font-weight: 700; }
.rrhh-face-chip  { position: absolute; bottom: 13px; left: 50%; transform: translateX(-50%);
                   background: rgba(25,52,76,.84); color: #fff; padding: 7px 12px;
                   border-radius: 999px; font-size: 11px; white-space: nowrap; }

.att-status-line { font-size: 11px; color: #6c7c8d; margin-top: 8px; text-align: center; }

.att-select-label { font-size: 10px; color: #7b8895; text-transform: uppercase;
                    letter-spacing: .05em; font-weight: 700; margin: 14px 0 8px;
                    display: flex; align-items: center; gap: 6px; }
.att-select-label i { color: #526b82; }

.rrhh-mark-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-bottom: 12px; }

.rrhh-mark-btn { padding: 10px 8px; border-radius: 8px; border: 1.5px solid #d7dfe6;
                 background: #fff; color: #465d73; font: 600 11px "Segoe UI", sans-serif;
                 cursor: pointer; transition: all .12s; text-align: center;
                 display: flex; align-items: center; justify-content: center;
                 gap: 6px; min-height: 48px; line-height: 1.2; }
.rrhh-mark-btn:hover { background: #f4f7f9; border-color: #526b82; }
.rrhh-mark-btn.active { background: #526b82; color: #fff; border-color: #526b82; }
.rrhh-mark-btn i { font-size: 12px; flex-shrink: 0; }
.rrhh-mark-btn span { white-space: nowrap; }
.rrhh-mark-btn:disabled { opacity: .5; cursor: not-allowed; }

@media (max-width: 600px) {
    .rrhh-mark-btn { padding: 10px 6px; font-size: 10.5px; gap: 5px; min-height: 46px; }
    .rrhh-mark-btn i { font-size: 11px; }
}

.att-identify-btn { width: 100%; padding: 12px; background: #526b82; color: #fff;
                    border: none; border-radius: 8px; font-size: 12px; font-weight: 700;
                    cursor: pointer; transition: all .12s; display: flex;
                    align-items: center; justify-content: center; gap: 8px; }
.att-identify-btn:hover { background: #435a70; }
.att-identify-btn:disabled { opacity: .55; cursor: not-allowed; }

.att-persona { text-align: center; font-size: 12px; color: #465d73;
               margin-top: 10px; min-height: 16px; font-weight: 600; }

.att-msg { padding: 10px 14px; background: #eef5fb; border-radius: 8px; margin-top: 10px;
           font-size: 11.5px; color: #1d5079; border-left: 3px solid #0f6cbd; }
.att-msg.error { background: #fff1f0; border-left-color: #a64d55; color: #a64d55; }
.att-msg.warn { background: #fff8e6; border-left-color: #c58b1a; color: #8c6515; }

.att-blocked { padding: 12px 16px; background: #fff1f0; border: 1px solid #efcbc7;
               border-radius: 8px; margin-top: 10px; font-size: 12px; color: #a64d55;
               display: flex; align-items: center; gap: 8px; }
.att-blocked i { font-size: 16px; }
.att-blocked strong { font-weight: 700; }

.att-aviso { padding: 10px 14px; background: #fff8e6; border: 1px solid #f0d9a0;
             border-radius: 8px; margin-top: 10px; font-size: 11.5px; color: #8c6515;
             display: flex; align-items: center; gap: 8px; }
.att-aviso i { font-size: 14px; color: #c58b1a; }

.att-summary-card { background: #fff; border: 1px solid #dfe5ea; border-radius: 10px; padding: 16px; }
@media (max-width: 600px) { .att-summary-card { padding: 12px; } }

.att-summary-card h2 { margin: 0 0 6px; font-size: 15px; color: #294c72; font-weight: 700;
                       display: flex; align-items: center; gap: 7px; }
.att-summary-card h2 i { color: #526b82; font-size: 14px; }
.att-summary-date { font-size: 11.5px; color: #7b8895; margin-bottom: 14px; }

.att-horario-card { padding: 10px 14px; border-radius: 8px; margin-bottom: 12px;
                    display: flex; align-items: center; gap: 10px; font-size: 11.5px; border: 1px solid; }
.att-horario-card.ok { background: #eaf3fb; border-color: #cfe4f5; color: #1d5079; }
.att-horario-card.no { background: #fff1f0; border-color: #efcbc7; color: #a64d55; }
.att-horario-card .ico { font-size: 15px; flex-shrink: 0; }
.att-horario-card .txt strong { display: block; font-size: 12px; font-weight: 700; }
.att-horario-card .txt span { display: block; font-size: 10.5px; opacity: .85; margin-top: 2px; }
.att-horario-card .txt .tag-alm { display: inline-block; margin-top: 4px; padding: 2px 7px;
                                  border-radius: 4px; font-size: 9.5px; font-weight: 700;
                                  letter-spacing: .03em; }
.att-horario-card .txt .tag-alm.si { background: #fff4e3; color: #a57d1a; }
.att-horario-card .txt .tag-alm.no { background: #eef2f6; color: #6c7c8d; }

.att-summary-slots { display: grid; grid-template-columns: 1fr; gap: 8px; margin-bottom: 14px; }
.att-slot { padding: 12px 14px; background: #f8fafb; border-radius: 8px;
            border: 1px solid #eef2f6; display: flex; align-items: center;
            justify-content: space-between; }
@media (max-width: 600px) { .att-slot { padding: 10px 12px; } .att-slot .val { font-size: 14px; } }
.att-slot .lbl { font-size: 10.5px; color: #7b8895; text-transform: uppercase;
                 letter-spacing: .05em; font-weight: 700; }
.att-slot .val { font-size: 15px; font-weight: 700; color: #173a5e;
                 font-family: 'Consolas', monospace; }

.att-locate-wrap { display: flex; justify-content: flex-end; margin-bottom: 12px; }
.att-locate-btn { padding: 7px 14px; background: #fff; color: #294c72;
                  border: 1.5px solid #526b82; border-radius: 7px; font-size: 11px;
                  font-weight: 700; cursor: pointer; transition: all .12s;
                  display: inline-flex; align-items: center; gap: 6px; font-family: inherit; }
.att-locate-btn:hover { background: #f4f7f9; }
.att-locate-btn:disabled { opacity: .55; cursor: not-allowed; }

.att-geo-box { background: #f8fafb; border: 1px solid #dce5ec; border-radius: 10px;
               padding: 14px; margin-bottom: 12px; }
.att-geo-box h3 { margin: 0 0 12px; font-size: 11px; color: #465d73;
                  text-transform: uppercase; letter-spacing: .05em; font-weight: 700;
                  display: flex; align-items: center; gap: 6px; }
.att-geo-box h3 i { color: #c58b1a; }

.att-geo-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
@media (max-width: 500px) { .att-geo-grid { grid-template-columns: 1fr; } }

.att-geo-cell label { display: block; font-size: 9px; color: #87939e;
                      text-transform: uppercase; letter-spacing: .05em;
                      font-weight: 700; margin-bottom: 3px; }
.att-geo-cell .val { font-size: 12px; color: #173a5e; font-weight: 700;
                     font-family: 'Consolas', monospace; word-break: break-word; }
.att-geo-cell .val.ok   { color: #2f7d4a; }
.att-geo-cell .val.warn { color: #a57d1a; }
.att-geo-cell .val.bad  { color: #a64d55; }

.att-geo-progress { height: 5px; background: #e7edf1; border-radius: 999px;
                    overflow: hidden; margin: 10px 0 6px; }
.att-geo-progress > span { display: block; height: 100%; width: 0;
                           background: #526b82; transition: width .2s linear; }
.att-geo-timer { font-size: 10.5px; color: #7b8895; margin-bottom: 8px; }

.att-geo-warning { padding: 10px 12px; background: #fff1f0; border: 1px solid #efcbc7;
                   border-radius: 8px; font-size: 10.5px; color: #a64d55;
                   line-height: 1.5; margin-bottom: 10px; }
.att-geo-warning strong { font-weight: 700; }
.att-geo-warning.ok { background: #edf8f0; border-color: #c7e5d0; color: #2f7d4a; }

.att-geo-actions { display: flex; gap: 6px; flex-wrap: wrap; }
.att-geo-actions button { padding: 8px 12px; border-radius: 6px; border: 1px solid #d7dfe6;
                          background: #fff; color: #465d73; font-size: 10.5px;
                          font-weight: 600; cursor: pointer; transition: all .12s;
                          display: inline-flex; align-items: center; gap: 5px; font-family: inherit; }
.att-geo-actions button:hover { background: #f4f7f9; border-color: #526b82; color: #526b82; }

.att-nearest { padding: 12px; border: 1px solid #dfe5ea; border-radius: 8px;
               background: #fafbfd; margin-top: 12px; }
.att-nearest strong { display: block; color: #465d73; font-size: 12px; margin-bottom: 4px; }
.att-nearest p { margin: 3px 0 0; color: #7b8895; font-size: 11px; }
</style>

<div class="att-grid">

    <div>
        <div class="att-camera-card">
            <div id="clock" class="att-clock">--:--:--</div>

            <div class="rrhh-camera-box">
                <video id="video" autoplay muted playsinline></video>
                <div class="rrhh-overlay">
                    <svg viewBox="0 0 400 300" preserveAspectRatio="none">
                        <ellipse class="rrhh-face-guide" cx="200" cy="148" rx="92" ry="118"></ellipse>
                        <ellipse class="rrhh-eye-guide" cx="165" cy="125" rx="18" ry="7"></ellipse>
                        <ellipse class="rrhh-eye-guide" cx="235" cy="125" rx="18" ry="7"></ellipse>
                        <circle class="rrhh-ring-bg" cx="200" cy="150" r="132"></circle>
                        <circle id="ring" class="rrhh-ring" cx="200" cy="150" r="132"
                                stroke-dasharray="829" stroke-dashoffset="829"></circle>
                    </svg>
                    <div id="pct" class="rrhh-face-pct">0%</div>
                    <div id="chip" class="rrhh-face-chip">Inicializando...</div>
                </div>
            </div>

            <div id="status" class="att-status-line">Preparando reconocimiento facial...</div>

            <?php if ($bloqueado): ?>
            <div class="att-blocked">
                <i class="fas fa-lock"></i>
                <div>
                    <strong>Marcación bloqueada</strong><br>
                    <?= h($motivoBloqueo) ?>
                </div>
            </div>
            <?php elseif ($avisoFeriadoTrabajable !== ''): ?>
            <div class="att-aviso">
                <i class="fas fa-circle-info"></i>
                <div><?= h($avisoFeriadoTrabajable) ?></div>
            </div>
            <?php endif; ?>

            <div class="att-select-label">
                <i class="fas fa-hand-pointer"></i>
                <?php if ($tieneAlmuerzoHoy): ?>
                    Seleccione qué va a registrar (4 marcaciones)
                <?php else: ?>
                    Seleccione qué va a registrar (2 marcaciones · sin almuerzo)
                <?php endif; ?>
            </div>

            <div class="rrhh-mark-grid">
                <button type="button" class="rrhh-mark-btn" data-type="ENTRADA" <?= $bloqueado ? 'disabled' : '' ?>>
                    <i class="fas fa-right-to-bracket"></i> <span>Entrada</span>
                </button>
                <?php if ($tieneAlmuerzoHoy): ?>
                <button type="button" class="rrhh-mark-btn" data-type="SALIDA_ALMUERZO" <?= $bloqueado ? 'disabled' : '' ?>>
                    <i class="fas fa-utensils"></i> <span>Salida almuerzo</span>
                </button>
                <button type="button" class="rrhh-mark-btn" data-type="REGRESO_ALMUERZO" <?= $bloqueado ? 'disabled' : '' ?>>
                    <i class="fas fa-rotate-left"></i> <span>Regreso almuerzo</span>
                </button>
                <?php endif; ?>
                <button type="button" class="rrhh-mark-btn" data-type="SALIDA" <?= $bloqueado ? 'disabled' : '' ?>>
                    <i class="fas fa-right-from-bracket"></i> <span>Salida</span>
                </button>
            </div>

            <button id="btn" class="att-identify-btn" disabled>
                <i class="fas fa-face-smile"></i> Identificar rostro
            </button>

            <div id="persona" class="att-persona"></div>
            <div id="msg" class="att-msg">
                <?= $bloqueado ? h($motivoBloqueo) : 'Seleccione el tipo de marcación y presione Identificar rostro.' ?>
            </div>
        </div>
    </div>

    <div>
        <div class="att-summary-card">
            <h2><i class="fas fa-calendar-day"></i> Resumen de hoy</h2>
            <div class="att-summary-date" id="summaryCaption">
                Marcaciones registradas el <?= date('Y-m-d') ?>
            </div>

            <?php if ($horarioHoy): ?>
            <div class="att-horario-card ok">
                <i class="fas fa-business-time ico"></i>
                <div class="txt">
                    <strong><?= h($horarioHoy['nombre'] ?? 'Horario del día') ?></strong>
                    <span>
                        <?= h(substr((string)$horarioHoy['hora_entrada'], 0, 5)) ?>
                        a
                        <?= h(substr((string)$horarioHoy['hora_salida'], 0, 5)) ?>
                    </span>
                    <?php if ($tieneAlmuerzoHoy): ?>
                        <span class="tag-alm si"><i class="fas fa-utensils"></i> Con almuerzo · 4 marcaciones</span>
                    <?php else: ?>
                        <span class="tag-alm no"><i class="fas fa-minus"></i> Sin almuerzo · 2 marcaciones</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php elseif ($diaNoLaborable['es']): ?>
            <div class="att-horario-card no">
                <i class="fas fa-calendar-xmark ico"></i>
                <div class="txt">
                    <strong><?= $diaNoLaborable['tipo'] === 'feriado' ? 'Feriado' : 'Día no laborable' ?></strong>
                    <span><?= h($diaNoLaborable['descripcion']) ?></span>
                </div>
            </div>
            <?php else: ?>
            <div class="att-horario-card no">
                <i class="fas fa-triangle-exclamation ico"></i>
                <div class="txt">
                    <strong>Sin horario asignado</strong>
                    <span>Contacte a RRHH para que le asignen un turno</span>
                </div>
            </div>
            <?php endif; ?>

            <div class="att-summary-slots">
                <div class="att-slot">
                    <span class="lbl">Entrada</span>
                    <span class="val" id="sumEntrada">—</span>
                </div>
                <?php if ($tieneAlmuerzoHoy): ?>
                <div class="att-slot">
                    <span class="lbl">Salida almuerzo</span>
                    <span class="val" id="sumAlmuerzo">—</span>
                </div>
                <div class="att-slot">
                    <span class="lbl">Regreso almuerzo</span>
                    <span class="val" id="sumRegreso">—</span>
                </div>
                <?php endif; ?>
                <div class="att-slot">
                    <span class="lbl">Salida</span>
                    <span class="val" id="sumSalida">—</span>
                </div>
            </div>

            <div class="att-locate-wrap" id="locateWrap" style="display:none">
                <button type="button" class="att-locate-btn" id="btnGeoManual">
                    <i class="fas fa-location-crosshairs"></i> Localízame
                </button>
            </div>

            <div class="att-geo-box" id="geoBox" style="display:none">
                <h3><i class="fas fa-satellite-dish"></i> Localízame · Búsqueda manual</h3>

                <div class="att-geo-grid">
                    <div class="att-geo-cell">
                        <label>Navegador actual</label>
                        <div class="val" id="geoBrowser">—</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Fuente real</label>
                        <div class="val" id="geoSource">La decide Android</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Permiso ubicación</label>
                        <div class="val" id="geoPermission">—</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Lectura</label>
                        <div class="val" id="geoReading">0 / 20</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Mejor precisión</label>
                        <div class="val" id="geoAccuracy">—</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Punto más cercano</label>
                        <div class="val" id="geoNearest">—</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Distancia</label>
                        <div class="val" id="geoDistance">—</div>
                    </div>
                    <div class="att-geo-cell">
                        <label>Solicitud</label>
                        <div class="val" id="geoMode">Web Geolocation · alta precisión</div>
                    </div>
                </div>

                <div class="att-geo-progress"><span id="geoProgress"></span></div>
                <div class="att-geo-timer" id="geoTimer">Presione Localízame para iniciar 20 lecturas.</div>

                <div class="att-geo-warning ok" id="geoWarning">
                    <i class="fas fa-circle-info"></i> La mejor lectura quedará disponible para la siguiente marcación.
                </div>

                <div class="att-geo-actions" id="geoActions" style="display:none">
                    <button type="button" id="btnGeoRetry">
                        <i class="fas fa-rotate-right"></i> Reintentar
                    </button>
                    <button type="button" id="btnGeoSettings">
                        <i class="fas fa-gear"></i> Ajustes de ubicación Android
                    </button>
                    <button type="button" id="btnGeoOtherBrowser">
                        <i class="fas fa-arrow-up-right-from-square"></i> Abrir en otro navegador
                    </button>
                </div>
            </div>

            <div class="att-nearest" id="nearestBox" style="display:none">
                <strong>Sin validar</strong>
                <p>Presione "Localízame" para buscar tu ubicación.</p>
            </div>
        </div>
    </div>
</div>

<script>
const SELF = window.location.pathname;
const FACEAPI_URL = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.13/dist/face-api.js';
const MODEL_URL   = 'https://cdn.jsdelivr.net/npm/@vladmandic/face-api@1.7.13/model';
const FICHAS      = <?= json_encode($fichas, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
const GEO_PUNTOS  = <?= json_encode($geoPuntos, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
const RESUMEN_INI = <?= json_encode($resumenInicial, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
const BLOQUEADO   = <?= $bloqueado ? 'true' : 'false' ?>;
const TIENE_ALMUERZO_HOY = <?= $tieneAlmuerzoHoy ? 'true' : 'false' ?>;
const $ = id => document.getElementById(id);
const CIRC = 829, FRAMES = 4;

const SERVER_NOW_TS = <?= time() ?> * 1000;
const CLIENT_NOW_TS = Date.now();
const CLOCK_OFFSET  = SERVER_NOW_TS - CLIENT_NOW_TS;

let escaneando = false, frames = [], ultimoFrame = 0, loopId = 0;
let tipoSeleccionado = '';
let geoBest = null, geoBestAt = 0;

function reloj(){
    const d = new Date(Date.now() + CLOCK_OFFSET);
    const hh = String(d.getHours()).padStart(2, '0');
    const mm = String(d.getMinutes()).padStart(2, '0');
    const ss = String(d.getSeconds()).padStart(2, '0');
    $('clock').textContent = hh + ':' + mm + ':' + ss;
}
reloj();
setInterval(reloj, 500);

document.querySelectorAll('.rrhh-mark-btn').forEach(b => b.addEventListener('click', () => {
    if (BLOQUEADO) return;
    document.querySelectorAll('.rrhh-mark-btn').forEach(x => x.classList.remove('active'));
    b.classList.add('active');
    tipoSeleccionado = b.dataset.type || '';
    info('Marcación seleccionada: ' + b.textContent.trim());
}));

function info(t){ $('msg').classList.remove('error'); $('msg').classList.remove('warn'); $('msg').textContent = t; }
function error(t){ $('msg').classList.add('error'); $('msg').classList.remove('warn'); $('msg').textContent = t; }
function warn(t){ $('msg').classList.add('warn'); $('msg').classList.remove('error'); $('msg').textContent = t; }

function mostrarBloqueGeo(){
    const lw = $('locateWrap');
    const gb = $('geoBox');
    const nb = $('nearestBox');
    if (lw) lw.style.display = 'flex';
    if (gb) gb.style.display = 'block';
    if (nb) nb.style.display = 'block';
}

function setProgress(){
    const p = Math.round(frames.length / FRAMES * 100);
    $('ring').style.strokeDashoffset = CIRC - (CIRC * p / 100);
    $('pct').textContent = p >= 100 ? '✓' : p + '%';
}

function cargarScript(url){
    return new Promise((ok, no) => {
        const s = document.createElement('script');
        s.src = url;
        s.onload = ok;
        s.onerror = () => no(new Error('No se pudo cargar la librería facial.'));
        document.head.appendChild(s);
    });
}

async function jsonSeguro(r){
    const t = await r.text();
    if (!t.trim()) throw new Error('Respuesta vacía del servidor.');
    let j;
    try { j = JSON.parse(t); }
    catch (e) { throw new Error('Respuesta no JSON: ' + t.slice(0, 220)); }
    if (!r.ok || !j.ok) throw new Error(j.mensaje || 'Error del servidor.');
    return j;
}

async function abrirCamara(){
    const s = await navigator.mediaDevices.getUserMedia({
        video: { facingMode:'user', width:{ideal:960}, height:{ideal:720} }, audio: false
    });
    $('video').srcObject = s;
    await $('video').play();
}

async function detectar(){
    return faceapi.detectSingleFace($('video'),
        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: .30 }))
        .withFaceLandmarks().withFaceDescriptor();
}

function evaluar(r){
    if (!r) return { ok:false, msg:'Coloque su rostro en el óvalo.' };
    const b = r.detection.box;
    const vw = $('video').videoWidth || 640, vh = $('video').videoHeight || 480;
    const cx = (b.x + b.width/2)/vw, cy = (b.y + b.height/2)/vh, size = b.height/vh;
    if (size < .25) return { ok:false, msg:'Acérquese un poco.' };
    if (size > .90) return { ok:false, msg:'Aléjese un poco.' };
    if (Math.abs(cx - .5) > .24) return { ok:false, msg:'Centre su rostro.' };
    if (Math.abs(cy - .49) > .26) return { ok:false, msg:'Alinee los ojos.' };
    return { ok:true, msg:'Muy bien. Manténgase.' };
}

function dist(a,b){
    if (!Array.isArray(a) || !Array.isArray(b) || a.length !== 128 || b.length !== 128) return 999;
    let s = 0;
    for (let i = 0; i < 128; i++){
        const d = Number(a[i]) - Number(b[i]);
        s += d*d;
    }
    return Math.sqrt(s);
}

function identificar(framesLive){
    let best = { distancia:999, ficha:null };
    FICHAS.forEach(f => {
        const refs = (f.descriptores || []).filter(d => Array.isArray(d) && d.length === 128);
        if (!refs.length) return;
        const scores = [];
        framesLive.forEach(live => {
            let min = 999;
            refs.forEach(ref => { min = Math.min(min, dist(live, ref)); });
            if (min < 999) scores.push(min);
        });
        if (!scores.length) return;
        scores.sort((a,b) => a-b);
        const use = scores.slice(0, Math.min(2, scores.length));
        const score = use.reduce((a,b) => a+b, 0) / use.length;
        if (score < best.distancia) best = { distancia: score, ficha: f };
    });
    return best;
}

function geoHaversine(lat1,lon1,lat2,lon2){
    const R = 6371000, toRad = v => v*Math.PI/180;
    const dLat = toRad(lat2-lat1), dLon = toRad(lon2-lon1);
    const a = Math.sin(dLat/2)**2 + Math.cos(toRad(lat1))*Math.cos(toRad(lat2))*Math.sin(dLon/2)**2;
    return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function currentBrowserInfo(){
    const ua = navigator.userAgent || '';
    if (/SamsungBrowser\//i.test(ua)) {
        return { key:'samsung', label:'Samsung Internet', otherLabel:'Chrome', otherPackage:'com.android.chrome' };
    }
    if (/EdgA\//i.test(ua)) {
        return { key:'edge', label:'Microsoft Edge', otherLabel:'Chrome', otherPackage:'com.android.chrome' };
    }
    if (/Chrome\//i.test(ua) && !/SamsungBrowser|EdgA|OPR\//i.test(ua)) {
        return { key:'chrome', label:'Chrome', otherLabel:'Samsung Internet', otherPackage:'com.sec.android.app.sbrowser' };
    }
    return { key:'other', label:'Navegador actual', otherLabel:'otro navegador', otherPackage:'' };
}

function paintBrowserInfo(){
    const b = currentBrowserInfo();
    if ($('geoBrowser')) $('geoBrowser').textContent = b.label;
    const btn = $('btnGeoOtherBrowser');
    if (btn) btn.innerHTML = '<i class="fas fa-arrow-up-right-from-square"></i> Abrir en ' + b.otherLabel;
}

let geoPermission = 'desconocido';

async function geoPermissionState(){
    if (!navigator.permissions || !navigator.permissions.query){
        geoPermission = 'desconocido';
        paintGeoPermission();
        return geoPermission;
    }
    try {
        const p = await navigator.permissions.query({ name: 'geolocation' });
        geoPermission = p.state || 'desconocido';
        p.onchange = () => { geoPermission = p.state || 'desconocido'; paintGeoPermission(); };
    } catch (e) { geoPermission = 'desconocido'; }
    paintGeoPermission();
    return geoPermission;
}

function paintGeoPermission(){
    const el = $('geoPermission');
    if (!el) return;
    el.textContent = String(geoPermission).toUpperCase();
    el.className = 'val ' + (geoPermission === 'granted' ? 'ok' : geoPermission === 'denied' ? 'bad' : 'warn');
}

let geoManualWatch = null;
let geoManualTimer = null;
let geoManualHardTimeout = null;
let geoManualBoostTimer = null;
let geoManualStart = 0;
let geoManualSamples = [];
let geoManualFinished = true;
let geoManualInFlight = false;
let geoManualLastBest = null;
let geoManualStuckCount = 0;

function qualityLabel(acc){
    if (acc <= 3)  return ['ok', 'Excelente'];
    if (acc <= 8)  return ['ok', 'Buena'];
    if (acc <= 30) return ['warn', 'Aceptable'];
    if (acc <= 100) return ['warn', 'Baja'];
    return ['bad', 'Aproximada / muy baja'];
}

function weightedSuggested(samples){
    if (!samples.length) return null;
    const sorted = [...samples].sort((a,b) => a.accuracy - b.accuracy);
    const best = sorted[0].accuracy;
    const eligible = sorted.filter(s => s.accuracy <= Math.max(best * 1.5, best + 3)).slice(0, 5);
    let sw = 0, slat = 0, slon = 0;
    eligible.forEach(s => {
        const w = 1 / Math.max(1, s.accuracy * s.accuracy);
        sw += w; slat += s.lat * w; slon += s.lon * w;
    });
    return { lat: slat/sw, lon: slon/sw, accuracy: best, samples: eligible.length };
}

function paintGeoSuggestion(){
    const s = weightedSuggested(geoManualSamples);
    if (!s) return;

    geoBest = { lat: s.lat, lon: s.lon, precision: s.accuracy };
    geoBestAt = Date.now();

    $('geoAccuracy').textContent = s.accuracy.toFixed(1) + ' m';
    const [cls] = qualityLabel(s.accuracy);
    $('geoAccuracy').className = 'val ' + cls;

    let nearest = null;
    GEO_PUNTOS.forEach(p => {
        const d = geoHaversine(s.lat, s.lon, p.latitud, p.longitud);
        if (!nearest || d < nearest.dist) nearest = { p, dist: d };
    });

    if (nearest) {
        $('geoNearest').textContent = nearest.p.nombre;
        $('geoDistance').textContent = nearest.dist.toFixed(1) + ' m';
        $('geoDistance').className = 'val ' + (nearest.dist <= nearest.p.radio_metros ? 'ok' : 'bad');

        const box = $('nearestBox');
        const inside = nearest.p.geocerca_activa && nearest.dist <= nearest.p.radio_metros;
        box.innerHTML = `
            <strong>${nearest.p.nombre}</strong>
            <p>Distancia: ${nearest.dist.toFixed(1)} m · Radio: ${nearest.p.radio_metros.toFixed(0)} m</p>
            <div style="margin-top:7px">
                <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 9px;border-radius:999px;font-size:10px;font-weight:700;${inside ? 'background:#edf8f0;border:1px solid #c7e5d0;color:#2f7d4a' : 'background:#fff1f0;border:1px solid #efcbc7;color:#a64d55'}">
                    <i class="fas ${inside ? 'fa-check-circle' : 'fa-times-circle'}"></i>
                    ${inside ? 'Dentro de la geocerca' : 'Fuera de la geocerca'}
                </span>
            </div>
        `;
    }
}

function stopGeoManual(reason='time'){
    if (geoManualFinished) return;
    geoManualFinished = true;

    if (geoManualWatch !== null) { navigator.geolocation.clearWatch(geoManualWatch); geoManualWatch = null; }
    if (geoManualTimer !== null) { clearInterval(geoManualTimer); geoManualTimer = null; }
    if (geoManualHardTimeout !== null) { clearTimeout(geoManualHardTimeout); geoManualHardTimeout = null; }
    if (geoManualBoostTimer !== null) { clearInterval(geoManualBoostTimer); geoManualBoostTimer = null; }

    paintGeoSuggestion();

    const btn = $('btnGeoManual');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-location-crosshairs"></i> Localízame';
    }
    $('geoProgress').style.width = '100%';

    const warningBox = $('geoWarning');
    const actions = $('geoActions');

    if (!geoManualSamples.length) {
        $('geoTimer').textContent = 'Sin lectura GPS.';
        warningBox.className = 'att-geo-warning';
        warningBox.innerHTML = '<i class="fas fa-triangle-exclamation"></i> No llegó ninguna lectura GPS válida. Presione "Reintentar".';
        actions.style.display = 'flex';
        return;
    }

    const best = geoBest;
    if (best && best.precision <= 30) {
        warningBox.className = 'att-geo-warning ok';
        warningBox.innerHTML = '<i class="fas fa-check-circle"></i> Precisión útil alcanzada (±' + best.precision.toFixed(1) + ' m). Lista para la marcación.';
        actions.style.display = 'none';
    } else {
        const browser = currentBrowserInfo();
        warningBox.className = 'att-geo-warning';
        warningBox.innerHTML = '<i class="fas fa-triangle-exclamation"></i> <strong>' + browser.label + '</strong> tiene permiso, pero Android está entregando una precisión de ±' + best.precision.toFixed(0) + ' m. Revise la precisión/servicios de ubicación del teléfono, pruebe Ajustes de ubicación Android o abra esta página en ' + browser.otherLabel + '.';
        actions.style.display = 'flex';
    }

    if (reason === 'samples') {
        $('geoTimer').textContent = '20 de 20 lecturas completadas · mejor lectura conservada';
    } else if (reason === 'stuck') {
        $('geoTimer').textContent = 'La precisión no mejoró después de varias lecturas · búsqueda detenida.';
    } else {
        $('geoTimer').textContent = 'Búsqueda finalizada · ' + geoManualSamples.length + ' lecturas';
    }
}

function addManualGeoSample(pos){
    if (geoManualFinished || !pos || !pos.coords) return;

    const lat = Number(pos.coords.latitude);
    const lon = Number(pos.coords.longitude);
    const accuracy = Number(pos.coords.accuracy || 9999);

    if (!Number.isFinite(lat) || !Number.isFinite(lon) || !Number.isFinite(accuracy)) return;

    geoManualSamples.push({ lat, lon, accuracy, ts: Date.now() });

    const count = Math.min(geoManualSamples.length, 20);
    const best = Math.min(...geoManualSamples.map(x => x.accuracy));

    if (geoManualLastBest === null || best < geoManualLastBest - 1) {
        geoManualLastBest = best;
        geoManualStuckCount = 0;
    } else {
        geoManualStuckCount++;
    }

    $('geoReading').textContent = count + ' / 20';
    $('geoAccuracy').textContent = best.toFixed(1) + ' m';
    const [cls] = qualityLabel(best);
    $('geoAccuracy').className = 'val ' + cls;
    $('geoProgress').style.width = (count / 20 * 100) + '%';
    $('geoTimer').textContent = 'Lectura ' + count + ' de 20 · mejor precisión ±' + best.toFixed(1) + ' m';

    paintGeoSuggestion();

    if (best >= 1000 && count >= 6 && geoManualStuckCount >= 5) {
        stopGeoManual('stuck');
        return;
    }
    if (count >= 20) stopGeoManual('samples');
}

async function startManualGeoLocate(){
    paintBrowserInfo();

    if (!window.isSecureContext) {
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-triangle-exclamation"></i> La página debe abrirse mediante HTTPS.';
        return;
    }
    if (!navigator.geolocation) {
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-triangle-exclamation"></i> Este navegador no dispone de geolocalización.';
        return;
    }
    if (!geoManualFinished) stopGeoManual('restart');

    geoManualFinished = false;
    geoManualSamples = [];
    geoManualLastBest = null;
    geoManualStuckCount = 0;
    geoManualStart = Date.now();

    $('geoReading').textContent = '0 / 20';
    $('geoAccuracy').textContent = '—';
    $('geoAccuracy').className = 'val';
    $('geoNearest').textContent = '—';
    $('geoDistance').textContent = '—';
    $('geoDistance').className = 'val';
    $('geoProgress').style.width = '0%';
    $('geoSource').textContent = 'La decide Android';
    $('geoTimer').textContent = 'Comprobando permiso de ubicación…';
    $('geoWarning').className = 'att-geo-warning ok';
    $('geoWarning').innerHTML = '<i class="fas fa-circle-info"></i> Solicitando ubicación de alta precisión al navegador.';
    $('geoActions').style.display = 'none';

    const permission = await geoPermissionState();

    if (permission === 'denied') {
        geoManualFinished = true;
        const b = currentBrowserInfo();
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-triangle-exclamation"></i> Permiso DENEGADO en ' + b.label + '. Abra los ajustes de ubicación/permisos de ese navegador y luego presione Localízame.';
        $('geoTimer').textContent = 'GPS no autorizado.';
        $('geoActions').style.display = 'flex';
        return;
    }

    const btn = $('btnGeoManual');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Localizando…';

    navigator.geolocation.getCurrentPosition(
        pos => {
            addManualGeoSample(pos);
            if (geoManualFinished) return;
            startManualContinuousSearch();
        },
        err => {
            if (err && err.code === 1) {
                geoManualFinished = true;
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-location-crosshairs"></i> Localízame';
                $('geoWarning').className = 'att-geo-warning';
                $('geoWarning').innerHTML = '<i class="fas fa-triangle-exclamation"></i> El navegador no autorizó la ubicación.';
                $('geoTimer').textContent = 'Permiso rechazado.';
                $('geoActions').style.display = 'flex';
                return;
            }
            startManualContinuousSearch();
        },
        { enableHighAccuracy: true, maximumAge: 0, timeout: 12000 }
    );
}

function startManualContinuousSearch(){
    if (geoManualFinished) return;
    if (geoManualWatch !== null) return;

    geoManualWatch = navigator.geolocation.watchPosition(
        pos => addManualGeoSample(pos),
        err => {
            if (geoManualFinished) return;
            if (err && err.code === 1) {
                stopGeoManual('permission-denied');
            }
        },
        { enableHighAccuracy: true, maximumAge: 0, timeout: 45000 }
    );

    const pulse = () => {
        if (geoManualFinished || geoManualInFlight) return;
        geoManualInFlight = true;
        navigator.geolocation.getCurrentPosition(
            pos => { geoManualInFlight = false; addManualGeoSample(pos); },
            () => { geoManualInFlight = false; },
            { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 }
        );
    };
    pulse();
    geoManualBoostTimer = setInterval(pulse, 1500);

    geoManualTimer = setInterval(() => {
        if (geoManualFinished) return;
        const elapsed = Math.min(60000, Date.now() - geoManualStart);
        if (!geoManualSamples.length) {
            $('geoTimer').textContent = 'Alta precisión solicitada · esperando primera lectura · ' + (elapsed/1000).toFixed(1).replace('.', ',') + ' s';
        }
    }, 200);

    geoManualHardTimeout = setTimeout(() => stopGeoManual('time'), 60000);
}

function openAndroidLocationSettings(){
    try { window.location.href = 'intent:#Intent;action=android.settings.LOCATION_SOURCE_SETTINGS;end'; } catch(e){}
    setTimeout(() => {
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-circle-info"></i> Si Android no abrió los ajustes: Ajustes del teléfono → Ubicación → revise precisión/servicios. Luego vuelva y presione Localízame.';
    }, 1200);
}

function openAlternateBrowser(){
    const b = currentBrowserInfo();
    if (!b.otherPackage) {
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-circle-info"></i> Abra esta misma página en otro navegador y vuelva a presionar Localízame.';
        return;
    }
    const scheme = (location.protocol || 'https:').replace(':', '') || 'https';
    const target = location.host + location.pathname + location.search + location.hash;
    try {
        window.location.href = 'intent://' + target + '#Intent;scheme=' + scheme + ';package=' + b.otherPackage + ';end';
    } catch(e) {
        $('geoWarning').className = 'att-geo-warning';
        $('geoWarning').innerHTML = '<i class="fas fa-circle-info"></i> No se pudo abrir ' + b.otherLabel + ' automáticamente.';
    }
}

function hh(dt){ return dt ? String(dt).slice(11,16) : '—'; }

function pintarResumen(r){
    if (!r) return;
    const m = r.marcaciones || {};
    const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    setVal('sumEntrada',  hh(m.ENTRADA || null));
    setVal('sumAlmuerzo', hh(m.SALIDA_ALMUERZO || null));
    setVal('sumRegreso',  hh(m.REGRESO_ALMUERZO || null));
    setVal('sumSalida',   hh(m.SALIDA || null));
    $('summaryCaption').textContent = Number(r.cantidad || 0) > 0
        ? 'Marcaciones registradas el ' + r.fecha
        : 'Sin marcaciones registradas · ' + r.fecha;
}

if (RESUMEN_INI) pintarResumen(RESUMEN_INI);

async function cargarResumenRostro(rostroId){
    if (!rostroId) return null;
    try {
        const j = await jsonSeguro(await fetch(SELF + '?ajax=1&accion=resumen', {
            method: 'POST', headers: {'Content-Type':'application/json'},
            body: JSON.stringify({ rostro_id: rostroId })
        }));
        pintarResumen(j.resumen);
        return j.resumen || null;
    } catch (e) { return null; }
}

async function obtenerGeo(){
    if (geoBest && (Date.now() - geoBestAt) <= 120000) {
        return { ...geoBest };
    }
    return geoBest ? { ...geoBest } : null;
}

async function completar(){
    escaneando = false;
    const best = identificar(frames);

    if (!best.ficha || best.distancia >= .58) {
        error('Rostro no reconocido. Distancia: ' + best.distancia.toFixed(3));
        $('btn').disabled = false;
        frames = []; setProgress();
        return;
    }

    $('chip').textContent = 'Rostro reconocido';
    await cargarResumenRostro(best.ficha.id);

    try {
        const geo = await obtenerGeo();
        const j = await jsonSeguro(await fetch(SELF + '?ajax=1&accion=marcar', {
            method: 'POST',
            headers: {'Content-Type':'application/json'},
            body: JSON.stringify({
                rostro_id: best.ficha.id,
                distancia_facial: best.distancia,
                tipo: tipoSeleccionado,
                geo: geo
            })
        }));

        $('persona').textContent = j.persona.nombre;
        const horarioTxt = j.horario && j.horario.nombre ? ' · ' + j.horario.nombre : '';
        const geoTxt = j.geocerca && j.geocerca.ubicacion
            ? ' · ' + j.geocerca.ubicacion + (j.geocerca.requerida ? ' · geocerca OK' : '')
            : '';
        info('✓ ' + j.tipo + ' registrada a las ' + j.hora + horarioTxt + geoTxt);

        pintarResumen(j.resumen);
    } catch (e) {
        error(e.message);
        await cargarResumenRostro(best.ficha.id);
    }

    setTimeout(() => {
        $('btn').disabled = false;
        frames = []; setProgress();
        $('chip').textContent = 'Listo para nuevo timbraje';
    }, 1600);
}

async function loop(ts){
    if (!escaneando) return;
    if (ts - ultimoFrame < 130) { loopId = requestAnimationFrame(loop); return; }
    ultimoFrame = ts;
    try {
        const r = await detectar();
        const v = evaluar(r);
        $('chip').textContent = v.msg;
        if (v.ok) {
            frames.push(Array.from(r.descriptor));
            setProgress();
            if (frames.length >= FRAMES) { await completar(); return; }
        } else {
            if (frames.length) frames.pop();
            setProgress();
        }
    } catch (e) {
        if (frames.length) frames.pop();
        setProgress();
        $('chip').textContent = 'Buscando rostro...';
    }
    loopId = requestAnimationFrame(loop);
}

$('btn').onclick = () => {
    if (BLOQUEADO) { error('No puede marcar en este momento.'); return; }
    if (!tipoSeleccionado) { error('Primero seleccione el tipo de marcación.'); return; }
    if (!FICHAS.length) { error('No existen rostros enrolados.'); return; }

    mostrarBloqueGeo();
    setTimeout(() => startManualGeoLocate(), 150);

    $('persona').textContent = '';
    $('btn').disabled = true;
    frames = []; setProgress();
    $('chip').textContent = 'Mire de frente';

    escaneando = true;
    loopId = requestAnimationFrame(loop);
};

$('btnGeoManual').addEventListener('click', startManualGeoLocate);
$('btnGeoRetry').addEventListener('click', startManualGeoLocate);
$('btnGeoSettings').addEventListener('click', openAndroidLocationSettings);
$('btnGeoOtherBrowser').addEventListener('click', openAlternateBrowser);

paintBrowserInfo();
geoPermissionState();

(async () => {
    try {
        $('status').textContent = '1/3 · Librería facial...';
        await cargarScript(FACEAPI_URL);
        $('status').textContent = '2/3 · Modelos...';
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
            faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
            faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
        ]);
        $('status').textContent = '3/3 · Cámara...';
        await abrirCamara();
        $('status').textContent = 'Reconocimiento facial listo · ' + FICHAS.length + ' rostro(s) cargado(s).';
        $('chip').textContent = BLOQUEADO ? 'Marcación bloqueada' : 'Listo para timbrar';

        $('btn').disabled = BLOQUEADO || FICHAS.length === 0;

        if (BLOQUEADO) {
            $('btn').innerHTML = '<i class="fas fa-lock"></i> No puede marcar';
        }
    } catch (e) {
        error(e.message);
        $('status').textContent = 'Reconocimiento facial no disponible.';
    }
})();
</script>

<?php rrhh_footer(); ?>