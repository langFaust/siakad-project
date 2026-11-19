<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Terjadi Kesalahan') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #1e1b4b, #312e81 55%, #4c1d95);
            font-family: system-ui, sans-serif;
            padding: 1.5rem;
        }
        .error-card {
            background: #fff;
            border-radius: 20px;
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            box-shadow: 0 30px 60px rgba(0, 0, 0, .25);
        }
        .error-code {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            background: linear-gradient(90deg, #7c3aed, #4f46e5);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .error-card h1 { font-size: 1.35rem; margin: 1rem 0 .5rem; }
        .error-card p { color: #64748b; margin-bottom: 1.75rem; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-code"><?= e((string) http_response_code()) ?></div>
        <h1><?= e($title ?? 'Terjadi Kesalahan') ?></h1>
        <p><?= e($detail ?? 'Permintaan Anda tidak dapat diproses.') ?></p>
        <a href="<?= e(url('dashboard')) ?>" class="btn btn-primary px-4">Kembali ke Dashboard</a>
    </div>
</body>
</html>
