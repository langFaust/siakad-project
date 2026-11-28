<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Jadwal extends Model
{
    protected static string $table = 'jadwal';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'hari', 'kode_matkul', 'kode_guru', 'kode_kelas', 'kode_semester', 'kode_tahun_ajaran',
        'jam_masuk', 'jam_keluar',
    ];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|\App\Core\Paginator
    {
        $keyword = trim((string) $keyword);
        $from = ' FROM jadwal jd
                LEFT JOIN mata_pelajaran mp ON mp.kode_matkul = jd.kode_matkul
                LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
                LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
                LEFT JOIN semester sm ON sm.kode_semester = jd.kode_semester
                LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran';
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE mp.nama_mapel LIKE ? OR g.nama_guru LIKE ? OR k.nama_kelas LIKE ? OR sm.nama_semester LIKE ? OR jd.hari LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like, $like, $like];
        }

        $select = 'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas, k.tingkat,
                       sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai';
        $order = " ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jd.jam_masuk ASC";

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

    public static function latest(int $limit = 5): array
    {
        return Database::fetchAll(
            'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_matkul = jd.kode_matkul
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             ORDER BY jd.id DESC
             LIMIT ' . max(1, $limit)
        );
    }

    public static function forGuru(string $kodeGuru): array
    {
        return Database::fetchAll(
            "SELECT jd.*, mp.nama_mapel, k.nama_kelas, k.tingkat,
                    sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kode_kelas = jd.kode_kelas) AS jumlah_siswa
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_matkul = jd.kode_matkul
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             LEFT JOIN semester sm ON sm.kode_semester = jd.kode_semester
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.kode_guru = ?
             ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), k.nama_kelas ASC, jd.jam_masuk ASC",
            [$kodeGuru]
        );
    }

    public static function forKelas(string $kodeKelas): array
    {
        return Database::fetchAll(
            "SELECT jd.*, mp.nama_mapel, g.nama_guru,
                    sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_matkul = jd.kode_matkul
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN semester sm ON sm.kode_semester = jd.kode_semester
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.kode_kelas = ?
             ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jd.jam_masuk ASC",
            [$kodeKelas]
        );
    }

    public static function detail(int $id): ?array
    {
        return Database::fetch(
            'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas,
                    sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_matkul = jd.kode_matkul
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             LEFT JOIN semester sm ON sm.kode_semester = jd.kode_semester
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function optionsForGuru(string $kodeGuru): array
    {
        $rows = static::forGuru($kodeGuru);
        $options = [];

        foreach ($rows as $row) {
            $options[(int) $row['id']] = $row['hari'] . ' ' . $row['nama_mapel'] . ' - ' . $row['nama_kelas']
                . ' (' . substr((string) $row['jam_masuk'], 0, 5) . '-' . substr((string) $row['jam_keluar'], 0, 5) . ')';
        }

        return $options;
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM jadwal WHERE kode_guru = ?', [$kodeGuru]);

        return (int) ($row['total'] ?? 0);
    }
}
