<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa Responsif - Tugas Pertemuan 9</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <h1>Sistem Akademik</h1>
        <p class="subtitle">Halaman Data Mahasiswa dengan Tabel &amp; Layout Responsif</p>

        <nav class="menu">
            <a href="<?= base_url('dashboard'); ?>">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>" class="active">Data Mahasiswa</a>
            <a href="<?= base_url('mahasiswa/tambah'); ?>">Tambah Mahasiswa</a>
        </nav>

        <div class="dashboard">
            <div class="card">
                <h3>Mahasiswa</h3>
                <p class="angka"><?= esc($jumlahMahasiswa); ?></p>
            </div>
            <div class="card">
                <h3>Dosen</h3>
                <p class="angka"><?= esc($jumlahDosen); ?></p>
            </div>
            <div class="card">
                <h3>Mata Kuliah</h3>
                <p class="angka"><?= esc($jumlahMK); ?></p>
            </div>
            <div class="card">
                <h3>KRS</h3>
                <p class="angka"><?= esc($jumlahKRS); ?></p>
            </div>
        </div>

        <hr class="divider">

        <div class="panel">
            <div class="header-bar">
                <h2>Data Mahasiswa</h2>
                <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')); ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table>
                    <thead class="table-header">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th>IPK</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mahasiswa)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center;">Belum ada data mahasiswa.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($mahasiswa as $mhs): ?>
                                <tr>
                                    <td><?= esc($mhs['nim']); ?></td>
                                    <td><?= esc($mhs['nama']); ?></td>
                                    <td><?= esc($mhs['email']); ?></td>
                                    <td><?= esc($mhs['prodi']); ?></td>
                                    <td><?= esc($mhs['angkatan']); ?></td>
                                    <td><strong><?= esc($mhs['ipk']); ?></strong></td>
                                    <td style="white-space:nowrap;">
                                        <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>" class="btn btn-warning">Edit</a>
                                        <form action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>" method="post" style="display:inline;"
                                              onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                            <?= csrf_field(); ?>
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
