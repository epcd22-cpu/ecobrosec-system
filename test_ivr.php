<?php
// Mostrar todos los errores para depurar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h3>1. Probando conexión a config.php...</h3>";
require_once __DIR__ . '/../../sistema-sms/config.php';
echo "✅ config.php cargado correctamente.<br>";

echo "<h3>2. Probando conexión a la Base de Datos...</h3>";
try {
    $pdo = getDB();
    echo "✅ Conexión a la BD exitosa.<br>";
    
    echo "<h3>3. Verificando si existe la tabla 'ivr_plantillas'...</h3>";
    $stmt = $pdo->query("SHOW TABLES LIKE 'ivr_plantillas'");
    if ($stmt->rowCount() > 0) {
        echo "✅ La tabla 'ivr_plantillas' EXISTE.<br>";
    } else {
        echo "❌ ERROR: La tabla 'ivr_plantillas' NO EXISTE en la base de datos. (Debes ejecutar el SQL).<br>";
    }
} catch (Exception $e) {
    echo "❌ ERROR en BD: " . $e->getMessage() . "<br>";
}

echo "<h3>4. Probando archivo permisos.php...</h3>";
$ruta_permisos = __DIR__ . '/../../permisos.php';
if (file_exists($ruta_permisos)) {
    echo "✅ El archivo permisos.php existe en la ruta.<br>";
    require_once $ruta_permisos;
    if (function_exists('tiene_permiso')) {
        echo "✅ La función 'tiene_permiso()' está definida.<br>";
    } else {
        echo "⚠️ El archivo permisos.php cargó, pero la función 'tiene_permiso()' NO está definida o tiene otro nombre.<br>";
    }
} else {
    echo "❌ ERROR: No se encuentra permisos.php en la ruta esperada: " . $ruta_permisos . "<br>";
}
?>