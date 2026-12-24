<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - Tugas Pertemuan 8 (CI4)</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 28px 16px; }
        .card { max-width: 540px; margin: 0 auto; background: #fff; padding: 26px; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h2 { margin-top: 0; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 600; font-size: 0.88rem; margin-bottom: 5px; }
        input { width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; }
        input.is-invalid { border-color: #dc2626; background: #fef2f2; }
        .field-error { color: #dc2626; font-size: 0.82rem; margin-top: 4px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn { padding: 10px 16px; border-radius: 8px; border: none; font-weight: 600; text-decoration: none; cursor: pointer; text-align: center; }
        .btn-primary { flex: 1; background: #2563eb; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Data Mahasiswa</h2>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <strong>Validasi CI4 Gagal:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= esc($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('mahasiswa/update/' . $mahasiswa['id']); ?>" method="post" novalidate>
            <?= csrf_field(); ?>

            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" value="<?= esc(old('nim', $mahasiswa['nim'])); ?>"
                       class="<?= isset($errors['nim']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['nim'])): ?>
                    <div class="field-error"><?= esc($errors['nim']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="nama">Nama Lengkap</label>
                <input id="nama" type="text" name="nama" value="<?= esc(old('nama', $mahasiswa['nama'])); ?>"
                       class="<?= isset($errors['nama']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['nama'])): ?>
                    <div class="field-error"><?= esc($errors['nama']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="<?= esc(old('email', $mahasiswa['email'])); ?>"
                       class="<?= isset($errors['email']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['email'])): ?>
                    <div class="field-error"><?= esc($errors['email']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="prodi">Program Studi</label>
                <input id="prodi" type="text" name="prodi" value="<?= esc(old('prodi', $mahasiswa['prodi'])); ?>"
                       class="<?= isset($errors['prodi']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['prodi'])): ?>
                    <div class="field-error"><?= esc($errors['prodi']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input id="angkatan" type="number" name="angkatan" value="<?= esc(old('angkatan', $mahasiswa['angkatan'])); ?>"
                       class="<?= isset($errors['angkatan']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['angkatan'])): ?>
                    <div class="field-error"><?= esc($errors['angkatan']); ?></div>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="ipk">IPK (0.00 - 4.00)</label>
                <input id="ipk" type="number" step="0.01" name="ipk" value="<?= esc(old('ipk', $mahasiswa['ipk'])); ?>"
                       class="<?= isset($errors['ipk']) ? 'is-invalid' : ''; ?>">
                <?php if (isset($errors['ipk'])): ?>
                    <div class="field-error"><?= esc($errors['ipk']); ?></div>
                <?php endif; ?>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</body>
</html>
