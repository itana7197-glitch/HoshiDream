<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Método HTTP; con valor por defecto para servidores (p. ej. Five Server) que no definen REQUEST_METHOD. */
function request_method(): string
{
    return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? (!empty($_POST) ? 'POST' : 'GET')));
}

function config(): array
{
    static $c = null;
    if ($c === null) {
        $c = require __DIR__ . '/../config/config.php';
    }
    return $c;
}

function database(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config();
        $dsn = "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $ex) {
            http_response_code(500);
            exit('No se pudo conectar a la base de datos. Inicia MySQL en XAMPP e importa database/hoshidream.sql en phpMyAdmin.');
        }
    }
    return $pdo;
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function money($n): string
{
    return '$' . number_format((float) $n, 2);
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    $sent = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf(), $sent)) {
        http_response_code(419);
        exit('Sesión expirada. Vuelve atrás y recarga la página.');
    }
}

function current_user(): ?array
{
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $s = database()->prepare('SELECT id, name, email FROM users WHERE id = ?');
            $s->execute([(int) $_SESSION['user_id']]);
            $user = $s->fetch() ?: null;
        }
    }
    return $user;
}

function require_login(): array
{
    $u = current_user();
    if (!$u) {
        flash('Inicia sesión para continuar.');
        redirect('login.php');
    }
    return $u;
}

function is_admin(): bool
{
    return !empty($_SESSION['admin']);
}

function flash(?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

/** Precio final: el descuento de miembro (-15 %) en productos en oferta solo aplica con cuenta. */
function price_for(array $p): float
{
    $price = (float) $p['price'];
    if (!empty($p['special_offer']) && current_user()) {
        return round($price * 0.85, 2);
    }
    return $price;
}

function cart_count(): int
{
    return (int) array_sum($_SESSION['cart'] ?? []);
}

/** Secciones de la tienda: emoji, clase de color y descripción corta. */
function categories(): array
{
    return [
        'Figuras'    => ['emoji' => '🎎', 'class' => 'c-figuras',    'desc' => 'Coleccionables y estatuas'],
        'Manga'      => ['emoji' => '📚', 'class' => 'c-manga',      'desc' => 'Tomos en español'],
        'Ropa'       => ['emoji' => '👕', 'class' => 'c-ropa',       'desc' => 'Playeras, sudaderas y más'],
        'Accesorios' => ['emoji' => '🎒', 'class' => 'c-accesorios', 'desc' => 'Llaveros, tazas, pósters'],
    ];
}

function upload_dir(): string
{
    return __DIR__ . '/../uploads';
}

/** Foto de cada personaje/producto según su nombre (database/imagenes_productos.json). Nunca se sobrescribe. */
function product_image_map(): array
{
    static $map = null;
    if ($map === null) {
        $map = [];
        $file = __DIR__ . '/../database/imagenes_productos.json';
        $rows = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        foreach (is_array($rows) ? $rows : [] as $name => $img) {
            $map[mb_strtolower(trim((string) $name))] = (string) $img;
        }
    }
    return $map;
}

/** Palabras del nombre -> foto (database/imagenes_palabras.json): sirve cuando el producto se llama distinto (ej. "Playera Death Note Ryuk"). */
function product_keyword_image(string $name): string
{
    static $rules = null;
    if ($rules === null) {
        $file = __DIR__ . '/../database/imagenes_palabras.json';
        $rules = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        if (!is_array($rules)) { $rules = []; }
    }
    $n = mb_strtolower($name);
    $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $n);
    if ($t === false || $t === '') { $t = strtr($n, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n']); }
    $words = preg_split('/[^a-z0-9]+/', strtolower((string) $t), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    // Palabras de accesorios: una regla de ROPA nunca se aplica a ellos (ej. "Collar Sailor Moon" no es una camisa).
    $ban = ['collar', 'termo', 'lentes', 'libreta', 'funda', 'cartera', 'llavero', 'llaveros', 'lampara', 'peluche', 'pin', 'pines',
            'portavasos', 'pulsera', 'poster', 'bolsa', 'tote', 'mochila', 'gorra', 'taza', 'mousepad', 'stickers', 'calendario',
            'aretes', 'banda', 'cuaderno', 'figura', 'manga', 'funko', 'estatua', 'bufanda'];
    foreach ($rules as $r) {
        if (preg_match('/^(playera|camisa|hoodie|sudadera|chamarra|pijama|calcetas)-/', basename((string) ($r['file'] ?? ''))) && array_intersect($ban, $words)) {
            continue;
        }
        $all = $r['all'] ?? [];
        $none = $r['none'] ?? [];
        if ($all && !array_diff($all, $words) && !array_intersect($none, $words)) {
            $f = basename((string) ($r['file'] ?? ''));
            if ($f !== '' && is_file(upload_dir() . '/' . $f)) { return $f; }
        }
    }
    return '';
}

/** Foto del producto. Si la base no la trae, usa la foto del personaje por nombre; solo si no hay ninguna, el logo. */
function product_media(array $p): string
{
    // Prioriza la imagen asignada por nombre para evitar que una ruta antigua
    // guardada en la base de datos deje el producto mostrando el logo.
    $name = mb_strtolower(trim((string) ($p['name'] ?? '')));
    $mapped = basename(product_image_map()[$name] ?? '');
    $stored = basename((string) ($p['image'] ?? ''));

    $img = '';
    if ($mapped !== '' && is_file(upload_dir() . '/' . $mapped)) {
        $img = $mapped;
    } elseif ($stored !== '' && is_file(upload_dir() . '/' . $stored)) {
        $img = $stored;
    }

    // Si el producto tiene otro nombre (lo editaste en admin), se busca por palabras del nombre.
    if ($img === '') {
        $img = product_keyword_image((string) ($p['name'] ?? ''));
    }

    // Último recurso: foto cuyo nombre de archivo es el nombre del producto (ej. playera-pochita.jpg).
    if ($img === '') {
        $slug = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string) ($p['name'] ?? ''))), '-'));
        foreach ($slug === '' ? [] : ['jpg', 'jpeg', 'png', 'webp'] as $x) {
            if (is_file(upload_dir() . '/' . $slug . '.' . $x)) { $img = $slug . '.' . $x; break; }
        }
    }

    if ($img !== '') {
        return '<img src="uploads/' . e($img) . '?v=' . (int) @filemtime(upload_dir() . '/' . $img) . '" alt="' . e($p['name'] ?? '') . '" loading="lazy">';
    }
    return '<img class="ph-logo" src="img/logo.png" alt="' . e($p['name'] ?? 'Hoshi Dream') . '" loading="lazy">';
}

