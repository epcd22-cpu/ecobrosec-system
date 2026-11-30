import os
import subprocess

# Rutas de los archivos
BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"
ARCHIVO_FRONTEND = os.path.join(BASE_DIR, "marcacion_automatica.php")
ARCHIVO_BACKEND = os.path.join(BASE_DIR, "procesar_campana_ivr.php")
ARCHIVO_API = os.path.join(BASE_DIR, "api_ivr.php")

print("🚀 Iniciando actualización del módulo IVR...\n")

# ==========================================
# 1. Actualizar la Base de Datos (usando PHP)
# ==========================================
print("1️⃣ Actualizando estructura de la base de datos...")
php_db_update = """<?php
require_once 'sistema-sms/config.php';
$pdo = getDB();
try {
    $pdo->exec("ALTER TABLE ivr_campanas ADD COLUMN fecha_inicio DATE NOT NULL AFTER plantilla_id");
} catch (Exception $e) {}
try {
    $pdo->exec("ALTER TABLE ivr_campanas ADD COLUMN fecha_fin DATE NOT NULL AFTER hora_inicio");
} catch (Exception $e) {}
echo "Base de datos actualizada.\\n";
?>"""
with open(os.path.join(BASE_DIR, "update_db.php"), "w") as f:
    f.write(php_db_update)
os.system(f"php {os.path.join(BASE_DIR, 'update_db.php')}")
os.remove(os.path.join(BASE_DIR, "update_db.php"))


