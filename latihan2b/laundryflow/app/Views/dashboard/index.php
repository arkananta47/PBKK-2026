<?= $this->include('layout/header') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-secondary mb-0">Ringkasan operasional LaundryFlow.</p>
    </div>
    <a href="<?= site_url('orders/create') ?>" class="btn btn-info text-white fw-semibold">+ Transaksi Baru</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary">Total Pelanggan</div>
            <div class="stat-value"><?= number_format($total_customers) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary">Total Transaksi</div>
            <div class="stat-value"><?= number_format($total_orders) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary">Pesanan Aktif</div>
            <div class="stat-value"><?= number_format($active_orders) ?></div>
        </div></div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card h-100"><div class="card-body">
            <div class="text-secondary">Pesanan Selesai</div>
            <div class="stat-value"><?= number_format($completed_orders) ?></div>
        </div></div>
    </div>
</div>

<div class="card stat-card mb-4">
    <div class="card-body">
        <div class="text-secondary">Total Pendapatan dari Transaksi Lunas</div>
        <div class="display-6 fw-bold text-success">Rp <?= number_format((float) $total_income, 0, ',', '.') ?></div>
    </div>
</div>

<div class="card page-card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Transaksi Terbaru</h5>
            <a href="<?= site_url('orders') ?>" class="btn btn-sm btn-outline-info">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr><th>Invoice</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php if (empty($recent_orders)): ?>
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                <?php else: ?>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['invoice_number']) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td><?= esc($order['service_name']) ?></td>
                        <td>Rp <?= number_format((float) $order['total_price'], 0, ',', '.') ?></td>
                        <td><span class="badge text-bg-info"><?= esc($order['laundry_status']) ?></span></td>
                    </tr>
                    <?php endforeach ?>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