function category_class(string $cat): string
{
    $c = categories();
    return $c[$cat]['class'] ?? 'c-otros';
}

/** Guarda una imagen subida (jpg, png, gif, webp; máx. 4 MB). Devuelve el nombre del archivo o null si no se subió nada. */
function save_upload(array $f): ?string
{
    if (empty($f['name']) || ($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('No se pudo subir la imagen (código ' . (int) $f['error'] . ').');
    }
    if ($f['size'] > 4 * 1024 * 1024) {
        throw new RuntimeException('La imagen pesa más de 4 MB.');
    }
    $info = @getimagesize($f['tmp_name']);
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]])) {
        throw new RuntimeException('Sube una imagen JPG, PNG, GIF o WEBP.');
    }
    $dir = upload_dir();
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('No se pudo guardar la imagen en la carpeta uploads.');
    }
    return $name;
}

function delete_image(?string $name): void
{
    if ($name) {
        $path = upload_dir() . '/' . basename($name);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

/**
 * Icono cambiable: si existe img/icons/<clave>.png (o .webp .jpg .svg .gif) se muestra esa imagen;
 * si no, se muestra el emoji. Ver README para la lista de claves.
 */
function icon(string $key, string $emoji, string $class = ''): string
{
    static $files = null;
    if ($files === null) {
        // Busca en img/icons y también en img/ (por si la imagen quedó en la carpeta equivocada).
        $files = [];
        foreach (['img/icons', 'img'] as $folder) {
            foreach (glob(__DIR__ . '/../' . $folder . '/*') ?: [] as $path) {
                if (!is_file($path)) continue;
                $name = strtolower(basename($path));
                // acepta mayúsculas y dobles extensiones (figuras.png.png)
                if (!preg_match('/^(.+?)(\.(png|webp|jpe?g|svg|gif))+$/', $name, $m)) continue;
                $k = $m[1];
                $sz = @getimagesize($path);
                // Las imágenes muy alargadas (carteles) no son iconos: se usan como portada (ver cover_image).
                if ($sz && $sz[1] > 0 && ($sz[0] / $sz[1] < 0.8 || $sz[0] / $sz[1] > 1.25)) continue;
                if (!isset($files[$k])) $files[$k] = $folder . '/' . basename($path);
            }
        }
    }
    $k = strtolower($key);
    if (isset($files[$k]) && !in_array($k, ['logo', 'favicon', 'chibi-rosa', 'chibi-amarilla'], true)) {
        return '<img class="icon-img ' . e($class) . '" src="' . e($files[$k]) . '" alt="" loading="lazy">';
    }
    return '<span class="icon-emoji ' . e($class) . '">' . $emoji . '</span>';
}

/**
 * Portada grande de una sección (tarjeta del catálogo).
 * Busca img/portadas/<clave>.* ; si no existe, usa img/icons/<clave>.* o img/<clave>.* cuando la imagen NO es cuadrada (un cartel).
 */
function cover_image(string $key): ?string
{
    $key = strtolower($key);
    foreach (['img/portadas', 'img/icons', 'img'] as $folder) {
        foreach (glob(__DIR__ . '/../' . $folder . '/*') ?: [] as $path) {
            $name = strtolower(basename($path));
            if (!is_file($path) || !preg_match('/^(.+?)(\.(png|webp|jpe?g|gif))+$/', $name, $m) || $m[1] !== $key) continue;
            $sz = @getimagesize($path);
            if (!$sz || $sz[1] <= 0) continue;
            $ratio = $sz[0] / $sz[1];
            if ($folder === 'img/portadas' || $ratio < 0.8 || $ratio > 1.25) {
                return $folder . '/' . basename($path);
            }
        }
    }
    return null;
}

/** Página actual (para volver después de agregar al carrito). */
function current_page(): string
{
    $q = $_SERVER['QUERY_STRING'] ?? '';
    return basename((string) ($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? 'index.php')) . ($q !== '' ? '?' . $q : '');
}

/** Carpeta donde se guarda el respaldo de los productos. */
function backup_dir(): string
{
    return __DIR__ . '/../respaldo';
}

/** Guarda todos los productos en respaldo/productos.json (y una copia con fecha). Devuelve true si se pudo. */
function backup_products(PDO $db): bool
{
    $dir = backup_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
        return false;
    }
    $rows = $db->query('SELECT name, category, description, price, stock, active, special_offer, emoji, image FROM products ORDER BY id')->fetchAll();
    $json = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    if ($json === false) {
        return false;
    }
    $ok = @file_put_contents($dir . '/productos.json', $json) !== false;
    @file_put_contents($dir . '/productos-' . date('Y-m-d_H-i') . '.json', $json);
    return $ok;
}

/** Reemplaza los productos de la base con los de respaldo/productos.json. Devuelve cuántos restauró, o -1 si no hay respaldo. */
function restore_products(PDO $db): int
{
    $file = backup_dir() . '/productos.json';
    if (!is_file($file)) {
        return -1;
    }
    $rows = json_decode((string) file_get_contents($file), true);
    if (!is_array($rows)) {
        return -1;
    }
    $db->beginTransaction();
    try {
        $db->exec('DELETE FROM products');
        $ins = $db->prepare('INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image) VALUES (?,?,?,?,?,?,?,?,?)');
        foreach ($rows as $r) {
            $ins->execute([
                (string) $r['name'], (string) $r['category'], (string) ($r['description'] ?? ''),
                (float) $r['price'], (int) $r['stock'], (int) $r['active'], (int) $r['special_offer'],
                (string) ($r['emoji'] ?? '🎁'), ($r['image'] ?? '') !== '' ? (string) $r['image'] : null,
            ]);
        }
        $db->commit();
    } catch (Throwable $ex) {
        $db->rollBack();
        return -1;
    }
    return count($rows);
}


/* ---------- Reporte de fallas ---------- */

/** Tipos de falla que el usuario puede elegir al reportar. */
function bug_types(): array
{
    return [
        'Error visual',
        'Una página no carga',
        'Problema con el carrito',
        'Problema al iniciar sesión o crear cuenta',
        'Precio o producto incorrecto',
        'Otro',
    ];
}

/** Estados de un reporte de falla (clave en la base => texto). */
function bug_statuses(): array
{
    return ['nuevo' => 'Nuevo', 'en_revision' => 'En revisión', 'resuelto' => 'Resuelto'];
}

/** Crea la tabla bug_reports si no existe (así no hace falta volver a importar el .sql). */
function ensure_bug_reports_table(PDO $db): void
{
    $db->exec("CREATE TABLE IF NOT EXISTS bug_reports (
      id INT AUTO_INCREMENT PRIMARY KEY,
      user_id INT NULL,
      type VARCHAR(60) NOT NULL,
      page VARCHAR(150) NOT NULL DEFAULT '',
      message TEXT NOT NULL,
      status ENUM('nuevo','en_revision','resuelto') NOT NULL DEFAULT 'nuevo',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      INDEX idx_bug_status (status),
      INDEX idx_bug_user (user_id)
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
}
