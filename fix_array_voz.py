import re

ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Buscar la línea que arma el arreglo y forzar que incluya la voz
# Usamos regex para ser inmunes a los espacios en blanco
patron = r"\$llamadas\[\]\s*=\s*\[.*?\];"
reemplazo = "$llamadas[] = ['numero' => $row['telefono'], 'texto' => $texto_final, 'voz' => $row['voz']];"

nuevo_contenido = re.sub(patron, reemplazo, contenido)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(nuevo_contenido)
print("✅ Arreglo $llamadas[] actualizado para incluir la voz.")
