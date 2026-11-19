<?php

$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$currentRole = (string) old_value($old, $item ?? [], 'role', 'admin');
$currentKodeGuru = (string) old_value($old, $item ?? [], 'kode_guru');
$currentNis = (string) old_value($old, $item ?? [], 'nis');
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui akun login dan relasinya.' : 'Buat akun login baru untuk admin, guru, atau siswa.' ?></p>
    </div>
    <a href="<?= e(url('akun')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required" for="name">Nama</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'name')) ?>"
                        maxlength="255"
                        required
                        autofocus
                    >
                    <?= field_error($errors, 'name') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e(old_value($old, $item ?? [], 'email')) ?>"
                        maxlength="255"
                        required
                    >
                    <?= field_error($errors, 'email') ?>
                </div>

                <div class="col-md-4">
                    <label class="form-label required" for="role">Role</label>
                    <select id="role" name="role" class="form-select <?= isset($errors['role']) ? 'is-invalid' : '' ?>" required>
                        <option value="admin" <?= selected_if($currentRole, 'admin') ?>>Administrator</option>
                        <option value="guru" <?= selected_if($currentRole, 'guru') ?>>Guru</option>
                        <option value="siswa" <?= selected_if($currentRole, 'siswa') ?>>Siswa</option>
                    </select>
                    <?= field_error($errors, 'role') ?>
                </div>

                <div class="col-md-8">
                    <label class="form-label <?= $isEdit ? '' : 'required' ?>" for="password">
                        Password <?= $isEdit ? '(kosongkan jika tidak diubah)' : '' ?>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        autocomplete="new-password"
                        minlength="6"
                        placeholder="<?= $isEdit ? '••••••••' : 'Minimal 6 karakter' ?>"
                        <?= $isEdit ? '' : 'required' ?>
                    >
                    <?= field_error($errors, 'password') ?>
                </div>

                <div class="col-md-6" data-role-field="guru">
                    <label class="form-label required" for="kode_guru">Data Guru</label>
                    <select id="kode_guru" name="kode_guru" class="form-select <?= isset($errors['kode_guru']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih guru --</option>
                        <?php foreach ($guru as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($currentKodeGuru, $kode) ?>><?= e($kode . ' - ' . $nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_guru') ?>
                    <div class="form-text">Wajib untuk role guru.</div>
                </div>

                <div class="col-md-6" data-role-field="siswa">
                    <label class="form-label required" for="nis">Data Siswa</label>
                    <select id="nis" name="nis" class="form-select <?= isset($errors['nis']) ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih siswa --</option>
                        <?php foreach ($siswa as $nis => $nama): ?>
                            <option value="<?= e($nis) ?>" <?= selected_if($currentNis, $nis) ?>><?= e($nis . ' - ' . $nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'nis') ?>
                    <div class="form-text">Wajib untuk role siswa.</div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('akun')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var role = document.getElementById('role');
    var fields = document.querySelectorAll('[data-role-field]');

    function sync() {
        fields.forEach(function (field) {
            field.style.display = field.getAttribute('data-role-field') === role.value ? '' : 'none';
        });
    }

    role.addEventListener('change', sync);
    sync();
})();
</script>
