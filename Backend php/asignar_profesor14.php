<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
require 'conexion.php';

// Función para registrar en la bitácora
function registrar_bitacora($pdo, $usuario, $accion) {
    $stmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion) VALUES (?, ?)");
    $stmt->execute([$usuario, $accion]);
}

// Obtener cursos y profesores
$cursos = $pdo->query("SELECT c.id, c.nombre, p.nombre AS profesor FROM cursos c LEFT JOIN profesores p ON c.profesor_id = p.id ORDER BY c.nombre")->fetchAll();
$profesores = $pdo->query("SELECT * FROM profesores ORDER BY nombre")->fetchAll();

// Asignar profesor a curso
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['curso_id'], $_POST['profesor_id'])) {
    $curso_id = intval($_POST['curso_id']);
    $profesor_id = intval($_POST['profesor_id']);
    $stmt = $pdo->prepare("UPDATE cursos SET profesor_id=? WHERE id=?");
    $stmt->execute([$profesor_id, $curso_id]);
    registrar_bitacora($pdo, $_SESSION['usuario'], "Asignó profesor ID $profesor_id al curso ID $curso_id");
    header('Location: asignar_profesor14.php?msg=asignado');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asignar Profesor a Curso</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6fb; }
    .container { max-width: 800px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); padding: 2rem; }
    h2 { color: #1d3557; text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
    th, td { padding: 0.8rem; border-bottom: 1px solid #e0e0e0; text-align: left; }
    th { background: #457b9d; color: #fff; }
    tr:hover { background: #f1f8ff; }
    .volver { display: inline-block; margin-top: 2rem; padding: 10px 20px; background: #1d3557; color: #fff; border-radius: 5px; text-decoration: none; }
    .volver:hover { background: #457b9d; }
    .form-asig { margin-top: 2rem; }
    .form-asig select { padding: 8px; margin-right: 10px; border-radius: 4px; border: 1px solid #ccc; }
    .form-asig button { padding: 8px 16px; background: #457b9d; color: #fff; border: none; border-radius: 4px; }
    .form-asig button:hover { background: #1d3557; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Asignar Profesor a Curso</h2>
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'asignado'): ?>
      <div style="background:#d4edda;color:#155724;padding:12px 18px;border-radius:6px;margin:1rem 0;text-align:center;font-weight:bold;border:1px solid #c3e6cb;">
        ¡Profesor asignado correctamente!
      </div>
    <?php endif; ?>
    <form class="form-asig" method="POST">
      <select name="curso_id" required>
        <option value="">Seleccione un curso</option>
        <?php foreach ($cursos as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="profesor_id" required>
        <option value="">Seleccione un profesor</option>
        <?php foreach ($profesores as $p): ?>
          <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit">Asignar</button>
    </form>
    <table>
      <tr><th>Curso</th><th>Profesor Asignado</th></tr>
      <?php foreach ($cursos as $c): ?>
        <tr>
          <td><?= htmlspecialchars($c['nombre']) ?></td>
          <td><?= $c['profesor'] ? htmlspecialchars($c['profesor']) : '<span style="color:#888">Sin asignar</span>' ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <a href="admin11.php" class="volver">Volver al panel</a>
  </div>
</body>
</html>
