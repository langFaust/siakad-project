<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$kodeJurusan = old_value($old, $item ?? [], 'kode_jurusan');
$kodeGuru = old_value($old, $item ?? [], 'kode_guru');
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui data kelas. Kode kelas tidak dapat diubah.' : 'Tambahkan kelas baru.' ?></p>
    </div>
    <a href="<?= e(url('kelas')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label required" for="kode_kelas">Kode Kelas</label>
                    <input
                        type="text"
                        id="kode_kelas"
                        name="kode_kelas"
                        class="form-control <?= isset($errors['kode_kelas']) ? 'is-invalid' : '' ?> <?= $isEdit ? 'bg-light' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'kode_kelas')) ?>"
                        placeholder="Contoh: XII-RPL-1"
                        maxlength="20"
                        <?= $isEdit ? 'readonly' : '' ?>
                        required
                        autofocus
                    >
                    <?= $isEdit ? '<div class="form-text">Primary key tidak dapat diubah.</div>' : '' ?>
                    <?= field_error($errors, 'kode_kelas') ?>
                </div>

                <div class="col-md-5">
                    <label class="form-label required" for="nama_kelas">Nama Kelas</label>
                    <input
                        type="text"
                        id="nama_kelas"
                        name="nama_kelas"
                        class="form-control <?= isset($errors['nama_kelas']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'nama_kelas')) ?>"
                        placeholder="Contoh: XII RPL 1"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'nama_kelas') ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label required" for="tingkat">Tingkat</label>
                    <input
                        type="text"
                        id="tingkat"
                        name="tingkat"
                        class="form-control <?= isset($errors['tingkat']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'tingkat')) ?>"
                        placeholder="Contoh: XII"
                        maxlength="50"
                        required
                    >
                    <?= field_error($errors, 'tingkat') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_jurusan">Jurusan</label>
                    <select id="kode_jurusan" name="kode_jurusan" class="form-select <?= isset($errors['kode_jurusan']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih jurusan --</option>
                        <?php foreach ($jurusan as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($kodeJurusan, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_jurusan') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_guru">Wali Kelas</label>
                    <select id="kode_guru" name="kode_guru" class="form-select <?= isset($errors['kode_guru']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih guru --</option>
                        <?php foreach ($guru as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($kodeGuru, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_guru') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('kelas')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
