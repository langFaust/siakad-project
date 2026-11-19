<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<div class="p-4 p-md-4 mb-2 rounded-4 text-white" style="background: linear-gradient(120deg, #065f46, #0d9488 55%, #0284c7);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 mb-1"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Guru') ?>!</h2>
            <p class="mb-0 opacity-75 small">Kelola nilai, absensi, dan tugas kelas yang Anda ajar.</p>
        </div>
        <a href="<?= e(url('guru/nilai')) ?>" class="btn btn-light btn-sm px-3">
            <i class="fa-solid fa-pen-to-square me-2"></i>Input Nilai
        </a>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Jadwal Mengajar</div>
                <div class="value"><?= (int) $totalJadwal ?></div>
            </div>
            <div class="stat-icon green"><i class="fa-solid fa-clock"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Kelas Diajar</div>
                <div class="value"><?= (int) $totalKelas ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-door-open"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Siswa Diajar</div>
                <div class="value"><?= (int) $totalSiswa ?></div>
            </div>
            <div class="stat-icon violet"><i class="fa-solid fa-users"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Tugas Dibuat</div>
                <div class="value"><?= (int) $totalTugas ?></div>
            </div>
            <div class="stat-icon amber"><i class="fa-solid fa-file-pen"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-clock me-2 text-success"></i>Jadwal Mengajar</span>
                <a href="<?= e(url('guru/jadwal')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Jam</th>
                            <th>Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($jadwal === []): ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-clock"></i>
                                        Belum ada jadwal mengajar.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach (array_slice($jadwal, 0, 6) as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($item['nama_mapel'] ?? '-') ?></td>
                                <td><span class="badge-soft green"><?= e($item['nama_kelas'] ?? '-') ?></span></td>
                                <td class="text-nowrap small">
                                    <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?> &ndash;
                                    <?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                                </td>
                                <td class="small"><?= e($item['nama_semester'] ?? '-') ?></td>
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
                <span><i class="fa-solid fa-file-pen me-2 text-success"></i>Tugas Terbaru</span>
                <a href="<?= e(url('guru/tugas')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Kelas</th>
                            <th>Tenggat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentTugas === []): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-file-pen"></i>
                                        Belum ada tugas.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($recentTugas as $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= e($item['judul']) ?></div>
                                    <small class="text-muted"><?= e($item['nama_mapel'] ?? '-') ?></small>
                                </td>
                                <td><span class="badge-soft"><?= e($item['nama_kelas'] ?? '-') ?></span></td>
                                <td class="small text-nowrap"><?= e(format_date($item['tenggat'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
