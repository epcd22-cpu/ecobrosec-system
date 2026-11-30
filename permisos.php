<?php
// ============================================================
// permisos.php — v13
// + 4 permisos .editar para las pestañas de Configuración RRHH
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

        // ─── RRHH · PÁGINAS SIN PESTAÑAS ───
        'rrhh.enrolamiento'  => ['[PÁGINA] Enrolamiento Facial',       'fa-user-check'],
        'rrhh.asistencia'    => ['[PÁGINA] Control de Asistencia',     'fa-clock'],
        'rrhh.horarios'      => ['[PÁGINA] Horarios',                  'fa-business-time'],
        'rrhh.solicitudes'   => ['[PÁGINA] Gestión de Solicitudes',    'fa-file-lines'],
        'rrhh.geocercas'     => ['[PÁGINA] Validar Geocercas',         'fa-crosshairs'],
        'rrhh.nomina'        => ['[PÁGINA] Nómina',                    'fa-user-tie'],
        'rrhh.oficinas'      => ['[PÁGINA] Oficinas',                  'fa-building'],
         'rrhh.permisos'            => ['[PÁGINA] Permisos de horario',         'fa-clock'],
        'rrhh.permisos.solicitar'  => ['[ACCIÓN] Permisos · Solicitar',        'fa-paper-plane'],
        'rrhh.permisos.aprobar'    => ['[ACCIÓN] Permisos · Aprobar/Rechazar', 'fa-check-double'],

        // ─── RRHH · PESTAÑAS DE CONFIGURACIÓN ───
        'rrhh.config.personal'             => ['[PESTAÑA] Config · Personal',                'fa-id-card'],
        'rrhh.config.personal.editar'      => ['[ACCIÓN] Personal · Editar',                 'fa-pen'],

        'rrhh.config.horarios'             => ['[PESTAÑA] Config · Horarios',                'fa-calendar-week'],
        'rrhh.config.horarios.editar'      => ['[ACCIÓN] Horarios · Editar',                 'fa-pen'],

        'rrhh.config.dias'                 => ['[PESTAÑA] Config · Días no laborables',      'fa-calendar-xmark'],
        'rrhh.config.dias.editar'          => ['[ACCIÓN] Días no laborables · Editar',       'fa-pen'],

        'rrhh.config.ubicaciones'          => ['[PESTAÑA] Config · Ubicaciones',             'fa-location-dot'],
        'rrhh.config.ubicaciones.editar'   => ['[ACCIÓN] Ubicaciones · Editar',              'fa-pen'],

        // ─── RRHH · PESTAÑAS DE VACACIONES ───
        'rrhh.vacaciones.calendario' => ['[PESTAÑA] Vacaciones · Calendario', 'fa-calendar-alt'],
        'rrhh.vacaciones.gestion'    => ['[PESTAÑA] Vacaciones · Gestión',    'fa-user-clock'],
        'rrhh.vacaciones.politica'   => ['[PESTAÑA] Vacaciones · Política',   'fa-file-shield'],

        // ─── RRHH · PESTAÑAS DE MARCACIONES ───
        'rrhh.marcaciones.mi_asistencia' => ['[PESTAÑA] Marcaciones · Mi asistencia',        'fa-user-clock'],
        'rrhh.marcaciones.empleados'     => ['[PESTAÑA] Marcaciones · Asistencia empleados', 'fa-users'],
        'rrhh.marcaciones.detalle'       => ['[PESTAÑA] Marcaciones · Detalle de timbrajes', 'fa-list'],

        // ─── RRHH · PESTAÑAS DE DÍAS LABORADOS ───
        'rrhh.dias.mi_asistencia'        => ['[PESTAÑA] Días Laborados · Mi asistencia',       'fa-calendar-check'],
        'rrhh.dias.empleados'            => ['[PESTAÑA] Días Laborados · Todos los empleados', 'fa-users'],

        // Cuenta
        'cuenta.password'   => ['Mi Cuenta · Cambiar contraseña', 'fa-key'],
    ];

    $GLOBALS['ROLES_DISPONIBLES'] = [
        'administrador',
        'supervisor',
        'jefe_operaciones',
        'jefatura_general',
        'asistente_administrativo',
        'ejecutivo',
    ];

    // ─── ETIQUETAS LEGIBLES ───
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
            'sms.index','sms.colas','sms.plantillas','sms.reportes',
            'correo.campanas','correo.plantillas','correo.reportes',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.horarios','rrhh.solicitudes','rrhh.oficinas',
            'rrhh.config.personal','rrhh.config.personal.editar',
            'rrhh.config.horarios','rrhh.config.horarios.editar',
            'rrhh.config.dias','rrhh.config.dias.editar',
            'rrhh.config.ubicaciones','rrhh.config.ubicaciones.editar',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'jefe_operaciones' => [
            'sms.index','sms.colas','sms.plantillas','sms.puertos','sms.chips','sms.reportes','sms.herramientas',
            'correo.campanas','correo.plantillas','correo.reportes',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.horarios','rrhh.solicitudes','rrhh.geocercas','rrhh.oficinas',
            'rrhh.config.personal','rrhh.config.personal.editar',
            'rrhh.config.horarios','rrhh.config.horarios.editar',
            'rrhh.config.dias','rrhh.config.dias.editar',
            'rrhh.config.ubicaciones','rrhh.config.ubicaciones.editar',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'jefatura_general' => [
            'sms.index','sms.colas','sms.plantillas','sms.puertos','sms.chips','sms.reportes','sms.herramientas',
            'correo.campanas','correo.plantillas','correo.reportes','correo.cuentas',
            'ivr.config','ivr.reportes',
            'cuenta.password',
            'rrhh.enrolamiento','rrhh.asistencia','rrhh.horarios','rrhh.solicitudes','rrhh.geocercas','rrhh.nomina','rrhh.oficinas',
            'rrhh.config.personal','rrhh.config.personal.editar',
            'rrhh.config.horarios','rrhh.config.horarios.editar',
            'rrhh.config.dias','rrhh.config.dias.editar',
            'rrhh.config.ubicaciones','rrhh.config.ubicaciones.editar',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'asistente_administrativo' => [
            'cuenta.password',
            'usuarios',
            'rrhh.enrolamiento','rrhh.horarios','rrhh.solicitudes','rrhh.oficinas',
            'rrhh.config.personal','rrhh.config.personal.editar',
            'rrhh.config.horarios','rrhh.config.horarios.editar',
            'rrhh.config.dias','rrhh.config.dias.editar',
            'rrhh.config.ubicaciones','rrhh.config.ubicaciones.editar',
            'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion',
            'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
            'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
        ],

        'ejecutivo' => [
            'sms.index','sms.colas','sms.plantillas',
            'correo.campanas','correo.plantillas',
            'ivr.reportes',
            'cuenta.password',
            'rrhh.asistencia',
            // ✅ Ve las pestañas pero NO edita (sin .editar)
            'rrhh.config.dias',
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

    // ─── VERIFICAR PERMISO (con expansión de padre) ───
    if (!function_exists('tiene_permiso')) {
        function tiene_permiso($modulo) {
            $rol  = usuario_rol();
            $uid  = usuario_id();
            $mapa = $GLOBALS['PERMISOS'];

            if ($uid > 0) {
                $ov = permisos_overrides_usuario($uid);
                if (array_key_exists($modulo, $ov)) return $ov[$modulo] === 1;
            }

            if (isset($mapa[$rol])) {
                if (in_array('*', $mapa[$rol], true)) return true;
                foreach ($mapa[$rol] as $permitido) {
                    if ($permitido === $modulo) return true;
                    if (substr($permitido, -2) === '.*') {
                        $prefijo = substr($permitido, 0, -1);
                        if (strpos($modulo, $prefijo) === 0) return true;
                    }
                }
            }

            // Expansión de padre → si tiene alguna hija, tiene el padre
            $hijos = [
                'rrhh.config'      => ['rrhh.config.personal','rrhh.config.horarios','rrhh.config.dias','rrhh.config.ubicaciones'],
                'rrhh.marcaciones' => ['rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle'],
                'rrhh.vacaciones'  => ['rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica'],
                'rrhh.dias'        => ['rrhh.dias.mi_asistencia','rrhh.dias.empleados'],
            ];

            if (isset($hijos[$modulo])) {
                foreach ($hijos[$modulo] as $hijo) {
                    if (tiene_permiso($hijo)) return true;
                }
            }

            return false;
        }
    }

    if (!function_exists('tiene_permiso_alguna')) {
        function tiene_permiso_alguna(array $modulos): bool {
            foreach ($modulos as $mod) {
                if (tiene_permiso($mod)) return true;
            }
            return false;
        }
    }

    if (!function_exists('requiere_permiso')) {
        function requiere_permiso($modulo, $redirigir = '/rem_system/sistema-sms/index.php') {
            if (tiene_permiso($modulo)) return;
            header('Location: ' . $redirigir . '?err=sin_permiso');
            exit;
        }
    }

    if (!function_exists('guardar_permisos')) {
        function guardar_permisos($mapa) {
            $file = __DIR__ . '/permisos.json';
            return @file_put_contents($file, json_encode($mapa, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
        }
    }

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
                'RRHH · Páginas sin pestañas' => [
                    'rrhh.enrolamiento','rrhh.asistencia','rrhh.horarios',
                    'rrhh.solicitudes','rrhh.geocercas','rrhh.nomina','rrhh.oficinas',
                ],
                'RRHH · Pestañas de Configuración' => [
                    'rrhh.config.personal','rrhh.config.personal.editar',
                    'rrhh.config.horarios','rrhh.config.horarios.editar',
                    'rrhh.config.dias','rrhh.config.dias.editar',
                    'rrhh.config.ubicaciones','rrhh.config.ubicaciones.editar',
                ],
                'RRHH · Pestañas de Vacaciones' => [
                    'rrhh.vacaciones.calendario','rrhh.vacaciones.gestion','rrhh.vacaciones.politica',
                ],
                'RRHH · Pestañas de Marcaciones' => [
                    'rrhh.marcaciones.mi_asistencia','rrhh.marcaciones.empleados','rrhh.marcaciones.detalle',
                ],
                'RRHH · Pestañas de Días Laborados' => [
                    'rrhh.dias.mi_asistencia','rrhh.dias.empleados',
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