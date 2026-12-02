<?php
require __DIR__ . '/includes/reportes_base.php';

// Reporte 2: filtros enviados por GET desde un formulario HTML
$cats         = categories();
$categoria    = (string) ($_GET['categoria'] ?? '');
$disponible   = (string) ($_GET['disponibilidad'] ?? '');

if ($categoria !== '' && !isset($cats[$categoria])) { $categoria = ''; }
if (!in_array($disponible, ['', 'disponible', 'agotado'], true)) { $disponible = ''; }

$sql    = 'SELECT id, name, category, price, stock, special_offer, active FROM products WHERE 1=1';
$params = [];
if ($categoria !== '') {
    $sql .= ' AND category = ?';
    $params[] = $categoria;
}
if ($disponible === 'disponible') {
    $sql .= ' AND stock > 0';
} elseif ($disponible === 'agotado') {
    $sql .= ' AND stock = 0';
}
$sql .= ' ORDER BY name ASC';

$stmt = database()->prepare($sql);
$stmt->execute($params);
$filas = $stmt->fetchAll();
$total = count($filas);

$chips = [
    '🏷️ Categoría: ' . ($categoria !== '' ? $categoria : 'Todas'),
    '📦 Disponibilidad: ' . ['' => 'Todas', 'disponible' => 'Con stock', 'agotado' => 'Agotados'][$disponible],
];

reporte_inicio('Reporte de productos con filtros', '🔎', $chips);
?>
      <form method="get" action="reporte_filtros.php" class="row g-3 align-items-end rep-filter no-print">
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
          <label class="form-label" for="disponibilidad">Disponibilidad</label>
          <select class="form-select" name="disponibilidad" id="disponibilidad">
            <option value="" <?= $disponible === '' ? 'selected' : '' ?>>Todas</option>
            <option value="disponible" <?= $disponible === 'disponible' ? 'selected' : '' ?>>Con stock</option>
            <option value="agotado" <?= $disponible === 'agotado' ? 'selected' : '' ?>>Agotados</option>
          </select>
        </div>
        <div class="col-md-4">
          <button type="submit" class="btn btn-star">🔎 Generar reporte</button>
        </div>
      </form>

<?php reporte_tabla_productos($filas, 'No se encontraron productos con esos filtros.'); ?>
      <div class="rep-total">Total de registros encontrados: <b><?= $total ?></b></div>
<?php reporte_fin(); ?>
