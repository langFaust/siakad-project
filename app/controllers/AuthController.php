<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->showLogin('admin');
    }

    public function loginGuruForm(): void
    {
        $this->showLogin('guru');
    }

    public function loginSiswaForm(): void
    {
        $this->showLogin('siswa');
    }

    public function login(): void
    {
        $this->attempt('admin');
    }

    public function loginGuru(): void
    {
        $this->attempt('guru');
    }

    public function loginSiswa(): void
    {
        $this->attempt('siswa');
    }

    public function logout(): void
    {
        $role = auth_role() ?? 'admin';

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ' . url(role_login_path($role)));
        exit;
    }

    private function showLogin(string $role): void
    {
        if (auth_check()) {
            $this->redirect(role_home(auth_role() ?? 'admin'));
        }

        $demo = match ($role) {
            'guru'  => ['email' => 'guru@siakad.test', 'password' => 'guru123'],
            'siswa' => ['email' => 'siswa@siakad.test', 'password' => 'siswa123'],
            default => ['email' => 'admin@siakad.test', 'password' => 'admin123'],
        };

        $this->view('auth.login', [
            'title'  => 'Login ' . role_label($role),
            'role'   => $role,
            'action' => role_login_path($role),
            'demo'   => $demo,
        ], 'layouts.auth');
    }

    private function attempt(string $role): void
    {
        $loginPath = role_login_path($role);
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = $this->validate(
            ['email' => $email, 'password' => $password],
            ['email' => 'required|email', 'password' => 'required']
        );

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', ['email' => $email]);
            $this->redirect($loginPath);
        }

        $user = User::findByEmail($email);

        if ($user === null || !password_verify($password, (string) $user['password'])) {
            flash('errors', ['password' => 'Email atau password salah.']);
            flash('old', ['email' => $email]);
            $this->redirect($loginPath);
        }

        $userRole = (string) ($user['role'] ?? 'admin');

        if ($userRole !== $role) {
            flash('errors', [
                'password' => 'Akun ini terdaftar sebagai ' . role_label($userRole)
                    . '. Silakan masuk melalui halaman login ' . role_label($userRole) . '.',
            ]);
            flash('old', ['email' => $email]);
            $this->redirect($loginPath);
        }

        if ($role === 'guru' && empty($user['kode_guru'])) {
            flash('errors', ['password' => 'Akun guru ini belum terhubung ke data guru. Hubungi administrator.']);
            flash('old', ['email' => $email]);
            $this->redirect($loginPath);
        }

        if ($role === 'siswa' && empty($user['nis'])) {
            flash('errors', ['password' => 'Akun siswa ini belum terhubung ke data siswa. Hubungi administrator.']);
            flash('old', ['email' => $email]);
            $this->redirect($loginPath);
        }

        session_regenerate_id(true);

        $_SESSION['auth'] = [
            'id'        => (int) $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $userRole,
            'kode_guru' => $user['kode_guru'] ?? null,
            'nis'       => $user['nis'] ?? null,
        ];

        flash('success', 'Selamat datang, ' . $user['name'] . '!');
        $this->redirect(role_home($userRole));
    }
}
