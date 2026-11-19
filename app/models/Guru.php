<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Guru extends Model
{
    protected static string $table = 'guru';
    protected static string $primaryKey = 'kode_guru';
    protected static array $fillable = ['kode_guru', 'nama_guru', 'nip', 'jenis_kelamin', 'tanggal_lahir'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return static::all('nama_guru ASC');
        }

        return Database::fetchAll(
            'SELECT * FROM guru WHERE nama_guru LIKE ? OR nip LIKE ? OR kode_guru LIKE ? ORDER BY nama_guru ASC',
            ['%' . $keyword . '%', '%' . $keyword . '%', '%' . $keyword . '%']
        );
    }

    public static function options(): array
    {
        return parent::optionList('nama_guru', 'nama_guru ASC');
    }
}
