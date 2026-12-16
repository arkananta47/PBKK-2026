<?= $this->include('layout/header') ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1">Buat Transaksi Baru</h3>
    <p class="text-secondary mb-0">Masukkan informasi pesanan pelanggan.</p>
</div>

<?php if (empty($customers) || empty($services)): ?>
    <div class="alert alert-warning">
        Data pelanggan atau layanan masih kosong. Tambahkan data tersebut sebelum membuat transaksi.
        <div class="mt-2">
            <a href="<?= site_url('master/customers') ?>" class="btn btn-sm btn-outline-dark">Data Pelanggan</a>
            <a href="<?= site_url('master/services') ?>" class="btn btn-sm btn-outline-dark">Data Layanan</a>
        </div>
    </div>
<?php else: ?>
<div class="card page-card">
    <div class="card-body p-4">
        <form method="post" action="<?= site_url('orders/store') ?>" id="orderForm">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pelanggan</label>
                    <select name="customer_id" class="form-select" required>
                        <option value="">Pilih pelanggan</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['id'] ?>"><?= esc($customer['name']) ?> - <?= esc($customer['phone']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Layanan</label>
                    <select name="service_id" id="service" class="form-select" required>
                        <option value="">Pilih layanan</option>
                        <?php foreach ($services as $service): ?>
                            <option value="<?= $service['id'] ?>" data-price="<?= esc($service['price_per_kg']) ?>">
                                <?= esc($service['name']) ?> - Rp <?= number_format((float) $service['price_per_kg'], 0, ',', '.') ?>/kg
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Berat Laundry (kg)</label>
                    <input type="number" name="weight" id="weight" class="form-control" min="0.1" step="0.1" placeholder="Contoh: 3.5" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Estimasi Selesai</label>
                    <input type="datetime-local" name="estimated_completion" class="form-control" min="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
            </div>

            <div class="bg-light rounded p-3 mt-4">
                <div class="text-secondary">Estimasi Total Biaya</div>
                <div class="display-6 fw-bold text-info" id="totalPrice">Rp 0</div>
                <small class="text-secondary">Total dihitung berdasarkan berat dikalikan harga layanan per kilogram.</small>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-info text-white fw-semibold">Simpan Transaksi</button>
                <a href="<?= site_url('orders') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<script>
    const service = document.getElementById('service');
    const weight = document.getElementById('weight');
    const totalPrice = document.getElementById('totalPrice');

    function calculateTotal() {
        const selected = service.options[service.selectedIndex];
        const price = Number(selected.dataset.price || 0);
        const amount = Number(weight.value || 0);
        const total = price * amount;

        totalPrice.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    }

    service.addEventListener('change', calculateTotal);
    weight.addEventListener('input', calculateTotal);
</script>
<?php endif ?>

<?= $this->include('layout/footer') ?>
