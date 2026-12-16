<?= $this->include('layout/header') ?>

<?php $editing = !empty($record); ?>

<div class="mb-4">
    <h3 class="fw-bold mb-1"><?= $editing ? 'Edit' : 'Tambah' ?> <?= esc($config['title']) ?></h3>
    <p class="text-secondary mb-0">Lengkapi informasi berikut.</p>
</div>

<div class="card page-card">
    <div class="card-body p-4">
        <form method="post" action="<?= $editing ? site_url('master/' . $type . '/update/' . $record['id']) : site_url('master/' . $type . '/store') ?>">
            <?= csrf_field() ?>

            <?php foreach ($config['fields'] as $field): ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= esc($config['labels'][$field]) ?></label>
                    <?php if ($field === 'description' || $field === 'address'): ?>
                        <textarea name="<?= esc($field) ?>" class="form-control" rows="3" required><?= esc(old($field, $record[$field] ?? '')) ?></textarea>
                    <?php else: ?>
                        <input
                            type="<?= $field === 'price_per_kg' ? 'number' : 'text' ?>"
                            name="<?= esc($field) ?>"
                            class="form-control"
                            value="<?= esc(old($field, $record[$field] ?? '')) ?>"
                            <?= $field === 'price_per_kg' ? 'min="1" step="0.01"' : '' ?>
                            required>
                    <?php endif ?>
                </div>
            <?php endforeach ?>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-info text-white fw-semibold">Simpan</button>
                <a href="<?= site_url('master/' . $type) ?>" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?= $this->include('layout/footer') ?>
