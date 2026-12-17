<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <a href="<?= base_url('/catalog') ?>" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Back to Catalog
    </a>
</div>

<div class="card border-0 shadow-sm mb-5">
    <div class="row g-0">
        <div class="col-md-6">
            <?php if (!empty($product['image'])): ?>
                <img
                    src="<?= base_url('uploads/products/' . $product['image']) ?>"
                    class="img-fluid w-100 h-100 rounded-start"
                    style="object-fit: contain; min-height: 350px; max-height: 500px;"
                    alt="<?= esc($product['name']) ?>"
                >
            <?php else: ?>
                <div
                    class="d-flex align-items-center justify-content-center bg-light"
                    style="min-height: 350px;"
                >
                    <i class="bi bi-image display-1 text-secondary"></i>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <div class="card-body p-4 p-lg-5">
                <span class="badge bg-primary mb-3">
                    <?= esc($product['category_name']) ?>
                </span>

                <h1 class="fw-bold mb-3"><?= esc($product['name']) ?></h1>

                <h3 class="text-primary fw-bold mb-4">
                    Rp <?= number_format((float) $product['price'], 0, ',', '.') ?>
                </h3>

                <hr>

                <h6 class="fw-bold">Product Description</h6>
                <p class="text-secondary">
                    <?= !empty($product['description']) ? nl2br(esc($product['description'])) : 'No description available.' ?>
                </p>

                <div class="d-flex align-items-center gap-2 mt-4">
                    <i class="bi bi-box-seam text-primary"></i>
                    <span class="fw-semibold">Available Stock:</span>
                    <span><?= esc($product['stock']) ?> units</span>
                </div>

                <div class="mt-4">
                    <?php if ((int) $product['stock'] > 0): ?>
                        <form action="<?= base_url('/cart/add') ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="product_id" value="<?= esc($product['id']) ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-primary btn-lg w-100" type="submit">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            Out of Stock
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

