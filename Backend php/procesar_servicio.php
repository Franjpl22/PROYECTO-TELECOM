<?php
require 'conexion.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'crear') {
            // Crear un nuevo servicio de soporte
            if (isset($_POST['tipo_mantenimiento'], $_POST['costo'])) {
                $stmt = $pdo->prepare("INSERT INTO soporte_tecnico (tipo_mantenimiento, costo) VALUES (?, ?)");
                $stmt->execute([$_POST['tipo_mantenimiento'], $_POST['costo']]);
                header("Location: admin11.php?gestion=soporte&msg=servicio_ok");
                    exit;
                } else {
                    header("Location: admin11.php?gestion=soporte&msg=servicio_error");
                    exit;
            }
            // Crear un nuevo alquiler
            if ($_POST['accion'] === 'crear' && isset($_POST['ID_espacio'], $_POST['Solicitante'], $_POST['Horario'], $_POST['evento'], $_POST['costo'])) {
                $stmt = $pdo->prepare("INSERT INTO alquiler_espacios (ID_espacio, Solicitante, Horario, evento, costo) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['ID_espacio'],
                    $_POST['Solicitante'],
                    $_POST['Horario'],
                    $_POST['evento'],
                    $_POST['costo']
                ]);
                header("Location: admin11.php?gestion=alquiler");
                exit;
            }
        } elseif ($_POST['accion'] === 'editar') {
            // Editar servicio de soporte
            if (isset($_POST['id'], $_POST['tipo_mantenimiento'], $_POST['costo'])) {
                $stmt = $pdo->prepare("UPDATE soporte_tecnico SET tipo_mantenimiento = ?, costo = ? WHERE id = ?");
                $stmt->execute([$_POST['tipo_mantenimiento'], $_POST['costo'], $_POST['id']]);
                header("Location: admin11.php?gestion=soporte");
                exit;
            }
            // Editar alquiler
            elseif (isset($_POST['id'], $_POST['ID_espacio'], $_POST['Solicitante'], $_POST['Horario'], $_POST['evento'], $_POST['costo'])) {
                $stmt = $pdo->prepare("UPDATE alquiler_espacios SET ID_espacio = ?, Solicitante = ?, Horario = ?, evento = ?, costo = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['ID_espacio'],
                    $_POST['Solicitante'],
                    $_POST['Horario'],
                    $_POST['evento'],
                    $_POST['costo'],
                    $_POST['id']
                ]);
                header("Location: admin11.php?gestion=alquiler");
                exit;
            }
        }
    }
}
// Si no se procesó correctamente, redirigir a admin
header("Location: admin11.php");
exit;
?>
<form method="POST" action="procesar_servicio.php">
    <input type="hidden" name="accion" value="crear_servicio">
    <div class="form-group">
        <label for="tipo_mantenimiento">Nombre del Servicio:</label>
        <input type="text" class="form-control" id="tipo_mantenimiento" name="tipo_mantenimiento" required>
    </div>
    <div class="form-group">
        <label for="costo">Costo ($):</label>
        <input type="number" step="0.01" min="0" class="form-control" id="costo" name="costo" required>
    </div>
    <button type="submit" class="btn btn-primary">Agregar Servicio</button>
</form>