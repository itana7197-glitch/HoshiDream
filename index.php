<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();

$offers = $db->query('SELECT * FROM products WHERE active = 1 AND special_offer = 1 AND stock > 0 ORDER BY id LIMIT 4')->fetchAll();
$perCat = [];
$st = $db->prepare('SELECT * FROM products WHERE active = 1 AND category = ? ORDER BY special_offer DESC, id LIMIT 6');
foreach (categories() as $name => $c) {
    $st->execute([$name]);
    $perCat[$name] = $st->fetchAll();
}

page_head('Figuras, manga, ropa y accesorios');
?>
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-7">
        <span class="hero-pill"><?= icon('estrella', '✨') ?> Nuevos productos cada semana</span>
        <h1>Todo para tu colección favorita</h1>
        <p>Figuras, manga, ropa y accesorios de tus series favoritas. Crea tu cuenta y obtén <strong>15 % de descuento</strong> en productos en oferta.</p>
        <a class="btn btn-star btn-lg" href="catalogo.php">Ver catálogo</a>
        <a class="btn btn-light btn-lg ms-2" href="ubicacion.php"><?= icon('ubicacion', '📍') ?> Visítanos</a>
      </div>
      <div class="col-lg-5 d-none d-lg-block">
        <div class="hero-art">
          <img class="hero-logo" src="img/logo.png" alt="Hoshi Dream">
          <img class="chibi chibi-l" src="img/chibi-rosa.png" alt="">
          <img class="chibi chibi-r" src="img/chibi-amarilla.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>

<section class="benefits">
  <div class="container">
    <div class="row g-3">
      <div class="col-6 col-lg-3"><div class="benefit"><span><?= icon('envios', '🚚') ?></span><div><strong>Envíos a todo México</strong><small>Gratis desde $999</small></div></div></div>
      <div class="col-6 col-lg-3"><div class="benefit"><span><?= icon('pago', '🔒') ?></span><div><strong>Pago seguro</strong><small>Tarjeta o transferencia</small></div></div></div>
      <div class="col-6 col-lg-3"><div class="benefit"><span><?= icon('regalo', '🎁') ?></span><div><strong>Empaque de regalo</strong><small>Cuidamos tus coleccionables</small></div></div></div>
      <div class="col-6 col-lg-3"><div class="benefit"><span><?= icon('tienda', '🏪') ?></span><div><strong>Tienda física</strong><small>Ven a conocernos</small></div></div></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="title">Explora por categoría</h2>
    <div class="row g-3">
      <?php foreach (categories() as $name => $c): ?>
        <div class="col-6 col-lg-3">
          <a class="cat-tile <?= e($c['class']) ?>" href="#<?= e(strtolower($name)) ?>">
            <span class="emoji"><?= icon(strtolower($name), $c['emoji']) ?></span>
            <strong><?= e($name) ?></strong>
            <small><?= e($c['desc']) ?></small>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($offers): ?>
<section class="section band">
  <div class="container">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
      <h2 class="title m-0"><?= icon('ofertas', '🔥') ?> Ofertas de la semana</h2>
      <a class="more" href="catalogo.php?ofertas=1">Ver todas →</a>
    </div>
    <div class="row g-4 mt-1">
      <?php foreach ($offers as $p): ?><div class="col-6 col-lg-3"><?php product_card($p); ?></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php foreach (categories() as $name => $c): ?>
<section class="section" id="<?= e(strtolower($name)) ?>">
  <div class="container">
    <div class="sec-head <?= e($c['class']) ?>">
      <div><span class="emoji"><?= icon(strtolower($name), $c['emoji']) ?></span> <h2><?= e($name) ?></h2><small><?= e($c['desc']) ?></small></div>
      <a class="btn btn-light btn-sm" href="catalogo.php?cat=<?= urlencode($name) ?>">Ver todo</a>
    </div>
    <?php if (!$perCat[$name]): ?><p class="empty">Pronto agregaremos productos en esta sección.</p><?php endif; ?>
    <div class="row g-4">
      <?php foreach ($perCat[$name] as $p): ?><div class="col-6 col-md-4 col-xl-2"><?php product_card($p); ?></div><?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section band" id="ubicacion">
  <div class="container">
    <h2 class="title"><?= icon('ubicacion', '📍') ?> Encuentra nuestra tienda</h2>
    <?php store_map(); ?>
  </div>
</section>
<?php page_foot();
