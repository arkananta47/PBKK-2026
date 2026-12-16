<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($config['title']) ?> - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fb; font-family: Arial, sans-serif; }
        .sidebar { width: 250px; min-height: 100vh; background: #172554; position: fixed; padding: 25px 18px; color: white; }
        .brand { font-size: 23px; font-weight: bold; margin-bottom: 35px; }
        .menu-title { color: #94a3b8; font-size: 11px; margin: 25px 10px 10px; }
        .menu-link { display: block; padding: 12px 14px; color: #dbeafe; text-decoration: none; border-radius: 8px; margin-bottom: 5px; }
        .menu-link:hover, .menu-link.active { background: #1d4ed8; color: white; }
        .main { margin-left: 250px; padding: 30px; }
        .panel { background: white; border-radius: 12px; padding: 24px; box-shadow: 0 3px 15px rgba(0,0,0,.04); }
        @media(max-width:768px) { .sidebar { position: relative; width: 100%; min-height: auto; } .main { margin-left: 0; padding: 18px; } }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="brand">SIAKAD</div>
    <div class="menu-title">MENU UTAMA</div>
    <a href="<?= site_url('dashboard') ?>" class="menu-link">Dashboard</a>
    <div class="menu-title">MASTER DATA</div>
    <a href="<?= site_url('data/mahasiswa') ?>" class="menu-link <?= $type === 'mahasiswa' ? 'active' : '' ?>">Data Mahasiswa</a>
    <a href="<?= site_url('data/dosen') ?>" class="menu-link <?= $type === 'dosen' ? 'active' : '' ?>">Data Dosen</a>
    <a href="<?= site_url('data/prodi') ?>" class="menu-link <?= $type === 'prodi' ? 'active' : '' ?>">Program Studi</a>
    <a href="<?= site_url('data/matkul') ?>" class="menu-link <?= $type === 'matkul' ? 'active' : '' ?>">Mata Kuliah</a>
    <div class="menu-title">AKUN</div>
    <a href="<?= site_url('logout') ?>" class="menu-link">Logout</a>
</aside>

<main class="main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1"><?= esc($config['title']) ?></h3>
            <p class="text-secondary mb-0">Kelola data <?= strtolower(esc($config['title'])) ?>.</p>
        </div>
        <a href="<?= site_url('data/' . $type . '/create') ?>" class="btn btn-primary">+ Tambah Data</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="panel">
        <form method="get" class="mb-3 d-flex gap-2">
            <input type="text" name="keyword" class="form-control" placeholder="Cari data..." value="<?= esc($_GET['keyword'] ?? '') ?>">
            <button class="btn btn-outline-primary">Cari</button>
            <a href="<?= site_url('data/' . $type) ?>" class="btn btn-outline-secondary">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <?php foreach ($config['columns'] as $column): ?>
                            <th><?= esc(ucwords(str_replace('_', ' ', $column))) ?></th>
                        <?php endforeach; ?>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="<?= count($config['columns']) + 2 ?>" class="text-center text-secondary py-4">Belum ada data.</td></tr>
                    <?php else: ?>
                        <?php foreach ($records as $i => $record): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <?php foreach ($config['columns'] as $column): ?>
                                    <td><?= esc($record[$column] ?? '-') ?></td>
                                <?php endforeach; ?>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="<?= site_url('data/' . $type . '/edit/' . $record['id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <form method="post" action="<?= site_url('data/' . $type . '/delete/' . $record['id']) ?>" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="text-secondary small">Total data: <?= count($records) ?></div>
    </div>
</main>
</body>
</html>
