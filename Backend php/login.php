<?php
session_start();

// Si ya está logueado, redirige al panel
if (isset($_SESSION['usuario'])) {
    header('Location: admin11.php');
    exit;
}

// Cargar configuración desde archivo centralizado
require_once __DIR__ . '/conexion.php';

// Incluir sistema de rate limiting
require_once __DIR__ . '/rate_limiter.php';

// Incluir funciones de utilidad (sanitizeInput, etc.)
require_once __DIR__ . '/config.php';

// Inicializar rate limiter
$rateLimiter = new RateLimiter($pdo);


$errors = [];
$success = "";

// Lista de preguntas de seguridad predefinidas
$preguntas_predefinidas = [
    '¿Cuál es el nombre de tu primera mascota?',
    '¿En qué ciudad naciste?',
    '¿Cuál es tu comida favorita?',
    '¿Cómo se llama tu mejor amigo de la infancia?',
    '¿Cuál es el nombre de tu escuela primaria?',
    '¿Cuál es tu color favorito?',
    '¿Cuál es el segundo nombre de tu madre?'
];


// Lógica para mostrar y guardar la pregunta de seguridad en registro
if (isset($_POST['register_button'])) {
    // Si viene del submit, usar la pregunta que ya estaba en sesión
    $pregunta_seguridad = $_SESSION['pregunta_registro'] ?? $preguntas_predefinidas[array_rand($preguntas_predefinidas)];
    $respuesta_seguridad = trim($_POST['respuesta_seguridad'] ?? '');
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];

    if (empty($new_username) || empty($new_password) || empty($respuesta_seguridad)) {
        $errors[] = "Todos los campos son obligatorios.";
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario_admin WHERE Usuario = :username");
        $stmt->bindParam(':username', $new_username);
        $stmt->execute();
        $userExists = $stmt->fetchColumn();

        if ($userExists > 0) {
            $errors[] = "El nombre de usuario ya existe.";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $insert_stmt = $pdo->prepare("INSERT INTO usuario_admin (Usuario, Contraseña, pregunta_seguridad, respuesta_seguridad) VALUES (:username, :password, :pregunta, :respuesta)");
            if ($insert_stmt->execute([':username' => $new_username, ':password' => $hashed_password, ':pregunta' => $pregunta_seguridad, ':respuesta' => $respuesta_seguridad])) {
                $success = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
                unset($_SESSION['pregunta_registro']);
            } else {
                $errors[] = "Error al registrar usuario.";
            }
        }
    }
} else {
    // Si no viene del submit, generar una nueva pregunta solo al abrir el registro
    if (!isset($_SESSION['pregunta_registro']) || isset($_GET['registro'])) {
        $_SESSION['pregunta_registro'] = $preguntas_predefinidas[array_rand($preguntas_predefinidas)];
    }
    $pregunta_seguridad = $_SESSION['pregunta_registro'];
    $respuesta_seguridad = '';
}




// Recuperación de contraseña por pregunta de seguridad
if (isset($_POST['forgot_button'])) {
    $usuario = trim($_POST['usuario_forgot']);
    unset($_SESSION['pregunta_seguridad']);
    unset($_SESSION['usuario_forgot']);
    if (empty($usuario)) {
        $errors[] = "Por favor, introduce tu usuario.";
        $showForgotForm = true;
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuario_admin WHERE Usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && !empty($user['pregunta_seguridad'])) {
            $_SESSION['usuario_forgot'] = $usuario;
            $_SESSION['pregunta_seguridad'] = $user['pregunta_seguridad'];
            $showPreguntaForm = true;
        } else {
            $errors[] = "Usuario no encontrado o sin pregunta de seguridad.";
            $showForgotForm = true;
        }
    }
} else {
    $showForgotForm = false;
    $showPreguntaForm = false;
}

