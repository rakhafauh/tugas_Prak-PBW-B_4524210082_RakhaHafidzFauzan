<?php
$nilai = [
    'kode_produk' => $old['kode_produk'] ?? $produk['kode_produk'],
    'nama_produk' => $old['nama_produk'] ?? $produk['nama_produk'],
    'kategori'    => $old['kategori'] ?? $produk['kategori'],
    'harga'       => $old['harga'] ?? (string) (float) $produk['harga'],
    'stok'        => $old['stok'] ?? (string) $produk['stok'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Penjualan MVC</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 32px 16px; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 28px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.4rem; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 0.88rem; font-weight: 600; margin-bottom: 5px; }
        input, select { width: 100%; padding: 9px 11px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn { padding: 10px 16px; border-radius: 8px; border: none; font-weight: 600; text-decoration: none; cursor: pointer; text-align: center; }
        .btn-primary { flex: 1; background: #2563eb; color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem; }
        .alert-error ul { margin: 6px 0 0; padding-left: 18px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Edit Produk: <?= htmlspecialchars($produk['nama_produk'], ENT_QUOTES, 'UTF-8') ?></h1>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <strong>Periksa kembali input Anda:</strong>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="index.php?action=update&id=<?= (int) $produk['id'] ?>" method="post">
            <div class="field">
                <label for="kode_produk">Kode Produk</label>
                <input id="kode_produk" type="text" name="kode_produk"
                       value="<?= htmlspecialchars($nilai['kode_produk'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="nama_produk">Nama Produk</label>
                <input id="nama_produk" type="text" name="nama_produk"
                       value="<?= htmlspecialchars($nilai['nama_produk'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>

            <div class="field">
                <label for="kategori">Kategori</label>
                <?php
                $daftarKategori = ['Aksesoris PC', 'Display', 'Audio', 'Penyimpanan', 'Jaringan', 'Umum'];
                if (!in_array($nilai['kategori'], $daftarKategori, true)) {
                    $daftarKategori[] = $nilai['kategori'];
                }
                ?>
                <select id="kategori" name="kategori" required>
                    <?php foreach ($daftarKategori as $opsi): ?>
                        <option value="<?= htmlspecialchars($opsi, ENT_QUOTES, 'UTF-8') ?>" <?= ($nilai['kategori'] === $opsi) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($opsi, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="row-2">
                <div class="field">
                    <label for="harga">Harga (Rp)</label>
                    <input id="harga" type="number" name="harga" min="0" step="500"
                           value="<?= htmlspecialchars($nilai['harga'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>

                <div class="field">
                    <label for="stok">Stok (Unit)</label>
                    <input id="stok" type="number" name="stok" min="0"
                           value="<?= htmlspecialchars($nilai['stok'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
