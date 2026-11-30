import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

print("1. Actualizando Base de Datos...")
php_db = """<?php
require_once 'sistema-sms/config.php';
$pdo = getDB();
try {
    $pdo->exec("ALTER TABLE ivr_campanas ADD COLUMN texto_custom TEXT NULL AFTER plantilla_id");
    echo "Columna texto_custom agregada.\\n";
} catch (Exception $e) {
    echo "La columna ya existe.\\n";
}
?>"""
with open(os.path.join(BASE_DIR, "update_db_texto.php"), "w") as f:
    f.write(php_db)
os.system(f"php {os.path.join(BASE_DIR, 'update_db_texto.php')}")
os.remove(os.path.join(BASE_DIR, "update_db_texto.php"))

print("2. Actualizando API (api_ivr.php)...")
api_path = os.path.join(BASE_DIR, "api_ivr.php")
with open(api_path, 'r', encoding='utf-8') as f:
    api_content = f.read()

# Usar texto_custom si existe, sino el de la plantilla
api_content = api_content.replace(
    "COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto",
    "COALESCE(c.texto_custom, p.texto, 'Hola, le hablamos de COBROSEC.') as texto"
)
with open(api_path, 'w', encoding='utf-8') as f:
    f.write(api_content)

print("3. Actualizando Backend (procesar_campana_ivr.php)...")
backend_path = os.path.join(BASE_DIR, "procesar_campana_ivr.php")
with open(backend_path, 'r', encoding='utf-8') as f:
    backend_content = f.read()

backend_content = backend_content.replace(
    "$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);",
    "$plantilla_id = (int)($_POST['plantilla_id'] ?? 0);\n$texto_custom = trim($_POST['texto_custom'] ?? '');\nif ($texto_custom === '') $texto_custom = null;"
)
backend_content = backend_content.replace(
    "INSERT INTO ivr_campanas (nombre, prioridad, plantilla_id, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
    "INSERT INTO ivr_campanas (nombre, prioridad, plantilla_id, texto_custom, fecha_inicio, fecha_fin, hora_inicio, hora_fin, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
)
backend_content = backend_content.replace(
    "$stmt->execute([$nombre, $prioridad, $plantilla_id, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $estado]);",
    "$stmt->execute([$nombre, $prioridad, $plantilla_id, $texto_custom, $fecha_inicio, $fecha_fin, $hora_inicio, $hora_fin, $estado]);"
)
with open(backend_path, 'w', encoding='utf-8') as f:
    f.write(backend_content)

print("4. Actualizando Interfaz (marcacion_automatica.php)...")
frontend_path = os.path.join(BASE_DIR, "marcacion_automatica.php")
with open(frontend_path, 'r', encoding='utf-8') as f:
    frontend_content = f.read()

# Agregar el textarea debajo del select de plantilla
select_plantilla = """<div class="form-group">
                        <label class="form-label">Plantilla de Audio</label>
                        <select name="plantilla_id" id="plantilla_id" class="form-control" required>
                            <option value="">Seleccione...</option>
                            <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </div>"""

nuevo_bloque = """<div class="form-group" style="grid-column: span 2;">
                        <label class="form-label">Plantilla de Audio</label>
                        <select name="plantilla_id" id="plantilla_id" class="form-control" required onchange="cargarTextoPlantilla()">
                            <option value="">Seleccione...</option>
                            <?php foreach ($plantillas as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" id="div_texto_custom" style="grid-column: span 2; display: none;">
                        <label class="form-label">Editar Mensaje (Variables permitidas: {nombre}, etc.)</label>
                        <textarea name="texto_custom" id="texto_custom" class="form-control" rows="2" style="height: 60px; font-family: monospace;"></textarea>
                    </div>"""

# Asegurarnos de reemplazar el bloque correcto (el de la plantilla)
# Como puede haber varios form-group, buscamos el que tiene name="plantilla_id"
import re
patron_select = r'<div class="form-group">\s*<label class="form-label">Plantilla de Audio</label>\s*<select name="plantilla_id" id="plantilla_id".*?</select>\s*</div>'
frontend_content = re.sub(patron_select, nuevo_bloque, frontend_content, flags=re.DOTALL)

# Agregar el script de carga de texto
script_carga = """
function cargarTextoPlantilla() {
    let id = document.getElementById('plantilla_id').value;
    let div = document.getElementById('div_texto_custom');
    let txt = document.getElementById('texto_custom');
    
    if (!id) {
        div.style.display = 'none';
        txt.value = '';
        return;
    }
    
    fetch('api_plantillas_ivr.php?accion=obtener&id=' + id)
        .then(res => res.json())
        .then(data => {
            if (data.ok) {
                div.style.display = 'block';
                txt.value = data.data.texto;
            }
        });
}
"""
if "cargarTextoPlantilla" not in frontend_content:
    frontend_content = frontend_content.replace("</script>", script_carga + "\n</script>")

with open(frontend_path, 'w', encoding='utf-8') as f:
    f.write(frontend_content)

print("✅ ¡Interfaz y Backend actualizados para textos personalizados!")
