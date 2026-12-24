<?php
require_once 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['flash_error'] = 'ID mahasiswa tidak valid.';
    header('Location: index.php');
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, nim, nama, email, prodi, angkatan, ipk FROM mahasiswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    $_SESSION['flash_error'] = 'Data mahasiswa tidak ditemukan.';
    header('Location: index.php');
    exit;
}

$errors = $_SESSION['crud_errors'] ?? [];
$old = $_SESSION['crud_old'] ?? [];
unset($_SESSION['crud_errors'], $_SESSION['crud_old']);

$nilai = [
    'nim'      => $old['nim'] ?? $data['nim'],
    'nama'     => $old['nama'] ?? $data['nama'],
    'email'    => $old['email'] ?? $data['email'],
    'prodi'    => $old['prodi'] ?? $data['prodi'],
    'angkatan' => $old['angkatan'] ?? $data['angkatan'],
    'ipk'      => $old['ipk'] ?? $data['ipk'],
];

$daftarProdi = [
    'Teknik Informatika',
    'Sistem Informasi',
    'Manajemen Informatika',
    'Teknik Komputer',
];
if (!in_array($nilai['prodi'], $daftarProdi, true)) {
    $daftarProdi[] = $nilai['prodi'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Ubah Data <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-800">
    <form action="update.php" method="POST"
          class="max-w-md mx-auto bg-white p-6 rounded-xl shadow-md flex flex-col">
        <h2 class="text-2xl font-bold mb-4 text-slate-900">
            Ubah Data <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>
        </h2>

        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 text-sm border border-red-200">
                <strong>Validasi gagal:</strong>
                <ul class="list-disc pl-5 mt-1">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">

        <label for="nim" class="text-sm font-semibold mb-1">NIM:</label>
        <input type="text" id="nim" name="nim" value="<?= htmlspecialchars($nilai['nim'], ENT_QUOTES, 'UTF-8') ?>" required
               class="mb-4 p-2 border border-slate-300 rounded-lg">

        <label for="nama" class="text-sm font-semibold mb-1">Nama:</label>
        <input type="text" id="nama" name="nama" value="<?= htmlspecialchars($nilai['nama'], ENT_QUOTES, 'UTF-8') ?>" required
               class="mb-4 p-2 border border-slate-300 rounded-lg">

        <label for="email" class="text-sm font-semibold mb-1">Email:</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($nilai['email'], ENT_QUOTES, 'UTF-8') ?>" required
               class="mb-4 p-2 border border-slate-300 rounded-lg">

        <label for="prodi" class="text-sm font-semibold mb-1">Program Studi:</label>
        <select id="prodi" name="prodi" required class="mb-4 p-2 border border-slate-300 rounded-lg bg-white">
            <?php foreach ($daftarProdi as $p): ?>
                <option value="<?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>"
                    <?= ($nilai['prodi'] === $p) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="angkatan" class="text-sm font-semibold mb-1">Angkatan:</label>
        <input type="number" id="angkatan" name="angkatan" min="2018" max="2030"
               value="<?= htmlspecialchars((string) $nilai['angkatan'], ENT_QUOTES, 'UTF-8') ?>" required
               class="mb-4 p-2 border border-slate-300 rounded-lg">

        <label for="ipk" class="text-sm font-semibold mb-1">IPK (0.00 - 4.00):</label>
        <input type="number" id="ipk" name="ipk" step="0.01" min="0" max="4"
               value="<?= htmlspecialchars((string) $nilai['ipk'], ENT_QUOTES, 'UTF-8') ?>" required
               class="mb-6 p-2 border border-slate-300 rounded-lg">

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg cursor-pointer">
                Simpan Perubahan
            </button>
            <a href="index.php" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold rounded-lg text-center">
                Batal
            </a>
        </div>
    </form>
</body>
</html>
