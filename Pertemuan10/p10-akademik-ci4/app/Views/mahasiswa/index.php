<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h2 class="fw-bold mb-1">Data Mahasiswa</h2>
        <p class="text-secondary mb-0">Kelola data mahasiswa dengan tampilan Bootstrap 5 responsif</p>
    </div>
    <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">
        + Tambah Mahasiswa
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary small text-uppercase">Total Mahasiswa</h6>
                <h2 class="text-primary fw-bold mb-0"><?= esc($jumlahMahasiswa); ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary small text-uppercase">Program Studi</h6>
                <h2 class="text-success fw-bold mb-0"><?= esc($jumlahProdi); ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary small text-uppercase">Rata-rata IPK</h6>
                <h2 class="text-info fw-bold mb-0"><?= esc($rataIpk); ?></h2>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <h6 class="text-secondary small text-uppercase">IPK Tertinggi</h6>
                <h2 class="text-warning fw-bold mb-0"><?= esc($ipkTertinggi); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('success')); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error')); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <form method="get" action="<?= base_url('mahasiswa'); ?>" class="row g-2 mb-3">
            <div class="col-12 col-md-5">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari berdasarkan NIM atau nama..."
                       value="<?= esc($keyword); ?>">
            </div>
            <div class="col-12 col-md-4">
                <select name="prodi" class="form-select">
                    <option value="">Semua Program Studi</option>
                    <?php foreach ($daftarProdi as $p): ?>
                        <option value="<?= esc($p); ?>" <?= ($filterProdi === $p) ? 'selected' : ''; ?>>
                            <?= esc($p); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-fill">Filter</button>
                <?php if ($keyword !== '' || $filterProdi !== ''): ?>
                    <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>IPK</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($mahasiswa)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($mahasiswa as $mhs): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><code><?= esc($mhs['nim']); ?></code></td>
                                <td class="fw-medium"><?= esc($mhs['nama']); ?></td>
                                <td><?= esc($mhs['email']); ?></td>
                                <td><?= esc($mhs['prodi']); ?></td>
                                <td><?= esc($mhs['angkatan']); ?></td>
                                <td><strong><?= esc($mhs['ipk']); ?></strong></td>
                                <td class="text-nowrap text-center">
                                    <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                    <form action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>"
                                          method="post"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data <?= esc($mhs['nama'], 'js'); ?>?')">
                                        <?= csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">
                                Belum ada data mahasiswa yang cocok.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
