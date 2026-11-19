<?php

declare(strict_types=1);

/**
 * Installer sederhana: membuat database, tabel, dan data awal.
 *
 * Jalankan lewat terminal:
 *   php database/install.php
 *
 * Atau lewat browser:
 *   http://localhost/siakad-mvc/database/install.php
 */

$config = require __DIR__ . '/../app/config/config.php';
$db = $config['database'];

$isCli = PHP_SAPI === 'cli';

function runSqlFile(PDO $pdo, string $file): int
{
    $sql = file_get_contents($file);

    if ($sql === false) {
        throw new RuntimeException('Tidak bisa membaca file: ' . $file);
    }

    // Hapus komentar baris "-- ..." agar aman saat dipecah.
    $sql = preg_replace('/^\s*--.*$/m', '', $sql) ?? $sql;
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    $count = 0;

    foreach ($statements as $statement) {
        if ($statement === '') {
            continue;
        }

        $pdo->exec($statement);
        $count++;
    }

    return $count;
}

try {
    $serverDsn = sprintf('mysql:host=%s;port=%s;charset=%s', $db['host'], $db['port'], $db['charset']);

    $pdo = new PDO($serverDsn, $db['username'], $db['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => true,
    ]);

    $pdo->exec(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
        $db['database']
    ));

    $pdo->exec(sprintf('USE `%s`', $db['database']));

    $schemaCount = runSqlFile($pdo, __DIR__ . '/schema.sql');
    $seedCount = runSqlFile($pdo, __DIR__ . '/seed.sql');

    $message = "Instalasi berhasil.\n"
        . "Database: {$db['database']}\n"
        . "Statement skema: {$schemaCount}\n"
        . "Statement seed: {$seedCount}\n"
        . "Login admin: admin@siakad.test / admin123\n"
        . "Login guru : guru@siakad.test / guru123\n"
        . "Login siswa: siswa@siakad.test / siswa123\n";

    if ($isCli) {
        echo $message;
    } else {
        echo '<pre style="font-family: monospace; font-size: 14px;">' . htmlspecialchars($message) . '</pre>';
        echo '<p><a href="../public/">Buka aplikasi</a></p>';
    }
} catch (Throwable $exception) {
    $message = 'Instalasi gagal: ' . $exception->getMessage();

    if ($isCli) {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }

    echo '<pre>' . htmlspecialchars($message) . '</pre>';
}
