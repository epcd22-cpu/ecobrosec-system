<?php
declare(strict_types=1);

/**
 * CRON · RRHH · COBROSEC
 * Sistema de semanas con flujo de aprobación
 * v2: Semana Lunes → Sábado (6 días)
 * 
 * Acciones:
 *   ?accion=crear_semana_copia  → Crea la semana próxima + copia asignaciones (viernes 11:30)
 *   ?accion=bloquear_edicion    → Bloquea edición y firma + notifica jefatura (viernes 20:00)
 *   ?accion=aplicar_semana_auto → Aplica automáticamente las últimas 2 semanas (domingo 20:00)
 *   ?accion=recordatorio        → Recordatorio a supervisores (sábado 09:00)
 *   ?accion=crear_semana        → Alias de crear_semana_copia (compatibilidad)
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';

/* ═══════════════════════════════════════════════════════
   VALIDACIÓN DE TOKEN
   ═══════════════════════════════════════════════════════ */

define('CRON_TOKEN', 'cobrosec_horarios_2026_secret');

$token = (string)($_GET['token'] ?? '');
if ($token !== CRON_TOKEN) {
    http_response_code(403);
    echo "Token inválido";
    exit;
}

$accion = (string)($_GET['accion'] ?? '');

/* ═══════════════════════════════════════════════════════
   HELPERS
   ═══════════════════════════════════════════════════════ */

/**
 * Devuelve el lunes de la semana próxima.
 */
function cron_proximo_lunes(?string $fechaBase = null): string {
    $ts = $fechaBase ? strtotime($fechaBase) : time();
    $diaSemana = (int)date('N', $ts);  // 1=Lun, 7=Dom
    $diasFaltantes = (8 - $diaSemana) % 7;
    if ($diasFaltantes === 0) $diasFaltantes = 7;
    return date('Y-m-d', strtotime("+{$diasFaltantes} days", $ts));
}

/**
 * Calcula número de semana ISO del año.
 */
function cron_num_semana(string $fecha): int {
    return (int)date('W', strtotime($fecha));
}

/**
 * Crea una notificación para un usuario.
 */
