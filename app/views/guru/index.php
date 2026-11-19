<div class="page-head">
    <div>
        <h2>Data Guru</h2>
        <p>Kelola data guru dan tenaga pendidik.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('guru')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode, nama, atau NIP...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('guru/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Guru</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-chalkboard-user"></i>
                                <?= $q !== '' ? 'Guru dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data guru.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft"><?= e($item['kode_guru']) ?></span></td>
                        <td><span class="badge-soft blue"><?= e($item['nip']) ?></span></td>
                        <td class="fw-semibold"><?= e($item['nama_guru']) ?></td>
                        <td><?= e($item['jenis_kelamin']) ?></td>
                        <td class="text-muted small"><?= e(format_date($item['tanggal_lahir'])) ?></td>
                        <td class="text-end">
                            <a href="<?= e(url('guru/' . $item['kode_guru'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('guru/' . $item['kode_guru'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus guru <?= e($item['nama_guru']) ?>?">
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
