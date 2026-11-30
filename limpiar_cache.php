<?php
// Script de diagnóstico v2 — excluye ->fetch( de PDO
// ⚠️  BORRAR después de usar

$base = __DIR__;
$dirs = [
    $base,
    $base . '/../modules/RRHH1',
    $base . '/../correo/public',
];

$resultados = [];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    foreach (glob($dir . '/*.php') as $file) {
        $contenido = @file_get_contents($file);
        if ($contenido === false) continue;

        // Solo buscar fetch() de JS (no ->fetch() de PDO, no $x->fetch)
        $n_fetch = preg_match_all('/(?<!->)\bfetch\s*\(/', $contenido);
        if ($n_fetch === 0) continue;

        // Buscar fetch dentro de <script>
        $es_backend = strpos($contenido, '<script') === false;

        $tiene_ajax_wrapper = strpos($contenido, 'apiJSON(') !== false
                            || strpos($contenido, 'apiFetch(') !== false;
        $tiene_api_js      = strpos($contenido, 'assets/js/api.js') !== false;

        $resultados[] = [
            'archivo'    => str_replace($base . '/', '', $file),
            'n_fetch'    => $n_fetch,
            'es_backend' => $es_backend,
            'ya_wrapper' => $tiene_ajax_wrapper,
            'tiene_js'   => $tiene_api_js,
        ];
    }
}

usort($resultados, fn($a, $b) => $b['n_fetch'] <=> $a['n_fetch']);

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html><head><title>Diagnóstico AJAX v2</title>
<style>
body{font-family:Segoe UI,Arial;padding:20px;background:#f5f7f9}
table{border-collapse:collapse;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.05);border-radius:8px;overflow:hidden;width:100%}
th,td{padding:8px 14px;text-align:left;font-size:13px;border-bottom:1px solid #e8edf2}
th{background:#526b82;color:#fff;text-transform:uppercase;font-size:11px;letter-spacing:.05em}
tr:hover td{background:#f8fbfd}
.ok{color:#50715e;font-weight:700}
.err{color:#a64d55;font-weight:700}
.warn{color:#c58b1a;font-weight:700}
.muted{color:#94a0af}
h1{color:#294c72;font-size:20px;margin-bottom:6px}
code{background:#eef2f6;padding:2px 6px;border-radius:4px;font-family:Consolas,monospace;font-size:12px}
</style></head><body>

<h1>🔍 Diagnóstico v2 — Solo fetch() de JavaScript</h1>
<p>Excluye <code>->fetch(</code> de PDO. Total: <strong><?= count($resultados) ?></strong> archivos</p>

<table>
<thead><tr>
    <th>Archivo</th>
    <th># fetch JS</th>
    <th>Tipo</th>
    <th>¿apiJSON?</th>
    <th>¿api.js?</th>
    <th>Estado</th>
</tr></thead>
<tbody>
<?php foreach ($resultados as $r):
    $listo = $r['ya_wrapper'] && $r['tiene_js'];
    $tipo  = $r['es_backend'] ? '🔧 Backend' : '📄 Frontend';
    $estado = $listo ? 'ok' : 'err';
    $texto  = $listo ? '✅ Listo' : ($r['es_backend'] ? '⚠️ Revisar' : '🔴 Pendiente');
?>
<tr>
    <td><code><?= htmlspecialchars($r['archivo']) ?></code></td>
    <td><?= $r['n_fetch'] ?></td>
    <td><?= $tipo ?></td>
    <td class="<?= $r['ya_wrapper'] ? 'ok' : 'muted' ?>"><?= $r['ya_wrapper'] ? 'Sí' : 'No' ?></td>
    <td class="<?= $r['tiene_js'] ? 'ok' : 'muted' ?>"><?= $r['tiene_js'] ? 'Sí' : 'No' ?></td>
    <td class="<?= $estado ?>"><?= $texto ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<p style="margin-top:20px;color:#a64d55">
    ⚠️ <strong>BORRAR ESTE ARCHIVO</strong>: <code>_diagnostico_ajax.php</code>
</p>

</body></html>