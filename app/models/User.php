<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'name', 'email', 'password', 'role', 'kode_guru', 'nis',
    ];

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch('SELECT * FROM users WHERE email = ? LIMIT 1', [$email]);
    }

    /**
     * Cari akun berdasarkan email, NIP guru, atau NIS siswa.
     */
    public static function findByIdentifier(string $identifier): ?array
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        // Email dapat digunakan oleh seluruh role.
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return Database::fetch(
                'SELECT * FROM users WHERE email = ? LIMIT 1',
                [$identifier]
            );
        }

        // Guru login memakai tepat 8 digit pertama NIP.
        if (preg_match('/^\d{8}$/', $identifier) === 1) {
            $guru = Database::fetch(
                'SELECT u.* FROM users u
                 INNER JOIN guru g ON g.kode_guru = u.kode_guru
                 WHERE LEFT(g.nip, 8) = ? AND u.role = \'guru\'
                 LIMIT 1',
                [$identifier]
            );

            if ($guru !== null) {
                return $guru;
            }
        }

        // Siswa login memakai NIS.
        return Database::fetch(
            'SELECT * FROM users WHERE nis = ? AND role = \'siswa\' LIMIT 1',
            [$identifier]
        );
    }

    public static function createForGuru(array $guru): string|int
    {
        $kodeGuru = (string) $guru['kode_guru'];
        if (self::findByKodeGuru($kodeGuru) !== null) {
            throw new \RuntimeException('Guru sudah memiliki akun login.');
        }

        return self::create([
            'name' => $guru['nama_guru'],
            'email' => self::uniqueSystemEmail('guru.' . self::slug((string) $kodeGuru)),
            'password' => password_hash((string) $guru['tanggal_lahir'], PASSWORD_DEFAULT),
            'role' => 'guru',
            'kode_guru' => $kodeGuru,
            'nis' => null,
        ]);
    }

    public static function createForSiswa(array $siswa): string|int
    {
        $nis = (string) $siswa['nis'];
        if (self::findByNis($nis) !== null) {
            throw new \RuntimeException('Siswa sudah memiliki akun login.');
        }

        return self::create([
            'name' => $siswa['nama'],
            'email' => self::uniqueSystemEmail('siswa.' . self::slug($nis)),
            'password' => password_hash((string) $siswa['tanggal_lahir'], PASSWORD_DEFAULT),
            'role' => 'siswa',
            'kode_guru' => null,
            'nis' => $nis,
        ]);
    }

    public static function syncGuru(string $kodeGuru, string $name): void
    {
        Database::execute(
            'UPDATE users SET name = ? WHERE kode_guru = ? AND role = \'guru\'',
            [$name, $kodeGuru]
        );
    }

    public static function syncSiswa(string $nis, string $name): void
    {
        Database::execute(
            'UPDATE users SET name = ? WHERE nis = ? AND role = \'siswa\'',
            [$name, $nis]
        );
    }

    public static function updatePasswordForUser(int $id, string $password): bool
    {
        return Database::execute(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $id]
        );
    }

    private static function uniqueSystemEmail(string $prefix): string
    {
        $base = strtolower($prefix) . '@siakad.local';
        $email = $base;
        $suffix = 1;

        while (self::findByEmail($email) !== null) {
            $email = strtolower($prefix) . '.' . $suffix . '@siakad.local';
            $suffix++;
        }

        return $email;
    }

    private static function slug(string $value): string
    {
        $value = preg_replace('/[^a-zA-Z0-9]+/', '.', trim($value)) ?? '';
        return trim(strtolower($value), '.') ?: 'akun';
    }

    public static function findByKodeGuru(string $kodeGuru, ?int $ignoreId = null): ?array
    {
        $sql = 'SELECT * FROM users WHERE kode_guru = ?';
        $params = [$kodeGuru];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        return Database::fetch($sql . ' LIMIT 1', $params);
    }

    public static function findByNis(string $nis, ?int $ignoreId = null): ?array
    {
        $sql = 'SELECT * FROM users WHERE nis = ?';
        $params = [$nis];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        return Database::fetch($sql . ' LIMIT 1', $params);
    }

    public static function withRelations(): array
    {
        return Database::fetchAll(
            'SELECT u.*, g.nama_guru, s.nama AS nama_siswa
             FROM users u
             LEFT JOIN guru g ON g.kode_guru = u.kode_guru
             LEFT JOIN siswa s ON s.nis = u.nis
             ORDER BY FIELD(u.role, \'admin\', \'guru\', \'siswa\'), u.name ASC'
        );
    }

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|\App\Core\Paginator
    {
        $keyword = trim((string) $keyword);
        $from = ' FROM users u
             LEFT JOIN guru g ON g.kode_guru = u.kode_guru
             LEFT JOIN siswa s ON s.nis = u.nis';
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE u.name LIKE ? OR u.email LIKE ? OR u.role LIKE ? OR g.nama_guru LIKE ? OR s.nama LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like, $like, $like];
        }

        $select = 'SELECT u.*, g.nama_guru, s.nama AS nama_siswa';
        $order = " ORDER BY FIELD(u.role, 'admin', 'guru', 'siswa'), u.name ASC";

        if ($page > 0 && $perPage > 0) {
            return \App\Core\Paginator::fromQuery(
                'SELECT COUNT(*) AS total' . $from . $where,
                $select . $from . $where . $order,
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll($select . $from . $where . $order, $params);
    }

    public static function updatePassword(int $id, string $password): bool
    {
        return Database::execute(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $id]
        );
    }
}
