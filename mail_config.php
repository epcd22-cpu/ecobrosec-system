<?php
// config/mail_config.php
// Configuración de base de datos y SMTP
// Fix: constantes protegidas para evitar "already defined"

// ============================================================
// 1. CONFIGURACIÓN DE BASE DE DATOS
// ============================================================
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'cobrosec_db');
if (!defined('DB_USER')) define('DB_USER', 'cobrosec_admin');
if (!defined('DB_PASS')) define('DB_PASS', 'Cobros*001');

// ============================================================
// 2. CONFIGURACIÓN SMTP - GMAIL
// ============================================================
if (!defined('SMTP_HOST'))       define('SMTP_HOST', 'smtp.gmail.com');
if (!defined('SMTP_PORT'))       define('SMTP_PORT', 587);
if (!defined('SMTP_ENCRYPTION')) define('SMTP_ENCRYPTION', 'tls');
if (!defined('SMTP_AUTH'))       define('SMTP_AUTH', true);

// ============================================================
// 3. CREDENCIALES POR DEFECTO (FALLBACK)
// ============================================================
if (!defined('SMTP_USERNAME'))   define('SMTP_USERNAME', 'soporte@cobrosec.ec');
if (!defined('SMTP_PASSWORD'))   define('SMTP_PASSWORD', 'soporte*001');
if (!defined('SMTP_FROM_EMAIL')) define('SMTP_FROM_EMAIL', 'soporte@cobrosec.ec');
if (!defined('SMTP_FROM_NAME'))  define('SMTP_FROM_NAME', 'COBROSEC - Soporte');

// ============================================================
// 4. INCLUIR DATABASE.PHP (solo si no se cargó antes)
// ============================================================
require_once __DIR__ . '/database.php';
?>