# Tugas Praktikum Pemrograman Berbasis Web (PBW B)

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Repositori:** `tugas_Prak-PBW-B_4524210082_RakhaHafidzFauzan`

Repositori ini berisi seluruh pengerjaan tugas praktikum Pemrograman Berbasis Web dari Pertemuan 1 sampai Pertemuan 10, disesuaikan dengan instruksi di materi PDF maupun Google Classroom. Setiap folder pertemuan sudah dilengkapi kode program, folder `screenshots/`, dan laporan praktikum pada `README.md`.

---

## Daftar Isi Tugas Per Pertemuan

| Pertemuan | Topik | Folder / File Utama | Laporan |
|---|---|---|---|
| **Pertemuan 1** | Dasar PHP (Kalkulator & Biodata) | [`Pertemuan01/kalkulator.php`](Pertemuan01/kalkulator.php), [`Pertemuan01/biodata.php`](Pertemuan01/biodata.php) | [README Pertemuan 1](Pertemuan01/README.md) |
| **Pertemuan 2** | OOP PHP (Interface, Enkapsulasi, Inheritance, Polimorfisme) | [`Pertemuan02/identitas.php`](Pertemuan02/identitas.php), [`Pertemuan02/hitung.php`](Pertemuan02/hitung.php) | [README Pertemuan 2](Pertemuan02/README.md) |
| **Pertemuan 3** | MySQL Dasar & Skema Database Relasional | [`Pertemuan03/tugas3.php`](Pertemuan03/tugas3.php), [`Pertemuan03/koneksi.php`](Pertemuan03/koneksi.php) | [README Pertemuan 3](Pertemuan03/README.md) |
| **Pertemuan 4** | Query Dasar & Lanjutan MySQL (`HAVING`, `INNER JOIN`, Prepared Statement) | [`Pertemuan04/tugas4.php`](Pertemuan04/tugas4.php), [`Pertemuan04/koneksi.php`](Pertemuan04/koneksi.php) | [README Pertemuan 4](Pertemuan04/README.md) |
| **Pertemuan 5** | Integrasi PHP dan MySQL | [`Pertemuan05/tugas pertemuan 5/`](Pertemuan05/tugas%20pertemuan%205/) | [README Pertemuan 5](Pertemuan05/README.md) |
| **Pertemuan 6** | CRUD PHP Native + Keamanan (Prepared Statement, Validasi, Filter) | [`Pertemuan06/tugas pertemuan 6/`](Pertemuan06/tugas%20pertemuan%206/) | [README Pertemuan 6](Pertemuan06/README.md) |
| **Pertemuan 7** | Arsitektur MVC PHP Native (Aplikasi Penjualan Produk) | [`Pertemuan07/penjualan-mvc/`](Pertemuan07/penjualan-mvc/) | [README Pertemuan 7](Pertemuan07/README.md) |
| **Pertemuan 8** | CodeIgniter 4: Modul CRUD Mahasiswa + Validation Rules | [`Pertemuan08/p8-akademik-ci4/`](Pertemuan08/p8-akademik-ci4/) | [README Pertemuan 8](Pertemuan08/README.md) |
| **Pertemuan 9** | Desain Web Responsif di CodeIgniter 4 (CSS Murni) | [`Pertemuan09/p9-akademik-ci4/`](Pertemuan09/p9-akademik-ci4/) | [README Pertemuan 9](Pertemuan09/README.md) |
| **Pertemuan 10** | Redesign Aplikasi Akademik CI4 dengan Bootstrap 5 | [`Pertemuan10/p10-akademik-ci4/`](Pertemuan10/p10-akademik-ci4/) | [README Pertemuan 10](Pertemuan10/README.md) |

---

## Panduan Singkat Menjalankan Proyek

1. **Prasyarat:** PHP 8.2+ (ekstensi `intl`, `mbstring`, `mysqli`, `xml`, `zip` aktif), MySQL/MariaDB pada port `3306`, dan Composer.
2. **Inisialisasi Database Akademik (Pertemuan 3 sampai 10):**
   ```bash
   php Pertemuan03/tugas3.php
   php Pertemuan04/tugas4.php
   ```
3. **Database Penjualan MVC (Pertemuan 7):**
   Impor file [`Pertemuan07/penjualan-mvc/database.sql`](Pertemuan07/penjualan-mvc/database.sql) ke MySQL (atau buka `Pertemuan07/penjualan-mvc/index.php` agar tabel dibuat otomatis).
4. **Menjalankan Proyek CodeIgniter 4 (Pertemuan 8, 9, atau 10):**
   ```bash
   cd Pertemuan10/p10-akademik-ci4
   composer install
   copy env .env
   ```
   Aktifkan `CI_ENVIRONMENT = development` dan konfigurasi database `akademik` pada file `.env`, lalu jalankan:
   ```bash
   php spark serve
   ```
