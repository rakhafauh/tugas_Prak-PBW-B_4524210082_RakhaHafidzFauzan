<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Dashboard Akademik</h2>
        <p class="text-secondary mb-0">Ringkasan statistik data akademik berbasis CodeIgniter 4 dan Bootstrap 5</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-primary">Kelola Mahasiswa</a>
        <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary text-uppercase small mb-2">Total Mahasiswa</h6>
                <h2 class="text-primary fw-bold mb-1"><?= esc($jumlahMahasiswa); ?></h2>
                <p class="text-muted small mb-0">Mahasiswa terdaftar di database</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary text-uppercase small mb-2">Program Studi</h6>
                <h2 class="text-success fw-bold mb-1"><?= esc($jumlahProdi); ?></h2>
                <p class="text-muted small mb-0">Variasi program studi aktif</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary text-uppercase small mb-2">Rata-rata IPK</h6>
                <h2 class="text-info fw-bold mb-1"><?= esc($rataIpk); ?></h2>
                <p class="text-muted small mb-0">Indeks prestasi kumulatif</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary text-uppercase small mb-2">Mata Kuliah &amp; Dosen</h6>
                <h2 class="text-warning fw-bold mb-1"><?= esc($jumlahMK); ?> / <?= esc($jumlahDosen); ?></h2>
                <p class="text-muted small mb-0">Mata kuliah / dosen pengampu</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Top 5 Mahasiswa Berdasarkan IPK</h5>
            <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Peringkat</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topMahasiswa)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-3">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php else: ?>
                        <?php $rank = 1; ?>
                        <?php foreach ($topMahasiswa as $mhs): ?>
                            <tr>
                                <td><span class="badge text-bg-primary">#<?= $rank++; ?></span></td>
                                <td><?= esc($mhs['nim']); ?></td>
                                <td class="fw-medium"><?= esc($mhs['nama']); ?></td>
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

<?= $this->endSection(); ?>
