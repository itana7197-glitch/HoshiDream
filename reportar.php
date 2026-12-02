<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/layout.php';
$db = database();
$u = require_login();
ensure_bug_reports_table($db);
$types = bug_types();
$statuses = bug_statuses();
$error = '';
$form = ['type' => $types[0], 'page' => '', 'message' => ''];

if (request_method() === 'POST') {
    verify_csrf();
    $form['type'] = (string) ($_POST['type'] ?? '');
    $form['page'] = mb_substr(trim((string) ($_POST['page'] ?? '')), 0, 150);
    $form['message'] = trim((string) ($_POST['message'] ?? ''));
    $len = mb_strlen($form['message']);

    $s = $db->prepare('SELECT COUNT(*) FROM bug_reports WHERE user_id = ? AND created_at > (NOW() - INTERVAL 1 HOUR)');
    $s->execute([(int) $u['id']]);
    $recientes = (int) $s->fetchColumn();

    if (!in_array($form['type'], $types, true)) {
        $error = 'Elige el tipo de falla.';
    } elseif ($len < 10) {
        $error = 'Cuéntanos con un poco más de detalle qué pasó (mínimo 10 caracteres).';
    } elseif ($len > 1000) {
        $error = 'El mensaje es muy largo (máximo 1000 caracteres).';
    } elseif ($recientes >= 5) {
        $error = 'Ya enviaste varios reportes en la última hora. Inténtalo más tarde, ¡gracias!';
    } else {
        $db->prepare('INSERT INTO bug_reports (user_id, type, page, message) VALUES (?, ?, ?, ?)')
           ->execute([(int) $u['id'], $form['type'], $form['page'], $form['message']]);
        flash('¡Gracias! Recibimos tu reporte y lo revisaremos pronto ✅');
        redirect('reportar.php');
    }
}

$s = $db->prepare('SELECT id, type, page, message, status, created_at FROM bug_reports WHERE user_id = ? ORDER BY id DESC LIMIT 10');
$s->execute([(int) $u['id']]);
$mios = $s->fetchAll();
$badge = ['nuevo' => 'text-bg-warning', 'en_revision' => 'text-bg-info', 'resuelto' => 'text-bg-success'];

page_head('Reportar una falla');
?>
<section class="section"><div class="container" style="max-width:760px">
  <h1 class="title">🐞 Reportar una falla</h1>
  <p>¿Algo no funciona como debería? Cuéntanos qué pasó y lo revisaremos.</p>
  <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form-card">
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <label class="form-label">¿Qué tipo de falla es?</label>
    <select class="form-select mb-3" name="type">
      <?php foreach ($types as $t): ?><option <?= $form['type'] === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
    </select>
    <label class="form-label">¿En qué página ocurrió? <small class="text-muted">(opcional)</small></label>
    <input class="form-control mb-3" name="page" maxlength="150" placeholder="Ej. Carrito, Catálogo, Inicio…" value="<?= e($form['page']) ?>">
    <label class="form-label">Cuéntanos qué pasó</label>
    <textarea class="form-control mb-3" name="message" rows="5" minlength="10" maxlength="1000" required placeholder="Qué estabas haciendo, qué esperabas que pasara y qué pasó en realidad."><?= e($form['message']) ?></textarea>
    <button class="btn btn-star w-100">Enviar reporte</button>
  </form>

  <?php if ($mios): ?>
  <h2 class="h5 mt-5 mb-3">Tus reportes anteriores</h2>
  <div class="table-responsive"><table class="table cart-table align-middle">
    <thead><tr><th>Fecha</th><th>Tipo</th><th>Mensaje</th><th>Estado</th></tr></thead>
    <tbody>
    <?php foreach ($mios as $r): ?>
      <tr>
        <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime((string) $r['created_at']))) ?></td>
        <td><?= e($r['type']) ?><?= $r['page'] !== '' ? '<br><small class="text-muted">' . e($r['page']) . '</small>' : '' ?></td>
        <td><?= nl2br(e($r['message'])) ?></td>
        <td><span class="badge <?= e($badge[$r['status']] ?? 'text-bg-secondary') ?>"><?= e($statuses[$r['status']] ?? $r['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div></section>
<?php page_foot();
