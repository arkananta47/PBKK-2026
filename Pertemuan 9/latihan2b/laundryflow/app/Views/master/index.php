<?= $this->include('layout/header') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data <?= esc($config['title']) ?></h3>
        <p class="text-secondary mb-0">Kelola data <?= strtolower(esc($config['title'])) ?> LaundryFlow.</p>
    </div>
    <a href="<?= site_url('master/' . $type . '/create') ?>" class="btn btn-info text-white fw-semibold">+ Tambah <?= esc($config['title']) ?></a>
</div>

<div class="card page-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <?php foreach ($config['fields'] as $field): ?>
                            <th><?= esc($config['labels'][$field]) ?></th>
                        <?php endforeach ?>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($records)): ?>
                    <tr><td colspan="<?= count($config['fields']) + 2 ?>" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($records as $index => $record): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <?php foreach ($config['fields'] as $field): ?>
                            <td>
                                <?php if ($field === 'price_per_kg'): ?>
                                    Rp <?= number_format((float) $record[$field], 0, ',', '.') ?>
                                <?php else: ?>
                                    <?= esc($record[$field]) ?>
                                <?php endif ?>
                            </td>
                        <?php endforeach ?>
                        <td class="text-end">
                            <a href="<?= site_url('master/' . $type . '/edit/' . $record['id']) ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="post" action="<?= site_url('master/' . $type . '/delete/' . $record['id']) ?>" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach ?>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>
