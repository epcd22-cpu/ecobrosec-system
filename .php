<?php
// test.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>📧 Verificación de PHPMailer</h1>";

$base = __DIR__;
echo "<p><strong>Ruta del proyecto:</strong> " . $base . "</p>";

// Verificar archivos
$paths = [
    'libs/PHPMailer/src/PHPMailer.php',
    'libs/PHPMailer/src/SMTP.php',
    'libs/PHPMailer/src/Exception.php'
];

echo "<h3>Verificando archivos:</h3>";
$allOk = true;
foreach ($paths as $path) {
    $fullPath = $base . '/' . $path;
    if (file_exists($fullPath)) {
        echo "<p style='color:green;'>✅ " . $path . " - OK</p>";
    } else {
        echo "<p style='color:red;'>❌ " . $path . " - NO encontrado</p>";
        $allOk = false;
    }
}

if ($allOk) {
    echo "<h3>Cargando PHPMailer...</h3>";
    try {
        require_once 'libs/phpmailer_loader.php';
        require_once 'config/mail_config.php';
        
        echo "<h3>Configuración:</h3>";
        echo "<p><strong>Host:</strong> " . SMTP_HOST . "</p>";
        echo "<p><strong>Puerto:</strong> " . SMTP_PORT . "</p>";
        echo "<p><strong>Email:</strong> " . DEFAULT_EMAIL . "</p>";
        echo "<p><strong>SSL:</strong> " . (SMTP_SSL ? 'Sí' : 'No') . "</p>";
        
        echo "<p style='background:#e8f5e9;padding:15px;border-radius:5px;margin-top:20px;'>
            ✅ PHPMailer instalado correctamente<br>
            <a href='public/enviar.php' style='font-size:18px;'>📤 Ir al sistema de envío</a>
        </p>";
    } catch (Exception $e) {
        echo "<p style='color:red;'>❌ Error al cargar: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<h3>Instrucciones:</h3>";
    echo "<p>La carpeta PHPMailer debe estar en:</p>";
    echo "<code>/home/cobrosec/public_html/rem_system/correo/libs/PHPMailer/</code>";
    echo "<p>Y debe contener la carpeta <strong>src/</strong> con los archivos .php</p>";
}
?>