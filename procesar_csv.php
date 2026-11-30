<?php
/**
 * Procesador de CSV para Marcación Automática
 * Ubicación: /rem_system/modules/ivr/procesar_csv.php
 */
header('Content-Type: application/json; charset=utf-8');

// Evitar que el script se corte si el CSV es gigante
set_time_limit(300); 

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['csv'])) {
    echo json_encode(['ok' => false, 'error' => 'No se recibió ningún archivo.']);
    exit;
}

$archivo = $_FILES['csv']['tmp_name'];
if ($_FILES['csv']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'error' => 'Error al subir el archivo (Código: ' . $_FILES['csv']['error'] . ').']);
    exit;
}

// Abrir el archivo en modo lectura
$handle = fopen($archivo, "r");
if ($handle === false) {
    echo json_encode(['ok' => false, 'error' => 'No se pudo abrir el archivo CSV.']);
    exit;
}

$archivo_cola = __DIR__ . '/cola_llamadas.json';

// Leer la cola actual para no borrar los números que ya estaban
$cola_actual = [];
if (file_exists($archivo_cola)) {
    $contenido_actual = file_get_contents($archivo_cola);
    $cola_actual = json_decode($contenido_actual, true) ?: [];
}

// Índice rápido de números existentes para evitar duplicados
$numeros_en_cola = [];
foreach ($cola_actual as $item) {
    $numeros_en_cola[$item['numero']] = true;
}

$nuevos_agregados = 0;
$duplicados = 0;
$lineas_invalidas = 0;

// Leer línea por línea
while (($linea = fgetcsv($handle, 1000, ",")) !== FALSE) {
    // Si el CSV tiene comillas o espacios, lo limpiamos
    $numero = isset($linea[0]) ? trim($linea[0]) : '';
    
    // Limpiar caracteres extraños (como guiones o espacios)
    $numero = preg_replace('/[^0-9]/', '', $numero);

    // Si el número está vacío, es cabecera o es inválido, lo saltamos
    if (empty($numero) || strlen($numero) < 7) {
        $lineas_invalidas++;
        continue;
    }

    // Verificar si ya está en cola para no duplicar
    if (isset($numeros_en_cola[$numero])) {
        $duplicados++;
        continue;
    }

    // Agregar a la cola
    $cola_actual[] = [
        'numero' => $numero,
        'estado' => 'pendiente',
        'creado_en' => date('Y-m-d H:i:s')
    ];
    
    // Marcar como agregado para que no se duplique en el mismo CSV
    $numeros_en_cola[$numero] = true;
    $nuevos_agregados++;
}
fclose($handle);

// Guardar el archivo JSON actualizado
if ($nuevos_agregados > 0) {
    file_put_contents($archivo_cola, json_encode($cola_actual, JSON_PRETTY_PRINT), LOCK_EX);
}

$mensaje = "Se agregaron $nuevos_agregados números nuevos a la cola de llamadas.";
if ($duplicados > 0) $mensaje .= " ($duplicados omitidos por ya estar en cola).";
if ($lineas_invalidas > 0) $mensaje .= " ($lineas_invalidas filas inválidas omitidas).";

echo json_encode([
    'ok' => true,
    'mensaje' => $mensaje,
    'nuevos' => $nuevos_agregados,
    'duplicados' => $duplicados
]);
?>