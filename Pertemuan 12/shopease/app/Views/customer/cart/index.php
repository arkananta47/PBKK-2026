<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="section-title">My Shopping Cart</h1>
    <p class="text-secondary">Review your selected products before checkout.</p>
</div>

<?php if (empty($items)): ?>
    <div class="card border-0 shadow-sm text-center py-5 mb-5">
        <i class="bi bi-cart-x display-1 text-secondary"></i>
        <h4 class="fw-bold mt-3">Your Cart is Empty</h4>
        <p class="text-secondary">You have not added any products yet.</p>
        <div>
            <a href="<?= base_url('/catalog') ?>" class="btn btn-primary">
                Start Shopping
            </a>
        </div>
    </div>
<?php else: ?>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <?php foreach ($items as $item): ?>
                        <div class="row align-items-center g-3 py-3 border-bottom">
                            <div class="col-3 col-md-2">
                                <?php if (!empty($item['image'])): ?>
                                    <img
                                        src="<?= base_url('uploads/products/' . $item['image']) ?>"
                                        class="img-fluid rounded"
                                        alt="<?= esc($item['name']) ?>"
                                        style="width: 100%; height: 90px; object-fit: cover;"
                                    >
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                         style="height: 90px;">
                                        <i class="bi bi-image text-secondary fs-2"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-9 col-md-4">
                                <a href="<?= base_url('/product/' . $item['slug']) ?>"
                                   class="text-decoration-none text-dark fw-bold">
                                    <?= esc($item['name']) ?>
                                </a>
                                <p class="text-primary fw-semibold mb-0">
                                    Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                                </p>
                                <small class="text-secondary">
                                    Stock: <?= esc($item['stock']) ?>
                                </small>
                            </div>

                            <div class="col-7 col-md-3">
                                <form action="<?= base_url('/cart/update/' . $item['id']) ?>"
                                      method="post" class="d-flex gap-2">
                                    <?= csrf_field() ?>
                                    <input
                                        type="number"
                                        name="quantity"
                                        class="form-control form-control-sm"
                                        min="1"
                                        max="<?= esc($item['stock']) ?>"
                                        value="<?= esc($item['quantity']) ?>"
                                        required
                                    >
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            </div>

                            <div class="col-5 col-md-3 text-end">
                                <p class="fw-bold mb-2">
                                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </p>

                                <form action="<?= base_url('/cart/remove/' . $item['id']) ?>"
                                      method="post"
                                      onsubmit="return confirm('Remove this product from your cart?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Order Summary</h5>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Total Items</span>
                        <span class="fw-semibold">
                            <?= array_sum(array_column($items, 'quantity')) ?>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-secondary">Subtotal</span>
                        <span class="fw-semibold">
                            Rp <?= number_format($total, 0, ',', '.') ?>
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold">Total</span>
                        <span class="fw-bold text-primary fs-5">
                            Rp <?= number_format($total, 0, ',', '.') ?>
                        </span>
                    </div>

                    <a href="<?= base_url('/catalog') ?>"
                       class="btn btn-outline-primary w-100 mb-2">
                        Continue Shopping
                    </a>

                    <a href="<?= base_url('/checkout') ?>" class="btn btn-primary w-100">
                        <i class="bi bi-bag-check me-2"></i>Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    </div>

<?php endif; ?>

<?= $this->endSection() ?>

