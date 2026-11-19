<?php
$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>

<div class="p-4 p-md-4 mb-2 rounded-4 text-white" style="background: linear-gradient(120deg, #4c1d95, #6d28d9 45%, #4f46e5);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 mb-1"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Administrator') ?>!</h2>
            <p class="mb-0 opacity-75 small">Ringkasan data akademik SIAKAD hari ini.</p>
        </div>
        <a href="<?= e(url('siswa')) ?>" class="btn btn-light btn-sm px-3">
            <i class="fa-solid fa-users me-2"></i>Lihat Data Siswa
        </a>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Total Siswa</div>
                <div class="value"><?= (int) $totalSiswa ?></div>
            </div>
            <div class="stat-icon violet"><i class="fa-solid fa-user-graduate"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Total Guru</div>
                <div class="value"><?= (int) $totalGuru ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-chalkboard-user"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Total Kelas</div>
                <div class="value"><?= (int) $totalKelas ?></div>
            </div>
            <div class="stat-icon green"><i class="fa-solid fa-door-open"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Mata Pelajaran</div>
                <div class="value"><?= (int) $totalMapel ?></div>
            </div>
            <div class="stat-icon amber"><i class="fa-solid fa-book-open"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Jurusan</div>
                <div class="value"><?= (int) $totalJurusan ?></div>
            </div>
            <div class="stat-icon pink"><i class="fa-solid fa-sitemap"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Jadwal</div>
                <div class="value"><?= (int) $totalJadwal ?></div>
            </div>
            <div class="stat-icon cyan"><i class="fa-solid fa-clock"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-user-plus me-2 text-primary"></i>Siswa Terbaru</span>
                <a href="<?= e(url('siswa')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentSiswa === []): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-users"></i>
                                        Belum ada data siswa.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($recentSiswa as $siswa): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($siswa['nama']) ?></td>
                                <td><?= e($siswa['nis']) ?></td>
                                <td><span class="badge-soft"><?= e($siswa['nama_kelas'] ?? '-') ?></span></td>
                                <td class="text-end">
                                    <a href="<?= e(url('siswa/' . $siswa['nis'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-clock me-2 text-primary"></i>Jadwal Terbaru</span>
                <a href="<?= e(url('jadwal')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mapel</th>
                            <th>Kelas</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentJadwal === []): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-clock"></i>
                                        Belum ada jadwal.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($recentJadwal as $jadwal): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($jadwal['nama_mapel'] ?? '-') ?></div>
                                    <small class="text-muted"><?= e($jadwal['nama_guru'] ?? '-') ?></small>
                                </td>
                                <td><span class="badge-soft blue"><?= e($jadwal['nama_kelas'] ?? '-') ?></span></td>
                                <td class="text-nowrap small">
                                    <?= e(substr((string) $jadwal['jam_masuk'], 0, 5)) ?> &ndash;
                                    <?= e(substr((string) $jadwal['jam_keluar'], 0, 5)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
