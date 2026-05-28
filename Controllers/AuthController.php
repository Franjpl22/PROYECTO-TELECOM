<?php
namespace Controllers;

use Models\Database;
use Models\AdminUser;
use PDOException;

/**
 * Controlador para autenticación de administradores
 */
class AuthController {
    private $adminModel;
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
        $this->adminModel = new AdminUser($this->pdo);
    }

    /**
     * Mostrar formulario de login
     */
    public function showLogin() {
        session_start();
        
        // Si ya está logueado, redirige al panel
        if (isset($_SESSION['usuario'])) {
            header('Location: admin11.php');
            exit;
        }

        $errors = [];
        $success = '';
        $preguntas_predefinidas = [
            '¿Cuál es el nombre de tu primera mascota?',
            '¿En qué ciudad naciste?',
            '¿Cuál es tu comida favorita?',
            '¿Cómo se llama tu mejor amigo de la infancia?',
            '¿Cuál es el nombre de tu escuela primaria?',
            '¿Cuál es tu color favorito?',
            '¿Cuál es el segundo nombre de tu madre?'
        ];

        // Generar token CSRF
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        // Lógica de registro
        if (isset($_POST['register_button'])) {
            $this->handleRegister($preguntas_predefinidas, $errors, $success);
        }

        // Recuperación de contraseña
        if (isset($_POST['forgot_button'])) {
            $this->handleForgotPassword($errors, $success);
        }

        // Validar respuesta de seguridad
        if (isset($_POST['respuesta_button'])) {
            $this->handleResetPassword($errors, $success);
        }

        // Inicio de sesión
        if (isset($_POST['login_button'])) {
            $this->handleLogin($errors);
        }

        // Obtener pregunta para registro
        $pregunta_seguridad = $this->getRegistrationQuestion($preguntas_predefinidas);

        include __DIR__ . '/../Views/login.view.php';
    }

    /**
     * Manejar registro de usuario
     */
    private function handleRegister($preguntas, &$errors, &$success) {
        // Verificar CSRF
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = "Token CSRF inválido. Por favor intenta nuevamente.";
            return;
        }

        $new_username = sanitizeInput($_POST['new_username'] ?? '');
        $new_password = $_POST['new_password'] ?? '';
        $respuesta_seguridad = $_POST['respuesta_seguridad'] ?? '';
        $pregunta_seguridad = $_SESSION['pregunta_registro'] ?? $preguntas[array_rand($preguntas)];

        if (empty($new_username) || empty($new_password) || empty($respuesta_seguridad)) {
            $errors[] = "Todos los campos son obligatorios.";
            return;
        }

        // Validar longitud de contraseña
        if (strlen($new_password) < 6) {
            $errors[] = "La contraseña debe tener al menos 6 caracteres.";
            return;
        }

        // Verificar si existe
        if ($this->adminModel->findByUsername($new_username)) {
            $errors[] = "El nombre de usuario ya existe.";
            return;
        }

        // Crear usuario
        if ($this->adminModel->create($new_username, $new_password, $pregunta_seguridad, $respuesta_seguridad)) {
            $success = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
            unset($_SESSION['pregunta_registro']);
            
            // Log action
            logAction($this->pdo, 'SISTEMA', "Nuevo usuario administrador registrado: $new_username");
        } else {
            $errors[] = "Error al registrar usuario.";
        }
    }

    /**
     * Manejar recuperación de contraseña
     */
    private function handleForgotPassword(&$errors, &$success) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = "Token CSRF inválido.";
            return;
        }

        $usuario = sanitizeInput($_POST['usuario_forgot'] ?? '');
        
        if (empty($usuario)) {
            $errors[] = "Por favor, introduce tu usuario.";
            return;
        }

        $user = $this->adminModel->findByUsername($usuario);
        
        if ($user && !empty($user['pregunta_seguridad'])) {
            $_SESSION['usuario_forgot'] = $usuario;
            $_SESSION['pregunta_seguridad'] = $user['pregunta_seguridad'];
        } else {
            // Mensaje genérico por seguridad
            $errors[] = "Si el usuario existe, se mostrará la pregunta de seguridad.";
        }
    }

    /**
     * Manejar reseteo de contraseña
     */
    private function handleResetPassword(&$errors, &$success) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = "Token CSRF inválido.";
            return;
        }

        $usuario = $_SESSION['usuario_forgot'] ?? '';
        $respuesta = $_POST['respuesta_seguridad'] ?? '';
        $nueva_contraseña = $_POST['nueva_contraseña'] ?? '';

        if (empty($usuario) || empty($respuesta) || empty($nueva_contraseña)) {
            $errors[] = "Todos los campos son obligatorios.";
            return;
        }

        if (strlen($nueva_contraseña) < 6) {
            $errors[] = "La contraseña debe tener al menos 6 caracteres.";
            return;
        }

        if ($this->adminModel->verifySecurityAnswer($usuario, $respuesta)) {
            if ($this->adminModel->updatePassword($usuario, $nueva_contraseña)) {
                unset($_SESSION['usuario_forgot']);
                unset($_SESSION['pregunta_seguridad']);
                $success = "Contraseña restablecida correctamente. Ahora puedes iniciar sesión.";
                
                logAction($this->pdo, 'SISTEMA', "Contraseña restablecida para usuario: $usuario");
            } else {
                $errors[] = "Error al restablecer contraseña.";
            }
        } else {
            $errors[] = "Respuesta incorrecta.";
        }
    }

    /**
     * Manejar inicio de sesión
     */
    private function handleLogin(&$errors) {
        if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
            $errors[] = "Token CSRF inválido. Por favor intenta nuevamente.";
            return;
        }

        $Usuario = sanitizeInput($_POST['Usuario'] ?? '');
        $contraseña = $_POST['Contraseña'] ?? '';

        if (empty($Usuario) || empty($contraseña)) {
            $errors[] = "Por favor, introduce usuario y contraseña.";
            return;
        }

        $user = $this->adminModel->findByUsername($Usuario);

        if ($user && password_verify($contraseña, $user['Contraseña'])) {
            // Regenerar ID de sesión para prevenir fijación
            session_regenerate_id(true);
            
            $_SESSION['usuario'] = $user['Usuario'];
            $_SESSION['user_id'] = $user['ID'];
            $_SESSION['login_time'] = time();
            
            // Registrar en bitácora
            logAction($this->pdo, $user['Usuario'], "Inicio de sesión exitoso");
            
            header('Location: admin11.php');
            exit;
        } else {
            // Mensaje genérico por seguridad
            $errors[] = "Nombre de usuario/contraseña inválidos.";
            
            // Registrar intento fallido
            logAction($this->pdo, $Usuario ?? 'Desconocido', "Intento de login fallido");
        }
    }

    /**
     * Obtener pregunta de seguridad para registro
     */
    private function getRegistrationQuestion($preguntas) {
        if (!isset($_SESSION['pregunta_registro']) || isset($_GET['registro'])) {
            $_SESSION['pregunta_registro'] = $preguntas[array_rand($preguntas)];
        }
        return $_SESSION['pregunta_registro'];
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_start();
        
        $usuario = $_SESSION['usuario'] ?? 'Desconocido';
        logAction($this->pdo, $usuario, "Cierre de sesión");
        
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
?>
