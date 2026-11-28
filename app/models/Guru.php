<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Guru extends Model
{
    protected static string $table = 'guru';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'kode_guru';
    protected static array $fillable = ['kode_guru', 'nama_guru', 'nip', 'jenis_kelamin', 'tanggal_lahir'];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|\App\Core\Paginator
    {
        $keyword = trim((string) $keyword);
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE nama_guru LIKE ? OR nip LIKE ? OR kode_guru LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like];
        }

        if ($page > 0 && $perPage > 0) {
            return \App\Core\Paginator::fromQuery(
                'SELECT COUNT(*) AS total FROM guru' . $where,
                'SELECT * FROM guru' . $where . ' ORDER BY nama_guru ASC',
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll('SELECT * FROM guru' . $where . ' ORDER BY nama_guru ASC', $params);
    }

    public static function options(): array
    {
        return parent::optionList('nama_guru', 'nama_guru ASC');
    }
}
