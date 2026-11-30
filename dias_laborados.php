<?php
declare(strict_types=1);

/**
 * RRHH · COBROSEC · Días Laborados
 * Ubicación: /rem_system/modules/RRHH1/dias_laborados.php
 *
 * v3: Modal de atrasos al hacer clic en la columna ATRASOS
 * v4: rrhh_horario_del_dia centralizada en _comun.php.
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
    'mio'   => rrhh_puede('rrhh.dias.mi_asistencia'),
    'todos' => rrhh_puede('rrhh.dias.empleados'),
];

if (!array_filter($puedeTab)) {
    rrhh_exigir('rrhh.ver_mi_asistencia');
}

$pdo     = rrhh_db();
$uid     = rrhh_usuario_id();
$esSuper = rrhh_puede('rrhh.ver_equipo');

/* ═══════════════════════════════════════════════════════
   FILTROS
   ═══════════════════════════════════════════════════════ */

$tab = (string)($_GET['tab'] ?? 'mio');
if (!array_key_exists($tab, $puedeTab)) $tab = 'mio';
if (empty($puedeTab[$tab])) {
    foreach ($puedeTab as $k => $ok) { if ($ok) { $tab = $k; break; } }
}

$desde = (string)($_GET['desde'] ?? date('Y-m-01'));
$hasta = (string)($_GET['hasta'] ?? date('Y-m-d'));
$q     = trim((string)($_GET['q'] ?? ''));

/* ═══════════════════════════════════════════════════════
   HELPERS
   ═══════════════════════════════════════════════════════ */

if (!function_exists('rrhh_dia_metricas')) {
    function rrhh_dia_metricas(array $marcas, ?array $horario = null): array {
        $validas = array_filter($marcas, fn($m) => strtoupper((string)($m['estado'] ?? 'VALIDA')) !== 'ANULADA');
        usort($validas, fn($a, $b) => strcmp((string)$a['fecha_hora'], (string)$b['fecha_hora']));

        $porTipo = [];
        foreach ($validas as $m) $porTipo[(string)$m['tipo']] = $m;

        $entrada = $porTipo['ENTRADA']['fecha_hora']         ?? null;
        $salida  = $porTipo['SALIDA']['fecha_hora']          ?? null;
        $outAlm  = $porTipo['SALIDA_ALMUERZO']['fecha_hora'] ?? null;
        $inAlm   = $porTipo['REGRESO_ALMUERZO']['fecha_hora'] ?? null;

        $trabajados = 0;
        if ($entrada && $salida) {
            $trabajados = max(0, (strtotime($salida) - strtotime($entrada)) / 60);
            if ($outAlm && $inAlm) {
                $trabajados -= max(0, (strtotime($inAlm) - strtotime($outAlm)) / 60);
            }
        }

        $atraso = 0;
        if ($entrada && $horario && !empty($horario['hora_entrada'])) {
            $actual = rrhh_minutos(substr($entrada, 11, 5));
            $sched  = rrhh_minutos((string)$horario['hora_entrada']);
            $tol    = (int)($horario['tolerancia_minutos'] ?? 0);
            $atraso = max(0, $actual - ($sched + $tol));
        }

        $esperados = 0;
        if ($horario && !empty($horario['hora_entrada']) && !empty($horario['hora_salida'])) {
            $e1 = rrhh_minutos((string)$horario['hora_entrada']);
            $e2 = rrhh_minutos((string)$horario['hora_salida']);
            if ($e2 < $e1) $e2 += 24 * 60;
            $esperados = max(0, $e2 - $e1 - (int)($horario['descanso_minutos'] ?? 0));
        }

        $extra = max(0, (int)round($trabajados) - $esperados);
        if ($extra < (int)($horario['minutos_extra_minimo'] ?? 15)) $extra = 0;

        return [
            'entrada'        => $entrada,
            'salida'         => $salida,
            'trabajados'     => (int)round($trabajados),
            'esperados'      => $esperados,
            'extra'          => $extra,
            'atraso'         => $atraso,
            'completo'       => (bool)($entrada && $salida),
            'cantidad'       => count($validas),
        ];
    }
}

