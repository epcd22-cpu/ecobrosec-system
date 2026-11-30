<?php
header('Content-Type: application/json');

$numero = isset($_GET['numero']) ? trim($_GET['numero']) : '';
if (empty($numero)) {
    echo json_encode(['ok' => false, 'error' => 'Falta el número']);
    exit;
}

$archivo = __DIR__ . '/cola_llamadas.txt';

// Leer lo que ya hay
$contenido_actual = file_exists($archivo) ? file_get_contents($archivo) : '';

// Si el archivo no termina en salto de línea, agregamos uno antes del nuevo número
if (strlen($contenido_actual) > 0 && substr($contenido_actual, -1) !== "\n") {
    $contenido_actual .= "\n";
}

// Agregar el nuevo número con su salto de línea
$contenido_actual .= $numero . "\n";

// Guardar todo
file_put_contents($archivo, $contenido_actual, LOCK_EX);

echo json_encode(['ok' => true, 'mensaje' => 'Número encolado correctamente']);
?>