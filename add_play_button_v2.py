import re

ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/plantillas.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Buscar el badge de "Generado" usando regex (ignora espacios)
patron = r'(<span class="badge badge-wav">.*?Generado.*?</span>)'
reemplazo = r'''<div style="display:flex; align-items:center; gap:10px;">
                                \1
                                <button onclick="playAudio('<?= basename($p['archivo_wav']) ?>')" class="btn-accion" style="color: #294c72; border-color: #294c72; padding: 4px 8px;" title="Escuchar Audio">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>'''

# Aplicar el reemplazo
nuevo_contenido = re.sub(patron, reemplazo, contenido, flags=re.DOTALL)

# Agregar la función de JavaScript si no existe
script_audio = """
<script>
function playAudio(file) {
    let url = 'http://issabel.cobrosec.ec/play_audio.php?file=' + file;
    let audio = new Audio(url);
    audio.play().catch(e => alert('Asegúrate de haber creado play_audio.php en Issabel'));
}
</script>
"""

if "function playAudio" not in nuevo_contenido:
    nuevo_contenido += script_audio

with open(ruta, 'w', encoding='utf-8') as f:
    f.write(nuevo_contenido)

print("✅ ¡Botón de Play insertado con éxito!")
