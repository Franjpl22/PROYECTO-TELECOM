<?php
/**
 * Archivo de configuración global
 * Centraliza configuraciones y utilidades de seguridad
 */

// Prevenir acceso directo
if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

// Cargar variables de entorno
function loadEnv($path) {
    if (!file_exists($path)) {
        return false;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim(trim($value), '"\'');
            
            if (!empty($key) && !getenv($key)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
    return true;
}

loadEnv(APP_ROOT . '/.env');

// Constantes de configuración
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'proyecto');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', getenv('DB_CHARSET') ?: 'utf8mb4');

define('APP_URL', getenv('APP_URL') ?: 'http://localhost');
define('APP_SECRET', getenv('APP_SECRET') ?: 'cambia_esta_clave_secreta');
define('APP_DEBUG', getenv('APP_DEBUG') === 'true');

define('MAX_FILE_SIZE', intval(getenv('MAX_FILE_SIZE') ?: 5242880)); // 5MB por defecto
define('ALLOWED_EXTENSIONS', explode(',', getenv('ALLOWED_EXTENSIONS') ?: 'jpg,jpeg,png,gif,webp'));

// Configuración de sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.gc_maxlifetime', intval(getenv('SESSION_LIFETIME') ?: 3600));

/**
 * Generar token CSRF
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCsrfToken($token) {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitizar entrada de usuario
 */
function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validar email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validar archivo subido
 */
function validateUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Error en la subida del archivo'];
    }
    
    // Verificar tamaño
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'error' => 'El archivo excede el tamaño máximo permitido'];
    }
    
    // Verificar extensión
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['valid' => false, 'error' => 'Extensión de archivo no permitida'];
    }
    
    // Verificar tipo MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($mimeType, $allowedMimes)) {
        return ['valid' => false, 'error' => 'Tipo de archivo no válido'];
    }
    
    return ['valid' => true, 'ext' => $ext];
}

/**
 * Registrar acción en bitácora
 */
function logAction($pdo, $usuario, $accion) {
    try {
        $stmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion, fecha) VALUES (:usuario, :accion, NOW())");
        $stmt->execute([
            ':usuario' => $usuario,
            ':accion' => $accion
        ]);
        return true;
    } catch (PDOException $e) {
        error_log("Error al registrar en bitácora: " . $e->getMessage());
        return false;
    }
}

/**
 * Redirigir de forma segura
 */
function safeRedirect($url) {
    // Prevenir redirecciones abiertas
    if (strpos($url, 'http') !== 0 && strpos($url, '/') !== 0) {
        $url = APP_URL . '/' . $url;
    }
    header("Location: $url");
    exit;
}

/**
 * Verificar que el usuario esté autenticado
 */
function requireAuth() {
    session_start();
    if (!isset($_SESSION['usuario'])) {
        safeRedirect('login.php');
    }
}

/**
 * Hash para respuestas de seguridad (opcional, para mayor seguridad)
 */
function hashSecurityAnswer($answer) {
    return password_hash(strtolower(trim($answer)), PASSWORD_DEFAULT);
}

/**
 * Verificar respuesta de seguridad
 */
function verifySecurityAnswer($answer, $hash) {
    return password_verify(strtolower(trim($answer)), $hash);
}
?>
