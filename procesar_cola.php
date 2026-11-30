<?php
require_once 'config.php';
session_start();

$campana_id = intval($_GET['campana_id'] ?? 0);

if ($campana_id <= 0) {
    header('Location: colas.php');
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare("SELECT * FROM campanas WHERE id = ?");
$stmt->execute([$campana_id]);
$campana = $stmt->fetch();

if (!$campana) {
    $_SESSION['mensaje'] = '❌ Campaña no encontrada';
    $_SESSION['tipo_mensaje'] = 'error';
    header('Location: colas.php');
    exit;
}

// Stats
$stmt = $pdo->prepare("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as exitosos,
    SUM(CASE WHEN estado = 'fallido' THEN 1 ELSE 0 END) as fallidos,
    SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes
    FROM campana_detalles WHERE campana_id = ?");
$stmt->execute([$campana_id]);
$stats = $stmt->fetch();

// Lista completa de detalles
$stmt = $pdo->prepare("SELECT id, telefono, nombre, tel_eje, estado, respuesta 
                       FROM campana_detalles 
                       WHERE campana_id = ? 
                       ORDER BY id ASC");
$stmt->execute([$campana_id]);
$detalles = $stmt->fetchAll();

require_once 'menu.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesando Cola - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f6f8fb; color: #0f172a; }
        .wrapper { padding: 20px; max-width: 1200px; margin: 0 auto; }
        .page-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 16px; flex-wrap: wrap; }
        .page-bar-left { display: flex; align-items: center; gap: 12px; }
        .page-icon { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; box-shadow: 0 4px 12px rgba(99,102,241,0.25); }
        .page-icon.completado { background: linear-gradient(135deg, #16a34a, #15803d); }
        .page-title { font-size: 18px; font-weight: 800; }
        .page-subtitle { font-size: 12px; color: #64748b; margin-top: 2px; }
        
        .stats-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px; background: #e2e8f0; border-radius: 14px; overflow: hidden; margin-bottom: 14px; }
        @media (max-width: 700px) { .stats-bar { grid-template-columns: repeat(2, 1fr); } }
        .stat-item { background: white; padding: 14px 18px; display: flex; align-items: center; gap: 12px; }
        .stat-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 15px; }
        .stat-icon.indigo { background: #eef2ff; color: #6366f1; }
        .stat-icon.green { background: #dcfce7; color: #16a34a; }
        .stat-icon.red { background: #fee2e2; color: #dc2626; }
        .stat-icon.amber { background: #fef3c7; color: #d97706; }
        .stat-info .v { font-size: 20px; font-weight: 800; font-family: 'JetBrains Mono', monospace; line-height: 1; }
        .stat-info .l { font-size: 10px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-top: 4px; }
        
        .card { background: white; border-radius: 14px; padding: 20px; box-shadow: 0 1px 3px rgba(15,23,42,0.04); margin-bottom: 14px; }
        .card-title { font-size: 13px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; }
        .card-title i { color: #6366f1; }
        .card-title .badge { margin-left: auto; background: #0f172a; color: white; padding: 2px 10px; border-radius: 10px; font-size: 10.5px; font-family: 'JetBrains Mono', monospace; }
        
        .progress-section { text-align: center; margin-bottom: 20px; }
        .progress-title { font-size: 18px; font-weight: 800; margin-bottom: 6px; }
        .progress-subtitle { font-size: 12.5px; color: #64748b; margin-bottom: 16px; }
        .progress-track { height: 12px; background: #f1f5f9; border-radius: 10px; overflow: hidden; margin-bottom: 12px; }
        .progress-fill { height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6, #16a34a); background-size: 200% 100%; width: 0%; transition: width 0.4s ease; border-radius: 10px; animation: shimmer 2s linear infinite; }
        @keyframes shimmer { 0% { background-position: 200% 0; } 100% { background-position: -200% 0; } }
        .progress-info { display: flex; justify-content: space-between; font-size: 13px; color: #64748b; font-family: 'JetBrains Mono', monospace; font-weight: 600; margin-bottom: 8px; }
        
        /* ═══════════════════════════════════════════
           LISTA DE SMS
           ═══════════════════════════════════════════ */
        .sms-list {
            max-height: 600px;
            overflow-y: auto;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            background: #fafbfc;
        }
        .sms-list::-webkit-scrollbar { width: 8px; }
        .sms-list::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .sms-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .sms-list::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .sms-item {
            display: grid;
            grid-template-columns: 40px 130px 1fr 80px 110px;
            gap: 12px;
            padding: 11px 14px;
            align-items: center;
            border-bottom: 1px solid #f1f5f9;
            background: white;
            transition: background 0.3s;
            position: relative;
        }
        .sms-item:last-child { border-bottom: none; }
        
        /* Estados */
        .sms-item.pendiente {
            background: #fafbfc;
        }
        .sms-item.enviando {
            background: #eef2ff;
            border-left: 4px solid #6366f1;
            animation: pulseRow 1.2s ease-in-out infinite;
        }
        @keyframes pulseRow {
            0%, 100% { background: #eef2ff; }
            50% { background: #e0e7ff; }
        }
        .sms-item.enviado {
            background: #f0fdf4;
            border-left: 4px solid #16a34a;
        }
        .sms-item.fallido {
            background: #fef2f2;
            border-left: 4px solid #dc2626;
        }
        
        /* Checkbox visual */
        .sms-check {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            border: 2px solid #cbd5e1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: all 0.3s;
            margin: 0 auto;
        }
        .sms-item.pendiente .sms-check {
            border-color: #cbd5e1;
            color: transparent;
        }
        .sms-item.enviando .sms-check {
            border-color: #6366f1;
            background: #eef2ff;
            color: #6366f1;
            animation: rotateIcon 1s linear infinite;
        }
        @keyframes rotateIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .sms-item.enviado .sms-check {
            border-color: #16a34a;
            background: #16a34a;
            color: white;
            transform: scale(1.1);
        }
        .sms-item.fallido .sms-check {
            border-color: #dc2626;
            background: #dc2626;
            color: white;
        }
        
        .sms-tel {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            font-size: 12.5px;
            color: #0f172a;
        }
        .sms-nombre {
            font-size: 12.5px;
            color: #475569;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .sms-puerto {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11.5px;
            font-weight: 700;
            color: #6366f1;
            text-align: center;
        }
        .sms-item.enviado .sms-puerto { color: #16a34a; }
        .sms-item.fallido .sms-puerto { color: #dc2626; }
        
        .sms-estado {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-family: 'JetBrains Mono', monospace;
            padding: 3px 8px;
            border-radius: 6px;
            text-align: center;
            white-space: nowrap;
        }
        .sms-item.pendiente .sms-estado { background: #f1f5f9; color: #94a3b8; }
        .sms-item.enviando .sms-estado { background: #e0e7ff; color: #4338ca; }
        .sms-item.enviado .sms-estado { background: #dcfce7; color: #15803d; }
        .sms-item.fallido .sms-estado { background: #fee2e2; color: #b91c1c; }
        
        @media (max-width: 700px) {
            .sms-item { grid-template-columns: 40px 1fr 80px; gap: 8px; }
            .sms-item .sms-nombre { display: none; }
        }
        
        /* Acciones finales */
        .final-actions { display: none; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .final-actions.show { display: flex; }
        .btn { flex: 1; min-width: 150px; padding: 12px 20px; border-radius: 10px; font-weight: 700; text-decoration: none; text-align: center; font-size: 13px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.15s; border: none; cursor: pointer; }
        .btn:hover { transform: translateY(-1px); }
        .btn-indigo { background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; box-shadow: 0 2px 6px rgba(99,102,241,0.3); }
        .btn-emerald { background: linear-gradient(135deg, #16a34a, #15803d); color: white; box-shadow: 0 2px 6px rgba(22,163,74,0.3); }
        .btn-slate { background: #f1f5f9; color: #475569; border: 1.5px solid #e2e8f0; }
        
        .info-alert { background: #eef2ff; padding: 14px 18px; border-radius: 12px; border-left: 4px solid #6366f1; font-size: 12.5px; line-height: 1.7; color: #3730a3; margin-bottom: 16px; }
        .info-alert.done { background: #f0fdf4; border-left-color: #16a34a; color: #15803d; }
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="wrapper">
        <div class="page-bar">
            <div class="page-bar-left">
                <div class="page-icon" id="pageIcon"><i class="fas fa-cogs fa-spin"></i></div>
                <div>
                    <div class="page-title">Procesando Campaña #<?= $campana_id ?></div>
                    <div class="page-subtitle"><?= htmlspecialchars($campana['nombre']) ?></div>
                </div>
            </div>
            <a href="colas.php" class="btn btn-slate" style="flex:none;padding:10px 16px;"><i class="fas fa-arrow-left"></i> Volver a Colas</a>
        </div>

        <!-- STATS -->
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-paper-plane"></i></div>
                <div class="stat-info"><div class="v" id="statTotal"><?= $stats['total'] ?></div><div class="l">Total</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info"><div class="v" id="statOk"><?= $stats['exitosos'] ?: 0 ?></div><div class="l">Enviados</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon red"><i class="fas fa-times"></i></div>
                <div class="stat-info"><div class="v" id="statFail"><?= $stats['fallidos'] ?: 0 ?></div><div class="l">Fallidos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><div class="v" id="statPend"><?= $stats['pendientes'] ?: 0 ?></div><div class="l">Pendientes</div></div>
            </div>
        </div>

        <!-- PROGRESO -->
        <div class="card">
            <div class="progress-section">
                <div class="progress-title" id="progressTitle">Enviando SMS...</div>
                <div class="progress-subtitle" id="progressSubtitle">El envío se procesa por lotes. Puedes cerrar esta ventana.</div>
            </div>

            <div class="progress-info">
                <span id="progressText">0 / <?= $stats['total'] ?></span>
                <span id="progressPct">0%</span>
            </div>
            <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        <!-- LISTA DE SMS -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-list-check"></i> Lista de Envíos
                <span class="badge" id="badgeCount"><?= count($detalles) ?> SMS</span>
            </div>
            
            <div class="sms-list" id="smsList">
                <?php foreach ($detalles as $d): 
                    $estado = in_array($d['estado'], ['enviado', 'fallido', 'pendiente']) ? $d['estado'] : 'pendiente';
                    
                    $estado_texto = [
                        'pendiente' => 'Pendiente',
                        'enviado' => 'Enviado',
                        'fallido' => 'Fallido'
                    ][$estado] ?? 'Pendiente';
                    
                    $estado_icon = [
                        'pendiente' => 'circle',
                        'enviado' => 'check',
                        'fallido' => 'times'
                    ][$estado] ?? 'circle';
                    
                    // Puerto real desde la respuesta
                    $puerto_display = '—';
                    if ($estado === 'enviado' && !empty($d['respuesta'])) {
                        if (preg_match('/\[P(\d+)\]/', $d['respuesta'], $m)) {
                            $puerto_display = puertoRealOpenVox($m[1]);
                        }
                    }
                ?>
                <div class="sms-item <?= $estado ?>" 
                     id="sms-<?= $d['id'] ?>"
                     data-estado="<?= $estado ?>">
                    <div class="sms-check">
                        <i class="fas fa-<?= $estado_icon ?>"></i>
                    </div>
                    <div class="sms-tel"><?= htmlspecialchars($d['telefono']) ?></div>
                    <div class="sms-nombre"><?= htmlspecialchars($d['nombre'] ?: '—') ?></div>
                    <div class="sms-puerto"><?= $puerto_display ?></div>
                    <div class="sms-estado"><?= $estado_texto ?></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="final-actions" id="finalActions">
                <a href="colas.php" class="btn btn-indigo"><i class="fas fa-layer-group"></i> Volver a Colas</a>
                <a href="reportes.php?campana_id=<?= $campana_id ?>" class="btn btn-slate"><i class="fas fa-chart-bar"></i> Ver Reporte</a>
                <a href="descargar_reporte.php?id=<?= $campana_id ?>" class="btn btn-emerald"><i class="fas fa-download"></i> Descargar CSV</a>
            </div>
        </div>

        <div class="info-alert" id="infoAlert">
            <strong>ℹ️ Modo Cola:</strong> Los SMS se envían por lotes. 
            Puedes <strong>cerrar esta ventana</strong> y volver más tarde — el progreso se guarda en la base de datos.
        </div>
    </div>

    <script>
        const CAMPANA_ID = <?= $campana_id ?>;
        const LOTE_SIZE = 5;
        const DELAY_ENTRE_LOTES = 1200;

        let procesando = false;
        let detenido = false;
        let completado = false;

        // ═══════════════════════════════════════════
        // PROCESAR SIGUIENTE LOTE
        // ═══════════════════════════════════════════
        async function procesarSiguiente() {
            if (procesando || completado || detenido) return;
            procesando = true;

            // Marcar los próximos pendientes como "enviando"
            marcarSiguientesPendientes();

            try {
                const resp = await fetch(`worker_cola.php?campana_id=${CAMPANA_ID}&lote=${LOTE_SIZE}&t=${Date.now()}`);
                const data = await resp.json();

                if (!data.success) {
                    console.error('Error:', data.error);
                    procesando = false;
                    setTimeout(procesarSiguiente, 3000);
                    return;
                }

                // Actualizar stats
                actualizarStats(data.stats);

                // Actualizar cada SMS en la lista
                if (data.detalles) {
                    data.detalles.forEach(d => actualizarSMS(d));
                }

                // Actualizar progreso
                const procesados = data.stats.exitosos + data.stats.fallidos;
                actualizarProgreso(procesados, data.stats.total);

                // ¿Terminó?
                if (data.completado) {
                    completado = true;
                    mostrarCompletado(data.stats);
                    procesando = false;
                    return;
                }

                procesando = false;
                setTimeout(procesarSiguiente, DELAY_ENTRE_LOTES);

            } catch (e) {
                console.error('Error en lote:', e);
                procesando = false;
                setTimeout(procesarSiguiente, 3000);
            }
        }

        // ═══════════════════════════════════════════
        // MARCAR SIGUIENTES PENDIENTES COMO "ENVIANDO"
        // ═══════════════════════════════════════════
        function marcarSiguientesPendientes() {
            let count = 0;
            const items = document.querySelectorAll('.sms-item.pendiente');
            for (let i = 0; i < items.length && count < LOTE_SIZE; i++) {
                const item = items[i];
                item.classList.remove('pendiente');
                item.classList.add('enviando');
                item.dataset.estado = 'enviando';
                item.querySelector('.sms-check').innerHTML = '<i class="fas fa-spinner"></i>';
                item.querySelector('.sms-estado').textContent = 'Enviando';
                count++;
            }
        }

        // ═══════════════════════════════════════════
        // ACTUALIZAR UN SMS ESPECÍFICO
        // ═══════════════════════════════════════════
        function actualizarSMS(d) {
            const item = document.getElementById('sms-' + d.id);
            if (!item) return;
            
            // Limpiar clases de estado
            item.classList.remove('pendiente', 'enviando', 'enviado', 'fallido');
            item.classList.add(d.estado);
            item.dataset.estado = d.estado;
            
            // Actualizar icono
            const iconMap = {
                'enviado': 'check',
                'fallido': 'times',
                'pendiente': 'circle'
            };
            item.querySelector('.sms-check').innerHTML = `<i class="fas fa-${iconMap[d.estado] || 'circle'}"></i>`;
            
            // Actualizar puerto
            item.querySelector('.sms-puerto').textContent = d.puerto || '—';
            
            // Actualizar estado texto
            const estadoTexto = {
                'enviado': 'Enviado',
                'fallido': 'Fallido',
                'pendiente': 'Pendiente'
            };
            item.querySelector('.sms-estado').textContent = estadoTexto[d.estado] || 'Pendiente';
            
            // Si es fallido, mostrar tooltip con el error
            if (d.estado === 'fallido' && d.error) {
                item.title = 'Error: ' + d.error;
            }
            
            // Scroll suave al item actual
            item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        // ═══════════════════════════════════════════
        // ACTUALIZAR STATS
        // ═══════════════════════════════════════════
        function actualizarStats(stats) {
            document.getElementById('statTotal').textContent = stats.total;
            document.getElementById('statOk').textContent = stats.exitosos;
            document.getElementById('statFail').textContent = stats.fallidos;
            document.getElementById('statPend').textContent = stats.pendientes;
        }

        // ═══════════════════════════════════════════
        // ACTUALIZAR PROGRESO
        // ═══════════════════════════════════════════
        function actualizarProgreso(actual, total) {
            const pct = total > 0 ? Math.round((actual / total) * 100) : 0;
            document.getElementById('progressFill').style.width = pct + '%';
            document.getElementById('progressText').textContent = actual + ' / ' + total;
            document.getElementById('progressPct').textContent = pct + '%';
        }

        // ═══════════════════════════════════════════
        // MOSTRAR COMPLETADO
        // ═══════════════════════════════════════════
        function mostrarCompletado(stats) {
            document.getElementById('progressTitle').textContent = '¡Campaña Completada!';
            document.getElementById('progressSubtitle').textContent = 
                `${stats.exitosos} exitosos de ${stats.total} mensajes`;
            
            document.getElementById('pageIcon').className = 'page-icon completado';
            document.getElementById('pageIcon').innerHTML = '<i class="fas fa-check"></i>';

            actualizarProgreso(stats.total, stats.total);

            document.getElementById('finalActions').classList.add('show');
            document.getElementById('infoAlert').classList.add('done');
            document.getElementById('infoAlert').innerHTML = 
                '<strong>✅ Completado:</strong> La campaña se procesó completamente.';
        }

        // ═══════════════════════════════════════════
        // DETENER AL CERRAR
        // ═══════════════════════════════════════════
        window.addEventListener('beforeunload', function() {
            detenido = true;
        });

        // ═══════════════════════════════════════════
        // INICIAR
        // ═══════════════════════════════════════════
        <?php if ($stats['pendientes'] > 0): ?>
            setTimeout(procesarSiguiente, 500);
        <?php else: ?>
            // Ya está completada
            mostrarCompletado({
                total: <?= (int)$stats['total'] ?>,
                exitosos: <?= (int)$stats['exitosos'] ?>,
                fallidos: <?= (int)$stats['fallidos'] ?>,
                pendientes: 0
            });
            actualizarProgreso(<?= (int)$stats['total'] ?>, <?= (int)$stats['total'] ?>);
        <?php endif; ?>
    </script>
</body>
</html>