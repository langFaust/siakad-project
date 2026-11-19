<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Modul extends Model
{
    protected static string $table = 'modul';
    protected static string $primaryKey = 'kode_modul';
    protected static array $fillable = ['kode_modul', 'nama_modul'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return static::all('nama_modul ASC');
        }

        return Database::fetchAll(
            'SELECT * FROM modul WHERE nama_modul LIKE ? OR kode_modul LIKE ? ORDER BY nama_modul ASC',
            ['%' . $keyword . '%', '%' . $keyword . '%']
        );
    }

    public static function options(): array
    {
        return parent::optionList('nama_modul', 'nama_modul ASC');
    }
}
