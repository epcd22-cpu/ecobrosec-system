<?php
// ==================================================
// MOCKUP de puertos.php - SOLO VISTA PREVIA
// NO GUARDA NADA - NO TOCA LA BD
// Layout: 3 bloques en fila (12 / 12 / 16)
// Numeración: fila 1 abajo · cada fila de derecha a izquierda
// ==================================================
require_once 'config.php';
require_once 'menu.php';

// Traer los puertos reales de la BD (solo lectura)
$puertos_db = [];
try {
    $pdo_mock = getDB();
    $stmt = $pdo_mock->query("SELECT * FROM puertos_config ORDER BY puerto ASC");
    foreach ($stmt->fetchAll() as $r) {
        $puertos_db[(int)$r['puerto']] = $r;
    }
} catch (Exception $e) {
    // Sin datos, mostramos vacíos
}

// Helper: puerto real del OpenVox
function mock_puerto_real($p) {
    $n = (int)$p;
    if ($n <= 0) return $p;
    $modulo = (int)ceil($n / 4);
    return $modulo . '.' . $n;
}

// Distribución de bloques
$bloques = [
    ['n' => 1, 'inicio' => 1,  'fin' => 12, 'filas' => 3, 'cols' => 4, 'titulo' => 'Bloque 1'],
    ['n' => 2, 'inicio' => 13, 'fin' => 24, 'filas' => 3, 'cols' => 4, 'titulo' => 'Bloque 2'],
    ['n' => 3, 'inicio' => 25, 'fin' => 40, 'filas' => 4, 'cols' => 4, 'titulo' => 'Bloque 3'],
];

// Stats
$total_conocidos = count($puertos_db);
$total_listos    = 0;
$total_activos   = 0;
$total_sin_sim   = 0;
foreach ($puertos_db as $p) {
    if (($p['estado'] ?? '') === 'listo') $total_listos++;
    if (($p['estado'] ?? '') === 'sin_sim') $total_sin_sim++;
    if (($p['activo'] ?? 0) == 1) $total_activos++;
}

/**
 * Genera el orden INVERTIDO de los API dentro de un bloque:
 * - Fila 1 va abajo, última fila arriba
 * - Cada fila va de mayor a menor (derecha a izquierda)
 *
 * Ejemplo con inicio=1, fin=12, cols=4:
 *   [12,11,10,9,  8,7,6,5,  4,3,2,1]
 */
