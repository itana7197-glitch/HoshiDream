<?php
require __DIR__ . '/includes/reportes_base.php';
reporte_guard();
$db = database();
ensure_bug_reports_table($db);
$estados = bug_statuses();

$filtro = (string) ($_GET['estado'] ?? '');
if (!isset($estados[$filtro])) {
    $filtro = '';
}

if (request_method() === 'POST') {
    verify_csrf();
    $id = (int) ($_POST['id'] ?? 0);
    $accion = (string) ($_POST['action'] ?? '');
    $nuevo = (string) ($_POST['status'] ?? '');
    if ($accion === 'status' && isset($estados[$nuevo])) {
        $db->prepare('UPDATE bug_reports SET status = ? WHERE id = ?')->execute([$nuevo, $id]);
        flash('Estado actualizado ✅');
    } elseif ($accion === 'delete') {
        $db->prepare('DELETE FROM bug_reports WHERE id = ?')->execute([$id]);
        flash('Reporte eliminado.');
    }
    redirect('fallas.php' . ($filtro !== '' ? '?estado=' . urlencode($filtro) : ''));
}

$sql = 'SELECT b.id, b.type, b.page, b.message, b.status, b.created_at, u.name AS user_name, u.email AS user_email
        FROM bug_reports b LEFT JOIN users u ON u.id = b.user_id';
$params = [];
if ($filtro !== '') {
    $sql .= ' WHERE b.status = ?';
    $params[] = $filtro;
}
$sql .= ' ORDER BY b.id DESC';
$s = $db->prepare($sql);
$s->execute($params);
$filas = $s->fetchAll();

$cuentas = array_fill_keys(array_keys($estados), 0);
foreach ($db->query('SELECT status, COUNT(*) AS n FROM bug_reports GROUP BY status')->fetchAll() as $c) {
    $cuentas[$c['status']] = (int) $c['n'];
}
$todas = array_sum($cuentas);
$pill = ['nuevo' => 'warn', 'en_revision' => 'offer', 'resuelto' => 'on'];

reporte_inicio('Fallas reportadas', '🐞', ['🆕 Nuevas: ' . $cuentas['nuevo'], '📨 Total: ' . $todas]);
?>
      <div class="d-flex flex-wrap gap-2 mb-3 no-print">
        <a class="btn btn-sm <?= $filtro === '' ? 'btn-star' : 'btn-ghost' ?>" href="fallas.php">Todas (<?= $todas ?>)</a>
        <?php foreach ($estados as $clave => $texto): ?>
          <a class="btn btn-sm <?= $filtro === $clave ? 'btn-star' : 'btn-ghost' ?>" href="fallas.php?estado=<?= e($clave) ?>"><?= e($texto) ?> (<?= $cuentas[$clave] ?>)</a>
        <?php endforeach; ?>
      </div>

      <div class="table-responsive">
        <table class="rep-table">
          <thead><tr><th>#</th><th>Usuario</th><th>Tipo</th><th>Mensaje</th><th>Fecha</th><th>Estado</th><th class="no-print"></th></tr></thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= (int) $f['id'] ?></td>
              <td>
                <?php if ($f['user_name'] !== null): ?>
                  <strong><?= e($f['user_name']) ?></strong><br><small><?= e($f['user_email']) ?></small>
                <?php else: ?>
                  <small>Usuario eliminado</small>
                <?php endif; ?>
              </td>
              <td><?= e($f['type']) ?><?= $f['page'] !== '' ? '<br><small>📄 ' . e($f['page']) . '</small>' : '' ?></td>
              <td style="min-width:240px"><?= nl2br(e($f['message'])) ?></td>
              <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime((string) $f['created_at']))) ?></td>
              <td>
                <span class="pill <?= e($pill[$f['status']] ?? 'no') ?>"><?= e($estados[$f['status']] ?? $f['status']) ?></span>
              </td>
              <td class="no-print text-nowrap">
                <form method="post" class="d-inline-flex gap-1 align-items-center">
                  <input type="hidden" name="csrf" value="<?= csrf() ?>">
                  <input type="hidden" name="action" value="status">
                  <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                  <select class="form-select form-select-sm" name="status" aria-label="Cambiar estado" style="width:auto">
                    <?php foreach ($estados as $clave => $texto): ?>
                      <option value="<?= e($clave) ?>" <?= $f['status'] === $clave ? 'selected' : '' ?>><?= e($texto) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn btn-ghost btn-sm">Guardar</button>
                </form>
                <form method="post" class="d-inline" onsubmit="return confirm('¿Eliminar este reporte?')">
                  <input type="hidden" name="csrf" value="<?= csrf() ?>">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int) $f['id'] ?>">
                  <button class="btn btn-ghost btn-sm">🗑️</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="7" class="text-center py-4" style="color:var(--rp-muted)">🎉 No hay reportes <?= $filtro !== '' ? 'con ese estado' : 'por ahora' ?>.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="rep-total">Reportes mostrados: <b><?= count($filas) ?></b></div>
<?php reporte_fin(); ?>
