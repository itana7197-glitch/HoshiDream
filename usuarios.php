<?php
require __DIR__ . '/includes/reportes_base.php';
reporte_guard();
$db = database();

$q = trim((string) ($_GET['q'] ?? ''));
$porPagina = 20;
$pagina = max(1, (int) ($_GET['p'] ?? 1));

$where = '';
$params = [];
if ($q !== '') {
    $where = 'WHERE name LIKE ? OR email LIKE ?';
    $like = '%' . $q . '%';
    $params = [$like, $like];
}
$s = $db->prepare("SELECT COUNT(*) FROM users $where");
$s->execute($params);
$total = (int) $s->fetchColumn();
$paginas = max(1, (int) ceil($total / $porPagina));
$pagina = min($pagina, $paginas);
$offset = ($pagina - 1) * $porPagina;

// Nunca se consulta password_hash: el admin ve solo nombre, correo y fecha.
$s = $db->prepare("SELECT id, name, email, created_at FROM users $where ORDER BY id DESC LIMIT $porPagina OFFSET $offset");
$s->execute($params);
$filas = $s->fetchAll();
$totalGeneral = (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn();

function usuarios_url(string $q, int $p): string
{
    return 'usuarios.php?' . http_build_query(['q' => $q, 'p' => $p]);
}

reporte_inicio('Usuarios registrados', '👥', ['👤 Total de usuarios: ' . $totalGeneral]);
?>
      <form method="get" class="rep-filter no-print">
        <div class="row g-2 align-items-end">
          <div class="col-md-8">
            <label class="form-label" for="q">Buscar por nombre o correo</label>
            <input class="form-control" id="q" name="q" value="<?= e($q) ?>" placeholder="Ej. sofia, gmail.com…" style="border-radius:999px">
          </div>
          <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-star">🔎 Buscar</button>
            <?php if ($q !== ''): ?><a class="btn btn-ghost" href="usuarios.php">Limpiar</a><?php endif; ?>
          </div>
        </div>
      </form>

      <div class="table-responsive">
        <table class="rep-table">
          <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Fecha de registro</th></tr></thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= (int) $f['id'] ?></td>
              <td><strong><?= e($f['name']) ?></strong></td>
              <td><?= e($f['email']) ?></td>
              <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime((string) $f['created_at']))) ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="4" class="text-center py-4" style="color:var(--rp-muted)">🔍 <?= $q !== '' ? 'No se encontraron usuarios con esa búsqueda.' : 'Todavía no hay usuarios registrados.' ?></td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="rep-total">Usuarios encontrados: <b><?= $total ?></b></div>

      <?php if ($paginas > 1): ?>
      <div class="d-flex flex-wrap align-items-center gap-2 mt-3 no-print">
        <?php if ($pagina > 1): ?><a class="btn btn-ghost btn-sm" href="<?= e(usuarios_url($q, $pagina - 1)) ?>">&larr; Anterior</a><?php endif; ?>
        <span>Página <b><?= $pagina ?></b> de <?= $paginas ?></span>
        <?php if ($pagina < $paginas): ?><a class="btn btn-ghost btn-sm" href="<?= e(usuarios_url($q, $pagina + 1)) ?>">Siguiente &rarr;</a><?php endif; ?>
      </div>
      <?php endif; ?>
<?php reporte_fin(); ?>
