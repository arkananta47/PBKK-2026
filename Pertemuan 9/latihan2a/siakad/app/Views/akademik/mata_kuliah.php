<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Daftar Mata Kuliah</h3>
            <p class="text-secondary mb-0">Mata kuliah yang tersedia untuk program studi Anda.</p>
        </div>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <?php if (empty($courses)): ?>
                <div class="alert alert-info mb-0">
                    Belum ada mata kuliah yang tersedia untuk program studi Anda.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>No.</th>
                                <th>Kode</th>
                                <th>Nama Mata Kuliah</th>
                                <th>SKS</th>
                                <th>Dosen Pengampu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $index => $course): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= esc($course['kode']) ?></td>
                                    <td><?= esc($course['nama']) ?></td>
                                    <td><?= esc($course['sks']) ?></td>
                                    <td><?= esc($course['dosen'] ?? 'Belum ditentukan') ?></td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif ?>
        </div>
    </div>
</div>

</body>
</html>
