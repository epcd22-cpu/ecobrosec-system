<?php
// Permitir ejecución larga (IMPORTANTE para que no falle a los 30 segundos)
set_time_limit(0);
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 0);

// CONFIGURACIÓN DE LA BASE DE DATOS
$host = 'localhost';
$db   = 'sistema_correos';
$user = 'cobrosec_admin';
$pass = 'Cobros*001';

// Conectar a la base de datos
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "<p class='log-error'>❌ Error de conexión a la BD: " . $e->getMessage() . "</p>";
    exit;
}

// Cargar PHPMailer (Requiere Composer)
require 'vendor/autoload.php'; 
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// ==========================================
// 1. RECIBIR DATOS DE LA INTERFAZ
// ==========================================
$id_remitente = $_POST['id_remitente'];

// Obtener datos de la cuenta Gmail elegida
$stmt_rem = $pdo->prepare("SELECT * FROM remitentes WHERE id = ?");
$stmt_rem->execute([$id_remitente]);
$remitente = $stmt_rem->fetch(PDO::FETCH_ASSOC);

if (!$remitente) {
    echo "<p class='log-error'>❌ Error: La cuenta de Gmail seleccionada no existe.</p>";
    exit;
}

// ==========================================
// 2. LEER Y GUARDAR EL CSV
// ==========================================
if (!isset($_FILES['archivo_csv']) || $_FILES['archivo_csv']['error'] != 0) {
    echo "<p class='log-error'>❌ Error al subir el archivo CSV.</p>";
    exit;
}

$archivo = $_FILES['archivo_csv']['tmp_name'];
$fp = fopen($archivo, 'r');
fgetcsv($fp, 1000, ","); // Saltar la fila de títulos del Excel

$insertados = 0;
// Insertamos todo en la BD (Los 8 campos que se ven en tu Excel)
$stmt = $pdo->prepare("INSERT INTO destinatarios (nombre_cliente, cedula, nombre_referencia, producto, correo_cliente, valor_adeuda, asunto, cuerpo, enviado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)");

while (($datos = fgetcsv($fp, 1000, ",")) !== FALSE) {
    // Validamos que tenga 8 columnas y el correo sea válido
    if (count($datos) == 8 && filter_var($datos[4], FILTER_VALIDATE_EMAIL)) {
        $stmt->execute([
            trim($datos[0]), trim($datos[1]), trim($datos[2]), 
            trim($datos[3]), trim($datos[4]), trim($datos[5]), 
            trim($datos[6]), trim($datos[7])
        ]);
        $insertados++;
    }
}
fclose($fp);

echo "<p class='log-exito'>✅ Se cargaron $insertados clientes a la base de datos.</p>";
echo "<p class='log-exito'>📤 Enviando usando: <strong>" . $remitente['nombre_remitente'] . " (" . $remitente['correo_remitente'] . ")</strong></p>";
echo "<hr>";

// ==========================================
// 3. PROCESAR EL ENVÍO (LOTE DE 500)
// ==========================================
$limite_lote = 500;
$contador = 0;
$errores = 0;

$stmt_clientes = $pdo->prepare("SELECT * FROM destinatarios WHERE enviado = 0 LIMIT $limite_lote");
$stmt_clientes->execute();
$clientes = $stmt_clientes->fetchAll(PDO::FETCH_ASSOC);

if (count($clientes) > 0) {
    foreach ($clientes as $cliente) {
        $mail = new PHPMailer(true);
        try {
            // Configuración SMTP de Gmail
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = $remitente['correo_remitente']; // Usa la cuenta elegida
            $mail->Password   = $remitente['pass_app'];         // Contraseña de App de la BD
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom($remitente['correo_remitente'], $remitente['nombre_remitente']);
            $mail->addAddress($cliente['correo_cliente'], $cliente['nombre_cliente']);

            $mail->isHTML(true);
            $mail->Subject = $cliente['asunto'];
            $mail->Body    = nl2br($cliente['cuerpo']);

            $mail->send();
            
            // Marcar como enviado en la BD
            $update = $pdo->prepare("UPDATE destinatarios SET enviado = 1 WHERE id = ?");
            $update->execute([$cliente['id']]);
            
            echo "<p class='log-exito'>✅ Enviado a: " . $cliente['nombre_cliente'] . " (" . $cliente['correo_cliente'] . ")</p>";
            $contador++;

        } catch (Exception $e) {
            echo "<p class='log-error'>❌ Falló con " . $cliente['nombre_cliente'] . ": " . $mail->ErrorInfo . "</p>";
            $errores++;
        }
        
        // Pausa anti-spam automática
        usleep(rand(200000, 400000)); 
    }
    
    echo "<hr>";
    echo "<h3 style='margin-top:20px; color:#0f172a;'>✅ Lote completado. Enviados: $contador | Fallos: $errores</h3>";
    
    // Si quedan más correos en la BD, les damos la opción de seguir
    $restantes = $pdo->query("SELECT COUNT(*) FROM destinatarios WHERE enviado = 0")->fetchColumn();
    if ($restantes > 0) {
        echo "<p style='margin-top:15px;'>👉 Quedan <strong>$restantes</strong> correos pendientes.</p>";
        echo "<button onclick='location.reload()' style='background: #0ea5e9; border: none; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer;'>Subir el mismo archivo para el siguiente lote</button>";
    } else {
        echo "<p style='color: #16a34a; font-weight: bold;'>🎉 ¡Todos los correos han sido enviados!</p>";
    }

} else {
    echo "<p class='log-error'>📭 No hay correos pendientes en la base de datos para enviar.</p>";
}
?>