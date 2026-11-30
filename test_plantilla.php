<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config.php';

// FUNCIÓN SEGURA
function dividirMensajeSeguro($texto, $max = 160) {
    if (function_exists('limpiarTexto')) {
        $texto = limpiarTexto($texto);
    }
    if (mb_strlen($texto, 'UTF-8') <= $max) {
        return [$texto];
    }
    
    $partes = [];
    $longitud = mb_strlen($texto, 'UTF-8');
    $offset = 0;
    
    while ($offset < $longitud) {
        $corte = mb_substr($texto, $offset, $max, 'UTF-8');
        if ($offset + $max < $longitud) {
            $ultimo_espacio = mb_strrpos($corte, ' ', 0, 'UTF-8');
            if ($ultimo_espacio !== false && $ultimo_espacio > 0) {
                $corte = mb_substr($corte, 0, $ultimo_espacio, 'UTF-8');
            }
        }
        $partes[] = trim($corte);
        $offset += mb_strlen($corte, 'UTF-8') + 1;
    }
    return $partes;
}

$plantilla_default = 'Sr./Sra. {nombre}, le informamos que su trámite ha sido procesado con éxito.';
$plantilla = isset($_POST['plantilla']) ? trim($_POST['plantilla']) : $plantilla_default;

$original = $plantilla;
$normalizado = function_exists('limpiarTexto') ? limpiarTexto($original) : $original;
$long_orig = mb_strlen($original, 'UTF-8');
$long_norm = mb_strlen($normalizado, 'UTF-8');

// ¡AQUÍ ESTÁ EL CAMBIO! Usamos $partes_sms_debug en lugar de $partes
$partes_sms_debug = dividirMensajeSeguro($normalizado, 160);

