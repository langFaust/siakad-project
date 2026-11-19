<?php

$user = auth_user();
$role = auth_role() ?? 'admin';
$home = role_home($role);
$appName = (string) config('app.name', 'SIAKAD');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Dashboard') ?> &middot; <?= e($appName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css')) ?>" rel="stylesheet">
</head>
<body>

<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="sidebar-brand" href="<?= e(url($home)) ?>">
            <span class="brand-icon"><i class="fa-solid fa-layer-group"></i></span>
            <span>
                <strong><?= e($appName) ?></strong>
                <small><?= e(config('app.subtitle', 'Sistem Informasi Akademik')) ?></small>
            </span>
        </a>

        <nav class="sidebar-nav">
            <div class="nav-section">Menu Utama</div>
            <a class="nav-link <?= nav_active($home) ?>" href="<?= e(url($home)) ?>">
                <i class="fa-solid fa-border-all"></i> Dashboard
            </a>

            <?php if ($role === 'admin'): ?>
                <div class="nav-section">Master Data</div>
                <a class="nav-link <?= nav_active('jurusan') ?>" href="<?= e(url('jurusan')) ?>">
                    <i class="fa-solid fa-sitemap"></i> Jurusan
                </a>
                <a class="nav-link <?= nav_active('modul') ?>" href="<?= e(url('modul')) ?>">
                    <i class="fa-solid fa-cubes"></i> Modul
                </a>
                <a class="nav-link <?= nav_active('guru') ?>" href="<?= e(url('guru')) ?>">
                    <i class="fa-solid fa-chalkboard-user"></i> Guru
                </a>
                <a class="nav-link <?= nav_active('kelas') ?>" href="<?= e(url('kelas')) ?>">
                    <i class="fa-solid fa-door-open"></i> Kelas
                </a>
                <a class="nav-link <?= nav_active('siswa') ?>" href="<?= e(url('siswa')) ?>">
                    <i class="fa-solid fa-users"></i> Siswa
                </a>
                <a class="nav-link <?= nav_active('mata-pelajaran') ?>" href="<?= e(url('mata-pelajaran')) ?>">
                    <i class="fa-solid fa-book-open"></i> Mata Pelajaran
                </a>
                <a class="nav-link <?= nav_active('semester') ?>" href="<?= e(url('semester')) ?>">
                    <i class="fa-solid fa-calendar-check"></i> Semester
                </a>
                <a class="nav-link <?= nav_active('tahun-ajaran') ?>" href="<?= e(url('tahun-ajaran')) ?>">
                    <i class="fa-solid fa-calendar-days"></i> Tahun Ajaran
                </a>

                <div class="nav-section">Akademik</div>
                <a class="nav-link <?= nav_active('jadwal') ?>" href="<?= e(url('jadwal')) ?>">
                    <i class="fa-solid fa-clock"></i> Jadwal Pelajaran
                </a>

                <div class="nav-section">Sistem</div>
                <a class="nav-link <?= nav_active('akun') ?>" href="<?= e(url('akun')) ?>">
                    <i class="fa-solid fa-user-shield"></i> Manajemen Akun
                </a>
            <?php elseif ($role === 'guru'): ?>
                <div class="nav-section">Akademik</div>
                <a class="nav-link <?= nav_active('guru/jadwal') ?>" href="<?= e(url('guru/jadwal')) ?>">
                    <i class="fa-solid fa-clock"></i> Jadwal Mengajar
                </a>
                <a class="nav-link <?= nav_active('guru/absensi') ?>" href="<?= e(url('guru/absensi')) ?>">
                    <i class="fa-solid fa-clipboard-user"></i> Absensi
                </a>
                <a class="nav-link <?= nav_active('guru/tugas') ?>" href="<?= e(url('guru/tugas')) ?>">
                    <i class="fa-solid fa-file-pen"></i> Tugas
                </a>

                <div class="nav-section">Penilaian</div>
                <a class="nav-link <?= current_path() === 'guru/nilai' ? 'active' : '' ?>" href="<?= e(url('guru/nilai')) ?>">
                    <i class="fa-solid fa-pen-to-square"></i> Input Nilai
                </a>
                <a class="nav-link <?= nav_active('guru/nilai/rekap') ?>" href="<?= e(url('guru/nilai/rekap')) ?>">
                    <i class="fa-solid fa-table-list"></i> Rekap Nilai
                </a>
            <?php else: ?>
                <div class="nav-section">Akademik</div>
                <a class="nav-link <?= nav_active('siswa/jadwal') ?>" href="<?= e(url('siswa/jadwal')) ?>">
                    <i class="fa-solid fa-clock"></i> Jadwal Pelajaran
                </a>
                <a class="nav-link <?= nav_active('siswa/tugas') ?>" href="<?= e(url('siswa/tugas')) ?>">
                    <i class="fa-solid fa-file-lines"></i> Tugas
                </a>
                <a class="nav-link <?= nav_active('siswa/nilai') ?>" href="<?= e(url('siswa/nilai')) ?>">
                    <i class="fa-solid fa-star"></i> Nilai
                </a>
                <a class="nav-link <?= nav_active('siswa/absensi') ?>" href="<?= e(url('siswa/absensi')) ?>">
                    <i class="fa-solid fa-clipboard-check"></i> Absensi
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-user">
            <div class="avatar"><?= e(strtoupper(substr((string) ($user['name'] ?? 'A'), 0, 1))) ?></div>
            <div class="meta">
                <strong><?= e($user['name'] ?? 'Pengguna') ?></strong>
                <small><?= e(role_label($role)) ?></small>
            </div>
            <form method="post" action="<?= e(url('logout')) ?>">
                <?= csrf_field() ?>
                <button class="btn-logout" type="submit" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
            </form>
        </div>
    </aside>

    <div class="sidebar-overlay" data-sidebar-toggle></div>

    <div class="app-main">
        <header class="topbar">
            <button class="btn btn-light border d-lg-none" type="button" data-sidebar-toggle>
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="topbar-title">
                <h1><?= e($title ?? 'Dashboard') ?></h1>
                <span><?= e(config('app.subtitle', 'Sistem Informasi Akademik')) ?></span>
            </div>

            <div class="topbar-user">
                <div class="avatar"><?= e(strtoupper(substr((string) ($user['name'] ?? 'A'), 0, 1))) ?></div>
                <div>
                    <strong><?= e($user['name'] ?? 'Administrator') ?></strong>
                    <small><?= e($user['email'] ?? '') ?></small>
                </div>
            </div>
        </header>

        <main class="app-content">
            <?php if ($message = flash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i><?= e($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($message = flash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i><?= e($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>

        <footer class="app-footer">
            &copy; <?= date('Y') ?> <?= e($appName) ?> &middot; Dibangun dengan PHP Native MVC
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
