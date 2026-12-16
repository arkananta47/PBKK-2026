<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h4 class="mb-3"><?= esc($title) ?></h4>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card stat-card">
    <div class="card-body">
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Menu</label>
                    <input type="text" name="name" class="form-control" required
                           value="<?= esc(old('name', $menu['name'] ?? '')) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <?php $cat = old('category', $menu['category'] ?? 'makanan'); ?>
                    <select name="category" class="form-select" required>
                        <option value="makanan" <?= $cat === 'makanan' ? 'selected' : '' ?>>Makanan</option>
                        <option value="minuman" <?= $cat === 'minuman' ? 'selected' : '' ?>>Minuman</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <?php $av = (string) old('is_available', $menu['is_available'] ?? '1'); ?>
                    <select name="is_available" class="form-select" required>
                        <option value="1" <?= $av === '1' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="0" <?= $av === '0' ? 'selected' : '' ?>>Habis</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="price" min="0" class="form-control" required
                           value="<?= esc(old('price', isset($menu['price']) ? (int) $menu['price'] : '')) ?>">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Gambar (JPG/PNG/WEBP, maks 2MB)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if (! empty($menu['image'])): ?>
                        <img src="<?= base_url('uploads/menu/' . $menu['image']) ?>" class="menu-thumb mt-2" alt="">
                        <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                    <?php endif; ?>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control"><?= esc(old('description', $menu['description'] ?? '')) ?></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="<?= base_url('menu') ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>