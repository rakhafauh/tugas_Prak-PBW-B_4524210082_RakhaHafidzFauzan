<?php
require_once 'koneksi.php';

$isCli = (PHP_SAPI === 'cli');
$logs = [];

// 1. INSERT IGNORE data mahasiswa lintas 3 program studi
$sqlInsertMhs = "INSERT IGNORE INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES
    ('4524210082', 'Rakha Hafidz Fauzan', 'rakha@kampus.ac.id', 'Teknik Informatika', 2024, 3.85),
    ('2026001', 'Andi Pratama', 'andi@kampus.ac.id', 'Teknik Informatika', 2026, 3.75),
    ('2026002', 'Siti Rahma', 'siti@kampus.ac.id', 'Sistem Informasi', 2026, 3.82),
    ('2025003', 'Budi Santoso', 'budi@kampus.ac.id', 'Teknik Informatika', 2025, 3.20),
    ('2025004', 'Dewi Lestari', 'dewi@kampus.ac.id', 'Sistem Informasi', 2025, 3.64),
    ('2024005', 'Fajar Nugroho', 'fajar@kampus.ac.id', 'Manajemen Informatika', 2024, 3.35)";

if (mysqli_query($koneksi, $sqlInsertMhs)) {
    $logs[] = '[INSERT Mahasiswa] Query berhasil dijalankan (baris baru: ' . mysqli_affected_rows($koneksi) . ').';
} else {
    $logs[] = '[ERROR INSERT Mahasiswa] ' . mysqli_error($koneksi);
}

// Seed data dosen dan mata kuliah untuk kebutuhan query JOIN
$sqlInsertDosen = "INSERT IGNORE INTO dosen (nidn, nama, email) VALUES
    ('0301018501', 'Dr. Hendra Wijaya', 'hendra@kampus.ac.id'),
    ('0302058802', 'Rina Kartika, M.Kom', 'rina@kampus.ac.id')";
mysqli_query($koneksi, $sqlInsertDosen);

$resDosen = mysqli_query($koneksi, "SELECT id, nidn FROM dosen WHERE nidn IN ('0301018501', '0302058802')");
$mapDosen = [];
while ($d = mysqli_fetch_assoc($resDosen)) {
    $mapDosen[$d['nidn']] = (int) $d['id'];
}

if (isset($mapDosen['0301018501'], $mapDosen['0302058802'])) {
    $d1 = $mapDosen['0301018501'];
    $d2 = $mapDosen['0302058802'];
    $sqlInsertMk = "INSERT IGNORE INTO mata_kuliah (kode_mk, nama_mk, sks, dosen_id) VALUES
        ('IF301', 'Pemrograman Berbasis Web', 3, $d1),
        ('IF302', 'Basis Data Relasional', 3, $d2),
        ('IF305', 'Rekayasa Perangkat Lunak', 3, $d1)";
    mysqli_query($koneksi, $sqlInsertMk);
    $logs[] = '[INSERT Dosen & Mata Kuliah] Data relasi siap digunakan untuk query JOIN.';
}

