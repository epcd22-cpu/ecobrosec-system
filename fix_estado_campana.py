ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/ajax_tabla_campanas.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Si pendientes es 0 y no hay error, y la campaña está en ejecutando, marcarla como finalizada
query_vieja = "UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND (d.estado = 'pendiente' OR d.resultado_llamada IS NULL)) = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0"
query_nueva = "UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0"

contenido = contenido.replace(query_vieja, query_nueva)
with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ Lógica de estado de campaña corregida.")
