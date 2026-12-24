# Laporan Praktikum Pertemuan 6: CRUD PHP Native dan Keamanan Web

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Tugas:** [`tugas pertemuan 6/`](tugas%20pertemuan%206/) (`koneksi.php`, `index.php`, `create.php`, `store.php`, `edit.php`, `update.php`, `delete.php`)

---

## 1. Ringkasan Pengerjaan

Pada pertemuan keenam, saya membuat folder `tugas pertemuan 6` yang memuat seluruh file CRUD lengkap (`koneksi.php`, `index.php`, `create.php`, `store.php`, `edit.php`, `update.php`, dan `delete.php`). Selain menyelesaikan seluruh operasi tambah, tampil, ubah, dan hapus, saya juga menerapkan materi keamanan pada bagian akhir slide Pertemuan 5 dan 6 yaitu Prepared Statement, validasi input sisi server, kunci perubahan berbasis `id`, serta perlindungan XSS dengan `htmlspecialchars()`.

---

## 2. Modifikasi Bermakna pada Seluruh File

1. **Peningkatan keamanan penuh dengan Prepared Statement, kunci berbasis `id`, dan hapus via POST.**
   - Seluruh query di `index.php`, `store.php`, `edit.php`, `update.php`, dan `delete.php` diubah menjadi Prepared Statement (`mysqli_prepare` + `mysqli_stmt_bind_param`).
   - Pada `edit.php` dan `update.php`, pembaruan data tidak lagi memakai `WHERE nim = '$nim'` (yang bermasalah bila NIM ikut diubah), melainkan memakai primary key `id` lewat `<input type="hidden" name="id">`.
   - Pada `delete.php`, penghapusan diubah dari GET link menjadi form `POST` sehingga data tidak terhapus hanya karena URL diakses biasa.
   - Seluruh output ke HTML dibungkus `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
2. **Fitur pencarian, filter program studi, kartu ringkasan statistik, validasi input, dan flash message.**
   - Di `index.php`, saya menambahkan kolom pencarian NIM atau nama, filter dropdown Program Studi, serta dua kartu ringkasan (jumlah mahasiswa yang ditampilkan dan rata-rata IPK).
   - Di `store.php` dan `update.php`, ditambahkan validasi panjang NIM, format email, rentang angkatan, rentang IPK `0.00` sampai `4.00`, serta cek duplikat NIM/email (dengan pengecualian `AND id <> ?` saat update).
   - Notifikasi sukses maupun gagal menggunakan flash message session alih-alih `alert()` JavaScript.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Query dinamis aman untuk pencarian dan filter di `tugas pertemuan 6/index.php` (baris 19 sampai 56):** Kondisi `WHERE` dibangun secara kondisional dari parameter `?q=` dan `?prodi=`, tetapi nilainya tetap dimasukkan lewat placeholder `?` dan `mysqli_stmt_bind_param()` agar aman dari SQL Injection.
2. **Validasi input dan cek duplikat sebelum insert di `tugas pertemuan 6/store.php` (baris 18 sampai 60):** Memastikan setiap field memenuhi syarat sebelum menyentuh database. Jika gagal, daftar error dan input lama disimpan di `$_SESSION` lalu dikembalikan ke `create.php`.
3. **Pengambilan data berbasis `id` dengan Prepared Statement di `tugas pertemuan 6/edit.php` (baris 4 sampai 22):** Casting `$id = (int) ($_GET['id'] ?? 0)` diikuti query `WHERE id = ?` menjamin hanya baris yang sah yang dimuat ke form ubah, serta mengalihkan ke `index.php` dengan pesan error bila ID tidak ditemukan.
4. **Update berbasis `id` dengan pengecualian duplikat di `tugas pertemuan 6/update.php` (baris 43 sampai 81):** Pengecekan `(nim = ? OR email = ?) AND id <> ?` memungkinkan mahasiswa memperbarui datanya sendiri tanpa dianggap bentrok dengan NIM atau email miliknya, lalu `UPDATE ... WHERE id = ?` tetap akurat meskipun NIM diubah.
5. **Penghapusan data lewat metode POST dan cek `affected_rows` di `tugas pertemuan 6/delete.php` (baris 4 sampai 24):** Menolak permintaan selain `POST`, menghapus baris memakai Prepared Statement, dan memeriksa `mysqli_stmt_affected_rows($stmt) > 0` sebelum menetapkan pesan berhasil.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

**Sebelum modifikasi (`index.php` CRUD dasar tanpa pencarian, filter, dan statistik):**

![CRUD sebelum modifikasi](screenshots/sebelum_index.png)

**Sesudah modifikasi (`tugas pertemuan 6/index.php` dengan statistik, pencarian, filter, dan tombol POST hapus):**

![CRUD sesudah modifikasi](screenshots/sesudah_index.png)

**Hasil filter berdasarkan Program Studi (`Teknik Informatika`):**

![Filter prodi Pertemuan 6](screenshots/sesudah_filter.png)

**Form Tambah Mahasiswa (`create.php`) dan Form Edit Mahasiswa (`edit.php`):**

![Form create Pertemuan 6](screenshots/sesudah_create.png)

![Form edit Pertemuan 6](screenshots/sesudah_edit.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error / Masalah:** Pada versi CRUD awal (sebelum modifikasi), ketika saya mengedit data mahasiswa lalu mengubah nilai NIM di `edit.php`, muncul pesan *"Data mahasiswa berhasil diubah"* tetapi data di database ternyata tidak berubah sama sekali.
- **Penyebab:** Form `edit.php` lama membiarkan kolom `nim` diedit bebas, sedangkan `update.php` memakai klausa `WHERE nim = '$nim'` dari input baru tersebut. Karena NIM baru belum ada di database, query `UPDATE` mengenai 0 baris namun `mysqli_query()` tetap mengembalikan `true`.
- **Langkah Perbaikan:** Saya mengubah alur edit dan update agar merujuk pada kolom primary key `id` (dikirim via `?id=` ke `edit.php` dan disimpan di `<input type="hidden" name="id">`), lalu mengganti query di `update.php` menjadi `UPDATE mahasiswa SET ... WHERE id = ?` sesuai contoh keamanan pada slide halaman 25 dan 26.
