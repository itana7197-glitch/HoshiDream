<?php
require __DIR__ . '/includes/reportes_base.php';

$db = database();

// Reporte 3a: cantidad de productos por categoría (COUNT + GROUP BY)
$sql = 'SELECT category, COUNT(*) AS total, SUM(stock) AS stock_total, AVG(price) AS precio_promedio
        FROM products
        GROUP BY category
        ORDER BY category ASC';
$porCategoria = $db->query($sql)->fetchAll();

// Reporte 3b: resumen general (COUNT con condiciones)
$sqlResumen = 'SELECT COUNT(*) AS total,
                      SUM(stock > 0) AS con_stock,
                      SUM(stock = 0) AS agotados,
                      SUM(special_offer = 1) AS ofertas,
                      SUM(active = 0) AS ocultos
               FROM products';
$r = $db->query($sqlResumen)->fetch();

// Reporte 3c: usuarios registrados
$usuarios = (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn();

$totalProductos = (int) ($r['total'] ?? 0);

$maxCat = 0;
foreach ($porCategoria as $f) { $maxCat = max($maxCat, (int) $f['total']); }

reporte_inicio('Reporte estadístico', '📈');
?>
      <div class="rep-stats">
        <div class="rep-stat"><span class="emoji">🛍️</span><span class="num"><?= $totalProductos ?></span><small>Productos</small></div>
        <div class="rep-stat"><span class="emoji">✅</span><span class="num"><?= (int) $r['con_stock'] ?></span><small>Con stock</small></div>
        <div class="rep-stat"><span class="emoji">⚠️</span><span class="num"><?= (int) $r['agotados'] ?></span><small>Agotados</small></div>
        <div class="rep-stat"><span class="emoji">🔥</span><span class="num"><?= (int) $r['ofertas'] ?></span><small>En oferta</small></div>
        <div class="rep-stat"><span class="emoji">🙈</span><span class="num"><?= (int) $r['ocultos'] ?></span><small>Ocultos</small></div>
        <div class="rep-stat"><span class="emoji">👤</span><span class="num"><?= $usuarios ?></span><small>Usuarios registrados</small></div>
      </div>

      <h2 class="h5 mb-3">Productos por categoría</h2>
      <div class="table-responsive">
        <table class="rep-table">
          <thead>
            <tr><th>Categoría</th><th>Cantidad de productos</th><th></th><th>Stock total</th><th>Precio promedio</th></tr>
          </thead>
          <tbody>
          <?php foreach ($porCategoria as $f): ?>
            <tr>
              <td><?= reporte_pill_categoria((string) $f['category']) ?></td>
              <td><strong><?= (int) $f['total'] ?></strong></td>
              <td style="width:30%"><div class="rep-bar"><i style="width:<?= $maxCat ? round(((int) $f['total'] / $maxCat) * 100) : 0 ?>%"></i></div></td>
              <td><?= (int) $f['stock_total'] ?></td>
              <td><?= money($f['precio_promedio']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$porCategoria): ?>
            <tr><td colspan="5" class="text-center py-4" style="color:var(--muted)">🔍 No hay productos registrados.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="rep-total">Total de productos: <b><?= $totalProductos ?></b></div>
<?php reporte_fin(); ?>
