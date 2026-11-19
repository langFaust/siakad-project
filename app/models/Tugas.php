<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Tugas extends Model
{
    protected static string $table = 'tugas';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'kode_matkul', 'kode_kelas', 'kode_guru', 'judul', 'deskripsi',
        'tanggal_diberikan', 'tenggat',
    ];

    public static function forKelas(string $kodeKelas): array
    {
        return Database::fetchAll(
            'SELECT t.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_matkul = t.kode_matkul
             JOIN guru g ON g.kode_guru = t.kode_guru
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.kode_kelas = ?
             ORDER BY t.tenggat ASC, t.id DESC',
            [$kodeKelas]
        );
    }

    public static function forGuru(string $kodeGuru): array
    {
        return Database::fetchAll(
            'SELECT t.*, mp.nama_mapel, k.nama_kelas, k.tingkat
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_matkul = t.kode_matkul
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.kode_guru = ?
             ORDER BY t.tenggat ASC, t.id DESC',
            [$kodeGuru]
        );
    }

    public static function detail(int $id): ?array
    {
        return Database::fetch(
            'SELECT t.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_matkul = t.kode_matkul
             JOIN guru g ON g.kode_guru = t.kode_guru
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function countForKelas(string $kodeKelas): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM tugas WHERE kode_kelas = ?', [$kodeKelas]);

        return (int) ($row['total'] ?? 0);
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM tugas WHERE kode_guru = ?', [$kodeGuru]);

        return (int) ($row['total'] ?? 0);
    }

    public static function deleteForGuru(int $id, string $kodeGuru): bool
    {
        return Database::execute(
            'DELETE FROM tugas WHERE id = ? AND kode_guru = ?',
            [$id, $kodeGuru]
        );
    }
}
