<?php
// public/recrear_cuentas.php
// Recrear la tabla y todas las cuentas

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/mail_config.php';

echo "<h1>🔄 Recrear Tabla de Cuentas</h1>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // 1. Eliminar tabla si existe
    echo "<h2>🗑️ Eliminando tabla existente...</h2>";
    $conn->exec("DROP TABLE IF EXISTS cuentas_correo");
    echo "<p style='color:green;'>✅ Tabla eliminada</p>";
    
    // 2. Crear tabla nuevamente
    echo "<h2>📋 Creando tabla cuentas_correo...</h2>";
    $sql = "
    CREATE TABLE cuentas_correo (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        nombre_mostrar VARCHAR(255) DEFAULT NULL,
        password VARCHAR(255) DEFAULT NULL,
        tipo ENUM('gmail', 'outlook', 'smtp', 'custom') DEFAULT 'gmail',
        smtp_host VARCHAR(255) DEFAULT 'smtp.gmail.com',
        smtp_port INT DEFAULT 587,
        smtp_encryption VARCHAR(10) DEFAULT 'tls',
        limite_diario INT DEFAULT 500,
        enviados_hoy INT DEFAULT 0,
        ultimo_envio DATETIME DEFAULT NULL,
        activo TINYINT(1) DEFAULT 1,
        prioridad INT DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_activo (activo)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
    $conn->exec($sql);
    echo "<p style='color:green;'>✅ Tabla creada correctamente</p>";
    
    // 3. Insertar todas las cuentas
    echo "<h2>📧 Insertando cuentas...</h2>";
    
    $cuentas = [
        // [email, nombre_mostrar, password, tipo, limite_diario, prioridad]
        ['uefedericofroebelmachachi@gmail.com', null, '', 'gmail', 500, 1],
        ['departamentolegalcobrosec@gmail.com', 'ERIKA BARRENO', 'quib vbuu xogn yhes', 'gmail', 500, 1],
        ['atencionclientesdemacontact01@gmail.com', 'ERIKA BARRENO', '', 'gmail', 500, 1],
        ['edmacontactcenter5@gmail.com', 'GEOVANNY LEMA', '', 'gmail', 500, 1],
        ['edmasolidaro4@gmail.com', 'GEOVANNY LEMA', '', 'gmail', 500, 1],
        ['edmasolidaro3@gmail.com', 'GEOVANNY LEMA', '', 'gmail', 500, 1],
        ['edmacontactcenter8@gmail.com', 'GEOVANNY LEMA', '', 'gmail', 500, 1],
        ['cobrosecviviana@gmail.com', 'MAYRA CAIZA', '', 'gmail', 500, 1],
        ['consorciojuridicoedcob@gmail.com', 'MAYRA CAIZA', '', 'gmail', 500, 1],
        ['rmcobrosectores@gmail.com', 'DANILO CHIGUANO', '', 'gmail', 500, 1],
        ['torressecdamian@gmail.com', 'DANILO CHIGUANO', '', 'gmail', 500, 1],
        ['damiantorressec@gmail.com', 'DANILO CHIGUANO', '', 'gmail', 500, 1],
        ['torrescdamianda@gmail.com', 'DANILO CHIGUANO', '', 'gmail', 500, 1],
        ['solidarioedma@gmail.com', 'LIZBETH QUILLUPANGUI', '', 'gmail', 500, 1],
        ['rieranelson74@gmail.com', 'JESICA CALVACHE', '', 'gmail', 500, 1],
        ['nelsonriera39@gmail.com', 'JESICA CALVACHE', '', 'gmail', 500, 1],
        ['alexandraaguirrerm30@gmail.com', 'KASANDRA GUACAPIÑA', '', 'gmail', 500, 1],
        ['consorciojuridicocobrosec@gmail.com', 'KASANDRA GUACAPIÑA', '', 'gmail', 500, 1],
        ['edmajuridicoamg@gmail.com', 'ANA MARIA GUZMAN', '', 'gmail', 500, 1],
        ['marcimexjuridico7@gmail.com', 'GEOVANNY LEMA', '', 'gmail', 500, 1],
        ['edmajuridico02@gmail.com', 'ELVIS CENTENO', '', 'gmail', 500, 1]
    ];
    
    $stmt = $conn->prepare("
        INSERT INTO cuentas_correo (email, nombre_mostrar, password, tipo, limite_diario, prioridad, activo) 
        VALUES (?, ?, ?, ?, ?, ?, 1)
    ");
    
    foreach ($cuentas as $c) {
        $stmt->execute([$c[0], $c[1], $c[2], $c[3], $c[4], $c[5]]);
        echo "<p>✅ " . $c[0] . " - " . ($c[1] ?? 'Sin nombre') . "</p>";
    }
    
    // 4. Verificar
    echo "<h2>📊 Verificación</h2>";
    $stmt = $conn->query("SELECT COUNT(*) as total FROM cuentas_correo");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "<p style='color:green;font-weight:bold;'>✅ Total de cuentas: $total</p>";
    
    // Mostrar cuentas
    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;width:100%;'>";
    echo "<tr style='background:#f0f0f0;'>";
    echo "<th>ID</th><th>Email</th><th>Nombre</th><th>Password</th><th>Activo</th>";
    echo "</tr>";
    
    $stmt = $conn->query("SELECT id, email, nombre_mostrar, password, activo FROM cuentas_correo ORDER BY id ASC");
    $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($cuentas as $c) {
        $pass = !empty($c['password']) ? '✅' : '❌';
        $activo = $c['activo'] ? '🟢 Sí' : '🔴 No';
        echo "<tr>";
        echo "<td>{$c['id']}</td>";
        echo "<td><strong>{$c['email']}</strong></td>";
        echo "<td>" . ($c['nombre_mostrar'] ?? 'Sin nombre') . "</td>";
        echo "<td>{$pass}</td>";
        echo "<td>{$activo}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>📌 Cuenta que funciona:</h3>";
    echo "<p><strong>ID:</strong> 2</p>";
    echo "<p><strong>Email:</strong> departamentolegalcobrosec@gmail.com</p>";
    echo "<p><strong>Nombre:</strong> ERIKA BARRENO</p>";
    echo "<p><strong>Password:</strong> Configurada ✅</p>";
    
    echo "<hr>";
    echo "<p><a href='subir_csv.php'>← Volver a Campañas</a></p>";
    echo "<p><a href='test_phpmailer.php'>🧪 Probar envío con PHPMailer</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Archivo:</strong> " . $e->getFile() . "</p>";
    echo "<p><strong>Línea:</strong> " . $e->getLine() . "</p>";
}
?>