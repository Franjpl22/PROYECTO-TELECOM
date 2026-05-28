<?php
ob_start(); // Iniciar el buffer de salida
require 'conexion.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    ob_end_flush();
    exit;
}

$message = '';
$message_type = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // Asegurarse de que la función registrar_bitacora esté definida o incluida
        if (!function_exists('registrar_bitacora')) {
            function registrar_bitacora($pdo_conn, $usuario, $accion) {
                $stmt = $pdo_conn->prepare("INSERT INTO bitacora (usuario, accion) VALUES (?, ?)");
                $stmt->execute([$usuario, $accion]);
            }
        }

        $pdo->beginTransaction(); // Iniciar transacción

        // **SOLO ELIMINAR EL USUARIO - NO ELIMINA LAS INSCRIPCIONES**
        $stmt_usuario = $pdo->prepare("DELETE FROM usuarios WHERE CI_US = ?");
        $deleted = $stmt_usuario->execute([$id]);

        if ($deleted) {
            if (function_exists('registrar_bitacora')) {
                registrar_bitacora($pdo, $_SESSION['admin'], "Eliminó usuario CI: $id (manteniendo inscripciones)");
            }
            $message = "Usuario con cédula $id eliminado correctamente (inscripciones asociadas no fueron eliminadas).";
            $message_type = 'success';
            $pdo->commit(); // Confirmar la transacción
        } else {
            $message = "No se pudo eliminar el usuario con cédula $id. Es posible que no exista o haya un problema.";
            $message_type = 'error';
            $pdo->rollBack(); // Revertir si la eliminación del usuario falló
        }

    } catch (PDOException $e) {
        $pdo->rollBack(); // Revertir si ocurre cualquier error en la transacción
        $message_type = 'error';
        // Este mensaje te dirá si falló por una restricción de clave foránea
        $message = "Error de base de datos al intentar eliminar usuario: " . $e->getMessage() . " (Código: " . $e->getCode() . "). Es probable que existan inscripciones asociadas que impiden la eliminación directa.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $message_type = 'error';
        $message = "Ocurrió un error inesperado: " . $e->getMessage();
    }
} else {
    $message_type = 'error';
    $message = "ID de usuario no proporcionado para la eliminación.";
}

// Redireccionar a admin.php con el mensaje
header("Location: admin.php?message_type=" . urlencode($message_type) . "&message=" . urlencode($message));
ob_end_flush();
exit;
?>