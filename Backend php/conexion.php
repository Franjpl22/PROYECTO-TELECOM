<?php
/**
 * Archivo de conexión a la base de datos
 * Usa variables de entorno para credenciales seguras
 */

// Función para cargar variables de entorno desde archivo .env
function loadEnv($path) {
    if (!file_exists($path)) {
        return false;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Ignorar comentarios
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Separar clave y valor
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remover comillas si existen
            $value = trim($value, '"\'');
            
            if (!empty($key) && !getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
    return true;
}

// Cargar variables de entorno
loadEnv(__DIR__ . '/../.env');

// Obtener configuración desde variables de entorno o usar valores por defecto
$host = getenv('DB_HOST') ?: 'localhost';
$db = getenv('DB_NAME') ?: 'proyecto';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // Establecer charset correctamente
    $pdo->exec("SET NAMES '$charset'");
    $pdo->exec("SET CHARACTER SET $charset");
} catch (PDOException $e) {
    // En producción, no mostrar detalles del error
    error_log("Error de conexión a BD: " . $e->getMessage());
    if (getenv('APP_DEBUG') === 'true') {
        die("Conexión fallida: " . $e->getMessage());
    } else {
        die("Error de conexión a la base de datos.");
    }
}
?>