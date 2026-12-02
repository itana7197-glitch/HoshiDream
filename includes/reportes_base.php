<?php
/**
 * Utilidades compartidas por los reportes (Práctica 16).
 * Cada reporte usa reporte_inicio() al comenzar y reporte_fin() al terminar.
 * Los estilos son autosuficientes: la paleta violeta/rosa/amarillo de Hoshi Dream va en variables --rp-*.
 */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';

/** Solo el administrador puede ver los reportes (son datos internos de la tienda). */
function reporte_guard(): void
{
    if (!is_admin()) {
        flash('Inicia sesión como administrador para ver los reportes.');
        redirect('admin.php');
    }
}

/** Estilos de los reportes. */
function reporte_css(): void
{
    ?>
<style>
  /* Paleta tomada del inicio de Hoshi Dream */
  :root{
    --rp-dark:#4b2a85; --rp-violet:#6b46b8; --rp-mid:#8a63d2; --rp-light:#b69be8;
    --rp-soft:#efe3ff; --rp-bg:#f6f0ff; --rp-line:#e3d5f7;
    --rp-ink:#2f1d52; --rp-muted:#7a6b98;
    --rp-pink:#f7b6cf; --rp-yellow:#ffd93d; --rp-cyan:#4fd1e8; --rp-orange:#ff8a3d;
    --rp-grad:linear-gradient(135deg,#5b3699 0%,#8a63d2 60%,#b69be8 100%);
    --rp-grad-btn:linear-gradient(135deg,#6b46b8,#9b7ad8);
    --rp-shadow:0 12px 30px rgba(91,54,153,.15);
  }

  /* Fondo lavanda de toda la sección */
  .rep-page{background:linear-gradient(180deg,var(--rp-bg) 0%,#fff 70%);padding:2rem 0 3rem;position:relative;overflow:hidden}
  .rep-page::before{content:"";position:absolute;left:-90px;top:260px;width:240px;height:240px;border-radius:50%;background:rgba(182,155,232,.18)}
  .rep-page::after{content:"";position:absolute;right:-70px;bottom:80px;width:200px;height:200px;border-radius:50%;background:rgba(247,182,207,.22)}
  .rep-page .container{position:relative;z-index:1}

  /* Banner principal (como el hero del inicio) */
  .rep-banner{background:var(--rp-grad);color:#fff;border-radius:28px;padding:1.6rem 1.8rem;box-shadow:var(--rp-shadow);position:relative;overflow:hidden;margin-bottom:1.4rem}
  .rep-banner::after{content:"";position:absolute;right:-60px;top:-80px;width:240px;height:240px;border-radius:50%;background:rgba(255,255,255,.16)}
  .rep-banner::before{content:"";position:absolute;left:-50px;bottom:-90px;width:170px;height:170px;border-radius:50%;background:rgba(255,255,255,.10)}
  .rep-banner h1{margin:0;font-size:1.7rem;font-weight:800;display:flex;align-items:center;gap:.7rem;position:relative;z-index:1;letter-spacing:.2px}
  .rep-banner .emoji{font-size:2.1rem;filter:drop-shadow(0 4px 6px rgba(0,0,0,.2))}
  .rep-badge{display:inline-block;background:rgba(255,255,255,.22);border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:.2rem .9rem;font-size:.8rem;font-weight:600;margin-bottom:.8rem;position:relative;z-index:1}
  .rep-chips{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.9rem;position:relative;z-index:1}
  .rep-chips span{background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.35);border-radius:999px;padding:.2rem .8rem;font-size:.85rem;font-weight:500}
  .rep-banner .chibi-deco{position:absolute;right:1.4rem;bottom:0;height:120px;z-index:1;filter:drop-shadow(0 6px 10px rgba(0,0,0,.2))}
  .rep-banner .chibi-deco.b{right:7.5rem;height:120px}
  .rep-hero{padding:2.2rem 2rem 2.4rem;border-radius:32px}
  .rep-hero h1{font-size:clamp(1.9rem,4.5vw,2.8rem);line-height:1.1;display:block}
  .rep-hero p{position:relative;z-index:1;max-width:520px;margin:.8rem 0 0;color:rgba(255,255,255,.92);font-size:1.02rem}
  .rep-hero .chibi-deco{height:150px}
  .rep-hero .chibi-deco.b{right:9.5rem;height:150px}
  @media(max-width:767px){.rep-banner .chibi-deco{display:none}}

  /* Barra de navegación entre reportes */
  .rep-nav{display:flex;flex-wrap:nowrap;gap:.5rem;overflow-x:auto;background:#fff;border:1px solid var(--rp-line);border-radius:999px;padding:.4rem;margin-bottom:1.2rem;box-shadow:0 6px 16px rgba(91,54,153,.08);scrollbar-width:none}
  .rep-nav::-webkit-scrollbar{display:none}
  .rep-nav a{flex:1 0 auto;text-align:center;white-space:nowrap;padding:.5rem 1.1rem;border-radius:999px;font-weight:600;font-size:.92rem;color:var(--rp-violet);text-decoration:none;transition:.2s}
  .rep-nav a:hover{background:var(--rp-soft)}
  .rep-nav a.active{background:var(--rp-grad-btn);color:#fff;box-shadow:0 6px 14px rgba(107,70,184,.3)}

  /* Tarjeta contenedora */
  .rep-card{background:#fff;border:1px solid var(--rp-line);border-radius:24px;box-shadow:var(--rp-shadow);padding:1.5rem}
  .rep-card h2.h5{font-weight:700;color:var(--rp-violet);display:flex;align-items:center;gap:.5rem}
  .rep-card h2.h5::before{content:"";width:6px;height:1.2em;border-radius:6px;background:var(--rp-grad-btn)}

  /* Tablas */
  .rep-table{width:100%;border-collapse:separate;border-spacing:0;border:1px solid var(--rp-line);border-radius:18px;overflow:hidden;margin:0;color:var(--rp-ink)}
  .rep-table thead th{background:var(--rp-grad);color:#fff;font-weight:600;border:0;padding:.8rem .95rem;white-space:nowrap}
  .rep-table tbody td{padding:.68rem .95rem;border-top:1px solid var(--rp-line);vertical-align:middle}
  .rep-table tbody tr:nth-child(even){background:#faf6ff}
  .rep-table tbody tr:hover{background:var(--rp-soft)}
  .rep-table th.row-h{background:#f6ecff;color:var(--rp-ink);width:60%}

  /* Etiquetas */
  .pill{display:inline-block;border-radius:999px;padding:.15rem .75rem;font-size:.78rem;font-weight:700;white-space:nowrap}
  .pill.on{background:var(--rp-soft);color:var(--rp-violet)}
  .pill.off{background:#eceaf1;color:#7a7488}
  .pill.offer{background:var(--rp-orange);color:#fff}
  .pill.no{background:#fff;color:var(--rp-muted);border:1px solid var(--rp-line)}
  .pill.warn{background:#ffe9dd;color:#c4531a}
  .pill.cat{color:#fff}
  .pill.cat.c-accesorios{color:var(--rp-ink)}

  /* Total */
  .rep-total{display:inline-flex;align-items:center;gap:.6rem;margin-top:1.1rem;background:var(--rp-grad-btn);color:#fff;border-radius:999px;padding:.55rem 1.3rem;font-weight:700;box-shadow:0 8px 18px rgba(107,70,184,.3)}
  .rep-total b{background:#fff;color:var(--rp-violet);border-radius:999px;padding:.05rem .8rem}

  /* Filtros */
  .rep-filter{background:var(--rp-bg);border:1px solid var(--rp-line);border-radius:20px;padding:1rem 1.1rem;margin-bottom:1.2rem}
  .rep-filter .form-label{font-weight:600;color:var(--rp-violet)}
  .rep-filter .form-select{border-radius:999px;border:1px solid var(--rp-line);color:var(--rp-ink)}
  .rep-filter .form-select:focus{border-color:var(--rp-mid);box-shadow:0 0 0 .2rem rgba(138,99,210,.2)}

  /* Estadísticas */
  .rep-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.9rem;margin-bottom:1.5rem}
  .rep-stat{background:#fff;border:1px solid var(--rp-line);border-radius:22px;padding:1rem;text-align:center;box-shadow:var(--rp-shadow);position:relative;overflow:hidden;transition:.25s}
  .rep-stat:hover{transform:translateY(-4px)}
  .rep-stat::before{content:"";position:absolute;left:0;right:0;top:0;height:5px;background:var(--rp-grad-btn)}
  .rep-stat:nth-child(2)::before{background:linear-gradient(90deg,var(--rp-cyan),#8fe3f1)}
  .rep-stat:nth-child(3)::before{background:linear-gradient(90deg,var(--rp-orange),#ffb27a)}
  .rep-stat:nth-child(4)::before{background:linear-gradient(90deg,var(--rp-pink),#fbd3e3)}
  .rep-stat:nth-child(5)::before{background:linear-gradient(90deg,var(--rp-light),#d6c6f3)}
  .rep-stat:nth-child(6)::before{background:linear-gradient(90deg,var(--rp-yellow),#ffe98a)}
  .rep-stat .emoji{display:inline-grid;place-items:center;width:52px;height:52px;border-radius:50%;background:var(--rp-soft);font-size:1.6rem;margin-top:.3rem}
  .rep-stat:nth-child(2) .emoji{background:#dff6fb}
  .rep-stat:nth-child(3) .emoji{background:#ffe9dd}
  .rep-stat:nth-child(4) .emoji{background:#fde4ee}
  .rep-stat:nth-child(6) .emoji{background:#fff4c2}
  .rep-stat .num{display:block;font-size:2.1rem;font-weight:800;line-height:1.15;background:var(--rp-grad);-webkit-background-clip:text;background-clip:text;color:transparent}
  .rep-stat small{color:var(--rp-muted);font-weight:600}

  .rep-bar{background:var(--rp-soft);border-radius:999px;height:12px;min-width:110px;overflow:hidden}
  .rep-bar i{display:block;height:100%;border-radius:999px;background:var(--rp-grad-btn)}

  /* Menú de reportes */
  .rep-menu-card{display:flex;flex-direction:column;height:100%;background:#fff;border:1px solid var(--rp-line);border-radius:26px;box-shadow:var(--rp-shadow);padding:1.8rem 1.6rem;text-align:center;transition:.25s;position:relative;overflow:hidden}
  .rep-menu-card::before{content:"";position:absolute;left:0;right:0;top:0;height:7px;background:var(--rp-grad-btn)}
  .rep-menu-card.pink::before{background:linear-gradient(90deg,var(--rp-pink),#fbd3e3)}
  .rep-menu-card.yellow::before{background:linear-gradient(90deg,var(--rp-yellow),#ffe98a)}
  .rep-menu-card:hover{transform:translateY(-8px);box-shadow:0 18px 38px rgba(91,54,153,.25)}
  .rep-menu-card .emoji{display:inline-grid;place-items:center;width:84px;height:84px;margin:0 auto .3rem;border-radius:50%;background:var(--rp-soft);font-size:2.6rem;box-shadow:inset 0 0 0 6px #fff,0 6px 14px rgba(107,70,184,.18)}
  .rep-menu-card.pink .emoji{background:#fde4ee}
  .rep-menu-card.yellow .emoji{background:#fff4c2}
  .rep-menu-card h2{font-size:1.2rem;font-weight:700;color:var(--rp-violet);margin:.5rem 0 .3rem}
  .rep-menu-card p{color:var(--rp-muted);flex:1}
  .rep-menu-card .btn-rep{display:inline-block;background:var(--rp-grad-btn);color:#fff;border:0;border-radius:999px;padding:.55rem 1.5rem;font-weight:600;text-decoration:none;box-shadow:0 8px 18px rgba(107,70,184,.3);transition:.2s}
  .rep-menu-card .btn-rep:hover{filter:brightness(1.08);transform:translateY(-2px);color:#fff}

  /* Franja de datos (como "Envíos / Pago seguro" del inicio) */
  .rep-strip{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.9rem;margin-top:1.6rem}
  .rep-strip div{background:#fff;border:1px solid var(--rp-line);border-radius:18px;padding:.8rem 1rem;box-shadow:0 6px 16px rgba(91,54,153,.08);color:var(--rp-muted);font-size:.9rem}
  .rep-strip b{display:block;color:var(--rp-ink)}

  @media print {
    .ticker, .topbar, .outro, .foot, .wa, .no-print, .alert, .chibi-deco, .rep-nav, .rep-page::before, .rep-page::after { display:none !important; }
    body,.rep-page{background:#fff!important}
    .rep-banner{background:#fff!important;color:var(--rp-ink);box-shadow:none;border:2px solid var(--rp-violet)}
    .rep-banner::before,.rep-banner::after{display:none}
    .rep-chips span{background:var(--rp-soft);border-color:var(--rp-line);color:var(--rp-ink)}
    .rep-card,.rep-stat{box-shadow:none}
    .rep-table thead th{background:#f6ecff!important;color:var(--rp-ink)!important;border-bottom:2px solid var(--rp-violet)}
    .rep-total{background:#f6ecff!important;color:var(--rp-ink);box-shadow:none}
    .pill,.rep-bar i,.rep-stat::before{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  }
</style>
<?php
}

/** Etiqueta de categoría con el color de la tienda. */
function reporte_pill_categoria(string $cat): string
{
    $emoji = categories()[$cat]['emoji'] ?? '🎁';
    return '<span class="pill cat ' . e(category_class($cat)) . '">' . $emoji . ' ' . e($cat) . '</span>';
}

/** Filas de la tabla de productos (reporte general y con filtros). */
function reporte_tabla_productos(array $filas, string $vacio): void
{
    ?>
      <div class="table-responsive">
        <table class="rep-table">
          <thead>
            <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Oferta</th><th>Estado</th></tr>
          </thead>
          <tbody>
          <?php foreach ($filas as $f): ?>
            <tr>
              <td><?= (int) $f['id'] ?></td>
              <td><strong><?= e($f['name']) ?></strong></td>
              <td><?= reporte_pill_categoria((string) $f['category']) ?></td>
              <td><?= money($f['price']) ?></td>
              <td><?= (int) $f['stock'] > 0 ? (int) $f['stock'] : '<span class="pill warn">Agotado</span>' ?></td>
              <td><?= $f['special_offer'] ? '<span class="pill offer">Oferta</span>' : '<span class="pill no">No</span>' ?></td>
              <td><?= $f['active'] ? '<span class="pill on">Activo</span>' : '<span class="pill off">Oculto</span>' ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$filas): ?>
            <tr><td colspan="7" class="text-center py-4" style="color:var(--muted)">🔍 <?= e($vacio) ?></td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
<?php
}

/** Barra para ir de un reporte a otro sin regresar al menú. */
function reporte_nav(): void
{
    $actual = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
    $items = [
        'reportes.php'            => '🏠 Menú de reportes',
        'reporte_general.php'     => '📋 General',
        'reporte_filtros.php'     => '🔎 Con filtros',
        'reporte_estadistico.php' => '📈 Estadístico',
        'reporte_productos.php'   => '🗂️ Por tipo',
        'usuarios.php'            => '👥 Usuarios',
        'fallas.php'              => '🐞 Fallas',
    ];
    echo '<nav class="rep-nav no-print" aria-label="Reportes">';
    foreach ($items as $archivo => $texto) {
        echo '<a href="' . e($archivo) . '"' . ($archivo === $actual ? ' class="active" aria-current="page"' : '') . '>' . $texto . '</a>';
    }
    echo '</nav>';
}

/** Abre la página: protección, menú de la tienda, estilos y banner del reporte. */
function reporte_inicio(string $titulo, string $emoji = '📊', array $chips = []): void
{
    reporte_guard();
    page_head($titulo);
    reporte_css();
    ?>
<section class="section rep-page">
  <div class="container">
    <div class="rep-banner">
      <img class="chibi-deco b" src="img/chibi-amarilla.png" alt="">
      <img class="chibi-deco" src="img/chibi-rosa.png" alt="">
      <span class="rep-badge">✨ Panel de reportes</span>
      <h1><span class="emoji"><?= $emoji ?></span> <?= e(strtoupper($titulo)) ?></h1>
      <div class="rep-chips">
        <span>🏪 <?= e(config()['store']['name']) ?> · Sistema de administración</span>
        <span>📅 Fecha de generación: <?= date('d/m/Y H:i') ?></span>
        <?php foreach ($chips as $c): ?><span><?= e($c) ?></span><?php endforeach; ?>
      </div>
    </div>
    <?php reporte_nav(); ?>
    <div class="rep-card">
<?php
}

/** Cierra el reporte con los botones de imprimir y regresar. */
function reporte_fin(): void
{
    ?>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3 no-print">
      <button type="button" class="btn btn-star" onclick="window.print()">🖨️ Imprimir reporte</button>
      <a class="btn btn-ghost" href="reportes.php">&larr; Volver a reportes</a>
      <a class="btn btn-ghost" href="index.php">🏠 Regresar al menú principal</a>
    </div>
  </div>
</section>
<?php
    page_foot();
}
