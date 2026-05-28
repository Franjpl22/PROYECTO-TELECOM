<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: login.php'); exit; }
require 'conexion.php';

// --- Agregar función para registrar en la bitácora ---
function registrar_bitacora($pdo, $usuario, $accion) {
    $stmt = $pdo->prepare("INSERT INTO bitacora (usuario, accion) VALUES (?, ?)");
    $stmt->execute([$usuario, $accion]);
}

// Eliminar profesor
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $pdo->prepare("SELECT nombre, email FROM profesores WHERE id=?");
    $stmt->execute([$id]);
    $prof = $stmt->fetch();
    if ($prof) {
        $pdo->prepare("DELETE FROM profesores WHERE id=?")->execute([$id]);
        registrar_bitacora($pdo, $_SESSION['admin'], "Eliminó profesor: {$prof['nombre']} ({$prof['email']})");
        header('Location: profesores.php?msg=eliminado');
        exit;
    }
}

// Actualizar profesor
if (isset($_POST['editar_id'])) {
    $id = intval($_POST['editar_id']);
    $nombre = trim($_POST['editar_nombre']);
    $email = trim($_POST['editar_email']);
    if ($nombre && $email) {
        $pdo->prepare("UPDATE profesores SET nombre=?, email=? WHERE id=?")->execute([$nombre, $email, $id]);
        registrar_bitacora($pdo, $_SESSION['admin'], "Editó profesor: $nombre ($email)");
        header('Location: profesores.php?msg=editado');
        exit;
    }
}

// Agregar profesor
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre'], $_POST['email']) && !isset($_POST['editar_id'])) {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    if ($nombre && $email) {
        $stmt = $pdo->prepare("INSERT INTO profesores (nombre, email) VALUES (?, ?)");
        $stmt->execute([$nombre, $email]);
        registrar_bitacora($pdo, $_SESSION['admin'], "Agregó profesor: $nombre ($email)");
        header('Location: profesores.php?msg=agregado');
        exit;
    }
}

// Listar profesores
$stmt = $pdo->query("SELECT * FROM profesores ORDER BY nombre");
$profesores = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Profesores</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f6fb; }
    .container { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.08); padding: 2rem; }
    h2 { color: #1d3557; text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
    th, td { padding: 0.8rem; border-bottom: 1px solid #e0e0e0; text-align: left; }
    th { background: #457b9d; color: #fff; }
    tr:hover { background: #f1f8ff; }
    .volver { display: inline-block; margin-top: 2rem; padding: 10px 20px; background: #1d3557; color: #fff; border-radius: 5px; text-decoration: none; }
    .volver:hover { background: #457b9d; }
    .form-prof { margin-top: 2rem; }
    .form-prof input { padding: 8px; margin-right: 10px; border-radius: 4px; border: 1px solid #ccc; }
    .form-prof button { padding: 8px 16px; background: #457b9d; color: #fff; border: none; border-radius: 4px; }
    .form-prof button:hover { background: #1d3557; }
    .acciones button, .acciones a { margin-right: 6px; }
    .edit-form { display:inline; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Profesores</h2>
    <?php if (isset($_GET['msg'])): ?>
      <div style="background:#d4edda;color:#155724;padding:10px 18px;border-radius:5px;margin:1rem 0;text-align:center;">
        <?php
          if ($_GET['msg'] === 'agregado') echo "Profesor agregado correctamente.";
          if ($_GET['msg'] === 'eliminado') echo "Profesor eliminado correctamente.";
          if ($_GET['msg'] === 'editado') echo "Profesor actualizado correctamente.";
        ?>
      </div>
    <?php endif; ?>
    <form class="form-prof" method="POST">
      <input name="nombre" placeholder="Nombre del profesor" required>
      <input name="email" type="email" placeholder="Email" required>
      <button type="submit">Agregar</button>
    </form>
    <table>
      <tr><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
      <?php foreach ($profesores as $prof): ?>
        <tr>
          <td>
            <?php if (isset($_GET['editar']) && $_GET['editar'] == $prof['id']): ?>
              <form method="POST" class="edit-form">
                <input type="hidden" name="editar_id" value="<?= $prof['id'] ?>">
                <input name="editar_nombre" value="<?= htmlspecialchars($prof['nombre']) ?>" required>
          </td>
          <td>
                <input name="editar_email" type="email" value="<?= htmlspecialchars($prof['email']) ?>" required>
          </td>
          <td class="acciones">
                <button type="submit">Guardar</button>
                <a href="profesores.php">Cancelar</a>
              </form>
            <?php else: ?>
              <?= htmlspecialchars($prof['nombre']) ?>
          </td>
          <td><?= htmlspecialchars($prof['email']) ?></td>
          <td class="acciones">
            <a href="profesores.php?editar=<?= $prof['id'] ?>">Editar</a>
            <a href="profesores.php?eliminar=<?= $prof['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este profesor?')">Eliminar</a>
          </td>
            <?php endif; ?>
        </tr>
      <?php endforeach; ?>
    </table>
    <a href="admin11.php" class="volver">Volver al panel</a>
  </div>
</body>
</html>
