<?php
require __DIR__ . '/includes/reportes_base.php';

// Reporte 1: todos los registros de la tabla products
$sql = 'SELECT id, name, category, price, stock, special_offer, active
        FROM products
        ORDER BY name ASC';
$filas = database()->query($sql)->fetchAll();
$total = count($filas);

reporte_inicio('Reporte general de productos', '📋');
reporte_tabla_productos($filas, 'No hay productos registrados.');
?>
      <div class="rep-total">Total de registros encontrados: <b><?= $total ?></b></div>
<?php reporte_fin(); ?>
