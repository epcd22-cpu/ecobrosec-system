ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/plantilla_editar.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

import re
patron = r"\$voces = \[.*?\];"
reemplazo = """$voces = [
    'es-CO-GonzaloNeural' => 'Español Colombia — Gonzalo (Masculina)',
    'es-CO-SalomeNeural'  => 'Español Colombia — Salomé (Femenina)',
    'es-PE-AlexNeural'    => 'Español Perú — Alex (Masculina)',
    'es-MX-DaliaNeural'   => 'Español México — Dalia (Femenina, neutra)',
    'es-MX-JorgeNeural'   => 'Español México — Jorge (Masculina)',
];"""

contenido = re.sub(patron, reemplazo, contenido, flags=re.DOTALL)

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ Voces de Colombia y Perú agregadas.")
