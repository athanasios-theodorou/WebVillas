<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Load .env file
|--------------------------------------------------------------------------
| Uses parse_ini_file for a simple local setup.
*/

$envPath = dirname(__DIR__) . '/.env';

if (file_exists($envPath)) {
    $env = parse_ini_file($envPath, false, INI_SCANNER_RAW);

    if ($env !== false) {
        foreach ($env as $key => $value) {
            $_ENV[$key] = $value;
        }
    }
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';