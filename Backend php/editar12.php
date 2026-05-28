<?php
ob_start(); // DEBE SER LA PRIMERA LÍNEA DE TU ARCHIVO
require 'conexion.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    ob_end_flush();
    exit;
}

$id = $_GET['id'] ?? null; // Obtener el ID del usuario desde la URL

$message = '';
$message_type = '';

// Si la función registrar_bitacora no está globalmente accesible, puedes definirla aquí:
if (!function_exists('registrar_bitacora')) {
    function registrar_bitacora($pdo_conn, $usuario, $accion) {
        try {
            $stmt = $pdo_conn->prepare("INSERT INTO bitacora (usuario, accion) VALUES (?, ?)");
            $stmt->execute([$usuario, $accion]);
        } catch (PDOException $e) {
            error_log("Error al registrar en bitácora: " . $e->getMessage());
        }
    }
}

// Procesar el formulario cuando se envía (POST)
if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $apellido = filter_input(INPUT_POST, 'apellido', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);

    if (empty($nombre) || empty($apellido) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message_type = 'error';
        $message = "Todos los campos son obligatorios y el correo debe ser válido.";
    } else {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, apellido=?, email=? WHERE CI_US=?");
            $updated = $stmt->execute([$nombre, $apellido, $email, $id]);

            if ($updated) {
                if (function_exists('registrar_bitacora')) {
                    registrar_bitacora($pdo, $_SESSION['admin'], "Editó usuario CI: $id");
                }
                $message = "Usuario con cédula $id actualizado correctamente.";
                $message_type = 'success';
                $pdo->commit();
            } else {
                $message = "No se pudo actualizar el usuario con cédula $id. Es posible que no haya cambios o un problema.";
                $message_type = 'error';
                $pdo->rollBack();
            }

        } catch (PDOException $e) {
            $pdo->rollBack();
            $message_type = 'error';
            $message = "Error de base de datos al actualizar usuario: " . $e->getMessage();
        } catch (Exception $e) {
            $pdo->rollBack();
            $message_type = 'error';
            $message = "Ocurrió un error inesperado: " . $e->getMessage();
        }
    }
    header("Location: admin.php?message_type=" . urlencode($message_type) . "&message=" . urlencode($message));
    ob_end_flush();
    exit;
}

// Si la solicitud es GET (para mostrar el formulario de edición)
if ($id) {
    $stmt = $pdo->prepare("SELECT CI_US, nombre, apellido, email FROM usuarios WHERE CI_US=?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        header("Location: admin.php?message_type=error&message=" . urlencode("Usuario no encontrado para editar."));
        ob_end_flush();
        exit;
    }
} else {
    header("Location: admin.php?message_type=error&message=" . urlencode("ID de usuario no proporcionado para editar."));
    ob_end_flush();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Usuario - Panel de Administración</title>
  <link rel="stylesheet" href="editar.css">
</head>
<body>
  <?php
    if (isset($_GET['message_type']) && isset($_GET['message'])) {
        $msg_type = htmlspecialchars($_GET['message_type']);
        $msg = htmlspecialchars(urldecode($_GET['message']));
        echo "<div class='message-container $msg_type'>";
        echo $msg;
        echo "</div>";
    }
  ?>
  <form action="editar.php?id=<?= htmlspecialchars($usuario['CI_US']) ?>" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['CI_US']) ?>">
    <h2>Editar Usuario: <?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']) ?></h2>

    <label for="nombre">Nombre:</label>
    <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required><br>

    <label for="apellido">Apellido:</label>
    <input type="text" id="apellido" name="apellido" value="<?= htmlspecialchars($usuario['apellido'] ?? '') ?>" required><br>

    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required><br>

    <button type="submit">Guardar Cambios</button>
  </form>
</body>
</html>




