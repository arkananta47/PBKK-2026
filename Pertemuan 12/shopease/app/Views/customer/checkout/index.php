<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="section-title">Checkout</h1>
    <p class="text-secondary">Complete your shipping information to place your order.</p>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <strong>Please check the following:</strong>
        <ul class="mb-0 mt-2">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Shipping Information</h5>

                <form action="<?= base_url('/checkout/process') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Recipient Name</label>
                        <input type="text" name="recipient_name"
                               class="form-control"
                               value="<?= esc(old('recipient_name') ?? session()->get('user_name')) ?>"
                               maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Phone Number</label>
                        <input type="tel" name="phone" class="form-control"
                               value="<?= esc(old('phone')) ?>"
                               maxlength="20" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Address</label>
                        <textarea name="address" class="form-control" rows="3"
                                  required><?= esc(old('address')) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">City</label>
                            <input type="text" name="city" class="form-control"
                                   value="<?= esc(old('city')) ?>"
                                   maxlength="100" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Province</label>
                            <input type="text" name="province" class="form-control"
                                   value="<?= esc(old('province')) ?>"
                                   maxlength="100" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control"
                               value="<?= esc(old('postal_code')) ?>"
                               maxlength="10">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Order Notes (Optional)</label>
                        <textarea name="notes" class="form-control" rows="2"
                                  maxlength="1000"><?= esc(old('notes')) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-bag-check me-2"></i>Place Order
                    </button>

                    <a href="<?= base_url('/cart') ?>"
                       class="btn btn-outline-secondary w-100 mt-2">
                        Back to Cart
                    </a>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Order Summary</h5>

                <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between gap-3 mb-3">
                        <div>
                            <div class="fw-semibold"><?= esc($item['name']) ?></div>
                            <small class="text-secondary">
                                <?= esc($item['quantity']) ?> ×
                                Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                            </small>
                        </div>
                        <div class="fw-semibold text-nowrap">
                            Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Subtotal</span>
                    <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Shipping</span>
                    <span class="text-success">Free</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold fs-5 text-primary">
                        Rp <?= number_format($total, 0, ',', '.') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
