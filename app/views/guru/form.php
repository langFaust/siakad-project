<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$jenisKelamin = old_value($old, $item ?? [], 'jenis_kelamin');
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui data guru. Kode guru tidak dapat diubah.' : 'Tambahkan data guru baru.' ?></p>
    </div>
    <a href="<?= e(url('guru')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_guru">Kode Guru</label>
                    <input
                        type="text"
                        id="kode_guru"
                        name="kode_guru"
                        class="form-control <?= isset($errors['kode_guru']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_guru')) ?>"
                        placeholder="Contoh: G-001"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_guru') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama_guru">Nama Guru</label>
                    <input
                        type="text"
                        id="nama_guru"
                        name="nama_guru"
                        class="form-control <?= isset($errors['nama_guru']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_guru')) ?>"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_guru') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="nip">NIP</label>
                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        class="form-control <?= isset($errors['nip']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nip')) ?>"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nip') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" class="form-select <?= isset($errors['jenis_kelamin']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih jenis kelamin --</option>
                        <option value="Laki-laki" <?= selected_if($jenisKelamin, 'Laki-laki') ?>>Laki-laki</option>
                        <option value="Perempuan" <?= selected_if($jenisKelamin, 'Perempuan') ?>>Perempuan</option>
                    </select>
                    <?= field_error($errors, 'jenis_kelamin') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="tanggal_lahir">Tanggal Lahir</label>
                    <input
                        type="date"
                        id="tanggal_lahir"
                        name="tanggal_lahir"
                        class="form-control <?= isset($errors['tanggal_lahir']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'tanggal_lahir')) ?>"
                        required
                    >
                    <?= field_error($errors, 'tanggal_lahir') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('guru')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