$palabras_prohibidas = ['banco', 'bco', 'deuda', 'obligacion', 'solidario', 'edma', 'cobrosec'];
$tiene_prohibidas = false;
foreach ($palabras_prohibidas as $palabra) {
    if (stripos($normalizado, $palabra) !== false) {
        $tiene_prohibidas = true;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Test Plantilla - COBROSEC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="formatos.css">
    <style>
        .stats-bar{display:grid;grid-template-columns:repeat(4,1fr);gap:11px;margin-bottom:11px}
        .stat-item{background:#fff;padding:12px 14px;display:flex;align-items:center;gap:10px;border-radius:8px;border:1px solid #dfe5ea;box-shadow:0 1px 4px rgba(48,65,82,.03);position:relative;overflow:hidden}
        .stat-item::before{content:"";position:absolute;top:0;left:0;width:3px;height:100%;background:#526b82}
        .stat-icon{width:34px;height:34px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px;flex-shrink:0}
        .stat-icon.indigo{background:#eaf3fb;color:#0f6cbd}
        .stat-icon.green{background:#e6f4ec;color:#50715e}
        .stat-icon.amber{background:#fdf3e3;color:#c58b1a}
        .stat-icon.violet{background:#eaf3fb;color:#526b82}
        .stat-info .v{font-size:17px;font-weight:700;font-family:'Consolas',monospace;line-height:1;color:#173a5e}
        .stat-info .l{font-size:9px;color:#7b8895;text-transform:uppercase;font-weight:700;margin-top:3px;letter-spacing:.05em}
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:11px;padding-bottom:9px;border-bottom:1px solid #dfe5ea;gap:10px;flex-wrap:wrap}
        .card-head h3{margin:0;color:#465d73;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px;text-transform:uppercase;letter-spacing:.04em}
        .card-head h3 i{color:#526b82;font-size:11px}
        .field-textarea{width:100%;padding:11px;border:1px solid #d4dde5;border-radius:6px;font-size:11px;font-family:'Consolas',monospace;min-height:120px;resize:vertical;outline:none;line-height:1.6;color:#405469;background:#fff;transition:all .15s}
        .field-textarea:focus{border-color:#526b82;box-shadow:0 0 0 2px rgba(82,107,130,.12)}
        .comp-box{border-radius:7px;padding:12px 14px;margin-bottom:9px;font-family:'Consolas',monospace;font-size:11px;line-height:1.6;word-break:break-word}
        .comp-orig{background:#fdf3e3;border-left:3px solid #c58b1a}
        .comp-norm{background:#f2f9f4;border-left:3px solid #50715e}
        .comp-label{font-size:9.5px;text-transform:uppercase;font-weight:700;letter-spacing:.04em;margin-bottom:7px;display:flex;align-items:center;gap:5px;font-family:"Segoe UI",Arial,sans-serif}
        .comp-orig .comp-label{color:#8c6515}
        .comp-norm .comp-label{color:#50715e}
        .badges-row{display:flex;gap:5px;flex-wrap:wrap;margin-top:8px}
        .badge{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:5px;font-size:9.5px;font-weight:700;font-family:'Consolas',monospace}
        .badge-ok{background:#e6f4ec;color:#50715e}
        .badge-err{background:#fcf3f4;color:#a64d55}
        .badge-warn{background:#fdf3e3;color:#c58b1a}
        .parte-item{background:#fafbfc;padding:10px 12px;border-radius:6px;margin-bottom:6px;border-left:3px solid #526b82;font-size:10.5px;font-family:'Consolas',monospace;line-height:1.5;color:#405469}
        .parte-label{font-weight:700;color:#526b82;margin-right:7px;font-family:"Segoe UI",Arial,sans-serif;font-size:10.5px}
        .alerta-movistar{background:#fcf3f4;border:1px solid #f5c6cb;color:#a64d55;padding:12px;border-radius:6px;margin-bottom:15px;font-size:12px;display:flex;align-items:center;gap:10px}
    </style>
</head>
<body>
    <?php require_once 'menu.php'; ?>

    <div class="rrhh-shell" style="padding-top:16px;padding-left:24px;padding-right:24px;max-width:1200px">
        <div class="rrhh-page-title">
            <div class="rrhh-page-icon"><i class="fas fa-font"></i></div>
            <div>
                <h1>Test de Plantilla</h1>
                <p>Analiza cómo se normaliza y divide tu mensaje antes de enviarlo</p>
            </div>
        </div>

        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-icon amber"><i class="fas fa-text-width"></i></div>
                <div class="stat-info"><div class="v"><?= $long_orig ?></div><div class="l">Chars original</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon green"><i class="fas fa-check"></i></div>
                <div class="stat-info"><div class="v"><?= $long_norm ?></div><div class="l">Chars normalizado</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon indigo"><i class="fas fa-sms"></i></div>
                <!-- Cambiado aquí también -->
                <div class="stat-info"><div class="v"><?= count($partes_sms_debug) ?></div><div class="l">SMS necesarios</div></div>
            </div>
            <div class="stat-item">
                <div class="stat-icon violet"><i class="fas fa-percentage"></i></div>
                <div class="stat-info"><div class="v"><?= $long_orig > 0 ? round(($long_norm / $long_orig) * 100) : 0 ?>%</div><div class="l">Ratio</div></div>
            </div>
        </div>

        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-edit"></i> Plantilla a analizar</h3>
            </div>
            <form method="POST">
                <div class="rrui-field" style="margin-bottom:11px">
                    <textarea name="plantilla" class="field-textarea" placeholder="Escribe tu mensaje aquí..."><?= htmlspecialchars($plantilla) ?></textarea>
                </div>
                <button type="submit" class="ui-btn primary"><i class="fas fa-search"></i> Analizar plantilla</button>
            </form>
        </div>

        <?php if ($tiene_prohibidas && $plantilla !== $plantilla_default): ?>
        <div class="alerta-movistar">
            <i class="fas fa-exclamation-triangle" style="font-size:20px;"></i>
            <div>
                <strong>¡Cuidado! Posible filtro de Movistar detectado.</strong><br>
                Tu plantilla contiene palabras sensibles (banco, deuda, edma, cobrosec, etc). Movistar podría bloquear el envío.
            </div>
        </div>
        <?php endif; ?>

        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-code-compare"></i> Comparativa</h3>
            </div>

            <div class="comp-box comp-orig">
                <div class="comp-label"><i class="fas fa-exclamation-triangle"></i> ORIGINAL (con tildes)</div>
                <?= htmlspecialchars($original) ?>
                <div class="badges-row">
                    <span class="badge <?= $long_orig > 160 ? 'badge-err' : 'badge-ok' ?>"><?= $long_orig ?> chars</span>
                </div>
            </div>

            <div class="comp-box comp-norm">
                <div class="comp-label"><i class="fas fa-check-circle"></i> NORMALIZADO (como se enviará)</div>
                <?= htmlspecialchars($normalizado) ?>
                <div class="badges-row">
                    <span class="badge <?= $long_norm > 160 ? 'badge-err' : 'badge-ok' ?>"><?= $long_norm ?> chars</span>
                    <!-- Cambiado aquí también -->
                    <?php if (count($partes_sms_debug) > 1): ?>
                        <span class="badge badge-warn"><?= count($partes_sms_debug) ?> SMS</span>
                    <?php else: ?>
                        <span class="badge badge-ok">1 solo SMS</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Cambiado aquí también -->
        <?php if (count($partes_sms_debug) > 1): ?>
        <div class="ui-card">
            <div class="card-head">
                <h3><i class="fas fa-layer-group"></i> División en <?= count($partes_sms_debug) ?> SMS</h3>
            </div>
            <?php foreach ($partes_sms_debug as $i => $parte): ?>
                <div class="parte-item">
                    <span class="parte-label">Parte <?= $i + 1 ?>:</span>
                    <?= htmlspecialchars($parte) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <a href="index.php" class="ui-btn" style="margin-top:11px; display:inline-block; text-decoration:none;"><i class="fas fa-arrow-left"></i> Volver al Panel</a>
    </div>
</body>
</html>