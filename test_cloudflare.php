<?php
header('Content-Type: text/plain; charset=utf-8');

$urls = [
    'GW1_con_puerto'    => 'https://adjustments-heated-players-informative.trycloudflare.com:443',
    'GW1_sin_puerto'    => 'https://adjustments-heated-players-informative.trycloudflare.com',
    'GW2_con_puerto'    => 'https://fairly-nor-status-loc.trycloudflare.com:443',
    'GW2_sin_puerto'    => 'https://fairly-nor-status-loc.trycloudflare.com',
];

foreach ($urls as $nombre => $url) {
    echo "=== $nombre ===\n";
    echo "URL: $url\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $tiempo = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
    curl_close($ch);
    
    echo "HTTP: $httpCode | Tiempo: {$tiempo}s\n";
    echo "Error: " . ($error ?: '(ninguno)') . "\n";
    echo "Respuesta (primeros 100 chars): " . substr($response, 0, 100) . "\n\n";
}