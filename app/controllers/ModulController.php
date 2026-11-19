<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Modul;

class ModulController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));

        $this->view('modul.index', [
            'title' => 'Data Modul',
            'items' => Modul::search($keyword),
            'q'     => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('modul.form', [
            'title'  => 'Tambah Modul',
            'item'   => null,
            'action' => url('modul'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('modul/create');
        }

        Modul::create($data);
        flash('success', 'Data modul berhasil ditambahkan.');
        $this->redirect('modul');
    }

    public function edit(string $kode): void
    {
        $item = Modul::find($kode);

        if ($item === null) {
            $this->notFound('Modul tidak ditemukan.');
        }

        $this->view('modul.form', [
            'title'  => 'Edit Modul',
            'item'   => $item,
            'action' => url('modul/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = Modul::find($kode);

        if ($item === null) {
            $this->notFound('Modul tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_modul'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('modul/' . $kode . '/edit');
        }

        Modul::update($kode, $data);
        flash('success', 'Data modul berhasil diperbarui.');
        $this->redirect('modul');
    }

    public function destroy(string $kode): void
    {
        if (Modul::find($kode) === null) {
            $this->notFound('Modul tidak ditemukan.');
        }

        try {
            Modul::delete($kode);
            flash('success', 'Data modul berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Modul tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('modul');
    }

    private function formData(): array
    {
        return [
            'kode_modul' => trim((string) ($_POST['kode_modul'] ?? '')),
            'nama_modul' => trim((string) ($_POST['nama_modul'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_modul' => 'required|max:20|unique:modul,kode_modul,kode_modul',
            'nama_modul' => 'required|max:255|unique:modul,nama_modul,kode_modul',
        ];
    }
}
