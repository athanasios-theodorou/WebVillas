<?php

define('APP_NAME', 'WebVillas');
define('BASE_URL', '/webvillas/public');
define('HOME_URL', BASE_URL . '/index.php');

define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', APP_ROOT . '/public');
define('RESOURCES_ROOT', APP_ROOT . '/resources');
define('UPLOADS_ROOT', APP_ROOT . '/storage/uploads');

define('CSS_PATH', BASE_URL . '/../resources/css/app.css');
define('JS_PATH', BASE_URL . '/../resources/js/app.js');

define('IMAGE_PATH', BASE_URL . '/../resources/images');
define('UPLOADS_URL', BASE_URL . '/../storage/uploads');

/*
|--------------------------------------------------------------------------
| Environment-based configuration
|--------------------------------------------------------------------------
*/

define('RECAPTCHA_SITE_KEY', $_ENV['RECAPTCHA_SITE_KEY'] ?? '');
define('RECAPTCHA_SECRET_KEY', $_ENV['RECAPTCHA_SECRET_KEY'] ?? '');

define('MAIL_HOST', $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com');
define('MAIL_PORT', (int) ($_ENV['MAIL_PORT'] ?? 587));
define('MAIL_USERNAME', $_ENV['MAIL_USERNAME'] ?? '');
define('MAIL_PASSWORD', $_ENV['MAIL_PASSWORD'] ?? '');
define('MAIL_FROM_EMAIL', $_ENV['MAIL_FROM_EMAIL'] ?? '');
define('MAIL_FROM_NAME', $_ENV['MAIL_FROM_NAME'] ?? APP_NAME);

define('GOOGLE_MAPS_API_KEY', $_ENV['GOOGLE_MAPS_API_KEY'] ?? '');