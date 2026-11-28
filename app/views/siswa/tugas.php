<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Tugas</h1>
    <p class="mt-1 text-sm text-gray-500">Daftar tugas untuk kelas <?= e($siswa['nama_kelas'] ?? '-') ?>.</p>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-file-lines text-xs text-gray-400"></i>
            <span>Daftar Tugas</span>
        </div>
        <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-0.5 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-100"><?= count($items) ?> tugas</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[880px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tugas</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Guru</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Diberikan</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tenggat</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-file-lines text-xl"></i>
                                Belum ada tugas untuk kelas ini.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $lewat = strtotime((string) $item['tenggat']) < strtotime(date('Y-m-d')); ?>
                    <tr class="transition-colors hover:bg-gray-50/70">
                        <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-primary-900"><?= e($item['judul']) ?></p>
                            <?php if (!empty($item['deskripsi'])): ?>
                                <p class="mt-0.5 max-w-[280px] text-xs text-gray-500"><?= e($item['deskripsi']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_mapel']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_guru']) ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500"><?= e(format_date($item['tanggal_diberikan'])) ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500"><?= e(format_date($item['tenggat'])) ?></td>
                        <td class="px-5 py-3.5">
                            <?php if ($lewat): ?>
                                <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-100">Lewat</span>
                            <?php else: ?>
                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-100">Aktif</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
