<div class="page-head">
    <div>
        <h2>Data Tahun Ajaran</h2>
        <p>Kelola periode tahun ajaran sekolah.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('tahun-ajaran')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode / tahun ajaran...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('tahun-ajaran/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Tahun Ajaran</th>
                    <th>Tahun Mulai</th>
                    <th>Tahun Selesai</th>
                    <th>Periode</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fa-solid fa-calendar-days"></i>
                                <?= $q !== '' ? 'Tahun ajaran tidak ditemukan.' : 'Belum ada data tahun ajaran.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['kode_tahun_ajaran']) ?></span></td>
                        <td><?= e($item['tahun_mulai']) ?></td>
                        <td><?= e($item['tahun_selesai']) ?></td>
                        <td><span class="badge-soft"><?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?></span></td>
                        <td class="text-end">
                            <a href="<?= e(url('tahun-ajaran/' . $item['kode_tahun_ajaran'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('tahun-ajaran/' . $item['kode_tahun_ajaran'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus tahun ajaran <?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?>?">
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
