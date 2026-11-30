#!/usr/bin/env php
<?php
require_once __DIR__ . '/../src/MailSender.php';

// Configuración para ejecución automática
$tipo = $argv[1] ?? null; // Opcional: 'titular' o 'familiar'
$limite = $argv[2] ?? 100; // Límite de correos por ejecución

try {
    $sender = new MailSender();
    $resultado = $sender->ejecutarEnvio($tipo, null, $limite);
    
    echo date('Y-m-d H:i:s') . " - ";
    if ($resultado['success']) {
        echo "Éxito: " . $resultado['enviados'] . " enviados, " . 
             $resultado['errores'] . " errores, " . 
             $resultado['invalidos'] . " inválidos\n";
    } else {
        echo "Error: " . $resultado['message'] . "\n";
    }
} catch (Exception $e) {
    echo date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n";
}
?>