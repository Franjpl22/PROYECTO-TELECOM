<?php
require_once 'conexion.php';
// Obtener cursos con profesor, cupos, costo, fecha y cantidad de inscritos
$cursos = $pdo->query("SELECT c.*, p.nombre AS profesor_nombre, p.email AS profesor_email, c.descripcion FROM cursos c LEFT JOIN profesores p ON c.profesor_id = p.id")->fetchAll();
$inscritos = [];
foreach ($cursos as $curso) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscripciones WHERE curso_id = ?");
    $stmt->execute([$curso['id']]);
    $inscritos[$curso['id']] = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CIS Y TELECOM - Cursos y Servicios</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="css/paginacis.css" />
  <style>
    .boton-reinscripcion {
    display: block;
    text-align: center;
    width: 100px;
    height: 40px;
    margin-top: 10px;
    background-color: #ff5e00ff; /* Un color azul para diferenciarlo */
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    font-size: small;
    transition: background-color 0.3s ease;
}

.boton-reinscripcion:hover {
    background-color: #ff8a54ff;
}

  </style>
</head>
   
<body>
  <header>
    <img src="img_cursos/UPTAG.JPG" alt="Logo Universidad" style="height: 80px; margin-right: auto;" />
    <div>
      <h1>CIS Y TELECOM</h1>
      <p>Ofrecemos cursos, asesorias, alquiler y servicio tecnico</p>
    </div>
  </header>
  <div class="admin">
   <a href="admin11.php" class="boton">Admin</a>
  </div>
    <?php
    // Bloque para mostrar mensajes de éxito/error/advertencia
    if (isset($_GET['message_type']) && isset($_GET['message'])) {
        $message_type = htmlspecialchars($_GET['message_type']);
        $message = htmlspecialchars(urldecode($_GET['message']));

        $color = ($message_type === 'success') ? 'green' : (($message_type === 'error') ? 'red' : 'orange');
        echo "<div style='padding: 10px; margin: 1rem auto; max-width: 1100px; border-radius: 5px;
        background-color: rgba(255,255,255,0.9); border: 1px solid $color; color: $color; text-align: center;'>";
        echo $message;
        echo "</div>";
    }
    ?>
    <?php
$msg = $_GET['msg'] ?? '';
if ($msg === 'alquiler_ok') {
    echo '<div class="alert-success">¡Solicitud de alquiler enviada correctamente!</div>';
} elseif ($msg === 'alquiler_error') {
    echo '<div class="alert-error">Error: Complete todos los campos para solicitar alquiler.</div>';
} elseif ($msg === 'soporte_ok') {
    echo '<div class="alert-success">¡Solicitud de soporte técnico enviada correctamente!</div>';
} elseif ($msg === 'soporte_error') {
    echo '<div class="alert-error">Error: Complete todos los campos para solicitar soporte técnico.</div>';
}
?>
  <div class="container">
    <section id="cursos">
      <h2>Cursos Disponibles</h2>
      <div class="grid">
        <?php
     foreach ($cursos as $curso): ?>
  <div class="card curso-tooltip">
    <?php
    $img_path = null;
    foreach(['jpg','jpeg','png','gif','webp'] as $ext) {
      $try = "img_cursos/curso_{$curso['id']}.{$ext}";
      if (file_exists($try)) { $img_path = $try; break; }
    }
    ?>
    <?php if ($img_path): ?>
      <img src="<?= $img_path ?>" alt="Imagen del curso">
    <?php elseif (stripos($curso['nombre'], 'web') !== false): ?>
      <img src="html.jpg" alt="curso de html,css y js">
    <?php elseif (stripos($curso['nombre'], 'redes') !== false): ?>
      <img src="redes.jpg" alt="curso de redes">
    <?php elseif (stripos($curso['nombre'], 'soporte') !== false): ?>
      <img src="SPT.jpg" alt="curso de soporte">
    <?php endif; ?>
    <h3><?= htmlspecialchars($curso['nombre']) ?></h3>
    <div class="info-curso">
      <p class="cupos">Cupos disponibles: <?= $curso['cupos'] - $inscritos[$curso['id']] ?> / <?= $curso['cupos'] ?></p>
    </div>
    <a class="inscribirse-btn" href="formulario.php?curso=<?= urlencode($curso['nombre']) ?>">Inscribirse</a>
    <span class="tooltip-curso">
      <b>Descripción:</b> <?= htmlspecialchars($curso['descripcion'] ?? 'Sin descripción.') ?><br>
      <b>Profesor:</b> <?= $curso['profesor_nombre'] ? htmlspecialchars($curso['profesor_nombre']) : '<em>No asignado</em>' ?><br>
      <b>Fecha de inicio:</b> <?= date('d/m/Y', strtotime($curso['fecha_inicio'])) ?> <br>
      <b>Fecha de fin:</b><?= date('d/m/Y', strtotime($curso['fecha_fin'])) ?><br>
      <b>Costo:</b> <?= number_format($curso['costo'], 2) ?> $
    </span>
  </div>
