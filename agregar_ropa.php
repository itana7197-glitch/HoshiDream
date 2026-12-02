<?php
// Agrega a la categoría ROPA los 7 productos que aún no tienen foto local y descarga sus fotos a uploads/.
// Úsalo UNA vez desde tu equipo: http://localhost/HoshiDream/agregar_ropa.php
// (necesita internet y que MySQL esté encendido). Puedes borrarlo después.
require __DIR__ . '/includes/auth.php';
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if (php_sapi_name() !== 'cli' && !in_array($ip, ['127.0.0.1', '::1'], true)) { http_response_code(403); exit('Solo desde tu equipo.'); }

// [nombre, descripción, precio, stock, nombre de archivo (sin extensión), URL de la foto]
$items = [
 ['Playera Haikyu Hinata', 'Playera con Shoyo Hinata de Haikyu!!', 329.00, 23, 'playera-haikyu-hinata', 'https://images.openai.com/static-rsc-4/xEyPzq5PHU85GTMCPu8HUMl07o8bTK_Hv9Q3Q6MwBjOtIIOlDz_ZbV7FsfYsy5gqAx-R-Zg15GU-Ym81uNSAqIWRexdB9KqY4OBnw1KxbyKP6_1721ccEs_LFK9L9cXpeT2qcnTdv21SRngVl4yy-ZpXCBaerE_RX8rirBKqCJc?purpose=inline'],
 ['Playera Pikachu', 'Playera unisex con la cara de Pikachu.', 299.00, 35, 'playera-pikachu', 'https://images.openai.com/static-rsc-4/2Y__zZPtXMM7O8ljNTf18ApbiXm3M1S51mZ3Qut-58u4Jo-afLGK4-1e-3UzkkeY-WB3F96z9ABJ_ktGek3zNSgBO4lU8RvNMZE98yuUOwrXl91PLUo493Sr5_2yIWKQcwSa6K0QzT5L6Ds9o8C3Guh3npFUWsDWwtcc-lXn9Bs?purpose=inline'],
 ['Sudadera Bachira Blue Lock', 'Sudadera con diseño de Bachira de Blue Lock.', 529.00, 13, 'sudadera-bachira-blue-lock', 'https://images.openai.com/static-rsc-4/Vq5nS2Qfj7e0GnKFp5y1cZwj8bbDHqRjjxJJxhb6dEz2dyCO2m0lNPRlizS6YnotzwINpNPBFNuXaX2OSIFNlMKxU22xCMWz3O6x-j34fkKYSjmm-3QZ-0r2zgtHtxug04vQDpQopAwn1VJzUwdtyxh2qJBWJX-YLgDjgOsfROg?purpose=inline'],
 ['Sudadera NERV Evangelion', 'Sudadera con el logo de NERV de Evangelion.', 559.00, 11, 'sudadera-nerv-evangelion', 'https://images.openai.com/static-rsc-4/kFe0ZOTDBA7TEJQDkxqkLiRHf0fz8zREjc2b9f0HaGfi-YI3xzd3cJQVfOaGzA-r9v9SkRdhRPAh2Xd31I4BdlXJGSUTSgZJN1A1UFKKvUfB6AOQ5gbx21FbWGwalL1KYzPPEIE2UgvMGjoIlNO2kQFbrvYF6jSDqnrAmQYDbkk?purpose=inline'],
 ['Sudadera Sukuna Jujutsu Kaisen', 'Sudadera oversize unisex con Sukuna.', 579.00, 12, 'sudadera-sukuna', 'https://images.openai.com/static-rsc-4/r6_peRvosU432szpUMQZOfHLE1KUHwQSDXj-Y4cNQue5Rv4Vh_YFwJe-e72d11Ux0fXjkAEpeUJOiNGuM1C6r9puWm26cGWCyi5YuH0id7H9zf-WvesVlIUi0BSqcBIj60uNp7P1idA8-3lvvj9FpO343GMG7Xc-RzSF1ExOyJ8?purpose=inline'],
 ['Sudadera U.A. Todoroki', 'Sudadera varsity multicolor de U.A. High, My Hero Academia.', 619.00, 10, 'sudadera-ua-todoroki', 'https://images.openai.com/static-rsc-4/8RAWvF8Uf64BrsgfG9UxBqV109yckZ9jzUhlWEmvi5XCaHBKXq67EQnKkFBMz5fxh0iutZVj7x894HAZ3eomHKxwbLRZCDtFJ1m0pPhTORfiKeSvn9P8cf5CxPo007BVdHXIrn6qrIN55W_CyI8ZDJrqhs9fqPJ4FtaMYfSvmKE?purpose=inline'],
 ['Sudadera Naruto Shippuden', 'Sudadera con estampado de Naruto Shippuden.', 539.00, 15, 'sudadera-naruto-shippuden', 'https://images.openai.com/static-rsc-4/deMDjrRFQfYc4M66A7a9dLRt-TsVLqQ7OhE7CmXWSOZdRz9JWQMFKrnussMickSF0yuB_TEdShSdrhCvi00y_tC-2aCB-DixNe298KMp1GHSA6zA5QmvJgWKry83kv4Y6yLggHWTase7NXGJ7TmTApc28AQXh5Yqv2QxhX9w0Gk?purpose=inline'],
];

