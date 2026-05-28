<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscripción para Usuarios Registrados</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #337ab7;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #286090;
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Inscripción para Usuarios Registrados</h2>
        <?php
require 'conexion.php';

// Obtener cursos
$cursos = $pdo->query("SELECT id, nombre FROM cursos ORDER BY nombre")->fetchAll();

   ?>
        
        <?php
        if (isset($_GET['message_type']) && isset($_GET['message'])) {
            $class = ($_GET['message_type'] === 'success') ? 'success' : 'error';
            echo '<div class="message '.$class.'">'.htmlspecialchars(urldecode($_GET['message'])).'</div>';
        }
        ?>

        <form action="registerpost13.php" method="POST">
            <input type="hidden" name="source" value="existe">
            <input type="hidden" name="nombre" value="N/A">
            <input type="hidden" name="apellido" value="N/A">
            
            <div class="form-group">
                <label for="cedula">Cédula:</label>
                <input type="number" id="cedula" name="cedula" required pattern="[0-9]{7,8}" placeholder="Ingrese su cédula registrada">
            </div>
            
            <div class="form-group">
                <label for="email">Correo Electrónico:</label>
                <input type="email" id="email" name="email" required placeholder="Ingrese su correo registrado">
            </div>
            
            <div class="form-group">
                <label for="tipo">Servicio:</label>
                <select id="tipo" name="tipo" required>
                    <option value="">-- Seleccione un curso --</option>
        <?php foreach ($cursos as $curso): ?>
            <option value="curso_<?php echo $curso['id']; ?>">Curso: <?php echo htmlspecialchars($curso['nombre']); ?></option>
        <?php endforeach; ?>
                </select>
            </div>
            
            <button type="submit">Inscribirse</button>
            <button type="button" onclick="window.location.href='pagina14.php'">Volver al Inicio</button>
        </form>
    </div>
</body>
</html>