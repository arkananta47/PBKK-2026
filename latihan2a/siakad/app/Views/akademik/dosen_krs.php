<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Persetujuan KRS - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Persetujuan KRS</h3>
            <p class="text-secondary mb-0">Daftar pengajuan KRS mahasiswa pada mata kuliah yang Anda ampu.</p>
        </div>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>No.</th><th>Nama Mahasiswa</th><th>NIM</th><th>Tahun Ajaran</th><th>Semester</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($records as $i => $record): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($record['mahasiswa']) ?></td>
                            <td><?= esc($record['nim']) ?></td>
                            <td><?= esc($record['tahun_ajaran']) ?></td>
                            <td><?= esc($record['semester']) ?></td>
                            <td>
                                <span class="badge <?= $record['status'] === 'Disetujui' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                    <?= esc($record['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($record['status'] === 'Draft'): ?>
                                    <form method="post" action="<?= site_url('akademik/krs/approve/' . $record['id']) ?>" onsubmit="return confirm('Setujui KRS ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-success">Setujui</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-success">Selesai</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada pengajuan KRS.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-4"><a href="<?= site_url('akademik/nilai') ?>" class="btn btn-primary">Buka Input Nilai</a></div>
</div>
</body>
</html>
