# Laporan Praktikum Pertemuan 8: Modul Mahasiswa CodeIgniter 4 (CRUD & Validation Rules)

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Proyek:** [`p8-akademik-ci4/`](p8-akademik-ci4/)

---

## 1. Ringkasan Pengerjaan

Pada tugas pertemuan kedelapan, saya membangun modul CRUD mahasiswa lengkap menggunakan **CodeIgniter 4** pada proyek `p8-akademik-ci4`. Aplikasi mendukung penampilan daftar mahasiswa, tambah data, ubah data, hapus data melalui metode `POST` dengan proteksi CSRF aktif, serta validasi input sisi server menggunakan **Validation Rules bawaan CI4** yang pesan kesalahannya ditampilkan langsung pada view form.

---

## 2. Daftar Route dan Fitur Utama

Konfigurasi route di `app/Config/Routes.php`:

| Method | URL | Controller & Method | Fungsi |
|---|---|---|---|
| `GET` | `/` dan `/mahasiswa` | `MahasiswaController::index` | Menampilkan daftar data mahasiswa |
| `GET` | `/mahasiswa/tambah` | `MahasiswaController::create` | Menampilkan form tambah mahasiswa |
| `POST` | `/mahasiswa/simpan` | `MahasiswaController::store` | Validasi input CI4 lalu simpan data baru |
| `GET` | `/mahasiswa/edit/(:num)` | `MahasiswaController::edit/$1` | Menampilkan form edit mahasiswa berdasarkan ID |
| `POST` | `/mahasiswa/update/(:num)` | `MahasiswaController::update/$1` | Validasi input CI4 lalu perbarui data |
| `POST` | `/mahasiswa/hapus/(:num)` | `MahasiswaController::delete/$1` | Menghapus data mahasiswa |

---

## 3. Penerapan Validation Rules CI4

Aturan validasi di `app/Controllers/MahasiswaController.php` menggunakan `$this->validate(...)` dengan pesan error berbahasa Indonesia:
- **`nim`**: `required|min_length[5]|max_length[20]|is_unique[mahasiswa.nim]` (pada update mengecualikan ID sendiri: `is_unique[mahasiswa.nim,id,{id}]`).
- **`nama`**: `required|min_length[3]|max_length[100]`.
- **`email`**: `required|valid_email|max_length[120]|is_unique[mahasiswa.email]` (mengecualikan ID sendiri saat update).
- **`prodi`**: `required|min_length[3]|max_length[100]`.
- **`angkatan`**: `required|integer|greater_than_equal_to[2015]|less_than_equal_to[2030]`.
- **`ipk`**: `required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]`.

Ketika validasi gagal, controller melakukan `redirect()->back()->withInput()->with('errors', $this->validator->getErrors())`. Di view `create.php` dan `edit.php`, daftar kesalahan ditampilkan pada kotak alert merah di atas form sekaligus tepat di bawah masing-masing kolom yang bermasalah, sementara isian sebelumnya tetap dipertahankan dengan helper `old()`.

---

## 4. Cara Menjalankan Lokal

```bash
cd Pertemuan08/p8-akademik-ci4
composer install
copy env .env
```

Atur `.env` agar mengarah ke database `akademik` (`CI_ENVIRONMENT = development`, `database.default.database = akademik`, `username = root`, `password =`, `port = 3306`), lalu jalankan:

```bash
php spark serve
```

---

## 5. Screenshot Hasil

### Daftar Mahasiswa (`/mahasiswa`)

![Daftar Mahasiswa CI4](screenshots/index_mahasiswa.png)

### Tampilan Pesan Error Validation Rules CI4 pada View (`/mahasiswa/tambah`)

![Validasi Error CI4](screenshots/create_validasi_error.png)

### Hasil Tambah Data Berhasil (Flash Message)

![CRUD Berhasil CI4](screenshots/crud_berhasil.png)

### Halaman Edit Mahasiswa (`/mahasiswa/edit/{id}`)

![Edit Mahasiswa CI4](screenshots/edit_mahasiswa.png)
