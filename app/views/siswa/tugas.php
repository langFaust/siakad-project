<div class="page-head">
    <div>
        <h2>Tugas</h2>
        <p>Daftar tugas untuk kelas <?= e($siswa['nama_kelas'] ?? '-') ?>.</p>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Tugas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Diberikan</th>
                    <th>Tenggat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-file-lines"></i>
                                Belum ada tugas untuk kelas ini.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $lewat = strtotime((string) $item['tenggat']) < strtotime(date('Y-m-d')); ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($item['judul']) ?></div>
                            <?php if (!empty($item['deskripsi'])): ?>
                                <small class="text-muted"><?= e($item['deskripsi']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['nama_mapel']) ?></td>
                        <td><?= e($item['nama_guru']) ?></td>
                        <td class="small"><?= e(format_date($item['tanggal_diberikan'])) ?></td>
                        <td class="small"><?= e(format_date($item['tenggat'])) ?></td>
                        <td>
                            <?php if ($lewat): ?>
                                <span class="badge-soft red">Lewat</span>
                            <?php else: ?>
                                <span class="badge-soft green">Aktif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
