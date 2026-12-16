<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Nilai - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Input Nilai Mahasiswa</h3>
            <p class="text-secondary mb-0">Masukkan nilai untuk KRS yang telah disetujui.</p>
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
                        <tr><th>Mahasiswa</th><th>NIM</th><th>Mata Kuliah</th><th>Nilai Angka</th><th>Nilai Huruf</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($records as $record): ?>
                        <tr>
                            <td><?= esc($record['mahasiswa']) ?></td>
                            <td><?= esc($record['nim']) ?></td>
                            <td><?= esc($record['kode'] . ' - ' . $record['mata_kuliah']) ?></td>
                            <td>
                                <form method="post" action="<?= site_url('akademik/nilai/save/' . $record['detail_id']) ?>" class="d-flex gap-2">
                                    <?= csrf_field() ?>
                                    <input type="number" name="nilai_angka" min="0" max="100" step="0.01" class="form-control" style="max-width:120px" value="<?= esc($record['nilai_angka'] ?? '') ?>" required>
                            </td>
                            <td>
                                <span class="badge bg-primary"><?= esc($record['nilai_huruf'] ?? 'Belum ada') ?></span>
                            </td>
                            <td>
                                    <button class="btn btn-sm btn-primary">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada mahasiswa dengan KRS yang disetujui pada mata kuliah Anda.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
