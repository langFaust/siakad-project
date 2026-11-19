<div class="page-head">
    <div>
        <h2>Rekap Nilai</h2>
        <p>Rekap nilai seluruh siswa pada kelas dan mata pelajaran yang Anda ajar.</p>
    </div>
    <a href="<?= e(url('guru/nilai')) ?>" class="btn btn-primary">
        <i class="fa-solid fa-pen-to-square me-1"></i> Input Nilai
    </a>
</div>

<div class="row g-3 mb-1">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="label">Total Nilai</div>
                <div class="value"><?= count($items) ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-table-list"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="label">Rata-rata Akhir</div>
                <div class="value"><?= $rataRata === null ? '-' : e((string) $rataRata) ?></div>
            </div>
            <div class="stat-icon green"><i class="fa-solid fa-chart-line"></i></div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Kelas</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Mata Pelajaran</th>
                    <th>Semester</th>
                    <th>Tahun</th>
                    <th class="text-center">Tugas</th>
                    <th class="text-center">UTS</th>
                    <th class="text-center">UAS</th>
                    <th class="text-center">Akhir</th>
                    <th class="text-center">Predikat</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="12">
                            <div class="empty-state">
                                <i class="fa-solid fa-table-list"></i>
                                Belum ada nilai yang diinput.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $akhir = nilai_akhir($item['nilai_tugas'], $item['nilai_uts'], $item['nilai_uas']); ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft"><?= e($item['nama_kelas'] ?? '-') ?></span></td>
                        <td><?= e($item['nis']) ?></td>
                        <td class="fw-semibold"><?= e($item['nama']) ?></td>
                        <td><?= e($item['nama_mapel']) ?></td>
                        <td><?= e($item['nama_semester']) ?></td>
                        <td class="small"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                        <td class="text-center"><?= $item['nilai_tugas'] === null ? '-' : e((string) (float) $item['nilai_tugas']) ?></td>
                        <td class="text-center"><?= $item['nilai_uts'] === null ? '-' : e((string) (float) $item['nilai_uts']) ?></td>
                        <td class="text-center"><?= $item['nilai_uas'] === null ? '-' : e((string) (float) $item['nilai_uas']) ?></td>
                        <td class="text-center">
                            <?php if ($akhir === null): ?>
                                <span class="text-muted">-</span>
                            <?php else: ?>
                                <span class="badge-soft <?= $akhir >= 75 ? 'green' : 'amber' ?>"><?= e((string) $akhir) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center fw-semibold"><?= e(predikat($akhir)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
