<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="section-title">My Orders</h1>
    <p class="text-secondary">Track and manage your purchases.</p>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if (empty($orders)): ?>
    <div class="card border-0 shadow-sm text-center py-5">
        <i class="bi bi-receipt display-1 text-secondary"></i>
        <h4 class="fw-bold mt-3">No Orders Yet</h4>
        <p class="text-secondary">Your purchases will appear here.</p>
        <div>
            <a href="<?= base_url('/catalog') ?>" class="btn btn-primary">Start Shopping</a>
        </div>
    </div>
<?php else: ?>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order Number</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($order['order_number']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>Rp <?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                            <td>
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
                                <span class="badge bg-<?= $color ?>">
                                    <?= esc(ucwords(str_replace('_', ' ', $order['order_status']))) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="<?= base_url('/orders/' . $order['id']) ?>"
                                   class="btn btn-sm btn-outline-primary">Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