function bajar(string $url): ?string {
    $ctx = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\nAccept: image/*\r\n", 'timeout' => 25, 'follow_location' => 1]]);
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 25,
            CURLOPT_USERAGENT => 'Mozilla/5.0', CURLOPT_HTTPHEADER => ['Accept: image/*'], CURLOPT_SSL_VERIFYPEER => false]);
        $d = curl_exec($ch); curl_close($ch);
        if (is_string($d) && $d !== '') return $d;
    }
    $d = @file_get_contents($url, false, $ctx);
    return is_string($d) && $d !== '' ? $d : null;
}
function extension(string $d): ?string {
    if (str_starts_with($d, "\xFF\xD8\xFF")) return 'jpg';
    if (str_starts_with($d, "\x89PNG")) return 'png';
    if (str_starts_with($d, 'RIFF') && substr($d, 8, 4) === 'WEBP') return 'webp';
    if (str_starts_with($d, 'GIF8')) return 'gif';
    return null; // no es imagen (p. ej. página de "Security Check")
}

header('Content-Type: text/html; charset=utf-8');
echo "<body style='font-family:sans-serif;max-width:760px;margin:2rem auto'><h1>Agregar ropa — Hoshi Dream</h1>";
$db = database();
$mapFile = __DIR__ . '/database/imagenes_productos.json';
$map = is_file($mapFile) ? (json_decode((string) file_get_contents($mapFile), true) ?: []) : [];
$exists = $db->prepare('SELECT id, image FROM products WHERE name = ?');
$ins = $db->prepare("INSERT INTO products (name, category, description, price, stock, active, special_offer, emoji, image) VALUES (?, 'Ropa', ?, ?, ?, 1, 0, '', ?)");
$upd = $db->prepare('UPDATE products SET image = ? WHERE id = ?');
@mkdir(upload_dir(), 0777, true);

foreach ($items as [$name, $desc, $price, $stock, $slug, $url]) {
    $file = null;
    foreach (['jpg', 'png', 'webp', 'gif'] as $x) if (is_file(upload_dir() . "/$slug.$x")) { $file = "$slug.$x"; break; }
    if (!$file) {
        $data = bajar($url);
        $ext = $data ? extension($data) : null;
        if ($ext) { file_put_contents(upload_dir() . "/$slug.$ext", $data); $file = "$slug.$ext"; }
    }
    $exists->execute([$name]);
    $row = $exists->fetch();
    if (!$row) { $ins->execute([$name, $desc, $price, $stock, $file]); $est = 'producto agregado'; }
    else { if ($file) $upd->execute([$file, $row['id']]); $est = 'ya existía, foto actualizada'; }
    if ($file) $map[$name] = $file;
    echo $file ? "<p style='color:#0a7d33'>✔ " . e($name) . " — $est — uploads/" . e($file) . "</p>"
               : "<p style='color:#c0182d'>✘ " . e($name) . " — $est, pero la foto no se pudo descargar. Guarda tu foto como uploads/$slug.jpg (o .png/.webp) y vuelve a abrir esta página.</p>";
}
file_put_contents($mapFile, json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
echo "<p><b>Listo.</b> Revisa <a href='catalogo.php?cat=Ropa'>el catálogo de Ropa</a>. Si alguna foto falló, puedes subirla también desde admin.php (Editar &gt; Foto del producto).</p></body>";
