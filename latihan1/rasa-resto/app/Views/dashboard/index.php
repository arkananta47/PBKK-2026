<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-3">Dashboard</h4>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Total Menu', $total, 'primary'],
        ['Makanan', $makanan, 'warning'],
        ['Minuman', $minuman, 'info'],
        ['Tersedia', $tersedia, 'success'],
    ];
    foreach ($cards as [$label, $value, $color]): ?>
        <div class="col-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="text-muted small"><?= $label ?></div>
                    <div class="fs-2 fw-bold text-<?= $color ?>"><?= $value ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card stat-card">
    <div class="card-header bg-white fw-semibold">Menu Terbaru</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th></tr></thead>
            <tbody>
            <?php if (empty($terbaru)): ?>
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada menu.</td></tr>
            <?php else: foreach ($terbaru as $m): ?>
                <tr>
                    <td><?= esc($m['name']) ?></td>
                    <td><span class="badge text-bg-secondary"><?= esc(ucfirst($m['category'])) ?></span></td>
                    <td>Rp <?= number_format($m['price'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>