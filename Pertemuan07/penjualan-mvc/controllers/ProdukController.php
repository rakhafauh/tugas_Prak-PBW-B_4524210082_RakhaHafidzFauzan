<?php
require_once __DIR__ . '/../models/ProdukModel.php';

class ProdukController
{
    private ProdukModel $model;

    public function __construct(mysqli $koneksi)
    {
        $this->model = new ProdukModel($koneksi);
    }

    public function index(): void
    {
        $keyword = trim($_GET['q'] ?? '');
        $sort = trim($_GET['sort'] ?? 'terbaru');

        $daftarProduk = $this->model->getAll($keyword, $sort);
        $statistik = $this->model->getStatistik();

        $flashSuccess = $_SESSION['mvc_success'] ?? '';
        $flashError = $_SESSION['mvc_error'] ?? '';
        unset($_SESSION['mvc_success'], $_SESSION['mvc_error']);

        include __DIR__ . '/../views/produk/index.php';
    }

    public function create(): void
    {
        $errors = $_SESSION['mvc_errors'] ?? [];
        $old = $_SESSION['mvc_old'] ?? [];
        unset($_SESSION['mvc_errors'], $_SESSION['mvc_old']);

        include __DIR__ . '/../views/produk/create.php';
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $input = $this->ambilInput();
        $errors = $this->validasiInput($input);

        if (!empty($errors)) {
            $_SESSION['mvc_errors'] = $errors;
            $_SESSION['mvc_old'] = $input;
            header('Location: index.php?action=create');
            exit;
        }

        $berhasil = $this->model->create(
            $input['kode_produk'],
            $input['nama_produk'],
            $input['kategori'],
            (float) $input['harga'],
            (int) $input['stok']
        );

        if ($berhasil) {
            $_SESSION['mvc_success'] = "Produk '{$input['nama_produk']}' berhasil ditambahkan.";
        } else {
            $_SESSION['mvc_error'] = 'Gagal menyimpan data produk ke database.';
        }

        header('Location: index.php');
        exit;
    }

    public function edit(int $id): void
    {
        $produk = $this->model->findById($id);
        if (!$produk) {
            $_SESSION['mvc_error'] = 'Produk tidak ditemukan.';
            header('Location: index.php');
            exit;
        }

        $errors = $_SESSION['mvc_errors'] ?? [];
        $old = $_SESSION['mvc_old'] ?? [];
        unset($_SESSION['mvc_errors'], $_SESSION['mvc_old']);

        include __DIR__ . '/../views/produk/edit.php';
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
            header('Location: index.php');
            exit;
        }

        $produk = $this->model->findById($id);
        if (!$produk) {
            $_SESSION['mvc_error'] = 'Produk tidak ditemukan.';
            header('Location: index.php');
            exit;
        }

        $input = $this->ambilInput();
        $errors = $this->validasiInput($input, $id);

        if (!empty($errors)) {
            $_SESSION['mvc_errors'] = $errors;
            $_SESSION['mvc_old'] = $input;
            header('Location: index.php?action=edit&id=' . $id);
            exit;
        }

        $berhasil = $this->model->update(
            $id,
            $input['kode_produk'],
            $input['nama_produk'],
            $input['kategori'],
            (float) $input['harga'],
            (int) $input['stok']
        );

        if ($berhasil) {
            $_SESSION['mvc_success'] = "Data produk '{$input['nama_produk']}' berhasil diperbarui.";
        } else {
            $_SESSION['mvc_error'] = 'Gagal memperbarui data produk.';
        }

        header('Location: index.php');
        exit;
    }

    public function delete(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $id <= 0) {
            $_SESSION['mvc_error'] = 'Permintaan hapus tidak valid.';
            header('Location: index.php');
            exit;
        }

        if ($this->model->delete($id)) {
            $_SESSION['mvc_success'] = 'Produk berhasil dihapus.';
        } else {
            $_SESSION['mvc_error'] = 'Produk gagal dihapus atau sudah tidak ada.';
        }

        header('Location: index.php');
        exit;
    }

    private function ambilInput(): array
    {
        return [
            'kode_produk' => strtoupper(trim($_POST['kode_produk'] ?? '')),
            'nama_produk' => trim($_POST['nama_produk'] ?? ''),
            'kategori'    => trim($_POST['kategori'] ?? 'Umum'),
            'harga'       => trim($_POST['harga'] ?? ''),
            'stok'        => trim($_POST['stok'] ?? ''),
        ];
    }

    private function validasiInput(array $input, int $kecualiId = 0): array
    {
        $errors = [];

        if ($input['kode_produk'] === '' || strlen($input['kode_produk']) > 20) {
            $errors[] = 'Kode produk wajib diisi (maksimal 20 karakter).';
        } elseif ($this->model->kodeSudahAda($input['kode_produk'], $kecualiId)) {
            $errors[] = 'Kode produk sudah dipakai produk lain.';
        }

        if ($input['nama_produk'] === '' || strlen($input['nama_produk']) < 3) {
            $errors[] = 'Nama produk wajib diisi minimal 3 karakter.';
        }

        if ($input['kategori'] === '') {
            $errors[] = 'Kategori produk wajib diisi.';
        }

        if (!is_numeric($input['harga']) || (float) $input['harga'] < 0) {
            $errors[] = 'Harga harus berupa angka dan tidak boleh negatif.';
        }

        if (!ctype_digit($input['stok']) || (int) $input['stok'] < 0) {
            $errors[] = 'Stok harus berupa bilangan bulat 0 atau lebih.';
        }

        return $errors;
    }
}
