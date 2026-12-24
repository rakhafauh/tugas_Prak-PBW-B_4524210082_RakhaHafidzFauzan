<?php
require_once 'koneksi.php';

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
$sukses = $_SESSION['form_success'] ?? '';
unset($_SESSION['form_errors'], $_SESSION['form_old'], $_SESSION['form_success']);

$daftarProdi = [
    'Teknik Informatika',
    'Sistem Informasi',
    'Manajemen Informatika',
    'Teknik Komputer',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Mahasiswa - Tugas Pertemuan 5</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            gap: 12px;
        }
        h2 { margin: 0; font-size: 1.35rem; }
        .link-btn {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 0.88rem; font-weight: 600; margin-bottom: 5px; }
        input, select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .alert {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .alert-success { background: #dcfce7; color: #166534; }
    </style>
</head>
<body>
    <div class="card">
        <div class="top-bar">
            <h2>Input Data Mahasiswa</h2>
            <a class="link-btn" href="data.php">Lihat Daftar &rarr;</a>
        </div>

        <?php if ($sukses !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sukses, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Periksa kembali input Anda:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="simpan.php" method="post" novalidate>
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" placeholder="Contoh: 4524210099"
                       value="<?= htmlspecialchars($old['nim'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" placeholder="Nama lengkap mahasiswa"
                       value="<?= htmlspecialchars($old['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" placeholder="nama@kampus.ac.id"
                       value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="prodi">Program Studi</label>
                <select id="prodi" name="prodi" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <?php foreach ($daftarProdi as $p): ?>
                        <option value="<?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>"
                            <?= (($old['prodi'] ?? '') === $p) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="angkatan">Angkatan</label>
                    <input id="angkatan" type="number" name="angkatan" min="2018" max="2030" placeholder="2026"
                           value="<?= htmlspecialchars($old['angkatan'] ?? '2026', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="field">
                    <label for="ipk">IPK (0.00 - 4.00)</label>
                    <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" placeholder="3.75"
                           value="<?= htmlspecialchars($old['ipk'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <button type="submit">Simpan Data</button>
        </form>
    </div>
</body>
</html>
