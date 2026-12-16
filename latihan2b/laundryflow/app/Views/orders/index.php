<?= $this->include('layout/header') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Transaksi Laundry</h3>
        <p class="text-secondary mb-0">Daftar seluruh transaksi laundry.</p>
    </div>
    <a href="<?= site_url('orders/create') ?>" class="btn btn-info text-white fw-semibold">+ Transaksi Baru</a>
</div>

<div class="card page-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Berat</th>
                        <th>Total</th>
                        <th>Status Laundry</th>
                        <th>Pembayaran</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($order['invoice_number']) ?></td>
                        <td><?= esc($order['customer_name']) ?></td>
                        <td><?= esc($order['service_name']) ?></td>
                        <td><?= number_format((float) $order['weight'], 2, ',', '.') ?> kg</td>
                        <td>Rp <?= number_format((float) $order['total_price'], 0, ',', '.') ?></td>
                        <td>
                            <form method="post" action="<?= site_url('orders/status/' . $order['id']) ?>">
                                <?= csrf_field() ?>
                                <select name="laundry_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <?php foreach (['Menunggu', 'Dicuci', 'Dikeringkan', 'Disetrika', 'Siap Diambil', 'Selesai'] as $status): ?>
                                        <option value="<?= esc($status) ?>" <?= $order['laundry_status'] === $status ? 'selected' : '' ?>><?= esc($status) ?></option>
                                    <?php endforeach ?>
                                </select>
                            </form>
                        </td>
                        <td>
                            <form method="post" action="<?= site_url('orders/payment/' . $order['id']) ?>">
                                <?= csrf_field() ?>
                                <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                                    <option value="Belum Dibayar" <?= $order['payment_status'] === 'Belum Dibayar' ? 'selected' : '' ?>>Belum Dibayar</option>
                                    <option value="Lunas" <?= $order['payment_status'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
                                </select>
                            </form>
                        </td>
                        <td><?= esc($order['cashier_name']) ?></td>
                    </tr>
                    <?php endforeach ?>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
