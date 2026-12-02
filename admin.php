<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();
$cfg = config();
$cats = categories();
$error = '';
$form = null;

if (request_method() === 'POST') {
    verify_csrf();
    $a = (string) ($_POST['action'] ?? '');

    if ($a === 'login') {
        $okUser = hash_equals((string) $cfg['admin']['user'], (string) ($_POST['user'] ?? ''));
        $okPass = hash_equals((string) $cfg['admin']['pass'], (string) ($_POST['pass'] ?? ''));
        if ($okUser && $okPass) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            redirect('admin.php');
        }
        $error = 'Usuario o contraseña de administrador incorrectos.';
    } elseif (!is_admin()) {
        redirect('admin.php');
    } elseif ($a === 'logout') {
        unset($_SESSION['admin']);
        redirect('admin.php');
    } elseif ($a === 'backup') {
        flash(backup_products($db) ? 'Respaldo guardado en la carpeta respaldo/ ✅' : 'No se pudo escribir en la carpeta respaldo/.');
        redirect('admin.php');
    } elseif ($a === 'restore') {
        $n = restore_products($db);
        flash($n >= 0 ? "Se restauraron $n productos desde respaldo/productos.json ✅" : 'No hay un respaldo válido en respaldo/productos.json.');
        redirect('admin.php');
    } elseif ($a === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        $s = $db->prepare('SELECT image FROM products WHERE id = ?');
        $s->execute([$id]);
        if ($row = $s->fetch()) {
            delete_image($row['image']);
            $db->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
            flash('Producto eliminado.');
            backup_products($db);
        }
        redirect('admin.php');
    } elseif ($a === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $form = [
            'id' => $id,
            'name' => trim((string) ($_POST['name'] ?? '')),
            'category' => (string) ($_POST['category'] ?? ''),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => (string) ($_POST['price'] ?? '0'),
            'stock' => (int) ($_POST['stock'] ?? 0),
            'active' => !empty($_POST['active']) ? 1 : 0,
            'special_offer' => !empty($_POST['special_offer']) ? 1 : 0,
            'emoji' => '',
            'image' => (string) ($_POST['current_image'] ?? ''),
        ];
        try {
            if ($form['name'] === '') throw new RuntimeException('El nombre es obligatorio.');
            if (!isset($cats[$form['category']])) throw new RuntimeException('Elige una categoría válida.');
            if (!is_numeric($form['price']) || (float) $form['price'] < 0) throw new RuntimeException('Escribe un precio válido.');
            $form['stock'] = max(0, $form['stock']);

            $old = null;
            if ($id) {
                $s = $db->prepare('SELECT image FROM products WHERE id = ?');
                $s->execute([$id]);
                $old = $s->fetchColumn() ?: null;
                $form['image'] = (string) $old;
            }
            $new = save_upload($_FILES['photo'] ?? []);
            if ($new) {
                delete_image($old);
                $form['image'] = $new;
            } elseif (!empty($_POST['remove_image'])) {
                delete_image($old);
                $form['image'] = '';
            }
            $img = $form['image'] !== '' ? $form['image'] : null;
            if ($id) {
                $db->prepare('UPDATE products SET name=?, category=?, description=?, price=?, stock=?, active=?, special_offer=?, emoji=?, image=? WHERE id=?')
                   ->execute([$form['name'], $form['category'], $form['description'], (float) $form['price'], $form['stock'], $form['active'], $form['special_offer'], $form['emoji'], $img, $id]);
            } else {
                $db->prepare('INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image) VALUES (?,?,?,?,?,?,?,?,?)')
                   ->execute([$form['name'], $form['category'], $form['description'], (float) $form['price'], $form['stock'], $form['active'], $form['special_offer'], $form['emoji'], $img]);
            }
            backup_products($db);
            flash('Producto guardado ✅');
            redirect('admin.php');
        } catch (RuntimeException $ex) {
            $error = $ex->getMessage();
        }
    }
}

if (is_admin() && $form === null) {
    if (isset($_GET['new'])) {
        $form = ['id' => 0, 'name' => '', 'category' => 'Figuras', 'description' => '', 'price' => '', 'stock' => 10, 'active' => 1, 'special_offer' => 0, 'emoji' => '', 'image' => ''];
    } elseif (isset($_GET['edit'])) {
        $s = $db->prepare('SELECT * FROM products WHERE id = ?');
        $s->execute([(int) $_GET['edit']]);
        $form = $s->fetch() ?: null;
        if ($form) $form['image'] = (string) $form['image'];
    }
}

page_head('Administración');
?>
<section class="section"><div class="container">
<h1 class="title<?= !is_admin() ? ' title-center' : '' ?>"><?= icon('admin', '⚙️') ?> Administración</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<?php if (!is_admin()): ?>
  <form method="post" class="form-card auth-box mx-auto">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <input type="hidden" name="action" value="login">
    <label class="form-label">Usuario</label>
    <input class="form-control mb-3" name="user" required>
    <label class="form-label">Contraseña</label>
    <input class="form-control mb-3" type="password" name="pass" required>
    <button class="btn btn-star w-100">Iniciar sesión</button>
    <p class="mt-3 mb-0 small">Usuario y contraseña en <code>config/config.php</code>.</p>
  </form>

