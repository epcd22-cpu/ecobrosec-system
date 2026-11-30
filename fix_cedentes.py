import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"
ruta_archivo = os.path.join(BASE_DIR, "marcacion_automatica.php")

print("Actualizando la lista de Cedentes en el Modal...")

with open(ruta_archivo, "r", encoding="utf-8") as f:
    contenido = f.read()

# Bloque de opciones viejo
opciones_viejas = """<option value="MXE">MXE</option><option value="SLE">SLE</option><option value="SLC">SLC</option>
                                <option value="DNE">DNE</option><option value="DIN">DIN</option><option value="ETC">ETC</option>
                                <option value="ETA">ETA</option><option value="RMC">RMC</option><option value="RM">RM</option><option value="MXC">MXC</option>"""

# Bloque de opciones nuevo (con descripciones profesionales)
opciones_nuevas = """<option value="SLE">SLE - Solidario Edma</option>
                                <option value="SLC">SLC - Solidario Cobrosec</option>
                                <option value="DNE">DNE - Diners Edma</option>
                                <option value="MXE">MXE - Marcimex Edma</option>
                                <option value="MXC">MXC - Marcimex Cobrosec</option>
                                <option value="ETC">ETC - Etafashion</option>
                                <option value="RMC">RMC - RM</option>
                                <option value="DIN">DIN - Diners</option>
                                <option value="ETA">ETA - Etafashion</option>
                                <option value="RM">RM - RM</option>"""

# Reemplazar en el archivo
if opciones_viejas in contenido:
    contenido = contenido.replace(opciones_viejas, opciones_nuevas)
    with open(ruta_archivo, "w", encoding="utf-8") as f:
        f.write(contenido)
    print("✅ ¡Lista de cedentes actualizada con descripciones!")
else:
    # Buscar variaciones del bloque en caso de que los espacios estén diferentes
    import re
    patron = r'<option value="MXE">MXE</option>.*?<option value="MXC">MXC</option>'
    if re.search(patron, contenido, re.DOTALL):
        contenido = re.sub(patron, opciones_nuevas, contenido, flags=re.DOTALL)
        with open(ruta_archivo, "w", encoding="utf-8") as f:
            f.write(contenido)
        print("✅ ¡Lista de cedentes actualizada (usando regex)!")
    else:
        print("⚠️ No se encontró el bloque exacto. Revisa el archivo manualmente.")
