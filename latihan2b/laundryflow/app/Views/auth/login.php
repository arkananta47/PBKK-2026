<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LaundryFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; background: linear-gradient(135deg, #0f172a, #155e75); }
        .login-card { width: 100%; max-width: 420px; border: 0; border-radius: 18px; }
        .brand { color: #0e7490; font-weight: 800; letter-spacing: .5px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card login-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="brand mb-1">LaundryFlow</h2>
                <p class="text-secondary">Sistem Manajemen Laundry</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg" value="<?= old('email') ?>" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn btn-info btn-lg w-100 text-white fw-semibold">Masuk</button>
            </form>

            <p class="text-center text-secondary small mt-4 mb-0">LaundryFlow &copy; <?= date('Y') ?></p>
        </div>
    </div>
</body>
</html>
