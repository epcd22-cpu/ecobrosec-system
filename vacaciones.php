<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Vacaciones
 * Ubicación: /rem_system/modules/RRHH1/vacaciones.php
 * Calendario, gestión de saldos y política de fraccionamiento.
 *
 * v2: Permisos 100% granulares por pestaña.
 *   Calendario → rrhh.vacaciones.calendario
 *   Gestión    → rrhh.vacaciones.gestion
 *   Política   → rrhh.vacaciones.politica
 *
 * v3: Restricción de visibilidad en Gestión.
 *   - Administrador, Jefe de Operaciones y Jefatura General → ven TODOS los empleados.
 *   - Supervisor, Asistente Administrativo y Ejecutivo     → solo su propio nombre.
 * 
 * v4: Calendario ahora muestra también los permisos de 1 día (Tipo PERMISO).
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__ . '/_comun.php';
require_once __DIR__ . '/_permisos.php';
require_once __DIR__ . '/_layout.php';

/* ═══════════════════════════════════════════════════════
   PERMISOS POR PESTAÑA
   ═══════════════════════════════════════════════════════ */
$puedeTab = [
    'calendario' => rrhh_puede('rrhh.vacaciones.calendario'),
    'gestion'    => rrhh_puede('rrhh.vacaciones.gestion'),
    'politica'   => rrhh_puede('rrhh.vacaciones.politica'),
];

// Si NO tiene ninguna pestaña permitida → afuera
if (!array_filter($puedeTab)) {
    rrhh_exigir('rrhh.ver_mi_asistencia');
}

$pdo          = rrhh_db();
$uid          = rrhh_usuario_id();
$esAdmin      = rrhh_puede('rrhh.configurar');
$puedeAjustar = rrhh_puede('rrhh.ajustar_vacaciones');
$csrf         = rrhh_csrf();
$flash        = '';
$err          = false;

/* ═══════════════════════════════════════════════════════
   VISIBILIDAD EN GESTIÓN (v3)
   ═══════════════════════════════════════════════════════ */
$rolActual = function_exists('rrhh_usuario_rol')
    ? (string)rrhh_usuario_rol()
    : (string)($_SESSION['empleado_rol'] ?? '');

$rolesVerTodos = ['administrador', 'jefe_operaciones', 'jefatura_general'];
$verTodos      = in_array(strtolower(trim($rolActual)), $rolesVerTodos, true);

/* ═══════════════════════════════════════════════════════
   LÓGICA DE NEGOCIO · POLÍTICA DE VACACIONES
   ═══════════════════════════════════════════════════════ */