// ⚠️ rrhh_horario_del_dia() ahora vive en _comun.php (v3 unificada)

if (!function_exists('rrhh_dias_semana_nombre')) {
    function rrhh_dias_semana_nombre(string $fecha): string {
        $dias = ['', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
        $n = (int)(new DateTimeImmutable($fecha))->format('N');
        return $dias[$n] ?? '';
    }
}

/* ═══════════════════════════════════════════════════════
   USUARIOS A MOSTRAR
   ═══════════════════════════════════════════════════════ */

$usuarios = [];
if ($tab === 'mio') {
    $st = $pdo->prepare("
        SELECT id_usuario, cedula, nombre, apellido
        FROM usuarios_sistema WHERE id_usuario = ? LIMIT 1
    ");
    $st->execute([$uid]);
    $u = $st->fetch();
    if ($u) $usuarios[] = $u;
} else {
    $sql = "
        SELECT id_usuario, cedula, nombre, apellido
        FROM usuarios_sistema
        WHERE estado = 'activo'
    ";
    $params = [];
    if ($q !== '') {
        $sql .= " AND (cedula LIKE ? OR nombre LIKE ? OR apellido LIKE ?)";
        $like = '%' . $q . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
    }
    $sql .= " ORDER BY nombre ASC, apellido ASC LIMIT 200";
    $st = $pdo->prepare($sql);
    $st->execute($params);
    $usuarios = $st->fetchAll();
}

/* ═══════════════════════════════════════════════════════
   MARCACIONES DEL PERÍODO
   ═══════════════════════════════════════════════════════ */

$marcasPorUsuario = [];
if ($usuarios) {
    $ids = array_column($usuarios, 'id_usuario');
    $in  = implode(',', array_fill(0, count($ids), '?'));

    $st = $pdo->prepare("
        SELECT usuario_id, fecha, tipo, fecha_hora, estado
        FROM rrhh_marcaciones
        WHERE usuario_id IN ($in)
          AND fecha BETWEEN ? AND ?
          AND estado = 'VALIDA'
        ORDER BY usuario_id, fecha, fecha_hora
    ");
    $st->execute(array_merge($ids, [$desde, $hasta]));
    foreach ($st->fetchAll() as $m) {
        $marcasPorUsuario[(int)$m['usuario_id']][(string)$m['fecha']][] = $m;
    }
}

/* ═══════════════════════════════════════════════════════
   CONSOLIDADO
   ═══════════════════════════════════════════════════════ */

$filas = [];
$d1 = new DateTimeImmutable($desde);
$d2 = new DateTimeImmutable($hasta);
$hoy = new DateTimeImmutable('today');

foreach ($usuarios as $u) {
    $uidLoop   = (int)$u['id_usuario'];
    $esperados = 0;
    $completos = 0;
    $atrasos   = 0;
    $faltas    = 0;
    $trabajados = 0;
    $extra     = 0;
    $detalles_atrasos = [];

    for ($d = $d1; $d <= $d2; $d = $d->modify('+1 day')) {
        $fecha = $d->format('Y-m-d');

        $horario = rrhh_horario_del_dia($uidLoop, $fecha);
        if (!$horario) continue;

        $esperados++;

        $marcas = $marcasPorUsuario[$uidLoop][$fecha] ?? [];
        $m      = rrhh_dia_metricas($marcas, $horario);

        if ($m['completo']) $completos++;
        elseif ($m['cantidad'] === 0 && $d <= $hoy) $faltas++;

        if ($m['atraso'] > 0) {
            $atrasos++;
            $detalles_atrasos[] = [
                'fecha'          => $fecha,
                'dia'            => rrhh_dias_semana_nombre($fecha),
                'entrada_real'   => $m['entrada'] ? substr($m['entrada'], 11, 5) : null,
                'entrada_prev'   => $horario['hora_entrada'] ?? null,
                'tolerancia'     => (int)($horario['tolerancia_minutos'] ?? 0),
                'atraso_min'     => (int)$m['atraso'],
            ];
        }

        $trabajados += $m['trabajados'];
        $extra      += $m['extra'];
    }

    $pct = $esperados > 0 ? (int)round($completos / $esperados * 100) : 0;

    $filas[] = [
        'usuario'    => $u,
        'esperados'  => $esperados,
        'completos'  => $completos,
        'atrasos'    => $atrasos,
        'detalles'   => $detalles_atrasos,
        'faltas'     => $faltas,
        'trabajados' => $trabajados,
        'extra'      => $extra,
        'pct'        => $pct,
    ];
}

rrhh_header('Días Laborados', 'Consolidado de asistencia por período.', 'fa-calendar-check');
?>

<style>
.dl-tabs { display: flex; gap: 4px; margin-bottom: 12px; border-bottom: 1px solid #dbe4ee; }
.dl-tab  { padding: 7px 12px; text-decoration: none; color: #607286; font-size: 11px;
           font-weight: 650; border-radius: 7px 7px 0 0; display: inline-flex; align-items: center; gap: 5px; }
.dl-tab.on { background: #eaf3fb; color: #0f6cbd; border: 1px solid #d6e4ef;
             border-bottom-color: #eaf3fb; margin-bottom: -1px; }
.dl-filter { display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-end; }
.dl-filter label { display: block; font-size: 10px; color: #7b8895; margin-bottom: 3px; }
.dl-filter input { height: 34px; padding: 0 8px; border: 1px solid #d7dfe6;
                   border-radius: 6px; font-size: 11px; }
.dl-table td { padding: 6px 8px !important; font-size: 11px; }
.dl-table th { padding: 8px !important; font-size: 10px; text-transform: uppercase;
               letter-spacing: .04em; }
.dl-pct { display: inline-block; padding: 2px 8px; border-radius: 4px; font-weight: 700;
          font-size: 10px; }
.dl-pct.ok  { background: #e6f4ec; color: #2f7d4a; }
.dl-pct.mid { background: #fdf3e3; color: #a57d1a; }
.dl-pct.bad { background: #fcf3f4; color: #a64d55; }

.dl-atraso-link {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 5px;
    background: #fcf3f4; color: #a64d55;
    font-weight: 700; font-size: 11px;
    border: 1px solid #f3d3d6;
    cursor: pointer; transition: all .12s;
    font-family: inherit;
}
.dl-atraso-link:hover {
    background: #f8e5e7; border-color: #a64d55;
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(166,77,85,.15);
}
.dl-atraso-link i { font-size: 9px; }
.dl-atraso-vacio { color: #94a0af; font-size: 11px; }

.dl-modal-bg {
    display: none; position: fixed; inset: 0; z-index: 5000;
    background: rgba(15,23,42,.45);
    align-items: center; justify-content: center;
    padding: 20px;
    animation: dlFadeIn .15s ease;
}
.dl-modal-bg.show { display: flex; }
@keyframes dlFadeIn { from { opacity: 0; } to { opacity: 1; } }

.dl-modal {
    background: #fff; border-radius: 12px;
    width: 100%; max-width: 680px;
    max-height: 88vh; overflow: hidden;
    display: flex; flex-direction: column;
    box-shadow: 0 20px 60px rgba(15,23,42,.3);
    animation: dlSlideUp .2s ease;
}
@keyframes dlSlideUp {
    from { transform: translateY(20px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

.dl-modal-head {
    padding: 16px 20px;
    background: linear-gradient(135deg, #a64d55, #7d2b1f);
    color: #fff;
    display: flex; align-items: center; justify-content: space-between;
    gap: 10px;
}
.dl-modal-head h3 {
    margin: 0; font-size: 14px; font-weight: 700;
    display: flex; align-items: center; gap: 8px;
}
.dl-modal-head .sub {
    font-size: 11px; opacity: .85; margin-top: 3px; font-weight: 500;
}
.dl-modal-close {
    background: rgba(255,255,255,.2); border: none;
    color: #fff; width: 30px; height: 30px; border-radius: 8px;
    cursor: pointer; font-size: 14px;
    transition: background .12s;
}
.dl-modal-close:hover { background: rgba(255,255,255,.35); }

.dl-modal-body { padding: 0; overflow-y: auto; flex: 1; }

.dl-modal-summary {
    padding: 12px 20px;
    background: #fcf3f4;
    border-bottom: 1px solid #f3d3d6;
    display: flex; align-items: center; gap: 12px;
    font-size: 11.5px; color: #7d2b1f; font-weight: 600;
}
.dl-modal-summary .num {
    font-size: 20px; font-weight: 800;
    font-family: 'Consolas', monospace; color: #a64d55;
    line-height: 1;
}

.dl-atraso-tabla {
    width: 100%; border-collapse: collapse;
    font-size: 11.5px;
}
.dl-atraso-tabla thead th {
    background: #f8f9fa;
    padding: 10px 14px;
    text-align: left;
    font-size: 9.5px; font-weight: 700;
    color: #7b8895; text-transform: uppercase;
    letter-spacing: .04em;
    border-bottom: 1px solid #dfe5ea;
    position: sticky; top: 0;
}
.dl-atraso-tabla tbody td {
    padding: 10px 14px;
    border-bottom: 1px solid #f0f4f8;
    color: #405469;
}
.dl-atraso-tabla tbody tr:hover { background: #f8fbfd; }
.dl-atraso-tabla .fecha {
    font-family: 'Consolas', monospace; font-weight: 700;
    color: #173a5e; font-size: 11.5px;
}
.dl-atraso-tabla .dia {
    font-size: 10px; color: #7b8895;
    text-transform: uppercase; letter-spacing: .03em;
    font-weight: 600;
}
.dl-atraso-tabla .hora {
    font-family: 'Consolas', monospace; font-weight: 700;
    font-size: 12px;
}
.dl-atraso-tabla .hora-ok    { color: #50715e; }
.dl-atraso-tabla .hora-late  { color: #a64d55; }
.dl-atraso-tabla .atraso-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 10px; border-radius: 5px;
    background: #fcf3f4; color: #a64d55;
    font-weight: 700; font-size: 11px;
    font-family: 'Consolas', monospace;
}
.dl-atraso-tabla .atraso-badge.grave {
    background: #f8e5e7;
    color: #7d2b1f;
}
.dl-atraso-tabla .atraso-badge i { font-size: 9px; }

.dl-modal-foot {
    padding: 12px 20px; border-top: 1px solid #dfe5ea;
    background: #f8f9fa;
    display: flex; justify-content: flex-end; gap: 8px;
}
.dl-modal-foot .btn {
    padding: 8px 18px; border-radius: 6px;
    font-size: 11.5px; font-weight: 700;
    cursor: pointer; border: none;
    font-family: inherit;
}
.dl-modal-foot .btn-secondary {
    background: #eef2f6; color: #526b82;
    border: 1px solid #dfe5ea;
}
.dl-modal-foot .btn-secondary:hover { background: #dfe5ea; }
</style>

<div class="dl-tabs">
    <?php if ($puedeTab['mio']): ?>
        <a class="dl-tab <?= $tab === 'mio' ? 'on' : '' ?>" href="?tab=mio">
            <i class="fas fa-user"></i> Mi asistencia
        </a>
    <?php endif; ?>
    <?php if ($puedeTab['todos']): ?>
        <a class="dl-tab <?= $tab === 'todos' ? 'on' : '' ?>" href="?tab=todos">
            <i class="fas fa-users"></i> Todos los empleados
        </a>
    <?php endif; ?>
</div>

<div class="ui-card" style="margin-bottom:12px">
    <form method="get" class="dl-filter">
        <input type="hidden" name="tab" value="<?= h($tab) ?>">

        <div>
            <label>Desde</label>
            <input type="date" name="desde" value="<?= h($desde) ?>">
        </div>

        <div>
            <label>Hasta</label>
            <input type="date" name="hasta" value="<?= h($hasta) ?>">
        </div>

        <?php if ($tab === 'todos'): ?>
        <div style="flex:1;min-width:200px">
            <label>Buscar empleado</label>
            <input type="text" name="q" value="<?= h($q) ?>" placeholder="Cédula, nombre o apellido" style="width:100%">
        </div>
        <?php endif; ?>

        <button type="submit" class="ui-btn primary">
            <i class="fas fa-filter"></i> Aplicar
        </button>
        <a href="?" class="ui-btn secondary"><i class="fas fa-times"></i></a>
    </form>
</div>

<div class="ui-card">
    <h2 style="margin:0 0 10px;font-size:14px;color:#294c72">
        <?= date('d/m/Y', strtotime($desde)) ?> al <?= date('d/m/Y', strtotime($hasta)) ?>
    </h2>

    <div style="overflow-x:auto">
        <table class="ui-table dl-table">
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th style="text-align:center">Días<br>esperados</th>
                    <th style="text-align:center">Completos</th>
                    <th style="text-align:center">Atrasos</th>
                    <th style="text-align:center">Faltas</th>
                    <th style="text-align:center">Horas<br>trabajadas</th>
                    <th style="text-align:center">Exceso<br>jornada</th>
                    <th style="text-align:center">Cumplimiento</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$filas): ?>
                <tr>
                    <td colspan="8" style="text-align:center;padding:24px;color:#7b8895">
                        No hay información para el período seleccionado.
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($filas as $idx => $f):
                $u   = $f['usuario'];
                $pct = $f['pct'];
                $cls = $pct >= 90 ? 'ok' : ($pct >= 70 ? 'mid' : 'bad');
                $atrasos = (int)$f['atrasos'];
                $detalles = $f['detalles'];
                $json_detalles = htmlspecialchars(json_encode($detalles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
                $nombre_completo = trim($u['nombre'] . ' ' . $u['apellido']);
            ?>
                <tr>
                    <td>
                        <strong><?= h($nombre_completo) ?></strong><br>
                        <span style="color:#7b8895;font-size:10px"><?= h($u['cedula']) ?></span>
                    </td>
                    <td style="text-align:center"><?= (int)$f['esperados'] ?></td>
                    <td style="text-align:center"><?= (int)$f['completos'] ?></td>
                    <td style="text-align:center">
                        <?php if ($atrasos > 0): ?>
                            <button type="button"
                                    class="dl-atraso-link"
                                    data-detalles="<?= $json_detalles ?>"
                                    data-empleado="<?= h($nombre_completo) ?>"
                                    data-cedula="<?= h($u['cedula']) ?>"
                                    data-desde="<?= h($desde) ?>"
                                    data-hasta="<?= h($hasta) ?>"
                                    onclick="abrirModalAtrasos(this)">
                                <i class="fas fa-clock"></i> <?= $atrasos ?>
                            </button>
                        <?php else: ?>
                            <span class="dl-atraso-vacio">0</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:center"><?= (int)$f['faltas'] ?></td>
                    <td style="text-align:center"><?= h(rrhh_fmt_minutos((int)$f['trabajados'])) ?></td>
                    <td style="text-align:center"><?= h(rrhh_fmt_minutos((int)$f['extra'])) ?></td>
                    <td style="text-align:center">
                        <span class="dl-pct <?= $cls ?>"><?= (int)$pct ?>%</span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     MODAL DE ATRASOS
     ═══════════════════════════════════════════ -->
<div class="dl-modal-bg" id="dlModalAtrasos" onclick="if(event.target===this) cerrarModalAtrasos();">
    <div class="dl-modal">
        <div class="dl-modal-head">
            <div>
                <h3><i class="fas fa-clock"></i> Detalle de atrasos</h3>
                <div class="sub" id="dlModalSub">—</div>
            </div>
            <button type="button" class="dl-modal-close" onclick="cerrarModalAtrasos()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="dl-modal-body">
            <div class="dl-modal-summary">
                <div class="num" id="dlModalTotal">0</div>
                <div>
                    <div style="font-weight:800">atraso(s) en el período</div>
                    <div style="font-weight:500;opacity:.8;font-size:10.5px" id="dlModalRango">—</div>
                </div>
            </div>
            <table class="dl-atraso-tabla">
                <thead>
                    <tr>
                        <th style="width:140px">Fecha</th>
                        <th style="width:100px">Día</th>
                        <th style="width:110px">Entrada real</th>
                        <th style="width:110px">Esperada</th>
                        <th style="text-align:right">Atraso</th>
                    </tr>
                </thead>
                <tbody id="dlModalBody">
                    <!-- Se llena por JS -->
                </tbody>
            </table>
        </div>
        <div class="dl-modal-foot">
            <button type="button" class="btn btn-secondary" onclick="cerrarModalAtrasos()">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
    </div>
</div>

<script>
function abrirModalAtrasos(btn) {
    let detalles = [];
    try {
        detalles = JSON.parse(btn.dataset.detalles || '[]');
    } catch (e) {
        console.error('Error parseando detalles:', e);
        return;
    }

    const empleado = btn.dataset.empleado || '';
    const cedula   = btn.dataset.cedula || '';
    const desde    = btn.dataset.desde || '';
    const hasta    = btn.dataset.hasta || '';

    document.getElementById('dlModalSub').textContent = empleado + ' · Cédula ' + cedula;
    document.getElementById('dlModalTotal').textContent = detalles.length;
    document.getElementById('dlModalRango').textContent = 'Período: ' + formatearFecha(desde) + ' al ' + formatearFecha(hasta);

    const tbody = document.getElementById('dlModalBody');
    tbody.innerHTML = '';

    if (detalles.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:24px;color:#7b8895">Sin atrasos registrados en el período.</td></tr>';
    } else {
        detalles.sort((a, b) => a.fecha.localeCompare(b.fecha));

        detalles.forEach(d => {
            const tr = document.createElement('tr');
            const claseGrave = d.atraso_min >= 30 ? 'grave' : '';
            const iconoGrave = d.atraso_min >= 30 ? 'fa-triangle-exclamation' : 'fa-clock';

            tr.innerHTML =
                '<td><span class="fecha">' + formatearFecha(d.fecha) + '</span></td>' +
                '<td><span class="dia">' + esc(d.dia) + '</span></td>' +
                '<td><span class="hora hora-late">' + esc(d.entrada_real || '—') + '</span></td>' +
                '<td><span class="hora hora-ok">' + esc(d.entrada_prev || '—') + '</span></td>' +
                '<td style="text-align:right">' +
                    '<span class="atraso-badge ' + claseGrave + '">' +
                        '<i class="fas ' + iconoGrave + '"></i> ' +
                        formatearMinutos(d.atraso_min) +
                    '</span>' +
                '</td>';
            tbody.appendChild(tr);
        });
    }

    document.getElementById('dlModalAtrasos').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function cerrarModalAtrasos() {
    document.getElementById('dlModalAtrasos').classList.remove('show');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') cerrarModalAtrasos();
});

function formatearFecha(iso) {
    if (!iso) return '—';
    const [y, m, d] = String(iso).split('-');
    return d + '/' + m + '/' + y;
}

function formatearMinutos(min) {
    min = parseInt(min) || 0;
    if (min < 60) return min + ' min';
    const h = Math.floor(min / 60);
    const m = min % 60;
    return h + ' h' + (m > 0 ? ' ' + m + ' min' : '');
}

function esc(s) {
    return String(s ?? '').replace(/[&<>"']/g, function(m) {
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m];
    });
}
</script>

<?php rrhh_footer(); ?>