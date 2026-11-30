import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

print("1. Actualizando Interfaz Web (marcacion_automatica.php)...")
frontend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();
$rutas_menu = [__DIR__ . '/../../menu.php', __DIR__ . '/../../sistema-sms/menu.php'];
$menu_path = '';
foreach ($rutas_menu as $ruta) { if (file_exists($ruta)) { $menu_path = $ruta; break; } }
$plantillas = $pdo->query("SELECT id, nombre FROM ivr_plantillas WHERE estado = 'activo'")->fetchAll(PDO::FETCH_ASSOC);

$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");

$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as ok, 
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'fallido') as err 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if ($menu_path) include $menu_path; ?>
<style>
    .ivr-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; font-family: "Segoe UI", Arial, sans-serif; }
    .ivr-title { font-size: 22px; font-weight: 700; color: #294c72; margin-bottom: 25px; }
    .ivr-card { background: white; border-radius: 12px; border: 1px solid #e8edf2; box-shadow: 0 4px 12px rgba(15,30,50,.03); padding: 25px; margin-bottom: 30px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    .form-label { display: block; font-weight: 600; font-size: 13px; color: #4a5768; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 10px 15px; border: 1px solid #e8edf2; border-radius: 8px; font-size: 14px; color: #4a5768; box-sizing: border-box; }
    .form-control:disabled { background-color: #f8fafc; color: #294c72; font-weight: 700; letter-spacing: 1px; text-align: center; }
    .btn-guardar { background-color: #294c72; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; width: 100%; }
    .chk-container { display: flex; align-items: center; gap: 10px; margin-top: 10px; font-size: 14px; color: #4a5768; font-weight: 600; }
    .table-responsive { overflow-x: auto; }
    .ivr-table { width: 100%; border-collapse: collapse; text-align: left; }
    .ivr-table th { color: #94a0af; font-size: 11px; text-transform: uppercase; font-weight: 700; padding: 15px 10px; border-bottom: 2px solid #f1f5f9; }
    .ivr-table td { padding: 15px 10px; border-bottom: 1px solid #f1f5f9; color: #4a5768; font-size: 13px; vertical-align: middle; }
    .badge { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; display: inline-block; }
    .bg-green { background-color: #e6f4ec; color: #50715e; } .bg-yellow { background-color: #fdf3e3; color: #c58b1a; } .bg-blue { background-color: #eaf1f8; color: #294c72; }
    .bg-p1 { background-color: #fcf3f4; color: #a64d55; } .bg-p2 { background-color: #fdf3e3; color: #c58b1a; } .bg-p3 { background-color: #f1f5f9; color: #94a0af; }
    .progress-wrapper { width: 100%; max-width: 200px; }
    .progress-text { font-size: 12px; font-weight: 700; margin-bottom: 5px; display: flex; justify-content: space-between; }
    .progress-bg { background-color: #e2e8f0; border-radius: 10px; height: 8px; width: 100%; overflow: hidden; }
    .progress-bar { height: 100%; border-radius: 10px; transition: width 0.3s ease; }
    .progress-bar.bg-orange { background-color: #f39c12; } .progress-bar.bg-green { background-color: #50715e; }
    .progress-details { font-size: 11px; color: #94a0af; margin-top: 4px; }
    .acciones-grid { display: flex; gap: 6px; flex-wrap: wrap; }
    .btn-accion { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: 600; text-decoration: none; transition: all 0.2s; }
    .btn-accion:hover { background: #f8fafc; }
    .btn-accion.btn-pausar { color: #c58b1a; border-color: #fde8c4; } .btn-accion.btn-reanudar { color: #50715e; border-color: #d5e8dc; } .btn-accion.btn-eliminar { color: #a64d55; border-color: #f3d3d6; }
</style>
<div class="ivr-container">
    <h2 class="ivr-title"><i class="fas fa-layer-group"></i> Gestión de Campañas IVR</h2>
    
    <div class="ivr-card">
        <h3 style="font-size: 16px; color: #294c72; margin-top: 0; margin-bottom: 20px;">Nueva Campaña</h3>
        <form id="formCampana" enctype="multipart/form-data">
            
            <!-- Generador de Código -->
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Cedente</label>
                    <select name="cedente" id="cedente" class="form-control" required onchange="generarCodigo()">
                        <option value="">Seleccione...</option>
                        <option value="MXE">MXE</option><option value="SLE">SLE</option><option value="SLC">SLC</option>
                        <option value="DNE">DNE</option><option value="DIN">DIN</option><option value="ETC">ETC</option>
                        <option value="ETA">ETA</option><option value="RMC">RMC</option><option value="RM">RM</option><option value="MXC">MXC</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tipo / Campaña</label>
                    <input type="text" name="tipo" id="tipo" class="form-control" required placeholder="Ej: TI" oninput="generarCodigo()">
                </div>
                <div class="form-group">
                    <label class="form-label">Ejecutivo</label>
                    <input type="text" name="ejecutivo" id="ejecutivo" class="form-control" required placeholder="Ej: EPCD" oninput="generarCodigo()">
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha/Hora Inicio</label>
                    <input type="datetime-local" name="inicio" id="inicio" class="form-control" required onchange="generarCodigo()">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Código General (Autogenerado)</label>
                    <input type="text" name="nombre_campana" id="nombre_campana" class="form-control" readonly placeholder="Se genera al llenar los campos">
                </div>
                <div class="form-group">
                    <label class="form-label">Fecha/Hora Fin</label>
                    <input type="datetime-local" name="fin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Plantilla de Audio</label>
                    <select name="plantilla_id" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Prioridad</label>
                    <select name="prioridad" class="form-control" required>
                        <option value="1">1 - Alta</option><option value="2" selected>2 - Media</option><option value="3">3 - Baja</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group"><label class="form-label">Archivo CSV</label><input type="file" name="csv" class="form-control" accept=".csv" required></div>
            <div class="chk-container">
                <input type="checkbox" name="activar_ahora" id="activar_ahora" value="1" checked style="width: 18px; height: 18px; cursor: pointer;">
                <label for="activar_ahora" style="cursor: pointer; margin: 0;">Iniciar campaña inmediatamente (si se desmarca, se guarda en pausa)</label>
            </div>
            <button type="submit" class="btn-guardar" id="btnCrear" style="margin-top: 15px;">Guardar Campaña</button>
            <div id="msg" style="margin-top: 15px; text-align: center;"></div>
        </form>
    </div>

    <div class="ivr-card">
        <div class="table-responsive">
            <table class="ivr-table">
                <thead>
                    <tr><th>PRIORIDAD</th><th>NOMBRE</th><th>ESTADO</th><th>PROGRESO</th><th>FECHA</th><th>ACCIONES</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($campanas as $c): 
                        $porcentaje = ($c['total'] > 0) ? round((($c['ok'] + $c['err']) / $c['total']) * 100) : 0;
                        $is_completada = ($porcentaje == 100 || $c['estado'] === 'finalizada');
                        $bar_color = $is_completada ? 'bg-green' : 'bg-orange';
                        $fecha_mostrar = date('d/m/Y, H:i:s', strtotime($c['fecha_inicio'].' '.$c['hora_inicio']));
                    ?>
                    <tr>
                        <td><span class="badge bg-p<?= $c['prioridad'] ?>">P<?= $c['prioridad'] ?></span></td>
                        <td>
                            <strong><?= htmlspecialchars($c['nombre']) ?></strong><br>
                            <small style="color:#94a0af"><?= htmlspecialchars($c['plantilla_nombre']) ?></small>
                        </td>
                        <td>
                            <?php if ($c['estado'] === 'ejecutando'): ?><span class="badge bg-green">En Proceso</span>
                            <?php elseif ($c['estado'] === 'pausada'): ?><span class="badge bg-yellow">Pausada</span>
                            <?php else: ?><span class="badge bg-blue">Completada</span><?php endif; ?>
                        </td>
                        <td>
                            <div class="progress-wrapper">
                                <div class="progress-text">
                                    <span><?= $porcentaje ?>%</span>
                                    <span style="color: #94a0af; font-weight: normal;"><?= $c['ok'] + $c['err'] ?>/<?= $c['total'] ?></span>
                                </div>
                                <div class="progress-bg"><div class="progress-bar <?= $bar_color ?>" style="width: <?= $porcentaje ?>%;"></div></div>
                                <div class="progress-details">ok <?= $c['ok'] ?> - err <?= $c['err'] ?></div>
                            </div>
                        </td>
                        <td><?= $fecha_mostrar ?></td>
                        <td>
                            <div class="acciones-grid">
                                <button class="btn-accion" onclick="alert('En desarrollo')">Ver</button>
                                <?php if ($c['estado'] === 'ejecutando'): ?><button class="btn-accion btn-pausar" data-id="<?= $c['id'] ?>">Pausar</button><?php endif; ?>
                                <?php if ($c['estado'] === 'pausada'): ?><button class="btn-accion btn-reanudar" data-id="<?= $c['id'] ?>">Reanudar</button><?php endif; ?>
                                <button class="btn-accion btn-eliminar" data-id="<?= $c['id'] ?>">Eliminar</button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
function generarCodigo() {
    let fecha = document.getElementById('inicio').value;
    let cedente = document.getElementById('cedente').value;
    let tipo = document.getElementById('tipo').value.toUpperCase();
    let ejecutivo = document.getElementById('ejecutivo').value.toUpperCase();
    let inputCodigo = document.getElementById('nombre_campana');

    if (fecha && cedente && tipo && ejecutivo) {
        let d = new Date(fecha);
        let dia = String(d.getDate()).padStart(2, '0');
        let mes = String(d.getMonth() + 1).padStart(2, '0');
        let anio = d.getFullYear();
        let fechaStr = dia + mes + anio; 
        
        inputCodigo.value = fechaStr + ' ' + cedente + ' ' + tipo + ' ' + ejecutivo;
    } else {
        inputCodigo.value = '';
    }
}

document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); const btn = document.getElementById('btnCrear'); btn.disabled = true; btn.textContent = 'Procesando...';
    const formData = new FormData(ev.target); const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); if (data.ok) { location.reload(); } else { alert(data.error); btn.disabled = false; btn.textContent = 'Guardar Campaña'; }
};
async function cambiarEstado(id, accion) {
    if (accion === 'eliminar' && !confirm('¿Borrar campaña de la cola?')) return;
    await fetch('api_campana_accion.php', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id, accion: accion}) }); location.reload();
}
document.querySelectorAll('.btn-pausar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'pausar'));
document.querySelectorAll('.btn-reanudar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'reanudar'));
document.querySelectorAll('.btn-eliminar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'eliminar'));
</script>"""

with open(os.path.join(BASE_DIR, "marcacion_automatica.php"), "w") as f:
    f.write(frontend_code)

print("2. Actualizando Backend (procesar_campana_ivr.php)...")
backend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();
$nombre = trim($_POST['nombre_campana'] ?? '');
$prioridad = (int)($_POST['prioridad'] ?? 2);
$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);
$inicio = $_POST['inicio'] ?? date('Y-m-d').' 08:00:00';
$fin = $_POST['fin'] ?? date('Y-m-d').' 20:00:00';
$estado = isset($_POST['activar_ahora']) ? 'ejecutando' : 'pausada';

$fecha_inicio = date('Y-m-d', strtotime($inicio)); $hora_inicio = date('H:i:s', strtotime($inicio));
$fecha_fin = date('Y-m-d', strtotime($fin)); $hora_fin = date('H:i:s', strtotime($fin));

if (!$nombre || !$plantilla_id || empty($_FILES['csv']['tmp_name'])) { die(json_encode(['ok' => false, 'error' => 'Faltan datos o CSV.'])); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO ivr_campanas (nombre, prioridad, plantilla_id, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $prioridad, $plantilla_id, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $estado]);
    $campana_id = $pdo->lastInsertId();
    
    $file = $_FILES['csv']['tmp_name']; $handle = fopen($file, "r");
    $primera_fila = fgetcsv($handle, 1000, ",");
    $encabezados = array_map(function($h) { return strtolower(trim($h)); }, $primera_fila);
    $stmt_insert = $pdo->prepare("INSERT INTO ivr_detalles (campana_id, telefono, nombre, datos_json) VALUES (?, ?, ?, ?)");
    $insertados = 0;
    while (($fila = fgetcsv($handle, 1000, ",")) !== false) {
        $registro = []; foreach ($encabezados as $i => $col) { $registro[$col] = trim($fila[$i] ?? ''); }
        $telefono = preg_replace('/[^0-9]/', '', $registro['telefono'] ?? '');
        if (strlen($telefono) < 9) continue;
        if (strlen($telefono) == 9 && substr($telefono, 0, 1) == '9') $telefono = '0' . $telefono;
        $stmt_insert->execute([$campana_id, $telefono, $registro['nombre'] ?? 'Cliente', json_encode($registro)]);
        $insertados++;
    }
    fclose($handle); $pdo->commit();
    
    $mensaje_estado = ($estado === 'ejecutando') ? 'iniciada' : 'guardada en pausa';
    echo json_encode(['ok' => true, 'mensaje' => "Campaña '$nombre' $mensaje_estado con $insertados números."]);
} catch (Exception $e) { $pdo->rollBack(); echo json_encode(['ok' => false, 'error' => $e->getMessage()]); }
?>"""
with open(os.path.join(BASE_DIR, "procesar_campana_ivr.php"), "w") as f:
    f.write(backend_code)

print("✅ ¡Generador de códigos de campaña implementado con éxito!")
