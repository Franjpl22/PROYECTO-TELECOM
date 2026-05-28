<link rel="stylesheet" href="servicios.css">

<div class="container mt-4">
  <h3>Gestión de Alquiler de Espacios</h3>

  <a href="?seccion=form_alquiler" class="btn btn-success no-print mb-2">➕ Agregar Alquiler</a>
  <button onclick="window.print()" class="btn btn-outline-primary no-print mb-2 ml-2">🖨️ Imprimir</button>

  <table class="table table-striped tabla-servicios">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>ID Espacio</th>
        <th>Evento</th>
        <th>Duración</th>
        <th>Costo</th>
        <th class="no-print">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      include('conexion.php');
      $query = "SELECT * FROM alquiler_espacios";
      $result = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($result)):
      ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['ID_espacio'] ?></td>
          <td><?= $row['evento'] ?></td>
          <td><?= $row['duracion'] ?></td>
          <td>$<?= $row['costo'] ?></td>
          <td>
            <a href="?seccion=form_alquiler&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
            <a href="procesar_servicio.php?eliminar_alquiler=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">🗑️</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
