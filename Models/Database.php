<?php
namespace Models;

use PDO;
use PDOException;

/**
 * Modelo base para conexión a la base de datos
 */
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $host = getenv('DB_HOST') ?: 'localhost';
            $db = getenv('DB_NAME') ?: 'proyecto';
            $user = getenv('DB_USER') ?: 'root';
            $pass = getenv('DB_PASS') ?: '';
            $charset = getenv('DB_CHARSET') ?: 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->pdo = new PDO($dsn, $user, $pass, $options);
            $this->pdo->exec("SET NAMES '$charset'");
        } catch (PDOException $e) {
            error_log("Error de conexión a BD: " . $e->getMessage());
            if (getenv('APP_DEBUG') === 'true') {
                die("Conexión fallida: " . $e->getMessage());
            } else {
                die("Error de conexión a la base de datos.");
            }
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }

    // Prevenir clonación
    private function __clone() {}
    
    // Prevenir deserialización
    public function __wakeup() {
        throw new \Exception("Cannot unserialize singleton");
    }
}
?>
