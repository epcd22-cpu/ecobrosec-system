<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/html; charset=utf-8');

// CONFIGURACIÓN DE LA BD
$host = 'localhost';
$db   = 'cobrosec_sistema_correos';
$user = 'cobrosec_admin';
$pass = 'Cobros*001';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<p style='color:red;'>❌ Error de conexión a la BD: " . $e->getMessage() . "</p>");
}

set_time_limit(0);
ini_set('memory_limit', '512M');
ini_set('max_execution_time', 0);

$id_remitente = $_POST['id_remitente'] ?? 1; 

if (isset($_FILES['archivo_csv']) && $_FILES['archivo_csv']['error'] == 0) {
    $archivo = $_FILES['archivo_csv']['tmp_name'];
    
    $contenido = file_get_contents($archivo);
    // Convertir todo a UTF-8 para evitar caracteres raros
    $contenido = mb_convert_encoding($contenido, 'UTF-8', 'auto');
    // Limpiar basura de Excel
    $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido); 
    // Normalizar saltos de línea
    $contenido = str_replace(["\r\n", "\r"], "\n", $contenido);
    $lineas = explode("\n", $contenido);
    
    $insertados = 0;
    $stmt = $pdo->prepare("INSERT INTO destinatarios (nombre_cliente, cedula, nombre_referencia, producto, correo_cliente, valor_adeuda, asunto, cuerpo, id_remitente, enviado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
    
    $primera_linea = true;
    
    foreach ($lineas as $linea) {
        $linea = trim($linea);
        if (empty($linea)) continue; // Saltar líneas vacías
        
        // Dividir por comas, respetando las comillas dobles
        $datos = str_getcsv($linea, ",", '"');
        
        // Saltar la primera fila (títulos)
        if ($primera_linea) {
            $primera_linea = false;
            continue;
        }
        
        // Validar que tenga al menos 8 columnas
        if (count($datos) >= 8) {
            $stmt->execute([
                trim($datos[0]), // NOMBRE CLIENTE
                trim($datos[1]), // CEDULA
                trim($datos[2]), // NOMBRE REFERENCIA
                trim($datos[3]), // PRODUCTO
                trim($datos[4]), // CORREO
                trim($datos[5]), // VALOR QUE ADEUDA
                trim($datos[6]), // ASUNTO
                trim($datos[7]), // MENSAJE (El texto concatenado)
                $id_remitente
            ]);
            $insertados++;
        }
    }
    
    echo "<p style='color:green; font-weight:bold;'>✅ Se importaron $insertados clientes a la base de datos.</p>";
    
    // ==========================================
    // PROCESAR EL ENVÍO
    // ==========================================
    $limite_lote = 500;
    $contador = 0;
    $errores = 0;

    $stmt_clientes = $pdo->prepare("
        SELECT d.id, d.nombre_cliente, d.correo_cliente, d.asunto, d.cuerpo, 
               r.correo_remitente, r.pass_app, r.nombre_remitente
        FROM destinatarios d
        JOIN remitentes r ON d.id_remitente = r.id
        WHERE d.enviado = 0
        LIMIT $limite_lote
    ");
    $stmt_clientes->execute();
    $clientes = $stmt_clientes->fetchAll(PDO::FETCH_ASSOC);

    if (count($clientes) > 0) {
        echo "<hr><h3>Iniciando envío de " . count($clientes) . " correos...</h3><ul>";
        
        foreach ($clientes as $cliente) {
            
            // MÁGICA: Convertir saltos de línea de Excel a HTML
            $mensaje_html = nl2br(htmlspecialchars($cliente['cuerpo']));
            $mensaje_html = "<div style='font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333;'>" . $mensaje_html . "</div>";

            // CABECERAS
            $headers  = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
            $headers .= "From: " . $cliente['nombre_remitente'] . " <" . $cliente['correo_remitente'] . ">" . "\r\n";
            
            // Configuración para Gmail
            ini_set("SMTP", "smtp.gmail.com");
            ini_set("smtp_port", "587");
            ini_set("sendmail_from", $cliente['correo_remitente']);
            
            $enviado = mail($cliente['correo_cliente'], $cliente['asunto'], $mensaje_html, $headers);
            
            if ($enviado) {
                $update = $pdo->prepare("UPDATE destinatarios SET enviado = 1 WHERE id = ?");
                $update->execute([$cliente['id']]);
                echo "<li style='color:green;'>✅ Enviado a: " . $cliente['nombre_cliente'] . " (" . $cliente['correo_cliente'] . ")</li>";
                $contador++;
            } else {
                echo "<li style='color:red;'>❌ Error al enviar a " . $cliente['nombre_cliente'] . "</li>";
                $errores++;
            }
            
            usleep(300000); // Pausa de 0.3 segundos
        }
        echo "</ul><h3 style='color:#1a2a4a;'>✅ Proceso finalizado. Enviados: $contador. Errores: $errores.</h3>";
    } else {
        echo "<h3 style='color:orange;'>📭 No hay correos pendientes en la base de datos para enviar.</h3>";
    }

} else {
    echo "<h3 style='color:red;'>❌ Error: No se recibió ningún archivo CSV o hubo un error al subirlo.</h3>";
}
?>