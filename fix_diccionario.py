ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Buscar la línea donde formatea el nombre
codigo_viejo = "$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, \"UTF-8\");"
codigo_nuevo = """$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        
        // 🧠 DICCIONARIO FONÉTICO (Agrega aquí los nombres que suenen mal)
        $buscar = ['Jhon', 'Bryan', 'Washington', 'Jonathan', 'Katherine', 'Byron', 'Xavier'];
        $reemplazar = ['Yon', 'Brayan', 'Guashington', 'Yonatan', 'Katerin', 'Bairon', 'Javier'];
        $val_formateado = str_ireplace($buscar, $reemplazar, $val_formateado);"""

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ Diccionario fonético agregado a la API.")
else:
    print("⚠️ No se encontró la línea exacta. Revisa el archivo.")
