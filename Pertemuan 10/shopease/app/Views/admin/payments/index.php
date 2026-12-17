<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Payment Management</h2>
</div>

<?php if (empty($payments)): ?>
    <div class="alert alert-info">No payment submissions found.</div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order Number</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td><?= esc($payment['order_number']) ?></td>
                            <td><?= esc($payment['recipient_name']) ?></td>
                            <td>Rp <?= number_format($payment['amount'], 0, ',', '.') ?></td>
                            <td><?= esc($payment['method'] ?? '-') ?></td>
                            <td><?= esc(ucfirst($payment['payment_status'])) ?></td>
                            <td><a href="<?= base_url('/admin/payments/' . $payment['id']) ?>" class="btn btn-sm btn-primary">Review</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
