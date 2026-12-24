<?php
function statusKelulusan(float $ipk): array
{
    if ($ipk >= 3.50) {
        return ['label' => 'Sangat Memuaskan (Cumlaude)', 'kelas' => 'badge-hijau'];
    }
    if ($ipk >= 3.00) {
        return ['label' => 'Memuaskan', 'kelas' => 'badge-biru'];
    }
    if ($ipk >= 2.50) {
        return ['label' => 'Cukup', 'kelas' => 'badge-kuning'];
    }
    return ['label' => 'Perlu Peningkatan', 'kelas' => 'badge-merah'];
}

function estimasiSisaSks(int $totalSks, int $targetSks = 144): int
{
    $sisa = $targetSks - $totalSks;
    return $sisa > 0 ? $sisa : 0;
}

$mahasiswa = [
    'nim'          => '4524210082',
    'nama'         => 'Rakha Hafidz Fauzan',
    'email'        => 'rakhafh14524082@univpancasila.ac.id',
    'prodi'        => 'Teknik Informatika',
    'angkatan'     => 2024,
    'semester'     => 5,
    'total_sks'    => 92,
    'ipk'          => 3.82,
    'status_aktif' => 'Aktif',
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nimInput = trim($_POST['nim'] ?? '');
    $namaInput = trim($_POST['nama'] ?? '');
    $emailInput = trim($_POST['email'] ?? '');
    $prodiInput = trim($_POST['prodi'] ?? '');
    $angkatanInput = (int) ($_POST['angkatan'] ?? 2024);
    $semesterInput = (int) ($_POST['semester'] ?? 1);
    $sksInput = (int) ($_POST['total_sks'] ?? 0);
    $ipkInput = (float) ($_POST['ipk'] ?? 0);

    if ($nimInput === '' || $namaInput === '' || $prodiInput === '') {
        $error = 'NIM, nama, dan program studi wajib diisi.';
    } elseif (!filter_var($emailInput, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif ($ipkInput < 0.0 || $ipkInput > 4.0) {
        $error = 'IPK harus berada pada rentang 0.00 sampai 4.00.';
    } elseif ($semesterInput < 1 || $semesterInput > 14) {
        $error = 'Semester harus di antara 1 sampai 14.';
    } elseif ($sksInput < 0 || $sksInput > 160) {
        $error = 'Total SKS harus di antara 0 sampai 160.';
    } else {
        $mahasiswa['nim'] = $nimInput;
        $mahasiswa['nama'] = $namaInput;
        $mahasiswa['email'] = $emailInput;
        $mahasiswa['prodi'] = $prodiInput;
        $mahasiswa['angkatan'] = $angkatanInput;
        $mahasiswa['semester'] = $semesterInput;
        $mahasiswa['total_sks'] = $sksInput;
        $mahasiswa['ipk'] = round($ipkInput, 2);
    }
}

$predikat = statusKelulusan($mahasiswa['ipk']);
$sisaSks = estimasiSisaSks($mahasiswa['total_sks']);
$labelField = [
    'nim'          => 'NIM',
    'nama'         => 'Nama Lengkap',
    'email'        => 'Email Kampus',
    'prodi'        => 'Program Studi',
    'angkatan'     => 'Angkatan',
    'semester'     => 'Semester',
    'total_sks'    => 'Total SKS Tempuh',
    'ipk'          => 'IPK',
    'status_aktif' => 'Status Mahasiswa',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Mahasiswa - Tugas 1 PBW</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 32px 16px;
        }
        .wrapper {
            max-width: 920px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1, h2 { margin-top: 0; color: #0f172a; }
        h1 { font-size: 1.4rem; }
        h2 { font-size: 1.15rem; }
        ul { list-style: none; padding: 0; margin: 0 0 16px; }
        li {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }
        li span { color: #64748b; }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .badge-hijau { background: #dcfce7; color: #166534; }
        .badge-biru { background: #dbeafe; color: #1d4ed8; }
        .badge-kuning { background: #fef9c3; color: #854d0e; }
        .badge-merah { background: #fee2e2; color: #991b1b; }
        .info-box {
            margin-top: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.9rem;
        }
        .field { margin-bottom: 12px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; }
        input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 600;
            cursor: pointer;
            margin-top: 6px;
        }
        button:hover { background: #1d4ed8; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 0.9rem;
        }
        @media (max-width: 760px) {
            .wrapper { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <h1>Biodata Mahasiswa</h1>
            <ul>
                <?php foreach ($mahasiswa as $kunci => $nilai): ?>
                    <li>
                        <span><?= htmlspecialchars($labelField[$kunci] ?? ucfirst($kunci), ENT_QUOTES, 'UTF-8') ?></span>
                        <strong><?= htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8') ?></strong>
                    </li>
                <?php endforeach; ?>
            </ul>

            <p>
                Predikat:
                <span class="badge <?= htmlspecialchars($predikat['kelas'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($predikat['label'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </p>

            <div class="info-box">
                Estimasi sisa SKS menuju kelulusan (target 144 SKS):
                <strong><?= htmlspecialchars((string) $sisaSks, ENT_QUOTES, 'UTF-8') ?> SKS</strong>
            </div>
        </div>

        <div class="card">
            <h2>Perbarui Data Biodata</h2>
            <?php if ($error !== ''): ?>
                <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="field">
                    <label for="nim">NIM</label>
                    <input id="nim" type="text" name="nim" value="<?= htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="<?= htmlspecialchars($mahasiswa['email'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="field">
                    <label for="prodi">Program Studi</label>
                    <input id="prodi" type="text" name="prodi" value="<?= htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label for="angkatan">Angkatan</label>
                        <input id="angkatan" type="number" name="angkatan" value="<?= htmlspecialchars((string) $mahasiswa['angkatan'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="field">
                        <label for="semester">Semester</label>
                        <input id="semester" type="number" min="1" max="14" name="semester" value="<?= htmlspecialchars((string) $mahasiswa['semester'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <div class="grid-2">
                    <div class="field">
                        <label for="total_sks">Total SKS</label>
                        <input id="total_sks" type="number" min="0" max="160" name="total_sks" value="<?= htmlspecialchars((string) $mahasiswa['total_sks'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="field">
                        <label for="ipk">IPK (0.00 - 4.00)</label>
                        <input id="ipk" type="number" step="0.01" min="0" max="4" name="ipk" value="<?= htmlspecialchars((string) $mahasiswa['ipk'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <button type="submit">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</body>
</html>
