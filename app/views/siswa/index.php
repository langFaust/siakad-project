<div class="page-head">
    <div>
        <h2>Data Siswa</h2>
        <p>Kelola data siswa dan kelasnya. NIS menjadi primary key.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('siswa')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama, NIS, atau NISN...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('siswa/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>Nama Siswa</th>
                    <th>JK</th>
                    <th>Tanggal Lahir</th>
                    <th>Kelas</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-users"></i>
                                <?= $q !== '' ? 'Siswa dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data siswa.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['nis']) ?></span></td>
                        <td><?= e($item['nisn']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($item['nama']) ?></div>
                            <small class="text-muted d-inline-block text-truncate" style="max-width: 220px;">
                                <?= e($item['alamat']) ?>
                            </small>
                        </td>
                        <td><?= $item['jenis_kelamin'] === 'Laki-laki' ? 'L' : 'P' ?></td>
                        <td class="text-muted small"><?= e(format_date($item['tanggal_lahir'])) ?></td>
                        <td>
                            <span class="badge-soft"><?= e($item['nama_kelas'] ?? '-') ?></span>
                            <?php if (!empty($item['nama_jurusan'])): ?>
                                <small class="text-muted d-block"><?= e($item['nama_jurusan']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= e(url('siswa/' . $item['nis'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('siswa/' . $item['nis'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus siswa <?= e($item['nama']) ?>?">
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
