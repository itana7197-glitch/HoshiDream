<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();
$id = (int) ($_GET['id'] ?? 0);
$s = $db->prepare('SELECT * FROM products WHERE id = ? AND active = 1');
$s->execute([$id]);
$p = $s->fetch();
if (!$p) {
    http_response_code(404);
    page_head('Producto no encontrado');
    echo '<section class="section"><div class="container"><p class="empty">Ese producto no existe. <a href="catalogo.php">Volver al catálogo</a></p></div></section>';
    page_foot();
    exit;
}
$rel = $db->prepare('SELECT * FROM products WHERE active = 1 AND category = ? AND id <> ? ORDER BY special_offer DESC, id LIMIT 4');
$rel->execute([$p['category'], $id]);
$related = $rel->fetchAll();

$pr = price_for($p);
$off = $pr < (float) $p['price'];
$sold = (int) $p['stock'] <= 0;
page_head($p['name']);
?>
<section class="section">
  <div class="container">
    <nav class="crumbs"><a href="index.php">Inicio</a> › <a href="catalogo.php?cat=<?= urlencode($p['category']) ?>"><?= e($p['category']) ?></a> › <?= e($p['name']) ?></nav>
    <div class="row g-5">
      <div class="col-md-6"><div class="pimg big <?= e(category_class($p['category'])) ?>"><?= product_media($p) ?></div></div>
      <div class="col-md-6">
        <small class="cat-label"><?= e($p['category']) ?></small>
        <h1 class="ptitle"><?= e($p['name']) ?></h1>
        <div class="price big-price"><?= money($pr) ?><?php if ($off): ?> <s><?= money($p['price']) ?></s> <span class="save">-15 %</span><?php endif; ?></div>
        <?php if (!empty($p['special_offer']) && !current_user()): ?>
          <p class="member">Crea tu cuenta y llévatelo en <strong><?= money(round((float) $p['price'] * 0.85, 2)) ?></strong>. <a href="register.php">Registrarme</a></p>
        <?php endif; ?>
        <p class="pdesc"><?= e($p['description']) ?></p>
        <p class="stock <?= $sold ? 'no' : 'yes' ?>"><?= $sold ? icon('agotado', '❌') . ' Agotado' : icon('disponible', '✅') . ' Disponible (' . (int) $p['stock'] . ' en existencia)' ?></p>
        <?php if (!$sold): ?>
        <form method="post" action="add.php" class="buy">
          <input type="hidden" name="csrf" value="<?= csrf() ?>">
          <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
          <input type="hidden" name="back" value="<?= e(current_page()) ?>">
          <input class="form-control qty" type="number" name="qty" value="1" min="1" max="<?= min(20, (int) $p['stock']) ?>">
          <button class="btn btn-star btn-lg"><?= icon('carrito', '🛒') ?> Agregar al carrito</button>
        </form>
        <?php endif; ?>
        <ul class="perks"><li><?= icon('envios', '🚚') ?> Envío gratis desde $999</li><li><?= icon('regalo', '🎁') ?> Empaque cuidado para coleccionables</li><li><?= icon('tienda', '🏪') ?> También puedes recogerlo en tienda</li></ul>
      </div>
    </div>
    <?php if ($related): ?>
      <h2 class="title mt-5">También te puede gustar</h2>
      <div class="row g-4">
        <?php foreach ($related as $r): ?><div class="col-6 col-lg-3"><?php product_card($r); ?></div><?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php page_foot();
