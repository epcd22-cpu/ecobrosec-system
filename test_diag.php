<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<h2>🔍 Diagnóstico COBROSEC</h2>";

echo "<b>PASO 1:</b> PHP funciona ✅<br>";

$__config_path = __DIR__ . '/sistema-sms/config.php';
echo "<b>PASO 2:</b> Buscando config en: <code>" . htmlspecialchars($__config_path) . "</code><br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;→ Existe? <b>" . (file_exists($__config_path) ? '✅ SÍ' : '❌ NO') . "</b><br>";

if (file_exists($__config_path)) {
    require_once $__config_path;
    echo "<b>PASO 3:</b> config.php cargado ✅<br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;→ getDB existe? <b>" . (function_exists('getDB') ? '✅ SÍ' : '❌ NO') . "</b><br>";
    echo "&nbsp;&nbsp;&nbsp;&nbsp;→ getPuertosConfigurados existe? <b>" . (function_exists('getPuertosConfigurados') ? '✅ SÍ' : '❌ NO') . "</b><br>";
}

$menu_path = __DIR__ . '/sistema-sms/menu.php';
echo "<b>PASO 4:</b> Buscando menu en: <code>" . htmlspecialchars($menu_path) . "</code><br>";
echo "&nbsp;&nbsp;&nbsp;&nbsp;→ Existe? <b>" . (file_exists($menu_path) ? '✅ SÍ' : '❌ NO') . "</b><br>";

if (file_exists($menu_path)) {
    echo "<b>PASO 5:</b> Incluyendo menu.php...<br>";
    flush();
    require_once $menu_path;
    echo "<b>PASO 6:</b> menu.php cargado ✅<br>";
}

echo "<h3 style='color:green'>✅ TODO OK</h3>";