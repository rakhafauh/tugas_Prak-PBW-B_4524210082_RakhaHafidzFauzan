<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan Produk MVC - Tugas Pertemuan 7</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 28px 16px;
        }
        .container {
            max-width: 1040px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 26px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        h1 { margin: 0; font-size: 1.5rem; color: #0f172a; }
        .subtitle { margin: 4px 0 0; color: #64748b; font-size: 0.9rem; }
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 16px;
        }
        .stat-card small { color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; }
        .stat-card strong { display: block; margin-top: 6px; font-size: 1.35rem; color: #0f172a; }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }
        .toolbar input, .toolbar select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.93rem;
        }
        .toolbar input { flex: 1; min-width: 220px; }
        .btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary { background: #2563eb; color: #ffffff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-dark { background: #0f172a; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-warning { background: #f59e0b; color: #ffffff; padding: 6px 10px; font-size: 0.82rem; }
        .btn-danger { background: #dc2626; color: #ffffff; padding: 6px 10px; font-size: 0.82rem; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.92rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f172a; color: #ffffff; }
        tr:nth-child(even) { background: #f8fafc; }
        .right { text-align: right; }
        .center { text-align: center; white-space: nowrap; }
        .badge-stok {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #dbeafe;
            color: #1d4ed8;
        }
        @media (max-width: 720px) {
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Manajemen Penjualan Produk (MVC)</h1>
                <p class="subtitle">Tugas Pertemuan 7 - Arsitektur Model, View, Controller PHP Native</p>
            </div>
            <a href="index.php?action=create" class="btn btn-primary">+ Tambah Produk</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <small>Total Jenis Produk</small>
                <strong><?= (int) $statistik['total_produk'] ?> Produk</strong>
            </div>
            <div class="stat-card">
                <small>Total Unit Stok</small>
                <strong><?= (int) $statistik['total_stok'] ?> Unit</strong>
            </div>
            <div class="stat-card">
                <small>Estimasi Nilai Inventaris</small>
                <strong>Rp <?= number_format((float) $statistik['nilai_inventaris'], 0, ',', '.') ?></strong>
            </div>
        </div>

        <?php if ($flashSuccess !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="get" action="index.php" class="toolbar">
            <input type="text" name="q" placeholder="Cari kode, nama produk, atau kategori..."
                   value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>">
            <select name="sort">
                <option value="terbaru" <?= ($sort === 'terbaru') ? 'selected' : '' ?>>Urutkan: Terbaru</option>
                <option value="nama_asc" <?= ($sort === 'nama_asc') ? 'selected' : '' ?>>Nama (A - Z)</option>
                <option value="harga_asc" <?= ($sort === 'harga_asc') ? 'selected' : '' ?>>Harga Termurah</option>
                <option value="harga_desc" <?= ($sort === 'harga_desc') ? 'selected' : '' ?>>Harga Termahal</option>
                <option value="stok_desc" <?= ($sort === 'stok_desc') ? 'selected' : '' ?>>Stok Terbanyak</option>
            </select>
            <button type="submit" class="btn btn-dark">Terapkan</button>
            <?php if ($keyword !== '' || $sort !== 'terbaru'): ?>
                <a href="index.php" class="btn btn-secondary">Reset</a>
            <?php endif; ?>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th class="right">Harga</th>
                        <th class="center">Stok</th>
                        <th class="right">Subtotal Nilai</th>
                        <th class="center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarProduk)): ?>
                        <tr>
                            <td colspan="8" class="center">Belum ada data produk.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftarProduk as $idx => $item): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td><code><?= htmlspecialchars($item['kode_produk'], ENT_QUOTES, 'UTF-8') ?></code></td>
                                <td><strong><?= htmlspecialchars($item['nama_produk'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($item['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="right">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                                <td class="center"><span class="badge-stok"><?= (int) $item['stok'] ?> unit</span></td>
                                <td class="right">Rp <?= number_format((float) $item['harga'] * (int) $item['stok'], 0, ',', '.') ?></td>
                                <td class="center">
                                    <a href="index.php?action=edit&id=<?= (int) $item['id'] ?>" class="btn btn-warning">Edit</a>
                                    <form action="index.php?action=delete&id=<?= (int) $item['id'] ?>" method="post" style="display:inline;"
                                          onsubmit="return confirm('Hapus produk <?= htmlspecialchars($item['nama_produk'], ENT_QUOTES, 'UTF-8') ?>?')">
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
</body>
</html>