// Validar respuesta de seguridad y permitir cambio de contraseña
if (isset($_POST['respuesta_button'])) {
    $usuario = $_SESSION['usuario_forgot'] ?? '';
    $respuesta = trim($_POST['respuesta_seguridad']);
    $nueva_contraseña = $_POST['nueva_contraseña'];
    if (empty($usuario) || empty($respuesta) || empty($nueva_contraseña)) {
        $errors[] = "Todos los campos son obligatorios.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuario_admin WHERE Usuario = :usuario");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && strtolower(trim($user['respuesta_seguridad'])) === strtolower(trim($respuesta))) {
            $hashed_password = password_hash($nueva_contraseña, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE usuario_admin SET Contraseña = :password WHERE Usuario = :usuario");
            $update->execute([':password' => $hashed_password, ':usuario' => $usuario]);
            unset($_SESSION['usuario_forgot']);
            unset($_SESSION['pregunta_seguridad']);
            $success = "Contraseña restablecida correctamente. Ahora puedes iniciar sesión.";
        } else {
            $errors[] = "Respuesta incorrecta.";
        }
    }
}

// Registro de nuevo usuario
if (isset($_POST['register_button'])) {
    $new_username = trim($_POST['new_username']);
    $new_password = $_POST['new_password'];

// Lista de preguntas de seguridad predefinidas
$preguntas_predefinidas = [
    '¿Cuál es el nombre de tu primera mascota?',
    '¿En qué ciudad naciste?',
    '¿Cuál es tu comida favorita?',
    '¿Cómo se llama tu mejor amigo de la infancia?',
    '¿Cuál es el nombre de tu escuela primaria?',
    '¿Cuál es tu color favorito?',
    '¿Cuál es el segundo nombre de tu madre?'
];

// Siempre definir la pregunta de seguridad antes de usarla
if (!isset($_SESSION['pregunta_registro']) || isset($_GET['registro'])) {
    $_SESSION['pregunta_registro'] = $preguntas_predefinidas[array_rand($preguntas_predefinidas)];
}
$pregunta_seguridad = $_SESSION['pregunta_registro'];
$respuesta_seguridad = trim($_POST['respuesta_seguridad'] ?? '');

if (empty($new_username) || empty($new_password) || empty($respuesta_seguridad)) {
    $errors[] = "Todos los campos son obligatorios.";
} else {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuario_admin WHERE Usuario = :username");
    $stmt->bindParam(':username', $new_username);
    $stmt->execute();
    $userExists = $stmt->fetchColumn();

    if ($userExists > 0) {
        $errors[] = "El nombre de usuario ya existe.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $insert_stmt = $pdo->prepare("INSERT INTO usuario_admin (Usuario, Contraseña, pregunta_seguridad, respuesta_seguridad) VALUES (:username, :password, :pregunta, :respuesta)");
        if ($insert_stmt->execute([':username' => $new_username, ':password' => $hashed_password, ':pregunta' => $pregunta_seguridad, ':respuesta' => $respuesta_seguridad])) {
            $success = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
            unset($_SESSION['pregunta_registro']);
        } else {
            $errors[] = "Error al registrar usuario.";
        }
    }
}
}

