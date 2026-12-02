<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();

function cart_items(PDO $db): array
{
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) return [];
    $ids = array_map('intval', array_keys($cart));
    $in = implode(',', array_fill(0, count($ids), '?'));
    $s = $db->prepare("SELECT * FROM products WHERE active = 1 AND id IN ($in)");
    $s->execute($ids);
    $rows = [];
    foreach ($s->fetchAll() as $p) {
        $p['qty'] = min((int) $cart[$p['id']], (int) $p['stock']);
        if ($p['qty'] > 0) $rows[] = $p;
    }
    return $rows;
}

if (request_method() === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'update') {
        $q = max(0, (int) ($_POST['qty'] ?? 0));
        if ($q === 0) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id] = $q;
    } elseif ($action === 'checkout') {
        require_login();
        $db->beginTransaction();
        try {
            foreach (cart_items($db) as $p) {
                $u = $db->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
                $u->execute([$p['qty'], $p['id'], $p['qty']]);
                if ($u->rowCount() === 0) throw new RuntimeException('Sin stock: ' . $p['name']);
            }
            $db->commit();
            $_SESSION['cart'] = [];
            flash('¡Gracias por tu compra! 🌟 Te contactaremos para coordinar el pago y la entrega.');
        } catch (Throwable $ex) {
            $db->rollBack();
            flash('No se pudo completar la compra: ' . $ex->getMessage());
        }
    }
    redirect('cart.php');
}

$items = cart_items($db);
$total = 0.0;
page_head('Carrito');
?>
<section class="section"><div class="container">
  <h1 class="title"><?= icon('carrito', '🛒') ?> Tu carrito</h1>
  <?php if (!$items): ?>
    <p class="empty">Tu carrito está vacío. <a href="catalogo.php">Ver catálogo</a></p>
  <?php else: ?>
    <div class="table-responsive"><table class="table cart-table align-middle">
      <thead><tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($items as $p): $pr = price_for($p); $sub = $pr * $p['qty']; $total += $sub; ?>
        <tr>
          <td>
            <div class="d-flex align-items-center gap-3">
              <a class="pimg mini <?= e(category_class($p['category'])) ?>" href="product.php?id=<?= (int) $p['id'] ?>"><?= product_media($p) ?></a>
              <a class="cart-name" href="product.php?id=<?= (int) $p['id'] ?>"><?= e($p['name']) ?></a>
            </div>
          </td>
          <td><?= money($pr) ?></td>
          <td>
            <form method="post" class="d-flex gap-2 m-0">
              <input type="hidden" name="csrf" value="<?= csrf() ?>">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <input class="form-control form-control-sm" style="width:70px" type="number" name="qty" min="0" max="<?= (int) $p['stock'] ?>" value="<?= (int) $p['qty'] ?>">
              <button class="btn btn-ghost btn-sm">Actualizar</button>
            </form>
          </td>
          <td><?= money($sub) ?></td>
          <td>
            <form method="post" class="m-0">
              <input type="hidden" name="csrf" value="<?= csrf() ?>">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
              <button class="btn btn-ghost btn-sm">Quitar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <p class="cart-total">Total: <strong><?= money($total) ?></strong></p>
    <p class="lead-muted"><?= $total >= 999 ? '🎉 ¡Tu envío es gratis!' : 'Te faltan ' . money(999 - $total) . ' para envío gratis.' ?></p>
    <?php if (current_user()): ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <input type="hidden" name="action" value="checkout">
        <button class="btn btn-star btn-lg">Finalizar compra</button>
      </form>
    <?php else: ?>
      <p><a class="btn btn-star" href="login.php">Iniciar sesión</a> o <a href="register.php">crea tu cuenta</a> para comprar y obtener 15 % en productos en oferta.</p>
    <?php endif; ?>
  <?php endif; ?>
</div></section>
<?php page_foot();
