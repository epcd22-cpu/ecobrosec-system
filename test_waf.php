<?php
header('Content-Type: text/plain; charset=utf-8');

$urls = [
    'simple'         => 'https://collar-legitimate-impaired-agriculture.trycloudflare.com/',
    'con_params'     => 'https://collar-legitimate-impaired-agriculture.trycloudflare.com/sendsms?username=api_user&password=Cobros*001&phonenumber=0000000000&message=x&port=1&report=JSON&timeout=0',
    'solo_username'  => 'https://collar-legitimate-impaired-agriculture.trycloudflare.com/sendsms?username=test&port=1',
    'solo_password'  => 'https://collar-legitimate-impaired-agriculture.trycloudflare.com/sendsms?password=test&port=1',
];

foreach ($urls as $nombre => $url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $tiempo = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
    curl_close($ch);
    
    echo "=== $nombre ===\n";
    echo "HTTP: $httpCode | Tiempo: {$tiempo}s\n";
    echo "Respuesta: " . substr($response, 0, 150) . "\n\n";
}