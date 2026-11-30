<?php
// config/database.php
// Conexión a la base de datos - VERSIÓN CORREGIDA

// ============================================================
// FALLBACK de credenciales — solo se usan si mail_config.php
// no las definió antes. Si ya están definidas, se respetan.
// ============================================================
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'cobrosec_db');
if (!defined('DB_USER')) define('DB_USER', 'cobrosec_admin');
if (!defined('DB_PASS')) define('DB_PASS', 'Cobros*001');

class Database {
    private static $instance = null;
    private $pdo;
    private $error = null;

    private function __construct() {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            throw new Exception('Error de conexión: ' . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        if ($this->pdo === null) {
            throw new Exception('Error de conexión: ' . $this->error);
        }
        return $this->pdo;
    }

    public function getCuentasActivas() {
        try {
            $stmt = $this->pdo->query("
                SELECT id, email, nombre_mostrar, password, tipo, limite_diario, enviados_hoy
                FROM cuentas_correo
                WHERE activo = 1 AND enviados_hoy < limite_diario
                ORDER BY id
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getTodasCuentas() {
        try {
            $stmt = $this->pdo->query("
                SELECT id, email, nombre_mostrar, tipo, limite_diario, enviados_hoy, activo
                FROM cuentas_correo
                ORDER BY id
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function incrementarEnvio($cuenta_id) {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE cuentas_correo
                SET enviados_hoy = enviados_hoy + 1,
                    ultimo_envio = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$cuenta_id]);
        } catch (PDOException $e) {
            // Ignorar
        }
    }
}
?>