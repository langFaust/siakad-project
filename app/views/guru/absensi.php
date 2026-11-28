<?php

$errors = flash('errors') ?? [];
$statuses = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
$cellInput = 'block w-full rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
?>
<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Absensi Siswa</h1>
    <p class="mt-1 text-sm text-gray-500">Pilih jadwal dan tanggal, lalu tandai kehadiran siswa.</p>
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
        <span>Pilih Jadwal &amp; Tanggal</span>
    </div>
    <form method="get" action="<?= e(url('guru/absensi')) ?>" class="grid gap-4 p-5 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
        <div class="lg:col-span-6">
            <label class="<?= $labelClass ?>" for="jadwal">Jadwal Mengajar</label>
            <select class="<?= $inputClass ?>" id="jadwal" name="jadwal" required>
                <option value="">-- Pilih jadwal --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="lg:col-span-4">
            <label class="<?= $labelClass ?>" for="tanggal">Tanggal</label>
            <input type="date" class="<?= $inputClass ?>" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>
        </div>
        <div class="lg:col-span-2">
            <button class="inline-flex h-[42px] w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
                <i class="fa-solid fa-magnifying-glass text-xs"></i> Tampilkan
            </button>
        </div>
    </form>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 shadow-card">
        <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
            <i class="fa-solid fa-clipboard-user text-2xl"></i>
            Pilih jadwal dan tanggal terlebih dahulu untuk mengisi absensi.
        </div>
    </div>
<?php else: ?>
    <form method="post" action="<?= e(url('guru/absensi/simpan')) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <?= csrf_field() ?>
        <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">
        <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <span class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clipboard-user text-xs text-gray-400"></i>
                <span>
                    <?= e($selectedJadwal['nama_mapel'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e($selectedJadwal['nama_kelas'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e(format_date($tanggal)) ?>
                </span>
            </span>
            <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-100"><?= count($siswa) ?> siswa</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                        <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th scope="col" class="w-36 px-5 py-3 font-semibold">Status</th>
                        <th scope="col" class="w-56 px-5 py-3 font-semibold">Keterangan</th>
                        <th scope="col" class="px-5 py-3 text-center font-semibold">Rekap (H/I/S/A)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($siswa === []): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12">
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
                        $row = $absensiMap[$nis] ?? null;
                        $status = $row['status'] ?? 'Hadir';
                        $rekapSiswa = $rekap[$nis] ?? [];
                        ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3 text-gray-500"><?= $index + 1 ?></td>
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($nis) ?></span>
                            </td>
                            <td class="px-5 py-3 font-medium text-primary-900"><?= e($murid['nama']) ?></td>
                            <td class="px-5 py-3">
                                <select class="<?= $cellInput ?>" name="status[<?= e($nis) ?>]">
                                    <?php foreach ($statuses as $option): ?>
                                        <option value="<?= e($option) ?>" <?= selected_if($status, $option) ?>><?= e($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="px-5 py-3">
                                <input
                                    type="text"
                                    class="<?= $cellInput ?>"
                                    name="keterangan[<?= e($nis) ?>]"
                                    value="<?= e($row['keterangan'] ?? '') ?>"
                                    maxlength="255"
                                    placeholder="Opsional"
                                >
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-1.5 py-0.5 text-[11px] font-medium text-emerald-700 ring-1 ring-inset ring-emerald-100"><?= (int) ($rekapSiswa['Hadir'] ?? 0) ?></span>
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-1.5 py-0.5 text-[11px] font-medium text-amber-700 ring-1 ring-inset ring-amber-100"><?= (int) ($rekapSiswa['Izin'] ?? 0) ?></span>
                                    <span class="inline-flex items-center rounded-md bg-primary-50 px-1.5 py-0.5 text-[11px] font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= (int) ($rekapSiswa['Sakit'] ?? 0) ?></span>
                                    <span class="inline-flex items-center rounded-md bg-red-50 px-1.5 py-0.5 text-[11px] font-medium text-red-700 ring-1 ring-inset ring-red-100"><?= (int) ($rekapSiswa['Alpa'] ?? 0) ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <small class="text-xs text-gray-500">Rekap: H = Hadir, I = Izin, S = Sakit, A = Alpa.</small>
            <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Absensi
            </button>
        </div>
    </form>
<?php endif; ?>
