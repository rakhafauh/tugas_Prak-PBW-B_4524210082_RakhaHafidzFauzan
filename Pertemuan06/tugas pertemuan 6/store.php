<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$prodi = trim($_POST['prodi'] ?? '');
$angkatanRaw = trim($_POST['angkatan'] ?? '');
$ipkRaw = trim($_POST['ipk'] ?? '');

$errors = [];

if ($nim === '' || strlen($nim) < 5 || strlen($nim) > 20) {
    $errors[] = 'NIM wajib diisi (5-20 karakter).';
}
if ($nama === '' || strlen($nama) < 3) {
    $errors[] = 'Nama wajib diisi minimal 3 karakter.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Email tidak valid.';
}
if ($prodi === '') {
    $errors[] = 'Program studi wajib dipilih.';
}
if (!ctype_digit($angkatanRaw) || (int) $angkatanRaw < 2018 || (int) $angkatanRaw > 2030) {
    $errors[] = 'Angkatan harus di antara 2018 sampai 2030.';
}
if (!is_numeric($ipkRaw) || (float) $ipkRaw < 0.0 || (float) $ipkRaw > 4.0) {
    $errors[] = 'IPK harus berada pada rentang 0.00 sampai 4.00.';
}

if (empty($errors)) {
    $stmtCek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE nim = ? OR email = ? LIMIT 1");
    mysqli_stmt_bind_param($stmtCek, 'ss', $nim, $email);
    mysqli_stmt_execute($stmtCek);
    $resCek = mysqli_stmt_get_result($stmtCek);
    if (mysqli_num_rows($resCek) > 0) {
        $errors[] = 'NIM atau email sudah dipakai mahasiswa lain.';
    }
    mysqli_stmt_close($stmtCek);
}

if (!empty($errors)) {
    $_SESSION['crud_errors'] = $errors;
    $_SESSION['crud_old'] = [
        'nim' => $nim,
        'nama' => $nama,
        'email' => $email,
        'prodi' => $prodi,
        'angkatan' => $angkatanRaw,
        'ipk' => $ipkRaw,
    ];
    header('Location: create.php');
    exit;
}

$angkatan = (int) $angkatanRaw;
$ipk = (float) $ipkRaw;

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO mahasiswa (nim, nama, email, prodi, angkatan, ipk) VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'ssssid', $nim, $nama, $email, $prodi, $angkatan, $ipk);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['flash_success'] = "Data mahasiswa $nama berhasil ditambahkan.";
} else {
    $_SESSION['flash_error'] = 'Gagal menyimpan data: ' . mysqli_error($koneksi);
}

mysqli_stmt_close($stmt);
header('Location: index.php');
exit;
