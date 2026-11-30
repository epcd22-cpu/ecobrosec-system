import os

RUTA_ARCHIVO = "/home/cobrosec/public_html/rem_system/modules/ivr/marcacion_automatica.php"

if not os.path.exists(RUTA_ARCHIVO):
    print("❌ Error: No se encontró el archivo.")
    exit()

os.system(f"cp {RUTA_ARCHIVO} {RUTA_ARCHIVO}.bak")

nuevo_contenido = """<?php
// /rem_system/modules/ivr/marcacion_automatica.php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();

$rutas_menu = [__DIR__ . '/../../menu.php', __DIR__ . '/../../sistema-sms/menu.php'];
$menu_path = '';
foreach ($rutas_menu as $ruta) {
    if (file_exists($ruta)) { $menu_path = $ruta; break; }
}

$plantillas = $pdo->query("SELECT id, nombre FROM ivr_plantillas WHERE estado = 'activo'")->fetchAll(PDO::FETCH_ASSOC);

$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as procesados FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id ORDER BY c.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if ($menu_path) include $menu_path; ?>

<style>
    .ivr-container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; font-family: "Segoe UI", Arial, sans-serif; }
    .ivr-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e8edf2; }
    .ivr-title { font-size: 22px; font-weight: 700; color: #294c72; margin: 0; }
    .ivr-subtitle { font-size: 13px; color: #94a0af; margin: 5px 0 0 0; }
    .ivr-card { background: white; border-radius: 12px; border: 1px solid #e8edf2; box-shadow: 0 4px 12px rgba(15,30,50,.03); padding: 25px; margin-bottom: 30px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    .form-label { display: block; font-weight: 600; font-size: 13px; color: #4a5768; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 10px 15px; border: 1px solid #e8edf2; border-radius: 8px; font-size: 14px; color: #4a5768; box-sizing: border-box; }
    .form-control:focus { outline: none; border-color: #294c72; box-shadow: 0 0 0 3px rgba(41,76,114,0.1); }
    
    .btn-guardar { background-color: #294c72; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: background 0.2s; width: 100%; }
    .btn-guardar:hover { background-color: #1e3a5a; }
    
    .ivr-table { width: 100%; border-collapse: collapse; text-align: left; }
    .ivr-table th { background-color: #f1f5f9; color: #94a0af; font-size: 11px; text-transform: uppercase; padding: 12px; border-bottom: 1px solid #e8edf2; }
    .ivr-table td { padding: 12px; border-bottom: 1px solid #e8edf2; color: #4a5768; font-size: 13px; vertical-align: middle; }
    
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
    .bg-green { background-color: #e6f4ec; color: #50715e; }
    .bg-yellow { background-color: #fdf3e3; color: #c58b1a; }
    .bg-blue { background-color: #eaf1f8; color: #294c72; }
    
    .btn-accion { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 6px 10px; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.2s; font-size: 12px; font-weight: 600; margin-right: 4px; }
    .btn-accion:hover { background: #f4f8fc; color: #294c72; border-color: #294c72; }
    .btn-accion.btn-rojo:hover { background: #fcf3f4; color: #a64d55; border-color: #a64d55; }
</style>

<div class="ivr-container">
    <div class="ivr-header">
        <div>
            <h2 class="ivr-title"><i class="fas fa-phone-volume"></i> Campañas IVR</h2>
            <p class="ivr-subtitle">Cree y programe campañas de llamadas automáticas.</p>
        </div>
    </div>

    <div class="ivr-card">
        <h3 style="font-size: 16px; color: #294c72; margin-top: 0; margin-bottom: 20px;">Nueva Campaña</h3>
        <form id="formCampana" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nombre de la Campaña</label>
                    <input type="text" name="nombre_campana" class="form-control" required placeholder="Ej: Cobranza Octubre">
                </div>
                <div class="form-group">
                    <label class="form-label">Plantilla de Audio</label>
                    <select name="plantilla_id" class="form-control" required>
                        <option value="">Seleccione una plantilla...</option>
                        <?php foreach ($plantillas as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Fecha de Inicio</label>
                    <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Hora de Inicio</label>
                    <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" value="08:00" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Fecha de Fin</label>
                    <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Hora de Fin</label>
                    <input type="time" name="hora_fin" id="hora_fin" class="form-control" value="20:00" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Archivo CSV (Columna "telefono" y "nombre")</label>
                <input type="file" name="csv" class="form-control" accept=".csv" required>
            </div>

            <button type="submit" class="btn-guardar" id="btnCrear">Crear y Encolar Campaña</button>
            <div id="msg" style="margin-top: 15px; font-weight: 600; text-align: center;"></div>
        </form>
    </div>

    <div class="ivr-card">
        <table class="ivr-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Campaña</th>
                    <th>Plantilla</th>
                    <th>Fechas y Horario</th>
                    <th>Progreso</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($campanas as $c): ?>
                <tr>
                    <td style="color: #94a0af;">#<?= $c['id'] ?></td>
                    <td><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                    <td><?= htmlspecialchars($c['plantilla_nombre']) ?></td>
                    <td>
                        <div style="font-size: 11px;">
                            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?> al <?= date('d/m/Y', strtotime($c['fecha_fin'])) ?><br>
                            <i class="far fa-clock"></i> <?= substr($c['hora_inicio'], 0, 5) ?> a <?= substr($c['hora_fin'], 0, 5) ?>
                        </div>
                    </td>
                    <td><?= $c['procesados'] ?> / <?= $c['total'] ?> (<?= $c['pendientes'] ?> pendientes)</td>
                    <td>
                        <?php if ($c['estado'] === 'ejecutando'): ?>
                            <span class="badge bg-green">Ejecutando</span>
                        <?php elseif ($c['estado'] === 'pausada'): ?>
                            <span class="badge bg-yellow">Pausada</span>
                        <?php else: ?>
                            <span class="badge bg-blue">Finalizada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($c['estado'] === 'ejecutando'): ?>
                            <button class="btn-accion btn-pausar" data-id="<?= $c['id'] ?>" style="color: #c58b1a;">Pausar</button>
                        <?php elseif ($c['estado'] === 'pausada'): ?>
                            <button class="btn-accion btn-reanudar" data-id="<?= $c['id'] ?>" style="color: #50715e;">Reanudar</button>
                        <?php endif; ?>
                        <?php if ($c['estado'] !== 'finalizada'): ?>
                            <button class="btn-accion btn-rojo btn-eliminar" data-id="<?= $c['id'] ?>">Detener y Borrar</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$campanas): ?>
                    <tr><td colspan="7" style="text-align: center; color: #94a0af; padding: 20px;">No hay campañas creadas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Poner la fecha de hoy por defecto en el inicio y 7 días después en el fin
document.getElementById('fecha_inicio').valueAsDate = new Date();
let nextWeek = new Date();
nextWeek.setDate(nextWeek.getDate() + 7);
document.getElementById('fecha_fin').valueAsDate = nextWeek;

document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault();
    const btn = document.getElementById('btnCrear');
    const msg = document.getElementById('msg');
    btn.disabled = true;
    btn.textContent = 'Procesando CSV...';
    msg.innerHTML = '';
    const formData = new FormData(ev.target);
    const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json();
    if (data.ok) {
        msg.innerHTML = '<span style="color: #50715e;"><i class="fas fa-check-circle"></i> ' + data.mensaje + '</span>';
        setTimeout(() => location.reload(), 2000);
    } else {
        msg.innerHTML = '<span style="color: #a64d55;"><i class="fas fa-times-circle"></i> ' + data.error + '</span>';
        btn.disabled = false;
        btn.textContent = 'Crear y Encolar Campaña';
    }
};

async function cambiarEstado(id, accion) {
    if (accion === 'eliminar' && !confirm('¿Estás seguro de detener y borrar esta campaña?')) return;
    const res = await fetch('api_campana_accion.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({id: id, accion: accion})
    });
    const data = await res.json();
    if (data.ok) location.reload();
    else alert('Error: ' + data.error);
}

document.querySelectorAll('.btn-pausar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'pausar'));
document.querySelectorAll('.btn-reanudar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'reanudar'));
document.querySelectorAll('.btn-eliminar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'eliminar'));
</script>
"""

with open(RUTA_ARCHIVO, 'w', encoding='utf-8') as f:
    f.write(nuevo_contenido)
print("✅ Archivo visual modificado exitosamente.")
