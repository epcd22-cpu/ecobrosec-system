<?php
require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Prueba de Base de Datos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 30px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #1a2332; border-bottom: 2px solid #4CAF50; padding-bottom: 10px; }
        .success { color: #2e7d32; background: #e8f5e9; padding: 15px; border-radius: 8px; border-left: 4px solid #4CAF50; }
        .error { color: #c62828; background: #ffebee; padding: 15px; border-radius: 8px; border-left: 4px solid #f44336; }
        .info { color: #0d47a1; background: #e3f2fd; padding: 15px; border-radius: 8px; border-left: 4px solid #2196f3; }
        .table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table th { background: #1a2332; color: white; padding: 10px; text-align: left; }
        .table td { padding: 10px; border-bottom: 1px solid #e0e4ea; }
        .table tr:hover { background: #f8f9fa; }
        .badge { display: inline-block; padding: 3px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-danger { background: #ffebee; color: #c62828; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-info { background: #e3f2fd; color: #0d47a1; }
        .mt-20 { margin-top: 20px; }
        .mb-10 { margin-bottom: 10px; }
        .box { background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e0e4ea; margin-top: 10px; }
        .box code { background: #e0e4ea; padding: 2px 6px; border-radius: 4px; font-size: 13px; }
        .config-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px; }
        .config-item { background: #f8f9fa; padding: 10px 15px; border-radius: 6px; border-left: 3px solid #4CAF50; }
        .config-item .label { font-size: 12px; color: #6b7a8f; font-weight: 600; text-transform: uppercase; }
        .config-item .value { font-size: 14px; color: #1a2332; font-weight: 500; margin-top: 2px; }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e4ea; color: #6b7a8f; font-size: 13px; }
        .section-title { font-size: 16px; font-weight: 600; color: #1a2332; margin-top: 20px; margin-bottom: 10px; }
        .flex { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn { display: inline-block; padding: 8px 20px; background: #4CAF50; color: white; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 600; }
        .btn:hover { background: #43a047; }
        @media (max-width: 600px) {
            body { padding: 15px; }
            .config-info { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Prueba de Base de Datos</h1>
        <p style='color: #6b7a8f;'>Verificando conexión y estructura de la base de datos</p>
        <hr style='margin: 20px 0;'>";

// ==================================================
// 1. PROBAR CONEXIÓN
// ==================================================

echo "<h2>📡 1. Conexión a la Base de Datos</h2>";

try {
    $pdo = getDB();
    echo "<div class='success'>✅ Conexión exitosa a la base de datos!</div>";
    
    // Mostrar configuración
    echo "<div class='config-info'>";
    echo "<div class='config-item'><div class='label'>Host</div><div class='value'>" . DB_HOST . "</div></div>";
    echo "<div class='config-item'><div class='label'>Usuario</div><div class='value'>" . DB_USER . "</div></div>";
    echo "<div class='config-item'><div class='label'>Base de Datos</div><div class='value'>" . DB_NAME . "</div></div>";
    echo "<div class='config-item'><div class='label'>Estado</div><div class='value' style='color:#2e7d32;'>✅ Conectado</div></div>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error de conexión: " . $e->getMessage() . "</div>";
    echo "<div class='box'>";
    echo "<strong>🔧 Solución:</strong><br>";
    echo "Verifica que las credenciales en <code>config.php</code> sean correctas:<br>";
    echo "<code>DB_HOST</code>, <code>DB_USER</code>, <code>DB_PASS</code>, <code>DB_NAME</code>";
    echo "</div>";
    echo "</div></body></html>";
    exit;
}

// ==================================================
// 2. VERIFICAR TABLAS
// ==================================================

echo "<h2>📊 2. Tablas en la Base de Datos</h2>";

try {
    $stmt = $pdo->query("SHOW TABLES");
    $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    if (empty($tablas)) {
        echo "<div class='warning'>⚠️ No hay tablas creadas en la base de datos.</div>";
        echo "<div class='box'>";
        echo "<strong>🔧 Solución:</strong> Ejecuta las consultas SQL para crear las tablas:<br>";
        echo "<code>CREATE TABLE campanas (...)</code><br>";
        echo "<code>CREATE TABLE campana_detalles (...)</code><br>";
        echo "<code>CREATE TABLE plantillas (...)</code><br>";
        echo "<code>CREATE TABLE reporte_diario (...)</code>";
        echo "</div>";
    } else {
        echo "<div class='success'>✅ Se encontraron " . count($tablas) . " tablas:</div>";
        
        echo "<table class='table'>";
        echo "<thead><tr><th>#</th><th>Nombre de la Tabla</th><th>Estado</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($tablas as $index => $tabla) {
            // Verificar si la tabla tiene datos
            $stmt2 = $pdo->query("SELECT COUNT(*) as total FROM $tabla");
            $count = $stmt2->fetch(PDO::FETCH_ASSOC);
            $total = $count['total'] ?? 0;
            
            $badge = $total > 0 ? "badge-success" : "badge-warning";
            $estado = $total > 0 ? "✅ $total registros" : "⚠️ Vacía";
            
            echo "<tr>";
            echo "<td>" . ($index + 1) . "</td>";
            echo "<td><strong>$tabla</strong></td>";
            echo "<td><span class='badge $badge'>$estado</span></td>";
            echo "</tr>";
        }
        
        echo "</tbody></table>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error al listar tablas: " . $e->getMessage() . "</div>";
}

// ==================================================
// 3. VERIFICAR ESTRUCTURA DE TABLAS
// ==================================================

if (!empty($tablas)) {
    echo "<h2>📋 3. Estructura de las Tablas</h2>";
    
    $tablasEsperadas = [
        'campanas' => ['id', 'nombre', 'descripcion', 'plantilla', 'total_envios', 'exitosos', 'fallidos', 'fecha_creacion', 'fecha_ejecucion', 'estado', 'usuario_creacion'],
        'campana_detalles' => ['id', 'campana_id', 'telefono', 'nombre', 'mensaje', 'estado', 'respuesta', 'fecha_envio'],
        'plantillas' => ['id', 'nombre', 'contenido', 'descripcion', 'variables', 'fecha_creacion', 'fecha_actualizacion', 'usuario_creacion', 'estado'],
        'reporte_diario' => ['id', 'fecha', 'total_envios', 'exitosos', 'fallidos', 'campanas_activas', 'detalle']
    ];
    
    foreach ($tablasEsperadas as $tabla => $columnasEsperadas) {
        if (in_array($tabla, $tablas)) {
            try {
                $stmt = $pdo->query("DESCRIBE $tabla");
                $columnas = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $columnasNombres = array_column($columnas, 'Field');
                
                $faltantes = array_diff($columnasEsperadas, $columnasNombres);
                $extra = array_diff($columnasNombres, $columnasEsperadas);
                
                echo "<div class='box'>";
                echo "<strong>📌 Tabla: <code>$tabla</code></strong> ";
                
                if (empty($faltantes) && empty($extra)) {
                    echo "<span class='badge badge-success'>✅ Estructura correcta</span>";
                } else {
                    if (!empty($faltantes)) {
                        echo "<span class='badge badge-danger'>⚠️ Faltan columnas: " . implode(', ', $faltantes) . "</span>";
                    }
                    if (!empty($extra)) {
                        echo "<span class='badge badge-info'>ℹ️ Columnas extra: " . implode(', ', $extra) . "</span>";
                    }
                }
                
                echo "<div style='margin-top: 8px; font-size: 13px; color: #6b7a8f;'>";
                echo "Columnas: " . implode(', ', $columnasNombres);
                echo "</div>";
                echo "</div>";
                
            } catch (Exception $e) {
                echo "<div class='error'>Error al verificar $tabla: " . $e->getMessage() . "</div>";
            }
        } else {
            echo "<div class='box' style='background: #fff3cd; border-color: #ffc107;'>";
            echo "<strong>⚠️ Tabla <code>$tabla</code> no encontrada</strong>";
            echo "</div>";
        }
    }
}

// ==================================================
// 4. PRUEBA DE INSERCIÓN
// ==================================================

echo "<h2>✏️ 4. Prueba de Inserción</h2>";

try {
    // Verificar si la tabla campanas existe
    if (in_array('campanas', $tablas)) {
        // Insertar una campaña de prueba
        $nombre = "Prueba " . date('Y-m-d H:i:s');
        $descripcion = "Campaña de prueba automática";
        $plantilla = "Hola {nombre}, esto es una prueba";
        $usuario = "sistema";
        
        $stmt = $pdo->prepare("INSERT INTO campanas (nombre, descripcion, plantilla, usuario_creacion, estado) VALUES (?, ?, ?, ?, 'borrador')");
        $resultado = $stmt->execute([$nombre, $descripcion, $plantilla, $usuario]);
        
        if ($resultado) {
            $campana_id = $pdo->lastInsertId();
            echo "<div class='success'>✅ Prueba de inserción exitosa! Campaña creada con ID: <strong>#{$campana_id}</strong></div>";
            
            // Mostrar la campaña creada
            $stmt = $pdo->prepare("SELECT * FROM campanas WHERE id = ?");
            $stmt->execute([$campana_id]);
            $campana = $stmt->fetch(PDO::FETCH_ASSOC);
            
            echo "<div class='box'>";
            echo "<strong>📋 Datos insertados:</strong><br>";
            echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 6px; overflow-x: auto; font-size: 12px;'>";
            print_r($campana);
            echo "</pre>";
            echo "</div>";
            
            // Limpiar la prueba (opcional)
            // $stmt = $pdo->prepare("DELETE FROM campanas WHERE id = ?");
            // $stmt->execute([$campana_id]);
            
        } else {
            echo "<div class='error'>❌ Error al insertar campaña de prueba</div>";
        }
    } else {
        echo "<div class='warning'>⚠️ La tabla 'campanas' no existe. No se puede realizar la prueba de inserción.</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='error'>❌ Error en prueba de inserción: " . $e->getMessage() . "</div>";
}

// ==================================================
// 5. RESUMEN
// ==================================================

echo "<h2>📊 5. Resumen</h2>";

$totalTablas = count($tablas);
$tablasFaltantes = array_diff(array_keys($tablasEsperadas), $tablas);

echo "<div class='config-info'>";
echo "<div class='config-item'><div class='label'>Total Tablas</div><div class='value'>" . $totalTablas . "</div></div>";
echo "<div class='config-item'><div class='label'>Tablas Esperadas</div><div class='value'>" . count($tablasEsperadas) . "</div></div>";
echo "<div class='config-item'><div class='label'>Tablas Faltantes</div><div class='value'>" . (empty($tablasFaltantes) ? '✅ Ninguna' : implode(', ', $tablasFaltantes)) . "</div></div>";
echo "<div class='config-item'><div class='label'>Estado General</div><div class='value' style='color:" . (empty($tablasFaltantes) ? '#2e7d32' : '#c62828') . ";'>" . (empty($tablasFaltantes) ? '✅ Todo correcto' : '⚠️ Faltan tablas') . "</div></div>";
echo "</div>";

if (!empty($tablasFaltantes)) {
    echo "<div class='box' style='background: #fff3cd; border-color: #ffc107;'>";
    echo "<strong>🔧 Tablas faltantes:</strong> " . implode(', ', $tablasFaltantes) . "<br>";
    echo "Ejecuta las consultas SQL para crearlas.";
    echo "</div>";
}

// ==================================================
// 6. BOTONES DE ACCIÓN
// ==================================================

echo "<div class='flex mt-20'>";
echo "<a href='index.php' class='btn'>📱 Ir al Panel SMS</a>";
echo "<a href='reportes.php' class='btn' style='background: #f59e0b;'>📊 Ver Reportes</a>";
echo "<a href='plantillas.php' class='btn' style='background: #8b5cf6;'>📝 Gestionar Plantillas</a>";
echo "</div>";

// ==================================================
// 7. FOOTER
// ==================================================

echo "<div class='footer'>";
echo "COBROSEC · Sistema SMS · " . date('Y') . "<br>";
echo "<span style='font-size: 11px; color: #8a9aaa;'>Prueba ejecutada: " . date('d/m/Y H:i:s') . "</span>";
echo "</div>";

echo "</div></body></html>";
?>