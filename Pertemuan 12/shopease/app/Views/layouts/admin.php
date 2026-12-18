<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase Admin') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #172554;
            --sidebar-text: #cbd5e1;
            --background: #f1f5f9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: #1e293b;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .admin-shell {
            display: grid;
            grid-template-columns: 255px minmax(0, 1fr);
            min-height: 100vh;
        }

        .admin-sidebar {
            background: var(--navy);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
            text-decoration: none;
            color: white;
        }

        .admin-brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .admin-brand strong {
            font-size: 21px;
            letter-spacing: -.5px;
        }

        .sidebar-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin: 28px 12px 12px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 9px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-nav a i {
            font-size: 18px;
        }

        .sidebar-nav a:hover {
            background: rgba(255,255,255,.09);
            color: white;
        }

        .sidebar-nav a.active {
            background: var(--primary);
            color: white;
            box-shadow: 0 5px 14px rgba(37,99,235,.25);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 10px;
            border-top: 1px solid rgba(255,255,255,.12);
            margin-bottom: 12px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
            font-size: 18px;
        }

        .profile-info {
            min-width: 0;
        }

        .profile-info strong {
            display: block;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .profile-info small {
            color: #94a3b8;
            font-size: 11px;
        }

        .sidebar-logout {
            width: 100%;
            border: 1px solid rgba(255,255,255,.2);
            background: transparent;
            color: #fca5a5;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            transition: .2s;
        }

        .sidebar-logout:hover {
            background: rgba(239,68,68,.15);
            color: #fff;
        }

        .admin-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: white;
            padding: 19px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-topbar h5 {
            margin: 0;
            font-weight: 700;
            color: var(--navy);
        }

        .admin-topbar small {
            color: #64748b;
        }

        .admin-content {
            padding: 30px 32px;
            flex: 1;
        }

        .admin-content .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15,23,42,.035);
        }

        .admin-content .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .admin-content .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .admin-footer {
            padding: 18px 32px;
            color: #94a3b8;
            font-size: 12px;
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        @media (max-width: 768px) {
            .admin-shell {
                grid-template-columns: 1fr;
            }

            .admin-sidebar {
                padding: 18px;
            }

            .admin-brand {
                padding-bottom: 16px;
            }

            .sidebar-label {
                margin-top: 18px;
            }

            .sidebar-nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sidebar-nav a {
                font-size: 13px;
                padding: 11px;
            }

            .sidebar-bottom {
                margin-top: 18px;
                padding-top: 0;
            }

            .admin-profile {
                padding-top: 14px;
            }

            .admin-topbar {
                padding: 16px 20px;
            }

            .admin-content {
                padding: 20px 15px;
            }

            .admin-footer {
                padding: 16px 20px;
            }
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>

<body>

<div class="admin-shell">

    <aside class="admin-sidebar">

        <a href="<?= base_url('/admin/categories') ?>" class="admin-brand">
            <img src="<?= base_url('assets/—Pngtree—the online shop logo uses_6151588.png') ?>" alt="ShopEase Logo">
            <strong>ShopEase</strong>
        </a>

        <div class="sidebar-label">Main Menu</div>

        <nav class="sidebar-nav">
            <a href="<?= base_url('/admin/categories') ?>">
                <i class="bi bi-grid"></i>
                Categories
            </a>

            <a href="<?= base_url('/admin/products') ?>">
                <i class="bi bi-box-seam"></i>
                Products
            </a>

            <a href="<?= base_url('/admin/payments') ?>">
                <i class="bi bi-credit-card"></i>
                Payments
            </a>

            <a href="<?= base_url('/admin/shipments') ?>">
                <i class="bi bi-truck"></i>
                Shipments
            </a>
        </nav>

        <div class="sidebar-bottom">

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="profile-info">
                    <strong><?= esc(session()->get('user_name')) ?></strong>
                    <small>Administrator</small>
                </div>
            </div>

            <form action="<?= base_url('/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="sidebar-logout">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <div class="admin-main">

        <header class="admin-topbar">
            <div>
                <h5>Administration</h5>
                <small>Manage your ShopEase store</small>
            </div>

            <span class="badge rounded-pill text-bg-primary px-3 py-2">
                <i class="bi bi-shield-check me-1"></i>
                Admin
            </span>
        </header>

        <main class="admin-content">

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>

        </main>

        <footer class="admin-footer">
            &copy; <?= date('Y') ?> ShopEase. All rights reserved.
        </footer>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

