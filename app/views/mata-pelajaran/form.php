<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui mata pelajaran. Kode matkul tidak dapat diubah.' : 'Tambahkan mata pelajaran baru.' ?></p>
    </div>
    <a href="<?= e(url('mata-pelajaran')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_matkul">Kode Matkul</label>
                    <input
                        type="text"
                        id="kode_matkul"
                        name="kode_matkul"
                        class="form-control <?= isset($errors['kode_matkul']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_matkul')) ?>"
                        placeholder="Contoh: MP-WEB"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_matkul') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama_mapel">Nama Mata Pelajaran</label>
                    <input
                        type="text"
                        id="nama_mapel"
                        name="nama_mapel"
                        class="form-control <?= isset($errors['nama_mapel']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_mapel')) ?>"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_mapel') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('mata-pelajaran')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
