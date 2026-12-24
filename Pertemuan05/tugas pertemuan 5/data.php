<?php
require_once 'koneksi.php';

$sukses = $_SESSION['form_success'] ?? '';
unset($_SESSION['form_success']);

$query = mysqli_query($koneksi, "SELECT nim, nama, email, prodi, angkatan, ipk FROM mahasiswa ORDER BY id DESC");
$rows = [];
while ($row = mysqli_fetch_assoc($query)) {
    $rows[] = $row;
}

function predikatSingkat(float $ipk): string
{
    if ($ipk >= 3.50) {
        return 'Cumlaude';
    }
    if ($ipk >= 3.00) {
        return 'Memuaskan';
    }
    return 'Perlu Peningkatan';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Mahasiswa - Tugas Pertemuan 5</title>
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
            max-width: 980px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }
        h2 { margin: 0; font-size: 1.4rem; }
        .btn {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }
        .btn:hover { background: #1d4ed8; }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { border: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f172a; color: #ffffff; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            background: #dbeafe;
            color: #1d4ed8;
        }
        .meta { margin-top: 12px; color: #64748b; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Data Mahasiswa (Integrasi PHP &amp; MySQL)</h2>
            <a href="form.php" class="btn">+ Input Mahasiswa Baru</a>
        </div>

        <?php if ($sukses !== ''): ?>
            <div class="alert-success"><?= htmlspecialchars($sukses, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="table-wrap">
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
                        <th>Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $idx => $data): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td><?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($data['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $data['angkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars($data['ipk'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><span class="badge"><?= htmlspecialchars(predikatSingkat((float) $data['ipk']), ENT_QUOTES, 'UTF-8') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="meta">Total data tersimpan: <strong><?= count($rows) ?></strong> mahasiswa.</p>
    </div>
</body>
</html>
