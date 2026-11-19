<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Jurusan extends Model
{
    protected static string $table = 'jurusan';
    protected static string $primaryKey = 'kode_jurusan';
    protected static array $fillable = ['kode_jurusan', 'nama_jurusan'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return static::all('nama_jurusan ASC');
        }

        return Database::fetchAll(
            'SELECT * FROM jurusan WHERE nama_jurusan LIKE ? OR kode_jurusan LIKE ? ORDER BY nama_jurusan ASC',
            ['%' . $keyword . '%', '%' . $keyword . '%']
        );
    }

    public static function options(): array
    {
        return parent::optionList('nama_jurusan', 'nama_jurusan ASC');
    }
}
