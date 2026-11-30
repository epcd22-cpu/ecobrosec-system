import os

BASE_DIR = "/home/cobrosec/public_html/rem_system/modules/ivr/"

print("Actualizando API para borrar plantillas...")
api_code = """<?php
// /rem_system/modules/ivr/api_plantillas_ivr.php
require_once __DIR__ . '/../../sistema-sms/config.php';
$rutas_permisos = [__DIR__ . '/../../sistema-sms/permisos.php', __DIR__ . '/../../permisos.php', __DIR__ . '/../../../permisos.php'];
foreach ($rutas_permisos as $ruta) { if (file_exists($ruta)) { require_once $ruta; break; } }
require_once __DIR__ . '/_helpers_ivr.php';
header('Content-Type: application/json; charset=utf-8');

if (function_exists('tiene_permiso') && !tiene_permiso('ivr.config')) { http_response_code(403); die(json_encode(['ok' => false, 'error' => 'Sin permiso'])); }

$accion = $_GET['accion'] ?? '';
$pdo    = getDB();

try {
    switch ($accion) {
        case 'listar':
            $rows = $pdo->query("SELECT id, nombre, voz, archivo_wav, estado, actualizado_en FROM ivr_plantillas ORDER BY estado DESC, nombre")->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['ok' => true, 'data' => $rows]);
            break;

        case 'obtener':
            $id = (int)($_GET['id'] ?? 0);
            $stmt = $pdo->prepare("SELECT * FROM ivr_plantillas WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) die(json_encode(['ok' => false, 'error' => 'No encontrada']));
            echo json_encode(['ok' => true, 'data' => $row]);
            break;

        case 'crear':
        case 'actualizar':
            $in     = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            $id     = (int)($in['id'] ?? 0);
            $nombre = trim($in['nombre'] ?? '');
            $texto  = trim($in['texto'] ?? '');
            $voz    = trim($in['voz'] ?? 'es-MX-DaliaNeural');
            $estado = in_array($in['estado'] ?? 'activo', ['activo','inactivo'], true) ? $in['estado'] : 'activo';

            if ($nombre === '' || $texto === '') { die(json_encode(['ok' => false, 'error' => 'Nombre y texto son obligatorios'])); }

            if ($accion === 'crear') {
                $stmt = $pdo->prepare("INSERT INTO ivr_plantillas (nombre, texto, voz, estado, creado_por) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $texto, $voz, $estado, $_SESSION['usuario_id'] ?? null]);
                $id = (int)$pdo->lastInsertId();
            } else {
                if (!$id) die(json_encode(['ok'=>false,'error'=>'ID requerido']));
                $stmt = $pdo->prepare("UPDATE ivr_plantillas SET nombre=?, texto=?, voz=?, estado=?, archivo_wav=NULL WHERE id=?");
                $stmt->execute([$nombre, $texto, $voz, $estado, $id]);
            }
            $regen = ivr_regenerar_audio($id, $texto, $voz);
            echo json_encode(['ok' => true, 'id' => $id, 'regen' => $regen]);
            break;

        case 'regenerar':
            $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            $id = (int)($in['id'] ?? $_GET['id'] ?? 0);
            if (!$id) die(json_encode(['ok' => false, 'error' => 'ID requerido']));
            $stmt = $pdo->prepare("SELECT texto, voz FROM ivr_plantillas WHERE id = ?");
            $stmt->execute([$id]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) die(json_encode(['ok'=>false,'error'=>'No encontrada']));
            $regen = ivr_regenerar_audio($id, $row['texto'], $row['voz']);
            echo json_encode(['ok' => !empty($regen['ok']), 'regen' => $regen]);
            break;

        case 'eliminar': 
            $in = json_decode(file_get_contents('php://input'), true) ?: $_POST;
            $id = (int)($in['id'] ?? $_GET['id'] ?? 0);
            if (!$id) die(json_encode(['ok' => false, 'error' => 'ID requerido']));
            
            // Intentar borrado real
            try {
                $stmt = $pdo->prepare("DELETE FROM ivr_plantillas WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['ok' => true, 'mensaje' => 'Plantilla eliminada permanentemente']);
            } catch (PDOException $e) {
                // Si falla por llave foránea (está en uso), la desactivamos
                if ($e->getCode() == 23000) {
                    $pdo->prepare("UPDATE ivr_plantillas SET estado='inactivo' WHERE id=?")->execute([$id]);
                    echo json_encode(['ok' => true, 'mensaje' => 'Plantilla en uso. Se ha desactivado para no afectar el historial.']);
                } else {
                    throw $e;
                }
            }
            break;

        default:
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Accion no valida']);
    }
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { echo json_encode(['ok' => false, 'error' => 'Ya existe una plantilla con este nombre.']); } 
    else { http_response_code(500); echo json_encode(['ok' => false, 'error' => 'Error de BD: ' . $e->getMessage()]); }
} catch (Throwable $e) {
    http_response_code(500); echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
?>"""

with open(os.path.join(BASE_DIR, "api_plantillas_ivr.php"), "w") as f:
    f.write(api_code)
print("✅ ¡API actualizada para borrado real de plantillas!")
