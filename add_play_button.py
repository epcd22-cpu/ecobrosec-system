ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/plantillas.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Agregar el botón de Play al lado del estado del WAV
estado_wav_viejo = """<?php if ($p['archivo_wav']): ?>
                            <span class="badge badge-wav"><i class="fas fa-check-circle"></i> Generado</span>
                        <?php else: ?>
                            <span class="badge badge-inactivo">Sin audio</span>
                        <?php endif; ?>"""

estado_wav_nuevo = """<?php if ($p['archivo_wav']): ?>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <span class="badge badge-wav"><i class="fas fa-check-circle"></i> Generado</span>
                                <button onclick="playAudio('<?= basename($p['archivo_wav']) ?>')" class="btn-accion" style="color: #294c72; border-color: #294c72;" title="Escuchar Audio">
                                    <i class="fas fa-play"></i>
                                </button>
                            </div>
                        <?php else: ?>
                            <span class="badge badge-inactivo">Sin audio</span>
                        <?php endif; ?>"""

if estado_wav_viejo in contenido:
    contenido = contenido.replace(estado_wav_viejo, estado_wav_nuevo)
    
    # Agregar el script de reproducción
    script_audio = """
<script>
function playAudio(file) {
    // Usamos el endpoint de Issabel para reproducir
    let url = 'http://issabel.cobrosec.ec/play_audio.php?file=' + file;
    let audio = new Audio(url);
    audio.play();
}
</script>
"""
    if "</body>" in contenido:
        contenido = contenido.replace("</body>", script_audio + "\n</body>")
    else:
        contenido += script_audio
        
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ Botón de Play agregado a las plantillas.")
else:
    print("⚠️ No se encontró el bloque exacto del WAV. Revisa el archivo.")
