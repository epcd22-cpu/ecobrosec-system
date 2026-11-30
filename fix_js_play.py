ruta = "/home/cobrosec/public_html/rem_system/modules/ivr/plantillas.php"
with open(ruta, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Bloque viejo de JS
js_viejo = """<script>
function playAudio(file) {
    let url = 'http://issabel.cobrosec.ec/play_audio.php?file=' + file;
    let audio = new Audio(url);
    audio.play().catch(e => alert('Asegúrate de haber creado play_audio.php en Issabel'));
}
</script>"""

# Bloque nuevo de JS (apunta al MP3 de cPanel)
js_nuevo = """<script>
function playAudio(file) {
    // file viene como "cobrosec/tpl_10.ulaw"
    // Extraemos el ID (10)
    let match = file.match(/tpl_(\\d+)/);
    if (!match) return alert('Audio no válido');
    
    let id = match[1];
    // Ruta relativa a la carpeta audios en cPanel
    let url = '../../audios/tpl_' + id + '.mp3'; 
    let audio = new Audio(url);
    
    audio.play().catch(e => {
        alert('El audio aún no se ha subido a cPanel o no existe. Por favor, regenera la plantilla.');
    });
}
</script>"""

# Reemplazar
if js_viejo in contenido:
    contenido = contenido.replace(js_viejo, js_nuevo)
    with open(ruta, 'w', encoding='utf-8') as f:
        f.write(contenido)
    print("✅ JavaScript actualizado correctamente.")
else:
    print("⚠️ No se encontró el script viejo. Revisa el archivo manualmente.")
