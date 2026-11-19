<?php

$errors = flash('errors') ?? [];
$statuses = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
?>
<div class="page-head">
    <div>
        <h2>Absensi Siswa</h2>
        <p>Pilih jadwal dan tanggal, lalu tandai kehadiran siswa.</p>
    </div>
</div>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= e(reset($errors)) ?></div>
<?php endif; ?>

<div class="card mb-3">
    <div class="card-body p-3">
        <form method="get" action="<?= e(url('guru/absensi')) ?>" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label" for="jadwal">Jadwal Mengajar</label>
                <select class="form-select" id="jadwal" name="jadwal" required>
                    <option value="">-- Pilih jadwal --</option>
                    <?php foreach ($jadwalOptions as $id => $label): ?>
                        <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="tanggal">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= e($tanggal) ?>" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="card">
        <div class="empty-state">
            <i class="fa-solid fa-clipboard-user"></i>
            Pilih jadwal dan tanggal terlebih dahulu untuk mengisi absensi.
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="fa-solid fa-clipboard-user me-2 text-success"></i>
                <?= e($selectedJadwal['nama_mapel'] ?? '-') ?>
                &middot; <?= e($selectedJadwal['nama_kelas'] ?? '-') ?>
                &middot; <?= e(format_date($tanggal)) ?>
            </span>
            <span class="badge-soft green"><?= count($siswa) ?> siswa</span>
        </div>

        <form method="post" action="<?= e(url('guru/absensi/simpan')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">
            <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th style="width:140px;">Status</th>
                            <th style="width:220px;">Keterangan</th>
                            <th class="text-center">Rekap (H/I/S/A)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($siswa === []): ?>
                            <tr>
                                <td colspan="6">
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
                            $row = $absensiMap[$nis] ?? null;
                            $status = $row['status'] ?? 'Hadir';
                            $rekapSiswa = $rekap[$nis] ?? [];
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><span class="badge-soft blue"><?= e($nis) ?></span></td>
                                <td class="fw-semibold"><?= e($murid['nama']) ?></td>
                                <td>
                                    <select class="form-select form-select-sm" name="status[<?= e($nis) ?>]">
                                        <?php foreach ($statuses as $option): ?>
                                            <option value="<?= e($option) ?>" <?= selected_if($status, $option) ?>><?= e($option) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <input
                                        type="text"
                                        class="form-control form-control-sm"
                                        name="keterangan[<?= e($nis) ?>]"
                                        value="<?= e($row['keterangan'] ?? '') ?>"
                                        maxlength="255"
                                        placeholder="Opsional"
                                    >
                                </td>
                                <td class="text-center small text-nowrap">
                                    <span class="badge-soft green"><?= (int) ($rekapSiswa['Hadir'] ?? 0) ?></span>
                                    <span class="badge-soft amber"><?= (int) ($rekapSiswa['Izin'] ?? 0) ?></span>
                                    <span class="badge-soft blue"><?= (int) ($rekapSiswa['Sakit'] ?? 0) ?></span>
                                    <span class="badge-soft red"><?= (int) ($rekapSiswa['Alpa'] ?? 0) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <small class="text-muted">Rekap: H = Hadir, I = Izin, S = Sakit, A = Alpa.</small>
                <button class="btn btn-primary px-4" type="submit">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Absensi
                </button>
            </div>
        </form>
    </div>
<?php endif; ?>
