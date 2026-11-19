<?php

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

require_once APP_PATH . '/core/helpers.php';

date_default_timezone_set((string) config('app.timezone', 'Asia/Jakarta'));

/**
 * BASE_URL dihitung otomatis, sehingga aplikasi tetap jalan
 * baik di http://localhost/siakad-mvc/public maupun di virtual host.
 */
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$baseUrl = rtrim(str_replace('/index.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Autoloader PSR-4 sederhana untuk namespace App\.
 */
spl_autoload_register(static function (string $class): void {
    $prefixes = [
        'App\\Core\\'        => APP_PATH . '/core/',
        'App\\Controllers\\' => APP_PATH . '/controllers/',
        'App\\Models\\'      => APP_PATH . '/models/',
    ];

    foreach ($prefixes as $prefix => $path) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = $path . $relative . '.php';

        if (is_file($file)) {
            require_once $file;
        }

        return;
    }
});

$router = new App\Core\Router();

require APP_PATH . '/routes/web.php';

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
