<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui data jurusan. Kode jurusan tidak dapat diubah.' : 'Tambahkan jurusan baru ke dalam sistem.' ?></p>
    </div>
    <a href="<?= e(url('jurusan')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_jurusan">Kode Jurusan</label>
                    <input
                        type="text"
                        id="kode_jurusan"
                        name="kode_jurusan"
                        class="form-control <?= isset($errors['kode_jurusan']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_jurusan')) ?>"
                        placeholder="Contoh: JUR-RPL"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_jurusan') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama_jurusan">Nama Jurusan</label>
                    <input
                        type="text"
                        id="nama_jurusan"
                        name="nama_jurusan"
                        class="form-control <?= isset($errors['nama_jurusan']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_jurusan')) ?>"
                        placeholder="Contoh: Rekayasa Perangkat Lunak"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_jurusan') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('jurusan')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
