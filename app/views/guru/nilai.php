<?php

$errors = flash('errors') ?? [];
?>
<div class="page-head">
    <div>
        <h2>Input Nilai</h2>
        <p>Pilih jadwal mengajar, lalu isi nilai tugas, UTS, dan UAS siswa.</p>
    </div>
    <a href="<?= e(url('guru/nilai/rekap')) ?>" class="btn btn-light border">
        <i class="fa-solid fa-table-list me-1"></i> Rekap Nilai
    </a>
</div>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= e(reset($errors)) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('guru/nilai')) ?>" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label" for="jadwal">Jadwal Mengajar</label>
                <select class="form-select" id="jadwal" name="jadwal" required>
                    <option value="">-- Pilih jadwal --</option>
                    <?php foreach ($jadwalOptions as $id => $label): ?>
                        <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="card">
        <div class="empty-state">
            <i class="fa-solid fa-pen-to-square"></i>
            Pilih jadwal mengajar terlebih dahulu untuk mulai menginput nilai.
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="fa-solid fa-book-open me-2 text-success"></i>
                <?= e($selectedJadwal['nama_mapel'] ?? '-') ?>
                &middot; <?= e($selectedJadwal['nama_kelas'] ?? '-') ?>
                &middot; <?= e($selectedJadwal['nama_semester'] ?? '-') ?>
                &middot; <?= e(($selectedJadwal['tahun_mulai'] ?? '') . '/' . ($selectedJadwal['tahun_selesai'] ?? '')) ?>
            </span>
            <span class="badge-soft green"><?= count($siswa) ?> siswa</span>
        </div>

        <form method="post" action="<?= e(url('guru/nilai/simpan')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width:130px;">Tugas</th>
                            <th style="width:130px;">UTS</th>
                            <th style="width:130px;">UAS</th>
                            <th style="width:90px;">Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($siswa === []): ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fa-solid fa-users"></i>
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
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><span class="badge-soft blue"><?= e($nis) ?></span></td>
                                <td class="fw-semibold"><?= e($murid['nama']) ?></td>
                                <td>
                                    <input
                                        type="number"
                                        class="form-control form-control-sm"
                                        name="nilai[<?= e($nis) ?>][tugas]"
                                        value="<?= $row !== null && $row['nilai_tugas'] !== null ? e((string) (float) $row['nilai_tugas']) : '' ?>"
                                        min="0" max="100" step="0.01"
                                        placeholder="0"
                                    >
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        class="form-control form-control-sm"
                                        name="nilai[<?= e($nis) ?>][uts]"
                                        value="<?= $row !== null && $row['nilai_uts'] !== null ? e((string) (float) $row['nilai_uts']) : '' ?>"
                                        min="0" max="100" step="0.01"
                                        placeholder="0"
                                    >
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        class="form-control form-control-sm"
                                        name="nilai[<?= e($nis) ?>][uas]"
                                        value="<?= $row !== null && $row['nilai_uas'] !== null ? e((string) (float) $row['nilai_uas']) : '' ?>"
                                        min="0" max="100" step="0.01"
                                        placeholder="0"
                                    >
                                </td>
                                <td>
                                    <?php if ($akhir === null): ?>
                                        <span class="text-muted">-</span>
                                    <?php else: ?>
                                        <span class="badge-soft <?= $akhir >= 75 ? 'green' : 'amber' ?>"><?= e((string) $akhir) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Nilai akhir = 30% tugas + 30% UTS + 40% UAS. Kosongkan jika belum ada nilai.</small>
                <button class="btn btn-primary px-4" type="submit">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Nilai
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>
