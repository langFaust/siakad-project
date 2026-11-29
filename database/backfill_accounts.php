<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('BASE_URL', '');

require_once APP_PATH . '/core/helpers.php';

spl_autoload_register(static function (string $class): void {
    foreach ([
        'App\\Core\\' => APP_PATH . '/core/',
        'App\\Models\\' => APP_PATH . '/models/',
    ] as $prefix => $path) {
        if (!str_starts_with($class, $prefix)) {
            continue;
        }

        $file = $path . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    }
});

$createdGuru = 0;
$createdSiswa = 0;

\App\Core\Database::beginTransaction();

try {
    $gurus = \App\Core\Database::fetchAll('SELECT * FROM guru ORDER BY kode_guru ASC');
    foreach ($gurus as $guru) {
        if (\App\Models\User::findByKodeGuru((string) $guru['kode_guru']) === null) {
            \App\Models\User::createForGuru($guru);
            $createdGuru++;
        }
    }

    $siswa = \App\Core\Database::fetchAll('SELECT * FROM siswa ORDER BY nis ASC');
    foreach ($siswa as $student) {
        if (\App\Models\User::findByNis((string) $student['nis']) === null) {
            \App\Models\User::createForSiswa($student);
            $createdSiswa++;
        }
    }

    \App\Core\Database::commit();
    echo "Akun guru dibuat: {$createdGuru}\n";
    echo "Akun siswa dibuat: {$createdSiswa}\n";
} catch (\Throwable $exception) {
    if (\App\Core\Database::connection()->inTransaction()) {
        \App\Core\Database::rollBack();
    }

    fwrite(STDERR, "Backfill akun gagal: " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
