<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form <?= esc($config['title']) ?> - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; font-family: Arial, sans-serif; }
        .form-card { max-width: 700px; margin: 55px auto; background: white; padding: 30px; border-radius: 14px; box-shadow: 0 3px 18px rgba(0,0,0,.05); }
    </style>
</head>
<body>
<div class="container">
    <div class="form-card">
        <h3 class="fw-bold mb-1"><?= empty($record) ? 'Tambah' : 'Edit' ?> <?= esc($config['title']) ?></h3>
        <p class="text-secondary mb-4">Lengkapi informasi berikut.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= empty($record) ? site_url('data/' . $type . '/store') : site_url('data/' . $type . '/update/' . $record['id']) ?>">
            <?= csrf_field() ?>

            <?php foreach ($config['fields'] as $field => $definition): ?>
                <div class="mb-3">
                    <label class="form-label fw-semibold"><?= esc($definition['label']) ?></label>

                    <?php if ($definition['type'] === 'select'): ?>
                        <select name="<?= esc($field) ?>" class="form-select" required>
                            <option value="">Pilih <?= esc($definition['label']) ?></option>
                            <?php foreach (($options[$field] ?? []) as $option): ?>
                                <option value="<?= esc($option['id']) ?>" <?= (string)($record[$field] ?? '') === (string)$option['id'] ? 'selected' : '' ?>>
                                    <?= esc($option['name'] ?? $option['nama'] ?? '') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php else: ?>
                        <input
                            type="<?= esc($definition['type']) ?>"
                            name="<?= esc($field) ?>"
                            class="form-control"
                            value="<?= esc(old($field, $record[$field] ?? '')) ?>"
                            required
                            <?= $definition['type'] === 'number' ? 'min="1"' : '' ?>
                        >
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('data/' . $type) ?>" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
