<div class="page-head">
    <div>
        <h2>Data Jurusan</h2>
        <p>Kelola daftar jurusan yang tersedia di sekolah.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('jurusan')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode / nama jurusan...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('jurusan/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Jurusan</th>
                    <th>Nama Jurusan</th>
                    <th>Dibuat</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-sitemap"></i>
                                <?= $q !== '' ? 'Jurusan dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data jurusan.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['kode_jurusan']) ?></span></td>
                        <td class="fw-semibold"><?= e($item['nama_jurusan']) ?></td>
                        <td class="text-muted small"><?= e(format_date($item['created_at'] ?? null)) ?></td>
                        <td class="text-end">
                            <a href="<?= e(url('jurusan/' . $item['kode_jurusan'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('jurusan/' . $item['kode_jurusan'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus jurusan <?= e($item['nama_jurusan']) ?>?">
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
