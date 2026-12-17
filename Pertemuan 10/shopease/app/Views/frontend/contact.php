<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="bg-white rounded-4 shadow-sm p-4 p-md-5">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary mb-3">
            Get in Touch
        </span>

        <h1 class="fw-bold display-5">Contact Us</h1>

        <p class="text-secondary">
            Have questions about ShopEase? We are here to help.
        </p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="bg-light rounded-4 p-4 text-center h-100">
                <i class="bi bi-envelope display-4 text-primary"></i>
                <h5 class="fw-bold mt-3">Email</h5>
                <p class="text-secondary mb-0">
                    support@shopease.com
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-light rounded-4 p-4 text-center h-100">
                <i class="bi bi-telephone display-4 text-primary"></i>
                <h5 class="fw-bold mt-3">Phone</h5>
                <p class="text-secondary mb-0">
                    Customer Support
                </p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bg-light rounded-4 p-4 text-center h-100">
                <i class="bi bi-clock display-4 text-primary"></i>
                <h5 class="fw-bold mt-3">Operating Hours</h5>
                <p class="text-secondary mb-0">
                    Monday - Friday
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
