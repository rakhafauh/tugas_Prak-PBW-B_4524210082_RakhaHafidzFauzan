# Laporan Praktikum Pertemuan 4: Query Dasar dan Lanjutan MySQL

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Daftar File:** [`koneksi.php`](koneksi.php), [`tugas4.php`](tugas4.php)

---

## 1. Ringkasan Pengerjaan

Pada pertemuan keempat, saya mengerjakan seluruh rangkaian query dasar MySQL di [`tugas4.php`](tugas4.php), mulai dari `INSERT IGNORE`, `SELECT` dengan `WHERE`/`ORDER BY`/`LIMIT`, `UPDATE`, `GROUP BY`, verifikasi data sebelum hapus, sampai `DELETE`. Skrip bisa dijalankan lewat CLI (`php tugas4.php`) maupun dibuka langsung melalui browser.

---

## 2. Modifikasi Bermakna yang Dibuat

1. **Query agregasi lanjutan (`GROUP BY ... HAVING` dengan `MIN`/`MAX`/`AVG`) dan `INNER JOIN` antar tabel.** Selain rekap jumlah dan rata-rata IPK per prodi, saya menambahkan klausa `HAVING AVG(ipk) >= 3.30` beserta nilai IPK terendah dan tertinggi di tiap prodi. Saya juga mengisi data tabel `dosen` dan `mata_kuliah`, lalu menjalankan `INNER JOIN` untuk menampilkan daftar mata kuliah beserta nama dosen dan NIDN pengampunya.
2. **Keamanan query memakai Prepared Statement dan pengecekan `affected_rows`.** Pada proses `UPDATE`, verifikasi `SELECT`, dan `DELETE`, query tidak lagi memakai interpolasi string langsung, tetapi sudah menggunakan `mysqli_prepare()` dan `mysqli_stmt_bind_param()`. Program juga menampilkan jumlah baris yang benar-benar berubah lewat `mysqli_stmt_affected_rows()`.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Query `INSERT IGNORE` data mahasiswa di `tugas4.php` (baris 8 sampai 20):** Memasukkan enam data mahasiswa lintas tiga program studi. Penggunaan `IGNORE` mencegah skrip error ketika dijalankan lebih dari sekali karena kolom `nim` dan `email` memiliki constraint `UNIQUE`.
2. **Seleksi mahasiswa berprestasi dengan `WHERE`, `ORDER BY`, dan `LIMIT` di `tugas4.php` (baris 46 sampai 54):** Menyaring mahasiswa dengan `ipk >= 3.50`, mengurutkannya dari IPK tertinggi lalu nama secara alfabetis, dan membatasi hasil maksimal 10 baris.
3. **Update data aman dengan Prepared Statement di `tugas4.php` (baris 57 sampai 64):** Mengubah IPK mahasiswa NIM `2025003` menjadi `3.40` memakai parameter terikat (`'ds'` untuk double dan string), lalu mengecek jumlah baris yang berubah agar status update akurat.
4. **Agregasi `GROUP BY` + `HAVING` di `tugas4.php` (baris 67 sampai 80):** Mengelompokkan data per program studi untuk menghitung `COUNT(*)`, `ROUND(AVG(ipk), 2)`, `MIN(ipk)`, dan `MAX(ipk)`, lalu menyaring hasil kelompok yang rata-rata IPK-nya minimal `3.30`.
5. **Relasi `INNER JOIN` antara `mata_kuliah` dan `dosen` di `tugas4.php` (baris 83 sampai 91):** Menggabungkan tabel `mata_kuliah` (alias `mk`) dengan tabel `dosen` (alias `d`) berdasarkan `mk.dosen_id = d.id` sehingga nama dosen pengampu bisa ditampilkan bersamaan dengan kode MK dan SKS.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

**Sebelum modifikasi (`Contoh01.php` awal, output teks polos dan hanya 3 data mahasiswa):**

![Sebelum modifikasi Pertemuan 4](screenshots/sebelum_modifikasi.png)

**Sesudah modifikasi (`tugas4.php`, mencakup filter IPK, rekap `GROUP BY + HAVING`, `INNER JOIN`, dan log Prepared Statement):**

![Sesudah modifikasi Pertemuan 4](screenshots/sesudah_modifikasi.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error:** `Fatal error: Uncaught mysqli_sql_exception: Unknown database 'akademik'` saat mencoba langsung menjalankan skrip Pertemuan 4 di server MySQL yang baru dinyalakan.
- **Penyebab:** File `koneksi.php` di Pertemuan 4 langsung mencantumkan parameter keempat `$dbname = 'akademik'` pada `mysqli_connect()`, sementara database `akademik` belum dibuat di instance MySQL 8.4 lokal.
- **Langkah Perbaikan:** Saya menjalankan `php Pertemuan03/tugas3.php` terlebih dahulu untuk membentuk database `akademik` beserta keenam tabel relasionalnya. Setelah itu, `tugas4.php` dijalankan ulang dan seluruh query `INSERT`, `SELECT`, `UPDATE`, `GROUP BY + HAVING`, `INNER JOIN`, hingga `DELETE` berjalan mulus tanpa error.
