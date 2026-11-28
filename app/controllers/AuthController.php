<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (auth_check()) {
            $this->redirect(role_home(auth_role() ?? 'admin'));
        }

        $demos = [
            'admin' => ['email' => 'admin@siakad.test', 'password' => 'admin123'],
            'guru'  => ['email' => 'guru@siakad.test', 'password' => 'guru123'],
            'siswa' => ['email' => 'siswa@siakad.test', 'password' => 'siswa123'],
        ];

        $this->view('auth.login', [
            'title'  => 'Masuk',
            'action' => 'login',
            'demos'  => $demos,
        ], 'layouts.auth');
    }

    public function login(): void
    {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = $this->validate(
            ['email' => $email, 'password' => $password],
            [
                'email'    => 'required|email',
                'password' => 'required',
            ]
        );

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', ['email' => $email]);
            $this->redirect('login');
        }

        $this->attempt($email, $password);
    }

    public function logout(): void
    {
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

        header('Location: ' . url('login'));
        exit;
    }

    private function attempt(string $email, string $password): void
    {
        $user = User::findByEmail($email);

        if ($user === null || !password_verify($password, (string) $user['password'])) {
            flash('errors', ['password' => 'Email atau password salah.']);
            flash('old', ['email' => $email]);
            $this->redirect('login');
        }

        $userRole = (string) ($user['role'] ?? 'admin');

        if ($userRole === 'guru' && empty($user['kode_guru'])) {
            flash('errors', ['password' => 'Akun guru ini belum terhubung ke data guru. Hubungi administrator.']);
            flash('old', ['email' => $email]);
            $this->redirect('login');
        }

        if ($userRole === 'siswa' && empty($user['nis'])) {
            flash('errors', ['password' => 'Akun siswa ini belum terhubung ke data siswa. Hubungi administrator.']);
            flash('old', ['email' => $email]);
            $this->redirect('login');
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
