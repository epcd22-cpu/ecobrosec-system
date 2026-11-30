ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# 1. Formatear el nombre y asegurar que tenga un espacio al final si no lo tiene
codigo_viejo = """$val_formateado = mb_convert_case($val, MB_CASE_TITLE, "UTF-8");
        $texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', $val_formateado, $texto_final);"""

codigo_nuevo = """// Formatear el nombre a Titulo (Ej: JUAN PEREZ -> Juan Perez)
        $val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        // Reemplazar la variable asegurando que tenga un espacio a los lados para que la IA haga pausa
        $texto_final = preg_replace('/\\{\\s*' . preg_quote($key, '/') . '\\s*\\}/i', ' ' . $val_formateado . ' ', $texto_final);"""

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
    
    # 2. Limpiar los espacios dobles que se puedan generar al reemplazar
    if "preg_replace('/\\s+/', ' ', $texto_final)" not in contenido:
        contenido = contenido.replace(
            "} \n    $llamadas[] =",
            "} \n    $texto_final = trim(preg_replace('/\\s+/', ' ', $texto_final));\n    $llamadas[] ="
        )

    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ API actualizada para agregar pausas naturales alrededor del nombre.")
else:
    print("⚠️ No se encontró el bloque exacto. Revisa api_ivr.php")
