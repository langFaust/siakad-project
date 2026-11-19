<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui nama semester. Kode semester tidak dapat diubah.' : 'Tambahkan semester baru.' ?></p>
    </div>
    <a href="<?= e(url('semester')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_semester">Kode Semester</label>
                    <input
                        type="text"
                        id="kode_semester"
                        name="kode_semester"
                        class="form-control <?= isset($errors['kode_semester']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_semester')) ?>"
                        placeholder="Contoh: SMT-GANJIL"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_semester') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama_semester">Nama Semester</label>
                    <input
                        type="text"
                        id="nama_semester"
                        name="nama_semester"
                        class="form-control <?= isset($errors['nama_semester']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_semester')) ?>"
                        placeholder="Contoh: Ganjil"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_semester') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('semester')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
