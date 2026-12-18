<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="fw-bold mb-4">Update Shipment</h2>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <p class="text-secondary mb-1">Order Number</p>
        <h5><?= esc($shipment['order_number']) ?></h5>
        <p class="text-secondary mb-1">Recipient</p>
        <p><?= esc($shipment['recipient_name']) ?></p>
        <p class="text-secondary mb-1">Address</p>
        <p><?= esc($shipment['shipping_address']) ?></p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/admin/shipments/' . $shipment['id'] . '/update') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Courier</label>
                <input type="text" name="courier" class="form-control" value="<?= esc(old('courier', $shipment['courier'] ?? '')) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tracking Number</label>
                <input type="text" name="tracking_number" class="form-control" value="<?= esc(old('tracking_number', $shipment['tracking_number'] ?? '')) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Shipment Status</label>
                <select name="shipment_status" class="form-select" required>
                    <?php foreach (['pending', 'shipped', 'in_transit', 'delivered'] as $status): ?>
                        <option value="<?= $status ?>" <?= old('shipment_status', $shipment['shipment_status']) === $status ? 'selected' : '' ?>>
                            <?= esc(ucwords(str_replace('_', ' ', $status))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Notes</label>
                <textarea name="notes" class="form-control" rows="3"><?= esc(old('notes', $shipment['notes'] ?? '')) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Shipment</button>
            <a href="<?= base_url('/admin/shipments') ?>" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
