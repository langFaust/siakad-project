<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui data modul. Kode modul tidak dapat diubah.' : 'Tambahkan modul pembelajaran baru.' ?></p>
    </div>
    <a href="<?= e(url('modul')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_modul">Kode Modul</label>
                    <input
                        type="text"
                        id="kode_modul"
                        name="kode_modul"
                        class="form-control <?= isset($errors['kode_modul']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_modul')) ?>"
                        placeholder="Contoh: MDL-WEB"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_modul') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama_modul">Nama Modul</label>
                    <input
                        type="text"
                        id="nama_modul"
                        name="nama_modul"
                        class="form-control <?= isset($errors['nama_modul']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_modul')) ?>"
                        placeholder="Contoh: Pemrograman Web"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_modul') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('modul')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
