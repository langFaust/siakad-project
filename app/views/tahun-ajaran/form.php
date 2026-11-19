<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui tahun ajaran. Kode tahun ajaran tidak dapat diubah.' : 'Tambahkan tahun ajaran baru.' ?></p>
    </div>
    <a href="<?= e(url('tahun-ajaran')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_tahun_ajaran">Kode Tahun Ajaran</label>
                    <input
                        type="text"
                        id="kode_tahun_ajaran"
                        name="kode_tahun_ajaran"
                        class="form-control <?= isset($errors['kode_tahun_ajaran']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_tahun_ajaran')) ?>"
                        placeholder="Contoh: TA-2025"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_tahun_ajaran') ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label required" for="tahun_mulai">Tahun Mulai</label>
                    <input
                        type="text"
                        id="tahun_mulai"
                        name="tahun_mulai"
                        class="form-control <?= isset($errors['tahun_mulai']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'tahun_mulai')) ?>"
                        placeholder="2025"
                        maxlength="4"
                        required
                    >
                    <?= field_error($errors, 'tahun_mulai') ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label required" for="tahun_selesai">Tahun Selesai</label>
                    <input
                        type="text"
                        id="tahun_selesai"
                        name="tahun_selesai"
                        class="form-control <?= isset($errors['tahun_selesai']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'tahun_selesai')) ?>"
                        placeholder="2026"
                        maxlength="4"
                        required
                    >
                    <?= field_error($errors, 'tahun_selesai') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('tahun-ajaran')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