<?php elseif ($form): ?>
  <form method="post" enctype="multipart/form-data" class="form-card">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <input type="hidden" name="action" value="save">
    <input type="hidden" name="id" value="<?= (int) $form['id'] ?>">
    <input type="hidden" name="current_image" value="<?= e($form['image']) ?>">
    <h2 class="h4 mb-3"><?= $form['id'] ? 'Editar producto' : 'Nuevo producto' ?></h2>
    <div class="row g-3">
      <div class="col-md-8"><label class="form-label">Nombre</label><input class="form-control" name="name" required value="<?= e($form['name']) ?>"></div>
      <div class="col-md-4"><label class="form-label">Categoría</label>
        <select class="form-select" name="category">
          <?php foreach ($cats as $n => $c): ?><option <?= $form['category'] === $n ? 'selected' : '' ?>><?= e($n) ?></option><?php endforeach; ?>
        </select></div>
      <div class="col-12"><label class="form-label">Descripción</label><textarea class="form-control" name="description" rows="3"><?= e($form['description']) ?></textarea></div>
      <div class="col-md-3"><label class="form-label">Precio ($)</label><input class="form-control" type="number" step="0.01" min="0" name="price" required value="<?= e($form['price']) ?>"></div>
      <div class="col-md-3"><label class="form-label">Existencias</label><input class="form-control" type="number" min="0" name="stock" value="<?= (int) $form['stock'] ?>"></div>
      <div class="col-md-3 d-flex flex-column justify-content-end">
        <label class="form-check"><input class="form-check-input" type="checkbox" name="active" <?= $form['active'] ? 'checked' : '' ?>> Visible en la tienda</label>
        <label class="form-check"><input class="form-check-input" type="checkbox" name="special_offer" <?= $form['special_offer'] ? 'checked' : '' ?>> En oferta (15 % con cuenta)</label>
      </div>
      <div class="col-12">
        <label class="form-label">Foto del producto (JPG, PNG, GIF o WEBP, máx. 4 MB)</label>
        <?php if ($form['image'] !== ''): ?>
          <div class="d-flex align-items-center gap-3 mb-2">
            <div class="pimg mini <?= e(category_class($form['category'])) ?>"><?= product_media($form) ?></div>
            <label class="form-check m-0"><input class="form-check-input" type="checkbox" name="remove_image"> Quitar foto actual</label>
          </div>
        <?php endif; ?>
        <input class="form-control" type="file" name="photo" accept="image/*">
      </div>
    </div>
    <div class="mt-4 d-flex gap-2">
      <button class="btn btn-star">Guardar</button>
      <a class="btn btn-ghost" href="admin.php">Cancelar</a>
    </div>
  </form>

<?php else:
  $rows = $db->query('SELECT * FROM products ORDER BY category, name')->fetchAll();
  $fallasNuevas = 0;
  try {
      ensure_bug_reports_table($db);
      $fallasNuevas = (int) $db->query("SELECT COUNT(*) FROM bug_reports WHERE status = 'nuevo'")->fetchColumn();
  } catch (Throwable $ex) {
      $fallasNuevas = 0;
  } ?>
  <div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-star" href="admin.php?new=1">➕ Agregar producto</a>
    <a class="btn btn-ghost" href="reportes.php">📊 Reportes</a>
    <a class="btn btn-ghost" href="usuarios.php">👥 Usuarios</a>
    <a class="btn btn-ghost" href="fallas.php">🐞 Fallas<?= $fallasNuevas ? ' (' . $fallasNuevas . ' nuevas)' : '' ?></a>
    <form method="post" class="m-0"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="logout"><button class="btn btn-ghost">Cerrar sesión de admin</button></form>
    <form method="post" class="m-0"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="backup"><button class="btn btn-ghost">💾 Guardar respaldo</button></form>
    <form method="post" class="m-0" onsubmit="return confirm('Esto reemplaza TODOS los productos actuales por los del respaldo. ¿Continuar?')"><input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="restore"><button class="btn btn-ghost">♻️ Restaurar respaldo</button></form>
  </div>
  <div class="table-responsive"><table class="table cart-table align-middle">
    <thead><tr><th>Foto</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): ?>
      <tr>
        <td><div class="pimg mini <?= e(category_class($p['category'])) ?>"><?= product_media($p) ?></div></td>
        <td><?= e($p['name']) ?></td>
        <td><?= e($p['category']) ?></td>
        <td><?= money($p['price']) ?></td>
        <td><?= (int) $p['stock'] ?></td>
        <td><?= $p['active'] ? 'Visible' : 'Oculto' ?><?= $p['special_offer'] ? ' · 🔥 Oferta' : '' ?></td>
        <td class="text-nowrap">
          <a class="btn btn-ghost btn-sm" href="admin.php?edit=<?= (int) $p['id'] ?>">Editar</a>
          <form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar este producto?')">
            <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button class="btn btn-ghost btn-sm">Eliminar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div></section>
<?php page_foot();
