<?php
// cron_colas.php - Se ejecuta desde cPanel cada minuto
require_once 'config.php';

// Tiempo máximo de ejecución para que no colapse
@set_time_limit(60);

$pdo = getDB();

// Buscar campañas que estén pendientes o ejecutando
$stmt = $pdo->query("SELECT id FROM campanas WHERE estado IN ('en_cola', 'ejecutando') ORDER BY id ASC LIMIT 5");
$campanas = $stmt->fetchAll();

if (empty($campanas)) {
    echo "No hay colas pendientes.\n";
    exit;
}

foreach ($campanas as $c) {
    // Llamamos al worker internamente para que procese 10 SMS de esa campaña
    $url = "https://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/worker_cola.php?campana_id=" . $c['id'] . "&lote=10&cron=1";
    
    // Usamos cURL para hacer la llamada
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Por si el certificado falla
    curl_setopt($ch, CURLOPT_TIMEOUT, 50);
    $response = curl_exec($ch);
    curl_close($ch);
    
    echo "Campaña #{$c['id']}: " . $response . "\n";
}
?>