# ==========================================
# 2. Actualizar marcacion_automatica.php (Visual)
# ==========================================
print("\n2️⃣ Modificando marcacion_automatica.php (Diseño visual)...")
frontend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
$pdo = getDB();
$rutas_menu = [__DIR__ . '/../../menu.php', __DIR__ . '/../../sistema-sms/menu.php'];
$menu_path = '';
foreach ($rutas_menu as $ruta) { if (file_exists($ruta)) { $menu_path = $ruta; break; } }
$plantillas = $pdo->query("SELECT id, nombre FROM ivr_plantillas WHERE estado = 'activo'")->fetchAll(PDO::FETCH_ASSOC);
$pdo->exec("UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0");
$campanas = $pdo->query("SELECT c.*, p.nombre as plantilla_nombre, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) as total, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') as pendientes, (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'procesado') as procesados FROM ivr_campanas c JOIN ivr_plantillas p ON c.plantilla_id = p.id ORDER BY c.id DESC")->fetchAll(PDO::FETCH_ASSOC);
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
    .bg-green { background-color: #e6f4ec; color: #50715e; }
    .bg-yellow { background-color: #fdf3e3; color: #c58b1a; }
    .bg-blue { background-color: #eaf1f8; color: #294c72; }
    .btn-accion { background: white; border: 1px solid #e8edf2; color: #4a5768; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; margin-right: 4px; }
</style>
<div class="ivr-container">
    <h2 class="ivr-title"><i class="fas fa-phone-volume"></i> Campañas IVR</h2>
    <div class="ivr-card">
        <form id="formCampana" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Nombre</label><input type="text" name="nombre_campana" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Plantilla</label><select name="plantilla_id" class="form-control" required><option value="">Seleccione...</option><?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Fecha Inicio</label><input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Hora Inicio</label><input type="time" name="hora_inicio" id="hora_inicio" class="form-control" value="08:00" required></div>
            </div>
            <div class="form-grid">
                <div class="form-group"><label class="form-label">Fecha Fin</label><input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required></div>
                <div class="form-group"><label class="form-label">Hora Fin</label><input type="time" name="hora_fin" id="hora_fin" class="form-control" value="20:00" required></div>
            </div>
            <div class="form-group"><label class="form-label">Archivo CSV</label><input type="file" name="csv" class="form-control" accept=".csv" required></div>
            <button type="submit" class="btn-guardar" id="btnCrear">Crear Campaña</button>
            <div id="msg" style="margin-top: 15px; text-align: center;"></div>
        </form>
    </div>
    <div class="ivr-card">
        <table class="ivr-table">
            <thead><tr><th>ID</th><th>Campaña</th><th>Fechas y Horario</th><th>Progreso</th><th>Estado</th><th>Acciones</th></tr></thead>
            <tbody>
                <?php foreach ($campanas as $c): ?>
                <tr>
                    <td>#<?= $c['id'] ?></td><td><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                    <td><i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($c['fecha_inicio'])) ?> al <?= date('d/m/Y', strtotime($c['fecha_fin'])) ?><br><i class="far fa-clock"></i> <?= substr($c['hora_inicio'], 0, 5) ?> a <?= substr($c['hora_fin'], 0, 5) ?></td>
                    <td><?= $c['procesados'] ?> / <?= $c['total'] ?></td>
                    <td><?= ucfirst($c['estado']) ?></td>
                    <td>
                        <?php if ($c['estado'] === 'ejecutando'): ?><button class="btn-accion btn-pausar" data-id="<?= $c['id'] ?>">Pausar</button><?php endif; ?>
                        <?php if ($c['estado'] !== 'finalizada'): ?><button class="btn-accion btn-eliminar" data-id="<?= $c['id'] ?>">Borrar</button><?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
document.getElementById('fecha_inicio').valueAsDate = new Date();
let nextWeek = new Date(); nextWeek.setDate(nextWeek.getDate() + 7);
document.getElementById('fecha_fin').valueAsDate = nextWeek;
document.getElementById('formCampana').onsubmit = async (ev) => {
    ev.preventDefault(); const btn = document.getElementById('btnCrear'); btn.disabled = true; btn.textContent = 'Procesando...';
    const formData = new FormData(ev.target); const res = await fetch('procesar_campana_ivr.php', { method: 'POST', body: formData });
    const data = await res.json(); if (data.ok) { location.reload(); } else { alert(data.error); btn.disabled = false; btn.textContent = 'Crear Campaña'; }
};
async function cambiarEstado(id, accion) { await fetch('api_campana_accion.php', { method: 'POST', body: JSON.stringify({id: id, accion: accion}) }); location.reload(); }
document.querySelectorAll('.btn-pausar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'pausar'));
document.querySelectorAll('.btn-eliminar').forEach(b => b.onclick = () => cambiarEstado(b.dataset.id, 'eliminar'));
</script>"""
with open(ARCHIVO_FRONTEND, "w") as f:
    f.write(frontend_code)


# ==========================================
# 3. Actualizar procesar_campana_ivr.php (Guardar Fechas)
# ==========================================
print("\n3️⃣ Modificando procesar_campana_ivr.php...")
backend_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = getDB();
$nombre = trim($_POST['nombre_campana'] ?? '');
$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);
$fecha_inicio = $_POST['fecha_inicio'] ?? date('Y-m-d');
$hora_inicio = $_POST['hora_inicio'] ?? '08:00:00';
$fecha_fin = $_POST['fecha_fin'] ?? date('Y-m-d');
$hora_fin = $_POST['hora_fin'] ?? '20:00:00';
if (!$nombre || !$plantilla_id || empty($_FILES['csv']['tmp_name'])) { die(json_encode(['ok' => false, 'error' => 'Faltan datos o CSV.'])); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO ivr_campanas (nombre, plantilla_id, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, 'ejecutando')");
    $stmt->execute([$nombre, $plantilla_id, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin]);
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
    echo json_encode(['ok' => true, 'mensaje' => "Campaña creada con $insertados números."]);
} catch (Exception $e) { $pdo->rollBack(); echo json_encode(['ok' => false, 'error' => $e->getMessage()]); }
?>"""
with open(ARCHIVO_BACKEND, "w") as f:
    f.write(backend_code)


# ==========================================
# 4. Actualizar api_ivr.php (Validar Fechas)
# ==========================================
print("\n4️⃣ Modificando api_ivr.php (Para Issabel)...")
api_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('America/Guayaquil');
$hora_actual = date('H:i:s');
$fecha_actual = date('Y-m-d');
$pdo = getDB();
$sql = "SELECT d.id as detalle_id, d.telefono, d.datos_json, COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto 
        FROM ivr_detalles d JOIN ivr_campanas c ON d.campana_id = c.id LEFT JOIN ivr_plantillas p ON c.plantilla_id = p.id
        WHERE d.estado = 'pendiente' AND c.estado = 'ejecutando' 
        AND c.fecha_inicio <= ? AND c.fecha_fin >= ? AND c.hora_inicio <= ? AND c.hora_fin >= ? LIMIT 5";
$stmt = $pdo->prepare($sql); $stmt->execute([$fecha_actual, $fecha_actual, $hora_actual, $hora_actual]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (!$rows) { die(json_encode(['ok' => false, 'mensaje' => 'No hay números pendientes o fuera de horario.'])); }
$llamadas = []; $ids = [];
foreach ($rows as $row) {
    $texto_final = $row['texto']; $datos = json_decode($row['datos_json'], true) ?: [];
    foreach ($datos as $key => $val) { $texto_final = str_replace('{' . $key . '}', $val, $texto_final); }
    $llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final];
    $ids[] = $row['detalle_id'];
}
$ids_string = implode(',', $ids);
$pdo->exec("UPDATE ivr_detalles SET estado = 'procesado' WHERE id IN ($ids_string)");
echo json_encode(['ok' => true, 'llamadas' => $llamadas]);
?>"""
with open(ARCHIVO_API, "w") as f:
    f.write(api_code)

print("\n✅ ¡Todos los archivos y la base de datos han sido actualizados con éxito!")
print("👉 Recarga la página web en tu navegador para ver los cambios.")
