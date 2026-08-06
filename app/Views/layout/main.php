<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Monitoring Kebun' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #f4f6f1; }
        .sidebar {
            min-height: 100vh;
            background: #2f5233;
            color: #fff;
        }
        .sidebar a {
            color: #e8f0e3;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 4px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #4c7a4f;
            color: #fff;
        }
        .sidebar .brand {
            font-weight: bold;
            font-size: 1.2rem;
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 10px;
        }
        .card-stat {
            border: none;
            border-radius: 12px;
            color: #fff;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e2e2;
            padding: 12px 20px;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" style="width: 230px;">
        <div class="brand"><i class="fa-solid fa-leaf"></i> Kebun Monitor</div>
        <div class="px-2">
            <a href="<?= base_url('dashboard') ?>" class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-gauge me-2"></i> Dashboard
            </a>
            <a href="<?= base_url('kebun') ?>" class="<?= strpos(uri_string(), 'kebun') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-seedling me-2"></i> Data Kebun
            </a>
            <a href="<?= base_url('blok') ?>" class="<?= strpos(uri_string(), 'blok') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-border-all me-2"></i> Data Blok Kebun
            </a>
            <a href="<?= base_url('panen') ?>" class="<?= strpos(uri_string(), 'panen') === 0 ? 'active' : '' ?>">
                <i class="fa-solid fa-wheat-awn me-2"></i> Data Hasil Panen
            </a>
            <a href="<?= base_url('logout') ?>" class="mt-4">
                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
            </a>
        </div>
    </div>

    <!-- Konten -->
    <div class="flex-grow-1">
        <div class="topbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><?= $title ?? '' ?></h5>
            <div>
                <i class="fa-solid fa-circle-user me-1"></i>
                <?= session()->get('nama_lengkap') ?? 'User' ?>
            </div>
        </div>

        <div class="p-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
