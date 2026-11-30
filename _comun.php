<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Núcleo común
 * Ubicación: /rem_system/modules/RRHH1/_comun.php
 * Conexión PDO a cobrosec_db + helpers + CSRF. No imprime nada.
 * v2: helpers rrhh_puede_alguna() y rrhh_exigir_alguna() para páginas con pestañas.
 * v3: rrhh_horario_del_dia() unificada — lee de rrhh_asignaciones_semana
 *     (tabla nueva del editor) con fallback a rrhh_asignaciones_laborales.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.gc_maxlifetime', 28800);
    ini_set('session.cookie_lifetime', 28800);
    session_set_cookie_params([
        'lifetime' => 28800,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}
date_default_timezone_set('America/Guayaquil');

$__permisos = __DIR__ . '/../../sistema-sms/permisos.php';
if (is_file($__permisos)) require_once $__permisos;

/* ─── Sesión guard ─── */
if (empty($_SESSION['empleado_logueado']) || empty($_SESSION['empleado_id'])) {
    $esAjax = (($_GET['ajax'] ?? '') === '1');
    if ($esAjax) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'mensaje' => 'Sesión expirada.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    header('Location: /rem_system/login_empleados.php?err=sesion_expirada');
    exit;
}

/* ─── PDO ─── */
if (!function_exists('rrhh_db')) {
    function rrhh_db(): PDO {
        static $pdo = null;
        if ($pdo instanceof PDO) return $pdo;
        $pdo = new PDO(
            "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
            "cobrosec_admin",
            "Cobros*001",
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        return $pdo;
    }
}

/* ─── Escape HTML ─── */
if (!function_exists('h')) {
    function h($v): string {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }
}

/* ─── JSON ─── */
if (!function_exists('rrhh_json')) {
    function rrhh_json(array $data, int $status = 200): never {
        if (ob_get_level()) ob_clean();
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

/* ─── Sesión helpers ─── */
if (!function_exists('rrhh_usuario_id'))     { function rrhh_usuario_id(): int    { return (int)($_SESSION['empleado_id'] ?? 0); } }
if (!function_exists('rrhh_usuario_rol'))    { function rrhh_usuario_rol(): string { return (string)($_SESSION['empleado_rol'] ?? 'ejecutivo'); } }
if (!function_exists('rrhh_usuario_nombre')) { function rrhh_usuario_nombre(): string { return (string)($_SESSION['empleado_nombre'] ?? 'Usuario'); } }

if (!function_exists('rrhh_usuario_actual')) {
    function rrhh_usuario_actual(): ?array {
        static $cache = null;
        if ($cache !== null) return $cache;
        $id = rrhh_usuario_id();
        if ($id <= 0) return null;
        $st = rrhh_db()->prepare("
            SELECT id_usuario, cedula, nombre, apellido, usuario, correo, rol, estado,
                   oficina_id, telefono, fecha_nacimiento, modalidad,
                   horas_extra_acumulables, dias_vacaciones_acumulados
            FROM usuarios_sistema WHERE id_usuario = ? LIMIT 1
        ");
        $st->execute([$id]);
        return $cache = ($st->fetch() ?: null);
    }
}

/* ─── CSRF ─── */
if (!function_exists('rrhh_csrf')) {
    function rrhh_csrf(): string {
        if (empty($_SESSION['rrhh_csrf'])) $_SESSION['rrhh_csrf'] = bin2hex(random_bytes(32));
        return (string)$_SESSION['rrhh_csrf'];
    }
}
if (!function_exists('rrhh_check_csrf')) {
    function rrhh_check_csrf(): void {
        $got = (string)($_POST['csrf'] ?? '');
        if (!hash_equals((string)($_SESSION['rrhh_csrf'] ?? ''), $got)) {
            throw new RuntimeException('Sesión vencida. Recargue la página.');
        }
    }
}

/* ─── Metadata ─── */
if (!function_exists('rrhh_tabla_existe')) {
    function rrhh_tabla_existe(string $tabla): bool {
        $st = rrhh_db()->prepare("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? LIMIT 1");
        $st->execute([$tabla]);
        return (bool)$st->fetchColumn();
    }
}
if (!function_exists('rrhh_columnas')) {
    function rrhh_columnas(string $tabla): array {
        static $cache = [];
        if (isset($cache[$tabla])) return $cache[$tabla];
        $st = rrhh_db()->prepare("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? ORDER BY ORDINAL_POSITION");
        $st->execute([$tabla]);
        $out = [];
        foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $c) $out[(string)$c] = true;
        return $cache[$tabla] = $out;
    }
}

/* ─── Tiempo ─── */
if (!function_exists('rrhh_minutos')) {
    function rrhh_minutos(string $hhmm): int {
        [$h, $m] = array_map('intval', explode(':', substr($hhmm, 0, 5)));
        return $h * 60 + $m;
    }
}
if (!function_exists('rrhh_fmt_minutos')) {
    function rrhh_fmt_minutos(int $min): string {
        $sign = $min < 0 ? '-' : '';
        $min = abs($min);
        return $sign . sprintf('%02d:%02d', intdiv($min, 60), $min % 60);
    }
}

/* ─── GEO ─── */
if (!function_exists('rrhh_haversine')) {
    function rrhh_haversine(float $lat1, float $lon1, float $lat2, float $lon2): float {
        $R = 6371000.0;
        $p1 = deg2rad($lat1); $p2 = deg2rad($lat2);
        $dp = deg2rad($lat2 - $lat1);
        $dl = deg2rad($lon2 - $lon1);
        $a = sin($dp/2)**2 + cos($p1)*cos($p2)*sin($dl/2)**2;
        return 2 * $R * atan2(sqrt($a), sqrt(1 - $a));
    }
}

/* ═══════════════════════════════════════════════════════
   PERMISOS · Helpers para archivos RRHH
   ═══════════════════════════════════════════════════════ */

if (!function_exists('rrhh_puede')) {
    function rrhh_puede(string $modulo): bool {
        $alias = [
            'rrhh.marcar'                => 'rrhh.asistencia',
            'rrhh.ver_mi_asistencia'     => 'rrhh.asistencia',
            'rrhh.ver_equipo'            => 'rrhh.marcaciones.empleados',
            'rrhh.ajustar_marcaciones'   => 'rrhh.marcaciones.empleados',
            'rrhh.eliminar_marcaciones'  => 'rrhh.marcaciones.empleados',
            'rrhh.gestionar_horarios'    => 'rrhh.horarios',
            'rrhh.gestionar_ubicaciones' => 'rrhh.config.ubicaciones',
            'rrhh.aprobar_solicitudes'   => 'rrhh.solicitudes',
            'rrhh.ajustar_vacaciones'    => 'rrhh.vacaciones.gestion',
            'rrhh.enrolar_rostros'       => 'rrhh.enrolamiento',
            'rrhh.diagnosticos'          => 'rrhh.geocercas',
            'rrhh.configurar'            => 'rrhh.config',
        ];

        $moduloReal = $alias[$modulo] ?? $modulo;

        if (function_exists('tiene_permiso')) {
            return (bool)tiene_permiso($moduloReal);
        }
        $perm = __DIR__ . '/../../sistema-sms/permisos.php';
        if (is_file($perm)) {
            require_once $perm;
            if (function_exists('tiene_permiso')) {
                return (bool)tiene_permiso($moduloReal);
            }
        }
        return false;
    }
}

if (!function_exists('rrhh_exigir')) {
    function rrhh_exigir(string $modulo): void {
        if (!rrhh_puede($modulo)) {
            http_response_code(403);
            exit('Acceso denegado: ' . htmlspecialchars($modulo));
        }
    }
}

if (!function_exists('rrhh_puede_alguna')) {
    function rrhh_puede_alguna(array $modulos): bool {
        foreach ($modulos as $mod) {
            if (rrhh_puede($mod)) return true;
        }
        return false;
    }
}

if (!function_exists('rrhh_exigir_alguna')) {
    function rrhh_exigir_alguna(array $modulos, string $mensaje = 'Acceso denegado'): void {
        if (!rrhh_puede_alguna($modulos)) {
            http_response_code(403);
            exit($mensaje);
        }
    }
}

/* ═══════════════════════════════════════════════════════
   HORARIO DEL DÍA · versión unificada v3
   Lee PRIMERO de rrhh_asignaciones_semana (tabla nueva del
   editor semanal) y cae a rrhh_asignaciones_laborales como
   fallback para compatibilidad con datos históricos.
   ═══════════════════════════════════════════════════════ */

if (!function_exists('rrhh_horario_del_dia')) {
    function rrhh_horario_del_dia(int $uid, string $fecha): ?array {
        $pdo = rrhh_db();

        // ─── 1. Excepción específica del día ───
        if (rrhh_tabla_existe('rrhh_horario_excepciones')) {
            $st = $pdo->prepare("
                SELECT h.* FROM rrhh_horario_excepciones e
                INNER JOIN rrhh_horarios h ON h.id = e.horario_id
                WHERE e.usuario_id = ? AND e.fecha = ? AND e.activo = 1
                LIMIT 1
            ");
            $st->execute([$uid, $fecha]);
            $ex = $st->fetch();
            if ($ex) return $ex;
        }

        $dow = (int)(new DateTimeImmutable($fecha))->format('N'); // 1=Lun ... 7=Dom

        // ─── 2. Tabla NUEVA: rrhh_asignaciones_semana ───
        if (rrhh_tabla_existe('rrhh_asignaciones_semana')) {
            try {
                $st = $pdo->prepare("
                    SELECT h.*, a.dias_semana
                    FROM rrhh_asignaciones_semana a
                    INNER JOIN rrhh_horarios h ON h.id = a.horario_id
                    INNER JOIN rrhh_semanas  s ON s.id = a.semana_id
                    WHERE a.usuario_id = ?
                      AND a.activo = 1
                      AND h.activo = 1
                      AND s.estado IN ('APLICADA','CERRADA')
                      AND ? BETWEEN s.fecha_inicio AND s.fecha_fin
                    ORDER BY a.id DESC
                ");
                $st->execute([$uid, $fecha]);
                foreach ($st->fetchAll() as $h) {
                    $dias = array_map('intval', array_filter(explode(',', (string)$h['dias_semana'])));
                    if (in_array($dow, $dias, true)) return $h;
                }
            } catch (Throwable $e) {
                // Si falla la tabla nueva, seguimos al fallback
            }
        }

        // ─── 3. Tabla VIEJA: rrhh_asignaciones_laborales (fallback) ───
        if (rrhh_tabla_existe('rrhh_asignaciones_laborales')) {
            $st = $pdo->prepare("
                SELECT h.*, a.dias_semana
                FROM rrhh_asignaciones_laborales a
                INNER JOIN rrhh_horarios h ON h.id = a.horario_id
                WHERE a.usuario_id = ? AND a.activo = 1
                  AND h.activo = 1
                  AND (a.fecha_desde IS NULL OR a.fecha_desde <= ?)
                  AND (a.fecha_hasta IS NULL OR a.fecha_hasta >= ?)
                ORDER BY h.hora_entrada ASC
            ");
            $st->execute([$uid, $fecha, $fecha]);
            foreach ($st->fetchAll() as $h) {
                $dias = array_map('intval', array_filter(explode(',', (string)$h['dias_semana'])));
                if (in_array($dow, $dias, true)) return $h;
            }
        }

        return null;
    }
}