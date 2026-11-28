<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Jadwal Pelajaran</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola jadwal berdasarkan mata pelajaran, guru, dan kelas.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <form class="relative" method="get" action="<?= e(url('jadwal')) ?>">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="text" name="q" value="<?= e($q) ?>" aria-label="Cari jadwal" class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:w-64" placeholder="Cari mapel, guru, kelas...">
            <button class="sr-only" type="submit">Cari</button>
        </form>
        <a href="<?= e(url('jadwal/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Jadwal
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-clock text-xs text-gray-400"></i>
            <span>Daftar Jadwal</span>
        </div>
        <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= $paginator->total ?> data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="hidden w-16 px-5 py-3 font-semibold sm:table-cell">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Hari</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Guru</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Semester</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Tahun Ajaran</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Jam</th>
                    <th scope="col" class="w-28 px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="9" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-clock text-xl"></i>
                                <?= $q !== '' ? 'Jadwal dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data jadwal.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="hidden px-5 py-3.5 text-gray-500 sm:table-cell"><?= $paginator->from() + $index ?></td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= e($item['hari'] ?? '-') ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></td>
                        <td class="hidden px-5 py-3.5 text-gray-500 md:table-cell"><?= e($item['nama_guru'] ?? '-') ?></td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= e($item['nama_kelas'] ?? '-') ?></span>
                        </td>
                        <td class="hidden px-5 py-3.5 text-gray-500 lg:table-cell"><?= e($item['nama_semester'] ?? '-') ?></td>
                        <td class="hidden px-5 py-3.5 text-xs text-gray-500 lg:table-cell"><?= e(($item['tahun_mulai'] ?? '-') . '/' . ($item['tahun_selesai'] ?? '-')) ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-gray-500">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(url('jadwal/' . $item['id'] . '/edit')) ?>" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-500 transition-colors hover:border-primary-200 hover:bg-primary-50 hover:text-primary-700" title="Edit" aria-label="Edit jadwal">
                                    <i class="fa-solid fa-pen text-xs"></i>
                                </a>
                                <form method="post" action="<?= e(url('jadwal/' . $item['id'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus jadwal ini?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-red-200 bg-white text-red-500 transition-colors hover:bg-red-50 hover:text-red-600" title="Hapus" aria-label="Hapus jadwal">
                                        <i class="fa-solid fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_PATH . '/views/partials/pagination.php'; ?>
