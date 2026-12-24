# Laporan Praktikum Pertemuan 3: MySQL Dasar dan Skema Database Relasional

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Daftar File:** [`koneksi.php`](koneksi.php), [`tugas3.php`](tugas3.php)

---

## 1. Ringkasan Pengerjaan

Pada pertemuan ketiga, praktikum membahas pembuatan database `akademik` dan perancangan tabel relasional menggunakan `mysqli` di PHP. Di file [`tugas3.php`](tugas3.php), saya memperbaiki beberapa kekurangan dari pengerjaan awal (seperti array tabel tanpa key string, penamaan tabel `matakuliah` yang seharusnya `mata_kuliah`, serta constraint foreign key yang sempat terlewat), lalu menambahkan tabel relasional baru dan pengecekan struktur otomatis.

---

## 2. Modifikasi Bermakna yang Dibuat

1. **Penambahan tabel relasional ke-6 (`nilai`) dan kolom tambahan pada tabel existing.** Selain lima tabel dasar (`mahasiswa`, `dosen`, `mata_kuliah`, `krs`, `mk_krs`), saya menambahkan tabel `nilai` yang terhubung ke `mk_krs` dengan foreign key `fk_nilai_mk_krs` (`ON UPDATE CASCADE ON DELETE CASCADE`), kolom `nilai_angka DECIMAL(5,2)` ber-constraint `CHECK (nilai_angka BETWEEN 0 AND 100)`, `nilai_huruf ENUM`, dan `created_at`. Pada tabel `mahasiswa` saya tambahkan kolom `status_aktif`, sedangkan pada `dosen` ditambahkan `jabatan_fungsional`.
2. **Verifikasi otomatis struktur tabel (`DESCRIBE`) dengan dukungan output CLI dan HTML.** Setelah semua query `CREATE TABLE` dijalankan, program otomatis membaca struktur setiap tabel memakai perintah `DESCRIBE` lalu menampilkannya dalam bentuk teks rapi bila dijalankan via terminal (`php tugas3.php`) atau dalam bentuk tabel HTML saat dibuka di browser.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Koneksi dan pengaturan charset `utf8mb4` di `koneksi.php` (baris 1 sampai 12):** Membuka koneksi MySQL lokal lewat `mysqli_connect()` tanpa mencetak teks mentah agar tidak mengganggu header HTML atau format output CLI, lalu menetapkan charset `utf8mb4` supaya karakter teks tersimpan dengan benar.
2. **Pembuatan database idempoten di `tugas3.php` (baris 7 sampai 17):** Query `CREATE DATABASE IF NOT EXISTS akademik` diikuti `mysqli_select_db($koneksi, 'akademik')` memastikan skrip aman dijalankan berkali-kali tanpa error ketika database sudah ada.
3. **Associative array `$sqlCreateTables` di `tugas3.php` (baris 20 sampai 99):** Setiap query DDL dipasangkan dengan key string nama tabel (`'mahasiswa'`, `'dosen'`, `'mata_kuliah'`, `'krs'`, `'mk_krs'`, `'nilai'`). Saat dilooping dengan `foreach ($sqlCreateTables as $namaTabel => $query)`, log yang keluar menampilkan nama tabel asli, bukan angka indeks.
4. **Constraint relasional `UNIQUE`, `FOREIGN KEY`, dan `CHECK` di `tugas3.php` (baris 46 sampai 90):** Menjaga integritas data antar tabel, misalnya `uq_krs` agar mahasiswa tidak mengambil KRS ganda di semester dan tahun ajaran yang sama, `uq_mk_krs` agar mata kuliah tidak duplikat di satu KRS, `ON DELETE SET NULL` pada `fk_mk_dosen`, `ON DELETE RESTRICT` pada `fk_mk_krs_mk`, serta `CHECK (nilai_angka BETWEEN 0 AND 100)` pada tabel `nilai`.
5. **Pengecekan kolom otomatis dan query `DESCRIBE` di `tugas3.php` (baris 102 sampai 125):** Memastikan kolom tambahan tersedia bahkan jika tabel lama sudah pernah dibuat sebelumnya, lalu mengambil metadata kolom seluruh tabel untuk ditampilkan sebagai bukti verifikasi skema.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

**Sebelum modifikasi (`Contoh02.php` awal, terlihat indeks array `'0'` sampai `'4'` tercetak sebagai nama tabel):**

![Sebelum modifikasi Pertemuan 3](screenshots/sebelum_modifikasi.png)

**Sesudah modifikasi (`tugas3.php` dengan 6 tabel relasional dan verifikasi struktur kolom):**

![Sesudah modifikasi Pertemuan 3](screenshots/sesudah_modifikasi.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error / Masalah:** Pada pengerjaan awal `Contoh01.php` dan `Contoh02.php`, output menampilkan `Tabel '0' berhasil dibuat` sampai `Tabel '4'`, dan saat tabel `mk_krs` mengacu ke `mata_kuliah(id)` sempat muncul error MySQL `Failed to open the referenced table 'mata_kuliah'`.
- **Penyebab:** Array `$sqlCreateTables` sebelumnya ditulis tanpa key string sehingga PHP memberi key numerik `0..4`. Selain itu, nama tabel yang dibuat sebelumnya adalah `matakuliah` (tanpa garis bawah), berbeda dari nama tabel `mata_kuliah` yang dirujuk oleh constraint foreign key di modul.
- **Langkah Perbaikan:** Saya mengubah `$sqlCreateTables` menjadi associative array dengan key nama tabel asli dan menyeragamkan nama tabel menjadi `mata_kuliah` serta kolom foreign key menjadi `mata_kuliah_id`. Setelah dijalankan ulang via `php tugas3.php`, seluruh 6 tabel dan relasinya terbentuk tanpa error.
