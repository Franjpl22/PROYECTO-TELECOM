<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require 'conexion.php';

// Obtener profesores y espacios
$profesores = $pdo->query("SELECT id, nombre FROM profesores")->fetchAll();
$espacios = $pdo->query("SELECT id, nombre FROM espacios")->fetchAll();


// Procesar operaciones CRUD para cursos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        if ($_POST['accion'] === 'crear_curso') {
            $nombre = $_POST['nombre'];
            $fecha_inicio = $_POST['fecha_inicio'];
            $fecha_fin = $_POST['fecha_fin'];
            $cupos = intval($_POST['cupos']);
            $costo = (float)$_POST['costo'];
            $descripcion = $_POST['descripcion'];
            $horario = $_POST['horario'];
            $profesor_id = intval($_POST['profesor_id']);
            $IDC_espacio = intval($_POST['espacio_id']);
            $stmt = $pdo->prepare("INSERT INTO cursos (nombre, cupos, IDC_espacio, costo, fecha_inicio, fecha_fin, profesor_id, descripcion, horario) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $cupos, $IDC_espacio, $costo, $fecha_inicio, $fecha_fin, $profesor_id, $descripcion, $horario]);
            $curso_id = $pdo->lastInsertId();
            // Manejar imagen si se subió
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                $destino = __DIR__ . "/img_cursos/curso_{$curso_id}." . strtolower($ext);
                move_uploaded_file($_FILES['imagen']['tmp_name'], $destino);
            }
            header("Location: admin11.php?gestion=cursos");
            exit;
        } elseif ($_POST['accion'] === 'editar_curso') {
            $id = intval($_POST['id']);
            $nombre = $_POST['nombre'];
            $fecha_inicio = $_POST['fecha_inicio'];
            $fecha_fin = $_POST['fecha_fin'];
            $cupos = intval($_POST['cupos']);
            $costo = (float)$_POST['costo'];
            $descripcion = $_POST['descripcion'];
            $horario = $_POST['horario'];
            $profesor_id = intval($_POST['profesor_id']);
            $IDC_espacio = intval($_POST['espacio_id']);
            $stmt = $pdo->prepare("UPDATE cursos SET nombre=?, cupos=?, IDC_espacio=?, costo=?, fecha_inicio=?, fecha_fin=?, profesor_id=?, descripcion=?, horario=? WHERE id=?");
            $stmt->execute([$nombre, $cupos, $IDC_espacio, $costo, $fecha_inicio, $fecha_fin, $profesor_id, $descripcion, $horario, $id]);
            // Manejar imagen si se subió
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                $destino = __DIR__ . "/img_cursos/curso_{$id}." . strtolower($ext);
                move_uploaded_file($_FILES['imagen']['tmp_name'], $destino);
            }
            // Eliminar imagen si se solicitó
            if (isset($_POST['eliminar_imagen']) && $_POST['eliminar_imagen'] == '1') {
                foreach (['jpg','jpeg','png','gif','webp'] as $ext) {
                    $file = __DIR__ . "/img_cursos/curso_{$id}.{$ext}";
                    if (file_exists($file)) unlink($file);
                }
            }
            header("Location: admin11.php?gestion=cursos");
            exit;
        }
    }
}

