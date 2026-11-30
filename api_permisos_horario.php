<?php
declare(strict_types=1);

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_permisos_horario_helpers.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    rrhh_json(['ok' => false, 'error' => 'Método no permitido.'], 405);
}

$input  = json_decode(file_get_contents('php://input') ?: '{}', true);
if (!is_array($input)) $input = [];
$accion = (string)($input['accion'] ?? '');
$uid    = rrhh_usuario_id();

try {
    switch ($accion) {
        case 'crear': {
            if (!rrhh_puede('rrhh.permisos.solicitar')) rrhh_json(['ok' => false, 'error' => 'Sin permiso para solicitar.'], 403);
            $fecha = trim((string)($input['fecha'] ?? ''));
            $tipo = strtoupper(trim((string)($input['tipo'] ?? '')));
            $he = trim((string)($input['hora_entrada'] ?? ''));
            $hs = trim((string)($input['hora_salida'] ?? ''));
            $motivo = trim((string)($input['motivo'] ?? ''));
            $detalle = trim((string)($input['detalle'] ?? ''));
            if ($fecha === '' || $tipo === '' || $motivo === '') rrhh_json(['ok' => false, 'error' => 'Complete fecha, tipo y motivo.'], 422);
            if (!in_array($tipo, ['ENTRADA', 'SALIDA'], true)) rrhh_json(['ok' => false, 'error' => 'Tipo de permiso inválido.'], 422);
            $r = rrhh_ph_crear($uid, $fecha, $tipo, ($tipo === 'ENTRADA') ? $he : null, ($tipo === 'SALIDA') ? $hs : null, $motivo, $detalle);
            if (!$r['ok']) rrhh_json(['ok' => false, 'error' => $r['error']], 422);
            rrhh_json(['ok' => true, 'id' => $r['id']]);
        }
        case 'cancelar': {
            $id = (int)($input['id'] ?? 0);
            if ($id <= 0) rrhh_json(['ok' => false, 'error' => 'ID inválido.'], 422);
            $r = rrhh_ph_cancelar($id, $uid);
            if (!$r['ok']) rrhh_json(['ok' => false, 'error' => $r['error']], 422);
            rrhh_json(['ok' => true]);
        }
        case 'aprobar': {
            if (!rrhh_puede('rrhh.permisos.aprobar')) rrhh_json(['ok' => false, 'error' => 'Sin permiso para aprobar.'], 403);
            $id = (int)($input['id'] ?? 0);
            $comentario = trim((string)($input['comentario'] ?? ''));
            if ($id <= 0) rrhh_json(['ok' => false, 'error' => 'ID inválido.'], 422);
            $r = rrhh_ph_aprobar($id, $uid, $comentario);
            if (!$r['ok']) rrhh_json(['ok' => false, 'error' => $r['error']], 422);
            rrhh_json(['ok' => true]);
        }
        case 'rechazar': {
            if (!rrhh_puede('rrhh.permisos.aprobar')) rrhh_json(['ok' => false, 'error' => 'Sin permiso para rechazar.'], 403);
            $id = (int)($input['id'] ?? 0);
            $motivo = trim((string)($input['motivo'] ?? ''));
            if ($id <= 0) rrhh_json(['ok' => false, 'error' => 'ID inválido.'], 422);
            $r = rrhh_ph_rechazar($id, $uid, $motivo);
            if (!$r['ok']) rrhh_json(['ok' => false, 'error' => $r['error']], 422);
            rrhh_json(['ok' => true]);
        }
        case 'horas_disponibles': {
            $fecha = trim((string)($input['fecha'] ?? ''));
            if ($fecha === '') rrhh_json(['ok' => false, 'error' => 'Fecha requerida.'], 422);
            $h = rrhh_ph_horas_disponibles($uid, $fecha);
            if (!$h) rrhh_json(['ok' => false, 'error' => 'Sin horario asignado para esa fecha.'], 404);
            rrhh_json(['ok' => true, 'horas' => $h]);
        }
        default:
            rrhh_json(['ok' => false, 'error' => 'Acción no reconocida.'], 404);
    }
} catch (Throwable $e) {
    rrhh_json(['ok' => false, 'error' => 'Error interno: ' . $e->getMessage()], 500);
}
