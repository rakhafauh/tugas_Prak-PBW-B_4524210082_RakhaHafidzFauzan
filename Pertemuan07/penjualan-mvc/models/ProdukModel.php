<?php

class ProdukModel
{
    private mysqli $koneksi;

    public function __construct(mysqli $koneksi)
    {
        $this->koneksi = $koneksi;
    }

    public function getAll(string $keyword = '', string $sort = 'terbaru'): array
    {
        $orderMap = [
            'terbaru'        => 'id DESC',
            'nama_asc'       => 'nama_produk ASC',
            'harga_asc'      => 'harga ASC',
            'harga_desc'     => 'harga DESC',
            'stok_desc'      => 'stok DESC',
        ];
        $orderBy = $orderMap[$sort] ?? 'id DESC';

        $sql = "SELECT id, kode_produk, nama_produk, kategori, harga, stok, created_at FROM produk";
        $params = [];
        $types = '';

        if ($keyword !== '') {
            $sql .= " WHERE kode_produk LIKE ? OR nama_produk LIKE ? OR kategori LIKE ?";
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like];
            $types = 'sss';
        }

        $sql .= " ORDER BY $orderBy";

        $stmt = mysqli_prepare($this->koneksi, $sql);
        if (!empty($params)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
        mysqli_stmt_close($stmt);

        return $rows;
    }

    public function findById(int $id): ?array
    {
        $stmt = mysqli_prepare($this->koneksi, "SELECT * FROM produk WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result) ?: null;
        mysqli_stmt_close($stmt);

        return $row;
    }

    public function kodeSudahAda(string $kodeProduk, int $kecualiId = 0): bool
    {
        if ($kecualiId > 0) {
            $stmt = mysqli_prepare($this->koneksi, "SELECT id FROM produk WHERE kode_produk = ? AND id <> ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, 'si', $kodeProduk, $kecualiId);
        } else {
            $stmt = mysqli_prepare($this->koneksi, "SELECT id FROM produk WHERE kode_produk = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, 's', $kodeProduk);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($result) > 0;
        mysqli_stmt_close($stmt);

        return $exists;
    }

    public function create(string $kodeProduk, string $namaProduk, string $kategori, float $harga, int $stok): bool
    {
        $stmt = mysqli_prepare(
            $this->koneksi,
            "INSERT INTO produk (kode_produk, nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'sssdi', $kodeProduk, $namaProduk, $kategori, $harga, $stok);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function update(int $id, string $kodeProduk, string $namaProduk, string $kategori, float $harga, int $stok): bool
    {
        $stmt = mysqli_prepare(
            $this->koneksi,
            "UPDATE produk SET kode_produk = ?, nama_produk = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?"
        );
        mysqli_stmt_bind_param($stmt, 'sssdii', $kodeProduk, $namaProduk, $kategori, $harga, $stok, $id);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = mysqli_prepare($this->koneksi, "DELETE FROM produk WHERE id = ?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        return $ok;
    }

    public function getStatistik(): array
    {
        $res = mysqli_query(
            $this->koneksi,
            "SELECT COUNT(*) AS total_produk,
                    COALESCE(SUM(stok), 0) AS total_stok,
                    COALESCE(SUM(harga * stok), 0) AS nilai_inventaris
             FROM produk"
        );
        return mysqli_fetch_assoc($res) ?: [
            'total_produk'     => 0,
            'total_stok'       => 0,
            'nilai_inventaris' => 0,
        ];
    }
}
