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
            --dark: #172554;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
            font-family: Arial, sans-serif;
        }

        .navbar-brand {
            font-size: 25px;
            font-weight: 800;
            color: var(--primary) !important;
        }

        .nav-link {
            font-weight: 500;
        }

        .nav-link:hover {
            color: var(--primary);
        }

        .hero {
            background: linear-gradient(120deg, #172554, #2563eb);
            color: white;
            padding: 85px 55px;
            border-radius: 20px;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            height: 190px;
            object-fit: cover;
            background: #e2e8f0;
        }

        .section-title {
            font-weight: 800;
        }

        footer {
            background: #111827;
            color: white;
            margin-top: 70px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            ShopEase.
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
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
                            <a class="nav-link" href="<?= base_url('/cart') ?>">My Cart</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/orders') ?>">My Orders</a>
                        <a class="nav-link" href="<?= base_url('/payment/history') ?>">Payment History</a>
                        </li>
                    <?php endif; ?>
                    <?php if (session()->get('user_role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('/admin/categories') ?>">
                                Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <span class="nav-link">
                            Hello, <?= esc(session()->get('user_name')) ?>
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

<main class="container py-4">
    <?= $this->renderSection('content') ?>
</main>

<footer class="py-5">
    <div class="container text-center">
        <h4 class="fw-bold">ShopEase.</h4>

        <p class="text-white-50">
            Your Everyday Shopping Destination.
        </p>

        <div class="mb-3">
            <a href="<?= base_url('/') ?>" class="text-white text-decoration-none mx-2">Home</a>
            <a href="<?= base_url('/about') ?>" class="text-white text-decoration-none mx-2">About</a>
            <a href="<?= base_url('/contact') ?>" class="text-white text-decoration-none mx-2">Contact</a>
        </div>

        <small class="text-white-50">
            © <?= date('Y') ?> ShopEase. All rights reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>



