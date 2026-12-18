<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-white rounded-4 shadow-sm p-4 p-md-5">
    <span class="badge bg-primary-subtle text-primary mb-3">
        About Us
    </span>

    <h1 class="fw-bold display-5">About ShopEase</h1>

    <p class="lead text-secondary mt-4">
        ShopEase is an online shopping platform designed to
        provide customers with a simple, convenient, and
        enjoyable shopping experience.
    </p>

    <p>
        Through ShopEase, customers can explore various
        product categories, view product details, add products
        to their shopping carts, and complete their purchases.
    </p>

    <p>
        Our platform also provides payment verification and
        shipment tracking features, allowing customers to
        monitor their orders from checkout until delivery.
    </p>

    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="bg-light rounded-4 p-4 h-100">
                <i class="bi bi-bullseye text-primary display-5"></i>
                <h4 class="fw-bold mt-3">Our Mission</h4>
                <p class="text-secondary mb-0">
                    To provide an accessible and user-friendly
                    online shopping experience.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="bg-light rounded-4 p-4 h-100">
                <i class="bi bi-eye text-primary display-5"></i>
                <h4 class="fw-bold mt-3">Our Vision</h4>
                <p class="text-secondary mb-0">
                    To become a reliable shopping platform
                    that makes everyday shopping easier.
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
