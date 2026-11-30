<?php
// MOSTRAR ERRORES EN PANTALLA
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// CONFIGURACIÓN DE LA BASE DE DATOS (CORREGIDA)
$host = 'localhost';
$db   = 'cobrosec_sistema_correos'; // Nombre real de tu BD
$user = 'cobrosec_admin';
$pass = 'Cobros*001';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<p style='color:red;'>❌ Error de conexión a la BD: " . $e->getMessage() . "</p>");
}

// CONSULTA ROBUSTA CON VERIFICACIÓN DE ERRORES
try {
    $stmt = $pdo->query("SELECT id, nombre_remitente, correo_remitente FROM remitentes");
    $remitentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<h3 style='color:red;'>Error en la consulta SQL: " . $e->getMessage() . "</h3>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envío Masivo - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #eef3fc; font-family: 'Inter', sans-serif; margin: 0; padding: 20px; }
        .header { background: white; padding: 20px 30px; border-radius: 32px; box-shadow: 0 4px 20px rgba(26, 74, 138, 0.06); display: flex; justify-content: space-between; align-items: center; max-width: 1300px; margin: 0 auto 20px auto; }
        .header h1 { margin: 0; color: #1a2a4a; font-size: 24px; display: flex; align-items: center; gap: 10px; }
        .header h1 i { color: #3a7aba; }
        .btn-volver { background-color: #dce5f5; color: #1a4a8a; padding: 10px 20px; border-radius: 40px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-volver:hover { background-color: #c8d6ed; }
        
        .contenedor { background: white; max-width: 1300px; margin: 0 auto; padding: 30px; border-radius: 24px; box-shadow: 0 4px 20px rgba(26, 74, 138, 0.04); }
        .grid-campos { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        @media (max-width: 768px) { .grid-campos { grid-template-columns: 1fr; } }
        
        label { display: block; font-weight: bold; color: #334155; margin-bottom: 8px; }
        select, input[type="file"] { width: 100%; padding: 12px; border: 1px solid #dce5f5; border-radius: 8px; background: #f8fafc; font-size: 14px; box-sizing: border-box; }
        
        .btn-enviar { background: linear-gradient(135deg, #0ea5e9, #0284c7); color: white; width: 100%; padding: 15px; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-enviar:hover { background: linear-gradient(135deg, #0284c7, #0369a1); }

        #zona-resultados { margin-top: 30px; background: #f8fafc; border: 1px solid #dce5f5; border-radius: 8px; padding: 20px; display: none; max-height: 500px; overflow-y: auto; font-family: monospace; font-size: 14px; color: #1a2a4a; }
        .log-exito { color: #16a34a; }
        .log-error { color: #dc2626; }
        .loader { display: none; text-align: center; padding: 20px; color: #0ea5e9; }
    </style>
</head>
<body>

    <div class="header">
        <h1><i class="fas fa-envelope-open-text"></i> Envío Masivo de Correos</h1>
        <a href="../index.php" class="btn-volver"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
    </div>

    <div class="contenedor">
        <form id="formularioEnvio" action="procesar_envio_backend.php" method="post" enctype="multipart/form-data">
            <div class="grid-campos">
                <div>
                    <label>Selecciona la cuenta de Gmail que enviará:</label>
                    <select name="id_remitente" required>
                        <option value="">-- Elige una cuenta --</option>
                        <?php if (!empty($remitentes)): ?>
                            <?php foreach ($remitentes as $rem): ?>
                                <option value="<?php echo $rem['id']; ?>">
                                    <?php echo $rem['nombre_remitente']; ?> (<?php echo $rem['correo_remitente']; ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option disabled>⚠️ No hay cuentas registradas en la BD</option>
                        <?php endif; ?>
                    </select>
                </div>
                <div>
                    <label>Sube tu lista de clientes (CSV):</label>
                    <input type="file" name="archivo_csv" accept=".csv" required>
                </div>
            </div>
            <button type="submit" class="btn-enviar" id="btnProcesar"><i class="fas fa-paper-plane"></i> Subir CSV e Iniciar Envío</button>
        </form>

        <div class="loader" id="loader"><i class="fas fa-spinner fa-spin"></i> Procesando lote de 500 correos, por favor espere...</div>
        <div id="zona-resultados"></div>
    </div>

    <script>
        document.getElementById('formularioEnvio').addEventListener('submit', function(e) {
            document.getElementById('loader').style.display = 'block';
            document.getElementById('btnProcesar').style.display = 'none';
            document.getElementById('zona-resultados').style.display = 'block';
            document.getElementById('zona-resultados').innerHTML = 'Iniciando proceso...';
        });
    </script>
</body>
</html>