if (!function_exists('vac_contar_permisos_individuales')) {
    function vac_contar_permisos_individuales(int $uid, int $year): int {
        $st = rrhh_db()->prepare("
            SELECT COUNT(*) FROM rrhh_solicitudes
            WHERE usuario_id = ?
              AND tipo = 'PERMISO'
              AND dias_solicitados > 0
              AND fecha_desde = fecha_hasta
              AND YEAR(fecha_desde) = ?
              AND estado <> 'RECHAZADO'
        ");
        $st->execute([$uid, $year]);
        return (int)$st->fetchColumn();
    }
}

if (!function_exists('vac_dias_permiso_un_dia')) {
    function vac_dias_permiso_un_dia(int $uid, string $fecha): array {
        $n = vac_contar_permisos_individuales($uid, (int)substr($fecha, 0, 4)) + 1;
        $dias = ($n % 5 === 0) ? 3.0 : 1.0;
        return ['numero' => $n, 'dias' => $dias];
    }
}

if (!function_exists('vac_dia_laborable')) {
    function vac_dia_laborable(int $uid, string $fecha): bool {
        $st = rrhh_db()->prepare("
            SELECT COUNT(*) FROM rrhh_asignaciones_laborales a
            INNER JOIN rrhh_horarios h ON h.id = a.horario_id
            WHERE a.usuario_id = ? AND a.activo = 1 AND h.activo = 1
              AND (a.fecha_desde IS NULL OR a.fecha_desde <= ?)
              AND (a.fecha_hasta IS NULL OR a.fecha_hasta >= ?)
        ");
        $st->execute([$uid, $fecha, $fecha]);
        $totalAsig = (int)$st->fetchColumn();
        if ($totalAsig === 0) {
            $dow = (int)(new DateTimeImmutable($fecha))->format('N');
            return $dow >= 1 && $dow <= 5;
        }

        $dow = (int)(new DateTimeImmutable($fecha))->format('N');
        $st = rrhh_db()->prepare("
            SELECT a.dias_semana FROM rrhh_asignaciones_laborales a
            INNER JOIN rrhh_horarios h ON h.id = a.horario_id
            WHERE a.usuario_id = ? AND a.activo = 1 AND h.activo = 1
              AND (a.fecha_desde IS NULL OR a.fecha_desde <= ?)
              AND (a.fecha_hasta IS NULL OR a.fecha_hasta >= ?)
        ");
        $st->execute([$uid, $fecha, $fecha]);
        foreach ($st->fetchAll() as $a) {
            $dias = array_map('intval', array_filter(explode(',', (string)$a['dias_semana'])));
            if (in_array($dow, $dias, true)) return true;
        }
        return false;
    }
}

if (!function_exists('vac_dias_continuos')) {
    function vac_dias_continuos(int $uid, string $desde, string $hasta): float {
        $d1 = new DateTimeImmutable($desde);
        $d2 = new DateTimeImmutable($hasta);
        if ($d2 < $d1) throw new RuntimeException('Rango de fechas inválido.');
        $dias = (int)$d1->diff($d2)->days + 1;

        $next = $d2->modify('+1 day');
        for ($i = 0; $i < 10; $i++) {
            if (vac_dia_laborable($uid, $next->format('Y-m-d'))) break;
            $dias++;
            $next = $next->modify('+1 day');
        }
        return (float)$dias;
    }
}

if (!function_exists('vac_recalcular_saldo')) {
    function vac_recalcular_saldo(int $uid): float {
        $pdo = rrhh_db();
        $st  = $pdo->prepare("
            SELECT COALESCE(SUM(dias), 0)
            FROM rrhh_vacaciones_movimientos
            WHERE usuario_id = ?
        ");
        $st->execute([$uid]);
        $saldo = (float)$st->fetchColumn();

        $pdo->prepare("
            UPDATE usuarios_sistema
            SET dias_vacaciones_acumulados = ?
            WHERE id_usuario = ?
        ")->execute([$saldo, $uid]);

        return $saldo;
    }
}

if (!function_exists('vac_saldo_actual')) {
    function vac_saldo_actual(int $uid): float {
        $st = rrhh_db()->prepare("
            SELECT COALESCE(SUM(dias), 0)
            FROM rrhh_vacaciones_movimientos
            WHERE usuario_id = ?
        ");
        $st->execute([$uid]);
        return (float)$st->fetchColumn();
    }
}

/* ═══════════════════════════════════════════════════════
   ACCIONES POST
   ═══════════════════════════════════════════════════════ */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        rrhh_check_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'set_balance') {
            if (!rrhh_puede('rrhh.vacaciones.gestion')) throw new RuntimeException('Sin permiso.');
            if (!$puedeAjustar) throw new RuntimeException('No tiene permiso para ajustar saldos.');
            $empId  = (int)($_POST['usuario_id'] ?? 0);
            $nuevo  = (float)($_POST['nuevo_saldo'] ?? 0);
            $motivo = trim((string)($_POST['motivo'] ?? 'Ajuste de saldo de vacaciones'));

            if ($empId <= 0) throw new RuntimeException('Usuario inválido.');
            if (!$verTodos && $empId !== $uid) throw new RuntimeException('Solo puede gestionar sus propias vacaciones.');
            if ($nuevo < 0 || $nuevo > 999) throw new RuntimeException('Saldo fuera de rango.');

            $actual = vac_saldo_actual($empId);
            $ajuste = $nuevo - $actual;

            if (abs($ajuste) > 0.0001) {
                $pdo->prepare("
                    INSERT INTO rrhh_vacaciones_movimientos
                    (usuario_id, fecha, tipo, dias, detalle)
                    VALUES (?, CURDATE(), 'AJUSTE', ?, ?)
                ")->execute([
                    $empId, $ajuste,
                    $motivo . ' · Ajuste ' . ($ajuste >= 0 ? '+' : '') . number_format($ajuste, 2, '.', '') . ' días'
                ]);
            }
            vac_recalcular_saldo($empId);
            $flash = 'Saldo actualizado.';
        }

        if ($action === 'edit_movement') {
            if (!rrhh_puede('rrhh.vacaciones.gestion')) throw new RuntimeException('Sin permiso.');
            if (!$esAdmin) throw new RuntimeException('Solo Administrador puede editar.');
            $mid     = (int)($_POST['movimiento_id'] ?? 0);
            $fecha   = (string)($_POST['fecha'] ?? '');
            $dias    = (float)($_POST['dias'] ?? 0);
            $detalle = trim((string)($_POST['detalle'] ?? ''));

            if ($mid <= 0 || $fecha === '') throw new RuntimeException('Datos incompletos.');

            $st = $pdo->prepare("SELECT usuario_id FROM rrhh_vacaciones_movimientos WHERE id = ? LIMIT 1");
            $st->execute([$mid]);
            $empId = (int)$st->fetchColumn();
            if ($empId <= 0) throw new RuntimeException('Movimiento no encontrado.');

            $pdo->prepare("
                UPDATE rrhh_vacaciones_movimientos
                SET fecha = ?, dias = ?, detalle = ?
                WHERE id = ?
            ")->execute([$fecha, $dias, $detalle, $mid]);

            vac_recalcular_saldo($empId);
            $flash = 'Movimiento actualizado.';
        }

        if ($action === 'delete_movement') {
            if (!rrhh_puede('rrhh.vacaciones.gestion')) throw new RuntimeException('Sin permiso.');
            if (!$esAdmin) throw new RuntimeException('Solo Administrador puede eliminar.');
            $mid = (int)($_POST['movimiento_id'] ?? 0);
            if ($mid <= 0) throw new RuntimeException('ID inválido.');

            $st = $pdo->prepare("SELECT usuario_id FROM rrhh_vacaciones_movimientos WHERE id = ? LIMIT 1");
            $st->execute([$mid]);
            $empId = (int)$st->fetchColumn();
            if ($empId <= 0) throw new RuntimeException('Movimiento no encontrado.');

            $pdo->prepare("DELETE FROM rrhh_vacaciones_movimientos WHERE id = ?")->execute([$mid]);
            vac_recalcular_saldo($empId);
            $flash = 'Movimiento eliminado.';
        }

        if ($action === 'request_vacation') {
            if (!rrhh_puede('rrhh.vacaciones.gestion')) throw new RuntimeException('Sin permiso.');
            $empId = (int)($_POST['usuario_id'] ?? 0);

            if (!$verTodos && $empId !== $uid) {
                $empId = $uid;
            }

            $modo  = (string)($_POST['modo_vacacion'] ?? 'VACACIONES');
            $desde = (string)($_POST['fecha_desde'] ?? '');
            $hasta = (string)($_POST['fecha_hasta'] ?? '');
            $motivo = trim((string)($_POST['motivo'] ?? 'Vacaciones'));

            if ($empId <= 0 || $desde === '') throw new RuntimeException('Complete los datos.');

            if ($modo === 'PERMISO_DIA') {
                $hasta = $desde;
                $p = vac_dias_permiso_un_dia($empId, $desde);
                $dias = (float)$p['dias'];
                $tipo = 'PERMISO';
                $motivo = 'Permiso con cargo a vacaciones · permiso #' . $p['numero'] . ' del año · ' . $motivo;
            } else {
                if ($hasta === '') throw new RuntimeException('Complete fecha hasta.');
                $dias = vac_dias_continuos($empId, $desde, $hasta);
                $tipo = 'VACACIONES';
            }

            $saldo = vac_saldo_actual($empId);
            if ($dias > $saldo) {
                throw new RuntimeException("La solicitud ({$dias} días) supera el saldo disponible (" . number_format($saldo, 2, ',', '.') . " días).");
            }

            $pdo->prepare("
                INSERT INTO rrhh_solicitudes
                (usuario_id, tipo, fecha_desde, fecha_hasta, dias_solicitados, motivo)
                VALUES (?, ?, ?, ?, ?, ?)
            ")->execute([$empId, $tipo, $desde, $hasta, $dias, $motivo]);

            $flash = "Solicitud enviada por $dias día(s). Pendiente de aprobación.";
        }

        if ($flash !== '') {
            $_SESSION['rrhh_flash'] = $flash;
            header('Location: ' . $_SERVER['PHP_SELF'] . '?' . http_build_query($_GET));
            exit;
        }

    } catch (Throwable $e) {
        $flash = $e->getMessage();
        $err   = true;
    }
}

if (!empty($_SESSION['rrhh_flash'])) {
    $flash = (string)$_SESSION['rrhh_flash'];
    unset($_SESSION['rrhh_flash']);
}

/* ═══════════════════════════════════════════════════════
   FILTROS Y TABS
   ═══════════════════════════════════════════════════════ */

$tab = (string)($_GET['tab'] ?? 'calendario');
if (!array_key_exists($tab, $puedeTab)) $tab = 'calendario';
if (empty($puedeTab[$tab])) {
    foreach ($puedeTab as $k => $ok) { if ($ok) { $tab = $k; break; } }
}

if ($verTodos) {
    $cedula = trim((string)($_GET['cedula'] ?? ''));
} else {
    $st = $pdo->prepare("SELECT cedula FROM usuarios_sistema WHERE id_usuario = ? LIMIT 1");
    $st->execute([$uid]);
    $cedula = (string)$st->fetchColumn();
}

$selected = null;
if ($cedula !== '') {
    $st = $pdo->prepare("
        SELECT id_usuario, cedula, nombre, apellido,
               dias_vacaciones_acumulados
        FROM usuarios_sistema
        WHERE TRIM(cedula) = TRIM(?) LIMIT 1
    ");
    $st->execute([$cedula]);
    $selected = $st->fetch() ?: null;

    if ($selected && !$verTodos && (int)$selected['id_usuario'] !== $uid) {
        $selected = null;
        $st = $pdo->prepare("
            SELECT id_usuario, cedula, nombre, apellido,
                   dias_vacaciones_acumulados
            FROM usuarios_sistema
            WHERE id_usuario = ? LIMIT 1
        ");
        $st->execute([$uid]);
        $selected = $st->fetch() ?: null;
    }
}

$usuariosActivos = $pdo->query("
    SELECT id_usuario, cedula, nombre, apellido
    FROM usuarios_sistema
    WHERE estado = 'activo'
    ORDER BY nombre ASC, apellido ASC
")->fetchAll();

/* ═══════════════════════════════════════════════════════
   CALENDARIO
   ═══════════════════════════════════════════════════════ */

$monthRaw   = (string)($_GET['mes'] ?? date('Y-m'));
$monthObj   = DateTimeImmutable::createFromFormat('Y-m-d', $monthRaw . '-01') ?: new DateTimeImmutable(date('Y-m-01'));
$monthStart = $monthObj->modify('first day of this month');
$monthEnd   = $monthObj->modify('last day of this month');
$calFrom    = $monthStart->modify('-7 days')->format('Y-m-d');
$calTo      = $monthEnd->modify('+7 days')->format('Y-m-d');

$vacacionesPorDia = [];

// 🔥 CORRECCIÓN AQUÍ: Buscamos 'VACACIONES' y 'PERMISO'
$st = $pdo->prepare("
    SELECT s.id, s.usuario_id, s.fecha_desde, s.fecha_hasta,
           s.dias_solicitados, s.motivo, s.tipo,
           u.cedula, u.nombre, u.apellido
    FROM rrhh_solicitudes s
    INNER JOIN usuarios_sistema u ON u.id_usuario = s.usuario_id
    WHERE s.tipo IN ('VACACIONES', 'PERMISO')
      AND s.estado = 'APROBADO'
      AND s.fecha_hasta >= ?
      AND s.fecha_desde <= ?
    ORDER BY s.fecha_desde, u.nombre
");
$st->execute([$calFrom, $calTo]);
foreach ($st->fetchAll() as $v) {
    $d1 = new DateTimeImmutable((string)$v['fecha_desde']);
    $d2 = new DateTimeImmutable((string)$v['fecha_hasta']);
    for ($d = $d1; $d <= $d2; $d = $d->modify('+1 day')) {
        $vacacionesPorDia[$d->format('Y-m-d')][] = $v;
    }
}

/* ═══════════════════════════════════════════════════════
   GESTIÓN: MOVIMIENTOS Y SOLICITUDES
   ═══════════════════════════════════════════════════════ */

$saldo = 0.0;
$movs  = [];
$sols  = [];
if ($selected) {
    $empId = (int)$selected['id_usuario'];
    $saldo = vac_saldo_actual($empId);

    $st = $pdo->prepare("
        SELECT * FROM rrhh_vacaciones_movimientos
        WHERE usuario_id = ?
        ORDER BY fecha DESC, id DESC
    ");
    $st->execute([$empId]);
    $movs = $st->fetchAll();

    $st = $pdo->prepare("
        SELECT * FROM rrhh_solicitudes
        WHERE usuario_id = ? AND tipo IN ('VACACIONES','PERMISO')
        ORDER BY id DESC
        LIMIT 50
    ");
    $st->execute([$empId]);
    $sols = $st->fetchAll();
}

$mesAnterior  = $monthObj->modify('-1 month')->format('Y-m');
$mesSiguiente = $monthObj->modify('+1 month')->format('Y-m');
$meses = [1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',
          7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];
$diasSemana = ['Lun','Mar','Mié','Jue','Vie','Sáb','Dom'];

rrhh_header('Vacaciones', 'Calendario general y gestión individual de vacaciones.', 'fa-umbrella-beach');
?>

<style>
.vac-tabs { display: flex; gap: 4px; margin-bottom: 12px; border-bottom: 1px solid #dbe4ee; }
.vac-tab  { padding: 7px 12px; text-decoration: none; color: #607286; font-size: 11px;
            font-weight: 650; border-radius: 7px 7px 0 0; display: inline-flex; align-items: center; gap: 5px; }
.vac-tab.on { background: #eaf3fb; color: #0f6cbd; border: 1px solid #d6e4ef;
              border-bottom-color: #eaf3fb; margin-bottom: -1px; }

.vac-calendar-layout { display: grid; grid-template-columns: minmax(500px,1fr) 320px; gap: 12px; }
@media (max-width: 950px) { .vac-calendar-layout { grid-template-columns: 1fr; } }

.vac-cal-head { display: flex; align-items: center; justify-content: space-between;
                gap: 10px; margin-bottom: 10px; }
.vac-cal-head h2 { margin: 0; color: #294c72; font-size: 15px; }

.vac-cal-grid { display: grid; grid-template-columns: repeat(7,1fr);
                border-top: 1px solid #dde6ee; border-left: 1px solid #dde6ee; }
.vac-dow, .vac-day { border-right: 1px solid #dde6ee; border-bottom: 1px solid #dde6ee; }
.vac-dow { padding: 7px; text-align: center; background: #f5f7f9; color: #6f7d89;
           font-size: 10px; font-weight: 700; text-transform: uppercase; }
.vac-day { min-height: 82px; padding: 7px; cursor: pointer; background: #fff; position: relative; }
.vac-day:hover { background: #f8fafb; }
.vac-day.out { background: #fafbfc; color: #a3adb7; }
.vac-day.today .vac-num { background: #526b82; color: #fff; }
.vac-num { width: 24px; height: 24px; border-radius: 50%; display: grid;
           place-items: center; font-size: 11px; font-weight: 700; }
.vac-dots { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 9px; }
.vac-dot { width: 7px; height: 7px; border-radius: 50%; background: #c58b1a; }
.vac-count { font-size: 10px; color: #687987; margin-top: 6px; }

.vac-side h3 { font-size: 13px; color: #425665; margin: 0 0 8px; }
.vac-person { padding: 9px; border: 1px solid #e0e7ed; border-radius: 7px;
              margin-bottom: 7px; background: #fbfcfd; }
.vac-person strong { display: block; color: #425665; font-size: 12px; }
.vac-person span   { display: block; font-size: 11px; color: #74818d; margin-top: 2px; }
.vac-empty { color: #7a8998; font-size: 12px; padding: 12px 0; }

.vac-saldo-box { padding: 14px; background: #f8fafb; border-radius: 10px;
                 text-align: center; margin-bottom: 14px; }
.vac-saldo-box .n { font-size: 30px; font-weight: 700; color: #294c72;
                    font-family: 'Consolas', monospace; }
.vac-saldo-box .l { font-size: 11px; color: #7b8895; text-transform: uppercase; }

.vac-saldo-input { max-width: 120px !important; text-align: right; }
.vac-saldo-input::-webkit-inner-spin-button,
.vac-saldo-input::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }

.vac-policy { display: grid; gap: 8px; }
</style>

<div class="vac-tabs">
    <?php if ($puedeTab['calendario']): ?>
        <a class="vac-tab <?= $tab === 'calendario' ? 'on' : '' ?>" href="?tab=calendario&mes=<?= h($monthObj->format('Y-m')) ?>">
            <i class="fas fa-calendar-alt"></i> Calendario
        </a>
    <?php endif; ?>
    <?php if ($puedeTab['gestion']): ?>
        <a class="vac-tab <?= $tab === 'gestion' ? 'on' : '' ?>" href="?tab=gestion">
            <i class="fas fa-user-clock"></i> Gestión
        </a>
    <?php endif; ?>
    <?php if ($puedeTab['politica']): ?>
        <a class="vac-tab <?= $tab === 'politica' ? 'on' : '' ?>" href="?tab=politica">
            <i class="fas fa-file-shield"></i> Política
        </a>
    <?php endif; ?>
</div>

<?php if ($flash !== ''): ?>
    <div class="alert alert-<?= $err ? 'error' : 'exito' ?>">
        <i class="fas <?= $err ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
        <?= h($flash) ?>
    </div>
<?php endif; ?>

<?php /* ═══════════════════════════════════════════════════
   TAB 1: CALENDARIO
   ═══════════════════════════════════════════════════ */
if ($tab === 'calendario' && $puedeTab['calendario']): ?>
<div class="vac-calendar-layout">
    <div class="ui-card">
        <div class="vac-cal-head">
            <a class="ui-btn icon" href="?tab=calendario&mes=<?= h($mesAnterior) ?>" title="Mes anterior">
                <i class="fas fa-chevron-left"></i>
            </a>
            <h2><?= h($meses[(int)$monthObj->format('n')]) ?> <?= $monthObj->format('Y') ?></h2>
            <div style="display:flex;gap:5px">
                <a class="ui-btn secondary" style="height:30px;padding:0 10px;font-size:10px"
                   href="?tab=calendario&mes=<?= date('Y-m') ?>">Hoy</a>
                <a class="ui-btn icon" href="?tab=calendario&mes=<?= h($mesSiguiente) ?>" title="Mes siguiente">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <div class="vac-cal-grid">
            <?php foreach ($diasSemana as $d): ?>
                <div class="vac-dow"><?= $d ?></div>
            <?php endforeach; ?>

            <?php
            $firstDow = (int)$monthStart->format('N');
            $gridStart = $monthStart->modify('-' . ($firstDow - 1) . ' days');
            for ($i = 0; $i < 42; $i++):
                $day     = $gridStart->modify("+{$i} days");
                $key     = $day->format('Y-m-d');
                $items   = $vacacionesPorDia[$key] ?? [];
                $inMonth = $day->format('Y-m') === $monthObj->format('Y-m');
                $isToday = $key === date('Y-m-d');
                $encoded = htmlspecialchars(json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
            ?>
            <div class="vac-day <?= $inMonth ? '' : 'out' ?> <?= $isToday ? 'today' : '' ?>"
                 data-fecha="<?= $key ?>"
                 data-items="<?= $encoded ?>"
                 onclick="verVacacionesDia(this)">
                <div class="vac-num"><?= $day->format('j') ?></div>
                <?php if ($items): ?>
                    <div class="vac-dots">
                        <?php for ($j = 0; $j < min(count($items), 8); $j++): ?>
                            <span class="vac-dot"></span>
                        <?php endfor; ?>
                    </div>
                    <div class="vac-count"><?= count($items) ?> persona<?= count($items) === 1 ? '' : 's' ?></div>
                <?php endif; ?>
            </div>
            <?php endfor; ?>
        </div>
    </div>

    <div class="ui-card vac-side">
        <h3 id="vacSideTitle">Vacaciones del día</h3>
        <div id="vacSideBody" class="vac-empty">Seleccione un día del calendario.</div>
    </div>
</div>

<script>
function esc(s){ return String(s ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }
function fechaBonita(iso){ const [y,m,d] = String(iso).split('-'); return d+'/'+m+'/'+y; }

function verVacacionesDia(el){
    const fecha = el.dataset.fecha || '';
    let items = [];
    try { items = JSON.parse(el.dataset.items || '[]'); } catch(e){}

    document.getElementById('vacSideTitle').textContent = 'Vacaciones · ' + fechaBonita(fecha);
    const box = document.getElementById('vacSideBody');

    if (!items.length) {
        box.className = 'vac-empty';
        box.innerHTML = 'No hay personas de vacaciones ese día.';
        return;
    }

    box.className = '';
    box.innerHTML = items.map(v => `
        <div class="vac-person">
            <strong>${esc(v.cedula)} · ${esc(v.nombre)} ${esc(v.apellido)}</strong>
            <span>Período: ${fechaBonita(v.fecha_desde)} al ${fechaBonita(v.fecha_hasta)}</span>
            <span>${esc(v.dias_solicitados)} día(s)</span>
            <span style="font-size:9px;color:#8c6515;font-weight:700;text-transform:uppercase;margin-top:4px;">${v.tipo}</span>
        </div>
    `).join('');
}
</script>

<?php /* ═══════════════════════════════════════════════════
   TAB 2: GESTIÓN
   ═══════════════════════════════════════════════════ */
elseif ($tab === 'gestion' && $puedeTab['gestion']): ?>

<div class="ui-card" style="margin-bottom:14px">
    <?php if ($verTodos): ?>
        <form method="get" style="display:flex;gap:8px;align-items:flex-end">
            <input type="hidden" name="tab" value="gestion">
            <div style="min-width:280px">
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Buscar usuario</label>
                <select name="cedula" style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
                    <option value="">Seleccione...</option>
                    <?php foreach ($usuariosActivos as $u): ?>
                        <option value="<?= h($u['cedula']) ?>" <?= $cedula === $u['cedula'] ? 'selected' : '' ?>>
                            <?= h($u['cedula'] . ' · ' . $u['nombre'] . ' ' . $u['apellido']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="ui-btn primary"><i class="fas fa-search"></i> Buscar</button>
            <a class="ui-btn secondary" href="?tab=gestion"><i class="fas fa-times"></i></a>
        </form>
    <?php else: ?>
        <div style="display:flex;align-items:center;gap:10px">
            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Cédula</label>
                <input type="text" value="<?= h($cedula) ?>" readonly
                       style="padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;
                              font-size:12px;background:#f4f7f9;color:#7b8895;min-width:200px">
            </div>
            <div style="padding-top:17px;font-size:11px;color:#7b8895">
                <i class="fas fa-lock"></i> Solo puede gestionar sus propias vacaciones
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if (!$selected): ?>
    <div class="ui-card">
        <div class="vac-saldo-box">
            <div class="n">0,00</div>
            <div class="l">días disponibles</div>
        </div>
        <p style="text-align:center;color:#7b8895;font-size:12px">
            Seleccione un usuario para ver su información.
        </p>
    </div>
<?php else:
    $empId = (int)$selected['id_usuario'];
?>
    <div class="ui-card" style="margin-bottom:14px">
        <div class="vac-saldo-box">
            <div class="n"><?= number_format($saldo, 2, ',', '.') ?></div>
            <div class="l">días disponibles</div>
        </div>
        <p style="text-align:center;font-size:12px;color:#465d73">
            <strong><?= h($selected['cedula']) ?></strong> ·
            <?= h(trim($selected['nombre'] . ' ' . $selected['apellido'])) ?>
        </p>
    </div>

    <div class="ui-card" style="margin-bottom:14px">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Solicitar vacaciones</h2>
        <form method="post" style="display:grid;grid-template-columns:1fr 1fr 1fr 2fr auto;gap:10px;align-items:flex-end">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="request_vacation">
            <input type="hidden" name="usuario_id" value="<?= $empId ?>">

            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Modalidad</label>
                <select name="modo_vacacion" id="modoVacacion"
                        style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
                    <option value="VACACIONES">Vacaciones continuas</option>
                    <option value="PERMISO_DIA">Permiso 1 día con cargo a vacaciones</option>
                </select>
            </div>

            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Desde</label>
                <input type="date" name="fecha_desde" id="vacDesde" required
                       style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
            </div>

            <div id="vacHastaWrap">
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Hasta</label>
                <input type="date" name="fecha_hasta" id="vacHasta"
                       style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
            </div>

            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Motivo</label>
                <input type="text" name="motivo" value="Vacaciones"
                       style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
            </div>

            <button class="ui-btn primary"><i class="fas fa-paper-plane"></i> Solicitar</button>
        </form>
        <p id="vacPolicyHint" style="margin:10px 0 0;font-size:11px;color:#7b8895">
            Las vacaciones continuas se calculan en días calendario e incorporan el descanso posterior hasta el siguiente día laborable.
        </p>
    </div>

    <?php if ($puedeAjustar && $verTodos): ?>
    <div class="ui-card" style="margin-bottom:14px">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Modificar saldo</h2>
        <form method="post" style="display:grid;grid-template-columns:150px 1fr auto;gap:10px;align-items:flex-end">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="set_balance">
            <input type="hidden" name="usuario_id" value="<?= $empId ?>">

            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Nuevo saldo</label>
                <input type="number" class="vac-saldo-input" step="0.01" min="0" max="999"
                       name="nuevo_saldo" value="<?= h(number_format($saldo, 2, '.', '')) ?>" required
                       style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
            </div>

            <div>
                <label style="display:block;font-size:10px;color:#7b8895;margin-bottom:3px">Motivo</label>
                <input type="text" name="motivo" value="Ajuste de saldo de vacaciones"
                       style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">
            </div>

            <button class="ui-btn primary"><i class="fas fa-save"></i> Actualizar</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="ui-card" style="margin-bottom:14px">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Solicitudes recientes</h2>
        <div style="overflow-x:auto">
            <table class="ui-table" style="font-size:11px">
                <thead>
                    <tr>
                        <th>ID</th><th>Desde</th><th>Hasta</th>
                        <th style="text-align:center">Días</th>
                        <th style="text-align:center">Estado</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$sols): ?>
                    <tr><td colspan="6" style="text-align:center;padding:16px;color:#7b8895">Sin solicitudes.</td></tr>
                <?php endif; ?>
                <?php foreach ($sols as $s): ?>
                    <tr>
                        <td><?= (int)$s['id'] ?></td>
                        <td><?= h($s['fecha_desde']) ?></td>
                        <td><?= h($s['fecha_hasta']) ?></td>
                        <td style="text-align:center"><?= h($s['dias_solicitados']) ?></td>
                        <td style="text-align:center"><?= h($s['estado']) ?></td>
                        <td style="font-size:10px;color:#7b8895"><?= h($s['motivo']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="ui-card">
        <h2 style="margin:0 0 12px;font-size:14px;color:#294c72">Historial de movimientos</h2>
        <div style="overflow-x:auto">
            <table class="ui-table" style="font-size:11px">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th style="text-align:center">Tipo</th>
                        <th style="text-align:center">Días</th>
                        <th>Detalle</th>
                        <?php if ($esAdmin): ?><th style="text-align:center">Acciones</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$movs): ?>
                    <tr><td colspan="<?= $esAdmin ? 5 : 4 ?>" style="text-align:center;padding:16px;color:#7b8895">
                        Sin movimientos registrados.
                    </td></tr>
                <?php endif; ?>
                <?php foreach ($movs as $m): ?>
                    <tr>
                        <td><?= h($m['fecha']) ?></td>
                        <td style="text-align:center"><?= h($m['tipo']) ?></td>
                        <td style="text-align:center;font-weight:700;color:<?= (float)$m['dias'] >= 0 ? '#2f7d4a' : '#a64d55' ?>">
                            <?= ((float)$m['dias'] >= 0 ? '+' : '') . number_format((float)$m['dias'], 2, ',', '.') ?>
                        </td>
                        <td style="font-size:10px;color:#7b8895"><?= h($m['detalle'] ?? '') ?></td>
                        <?php if ($esAdmin): ?>
                        <td style="text-align:center;white-space:nowrap">
                            <button type="button" class="ui-btn icon"
                                    onclick='editarMov(<?= json_encode([
                                        "id" => (int)$m["id"],
                                        "fecha" => (string)$m["fecha"],
                                        "dias" => (float)$m["dias"],
                                        "detalle" => (string)($m["detalle"] ?? "")
                                    ], JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE) ?>)'
                                    title="Editar">
                                <i class="fas fa-pen"></i>
                            </button>
                            <button type="button" class="ui-btn icon danger"
                                    onclick="eliminarMov(<?= (int)$m['id'] ?>)"
                                    title="Eliminar">
                                <i class="fas fa-trash-can"></i>
                            </button>
                        </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if ($esAdmin): ?>
    <div id="mMov" style="display:none;position:fixed;inset:0;z-index:5000;
                background:rgba(0,0,0,.35);align-items:center;justify-content:center;padding:18px">
        <form method="post" style="width:min(520px,100%);background:#fff;border-radius:10px;
                    padding:18px;max-height:92vh;overflow-y:auto">
            <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="edit_movement">
            <input type="hidden" name="movimiento_id" id="movId">
            <h3 style="margin:0 0 12px;font-size:15px;color:#294c72">Editar movimiento</h3>

            <label style="display:block;font-size:11px;color:#7b8895;margin:8px 0 3px">Fecha</label>
            <input type="date" name="fecha" id="movFecha" required
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">

            <label style="display:block;font-size:11px;color:#7b8895;margin:8px 0 3px">Días</label>
            <input type="number" step="0.01" name="dias" id="movDias" required
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">

            <label style="display:block;font-size:11px;color:#7b8895;margin:8px 0 3px">Detalle</label>
            <input type="text" name="detalle" id="movDetalle"
                   style="width:100%;padding:8px 10px;border:1px solid #d7dfe6;border-radius:6px;font-size:12px">

            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:14px;
                        padding-top:12px;border-top:1px solid #e0e5e9">
                <button type="button" class="ui-btn secondary" onclick="cerrarMov()">Cancelar</button>
                <button class="ui-btn primary"><i class="fas fa-save"></i> Guardar</button>
            </div>
        </form>
    </div>

    <form method="post" id="formDelMov" style="display:none">
        <input type="hidden" name="csrf" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="delete_movement">
        <input type="hidden" name="movimiento_id" id="movDelId">
    </form>

    <script>
    function editarMov(d){
        document.getElementById('movId').value = d.id;
        document.getElementById('movFecha').value = d.fecha;
        document.getElementById('movDias').value = d.dias;
        document.getElementById('movDetalle').value = d.detalle || '';
        document.getElementById('mMov').style.display = 'flex';
    }
    function cerrarMov(){
        document.getElementById('mMov').style.display = 'none';
    }
    function eliminarMov(id){
        if (!confirm('¿Eliminar este movimiento? El saldo se recalculará.')) return;
        document.getElementById('movDelId').value = id;
        document.getElementById('formDelMov').submit();
    }
    document.getElementById('mMov').addEventListener('click', e => {
        if (e.target.id === 'mMov') cerrarMov();
    });
    </script>
    <?php endif; ?>

    <script>
    const modoVac = document.getElementById('modoVacacion');
    if (modoVac) {
        const syncModo = () => {
            const one = modoVac.value === 'PERMISO_DIA';
            document.getElementById('vacHastaWrap').style.display = one ? 'none' : '';
            document.getElementById('vacHasta').required = !one;
            const hint = document.getElementById('vacPolicyHint');
            hint.textContent = one
                ? 'Permiso con cargo a vacaciones: normalmente descuenta 1 día. Cada 5.º permiso individual del año descuenta 3 días.'
                : 'Las vacaciones continuas se calculan en días calendario e incorporan el descanso posterior hasta el siguiente día laborable.';
        };
        modoVac.addEventListener('change', syncModo);
        syncModo();
    }
    </script>

<?php endif; ?>

<?php /* ═══════════════════════════════════════════════════
   TAB 3: POLÍTICA
   ═══════════════════════════════════════════════════ */
elseif ($tab === 'politica' && $puedeTab['politica']): ?>
<div class="ui-card">
    <h2 style="margin:0 0 16px;font-size:15px;color:#294c72">
        <i class="fas fa-file-shield"></i> Política de vacaciones y permisos
    </h2>

    <div class="vac-policy">
        <div class="vac-person">
            <strong>1. Vacaciones continuas</strong>
            <span>Cómputo en días calendario. Si el último día solicitado queda antes de días no laborables,
            esos días de descanso se incorporan al descuento hasta el siguiente día laborable programado.</span>
        </div>

        <div class="vac-person">
            <strong>2. Permiso de un día con cargo a vacaciones</strong>
            <span>Cada permiso individual solicitado bajo esta modalidad descuenta vacaciones.
            Un día solicitado no queda sin descuento.</span>
        </div>

        <div class="vac-person">
            <strong>3. Regla de cinco permisos individuales</strong>
            <span>Los permisos 1, 2, 3 y 4 del año descuentan 1 día cada uno.
            El 5.º permiso descuenta 3 días en lugar de 1.
            El mismo criterio se repite cada bloque de 5: 10.º, 15.º, 20.º, etc.</span>
        </div>

        <div class="vac-person">
            <strong>4. Transparencia del cálculo</strong>
            <span>Antes de registrar la solicitud, el sistema determina los días que afectarán el saldo.
            La solicitud conserva ese valor en "Días solicitados" y el movimiento se genera cuando se aprueba.</span>
        </div>

        <div class="vac-person">
            <strong>5. Registro y auditoría</strong>
            <span>Los movimientos de vacaciones forman parte del historial del empleado.
            La edición o eliminación manual está restringida al Administrador y recalcula
            el saldo inmediatamente.</span>
        </div>

        <div class="vac-person">
            <strong>6. Flujo de aprobación</strong>
            <span>Las solicitudes creadas desde esta pantalla quedan en estado PENDIENTE.
            El supervisor o administrador las aprueba desde la pantalla de Solicitudes.
            Al aprobar, el sistema descuenta automáticamente los días del saldo.</span>
        </div>
    </div>
</div>

<?php else: ?>
    <div class="ui-card" style="padding:40px;text-align:center;color:#7b8895">
        <i class="fas fa-lock" style="font-size:32px;display:block;margin-bottom:12px;color:#c8d1da"></i>
        <p>No tenés permiso para acceder a esta sección.</p>
    </div>
<?php endif; ?>

<?php rrhh_footer(); ?>