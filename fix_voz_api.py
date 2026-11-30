ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Agregar p.voz a la consulta SQL
contenido = contenido.replace(
    "COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto, d.campana_id",
    "COALESCE(p.texto, 'Hola, le hablamos de COBROSEC.') as texto, p.voz, d.campana_id"
)

# Enviar la voz en el JSON
contenido = contenido.replace(
    "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final];",
    "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz']];"
)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ API actualizada para enviar la voz.")
