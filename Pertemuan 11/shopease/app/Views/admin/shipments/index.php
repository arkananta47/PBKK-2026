<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="fw-bold mb-4">Shipment Management</h2>

<?php if (empty($shipments)): ?>
    <div class="alert alert-info">No shipments available yet. Verify a payment first to create a shipment.</div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order</th>
                        <th>Recipient</th>
                        <th>Courier</th>
                        <th>Tracking Number</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($shipments as $shipment): ?>
                        <tr>
                            <td><?= esc($shipment['order_number']) ?></td>
                            <td><?= esc($shipment['recipient_name']) ?></td>
                            <td><?= esc($shipment['courier'] ?? '-') ?></td>
                            <td><?= esc($shipment['tracking_number'] ?? '-') ?></td>
                            <td><?= esc(ucwords(str_replace('_', ' ', $shipment['shipment_status']))) ?></td>
                            <td><a href="<?= base_url('/admin/shipments/' . $shipment['id'] . '/edit') ?>" class="btn btn-sm btn-primary">Update</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
