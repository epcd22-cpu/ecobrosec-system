import re

ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# 1. Eliminar cualquier LIMIT fijo que se haya puesto antes
contenido = contenido.replace("LIMIT 1", "")
contenido = contenido.replace("LIMIT 5", "")
contenido = contenido.replace("LIMIT 10", "")

# 2. Insertar la lógica de chips activos antes de preparar la consulta
if "// LÓGICA DE CHIPS ACTIVOS" not in contenido:
    logica_chips = """
// LÓGICA DE CHIPS ACTIVOS: 2 llamadas por cada chip activo
$stmt_chips = $pdo->query("SELECT COUNT(*) FROM puertos_config WHERE activo = 1");
$chips_activos = (int)$stmt_chips->fetchColumn();
$limite_llamadas = ($chips_activos > 0) ? ($chips_activos * 2) : 2; // Si falla, por defecto 2

$sql = "SELECT d.id as detalle_id, d.telefono, d.datos_json, 
        COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto, p.voz, d.campana_id, c.nombre as nombre_campana
        FROM ivr_detalles d 
        JOIN ivr_campanas c ON d.campana_id = c.id 
        LEFT JOIN ivr_plantillas p ON c.plantilla_id = p.id
        WHERE d.estado = 'pendiente' AND c.estado = 'ejecutando' 
        AND c.fecha_inicio <= ? AND c.fecha_fin >= ? AND c.hora_inicio <= ? AND c.hora_fin >= ? 
        ORDER BY c.prioridad ASC, d.id ASC 
        LIMIT $limite_llamadas";

$stmt = $pdo->prepare($sql); 
$stmt->execute([$fecha_actual, $fecha_actual, $hora_actual, $hora_actual]);
"""
    # Buscar la consulta antigua y reemplazarla por la dinámica
    patron_sql = r'\$sql = "SELECT d\.id as detalle_id.*?\$stmt = \$pdo->prepare\(\$sql\);\s*\$stmt->execute\(\[\$fecha_actual, \$fecha_actual, \$hora_actual, \$hora_actual\]\);'
    contenido = re.sub(patron_sql, logica_chips, contenido, flags=re.DOTALL)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ API actualizada: Límite dinámico de 2 llamadas por chip activo.")
