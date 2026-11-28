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
