<?php
// public/get_plantilla.php
// Endpoint para obtener plantilla por ID

// Activar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

header('Content-Type: application/json');

// Obtener ID de la URL
$plantilla_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Si no hay ID, devolver error
if ($plantilla_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'ID de plantilla no válido']);
    exit;
}

try {
    // Incluir configuración
    require_once __DIR__ . '/../config/mail_config.php';
    
    // Obtener conexión
    $db = Database::getInstance();
    $conn = $db->getConnection();
    
    // Consultar plantilla
    $stmt = $conn->prepare("SELECT id, nombre, asunto, cuerpo FROM plantillas_correo WHERE id = ?");
    $stmt->execute([$plantilla_id]);
    $plantilla = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($plantilla) {
        echo json_encode([
            'success' => true,
            'id' => $plantilla['id'],
            'nombre' => $plantilla['nombre'],
            'asunto' => $plantilla['asunto'],
            'cuerpo' => $plantilla['cuerpo']
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Plantilla no encontrada con ID: ' . $plantilla_id]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'error' => 'Error al obtener plantilla: ' . $e->getMessage()
    ]);
}