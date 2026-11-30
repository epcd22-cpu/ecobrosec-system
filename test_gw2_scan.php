<?php
header('Content-Type: text/plain; charset=utf-8');

require_once 'config.php';

echo "=== TEST GW2 DETALLADO ===\n\n";

// Prueba 1: GW2 con Host gw2.cobrosec.ec (como lo hace el módulo)
echo "### PRUEBA 1: GW2 con Host gw2.cobrosec.ec ###\n";
$url = "http://gw2.cobrosec.ec:80/sendsms?username=" . urlencode('smsedmauser') .
       "&password=" . urlencode('Edm@2o24') .
       "&phonenumber=0000000000&message=x&port=6&report=JSON&timeout=0";

echo "URL: $url\n\n";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_HEADER         => true,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

echo "HTTP: $code\n";
echo "HEADERS:\n" . substr($resp, 0, $header_size) . "\n";
echo "BODY:\n" . substr($resp, $header_size) . "\n";
echo "\n" . str_repeat('=', 70) . "\n\n";

// Prueba 2: GW2 con Host = 192.168.5.203
echo "### PRUEBA 2: GW2 con Host = 192.168.5.203 ###\n";
$url = "http://gw2.cobrosec.ec:80/sendsms?username=" . urlencode('smsedmauser') .
       "&password=" . urlencode('Edm@2o24') .
       "&phonenumber=0000000000&message=x&port=6&report=JSON&timeout=0";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_HEADER         => true,
    CURLOPT_HTTPHEADER     => ['Host: 192.168.5.203'],
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

echo "HTTP: $code\n";
echo "HEADERS:\n" . substr($resp, 0, $header_size) . "\n";
echo "BODY:\n" . substr($resp, $header_size) . "\n";
echo "\n" . str_repeat('=', 70) . "\n\n";

// Prueba 3: GW1 con Host gw1.cobrosec.ec (control)
echo "### PRUEBA 3: GW1 con Host gw1.cobrosec.ec (control) ###\n";
$url = "http://gw1.cobrosec.ec:80/sendsms?username=" . urlencode('api_user') .
       "&password=" . urlencode('Cobros*001') .
       "&phonenumber=0000000000&message=x&port=6&report=JSON&timeout=0";

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_HEADER         => true,
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
curl_close($ch);

echo "HTTP: $code\n";
echo "HEADERS:\n" . substr($resp, 0, $header_size) . "\n";
echo "BODY:\n" . substr($resp, $header_size) . "\n";