<?php endforeach; ?>
      </div>
    </section>
   
    <section id="servicios" style="margin-top:3rem;">
      <h2>Servicios</h2>
      <?php
require 'conexion.php';
$soporte_tecnico = $pdo->query("SELECT * FROM soporte_tecnico")->fetchAll();
$alquiler_espacios = $pdo->query("SELECT * FROM alquiler_espacios")->fetchAll();
$espacios = $pdo->query("SELECT * FROM espacios")->fetchAll();
?>

<!-- Servicios de Soporte Técnico -->
<div class="servicios-lista">
  <h2>Servicios de Soporte Técnico</h2>
  <ul>
    <?php foreach ($soporte_tecnico as $servicio): ?>
      <li><?= $servicio['tipo_mantenimiento'] ?> - $<?= $servicio['costo'] ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<!-- Formulario para solicitar soporte técnico -->
<form action="solicitar_soporte.php" method="POST" class="servicio-form">
  <label for="Solicitante">Solicitante:</label>
  <input type="text" name="Solicitante" id="Solicitante" required>
  <label for="Telefono">Teléfono:</label>
  <input type="text" name="Telefono" id="Telefono" required>
  <label for="tipo_mantenimiento">Tipo de Mantenimiento:</label>
  <select name="tipo_mantenimiento" id="tipo_mantenimiento" required>
    <option value="">Seleccione un servicio</option>
    <?php foreach ($soporte_tecnico as $servicio): ?>
      <option value="<?= htmlspecialchars($servicio['tipo_mantenimiento']) ?>">
        <?= htmlspecialchars($servicio['tipo_mantenimiento']) ?> - $<?= $servicio['costo'] ?>
      </option>
    <?php endforeach; ?>
  </select>
  <label for="Fecha">Fecha:</label>
  <input type="date" name="Fecha" id="Fecha" required>
  <button type="submit">Solicitar</button>
</form>

<!-- Alquiler de Espacios -->
<div class="alquiler-lista">
  <h2>Alquiler de Espacios Disponibles</h2>
  <ul>
    <?php foreach ($alquiler_espacios as $alquiler): 
      $espacio_nombre = '';
      foreach ($espacios as $esp) {
        if ($esp['id'] == $alquiler['ID_espacio']) {
          $espacio_nombre = $esp['nombre'];
          break;
        }
      }
    ?>
      <li><?= $espacio_nombre ?> - <?= $alquiler['evento'] ?> (<?= $alquiler['Horario'] ?>) - $<?= $alquiler['costo'] ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<!-- Formulario para solicitar alquiler -->
<form action="solicitar_alquiler.php" method="POST" class="alquiler-form">
  <h3>Solicitar Alquiler</h3>
  <label for="ID_espacio">Espacio:</label>
  <select name="ID_espacio" id="ID_espacio" required>
    <option value="">Seleccione un espacio</option>
    <?php foreach ($espacios as $esp): ?>
      <option value="<?= $esp['id'] ?>"><?= htmlspecialchars($esp['nombre']) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="evento">Evento:</label>
  <input type="text" name="evento" id="evento" required>
  <label for="Horas">Duración (horas):</label>
  <input type="number" name="Horas" id="Horas" min="1" required>
  <label for="Solicitante">Solicitante:</label>
  <input type="text" name="Solicitante" id="Solicitante" required>
  <label for="Num_Telefono">Teléfono:</label>
  <input type="text" name="Num_Telefono" id="Num_Telefono" required>
  <button type="submit">Solicitar</button>
</form>

  <div class="registro">
<p>Si ya estas registrado, solo presiona aqui.</p> <br><br>
<a href="existe.php" class="boton-reinscripcion"> Formulario</a>
<br>
  </div>
<footer>
<p> Contactanos: <a href="http://"></a></p>
<a href="https://creativecommons.org" style="text-decoration: none; color:white">CIS Y TELECOM</a> © 2025 by 
<a href="https://creativecommons.org" style="text-decoration: none; color:white"  >GrupoTSU</a> is licensed under 
<a href="https://creativecommons.org/licenses/by-sa/4.0/" style="text-decoration: none; color:white">Creative Commons Attribution-ShareAlike 4.0 International</a>
<img src="https://mirrors.creativecommons.org/presskit/icons/cc.svg" alt="" style="max-width: 1em;max-height:1em;margin-left: .2em;">
<img src="https://mirrors.creativecommons.org/presskit/icons/by.svg" alt="" style="max-width: 1em;max-height:1em;margin-left: .2em;">
<img src="https://mirrors.creativecommons.org/presskit/icons/sa.svg" alt="" style="max-width: 1em;max-height:1em;margin-left: .2em;">
S
</footer>

</body>
</html>







