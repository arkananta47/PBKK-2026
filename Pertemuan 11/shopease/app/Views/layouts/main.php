<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'ShopEase') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --navy: #172554;
            --background: #f8fafc;
            --text: #1e293b;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .navbar {
            min-height: 76px;
        }

        .navbar-brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .brand-name {
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .nav-link {
            color: #475569;
            font-weight: 600;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .hero {
            background: linear-gradient(120deg, var(--navy), var(--primary));
            color: white;
            padding: 85px 55px;
            border-radius: 22px;
        }

        .product-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            transition: .25s;
            background: white;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(15, 23, 42, .09);
        }

        .product-image {
            height: 190px;
            width: 100%;
            object-fit: cover;
            background: #e2e8f0;
        }

        .section-title {
            font-weight: 800;
            color: var(--navy);
        }

        footer {
            background: var(--navy);
            color: white;
            margin-top: 75px;
        }

        footer a {
            color: #cbd5e1;
            text-decoration: none;
        }

        footer a:hover {
            color: white;
        }

        .main-content {
            min-height: 55vh;
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/css/shopease.css') ?>">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <img src="<?= base_url('assets/—Pngtree—the online shop logo uses_6151588.png') ?>" alt="ShopEase Logo">
            <span class="brand-name">ShopEase.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/') ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/catalog') ?>">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/about') ?>">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/contact') ?>">Contact</a>
                </li>

                <?php if (session()->get('user_id')): ?>

                    <?php if (session()->get('user_role') === 'customer'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/cart') ?>">
                                <i class="bi bi-cart3"></i> My Cart
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/orders') ?>">My Orders</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/payment/history') ?>">Payments</a>
                        </li>
                    <?php endif; ?>

                    <?php if (session()->get('user_role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/admin/categories') ?>">
                                <i class="bi bi-speedometer2"></i> Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <span class="nav-link">
                            <i class="bi bi-person-circle"></i>
                            <?= esc(session()->get('user_name')) ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <form action="<?= base_url('/logout') ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4">
                                Logout
                            </button>
                        </form>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="btn btn-outline-primary rounded-pill px-4"
                            href="<?= base_url('/register') ?>">
                            Register
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-primary rounded-pill px-4"
                            href="<?= base_url('/login') ?>">
                            Sign In
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 main-content">
    <?= $this->renderSection('content') ?>
</main>

<footer class="py-5">
    <div class="container text-center">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
            <img src="<?= base_url('assets/shopease-logo.webp') ?>"
                alt="ShopEase Logo"
                style="width:42px;height:42px;object-fit:contain;">
            <h4 class="fw-bold mb-0">ShopEase.</h4>
        </div>

        <p class="text-white-50">
            Your Everyday Shopping Destination.
        </p>

        <div class="mb-3">
            <a href="<?= base_url('/') ?>" class="mx-2">Home</a>
            <a href="<?= base_url('/about') ?>" class="mx-2">About</a>
            <a href="<?= base_url('/contact') ?>" class="mx-2">Contact</a>
        </div>

        <small class="text-white-50">
            &copy; <?= date('Y') ?> ShopEase. All rights reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

