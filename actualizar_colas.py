import os
import subprocess

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Actualizar Base de Datos (Agregar columna prioridad)
print("1. Actualizando Base de Datos...")
php_db = """<?php
require_once 'sistema-sms/config.php';
$pdo = getDB();
try {
    $pdo->exec("ALTER TABLE ivr_campanas ADD COLUMN prioridad INT DEFAULT 2 AFTER nombre");
    echo "Columna prioridad agregada.\\n";
} catch (Exception $e) {
    echo "La columna ya existe.\\n";
}
?>"""
with open(os.path.join(BASE_DIR, "update_db_colas.php"), "w") as f:
    f.write(php_db)
os.system(f"php {os.path.join(BASE_DIR, 'update_db_colas.php')}")
os.remove(os.path.join(BASE_DIR, "update_db_colas.php"))

# 2. Modificar api_ivr.php (Lógica de Colas)
print("2. Actualizando API (api_ivr.php)...")
api_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Guayaquil');
$hora_actual = date('H:i:s');
$fecha_actual = date('Y-m-d');
$pdo = getDB();

// LÓGICA DE COLA: Ordena por prioridad (1=Alta) y luego por orden de llegada (id)
$sql = "SELECT d.id as detalle_id, d.telefono, d.datos_json, COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto, d.campana_id, c.nombre as nombre_campana
        FROM ivr_detalles d 
        JOIN ivr_campanas c ON d.campana_id = c.id 
        LEFT JOIN ivr_plantillas p ON c.plantilla_id = p.id
        WHERE d.estado = 'pendiente' AND c.estado = 'ejecutando' 
        AND c.fecha_inicio <= ? AND c.fecha_fin >= ? AND c.hora_inicio <= ? AND c.hora_fin >= ? 
        ORDER BY c.prioridad ASC, d.id ASC 
        LIMIT 5";

$stmt = $pdo->prepare($sql); 
$stmt->execute([$fecha_actual, $fecha_actual, $hora_actual, $hora_actual]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$rows) { die(json_encode(['ok' => false, 'mensaje' => 'No hay números pendientes o fuera de horario.'])); }

$llamadas = []; 
$ids = [];
foreach ($rows as $row) {
    $texto_final = $row['texto']; 
    $datos = json_decode($row['datos_json'], true) ?: [];
    foreach ($datos as $key => $val) { 
        $texto_final = str_replace('{' . $key . '}', $val, $texto_final); 
    }
    $llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'campana' => $row['nombre_campana']];
    $ids[] = $row['detalle_id'];
}

