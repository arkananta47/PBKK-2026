<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Rasa Resto') ?> | Rasa Resto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f6f3ee; }
        .navbar { background: #b5412a; }
        .stat-card { border: 0; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .menu-thumb { width: 64px; height: 64px; object-fit: cover; border-radius: 10px; }
        .menu-thumb-empty { width: 64px; height: 64px; border-radius: 10px; background: #e5e0d8;
            display: flex; align-items: center; justify-content: center; font-size: 11px; color: #777; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>">🍽️ Rasa Resto</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('menu') ?>">Menu</a></li>
            </ul>
            <span class="navbar-text text-white me-3">Halo, <?= esc(session()->get('name')) ?></span>
            <form action="<?= base_url('logout') ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-light" type="submit">Logout</button>
            </form>
        </div>
    </div>
</nav>

<main class="container pb-5">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>