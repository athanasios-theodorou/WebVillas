<?php

require_once __DIR__ . '/../../config/bootstrap.php';

$referer = $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/';

if (isset($_GET['theme'])) {
    $theme = $_GET['theme'];

    if ($theme === 'blue') {
        setcookie('color_scheme', '#7ce0fc', time() + (86400 * 30), '/');
    } elseif ($theme === 'dark') {
        setcookie('color_scheme', '#111827', time() + (86400 * 30), '/');
    } elseif ($theme === 'default') {
        setcookie('color_scheme', '', time() - 3600, '/');
    }
}

header('Location: ' . $referer);
exit;