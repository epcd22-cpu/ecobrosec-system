<?php
// ==================================================
// MENU LATERAL - COBROSEC · v28
// Ubicación: /rem_system/sistema-sms/menu.php
// v28: + Plantillas de Audio en el submenú IVR + Carga de FontAwesome
// ==================================================

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.gc_maxlifetime', 28800);
    ini_set('session.cookie_lifetime', 28800);
    ini_set('session.gc_probability', 1);
    ini_set('session.gc_divisor', 100);

    session_set_cookie_params([
        'lifetime' => 28800,
        'path'     => '/',
        'domain'   => '',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

if (empty($_SESSION['empleado_logueado']) || empty($_SESSION['empleado_id'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }
    @session_destroy();
    header('Location: /rem_system/login_empleados.php?err=sesion_expirada');
    exit;
}

if (isset($_COOKIE[session_name()]) && !headers_sent()) {
    setcookie(session_name(), $_COOKIE[session_name()], [
        'expires'  => time() + 28800,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

require_once __DIR__ . '/permisos.php';

$ruta_actual   = $_SERVER['REQUEST_URI'] ?? '';
$pagina_actual = basename(parse_url($ruta_actual, PHP_URL_PATH));

$en_sms       = (strpos($ruta_actual, '/sistema-sms/') !== false);
$en_correo    = (strpos($ruta_actual, '/correo/') !== false);
$en_rrhh      = (strpos($ruta_actual, '/modules/RRHH1/') !== false);
$en_ivr       = (strpos($ruta_actual, '/modules/ivr/') !== false);
$en_empleados = ($pagina_actual === 'empleados.php') && (strpos($ruta_actual, '/correo/') === false);

$URL_SMS  = '/rem_system/sistema-sms/';
$URL_ROOT = '/rem_system/';
$URL_IVR  = '/rem_system/modules/ivr/';

$URL_CORREO_BASE       = '/rem_system/correo/public/';
$URL_CORREO_CAMPANAS   = $URL_CORREO_BASE . 'subir_csv.php';
$URL_CORREO_PLANTILLAS = $URL_CORREO_BASE . 'gestionar_plantillas.php';
$URL_CORREO_REPORTES   = $URL_CORREO_BASE . 'reportes.php';
$URL_CORREO_CUENTAS    = $URL_CORREO_BASE . 'admin_cuentas.php';

$URL_RRHH   = '/rem_system/modules/RRHH1/';
$URL_NOMINA = '/rem_system/sistema-sms/nomina.php';

$URL_USUARIOS_LISTA = '/rem_system/empleados.php';
$URL_ROLES          = $URL_SMS . 'roles.php';
$URL_MI_CUENTA      = $URL_SMS . 'mi_cuenta.php';

$paginas_sms = ['index.php','colas.php','plantillas.php','puertos.php','chips.php','reportes.php','api_puertos.php','api_chips.php','procesar_cola.php','worker_cola.php','enviar.php'];
$es_pagina_sms = in_array($pagina_actual, $paginas_sms) && $en_sms;

$paginas_test = ['test_tunnel.php','diagnostico_envio.php','test_plantilla.php','check.php','probar_sms.php'];
$es_pagina_test = in_array($pagina_actual, $paginas_test) && $en_sms;

$paginas_planificacion = ['planificacion.php','planificacion_reportes.php','api_planificacion.php'];
$es_pagina_planificacion = in_array($pagina_actual, $paginas_planificacion) && $en_sms;

$es_pagina_colas   = in_array($pagina_actual, ['colas.php','procesar_cola.php','worker_cola.php']) && $en_sms;
$es_pagina_puertos = in_array($pagina_actual, ['puertos.php','api_puertos.php']) && $en_sms;
$es_pagina_chips   = in_array($pagina_actual, ['chips.php','api_chips.php']) && $en_sms;
$es_pagina_roles   = ($pagina_actual === 'roles.php') && $en_sms;
$es_pagina_cuenta  = ($pagina_actual === 'mi_cuenta.php') && $en_sms;
$es_pagina_nomina  = ($pagina_actual === 'nomina.php');

// Variables para el módulo IVR
$es_pagina_marcacion = ($pagina_actual === 'marcacion_automatica.php') && $en_ivr;
$es_pagina_ivr_plantillas = in_array($pagina_actual, ['plantillas.php', 'plantilla_editar.php']) && $en_ivr;

$es_correo_campanas   = ($pagina_actual === 'subir_csv.php') && $en_correo;
$es_correo_plantillas = ($pagina_actual === 'gestionar_plantillas.php') && $en_correo;
$es_correo_reportes   = ($pagina_actual === 'reportes.php') && $en_correo;
$es_correo_cuentas    = ($pagina_actual === 'admin_cuentas.php') && $en_correo;

$rrhh_asistencia_open  = $en_rrhh && in_array($pagina_actual, ['asistencia.php'], true);
$rrhh_marcaciones_open = $en_rrhh && in_array($pagina_actual, ['marcaciones.php'], true);
$rrhh_dias_open        = $en_rrhh && in_array($pagina_actual, ['dias_laborados.php'], true);
$rrhh_horarios_open    = $en_rrhh && in_array($pagina_actual, ['horarios.php'], true);
$rrhh_config_open      = $en_rrhh && in_array($pagina_actual, ['configuracion.php'], true);
$rrhh_enrolar_open     = $en_rrhh && in_array($pagina_actual, ['enrolamiento_facial.php'], true);
$rrhh_vacaciones_open  = $en_rrhh && in_array($pagina_actual, ['vacaciones.php'], true);
$rrhh_solicitudes_open = $en_rrhh && in_array($pagina_actual, ['solicitudes.php'], true);
$rrhh_geocercas_open   = $en_rrhh && (strpos($ruta_actual, '/diagnosticos/geocercas') !== false);
$rrhh_oficinas_open    = $en_rrhh && in_array($pagina_actual, ['oficinas.php'], true);
$rrhh_permisos_open    = $en_rrhh && in_array($pagina_actual, ['permisos_horario.php'], true);

$puertos_activos_count = 0;
$colas_pendientes      = 0;
$chips_total           = 0;
$planificadas_count    = 0;

if (function_exists('getPuertosConfigurados')) {
    try {
        foreach (getPuertosConfigurados() as $p) {
            if (($p['activo'] ?? 0) == 1) $puertos_activos_count++;
        }
    } catch (Exception $e) {}
}
if (function_exists('getDB')) {
    try {
        $pdo = getDB();
        $colas_pendientes   = (int)$pdo->query("SELECT COUNT(*) FROM campanas WHERE estado IN ('en_cola','ejecutando')")->fetchColumn();
        $chips_total        = (int)$pdo->query("SELECT COUNT(*) FROM chips")->fetchColumn();
        $planificadas_count = (int)$pdo->query("SELECT COUNT(*) FROM campanas WHERE estado='programada'")->fetchColumn();
    } catch (Exception $e) {}
}

$usuario_rol  = usuario_rol();
$usuario_nom  = $_SESSION['empleado_nombre'] ?? 'Usuario';
$usuario_user = $_SESSION['empleado_usuario'] ?? '';

$partes = preg_split('/\s+/', trim($usuario_nom));
$nombre_corto = $partes[0] ?? 'Usuario';
if (count($partes) > 1) {
    $nombre_corto .= ' ' . $partes[1];
}
if (mb_strlen($nombre_corto) > 22) {
    $nombre_corto = mb_substr($nombre_corto, 0, 20) . '…';
}

$iniciales = strtoupper(
    mb_substr($partes[0] ?? 'U', 0, 1) .
    mb_substr($partes[1] ?? '', 0, 1)
);

/* ═══════════════════════════════════════════════════════════
   PERMISOS
   ═══════════════════════════════════════════════════════════ */

// SMS
$P_sms_index      = tiene_permiso('sms.index');
$P_sms_colas      = tiene_permiso('sms.colas');
$P_sms_plantillas = tiene_permiso('sms.plantillas');
$P_sms_puertos    = tiene_permiso('sms.puertos');
$P_sms_chips      = tiene_permiso('sms.chips');
$P_sms_reportes   = tiene_permiso('sms.reportes');
$P_sms_test       = tiene_permiso('sms.herramientas');

// Correos
$P_correo_camp    = tiene_permiso('correo.campanas');
$P_correo_plant   = tiene_permiso('correo.plantillas');
$P_correo_rep     = tiene_permiso('correo.reportes');
$P_correo_cta     = tiene_permiso('correo.cuentas');
$P_correo         = $P_correo_camp || $P_correo_plant || $P_correo_rep || $P_correo_cta;

// Usuarios / IVR / Cuenta / WhatsApp
$P_usuarios       = tiene_permiso('usuarios');
$P_usuarios_roles = tiene_permiso('usuarios.roles');
$P_ivr            = tiene_permiso('ivr.config') || tiene_permiso('ivr.reportes');
$P_ivr_config     = tiene_permiso('ivr.config');
$P_ivr_rep        = tiene_permiso('ivr.reportes');
$P_cuenta         = tiene_permiso('cuenta.password');
$P_whatsapp       = tiene_permiso('whatsapp.acceso');

// ─── RRHH · Permisos de MENÚ (cada enlace tiene el suyo) ───
$P_rrhh_enrolamiento  = tiene_permiso('rrhh.enrolamiento');
$P_rrhh_asistencia    = tiene_permiso('rrhh.asistencia');
$P_rrhh_marcaciones_m = tiene_permiso('rrhh.marcaciones');
$P_rrhh_horarios_m    = tiene_permiso('rrhh.horarios');
$P_rrhh_config_m      = tiene_permiso('rrhh.config');
$P_rrhh_dias_m        = tiene_permiso('rrhh.dias');
$P_rrhh_vacaciones_m  = tiene_permiso('rrhh.vacaciones');
$P_rrhh_solicitudes   = tiene_permiso('rrhh.solicitudes');
$P_rrhh_geocercas     = tiene_permiso('rrhh.geocercas');
$P_rrhh_nomina        = tiene_permiso('rrhh.nomina');
$P_rrhh_oficinas      = tiene_permiso('rrhh.oficinas');
$P_rrhh_permisos      = tiene_permiso('rrhh.permisos');

$P_rrhh = $P_rrhh_enrolamiento || $P_rrhh_asistencia
       || $P_rrhh_marcaciones_m || $P_rrhh_horarios_m
       || $P_rrhh_config_m      || $P_rrhh_dias_m
       || $P_rrhh_vacaciones_m  || $P_rrhh_solicitudes
       || $P_rrhh_geocercas     || $P_rrhh_nomina
       || $P_rrhh_oficinas      || $P_rrhh_permisos;

$sms_open          = $es_pagina_sms || $es_pagina_test;
$herramientas_open = $es_pagina_test;
$correos_open      = $en_correo;
$usuarios_open     = $en_empleados || $es_pagina_roles;
$ivr_open          = $es_pagina_marcacion || $es_pagina_ivr_plantillas;
?>

<!-- ⚠️ SE AGREGA LA LIBRERÍA DE ICONOS AQUÍ PARA QUE FUNCIONE EN TODAS LAS PÁGINAS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<aside class="cobrosec-sidebar" id="cobrosecSidebar">

    <button class="sidebar-collapse-btn" id="btnCollapseSidebar" title="Colapsar / Ocultar (Ctrl+B)" type="button">
        <i class="fas fa-chevron-left"></i>
    </button>

    <div class="sidebar-brand">
        <div class="brand-icon" title="<?= htmlspecialchars(strtoupper($usuario_rol)) ?>">
            <i class="fas fa-sms"></i>
        </div>
        <div class="brand-text">
            <span class="brand-name">COBROSEC</span>
            <span class="brand-sub" title="<?= htmlspecialchars($usuario_nom) ?>">
                <?= htmlspecialchars($nombre_corto) ?>
            </span>
        </div>
    </div>

    <nav class="sidebar-nav">

        <!-- ══════════ COMUNICACIONES ══════════ -->
        <div class="nav-section">
            <div class="nav-section-title">COMUNICACIONES</div>

            <?php if ($P_sms_index || $P_sms_colas || $P_sms_plantillas || $P_sms_puertos || $P_sms_chips || $P_sms_reportes || $P_sms_test): ?>
            <div class="nav-item nav-item-collapse <?= $sms_open ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="SMS / Mensajes">
                <i class="fas fa-sms"></i>
                <span>SMS / Mensajes</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $sms_open ? 'show' : '' ?>" id="submenuSMS">
                <?php if ($P_sms_index): ?>
                    <a href="<?= $URL_SMS ?>index.php" class="nav-subitem <?= ($pagina_actual === 'index.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-paper-plane"></i> Envío Masivo</a>
                
                <?php endif; ?>
                <?php if ($P_sms_colas): ?>
                    <a href="<?= $URL_SMS ?>colas.php" class="nav-subitem <?= $es_pagina_colas ? 'active' : '' ?>"><i class="fas fa-layer-group"></i> Colas de Envío<?php if ($colas_pendientes > 0): ?><span class="nav-badge nav-badge-gold"><?= $colas_pendientes ?></span><?php endif; ?></a>
                <?php endif; ?>
                <?php if ($P_sms_plantillas): ?>
                    <a href="<?= $URL_SMS ?>plantillas.php" class="nav-subitem <?= ($pagina_actual === 'plantillas.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> Plantillas</a>
                <?php endif; ?>
                <?php if ($P_sms_puertos): ?>
                    <a href="<?= $URL_SMS ?>puertos.php" class="nav-subitem <?= $es_pagina_puertos ? 'active' : '' ?>"><i class="fas fa-broadcast-tower"></i> Puertos<?php if ($puertos_activos_count > 0): ?><span class="nav-badge nav-badge-green"><?= $puertos_activos_count ?></span><?php endif; ?></a>
                <?php endif; ?>
                <?php if ($P_sms_chips): ?>
                    <a href="<?= $URL_SMS ?>chips.php" class="nav-subitem <?= $es_pagina_chips ? 'active' : '' ?>"><i class="fas fa-sim-card"></i> Gestión de Chips<?php if ($chips_total > 0): ?><span class="nav-badge nav-badge-green"><?= $chips_total ?></span><?php endif; ?></a>
                <?php endif; ?>
                <?php if ($P_sms_reportes): ?>
                    <a href="<?= $URL_SMS ?>reportes.php" class="nav-subitem <?= ($pagina_actual === 'reportes.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Reportes</a>
                <?php endif; ?>

                <?php if ($P_sms_test): ?>
                <div class="nav-subitem-collapse <?= $herramientas_open ? 'active open' : '' ?>" onclick="toggleSubMenu(event)">
                    <i class="fas fa-tools"></i><span>Herramientas</span><i class="fas fa-chevron-right nav-arrow"></i>
                </div>
                <div class="nav-submenu nav-submenu-nested <?= $herramientas_open ? 'show' : '' ?>" id="submenuHerramientas">
                    <a href="<?= $URL_SMS ?>test_tunnel.php" class="nav-subitem <?= ($pagina_actual === 'test_tunnel.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-plug"></i> Test de Túnel</a>
                    <a href="<?= $URL_SMS ?>diagnostico_envio.php" class="nav-subitem <?= ($pagina_actual === 'diagnostico_envio.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-flask"></i> Diagnóstico</a>
                    <a href="<?= $URL_SMS ?>test_plantilla.php" class="nav-subitem <?= ($pagina_actual === 'test_plantilla.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-font"></i> Test Plantilla</a>
                    <a href="<?= $URL_SMS ?>check.php" class="nav-subitem <?= ($pagina_actual === 'check.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-heartbeat"></i> Verificar Sistema</a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ($P_correo): ?>
            <div class="nav-item nav-item-collapse <?= $correos_open ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="Correos">
                <i class="fas fa-envelope"></i>
                <span>Correos</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $correos_open ? 'show' : '' ?>" id="submenuCorreos">
                <?php if ($P_correo_camp): ?>
                    <a href="<?= $URL_CORREO_CAMPANAS ?>" class="nav-subitem <?= $es_correo_campanas ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Mis Campañas</a>
                <?php endif; ?>
                <?php if ($P_correo_plant): ?>
                    <a href="<?= $URL_CORREO_PLANTILLAS ?>" class="nav-subitem <?= $es_correo_plantillas ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> Plantillas</a>
                <?php endif; ?>
                <?php if ($P_correo_rep): ?>
                    <a href="<?= $URL_CORREO_REPORTES ?>" class="nav-subitem <?= $es_correo_reportes ? 'active' : '' ?>"><i class="fas fa-chart-pie"></i> Reportes</a>
                <?php endif; ?>
                <?php if ($P_correo_cta): ?>
                    <a href="<?= $URL_CORREO_CUENTAS ?>" class="nav-subitem <?= $es_correo_cuentas ? 'active' : '' ?>"><i class="fas fa-users-cog"></i> Administrar Cuentas</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- ══════════ MÓDULO IVR (ACTUALIZADO A SUBMENÚ) ══════════ -->
            <?php if ($P_ivr_config): ?>
            <div class="nav-item nav-item-collapse <?= $ivr_open ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="IVR / Llamadas">
                <i class="fas fa-phone-volume"></i>
                <span>IVR / Llamadas</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $ivr_open ? 'show' : '' ?>" id="submenuIVR">
                <a href="<?= $URL_IVR ?>marcacion_automatica.php" class="nav-subitem <?= $es_pagina_marcacion ? 'active' : '' ?>">
                    <i class="fas fa-play"></i> Marcación Automática
                </a>
                <a href="<?= $URL_IVR ?>plantillas.php" class="nav-subitem <?= $es_pagina_ivr_plantillas ? 'active' : '' ?>">
                    <i class="fas fa-file-audio"></i> Plantillas de Audio
                </a>
                <a href="<?= $URL_IVR ?>reporte_llamadas.php" class="nav-subitem <?= basename($_SERVER['PHP_SELF']) == 'reporte_llamadas.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i> Reportes IVR
                </a>
            </div>
            <?php endif; ?>

            <?php if ($P_whatsapp): ?>
            <a href="#" onclick="return false;" class="nav-item nav-item-disabled" data-tooltip="WhatsApp (próximamente)">
                <i class="fab fa-whatsapp" style="color:#25D366"></i>
                <span>WhatsApp</span>
                <span class="nav-badge nav-badge-muted">Pronto</span>
            </a>
            <?php endif; ?>
        </div>

        <!-- ══════════ ADMINISTRACIÓN · RRHH ══════════ -->
        <?php if ($P_rrhh): ?>
        <div class="nav-section">
            <div class="nav-section-title">ADMINISTRACIÓN</div>

            <div class="nav-item nav-item-collapse <?= $en_rrhh ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="RRHH">
                <i class="fas fa-user-group"></i>
                <span>RRHH</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $en_rrhh ? 'show' : '' ?>" id="submenuRRHH">

                <?php if ($P_rrhh_enrolamiento): ?>
                    <a href="<?= $URL_RRHH ?>enrolamiento_facial.php"
                       class="nav-subitem <?= $rrhh_enrolar_open ? 'active' : '' ?>">
                        <i class="fas fa-user-check"></i> Enrolamiento Facial
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_asistencia): ?>
                    <a href="<?= $URL_RRHH ?>asistencia.php"
                       class="nav-subitem <?= $rrhh_asistencia_open ? 'active' : '' ?>">
                        <i class="fas fa-clock"></i> Control de Asistencia
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_marcaciones_m): ?>
                    <a href="<?= $URL_RRHH ?>marcaciones.php"
                       class="nav-subitem <?= $rrhh_marcaciones_open ? 'active' : '' ?>">
                        <i class="fas fa-list-check"></i> Control de Marcaciones
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_permisos): ?>
                    <a href="<?= $URL_RRHH ?>permisos_horario.php"
                       class="nav-subitem <?= $rrhh_permisos_open ? 'active' : '' ?>">
                        <i class="fas fa-clock-rotate-left"></i> Permisos de horario
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_dias_m): ?>
                    <a href="<?= $URL_RRHH ?>dias_laborados.php"
                       class="nav-subitem <?= $rrhh_dias_open ? 'active' : '' ?>">
                        <i class="fas fa-calendar-check"></i> Días Laborados
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_horarios_m): ?>
                    <a href="<?= $URL_RRHH ?>horarios.php"
                       class="nav-subitem <?= $rrhh_horarios_open ? 'active' : '' ?>">
                        <i class="fas fa-business-time"></i> Horarios
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_vacaciones_m): ?>
                    <a href="<?= $URL_RRHH ?>vacaciones.php"
                       class="nav-subitem <?= $rrhh_vacaciones_open ? 'active' : '' ?>">
                        <i class="fas fa-umbrella-beach"></i> Vacaciones
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_solicitudes): ?>
                    <a href="<?= $URL_RRHH ?>solicitudes.php"
                       class="nav-subitem <?= $rrhh_solicitudes_open ? 'active' : '' ?>">
                        <i class="fas fa-file-lines"></i> Gestión de Solicitudes
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_geocercas): ?>
                    <a href="<?= $URL_RRHH ?>diagnosticos/geocercas.php"
                       class="nav-subitem <?= $rrhh_geocercas_open ? 'active' : '' ?>">
                        <i class="fas fa-crosshairs"></i> Validar Geocercas
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_nomina): ?>
                    <a href="<?= $URL_NOMINA ?>"
                       class="nav-subitem <?= $es_pagina_nomina ? 'active' : '' ?>">
                        <i class="fas fa-user-tie"></i> Nómina
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_oficinas): ?>
                    <a href="<?= $URL_RRHH ?>oficinas.php"
                       class="nav-subitem <?= $rrhh_oficinas_open ? 'active' : '' ?>">
                        <i class="fas fa-building"></i> Oficinas
                    </a>
                <?php endif; ?>

                <?php if ($P_rrhh_config_m): ?>
                    <a href="<?= $URL_RRHH ?>configuracion.php"
                       class="nav-subitem <?= $rrhh_config_open ? 'active' : '' ?>">
                        <i class="fas fa-gear"></i> Configuración RRHH
                    </a>
                <?php endif; ?>

            </div>
        </div>
        <?php endif; ?>

        <!-- ══════════ USUARIOS ══════════ -->
        <?php if ($P_usuarios): ?>
        <div class="nav-section">
            <div class="nav-section-title">USUARIOS</div>

            <div class="nav-item nav-item-collapse <?= $usuarios_open ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="Gestión de Usuarios">
                <i class="fas fa-users"></i>
                <span>Gestión de Usuarios</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $usuarios_open ? 'show' : '' ?>" id="submenuUsuarios">
                <a href="<?= $URL_USUARIOS_LISTA ?>" class="nav-subitem <?= $en_empleados ? 'active' : '' ?>">
                    <i class="fas fa-list"></i> Lista de Usuarios
                </a>
                <?php if ($P_usuarios_roles): ?>
                    <a href="<?= $URL_ROLES ?>" class="nav-subitem <?= $es_pagina_roles ? 'active' : '' ?>">
                        <i class="fas fa-shield-halved"></i> Roles y Permisos
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ══════════ PLANIFICACIÓN ══════════ -->
        <?php if ($P_ivr): ?>
        <div class="nav-section">
            <div class="nav-section-title">PLANIFICACIÓN</div>
            <div class="nav-item nav-item-collapse <?= $es_pagina_planificacion ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="Planificación IVR">
                <i class="fas fa-calendar-alt"></i>
                <span>Planificación IVR</span>
                <?php if ($planificadas_count > 0): ?><span class="nav-badge nav-badge-gold"><?= $planificadas_count ?></span><?php endif; ?>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $es_pagina_planificacion ? 'show' : '' ?>" id="submenuPlanificacion">
                <?php if ($P_ivr_config): ?>
                    <a href="<?= $URL_SMS ?>planificacion.php" class="nav-subitem <?= ($pagina_actual === 'planificacion.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-sliders"></i> Configuración</a>
                <?php endif; ?>
                <?php if ($P_ivr_rep): ?>
                    <a href="<?= $URL_SMS ?>planificacion_reportes.php" class="nav-subitem <?= ($pagina_actual === 'planificacion_reportes.php' && $en_sms) ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Reportes</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ══════════ CONFIGURACIÓN ══════════ -->
        <?php if ($P_cuenta): ?>
        <div class="nav-section">
            <div class="nav-section-title">CONFIGURACIÓN</div>

            <div class="nav-item nav-item-collapse <?= $es_pagina_cuenta ? 'active open' : '' ?>"
                 onclick="toggleSubMenu(event)" data-tooltip="Mi Cuenta">
                <i class="fas fa-user-cog"></i>
                <span>Mi Cuenta</span>
                <i class="fas fa-chevron-right nav-arrow"></i>
            </div>
            <div class="nav-submenu <?= $es_pagina_cuenta ? 'show' : '' ?>" id="submenuCuenta">
                <a href="<?= $URL_MI_CUENTA ?>" class="nav-subitem <?= $es_pagina_cuenta ? 'active' : '' ?>">
                    <i class="fas fa-key"></i> Cambiar contraseña
                </a>
            </div>
        </div>
        <?php endif; ?>

        <!-- ══════════ LOGOUT ══════════ -->
        <div class="nav-section nav-section-logout">
            <a href="<?= $URL_ROOT ?>logout_empleados.php" class="nav-item nav-item-logout" data-tooltip="Cerrar Sesión">
                <i class="fas fa-sign-out-alt"></i><span>Cerrar Sesión</span>
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <?php if ($puertos_activos_count > 0): ?>
            <div class="status-pill status-ok"><i class="fas fa-circle"></i><span><?= $puertos_activos_count ?> chip<?= $puertos_activos_count > 1 ? 's' : '' ?> activo<?= $puertos_activos_count > 1 ? 's' : '' ?></span></div>
        <?php else: ?>
            <div class="status-pill status-err"><i class="fas fa-circle"></i><span>Sin chips</span></div>
        <?php endif; ?>
    </div>
