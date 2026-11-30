<?php
header('Content-Type: application/json; charset=utf-8');

if (($_POST['token'] ?? '') !== 'CobraSec_IVR_2026_TokenSeguro_xyz123') {
    die(json_encode(['ok' => false, 'error' => 'Token invalido']));
}

$id = (int)($_POST['id'] ?? 0);
if (!$id || !isset($_FILES['file'])) {
    die(json_encode(['ok' => false, 'error' => 'Faltan datos']));
}

$dir = __DIR__ . '/../../audios/';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$path = $dir . "tpl_{$id}.mp3";
if (move_uploaded_file($_FILES['file']['tmp_name'], $path)) {
    chmod($path, 0644);
    echo json_encode(['ok' => true, 'path' => $path]);
} else {
    echo json_encode(['ok' => false, 'error' => 'Error al mover archivo. Permisos denegados.']);
}
