<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;

class AkunController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $items = User::withRelations();

        if ($keyword !== '') {
            $items = array_values(array_filter($items, static function (array $item) use ($keyword): bool {
                $haystack = strtolower(implode(' ', [
                    (string) $item['name'],
                    (string) $item['email'],
                    (string) $item['role'],
                    (string) ($item['nama_guru'] ?? ''),
                    (string) ($item['nama_siswa'] ?? ''),
                ]));

                return str_contains($haystack, strtolower($keyword));
            }));
        }

        $this->view('akun.index', [
            'title' => 'Manajemen Akun',
            'items' => $items,
            'q'     => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('akun.form', array_merge([
            'title'  => 'Tambah Akun',
            'item'   => null,
            'action' => url('akun'),
        ], $this->options()));
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules(true));
        $errors = $this->checkRelations($data, $errors);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('akun/create');
        }

        $data['password'] = password_hash((string) $data['password'], PASSWORD_DEFAULT);
        User::create($data);
        flash('success', 'Akun berhasil ditambahkan.');
        $this->redirect('akun');
    }

    public function edit(string $id): void
    {
        $item = User::find((int) $id);

        if ($item === null) {
            $this->notFound('Akun tidak ditemukan.');
        }

        $this->view('akun.form', array_merge([
            'title'  => 'Edit Akun',
            'item'   => $item,
            'action' => url('akun/' . $id),
        ], $this->options()));
    }

    public function update(string $id): void
    {
        $item = User::find((int) $id);

        if ($item === null) {
            $this->notFound('Akun tidak ditemukan.');
        }

        $data = $this->formData();
        $errors = $this->validate($data, $this->rules(false), (int) $id);
        $errors = $this->checkRelations($data, $errors);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('akun/' . $id . '/edit');
        }

        if (trim((string) $data['password']) !== '') {
            $data['password'] = password_hash((string) $data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        User::update((int) $id, $data);
        flash('success', 'Akun berhasil diperbarui.');
        $this->redirect('akun');
    }

    public function destroy(string $id): void
    {
        $item = User::find((int) $id);

        if ($item === null) {
            $this->notFound('Akun tidak ditemukan.');
        }

        if ((int) $item['id'] === (int) (auth_user()['id'] ?? 0)) {
            flash('error', 'Anda tidak bisa menghapus akun yang sedang digunakan.');
            $this->redirect('akun');
        }

        User::delete((int) $id);
        flash('success', 'Akun berhasil dihapus.');
        $this->redirect('akun');
    }

    private function formData(): array
    {
        return [
            'name'      => trim((string) ($_POST['name'] ?? '')),
            'email'     => trim((string) ($_POST['email'] ?? '')),
            'password'  => (string) ($_POST['password'] ?? ''),
            'role'      => trim((string) ($_POST['role'] ?? 'admin')),
            'kode_guru' => trim((string) ($_POST['kode_guru'] ?? '')),
            'nis'       => trim((string) ($_POST['nis'] ?? '')),
        ];
    }

    private function rules(bool $isCreate): array
    {
        return [
            'name'     => 'required|max:255',
            'email'    => 'required|email|max:255|unique:users,email,id',
            'password' => $isCreate ? 'required|min:6' : 'min:6',
            'role'     => 'required|in:admin,guru,siswa',
        ];
    }

    /**
     * Validasi relasi akun ke data guru/siswa dan kosongkan relasi yang tidak dipakai.
     */
    private function checkRelations(array &$data, array $errors): array
    {
        if ($data['role'] === 'guru') {
            $data['nis'] = '';

            if ($data['kode_guru'] === '') {
                $errors['kode_guru'] = 'Kode guru wajib dipilih untuk akun guru.';
            } elseif (Guru::find($data['kode_guru']) === null) {
                $errors['kode_guru'] = 'Data guru yang dipilih tidak ditemukan.';
            }
        } elseif ($data['role'] === 'siswa') {
            $data['kode_guru'] = '';

            if ($data['nis'] === '') {
                $errors['nis'] = 'Siswa wajib dipilih untuk akun siswa.';
            } elseif (Siswa::find($data['nis']) === null) {
                $errors['nis'] = 'Data siswa yang dipilih tidak ditemukan.';
            }
        } else {
            $data['kode_guru'] = '';
            $data['nis'] = '';
        }

        // Kolom relasi opsional disimpan sebagai NULL, bukan string kosong.
        if ($data['kode_guru'] === '') {
            $data['kode_guru'] = null;
        }

        if ($data['nis'] === '') {
            $data['nis'] = null;
        }

        return $errors;
    }

    private function options(): array
    {
        return [
            'guru'  => Guru::options(),
            'siswa' => Siswa::options(),
        ];
    }
}
