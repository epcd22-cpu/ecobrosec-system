ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Buscar la línea del diccionario actual
codigo_viejo = "$buscar = ['Jhon', 'Bryan', 'Washington', 'Jonathan', 'Katherine', 'Byron', 'Xavier'];"
codigo_nuevo = "$buscar = ['Jhon', 'Bryan', 'Washington', 'Jonathan', 'Katherine', 'Byron', 'Xavier', 'Elvis', 'Kevin', 'Karen'];"

if codigo_viejo in contenido:
    contenido = contenido.replace(codigo_viejo, codigo_nuevo)
else:
    # Si el diccionario no existía, lo creamos
    codigo_base = "$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, \"UTF-8\");"
    codigo_nuevo_base = """$val_formateado = mb_convert_case(trim($val), MB_CASE_TITLE, "UTF-8");
        $buscar = ['Jhon', 'Bryan', 'Washington', 'Jonathan', 'Katherine', 'Byron', 'Xavier', 'Elvis', 'Kevin', 'Karen'];
        $reemplazar = ['Yon', 'Brayan', 'Guashington', 'Yonatan', 'Katerin', 'Bairon', 'Javier', 'Elbis', 'Kebin', 'Káren'];
        $val_formateado = str_ireplace($buscar, $reemplazar, $val_formateado);"""
    contenido = contenido.replace(codigo_base, codigo_nuevo_base)

# Actualizar también la lista de reemplazos si ya existía
if "$reemplazar = ['Yon'" in contenido and "'Elbis'" not in contenido:
    contenido = contenido.replace(
        "$reemplazar = ['Yon', 'Brayan', 'Guashington', 'Yonatan', 'Katerin', 'Bairon', 'Javier'];",
        "$reemplazar = ['Yon', 'Brayan', 'Guashington', 'Yonatan', 'Katerin', 'Bairon', 'Javier', 'Elbis', 'Kebin', 'Káren'];"
    )

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ 'Elvis' agregado al diccionario (se leerá como 'Elbis').")
