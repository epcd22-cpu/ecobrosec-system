<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Helpers de Permisos de Horario
 * Ubicación: /rem_system/modules/RRHH1/_permisos_horario_helpers.php
 * v1.3: Corrección para leer horarios desde el sistema de Horarios Semanales (configuracion.php).
 * v1.2: Restringido a ENTRADA y SALIDA (se eliminó AMBOS).
 */

if (!defined('RRHH_PERMISOS_HORARIO_HELPERS')) {
    define('RRHH_PERMISOS_HORARIO_HELPERS', 1);

    // ═══════════════════════════════════════════════════════
    // CONFIGURACIÓN / REGLAS
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_reglas')) {
        function rrhh_ph_reglas(): array {
            return [
                'max_minutos_movimiento'  => 60,   // 1 hora por movimiento
                'max_permisos_mes'        => 3,    // 3 permisos aprobados/pendientes por mes
                'anticipacion_min_horas'  => 12,   // mínimo día anterior
                'tipos'                   => ['ENTRADA', 'SALIDA'], // Restringido a ENTRADA y SALIDA
                'estados'                 => ['PENDIENTE', 'APROBADO', 'RECHAZADO', 'CANCELADO'],
            ];
        }
    }

    // ═══════════════════════════════════════════════════════
    // OBTENER HORARIO DEL EMPLEADO PARA UNA FECHA 
    // (Basado en el nuevo sistema de Horarios Semanales)
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_horario_usuario')) {
        function rrhh_ph_horario_usuario(int $uid, string $fecha): ?array {
            $pdo = rrhh_db();

            // 1) Excepción del día (por si hay algún cambio puntual)
            if (function_exists('rrhh_tabla_existe') && rrhh_tabla_existe('rrhh_horario_excepciones')) {
                $st = $pdo->prepare("
                    SELECT h.* FROM rrhh_horario_excepciones e
                    INNER JOIN rrhh_horarios h ON h.id = e.horario_id
                    WHERE e.usuario_id = ? AND e.fecha = ? AND e.activo = 1
                    LIMIT 1
                ");
                $st->execute([$uid, $fecha]);
                $ex = $st->fetch();
                if ($ex) return $ex;
            }

            // 2) Buscar en el nuevo sistema de Horarios Semanales
            $dow = (int)(new DateTimeImmutable($fecha))->format('N'); // 1=Lunes, 7=Domingo
            
            $st = $pdo->prepare("
                SELECT h.*, a.dias_semana 
                FROM rrhh_asignaciones_semana a
                INNER JOIN rrhh_semanas s ON s.id = a.semana_id
                INNER JOIN rrhh_horarios h ON h.id = a.horario_id
                WHERE a.usuario_id = ? 
                  AND s.fecha_inicio <= ? 
                  AND s.fecha_fin >= ?
                  AND a.activo = 1
                  AND h.activo = 1
            ");
            $st->execute([$uid, $fecha, $fecha]);
            
            foreach ($st->fetchAll() as $row) {
                // Validar si el día de la semana está dentro de la columna dias_semana
                $dias = array_map('intval', array_filter(explode(',', (string)$row['dias_semana'])));
                if (in_array($dow, $dias, true)) {
                    return $row;
                }
            }

            // 3) Fallback al sistema viejo (rrhh_asignaciones_laborales)
            if (function_exists('rrhh_tabla_existe') && rrhh_tabla_existe('rrhh_asignaciones_laborales')) {
                $st = $pdo->prepare("
                    SELECT h.*, a.dias_semana
                    FROM rrhh_asignaciones_laborales a
                    INNER JOIN rrhh_horarios h ON h.id = a.horario_id
                    WHERE a.usuario_id = ? AND a.activo = 1
                      AND h.activo = 1
                      AND (a.fecha_desde IS NULL OR a.fecha_desde <= ?)
                      AND (a.fecha_hasta IS NULL OR a.fecha_hasta >= ?)
                    ORDER BY h.hora_entrada ASC
                ");
                $st->execute([$uid, $fecha, $fecha]);
                foreach ($st->fetchAll() as $h) {
                    $dias = array_map('intval', array_filter(explode(',', (string)$h['dias_semana'])));
                    if (in_array($dow, $dias, true)) return $h;
                }
            }

            return null; // Si no encuentra nada, devuelve null
        }
    }

    // ═══════════════════════════════════════════════════════
    // RANGOS PERMITIDOS SEGÚN HORARIO
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_horas_disponibles')) {
        function rrhh_ph_horas_disponibles(int $uid, string $fecha): ?array {
            $h = rrhh_ph_horario_usuario($uid, $fecha);
            if (!$h) return null;

            $reglas = rrhh_ph_reglas();
            $max = $reglas['max_minutos_movimiento'];

            $entrada_min = rrhh_minutos((string)$h['hora_entrada']);
            $salida_min  = rrhh_minutos((string)$h['hora_salida']);

            return [
                'horario'         => $h,
                'entrada_original'=> substr((string)$h['hora_entrada'], 0, 5),
                'salida_original' => substr((string)$h['hora_salida'], 0, 5),
                'entrada_max'     => rrhh_minutos_a_hhmm($entrada_min + $max),
                'salida_min'      => rrhh_minutos_a_hhmm($salida_min - $max),
                'entrada_min'     => rrhh_minutos_a_hhmm($entrada_min),
                'salida_max'      => rrhh_minutos_a_hhmm($salida_min),
            ];
        }
    }

    if (!function_exists('rrhh_minutos_a_hhmm')) {
        function rrhh_minutos_a_hhmm(int $min): string {
            $min = (($min % 1440) + 1440) % 1440;
            $h = intdiv($min, 60);
            $m = $min % 60;
            return sprintf('%02d:%02d', $h, $m);
        }
    }

    // ═══════════════════════════════════════════════════════
    // CONTAR PERMISOS DEL MES (PENDIENTES + APROBADOS)
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_contar_permisos_mes')) {
        function rrhh_ph_contar_permisos_mes(int $uid, ?string $fecha_ref = null): int {
            $fecha_ref = $fecha_ref ?? date('Y-m-d');
            $anio = (int)substr($fecha_ref, 0, 4);
            $mes  = (int)substr($fecha_ref, 5, 2);

            $st = rrhh_db()->prepare("
                SELECT COUNT(*) FROM rrhh_permisos_horario
                WHERE usuario_id = ?
                  AND estado IN ('PENDIENTE','APROBADO')
                  AND YEAR(fecha_permiso) = ?
                  AND MONTH(fecha_permiso) = ?
            ");
            $st->execute([$uid, $anio, $mes]);
            return (int)$st->fetchColumn();
        }
    }

    // ═══════════════════════════════════════════════════════
    // VALIDAR REGLAS AL CREAR
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_validar_crear')) {
        function rrhh_ph_validar_crear(
            int $uid,
            string $fecha,
            string $tipo,
            ?string $hora_entrada_nueva,
            ?string $hora_salida_nueva
        ): array {
            $reglas = rrhh_ph_reglas();

            // Tipo válido
            if (!in_array($tipo, $reglas['tipos'], true)) {
                return ['ok' => false, 'error' => 'Tipo de permiso inválido.'];
            }

            // Fecha válida (mínimo día anterior)
            $hoy = new DateTimeImmutable('today');
            $fecha_perm = DateTimeImmutable::createFromFormat('Y-m-d', $fecha);
            if (!$fecha_perm) {
                return ['ok' => false, 'error' => 'Fecha inválida.'];
            }
            if ($fecha_perm <= $hoy) {
                return ['ok' => false, 'error' => 'El permiso debe solicitarse para una fecha futura (mínimo mañana).'];
            }

            // Debe tener horario ese día
            $horas = rrhh_ph_horas_disponibles($uid, $fecha);
            if (!$horas) {
                return ['ok' => false, 'error' => 'No tenés horario asignado para esa fecha.'];
            }

            // Validar hora de entrada si aplica
            if ($tipo === 'ENTRADA') {
                if (!$hora_entrada_nueva) {
                    return ['ok' => false, 'error' => 'Indicá la hora nueva de entrada.'];
                }
                $nueva = rrhh_minutos($hora_entrada_nueva);
                $orig  = rrhh_minutos($horas['entrada_original']);
                $max   = rrhh_minutos($horas['entrada_max']);
                if ($nueva <= $orig) {
                    return ['ok' => false, 'error' => 'La nueva hora de entrada debe ser posterior a la original.'];
                }
                if ($nueva > $max) {
                    return ['ok' => false, 'error' => 'La nueva hora de entrada supera el máximo permitido (+1 hora).'];
                }
            }

            // Validar hora de salida si aplica
            if ($tipo === 'SALIDA') {
                if (!$hora_salida_nueva) {
                    return ['ok' => false, 'error' => 'Indicá la hora nueva de salida.'];
                }
                $nueva = rrhh_minutos($hora_salida_nueva);
                $orig  = rrhh_minutos($horas['salida_original']);
                $min   = rrhh_minutos($horas['salida_min']);
                if ($nueva >= $orig) {
                    return ['ok' => false, 'error' => 'La nueva hora de salida debe ser anterior a la original.'];
                }
                if ($nueva < $min) {
                    return ['ok' => false, 'error' => 'La nueva hora de salida supera el máximo permitido (−1 hora).'];
                }
            }

            // No más de 1 pendiente por fecha
            $st = rrhh_db()->prepare("
                SELECT COUNT(*) FROM rrhh_permisos_horario
                WHERE usuario_id = ? AND fecha_permiso = ? AND estado = 'PENDIENTE'
            ");
            $st->execute([$uid, $fecha]);
            if ((int)$st->fetchColumn() > 0) {
                return ['ok' => false, 'error' => 'Ya tenés una solicitud pendiente para esa fecha.'];
            }

            // Límite mensual
            $usados = rrhh_ph_contar_permisos_mes($uid, $fecha);
            if ($usados >= $reglas['max_permisos_mes']) {
                return [
                    'ok' => false,
                    'error' => "Ya alcanzaste el límite de {$reglas['max_permisos_mes']} permisos este mes."
                ];
            }

            return ['ok' => true, 'error' => null, 'horas' => $horas];
        }
    }

    // ═══════════════════════════════════════════════════════
    // CALCULAR MINUTOS DEL PERMISO
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_calcular_minutos')) {
        function rrhh_ph_calcular_minutos(
            string $tipo,
            ?string $hora_entrada_nueva,
            ?string $hora_salida_nueva,
            array $horas
        ): int {
            $min = 0;
            if ($tipo === 'ENTRADA' && $hora_entrada_nueva) {
                $min += max(0, rrhh_minutos($hora_entrada_nueva) - rrhh_minutos($horas['entrada_original']));
            }
            if ($tipo === 'SALIDA' && $hora_salida_nueva) {
                $min += max(0, rrhh_minutos($horas['salida_original']) - rrhh_minutos($hora_salida_nueva));
            }
            return $min;
        }
    }

    // ═══════════════════════════════════════════════════════
    // CREAR SOLICITUD
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_crear')) {
        function rrhh_ph_crear(
            int $uid,
            string $fecha,
            string $tipo,
            ?string $hora_entrada_nueva,
            ?string $hora_salida_nueva,
            string $motivo,
            string $detalle
        ): array {
            $val = rrhh_ph_validar_crear($uid, $fecha, $tipo, $hora_entrada_nueva, $hora_salida_nueva);
            if (!$val['ok']) return $val;

            $minutos = rrhh_ph_calcular_minutos(
                $tipo, $hora_entrada_nueva, $hora_salida_nueva, $val['horas']
            );

            $pdo = rrhh_db();
            $st = $pdo->prepare("
                INSERT INTO rrhh_permisos_horario
                (usuario_id, fecha_permiso, tipo, hora_entrada_nueva, hora_salida_nueva,
                 minutos_permiso, motivo, detalle, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'PENDIENTE')
            ");
            $st->execute([
                $uid, $fecha, $tipo,
                $hora_entrada_nueva ?: null,
                $hora_salida_nueva ?: null,
                $minutos,
                $motivo,
                $detalle ?: null,
            ]);

            return ['ok' => true, 'id' => (int)$pdo->lastInsertId()];
        }
    }

    // ═══════════════════════════════════════════════════════
    // CANCELAR (solo si es PENDIENTE y del mismo usuario)
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_cancelar')) {
        function rrhh_ph_cancelar(int $id, int $uid): array {
            $st = rrhh_db()->prepare("
                SELECT id, usuario_id, estado FROM rrhh_permisos_horario WHERE id = ? LIMIT 1
            ");
            $st->execute([$id]);
            $p = $st->fetch();
            if (!$p) return ['ok' => false, 'error' => 'Solicitud no encontrada.'];
            if ((int)$p['usuario_id'] !== $uid) return ['ok' => false, 'error' => 'No podés cancelar solicitudes de otro usuario.'];
            if ($p['estado'] !== 'PENDIENTE') return ['ok' => false, 'error' => 'Solo se pueden cancelar solicitudes pendientes.'];

            rrhh_db()->prepare("
                UPDATE rrhh_permisos_horario
                SET estado = 'CANCELADO', updated_at = NOW()
                WHERE id = ?
            ")->execute([$id]);

            return ['ok' => true];
        }
    }

    // ═══════════════════════════════════════════════════════
    // APROBAR / RECHAZAR (solo jefatura)
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_aprobar')) {
        function rrhh_ph_aprobar(int $id, int $uid_aprobador, string $comentario): array {
            $st = rrhh_db()->prepare("SELECT id, estado FROM rrhh_permisos_horario WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $p = $st->fetch();
            if (!$p) return ['ok' => false, 'error' => 'Solicitud no encontrada.'];
            if ($p['estado'] !== 'PENDIENTE') return ['ok' => false, 'error' => 'Solo se pueden aprobar solicitudes pendientes.'];

            rrhh_db()->prepare("
                UPDATE rrhh_permisos_horario
                SET estado = 'APROBADO',
                    aprobado_por_usuario = ?,
                    aprobado_en = NOW(),
                    comentario_aprobacion = ?,
                    updated_at = NOW()
                WHERE id = ?
            ")->execute([$uid_aprobador, $comentario ?: null, $id]);

            return ['ok' => true];
        }
    }

    if (!function_exists('rrhh_ph_rechazar')) {
        function rrhh_ph_rechazar(int $id, int $uid_aprobador, string $motivo): array {
            if (trim($motivo) === '') return ['ok' => false, 'error' => 'El motivo de rechazo es obligatorio.'];

            $st = rrhh_db()->prepare("SELECT id, estado FROM rrhh_permisos_horario WHERE id = ? LIMIT 1");
            $st->execute([$id]);
            $p = $st->fetch();
            if (!$p) return ['ok' => false, 'error' => 'Solicitud no encontrada.'];
            if ($p['estado'] !== 'PENDIENTE') return ['ok' => false, 'error' => 'Solo se pueden rechazar solicitudes pendientes.'];

            rrhh_db()->prepare("
                UPDATE rrhh_permisos_horario
                SET estado = 'RECHAZADO',
                    aprobado_por_usuario = ?,
                    aprobado_en = NOW(),
                    motivo_rechazo = ?,
                    updated_at = NOW()
                WHERE id = ?
            ")->execute([$uid_aprobador, $motivo, $id]);

            return ['ok' => true];
        }
    }

    // ═══════════════════════════════════════════════════════
    // LISTAR
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_listar_usuario')) {
        function rrhh_ph_listar_usuario(int $uid, int $limit = 50): array {
            $st = rrhh_db()->prepare("
                SELECT * FROM rrhh_permisos_horario
                WHERE usuario_id = ?
                ORDER BY fecha_permiso DESC, id DESC
                LIMIT ?
            ");
            $st->bindValue(1, $uid, PDO::PARAM_INT);
            $st->bindValue(2, $limit, PDO::PARAM_INT);
            $st->execute();
            return $st->fetchAll();
        }
    }

    if (!function_exists('rrhh_ph_listar_pendientes')) {
        function rrhh_ph_listar_pendientes(int $limit = 100): array {
            $st = rrhh_db()->prepare("
                SELECT p.*, u.cedula, u.nombre, u.apellido
                FROM rrhh_permisos_horario p
                INNER JOIN usuarios_sistema u ON u.id_usuario = p.usuario_id
                WHERE p.estado = 'PENDIENTE'
                ORDER BY p.fecha_permiso ASC, p.solicitado_en ASC
                LIMIT ?
            ");
            $st->bindValue(1, $limit, PDO::PARAM_INT);
            $st->execute();
            return $st->fetchAll();
        }
    }

    if (!function_exists('rrhh_ph_listar_todos')) {
        function rrhh_ph_listar_todos(int $limit = 100): array {
            $st = rrhh_db()->prepare("
                SELECT p.*, u.cedula, u.nombre, u.apellido,
                       a.nombre AS aprobador_nombre, a.apellido AS aprobador_apellido
                FROM rrhh_permisos_horario p
                INNER JOIN usuarios_sistema u ON u.id_usuario = p.usuario_id
                LEFT JOIN usuarios_sistema a ON a.id_usuario = p.aprobado_por_usuario
                ORDER BY p.solicitado_en DESC
                LIMIT ?
            ");
            $st->bindValue(1, $limit, PDO::PARAM_INT);
            $st->execute();
            return $st->fetchAll();
        }
    }

    // ═══════════════════════════════════════════════════════
    // OBTENER PERMISO APLICABLE PARA UNA FECHA
    // (usado por marcaciones.php y dias_laborados.php)
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_aplicable')) {
        function rrhh_ph_aplicable(int $uid, string $fecha): ?array {
            $st = rrhh_db()->prepare("
                SELECT * FROM rrhh_permisos_horario
                WHERE usuario_id = ?
                  AND fecha_permiso = ?
                  AND estado = 'APROBADO'
                LIMIT 1
            ");
            $st->execute([$uid, $fecha]);
            $p = $st->fetch();
            return $p ?: null;
        }
    }

    // ═══════════════════════════════════════════════════════
    // DESCRIPCIÓN LEGIBLE DEL PERMISO
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_descripcion')) {
        function rrhh_ph_descripcion(?array $permiso): string {
            if (!$permiso) return '';
            $tipo = $permiso['tipo'];
            $he   = $permiso['hora_entrada_nueva'] ? substr((string)$permiso['hora_entrada_nueva'], 0, 5) : null;
            $hs   = $permiso['hora_salida_nueva']  ? substr((string)$permiso['hora_salida_nueva'], 0, 5)  : null;
            $min  = (int)$permiso['minutos_permiso'];

            switch ($tipo) {
                case 'ENTRADA':
                    return "⏰ Entrada hasta {$he} ({$min} min)";
                case 'SALIDA':
                    return "⏰ Salida desde {$hs} ({$min} min)";
                case 'AMBOS':
                    return "⏰ Entrada hasta {$he} · Salida desde {$hs} ({$min} min)"; // Mantenido por retrocompatibilidad
            }
            return '';
        }
    }

    // ═══════════════════════════════════════════════════════
    // ETIQUETA DE ESTADO
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_ph_estado_badge')) {
        function rrhh_ph_estado_badge(string $estado): string {
            $map = [
                'PENDIENTE' => ['🟡 Pendiente', 'pendiente'],
                'APROBADO'  => ['🟢 Aprobado',  'aprobado'],
                'RECHAZADO' => ['🔴 Rechazado', 'rechazado'],
                'CANCELADO' => ['⚪ Cancelado', 'cancelado'],
            ];
            return $map[$estado][0] ?? $estado;
        }
    }

    // ═══════════════════════════════════════════════════════
    // NOMBRE DEL DÍA DE LA SEMANA
    // ═══════════════════════════════════════════════════════
    if (!function_exists('rrhh_dias_semana_nombre')) {
        function rrhh_dias_semana_nombre(string $fecha): string {
            $dias = ['', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
            $n = (int)(new DateTimeImmutable($fecha))->format('N');
            return $dias[$n] ?? '';
        }
    }
}