</aside>

<!-- TOGGLE MÓVIL -->
<button class="cobrosec-sidebar-toggle" onclick="toggleSidebarCobrosec()" type="button"><i class="fas fa-bars"></i></button>
<button class="cobrosec-sidebar-reopen" id="btnReopenSidebar" title="Mostrar menú (Ctrl+B)" type="button"><i class="fas fa-bars"></i></button>
<div class="cobrosec-sidebar-overlay" id="cobrosecSidebarOverlay" onclick="toggleSidebarCobrosec()"></div>

<style>
/* ═══════════════════════════════════════════════════════
   SIDEBAR ESTILO EDMA
   ═══════════════════════════════════════════════════════ */
:root{
    --sb-w: 250px;
    --sb-w-collapsed: 64px;
    --sb-transition: 0.22s cubic-bezier(.4,0,.2,1);

    --sb-bg: #ffffff;
    --sb-line: #e8edf2;
    --sb-line-soft: #f1f5f9;
    --sb-title: #94a0af;
    --sb-ink: #4a5768;
    --sb-ink-hover: #294c72;
    --sb-ink-active: #294c72;
    --sb-bg-hover: #f4f8fc;
    --sb-bg-active: #eaf1f8;
    --sb-icon: #7b8895;
    --sb-icon-active: #294c72;
    --sb-accent: #294c72;
    --sb-success: #50715e;
    --sb-gold: #c58b1a;
    --sb-danger: #a64d55;
}

