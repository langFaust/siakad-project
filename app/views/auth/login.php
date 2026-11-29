<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$old = is_array($old) ? $old : [];
$action = $action ?? 'login';

$demoAccounts = $demos ?? [
    'admin' => ['identifier' => 'admin@siakad.test', 'password' => 'admin123'],
    'guru'  => ['identifier' => '19850101', 'password' => 'guru123'],
    'siswa' => ['identifier' => '2024001', 'password' => 'siswa123'],
];

$inputBase = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-1';
?>
<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span>
            <?php $errorList = array_values($errors); ?>
            <?= e((string) $errorList[0]) ?>
        </span>
    </div>
<?php endif; ?>

<div class="mb-6 text-center">
    <span class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Masuk ke akun</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Selamat datang kembali</h1>
    <p class="mt-1 text-sm text-gray-500">Admin masuk dengan email, guru dengan 8 angka pertama NIP, dan siswa dengan NIS. Sistem akan mengarahkan ke halaman sesuai peran akun.</p>
</div>

<form method="post" action="<?= e(url($action)) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-primary-900" for="identifier">Email / NIP / NIS</label>
        <div class="relative">
            <i class="fa-solid fa-user pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input
                type="text"
                class="<?= $inputBase ?> <?= isset($errors['identifier']) ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-primary focus:ring-primary' ?> pl-9"
                id="identifier"
                name="identifier"
                value="<?= e($old['identifier'] ?? '') ?>"
                placeholder="Email admin, 8 angka pertama NIP guru, atau NIS siswa"
                autocomplete="username"
                required
                autofocus
            >
        </div>
        <?= field_error($errors, 'identifier') ?>
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-primary-900" for="password">Password</label>
        <div class="relative">
            <i class="fa-solid fa-lock pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input
                type="password"
                class="<?= $inputBase ?> <?= isset($errors['password']) ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-primary focus:ring-primary' ?> pl-9 pr-10"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
            <button class="absolute right-1.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md text-gray-400 transition-colors hover:bg-gray-100 hover:text-primary-700" type="button" data-toggle-password aria-label="Tampilkan password">
                <i class="fa-solid fa-eye text-xs"></i>
            </button>
        </div>
        <?= field_error($errors, 'password') ?>
    </div>

    <button class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
        <i class="fa-solid fa-right-to-bracket text-xs"></i>
        <span>Masuk</span>
    </button>
</form>

<details class="mt-6 rounded-lg border border-gray-200 bg-gray-50/60">
    <summary class="flex cursor-pointer list-none items-center gap-2 px-4 py-3 text-sm font-medium text-primary-900 marker:content-none">
        <i class="fa-solid fa-circle-info text-xs text-gray-400"></i>
        <span class="flex-1">Lihat akun demo</span>
        <i class="fa-solid fa-chevron-down text-[10px] text-gray-400"></i>
    </summary>
    <div class="divide-y divide-gray-200 border-t border-gray-200 px-4 text-xs">
        <?php foreach ($demoAccounts as $label => $demo): ?>
            <?php $roleLabel = ucfirst((string) $label); ?>
            <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between">
                <span class="text-gray-500"><strong class="font-semibold text-primary-900"><?= e($roleLabel) ?></strong> &middot; <code class="text-gray-600"><?= e($demo['identifier']) ?></code></span>
                <code class="font-medium text-gray-600"><?= e($demo['password']) ?></code>
            </div>
        <?php endforeach; ?>
    </div>
</details>

<script>
(function () {
    var toggle = document.querySelector('[data-toggle-password]');
    var password = document.getElementById('password');

    if (toggle && password) {
        toggle.addEventListener('click', function () {
            var showing = password.getAttribute('type') === 'text';
            password.setAttribute('type', showing ? 'password' : 'text');
            toggle.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
            toggle.innerHTML = '<i class="fa-solid ' + (showing ? 'fa-eye' : 'fa-eye-slash') + ' text-xs"></i>';
        });
    }
})();
</script>
