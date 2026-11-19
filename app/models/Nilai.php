<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class Nilai extends Model
{
    protected static string $table = 'nilai';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'nis', 'kode_matkul', 'kode_semester', 'kode_tahun_ajaran',
        'nilai_tugas', 'nilai_uts', 'nilai_uas',
    ];

    /**
     * Nilai milik satu siswa, lengkap dengan nama mapel/semester/tahun ajaran.
     */
    public static function forStudent(string $nis): array
    {
        return Database::fetchAll(
            'SELECT n.*, mp.nama_mapel, sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM nilai n
             JOIN mata_pelajaran mp ON mp.kode_matkul = n.kode_matkul
             JOIN semester sm ON sm.kode_semester = n.kode_semester
             JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = n.kode_tahun_ajaran
             WHERE n.nis = ?
             ORDER BY ta.tahun_mulai DESC, sm.nama_semester ASC, mp.nama_mapel ASC',
            [$nis]
        );
    }

    /**
     * Nilai untuk satu jadwal (mapel + semester + tahun + kelas), di-key berdasarkan NIS.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function forJadwal(array $jadwal): array
    {
        $rows = Database::fetchAll(
            'SELECT n.* FROM nilai n
             WHERE n.kode_matkul = ? AND n.kode_semester = ? AND n.kode_tahun_ajaran = ?
               AND n.nis IN (SELECT s.nis FROM siswa s WHERE s.kode_kelas = ?)',
            [
                $jadwal['kode_matkul'],
                $jadwal['kode_semester'],
                $jadwal['kode_tahun_ajaran'],
                $jadwal['kode_kelas'],
            ]
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(string) $row['nis']] = $row;
        }

        return $result;
    }

    /**
     * Simpan atau perbarui nilai berdasarkan kombinasi unik siswa+mapel+semester+tahun.
     */
    public static function upsert(
        string $nis,
        string $kodeMatkul,
        string $kodeSemester,
        string $kodeTahunAjaran,
        ?float $tugas,
        ?float $uts,
        ?float $uas
    ): void {
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO nilai
                (nis, kode_matkul, kode_semester, kode_tahun_ajaran, nilai_tugas, nilai_uts, nilai_uas, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                nilai_tugas = VALUES(nilai_tugas),
                nilai_uts = VALUES(nilai_uts),
                nilai_uas = VALUES(nilai_uas),
                updated_at = VALUES(updated_at)',
            [$nis, $kodeMatkul, $kodeSemester, $kodeTahunAjaran, $tugas, $uts, $uas, $now, $now]
        );
    }

    /**
     * Rekap seluruh nilai untuk kelas/mapel yang diajar seorang guru.
     */
    public static function rekapForGuru(string $kodeGuru): array
    {
        return Database::fetchAll(
            'SELECT n.*, s.nama, s.kode_kelas, k.nama_kelas, k.tingkat,
                    mp.nama_mapel, sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM nilai n
             JOIN siswa s ON s.nis = n.nis
             JOIN kelas k ON k.kode_kelas = s.kode_kelas
             JOIN mata_pelajaran mp ON mp.kode_matkul = n.kode_matkul
             JOIN semester sm ON sm.kode_semester = n.kode_semester
             JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = n.kode_tahun_ajaran
             WHERE EXISTS (
                 SELECT 1 FROM jadwal jd
                 WHERE jd.kode_guru = ?
                   AND jd.kode_matkul = n.kode_matkul
                   AND jd.kode_kelas = s.kode_kelas
             )
             ORDER BY ta.tahun_mulai DESC, k.nama_kelas ASC, s.nama ASC, mp.nama_mapel ASC',
            [$kodeGuru]
        );
    }

    public static function countForStudent(string $nis): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM nilai WHERE nis = ?', [$nis]);

        return (int) ($row['total'] ?? 0);
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch(
            'SELECT COUNT(*) AS total
             FROM nilai n
             JOIN siswa s ON s.nis = n.nis
             WHERE EXISTS (
                 SELECT 1 FROM jadwal jd
                 WHERE jd.kode_guru = ?
                   AND jd.kode_matkul = n.kode_matkul
                   AND jd.kode_kelas = s.kode_kelas
             )',
            [$kodeGuru]
        );

        return (int) ($row['total'] ?? 0);
    }
}
