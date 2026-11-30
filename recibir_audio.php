<?php
// Recibe los archivos enviados desde Issabel vía POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['audio_mp3']) && isset($_FILES['audio_ulaw'])) {
    $destino = __DIR__ . '/../../audios/'; // Carpeta donde se guardan los audios
    
    $mp3_path = $destino . basename($_FILES['audio_mp3']['name']);
    $ulaw_path = $destino . basename($_FILES['audio_ulaw']['name']);
    
    if (move_uploaded_file($_FILES['audio_mp3']['tmp_name'], $mp3_path) && 
        move_uploaded_file($_FILES['audio_ulaw']['tmp_name'], $ulaw_path)) {
        echo json_encode(['ok' => true, 'mensaje' => 'Archivos guardados correctamente.']);
    } else {
        echo json_encode(['ok' => false, 'error' => 'Error al guardar los archivos en el servidor.']);
    }
} else {
    echo json_encode(['ok' => false, 'error' => 'No se recibieron los archivos.']);
}
