import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Actualizar la tabla que se carga por AJAX
print("1. Actualizando la tabla AJAX...")
ajax_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);

$totales = ['ok' => 0, 'err' => 0, 'activas' => 0];

foreach ($campanas as $c) {
    $totales['ok'] += $c['ok'];
    $totales['err'] += $c['err'];
    
    $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
    $bar_color = ($porcentaje == 100 || $c['estado'] === 'finalizada') ? 'bg-success' : 'bg-warning';
    
    $badge_class = 'badge-primary'; 
    $status_txt = 'EN PROCESO';
    
    if ($c['estado'] === 'pausada') { 
        $badge_class = 'badge-warning'; 
        $status_txt = 'PAUSADA'; 
    } elseif ($c['estado'] === 'finalizada') { 
        $badge_class = 'badge-success'; 
        $status_txt = 'COMPLETADA'; 
    } elseif ($c['estado'] === 'ejecutando' && $c['pendientes'] == 0 && $c['total'] > 0) {
        $badge_class = 'badge-info'; 
        $status_txt = '<span class="spinner-dots">MARCANDO</span>'; 
    } else {
        $totales['activas']++;
    }
    
    ?>
    <tr>
        <td>
            <div class="td-bold"><?= htmlspecialchars($c['nombre']) ?></div>
            <div class="td-sub"><i class="fas fa-file-audio"></i> <?= htmlspecialchars($c['plantilla_nombre']) ?></div>
        </td>
        <td><span class="badge <?= $badge_class ?>"><?= $status_txt ?></span></td>
        <td style="width: 25%;">
            <div class="progress-info">
                <span><?= $porcentaje ?>%</span>
                <span class="text-muted"><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
            </div>
            <div class="progress-bg">
                <div class="progress-fill <?= $bar_color ?> <?= ($c['estado'] === 'ejecutando') ? 'progress-bar-animated' : '' ?>" style="width: <?= $porcentaje ?>%;"></div>
            </div>
            <div class="progress-details">
                <span class="text-success"><i class="fas fa-check-circle"></i> <?= $c['ok'] ?></span> 
                <span class="text-danger"><i class="fas fa-times-circle"></i> <?= $c['err'] ?></span> 
                <span class="text-warning"><i class="fas fa-clock"></i> <?= $c['pendientes'] ?></span>
            </div>
        </td>
        <td>
            <div class="td-sub"><?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?></div>
            <div class="td-bold" style="font-size: 11px;"><?= date('H:i', strtotime($c['hora_inicio'])) ?></div>
        </td>
        <td>
            <div class="action-btns">
                <?php if ($c['estado'] === 'ejecutando' && $c['pendientes'] > 0): ?>
                    <button class="btn-icon btn-pausar" data-id="<?= $c['id'] ?>" title="Pausar"><i class="fas fa-pause"></i></button>
                <?php elseif ($c['estado'] === 'pausada'): ?>
                    <button class="btn-icon btn-reanudar" data-id="<?= $c['id'] ?>" title="Reanudar"><i class="fas fa-play"></i></button>
                <?php endif; ?>
                <button class="btn-icon btn-del btn-eliminar" data-id="<?= $c['id'] ?>" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
            </div>
        </td>
    </tr>
    <?php
}
// Enviar totales al frontend mediante un data attribute oculto
echo "<script>document.getElementById('total-ok').innerText = '{$totales['ok']}'; document.getElementById('total-err').innerText = '{$totales['err']}'; document.getElementById('total-activas').innerText = '{$totales['activas']}';</script>";
?>"""
with open(os.path.join(BASE_DIR, "ajax_tabla_campanas.php"), "w") as f:
    f.write(ajax_code)

# 2. Actualizar el Frontend (Diseño)
print("2. Actualizando el Dashboard Visual...")
frontend_path = os.path.join(BASE_DIR, "marcacion_automatica.php")
with open(frontend_path, "r", encoding="utf-8") as f:
    contenido = f.read()

# Reemplazar la sección de la tabla para añadir el dashboard de resumen
tabla_vieja = """    <!-- Panel de Control -->
    <div class="control-panel">
        <div class="tabs">
            <div class="tab active">Campañas en Sistema</div>
        </div>
        <div class="live-indicator">
            <div class="dot"></div> Actualizando en Tiempo Real
        </div>
    </div>"""

tabla_nueva = """    <!-- Tarjetas de Resumen (Dashboard) -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
        <div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 5px solid #10b981; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase;">Llamadas Exitosas</div>
            <div style="font-size: 28px; font-weight: 800; color: #1e293b; margin-top: 5px;" id="total-ok">0</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 5px solid #ef4444; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase;">Llamadas Fallidas</div>
            <div style="font-size: 28px; font-weight: 800; color: #1e293b; margin-top: 5px;" id="total-err">0</div>
        </div>
        <div style="background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; border-left: 5px solid #3b82f6; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div style="font-size: 13px; font-weight: 600; color: #64748b; text-transform: uppercase;">Campañas Activas</div>
            <div style="font-size: 28px; font-weight: 800; color: #1e293b; margin-top: 5px;" id="total-activas">0</div>
        </div>
    </div>

    <div class="control-panel">
        <div class="tabs">
            <div class="tab active">Campañas en Sistema</div>
        </div>
        <div class="live-indicator">
            <div class="dot"></div> Actualizando en Tiempo Real
        </div>
    </div>"""

if tabla_vieja in contenido:
    contenido = contenido.replace(tabla_vieja, tabla_nueva)
else:
    # Si no encuentra el panel exacto, lo inserta antes de la tabla
    contenido = contenido.replace("    <!-- Tabla en Tiempo Real -->", tabla_nueva + "\n    <!-- Tabla en Tiempo Real -->")

# Inyectar nuevos estilos CSS
css_nuevo = """
    /* ESTILOS DASHBOARD V2 */
    @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(5,150,105,0.4); } 70% { box-shadow: 0 0 0 6px rgba(5,150,105,0); } 100% { box-shadow: 0 0 0 0 rgba(5,150,105,0); } }
    @keyframes progress-stripes { from { background-position: 1rem 0; } to { background-position: 0 0; } }
    @keyframes dots { 0%, 20% { color: rgba(0,0,0,0); text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0); } 40% { color: #2563eb; text-shadow: .25em 0 0 rgba(0,0,0,0), .5em 0 0 rgba(0,0,0,0); } 60% { text-shadow: .25em 0 0 #2563eb, .5em 0 0 rgba(0,0,0,0); } 80%, 100% { text-shadow: .25em 0 0 #2563eb, .5em 0 0 #2563eb; } }
    
    .progress-bar-animated {
        background-image: linear-gradient(45deg, rgba(255,255,255,0.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.15) 50%, rgba(255,255,255,0.15) 75%, transparent 75%, transparent);
        background-size: 1rem 1rem;
        animation: progress-stripes 1s linear infinite;
    }
    .badge-info { background: #eff6ff; color: #2563eb; }
    .spinner-dots::after { content: '...'; animation: dots 1.5s steps(5, end) infinite; }
    .progress-details i { font-size: 10px; }
"""
if "ESTILOS DASHBOARD V2" not in contenido:
    contenido = contenido.replace("</style>", css_nuevo + "\n</style>")

with open(frontend_path, "w", encoding="utf-8") as f:
    f.write(contenido)

print("✅ ¡Dashboard en tiempo real V2 aplicado con éxito!")
