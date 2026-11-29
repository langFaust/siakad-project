<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

$stats = [
    ['label' => 'Jadwal Mengajar', 'value' => (int) $totalJadwal, 'icon' => 'fa-clock'],
    ['label' => 'Kelas Diajar', 'value' => (int) $totalKelas, 'icon' => 'fa-door-open'],
    ['label' => 'Siswa Diajar', 'value' => (int) $totalSiswa, 'icon' => 'fa-users'],
    ['label' => 'Tugas Dibuat', 'value' => (int) $totalTugas, 'icon' => 'fa-file-pen'],
];
?>
<section class="rounded-xl bg-primary px-6 py-6 text-white sm:px-8 sm:py-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/50">Ruang Kerja Guru</span>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Guru') ?>!</h1>
            <p class="mt-2 text-sm leading-relaxed text-white/65">Kelola nilai, absensi, dan tugas kelas yang Anda ajar. Semua aktivitas mengajar tersusun dalam satu portal.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= e(url('guru/nilai')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-primary-900 transition-colors hover:bg-gray-100">
                <i class="fa-solid fa-pen-to-square text-xs"></i> Input Nilai
            </a>
            <a href="<?= e(url('guru/absensi')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg border border-white/25 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-white/10">
                <i class="fa-solid fa-clipboard-user text-xs"></i> Absensi
            </a>
        </div>
    </div>
</section>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($stats as $stat): ?>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500"><?= e($stat['label']) ?></p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= $stat['value'] ?></p>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                    <i class="fa-solid <?= e($stat['icon']) ?> text-sm"></i>
                </span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-7">
    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-4">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <span>Jadwal Mengajar</span>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('guru/jadwal')) ?>">Lihat semua</a>
        </div>
        <ul class="divide-y divide-gray-100">
            <?php if ($jadwal === []): ?>
                <li class="px-5 py-12">
                    <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                        <i class="fa-solid fa-clock text-xl"></i>
                        Belum ada jadwal mengajar.
                    </div>
                </li>
            <?php endif; ?>
            <?php foreach (array_slice($jadwal, 0, 6) as $item): ?>
                <li class="flex items-center justify-between gap-4 px-5 py-3.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></p>
                        <p class="truncate text-xs text-gray-500"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($item['nama_kelas'] ?? '-') ?></span>
                        <span class="text-xs text-gray-500">
                            <?= e($item['hari'] ?? '-') ?> &middot;
                            <span class="tabular-nums"><?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?></span>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-3">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-file-pen text-xs text-gray-400"></i>
                <span>Tugas Terbaru</span>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('guru/tugas')) ?>">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Tugas</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Tenggat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($recentTugas === []): ?>
                        <tr>
                            <td colspan="3" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-file-pen text-xl"></i>
                                    Belum ada tugas.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($recentTugas as $item): ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-primary-900"><?= e($item['judul']) ?></p>
                                <p class="text-xs text-gray-500"><?= e($item['nama_mapel'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= e($item['nama_kelas'] ?? '-') ?></span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500"><?= e(format_date($item['tenggat'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
