<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$nim = trim($_POST['nim'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$prodi = trim($_POST['prodi'] ?? '');
$angkatanRaw = trim($_POST['angkatan'] ?? '');
$ipkRaw = trim($_POST['ipk'] ?? '');

if ($id <= 0) {
    $_SESSION['flash_error'] = 'ID mahasiswa tidak valid.';
    header('Location: index.php');
    exit;
}

$errors = [];
if ($nim === '' || strlen($nim) < 5 || strlen($nim) > 20) {
    $errors[] = 'NIM wajib diisi (5-20 karakter).';
}
if ($nama === '' || strlen($nama) < 3) {
    $errors[] = 'Nama wajib diisi minimal 3 karakter.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Format email tidak valid.';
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
    $stmtCek = mysqli_prepare($koneksi, "SELECT id FROM mahasiswa WHERE (nim = ? OR email = ?) AND id <> ? LIMIT 1");
    mysqli_stmt_bind_param($stmtCek, 'ssi', $nim, $email, $id);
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
    header('Location: edit.php?id=' . $id);
    exit;
}

$angkatan = (int) $angkatanRaw;
$ipk = (float) $ipkRaw;

$stmt = mysqli_prepare(
    $koneksi,
    "UPDATE mahasiswa SET nim = ?, nama = ?, email = ?, prodi = ?, angkatan = ?, ipk = ? WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, 'ssssidi', $nim, $nama, $email, $prodi, $angkatan, $ipk, $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['flash_success'] = "Data mahasiswa $nama berhasil diperbarui.";
} else {
    $_SESSION['flash_error'] = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
}

mysqli_stmt_close($stmt);
header('Location: index.php');
exit;
