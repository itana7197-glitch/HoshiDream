<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();

$cat     = (string) ($_GET['cat'] ?? '');
$q       = trim((string) ($_GET['q'] ?? ''));
$sort    = (string) ($_GET['sort'] ?? 'destacados');
$ofertas = !empty($_GET['ofertas']);
$cats    = categories();

if ($cat !== '' && !isset($cats[$cat])) { $cat = ''; }
if (!in_array($sort, ['destacados', 'precio_asc', 'precio_desc', 'nombre'], true)) { $sort = 'destacados'; }

/* ---------- Vista 1: el catálogo dividido en secciones ---------- */
$showSections = ($cat === '' && !$ofertas && $q === '');

if ($showSections) {
    $counts = [];
    foreach ($db->query('SELECT category, COUNT(*) AS n FROM products WHERE active = 1 GROUP BY category')->fetchAll() as $r) {
        $counts[$r['category']] = (int) $r['n'];
    }
    $nOfertas = (int) $db->query('SELECT COUNT(*) FROM products WHERE active = 1 AND special_offer = 1')->fetchColumn();

    page_head('Catálogo');
    ?>
<section class="section">
  <div class="container">
    <h1 class="title">Catálogo</h1>
    <p class="lead-muted mb-4">Elige una sección para ver sus productos.</p>
    <div class="row g-4">
      <?php foreach ($cats as $name => $c): $cover = cover_image($name); ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <a class="sec-card <?= e($c['class']) ?> <?= $cover ? 'has-cover' : '' ?>" href="catalogo.php?cat=<?= urlencode($name) ?>#lista">
            <div class="sec-text">
              <div>
                <h2><?= e($name) ?></h2>
                <p><?= e($c['desc']) ?></p>
              </div>
              <div class="sec-foot">
                <span class="count"><?= (int) ($counts[$name] ?? 0) ?> producto(s)</span>
                <span class="go">Ver sección →</span>
              </div>
            </div>
            <?php if ($cover): ?><img class="sec-cover" src="<?= e($cover) ?>" alt="<?= e($name) ?>"><?php endif; ?>
          </a>
        </div>
      <?php endforeach; ?>
      <?php $coverOf = cover_image('ofertas'); ?>
      <div class="col-12 col-sm-6 col-lg-4">
        <a class="sec-card c-ofertas <?= $coverOf ? 'has-cover' : '' ?>" href="catalogo.php?ofertas=1#lista">
          <div class="sec-text">
            <div>
              <h2>Ofertas</h2>
              <p>Con 15 % extra al crear tu cuenta</p>
            </div>
            <div class="sec-foot">
              <span class="count"><?= $nOfertas ?> producto(s)</span>
              <span class="go">Ver sección →</span>
            </div>
          </div>
          <?php if ($coverOf): ?><img class="sec-cover" src="<?= e($coverOf) ?>" alt="Ofertas"><?php endif; ?>
        </a>
      </div>
    </div>
  </div>
</section>
<?php
    page_foot();
    exit;
}

/* ---------- Vista 2: productos de una sección (o resultados de búsqueda) ---------- */
$where  = ['active = 1'];
$params = [];
if ($cat !== '') { $where[] = 'category = ?'; $params[] = $cat; }
if ($ofertas)    { $where[] = 'special_offer = 1'; }
if ($q !== '')   { $where[] = '(name LIKE ? OR description LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }

$st = $db->prepare('SELECT * FROM products WHERE ' . implode(' AND ', $where));
$st->execute($params);
$items = $st->fetchAll();

/* El orden se hace aquí para que use el precio final (con descuento de miembro si aplica). */
usort($items, function (array $a, array $b) use ($sort): int {
    switch ($sort) {
        case 'precio_asc':  return price_for($a) <=> price_for($b) ?: strcasecmp($a['name'], $b['name']);
        case 'precio_desc': return price_for($b) <=> price_for($a) ?: strcasecmp($a['name'], $b['name']);
        case 'nombre':      return strcasecmp($a['name'], $b['name']);
        default:            return ((int) $b['special_offer'] <=> (int) $a['special_offer']) ?: strcasecmp($a['name'], $b['name']);
    }
});

if ($q !== '')      { $title = 'Resultados para "' . $q . '"'; }
elseif ($ofertas)   { $title = 'Ofertas'; }
else                { $title = $cat; }

page_head($title);
?>
<section class="section">
  <div class="container">
    <h1 class="title"><?= e($title) ?></h1>
    <div class="chips">
      <a class="chip back" href="catalogo.php">← Catálogo</a>
      <?php foreach ($cats as $name => $c): ?>
        <a class="chip <?= $cat === $name && !$ofertas ? 'on' : '' ?>" href="catalogo.php?cat=<?= urlencode($name) ?>#lista"><?= e($name) ?></a>
      <?php endforeach; ?>
      <a class="chip <?= $ofertas ? 'on' : '' ?>" href="catalogo.php?ofertas=1#lista">Ofertas</a>
    </div>

    <!-- action con #lista: al ordenar, la página se queda en la lista y no regresa al inicio -->
    <form class="sortbar" id="lista-form" method="get" action="catalogo.php#lista">
      <?php if ($cat !== ''): ?><input type="hidden" name="cat" value="<?= e($cat) ?>"><?php endif; ?>
      <?php if ($q !== ''): ?><input type="hidden" name="q" value="<?= e($q) ?>"><?php endif; ?>
      <?php if ($ofertas): ?><input type="hidden" name="ofertas" value="1"><?php endif; ?>
      <span><?= count($items) ?> producto(s)</span>
      <label>Ordenar por
        <select name="sort" onchange="this.form.submit()">
          <option value="destacados"  <?= $sort === 'destacados'  ? 'selected' : '' ?>>Destacados</option>
          <option value="precio_asc"  <?= $sort === 'precio_asc'  ? 'selected' : '' ?>>Precio: menor a mayor</option>
          <option value="precio_desc" <?= $sort === 'precio_desc' ? 'selected' : '' ?>>Precio: mayor a menor</option>
          <option value="nombre"      <?= $sort === 'nombre'      ? 'selected' : '' ?>>Nombre A–Z</option>
        </select>
      </label>
      <noscript><button class="btn btn-ghost btn-sm">Aplicar</button></noscript>
    </form>

    <div id="lista" class="catalog-list">
      <?php if (!$items): ?><p class="empty">No encontramos productos aquí. <a href="catalogo.php">Ver el catálogo</a></p><?php endif; ?>
      <div class="row g-4">
        <?php foreach ($items as $p): ?><div class="col-6 col-md-4 col-xl-3"><?php product_card($p); ?></div><?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<script>
/* Respaldo: si el navegador no respeta el #lista, baja a la lista después de ordenar. */
(function () {
  if (location.hash === '#lista') {
    var el = document.getElementById('lista-form');
    if (el) el.scrollIntoView({ block: 'start' });
  }
})();
</script>
<?php page_foot();
