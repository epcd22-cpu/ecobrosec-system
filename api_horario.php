<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · API de Horarios Semanales
 * Ubicación: /rem_system/modules/RRHH1/api_horario.php
 */

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';

header('Content-Type: application/json; charset=utf-8');

// El JavaScript envía la acción por la URL (GET) y los datos por JSON (POST)
$accion = (string)($_GET['accion'] ?? '');
$input  = json_decode(file_get_contents('php://input') ?: '{}', true);
if (!is_array($input)) $input = [];

$uid = rrhh_usuario_id();
$pdo = rrhh_db();

try {
    switch ($accion) {

        // 1. AGREGAR UN TURNO A LA GRILLA
        case 'agregar_asignacion': {
            if (!rrhh_puede('rrhh.config.horarios.editar')) {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso para editar horarios.'], 403);
            }

            $semanaId  = (int)($input['semana_id'] ?? 0);
            $usuarioId = (int)($input['usuario_id'] ?? 0);
            $horarioId = (int)($input['horario_id'] ?? 0);
            $dias      = $input['dias'] ?? [];

            if ($semanaId <= 0 || $usuarioId <= 0 || $horarioId <= 0 || empty($dias)) {
                rrhh_json(['ok' => false, 'mensaje' => 'Faltan datos obligatorios.'], 422);
            }

            $stSem = $pdo->prepare("SELECT estado FROM rrhh_semanas WHERE id = ?");
            $stSem->execute([$semanaId]);
            $estado = $stSem->fetchColumn();
            if (!$estado || $estado === 'CERRADA') {
                rrhh_json(['ok' => false, 'mensaje' => 'La semana no existe o está cerrada.'], 422);
            }

            $diasStr = implode(',', array_map('intval', $dias));

            $st = $pdo->prepare("INSERT INTO rrhh_asignaciones_semana (semana_id, usuario_id, horario_id, dias_semana, activo) VALUES (?, ?, ?, ?, 1)");
            $st->execute([$semanaId, $usuarioId, $horarioId, $diasStr]);

            rrhh_json(['ok' => true, 'mensaje' => 'Turno asignado correctamente.']);
        }

        // 2. QUITAR SOLO UN DÍA DE UN TURNO
        case 'quitar_dia_asignacion': {
            if (!rrhh_puede('rrhh.config.horarios.editar')) {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso para editar horarios.'], 403);
            }

            $id  = (int)($input['id'] ?? 0);
            $dia = (int)($input['dia'] ?? 0);

            if ($id <= 0 || $dia <= 0) {
                rrhh_json(['ok' => false, 'mensaje' => 'ID o día inválido.'], 422);
            }

            $st = $pdo->prepare("SELECT dias_semana FROM rrhh_asignaciones_semana WHERE id = ? AND activo = 1");
            $st->execute([$id]);
            $diasStr = $st->fetchColumn();

            if ($diasStr === false) {
                rrhh_json(['ok' => false, 'mensaje' => 'Asignación no encontrada.'], 404);
            }

            $diasArray = array_map('intval', explode(',', $diasStr));
            $nuevosDias = array_filter($diasArray, fn($d) => $d !== $dia);

            if (empty($nuevosDias)) {
                $pdo->prepare("UPDATE rrhh_asignaciones_semana SET activo = 0, dias_semana = '' WHERE id = ?")->execute([$id]);
            } else {
                $nuevoStr = implode(',', $nuevosDias);
                $pdo->prepare("UPDATE rrhh_asignaciones_semana SET dias_semana = ? WHERE id = ?")->execute([$nuevoStr, $id]);
            }

            rrhh_json(['ok' => true, 'mensaje' => 'Día quitado correctamente.']);
        }

        // 3. FIRMAR COMO SUPERVISOR
        case 'firmar_supervisor': {
            if (rrhh_usuario_rol() !== 'supervisor') {
                rrhh_json(['ok' => false, 'mensaje' => 'Solo los supervisores pueden firmar.'], 403);
            }
            $semanaId = (int)($input['semana_id'] ?? 0);
            if ($semanaId <= 0) rrhh_json(['ok' => false, 'mensaje' => 'Semana inválida.'], 422);

            $st = $pdo->prepare("SELECT COUNT(*) FROM rrhh_horario_firmas WHERE semana_id = ? AND id_supervisor = ?");
            $st->execute([$semanaId, $uid]);
            if ($st->fetchColumn() > 0) {
                rrhh_json(['ok' => false, 'mensaje' => 'Ya has firmado esta semana.'], 422);
            }

            $pdo->prepare("INSERT INTO rrhh_horario_firmas (semana_id, id_supervisor, fecha_firma) VALUES (?, ?, NOW())")->execute([$semanaId, $uid]);

            $stSup = $pdo->query("SELECT COUNT(*) FROM usuarios_sistema WHERE rol = 'supervisor' AND estado = 'activo'");
            $totalSup = (int)$stSup->fetchColumn();

            $stFirmas = $pdo->prepare("SELECT COUNT(*) FROM rrhh_horario_firmas WHERE semana_id = ?");
            $stFirmas->execute([$semanaId]);
            $firmasActuales = (int)$stFirmas->fetchColumn();

            if ($firmasActuales >= $totalSup) {
                $pdo->prepare("UPDATE rrhh_semanas SET estado = 'PENDIENTE_JEFE' WHERE id = ?")->execute([$semanaId]);
                rrhh_json(['ok' => true, 'mensaje' => 'Has firmado. Todos los supervisores completaron su parte. La semana pasó a Jefatura.']);
            } else {
                rrhh_json(['ok' => true, 'mensaje' => 'Has firmado correctamente. Esperando a los demás supervisores.']);
            }
        }

        // 4. FORZAR AVANCE (Jefe de Operaciones)
        case 'forzar_avance': {
            if (!rrhh_puede('rrhh.config.horarios.editar')) {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso.'], 403);
            }
            $semanaId = (int)($input['semana_id'] ?? 0);
            $pdo->prepare("UPDATE rrhh_semanas SET estado = 'PENDIENTE_JEFE' WHERE id = ?")->execute([$semanaId]);
            rrhh_json(['ok' => true, 'mensaje' => 'Avance forzado. La semana pasó a Jefatura.']);
        }

        // 5. APROBAR (Jefe de Operaciones)
        case 'aprobar_jefe': {
            if (!rrhh_puede('rrhh.config.horarios.editar')) {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso.'], 403);
            }
            $semanaId = (int)($input['semana_id'] ?? 0);
            $pdo->prepare("UPDATE rrhh_semanas SET estado = 'APLICADA', fecha_aprobacion = NOW() WHERE id = ?")->execute([$semanaId]);
            rrhh_json(['ok' => true, 'mensaje' => 'Semana aprobada y aplicada.']);
        }

        // 6. RECHAZAR (Jefe de Operaciones)
        case 'rechazar_jefe': {
            if (!rrhh_puede('rrhh.config.horarios.editar')) {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso.'], 403);
            }
            $semanaId = (int)($input['semana_id'] ?? 0);
            $pdo->beginTransaction();
            $pdo->prepare("DELETE FROM rrhh_horario_firmas WHERE semana_id = ?")->execute([$semanaId]);
            $pdo->prepare("UPDATE rrhh_semanas SET estado = 'PREPARACION' WHERE id = ?")->execute([$semanaId]);
            $pdo->commit();
            rrhh_json(['ok' => true, 'mensaje' => 'Semana rechazada. Vuelve a borrador y se borraron las firmas.']);
        }

        // 7. GUARDAR CAMBIOS (Jefatura General / Admin)
        case 'guardar_jefatura': {
            if (rrhh_usuario_rol() !== 'jefatura_general' && rrhh_usuario_rol() !== 'administrador') {
                rrhh_json(['ok' => false, 'mensaje' => 'Sin permiso para guardar como jefatura.'], 403);
            }
            rrhh_json(['ok' => true, 'mensaje' => 'Cambios de jefatura guardados (ejemplo).']);
        }

        // 8. LISTAR SEMANAS (Historial)
        case 'listar_semanas': {
            $st = $pdo->query("SELECT id, anio, num_semana, fecha_inicio, fecha_fin, estado FROM rrhh_semanas ORDER BY anio DESC, num_semana DESC LIMIT 50");
            $semanas = $st->fetchAll();
            rrhh_json(['ok' => true, 'semanas' => $semanas]);
        }

        default:
            rrhh_json(['ok' => false, 'mensaje' => 'Acción no reconocida: ' . $accion], 404);
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    rrhh_json(['ok' => false, 'mensaje' => 'Error en la BD: ' . $e->getMessage()], 500);
}
