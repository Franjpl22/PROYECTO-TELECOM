<?php
ob_start();
require_once 'conexion.php';

function registrar_bitacora($pdo, $usuario, $accion) {
    try {
        $stmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion) VALUES (?, ?)");
        $stmt->execute([$usuario, $accion]);
    } catch (PDOException $e) {
        error_log("Error al registrar en bitácora: " . $e->getMessage());
    }
}

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errores = [];

    // Sanitizar entradas
    $cedula = filter_input(INPUT_POST, 'cedula', FILTER_SANITIZE_NUMBER_INT);
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $apellido = filter_input(INPUT_POST, 'apellido', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $tipo = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING);
    $comentarios = filter_input(INPUT_POST, 'comentarios', FILTER_SANITIZE_STRING);
    $source = filter_input(INPUT_POST, 'source', FILTER_SANITIZE_STRING);

    // Definir URL de redirección
    $redirect_url = ($source === 'existe') ? 'existe.php' : 'formulario.php';

    // Validaciones
    if (empty($cedula) || !preg_match('/^[0-9]{7,8}$/', $cedula)) {
        $errores[] = "La cédula debe tener 7 u 8 dígitos numéricos.";
    }
    
    if ($source !== 'existe') {
        if (empty($nombre)) $errores[] = "El nombre es obligatorio.";
        if (empty($apellido)) $errores[] = "El apellido es obligatorio.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Correo electrónico no válido.";
    }
    
    if (empty($tipo)) {
        $errores[] = "Debe seleccionar un curso o servicio.";
    }

    if (!empty($errores)) {
        $message_type = 'error';
        $message = implode("<br>", $errores);
        header("Location: $redirect_url?message_type=$message_type&message=" . urlencode($message));
        exit;
    }

    try {
        $pdo->beginTransaction();
        $usuario_id = null;

        // Verificar usuario existente
        $stmt = $pdo->prepare("SELECT CI_US FROM usuarios WHERE CI_US = ? OR email = ?");
        $stmt->execute([$cedula, $email]);
        $usuario_existente = $stmt->fetch();

        if ($usuario_existente) {
            $usuario_id = $usuario_existente['CI_US'];
            if ($source !== 'existe') {
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre=?, apellido=?, email=? WHERE CI_US=?");
                $stmt->execute([$nombre, $apellido, $email, $cedula]);
                $message = "¡Datos actualizados e inscripción realizada!";
            } else {
                $message = "¡Inscripción realizada con éxito!";
            }
        } else {
            if ($source === 'formulario') {
                $stmt = $pdo->prepare("INSERT INTO usuarios (CI_US, nombre, apellido, email) VALUES (?, ?, ?, ?)");
                $stmt->execute([$cedula, $nombre, $apellido, $email]);
                $usuario_id = $cedula;
                $message = "¡Registro e inscripción exitosos!";
                registrar_bitacora($pdo, "$nombre $apellido", "Nuevo registro: $cedula");
            } else {
                throw new Exception("Usuario no registrado. Complete el formulario de registro primero.");
            }
        }

        // Procesar inscripción según el tipo seleccionado
        if (strpos($tipo, 'curso_') === 0) {
            // Extraer el ID del curso
            $curso_id = intval(str_replace('curso_', '', $tipo));
            // Verifica que el curso exista
            $stmt = $pdo->prepare("SELECT id FROM cursos WHERE id = ? LIMIT 1");
            $stmt->execute([$curso_id]);
            $servicio_id = $stmt->fetchColumn();
            $columna = 'curso_id';
        } else {
            switch ($tipo) {
                case 'alquiler':
                    $stmt = $pdo->prepare("SELECT id FROM alquiler_espacios LIMIT 1");
                    $stmt->execute();
                    $servicio_id = $stmt->fetchColumn();
                    $columna = 'alquiler_id';
                    break;
                case 'tecnico':
                    $stmt = $pdo->prepare("SELECT id FROM soporte_tecnico LIMIT 1");
                    $stmt->execute();
                    $servicio_id = $stmt->fetchColumn();
                    $columna = 'soporte_id';
                    break;
                default:
                    throw new Exception("Tipo de servicio no válido.");
            }
        }

        if ($servicio_id && $usuario_id) {
            $stmt = $pdo->prepare("INSERT INTO inscripciones (usuario_id, $columna, fecha_registro) VALUES (?, ?, NOW())");
            $stmt->execute([$usuario_id, $servicio_id]);
            registrar_bitacora($pdo, "$nombre $apellido", "Inscripción en $tipo");
        } else {
            throw new Exception("Error al procesar la inscripción: servicio no encontrado");
        }

        $pdo->commit();
        $message_type = 'success';
    } catch (Exception $e) {
        $pdo->rollBack();
        $message_type = 'error';
        $message = $e->getMessage();
    }

    header("Location: $redirect_url?message_type=$message_type&message=" . urlencode($message));
    exit;
}
?>