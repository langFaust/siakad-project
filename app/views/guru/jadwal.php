<div class="page-head">
    <div>
        <h2>Jadwal Mengajar</h2>
        <p>Daftar jadwal pelajaran yang Anda ampu.</p>
    </div>
    <a href="<?= e(url('guru/absensi')) ?>" class="btn btn-primary">
        <i class="fa-solid fa-clipboard-user me-1"></i> Isi Absensi
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Mata Pelajaran</th>
                    <th>Kelas</th>
                    <th>Tingkat</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th>Jam</th>
                    <th>Siswa</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-clock"></i>
                                Belum ada jadwal mengajar untuk akun ini.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel'] ?? '-') ?></td>
                        <td><span class="badge-soft green"><?= e($item['nama_kelas'] ?? '-') ?></span></td>
                        <td><?= e($item['tingkat'] ?? '-') ?></td>
                        <td><?= e($item['nama_semester'] ?? '-') ?></td>
                        <td class="small"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                        <td class="text-nowrap small">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?> &ndash;
                            <?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td><?= (int) ($item['jumlah_siswa'] ?? 0) ?> siswa</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
