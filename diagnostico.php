<?php
// Página de diagnóstico: borra este archivo cuando todo funcione.
require __DIR__ . '/includes/auth.php';
$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) { http_response_code(403); exit('Solo desde tu equipo.'); }

$_SESSION['diag'] = ($_SESSION['diag'] ?? 0) + 1;
$ok  = fn($t) => "<p style='color:#0a7d33'>✔ $t</p>";
$bad = fn($t) => "<p style='color:#c0182d'>✘ $t</p>";
echo "<meta charset='utf-8'><body style='font-family:sans-serif;max-width:720px;margin:2rem auto'><h1>Diagnóstico HoshiDream</h1>";
echo $ok('PHP ' . PHP_VERSION . ' — servidor: ' . e($_SERVER['SERVER_SOFTWARE'] ?? 'desconocido'));
echo "<p>Sesión: visita #{$_SESSION['diag']} — <b>recarga la página: si el número NO sube, las sesiones no funcionan</b> y el login (cliente y admin) no puede funcionar con este servidor.</p>";
echo "<p>Parámetro GET de prueba: <a href='?x=1'>?x=1</a> → " . (isset($_GET['x']) ? $ok('el servidor sí pasa parámetros GET') : 'haz clic en el enlace') . '</p>';

try {
    $db = database();
    echo $ok('Conexión a MySQL correcta');
    $n = (int) $db->query('SELECT COUNT(*) FROM products')->fetchColumn();
    echo $n > 0 ? $ok("Tabla products: $n productos") : $bad('La tabla products está vacía: importa database/hoshidream.sql');
    foreach ($db->query('SELECT category, COUNT(*) n, SUM(active) a FROM products GROUP BY category') as $r) {
        echo "<p>&nbsp;&nbsp;• " . e($r['category']) . ": {$r['n']} productos ({$r['a']} activos)</p>";
    }
    $u = (int) $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    echo $ok("Tabla users: $u clientes registrados");
} catch (Throwable $ex) {
    echo $bad('Error de base de datos: ' . e($ex->getMessage()));
}
echo "<p>Usuario admin configurado: <b>" . e(config()['admin']['user']) . '</b> (la contraseña está en config/config.php)</p>';
echo "<p>El admin entra por <a href='admin.php'>admin.php</a>, no por login.php.</p>";
