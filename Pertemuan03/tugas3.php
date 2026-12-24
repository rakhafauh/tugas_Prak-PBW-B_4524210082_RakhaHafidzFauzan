<?php
require_once 'koneksi.php';

$isCli = (PHP_SAPI === 'cli');
$logPesan = [];

$sqlCreateDB = "CREATE DATABASE IF NOT EXISTS akademik
                CHARACTER SET utf8mb4
                COLLATE utf8mb4_unicode_ci";

if (mysqli_query($koneksi, $sqlCreateDB)) {
    $logPesan[] = "Database 'akademik' berhasil dibuat atau sudah tersedia.";
} else {
    die("Gagal membuat database: " . mysqli_error($koneksi) . "\n");
}

mysqli_select_db($koneksi, 'akademik');

// Associative array agar nama tabel tercetak akurat pada log
$sqlCreateTables = [
    'mahasiswa' => "CREATE TABLE IF NOT EXISTS mahasiswa (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nim VARCHAR(20) NOT NULL UNIQUE,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        prodi VARCHAR(100) NOT NULL,
        angkatan YEAR NOT NULL,
        ipk DECIMAL(3, 2) DEFAULT 0.00,
        status_aktif ENUM('Aktif', 'Cuti', 'Lulus') NOT NULL DEFAULT 'Aktif'
    ) ENGINE=InnoDB",

    'dosen' => "CREATE TABLE IF NOT EXISTS dosen (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nidn VARCHAR(20) NOT NULL UNIQUE,
        nama VARCHAR(100) NOT NULL,
        email VARCHAR(120) NOT NULL UNIQUE,
        jabatan_fungsional VARCHAR(50) DEFAULT 'Asisten Ahli'
    ) ENGINE=InnoDB",

    'mata_kuliah' => "CREATE TABLE IF NOT EXISTS mata_kuliah (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        kode_mk VARCHAR(20) NOT NULL UNIQUE,
        nama_mk VARCHAR(100) NOT NULL,
        sks TINYINT UNSIGNED NOT NULL,
        dosen_id BIGINT UNSIGNED NULL,
        CONSTRAINT fk_mk_dosen FOREIGN KEY (dosen_id)
            REFERENCES dosen(id)
            ON UPDATE CASCADE
            ON DELETE SET NULL
    ) ENGINE=InnoDB",

    'krs' => "CREATE TABLE IF NOT EXISTS krs (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        mahasiswa_id BIGINT UNSIGNED NOT NULL,
        semester TINYINT UNSIGNED NOT NULL,
        tahun_ajaran VARCHAR(9) NOT NULL,
        CONSTRAINT uq_krs UNIQUE (mahasiswa_id, semester, tahun_ajaran),
        CONSTRAINT fk_krs_mahasiswa FOREIGN KEY (mahasiswa_id)
            REFERENCES mahasiswa(id)
            ON UPDATE CASCADE
            ON DELETE CASCADE
    ) ENGINE=InnoDB",

    'mk_krs' => "CREATE TABLE IF NOT EXISTS mk_krs (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        krs_id BIGINT UNSIGNED NOT NULL,
        mata_kuliah_id BIGINT UNSIGNED NOT NULL,
        CONSTRAINT uq_mk_krs UNIQUE (krs_id, mata_kuliah_id),
        CONSTRAINT fk_mk_krs_krs FOREIGN KEY (krs_id)
            REFERENCES krs(id)
            ON UPDATE CASCADE
            ON DELETE CASCADE,
        CONSTRAINT fk_mk_krs_mk FOREIGN KEY (mata_kuliah_id)
            REFERENCES mata_kuliah(id)
            ON UPDATE CASCADE
            ON DELETE RESTRICT
    ) ENGINE=InnoDB",

    // Modifikasi: Tabel tambahan 'nilai' yang berelasi 1-ke-1 dengan mk_krs
    'nilai' => "CREATE TABLE IF NOT EXISTS nilai (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        mk_krs_id BIGINT UNSIGNED NOT NULL UNIQUE,
        nilai_angka DECIMAL(5, 2) NOT NULL CHECK (nilai_angka BETWEEN 0 AND 100),
        nilai_huruf ENUM('A', 'AB', 'B', 'BC', 'C', 'D', 'E') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        CONSTRAINT fk_nilai_mk_krs FOREIGN KEY (mk_krs_id)
            REFERENCES mk_krs(id)
            ON UPDATE CASCADE
            ON DELETE CASCADE
    ) ENGINE=InnoDB"
];

