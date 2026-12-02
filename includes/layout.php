<?php
function page_head(string $title): void
{
    $u = current_user();
    $msg = flash();
    $store = config()['store'];
    ?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · <?= e($store['name']) ?></title>
  <link rel="icon" type="image/png" href="img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<div class="ticker">
  <div class="container"><?= icon('envios', '🚚') ?> Envíos a todo México &nbsp;·&nbsp; <?= icon('pago-tarjeta', '💳') ?> Pago seguro &nbsp;·&nbsp; <?= icon('estrella', '✨') ?> 15 % de descuento en ofertas al crear tu cuenta</div>
</div>
<header class="topbar">
  <nav class="navbar navbar-expand-xl">
    <div class="container">
      <a class="brand" href="index.php"><img class="logo-nav" src="img/logo.png" alt="<?= e($store['name']) ?>"><span><?= e($store['name']) ?></span></a>
      <div class="nav-quick d-xl-none ms-auto me-2">
        <a class="nav-link cart-link" href="cart.php" aria-label="Carrito"><?= icon('carrito', '🛒') ?> <span class="cart-badge"><?= cart_count() ?></span></a>
      </div>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menú"><?= icon('menu', '☰') ?></button>
      <div class="collapse navbar-collapse" id="menu">
        <form class="search ms-xl-3 my-3 my-xl-0" action="catalogo.php" method="get">
          <input type="search" name="q" placeholder="Buscar figuras, manga, ropa…" value="<?= e($_GET['q'] ?? '') ?>" aria-label="Buscar">
          <button aria-label="Buscar"><?= icon('buscar', '🔍') ?></button>
        </form>
        <ul class="navbar-nav ms-xl-auto align-items-xl-center gap-xl-2">
          <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
          <li class="nav-item"><a class="nav-link" href="catalogo.php">Catálogo</a></li>
          <li class="nav-item"><a class="nav-link" href="ubicacion.php"><?= icon('ubicacion', '📍') ?> Ubicación</a></li>
          <?php if (is_admin()): ?>
          <li class="nav-item"><a class="nav-link" href="reportes.php">📊 Reportes</a></li>
          <?php endif; ?>
          <li class="nav-item d-none d-xl-block"><a class="nav-link cart-link" href="cart.php"><?= icon('carrito', '🛒') ?> Carrito <span class="cart-badge"><?= cart_count() ?></span></a></li>
          <?php if ($u): ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">👤 Mi cuenta</a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><span class="dropdown-item-text user">Hola, <?= e($u['name']) ?></span></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="reportar.php">🐞 Reportar falla</a></li>
                <li>
                  <form method="post" action="logout.php" class="m-0">
                    <input type="hidden" name="csrf" value="<?= csrf() ?>">
                    <button class="dropdown-item">Salir</button>
                  </form>
                </li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>
            <li class="nav-item"><a class="btn btn-star btn-sm" href="register.php">Crear cuenta</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<main>
<?php if ($msg): ?><div class="container pt-3"><div class="alert alert-success mb-0"><?= e($msg) ?></div></div><?php endif; ?>
<?php
}

