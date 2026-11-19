<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class MataPelajaran extends Model
{
    protected static string $table = 'mata_pelajaran';
    protected static string $primaryKey = 'kode_matkul';
    protected static array $fillable = ['kode_matkul', 'nama_mapel'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return static::all('nama_mapel ASC');
        }

        return Database::fetchAll(
            'SELECT * FROM mata_pelajaran WHERE nama_mapel LIKE ? OR kode_matkul LIKE ? ORDER BY nama_mapel ASC',
            ['%' . $keyword . '%', '%' . $keyword . '%']
        );
    }

    public static function options(): array
    {
        return parent::optionList('nama_mapel', 'nama_mapel ASC');
    }
}
