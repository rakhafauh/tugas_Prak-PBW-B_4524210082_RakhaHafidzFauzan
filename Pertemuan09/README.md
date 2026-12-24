# Laporan Praktikum Pertemuan 9: Desain Web Responsif di CodeIgniter 4

- **Nama:** Rakha Hafidz Fauzan
- **NPM:** 4524210082
- **Kelas:** Praktikum PBW B (Semester Gasal 2026/2027)
- **Folder Proyek:** [`p9-akademik-ci4/`](p9-akademik-ci4/)

---

## 1. Ringkasan Pengerjaan

Pada tugas pertemuan kesembilan, saya menerapkan **Responsive Web Design (RWD)** menggunakan CSS murni pada proyek CodeIgniter 4 (`p9-akademik-ci4/public/css/style.css`) tanpa framework CSS pihak ketiga. Di pengerjaan sebelumnya, `app/Views/mahasiswa/index.php` sempat tercampur CDN Bootstrap eksperimental sehingga `style.css` tidak termuat; pada versi tugas ini seluruh halaman (`dashboard.php`, `mahasiswa/index.php`, `mahasiswa/create.php`, dan `mahasiswa/edit.php`) sudah konsisten memuat `base_url('css/style.css')`.

> Catatan tugas kelompok: Proyek ini dijalankan sebagai studi kasus tampilan multi-perangkat (desktop, tablet, dan smartphone). Daftar nama anggota kelompok 4 orang bisa ditambahkan pada bagian identitas sesuai pembagian di kelas.

---

## 2. Teknik Responsif yang Diterapkan

1. **Meta Viewport:** Setiap halaman menyertakan `<meta name="viewport" content="width=device-width, initial-scale=1.0">` agar skala tampilan mengikuti lebar layar perangkat.
2. **Mobile-First CSS Grid (`.dashboard`):**
   - Default layar kecil / smartphone (`< 600px`): `grid-template-columns: 1fr` (1 kolom bertumpuk ke bawah).
   - Layar tablet (`@media (min-width: 600px)`): `grid-template-columns: repeat(2, 1fr)` (2 kolom sejajar).
   - Layar desktop (`@media (min-width: 1000px)`): `grid-template-columns: repeat(4, 1fr)` (4 kolom sejajar untuk kartu Mahasiswa, Dosen, Mata Kuliah, dan KRS).
3. **Flexbox untuk Navigasi (`.menu`) dan Header (`.header-bar`):**
   - Di layar besar, tautan menu tersusun horizontal dengan jarak `gap: 12px`.
   - Pada `@media (max-width: 600px)`, arah flex berubah menjadi `flex-direction: column` sehingga tiap menu memenuhi lebar layar dan mudah disentuh di ponsel.
4. **Media Query Tipografi dan Tabel Responsif:**
   - Pada `@media (max-width: 768px)`, ukuran judul mengecil agar proporsional dan tombol aksi di header berubah menjadi lebar penuh (`width: 100%`).
   - Tabel dibungkus `.table-responsive` dengan `overflow-x: auto` agar tabel 7 kolom tidak memecah layout halaman saat dibuka di smartphone.

---

## 3. Visualisasi Tiga Ukuran Layar (Desktop, Tablet, Smartphone)

### A. Halaman Dashboard (`/dashboard`)

**1. Tampilan Desktop (1366 x 820 px - Grid 4 Kolom):**

![Dashboard Desktop](screenshots/dashboard_desktop.png)

**2. Tampilan Tablet (768 x 1024 px - Grid 2 Kolom):**

![Dashboard Tablet](screenshots/dashboard_tablet.png)

**3. Tampilan Smartphone (520 x 1080 px - Grid 1 Kolom & Menu Vertikal):**

![Dashboard Mobile](screenshots/dashboard_mobile.png)

---

### B. Halaman Data Mahasiswa (`/mahasiswa`)

**1. Tampilan Desktop (1366 x 900 px):**

![Mahasiswa Desktop](screenshots/mahasiswa_desktop.png)

**2. Tampilan Tablet (768 x 1024 px):**

![Mahasiswa Tablet](screenshots/mahasiswa_tablet.png)

**3. Tampilan Smartphone (520 x 1120 px - Menu Vertikal & Tabel Scroll Horizontal):**

![Mahasiswa Mobile](screenshots/mahasiswa_mobile.png)
