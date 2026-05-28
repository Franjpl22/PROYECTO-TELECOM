<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Solicitante = $_POST['Solicitante'] ?? '';
    $Num_Telefono = $_POST['Num_Telefono'] ?? '';
    $evento = $_POST['evento'] ?? '';
    $Horas = $_POST['Horas'] ?? '';

    if ($Solicitante && $Num_Telefono && $evento && $Horas) {
        $stmt = $pdo->prepare("INSERT INTO solicitudes_alquiler (Solicitante, Num_Telefono, evento, Horas) VALUES (?, ?, ?, ?)");
        $stmt->execute([$Solicitante, $Num_Telefono, $evento, $Horas]);
        header("Location: pagina14.php?msg=alquiler_ok");
        exit;
    } else {
        header("Location: pagina14.php?msg=alquiler_error");
        exit;
    }
}
?>