function cron_notificar(PDO $pdo, int $idUsuario, string $tipo, string $titulo, string $mensaje, ?string $url = null): void {
    $st = $pdo->prepare("
        INSERT INTO rrhh_notificaciones (id_usuario, tipo, titulo, mensaje, url)
        VALUES (?, ?, ?, ?, ?)
    ");
    $st->execute([$idUsuario, $tipo, $titulo, $mensaje, $url]);
}

/**
 * Notifica a todos los usuarios de un rol.
 */
function cron_notificar_rol(PDO $pdo, string $rol, string $tipo, string $titulo, string $mensaje, ?string $url = null): int {
    $st = $pdo->prepare("
        SELECT id_usuario FROM usuarios_sistema
        WHERE rol = ? AND estado = 'activo'
    ");
    $st->execute([$rol]);
    $usuarios = $st->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($usuarios as $idU) {
        cron_notificar($pdo, (int)$idU, $tipo, $titulo, $mensaje, $url);
    }
    return count($usuarios);
}

/* ═══════════════════════════════════════════════════════
   ACCIÓN: CREAR SEMANA + COPIAR ASIGNACIONES
   Ejecutar: viernes 11:30
   Semana: Lunes → Sábado (6 días)
   ═══════════════════════════════════════════════════════ */

if ($accion === 'crear_semana_copia' || $accion === 'crear_semana') {
    header('Content-Type: text/plain; charset=utf-8');
    
    try {
        $pdo = rrhh_db();
        
        // 1) Calcular fechas (LUNES → SÁBADO, 6 días)
        $lunesProximo = cron_proximo_lunes();
        $sabadoProximo = date('Y-m-d', strtotime($lunesProximo . ' +5 days'));
        $anio = (int)date('Y', strtotime($lunesProximo));
        $numSemana = cron_num_semana($lunesProximo);
        
        echo "📅 Creando semana: $lunesProximo → $sabadoProximo (Año $anio, Semana $numSemana)\n\n";
        
        // 2) Verificar si ya existe
        $st = $pdo->prepare("
            SELECT id FROM rrhh_semanas 
            WHERE anio = ? AND num_semana = ?
            LIMIT 1
        ");
        $st->execute([$anio, $numSemana]);
        if ($st->fetchColumn()) {
            echo "⚠️ La semana $anio-W$numSemana ya existe. Nada que hacer.\n";
            exit;
        }
        
        // 3) Buscar semana anterior (la última que existe)
        $st = $pdo->query("
            SELECT id FROM rrhh_semanas
            ORDER BY id DESC
            LIMIT 1
        ");
        $semanaAnteriorId = (int)$st->fetchColumn();
        
        if ($semanaAnteriorId > 0) {
            echo "📋 Semana anterior encontrada: ID $semanaAnteriorId\n";
        } else {
            echo "📋 No hay semana anterior. Se creará una semana vacía.\n";
        }
        
        // 4) Crear la nueva semana
        $st = $pdo->prepare("
            INSERT INTO rrhh_semanas 
            (fecha_inicio, fecha_fin, anio, num_semana, estado)
            VALUES (?, ?, ?, ?, 'PREPARACION')
        ");
        $st->execute([$lunesProximo, $sabadoProximo, $anio, $numSemana]);
        $semanaId = (int)$pdo->lastInsertId();
        
        echo "✅ Semana creada con ID: $semanaId\n\n";
        
        // 5) COPIAR asignaciones de la semana anterior
        if ($semanaAnteriorId > 0) {
            $st = $pdo->prepare("
                INSERT INTO rrhh_asignaciones_semana
                (semana_id, usuario_id, horario_id, dias_semana, activo)
                SELECT ?, usuario_id, horario_id, dias_semana, 1
                FROM rrhh_asignaciones_semana
                WHERE semana_id = ? AND activo = 1
            ");
            $st->execute([$semanaId, $semanaAnteriorId]);
            $copiadas = $st->rowCount();
            
            echo "📋 Asignaciones copiadas: $copiadas\n\n";
        }
        
        // 6) Marcar semanas anteriores como CERRADAS
        $st = $pdo->prepare("
            UPDATE rrhh_semanas 
            SET estado = 'CERRADA'
            WHERE id != ? AND estado IN ('APLICADA', 'PENDIENTE_JEFE', 'PREPARACION')
        ");
        $st->execute([$semanaId]);
        $cerradas = $st->rowCount();
        
        echo "🔒 Semanas anteriores cerradas: $cerradas\n\n";
        
        // 7) Notificar a supervisores
        $titulo = "Nuevo horario para preparar";
        $mensaje = "Empezá a editar el horario de la semana del " 
                 . date('d/m', strtotime($lunesProximo)) 
                 . " al " . date('d/m', strtotime($sabadoProximo)) . ".";
        $url = "/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=$semanaId";
        
        $n = cron_notificar_rol($pdo, 'supervisor', 'HORARIO_NUEVO', $titulo, $mensaje, $url);
        echo "🔔 Notificaciones a $n supervisores\n\n";
        
        echo "🎉 Listo.\n";
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo "❌ Error: " . $e->getMessage();
    }
    exit;
}

/* ═══════════════════════════════════════════════════════
   ACCIÓN: BLOQUEAR EDICIÓN
   Ejecutar: viernes 20:00
   ═══════════════════════════════════════════════════════ */

if ($accion === 'bloquear_edicion') {
    header('Content-Type: text/plain; charset=utf-8');
    
    try {
        $pdo = rrhh_db();
        
        // Buscar semana en PREPARACION (la actual)
        $st = $pdo->query("
            SELECT * FROM rrhh_semanas
            WHERE estado = 'PREPARACION' AND bloqueada_edicion = 0
            ORDER BY id DESC
            LIMIT 1
        ");
        $semana = $st->fetch(PDO::FETCH_ASSOC);
        
        if (!$semana) {
            echo "No hay semana en PREPARACION para bloquear.\n";
            exit;
        }
        
        echo "🔒 Bloqueando semana #{$semana['id']} ({$semana['fecha_inicio']} → {$semana['fecha_fin']})\n\n";
        
        // Marcar bloqueada
        $pdo->prepare("
            UPDATE rrhh_semanas
            SET bloqueada_edicion = 1, bloqueada_en = NOW()
            WHERE id = ?
        ")->execute([(int)$semana['id']]);
        
        echo "✅ Semana bloqueada.\n\n";
        
        // Notificar a jefatura general
        $titulo = "Semana bloqueada por tiempo";
        $mensaje = "La edición de la semana del " 
                 . date('d/m', strtotime($semana['fecha_inicio']))
                 . " al " . date('d/m', strtotime($semana['fecha_fin']))
                 . " se cerró el viernes a las 20:00.";
        $url = "/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=" . $semana['id'];
        
        $n = cron_notificar_rol($pdo, 'jefatura_general', 'SEMANA_BLOQUEADA', $titulo, $mensaje, $url);
        echo "🔔 Notificaciones a $n usuarios de jefatura general\n\n";
        
        echo "🎉 Listo.\n";
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo "❌ Error: " . $e->getMessage();
    }
    exit;
}

/* ═══════════════════════════════════════════════════════
   ACCIÓN: APLICAR SEMANA AUTOMÁTICAMENTE
   Ejecutar: domingo 20:00
   Aplica las últimas 2 semanas pendientes (de la más vieja a la más nueva)
   ═══════════════════════════════════════════════════════ */

if ($accion === 'aplicar_semana_auto') {
    header('Content-Type: text/plain; charset=utf-8');
    
    try {
        $pdo = rrhh_db();
        
        echo "🔍 Buscando semanas pendientes de aplicar...\n\n";
        
        // Buscar las últimas 2 semanas en PREPARACION o PENDIENTE_JEFE
        // Ordenadas de la más vieja a la más nueva
        $st = $pdo->query("
            SELECT * FROM rrhh_semanas
            WHERE estado IN ('PREPARACION', 'PENDIENTE_JEFE')
            ORDER BY id ASC
            LIMIT 2
        ");
        $semanas = $st->fetchAll(PDO::FETCH_ASSOC);
        
        if (!$semanas) {
            echo "✅ No hay semanas pendientes de aplicar.\n";
            exit;
        }
        
        echo "📋 Semanas encontradas: " . count($semanas) . "\n\n";
        
        $aplicadas = 0;
        $detalles = [];
        
        foreach ($semanas as $semana) {
            $semanaId = (int)$semana['id'];
            $estadoAnterior = $semana['estado'];
            
            echo "→ Procesando semana #$semanaId ({$semana['fecha_inicio']} → {$semana['fecha_fin']})\n";
            echo "  Estado anterior: $estadoAnterior\n";
            
            // Si está en PREPARACION → forzar avance a PENDIENTE_JEFE
            if ($estadoAnterior === 'PREPARACION') {
                $pdo->prepare("
                    UPDATE rrhh_semanas SET estado = 'PENDIENTE_JEFE'
                    WHERE id = ?
                ")->execute([$semanaId]);
                echo "  ⚡ Forzado avance a PENDIENTE_JEFE\n";
            }
            
            // Aplicar
            $comentario = 'Aprobación automática por vencimiento de plazo';
            $pdo->prepare("
                UPDATE rrhh_semanas
                SET estado = 'APLICADA',
                    fecha_aprobacion = NOW(),
                    id_jefe_aprobador = NULL,
                    aprobacion_automatica = 1,
                    comentario_aprobacion = ?
                WHERE id = ?
            ")->execute([$comentario, $semanaId]);
            
            echo "  ✅ APLICADA\n\n";
            
            // Notificar a jefatura general
            $titulo = "Semana aplicada automáticamente";
            $mensaje = "La semana del " 
                     . date('d/m', strtotime($semana['fecha_inicio']))
                     . " al " . date('d/m', strtotime($semana['fecha_fin']))
                     . " se aplicó automáticamente el domingo a las 20:00 por vencimiento de plazo.";
            $url = "/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id=$semanaId";
            cron_notificar_rol($pdo, 'jefatura_general', 'SEMANA_APLICADA_AUTO', $titulo, $mensaje, $url);
            
            $aplicadas++;
            $detalles[] = $semanaId;
        }
        
        echo "🎉 Total aplicadas: $aplicadas\n";
        echo "   IDs: " . implode(', ', $detalles) . "\n";
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo "❌ Error: " . $e->getMessage();
    }
    exit;
}

/* ═══════════════════════════════════════════════════════
   ACCIÓN: RECORDATORIO (sábado 09:00)
   ═══════════════════════════════════════════════════════ */

if ($accion === 'recordatorio') {
    header('Content-Type: text/plain; charset=utf-8');
    
    try {
        $pdo = rrhh_db();
        
        // Buscar semana en PREPARACION
        $st = $pdo->query("
            SELECT * FROM rrhh_semanas 
            WHERE estado = 'PREPARACION' AND bloqueada_edicion = 0
            ORDER BY id DESC LIMIT 1
        ");
        $semana = $st->fetch(PDO::FETCH_ASSOC);
        
        if (!$semana) {
            echo "No hay semana en preparación.\n";
            exit;
        }
        
        echo "📅 Semana en preparación: {$semana['fecha_inicio']} → {$semana['fecha_fin']}\n\n";
        
        // Firmas existentes
        $st = $pdo->prepare("
            SELECT id_supervisor FROM rrhh_horario_firmas
            WHERE semana_id = ?
        ");
        $st->execute([(int)$semana['id']]);
        $firmas = $st->fetchAll(PDO::FETCH_COLUMN);
        
        echo "✍️ Firmas actuales: " . count($firmas) . "\n";
        
        // Supervisores que NO firmaron
        $supervisores = $pdo->query("
            SELECT id_usuario, nombre, apellido FROM usuarios_sistema
            WHERE rol = 'supervisor' AND estado = 'activo'
        ")->fetchAll(PDO::FETCH_ASSOC);
        
        $pendientes = array_filter($supervisores, 
            fn($s) => !in_array((int)$s['id_usuario'], $firmas, true));
        
        if (empty($pendientes)) {
            echo "✅ Todos firmaron. Nada que hacer.\n";
            exit;
        }
        
        echo "\n⏳ Supervisores pendientes:\n";
        foreach ($pendientes as $p) {
            echo "  - {$p['nombre']} {$p['apellido']}\n";
        }
        
        // Enviar recordatorio
        $titulo = "Recordatorio: firmá tu horario";
        $mensaje = "Todavía no firmaste tu parte del horario de la semana del "
                 . date('d/m', strtotime($semana['fecha_inicio']))
                 . " al " . date('d/m', strtotime($semana['fecha_fin'])) . ".";
        $url = "/rem_system/modules/RRHH1/configuracion.php?tab=horarios&semana_id={$semana['id']}";
        
        foreach ($pendientes as $p) {
            cron_notificar($pdo, (int)$p['id_usuario'], 'RECORDATORIO_FIRMA', $titulo, $mensaje, $url);
        }
        
        echo "\n🔔 Recordatorios enviados: " . count($pendientes) . "\n";
        
    } catch (Throwable $e) {
        http_response_code(500);
        echo "❌ Error: " . $e->getMessage();
    }
    exit;
}

/* ═══════════════════════════════════════════════════════
   DEFAULT
   ═══════════════════════════════════════════════════════ */

header('Content-Type: text/plain; charset=utf-8');
echo "Cron RRHH · Horarios COBROSEC\n\n";
echo "Acciones disponibles:\n";
echo "  ?accion=crear_semana_copia&token=XXX  → Crea semana + copia asignaciones (viernes 11:30)\n";
echo "  ?accion=bloquear_edicion&token=XXX    → Bloquea edición y firma (viernes 20:00)\n";
echo "  ?accion=aplicar_semana_auto&token=XXX → Aplica últimas 2 semanas (domingo 20:00)\n";
echo "  ?accion=recordatorio&token=XXX        → Recordatorio a supervisores (sábado 09:00)\n";