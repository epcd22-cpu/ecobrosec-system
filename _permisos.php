<?php
// ============================================================
// permisos.php — Roles + Permisos individuales por usuario
// v10: RRHH con menú + pestañas 100% granulares
// ============================================================

if (!defined('COBROSEC_PERMISOS')) {
    define('COBROSEC_PERMISOS', 1);

    // ─── MÓDULOS DISPONIBLES ───
    $GLOBALS['MODULOS_DISPONIBLES'] = [
        // SMS
        'sms.index'         => ['SMS · Envío Masivo',     'fa-paper-plane'],
        'sms.colas'         => ['SMS · Colas de Envío',   'fa-layer-group'],
        'sms.plantillas'    => ['SMS · Plantillas',       'fa-file-alt'],
        'sms.puertos'       => ['SMS · Puertos',          'fa-broadcast-tower'],
        'sms.chips'         => ['SMS · Gestión de Chips', 'fa-sim-card'],
        'sms.reportes'      => ['SMS · Reportes',         'fa-chart-bar'],
        'sms.herramientas'  => ['SMS · Herramientas',     'fa-tools'],

        // Correo
        'correo.campanas'   => ['Correo · Mis Campañas',  'fa-bullhorn'],
        'correo.plantillas' => ['Correo · Plantillas',    'fa-file-alt'],
        'correo.reportes'   => ['Correo · Reportes',      'fa-chart-pie'],
        'correo.cuentas'    => ['Correo · Admin Cuentas', 'fa-users-cog'],

        // IVR
        'ivr.config'        => ['IVR · Configuración',    'fa-sliders'],
        'ivr.reportes'      => ['IVR · Reportes',         'fa-chart-line'],

        // Usuarios
        'usuarios'          => ['Usuarios · Gestión',     'fa-users'],
        'usuarios.roles'    => ['Usuarios · Roles y Permisos', 'fa-shield-halved'],

        // ─── RRHH · MENÚ (cada enlace del sidebar tiene su propio permiso) ───
        'rrhh.enrolamiento'  => ['RRHH · Enrolamiento Facial',       'fa-user-check'],
        'rrhh.asistencia'    => ['RRHH · Control de Asistencia',     'fa-clock'],
        'rrhh.marcaciones'   => ['RRHH · Control de Marcaciones',    'fa-list-check'],
        'rrhh.horarios'      => ['RRHH · Horarios',                  'fa-business-time'],
        'rrhh.config'        => ['RRHH · Configuración RRHH',        'fa-gear'],
        'rrhh.dias'          => ['RRHH · Días Laborados',            'fa-calendar-check'],
        'rrhh.vacaciones'    => ['RRHH · Vacaciones',                'fa-umbrella-beach'],
        'rrhh.solicitudes'   => ['RRHH · Gestión de Solicitudes',    'fa-file-lines'],
        'rrhh.geocercas'     => ['RRHH · Validar Geocercas',         'fa-crosshairs'],
        'rrhh.nomina'        => ['RRHH · Nómina',                    'fa-user-tie'],
        'rrhh.oficinas'      => ['RRHH · Oficinas',                  'fa-building'],

        // ─── RRHH · Permisos antiguos (compatibilidad, ya no se usan en menú) ───
        'rrhh.marcar'                => ['RRHH · Marcar mi asistencia (antiguo)',   'fa-clock'],
        'rrhh.ver_mi_asistencia'     => ['RRHH · Ver mi asistencia (antiguo)',      'fa-user-clock'],
        'rrhh.ver_equipo'            => ['RRHH · Ver asistencia del equipo (antiguo)','fa-users'],
        'rrhh.ajustar_marcaciones'   => ['RRHH · Corregir marcaciones (antiguo)',   'fa-pen'],
        'rrhh.eliminar_marcaciones'  => ['RRHH · Eliminar marcaciones (antiguo)',   'fa-trash-can'],
        'rrhh.gestionar_horarios'    => ['RRHH · Gestionar horarios (antiguo)',     'fa-business-time'],
        'rrhh.gestionar_ubicaciones' => ['RRHH · Gestionar ubicaciones (antiguo)',  'fa-location-dot'],
        'rrhh.aprobar_solicitudes'   => ['RRHH · Aprobar solicitudes (antiguo)',    'fa-file-circle-check'],
        'rrhh.ajustar_vacaciones'    => ['RRHH · Ajustar saldos (antiguo)',         'fa-umbrella-beach'],
        'rrhh.enrolar_rostros'       => ['RRHH · Enrolamiento (antiguo)',           'fa-user-check'],
        'rrhh.diagnosticos'          => ['RRHH · Diagnósticos (antiguo)',           'fa-stethoscope'],
        'rrhh.configurar'            => ['RRHH · Configurar RRHH (antiguo)',        'fa-cog'],

        // ─── RRHH · PESTAÑAS (visibilidad de tabs internas) ───
        'rrhh.config.personal'       => ['RRHH · Config · Personal',           'fa-id-card'],
        'rrhh.config.horarios'       => ['RRHH · Config · Horarios',           'fa-calendar-week'],
        'rrhh.config.dias'           => ['RRHH · Config · Días no laborables', 'fa-calendar-xmark'],
        'rrhh.config.ubicaciones'    => ['RRHH · Config · Ubicaciones',        'fa-location-dot'],

        'rrhh.vacaciones.calendario' => ['RRHH · Vacaciones · Calendario', 'fa-calendar-alt'],
        'rrhh.vacaciones.gestion'    => ['RRHH · Vacaciones · Gestión',    'fa-user-clock'],
        'rrhh.vacaciones.politica'   => ['RRHH · Vacaciones · Política',   'fa-file-shield'],

        'rrhh.marcaciones.mi_asistencia' => ['RRHH · Marcaciones · Mi asistencia',        'fa-user-clock'],
        'rrhh.marcaciones.empleados'     => ['RRHH · Marcaciones · Asistencia empleados', 'fa-users'],
        'rrhh.marcaciones.detalle'       => ['RRHH · Marcaciones · Detalle de timbrajes', 'fa-list'],

        'rrhh.dias.mi_asistencia'        => ['RRHH · Días Laborados · Mi asistencia',       'fa-calendar-check'],
        'rrhh.dias.empleados'            => ['RRHH · Días Laborados · Todos los empleados', 'fa-users'],

        // Cuenta
        'cuenta.password'   => ['Mi Cuenta · Cambiar contraseña', 'fa-key'],
    ];

    // ▼ Roles disponibles
    $GLOBALS['ROLES_DISPONIBLES'] = [
        'administrador',
        'supervisor',
        'jefe_operaciones',
        'jefatura_general',
        'asistente_administrativo',
        'ejecutivo',
    ];

    // ─── ETIQUETAS LEGIBLES POR ROL ───
    if (!function_exists('etiquetaRol')) {
        function etiquetaRol(string $rol): string {
            static $map = [
                'administrador'            => 'Administrador',
                'supervisor'               => 'Supervisor',
                'jefe_operaciones'         => 'Jefe de Operaciones',
                'jefatura_general'         => 'Jefatura General',
                'asistente_administrativo' => 'Asistente Administrativo',
                'ejecutivo'                => 'Ejecutivo',
            ];
            return $map[strtolower(trim($rol))] ?? ucfirst(str_replace('_', ' ', $rol));
        }
    }

    // ─── PERMISOS POR DEFECTO ───
    $__default = [
        'administrador' => ['*'],

        'supervisor' => [
            'sms.index','sms.colas','sms.plantillas','sms.puertos','sms.chips','sms.reportes',
            'correo.campanas','correo.plantillas','correo.reportes',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            // RRHH menú
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.marcaciones','rrhh.horarios',
            'rrhh.config','rrhh.dias','rrhh.vacaciones','rrhh.solicitudes','rrhh.geocercas','rrhh.oficinas',
            // RRHH pestañas (todas)
            'rrhh.config.personal','rrhh.config.horarios','rrhh.config.dias','rrhh.config.ubicaciones',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'jefe_operaciones' => [
            'sms.index','sms.colas','sms.plantillas','sms.puertos','sms.chips','sms.reportes','sms.herramientas',
            'correo.campanas','correo.plantillas','correo.reportes',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            // RRHH menú (sin config, sin oficinas, sin nómina, sin geocercas)
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.marcaciones','rrhh.horarios',
            'rrhh.dias','rrhh.vacaciones',
            // RRHH pestañas (algunas)
            'rrhh.config.personal',
            'rrhh.vacaciones.calendario',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'jefatura_general' => [
            'sms.index','sms.colas','sms.plantillas','sms.puertos','sms.chips','sms.reportes','sms.herramientas',
            'correo.campanas','correo.plantillas','correo.reportes','correo.cuentas',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            // RRHH menú (todo)
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.marcaciones','rrhh.horarios',
            'rrhh.config','rrhh.dias','rrhh.vacaciones','rrhh.solicitudes','rrhh.geocercas','rrhh.nomina','rrhh.oficinas',
            // RRHH pestañas (todas)
            'rrhh.config.personal','rrhh.config.horarios','rrhh.config.dias','rrhh.config.ubicaciones',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'asistente_administrativo' => [
            'cuenta.password',
            'usuarios',
            // RRHH menú
            'rrhh.enrolamiento','rrhh.marcaciones','rrhh.horarios',
            'rrhh.config','rrhh.dias','rrhh.vacaciones','rrhh.solicitudes','rrhh.oficinas',
            // RRHH pestañas
            'rrhh.config.personal','rrhh.config.horarios','rrhh.config.dias','rrhh.config.ubicaciones',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'ejecutivo' => [
            'sms.index','sms.colas','sms.plantillas',
            'correo.campanas','correo.plantillas',
            'ivr.reportes',
            'cuenta.password',
            // RRHH menú (mínimo)
            'rrhh.asistencia','rrhh.marcaciones','rrhh.dias','rrhh.vacaciones',
            // RRHH pestañas (mínimas)
            'rrhh.vacaciones.calendario',
            'rrhh.marcaciones.mi_asistencia',
            'rrhh.dias.mi_asistencia',
        ],
    ];

    $__file = __DIR__ . '/permisos.json';
    if (file_exists($__file)) {
        $__json = @file_get_contents($__file);
        $__data = json_decode($__json, true);
        $GLOBALS['PERMISOS'] = (is_array($__data) && !empty($__data)) ? $__data : $__default;
    } else {
        $GLOBALS['PERMISOS'] = $__default;
    }

    // ─── CONEXIÓN ───
    if (!function_exists('permisos_db')) {
        function permisos_db() {
            static $pdo = null;
            if ($pdo !== null) return $pdo;
            try {
                $pdo = new PDO(
                    "mysql:host=localhost;dbname=cobrosec_db;charset=utf8mb4",
                    "cobrosec_admin",
                    "Cobros*001",
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
                );
            } catch (Throwable $e) {
                $pdo = false;
            }
            return $pdo;
        }
    }

    // ─── SESIÓN ───
    if (!function_exists('usuario_rol')) {
        function usuario_rol() {
            if (session_status() === PHP_SESSION_NONE) session_start();
            return $_SESSION['empleado_rol'] ?? 'ejecutivo';
        }
    }
    if (!function_exists('usuario_id')) {
        function usuario_id() {
            if (session_status() === PHP_SESSION_NONE) session_start();
            return (int)($_SESSION['empleado_id'] ?? 0);
        }
    }

    // ─── OVERRIDES POR USUARIO ───
    if (!function_exists('permisos_overrides_usuario')) {
        function permisos_overrides_usuario($id = null) {
            static $cache = [];
            $id = $id === null ? usuario_id() : (int)$id;
            if ($id <= 0) return [];
            if (array_key_exists($id, $cache)) return $cache[$id];

            $pdo = permisos_db();
            if (!$pdo) { $cache[$id] = []; return []; }

            try {
                $st = $pdo->prepare("SELECT modulo, permitido FROM usuarios_permisos WHERE id_usuario = ?");
                $st->execute([$id]);
                $res = [];
                foreach ($st->fetchAll() as $r) $res[$r['modulo']] = (int)$r['permitido'];
                $cache[$id] = $res;
                return $res;
            } catch (Throwable $e) {
                $cache[$id] = [];
                return [];
            }
        }
    }

    // ─── VERIFICAR PERMISO ───
    if (!function_exists('tiene_permiso')) {
        function tiene_permiso($modulo) {
            $rol  = usuario_rol();
            $uid  = usuario_id();
            $mapa = $GLOBALS['PERMISOS'];

            if ($uid > 0) {
                $ov = permisos_overrides_usuario($uid);
                if (array_key_exists($modulo, $ov)) return $ov[$modulo] === 1;
            }

            if (!isset($mapa[$rol])) return false;
            if (in_array('*', $mapa[$rol], true)) return true;
            foreach ($mapa[$rol] as $permitido) {
                if ($permitido === $modulo) return true;
                if (substr($permitido, -2) === '.*') {
                    $prefijo = substr($permitido, 0, -1);
                    if (strpos($modulo, $prefijo) === 0) return true;
                }
            }
            return false;
        }
    }

    // ─── GUARDIA ───
    if (!function_exists('requiere_permiso')) {
        function requiere_permiso($modulo, $redirigir = '/rem_system/sistema-sms/index.php') {
            if (tiene_permiso($modulo)) return;
            header('Location: ' . $redirigir . '?err=sin_permiso');
            exit;
        }
    }

    // ─── GUARDAR PERMISOS DE ROL ───
    if (!function_exists('guardar_permisos')) {
        function guardar_permisos($mapa) {
            $file = __DIR__ . '/permisos.json';
            return @file_put_contents($file, json_encode($mapa, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
        }
    }

    // ─── GUARDAR OVERRIDES DE USUARIO ───
    if (!function_exists('guardar_permisos_usuario')) {
        function guardar_permisos_usuario($id_usuario, $overrides) {
            $pdo = permisos_db();
            if (!$pdo) return false;
            $id_usuario = (int)$id_usuario;
            if ($id_usuario <= 0) return false;

            try {
                $pdo->beginTransaction();
                $pdo->prepare("DELETE FROM usuarios_permisos WHERE id_usuario = ?")->execute([$id_usuario]);
                if (!empty($overrides)) {
                    $st = $pdo->prepare("INSERT INTO usuarios_permisos (id_usuario, modulo, permitido) VALUES (?, ?, ?)");
                    foreach ($overrides as $mod => $val) {
                        if (!isset($GLOBALS['MODULOS_DISPONIBLES'][$mod])) continue;
                        if ($val !== 0 && $val !== 1) continue;
                        $st->execute([$id_usuario, $mod, $val]);
                    }
                }
                $pdo->commit();
                return true;
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                return false;
            }
        }
    }

    // ─── LISTA DE USUARIOS ───
    if (!function_exists('permisos_lista_usuarios')) {
        function permisos_lista_usuarios() {
            $pdo = permisos_db();
            if (!$pdo) return [];
            try {
                $st = $pdo->query("SELECT id_usuario, usuario, nombre, apellido, rol, estado FROM usuarios_sistema ORDER BY nombre ASC, apellido ASC");
                return $st->fetchAll();
            } catch (Throwable $e) { return []; }
        }
    }

    // ─── AGRUPACIÓN VISUAL ───
    if (!function_exists('permisos_grupos')) {
        function permisos_grupos(): array {
            return [
                'SMS / Mensajes' => [
                    'sms.index','sms.colas','sms.plantillas','sms.puertos',
                    'sms.chips','sms.reportes','sms.herramientas',
                ],
                'Correos' => [
                    'correo.campanas','correo.plantillas','correo.reportes','correo.cuentas',
                ],
                'Planificación IVR' => [
                    'ivr.config','ivr.reportes',
                ],
                'RRHH · Menú' => [
                    'rrhh.enrolamiento','rrhh.asistencia','rrhh.marcaciones','rrhh.horarios',
                    'rrhh.config','rrhh.dias','rrhh.vacaciones','rrhh.solicitudes',
                    'rrhh.geocercas','rrhh.nomina','rrhh.oficinas',
                ],
                'RRHH · Configuración — Pestañas' => [
                    'rrhh.config.personal','rrhh.config.horarios',
                    'rrhh.config.dias','rrhh.config.ubicaciones',
                ],
                'RRHH · Vacaciones — Pestañas' => [
                    'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
                ],
                'RRHH · Marcaciones — Pestañas' => [
                    'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
                ],
                'RRHH · Días Laborados — Pestañas' => [
                    'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
                ],
                'RRHH · Permisos antiguos (compatibilidad)' => [
                    'rrhh.marcar','rrhh.ver_mi_asistencia','rrhh.ver_equipo',
                    'rrhh.ajustar_marcaciones','rrhh.eliminar_marcaciones',
                    'rrhh.gestionar_horarios','rrhh.gestionar_ubicaciones',
                    'rrhh.aprobar_solicitudes','rrhh.ajustar_vacaciones',
                    'rrhh.enrolar_rostros','rrhh.diagnosticos','rrhh.configurar',
                ],
                'Usuarios' => [
                    'usuarios','usuarios.roles',
                ],
                'Cuenta' => [
                    'cuenta.password',
                ],
            ];
        }
    }
}