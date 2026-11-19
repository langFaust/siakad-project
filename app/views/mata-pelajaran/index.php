<div class="page-head">
    <div>
        <h2>Mata Pelajaran</h2>
        <p>Kelola daftar mata pelajaran.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('mata-pelajaran')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode / mata pelajaran...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('mata-pelajaran/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Matkul</th>
                    <th>Nama Mata Pelajaran</th>
                    <th>Dibuat</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fa-solid fa-book-open"></i>
                                <?= $q !== '' ? 'Mata pelajaran tidak ditemukan.' : 'Belum ada data mata pelajaran.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['kode_matkul']) ?></span></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel']) ?></td>
                        <td class="text-muted small"><?= e(format_date($item['created_at'] ?? null)) ?></td>
                        <td class="text-end">
                            <a href="<?= e(url('mata-pelajaran/' . $item['kode_matkul'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('mata-pelajaran/' . $item['kode_matkul'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus mata pelajaran <?= e($item['nama_mapel']) ?>?">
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
