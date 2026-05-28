function showInscritos(cursoId, cursoNombre) {
  fetch('admin11.php?curso_id=' + cursoId)
    .then(res => res.json())
    .then(data => {
      const main = document.querySelector('.main-content');
      let html = `<div class="top-bar"><h2>Inscritos en: ${cursoNombre}</h2>
                 <a href="#" class="btn btn-primary" onclick="location.reload()"><i class="fas fa-arrow-left"></i> Volver</a>
                 <button class="btn btn-primary" onclick="imprimirTabla('tabla-inscritos')"><i class="fas fa-print"></i> Imprimir</button>
                 </div>`;
      html += `<div class="card"><table id="tabla-inscritos"><tr><th>CI</th><th>Nombre</th><th>Apellido</th><th>Email</th></tr>`;
      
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