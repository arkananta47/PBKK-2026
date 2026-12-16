<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Menu</h4>
    <a href="<?= base_url('menu/create') ?>" class="btn btn-success">+ Tambah Menu</a>
</div>

<div class="card stat-card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($menus)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada menu.</td></tr>
            <?php else: foreach ($menus as $m): ?>
                <tr>
                    <td>
                        <?php if ($m['image']): ?>
                            <img src="<?= base_url('uploads/menu/' . $m['image']) ?>" class="menu-thumb" alt="<?= esc($m['name']) ?>">
                        <?php else: ?>
                            <div class="menu-thumb-empty">No image</div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="fw-semibold"><?= esc($m['name']) ?></div>
                        <div class="small text-muted"><?= esc(character_limiter($m['description'] ?? '', 50)) ?></div>
                    </td>
                    <td><?= esc(ucfirst($m['category'])) ?></td>
                    <td>Rp <?= number_format($m['price'], 0, ',', '.') ?></td>
                    <td>
                        <?= $m['is_available']
                            ? '<span class="badge text-bg-success">Tersedia</span>'
                            : '<span class="badge text-bg-secondary">Habis</span>' ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="<?= base_url('menu/edit/' . $m['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="<?= base_url('menu/delete/' . $m['id']) ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus menu ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>