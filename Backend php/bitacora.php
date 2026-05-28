<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
require 'conexion.php';
$stmt = $pdo->query("SELECT * FROM bitacora ORDER BY fecha DESC");
$logs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bitácora del Sistema</title>
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6fb; margin: 0; padding: 0; }
    .container { max-width: 900px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); padding: 2rem; }
    h2 { color: #1d3557; text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
    th, td { padding: 0.9rem; border-bottom: 1px solid #e0e0e0; text-align: left; }
    th { background: #457b9d; color: #fff; }
    tr:hover { background: #f1f8ff; }
    .volver { display: inline-block; margin-top: 2rem; padding: 10px 20px; background: #1d3557; color: #fff; border-radius: 5px; text-decoration: none; transition: background 0.2s; }
    .volver:hover { background: #457b9d; }
    @media (max-width: 600px) {
      .container { padding: 0.5rem; }
      table, th, td { font-size: 0.95rem; }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Bitácora del Sistema</h2>
    <table>
      <tr><th>Usuario</th><th>Acción</th><th>Fecha</th></tr>
      <?php foreach ($logs as $log): ?>
        <tr>
          <td><?= htmlspecialchars($log['usuario']) ?></td>
          <td><?= htmlspecialchars($log['accion']) ?></td>
          <td><?= $log['fecha'] ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <a href="admin11.php" class="volver">Volver al panel</a>
  </div>
</body>
</html>
