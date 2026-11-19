<div class="page-head">
    <div>
        <h2>Jadwal Pelajaran</h2>
        <p>Kelola jadwal berdasarkan mata pelajaran, guru, dan kelas.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('jadwal')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari mapel, guru, kelas...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('jadwal/create')) ?>" class="btn btn-primary text-nowrap">
            <i class="fa-solid fa-plus me-1"></i> Tambah
        </a>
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
                    <th>Kelas</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th>Jam</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-clock"></i>
                                <?= $q !== '' ? 'Jadwal dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data jadwal.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel'] ?? '-') ?></td>
                        <td><?= e($item['nama_guru'] ?? '-') ?></td>
                        <td><span class="badge-soft"><?= e($item['nama_kelas'] ?? '-') ?></span></td>
                        <td><?= e($item['nama_semester'] ?? '-') ?></td>
                        <td class="small"><?= e(($item['tahun_mulai'] ?? '-') . '/' . ($item['tahun_selesai'] ?? '-')) ?></td>
                        <td class="text-nowrap small">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?> &ndash;
                            <?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= e(url('jadwal/' . $item['id'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('jadwal/' . $item['id'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus jadwal ini?">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
