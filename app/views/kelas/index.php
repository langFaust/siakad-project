<div class="page-head">
    <div>
        <h2>Data Kelas</h2>
        <p>Kelola kelas, jurusan, dan wali kelas.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('kelas')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari kode / kelas / jurusan...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('kelas/create')) ?>" class="btn btn-primary text-nowrap">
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
                    <th>Kode Kelas</th>
                    <th>Nama Kelas</th>
                    <th>Tingkat</th>
                    <th>Jurusan</th>
                    <th>Wali Kelas</th>
                    <th>Siswa</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fa-solid fa-door-open"></i>
                                <?= $q !== '' ? 'Kelas dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data kelas.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><span class="badge-soft blue"><?= e($item['kode_kelas']) ?></span></td>
                        <td class="fw-semibold"><?= e($item['nama_kelas']) ?></td>
                        <td><span class="badge-soft">Tingkat <?= e($item['tingkat']) ?></span></td>
                        <td><?= e($item['nama_jurusan'] ?? '-') ?></td>
                        <td><?= e($item['nama_guru'] ?? '-') ?></td>
                        <td><?= (int) ($item['jumlah_siswa'] ?? 0) ?> siswa</td>
                        <td class="text-end">
                            <a href="<?= e(url('kelas/' . $item['kode_kelas'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="post" action="<?= e(url('kelas/' . $item['kode_kelas'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus kelas <?= e($item['nama_kelas']) ?>?">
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