// 2. SELECT & WHERE: Mahasiswa berprestasi (IPK >= 3.50)
$mhsBerprestasi = [];
$resSelect = mysqli_query($koneksi, "SELECT nim, nama, prodi, angkatan, ipk
    FROM mahasiswa
    WHERE ipk >= 3.50
    ORDER BY ipk DESC, nama ASC
    LIMIT 10");
while ($row = mysqli_fetch_assoc($resSelect)) {
    $mhsBerprestasi[] = $row;
}

// 3. Modifikasi 2: UPDATE aman menggunakan Prepared Statement + cek affected_rows
$ipkBaru = 3.40;
$nimTarget = '2025003';
$stmtUpdate = mysqli_prepare($koneksi, "UPDATE mahasiswa SET ipk = ? WHERE nim = ?");
mysqli_stmt_bind_param($stmtUpdate, 'ds', $ipkBaru, $nimTarget);
mysqli_stmt_execute($stmtUpdate);
$jumlahDiubah = mysqli_stmt_affected_rows($stmtUpdate);
mysqli_stmt_close($stmtUpdate);
$logs[] = "[UPDATE Prepared Statement] NIM $nimTarget diubah ke IPK 3.40 (baris berubah: $jumlahDiubah).";

// 4. Modifikasi 1A: GROUP BY + HAVING + MIN/MAX/AVG per prodi
$rekapProdi = [];
$sqlRekap = "SELECT prodi,
                    COUNT(*) AS jumlah,
                    ROUND(AVG(ipk), 2) AS rata_ipk,
                    MIN(ipk) AS ipk_terendah,
                    MAX(ipk) AS ipk_tertinggi
             FROM mahasiswa
             GROUP BY prodi
             HAVING AVG(ipk) >= 3.30
             ORDER BY rata_ipk DESC";
$resRekap = mysqli_query($koneksi, $sqlRekap);
while ($row = mysqli_fetch_assoc($resRekap)) {
    $rekapProdi[] = $row;
}

// 5. Modifikasi 1B: INNER JOIN antara mata_kuliah dan dosen
$daftarMk = [];
$sqlJoin = "SELECT mk.kode_mk, mk.nama_mk, mk.sks, d.nama AS nama_dosen, d.nidn
            FROM mata_kuliah mk
            INNER JOIN dosen d ON mk.dosen_id = d.id
            ORDER BY mk.kode_mk ASC";
$resJoin = mysqli_query($koneksi, $sqlJoin);
while ($row = mysqli_fetch_assoc($resJoin)) {
    $daftarMk[] = $row;
}

// 6. Verifikasi & DELETE aman (menggunakan data dummy uji agar data utama tetap bersih)
$nimHapus = '2025003';
$stmtCek = mysqli_prepare($koneksi, "SELECT nim, nama, ipk FROM mahasiswa WHERE nim = ?");
mysqli_stmt_bind_param($stmtCek, 's', $nimHapus);
mysqli_stmt_execute($stmtCek);
$resCek = mysqli_stmt_get_result($stmtCek);
$dataSebelumHapus = mysqli_fetch_assoc($resCek);
mysqli_stmt_close($stmtCek);

if ($dataSebelumHapus) {
    $stmtDel = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE nim = ?");
    mysqli_stmt_bind_param($stmtDel, 's', $nimHapus);
    mysqli_stmt_execute($stmtDel);
    $jumlahHapus = mysqli_stmt_affected_rows($stmtDel);
    mysqli_stmt_close($stmtDel);
    $logs[] = "[DELETE Prepared Statement] Data {$dataSebelumHapus['nim']} ({$dataSebelumHapus['nama']}, IPK {$dataSebelumHapus['ipk']}) berhasil dihapus (baris terhapus: $jumlahHapus).";
} else {
    $logs[] = "[DELETE] Data NIM $nimHapus tidak ditemukan.";
}

mysqli_close($koneksi);

if ($isCli) {
    echo "=== TUGAS 4: QUERY DASAR & LANJUTAN MYSQL ===\n";
    foreach ($logs as $l) {
        echo "$l\n";
    }
    echo "\n--- Mahasiswa IPK >= 3.50 ---\n";
    foreach ($mhsBerprestasi as $m) {
        echo sprintf("%s | %-22s | %-22s | IPK: %s\n", $m['nim'], $m['nama'], $m['prodi'], $m['ipk']);
    }
    echo "\n--- Rekap Per Prodi (HAVING AVG >= 3.30) ---\n";
    foreach ($rekapProdi as $r) {
        echo sprintf("%-22s | Jumlah: %d | Rata: %s | Min: %s | Max: %s\n", $r['prodi'], $r['jumlah'], $r['rata_ipk'], $r['ipk_terendah'], $r['ipk_tertinggi']);
    }
    echo "\n--- Daftar Mata Kuliah & Dosen (INNER JOIN) ---\n";
    foreach ($daftarMk as $mk) {
        echo sprintf("%s | %-28s | %d SKS | %s (%s)\n", $mk['kode_mk'], $mk['nama_mk'], $mk['sks'], $mk['nama_dosen'], $mk['nidn']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 4 - Query Dasar & Lanjutan MySQL</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; padding: 28px 16px; }
        .container { max-width: 980px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; font-size: 1.45rem; }
        h2 { font-size: 1.1rem; margin: 22px 0 8px; }
        .log { background: #eff6ff; color: #1e3a8a; padding: 14px 18px; border-radius: 8px; }
        .log ul { margin: 6px 0 0; padding-left: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; font-size: 0.92rem; }
        th, td { border: 1px solid #e2e8f0; padding: 9px 11px; text-align: left; }
        th { background: #0f172a; color: #fff; }
        tr:nth-child(even) { background: #f8fafc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tugas 4: Query Dasar & Lanjutan MySQL (Database <code>akademik</code>)</h1>
        <div class="log">
            <strong>Log Eksekusi Query:</strong>
            <ul>
                <?php foreach ($logs as $l): ?>
                    <li><?= htmlspecialchars($l, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <h2>1. Mahasiswa Berprestasi (WHERE IPK &gt;= 3.50, ORDER BY IPK DESC)</h2>
        <table>
            <thead>
                <tr><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Angkatan</th><th>IPK</th></tr>
            </thead>
            <tbody>
                <?php foreach ($mhsBerprestasi as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($m['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($m['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $m['angkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><strong><?= htmlspecialchars($m['ipk'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>2. Rekap Per Program Studi (GROUP BY + HAVING AVG(ipk) &gt;= 3.30)</h2>
        <table>
            <thead>
                <tr><th>Program Studi</th><th>Jumlah Mahasiswa</th><th>Rata-rata IPK</th><th>IPK Terendah</th><th>IPK Tertinggi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rekapProdi as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $r['jumlah'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><strong><?= htmlspecialchars($r['rata_ipk'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                        <td><?= htmlspecialchars($r['ipk_terendah'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($r['ipk_tertinggi'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>3. Daftar Mata Kuliah & Dosen Pengampu (INNER JOIN)</h2>
        <table>
            <thead>
                <tr><th>Kode MK</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Dosen Pengampu</th><th>NIDN</th></tr>
            </thead>
            <tbody>
                <?php foreach ($daftarMk as $mk): ?>
                    <tr>
                        <td><?= htmlspecialchars($mk['kode_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mk['nama_mk'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $mk['sks'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mk['nama_dosen'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($mk['nidn'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
