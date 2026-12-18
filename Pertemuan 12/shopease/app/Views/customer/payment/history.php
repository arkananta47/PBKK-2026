<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h2 class="fw-bold mb-4">Payment History</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (empty($payments)): ?>
        <div class="alert alert-info">You have no payment records yet.</div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order</th>
                            <th>Method</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('/orders/' . $payment['order_id']) ?>">
                                        <?= esc($payment['order_number']) ?>
                                    </a>
                                </td>
                                <td><?= esc($payment['method'] ?? '-') ?></td>
                                <td>Rp <?= number_format($payment['amount'], 0, ',', '.') ?></td>
                                <td><span class="badge bg-<?= $payment['payment_status'] === 'verified' ? 'success' : ($payment['payment_status'] === 'rejected' ? 'danger' : 'warning text-dark') ?>"><?= esc(ucfirst($payment['payment_status'])) ?></span></td>
                                <td><?= esc($payment['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
