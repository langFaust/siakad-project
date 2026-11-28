<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Tugas;

class GuruPortalController extends Controller
{
    private string $kodeGuru;

    public function __construct()
    {
        $this->requireRole(['guru']);

        $this->kodeGuru = (string) (auth_user()['kode_guru'] ?? '');

        if ($this->kodeGuru === '') {
            $this->forbidden('Akun guru ini belum terhubung ke data guru. Hubungi administrator.');
        }
    }

    public function dashboard(): void
    {
        $jadwal = Jadwal::forGuru($this->kodeGuru);
        $tugas = Tugas::forGuru($this->kodeGuru);

        $this->view('guru.dashboard', [
            'title'        => 'Dashboard Guru',
            'jadwal'       => $jadwal,
            'recentTugas'  => array_slice($tugas, 0, 5),
            'totalJadwal'  => count($jadwal),
            'totalKelas'   => Siswa::countKelasForGuru($this->kodeGuru),
            'totalSiswa'   => Siswa::countForGuru($this->kodeGuru),
            'totalTugas'   => Tugas::countForGuru($this->kodeGuru),
        ]);
    }

    public function jadwal(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $selectedHari = (string) ($_GET['hari'] ?? '');

        if (!in_array($selectedHari, $days, true)) {
            $selectedHari = 'Senin';
        }

        $allItems = Jadwal::forGuru($this->kodeGuru);
        $groupedItems = array_fill_keys($days, []);

        foreach ($allItems as $item) {
            $hari = (string) ($item['hari'] ?? '');

            if (isset($groupedItems[$hari])) {
                $groupedItems[$hari][] = $item;
            }
        }

        $this->view('guru.jadwal', [
            'title'        => 'Jadwal Mengajar',
            'groupedItems' => $groupedItems,
            'days'         => $days,
            'selectedHari' => $selectedHari,
        ]);
    }

    public function nilai(): void
    {
        $selectedId = (int) ($_GET['jadwal'] ?? 0);
        $selectedJadwal = null;
        $siswa = [];
        $nilaiMap = [];

        if ($selectedId > 0) {
            $selectedJadwal = $this->jadwalMilik($selectedId);
            $siswa = Siswa::byKelas((string) $selectedJadwal['kode_kelas']);
            $nilaiMap = Nilai::forJadwal($selectedJadwal);
        }

        $this->view('guru.nilai', [
            'title'          => 'Input Nilai',
            'jadwalOptions'  => Jadwal::optionsForGuru($this->kodeGuru),
            'selectedId'     => $selectedId,
            'selectedJadwal' => $selectedJadwal,
            'siswa'          => $siswa,
            'nilaiMap'       => $nilaiMap,
        ]);
    }

    public function nilaiStore(): void
    {
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $jadwal = $this->jadwalMilik($jadwalId);
        $siswa = Siswa::byKelas((string) $jadwal['kode_kelas']);
        $input = is_array($_POST['nilai'] ?? null) ? $_POST['nilai'] : [];

        $errors = [];
        $clean = [];

        foreach ($siswa as $murid) {
            $nis = (string) $murid['nis'];

            foreach (['tugas' => 'nilai_tugas', 'uts' => 'nilai_uts', 'uas' => 'nilai_uas'] as $key => $_) {
                $raw = trim((string) ($input[$nis][$key] ?? ''));

                if ($raw === '') {
                    $clean[$nis][$key] = null;
                    continue;
                }

                if (!is_numeric($raw) || (float) $raw < 0 || (float) $raw > 100) {
                    $errors['nilai'] = 'Nilai harus berupa angka antara 0 sampai 100.';
                    $clean[$nis][$key] = null;
                    continue;
                }

                $clean[$nis][$key] = round((float) $raw, 2);
            }
        }

        if ($errors !== []) {
            flash('errors', $errors);
            $this->redirect('guru/nilai?jadwal=' . $jadwalId);
        }

        foreach ($clean as $nis => $komponen) {
            if ($komponen['tugas'] === null && $komponen['uts'] === null && $komponen['uas'] === null) {
                continue;
            }

            Nilai::upsert(
                (string) $nis,
                (string) $jadwal['kode_matkul'],
                (string) $jadwal['kode_semester'],
                (string) $jadwal['kode_tahun_ajaran'],
                $komponen['tugas'],
                $komponen['uts'],
                $komponen['uas']
            );
        }

        flash('success', 'Nilai berhasil disimpan.');
        $this->redirect('guru/nilai?jadwal=' . $jadwalId);
    }

    public function rekap(): void
    {
        $rows = Nilai::rekapForGuru($this->kodeGuru);

        $akhir = [];

        foreach ($rows as $row) {
            $nilai = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas']);

            if ($nilai !== null) {
                $akhir[] = $nilai;
            }
        }

        $this->view('guru.rekap', [
            'title'   => 'Rekap Nilai',
            'items'   => $rows,
            'rataRata' => $akhir === [] ? null : round(array_sum($akhir) / count($akhir), 2),
        ]);
    }

