<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Kelas;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Siswa::search($keyword, page_number());

        $this->view('siswa.index', [
            'title'     => 'Data Siswa',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('siswa.form', [
            'title'  => 'Tambah Siswa',
            'item'   => null,
            'action' => url('siswa'),
            'kelas'  => Kelas::options(),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('siswa/create');
        }

        Siswa::create($data);
        flash('success', 'Data siswa berhasil ditambahkan.');
        $this->redirect('siswa');
    }

    public function edit(string $nis): void
    {
        $item = Siswa::find($nis);

        if ($item === null) {
            $this->notFound('Siswa tidak ditemukan.');
        }

        $this->view('siswa.form', [
            'title'  => 'Edit Siswa',
            'item'   => $item,
            'action' => url('siswa/' . $nis),
            'kelas'  => Kelas::options(),
        ]);
    }

    public function update(string $nis): void
    {
        $item = Siswa::find($nis);

        if ($item === null) {
            $this->notFound('Siswa tidak ditemukan.');
        }

        $data = $this->formData();
        $data['nis'] = $nis;
        $errors = $this->validate($data, $this->rules(), $nis);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('siswa/' . $nis . '/edit');
        }

        Siswa::update($nis, $data);
        flash('success', 'Data siswa berhasil diperbarui.');
        $this->redirect('siswa');
    }

    public function destroy(string $nis): void
    {
        if (Siswa::find($nis) === null) {
            $this->notFound('Siswa tidak ditemukan.');
        }

        try {
            Siswa::delete($nis);
            flash('success', 'Data siswa berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Siswa tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('siswa');
    }

    private function formData(): array
    {
        return [
            'nis'           => trim((string) ($_POST['nis'] ?? '')),
            'nama'          => trim((string) ($_POST['nama'] ?? '')),
            'nisn'          => trim((string) ($_POST['nisn'] ?? '')),
            'jenis_kelamin' => trim((string) ($_POST['jenis_kelamin'] ?? '')),
            'tanggal_lahir' => trim((string) ($_POST['tanggal_lahir'] ?? '')),
            'alamat'        => trim((string) ($_POST['alamat'] ?? '')),
            'kode_kelas'    => trim((string) ($_POST['kode_kelas'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'nis'           => 'required|max:17|unique:siswa,nis,nis',
            'nama'          => 'required|max:255',
            'nisn'          => 'required|max:10|unique:siswa,nisn,nis',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required',
            'kode_kelas'    => 'required|exists:kelas,kode_kelas',
        ];
    }
}
