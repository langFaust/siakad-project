<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Jadwal Mengajar</h1>
        <p class="mt-1 text-sm text-gray-500">Daftar jadwal pelajaran yang Anda ampu.</p>
    </div>
    <div>
        <a href="<?= e(url('guru/absensi')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-clipboard-user text-xs"></i> Isi Absensi
        </a>
    </div>
</div>

<div class="mb-5 flex flex-wrap gap-2" role="tablist" aria-label="Pilih hari" data-day-tabs>
    <?php foreach ($days as $day): ?>
        <?php $isActive = $day === $selectedHari; ?>
        <a href="<?= e(url('guru/jadwal?hari=' . urlencode($day))) ?>"
           role="tab"
           aria-selected="<?= $isActive ? 'true' : 'false' ?>"
           data-day-tab="<?= e($day) ?>"
           class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition-colors <?= $isActive
               ? 'border-primary bg-primary text-white'
               : 'border-gray-200 bg-white text-gray-600 hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700' ?>">
            <span><?= e($day) ?></span>
            <span data-day-badge class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[11px] font-semibold <?= $isActive
                ? 'bg-white/20 text-white'
                : 'bg-gray-100 text-gray-600' ?>"><?= count($groupedItems[$day] ?? []) ?></span>
        </a>
    <?php endforeach; ?>
</div>

<?php foreach ($days as $day): ?>
    <?php $dayItems = $groupedItems[$day] ?? []; ?>
    <div data-day-panel="<?= e($day) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card <?= $day === $selectedHari ? '' : 'hidden' ?>">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <span>Jadwal Hari <?= e($day) ?></span>
            </div>
            <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= count($dayItems) ?> jadwal</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[780px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="w-16 px-5 py-3 font-semibold">No</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Tingkat</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Semester</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Tahun Ajaran</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Jam</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Siswa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($dayItems === []): ?>
                        <tr>
                            <td colspan="8" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-clock text-xl"></i>
                                    Tidak ada jadwal mengajar pada hari <?= e($day) ?>.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($dayItems as $index => $item): ?>
                        <tr class="transition-colors hover:bg-gray-50/70">
                            <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                            <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($item['nama_kelas'] ?? '-') ?></span>
                            </td>
                            <td class="px-5 py-3.5 text-gray-500"><?= e($item['tingkat'] ?? '-') ?></td>
                            <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_semester'] ?? '-') ?></td>
                            <td class="px-5 py-3.5 text-xs text-gray-500"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-gray-500">
                                <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700 ring-1 ring-inset ring-amber-100"><?= (int) ($item['jumlah_siswa'] ?? 0) ?> siswa</span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>
