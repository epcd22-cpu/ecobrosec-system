<?php
declare(strict_types=1);

/**
 * RRHH · Layout helpers
 * Ubicación: /rem_system/modules/RRHH1/_layout.php
 */

if (!function_exists('rrhh_header')) {
    function rrhh_header(string $titulo, string $subtitulo = '', string $icono = 'fa-users'): void {
        $titulo    = h($titulo);
        $subtitulo = h($subtitulo);
        $icono     = h($icono);

        $menuPath  = __DIR__ . '/../../sistema-sms/menu.php';
        $cssUrl    = '/rem_system/sistema-sms/formatos.css';
        $rrhhCss   = '/rem_system/modules/RRHH1/assets/rrhh.css';

        // ─── Renovar cookie de sesión ANTES de imprimir (evita warning en menu.php) ───
        if (isset($_COOKIE[session_name()]) && !headers_sent()) {
            setcookie(session_name(), $_COOKIE[session_name()], [
                'expires'  => time() + 28800,
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        ?><!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?> · RRHH · COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= h($cssUrl) ?>?v=<?= @filemtime(__DIR__ . '/../../sistema-sms/formatos.css') ?: '1' ?>">
    <link rel="stylesheet" href="<?= h($rrhhCss) ?>?v=<?= @filemtime(__DIR__ . '/assets/rrhh.css') ?: '1' ?>">

    <!-- ▼▼▼ CSS CRÍTICO DEL SIDEBAR — evita FOUC antes de que menu.php aplique su CSS completo ▼▼▼ -->
    <style>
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
    body.has-cobrosec-sidebar{
        padding-left: var(--sb-w);
        transition: padding-left var(--sb-transition);
    }
    body.sidebar-collapsed.has-cobrosec-sidebar{ padding-left: var(--sb-w-collapsed); }
    body.sidebar-hidden.has-cobrosec-sidebar{ padding-left: 0; }

    .cobrosec-sidebar,
    .cobrosec-sidebar *{ box-sizing: border-box; }
    .cobrosec-sidebar{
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
    .cobrosec-sidebar .sidebar-brand{
        padding: 20px 20px 18px;
        display: flex;
        align-items: center;
        gap: 11px;
        border-bottom: 1px solid var(--sb-line-soft);
    }
    .cobrosec-sidebar .brand-icon{
        width: 34px; height: 34px;
        border-radius: 8px;
        background: #eef4fa;
        color: var(--sb-accent);
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }
    .cobrosec-sidebar .brand-text{ display: flex; flex-direction: column; overflow: hidden; white-space: nowrap; min-width: 0; }
    .cobrosec-sidebar .brand-name{ font-size: 15px; font-weight: 700; color: var(--sb-accent); line-height: 1.1; }
    .cobrosec-sidebar .brand-sub{ font-size: 10.5px; font-weight: 500; color: var(--sb-title); line-height: 1.2; margin-top: 3px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap; }

    .cobrosec-sidebar .sidebar-nav{ flex: 1; overflow-y: auto; overflow-x: hidden; padding: 14px 12px; }
    .cobrosec-sidebar .nav-section{ margin-bottom: 18px; }
    .cobrosec-sidebar .nav-section-title{
        font-size: 10px; font-weight: 700; color: var(--sb-title);
        text-transform: uppercase; letter-spacing: .09em;
        padding: 0 10px 8px; white-space: nowrap;
    }
    .cobrosec-sidebar .nav-item{
        display: flex; align-items: center; gap: 11px;
        padding: 9px 11px; border-radius: 8px;
        color: var(--sb-ink); text-decoration: none;
        font-size: 12.5px; font-weight: 500;
        margin-bottom: 2px; cursor: pointer; white-space: nowrap;
    }
    .cobrosec-sidebar .nav-item i:first-child{
        width: 18px; text-align: center; font-size: 14px;
        color: var(--sb-icon); flex-shrink: 0;
    }
    .cobrosec-sidebar .nav-submenu{
        max-height: 0; overflow: hidden;
        padding-left: 18px; margin-left: 10px; position: relative;
    }
    .cobrosec-sidebar .nav-submenu.show{ max-height: 800px; }
    .cobrosec-sidebar .nav-subitem{
        display: flex; align-items: center; gap: 10px;
        padding: 8px 11px; border-radius: 7px;
        color: var(--sb-ink); text-decoration: none;
        font-size: 11.5px; white-space: nowrap;
    }
    .cobrosec-sidebar .nav-subitem i:first-child{
        width: 14px; text-align: center; font-size: 11px; color: var(--sb-icon);
    }
    .cobrosec-sidebar .sidebar-footer{
        padding: 12px 16px 16px;
        border-top: 1px solid var(--sb-line-soft);
    }
    .cobrosec-sidebar .sidebar-collapse-btn{
        position: absolute; top: 28px; right: -13px;
        width: 26px; height: 26px; border-radius: 50%;
        background: #fff; border: 1px solid var(--sb-line);
        color: var(--sb-icon);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; z-index: 1510; font-size: 9px; padding: 0;
        box-shadow: 0 1px 3px rgba(15,30,50,.06);
    }
    @media (max-width: 1024px){
        .cobrosec-sidebar{ transform: translateX(-100%); }
        .cobrosec-sidebar.open{ transform: translateX(0); }
        body.has-cobrosec-sidebar{ padding-left: 0 !important; }
    }
    </style>
    <!-- ▲▲▲ FIN CSS CRÍTICO DEL SIDEBAR ▲▲▲ -->
</head>
<body class="has-cobrosec-sidebar">
<?php
        // Silenciar warnings de "Cannot modify header information" que ocurren
        // si menu.php intenta renovar la cookie DESPUÉS de este output.
        // No rompe nada: la cookie ya fue renovada arriba.
        $__nivel = error_reporting();
        error_reporting($__nivel & ~E_WARNING);
        if (is_file($menuPath)) require $menuPath;
        error_reporting($__nivel);
?>
<div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;">
    <div class="rrhh-page-title">
        <div class="rrhh-page-icon"><i class="fas <?= $icono ?>"></i></div>
        <div>
            <h1><?= $titulo ?></h1>
            <?php if ($subtitulo !== ''): ?><p><?= $subtitulo ?></p><?php endif; ?>
        </div>
    </div>
<?php
    }
}

if (!function_exists('rrhh_footer')) {
    function rrhh_footer(): void {
        ?></div><!-- /.rrhh-shell -->
</body>
</html><?php
    }
}

if (!function_exists('rrhh_alert')) {
    function rrhh_alert(string $tipo, string $mensaje): void {
        $tipo = in_array($tipo, ['exito', 'error', 'info'], true) ? $tipo : 'info';
        $icon = ['exito' => 'fa-check-circle', 'error' => 'fa-exclamation-circle', 'info' => 'fa-info-circle'][$tipo];
        echo '<div class="alert alert-' . $tipo . '"><i class="fas ' . $icon . '"></i> ' . h($mensaje) . '</div>';
    }
}