<?php
// /rem_system/modules/ivr/api_audio_pendiente.php
require_once __DIR__ . '/../../sistema-sms/config.php';
header('Content-Type: application/json; charset=utf-8');

$pdo = getDB();

// Si Issabel nos avisa que terminó de generar el audio
if (isset($_GET['actualizar']) && $_GET['actualizar'] == 1) {
    $id = (int)$_GET['id'];
    $archivo = 'cobrosec/tpl_' . $id . '.mp3'; // Ahora guardamos la extensión .mp3
    $stmt = $pdo->prepare("UPDATE ivr_plantillas SET archivo_wav = ? WHERE id = ?");
    $stmt->execute([$archivo, $id]);
    die(json_encode(['ok' => true, 'msg' => 'Actualizado']));
}

// Si no, devolvemos la siguiente plantilla pendiente
$stmt = $pdo->query("SELECT id, texto, voz FROM ivr_plantillas WHERE archivo_wav IS NULL OR archivo_wav = '' LIMIT 1");
$plantilla = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plantilla) {
    die(json_encode(['ok' => false, 'mensaje' => 'No hay audios pendientes']));
}

echo json_encode([
    'ok' => true,
    'id' => $plantilla['id'],
    'texto' => $plantilla['texto'],
    'voz' => $plantilla['voz']
]);