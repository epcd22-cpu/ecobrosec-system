import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Crear el receptor de audio (upload_audio.php)
upload_code = """<?php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');

if (($_POST['token'] ?? '') !== 'CobraSec_IVR_2026_TokenSeguro_xyz123') {
    die(json_encode(['ok' => false, 'error' => 'Token invalido']));
}

$id = (int)($_POST['id'] ?? 0);
if (!$id || !isset($_FILES['file'])) {
    die(json_encode(['ok' => false, 'error' => 'Faltan datos']));
}

$dir = __DIR__ . '/../../audios/';
if (!is_dir($dir)) mkdir($dir, 0775, true);

$path = $dir . "tpl_{$id}.mp3";
if (move_uploaded_file($_FILES['file']['tmp_name'], $path)) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'error' => 'Error al mover archivo']);
}
"""
with open(os.path.join(BASE_DIR, "upload_audio.php"), "w") as f:
    f.write(upload_code)

# 2. Actualizar el botón de Play en plantillas.php
ruta_plantillas = os.path.join(BASE_DIR, "plantillas.php")
with open(ruta_plantillas, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Reemplazar la función playAudio por la nueva que usa el MP3 local
js_viejo = """function playAudio(file) {
    let url = 'http://issabel.cobrosec.ec/play_audio.php?file=' + file;
    let audio = new Audio(url);
    audio.play().catch(e => alert('Asegúrate de haber creado play_audio.php en Issabel'));
}"""

js_nuevo = """function playAudio(file) {
    // Extraer el ID de la plantilla del nombre (ej: cobrosec/tpl_10.ulaw -> 10)
    let match = file.match(/tpl_(\\d+)/);
    if (!match) return alert('Audio no encontrado');
    
    let id = match[1];
    let url = '../../audios/tpl_' + id + '.mp3';
    let audio = new Audio(url);
    audio.play().catch(e => alert('El audio aún no se ha subido a cPanel. Por favor regenera la plantilla.'));
}"""

contenido = contenido.replace(js_viejo, js_nuevo)
with open(ruta_plantillas, 'w', encoding='utf-8') as f:
    f.write(contenido)
print("✅ cPanel listo: receptor creado y JavaScript actualizado.")