if (isset($_GET['eliminar_curso'])) {
    $id = intval($_GET['eliminar_curso']);
    $stmt = $pdo->prepare("DELETE FROM cursos WHERE id = ?");
    $stmt->execute([$id]);
    // Eliminar imagen asociada
    foreach (['jpg','jpeg','png','gif','webp'] as $ext) {
        $file = __DIR__ . "/img_cursos/curso_{$id}.{$ext}";
        if (file_exists($file)) unlink($file);
    }
    //header("Location: admin11.php?gestion=cursos");
   // exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        // Crear servicio técnico
        if ($_POST['accion'] === 'crear') {
            if (isset($_POST['tipo_mantenimiento'], $_POST['Fecha'], $_POST['costo'])) {
                $stmt = $pdo->prepare("INSERT INTO soporte_tecnico (tipo_mantenimiento, Fecha, costo) VALUES (?, ?, ?)");
                $stmt->execute([
                    $_POST['tipo_mantenimiento'],
                    $_POST['Fecha'],
                    $_POST['costo']
                ]);
               // header("Location: admin11.php?gestion=soporte&msg=servicio_ok");
               // exit;
            }
            // Crear un nuevo alquiler
            elseif (isset($_POST['ID_espacio'], $_POST['evento'], $_POST['Horario'], $_POST['costo'])) {
                $stmt = $pdo->prepare("INSERT INTO alquiler_espacios (ID_espacio, evento, Horario, costo) VALUES (?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['ID_espacio'],
                    $_POST['evento'],
                    $_POST['Horario'],
                    $_POST['costo']
                ]);
                //header("Location: admin11.php?gestion=alquiler&msg=alquiler_ok");
                //exit;
            }
        }
        // Editar servicio técnico
        elseif ($_POST['accion'] === 'editar') {
            if (isset($_POST['id'], $_POST['tipo_mantenimiento'], $_POST['Fecha'], $_POST['costo'])) {
                $stmt = $pdo->prepare("UPDATE soporte_tecnico SET tipo_mantenimiento = ?, Fecha = ?, costo = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['tipo_mantenimiento'],
                    $_POST['Fecha'],
                    $_POST['costo'],
                    $_POST['id']
                ]);
                //header("Location: admin11.php?gestion=soporte&msg=servicio_edit_ok");
                //exit;
            }
            // Editar alquiler
            elseif (isset($_POST['id'], $_POST['ID_espacio'], $_POST['evento'], $_POST['Horario'], $_POST['costo'])) {
                $stmt = $pdo->prepare("UPDATE alquiler_espacios SET ID_espacio = ?, evento = ?, Horario = ?, costo = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['ID_espacio'],
                    $_POST['evento'],
                    $_POST['Horario'],
                    $_POST['costo'],
                    $_POST['id']
                ]);
                //header("Location: admin11.php?gestion=alquiler&msg=alquiler_edit_ok");
                //exit;
            }
        }
    }
}
//header("Location: admin11.php");
//exit;

// Procesar eliminaciones
if (isset($_GET['eliminar_soporte'])) {
    $id = intval($_GET['eliminar_soporte']);
    $stmt = $pdo->prepare("DELETE FROM soporte_tecnico WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin11.php?gestion=soporte");
    exit;
}
if (isset($_GET['eliminar_alquiler'])) {
    $id = intval($_GET['eliminar_alquiler']);
    $stmt = $pdo->prepare("DELETE FROM alquiler_espacios WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin11.php?gestion=alquiler");
    exit;
}

// Recuperar datos
if (isset($_GET['gestion']) && $_GET['gestion'] === 'soporte') {
    $soporte_tecnico = $pdo->query("SELECT * FROM soporte_tecnico")->fetchAll();
}
if (isset($_GET['gestion']) && $_GET['gestion'] === 'alquiler') {
    $alquiler_espacios = $pdo->query("SELECT * FROM alquiler_espacios")->fetchAll();
    $espacios = $pdo->query("SELECT * FROM espacios")->fetchAll();
}