function mock_orden_invertido($inicio, $fin, $cols) {
    $api_ordenados = [];
    $fila_alta = $fin;
    while ($fila_alta >= $inicio) {
        $fila_baja = max($inicio, $fila_alta - $cols + 1);
        
        // Recorrer de mayor a menor
        for ($api = $fila_alta; $api >= $fila_baja; $api--) {
            $api_ordenados[] = $api;
        }
        $fila_alta = $fila_baja - 1;
    }
    return $api_ordenados;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mockup Puertos - COBROSEC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --azul: #0D2F61; --azul-dark: #081F43; --azul-light: #123B70;
            --dorado: #BD8823; --dorado-dark: #A6761D;
            --fondo: #EDF2F8; --slate: #637083; --ink: #17243A;
            --line: #D9E3F0;
            --success: #1A7A4A; --success-bg: #E8F5EE;
            --danger: #9F3E4A; --danger-bg: #FFF3F4;
            --warning: #B45309; --warning-bg: #FEF3E2;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; background: var(--fondo); color: var(--ink); -webkit-font-smoothing: antialiased; }

        .wrapper { padding: 24px; max-width: 1800px; margin: 0 auto; }

        .page-bar { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 18px; flex-wrap: wrap; }
        .page-bar-left { display: flex; align-items: center; gap: 12px; }
        .page-icon { width: 46px; height: 46px; border-radius: 12px; background: linear-gradient(135deg, var(--azul-light), var(--azul-dark)); display: flex; align-items: center; justify-content: center; color: white; font-size: 19px; box-shadow: 0 6px 16px rgba(13, 47, 97, 0.18); }
        .page-title { font-size: 20px; font-weight: 700; color: var(--azul); letter-spacing: -0.02em; line-height: 1.2; }
        .page-subtitle { font-size: 12.5px; color: var(--slate); margin-top: 3px; font-weight: 500; }

        .badge-mock {
            background: linear-gradient(135deg, var(--dorado), var(--dorado-dark));
            color: #fff; padding: 6px 14px; border-radius: 20px;
            font-weight: 700; font-size: 11px; letter-spacing: 0.05em;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(189, 136, 35, 0.3);
        }

        .stats-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
        .stat-item { background: #fff; padding: 16px 18px; border-radius: 12px; border: 1px solid rgba(13,47,97,0.06); box-shadow: 0 2px 12px rgba(13,47,97,0.04); display: flex; align-items: center; gap: 12px; position: relative; overflow: hidden; }
        .stat-item::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--azul); }
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; }
        .stat-icon.slate { background: rgba(13,47,97,0.08); color: var(--azul); }
        .stat-icon.green { background: var(--success-bg); color: var(--success); }
        .stat-icon.amber { background: var(--warning-bg); color: var(--warning); }
        .stat-icon.red   { background: var(--danger-bg); color: var(--danger); }
        .stat-info .v { font-size: 20px; font-weight: 800; font-family: 'JetBrains Mono', monospace; color: var(--azul); line-height: 1; }
        .stat-info .l { font-size: 10px; color: var(--slate); text-transform: uppercase; letter-spacing: 0.06em; font-weight: 700; margin-top: 4px; }

        .bloques-fila {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        .bloque {
            background: #fff;
            border-radius: 14px;
            border: 1px solid rgba(13, 47, 97, 0.08);
            box-shadow: 0 2px 12px rgba(13, 47, 97, 0.04);
            overflow: hidden;
            flex-shrink: 0;
        }
        .bloque-header {
            padding: 12px 16px;
            background: linear-gradient(135deg, var(--azul-light), var(--azul-dark));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .bloque-header .titulo {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .bloque-header .titulo i { color: var(--dorado); font-size: 13px; }
        .bloque-header .subtitulo {
            font-size: 10.5px;
            opacity: 0.85;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
        }

        .bloque-body { padding: 14px; }

        .grid-puertos { display: grid; gap: 8px; }
        .grid-puertos.cols-4 { grid-template-columns: repeat(4, 110px); }
        .grid-puertos.cols-3 { grid-template-columns: repeat(3, 110px); }

        .p-celda {
            background: #fff;
            border: 1.5px solid var(--line);
            border-radius: 8px;
            padding: 8px 9px;
            cursor: pointer;
            transition: all 0.15s;
            position: relative;
            overflow: hidden;
            user-select: none;
        }
        .p-celda::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: var(--line);
        }
        .p-celda.estado-listo::before        { background: var(--success); }
        .p-celda.estado-sin_sim::before      { background: var(--danger); }
        .p-celda.estado-desconocido::before  { background: var(--dorado); }
        .p-celda.estado-vacio::before        { background: #CBD5E1; }

        .p-celda:hover { border-color: var(--azul); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(13,47,97,0.08); }

        .p-celda.selected {
            border-color: var(--azul);
            background: linear-gradient(135deg, rgba(13,47,97,0.06), rgba(189,136,35,0.04));
            box-shadow: 0 0 0 2px rgba(13,47,97,0.15);
        }
        .p-celda.selected::before { background: var(--azul); width: 4px; }

        .p-celda-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .p-celda-top .api {
            font-size: 10px;
            font-weight: 800;
            color: var(--azul);
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: -0.02em;
        }
        .p-celda-top .check {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            border: 1.5px solid var(--line);
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
            color: transparent;
            transition: all 0.15s;
            flex-shrink: 0;
        }
        .p-celda.selected .check {
            background: var(--azul);
            border-color: var(--azul);
            color: #fff;
        }

        .p-celda-puerto {
            font-size: 13.5px;
            font-weight: 800;
            color: var(--azul);
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: -0.02em;
            line-height: 1;
            margin-bottom: 5px;
        }
        .p-celda-puerto.vacio { color: #94A0AF; font-weight: 600; }

        .p-celda-estado {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 8.5px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-family: 'JetBrains Mono', monospace;
        }
        .p-celda-estado .dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
        .p-celda-estado.listo       { background: var(--success-bg); color: var(--success); }
        .p-celda-estado.sin_sim     { background: var(--danger-bg);  color: var(--danger); }
        .p-celda-estado.desconocido { background: var(--warning-bg); color: var(--warning); }
        .p-celda-estado.vacio       { background: #F1F5F9; color: #94A0AF; }

        .sticky-footer {
            position: sticky;
            bottom: 16px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(13,47,97,0.08);
            border-radius: 14px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
            box-shadow: 0 8px 24px rgba(13,47,97,0.1);
            flex-wrap: wrap;
        }
        .footer-left { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #30435B; font-weight: 600; }
        .footer-badge {
            background: linear-gradient(135deg, var(--azul), var(--dorado));
            color: #fff;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
        }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 16px; border-radius: 8px;
            font-weight: 700; border: none; cursor: pointer;
            font-size: 12.5px; font-family: 'Inter', sans-serif;
            transition: all 0.15s;
        }
        .btn-slate { background: var(--fondo); color: #30435B; border: 1.5px solid var(--line); }
        .btn-slate:hover { background: rgba(13,47,97,0.08); color: var(--azul); }
        .btn-emerald {
            background: linear-gradient(135deg, var(--azul-light), var(--azul));
            color: #fff;
            box-shadow: 0 4px 12px rgba(13,47,97,0.22);
        }
        .btn-emerald:hover { transform: translateY(-1px); }

        .aviso-mockup {
            background: linear-gradient(135deg, #FEF3E2, #FDE7C4);
            border: 1.5px solid var(--dorado);
            color: var(--dorado-dark);
            padding: 12px 18px;
            border-radius: 12px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 700;
        }

        @media (max-width: 1024px) {
            .wrapper { padding: 76px 16px 20px; }
            .stats-bar { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 1500px) {
            .bloques-fila { justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="wrapper">

        <div class="aviso-mockup">
            <i class="fas fa-eye"></i>
            <span>MOCKUP DE VISTA PREVIA · Solo visualización · No guarda cambios · <b>Numeración invertida</b></span>
        </div>

        <div class="page-bar">
            <div class="page-bar-left">
                <div class="page-icon"><i class="fas fa-broadcast-tower"></i></div>
                <div>
                    <div class="page-title">Puertos GSM · Vista Previa</div>
                    <div class="page-subtitle">Layout de 3 bloques en fila (12 · 12 · 16)</div>
                </div>
            </div>
            <span class="badge-mock"><i class="fas fa-flask"></i> MOCKUP</span>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon slate"><i class="fas fa-microchip"></i></div>
                <div class="stat-info"><div class="v"><?= $total_conocidos ?></div><div class="l">Conocidos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info"><div class="v"><?= $total_listos ?></div><div class="l">Listos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-bolt"></i></div>
                <div class="stat-info"><div class="v"><?= $total_activos ?></div><div class="l">Activos</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon red"><i class="fas fa-ban"></i></div>
                <div class="stat-info"><div class="v"><?= $total_sin_sim ?></div><div class="l">Sin SIM</div></div>
            </div>
        </div>

        <div class="bloques-fila">
            <?php foreach ($bloques as $b): 
                $api_ordenados = mock_orden_invertido($b['inicio'], $b['fin'], $b['cols']);
            ?>
                <div class="bloque">
                    <div class="bloque-header">
                        <div class="titulo">
                            <i class="fas fa-layer-group"></i>
                            <?= $b['titulo'] ?>
                        </div>
                        <div class="subtitulo">
                            <?= $b['filas'] ?>×<?= $b['cols'] ?> · API <?= $b['inicio'] ?>-<?= $b['fin'] ?>
                        </div>
                    </div>

                    <div class="bloque-body">
                        <div class="grid-puertos cols-<?= $b['cols'] ?>">
                            <?php foreach ($api_ordenados as $api):
                                $p = $puertos_db[$api] ?? null;
                                $estado = $p['estado'] ?? 'vacio';
                                $activo = $p && ($p['activo'] ?? 0) == 1;
                                $puerto_real = mock_puerto_real($api);
                                
                                if ($p) {
                                    $estado_texto = $estado === 'listo' ? 'LISTO' : ($estado === 'sin_sim' ? 'SIN SIM' : 'N/A');
                                } else {
                                    $estado_texto = 'NO ESCANEADO';
                                }
                            ?>
                                <div class="p-celda estado-<?= $estado ?> <?= $activo ? 'selected' : '' ?>"
                                     data-api="<?= $api ?>">
                                    <div class="p-celda-top">
                                        <span class="api">API <?= $api ?></span>
                                        <span class="check"><i class="fas fa-check"></i></span>
                                    </div>
                                    <div class="p-celda-puerto <?= !$p ? 'vacio' : '' ?>">
                                        <?= $puerto_real ?>
                                    </div>
                                    <span class="p-celda-estado <?= $estado ?>">
                                        <span class="dot"></span>
                                        <?= $estado_texto ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="sticky-footer">
            <div class="footer-left">
                <span class="footer-badge"><?= $total_activos ?></span>
                <span>puerto(s) activo(s) para envío</span>
            </div>
            <div style="display:flex; gap:8px;">
                <button class="btn btn-slate" onclick="location.reload()"><i class="fas fa-sync-alt"></i> Refrescar</button>
                <button class="btn btn-emerald" onclick="alert('Esto es solo un mockup. No guarda nada.')"><i class="fas fa-save"></i> Guardar</button>
            </div>
        </div>

    </div>

    <script>
        document.querySelectorAll('.p-celda').forEach(celda => {
            celda.addEventListener('click', () => {
                celda.classList.toggle('selected');
                const n = document.querySelectorAll('.p-celda.selected').length;
                document.querySelector('.footer-badge').textContent = n;
            });
        });
    </script>
</body>
</html>