    public function absensi(): void
    {
        $selectedId = (int) ($_GET['jadwal'] ?? 0);
        $tanggal = trim((string) ($_GET['tanggal'] ?? date('Y-m-d')));

        if (!$this->isValidDate($tanggal)) {
            $tanggal = date('Y-m-d');
        }

        $selectedJadwal = null;
        $siswa = [];
        $absensiMap = [];
        $rekap = [];

        if ($selectedId > 0) {
            $selectedJadwal = $this->jadwalMilik($selectedId);
            $siswa = Siswa::byKelas((string) $selectedJadwal['kode_kelas']);
            $absensiMap = Absensi::forJadwalTanggal($selectedId, $tanggal);
            $rekap = Absensi::rekapForJadwal($selectedId);
        }

        $this->view('guru.absensi', [
            'title'          => 'Absensi Siswa',
            'jadwalOptions'  => Jadwal::optionsForGuru($this->kodeGuru),
            'selectedId'     => $selectedId,
            'selectedJadwal' => $selectedJadwal,
            'tanggal'        => $tanggal,
            'siswa'          => $siswa,
            'absensiMap'     => $absensiMap,
            'rekap'          => $rekap,
        ]);
    }

    public function absensiStore(): void
    {
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $jadwal = $this->jadwalMilik($jadwalId);
        $tanggal = trim((string) ($_POST['tanggal'] ?? ''));

        if (!$this->isValidDate($tanggal)) {
            flash('error', 'Tanggal absensi tidak valid.');
            $this->redirect('guru/absensi?jadwal=' . $jadwalId);
        }

        $siswa = Siswa::byKelas((string) $jadwal['kode_kelas']);
        $statuses = is_array($_POST['status'] ?? null) ? $_POST['status'] : [];
        $keterangan = is_array($_POST['keterangan'] ?? null) ? $_POST['keterangan'] : [];
        $allowed = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

        foreach ($siswa as $murid) {
            $nis = (string) $murid['nis'];
            $status = (string) ($statuses[$nis] ?? 'Hadir');

            if (!in_array($status, $allowed, true)) {
                $status = 'Hadir';
            }

            $note = trim((string) ($keterangan[$nis] ?? ''));

            Absensi::upsert($jadwalId, $nis, $tanggal, $status, $note === '' ? null : $note);
        }

        flash('success', 'Absensi tanggal ' . format_date($tanggal) . ' berhasil disimpan.');
        $this->redirect('guru/absensi?jadwal=' . $jadwalId . '&tanggal=' . $tanggal);
    }

    public function tugas(): void
    {
        $this->view('guru.tugas', [
            'title'         => 'Tugas',
            'items'         => Tugas::forGuru($this->kodeGuru),
            'jadwalOptions' => Jadwal::optionsForGuru($this->kodeGuru),
        ]);
    }

    public function tugasStore(): void
    {
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $jadwal = $this->jadwalMilik($jadwalId);

        $data = [
            'judul'             => trim((string) ($_POST['judul'] ?? '')),
            'deskripsi'         => trim((string) ($_POST['deskripsi'] ?? '')),
            'tanggal_diberikan' => trim((string) ($_POST['tanggal_diberikan'] ?? date('Y-m-d'))),
            'tenggat'           => trim((string) ($_POST['tenggat'] ?? '')),
        ];

        $errors = $this->validate($data, [
            'judul'             => 'required|max:255',
            'tanggal_diberikan' => 'required|date',
            'tenggat'           => 'required|date',
        ]);

        if (!$this->isValidDate($data['tanggal_diberikan'])) {
            $errors['tanggal_diberikan'] = 'Tanggal diberikan tidak valid.';
        }

        if (!$this->isValidDate($data['tenggat'])) {
            $errors['tenggat'] = 'Tenggat tidak valid.';
        }

        if ($errors === [] && $data['tenggat'] < $data['tanggal_diberikan']) {
            $errors['tenggat'] = 'Tenggat tidak boleh lebih awal dari tanggal diberikan.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('guru/tugas');
        }

        Tugas::create([
            'kode_matkul'       => (string) $jadwal['kode_matkul'],
            'kode_kelas'        => (string) $jadwal['kode_kelas'],
            'kode_guru'         => $this->kodeGuru,
            'judul'             => $data['judul'],
            'deskripsi'         => $data['deskripsi'] === '' ? null : $data['deskripsi'],
            'tanggal_diberikan' => $data['tanggal_diberikan'],
            'tenggat'           => $data['tenggat'],
        ]);

        flash('success', 'Tugas berhasil ditambahkan.');
        $this->redirect('guru/tugas');
    }

    public function tugasDestroy(string $id): void
    {
        $deleted = Tugas::deleteForGuru((int) $id, $this->kodeGuru);

        if (!$deleted) {
            $this->notFound('Tugas tidak ditemukan.');
        }

        flash('success', 'Tugas berhasil dihapus.');
        $this->redirect('guru/tugas');
    }

    private function jadwalMilik(int $id): array
    {
        $jadwal = Jadwal::detail($id);

        if ($jadwal === null || (string) $jadwal['kode_guru'] !== $this->kodeGuru) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        return $jadwal;
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches)) {
            return false;
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]);
    }
}
