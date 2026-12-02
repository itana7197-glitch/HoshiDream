<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
page_head('Ubicación');
?>
<section class="section">
  <div class="container">
    <h1 class="title"><?= icon('ubicacion', '📍') ?> Visita nuestra tienda</h1>
    <p class="lead-muted">Ven a conocer nuestras figuras, manga y ropa en persona.</p>
    <?php store_map(); ?>
  </div>
</section>
<?php page_foot();
