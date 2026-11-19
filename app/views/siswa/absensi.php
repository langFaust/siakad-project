<div class="page-head">
    <div>
        <h2>Absensi Saya</h2>
        <p>Riwayat kehadiran Anda pada setiap jadwal pelajaran.</p>
    </div>
</div>

<div class="row g-3 mb-1">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Hadir</div>
                <div class="value"><?= (int) ($rekap['Hadir'] ?? 0) ?></div>
            </div>
            <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Izin</div>
                <div class="value"><?= (int) ($rekap['Izin'] ?? 0) ?></div>
            </div>
            <div class="stat-icon amber"><i class="fa-solid fa-envelope-open-text"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Sakit</div>
                <div class="value"><?= (int) ($rekap['Sakit'] ?? 0) ?></div>
            </div>
            <div class="stat-icon blue"><i class="fa-solid fa-notes-medical"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div>
                <div class="label">Alpa</div>
                <div class="value"><?= (int) ($rekap['Alpa'] ?? 0) ?></div>
            </div>
            <div class="stat-icon pink"><i class="fa-solid fa-user-xmark"></i></div>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Tanggal</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-clipboard-check"></i>
                                Belum ada data absensi.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="text-nowrap"><?= e(format_date($item['tanggal'])) ?></td>
                        <td class="fw-semibold"><?= e($item['nama_mapel']) ?></td>
                        <td><?= e($item['nama_guru']) ?></td>
                        <td class="small text-nowrap">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td><span class="badge-soft <?= e(status_class((string) $item['status'])) ?>"><?= e($item['status']) ?></span></td>
                        <td class="small text-muted"><?= e($item['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
