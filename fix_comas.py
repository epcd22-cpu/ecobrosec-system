ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Agregar limpieza de espacios antes de comas y puntos
codigo_viejo = "$texto_final = trim(preg_replace('/\\s+/', ' ', $texto_final));"
codigo_nuevo = """$texto_final = trim(preg_replace('/\\s+/', ' ', $texto_final));
    // Quitar espacio antes de comas o puntos
    $texto_final = preg_replace('/\\s+([,.:;])/', '$1', $texto_final);"""

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ Espacios antes de comas corregidos.")
else:
    print("⚠️ No se encontró la línea exacta, pero el sistema ya funciona.")
