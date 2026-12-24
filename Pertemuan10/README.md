# Laporan Praktikum Pertemuan 10: Redesign Aplikasi Akademik CI4 dengan Bootstrap 5

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Proyek:** [`p10-akademik-ci4/`](p10-akademik-ci4/)

---

## 1. Ringkasan Redesign

Pada tugas pertemuan kesepuluh, saya melakukan redesign penuh aplikasi akademik CodeIgniter 4 menggunakan **Bootstrap 5.3.8** dan sistem View Layout bawaan CI4 (`app/Views/layouts/template.php`). Beberapa kekurangan dari percobaan sebelumnya juga sudah dibenahi, antara lain mengganti nama proyek ke `p10-akademik-ci4`, mendesain ulang halaman `/dashboard` agar ikut memakai Bootstrap dan template utama, melengkapi grid statistik menjadi 4 kartu penuh (`col-12 col-md-6 col-lg-3`), menambahkan validasi input CI4 di controller dan view, serta mengaktifkan filter CSRF di `app/Config/Filters.php`.

---

## 2. Komponen Bootstrap 5 yang Diterapkan

1. **Navigasi Responsif (`app/Views/layouts/template.php`):** Navbar `navbar-expand-lg navbar-dark bg-primary` dilengkapi tombol `navbar-toggler` yang otomatis berubah menjadi menu lipat di layar smartphone, serta penanda menu aktif untuk `Dashboard`, `Data Mahasiswa`, dan `Tambah Mahasiswa`.
2. **Dashboard Statistik (`app/Views/dashboard.php`):** Menggunakan grid responsif `row g-3` dengan empat kartu `col-12 col-md-6 col-lg-3` (Total Mahasiswa, Program Studi, Rata-rata IPK, serta Mata Kuliah dan Dosen) yang angkanya dihitung langsung dari database `akademik`, diikuti tabel 5 mahasiswa ber-IPK tertinggi.
3. **Tabel Mahasiswa & Filter (`app/Views/mahasiswa/index.php`):** Dilengkapi 4 kartu ringkasan, form pencarian NIM/nama dan filter Program Studi memakai grid Bootstrap, flash alert dismissible, serta `.table-responsive` dengan `table table-bordered table-striped table-hover` dan tombol Edit serta Hapus berbasis `POST` + `csrf_field()`.
4. **Form Tambah & Edit dengan Validasi CI4 (`create.php` dan `edit.php`):** Form ditempatkan dalam kartu terpusat (`col-12 col-md-8 col-lg-6`), setiap grup input memakai `<div class="mb-3">`, dan kesalahan validasi ditampilkan dengan `alert-danger`, kelas `is-invalid`, serta `.invalid-feedback` di bawah tiap input.

---

## 3. Screenshot Hasil (Desktop dan Mobile)

### Dashboard Statistik

**Desktop (1366 x 860 px):**

![Dashboard Bootstrap Desktop](screenshots/dashboard_desktop.png)

**Mobile (520 x 1160 px):**

![Dashboard Bootstrap Mobile](screenshots/dashboard_mobile.png)

### Data Mahasiswa

**Desktop (1366 x 920 px):**

![Mahasiswa Bootstrap Desktop](screenshots/mahasiswa_desktop.png)

**Mobile (520 x 1200 px):**

![Mahasiswa Bootstrap Mobile](screenshots/mahasiswa_mobile.png)

### Form Tambah (Uji Pesan Error Validasi CI4) & Form Edit

**Form Tambah dengan Validasi Error (`is-invalid`):**

![Form Tambah Validasi Bootstrap](screenshots/form_tambah_validasi.png)

**Form Edit Mahasiswa:**

![Form Edit Bootstrap](screenshots/form_edit.png)
