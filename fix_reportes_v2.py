import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Arreglar la hora en el reporte
print("Corrigiendo zona horaria en el reporte...")
ruta_rep = os.path.join(BASE_DIR, "reporte_llamadas.php")
with open(ruta_rep, 'r', encoding='utf-8') as f:
    contenido = f.read()
if "date_default_timezone_set" not in contenido:
    contenido = contenido.replace("<?php\n", "<?php\ndate_default_timezone_set('America/Guayaquil');\n")
with open(ruta_rep, 'w', encoding='utf-8') as f:
    f.write(contenido)

# 2. Arreglar la hora en la API de la tabla
print("Corrigiendo lógica de campaña (no completar si faltan resultados)...")
ruta_ajax = os.path.join(BASE_DIR, "ajax_tabla_campanas.php")
with open(ruta_ajax, 'r', encoding='utf-8') as f:
    contenido = f.read()
if "date_default_timezone_set" not in contenido:
    contenido = contenido.replace("<?php\n", "<?php\ndate_default_timezone_set('America/Guayaquil');\n")

# Solo marcar como finalizada si ya no hay pendientes Y todos los procesados tienen resultado_llamada
query_vieja = "UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0"
query_nueva = "UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND (d.estado = 'pendiente' OR d.resultado_llamada IS NULL)) = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0"
contenido = contenido.replace(query_vieja, query_nueva)

with open(ruta_ajax, 'w', encoding='utf-8') as f:
    f.write(contenido)

print("✅ Hora y lógica de campaña corregidas.")
