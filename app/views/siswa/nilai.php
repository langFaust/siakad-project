<div class="page-head">
    <div>
        <h2>Nilai Saya</h2>
        <p>Nilai tugas, UTS, dan UAS yang sudah diinput oleh guru.</p>
    </div>
</div>

<div class="row g-3 mb-1">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="label">Mata Pelajaran Dinilai</div>
                <div class="value"><?= count($items) ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-book-open"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="label">Rata-rata Nilai Akhir</div>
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
                    <th>Mata Pelajaran</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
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
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fa-solid fa-star"></i>
                                Belum ada nilai yang diinput.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $akhir = nilai_akhir($item['nilai_tugas'], $item['nilai_uts'], $item['nilai_uas']); ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel']) ?></td>
                        <td><?= e($item['nama_semester']) ?></td>
                        <td class="small"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                        <td class="text-center"><?= $item['nilai_tugas'] === null ? '-' : e((string) (float) $item['nilai_tugas']) ?></td>
                        <td class="text-center"><?= $item['nilai_uts'] === null ? '-' : e((string) (float) $item['nilai_uts']) ?></td>
                        <td class="text-center"><?= $item['nilai_uas'] === null ? '-' : e((string) (float) $item['nilai_uas']) ?></td>
                        <td class="text-center">
                            <span class="badge-soft <?= $akhir !== null && $akhir >= 75 ? 'green' : 'amber' ?>">
                                <?= $akhir === null ? '-' : e((string) $akhir) ?>
                            </span>
                        </td>
                        <td class="text-center fw-semibold"><?= e(predikat($akhir)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
