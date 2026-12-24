# Laporan Praktikum Pertemuan 1: Dasar PHP

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Daftar File:** [`kalkulator.php`](kalkulator.php), [`biodata.php`](biodata.php)

---

## 1. Ringkasan Pengerjaan

Pada pertemuan pertama, saya menjalankan dua contoh dasar PHP yaitu `kalkulator.php` dan `biodata.php`. Sebelumnya di repo praktikum awal, file `biodata.php` belum dibuat dan di `Contoh01.php` masih ada tag `<html>` yang tertulis dua kali. Di folder tugas ini, kedua program sudah dijalankan dengan PHP 8.4 tanpa error kritis dan saya tambahkan beberapa pengembangan agar lebih nyaman dipakai.

---

## 2. Modifikasi Bermakna yang Dibuat

### A. Pada `kalkulator.php`
1. **Penambahan operator baru dan validasi input sisi server.** Selain `+`, `-`, `*`, dan `/`, saya menambahkan operator modulus (`%`) dengan `fmod()` dan pangkat (`^`) dengan `pow()`. Input juga dicek memakai `is_numeric()` serta validasi pembagi nol untuk pembagian dan modulus. Nilai angka dan operator terakhir tetap tersimpan di form setelah tombol Hitung ditekan.
2. **Riwayat perhitungan berbasis session dan tampilan CSS responsif.** Lima hasil perhitungan terakhir disimpan di `$_SESSION['riwayat_kalkulator']` lengkap dengan tombol untuk membersihkan riwayat. Tampilan form juga saya rapikan memakai CSS Grid dan kartu di tengah layar.

### B. Pada `biodata.php`
1. **Penambahan field biodata dan fungsi estimasi sisa SKS.** Data mahasiswa saya lengkapi dengan `email`, `angkatan`, `total_sks`, dan `status_aktif`. Saya juga membuat fungsi `estimasiSisaSks()` untuk menghitung kekurangan SKS menuju target 144 SKS.
2. **Form pembaruan data interaktif dengan validasi dan badge predikat.** Biodata tidak lagi statis, tetapi bisa diubah langsung lewat form POST di sisi kanan. Validasi mencakup format email (`filter_var`), rentang IPK 0.00 sampai 4.00, semester 1 sampai 14, dan SKS 0 sampai 160. Predikat kelulusan ditampilkan dengan warna badge berbeda sesuai rentang IPK.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Validasi angka dan percabangan `switch` di `kalkulator.php` (baris 23 sampai 58):** Bagian ini memastikan data dari form benar-benar angka sebelum dihitung. Percabangan `switch ($operator)` memisahkan logika tiap operator sekaligus mencegah error fatal saat pembagi bernilai nol pada `/` dan `%`.
2. **Penyimpanan riwayat dengan `$_SESSION` di `kalkulator.php` (baris 60 sampai 64):** Setelah perhitungan selesai tanpa pesan error, hasil diformat lalu dimasukkan ke bagian paling atas array session memakai `array_unshift()`. Pemotongan dengan `array_slice(..., 0, 5)` menjaga agar daftar riwayat tetap ringkas.
3. **Escape output dengan `htmlspecialchars()` di kedua file:** Setiap variabel yang dicetak ke halaman HTML dibungkus `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`. Tujuannya agar karakter khusus HTML dari input pengguna tidak dieksekusi browser sebagai skrip.
4. **Fungsi `statusKelulusan(float $ipk): array` di `biodata.php` (baris 2 sampai 14):** Fungsi ini menentukan label predikat sekaligus nama kelas CSS badge berdasarkan nilai IPK. Dengan tipe data parameter dan return yang tegas (`float` dan `array`), logika penilaian terpisah rapi dari tampilan HTML.
5. **Validasi form biodata di `biodata.php` (baris 36 sampai 66):** Sebelum memperbarui array `$mahasiswa`, seluruh kiriman POST dicek satu per satu. Kalau ada data yang melanggar batas seperti IPK di atas 4.00 atau email tidak valid, pesan error ditampilkan dan data lama tidak tertimpa.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

### Kalkulator

**Sebelum modifikasi:**

![Kalkulator sebelum modifikasi](screenshots/kalkulator_sebelum.png)

**Sesudah modifikasi:**

![Kalkulator sesudah modifikasi](screenshots/kalkulator_sesudah.png)

### Biodata Mahasiswa

**Sebelum modifikasi:**

![Biodata sebelum modifikasi](screenshots/biodata_sebelum.png)

**Sesudah modifikasi:**

![Biodata sesudah modifikasi](screenshots/biodata_sesudah.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error / Masalah:** Pada pengerjaan awal `Contoh01.php`, ditemukan markup HTML tidak valid berupa tag pembuka ganda (`<html lang="id">` diikuti `<html>`), selain itu ketika menguji pembagian atau modulus dengan angka `0` saat memodifikasi operator `%`, muncul `DivisionByZeroError` di PHP 8.
- **Penyebab:** Tag `<html>` sempat terketik dua kali di atas `<head>`. Sementara untuk modulus, operator `%` standar di PHP akan membuang angka desimal dan melempar `DivisionByZeroError` jika pembaginya bernilai `0`.
- **Langkah Perbaikan:** Tag `<html>` ganda saya hapus sehingga tersisa satu `<html lang="id">`. Untuk operasi modulus, saya tambahkan pengecekan `if ($b == 0.0)` sebelum menghitung dan mengganti operator `%` dengan fungsi `fmod($a, $b)` agar bilangan desimal tetap bisa dihitung dengan aman.
