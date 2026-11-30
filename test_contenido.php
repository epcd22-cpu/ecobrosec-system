<?php
require_once 'config.php';

$numero = isset($_GET['numero']) ? preg_replace('/[^0-9]/', '', $_GET['numero']) : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test Contenido - COBROSEC</title>
    <style>
        body { font-family: Arial; background: #eef3fc; padding: 24px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 16px; }
        h1 { color: #1a2a4a; }
        input { padding: 12px; width: 300px; border: 2px solid #dce5f5; border-radius: 8px; }
        .btn { padding: 12px 24px; background: #22c55e; color: white; border: none; border-radius: 30px; font-weight: 600; cursor: pointer; }
        .variante { padding: 16px; margin: 12px 0; border-radius: 12px; border-left: 4px solid #ccc; background: #f8fbff; }
        .variante.ok { border-color: #22c55e; background: #d1fae5; }
        .variante.fail { border-color: #ef4444; background: #fef2f2; }
        pre { background: #1a1a2e; color: #e2e8f0; padding: 12px; border-radius: 8px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test de Contenido</h1>
        <p>Se enviarán 5 variantes al mismo número. <strong>Espera 30s entre cada una y confirma cuáles llegan.</strong></p>
        
        <form method="GET">
            <input type="text" name="numero" placeholder="Tu número" value="<?= htmlspecialchars($numero) ?>" required>
            <button class="btn" type="submit">Enviar 5 variantes</button>
        </form>
        
        <?php if ($numero): 
            $variantes = [
                'A) Ultra corto (control)' => 'PRUEBA',
                'B) Con nombre COBROSEC' => 'COBROSEC le informa',
                'C) Con número de contacto' => 'COBROSEC: llame al 0987654321',
                'D) Sin palabras financieras' => 'Tiene una novedad. Llame al 0987654321',
                'E) TU MENSAJE REAL' => 'EDMA - BCO Solidario le solicita comunicar a la Sra. Maria Jose con el ejecutivo Juan Perez al 0987654321. Gracias.',
            ];
            
            foreach ($variantes as $nombre => $msg) {
                if ($nombre !== 'A) Ultra corto (control)') {
                    echo '<p style="color:#f59e0b; padding: 8px; background: #fef3c7; border-radius: 8px;"><strong>⏱️ Esperando 30 segundos... revisa tu celular AHORA</strong></p>';
                    flush();
                    sleep(30);
                }
                
                $r = enviarSMS($numero, $msg);
                $clase = $r['success'] ? 'ok' : 'fail';
                $icono = $r['success'] ? '✅' : '❌';
        ?>
            <div class="variante <?= $clase ?>">
                <strong><?= $icono ?> <?= htmlspecialchars($nombre) ?></strong>
                <p style="margin: 8px 0; font-family: monospace; font-size: 13px;"><?= htmlspecialchars($msg) ?></p>
                <small>Puerto: P<?= $r['puerto'] ?> | Respuesta: <?= htmlspecialchars($r['response']) ?></small>
                <details><summary>Ver RAW</summary><pre><?= htmlspecialchars($r['raw']) ?></pre></details>
            </div>
        <?php } ?>
        
        <div style="background: #fef3c7; padding: 20px; border-radius: 12px; margin-top: 24px;">
            <strong>📱 AHORA CUÉNTAME:</strong>
            <ol>
                <li>¿Qué variantes llegaron? (A, B, C, D, E)</li>
                <li>¿Cuáles NO llegaron?</li>
            </ol>
            <p style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #f59e0b;">
                Si <strong>solo E no llega</strong> → es filtro de contenido → <strong>hay que reformular el mensaje o registrar Sender ID con MOVISTAR</strong>
            </p>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>