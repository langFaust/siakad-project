<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Semester extends Model
{
    protected static string $table = 'semester';
    protected static string $primaryKey = 'kode_semester';
    protected static array $fillable = ['kode_semester', 'nama_semester'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return static::all('nama_semester ASC');
        }

        return Database::fetchAll(
            'SELECT * FROM semester WHERE nama_semester LIKE ? OR kode_semester LIKE ? ORDER BY nama_semester ASC',
            ['%' . $keyword . '%', '%' . $keyword . '%']
        );
    }

    public static function options(): array
    {
        return parent::optionList('nama_semester', 'nama_semester ASC');
    }
}