// Si es petición AJAX para inscritos por curso
if (isset($_GET['curso_id'])) {
    header('Content-Type: application/json');
    $curso_id = intval($_GET['curso_id']);
    $stmt = $pdo->prepare("SELECT u.CI_US, u.nombre, u.apellido, u.email 
                          FROM inscripciones i 
                          JOIN usuarios u ON i.usuario_id = u.CI_US 
                          WHERE i.curso_id = ?");
    $stmt->execute([$curso_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// Obtener cursos para el sidebar
$cursos = $pdo->query("SELECT c.id, c.nombre FROM cursos c ORDER BY c.nombre")->fetchAll();
$usuarios = $pdo->query("SELECT * FROM usuarios")->fetchAll();

// Si estamos en gestión de cursos, obtener todos los datos de cursos con nombres de profesor y espacio
if (isset($_GET['gestion']) && $_GET['gestion'] === 'cursos') {
    $cursos_gestion = $pdo->query("
        SELECT c.*, p.nombre AS profesor_nombre, e.nombre AS espacio_nombre 
        FROM cursos c
        LEFT JOIN profesores p ON c.profesor_id = p.id
        LEFT JOIN espacios e ON c.IDC_espacio = e.id
    ")->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administración</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="css/ad11.css">
  <script>
    let selectedCurso = null;
    
    function toggleSidebar() {
      const sidebar = document.querySelector('.sidebar');
      sidebar.classList.toggle('closed');
    }
    
    function showInscritos(cursoId, cursoNombre) {
      fetch('admin11.php?curso_id=' + cursoId)
        .then(res => res.json())
        .then(data => {
          const main = document.querySelector('.main-content');
          let html = `<div class="top-bar"><h2>Inscritos en: ${cursoNombre}</h2><a href="#" class="btn btn-primary" onclick="location.reload()"><i class="fas fa-arrow-left"></i> Volver</a></div>`;
          html += `<div class="card"><table><tr><th>CI</th><th>Nombre</th><th>Apellido</th><th>Email</th></tr>`;
          
          if (data.length === 0) {
            html += '<tr><td colspan="4" style="text-align: center; padding: 2rem;"><em>No hay inscritos en este curso.</em></td></tr>';
          } else {
            data.forEach(u => {
              html += `<tr><td>${u.CI_US}</td><td>${u.nombre}</td><td>${u.apellido}</td><td>${u.email}</td></tr>`;
            });
          }
          
          html += '</table></div>';
          main.innerHTML = html;
        });
    }
    
    function showGestionCursos() {
      location.href = 'admin11.php?gestion=cursos';
    }
    
    function editarCurso(id) {
      // Obtener la fila de la tabla por el ID del curso
      const filas = document.querySelectorAll('#tabla-cursos tbody tr');
      let filaCurso = null;
      
      for (let fila of filas) {
        if (fila.cells[0].textContent == id) {
          filaCurso = fila;
          break;
        }
      }
      
      if (!filaCurso) return;
      
      // Obtener los datos de los atributos data-
      const profesorId = filaCurso.getAttribute('data-profesor-id');
      const espacioId = filaCurso.getAttribute('data-espacio-id');
      
      // Llenar el formulario de edición
      document.getElementById('editar_id').value = id;
      document.getElementById('editar_nombre').value = filaCurso.cells[1].textContent;
      
      // Fechas - ya están en formato YYYY-MM-DD en los data attributes
      document.getElementById('editar_fecha_inicio').value = filaCurso.getAttribute('data-fecha-inicio');
      document.getElementById('editar_fecha_fin').value = filaCurso.getAttribute('data-fecha-fin');
      
      document.getElementById('editar_cupos').value = filaCurso.cells[4].textContent;
      document.getElementById('editar_costo').value = filaCurso.cells[5].textContent.replace('$', '').trim();
      document.getElementById('editar_descripcion').value = filaCurso.cells[6].textContent;
      document.getElementById('editar_horario').value = filaCurso.cells[7].textContent;
      
      // Seleccionar profesor y espacio
      document.getElementById('editar_profesor_id').value = profesorId;
      document.getElementById('editar_espacio_id').value = espacioId;
      
      // Mostrar el formulario de edición
      document.getElementById('form-edicion').style.display = 'block';
      
      // Desplazar hacia el formulario
      document.getElementById('form-edicion').scrollIntoView({ behavior: 'smooth' });
    }
    
    // Activar botón de gestión de cursos si estamos en esa sección
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('gestion') === 'cursos') {
        document.querySelector('.gestion-cursos-btn').classList.add('active');
      }
    });
  </script>
</head>
<body>
<div class="container">
  <nav class="sidebar">
    <button class="toggle-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
    <h3><i class="fas fa-book"></i> Cursos</h3>
    <ul>
      <?php foreach ($cursos as $curso): ?>
        <li>
          <button class="curso-btn" onclick="showInscritos(<?= $curso['id'] ?>, '<?= htmlspecialchars($curso['nombre'], ENT_QUOTES) ?>')">
            <i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($curso['nombre']) ?>
          </button>
        </li>
      <?php endforeach; ?>
    </ul>

    <a href="admin11.php?gestion=soporte" class="btn"><i class="fas fa-tools"></i> Soporte Técnico</a>
    <a href="admin11.php?gestion=alquiler" class="btn"><i class="fas fa-building"></i> Alquiler de Espacios</a>
    <button class="btn gestion-cursos-btn" onclick="showGestionCursos()">
      <i class="fas fa-cogs"></i> Gestionar Cursos
    </button>

    <a href="profesores.php" class="btn"><i class="fas fa-chalkboard-teacher"></i> Profesores</a>
    <a href="asignar_profesor14.php" class="btn"><i class="fas fa-user-tag"></i> Asignar Profesor</a>
    <a href="bitacora.php" class="btn"><i class="fas fa-history"></i> Bitácora</a>
    <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i> Cerrar sesión</a>
  </nav>
  
  <div class="main-content">
    <?php if (isset($_GET['gestion']) && $_GET['gestion'] === 'cursos'): ?>
      <div class="top-bar">
<!-- Botón para imprimir inscritos por curso -->
<button class="btn btn-outline-primary" onclick="imprimirInscritos()">🖨️ Imprimir inscritos por curso</button>

<!-- Plantilla oculta para imprimir inscritos por curso -->
<div id="plantilla-inscritos" style="display:none;">
    <h2>Usuarios inscritos por curso</h2>
    <?php foreach ($cursos_gestion as $curso): ?>
        <h3><?= htmlspecialchars($curso['nombre']) ?></h3>
        <table border="1" cellpadding="5" cellspacing="0" style="width:100%;margin-bottom:2rem;">
            <thead>
                <tr>
                    <th>CI</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->prepare("SELECT u.CI_US, u.nombre, u.apellido, u.email 
                                       FROM inscripciones i 
                                       JOIN usuarios u ON i.usuario_id = u.CI_US 
                                       WHERE i.curso_id = ?");
                $stmt->execute([$curso['id']]);
                $usuarios_inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($usuarios_inscritos as $usuario):
                ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['CI_US']) ?></td>
                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                    <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endforeach; ?>
</div>

<script>
function imprimirInscritos() {
    var plantilla = document.getElementById('plantilla-inscritos').innerHTML;
    var ventana = window.open('', '', 'height=700,width=900');
    ventana.document.write('<html><head><title>Inscritos por curso</title>');
    ventana.document.write('<style>body{font-family:Arial;} table{border-collapse:collapse;width:100%;} th,td{border:1px solid #333;padding:5px;}</style>');
    ventana.document.write('</head><body>');
    ventana.document.write(plantilla);
    ventana.document.write('</body></html>');
    ventana.document.close();
    ventana.print();
}
</script>
        <h2><i class="fas fa-cogs"></i> Gestión de Cursos</h2>
        <a href="admin11.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Volver</a>
      </div>
      
      <div class="card">
        <h3><i class="fas fa-plus-circle"></i> Añadir Nuevo Curso</h3>
        <form enctype="multipart/form-data" method="POST">
          <input type="hidden" name="accion" value="crear_curso">
          <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" required>
          </div>
          <div class="grid-2">
            <div class="form-group">
                <label>Fecha de inicio:</label>
                <input type="date" name="fecha_inicio" required>
            </div>
            <div class="form-group">
                <label>Fecha de fin:</label>
                <input type="date" name="fecha_fin" required>
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
                <label>Costo ($):</label>
                <input type="number" name="costo" step="0.01" min="0" required>
            </div>
            <div class="form-group">
                <label>Profesor:</label>
                <select name="profesor_id" required>
                    <option value="">Seleccione un profesor</option>
                    <?php foreach ($profesores as $prof): ?>
                        <option value="<?= $prof['id'] ?>"><?= htmlspecialchars($prof['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
                <label>Cupos:</label>
                <input type="number" name="cupos" min="1" required>
            </div>
            <div class="form-group">
                <label>Espacio:</label>
                <select name="espacio_id" required>
                    <option value="">Seleccione un espacio</option>
                    <?php foreach ($espacios as $espacio): ?>
                        <option value="<?= $espacio['id'] ?>"><?= htmlspecialchars($espacio['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
          </div>
          <div class="form-group">
            <label>Horario:</label>
            <input type="text" name="horario" placeholder="Ej: Lunes y Miércoles 18:00-20:00">
          </div>
          <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion"></textarea>
          </div>
          <div class="form-group">
            <label>Imagen del curso (opcional):</label>
            <input type="file" name="imagen" accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Crear Curso</button>
        </form>
      </div>
      
      <div class="card">
        <h3><i class="fas fa-list"></i> Lista de Cursos</h3>
        <table id="tabla-cursos">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Fecha Inicio</th>
              <th>Fecha Fin</th>
              <th>Cupos</th>
              <th>Costo</th>
              <th>Descripción</th>
              <th>Horario</th>
              <th>Profesor</th>
              <th>Espacio</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cursos_gestion as $curso): ?>
              <tr data-profesor-id="<?= $curso['profesor_id'] ?>"
                  data-espacio-id="<?= $curso['IDC_espacio'] ?>"
                  data-fecha-inicio="<?= $curso['fecha_inicio'] ?>"
                  data-fecha-fin="<?= $curso['fecha_fin'] ?>">
                <td><?= $curso['id'] ?></td>
                <td>
      <?php
      $img_path = null;
      foreach(['jpg','jpeg','png','gif','webp'] as $ext) {
        $try = "img_cursos/curso_{$curso['id']}.{$ext}";
        if (file_exists($try)) { $img_path = $try; break; }
      }
      ?>
      <?php if ($img_path): ?>
        <img src="<?= $img_path ?>" alt="Imagen curso" style="max-width:60px;max-height:60px;border-radius:6px;display:block;margin-bottom:4px;">
      <?php endif; ?>
      <?= htmlspecialchars($curso['nombre']) ?>
    </td>
                <td><?= date('d/m/Y', strtotime($curso['fecha_inicio'])) ?></td>
                <td><?= date('d/m/Y', strtotime($curso['fecha_fin'])) ?></td>
                <td><?= $curso['cupos'] ?></td>
                <td><?= number_format($curso['costo'], 2) ?> $</td>
                <td><?= htmlspecialchars($curso['descripcion']) ?></td>
                <td><?= htmlspecialchars($curso['horario']) ?></td>
                <td><?= $curso['profesor_nombre'] ?? 'N/A' ?></td>
                <td><?= $curso['espacio_nombre'] ?? 'N/A' ?></td>
                <td>
                  <button class="btn btn-sm" onclick="editarCurso(<?= $curso['id'] ?>)">
                    <i class="fas fa-edit"></i> Editar
                  </button>
                  <a class="btn btn-sm btn-danger" 
                     href="admin11.php?gestion=cursos&eliminar_curso=<?= $curso['id'] ?>" 
                     onclick="return confirm('¿Estás seguro de eliminar este curso?')">
                    <i class="fas fa-trash"></i> Eliminar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      
      <div class="card" id="form-edicion" style="display:none;">
        <h3><i class="fas fa-edit"></i> Editar Curso</h3>
        <form enctype="multipart/form-data" method="POST">
          <input type="hidden" name="accion" value="editar_curso">
          <input type="hidden" name="id" id="editar_id">
          <div class="form-group">
            <label>Nombre:</label>
            <input type="text" name="nombre" id="editar_nombre" required>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label>Fecha de inicio:</label>
              <input type="date" name="fecha_inicio" id="editar_fecha_inicio" required>
            </div>
            <div class="form-group">
              <label>Fecha de fin:</label>
              <input type="date" name="fecha_fin" id="editar_fecha_fin" required>
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label>Cupos:</label>
              <input type="number" name="cupos" id="editar_cupos" min="1" required>
            </div>
            <div class="form-group">
              <label>Costo ($):</label>
              <input type="number" name="costo" step="0.01" min="0" id="editar_costo" required>
            </div>
          </div>
          <div class="grid-2">
            <div class="form-group">
              <label>Profesor:</label>
              <select name="profesor_id" id="editar_profesor_id" required>
                <option value="">Seleccione un profesor</option>
                <?php foreach ($profesores as $prof): ?>
                  <option value="<?= $prof['id'] ?>"><?= htmlspecialchars($prof['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group">
              <label>Espacio:</label>
              <select name="espacio_id" id="editar_espacio_id" required>
                <option value="">Seleccione un espacio</option>
                <?php foreach ($espacios as $espacio): ?>
                  <option value="<?= $espacio['id'] ?>"><?= htmlspecialchars($espacio['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label>Horario:</label>
            <input type="text" name="horario" id="editar_horario" placeholder="Ej: Lunes y Miércoles 18:00-20:00">
          </div>
          <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion" id="editar_descripcion"></textarea>
          </div>
          <div class="form-group">
            <label>Imagen del curso (opcional):</label>
            <input type="file" name="imagen" accept="image/*">
            <div id="imagen-actual"></div>
            <label><input type="checkbox" name="eliminar_imagen" value="1"> Eliminar imagen actual</label>
          </div>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Actualizar Curso</button>
          <button type="button" class="btn" onclick="document.getElementById('form-edicion').style.display='none'">
            <i class="fas fa-times"></i> Cancelar
          </button>
        </form>
      </div>
    <?php else: ?>
      <div class="top-bar">
        <h2><i class="fas fa-users"></i> Usuarios Registrados</h2>
      </div>
      
      <div class="card">
        <table>
          <thead>
            <tr>
              <th>CI</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Email</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($usuarios as $u): ?>
              <tr>
                <td><?= $u['CI_US'] ?></td>
                <td><?= $u['nombre'] ?></td>
                <td><?= $u['apellido'] ?></td>
                <td><?= $u['email'] ?></td>
                <td>
                  <a class="btn btn-sm" href="editar12.php?id=<?= $u['CI_US'] ?>">
                    <i class="fas fa-edit"></i> Editar
                  </a>
                  <a class="btn btn-sm btn-danger" 
                     href="eliminar.php?id=<?= $u['CI_US'] ?>" 
                     onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                    <i class="fas fa-trash"></i> Eliminar
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['gestion']) && $_GET['gestion'] === 'soporte'): ?>
    <!-- Sección de Soporte Técnico -->
    <div class="top-bar">
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'servicio_ok'): ?>
            <div class="alert-success">¡Servicio técnico agregado correctamente!</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'servicio_edit_ok'): ?>
            <div class="alert-success">¡Servicio técnico editado correctamente!</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'servicio_del_ok'): ?>
            <div class="alert-success">¡Servicio técnico eliminado correctamente!</div>
        <?php endif; ?>        <h2><i class="fas fa-tools"></i> Gestión de Servicios Técnicos</h2>
        <a href="admin11.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>

    <div class="card">
        <h4>Agregar Nuevo Servicio Técnico</h4>
        <form method="POST" action="admin11.php?gestion=soporte">
            <input type="hidden" name="accion" value="crear">
            <div class="form-group">
                <label for="tipo_mantenimiento">Nombre del Servicio:</label>
                <input type="text" class="form-control" id="tipo_mantenimiento" name="tipo_mantenimiento" required>
            </div>
            <div class="form-group">
                <label for="Fecha">Fecha:</label>
                <input type="date" class="form-control" id="fecha" name="Fecha" required>
            </div>
            <div class="form-group">
                <label for="costo">Costo ($):</label>
                <input type="number" step="0.01" min="0" class="form-control" id="costo" name="costo" required>
            </div>         
            <button type="submit" class="btn btn-primary">Agregar Servicio</button>
        </form>
    </div>

    <!-- Lista de solicitudes de soporte técnico -->
    <div class="card" style="margin-top:2rem;">
        <h4>Solicitudes de Soporte Técnico</h4>
        <?php
$solicitudes = $pdo->query("SELECT * FROM solicitudes_soporte ORDER BY Fecha DESC")->fetchAll();
?>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Solicitante</th>
      <th>Teléfono</th>
      <th>Tipo de Servicio</th>
      <th>Fecha</th>
      <th>Costo</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($solicitudes as $solicitud): ?>
      <tr>
        <td><?= $solicitud['id'] ?></td>
        <td><?= htmlspecialchars($solicitud['Solicitante']) ?></td>
        <td><?= htmlspecialchars($solicitud['Telefono']) ?></td>
        <td><?= htmlspecialchars($solicitud['tipo_mantenimiento']) ?></td>
        <td><?= htmlspecialchars($solicitud['Fecha']) ?></td>
        <td>$<?= $solicitud['costo'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
    </div>
    <!-- Lista de servicios técnicos -->
    <div class="card">
    <h4>Lista de Servicios Técnicos</h4>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Servicio</th>
                <th>Fecha</th>
                <th>Costo</th>
                <th class="no-print">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($soporte_tecnico as $servicio): ?>
            <tr>
                <td><?= $servicio['id'] ?></td>
                <td><?= htmlspecialchars($servicio['tipo_mantenimiento']) ?></td>
                <td><?= htmlspecialchars($servicio['Fecha']) ?></td>
                <td>$<?= number_format($servicio['costo'], 2) ?></td>
                <td class="no-print">
                    <a href="admin11.php?gestion=soporte&accion=editar_servicio&id=<?= $servicio['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                    <a href="admin11.php?gestion=soporte&eliminar_soporte=<?= $servicio['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este servicio?')">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Formulario para editar servicio técnico -->
<?php if (isset($_GET['accion']) && $_GET['accion'] === 'editar_servicio' && isset($_GET['id'])): 
    $id_servicio = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM soporte_tecnico WHERE id = ?");
    $stmt->execute([$id_servicio]);
    $servicio_editar = $stmt->fetch();
?>
<div class="card mt-4">
    <h4>Editar Servicio Técnico</h4>
    <form method="POST" action="admin11.php?gestion=soporte">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= $servicio_editar['id'] ?>">
        <div class="form-group">
            <label for="tipo_mantenimiento">Nombre del Servicio:</label>
            <input type="text" class="form-control" id="tipo_mantenimiento" name="tipo_mantenimiento" value="<?= htmlspecialchars($servicio_editar['tipo_mantenimiento']) ?>" required>
        </div>
        <div class="form-group">
            <label for="Fecha">Fecha:</label>
            <input type="date" class="form-control" id="Fecha" name="Fecha" value="<?= $servicio_editar['Fecha'] ?>" required>
        </div>
        <div class="form-group">
            <label for="costo">Costo ($):</label>
            <input type="number" step="0.01" min="0" class="form-control" id="costo" name="costo" value="<?= $servicio_editar['costo'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
        <a href="admin11.php?gestion=soporte" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?php endif; ?>
    <?php elseif (isset($_GET['gestion']) && $_GET['gestion'] === 'alquiler'): ?>


    <!-- Sección de Alquiler de Espacios -->
    <div class="top-bar">
        <h2><i class="fas fa-building"></i> Gestión de Alquiler de Espacios</h2>
        <a href="admin11.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Volver</a>
    </div>
    <div class="card">
        <a href="?gestion=alquiler&accion=crear" class="btn btn-success no-print mb-2">➕ Agregar Alquiler</a>
        <table class="table table-striped tabla-servicios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Espacio</th>
                    <th>Evento</th>
                    <th>Duración (horas)</th>
                    <th>Costo</th>
                    <th class="no-print">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alquiler_espacios as $alquiler): 
                    $espacio_nombre = '';
                    foreach ($espacios as $espacio) {
                        if ($espacio['id'] == $alquiler['ID_espacio']) {
                            $espacio_nombre = $espacio['nombre'];
                            break;
                        }
                    }
                ?>
                <tr>
                    <td><?= $alquiler['id'] ?></td>
                    <td><?= $espacio_nombre ?></td>
                    <td><?= $alquiler['evento'] ?></td>
                    <td><?= $alquiler['Horario'] ?></td>
                    <td>$<?= $alquiler['costo'] ?></td>
                    <td class="no-print">
                        <a href="?gestion=alquiler&accion=editar&id=<?= $alquiler['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <a href="admin11.php?gestion=alquiler&eliminar_alquiler=<?= $alquiler['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este alquiler?')">🗑️</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <!-- Formulario para crear/editar alquiler -->
        <?php if (isset($_GET['accion']) && ($_GET['accion'] === 'crear' || $_GET['accion'] === 'editar')): ?>
            <?php
            if (isset($_GET['id']) && $_GET['accion'] === 'editar') {
                $id_alquiler = intval($_GET['id']);
                $stmt = $pdo->prepare("SELECT * FROM alquiler_espacios WHERE id = ?");
                $stmt->execute([$id_alquiler]);
                $alquiler_editar = $stmt->fetch();
            }
            ?>
            <div class="mt-4">
                <h4><?= ($_GET['accion'] === 'crear') ? 'Agregar Nuevo Alquiler' : 'Editar Alquiler' ?></h4>
                <form method="POST" action="admin11.php?gestion=alquiler">
                    <input type="hidden" name="accion" value="<?= $_GET['accion'] ?>">
                    <?php if ($_GET['accion'] === 'editar'): ?>
                        <input type="hidden" name="id" value="<?= $alquiler_editar['id'] ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="ID_espacio">Espacio:</label>
                        <select class="form-control" id="ID_espacio" name="ID_espacio" required>
                            <option value="">Seleccionar espacio</option>
                            <?php foreach ($espacios as $espacio): ?>
                                <option value="<?= $espacio['id'] ?>" 
                                    <?= isset($alquiler_editar) && $alquiler_editar['ID_espacio'] == $espacio['id'] ? 'selected' : '' ?>>
                                    <?= $espacio['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="evento">Evento:</label>
                        <input type="text" class="form-control" id="evento" name="evento" 
                               value="<?= isset($alquiler_editar) ? $alquiler_editar['evento'] : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="Horario">Horario (fecha y hora):</label>
                        <input type="datetime-local" class="form-control" id="Horario" name="Horario" 
                               value="<?= isset($alquiler_editar) ? date('Y-m-d\TH:i', strtotime($alquiler_editar['Horario'])) : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="costo_alquiler">Costo ($):</label>
                        <input type="number" step="0.01" min="0" class="form-control" id="costo_alquiler" name="costo" 
                               value="<?= isset($alquiler_editar) ? $alquiler_editar['costo'] : '' ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="admin11.php?gestion=alquiler" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Lista de solicitudes de alquiler de espacios -->
    <div class="card" style="margin-top:2rem;">
        <h4>Solicitudes de Alquiler de Espacios</h4>
        <?php
        $solicitudes = $pdo->query("SELECT * FROM solicitudes_alquiler ORDER BY ID DESC")->fetchAll();
        ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Solicitante</th>
                    <th>Teléfono</th>
                    <th>Evento</th>
                    <th>Horas</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($solicitudes as $solicitud): ?>
                <tr>
                    <td><?= $solicitud['ID'] ?></td>
                    <td><?= htmlspecialchars($solicitud['Solicitante']) ?></td>
                    <td><?= htmlspecialchars($solicitud['Num_Telefono']) ?></td>
                    <td><?= htmlspecialchars($solicitud['evento']) ?></td>
                    <td><?= htmlspecialchars($solicitud['Horas']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php elseif (isset($_GET['gestion']) && $_GET['gestion'] === 'cursos'): ?>
    <!-- ... (sección de cursos existente) ... -->
<?php else: ?>
    <!-- ... (sección de usuarios existente) ... -->
<?php endif; ?>
  </div>
</div>
</body>
</html>