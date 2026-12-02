<?php
/**
 * Reportes de productos (general, por categoría y estadístico) con el diseño de Hoshi Dream.
 *   1. General      -> todos los productos
 *   2. Por categoría-> filtro con WHERE category = ?
 *   3. Estadístico  -> COUNT / SUM / AVG con GROUP BY
 */
require __DIR__ . '/includes/reportes_base.php';

// Los reportes son información interna: solo el administrador (admin.php) puede verlos.
reporte_guard();

$db   = database();
$cats = categories();

// Recibir los filtros enviados por GET
$tipo      = (string) ($_GET['tipo'] ?? 'general');
$categoria = (string) ($_GET['categoria'] ?? '');

if (!in_array($tipo, ['general', 'categoria', 'estadistico'], true)) {
    $tipo = 'general';
}
if ($categoria !== '' && !isset($cats[$categoria])) {
    $categoria = '';
}

$titulos = [
    'general'     => 'Reporte general de productos',
    'categoria'   => 'Reporte de productos por categoría',
    'estadistico' => 'Reporte estadístico por categoría',
];
$emojis = ['general' => '📋', 'categoria' => '🔎', 'estadistico' => '📈'];

$filas = [];
$total = 0;
$maxCat = 0;

if ($tipo === 'estadistico') {
    $sql = 'SELECT category, COUNT(*) AS total, SUM(stock) AS stock_total, AVG(price) AS precio_promedio
            FROM products
            GROUP BY category
            ORDER BY category ASC';
    $filas = $db->query($sql)->fetchAll();
    foreach ($filas as $f) {
        $total += (int) $f['total'];
        $maxCat = max($maxCat, (int) $f['total']);
    }
} elseif ($tipo === 'categoria' && $categoria !== '') {
    $stmt = $db->prepare('SELECT * FROM products WHERE category = ? ORDER BY name ASC');
    $stmt->execute([$categoria]);
    $filas = $stmt->fetchAll();
    $total = count($filas);
} else {
    $filas = $db->query('SELECT * FROM products ORDER BY name ASC')->fetchAll();
    $total = count($filas);
}

$chips = ['🏷️ Categoría: ' . (($tipo === 'categoria' && $categoria !== '') ? $categoria : 'Todas')];

reporte_inicio($titulos[$tipo], $emojis[$tipo], $chips);
?>
      <form method="get" action="reporte_productos.php" class="row g-3 align-items-end rep-filter no-print">
        <div class="col-md-4">
          <label class="form-label" for="tipo">Tipo de reporte</label>
          <select class="form-select" name="tipo" id="tipo">
            <option value="general"     <?= $tipo === 'general' ? 'selected' : '' ?>>General (todos los productos)</option>
            <option value="categoria"   <?= $tipo === 'categoria' ? 'selected' : '' ?>>Por categoría</option>
            <option value="estadistico" <?= $tipo === 'estadistico' ? 'selected' : '' ?>>Estadístico (cantidad por categoría)</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label" for="categoria">Categoría</label>
          <select class="form-select" name="categoria" id="categoria">
            <option value="">Todas</option>
            <?php foreach ($cats as $nombre => $c): ?>
              <option value="<?= e($nombre) ?>" <?= $categoria === $nombre ? 'selected' : '' ?>><?= e($nombre) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <button type="submit" class="btn btn-star">🔎 Generar reporte</button>
        </div>
      </form>

<?php if ($tipo === 'estadistico'): ?>
      <div class="table-responsive">
        <table class="rep-table">
          <thead>
            <tr><th>Categoría</th><th>Total de productos</th><th></th><th>Stock total</th><th>Precio promedio</th></tr>
          </thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= reporte_pill_categoria((string) $f['category']) ?></td>
              <td><strong><?= (int) $f['total'] ?></strong></td>
              <td style="width:30%"><div class="rep-bar"><i style="width:<?= $maxCat ? round(((int) $f['total'] / $maxCat) * 100) : 0 ?>%"></i></div></td>
              <td><?= (int) $f['stock_total'] ?></td>
              <td><?= money($f['precio_promedio']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="5" class="text-center py-4" style="color:var(--rp-muted)">🔍 No hay productos registrados.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="rep-total">Total de productos: <b><?= $total ?></b></div>
<?php else: ?>
<?php reporte_tabla_productos($filas, 'No se encontraron productos.'); ?>
      <div class="rep-total">Total de productos encontrados: <b><?= $total ?></b></div>
<?php endif; ?>
<?php reporte_fin(); ?>
