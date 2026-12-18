<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h2 class="fw-bold mb-4">Track Your Order</h2>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p class="text-secondary mb-1">Order Number</p>
            <h5><?= esc($order['order_number']) ?></h5>
            <p class="text-secondary mb-1">Order Status</p>
            <span class="badge bg-primary"><?= esc(ucwords(str_replace('_', ' ', $order['order_status']))) ?></span>
        </div>
    </div>

    <?php if (!$shipment): ?>
        <div class="alert alert-info">Your shipment has not been created yet. It will be available after payment verification.</div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Shipment Information</h5>
                <div class="row mb-2">
                    <div class="col-md-4 text-secondary">Courier</div>
                    <div class="col-md-8 fw-semibold"><?= esc($shipment['courier'] ?? 'Not assigned') ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4 text-secondary">Tracking Number</div>
                    <div class="col-md-8 fw-semibold"><?= esc($shipment['tracking_number'] ?? 'Not available') ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4 text-secondary">Shipment Status</div>
                    <div class="col-md-8"><span class="badge bg-success"><?= esc(ucwords(str_replace('_', ' ', $shipment['shipment_status']))) ?></span></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4 text-secondary">Shipped At</div>
                    <div class="col-md-8"><?= esc($shipment['shipped_at'] ?? '-') ?></div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-4 text-secondary">Delivered At</div>
                    <div class="col-md-8"><?= esc($shipment['delivered_at'] ?? '-') ?></div>
                </div>
                <div class="row">
                    <div class="col-md-4 text-secondary">Notes</div>
                    <div class="col-md-8"><?= esc($shipment['notes'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <a href="<?= base_url('/orders/' . $order['id']) ?>" class="btn btn-outline-primary mt-3">Back to Order</a>
</div>

<?= $this->endSection() ?>
