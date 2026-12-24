<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Sistem Akademik'); ?> - PBW CI4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard'); ?>">
                Sistem Akademik
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu" aria-controls="navbarMenu"
                    aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active fw-semibold' : ''; ?>"
                           href="<?= base_url('dashboard'); ?>">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeMenu ?? '') === 'mahasiswa' ? 'active fw-semibold' : ''; ?>"
                           href="<?= base_url('mahasiswa'); ?>">
                            Data Mahasiswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($activeMenu ?? '') === 'tambah' ? 'active fw-semibold' : ''; ?>"
                           href="<?= base_url('mahasiswa/tambah'); ?>">
                            Tambah Mahasiswa
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        <?= $this->renderSection('content'); ?>
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-secondary small">
            Sistem Akademik CodeIgniter 4 &amp; Bootstrap 5 &middot; Praktikum PBW B
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
