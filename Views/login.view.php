<?php
/**
 * Vista de login - Implementa CSRF, validación y estilos externos
 */
if (!isset($errors)) $errors = [];
if (!isset($success)) $success = '';
if (!isset($pregunta_seguridad)) $pregunta_seguridad = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sistema de Gestión</title>
    <link rel="stylesheet" href="public/css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
</head>
<body class="login-container">
    <div class="login-form-wrapper">
        <?php if (!empty($errors)): ?>
            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Formulario de login -->
        <form method="POST" id="loginForm" data-validate style="display: block;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            
            <h2><i class="fas fa-user-shield"></i> Iniciar Sesión - Admin</h2>
            
            <div class="form-group">
                <label for="Usuario" class="required">Usuario</label>
                <input type="text" id="Usuario" name="Usuario" placeholder="Ingrese su usuario" required 
                       autocomplete="username" aria-label="Nombre de usuario">
            </div>
            
            <div class="form-group">
                <label for="Contraseña" class="required">Contraseña</label>
                <input type="password" id="Contraseña" name="Contraseña" placeholder="Ingrese su contraseña" required 
                       autocomplete="current-password" aria-label="Contraseña">
            </div>
            
            <button type="submit" name="login_button" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Entrar
            </button>
            
            <p class="form-switch-link" onclick="showRegisterForm()">
                ¿No tienes cuenta? Regístrate aquí
            </p>
            <p class="form-switch-link" onclick="showForgotForm()">
                ¿Olvidaste tu contraseña?
            </p>
            <button type="button" onclick="window.location.href='pagina14.php'" class="btn btn-outline mt-2">
                <i class="fas fa-arrow-left"></i> Volver al Inicio
            </button>
        </form>

        <!-- Formulario de registro -->
        <form method="POST" id="registerForm" data-validate style="display:none;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            
            <h2><i class="fas fa-user-plus"></i> Registrar Nuevo Admin</h2>
            
            <div class="form-group">
                <label for="new_username" class="required">Nuevo Usuario</label>
                <input type="text" id="new_username" name="new_username" placeholder="Nombre de usuario (mínimo 3 caracteres)" 
                       required minlength="3" autocomplete="username" aria-label="Nuevo nombre de usuario">
            </div>
            
            <div class="form-group">
                <label for="new_password" class="required">Contraseña</label>
                <input type="password" id="new_password" name="new_password" placeholder="Contraseña (mínimo 6 caracteres)" 
                       required minlength="6" autocomplete="new-password" aria-label="Nueva contraseña">
            </div>
            
            <div class="form-group">
                <label for="confirm_password" class="required">Confirmar Contraseña</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Repita la contraseña" 
                       required minlength="6" autocomplete="new-password" aria-label="Confirmar contraseña">
            </div>
            
            <div class="form-group">
                <label for="pregunta_seguridad" class="required">Pregunta de Seguridad</label>
                <input type="text" id="pregunta_seguridad" name="pregunta_seguridad" 
                       value="<?= htmlspecialchars($pregunta_seguridad) ?>" readonly 
                       aria-label="Pregunta de seguridad predefinida">
            </div>
            
            <div class="form-group">
                <label for="respuesta_seguridad" class="required">Respuesta de Seguridad</label>
                <input type="text" id="respuesta_seguridad" name="respuesta_seguridad" 
                       placeholder="Respuesta a la pregunta de seguridad" required 
                       minlength="3" aria-label="Respuesta de seguridad">
            </div>
            
            <button type="submit" name="register_button" class="btn btn-primary">
                <i class="fas fa-check-circle"></i> Registrar
            </button>
            
            <p class="form-switch-link" onclick="showLoginForm()">
                Ya tengo cuenta. Iniciar sesión
            </p>
        </form>

        <!-- Formulario de recuperación (paso 1) -->
        <form method="POST" id="forgotForm" data-validate style="display:none;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            
            <h2><i class="fas fa-key"></i> Recuperar Contraseña</h2>
            
            <div class="form-group">
                <label for="usuario_forgot" class="required">Usuario</label>
                <input type="text" id="usuario_forgot" name="usuario_forgot" 
                       placeholder="Ingrese su usuario" required 
                       autocomplete="username" aria-label="Usuario para recuperación">
            </div>
            
            <button type="submit" name="forgot_button" class="btn btn-primary">
                <i class="fas fa-search"></i> Buscar pregunta de seguridad
            </button>
            
            <p class="form-switch-link" onclick="showLoginForm()">
                Volver al login
            </p>
        </form>

        <!-- Formulario de recuperación (paso 2) -->
        <?php if (isset($_SESSION['pregunta_seguridad']) && isset($_SESSION['usuario_forgot'])): ?>
        <form method="POST" id="respuestaForm" data-validate style="display:block;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>">
            
            <h2><i class="fas fa-question-circle"></i> Pregunta de Seguridad</h2>
            
            <div class="alert alert-success">
                <strong><?= htmlspecialchars($_SESSION['pregunta_seguridad']) ?></strong>
            </div>
            
            <div class="form-group">
                <label for="respuesta_reset" class="required">Su Respuesta</label>
                <input type="text" id="respuesta_reset" name="respuesta_seguridad" 
                       placeholder="Ingrese su respuesta" required 
                       minlength="3" aria-label="Respuesta a pregunta de seguridad">
            </div>
            
            <div class="form-group">
                <label for="nueva_contraseña" class="required">Nueva Contraseña</label>
                <input type="password" id="nueva_contraseña" name="nueva_contraseña" 
                       placeholder="Nueva contraseña (mínimo 6 caracteres)" required 
                       minlength="6" autocomplete="new-password" aria-label="Nueva contraseña">
            </div>
            
            <div class="form-group">
                <label for="confirm_reset" class="required">Confirmar Nueva Contraseña</label>
                <input type="password" id="confirm_reset" name="confirm_password" 
                       placeholder="Repita la nueva contraseña" required 
                       minlength="6" autocomplete="new-password" aria-label="Confirmar nueva contraseña">
            </div>
            
            <button type="submit" name="respuesta_button" class="btn btn-primary">
                <i class="fas fa-save"></i> Restablecer contraseña
            </button>
            
            <p class="form-switch-link" onclick="showLoginForm()">
                Volver al login
            </p>
        </form>
        <?php endif; ?>
    </div>

    <script src="public/js/validation.js"></script>
    <script>
        function showRegisterForm() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'block';
            document.getElementById('forgotForm').style.display = 'none';
            // Limpiar formularios de recuperación
            const respuestaForm = document.getElementById('respuestaForm');
            if (respuestaForm) respuestaForm.style.display = 'none';
            
            // Recargar para nueva pregunta si es necesario
            if (!window.location.search.includes('registro')) {
                window.location.search = '?registro=1';
            }
        }
        
        function showLoginForm() {
            document.getElementById('loginForm').style.display = 'block';
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('forgotForm').style.display = 'none';
            const respuestaForm = document.getElementById('respuestaForm');
            if (respuestaForm) respuestaForm.style.display = 'none';
        }
        
        function showForgotForm() {
            document.getElementById('loginForm').style.display = 'none';
            document.getElementById('registerForm').style.display = 'none';
            document.getElementById('forgotForm').style.display = 'block';
            const respuestaForm = document.getElementById('respuestaForm');
            if (respuestaForm) respuestaForm.style.display = 'none';
        }
    </script>
</body>
</html>
