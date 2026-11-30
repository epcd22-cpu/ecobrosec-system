import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

# 1. Crear el proxy play_audio.php en cPanel
proxy_code = """<?php
$file = basename($_GET['file'] ?? '');
if (!$file) { die("Falta el archivo"); }

$url = "http://issabel.cobrosec.ec/play_audio.php?file=" . urlencode($file);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
$audio_data = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code == 200 && $audio_data) {
    header('Content-Type: audio/wav');
    echo $audio_data;
} else {
    http_response_code(404);
    echo "No se pudo cargar el audio.";
}
"""
with open(os.path.join(BASE_DIR, "play_audio.php"), "w") as f:
    f.write(proxy_code)

# 2. Modificar plantillas.php para que use el proxy local
ruta_plantillas = os.path.join(BASE_DIR, "plantillas.php")
with open(ruta_plantillas, 'r', encoding='utf-8') as f:
    contenido = f.read()

# Reemplazar la URL de Issabel por la ruta relativa local
contenido = contenido.replace(
    "let url = 'http://issabel.cobrosec.ec/play_audio.php?file=' + file;",
    "let url = 'play_audio.php?file=' + file;"
)

with open(ruta_plantillas, 'w', encoding='utf-8') as f:
    f.write(contenido)

print("✅ ¡Proxy creado y JavaScript actualizado con éxito!")
