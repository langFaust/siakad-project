<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
$initial = strtoupper(substr((string) ($siswa['nama'] ?? 'S'), 0, 1));

$stats = [
    ['label' => 'Tugas', 'value' => (int) $totalTugas, 'icon' => 'fa-file-lines'],
    ['label' => 'Rata-rata Nilai', 'value' => $rataRata === null ? '-' : (string) $rataRata, 'icon' => 'fa-star'],
    ['label' => 'Hadir', 'value' => (int) ($rekap['Hadir'] ?? 0), 'icon' => 'fa-clipboard-check'],
    ['label' => 'Alpa', 'value' => (int) ($rekap['Alpa'] ?? 0), 'icon' => 'fa-user-xmark'],
];
?>
<section class="rounded-xl bg-primary px-6 py-6 text-white sm:px-8 sm:py-8">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-2xl">
            <span class="text-[11px] font-semibold uppercase tracking-[0.18em] text-white/50">Portal Siswa</span>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight sm:text-3xl"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Siswa') ?>!</h1>
            <p class="mt-2 text-sm leading-relaxed text-white/65">
                <?= e($siswa['nama_kelas'] ?? '-') ?> &middot; <?= e($siswa['nama_jurusan'] ?? '-') ?>.
                Pantau jadwal, tugas, nilai, dan kehadiran Anda di sini.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="<?= e(url('siswa/jadwal')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-primary-900 transition-colors hover:bg-gray-100">
                <i class="fa-solid fa-clock text-xs"></i> Lihat Jadwal
            </a>
            <a href="<?= e(url('siswa/nilai')) ?>" class="inline-flex items-center justify-center gap-2 rounded-lg border border-white/25 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-white/10">
                <i class="fa-solid fa-star text-xs"></i> Nilai Saya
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
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= e($stat['value']) ?></p>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                    <i class="fa-solid <?= e($stat['icon']) ?> text-sm"></i>
                </span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-5">
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-2">
        <div class="flex items-center gap-2 border-b border-gray-200 px-5 py-4 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-id-card text-xs text-gray-400"></i>
            <span>Data Saya</span>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-5">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-100 text-base font-semibold text-primary-700"><?= e($initial) ?></span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-primary-900"><?= e($siswa['nama']) ?></p>
                    <p class="truncate text-xs text-gray-500"><?= e($siswa['nama_kelas'] ?? '-') ?> &middot; <?= e($siswa['nama_jurusan'] ?? '-') ?></p>
                </div>
            </div>
            <dl class="divide-y divide-gray-100 text-sm">
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">NIS</dt>
                    <dd class="font-medium text-primary-900"><?= e($siswa['nis']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">NISN</dt>
                    <dd class="font-medium text-primary-900"><?= e($siswa['nisn']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">Kelas</dt>
                    <dd class="font-medium text-primary-900"><?= e($siswa['nama_kelas'] ?? '-') ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">Jurusan</dt>
                    <dd class="text-right font-medium text-primary-900"><?= e($siswa['nama_jurusan'] ?? '-') ?></dd>
                </div>
            </dl>
        </div>
    </div>

    <?php
    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    $jadwalByDay = array_fill_keys($days, []);
    foreach ($jadwal as $item) {
        $h = (string) ($item['hari'] ?? '');
        if (isset($jadwalByDay[$h])) {
            $jadwalByDay[$h][] = $item;
        }
    }
    $activeDay = 'Senin';
    ?>
    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card lg:col-span-3">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-3.5">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <span>Jadwal Kelas</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex flex-wrap items-center gap-1" role="tablist" aria-label="Pilih hari" data-day-tabs data-no-url-sync>
                    <?php foreach ($days as $day): ?>
                        <?php $isActive = $day === $activeDay; ?>
                        <button type="button"
                                role="tab"
                                aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                                data-day-tab="<?= e($day) ?>"
                                class="rounded-md border px-2.5 py-1 text-xs font-medium transition-colors <?= $isActive
                                    ? 'border-primary bg-primary text-white'
                                    : 'border-gray-200 bg-white text-gray-600 hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700' ?>">
                            <?= e($day) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('siswa/jadwal')) ?>">Lihat semua</a>
            </div>
        </div>
        <?php foreach ($days as $day): ?>
            <?php $dayItems = $jadwalByDay[$day] ?? []; ?>
            <div data-day-panel="<?= e($day) ?>" class="overflow-x-auto <?= $day === $activeDay ? '' : 'hidden' ?>">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Mapel</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Guru</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Jam</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if ($dayItems === []): ?>
                            <tr>
                                <td colspan="3" class="px-5 py-12">
                                    <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                        <i class="fa-solid fa-clock text-xl"></i>
                                        Tidak ada jadwal pada hari <?= e($day) ?>.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($dayItems as $item): ?>
                            <tr class="transition-colors hover:bg-gray-50/70">
                                <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['nama_guru'] ?? '-') ?></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-gray-500">
                                    <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="mt-4">
    <div class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-file-lines text-xs text-gray-400"></i>
                <span>Tugas Terbaru</span>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors hover:text-primary-900" href="<?= e(url('siswa/tugas')) ?>">Lihat semua</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">Tugas</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Mapel</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Tenggat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($tugas === []): ?>
                        <tr>
                            <td colspan="3" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-file-lines text-xl"></i>
                                    Belum ada tugas.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach ($tugas as $item): ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['judul']) ?></td>
                            <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['nama_mapel']) ?></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500"><?= e(format_date($item['tenggat'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
