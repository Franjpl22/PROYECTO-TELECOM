<link rel="stylesheet" href="servicios.css">

<div class="container mt-4">
  <h3>Gestión de Soporte Técnico</h3>

  <a href="?seccion=form_soporte" class="btn btn-success no-print mb-2">➕ Agregar Soporte</a>

  <table class="table table-striped tabla-servicios">
    <thead class="thead-dark">
      <tr>
        <th>ID</th>
        <th>Solicitante</th>
        <th>Telefono</th>
        <th>Tipo de Mantenimiento</th>
        <th>Fecha</th>
        <th>Costo</th>
        <th class="no-print">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php
      include('conexion.php');
      $query = "SELECT * FROM soporte_tecnico";
      $result = mysqli_query($conn, $query);
      while ($row = mysqli_fetch_assoc($result)):
      ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['Solicitante'] ?></td>
          <td><?= $row['Telefono'] ?></td>
          <td><?= $row['tipo_mantenimiento'] ?></td>
          <td><?= $row['Fecha'] ?></td>
          <td>$<?= $row['costo'] ?></td>
          <td>
          <td>
            <a href="?seccion=form_soporte&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
            <a href="procesar_servicio.php?eliminar_soporte=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este registro?')">🗑️</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
