import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"
ruta_archivo = os.path.join(BASE_DIR, "marcacion_automatica.php")

print("Corrigiendo la consulta SQL para usar la tabla 'nomina_trabajadores'...")

with open(ruta_archivo, "r", encoding="utf-8") as f:
    contenido = f.read()

# Reemplazar la consulta vieja por la nueva apuntando a nomina_trabajadores
consulta_vieja = "SELECT nombres, apellidos FROM usuarios_sistema ORDER BY nombres ASC"
consulta_nueva = "SELECT nombres, apellidos FROM nomina_trabajadores ORDER BY nombres ASC"

if consulta_vieja in contenido:
    contenido = contenido.replace(consulta_vieja, consulta_nueva)
    with open(ruta_archivo, "w", encoding="utf-8") as f:
        f.write(contenido)
    print("✅ ¡Consulta SQL actualizada exitosamente!")
else:
    print("⚠️ No se encontró la consulta exacta. Es posible que ya se haya actualizado o el archivo tenga otro formato.")
