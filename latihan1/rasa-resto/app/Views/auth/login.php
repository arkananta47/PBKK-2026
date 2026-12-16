<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Rasa Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f6f3ee; min-height: 100vh; display: flex; align-items: center; }
        .login-card { max-width: 400px; width: 100%; border: 0; border-radius: 16px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
        .btn-brand { background: #b5412a; color: #fff; }
        .btn-brand:hover { background: #983520; color: #fff; }
    </style>
</head>
<body>
<div class="container d-flex justify-content-center px-3">
    <div class="card login-card p-4">
        <h3 class="text-center fw-bold mb-1">🍽️ Rasa Resto</h3>
        <p class="text-center text-muted mb-4">Login Admin</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success py-2"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?= esc(old('username')) ?>" autofocus required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-brand w-100">Masuk</button>
        </form>
    </div>
</div>
</body>
</html>