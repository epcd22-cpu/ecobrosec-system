import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

print("1. Actualizando la lógica de la tabla AJAX...")
api_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);

foreach ($campanas as $c) {
    $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
    $bar_color = 'bg-orange';
    
    // Lógica de estados mejorada
    $status_class = 'st-ejecutando'; 
    $status_txt = 'En Proceso';
    
    if ($c['estado'] === 'pausada') { 
        $status_class = 'st-pausada'; 
        $status_txt = 'Pausada'; 
    } elseif ($c['estado'] === 'finalizada') { 
        $status_class = 'st-finalizada'; 
        $status_txt = 'Completada'; 
        $bar_color = 'bg-green';
    } elseif ($c['estado'] === 'ejecutando' && $c['pendientes'] == 0 && $c['total'] > 0) {
        // Si ya no hay pendientes pero aún no se ha finalizado, está en proceso de marcado
        $status_class = 'st-marcando'; 
        $status_txt = '<i class="fas fa-circle-notch fa-spin"></i> Marcando...'; 
        $bar_color = 'bg-green';
    }
    
    ?>
    <tr>
        <td>
            <div style="font-weight: 700; color: #1e293b; font-size: 13px;"><?= htmlspecialchars($c['nombre']) ?></div>
            <div style="font-size: 11px; color: #64748b;"><i class="fas fa-file-audio"></i> <?= htmlspecialchars($c['plantilla_nombre']) ?></div>
        </td>
        <td><span class="badge-status <?= $status_class ?>"><?= $status_txt ?></span></td>
        <td>
            <div class="prog-top">
                <span><?= $porcentaje ?>%</span>
                <span><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
            </div>
            <div class="prog-bar-bg"><div class="prog-bar-fill <?= $bar_color ?>" style="width: <?= $porcentaje ?>%;"></div></div>
            <div class="prog-details">
                <span class="text-ok">ok <?= $c['ok'] ?></span> - <span class="text-err">err <?= $c['err'] ?></span> - <span class="text-pend">pend <?= $c['pendientes'] ?></span>
            </div>
        </td>
        <td style="font-size: 12px; color: #64748b;"><?= date('d/m/Y H:i', strtotime($c['fecha_inicio'].' '.$c['hora_inicio'])) ?></td>
        <td>
            <div class="action-buttons">
                <?php if ($c['estado'] === 'ejecutando' && $c['pendientes'] > 0): ?>
                    <button class="btn-sm btn-pausar" data-id="<?= $c['id'] ?>" title="Pausar"><i class="fas fa-pause"></i></button>
                <?php elseif ($c['estado'] === 'pausada'): ?>
                    <button class="btn-sm btn-reanudar" data-id="<?= $c['id'] ?>" title="Reanudar"><i class="fas fa-play"></i></button>
                <?php endif; ?>
                
                <button class="btn-sm btn-stop btn-eliminar" data-id="<?= $c['id'] ?>" title="Eliminar"><i class="fas fa-trash"></i></button>
            </div>
        </td>
    </tr>
    <?php
}
?>"""
with open(os.path.join(BASE_DIR, "ajax_tabla_campanas.php"), "w") as f:
    f.write(api_code)

print("2. Actualizando estilos (botones más pequeños y animaciones)...")
frontend_path = os.path.join(BASE_DIR, "marcacion_automatica.php")
with open(frontend_path, "r", encoding="utf-8") as f:
    contenido = f.read()

# Añadir el estilo para 'Marcando...'
css_nuevo = """
    .st-marcando { background: #e0f2fe; color: #0284c7; }
    /* Botones más pequeños */
    .btn-sm { padding: 4px 8px !important; font-size: 11px !important; height: 28px;}
    .btn-sm i { font-size: 11px; }
"""
if ".st-marcando" not in contenido:
    contenido = contenido.replace("</style>", css_nuevo + "</style>")

with open(frontend_path, "w", encoding="utf-8") as f:
    f.write(contenido)

print("✅ ¡Interfaz corregida y botones reducidos!")