function page_foot(): void
{
    $s = config()['store'];
    ?>
</main>
<section class="outro">
  <div class="container">
    <img class="chibi chibi-l" src="img/chibi-rosa.png" alt="">
    <div class="outro-text"><strong>¡Gracias por visitarnos!</strong><span>Vuelve pronto, siempre hay algo nuevo <?= icon('estrella', '✨') ?></span></div>
    <img class="chibi chibi-r" src="img/chibi-amarilla.png" alt="">
  </div>
</section>
<footer class="foot">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="brand mb-2"><img class="logo-nav" src="img/logo.png" alt=""><span><?= e($s['name']) ?></span></div>
        <p>Tu tienda de figuras, manga, ropa y accesorios de anime. Productos para coleccionistas y fans de corazón.</p>
        <div class="pay"><span><?= icon('pago-tarjeta', '💳') ?> Tarjeta</span><span><?= icon('pago-transferencia', '🏦') ?> Transferencia</span><span><?= icon('pago-efectivo', '🏪') ?> Efectivo en tienda</span></div>
      </div>
      <div class="col-6 col-lg-2">
        <h4>Tienda</h4>
        <ul>
          <?php foreach (categories() as $name => $c): ?>
            <li><a href="catalogo.php?cat=<?= urlencode($name) ?>"><?= e($name) ?></a></li>
          <?php endforeach; ?>
          <li><a href="catalogo.php?ofertas=1">Ofertas</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h4>Ayuda</h4>
        <ul>
          <li><a href="cart.php">Mi carrito</a></li>
          <li><a href="login.php">Mi cuenta</a></li>
          <li><a href="ubicacion.php">Cómo llegar</a></li>
          <li><a href="reportar.php">Reportar una falla</a></li>
          <li><a href="admin.php">Administración</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h4>Contacto</h4>
        <ul>
          <li><?= icon('ubicacion', '📍') ?> <?= e($s['address']) ?></li>
          <li><?= icon('telefono', '📞') ?> <?= e($s['phone']) ?></li>
          <li><?= icon('correo', '✉️') ?> <?= e($s['email']) ?></li>
          <?php foreach ($s['hours'] as $d => $h): ?><li><?= icon('horario', '🕒') ?> <?= e($d) ?>: <?= e($h) ?></li><?php endforeach; ?>
        </ul>
      </div>
    </div>
    <div class="copy">© <?= date('Y') ?> <?= e($s['name']) ?> · Todos los derechos reservados</div>
  </div>
</footer>
<a class="wa" href="https://wa.me/<?= e($s['whatsapp']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('whatsapp', '💬') ?></a>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}

function product_card(array $p): void
{
    $pr = price_for($p);
    $off = $pr < (float) $p['price'];
    $sold = (int) $p['stock'] <= 0;
    $member = round((float) $p['price'] * 0.85, 2);
    ?>
  <article class="pcard">
    <a class="pimg <?= e(category_class($p['category'])) ?>" href="product.php?id=<?= (int) $p['id'] ?>"><?= product_media($p) ?></a>
    <?php if ($sold): ?><span class="badge-tag sold">Agotado</span>
    <?php elseif (!empty($p['special_offer'])): ?><span class="badge-tag">Oferta</span><?php endif; ?>
    <div class="pbody">
      <small><?= e($p['category']) ?></small>
      <h3><a href="product.php?id=<?= (int) $p['id'] ?>"><?= e($p['name']) ?></a></h3>
      <div class="price"><?= money($pr) ?><?php if ($off): ?> <s><?= money($p['price']) ?></s><?php endif; ?></div>
      <?php if (!empty($p['special_offer']) && !current_user()): ?>
        <div class="member">Con tu cuenta: <strong><?= money($member) ?></strong></div>
      <?php endif; ?>
      <?php if (!$sold): ?>
        <form method="post" action="add.php">
          <input type="hidden" name="csrf" value="<?= csrf() ?>">
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <input type="hidden" name="back" value="<?= e(current_page()) ?>">
          <button class="btn btn-star w-100"><?= icon('carrito', '🛒') ?> Agregar</button>
        </form>
      <?php else: ?><button class="btn btn-ghost w-100" disabled>Agotado</button><?php endif; ?>
    </div>
  </article>
<?php
}

/** Mapa de OpenStreetMap con la ubicación de la tienda (coordenadas en config/config.php). */
function store_map(): void
{
    $s = config()['store'];
    $lat = (float) $s['lat'];
    $lng = (float) $s['lng'];
    $bbox = sprintf('%.5F,%.5F,%.5F,%.5F', $lng - 0.006, $lat - 0.004, $lng + 0.006, $lat + 0.004);
    $src = 'https://www.openstreetmap.org/export/embed.html?bbox=' . $bbox . '&layer=mapnik&marker=' . sprintf('%.5F', $lat) . '%2C' . sprintf('%.5F', $lng);
    $route = 'https://www.google.com/maps/dir/?api=1&destination=' . sprintf('%.5F', $lat) . ',' . sprintf('%.5F', $lng);
    ?>
  <div class="row g-4 align-items-stretch">
    <div class="col-lg-5">
      <div class="info-card h-100">
        <h3><?= icon('ubicacion', '📍') ?> <?= e($s['name']) ?></h3>
        <p><?= e($s['address']) ?></p>
        <p><?= icon('telefono', '📞') ?> <?= e($s['phone']) ?><br><?= icon('correo', '✉️') ?> <?= e($s['email']) ?></p>
        <h4>Horarios</h4>
        <ul class="hours">
          <?php foreach ($s['hours'] as $d => $h): ?><li><span><?= e($d) ?></span><strong><?= e($h) ?></strong></li><?php endforeach; ?>
        </ul>
        <a class="btn btn-star" href="<?= e($route) ?>" target="_blank" rel="noopener">Cómo llegar</a>
        <a class="btn btn-ghost" href="https://wa.me/<?= e($s['whatsapp']) ?>" target="_blank" rel="noopener">WhatsApp</a>
      </div>
    </div>
    <div class="col-lg-7">
      <iframe class="map" src="<?= e($src) ?>" loading="lazy" title="Mapa de la tienda"></iframe>
    </div>
  </div>
<?php
}
