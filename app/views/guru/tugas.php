<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$defaultMulai = date('Y-m-d');
$defaultTenggat = date('Y-m-d', strtotime('+7 days'));
?>
<div class="page-head">
    <div>
        <h2>Tugas</h2>
        <p>Buat tugas untuk kelas yang Anda ajar dan pantau tenggatnya.</p>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= e(reset($errors)) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-header"><i class="fa-solid fa-plus me-2 text-success"></i>Tambah Tugas</div>
    <div class="card-body p-4">
        <form method="post" action="<?= e(url('guru/tugas/simpan')) ?>">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required" for="jadwal_id">Jadwal / Kelas</label>
                    <select class="form-select" id="jadwal_id" name="jadwal_id" required>
                        <option value="">-- Pilih jadwal --</option>
                        <?php foreach ($jadwalOptions as $id => $label): ?>
                            <option value="<?= (int) $id ?>" <?= selected_if($old['jadwal_id'] ?? '', $id) ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="judul">Judul Tugas</label>
                    <input
                        type="text"
                        class="form-control"
                        id="judul"
                        name="judul"
                        value="<?= e($old['judul'] ?? '') ?>"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="tanggal_diberikan">Tanggal Diberikan</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tanggal_diberikan"
                        name="tanggal_diberikan"
                        value="<?= e($old['tanggal_diberikan'] ?? $defaultMulai) ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="tenggat">Tenggat</label>
                    <input
                        type="date"
                        class="form-control"
                        id="tenggat"
                        name="tenggat"
                        value="<?= e($old['tenggat'] ?? $defaultTenggat) ?>"
                        required
                    >
                </div>

                <div class="col-12">
                    <label class="form-label" for="deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" placeholder="Instruksi tugas (opsional)"><?= e($old['deskripsi'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button class="btn btn-primary px-4" type="submit">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Tugas
                </button>
            </div>
        </form>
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
                    <th>Kelas</th>
                    <th>Diberikan</th>
                    <th>Tenggat</th>
                    <th class="text-end" style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-file-pen"></i>
                                Belum ada tugas yang dibuat.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($item['judul']) ?></div>
                            <?php if (!empty($item['deskripsi'])): ?>
                                <small class="text-muted d-inline-block text-truncate" style="max-width: 320px;"><?= e($item['deskripsi']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= e($item['nama_mapel']) ?></td>
                        <td><span class="badge-soft"><?= e($item['nama_kelas']) ?></span></td>
                        <td class="small"><?= e(format_date($item['tanggal_diberikan'])) ?></td>
                        <td class="small">
                            <?= e(format_date($item['tenggat'])) ?>
                            <?php if (strtotime((string) $item['tenggat']) < strtotime(date('Y-m-d'))): ?>
                                <span class="badge-soft red ms-1">Lewat</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <form method="post" action="<?= e(url('guru/tugas/' . $item['id'] . '/hapus')) ?>" class="d-inline" data-confirm="Hapus tugas <?= e($item['judul']) ?>?">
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
