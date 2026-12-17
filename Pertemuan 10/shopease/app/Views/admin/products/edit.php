<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h2 class="fw-bold">Edit Product</h2>
    <p class="text-secondary">Update product information.</p>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
        <?php foreach (session()->getFlashdata('errors') as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="/admin/products/update/<?= esc($product['id']) ?>"
              method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Product Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?= esc(old('name') ?? $product['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Category</label>
                <select name="category_id" class="form-select" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= esc($category['id']) ?>"
                            <?= (old('category_id') ?? $product['category_id']) == $category['id'] ? 'selected' : '' ?>>
                            <?= esc($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="4"><?= esc(old('description') ?? $product['description']) ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Price (Rp)</label>
                    <input type="number" name="price" class="form-control"
                           min="0.01" step="0.01"
                           value="<?= esc(old('price') ?? $product['price']) ?>" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" class="form-control"
                           min="0" step="1"
                           value="<?= esc(old('stock') ?? $product['stock']) ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Current Image</label><br>
                <?php if ($product['image']): ?>
                    <img src="<?= base_url('uploads/products/' . rawurlencode($product['image'])) ?>"
                         alt="<?= esc($product['name']) ?>"
                         width="130" height="100"
                         style="object-fit:cover;border-radius:8px">
                <?php else: ?>
                    <span class="text-secondary">No image uploaded.</span>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Replace Image</label>
                <input type="file" name="image" class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">
                <small class="text-secondary">Leave empty to keep the current image. Maximum 2 MB.</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" <?= (old('status') ?? $product['status']) === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= (old('status') ?? $product['status']) === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Update Product
            </button>
            <a href="/admin/products" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
