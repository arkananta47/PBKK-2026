<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Rencana Studi - SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f6fb; font-family:Arial,sans-serif; }
        .container { max-width:1100px; padding-top:35px; padding-bottom:40px; }
        .panel { background:white; border-radius:12px; padding:24px; box-shadow:0 3px 15px rgba(0,0,0,.04); }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Kartu Rencana Studi</h3>
            <p class="text-secondary mb-0">Pengisian mata kuliah per semester.</p>
        </div>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Dashboard</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="panel mb-4">
        <h5 class="fw-bold mb-3">Pilih Semester</h5>
        <form method="get" class="row g-3">
            <div class="col-md-5">
                <label class="form-label">Tahun Ajaran</label>
                <input type="text" name="tahun" class="form-control" value="<?= esc($year) ?>" placeholder="2026/2027" pattern="\d{4}/\d{4}" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-select">
                    <option value="Ganjil" <?= $semester === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                    <option value="Genap" <?= $semester === 'Genap' ? 'selected' : '' ?>>Genap</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>
    </div>

    <?php if (!$krs): ?>
        <div class="panel text-center">
            <h5>Belum ada KRS untuk semester ini</h5>
            <p class="text-secondary">Buat KRS terlebih dahulu untuk memilih mata kuliah.</p>
            <form method="post" action="<?= site_url('akademik/krs/create') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="tahun_ajaran" value="<?= esc($year) ?>">
                <input type="hidden" name="semester" value="<?= esc($semester) ?>">
                <button class="btn btn-primary">Buat KRS</button>
            </form>
        </div>
    <?php else: ?>
        <div class="panel mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1"><?= esc($year) ?> - <?= esc($semester) ?></h5>
                    <span class="text-secondary">Status pengajuan</span>
                </div>
                <span class="badge <?= $krs['status'] === 'Disetujui' ? 'bg-success' : 'bg-warning text-dark' ?> fs-6">
                    <?= esc($krs['status']) ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr><th>No.</th><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th>SKS</th>
                        <?php if ($krs['status'] === 'Draft'): ?><th>Aksi</th><?php endif; ?></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($details as $i => $detail): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($detail['kode']) ?></td>
                            <td><?= esc($detail['nama']) ?></td>
                            <td><?= esc($detail['dosen'] ?? '-') ?></td>
                            <td><?= esc($detail['sks']) ?></td>
                            <?php if ($krs['status'] === 'Draft'): ?>
                                <td>
                                    <form method="post" action="<?= site_url('akademik/krs/remove/' . $detail['id']) ?>" onsubmit="return confirm('Hapus mata kuliah ini?')">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($details)): ?>
                        <tr><td colspan="6" class="text-center text-secondary">Belum ada mata kuliah yang dipilih.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <h6 class="text-end fw-bold">Total SKS: <?= $totalSks ?></h6>
        </div>

        <?php if ($krs['status'] === 'Draft'): ?>
            <div class="panel">
                <h5 class="fw-bold mb-3">Tambah Mata Kuliah</h5>
                <form method="post" action="<?= site_url('akademik/krs/add') ?>" class="row g-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="krs_id" value="<?= $krs['id'] ?>">
                    <div class="col-md-9">
                        <select name="mata_kuliah_id" class="form-select" required>
                            <option value="">Pilih mata kuliah</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= $course['id'] ?>">
                                    <?= esc($course['kode']) ?> - <?= esc($course['nama']) ?> (<?= esc($course['sks']) ?> SKS)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100">Tambah Mata Kuliah</button>
                    </div>
                </form>
                <p class="text-secondary small mt-3 mb-0">Setelah memilih mata kuliah, KRS dapat diperiksa oleh dosen. Pengubahan tidak tersedia setelah KRS disetujui.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="mt-4"><a href="<?= site_url('akademik/transkrip') ?>" class="btn btn-outline-primary">Lihat Transkrip Nilai</a></div>
</div>
</body>
</html>
