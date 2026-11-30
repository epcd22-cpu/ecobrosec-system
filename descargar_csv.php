<?php
// public/descargar_csv.php
// Sistema para descargar archivos CSV guardados en la base de datos

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/mail_config.php';
require_once __DIR__ . '/../config/database.php';

$mensaje_error = null;
$campanas = [];
$descarga_id = $_GET['descargar'] ?? null;

try {
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // Procesar descarga
    if ($descarga_id) {
        $stmt = $conn->prepare("SELECT id, nombre_documento, archivo_csv FROM campanas_envio WHERE id = ?");
        $stmt->execute([$descarga_id]);
        $campana = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($campana && !empty($campana['archivo_csv'])) {
            // Configurar headers para descarga
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $campana['nombre_documento'] . '.csv"');
            header('Content-Length: ' . strlen($campana['archivo_csv']));
            header('Cache-Control: no-cache, must-revalidate');
            
            // Enviar contenido
            echo $campana['archivo_csv'];
            exit;
        } else {
            $mensaje_error = 'No se encontró el archivo CSV para esta campaña';
        }
    }
    
    // Obtener todas las campañas con archivos CSV
    $stmt = $conn->prepare("
        SELECT id, nombre_documento, usuario, cuenta_email, total, estado, created_at,
               LENGTH(archivo_csv) as tamano_csv
        FROM campanas_envio 
        WHERE archivo_csv IS NOT NULL AND archivo_csv != ''
        ORDER BY id DESC
    ");
    $stmt->execute();
    $campanas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    $mensaje_error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COBROSEC · Descargar CSV</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            padding: 30px 20px;
        }
        .container { max-width: 1100px; margin: 0 auto; }

        .card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.06), 0 8px 24px rgba(0,0,0,0.03);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 24px 36px;
            border-bottom: 1px solid #eef2f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            background: #fafcff;
        }

        .card-header .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .card-header .brand .icon-box {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.3rem;
            box-shadow: 0 6px 18px rgba(14,165,233,0.25);
        }

        .card-header .brand h1 { font-size: 1.25rem; font-weight: 800; color: #0f172a; }
        .card-header .brand h1 span { color: #0ea5e9; }
        .card-header .brand small {
            display: block;
            font-size: 0.6rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: #f1f5f9;
            border: none;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-back:hover { background: #e2e8f0; transform: translateY(-1px); }

        .card-body { padding: 36px 36px 40px; }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f1f5f9;
        }
        .section-title i {
            font-size: 1.1rem;
            color: #0ea5e9;
            background: #f0f9ff;
            padding: 10px;
            border-radius: 12px;
        }
        .section-title h2 { font-size: 1.05rem; font-weight: 700; color: #0f172a; }

        .tabla-container { overflow-x: auto; margin-top: 10px; }
        .tabla-campanas {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .tabla-campanas th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-weight: 700;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .tabla-campanas td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .tabla-campanas tr:hover td { background: #f8fafc; }

        .badge-estado {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 40px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-estado.pendiente { background: #e2e8f0; color: #475569; }
        .badge-estado.procesando { background: #fef3c7; color: #92400e; }
        .badge-estado.completado { background: #dcfce7; color: #16a34a; }
        .badge-estado.detenido { background: #fef2f2; color: #dc2626; }
        .badge-estado.error { background: #fee2e2; color: #dc2626; }

        .btn-descargar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-descargar:hover { transform: scale(1.05); box-shadow: 0 4px 16px rgba(14,165,233,0.3); }

        .btn-descargar i { font-size: 0.8rem; }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }
        .empty-state i { font-size: 3rem; color: #cbd5e1; display: block; margin-bottom: 12px; }

        .result-box {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }
        .result-box.error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }

        .tamano {
            font-size: 0.7rem;
            color: #94a3b8;
        }

        .card-footer {
            padding: 18px 36px;
            border-top: 1px solid #eef2f6;
            text-align: center;
            font-size: 0.7rem;
            color: #94a3b8;
            background: #fafcff;
        }
        .card-footer strong { color: #0ea5e9; }

        @media (max-width: 700px) {
            .card-header { padding: 20px 24px; flex-direction: column; align-items: stretch; }
            .card-body { padding: 24px 20px 28px; }
            .tabla-campanas th, .tabla-campanas td { padding: 8px 10px; font-size: 0.75rem; }
            .btn-descargar { padding: 6px 12px; font-size: 0.65rem; }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="card">
        <div class="card-header">
            <div class="brand">
                <div class="icon-box"><i class="fas fa-download"></i></div>
                <div>
                    <h1>Descargar <span>CSV</span></h1>
                    <small>COBROSEC · Descargar archivos CSV guardados</small>
                </div>
            </div>
            <a href="../../empleados.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>

    <!-- CONTENIDO -->
    <div class="card">
        <div class="card-body">
            <div class="section-title">
                <i class="fas fa-file-csv"></i>
                <h2>Archivos CSV guardados</h2>
                <span style="margin-left:auto;font-size:0.7rem;color:#94a3b8;">
                    <i class="fas fa-rotate-right" onclick="window.location.reload()" style="cursor:pointer;"></i>
                    Actualizar
                </span>
            </div>

            <?php if ($mensaje_error): ?>
                <div class="result-box error">? <?= htmlspecialchars($mensaje_error) ?></div>
            <?php endif; ?>

            <?php if (empty($campanas)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>No hay archivos CSV guardados</p>
                    <p style="font-size:0.8rem;margin-top:4px;">Sube un archivo CSV para comenzar</p>
                </div>
            <?php else: ?>
                <div class="tabla-container">
                    <table class="tabla-campanas">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Documento</th>
                                <th>Usuario</th>
                                <th>Cuenta</th>
                                <th>Tamaño</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($campanas as $campana): 
                                $tamano = $campana['tamano_csv'] ?? 0;
                                $tamano_texto = '';
                                if ($tamano > 1024 * 1024) {
                                    $tamano_texto = round($tamano / (1024 * 1024), 2) . ' MB';
                                } elseif ($tamano > 1024) {
                                    $tamano_texto = round($tamano / 1024, 2) . ' KB';
                                } else {
                                    $tamano_texto = $tamano . ' B';
                                }
                                
                                $badge_class = match($campana['estado']) {
                                    'procesando' => 'procesando',
                                    'completado' => 'completado',
                                    'detenido' => 'detenido',
                                    'error' => 'error',
                                    default => 'pendiente'
                                };
                            ?>
                            <tr>
                                <td><?= $campana['id'] ?></td>
                                <td><strong><?= htmlspecialchars($campana['nombre_documento'] ?? 'Sin nombre') ?></strong></td>
                                <td><?= htmlspecialchars($campana['usuario'] ?? 'admin') ?></td>
                                <td style="font-size:0.75rem;color:#64748b;"><?= htmlspecialchars($campana['cuenta_email'] ?? '') ?></td>
                                <td><span class="tamano"><?= $tamano_texto ?></span></td>
                                <td>
                                    <span class="badge-estado <?= $badge_class ?>">
                                        <?php if ($campana['estado'] == 'procesando'): ?>
                                            <i class="fas fa-spinner fa-spin"></i>
                                        <?php elseif ($campana['estado'] == 'completado'): ?>
                                            <i class="fas fa-check"></i>
                                        <?php elseif ($campana['estado'] == 'detenido'): ?>
                                            <i class="fas fa-stop"></i>
                                        <?php else: ?>
                                            <i class="fas fa-clock"></i>
                                        <?php endif; ?>
                                        <?= ucfirst($campana['estado'] ?? 'pendiente') ?>
                                    </span>
                                </td>
                                <td style="font-size:0.7rem;color:#94a3b8;">
                                    <?= date('d/m/Y H:i', strtotime($campana['created_at'] ?? 'now')) ?>
                                </td>
                                <td>
                                    <a href="descargar_csv.php?descargar=<?= $campana['id'] ?>" class="btn-descargar">
                                        <i class="fas fa-download"></i> Descargar
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="card">
        <div class="card-footer">
            <i class="fas fa-shield-alt"></i> &copy; <?= date('Y') ?> <strong>COBROSEC</strong> &middot; Sistema de Envío Automático
        </div>
    </div>

</div>

</body>
</html>