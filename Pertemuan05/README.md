# Laporan Praktikum Pertemuan 5: Integrasi PHP dan MySQL

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Tugas:** [`tugas pertemuan 5/`](tugas%20pertemuan%205/) (`koneksi.php`, `form.php`, `simpan.php`, `data.php`)

---

## 1. Ringkasan Pengerjaan

Sesuai instruksi di Classroom untuk Pertemuan 5, saya membuat folder `tugas pertemuan 5` berisi empat file inti (`koneksi.php`, `form.php`, `simpan.php`, dan `data.php`) yang terhubung ke database `akademik`. Keempat file ini sudah dijalankan dan diuji untuk input data valid, penolakan input tidak valid, hingga penayangan data di halaman daftar.

---

## 2. Modifikasi Bermakna yang Dibuat

1. **Perbaikan antarmuka dan UX pada `form.php` serta `data.php`.** Form HTML polos di contoh awal saya ubah menjadi kartu form yang rapi dengan CSS, mengganti input teks `prodi` menjadi dropdown `<select>`, membatasi input `angkatan` (`2018` sampai `2030`) dan `ipk` (`0` sampai `4`), menambahkan tautan navigasi antara `form.php` dan `data.php`, serta mempertahankan nilai isian lama (`$old`) saat terjadi error validasi. Pada `data.php`, daftar teks biasa saya ubah menjadi tabel lengkap dengan badge predikat IPK dan jumlah total data.
2. **Validasi input sisi server dan Prepared Statement pada `simpan.php`.** Sebelum menyimpan data, `simpan.php` memeriksa panjang NIM, panjang nama, format email (`filter_var`), rentang angkatan dan IPK, serta mengecek ke database apakah NIM atau email sudah terdaftar. Query `INSERT` juga diubah dari interpolasi string langsung menjadi Prepared Statement (`mysqli_prepare` + `mysqli_stmt_bind_param`) untuk mencegah SQL Injection, disertai flash message berbasis session.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Inisialisasi session dan koneksi `utf8mb4` di `tugas pertemuan 5/koneksi.php` (baris 2 sampai 17):** Menyalakan `session_start()` sekali di satu titik sehingga `form.php`, `simpan.php`, dan `data.php` bisa saling mengirim pesan sukses, daftar error, dan input lama tanpa duplikasi kode koneksi.
2. **Tampilan pesan validasi dan nilai isian lama di `tugas pertemuan 5/form.php` (baris 4 sampai 7 dan 93 sampai 106):** Membaca array `$_SESSION['form_errors']` dan `$_SESSION['form_old']` lalu langsung menghapusnya (`unset`) agar pesan hanya muncul sekali setelah redirect dari `simpan.php`.
3. **Validasi server-side dan cek duplikat di `tugas pertemuan 5/simpan.php` (baris 16 sampai 47):** Memeriksa semua aturan input di server (tidak hanya mengandalkan atribut `required` di HTML) dan menjalankan query `SELECT id FROM mahasiswa WHERE nim = ? OR email = ?` sebelum insert supaya tidak muncul crash MySQL akibat duplikasi kolom `UNIQUE`.
4. **Query `INSERT` berbasis Prepared Statement di `tugas pertemuan 5/simpan.php` (baris 66 sampai 77):** Memisahkan struktur SQL dari nilai input pengguna menggunakan placeholder `?` dengan tipe parameter `'ssssid'`. Cara ini aman dari karakter kutip maupun upaya SQL Injection.
5. **Render tabel aman anti-XSS dan fungsi `predikatSingkat()` di `tugas pertemuan 5/data.php` (baris 13 sampai 22 dan 122 sampai 133):** Seluruh nilai kolom dari database dicetak dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` dan setiap baris mahasiswa dilengkapi label predikat berdasarkan IPK-nya.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

### Sebelum Modifikasi

**Form input awal (`form.php`):**

![Form sebelum modifikasi](screenshots/sebelum_form.png)

**Daftar data awal (`data.php`):**

![Data sebelum modifikasi](screenshots/sebelum_data.png)

### Sesudah Modifikasi

**Form input baru (`tugas pertemuan 5/form.php`):**

![Form sesudah modifikasi](screenshots/sesudah_form.png)

**Hasil uji validasi input salah di sisi server:**

![Validasi input Pertemuan 5](screenshots/sesudah_validasi.png)

**Daftar mahasiswa setelah data baru berhasil disimpan (`tugas pertemuan 5/data.php`):**

![Data sesudah modifikasi](screenshots/sesudah_data.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error:** `Fatal error: Uncaught mysqli_sql_exception: Duplicate entry '4524210082' for key 'mahasiswa.nim'` ketika mencoba mengirim NIM yang sudah pernah masuk ke tabel `mahasiswa`.
- **Penyebab:** Pada `simpan.php` versi awal, data langsung dikirim ke `mysqli_query("INSERT INTO ...")` tanpa mengecek apakah NIM atau email tersebut sudah tersimpan, sementara di PHP 8.1 ke atas mode pelaporan error `mysqli` melempar exception secara default.
- **Langkah Perbaikan:** Saya menambahkan pengecekan duplikasi NIM dan email menggunakan Prepared Statement sebelum menjalankan `INSERT`. Jika data sudah ada, pesan error disimpan di session lalu pengguna diarahkan kembali ke `form.php` dengan nilai input sebelumnya tetap utuh.