// Inicio de sesión
if (isset($_POST['login_button'])) {
    $Usuario = trim($_POST['Usuario']);
    $contraseña = $_POST['Contraseña'];

    if (empty($Usuario) || empty($contraseña)) {
        $errors[] = "Por favor, introduce usuario y contraseña.";
    } else {
        // Verificar rate limiting antes de intentar login
        $rateLimitStatus = $rateLimiter->isBlocked($Usuario);
        
        if ($rateLimitStatus['blocked']) {
            $minutes = ceil($rateLimitStatus['remaining_time'] / 60);
            $errors[] = "Demasiados intentos fallidos. Por seguridad, tu acceso ha sido bloqueado por $minutes minutos. Intenta más tarde.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM usuario_admin WHERE Usuario = :usuario");
            $stmt->bindParam(':usuario', $Usuario);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && isset($user['Contraseña']) && password_verify($contraseña, $user['Contraseña'])) {
                // Login exitoso - resetear intentos y registrar éxito
                $rateLimiter->resetAttempts($Usuario);
                $rateLimiter->recordAttempt($Usuario, true);
                
                // Regenerar ID de sesión para prevenir fijación
                session_regenerate_id(true);
                
                $_SESSION['usuario'] = $user['Usuario'];
                $_SESSION['login_time'] = time();
                
                // Registrar en bitácora
                try {
                    $logStmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion, fecha) VALUES (:usuario, :accion, NOW())");
                    $logStmt->execute([':usuario' => $user['Usuario'], ':accion' => 'Inicio de sesión exitoso']);
                } catch (PDOException $e) {
                    error_log("Error registrando en bitácora: " . $e->getMessage());
                }
                
                header('Location: admin11.php');
                exit;
            } else {
                // Login fallido - registrar intento
                $rateLimiter->recordAttempt($Usuario, false);
                
                // Registrar intento fallido en bitácora
                try {
                    $logStmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion, fecha) VALUES (:usuario, :accion, NOW())");
                    $logStmt->execute([':usuario' => $Usuario, ':accion' => 'Intento de login fallido']);
                } catch (PDOException $e) {
                    error_log("Error registrando en bitácora: " . $e->getMessage());
                }
                
                $errors[] = "Nombre de usuario/contraseña inválidos.";
                
                // Mostrar advertencia si se acerca al límite
                $remainingAttempts = $rateLimiter->getRemainingAttempts($Usuario);
                if ($remainingAttempts <= 2 && $remainingAttempts > 0) {
                    $errors[] = "Advertencia: Te quedan $remainingAttempts intentos antes de ser bloqueado temporalmente.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    form {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input {
      display: block;
      width: 100%;
      padding: 10px;
      margin: 10px 0;
    }
    button {
      background: #1d3557;
      color: white;
      padding: 10px;
      width: 100%;
      border: none;
      border-radius: 5px;
    }
    .error { color: red; }
    .success { color: green; }
    button:hover {
      cursor: pointer;
      background: #457b9d;
      opacity: 0.9;
    }
    .form-container {
        max-width: 400px;
        width: 90%;
    }
    .switch-form-link {
        text-align: center;
        margin-top: 15px;
        color: #007bff;
        cursor: pointer;
        text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <!-- Formulario de login -->
    <form method="POST" id="loginForm" style="display:<?php echo (isset($_GET['reset_token']) ? 'none' : 'block'); ?>;">
        <h2>Iniciar Sesión - Admin</h2>
        <input type="text" name="Usuario" placeholder="Usuario" required autocomplete="username">
        <input type="password" name="Contraseña" placeholder="Contraseña" required autocomplete="current-password">
        <button type="submit" name="login_button">Entrar</button>
        <p class="switch-form-link" onclick="showRegisterForm()">¿No tienes cuenta? Regístrate aquí.</p>
        <p class="switch-form-link" onclick="showForgotForm()">¿Olvidaste tu contraseña?</p>
        <button type="button" onclick="window.location.href='pagina14.php'">Volver al Inicio</button>
        
        <?php
        // Mostrar contador de intentos restantes si existe sesión
        if (isset($_POST['Usuario']) && !empty($_POST['Usuario'])) {
            $usuarioIntent = sanitizeInput($_POST['Usuario']);
            $status = $rateLimiter->isBlocked($usuarioIntent);
            if ($status['attempts'] > 0 && !$status['blocked']) {
                $remaining = $rateLimiter->getRemainingAttempts($usuarioIntent);
                echo '<p style="color: #856404; font-size: 0.9em; margin-top: 10px;">';
                echo "⚠️ Intentos fallidos recientes: " . $status['attempts'] . " de " . (getenv('MAX_LOGIN_ATTEMPTS') ?: 5);
                echo "</p>";
            }
        }
        ?>
    </form>

    <!-- Formulario de registro -->
    <form method="POST" id="registerForm" style="display:none;">
        <h2>Registrar Nuevo Admin</h2>
        <input type="text" name="new_username" placeholder="Nuevo Usuario" required>
        <input type="password" name="new_password" placeholder="Nueva Contraseña" required>
        <input type="text" name="pregunta_seguridad" value="<?php echo htmlspecialchars($pregunta_seguridad); ?>" readonly required>
        <input type="text" name="respuesta_seguridad" placeholder="Respuesta de seguridad" required>
        <button type="submit" name="register_button">Registrar</button>
        <p class="switch-form-link" onclick="showLoginForm()">Ya tengo cuenta. Iniciar sesión.</p>
    </form>




<!-- Formulario de recuperación de contraseña (paso 1: usuario) -->
<form method="POST" id="forgotForm" style="display:<?php echo (isset($showForgotForm) && $showForgotForm ? 'block' : (isset($showPreguntaForm) && $showPreguntaForm ? 'none' : 'none')); ?>;">
    <h2>Recuperar Contraseña</h2>
    <input type="text" name="usuario_forgot" placeholder="Usuario" required>
    <button type="submit" name="forgot_button">Buscar pregunta de seguridad</button>
    <p class="switch-form-link" onclick="showLoginForm()">Volver al login</p>
</form>

<!-- Formulario de recuperación de contraseña (paso 2: responder pregunta) -->
<?php if ((isset($showPreguntaForm) && $showPreguntaForm) || (isset($_SESSION['pregunta_seguridad']) && isset($_SESSION['usuario_forgot']) && isset($_POST['forgot_button']))): ?>
<form method="POST" id="respuestaForm" style="display:block;">
    <h2>Pregunta de Seguridad</h2>
    <p><strong><?php echo htmlspecialchars($_SESSION['pregunta_seguridad']); ?></strong></p>
    <input type="text" name="respuesta_seguridad" placeholder="Respuesta" required>
    <input type="password" name="nueva_contraseña" placeholder="Nueva Contraseña" required>
    <button type="submit" name="respuesta_button">Restablecer contraseña</button>
    <p class="switch-form-link" onclick="showLoginForm()">Volver al login</p>
</form>
<script>document.getElementById('loginForm').style.display = 'none';document.getElementById('registerForm').style.display = 'none';</script>
<?php endif; ?>

    <!-- Formulario de restablecimiento de contraseña (solo si hay token en URL) -->
    <?php if (isset($_GET['reset_token'])): ?>
    <form method="POST" id="resetForm">
        <h2>Restablecer Contraseña</h2>
        <input type="hidden" name="reset_token" value="<?= htmlspecialchars($_GET['reset_token']) ?>">
        <input type="password" name="new_password" placeholder="Nueva Contraseña" required>
        <button type="submit" name="reset_button">Restablecer</button>
    </form>
    <script>document.getElementById('loginForm').style.display = 'none';</script>
    <?php endif; ?>
  </div>

  <script>
    function showRegisterForm() {
      document.getElementById('loginForm').style.display = 'none';
      document.getElementById('registerForm').style.display = 'block';
      document.getElementById('forgotForm').style.display = 'none';
      // Forzar recarga con parámetro para nueva pregunta
      if (!window.location.search.includes('registro')) {
        window.location.search = '?registro=1';
      }
    }
    function showLoginForm() {
      document.getElementById('loginForm').style.display = 'block';
      document.getElementById('registerForm').style.display = 'none';
      document.getElementById('forgotForm').style.display = 'none';
    }
    function showForgotForm() {
      document.getElementById('loginForm').style.display = 'none';
      document.getElementById('registerForm').style.display = 'none';
      document.getElementById('forgotForm').style.display = 'block';
      var respuestaForm = document.getElementById('respuestaForm');
      if (respuestaForm) respuestaForm.style.display = 'none';
    }
  </script>


