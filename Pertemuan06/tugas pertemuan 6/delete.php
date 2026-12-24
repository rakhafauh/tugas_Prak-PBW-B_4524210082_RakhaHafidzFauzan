<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash_error'] = 'Penghapusan data harus melalui metode POST.';
    header('Location: index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = 'ID mahasiswa tidak valid.';
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    $_SESSION['flash_success'] = 'Data mahasiswa berhasil dihapus.';
} else {
    $_SESSION['flash_error'] = 'Data mahasiswa tidak ditemukan atau gagal dihapus.';
}

mysqli_stmt_close($stmt);
header('Location: index.php');
exit;
