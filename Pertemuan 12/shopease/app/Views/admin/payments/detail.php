<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h2 class="fw-bold mb-4">Review Payment</h2>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <p class="mb-1 text-secondary">Order Number</p>
        <h5><?= esc($payment['order_number']) ?></h5>
        <p class="mb-1 text-secondary">Customer</p>
        <p><?= esc($payment['recipient_name']) ?></p>
        <p class="mb-1 text-secondary">Amount</p>
        <h4 class="text-primary">Rp <?= number_format($payment['amount'], 0, ',', '.') ?></h4>
        <p class="mb-1 text-secondary">Payment Method</p>
        <p><?= esc($payment['method'] ?? '-') ?></p>
        <p class="mb-1 text-secondary">Status</p>
        <p><?= esc(ucfirst($payment['payment_status'])) ?></p>

        <?php if (!empty($payment['proof_file'])): ?>
            <p class="fw-semibold mt-3">Payment Proof</p>
            <a href="<?= base_url('uploads/payments/' . rawurlencode($payment['proof_file'])) ?>" target="_blank" rel="noopener">
                <img src="<?= base_url('uploads/payments/' . rawurlencode($payment['proof_file'])) ?>" alt="Payment proof" class="img-fluid rounded border" style="max-width:500px">
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($payment['payment_status'] === 'submitted'): ?>
    <div class="d-flex flex-wrap gap-3">
        <form action="<?= base_url('/admin/payments/' . $payment['id'] . '/verify') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success" onclick="return confirm('Verify this payment?')">Verify Payment</button>
        </form>

        <form action="<?= base_url('/admin/payments/' . $payment['id'] . '/reject') ?>" method="post" class="d-flex flex-wrap gap-2">
            <?= csrf_field() ?>
            <input type="text" name="rejection_reason" class="form-control" placeholder="Reason for rejection" required>
            <button type="submit" class="btn btn-danger" onclick="return confirm('Reject this payment?')">Reject Payment</button>
        </form>
    </div>
<?php endif; ?>

<a href="<?= base_url('/admin/payments') ?>" class="btn btn-outline-secondary mt-3">Back</a>

<?= $this->endSection() ?>
