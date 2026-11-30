ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/marcacion_automatica.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# 1. Agregar scroll al fondo del modal y margen superior
css_modal_viejo = ".modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,0.4); z-index: 1000; }"
css_modal_nuevo = ".modal-bg { display: none; position: fixed; inset: 0; background: rgba(31,48,64,0.4); z-index: 1000; overflow-y: auto; padding: 20px 0; }"

if css_modal_viejo in contenido:
    contenido = contenido.replace(css_modal_viejo, css_modal_nuevo)

# 2. Ajustar el margen del contenido para que no quede pegado arriba
css_content_viejo = ".modal-content { background: white; margin: 3% auto; width: 90%; max-width: 850px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }"
css_content_nuevo = ".modal-content { background: white; margin: 0 auto; width: 90%; max-width: 850px; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); position: relative; }"

if css_content_viejo in contenido:
    contenido = contenido.replace(css_content_viejo, css_content_nuevo)

# 3. Reducir la altura del textarea y la vista previa para que no ocupe tanto
if ".editor-textarea { height: 120px;" in contenido:
    contenido = contenido.replace(".editor-textarea { height: 120px;", ".editor-textarea { height: 90px;")

if ".preview-box { margin-top: 15px; padding: 12px;" in contenido:
    contenido = contenido.replace(".preview-box { margin-top: 15px; padding: 12px;", ".preview-box { margin-top: 10px; padding: 10px;")

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(contenido)

print("✅ Modal ajustado con scroll y altura reducida.")
