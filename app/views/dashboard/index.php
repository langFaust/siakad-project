<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

$stats = [
    ['label' => 'Total Siswa', 'value' => (int) $totalSiswa, 'icon' => 'fa-user-graduate'],
    ['label' => 'Total Guru', 'value' => (int) $totalGuru, 'icon' => 'fa-chalkboard-user'],
    ['label' => 'Total Kelas', 'value' => (int) $totalKelas, 'icon' => 'fa-door-open'],
    ['label' => 'Mata Pelajaran', 'value' => (int) $totalMapel, 'icon' => 'fa-book-open'],
    ['label' => 'Jurusan', 'value' => (int) $totalJurusan, 'icon' => 'fa-sitemap'],
    ['label' => 'Jadwal', 'value' => (int) $totalJadwal, 'icon' => 'fa-clock'],
];
?>
<section class="rounded-xl bg-primary px-6 py-6 text-white sm:px-8 sm:py-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/50">Ringkasan Akademik</span>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Administrator') ?>!</h1>
            <p class="mt-2 text-sm leading-relaxed text-white/65">Pantau data akademik sekolah, kelola master data, dan pastikan seluruh informasi tetap rapi dari satu dashboard.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= e(url('siswa')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-primary-900 transition-colors hover:bg-gray-100">
                <i class="fa-solid fa-users text-xs"></i> Lihat Data Siswa
            </a>
            <a href="<?= e(url('jadwal')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg border border-white/25 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-white/10">
                <i class="fa-solid fa-clock text-xs"></i> Jadwal
            </a>
        </div>
    </div>
</section>

<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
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

<div class="mb-4 mt-8">
    <h2 class="text-base font-semibold tracking-tight text-primary-900">Akses Cepat</h2>
    <p class="mt-1 text-xs text-gray-500">Langsung menuju menu yang paling sering digunakan.</p>
</div>

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <a class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-card transition-colors hover:border-primary-300 hover:bg-primary-50/40" href="<?= e(url('guru')) ?>">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700 transition-colors group-hover:bg-primary group-hover:text-white">
            <i class="fa-solid fa-chalkboard-user text-sm"></i>
        </span>
        <span class="min-w-0 flex-1">
            <strong class="block truncate text-sm font-semibold text-primary-900">Data Guru</strong>
            <small class="block truncate text-xs text-gray-500">Kelola tenaga pendidik</small>
        </span>
        <i class="fa-solid fa-arrow-right text-xs text-gray-300 transition-colors group-hover:text-primary-600"></i>
    </a>
    <a class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-card transition-colors hover:border-primary-300 hover:bg-primary-50/40" href="<?= e(url('kelas')) ?>">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700 transition-colors group-hover:bg-primary group-hover:text-white">
            <i class="fa-solid fa-door-open text-sm"></i>
        </span>
        <span class="min-w-0 flex-1">
            <strong class="block truncate text-sm font-semibold text-primary-900">Data Kelas</strong>
            <small class="block truncate text-xs text-gray-500">Atur kelas dan wali kelas</small>
        </span>
        <i class="fa-solid fa-arrow-right text-xs text-gray-300 transition-colors group-hover:text-primary-600"></i>
    </a>
    <a class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-card transition-colors hover:border-primary-300 hover:bg-primary-50/40" href="<?= e(url('mata-pelajaran')) ?>">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700 transition-colors group-hover:bg-primary group-hover:text-white">
            <i class="fa-solid fa-book-open text-sm"></i>
        </span>
        <span class="min-w-0 flex-1">
            <strong class="block truncate text-sm font-semibold text-primary-900">Mata Pelajaran</strong>
            <small class="block truncate text-xs text-gray-500">Kelola daftar mapel</small>
        </span>
        <i class="fa-solid fa-arrow-right text-xs text-gray-300 transition-colors group-hover:text-primary-600"></i>
    </a>
    <a class="group flex items-center gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-card transition-colors hover:border-primary-300 hover:bg-primary-50/40" href="<?= e(url('akun')) ?>">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700 transition-colors group-hover:bg-primary group-hover:text-white">
            <i class="fa-solid fa-user-shield text-sm"></i>
        </span>
        <span class="min-w-0 flex-1">
            <strong class="block truncate text-sm font-semibold text-primary-900">Manajemen Akun</strong>
            <small class="block truncate text-xs text-gray-500">Atur akses pengguna</small>
        </span>
        <i class="fa-solid fa-arrow-right text-xs text-gray-300 transition-colors group-hover:text-primary-600"></i>
    </a>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-7">
    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-4">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-user-plus text-xs text-gray-400"></i>
                <span>Siswa Terbaru</span>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('siswa')) ?>">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama</th>
                        <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($recentSiswa === []): ?>
                        <tr>
                            <td colspan="4" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-users text-xl"></i>
                                    Belum ada data siswa.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($recentSiswa as $siswa): ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($siswa['nama']) ?></td>
                            <td class="px-5 py-3.5 text-gray-500"><?= e($siswa['nis']) ?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= e($siswa['nama_kelas'] ?? '-') ?></span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="<?= e(url('siswa/' . $siswa['nis'] . '/edit')) ?>" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 transition-colors hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700" title="Edit" aria-label="Edit <?= e($siswa['nama']) ?>">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-3">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <span>Jadwal Terbaru</span>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('jadwal')) ?>">Lihat semua</a>
        </div>
        <ul class="divide-y divide-gray-100">
            <?php if ($recentJadwal === []): ?>
                <li class="px-5 py-12">
                    <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                        <i class="fa-solid fa-clock text-xl"></i>
                        Belum ada jadwal.
                    </div>
                </li>
            <?php endif; ?>
            <?php foreach ($recentJadwal as $jadwal): ?>
                <li class="flex items-center justify-between gap-4 px-5 py-3.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-primary-900"><?= e($jadwal['nama_mapel'] ?? '-') ?></p>
                        <p class="truncate text-xs text-gray-500"><?= e($jadwal['nama_guru'] ?? '-') ?></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($jadwal['nama_kelas'] ?? '-') ?></span>
                        <span class="text-xs text-gray-500">
                            <?= e($jadwal['hari'] ?? '-') ?> &middot;
                            <span class="tabular-nums"><?= e(substr((string) $jadwal['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $jadwal['jam_keluar'], 0, 5)) ?></span>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
