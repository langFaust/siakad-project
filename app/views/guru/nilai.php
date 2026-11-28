<?php

$errors = flash('errors') ?? [];

$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
$cellInput = 'block w-full rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Penilaian</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Input Nilai</h1>
        <p class="mt-1 text-sm text-gray-500">Pilih jadwal mengajar, lalu isi nilai tugas, UTS, dan UAS siswa.</p>
    </div>
    <div>
        <a href="<?= e(url('guru/nilai/rekap')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50">
            <i class="fa-solid fa-table-list text-xs"></i> Rekap Nilai
        </a>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span><?= e(reset($errors)) ?></span>
    </div>
<?php endif; ?>

<div class="mb-4 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex items-center gap-2 border-b border-gray-200 px-5 py-4 text-sm font-semibold text-primary-900">
        <i class="fa-solid fa-filter text-xs text-gray-400"></i>
        <span>Pilih Jadwal Mengajar</span>
    </div>
    <form method="get" action="<?= e(url('guru/nilai')) ?>" class="grid gap-4 p-5 sm:grid-cols-3 sm:items-end">
        <div class="sm:col-span-2">
            <label class="<?= $labelClass ?>" for="jadwal">Jadwal Mengajar</label>
            <select class="<?= $inputClass ?>" id="jadwal" name="jadwal" required>
                <option value="">-- Pilih jadwal --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button class="inline-flex h-[42px] w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
                <i class="fa-solid fa-magnifying-glass text-xs"></i> Tampilkan
            </button>
        </div>
    </form>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 shadow-card">
        <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
            <i class="fa-solid fa-pen-to-square text-2xl"></i>
            Pilih jadwal mengajar terlebih dahulu untuk mulai menginput nilai.
        </div>
    </div>
<?php else: ?>
    <form method="post" action="<?= e(url('guru/nilai/simpan')) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <?= csrf_field() ?>
        <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <span class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-book-open text-xs text-gray-400"></i>
                <span>
                    <?= e($selectedJadwal['nama_mapel'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e($selectedJadwal['nama_kelas'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e($selectedJadwal['nama_semester'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e(($selectedJadwal['tahun_mulai'] ?? '') . '/' . ($selectedJadwal['tahun_selesai'] ?? '')) ?>
                </span>
            </span>
            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-100"><?= count($siswa) ?> siswa</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                        <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th scope="col" class="w-28 px-5 py-3 font-semibold">Tugas</th>
                        <th scope="col" class="w-28 px-5 py-3 font-semibold">UTS</th>
                        <th scope="col" class="w-28 px-5 py-3 font-semibold">UAS</th>
                        <th scope="col" class="w-24 px-5 py-3 font-semibold">Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($siswa === []): ?>
                        <tr>
                            <td colspan="7" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-users text-xl"></i>
                                    Belum ada siswa di kelas ini.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($siswa as $index => $murid): ?>
                        <?php
                        $nis = (string) $murid['nis'];
                        $row = $nilaiMap[$nis] ?? null;
                        $akhir = $row === null ? null : nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas']);
                        ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3 text-gray-500"><?= $index + 1 ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($nis) ?></span>
                            </td>
                            <td class="px-5 py-3 font-medium text-primary-900"><?= e($murid['nama']) ?></td>
                            <td class="px-5 py-3">
                                <input
                                    type="number"
                                    class="<?= $cellInput ?>"
                                    name="nilai[<?= e($nis) ?>][tugas]"
                                    value="<?= $row !== null && $row['nilai_tugas'] !== null ? e((string) (float) $row['nilai_tugas']) : '' ?>"
                                    min="0" max="100" step="0.01"
                                    placeholder="0"
                                >
                            </td>
                            <td class="px-5 py-3">
                                <input
                                    type="number"
                                    class="<?= $cellInput ?>"
                                    name="nilai[<?= e($nis) ?>][uts]"
                                    value="<?= $row !== null && $row['nilai_uts'] !== null ? e((string) (float) $row['nilai_uts']) : '' ?>"
                                    min="0" max="100" step="0.01"
                                    placeholder="0"
                                >
                            </td>
                            <td class="px-5 py-3">
                                <input
                                    type="number"
                                    class="<?= $cellInput ?>"
                                    name="nilai[<?= e($nis) ?>][uas]"
                                    value="<?= $row !== null && $row['nilai_uas'] !== null ? e((string) (float) $row['nilai_uas']) : '' ?>"
                                    min="0" max="100" step="0.01"
                                    placeholder="0"
                                >
                            </td>
                            <td class="px-5 py-3">
                                <?php if ($akhir === null): ?>
                                    <span class="text-gray-400">-</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset <?= $akhir >= 75 ? 'bg-emerald-50 text-emerald-700 ring-emerald-100' : 'bg-amber-50 text-amber-700 ring-amber-100' ?>"><?= e((string) $akhir) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <small class="text-xs text-gray-500">Nilai akhir = 30% tugas + 30% UTS + 40% UAS. Kosongkan jika belum ada nilai.</small>
            <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Nilai
            </button>
        </div>
    </form>
<?php endif; ?>
