<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Kelas extends Model
{
    protected static string $table = 'kelas';
    protected static string $primaryKey = 'kode_kelas';
    protected static array $fillable = ['kode_kelas', 'nama_kelas', 'tingkat', 'kode_jurusan', 'kode_guru'];

    public static function search(?string $keyword): array
    {
        $keyword = trim((string) $keyword);
        $sql = 'SELECT k.*, j.nama_jurusan, g.nama_guru,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kode_kelas = k.kode_kelas) AS jumlah_siswa
                FROM kelas k
                LEFT JOIN jurusan j ON j.kode_jurusan = k.kode_jurusan
                LEFT JOIN guru g ON g.kode_guru = k.kode_guru';

        $params = [];

        if ($keyword !== '') {
            $sql .= ' WHERE k.nama_kelas LIKE ? OR k.tingkat LIKE ? OR k.kode_kelas LIKE ? OR j.nama_jurusan LIKE ? OR g.nama_guru LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like, $like, $like];
        }

        $sql .= ' ORDER BY k.tingkat ASC, k.nama_kelas ASC';

        return Database::fetchAll($sql, $params);
    }

    public static function detail(string|int $kode): ?array
    {
        return Database::fetch(
            'SELECT k.*, j.nama_jurusan, g.nama_guru
             FROM kelas k
             LEFT JOIN jurusan j ON j.kode_jurusan = k.kode_jurusan
             LEFT JOIN guru g ON g.kode_guru = k.kode_guru
             WHERE k.kode_kelas = ? LIMIT 1',
            [$kode]
        );
    }

    public static function options(): array
    {
        $rows = Database::fetchAll(
            'SELECT kode_kelas, nama_kelas, tingkat FROM kelas ORDER BY tingkat ASC, nama_kelas ASC'
        );

        $options = [];

        foreach ($rows as $row) {
            $options[(string) $row['kode_kelas']] = $row['nama_kelas'] . ' (Tingkat ' . $row['tingkat'] . ')';
        }

        return $options;
    }
}
