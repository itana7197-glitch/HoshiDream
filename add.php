<?php
require __DIR__ . '/includes/auth.php';
if (request_method() !== 'POST') {
    redirect('index.php');
}
verify_csrf();
$db = database();
$id  = (int) ($_POST['id'] ?? 0);
$qty = max(1, min(20, (int) ($_POST['qty'] ?? 1)));
$s = $db->prepare('SELECT stock FROM products WHERE id = ? AND active = 1');
$s->execute([$id]);
if ($p = $s->fetch()) {
    $new = min(($_SESSION['cart'][$id] ?? 0) + $qty, (int) $p['stock']);
    if ($new > 0) {
        $_SESSION['cart'][$id] = $new;
        flash('Producto agregado al carrito 🛒');
    }
}
$back = (string) ($_POST['back'] ?? 'index.php');
if ($back === '' || preg_match('#^([a-z][a-z0-9+.-]*:|//|/|\\\\)#i', $back) || preg_match('/[\r\n]/', $back)) {
    $back = 'index.php';
}
redirect($back);
