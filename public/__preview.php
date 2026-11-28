<?php

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

require_once APP_PATH . '/core/helpers.php';

date_default_timezone_set((string) config('app.timezone', 'Asia/Jakarta'));

$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
define('BASE_URL', rtrim(str_replace('/__preview.php', '', $scriptName), '/'));

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

        $file = $path . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

        if (is_file($file)) {
            require_once $file;
        }

        return;
    }
});

$role = (string) ($_GET['role'] ?? 'admin');

if (!in_array($role, ['admin', 'guru', 'siswa'], true)) {
    $role = 'admin';
}

$accounts = [
    'admin' => 'admin@siakad.test',
    'guru'  => 'guru@siakad.test',
    'siswa' => 'siswa@siakad.test',
];

$user = \App\Models\User::findByEmail($accounts[$role]);

if ($user === null) {
    http_response_code(400);
    exit('Akun demo tidak ditemukan');
}

$_SESSION['user'] = $user;

$next = (string) ($_GET['next'] ?? '');

if ($next !== '') {
    $allowed = ['jurusan', 'guru/tugas', 'siswa', 'guru', 'jadwal', 'akun', 'siswa/create'];

    if (!in_array($next, $allowed, true)) {
        http_response_code(400);
        exit('Halaman tidak valid');
    }

    header('Location: ' . url($next));
    exit;
}

header('Location: ' . url(role_home($role)));
exit;