.cobrosec-sidebar, .cobrosec-sidebar * { box-sizing: border-box; }

.cobrosec-sidebar {
    position: fixed;
    top: 0; left: 0; bottom: 0;
    width: var(--sb-w);
    background: var(--sb-bg);
    border-right: 1px solid var(--sb-line);
    font-family: "Segoe UI", Arial, sans-serif;
    color: var(--sb-ink);
    z-index: 1500;
    display: flex;
    flex-direction: column;
    transition: transform var(--sb-transition), width var(--sb-transition);
}

.sidebar-brand {
    padding: 20px 20px 18px;
    display: flex;
    align-items: center;
    gap: 11px;
    border-bottom: 1px solid var(--sb-line-soft);
    transition: padding var(--sb-transition);
}
.brand-icon {
    width: 34px; height: 34px;
    border-radius: 8px;
    background: #eef4fa;
    color: var(--sb-accent);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}
.brand-text {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    white-space: nowrap;
    min-width: 0;
}
.brand-name {
    font-size: 15px;
    font-weight: 700;
    color: var(--sb-accent);
    line-height: 1.1;
    letter-spacing: -.01em;
}
.brand-sub {
    font-size: 10.5px;
    font-weight: 500;
    color: var(--sb-title);
    line-height: 1.2;
    margin-top: 3px;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
}

