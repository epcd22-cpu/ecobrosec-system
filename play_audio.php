<?php
$file = basename($_GET['file'] ?? '');
if (!$file) { die("Falta el archivo"); }

$ruta_local = __DIR__ . '/cobrosec/' . $file;

if (file_exists($ruta_local)) {
    $ext = strtolower(pathinfo($ruta_local, PATHINFO_EXTENSION));
    
    // Si es MP3, lo forzamos a reproducir en el navegador
    if ($ext == 'mp3') {
        header('Content-Type: audio/mpeg');
        header('Content-Disposition: inline; filename="' . $file . '"');
    } else {
        // Si es ULAW, avisamos que es audio básico
        header('Content-Type: audio/basic');
    }
    
    readfile($ruta_local);
    exit;
} else {
    http_response_code(404);
    echo "No se pudo cargar el audio. Archivo no encontrado.";
}
