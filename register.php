<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();
$error = '';
if (request_method() === 'POST') {
    verify_csrf();
    $name  = trim((string) ($_POST['name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $pass  = (string) ($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escribe tu nombre y un correo válido.';
    } elseif (strlen($pass) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        $s = $db->prepare('SELECT id FROM users WHERE email = ?');
        $s->execute([$email]);
        if ($s->fetch()) {
            $error = 'Ese correo ya está registrado.';
        } else {
            $db->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)')
               ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $db->lastInsertId();
            flash('¡Cuenta creada! Ya tienes 15 % de descuento en los productos en oferta.');
            redirect('index.php');
        }
    }
}
page_head('Crear cuenta');
?>
<section class="section"><div class="container auth-box">
  <h1 class="title">Crear cuenta</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form-card">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <label class="form-label">Nombre</label>
    <input class="form-control mb-3" name="name" required value="<?= e($_POST['name'] ?? '') ?>">
    <label class="form-label">Correo</label>
    <input class="form-control mb-3" type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
    <label class="form-label">Contraseña (mínimo 6)</label>
    <input class="form-control mb-3" type="password" name="password" required>
    <button class="btn btn-star w-100">Crear cuenta</button>
    <p class="mt-3 mb-0">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </form>
</div></section>
<?php page_foot();
