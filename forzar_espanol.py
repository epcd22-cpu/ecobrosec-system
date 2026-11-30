ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Envolver el nombre en SSML para forzar fonética en español
codigo_viejo = """$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        $texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', ' ' . $val_formateado . ' ', $texto_final);"""

codigo_nuevo = """$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        // Envolver en etiqueta lang para forzar fonética en español
        $val_formateado = '<lang xml:lang="es-EC">' . $val_formateado . '</lang>';
        $texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', ' ' . $val_formateado . ' ', $texto_final);"""

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ API actualizada con etiquetas SSML de idioma.")
else:
    print("⚠️ No se encontró la línea exacta en la API.")
