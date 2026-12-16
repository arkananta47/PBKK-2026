<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'LaundryFlow') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; color: #1e293b; }
        .navbar { background: #0f172a; }
        .navbar-brand { font-weight: 800; letter-spacing: .4px; }
        .page-card { background: white; border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(15,23,42,.05); }
        .stat-card { border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(15,23,42,.05); }
        .stat-value { font-size: 28px; font-weight: 800; color: #0e7490; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid px-lg-4">
        <a class="navbar-brand" href="<?= site_url('dashboard') ?>">LaundryFlow</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('master/customers') ?>">Pelanggan</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('master/services') ?>">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= site_url('orders') ?>">Transaksi</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3 text-white">
                <div class="text-end">
                    <div class="small fw-semibold"><?= esc(session()->get('user_name')) ?></div>
                    <div class="text-info small"><?= esc(ucfirst(session()->get('user_role'))) ?></div>
                </div>
                <a href="<?= site_url('logout') ?>" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<main class="container-fluid px-lg-4 py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>
