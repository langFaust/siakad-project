<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Semester;
use App\Models\TahunAjaran;

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Jadwal::search($keyword, page_number());

        $this->view('jadwal.index', [
            'title'     => 'Jadwal Pelajaran',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('jadwal.form', array_merge([
            'title'  => 'Tambah Jadwal',
            'item'   => null,
            'action' => url('jadwal'),
        ], $this->options()));
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());
        $errors = $this->checkTimeRange($data, $errors);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jadwal/create');
        }

        Jadwal::create($data);
        flash('success', 'Jadwal berhasil ditambahkan.');
        $this->redirect('jadwal');
    }

    public function edit(string $id): void
    {
        $item = Jadwal::find((int) $id);

        if ($item === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        $this->view('jadwal.form', array_merge([
            'title'  => 'Edit Jadwal',
            'item'   => $item,
            'action' => url('jadwal/' . $id),
        ], $this->options()));
    }

    public function update(string $id): void
    {
        $item = Jadwal::find((int) $id);

        if ($item === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        $data = $this->formData();
        $errors = $this->validate($data, $this->rules(), (int) $id);
        $errors = $this->checkTimeRange($data, $errors);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jadwal/' . $id . '/edit');
        }

        Jadwal::update((int) $id, $data);
        flash('success', 'Jadwal berhasil diperbarui.');
        $this->redirect('jadwal');
    }

    public function destroy(string $id): void
    {
        if (Jadwal::find((int) $id) === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        try {
            Jadwal::delete((int) $id);
            flash('success', 'Jadwal berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Jadwal tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('jadwal');
    }

    private function formData(): array
    {
        return [
            'hari'              => trim((string) ($_POST['hari'] ?? '')),
            'kode_matkul'       => trim((string) ($_POST['kode_matkul'] ?? '')),
            'kode_guru'         => trim((string) ($_POST['kode_guru'] ?? '')),
            'kode_kelas'        => trim((string) ($_POST['kode_kelas'] ?? '')),
            'kode_semester'     => trim((string) ($_POST['kode_semester'] ?? '')),
            'kode_tahun_ajaran' => trim((string) ($_POST['kode_tahun_ajaran'] ?? '')),
            'jam_masuk'         => trim((string) ($_POST['jam_masuk'] ?? '')),
            'jam_keluar'        => trim((string) ($_POST['jam_keluar'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'hari'              => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'kode_matkul'       => 'required|exists:mata_pelajaran,kode_matkul',
            'kode_guru'         => 'required|exists:guru,kode_guru',
            'kode_kelas'        => 'required|exists:kelas,kode_kelas',
            'kode_semester'     => 'required|exists:semester,kode_semester',
            'kode_tahun_ajaran' => 'required|exists:tahun_ajaran,kode_tahun_ajaran',
            'jam_masuk'         => 'required|time',
            'jam_keluar'        => 'required|time',
        ];
    }

    private function checkTimeRange(array $data, array $errors): array
    {
        if (isset($errors['jam_masuk']) || isset($errors['jam_keluar'])) {
            return $errors;
        }

        $masuk = strtotime((string) $data['jam_masuk']);
        $keluar = strtotime((string) $data['jam_keluar']);

        if ($masuk !== false && $keluar !== false && $keluar <= $masuk) {
            $errors['jam_keluar'] = 'Jam keluar harus lebih besar dari jam masuk.';
        }

        return $errors;
    }

    private function options(): array
    {
        return [
            'mapel'        => MataPelajaran::options(),
            'guru'         => Guru::options(),
            'kelas'        => Kelas::options(),
            'semester'     => Semester::options(),
            'tahun_ajaran' => TahunAjaran::options(),
        ];
    }
}
