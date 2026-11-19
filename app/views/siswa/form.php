<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$jenisKelamin = old_value($old, $item ?? [], 'jenis_kelamin');
$kodeKelas = old_value($old, $item ?? [], 'kode_kelas');
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui data siswa. NIS tidak dapat diubah.' : 'Tambahkan data siswa baru.' ?></p>
    </div>
    <a href="<?= e(url('siswa')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="nis">NIS</label>
                    <input
                        type="text"
                        id="nis"
                        name="nis"
                        class="form-control <?= isset($errors['nis']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nis')) ?>"
                        maxlength="17"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'nis') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label required" for="nama">Nama Siswa</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama')) ?>"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="nisn">NISN</label>
                    <input
                        type="text"
                        id="nisn"
                        name="nisn"
                        class="form-control <?= isset($errors['nisn']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nisn')) ?>"
                        maxlength="10"
                        required
                    >
                    <?= field_error($errors, 'nisn') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_kelas">Kelas</label>
                    <select id="kode_kelas" name="kode_kelas" class="form-select <?= isset($errors['kode_kelas']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih kelas --</option>
                        <?php foreach ($kelas as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($kodeKelas, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_kelas') ?>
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

                <div class="col-12">
                    <label class="form-label required" for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        class="form-control <?= isset($errors['alamat']) ? 'is-invalid' : '' ?>"
                        required
                    ><?= e(old_value($old, $item ?? [], 'alamat')) ?></textarea>
                    <?= field_error($errors, 'alamat') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('siswa')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
