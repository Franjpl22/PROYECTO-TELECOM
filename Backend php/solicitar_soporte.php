<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Solicitante = $_POST['Solicitante'] ?? '';
    $Telefono = $_POST['Telefono'] ?? '';
    $tipo_mantenimiento = $_POST['tipo_mantenimiento'] ?? '';
    $Fecha = $_POST['Fecha'] ?? '';

    if ($Solicitante && $Telefono && $tipo_mantenimiento && $Fecha) {
        // Buscar el costo en la base de datos
        $stmt = $pdo->prepare("SELECT costo FROM soporte_tecnico WHERE tipo_mantenimiento = ?");
        $stmt->execute([$tipo_mantenimiento]);
        $costo = $stmt->fetchColumn();

        if ($costo !== false) {
            $stmt = $pdo->prepare("INSERT INTO solicitudes_soporte (Solicitante, Telefono, tipo_mantenimiento, Fecha, costo) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$Solicitante, $Telefono, $tipo_mantenimiento, $Fecha, $costo]);
            header("Location: pagina14.php?msg=soporte_ok");
            exit;
        } else {
            header("Location: pagina14.php?msg=soporte_error");
            exit;
        }
    } else {
        header("Location: pagina14.php?msg=soporte_error");
        exit;
    }
}
?>