<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;

$selectedMapel = old_value($old, $item ?? [], 'kode_matkul');
$selectedGuru = old_value($old, $item ?? [], 'kode_guru');
$selectedKelas = old_value($old, $item ?? [], 'kode_kelas');
$selectedSemester = old_value($old, $item ?? [], 'kode_semester');
$selectedTahun = old_value($old, $item ?? [], 'kode_tahun_ajaran');
$jamMasuk = old_value($old, $item ?? [], 'jam_masuk');
$jamKeluar = old_value($old, $item ?? [], 'jam_keluar');
?>
<div class="page-head">
    <div>
        <h2><?= e($title) ?></h2>
        <p><?= $isEdit ? 'Perbarui jadwal pelajaran.' : 'Tambahkan jadwal pelajaran baru.' ?></p>
    </div>
    <a href="<?= e(url('jadwal')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="post" action="<?= e($action) ?>" novalidate>
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required" for="kode_matkul">Mata Pelajaran</label>
                    <select id="kode_matkul" name="kode_matkul" class="form-select <?= isset($errors['kode_matkul']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih mata pelajaran --</option>
                        <?php foreach ($mapel as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($selectedMapel, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_matkul') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_guru">Guru</label>
                    <select id="kode_guru" name="kode_guru" class="form-select <?= isset($errors['kode_guru']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih guru --</option>
                        <?php foreach ($guru as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($selectedGuru, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_guru') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_kelas">Kelas</label>
                    <select id="kode_kelas" name="kode_kelas" class="form-select <?= isset($errors['kode_kelas']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih kelas --</option>
                        <?php foreach ($kelas as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($selectedKelas, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_kelas') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_semester">Semester</label>
                    <select id="kode_semester" name="kode_semester" class="form-select <?= isset($errors['kode_semester']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih semester --</option>
                        <?php foreach ($semester as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($selectedSemester, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_semester') ?>
                </div>

                <div class="col-md-6">
                    <label class="form-label required" for="kode_tahun_ajaran">Tahun Ajaran</label>
                    <select id="kode_tahun_ajaran" name="kode_tahun_ajaran" class="form-select <?= isset($errors['kode_tahun_ajaran']) ? 'is-invalid' : '' ?>" required>
                        <option value="">-- Pilih tahun ajaran --</option>
                        <?php foreach ($tahun_ajaran as $kode => $nama): ?>
                            <option value="<?= e($kode) ?>" <?= selected_if($selectedTahun, $kode) ?>><?= e($nama) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'kode_tahun_ajaran') ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label required" for="jam_masuk">Jam Masuk</label>
                    <input
                        type="time"
                        id="jam_masuk"
                        name="jam_masuk"
                        class="form-control <?= isset($errors['jam_masuk']) ? 'is-invalid' : '' ?>"
                        value="<?= e(substr((string) $jamMasuk, 0, 5)) ?>"
                        required
                    >
                    <?= field_error($errors, 'jam_masuk') ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label required" for="jam_keluar">Jam Keluar</label>
                    <input
                        type="time"
                        id="jam_keluar"
                        name="jam_keluar"
                        class="form-control <?= isset($errors['jam_keluar']) ? 'is-invalid' : '' ?>"
                        value="<?= e(substr((string) $jamKeluar, 0, 5)) ?>"
                        required
                    >
                    <?= field_error($errors, 'jam_keluar') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                </button>
                <a href="<?= e(url('jadwal')) ?>" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
