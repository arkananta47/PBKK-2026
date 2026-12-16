<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transkrip Nilai - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6fb; }
        .sheet { background:white; border-radius:12px; padding:30px; box-shadow:0 3px 15px rgba(0,0,0,.04); }
        @media print { .no-print { display:none!important; } body { background:white; } .sheet { box-shadow:none; } }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <h3 class="fw-bold">Transkrip Nilai</h3>
        <div class="d-flex gap-2">
            <button onclick="window.print()" class="btn btn-primary">Cetak Transkrip</button>
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
        </div>
    </div>

    <div class="sheet">
        <div class="text-center mb-4">
            <h3 class="fw-bold">TRANSKRIP NILAI</h3>
            <p class="text-secondary mb-0">Sistem Informasi Akademik</p>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr><th>No.</th><th>Kode</th><th>Mata Kuliah</th><th>Tahun Ajaran</th><th>Semester</th><th>SKS</th><th>Nilai Angka</th><th>Nilai Huruf</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($records as $i => $record): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($record['kode']) ?></td>
                            <td><?= esc($record['nama']) ?></td>
                            <td><?= esc($record['tahun_ajaran']) ?></td>
                            <td><?= esc($record['semester']) ?></td>
                            <td><?= esc($record['sks']) ?></td>
                            <td><?= esc($record['nilai_angka']) ?></td>
                            <td><?= esc($record['nilai_huruf']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="8" class="text-center text-secondary">Belum ada nilai yang tersedia.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="text-secondary">Total SKS</div>
                <h4><?= $totalSks ?> SKS</h4>
            </div>
            <div class="col-md-6">
                <div class="text-secondary">Indeks Prestasi Kumulatif (IPK)</div>
                <h4><?= number_format($ipk, 2) ?></h4>
            </div>
        </div>
        <p class="text-secondary small mt-4 mb-0">Transkrip ini merupakan rekapitulasi nilai yang telah dimasukkan pada sistem.</p>
    </div>
</div>
</body>
</html>
