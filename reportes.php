<?php
require __DIR__ . '/includes/reportes_base.php';
reporte_guard();
page_head('Reportes');
reporte_css();
?>
<section class="section rep-page">
  <div class="container">
    <div class="rep-banner rep-hero">
      <img class="chibi-deco b" src="img/chibi-amarilla.png" alt="">
      <img class="chibi-deco" src="img/chibi-rosa.png" alt="">
      <span class="rep-badge">✨ Sistema de administración</span>
      <h1>📊 Reportes</h1>
      <p>Consulta la información real guardada en la base de datos de la tienda.</p>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="rep-menu-card">
          <span class="emoji">📋</span>
          <h2>Reporte general</h2>
          <p>Todos los productos registrados, con su total.</p>
          <div><a class="btn-rep" href="reporte_general.php">Ver reporte</a></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="rep-menu-card pink">
          <span class="emoji">🔎</span>
          <h2>Reporte con filtros</h2>
          <p>Filtra los productos por categoría y disponibilidad.</p>
          <div><a class="btn-rep" href="reporte_filtros.php">Ver reporte</a></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="rep-menu-card yellow">
          <span class="emoji">📈</span>
          <h2>Reporte estadístico</h2>
          <p>Cantidad de productos por categoría y resumen general.</p>
          <div><a class="btn-rep" href="reporte_estadistico.php">Ver reporte</a></div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-0">
      <div class="col-md-4">
        <div class="rep-menu-card">
          <span class="emoji">👥</span>
          <h2>Usuarios registrados</h2>
          <p>Lista de las cuentas creadas en la tienda, con buscador.</p>
          <div><a class="btn-rep" href="usuarios.php">Ver usuarios</a></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="rep-menu-card pink">
          <span class="emoji">🐞</span>
          <h2>Fallas reportadas</h2>
          <p>Problemas que los usuarios reportan de la página.</p>
          <div><a class="btn-rep" href="fallas.php">Ver fallas</a></div>
        </div>
      </div>
    </div>

    <div class="rep-strip">
      <div><b>📅 Datos en vivo</b>Información directa de la base de datos</div>
      <div><b>🖨️ Listos para imprimir</b>Diseño optimizado para impresión</div>
      <div><b>🔒 Solo administrador</b>Acceso protegido</div>
    </div>

    <p class="mt-4"><a class="btn btn-ghost" href="index.php">🏠 Regresar al menú principal</a></p>
  </div>
</section>
<?php page_foot(); ?>
