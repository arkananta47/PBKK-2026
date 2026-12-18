<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="container py-3">
    <h2 class="fw-bold mb-4">Upload Payment Proof</h2>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <p class="mb-1 text-secondary">Order Number</p>
            <h5><?= esc($order['order_number']) ?></h5>
            <p class="mb-1 text-secondary">Total Payment</p>
            <h3 class="text-primary fw-bold">Rp <?= number_format($order['total'], 0, ',', '.') ?></h3>
        </div>
    </div>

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

    <?php if (!empty($payment['payment_status']) && $payment['payment_status'] === 'rejected'): ?>
        <div class="alert alert-warning">
            Previous payment was rejected:
            <?= esc($payment['rejection_reason'] ?? '-') ?>
            <br>You may upload a new proof.
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="<?= base_url('/payment/' . $order['id']) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Payment Method</label>
                    <select name="method" class="form-select" required>
                        <option value="">Choose payment method</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Virtual Account">Virtual Account</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Payment Proof</label>
                    <input type="file" name="proof_file" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    <small class="text-secondary">JPG, JPEG, PNG, or WEBP. Maximum 2 MB.</small>
                </div>

                <button type="submit" class="btn btn-primary px-4">Submit Payment</button>
                <a href="<?= base_url('/orders/' . $order['id']) ?>" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
