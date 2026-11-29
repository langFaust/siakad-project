<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$defaultMulai = date('Y-m-d');
$defaultTenggat = date('Y-m-d', strtotime('+7 days'));

$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
?>
<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Tugas</h1>
    <p class="mt-1 text-sm text-gray-500">Buat tugas untuk kelas yang Anda ajar dan pantau tenggatnya.</p>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span><?= e(reset($errors)) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('guru/tugas/simpan')) ?>" class="mb-4 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <?= csrf_field() ?>

    <div class="flex items-center gap-2 border-b border-gray-200 px-5 py-4 text-sm font-semibold text-primary-900">
        <i class="fa-solid fa-plus text-xs text-gray-400"></i>
        <span>Buat Tugas Baru</span>
    </div>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
        <div>
            <label class="<?= $labelClass ?>" for="jadwal_id">Mata Pelajaran - Kelas <span class="text-red-500">*</span></label>
            <select class="<?= $inputClass ?>" id="jadwal_id" name="jadwal_id" required>
                <option value="">-- Pilih mata pelajaran - kelas --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($old['jadwal_id'] ?? '', $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="judul">Judul Tugas <span class="text-red-500">*</span></label>
            <input
                type="text"
                class="<?= $inputClass ?>"
                id="judul"
                name="judul"
                value="<?= e($old['judul'] ?? '') ?>"
                maxlength="255"
                required
            >
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_semester">Semester <span class="text-red-500">*</span></label>
            <select class="<?= $inputClass ?>" id="kode_semester" name="kode_semester" required>
                <option value="">-- Pilih semester --</option>
                <?php foreach ($semesterOptions as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($old['kode_semester'] ?? '', $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="tanggal_diberikan">Tanggal Diberikan <span class="text-red-500">*</span></label>
            <input
                type="date"
                class="<?= $inputClass ?>"
                id="tanggal_diberikan"
                name="tanggal_diberikan"
                value="<?= e($old['tanggal_diberikan'] ?? $defaultMulai) ?>"
                required
            >
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="tenggat">Tenggat <span class="text-red-500">*</span></label>
            <input
                type="date"
                class="<?= $inputClass ?>"
                id="tenggat"
                name="tenggat"
                value="<?= e($old['tenggat'] ?? $defaultTenggat) ?>"
                required
            >
        </div>

        <div class="sm:col-span-2">
            <label class="<?= $labelClass ?>" for="deskripsi">Deskripsi</label>
            <textarea class="<?= $inputClass ?>" id="deskripsi" name="deskripsi" rows="3" placeholder="Instruksi tugas (opsional)"><?= e($old['deskripsi'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="flex justify-end border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:px-6">
        <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Tugas
        </button>
    </div>
</form>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-list-check text-xs text-gray-400"></i>
            <span>Daftar Tugas</span>
        </div>
        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= count($items) ?> tugas</span>
    </div>
    <ul class="divide-y divide-gray-100">
        <?php if ($items === []): ?>
            <li class="px-5 py-16">
                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                    <i class="fa-solid fa-file-pen text-2xl"></i>
                    Belum ada tugas yang dibuat.
                </div>
            </li>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
            <li class="flex items-start gap-4 px-5 py-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <strong class="text-sm font-semibold text-primary-900"><?= e($item['judul']) ?></strong>
                        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= e($item['nama_kelas']) ?></span>
                        <?php if (strtotime((string) $item['tenggat']) < strtotime(date('Y-m-d'))): ?>
                            <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-100">Lewat</span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($item['deskripsi'])): ?>
                        <p class="mt-1.5 text-sm text-gray-500"><?= e($item['deskripsi']) ?></p>
                    <?php endif; ?>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-book-open text-[10px] text-gray-400"></i><?= e($item['nama_mapel']) ?></span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-calendar-plus text-[10px] text-gray-400"></i>Diberikan <?= e(format_date($item['tanggal_diberikan'])) ?></span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-hourglass-half text-[10px] text-gray-400"></i>Tenggat <?= e(format_date($item['tenggat'])) ?></span>
                    </div>
                </div>

                <form method="post" action="<?= e(url('guru/tugas/' . $item['id'] . '/hapus')) ?>" data-confirm="Hapus tugas <?= e($item['judul']) ?>?">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-red-200 bg-white text-red-500 transition-colors hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus tugas <?= e($item['judul']) ?>">
                        <i class="fa-solid fa-trash text-xs"></i>
                    </button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
