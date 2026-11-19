<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$message = flash('error');
$role = $role ?? 'admin';
$action = $action ?? 'login';
$demo = $demo ?? ['email' => 'admin@siakad.test', 'password' => 'admin123'];

$roleMeta = [
    'admin' => ['label' => 'Admin', 'icon' => 'fa-user-shield', 'class' => 'text-primary'],
    'guru'  => ['label' => 'Guru', 'icon' => 'fa-chalkboard-user', 'class' => 'text-success'],
    'siswa' => ['label' => 'Siswa', 'icon' => 'fa-user-graduate', 'class' => 'text-warning'],
];
?>
<?php if ($message): ?>
    <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-2"></i><?= e($message) ?></div>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger">
        <i class="fa-solid fa-circle-exclamation me-2"></i>
        <?= e(reset($errors)) ?>
    </div>
<?php endif; ?>

<div class="d-flex gap-2 mb-4">
    <?php foreach ($roleMeta as $key => $meta): ?>
        <a
            href="<?= e(url(role_login_path($key))) ?>"
            class="btn btn-sm flex-fill <?= $role === $key ? 'btn-primary' : 'btn-light border' ?>"
        >
            <i class="fa-solid <?= e($meta['icon']) ?> me-1"></i><?= e($meta['label']) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="text-center mb-4">
    <span class="badge-soft <?= $role === 'guru' ? 'green' : ($role === 'siswa' ? 'amber' : 'blue') ?>">
        <i class="fa-solid <?= e($roleMeta[$role]['icon']) ?> me-1"></i>
        Login <?= e(role_label($role)) ?>
    </span>
</div>

<form method="post" action="<?= e(url($action)) ?>" class="auth-form">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input
                type="email"
                class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                id="email"
                name="email"
                value="<?= e($old['email'] ?? '') ?>"
                placeholder="<?= e($demo['email']) ?>"
                autocomplete="email"
                required
                autofocus
            >
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input
                type="password"
                class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                id="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                required
            >
        </div>
    </div>

    <button class="btn btn-primary w-100 py-2" type="submit">
        <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk sebagai <?= e(role_label($role)) ?>
    </button>
</form>

<div class="auth-hint">
    <strong>Akun demo <?= e(role_label($role)) ?></strong>
    <span>Email: <?= e($demo['email']) ?></span>
    <span>Password: <?= e($demo['password']) ?></span>
</div>
