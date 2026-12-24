# Laporan Praktikum Pertemuan 2: Pemrograman Berorientasi Objek (OOP PHP)

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Daftar File:** [`identitas.php`](identitas.php), [`hitung.php`](hitung.php)

---

## 1. Ringkasan Pengerjaan

Pada pertemuan kedua, materi difokuskan pada konsep OOP di PHP seperti class, object, constructor, enkapsulasi, pewarisan (inheritance), polimorfisme, dan interface. Sebelumnya file `Identitas.php` dan `hitung.php` sempat tergabung di folder `Pertemuan01`. Di repositori tugas ini, keduanya saya rapikan ke folder `Pertemuan02` dengan penamaan huruf kecil sesuai modul (`identitas.php` dan `hitung.php`) lalu saya kembangkan lebih jauh.

---

## 2. Modifikasi Bermakna yang Dibuat

### A. Pada `identitas.php`
1. **Properti tambahan, validasi setter, dan subclass `MahasiswaBeasiswa`.** Class `Mahasiswa` saya tambah properti `prodi` dan `semester`, lengkap dengan validasi NIM tidak kosong, semester antara 1 sampai 14, dan method `predikatIpk()`. Saya juga membuat class turunan `MahasiswaBeasiswa extends Mahasiswa` yang meng-override method `ringkasan()` agar menampilkan jenis beasiswanya.
2. **Penanganan exception `try-catch` dan tampilan tabel HTML.** Pengujian instansiasi objek dibungkus dalam blok `try-catch` untuk menangkap `InvalidArgumentException` (misalnya saat IPK diisi `4.65`) tanpa membuat halaman berhenti mendadak. Seluruh data mahasiswa yang valid ditampilkan dalam tabel HTML rapi.

### B. Pada `hitung.php`
1. **Validasi harga/diskon dan class turunan baru `ProdukBundling`.** Constructor `Produk` memvalidasi agar harga tidak negatif dan jumlah minimal 1, sedangkan `ProdukDiskon` membatasi diskon di rentang 0 sampai 100 persen. Saya menambahkan class `ProdukBundling extends Produk` yang menghitung diskon paket lalu menambahkan PPN 11 persen.
2. **Class `KeranjangBelanja` dan struk perhitungan HTML.** Saya membuat class `KeranjangBelanja` untuk menampung banyak objek `Produk`, menghitung total harga normal, selisih diskon atau pajak, serta total bayar akhir, lalu menampilkannya dalam bentuk struk tabel HTML.

---

## 3. Penjelasan Lima Bagian Kode Paling Penting

1. **Interface `Identitas` dan implementasinya di `identitas.php` (baris 2 sampai 140):** Interface `Identitas` menetapkan kontrak method `ringkasan(): string`. Baik class `Mahasiswa` maupun turunannya `MahasiswaBeasiswa` wajib menyediakan method tersebut sehingga pemanggilan `$mhs->ringkasan()` di dalam loop tetap konsisten (polimorfisme).
2. **Enkapsulasi lewat setter bervalidasi di `identitas.php` (baris 29 sampai 66):** Properti seperti `$nim`, `$semester`, dan `$ipk` bersifat `private` atau `protected`. Perubahan nilai hanya lewat setter (`setIpk`, `setSemester`, `setNim`) yang melempar `InvalidArgumentException` bila datanya melanggar aturan.
3. **Blok `try-catch` saat membuat daftar objek di `identitas.php` (baris 152 sampai 162):** Ketika satu data uji memiliki IPK `4.65`, exception ditangkap dan dicatat ke array `$catatanError` sementara data mahasiswa lain yang valid tetap berhasil dibuat dan ditampilkan.
4. **Pewarisan `ProdukDiskon` dan `ProdukBundling` di `hitung.php` (baris 49 sampai 99):** Kedua class ini mewarisi properti `$nama`, `$harga`, dan `$jumlah` dari class induk `Produk` memakai `parent::__construct()`, lalu meng-override `hargaAkhir()` dengan rumus perhitungan masing-masing.
5. **Agregasi di class `KeranjangBelanja` di `hitung.php` (baris 101 sampai 139):** Method `tambah(Produk $produk)` menerima objek `Produk` maupun seluruh turunannya. Saat `totalBayar()` dijalankan, PHP otomatis memanggil `hargaAkhir()` sesuai tipe objek aslinya.

---

## 4. Screenshot Sebelum dan Sesudah Modifikasi

### `identitas.php`

**Sebelum modifikasi:**

![Identitas sebelum modifikasi](screenshots/identitas_sebelum.png)

**Sesudah modifikasi:**

![Identitas sesudah modifikasi](screenshots/identitas_sesudah.png)

### `hitung.php`

**Sebelum modifikasi:**

![Hitung sebelum modifikasi](screenshots/hitung_sebelum.png)

**Sesudah modifikasi:**

![Hitung sesudah modifikasi](screenshots/hitung_sesudah.png)

---

## 5. Error yang Pernah Muncul, Penyebab, dan Perbaikannya

- **Error:** `Fatal error: Uncaught InvalidArgumentException: IPK harus 0 sampai 4.` dan pesan serupa saat menguji diskon 150 persen pada `ProdukDiskon`.
- **Penyebab:** Saat menguji validasi di `setIpk(4.65)` dan `new ProdukDiskon(..., 150)`, exception dilempar dari dalam constructor tetapi kode pemanggil belum memiliki blok penanganan error. Akibatnya eksekusi PHP langsung berhenti sebelum HTML selesai dicetak.
- **Langkah Perbaikan:** Setiap pembuatan objek yang berasal dari data uji dibungkus dengan blok `try { ... } catch (InvalidArgumentException $e)`. Pesan exception disimpan ke array khusus lalu ditampilkan pada kotak peringatan di bagian bawah halaman, sehingga objek yang valid tetap tampil normal.
