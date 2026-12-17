<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $statusColors = [
        'pending_payment' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger'
    ];
    $color = $statusColors[$order['order_status']] ?? 'secondary';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="section-title">Order Details</h1>
        <p class="text-secondary mb-0"><?= esc($order['order_number']) ?></p>
    </div>
    <span class="badge bg-<?= $color ?> fs-6">
        <?= esc(ucwords(str_replace('_', ' ', $order['order_status']))) ?>
    </span>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Ordered Products</h5>

                <?php foreach ($items as $item): ?>
                    <div class="d-flex justify-content-between gap-3 py-3 border-bottom">
                        <div>
                            <div class="fw-semibold"><?= esc($item['product_name']) ?></div>
                            <small class="text-secondary">
                                <?= esc($item['quantity']) ?> ×
                                Rp <?= number_format((float) $item['price'], 0, ',', '.') ?>
                            </small>
                        </div>
                        <div class="fw-semibold text-nowrap">
                            Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Shipping Information</h5>
                <p class="fw-semibold mb-1"><?= esc($order['recipient_name']) ?></p>
                <p class="mb-1"><?= esc($order['phone']) ?></p>
                <p class="text-secondary mb-0"><?= esc($order['shipping_address']) ?></p>

                <?php if (!empty($order['notes'])): ?>
                    <hr>
                    <h6 class="fw-bold">Order Notes</h6>
                    <p class="text-secondary mb-0"><?= esc($order['notes']) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Payment Summary</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary">Subtotal</span>
                    <span>Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></span>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <span class="text-secondary">Shipping</span>
                    <span>Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></span>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold fs-5 text-primary">
                        Rp <?= number_format((float) $order['total'], 0, ',', '.') ?>
                    </span>
                </div>

                <small class="text-secondary d-block mb-3">
                    Order placed on <?= date('d M Y H:i', strtotime($order['created_at'])) ?>
                </small>

                <a href="<?= base_url('/orders') ?>" class="btn btn-outline-primary w-100">
                    Back to My Orders
                </a>
            </div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4">
    <?php if ($order['order_status'] === 'pending_payment'): ?>
        <a href="<?= base_url('/payment/' . $order['id']) ?>" class="btn btn-primary">
            Upload Payment Proof
        </a>
    <?php endif; ?>

    <?php if (in_array($order['order_status'], ['processing', 'shipped', 'delivered'], true)): ?>
        <a href="<?= base_url('/tracking/' . $order['id']) ?>" class="btn btn-success">
            Track Shipment
        </a>
    <?php endif; ?>

    <a href="<?= base_url('/payment/history') ?>" class="btn btn-outline-secondary">
        Payment History
    </a>
</div>
<?= $this->endSection() ?>

