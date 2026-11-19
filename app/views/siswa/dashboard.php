<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<div class="p-4 p-md-4 mb-2 rounded-4 text-white" style="background: linear-gradient(120deg, #1e3a8a, #2563eb 55%, #0ea5e9);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h4 mb-1"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Siswa') ?>!</h2>
            <p class="mb-0 opacity-75 small">
                <?= e($siswa['nama_kelas'] ?? '-') ?> &middot; <?= e($siswa['nama_jurusan'] ?? '-') ?>
            </p>
        </div>
        <a href="<?= e(url('siswa/jadwal')) ?>" class="btn btn-light btn-sm px-3">
            <i class="fa-solid fa-clock me-2"></i>Lihat Jadwal
        </a>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Tugas</div>
                <div class="value"><?= (int) $totalTugas ?></div>
            </div>
            <div class="stat-icon amber"><i class="fa-solid fa-file-lines"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Rata-rata Nilai</div>
                <div class="value"><?= $rataRata === null ? '-' : e((string) $rataRata) ?></div>
            </div>
            <div class="stat-icon green"><i class="fa-solid fa-star"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Hadir</div>
                <div class="value"><?= (int) ($rekap['Hadir'] ?? 0) ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-clipboard-check"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Alpa</div>
                <div class="value"><?= (int) ($rekap['Alpa'] ?? 0) ?></div>
            </div>
            <div class="stat-icon pink"><i class="fa-solid fa-user-xmark"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><i class="fa-solid fa-id-card me-2 text-primary"></i>Data Saya</div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-semibold"><?= e($siswa['nama']) ?></div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted small">NIS</div>
                        <div class="fw-semibold"><?= e($siswa['nis']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">NISN</div>
                        <div class="fw-semibold"><?= e($siswa['nisn']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Kelas</div>
                        <div class="fw-semibold"><?= e($siswa['nama_kelas'] ?? '-') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small">Jurusan</div>
                        <div class="fw-semibold"><?= e($siswa['nama_jurusan'] ?? '-') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-clock me-2 text-primary"></i>Jadwal Kelas</span>
                <a href="<?= e(url('siswa/jadwal')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mapel</th>
                            <th>Guru</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($jadwal === []): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state"><i class="fa-solid fa-clock"></i>Belum ada jadwal.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach (array_slice($jadwal, 0, 5) as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($item['nama_mapel'] ?? '-') ?></td>
                                <td class="small"><?= e($item['nama_guru'] ?? '-') ?></td>
                                <td class="text-nowrap small">
                                    <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-file-lines me-2 text-primary"></i>Tugas Terbaru</span>
                <a href="<?= e(url('siswa/tugas')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Mapel</th>
                            <th>Tenggat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tugas === []): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state"><i class="fa-solid fa-file-lines"></i>Belum ada tugas.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($tugas as $item): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($item['judul']) ?></td>
                                <td class="small"><?= e($item['nama_mapel']) ?></td>
                                <td class="small text-nowrap"><?= e(format_date($item['tenggat'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-star me-2 text-primary"></i>Nilai Terbaru</span>
                <a href="<?= e(url('siswa/nilai')) ?>" class="small text-decoration-none">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Mapel</th>
                            <th>Akhir</th>
                            <th>Predikat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($nilai === []): ?>
                            <tr>
                                <td colspan="3">
                                    <div class="empty-state"><i class="fa-solid fa-star"></i>Belum ada nilai.</div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($nilai as $row): ?>
                            <?php $akhir = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas']); ?>
                            <tr>
                                <td class="fw-semibold"><?= e($row['nama_mapel']) ?></td>
                                <td><span class="badge-soft <?= $akhir !== null && $akhir >= 75 ? 'green' : 'amber' ?>"><?= $akhir === null ? '-' : e((string) $akhir) ?></span></td>
                                <td><?= e(predikat($akhir)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
