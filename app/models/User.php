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

    public static function updatePassword(int $id, string $password): bool
    {
        return Database::execute(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $id]
        );
    }
}
