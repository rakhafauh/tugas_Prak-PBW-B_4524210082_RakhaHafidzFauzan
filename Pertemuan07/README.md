# Laporan Praktikum Pertemuan 7: Program Penjualan Produk dengan Arsitektur MVC

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Program:** [`penjualan-mvc/`](penjualan-mvc/)

---

## 1. Struktur Folder MVC

Struktur folder disusun persis mengikuti gambar tugas pada Classroom Pertemuan 7:

```text
penjualan-mvc/
├── controllers/
│   └── ProdukController.php
├── models/
│   └── ProdukModel.php
├── views/
│   └── produk/
│       ├── create.php
│       ├── edit.php
│       └── index.php
├── database.sql
├── index.php
└── koneksi.php
```

---

## 2. Alur Kerja dan Pembagian Tanggung Jawab

1. **`index.php` (Front Controller):** Menjadi pintu masuk tunggal aplikasi. Membaca parameter `?action=` (`index`, `create`, `store`, `edit`, `update`, `delete`) dan `?id=`, lalu memanggil method yang sesuai di `ProdukController`.
2. **`koneksi.php`:** Membuka koneksi MySQL ke database `penjualan_mvc`, mengatur charset `utf8mb4`, menyalakan session untuk flash message, serta otomatis menyiapkan database dan tabel `produk` apabila belum tersedia.
3. **`models/ProdukModel.php`:** Menangani seluruh query database dengan Prepared Statement (`getAll`, `findById`, `kodeSudahAda`, `create`, `update`, `delete`, dan `getStatistik`).
4. **`controllers/ProdukController.php`:** Menerima permintaan pengguna, menjalankan validasi input (kode produk unik, nama minimal 3 karakter, harga tidak negatif, stok bilangan bulat), menyimpan pesan status ke session, dan memanggil view yang tepat.
5. **`views/produk/` (`index.php`, `create.php`, `edit.php`):** Menampilkan daftar produk beserta ringkasan statistik (total jenis produk, total unit stok, estimasi nilai inventaris), fitur pencarian dan pengurutan harga/stok, serta form tambah dan ubah produk yang aman dengan `htmlspecialchars()`.

---

## 3. Struktur Database (`penjualan_mvc`)

Skrip SQL lengkap tersedia di [`penjualan-mvc/database.sql`](penjualan-mvc/database.sql). Tabel `produk` memiliki kolom:
- `id` (`INT UNSIGNED AUTO_INCREMENT PRIMARY KEY`)
- `kode_produk` (`VARCHAR(20) NOT NULL UNIQUE`)
- `nama_produk` (`VARCHAR(120) NOT NULL`)
- `kategori` (`VARCHAR(60) NOT NULL DEFAULT 'Umum'`)
- `harga` (`DECIMAL(12, 2) NOT NULL DEFAULT 0.00`)
- `stok` (`INT UNSIGNED NOT NULL DEFAULT 0`)
- `created_at` & `updated_at` (`TIMESTAMP`)

---

## 4. Screenshot Hasil Program dan Database

### Halaman Daftar Produk (`views/produk/index.php`)

![Daftar Produk MVC](screenshots/daftar_produk.png)

### Halaman Tambah Produk (`views/produk/create.php`)

![Tambah Produk MVC](screenshots/tambah_produk.png)

### Halaman Edit Produk (`views/produk/edit.php`)

![Edit Produk MVC](screenshots/edit_produk.png)

### Bukti Data Tersimpan di Database MySQL (`penjualan_mvc.produk`)

Data produk baru `PRD-006` (`Webcam Full HD 1080p`, harga `425000.00`, stok `12`) yang ditambahkan melalui form MVC terverifikasi masuk ke tabel `produk`:

![Bukti Database penjualan_mvc](screenshots/database_produk.png)
