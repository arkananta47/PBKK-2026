
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }
        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 35px;
        }
        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            margin: 25px 10px 10px;
            text-transform: uppercase;
        }
        .menu-link {
            display: block;
            padding: 12px 14px;
            color: #dbeafe;
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
        }
        .menu-link.active, .menu-link:hover {
            background: #1d4ed8;
            color: white;
        }
        .main {
            margin-left: 250px;
            padding: 30px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border: none;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
            height: 100%;
        }
        .stat-label {
            color: #64748b;
            font-size: 14px;
        }
        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #172554;
            margin-top: 10px;
        }
        .content-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }
        .logout {
            color: #fecaca;
        }
        .logout:hover {
            color: white;
        }
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">SIAKAD</div>

    <div class="menu-title">Menu Utama</div>
    <a href="<?= site_url('dashboard') ?>" class="menu-link active">Dashboard</a>

    <?php if (session()->get('user_role') === 'admin'): ?>
        <div class="menu-title">Master Data</div>
        <a href="<?= site_url('data/mahasiswa') ?>" class="menu-link">Data Mahasiswa</a>
        <a href="<?= site_url('data/dosen') ?>" class="menu-link">Data Dosen</a>
        <a href="<?= site_url('data/prodi') ?>" class="menu-link">Program Studi</a>
        <a href="<?= site_url('data/matkul') ?>" class="menu-link">Mata Kuliah</a>
    <?php endif; ?>

    <?php if (session()->get('user_role') === 'dosen'): ?>
        <div class="menu-title">Akademik</div>
        <a href="<?= site_url('akademik/daftar-mahasiswa') ?>" class="menu-link">Daftar Mahasiswa</a>
        <a href="<?= site_url('akademik/dosen/krs') ?>" class="menu-link">Persetujuan KRS</a>
        <a href="<?= site_url('akademik/nilai') ?>" class="menu-link">Input Nilai</a>
    <?php endif; ?>

    <?php if (session()->get('user_role') === 'mahasiswa'): ?>
        <div class="menu-title">Akademik</div>
        <a href="<?= site_url('akademik/mata-kuliah') ?>" class="menu-link">Mata Kuliah</a>
        <a href="<?= site_url('akademik/krs') ?>" class="menu-link">Kartu Rencana Studi</a>
        <a href="<?= site_url('akademik/transkrip') ?>" class="menu-link">Transkrip Nilai</a>
    <?php endif; ?>

    <div class="menu-title">Akun</div>
    <a href="<?= site_url('logout') ?>" class="menu-link logout">Logout</a>
</aside>

<main class="main">
    <div class="topbar">
        <div>
            <h3 class="fw-bold mb-1">Dashboard</h3>
            <p class="text-secondary mb-0">Sistem Informasi Akademik</p>
        </div>
        <div class="text-end">
            <div class="fw-bold"><?= esc(session()->get('user_name')) ?></div>
            <span class="badge bg-primary">
                <?= esc(ucfirst(session()->get('user_role'))) ?>
            </span>
        </div>
    </div>

    <div class="content-card mb-4">
        <h5 class="fw-bold">Selamat datang, <?= esc(session()->get('user_name')) ?>!</h5>
        <p class="text-secondary mb-0">
            Selamat datang di Sistem Informasi Akademik.
            Gunakan menu navigasi untuk mengakses fitur sesuai hak akses akun Anda.
        </p>
    </div>

    <?php if (session()->get('user_role') === 'admin'): ?>
        <h5 class="fw-bold mb-3">Ringkasan Data Akademik</h5>
        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Total Mahasiswa</div>
                    <div class="stat-number"><?= $total_mahasiswa ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Total Dosen</div>
                    <div class="stat-number"><?= $total_dosen ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Program Studi</div>
                    <div class="stat-number"><?= $total_prodi ?></div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-label">Mata Kuliah</div>
                    <div class="stat-number"><?= $total_matkul ?></div>
                </div>
            </div>
        </div>

        <div class="content-card mt-4">
            <h5 class="fw-bold mb-3">Informasi Sistem</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="text-secondary">Total Pengguna</div>
                    <h4><?= $total_users ?> akun</h4>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="text-secondary">Total KRS</div>
                    <h4><?= $total_krs ?> pengajuan</h4>
                </div>
            </div>
        </div>

    <?php elseif (session()->get('user_role') === 'dosen'): ?>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-label">Mata Kuliah Tersedia</div>
                    <div class="stat-number"><?= $total_matkul ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-label">Pengajuan KRS</div>
                    <div class="stat-number"><?= $total_krs ?></div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-label">Mata Kuliah Tersedia</div>
                    <div class="stat-number"><?= $total_matkul ?></div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-label">Program Studi</div>
                    <div class="stat-number"><?= $total_prodi ?></div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <p class="text-secondary small mt-4">
        SIAKAD &copy; <?= date('Y') ?> - Sistem Informasi Akademik
    </p>
</main>

</body>
</html>
