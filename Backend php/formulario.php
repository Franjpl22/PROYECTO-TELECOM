<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Nuevo Usuario</title>
    <link rel="stylesheet" href="css/formulario.css">
</head>
<body>
    <div class="form-container">
        <h2>Formulario de Registro</h2>
        
        <?php
        if (isset($_GET['message_type']) && isset($_GET['message'])) {
            $class = ($_GET['message_type'] === 'success') ? 'success' : 'error';
            echo '<div class="message '.$class.'">'.htmlspecialchars(urldecode($_GET['message'])).'</div>';
        }
        ?>
        <?php
require 'conexion.php';

// Obtener cursos
$cursos = $pdo->query("SELECT id, nombre FROM cursos ORDER BY nombre")->fetchAll();

   ?>

        <form action="registerpost13.php" method="POST">
            <input type="hidden" name="source" value="formulario">
            
            <div class="form-group">
                <label for="cedula">Cédula (7 u 8 dígitos):</label>
                <input type="number" id="cedula" name="cedula" required pattern="[0-9]{7,8}">
            </div>
            
            <!-- Nombre -->
<div class="form-group">
    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" title="Solo letras y espacios" required
           oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '')">
</div>

<!-- Apellido -->
<div class="form-group">
    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" name="apellido" pattern="^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$" title="Solo letras y espacios" required
           oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '')">
</div>
            
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required>
            </div>
            
<div class="form-group">
    <label for="tipo">Curso:</label>
    <select id="tipo" name="tipo" required>
        <option value="">-- Seleccione un curso --</option>
        <?php foreach ($cursos as $curso): ?>
            <option value="curso_<?php echo $curso['id']; ?>">Curso: <?php echo htmlspecialchars($curso['nombre']); ?></option>
        <?php endforeach; ?>
    </select>
</div>
            
            <div class="form-group">
                <label for="comentarios">Comentarios:</label>
                <textarea id="comentarios" name="comentarios" rows="3"></textarea>
            </div>
            
            <button type="submit">Registrarse</button>
            <button type="button" onclick="window.location.href='pagina14.php'">Volver al Inicio</button>
        </form>
    </div>
</body>
</html>