.sidebar-collapse-btn {
    position: absolute;
    top: 28px;
    right: -13px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #fff;
    border: 1px solid var(--sb-line);
    color: var(--sb-icon);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 1510;
    font-size: 9px;
    padding: 0;
    transition: all .18s;
    box-shadow: 0 1px 3px rgba(15,30,50,.06);
}
.sidebar-collapse-btn:hover {
    background: var(--sb-accent);
    color: #fff;
    border-color: var(--sb-accent);
    transform: scale(1.08);
}
.sidebar-collapse-btn i { transition: transform var(--sb-transition); }

.sidebar-nav {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 14px 12px;
    transition: padding var(--sb-transition);
}
.sidebar-nav::-webkit-scrollbar { width: 4px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.sidebar-nav::-webkit-scrollbar-thumb { background: #d8e0e8; border-radius: 10px; }
.sidebar-nav::-webkit-scrollbar-thumb:hover { background: #c0cbd6; }

.nav-section { margin-bottom: 18px; }
.nav-section-title {
    font-size: 10px;
    font-weight: 700;
    color: var(--sb-title);
    text-transform: uppercase;
    letter-spacing: .09em;
    padding: 0 10px 8px;
    white-space: nowrap;
    transition: opacity .2s;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 11px;
    border-radius: 8px;
    color: var(--sb-ink);
    text-decoration: none;
    font-size: 12.5px;
    font-weight: 500;
    transition: all .15s ease;
    margin-bottom: 2px;
    position: relative;
    cursor: pointer;
    white-space: nowrap;
}
.nav-item:hover {
    background: var(--sb-bg-hover);
    color: var(--sb-ink-hover);
    transform: translateX(2px);
}
.nav-item:hover i:first-child {
    color: var(--sb-accent);
}
.nav-item.active {
    background: var(--sb-bg-active);
    color: var(--sb-ink-active);
    font-weight: 600;
}
.nav-item.active i:first-child {
    color: var(--sb-accent);
}
.nav-item i:first-child {
    width: 18px;
    text-align: center;
    font-size: 14px;
    color: var(--sb-icon);
    flex-shrink: 0;
    transition: color .15s;
}
.nav-item span:not(.nav-badge) {
    flex: 1;
    overflow: hidden;
    text-overflow: ellipsis;
    transition: opacity .2s;
}
.nav-item-disabled {
    opacity: .65;
    cursor: not-allowed;
}
.nav-item-disabled:hover {
    background: transparent;
    color: var(--sb-ink);
    transform: none;
}
.nav-item-collapse { justify-content: space-between; }
.nav-item-collapse.open .nav-arrow { transform: rotate(90deg); }
.nav-arrow {
    font-size: 9px;
    color: var(--sb-icon);
    transition: transform .22s ease;
    flex: none;
    width: auto;
}

.nav-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height .3s ease;
    padding-left: 18px;
    margin-left: 10px;
    position: relative;
}
.nav-submenu.show { max-height: 900px; }
.nav-submenu::before {
    content: '';
    position: absolute;
    left: 0;
    top: 6px;
    bottom: 6px;
    width: 1.5px;
    background: var(--sb-line);
    opacity: 0;
    transition: opacity .3s;
}
.nav-submenu.show::before { opacity: 1; }

.nav-subitem {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 11px;
    border-radius: 7px;
    color: var(--sb-ink);
    text-decoration: none;
    font-size: 11.5px;
    font-weight: 400;
    transition: all .15s ease;
    margin-bottom: 1px;
    white-space: nowrap;
    position: relative;
}
.nav-subitem:hover {
    background: var(--sb-bg-hover);
    color: var(--sb-ink-hover);
    transform: translateX(2px);
}
.nav-subitem:hover i:first-child {
    color: var(--sb-accent);
}
.nav-subitem.active {
    color: var(--sb-ink-active);
    background: var(--sb-bg-active);
    font-weight: 600;
}
.nav-subitem.active i:first-child {
    color: var(--sb-accent);
}
.nav-subitem i:first-child {
    width: 14px;
    text-align: center;
    font-size: 11px;
    color: var(--sb-icon);
    transition: color .15s;
}
.nav-subitem span:not(.nav-badge) { flex: 1; }

.nav-subitem-collapse {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 11px;
    border-radius: 7px;
    color: var(--sb-ink);
    font-size: 11.5px;
    font-weight: 400;
    cursor: pointer;
    transition: all .15s ease;
    margin-bottom: 1px;
    white-space: nowrap;
}
.nav-subitem-collapse:hover {
    background: var(--sb-bg-hover);
    color: var(--sb-ink-hover);
    transform: translateX(2px);
}
.nav-subitem-collapse:hover i:first-child {
    color: var(--sb-accent);
}
.nav-subitem-collapse.active {
    color: var(--sb-ink-active);
    background: var(--sb-bg-active);
    font-weight: 600;
}
.nav-subitem-collapse.active i:first-child {
    color: var(--sb-accent);
}
.nav-subitem-collapse i:first-child {
    width: 14px;
    text-align: center;
    font-size: 11px;
    color: var(--sb-icon);
    transition: color .15s;
}
.nav-subitem-collapse span { flex: 1; }
.nav-subitem-collapse .nav-arrow { font-size: 8px; color: var(--sb-icon); width: auto; }
.nav-subitem-collapse.open .nav-arrow { transform: rotate(90deg); }
.nav-submenu-nested { padding-left: 14px; }
.nav-submenu-nested.show { max-height: 300px; }

.nav-badge {
    min-width: 20px;
    height: 18px;
    padding: 0 6px;
    border-radius: 10px;
    font-size: 9.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-family: 'Consolas', monospace;
    flex-shrink: 0;
    transition: transform .15s;
}
.nav-item:hover .nav-badge,
.nav-subitem:hover .nav-badge {
    transform: scale(1.08);
}
.nav-badge-green { background: #e6f4ec; color: var(--sb-success); }
.nav-badge-gold  { background: #fdf3e3; color: var(--sb-gold); }
.nav-badge-muted { background: #eef2f6; color: var(--sb-title); font-size: 8.5px; }

.nav-section-logout {
    margin-top: 12px;
    border-top: 1px solid var(--sb-line-soft);
    padding-top: 12px;
}
.nav-item-logout { color: var(--sb-danger); }
.nav-item-logout i:first-child { color: var(--sb-danger); }
.nav-item-logout:hover {
    background: #fcf3f4;
    color: var(--sb-danger);
}
.nav-item-logout:hover i:first-child { color: var(--sb-danger); }

.sidebar-footer {
    padding: 12px 16px 16px;
    border-top: 1px solid var(--sb-line-soft);
    transition: opacity .2s, padding var(--sb-transition);
}
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 12px;
    border-radius: 8px;
    font-size: 10.5px;
    font-weight: 600;
    width: 100%;
    justify-content: center;
    white-space: nowrap;
    overflow: hidden;
}
.status-ok {
    background: #f2f9f4;
    color: var(--sb-success);
    border: 1px solid #d5e8dc;
}
.status-ok i {
    font-size: 6px;
    color: var(--sb-success);
    animation: pulseDot 2s infinite;
}
.status-err {
    background: #fcf3f4;
    color: var(--sb-danger);
    border: 1px solid #f3d3d6;
}
.status-err i { font-size: 6px; }
@keyframes pulseDot {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}

.cobrosec-sidebar-toggle {
    display: none;
    position: fixed;
    top: 12px; left: 12px;
    z-index: 1600;
    width: 40px; height: 40px;
    border-radius: 9px;
    border: 1px solid var(--sb-line);
    background: #fff;
    color: var(--sb-accent);
    font-size: 15px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15,30,50,.08);
    align-items: center;
    justify-content: center;
}
.cobrosec-sidebar-reopen {
    display: none;
    position: fixed;
    top: 12px; left: 12px;
    z-index: 1600;
    width: 40px; height: 40px;
    border-radius: 9px;
    border: 1px solid var(--sb-line);
    background: #fff;
    color: var(--sb-accent);
    font-size: 15px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(15,30,50,.08);
    align-items: center;
    justify-content: center;
    transition: all .15s;
}
.cobrosec-sidebar-reopen:hover {
    background: var(--sb-accent);
    color: #fff;
}
.cobrosec-sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(31,48,64,.35);
    z-index: 1400;
}
.cobrosec-sidebar-overlay.show { display: block; }

body.has-cobrosec-sidebar {
    padding-left: var(--sb-w);
    transition: padding-left var(--sb-transition);
}

body.sidebar-collapsed .cobrosec-sidebar { width: var(--sb-w-collapsed); }
body.sidebar-collapsed .sidebar-brand { padding: 20px 0 18px; justify-content: center; }
body.sidebar-collapsed .brand-text,
body.sidebar-collapsed .nav-section-title,
body.sidebar-collapsed .nav-item > span,
body.sidebar-collapsed .nav-item .nav-arrow,
body.sidebar-collapsed .nav-submenu,
body.sidebar-collapsed .sidebar-footer { display: none; }
body.sidebar-collapsed .sidebar-nav { padding: 14px 8px; }
body.sidebar-collapsed .nav-item {
    justify-content: center;
    padding: 11px 0;
    gap: 0;
}
body.sidebar-collapsed .nav-item i:first-child {
    font-size: 15px;
    width: auto;
}
body.sidebar-collapsed .sidebar-collapse-btn i { transform: rotate(180deg); }
body.sidebar-collapsed .nav-item { position: relative; }
body.sidebar-collapsed .nav-item:hover::after {
    content: attr(data-tooltip);
    position: absolute;
    left: calc(100% + 12px);
    top: 50%;
    transform: translateY(-50%);
    background: #294c72;
    color: #fff;
    padding: 6px 11px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
    pointer-events: none;
    z-index: 1520;
    box-shadow: 0 4px 12px rgba(41,76,114,.25);
    opacity: 0;
    animation: tooltipFade .15s forwards;
}
@keyframes tooltipFade { to { opacity: 1; } }
body.sidebar-collapsed.has-cobrosec-sidebar { padding-left: var(--sb-w-collapsed); }

body.sidebar-hidden .cobrosec-sidebar { transform: translateX(-100%); }
body.sidebar-hidden.has-cobrosec-sidebar { padding-left: 0; }
body.sidebar-hidden .cobrosec-sidebar-reopen { display: flex; }

@media (max-width: 1024px) {
    .cobrosec-sidebar { transform: translateX(-100%); }
    .cobrosec-sidebar.open { transform: translateX(0); }
    .cobrosec-sidebar-toggle { display: flex; }
    body.has-cobrosec-sidebar { padding-left: 0 !important; }
    body.sidebar-collapsed .cobrosec-sidebar { width: var(--sb-w); }
    body.sidebar-collapsed .sidebar-brand { padding: 20px 20px 18px; justify-content: flex-start; }
    body.sidebar-collapsed .brand-text,
    body.sidebar-collapsed .nav-section-title,
    body.sidebar-collapsed .nav-item > span,
    body.sidebar-collapsed .nav-item .nav-arrow,
    body.sidebar-collapsed .nav-submenu,
    body.sidebar-collapsed .sidebar-footer { display: revert; }
    body.sidebar-collapsed .nav-item { justify-content: flex-start; padding: 9px 11px; gap: 11px; }
    body.sidebar-collapsed .sidebar-nav { padding: 14px 12px; }
    .sidebar-collapse-btn { display: none; }
    .cobrosec-sidebar-reopen { display: none !important; }
    body.sidebar-hidden .cobrosec-sidebar { transform: translateX(-100%); }
}
</style>

<script>
(function() {
    if (!document.body.classList.contains('has-cobrosec-sidebar')) document.body.classList.add('has-cobrosec-sidebar');
    const body = document.body;
    const btn = document.getElementById('btnCollapseSidebar');
    const btnReo = document.getElementById('btnReopenSidebar');
    const STORAGE_KEY = 'cobrosecSidebarState';
    const SUBMENU_KEY = 'cobrosecSubmenus';

    function leerSubmenus() { try { return JSON.parse(localStorage.getItem(SUBMENU_KEY) || '{}'); } catch(e) { return {}; } }
    function restaurarSubmenus() {
        const guardado = leerSubmenus();
        document.querySelectorAll('.nav-item-collapse, .nav-subitem-collapse').forEach(function(padre) {
            const submenu = padre.nextElementSibling;
            if (!submenu || !submenu.classList.contains('nav-submenu')) return;
            const id = submenu.id;
            if (!id) return;
            if (guardado[id] === true) { padre.classList.add('open'); submenu.classList.add('show'); }
            else if (guardado[id] === false) { padre.classList.remove('open'); submenu.classList.remove('show'); }
        });
    }
    restaurarSubmenus();

    function aplicarEstado(estado) {
        body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
        if (estado === 'collapsed') body.classList.add('sidebar-collapsed');
        if (estado === 'hidden') body.classList.add('sidebar-hidden');
        try { localStorage.setItem(STORAGE_KEY, estado); } catch(e) {}
    }
    function cargarEstado() {
        if (window.innerWidth <= 1024) return;
        let saved = 'expanded';
        try { saved = localStorage.getItem(STORAGE_KEY) || 'expanded'; } catch(e) {}
        aplicarEstado(saved);
    }
    cargarEstado();

    if (btn) btn.addEventListener('click', function() {
        if (body.classList.contains('sidebar-hidden')) aplicarEstado('expanded');
        else if (body.classList.contains('sidebar-collapsed')) aplicarEstado('hidden');
        else aplicarEstado('collapsed');
    });
    if (btnReo) btnReo.addEventListener('click', () => aplicarEstado('expanded'));
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key.toLowerCase() === 'b') {
            e.preventDefault();
            const oculto = body.classList.contains('sidebar-hidden');
            aplicarEstado(oculto ? 'expanded' : 'hidden');
        }
    });
    let resizeTimer;
    window.addEventListener('resize', function() { clearTimeout(resizeTimer); resizeTimer = setTimeout(cargarEstado, 200); });
})();

