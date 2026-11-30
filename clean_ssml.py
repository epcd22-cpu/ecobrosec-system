ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Quitar la etiqueta XML y dejar el texto normal
codigo_viejo = """$val_formateado = '<lang xml:lang="es-EC">' . $val_formateado . '</lang>';
        $texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', ' ' . $val_formateado . ' ', $texto_final);"""

codigo_nuevo = """$texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', ' ' . $val_formateado . ' ', $texto_final);"""

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ Etiquetas XML eliminadas. El nombre se enviará limpio.")
else:
    print("⚠️ No se encontró la etiqueta XML exacta. Revisando...")
    # Intento alternativo
    contenido = contenido.replace("$val_formateado = '<lang xml:lang=\"es-EC\">' . $val_formateado . '</lang>';", "")
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ Etiquetas XML eliminadas (método alternativo).")
