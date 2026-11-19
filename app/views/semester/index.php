<div class="page-head">
    <div>
        <h2>Data Semester</h2>
        <p>Kelola semester yang digunakan pada jadwal.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('semester')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode / semester...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('semester/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Semester</th>
                    <th>Nama Semester</th>
                    <th>Dibuat</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-calendar-check"></i>
                                <?= $q !== '' ? 'Semester tidak ditemukan.' : 'Belum ada data semester.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['kode_semester']) ?></span></td>
                        <td><span class="badge-soft"><?= e($item['nama_semester']) ?></span></td>
                        <td class="text-muted small"><?= e(format_date($item['created_at'] ?? null)) ?></td>
                        <td class="text-end">
                            <a href="<?= e(url('semester/' . $item['kode_semester'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('semester/' . $item['kode_semester'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus semester <?= e($item['nama_semester']) ?>?">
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