function toggleSidebarCobrosec() {
    const sidebar = document.getElementById('cobrosecSidebar');
    const overlay = document.getElementById('cobrosecSidebarOverlay');
    if (sidebar) sidebar.classList.toggle('open');
    if (overlay) overlay.classList.toggle('show');
}
function guardarEstadoSubmenu(submenu, abierto) {
    if (!submenu.id) return;
    try { const actual = JSON.parse(localStorage.getItem('cobrosecSubmenus') || '{}'); actual[submenu.id] = abierto; localStorage.setItem('cobrosecSubmenus', JSON.stringify(actual)); } catch(e) {}
}
function toggleSubMenu(event) {
    event.preventDefault();
    event.stopPropagation();
    const link = event.currentTarget;
    if (document.body.classList.contains('sidebar-collapsed') || document.body.classList.contains('sidebar-hidden')) {
        document.body.classList.remove('sidebar-collapsed', 'sidebar-hidden');
        try { localStorage.setItem('cobrosecSidebarState', 'expanded'); } catch(e) {}
        setTimeout(function() {
            const submenu = link.nextElementSibling;
            if (submenu && submenu.classList.contains('nav-submenu')) {
                link.classList.add('open'); submenu.classList.add('show');
                guardarEstadoSubmenu(submenu, true);
            }
        }, 260);
        return;
    }
    const submenu = link.nextElementSibling;
    if (submenu && submenu.classList.contains('nav-submenu')) {
        link.classList.toggle('open'); submenu.classList.toggle('show');
        guardarEstadoSubmenu(submenu, submenu.classList.contains('show'));
    }
}
</script>