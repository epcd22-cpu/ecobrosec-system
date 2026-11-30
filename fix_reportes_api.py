ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# 1. Enviar el ID del detalle en el JSON
contenido = contenido.replace(
    "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz']];",
    "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz'], 'id' => $row['detalle_id']];"
)

# 2. Mejorar la auto-finalización: solo finalizar si TODOS los números tienen resultado (Webhook)
contenido = contenido.replace(
    "$pdo->exec(\"UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND d.estado = 'pendiente') = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0\");",
    "$pdo->exec(\"UPDATE ivr_campanas c SET c.estado = 'finalizada' WHERE c.estado = 'ejecutando' AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id AND (d.estado = 'pendiente' OR d.resultado_llamada IS NULL)) = 0 AND (SELECT COUNT(*) FROM ivr_detalles d WHERE d.campana_id = c.id) > 0\");"
)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ API corregida: Envía el ID y no finaliza hasta que el Webhook confirme.")
