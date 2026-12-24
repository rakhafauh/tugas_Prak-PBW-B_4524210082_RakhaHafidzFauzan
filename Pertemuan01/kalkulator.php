<?php
session_start();

if (!isset($_SESSION['riwayat_kalkulator'])) {
    $_SESSION['riwayat_kalkulator'] = [];
}

$hasil = null;
$pesan = '';
$nilaiA = '';
$nilaiB = '';
$operator = '+';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_riwayat'])) {
        $_SESSION['riwayat_kalkulator'] = [];
        $pesan = 'Riwayat perhitungan berhasil dibersihkan.';
    } else {
        $nilaiA = trim($_POST['a'] ?? '');
        $nilaiB = trim($_POST['b'] ?? '');
        $operator = $_POST['operator'] ?? '+';

        if (!is_numeric($nilaiA) || !is_numeric($nilaiB)) {
            $pesan = 'Input harus berupa angka yang valid.';
        } else {
            $a = (float) $nilaiA;
            $b = (float) $nilaiB;

            switch ($operator) {
                case '+':
                    $hasil = $a + $b;
                    break;
                case '-':
                    $hasil = $a - $b;
                    break;
                case '*':
                    $hasil = $a * $b;
                    break;
                case '/':
                    if ($b == 0.0) {
                        $pesan = 'Pembagian dengan nol tidak diperbolehkan.';
                    } else {
                        $hasil = $a / $b;
                    }
                    break;
                case '%':
                    if ($b == 0.0) {
                        $pesan = 'Modulus dengan nol tidak diperbolehkan.';
                    } else {
                        $hasil = fmod($a, $b);
                    }
                    break;
                case '^':
                    $hasil = pow($a, $b);
                    break;
                default:
                    $pesan = 'Operator tidak valid.';
            }

            if ($hasil !== null && $pesan === '') {
                $catatan = sprintf('%s %s %s = %s', $a, $operator, $b, round($hasil, 4));
                array_unshift($_SESSION['riwayat_kalkulator'], $catatan);
                $_SESSION['riwayat_kalkulator'] = array_slice($_SESSION['riwayat_kalkulator'], 0, 5);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Sederhana - Tugas 1 PBW</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 { margin-top: 0; font-size: 1.5rem; color: #0f172a; }
        .subtitle { margin-top: -8px; margin-bottom: 20px; color: #64748b; font-size: 0.9rem; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 90px 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }
        input, select, button {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 1rem;
        }
        button {
            background: #2563eb;
            color: #ffffff;
            border: none;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        button:hover { background: #1d4ed8; }
        .btn-secondary {
            background: #e2e8f0;
            color: #334155;
            margin-top: 10px;
        }
        .btn-secondary:hover { background: #cbd5e1; }
        .alert {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 8px;
            font-weight: 500;
        }
        .alert-error { background: #fee2e2; color: #991b1b; }
        .alert-success { background: #dcfce7; color: #166534; }
        .riwayat {
            margin-top: 22px;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
        }
        .riwayat h2 { font-size: 1rem; margin: 0 0 10px; }
        .riwayat ul { margin: 0; padding-left: 20px; color: #475569; }
        .riwayat li { margin-bottom: 4px; }
        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Kalkulator Sederhana</h1>
        <p class="subtitle">Pertemuan 1 PBW - Mendukung +, -, *, /, Modulus (%), dan Pangkat (^)</p>

        <form method="post">
            <div class="form-row">
                <input type="number" step="any" name="a" placeholder="Angka A" value="<?= htmlspecialchars($nilaiA, ENT_QUOTES, 'UTF-8') ?>" required>
                <select name="operator" aria-label="Operator">
                    <?php
                    $daftarOperator = ['+', '-', '*', '/', '%', '^'];
                    foreach ($daftarOperator as $op) {
                        $selected = ($operator === $op) ? 'selected' : '';
                        echo '<option value="' . htmlspecialchars($op, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($op, ENT_QUOTES, 'UTF-8') . '</option>';
                    }
                    ?>
                </select>
                <input type="number" step="any" name="b" placeholder="Angka B" value="<?= htmlspecialchars($nilaiB, ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <button type="submit">Hitung</button>
        </form>

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-error"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($hasil !== null): ?>
            <div class="alert alert-success">
                Hasil: <strong><?= htmlspecialchars((string) round($hasil, 4), ENT_QUOTES, 'UTF-8') ?></strong>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['riwayat_kalkulator'])): ?>
            <div class="riwayat">
                <h2>Riwayat Perhitungan (Maksimal 5 Terakhir)</h2>
                <ul>
                    <?php foreach ($_SESSION['riwayat_kalkulator'] as $item): ?>
                        <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
                <form method="post">
                    <button type="submit" name="reset_riwayat" value="1" class="btn-secondary">Hapus Riwayat</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
