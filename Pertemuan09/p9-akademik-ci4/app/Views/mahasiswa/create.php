<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Tugas Pertemuan 9</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <nav class="menu">
            <a href="<?= base_url('dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>">Data Mahasiswa</a>
            <a href="<?= base_url('mahasiswa/tambah'); ?>" class="active">Tambah Mahasiswa</a>
        </nav>

        <div class="form-box">
            <h2>Tambah Mahasiswa</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('mahasiswa/simpan'); ?>" method="post">
                <?= csrf_field(); ?>

                <div class="form-group">
                    <label for="nim">NIM</label>
                    <input id="nim" type="text" name="nim" value="<?= esc(old('nim')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input id="nama" type="text" name="nama" value="<?= esc(old('nama')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?= esc(old('email')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="prodi">Program Studi</label>
                    <input id="prodi" type="text" name="prodi" value="<?= esc(old('prodi')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="angkatan">Angkatan</label>
                    <input id="angkatan" type="number" name="angkatan" value="<?= esc(old('angkatan', '2026')); ?>" required>
                </div>
                <div class="form-group">
                    <label for="ipk">IPK</label>
                    <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" value="<?= esc(old('ipk')); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>
