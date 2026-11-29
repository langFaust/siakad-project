<?php

$errors = flash('errors') ?? [];
$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$cellInput = 'block w-full min-w-[78px] rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
$tugasCount = count($tugas ?? []);
$lengkap = 0;
foreach ($siswa as $row) {
    if (nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas'], $bobot) !== null) {
        $lengkap++;
    }
}
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Penilaian Guru</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Input & Rekap Nilai</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola nilai seluruh siswa berdasarkan jadwal mengajar Anda.</p>
    </div>
    <a href="<?= e(url('guru/nilai/rekap')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
        <i class="fa-solid fa-table-list text-xs"></i> Rekap Nilai
    </a>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span><?= e((string) reset($errors)) ?></span>
    </div>
<?php endif; ?>

<div class="mb-4 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex items-center gap-2 border-b border-gray-200 px-5 py-4 text-sm font-semibold text-primary-900">
        <i class="fa-solid fa-filter text-xs text-gray-400"></i> Pilih Kelas & Mata Pelajaran
    </div>
    <form method="get" action="<?= e(url('guru/nilai')) ?>" class="grid gap-4 p-5 sm:grid-cols-4 sm:items-end">
        <div class="sm:col-span-2">
            <label class="<?= $labelClass ?>" for="jadwal">Mata Pelajaran</label>
            <select class="<?= $inputClass ?>" id="jadwal" name="jadwal" required>
                <option value="">-- Pilih kelas dan mata pelajaran --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="<?= $labelClass ?>" for="semester">Semester Penilaian</label>
            <select class="<?= $inputClass ?>" id="semester" name="semester" required>
                <?php foreach ($semesterOptions as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedSemester, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="inline-flex h-[42px] items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800" type="submit">
            <i class="fa-solid fa-magnifying-glass text-xs"></i> Tampilkan
        </button>
    </form>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 shadow-card">
        <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
            <i class="fa-solid fa-pen-to-square text-2xl"></i>
            Pilih jadwal untuk menampilkan daftar siswa.
        </div>
    </div>
<?php else: ?>
    <div class="mb-4 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-card">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Jumlah Siswa</p>
            <p class="mt-1 text-2xl font-semibold text-primary-900"><?= count($siswa) ?></p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Nilai Lengkap</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-800"><?= $lengkap ?></p>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">Belum Lengkap</p>
            <p class="mt-1 text-2xl font-semibold text-amber-800"><?= count($siswa) - $lengkap ?></p>
        </div>
    </div>

    <form method="post" action="<?= e(url('guru/nilai/simpan')) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <?= csrf_field() ?>
        <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">
        <input type="hidden" name="kode_semester" value="<?= e($selectedSemester) ?>">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div>
                <p class="text-sm font-semibold text-primary-900"><?= e($selectedJadwal['nama_mapel'] ?? '-') ?> &middot; <?= e($selectedJadwal['nama_kelas'] ?? '-') ?></p>
                <p class="mt-1 text-xs text-gray-500"><?= e($semesterOptions[$selectedSemester] ?? '-') ?> &middot; <?= e(($selectedJadwal['tahun_mulai'] ?? '') . '/' . ($selectedJadwal['tahun_selesai'] ?? '')) ?></p>
            </div>
            <span class="text-xs text-gray-500">Bobot: Tugas <?= e((string) $bobot['tugas']) ?>% &middot; UTS <?= e((string) $bobot['uts']) ?>% &middot; UAS <?= e((string) $bobot['uas']) ?>%</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[<?= $tugasCount > 0 ? '1180' : '820' ?>px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="w-12 px-4 py-3 font-semibold">No</th>
                        <th class="px-4 py-3 font-semibold">NIS</th>
                        <th class="px-4 py-3 font-semibold">Nama Siswa</th>
                        <?php if ($tugasCount > 0): ?>
                            <?php foreach ($tugas as $task): ?>
                                <th class="min-w-[110px] px-4 py-3 text-center font-semibold"><?= e($task['judul']) ?></th>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <th class="min-w-[110px] px-4 py-3 text-center font-semibold">Rata-rata Tugas</th>
                        <?php endif; ?>
                        <th class="min-w-[100px] px-4 py-3 text-center font-semibold">UTS</th>
                        <th class="min-w-[100px] px-4 py-3 text-center font-semibold">UAS</th>
                        <th class="min-w-[100px] px-4 py-3 text-center font-semibold">Nilai Akhir</th>
                        <th class="min-w-[120px] px-4 py-3 text-center font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                <?php if ($siswa === []): ?>
                    <tr><td colspan="<?= 7 + $tugasCount ?>" class="px-5 py-12 text-center text-sm text-gray-400">Siswa tidak ditemukan.</td></tr>
                <?php endif; ?>
                <?php foreach ($siswa as $index => $row): ?>
                    <?php
                    $nis = (string) $row['nis'];
                    $akhir = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas'], $bobot);
                    ?>
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="px-4 py-3 text-gray-500"><?= $index + 1 ?></td>
                        <td class="px-4 py-3 text-xs font-medium text-primary-700"><?= e($nis) ?></td>
                        <td class="px-4 py-3 font-medium text-primary-900"><?= e($row['nama']) ?></td>
                        <?php if ($tugasCount > 0): ?>
                            <?php foreach ($tugas as $task): ?>
                                <?php $taskId = (int) $task['id']; $taskValue = $taskScores[$taskId][$nis] ?? ''; ?>
                                <td class="px-4 py-3">
                                    <input class="<?= $cellInput ?>" type="number" name="tugas_nilai[<?= $taskId ?>][<?= e($nis) ?>]" value="<?= $taskValue === null ? '' : e((string) $taskValue) ?>" min="0" max="100" step="0.01" placeholder="-">
                                </td>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <td class="px-4 py-3">
                                <input class="<?= $cellInput ?>" type="number" name="nilai[<?= e($nis) ?>][tugas]" value="<?= $row['nilai_tugas'] === null ? '' : e((string) $row['nilai_tugas']) ?>" min="0" max="100" step="0.01" placeholder="-">
                            </td>
                        <?php endif; ?>
                        <td class="px-4 py-3"><input class="<?= $cellInput ?>" type="number" name="nilai[<?= e($nis) ?>][uts]" value="<?= $row['nilai_uts'] === null ? '' : e((string) $row['nilai_uts']) ?>" min="0" max="100" step="0.01" placeholder="-"></td>
                        <td class="px-4 py-3"><input class="<?= $cellInput ?>" type="number" name="nilai[<?= e($nis) ?>][uas]" value="<?= $row['nilai_uas'] === null ? '' : e((string) $row['nilai_uas']) ?>" min="0" max="100" step="0.01" placeholder="-"></td>
                        <td class="px-4 py-3 text-center font-semibold"><?= $akhir === null ? '<span class="text-gray-400">-</span>' : e((string) $akhir) ?></td>
                        <td class="px-4 py-3 text-center">
                            <?php if ($akhir === null): ?>
                                <span class="inline-flex rounded-md bg-amber-50 px-2 py-1 text-[11px] font-semibold text-amber-700 ring-1 ring-inset ring-amber-100">Belum lengkap</span>
                            <?php else: ?>
                                <span class="inline-flex rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100">Lengkap</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <small class="text-xs text-gray-500">Nilai kosong tidak dihitung sebagai 0. Rata-rata nilai tugas dihitung otomatis dari seluruh tugas.</small>
            <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800" type="submit">
                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Semua Nilai
            </button>
        </div>
    </form>
<?php endif; ?>