foreach ($sqlCreateTables as $namaTabel => $query) {
    if (mysqli_query($koneksi, $query)) {
        $logPesan[] = "Tabel '$namaTabel' berhasil dibuat atau sudah tersedia.";
    } else {
        $logPesan[] = "Gagal membuat tabel '$namaTabel': " . mysqli_error($koneksi);
    }
}

// Pastikan kolom tambahan tersedia jika tabel lama sudah pernah dibuat sebelumnya
$cekKolomMhs = mysqli_query($koneksi, "SHOW COLUMNS FROM mahasiswa LIKE 'status_aktif'");
if ($cekKolomMhs && mysqli_num_rows($cekKolomMhs) === 0) {
    mysqli_query($koneksi, "ALTER TABLE mahasiswa ADD COLUMN status_aktif ENUM('Aktif', 'Cuti', 'Lulus') NOT NULL DEFAULT 'Aktif'");
    $logPesan[] = "Kolom 'status_aktif' ditambahkan ke tabel mahasiswa.";
}

$cekKolomDosen = mysqli_query($koneksi, "SHOW COLUMNS FROM dosen LIKE 'jabatan_fungsional'");
if ($cekKolomDosen && mysqli_num_rows($cekKolomDosen) === 0) {
    mysqli_query($koneksi, "ALTER TABLE dosen ADD COLUMN jabatan_fungsional VARCHAR(50) DEFAULT 'Asisten Ahli'");
    $logPesan[] = "Kolom 'jabatan_fungsional' ditambahkan ke tabel dosen.";
}

// Verifikasi struktur seluruh tabel yang dikelola oleh skema ini
$strukturTabel = [];
foreach (array_keys($sqlCreateTables) as $tbl) {
    $res = mysqli_query($koneksi, "DESCRIBE `$tbl`");
    if ($res) {
        $kolom = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $kolom[] = $row;
        }
        $strukturTabel[$tbl] = $kolom;
    }
}

mysqli_close($koneksi);

if ($isCli) {
    echo "=== TUGAS 3: SKEMA DATABASE AKADEMIK ===\n";
    foreach ($logPesan as $msg) {
        echo "- $msg\n";
    }
    echo "\n=== VERIFIKASI STRUKTUR TABEL ===\n";
    foreach ($strukturTabel as $tbl => $kolomList) {
        echo "\nTabel: $tbl (" . count($kolomList) . " kolom)\n";
        foreach ($kolomList as $col) {
            echo sprintf("  %-20s %-30s Key:%-4s Null:%s\n", $col['Field'], $col['Type'], $col['Key'] ?: '-', $col['Null']);
        }
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 3 - Skema Database Relasional</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 28px 16px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.45rem; }
        .log { background: #dcfce7; color: #166534; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; }
        .log ul { margin: 6px 0 0; padding-left: 18px; }
        h2 { font-size: 1.1rem; margin: 22px 0 8px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 0.9rem; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        th { background: #1e293b; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tugas 3: Pembuatan & Verifikasi Skema Database <code>akademik</code></h1>
        <div class="log">
            <strong>Status Eksekusi DDL:</strong>
            <ul>
                <?php foreach ($logPesan as $msg): ?>
                    <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php foreach ($strukturTabel as $tbl => $kolomList): ?>
            <h2>Tabel: <code><?= htmlspecialchars($tbl, ENT_QUOTES, 'UTF-8') ?></code> (<?= count($kolomList) ?> kolom)</h2>
            <table>
                <thead>
                    <tr>
                        <th>Field</th>
                        <th>Type</th>
                        <th>Null</th>
                        <th>Key</th>
                        <th>Default</th>
                        <th>Extra</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kolomList as $col): ?>
                        <tr>
                            <td><code><?= htmlspecialchars($col['Field'], ENT_QUOTES, 'UTF-8') ?></code></td>
                            <td><?= htmlspecialchars($col['Type'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($col['Null'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($col['Key'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($col['Default'] ?? 'NULL', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($col['Extra'] ?: '-', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endforeach; ?>
    </div>
</body>
</html>
