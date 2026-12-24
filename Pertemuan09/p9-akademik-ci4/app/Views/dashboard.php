<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Akademik Responsif - Tugas Pertemuan 9</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>
    <div class="container">
        <h1>Sistem Akademik</h1>
        <p class="subtitle">Desain Web Responsif (Mobile First CSS Grid, Flexbox, dan Media Query)</p>

        <nav class="menu">
            <a href="<?= base_url('dashboard'); ?>" class="active">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>">Data Mahasiswa</a>
            <a href="<?= base_url('mahasiswa/tambah'); ?>">Tambah Mahasiswa</a>
        </nav>

        <div class="dashboard">
            <div class="card">
                <h3>Mahasiswa</h3>
                <p class="angka"><?= esc($jumlahMahasiswa); ?></p>
                <p class="keterangan">Total mahasiswa terdaftar</p>
            </div>
            <div class="card">
                <h3>Dosen</h3>
                <p class="angka"><?= esc($jumlahDosen); ?></p>
                <p class="keterangan">Total dosen pengampu</p>
            </div>
            <div class="card">
                <h3>Mata Kuliah</h3>
                <p class="angka"><?= esc($jumlahMK); ?></p>
                <p class="keterangan">Mata kuliah semester aktif</p>
            </div>
            <div class="card">
                <h3>KRS</h3>
                <p class="angka"><?= esc($jumlahKRS); ?></p>
                <p class="keterangan">Kartu rencana studi tercatat</p>
            </div>
        </div>

        <div class="panel">
            <div class="header-bar">
                <h2>Mahasiswa IPK Tertinggi</h2>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-primary">Kelola Semua Mahasiswa</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead class="table-header">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th>IPK</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mahasiswaTerbaru)): ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">Belum ada data mahasiswa.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($mahasiswaTerbaru as $mhs): ?>
                                <tr>
                                    <td><?= esc($mhs['nim']); ?></td>
                                    <td><?= esc($mhs['nama']); ?></td>
                                    <td><?= esc($mhs['prodi']); ?></td>
                                    <td><?= esc($mhs['angkatan']); ?></td>
                                    <td><strong><?= esc($mhs['ipk']); ?></strong></td>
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
