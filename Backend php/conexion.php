<?php
$host = "localhost";
$db = "proyecto";
$user = "root";
$pass = "#123400";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     // Para asegurar que los strings se recuperan con el encoding correcto
    $pdo->exec("set names utf8");
} catch (PDOException $e) {
    die("Conexión fallida: " . $e->getMessage());
}
?>