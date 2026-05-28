<?php
namespace Models;

use PDO;
use PDOException;

/**
 * Modelo para gestión de usuarios administradores
 */
class AdminUser {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Buscar usuario por nombre
     */
    public function findByUsername($username) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM usuario_admin WHERE Usuario = :username");
            $stmt->execute([':username' => $username]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al buscar usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Buscar usuario por ID
     */
    public function findById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM usuario_admin WHERE ID = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al buscar usuario por ID: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear nuevo usuario administrador
     */
    public function create($username, $password, $pregunta, $respuesta, $email = '') {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $hashedRespuesta = password_hash(strtolower(trim($respuesta)), PASSWORD_DEFAULT);
            
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario_admin (Usuario, email, Contraseña, pregunta_seguridad, respuesta_seguridad) 
                 VALUES (:username, :email, :password, :pregunta, :respuesta)"
            );
            
            return $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':pregunta' => $pregunta,
                ':respuesta' => $hashedRespuesta
            ]);
        } catch (PDOException $e) {
            error_log("Error al crear usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar contraseña
     */
    public function updatePassword($username, $newPassword) {
        try {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            $stmt = $this->pdo->prepare(
                "UPDATE usuario_admin SET Contraseña = :password, updated_at = NOW() WHERE Usuario = :username"
            );
            
            return $stmt->execute([
                ':password' => $hashedPassword,
                ':username' => $username
            ]);
        } catch (PDOException $e) {
            error_log("Error al actualizar contraseña: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar respuesta de seguridad
     */
    public function verifySecurityAnswer($username, $answer) {
        try {
            $stmt = $this->pdo->prepare("SELECT respuesta_seguridad FROM usuario_admin WHERE Usuario = :username");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();
            
            if ($user && $user['respuesta_seguridad']) {
                return password_verify(strtolower(trim($answer)), $user['respuesta_seguridad']);
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("Error al verificar respuesta de seguridad: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Guardar token de recuperación
     */
    public function saveResetToken($username, $token, $expiresAt) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE usuario_admin SET reset_token = :token, reset_expira = :expires WHERE Usuario = :username"
            );
            
            return $stmt->execute([
                ':token' => $token,
                ':expires' => $expiresAt,
                ':username' => $username
            ]);
        } catch (PDOException $e) {
            error_log("Error al guardar token: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validar token de recuperación
     */
    public function validateResetToken($token) {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM usuario_admin WHERE reset_token = :token AND reset_expira > NOW()"
            );
            $stmt->execute([':token' => $token]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al validar token: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Limpiar token después de uso
     */
    public function clearResetToken($username) {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE usuario_admin SET reset_token = NULL, reset_expira = NULL WHERE Usuario = :username"
            );
            return $stmt->execute([':username' => $username]);
        } catch (PDOException $e) {
            error_log("Error al limpiar token: " . $e->getMessage());
            return false;
        }
    }
}
?>
