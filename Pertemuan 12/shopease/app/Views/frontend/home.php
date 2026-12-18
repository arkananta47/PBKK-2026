<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="hero mb-5">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <span class="badge bg-light text-primary px-3 py-2 mb-3">
                Welcome to ShopEase
            </span>

            <h1 class="display-4 fw-bold">
                Discover Products That Match Your Lifestyle.
            </h1>

            <p class="lead mt-3 text-white-50">
                Find your favorite products with an easy,
                comfortable, and enjoyable shopping experience.
            </p>

            <a href="<?= base_url('/catalog') ?>"
                class="btn btn-light btn-lg rounded-pill px-4 mt-3">
                Explore Products <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="col-lg-5 text-center mt-4 mt-lg-0">
            <i class="bi bi-bag-heart display-1"></i>
            <h3 class="fw-bold mt-3">Shop Smart. Shop Easy.</h3>
        </div>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title">Shop by Category</h2>
            <p class="text-secondary mb-0">Explore our product categories.</p>
        </div>
    </div>

    <div class="row g-3">
        <?php foreach ($categories as $category): ?>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('/catalog?category=' . $category['id']) ?>"
                    class="text-decoration-none text-dark">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-grid display-5 text-primary"></i>
                            <h6 class="fw-bold mt-3 mb-0">
                                <?= esc($category['name']) ?>
                            </h6>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title">Featured Products</h2>
            <p class="text-secondary mb-0">Discover our latest products.</p>
        </div>

        <a href="<?= base_url('/catalog') ?>"
            class="text-primary text-decoration-none fw-semibold">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4">
        <?php foreach ($products as $product): ?>
            <div class="col-6 col-md-3">
                <div class="card product-card shadow-sm h-100">
                    <?php if (!empty($product['image'])): ?>
                        <img src="<?= base_url('uploads/products/' . $product['image']) ?>"
                            class="card-img-top product-image"
                            alt="<?= esc($product['name']) ?>">
                    <?php else: ?>
                        <div class="product-image d-flex align-items-center justify-content-center">
                            <i class="bi bi-image display-3 text-secondary"></i>
                        </div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h6 class="fw-bold">
                            <?= esc($product['name']) ?>
                        </h6>

                        <p class="text-primary fw-bold mb-2">
                            Rp <?= number_format($product['price'], 0, ',', '.') ?>
                        </p>

                        <p class="text-secondary small">
                            Stock: <?= esc($product['stock']) ?>
                        </p>

                        <a href="<?= base_url('/product/' . $product['slug']) ?>"
                            class="btn btn-outline-primary w-100">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-secondary">No products available yet.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="mb-5">
    <div class="text-center mb-4">
        <h2 class="section-title">Why Choose ShopEase?</h2>
        <p class="text-secondary">
            Making your shopping experience better.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-cart-check display-4 text-primary"></i>
                    <h5 class="fw-bold mt-3">Easy Shopping</h5>
                    <p class="text-secondary">
                        Simple and convenient shopping experience.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-shield-check display-4 text-primary"></i>
                    <h5 class="fw-bold mt-3">Secure Payment</h5>
                    <p class="text-secondary">
                        Convenient payment submission and verification.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-truck display-4 text-primary"></i>
                    <h5 class="fw-bold mt-3">Order Tracking</h5>
                    <p class="text-secondary">
                        Monitor your order and delivery status.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
