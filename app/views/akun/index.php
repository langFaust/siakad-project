<?php

$roleBadge = static function (string $role): string {
    return match ($role) {
        'guru'  => 'green',
        'siswa' => 'amber',
        default => 'blue',
    };
};
?>
<div class="page-head">
    <div>
        <h2>Manajemen Akun</h2>
        <p>Kelola akun login admin, guru, dan siswa beserta relasinya.</p>
    </div>
    <div class="d-flex gap-2">
        <form class="search-form" method="get" action="<?= e(url('akun')) ?>">
            <div class="input-group">
                <input type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nama / email / role...">
                <button class="btn btn-light border" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </div>
        </form>
        <a href="<?= e(url('akun/create')) ?>" class="btn btn-primary text-nowrap">
            <i class="fa-solid fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width:60px;">No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Terhubung ke</th>
                    <th>Dibuat</th>
                    <th class="text-end" style="width:120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fa-solid fa-user-shield"></i>
                                Akun tidak ditemukan.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $isSelf = (int) $item['id'] === (int) (auth_user()['id'] ?? 0); ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td class="fw-semibold">
                            <?= e($item['name']) ?>
                            <?php if ($isSelf): ?><span class="badge-soft blue ms-1">Anda</span><?php endif; ?>
                        </td>
                        <td><?= e($item['email']) ?></td>
                        <td><span class="badge-soft <?= e($roleBadge((string) $item['role'])) ?>"><?= e(role_label((string) $item['role'])) ?></span></td>
                        <td class="small">
                            <?php if (($item['role'] ?? '') === 'guru'): ?>
                                <?= e($item['nama_guru'] ?? '-') ?> <span class="text-muted">(<?= e($item['kode_guru'] ?? '-') ?>)</span>
                            <?php elseif (($item['role'] ?? '') === 'siswa'): ?>
                                <?= e($item['nama_siswa'] ?? '-') ?> <span class="text-muted">(<?= e($item['nis'] ?? '-') ?>)</span>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= e(format_date($item['created_at'] ?? null)) ?></td>
                        <td class="text-end">
                            <a href="<?= e(url('akun/' . $item['id'] . '/edit')) ?>" class="btn btn-soft btn-icon btn-sm" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <?php if (!$isSelf): ?>
                                <form method="post" action="<?= e(url('akun/' . $item['id'] . '/delete')) ?>" class="d-inline" data-confirm="Hapus akun <?= e($item['email']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-icon btn-sm" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
