<?php
/**
 * Sistema de Rate Limiting para prevenir ataques de fuerza bruta
 */

class RateLimiter {
    private $pdo;
    private $maxAttempts;
    private $lockoutTime;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        // Obtener configuración desde variables de entorno
        $this->maxAttempts = (int)(getenv('MAX_LOGIN_ATTEMPTS') ?: 5);
        $this->lockoutTime = (int)(getenv('LOCKOUT_TIME') ?: 900); // 15 minutos por defecto
        
        $this->ensureTableExists();
    }
    
    /**
     * Crear tabla de rate limiting si no existe
     */
    private function ensureTableExists() {
        try {
            $this->pdo->exec("
                CREATE TABLE IF NOT EXISTS login_attempts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    ip_address VARCHAR(45) NOT NULL,
                    username VARCHAR(100),
                    attempt_time INT NOT NULL,
                    success TINYINT(1) DEFAULT 0,
                    INDEX idx_ip (ip_address),
                    INDEX idx_username (username),
                    INDEX idx_attempt_time (attempt_time)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        } catch (PDOException $e) {
            error_log("Error creando tabla login_attempts: " . $e->getMessage());
        }
    }
    
    /**
     * Registrar intento de login
     */
    public function recordAttempt($username, $success = false) {
        $ip = $this->getClientIP();
        $time = time();
        
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO login_attempts (ip_address, username, attempt_time, success) 
                 VALUES (:ip, :user, :time, :success)"
            );
            $stmt->execute([
                ':ip' => $ip,
                ':user' => $username,
                ':time' => $time,
                ':success' => $success ? 1 : 0
            ]);
            
            // Limpiar registros antiguos (más de 24 horas)
            $this->cleanupOldRecords();
        } catch (PDOException $e) {
            error_log("Error registrando intento de login: " . $e->getMessage());
        }
    }
    
    /**
     * Verificar si el usuario/IP está bloqueado
     * @return array ['blocked' => bool, 'remaining_time' => int, 'attempts' => int]
     */
    public function isBlocked($username = null) {
        $ip = $this->getClientIP();
        $currentTime = time();
        $cutoffTime = $currentTime - $this->lockoutTime;
        
        // Contar intentos fallidos recientes por IP
        $conditions = ["attempt_time > :cutoff", "success = 0"];
        $params = [':cutoff' => $cutoffTime];
        
        if ($username) {
            // Verificar tanto por IP como por username
            $conditions[] = "(ip_address = :ip OR username = :user)";
            $params[':ip'] = $ip;
            $params[':user'] = $username;
        } else {
            $conditions[] = "ip_address = :ip";
            $params[':ip'] = $ip;
        }
        
        $whereClause = implode(' AND ', $conditions);
        
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM login_attempts WHERE $whereClause");
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $failedAttempts = (int)$result['count'];
            
            if ($failedAttempts >= $this->maxAttempts) {
                // Calcular tiempo restante de bloqueo
                $stmt = $this->pdo->prepare(
                    "SELECT MAX(attempt_time) as last_attempt FROM login_attempts 
                     WHERE $whereClause"
                );
                $stmt->execute($params);
                $lastAttempt = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $remainingTime = ($lastAttempt['last_attempt'] + $this->lockoutTime) - $currentTime;
                
                return [
                    'blocked' => true,
                    'remaining_time' => max(0, $remainingTime),
                    'attempts' => $failedAttempts
                ];
            }
            
            return [
                'blocked' => false,
                'remaining_time' => 0,
                'attempts' => $failedAttempts
            ];
        } catch (PDOException $e) {
            error_log("Error verificando rate limit: " . $e->getMessage());
            return ['blocked' => false, 'remaining_time' => 0, 'attempts' => 0];
        }
    }
    
    /**
     * Obtener número de intentos restantes
     */
    public function getRemainingAttempts($username = null) {
        $status = $this->isBlocked($username);
        return max(0, $this->maxAttempts - $status['attempts']);
    }
    
    /**
     * Limpiar intentos exitosos antiguos y registros viejos
     */
    private function cleanupOldRecords() {
        try {
            $oldTime = time() - 86400; // 24 horas
            $stmt = $this->pdo->prepare(
                "DELETE FROM login_attempts WHERE attempt_time < :old_time OR success = 1"
            );
            $stmt->execute([':old_time' => $oldTime]);
        } catch (PDOException $e) {
            error_log("Error limpiando registros: " . $e->getMessage());
        }
    }
    
    /**
     * Obtener IP del cliente (considerando proxies)
     */
    private function getClientIP() {
        $ip = '';
        
        // Revisar headers comunes para proxies
        $headers = [
            'HTTP_CF_CONNECTING_IP',  // Cloudflare
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR'
        ];
        
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = $_SERVER[$header];
                // Si hay múltiples IPs (comma-separated), tomar la primera
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                break;
            }
        }
        
        // Validar que sea una IP válida
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }
    
    /**
     * Resetear intentos para un usuario específico (útil después de login exitoso)
     */
    public function resetAttempts($username) {
        try {
            $stmt = $this->pdo->prepare(
                "DELETE FROM login_attempts WHERE username = :user AND success = 0"
            );
            $stmt->execute([':user' => $username]);
        } catch (PDOException $e) {
            error_log("Error reseteando intentos: " . $e->getMessage());
        }
    }
}
?>
