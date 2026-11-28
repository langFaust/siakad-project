<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Penilaian</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Rekap Nilai</h1>
        <p class="mt-1 text-sm text-gray-500">Rekap nilai seluruh siswa pada kelas dan mata pelajaran yang Anda ajar.</p>
    </div>
    <div>
        <a href="<?= e(url('guru/nilai')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-pen-to-square text-xs"></i> Input Nilai
        </a>
    </div>
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2 lg:max-w-2xl">
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Total Nilai</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= count($items) ?></p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                <i class="fa-solid fa-table-list text-sm"></i>
            </span>
        </div>
    </div>
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Rata-rata Akhir</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= $rataRata === null ? '-' : e((string) $rataRata) ?></p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                <i class="fa-solid fa-chart-line text-sm"></i>
            </span>
        </div>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-table-list text-xs text-gray-400"></i>
            <span>Rekap Penilaian</span>
        </div>
        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= count($items) ?> baris</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1080px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                    <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Nama Siswa</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Semester</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tahun</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Tugas</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">UTS</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">UAS</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Akhir</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Predikat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="12" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-table-list text-xl"></i>
                                Belum ada nilai yang diinput.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $akhir = nilai_akhir($item['nilai_tugas'], $item['nilai_uts'], $item['nilai_uas']); ?>
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center rounded-md bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-700"><?= e($item['nama_kelas'] ?? '-') ?></span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['nis']) ?></td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_mapel']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_semester']) ?></td>
                        <td class="px-5 py-3.5 text-xs text-gray-500"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_tugas'] === null ? '-' : e((string) (float) $item['nilai_tugas']) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_uts'] === null ? '-' : e((string) (float) $item['nilai_uts']) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_uas'] === null ? '-' : e((string) (float) $item['nilai_uas']) ?></td>
                        <td class="px-5 py-3.5 text-center">
                            <?php if ($akhir === null): ?>
                                <span class="text-gray-400">-</span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset <?= $akhir >= 75 ? 'bg-emerald-50 text-emerald-700 ring-emerald-100' : 'bg-amber-50 text-amber-700 ring-amber-100' ?>"><?= e((string) $akhir) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-center text-xs font-semibold text-primary-900"><?= e(predikat($akhir)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
