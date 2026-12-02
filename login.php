<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();
$error = '';
if (request_method() === 'POST') {
    verify_csrf();
    $s = $db->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $s->execute([strtolower(trim((string) ($_POST['email'] ?? '')))]);
    $u = $s->fetch();
    if ($u && password_verify((string) ($_POST['password'] ?? ''), $u['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $u['id'];
        redirect('index.php');
    }
    $error = 'Correo o contraseña incorrectos.';
}
page_head('Iniciar sesión');
?>
<section class="section"><div class="container auth-box">
  <h1 class="title">Iniciar sesión</h1>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form-card">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <label class="form-label">Correo</label>
    <input class="form-control mb-3" type="email" name="email" required>
    <label class="form-label">Contraseña</label>
    <input class="form-control mb-3" type="password" name="password" required>
    <button class="btn btn-star w-100">Iniciar sesión</button>
    <p class="mt-3 mb-0">¿Sin cuenta? <a href="register.php">Regístrate</a></p>
  </form>
</div></section>
<?php page_foot();
