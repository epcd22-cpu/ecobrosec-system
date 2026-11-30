<?php
// public/verificar_envios_hoy.php
// Verificar envíos de hoy

require_once __DIR__ . '/../config/mail_config.php';

echo "<h1>📊 Verificar Envíos de Hoy</h1>";

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // 1. Ver campañas de hoy
    echo "<h2>📋 Campañas de hoy:</h2>";
    $stmt = $conn->query("
        SELECT id, nombre_documento, estado, total, enviados, errores, 
               progreso, created_at, cuenta_email
        FROM campanas_envio
        WHERE DATE(created_at) = CURDATE()
        ORDER BY id DESC
    ");
    $campanas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($campanas)) {
        echo "<p style='color:orange;'>⚠️ No hay campañas creadas hoy</p>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
        echo "<tr style='background:#f0f0f0;'>";
        echo "<th>ID</th><th>Documento</th><th>Estado</th><th>Enviados</th><th>Errores</th><th>Cuenta</th><th>Fecha</th>";
        echo "</tr>";
        foreach ($campanas as $c) {
            $color = $c['estado'] === 'completado' ? 'green' : 'orange';
            echo "<tr>";
            echo "<td>{$c['id']}</td>";
            echo "<td>{$c['nombre_documento']}</td>";
            echo "<td style='color:{$color};font-weight:bold;'>{$c['estado']}</td>";
            echo "<td>{$c['enviados']}</td>";
            echo "<td>{$c['errores']}</td>";
            echo "<td>{$c['cuenta_email']}</td>";
            echo "<td>{$c['created_at']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 2. Ver destinatarios de hoy
    echo "<h2>📧 Envíos de hoy:</h2>";
    $stmt = $conn->query("
        SELECT id, campana_id, destinatario, estado, mensaje_error, fecha_envio
        FROM detalle_campana
        WHERE DATE(fecha_envio) = CURDATE()
        ORDER BY id DESC
        LIMIT 20
    ");
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($detalles)) {
        echo "<p style='color:orange;'>⚠️ No hay envíos registrados hoy</p>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
        echo "<tr style='background:#f0f0f0;'>";
        echo "<th>ID</th><th>Campaña</th><th>Destinatario</th><th>Estado</th><th>Error</th><th>Fecha</th>";
        echo "</tr>";
        foreach ($detalles as $d) {
            $color = $d['estado'] === 'enviado' ? 'green' : 'red';
            echo "<tr>";
            echo "<td>{$d['id']}</td>";
            echo "<td>{$d['campana_id']}</td>";
            echo "<td>{$d['destinatario']}</td>";
            echo "<td style='color:{$color};font-weight:bold;'>{$d['estado']}</td>";
            echo "<td style='font-size:12px;color:#64748b;'>" . ($d['mensaje_error'] ?? '-') . "</td>";
            echo "<td>{$d['fecha_envio']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // 3. Resumen
    echo "<hr>";
    echo "<h3>📊 Resumen:</h3>";
    
    $stmt = $conn->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as enviados,
            SUM(CASE WHEN estado = 'error' THEN 1 ELSE 0 END) as errores
        FROM detalle_campana
        WHERE DATE(fecha_envio) = CURDATE()
    ");
    $resumen = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<p>Total envíos hoy: <strong>{$resumen['total']}</strong></p>";
    echo "<p>✅ Enviados: <strong style='color:green;'>{$resumen['enviados']}</strong></p>";
    echo "<p>❌ Errores: <strong style='color:red;'>{$resumen['errores']}</strong></p>";
    
    echo "<hr>";
    echo "<p><a href='subir_csv.php'>← Volver a Campañas</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>