$ids_string = implode(',', $ids);
$pdo->exec("UPDATE ivr_detalles SET estado = 'procesado', fecha_procesado = NOW() WHERE id IN ($ids_string)");
echo json_encode(['ok' => true, 'llamadas' => $llamadas]);
?>"""
with open(os.path.join(BASE_DIR, "api_ivr.php"), "w") as f:
    f.write(api_code)

# 3. Modificar marcacion_automatica.php (UI con Prioridad)
print("3. Actualizando Interfaz Web (marcacion_automatica.php)...")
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
    (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as procesados 
    FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id 
    ORDER BY c.prioridad ASC, c.id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if ($menu_path) include $menu_path; ?>
<style>
    .ivr-container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; font-family: "Segoe UI", Arial, sans-serif; }
    .ivr-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #e8edf2; }
    .ivr-title { font-size: 22px; font-weight: 700; color: #294c72; margin: 0; }
    .ivr-card { background: white; border-radius: 12px; border: 1px solid #e8edf2; box-shadow: 0 4px 12px rgba(15,30,50,.03); padding: 25px; margin-bottom: 30px; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .form-group { margin-bottom: 15px; }
    .form-label { display: block; font-weight: 600; font-size: 13px; color: #4a5768; margin-bottom: 8px; }
    .form-control { width: 100%; padding: 10px 15px; border: 1px solid #e8edf2; border-radius: 8px; font-size: 14px; color: #4a5768; box-sizing: border-box; }
    .btn-guardar { background-color: #294c72; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; width: 100%; }
    .ivr-table { width: 100%; border-collapse: collapse; text-align: left; }
    .ivr-table th { background-color: #f1f5f9; color: #94a0af; font-size: 11px; text-transform: uppercase; padding: 12px; border-bottom: 1px solid #e8edf2; }
    .ivr-table td { padding: 12px; border-bottom: 1px solid #e8edf2; color: #4a5768; font-size: 13px; }
    .badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
    .bg-green { background-color: #e6f4ec; color: #50715e; } .bg-yellow { background-color: #fdf3e3; color: #c58b1a; } .bg-blue { background-color: #eaf1f8; color: #294c72; }
    .bg-p1 { background-color: #fcf3f4; color: #a64d55; font-size:10px;} .bg-p2 { background-color: #fdf3e3; color: #c58b1a; font-size:10px;} .bg-p3 { background-color: #f1f5f9; color: #94a0af; font-size:10px;}
    .btn-accion { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; margin-right: 4px; }
</style>
<div class="ivr-container">
    <h2 class="ivr-title"><i class="fas fa-layer-group"></i> Cola de Campañas IVR</h2>
    <div class="ivr-card">
        <h3 style="font-size: 16px; color: #294c72; margin-top: 0; margin-bottom: 20px;">Nueva Campaña</h3>
        <form id="formCampana" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Nombre de la Campaña</label><input type="text" name="nombre_campana" class="form-control" required placeholder="Ej: Cobranza Alta"></div>
                <div class="form-group"><label class="form-label">Plantilla de Audio</label><select name="plantilla_id" class="form-control" required><option value="">Seleccione...</option><?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="form-grid" style="grid-template-columns: 1fr 1fr 1fr;">
                <div class="form-group">
                    <label class="form-label">Prioridad en Cola</label>
                    <select name="prioridad" class="form-control" required>
                        <option value="1">1 - Alta (Sale primero)</option>
                        <option value="2" selected>2 - Media (Normal)</option>
                        <option value="3">3 - Baja (Al final)</option>
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Fecha/Hora Inicio</label><input type="datetime-local" name="inicio" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Fecha/Hora Fin</label><input type="datetime-local" name="fin" class="form-control" required></div>
            </div>
            <div class="form-group"><label class="form-label">Archivo CSV (Columna "telefono" y "nombre")</label><input type="file" name="csv" class="form-control" accept=".csv" required></div>
            <button type="submit" class="btn-guardar" id="btnCrear">Añadir a la Cola</button>
            <div id="msg" style="margin-top: 15px; text-align: center;"></div>
        </form>
    </div>
    <div class="ivr-card">
        <table class="ivr-table">
            <thead><tr><th>Prioridad</th><th>Campaña</th><th>Fechas y Horario</th><th>Progreso</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($campanas as $c): ?>
                <tr>
                    <td><span class="badge bg-p<?= $c['prioridad'] ?>">P<?= $c['prioridad'] ?></span></td>
                    <td><strong><?= htmlspecialchars($c['nombre']) ?></strong><br><small style="color:#94a0af"><?= htmlspecialchars($c['plantilla_nombre']) ?></small></td>
                    <td><i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($c['fecha_inicio'].' '.$c['hora_inicio'])) ?> <br> <i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($c['fecha_fin'].' '.$c['hora_fin'])) ?></td>
                    <td><?= $c['procesados'] ?> / <?= $c['total'] ?> (<?= $c['pendientes'] ?> pendientes)</td>
                    <td>
                        <?php if ($c['estado'] === 'ejecutando'): ?><span class="badge bg-green">En Cola</span>
                        <?php elseif ($c['estado'] === 'pausada'): ?><span class="badge bg-yellow">Pausada</span>
                        <?php else: ?><span class="badge bg-blue">Finalizada</span><?php endif; ?>
                    </td>
                    <td>
                        <?php if ($c['estado'] === 'ejecutando'): ?><button class="btn-accion btn-pausar" data-id="<?= $c['id'] ?>">Pausar</button><?php endif; ?>
                        <?php if ($c['estado'] === 'pausada'): ?><button class="btn-accion btn-reanudar" data-id="<?= $c['id'] ?>">Reanudar</button><?php endif; ?>
                        <?php if ($c['estado'] !== 'finalizada'): ?><button class="btn-accion btn-eliminar" data-id="<?= $c['id'] ?>" style="color:#a64d55">Borrar</button><?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); const btn = document.getElementById('btnCrear'); btn.disabled = true; btn.textContent = 'Procesando...';
    const formData = new FormData(ev.target); const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); if (data.ok) { location.reload(); } else { alert(data.error); btn.disabled = false; btn.textContent = 'Añadir a la Cola'; }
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

# 4. Modificar procesar_campana_ivr.php (Para recibir prioridad)
print("4. Actualizando Backend (procesar_campana_ivr.php)...")
backend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();
$nombre = trim($_POST['nombre_campana'] ?? '');
$prioridad = (int)($_POST['prioridad'] ?? 2);
$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);
$inicio = $_POST['inicio'] ?? date('Y-m-d').' 08:00:00';
$fin = $_POST['fin'] ?? date('Y-m-d').' 20:00:00';

$fecha_inicio = date('Y-m-d', strtotime($inicio)); $hora_inicio = date('H:i:s', strtotime($inicio));
$fecha_fin = date('Y-m-d', strtotime($fin)); $hora_fin = date('H:i:s', strtotime($fin));

if (!$nombre || !$plantilla_id || empty($_FILES['csv']['tmp_name'])) { die(json_encode(['ok' => false, 'error' => 'Faltan datos o CSV.'])); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO ivr_campanas (nombre, prioridad, plantilla_id, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?, 'ejecutando')");
    $stmt->execute([$nombre, $prioridad, $plantilla_id, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin]);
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
    echo json_encode(['ok' => true, 'mensaje' => "Campaña P$prioridad creada con $insertados números."]);
} catch (Exception $e) { $pdo->rollBack(); echo json_encode(['ok' => false, 'error' => $e->getMessage()]); }
?>"""
with open(os.path.join(BASE_DIR, "procesar_campana_ivr.php"), "w") as f:
    f.write(backend_code)

print("✅ ¡Sistema de Colas y Prioridades implementado con éxito!")
