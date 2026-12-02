<?php
/**
 * Práctica: Elaboración de reportes en una aplicación web (Parcial II).
 * Adaptación al proyecto Hoshi Dream: la tabla `products` hace el papel de `alumnos`
 * y la categoría hace el papel de la especialidad.
 *
 * Reportes:
 *   1. General      -> todos los productos
 *   2. Por categoría-> filtro con WHERE category = ?
 *   3. Estadístico  -> COUNT / SUM / AVG con GROUP BY
 */
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';

// Los reportes son información interna: solo el administrador (admin.php) puede verlos.
if (!is_admin()) {
    flash('Inicia sesión como administrador para ver los reportes.');
    redirect('admin.php');
}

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

$filas = [];
$total = 0;

if ($tipo === 'estadistico') {
    // Reporte estadístico: cuántos productos hay por categoría (y stock / precio promedio)
    $sql = 'SELECT category, COUNT(*) AS total, SUM(stock) AS stock_total, AVG(price) AS precio_promedio
            FROM products
            GROUP BY category
            ORDER BY category ASC';
    $filas = $db->query($sql)->fetchAll();
    foreach ($filas as $f) {
        $total += (int) $f['total'];
    }
} elseif ($tipo === 'categoria' && $categoria !== '') {
    // Reporte filtrado: consulta preparada con WHERE
    $stmt = $db->prepare('SELECT * FROM products WHERE category = ? ORDER BY name ASC');
    $stmt->execute([$categoria]);
    $filas = $stmt->fetchAll();
    $total = count($filas);
} else {
    // Reporte general: todos los productos
    $filas = $db->query('SELECT * FROM products ORDER BY name ASC')->fetchAll();
    $total = count($filas);
}

page_head('Reportes');
?>
<style>
  .reporte-card{background:#fff;border-radius:18px;box-shadow:var(--shadow);padding:1.5rem}
  .reporte-card table th{background:#f6ecff;color:var(--ink);font-weight:600}
  .reporte-meta{color:#6b6280;font-size:.95rem}
  @media print {
    .ticker, .topbar, .outro, .foot, .wa, .no-print, .alert { display:none !important; }
    .reporte-card{box-shadow:none;padding:0}
    body{background:#fff}
  }
</style>

<section class="section">
  <div class="container">

    <div class="no-print">
      <h1 class="title">Reportes</h1>
      <p class="lead-muted mb-4">Elige el tipo de reporte y, si quieres, filtra por categoría.</p>

      <form method="get" action="reporte_productos.php" class="row g-3 align-items-end mb-4">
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
        <div class="col-md-4 d-flex gap-2">
          <button type="submit" class="btn btn-star">Generar reporte</button>
          <button type="button" class="btn btn-ghost" onclick="window.print()">Imprimir reporte</button>
        </div>
      </form>
    </div>

    <div class="reporte-card">
      <h2 class="h3 mb-1"><?= e(strtoupper($titulos[$tipo])) ?></h2>
      <div class="reporte-meta mb-3">
        <?= e(config()['store']['name']) ?> · Sistema de tienda<br>
        Fecha de generación: <?= date('d/m/Y H:i') ?><br>
        Categoría: <?= ($tipo === 'categoria' && $categoria !== '') ? e($categoria) : 'Todas' ?>
      </div>

      <div class="table-responsive">
      <?php if ($tipo === 'estadistico'): ?>
        <table class="table table-bordered align-middle">
          <thead>
            <tr><th>Categoría</th><th>Total de productos</th><th>Stock total</th><th>Precio promedio</th></tr>
          </thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= e($f['category']) ?></td>
              <td><?= (int) $f['total'] ?></td>
              <td><?= (int) $f['stock_total'] ?></td>
              <td><?= money($f['precio_promedio']) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="4" class="text-center text-muted">No hay productos registrados.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
        <h3 class="h5 mt-3">Total de productos: <?= $total ?></h3>
      <?php else: ?>
        <table class="table table-bordered align-middle">
          <thead>
            <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Oferta</th><th>Estado</th></tr>
          </thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= (int) $f['id'] ?></td>
              <td><?= e($f['name']) ?></td>
              <td><?= e($f['category']) ?></td>
              <td><?= money($f['price']) ?></td>
              <td><?= (int) $f['stock'] ?></td>
              <td><?= !empty($f['special_offer']) ? 'Sí' : 'No' ?></td>
              <td><?= !empty($f['active']) ? 'Activo' : 'Oculto' ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="7" class="text-center text-muted">No se encontraron productos.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
        <h3 class="h5 mt-3">Total de productos encontrados: <?= $total ?></h3>
      <?php endif; ?>
      </div>
    </div>

    <p class="mt-3 no-print"><a href="admin.php">&larr; Volver a administración</a></p>
  </div>
</section>
<?php page_foot(); ?>