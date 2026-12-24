<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-4">Edit Mahasiswa</h4>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <strong>Periksa kembali input Anda:</strong>
                        <ul class="mb-0 mt-1">
                            <?php foreach ($errors as $err): ?>
                                <li><?= esc($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('mahasiswa/update/' . $mahasiswa['id']); ?>" method="post" novalidate>
                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input id="nim" type="text" name="nim"
                               value="<?= esc(old('nim', $mahasiswa['nim'])); ?>"
                               class="form-control <?= isset($errors['nim']) ? 'is-invalid' : ''; ?>" required>
                        <?php if (isset($errors['nim'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['nim']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input id="nama" type="text" name="nama"
                               value="<?= esc(old('nama', $mahasiswa['nama'])); ?>"
                               class="form-control <?= isset($errors['nama']) ? 'is-invalid' : ''; ?>" required>
                        <?php if (isset($errors['nama'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['nama']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" name="email"
                               value="<?= esc(old('email', $mahasiswa['email'])); ?>"
                               class="form-control <?= isset($errors['email']) ? 'is-invalid' : ''; ?>" required>
                        <?php if (isset($errors['email'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['email']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Program Studi</label>
                        <input id="prodi" type="text" name="prodi"
                               value="<?= esc(old('prodi', $mahasiswa['prodi'])); ?>"
                               class="form-control <?= isset($errors['prodi']) ? 'is-invalid' : ''; ?>" required>
                        <?php if (isset($errors['prodi'])): ?>
                            <div class="invalid-feedback"><?= esc($errors['prodi']); ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="angkatan" class="form-label">Angkatan</label>
                            <input id="angkatan" type="number" name="angkatan"
                                   value="<?= esc(old('angkatan', $mahasiswa['angkatan'])); ?>"
                                   class="form-control <?= isset($errors['angkatan']) ? 'is-invalid' : ''; ?>" required>
                            <?php if (isset($errors['angkatan'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['angkatan']); ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label for="ipk" class="form-label">IPK (0.00 - 4.00)</label>
                            <input id="ipk" type="number" name="ipk" min="0" max="4" step="0.01"
                                   value="<?= esc(old('ipk', $mahasiswa['ipk'])); ?>"
                                   class="form-control <?= isset($errors['ipk']) ? 'is-invalid' : ''; ?>" required>
                            <?php if (isset($errors['ipk'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['ipk']); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
