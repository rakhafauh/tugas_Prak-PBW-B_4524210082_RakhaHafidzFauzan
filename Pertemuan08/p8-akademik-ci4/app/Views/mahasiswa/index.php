<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Tugas Pertemuan 8 (CI4)</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 28px 16px; }
        .container { max-width: 1020px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; flex-wrap: wrap; gap: 10px; }
        h2 { margin: 0; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 7px; text-decoration: none; border: none; font-weight: 600; font-size: 0.9rem; cursor: pointer; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-warning { background: #f59e0b; color: #fff; padding: 5px 10px; font-size: 0.82rem; }
        .btn-danger { background: #dc2626; color: #fff; padding: 5px 10px; font-size: 0.82rem; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.92rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f172a; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
        .aksi { white-space: nowrap; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Data Mahasiswa (CodeIgniter 4)</h2>
            <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')); ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')); ?></div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Prodi</th>
                    <th>Angkatan</th>
                    <th>IPK</th>
                    <th class="aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">Belum ada data mahasiswa.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; ?>
                    <?php foreach ($mahasiswa as $mhs): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= esc($mhs['nim']); ?></td>
                            <td><?= esc($mhs['nama']); ?></td>
                            <td><?= esc($mhs['email']); ?></td>
                            <td><?= esc($mhs['prodi']); ?></td>
                            <td><?= esc($mhs['angkatan']); ?></td>
                            <td><strong><?= esc($mhs['ipk']); ?></strong></td>
                            <td class="aksi">
                                <a href="<?= base_url('mahasiswa/edit/' . $mhs['id']); ?>" class="btn btn-warning">Edit</a>
                                <form action="<?= base_url('mahasiswa/hapus/' . $mhs['id']); ?>" method="post" style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus data <?= esc($mhs['nama'], 'js'); ?>?')">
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
</body>
</html>
