<div class="page-head">
    <div>
        <h2>Jadwal Pelajaran</h2>
        <p>Jadwal pelajaran untuk kelas <?= e($siswa['nama_kelas'] ?? '-') ?>.</p>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Jam</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-clock"></i>
                                Belum ada jadwal untuk kelas ini.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel'] ?? '-') ?></td>
                        <td><?= e($item['nama_guru'] ?? '-') ?></td>
                        <td class="text-nowrap small">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?> &ndash;
                            <?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td><?= e($item['nama_semester'] ?? '-') ?></td>
                        <td class="small"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
