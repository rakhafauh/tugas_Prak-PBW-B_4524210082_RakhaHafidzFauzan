<?php
require_once 'koneksi.php';

$keyword = trim($_GET['q'] ?? '');
$filterProdi = trim($_GET['prodi'] ?? '');

$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

// Ambil daftar prodi unik untuk dropdown filter
$daftarProdi = [];
$resProdi = mysqli_query($koneksi, "SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi ASC");
while ($p = mysqli_fetch_assoc($resProdi)) {
    $daftarProdi[] = $p['prodi'];
}

// Query aman dengan Prepared Statement untuk pencarian & filter prodi
$conditions = [];
$params = [];
$types = '';

if ($keyword !== '') {
    $conditions[] = "(nim LIKE ? OR nama LIKE ?)";
    $like = '%' . $keyword . '%';
    $params[] = $like;
    $params[] = $like;
    $types .= 'ss';
}

if ($filterProdi !== '') {
    $conditions[] = "prodi = ?";
    $params[] = $filterProdi;
    $types .= 's';
}

$sql = "SELECT id, nim, nama, email, prodi, angkatan, ipk FROM mahasiswa";
if (!empty($conditions)) {
    $sql .= " WHERE " . implode(' AND ', $conditions);
}
$sql .= " ORDER BY id DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$mahasiswa = [];
$totalIpk = 0.0;
while ($row = mysqli_fetch_assoc($result)) {
    $mahasiswa[] = $row;
    $totalIpk += (float) $row['ipk'];
}
mysqli_stmt_close($stmt);

$jumlahData = count($mahasiswa);
$rataIpk = $jumlahData > 0 ? number_format($totalIpk / $jumlahData, 2) : '0.00';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>CRUD Mahasiswa - Tugas Pertemuan 6</title>
</head>
<body class="bg-slate-100 p-6 font-sans text-slate-800">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
            <div>
                <h2 class="text-2xl font-bold text-slate-900">Data Mahasiswa</h2>
                <p class="text-sm text-slate-500">Tugas Pertemuan 6: CRUD PHP Native dengan Prepared Statement, Validasi, dan Filter</p>
            </div>
            <a href="create.php"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                + Tambah Mahasiswa
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="text-xs uppercase tracking-wide text-blue-700 font-semibold">Jumlah Mahasiswa Ditampilkan</div>
                <div class="text-2xl font-bold text-blue-900 mt-1"><?= $jumlahData ?></div>
            </div>
            <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                <div class="text-xs uppercase tracking-wide text-emerald-700 font-semibold">Rata-rata IPK</div>
                <div class="text-2xl font-bold text-emerald-900 mt-1"><?= htmlspecialchars($rataIpk, ENT_QUOTES, 'UTF-8') ?></div>
            </div>
        </div>

        <?php if ($flashSuccess !== ''): ?>
            <div class="mb-4 p-3 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200">
                <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($flashError !== ''): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
                <?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="get" class="flex flex-wrap gap-3 mb-5">
            <input type="text" name="q" placeholder="Cari berdasarkan NIM atau nama..."
                   value="<?= htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8') ?>"
                   class="flex-1 min-w-[220px] p-2 border border-slate-300 rounded-lg">
            <select name="prodi" class="p-2 border border-slate-300 rounded-lg bg-white">
                <option value="">Semua Program Studi</option>
                <?php foreach ($daftarProdi as $p): ?>
                    <option value="<?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>"
                        <?= ($filterProdi === $p) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg font-medium">
                Cari / Filter
            </button>
            <?php if ($keyword !== '' || $filterProdi !== ''): ?>
                <a href="index.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-4 py-2 rounded-lg font-medium">
                    Reset
                </a>
            <?php endif; ?>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-slate-200 text-left text-sm">
                <thead class="bg-slate-800 text-white">
                    <tr>
                        <th class="border border-slate-700 p-3">No</th>
                        <th class="border border-slate-700 p-3">NIM</th>
                        <th class="border border-slate-700 p-3">Nama</th>
                        <th class="border border-slate-700 p-3">Email</th>
                        <th class="border border-slate-700 p-3">Prodi</th>
                        <th class="border border-slate-700 p-3">Angkatan</th>
                        <th class="border border-slate-700 p-3">IPK</th>
                        <th class="border border-slate-700 p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($mahasiswa)): ?>
                        <tr>
                            <td colspan="8" class="border border-slate-200 p-6 text-center text-slate-500">
                                Tidak ada data mahasiswa yang sesuai.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($mahasiswa as $idx => $data): ?>
                            <tr class="hover:bg-slate-50 transition">
                                <td class="border border-slate-200 p-3"><?= $idx + 1 ?></td>
                                <td class="border border-slate-200 p-3 font-mono"><?= htmlspecialchars($data['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3 font-medium"><?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3"><?= htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3"><?= htmlspecialchars($data['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3"><?= htmlspecialchars((string) $data['angkatan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3 font-semibold"><?= htmlspecialchars($data['ipk'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="border border-slate-200 p-3 text-center whitespace-nowrap">
                                    <a href="edit.php?id=<?= (int) $data['id'] ?>"
                                       class="inline-block bg-amber-500 hover:bg-amber-600 text-white px-3 py-1 rounded text-xs font-semibold">
                                        Edit
                                    </a>
                                    <form action="delete.php" method="post" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data <?= htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8') ?>?')">
                                        <input type="hidden" name="id" value="<?= (int) $data['id'] ?>">
                                        <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-semibold cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
