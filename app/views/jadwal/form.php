<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;

$selectedMapel = old_value($old, $item ?? [], 'kode_matkul');
$selectedGuru = old_value($old, $item ?? [], 'kode_guru');
$selectedKelas = old_value($old, $item ?? [], 'kode_kelas');
$selectedSemester = old_value($old, $item ?? [], 'kode_semester');
$selectedTahun = old_value($old, $item ?? [], 'kode_tahun_ajaran');
$selectedHari = old_value($old, $item ?? [], 'hari');
$hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
$jamMasuk = old_value($old, $item ?? [], 'jam_masuk');
$jamKeluar = old_value($old, $item ?? [], 'jam_keluar');

$inputClass = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-1';
$inputNormal = 'border-gray-300 focus:border-primary focus:ring-primary';
$inputInvalid = 'border-red-300 focus:border-red-500 focus:ring-red-500';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900"><?= e($title) ?></h1>
        <p class="mt-1 text-sm text-gray-500"><?= $isEdit ? 'Perbarui jadwal pelajaran.' : 'Tambahkan jadwal pelajaran baru.' ?></p>
    </div>
    <div>
        <a href="<?= e(url('jadwal')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>
</div>

<form method="post" action="<?= e($action) ?>" class="max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card" novalidate>
    <?= csrf_field() ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-clock text-xs text-gray-400"></i>
            <span>Informasi Jadwal</span>
        </div>
        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= $isEdit ? 'Mode edit' : 'Data baru' ?></span>
    </div>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
        <div>
            <label class="<?= $labelClass ?>" for="kode_matkul">Mata Pelajaran <span class="text-red-500">*</span></label>
            <select id="kode_matkul" name="kode_matkul" class="<?= $inputClass ?> <?= isset($errors['kode_matkul']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih mata pelajaran --</option>
                <?php foreach ($mapel as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedMapel, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_matkul') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_guru">Guru <span class="text-red-500">*</span></label>
            <select id="kode_guru" name="kode_guru" class="<?= $inputClass ?> <?= isset($errors['kode_guru']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih guru --</option>
                <?php foreach ($guru as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedGuru, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_guru') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_kelas">Kelas <span class="text-red-500">*</span></label>
            <select id="kode_kelas" name="kode_kelas" class="<?= $inputClass ?> <?= isset($errors['kode_kelas']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih kelas --</option>
                <?php foreach ($kelas as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedKelas, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_kelas') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_semester">Semester <span class="text-red-500">*</span></label>
            <select id="kode_semester" name="kode_semester" class="<?= $inputClass ?> <?= isset($errors['kode_semester']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih semester --</option>
                <?php foreach ($semester as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedSemester, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_semester') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_tahun_ajaran">Tahun Ajaran <span class="text-red-500">*</span></label>
            <select id="kode_tahun_ajaran" name="kode_tahun_ajaran" class="<?= $inputClass ?> <?= isset($errors['kode_tahun_ajaran']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih tahun ajaran --</option>
                <?php foreach ($tahun_ajaran as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedTahun, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_tahun_ajaran') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="hari">Hari <span class="text-red-500">*</span></label>
            <select id="hari" name="hari" class="<?= $inputClass ?> <?= isset($errors['hari']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih hari --</option>
                <?php foreach ($hariOptions as $hari): ?>
                    <option value="<?= e($hari) ?>" <?= selected_if($selectedHari, $hari) ?>><?= e($hari) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'hari') ?>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="<?= $labelClass ?>" for="jam_masuk">Jam Masuk <span class="text-red-500">*</span></label>
                <input
                    type="time"
                    id="jam_masuk"
                    name="jam_masuk"
                    class="<?= $inputClass ?> <?= isset($errors['jam_masuk']) ? $inputInvalid : $inputNormal ?>"
                    value="<?= e(substr((string) $jamMasuk, 0, 5)) ?>"
                    required
                >
                <?= field_error($errors, 'jam_masuk') ?>
            </div>

            <div>
                <label class="<?= $labelClass ?>" for="jam_keluar">Jam Keluar <span class="text-red-500">*</span></label>
                <input
                    type="time"
                    id="jam_keluar"
                    name="jam_keluar"
                    class="<?= $inputClass ?> <?= isset($errors['jam_keluar']) ? $inputInvalid : $inputNormal ?>"
                    value="<?= e(substr((string) $jamKeluar, 0, 5)) ?>"
                    required
                >
                <?= field_error($errors, 'jam_keluar') ?>
            </div>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
        <a href="<?= e(url('jadwal')) ?>" class="inline-flex h-10 items-center justify-center rounded-lg px-4 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-primary-900">Batal</a>
        <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan
        </button>
    </div>
</form>
