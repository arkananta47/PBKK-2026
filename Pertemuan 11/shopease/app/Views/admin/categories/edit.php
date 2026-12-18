<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <a href="/admin/categories" class="text-decoration-none">
        <i class="bi bi-arrow-left"></i> Back to Categories
    </a>
    <h2 class="fw-bold mt-3">Edit Category</h2>
    <p class="text-secondary">Update category information.</p>
</div>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<?php if ($errors): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <div><?= esc($error) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="/admin/categories/update/<?= esc($category['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" value="<?= esc(old('name', $category['name'])) ?>" required maxlength="100">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4" maxlength="500"><?= esc(old('description', $category['description'])) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select" required>
                    <option value="1" <?= old('is_active', (string) $category['is_active']) == '1' ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= old('is_active', (string) $category['is_active']) == '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="/admin/categories" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
