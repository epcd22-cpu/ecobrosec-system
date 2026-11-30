ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Reemplazar la construcción del arreglo llamadas para que incluya el id
import re
patron = r"\$llamadas\[\]\s*=\s*\[.*?\];"
reemplazo = "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz'], 'id' => $row['detalle_id']];"

contenido = re.sub(patron, reemplazo, contenido, flags=re.DOTALL)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ API actualizada: Ahora envía el ID del detalle.")
