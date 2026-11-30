import re
ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/api_ivr.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Forzar LIMIT 1 en la consulta
contenido = re.sub(r'LIMIT \d+', 'LIMIT 1', contenido)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ API forzada a 1 llamada por minuto.")
