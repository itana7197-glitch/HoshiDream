<?php
require __DIR__ . '/includes/auth.php';
if (request_method() === 'POST') {
    verify_csrf();
    $_SESSION = [];
    session_destroy();
}
header('Location: index.php');
exit;
