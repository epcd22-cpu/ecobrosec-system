<?php
// public/error_test.php
// Mostrar errores PHP

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnóstico de Errores</h1>";

try {
    // Probar conexión
    require_once __DIR__ . '/../config/mail_config.php';
    echo "<p style='color:green;'>✅ mail_config.php cargado correctamente</p>";
    
    $db = Database::getInstance();
    echo "<p style='color:green;'>✅ Conexión a BD exitosa</p>";
    
    $conn = $db->getConnection();
    
    // Verificar tabla cuentas_correo
    $stmt = $conn->query("SHOW TABLES LIKE 'cuentas_correo'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color:green;'>✅ Tabla cuentas_correo existe</p>";
        
        // Contar cuentas
        $stmt = $conn->query("SELECT COUNT(*) as total FROM cuentas_correo");
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        echo "<p>📧 Total de cuentas: <strong>$total</strong></p>";
        
        // Mostrar cuentas
        $stmt = $conn->query("SELECT id, email, nombre_mostrar, activo, limite_diario, enviados_hoy FROM cuentas_correo LIMIT 5");
        $cuentas = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "<pre>";
        print_r($cuentas);
        echo "</pre>";
        
    } else {
        echo "<p style='color:red;'>❌ Tabla cuentas_correo NO existe</p>";
    }
    
    echo "<p style='color:green;'>✅ Todo funciona correctamente</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p><strong>Línea:</strong> " . $e->getLine() . "</p>";
    echo "<p><strong>Archivo:</strong> " . $e->getFile() . "</p>";
}
?>