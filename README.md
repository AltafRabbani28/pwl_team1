<div align="center">

# 🎓 PKLoka
### Sistem Informasi Praktik Kerja Lapangan (PKL) Berbasis Web Menggunakan Laravel

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4.x-0F4C3A?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-14%2B-336791?style=for-the-badge&logo=postgresql&logoColor=white)](https://www.postgresql.org)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)](LICENSE)

<br>

<p align="center">
  <b>PKLoka</b> adalah platform terpadu yang memfasilitasi proses penyelenggaraan Praktik Kerja Lapangan (PKL) bagi siswa <b>SMKN 4 Bandar Lampung</b> dengan menghubungkan tiga pihak: <b>Siswa</b>, <b>Mitra Industri (Perusahaan)</b>, dan <b>Pihak Sekolah (Admin)</b>.
</p>

</div>

---

## 👥 Tim Pengembang (Kelompok 1)

Proyek ini disusun untuk memenuhi tugas besar mata kuliah **Pemrograman Web Lanjut**:

* **Dosen Pengampu:**
  1. **M. Iqbal Parabi, S.Si., M.T.**
  2. **Muhammad Ikhsan, S.Kom., M.Cs.**

* **Anggota Kelompok:**
  | No | Nama | NPM | Peran Utama |
  |:--:|---|:--:|---|
  | 1 | **Agnes Puspita Sari** | 2417052022 | Ketua Tim, Arsitektur Sistem, Autentikasi & RBAC |
  | 2 | **M. Altaf Rabbani** | 2457052010 | Modul Admin Sekolah (Persetujuan Perusahaan & CRUD Siswa) |
  | 3 | **Salsabila Eka Putri** | 2417052015 | Modul Siswa (Katalog Lowongan, Pendaftaran & Tracking) |
  | 4 | **Michela Irena Hutama** | 2417052009 | Modul Perusahaan (Manajemen Lowongan & Seleksi Pelamar) |

**Jurusan Ilmu Komputer · Program Studi S1 Sistem Informasi**  
**Fakultas Matematika dan Ilmu Pengetahuan Alam · Universitas Lampung**  
**2026**

---

## 📌 Fitur Utama

Sistem menerapkan **Role-Based Access Control (RBAC)** dengan 3 tingkatan hak akses yang terisolasi ketat pada level middleware (`EnsureRole`), tema hijau tua `#0F4C3A`, font **Plus Jakarta Sans** (*self-hosted* lewat Vite sehingga tampil identik saat offline), dan 100% antarmuka berbahasa Indonesia:

```text
┌─────────────────────────────────────────────────────────────────┐
│                          SISTEM PKLOKA                          │
├──────────────────────┬────────────────────┬─────────────────────┤
│ 👨‍🏫 Admin Sekolah     │ 🏢 Mitra Industri  │ 👤 Siswa            │
├──────────────────────┼────────────────────┼─────────────────────┤
│ • Verifikasi Mitra   │ • Registrasi Mitra │ • Login Email/NISN  │
│   (+ Alasan Tolak)   │ • CRUD Lowongan    │ • Filter Jurusan    │
│ • CRUD & Impor CSV   │ • Review Pelamar   │ • Lamar + CV Privat │
│ • Reset Sandi Siswa  │ • Terima/Tolak     │ • Tracking Status   │
│ • Grafik & Ekspor    │   (lockForUpdate)  │ • Lupa/Reset Sandi  │
└──────────────────────┴────────────────────┴─────────────────────┘
```

### 1. 👨‍🏫 Pihak Sekolah (Admin)
- **Verifikasi Mitra Industri:** Menyetujui atau menolak pendaftaran perusahaan beserta **alasan penolakan wajib** yang otomatis terlihat oleh perusahaan saat mencoba login.
- **Manajemen Siswa Lengkap:** Tambah, edit, hapus siswa, **impor massal akun siswa via CSV** (beserta unduh template CSV), **reset kata sandi siswa** (kustom atau otomatis), dan **ekspor rekap penempatan siswa CSV** (sudah ditempatkan vs belum ditempatkan).
- **Dashboard Analitik Data Nyata:** Grafik penempatan per bulan (6 bulan terakhir), persentase 3 status lamaran (diterima/menunggu/ditolak), dan tren penyerapan per jurusan.

### 2. 🏢 Mitra Industri (Perusahaan)
- **Registrasi & Profil Perusahaan:** Mendaftar secara mandiri, mengunggah logo instansi, dan memperbarui data profil resmi.
- **Manajemen Lowongan (*CRUD Internship Posts*):** Membuka, memperbarui, dan menghapus lowongan PKL dengan kriteria jurusan, kuota, dan tenggat waktu (dilindungi dari penghapusan atau pengurangan kuota di bawah jumlah siswa diterima).
- **Seleksi Pelamar Aman Konkurensi:** Melihat/mengunduh CV privat pelamar, menolak dengan alasan, atau menerima pelamar melalui transaksi database dengan `lockForUpdate()` yang memeriksa kuota, mengunci status siswa, dan otomatis membatalkan lamaran pending lain milik siswa tersebut.

### 3. 👤 Siswa (Student)
- **Login Email atau NISN & Pemulihan Sandi:** Masuk dengan email maupun NISN serta mendukung alur lupa/atur ulang kata sandi mandiri.
- **Katalog Lowongan Tertarget:** Menampilkan lowongan dari mitra terverifikasi yang otomatis difilter sesuai jurusan siswa (8 kompetensi keahlian sesuai Bab 3.3.1 laporan).
- **Pengajuan Lamaran & CV Privat:** Mengirim lamaran dilengkapi catatan, portofolio, dan berkas CV PDF yang disimpan di **disk privat** (`storage/app/private/resumes`) dan hanya dapat diakses oleh siswa pemilik, perusahaan pemilik lowongan, dan admin.
- **Pembersihan Berkas Otomatis:** Penghapusan `Application`, siswa, lowongan, atau akun perusahaan otomatis menghapus file CV dan logo perusahaan yang terkait tanpa menyentuh berkas milik data lain.

### Daftar 8 Kompetensi Keahlian (Sesuai Laporan Bab 3.3.1)
1. Akuntansi dan Keuangan Lembaga
2. Desain Komunikasi Visual
3. Perhotelan
4. Pengembangan Perangkat Lunak
5. Otomatisasi dan Tata Kelola Perkantoran
6. Bisnis Ritel
7. Usaha Perjalanan Wisata
8. Tata Boga

---

## 🚀 Panduan Instalasi & Menjalankan Proyek

### 1. Prasyarat Lingkungan
- PHP `>= 8.2` (diuji pada PHP 8.3)
- Composer `>= 2.x`
- Node.js `>= 18.x` & npm
- PostgreSQL (versi 14+ melalui Laragon / pgAdmin)

### 2. Langkah Instalasi

```bash
# 1. Masuk ke direktori proyek
cd "c:\SEMESTER 5\PEMWEB\PEMWEB T\pwl lama\pwl_team1"

# 2. Pasang dependensi PHP dan Node.js (jika vendor/node_modules belum ada)
composer install
npm install

# 3. Siapkan berkas environment
cp .env.example .env      # PowerShell: copy .env.example .env
php artisan key:generate
```

### 3. Konfigurasi Database (`.env`)
Buat database `pkloka` di PostgreSQL (via `psql` atau pgAdmin), lalu sesuaikan `.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pkloka
DB_USERNAME=postgres
DB_PASSWORD=
```

### 4. Migrasi, Seeder & Storage Link
Jalankan migrasi skema tabel beserta data demo Bandar Lampung (`SMKN 4 Bandar Lampung`) dan hubungkan direktori penyimpanan publik:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
```

### 5. Build Aset (Termasuk Font Offline) & Jalankan Server
```bash
# Build stylesheet Tailwind CSS v4 & bundle font Plus Jakarta Sans lokal via Vite
npm run build

# Jalankan server lokal
php artisan serve
```
Akses sistem melalui peramban: **`http://127.0.0.1:8000`**

---

## 🔑 Akun Uji Coba (Demo Accounts — SMKN 4 Bandar Lampung)

Siswa dapat masuk menggunakan **alamat email** maupun **NISN**. Kata sandi seluruh akun demo adalah `password`:

| Peran | Email / NISN | Kata Sandi | Keterangan |
|---|---|---|---|
| **Admin Sekolah** | `admin@pkloka.test` | `password` | Admin SMKN 4 Bandar Lampung (`/admin`) |
| **Perusahaan (Disetujui)** | `tech@solusi.test` | `password` | PT Solusi Teknologi Nusantara (Bandar Lampung) |
| **Perusahaan (Menunggu)** | `info@logistikniaga.test` | `password` | PT Logistik Niaga Lampung (untuk uji verifikasi admin) |
| **Perusahaan (Ditolak)** | `cs@berkahjaya.test` | `password` | CV Berkah Jaya Mandiri (memiliki alasan penolakan) |
| **Siswa (Pengembangan Perangkat Lunak — Diterima)** | `ahmad@siswa.test` / `0061234501` | `password` | Ahmad Fauzan (sudah diterima PKL, terkunci) |
| **Siswa (Desain Komunikasi Visual — Menunggu)** | `siti@siswa.test` / `0061234502` | `password` | Siti Nurhaliza (lamaran berstatus menunggu) |
| **Siswa (Pengembangan Perangkat Lunak — Belum Melamar)** | `bima@siswa.test` / `0061234505` | `password` | Bima Sakti (siap dipakai untuk uji melamar) |

---

## 🧪 Pengujian Otomatis & Uji Konkurensi PostgreSQL

### 1. Menjalankan Seluruh Pengujian Otomatis
```bash
php artisan test
```
Tes fungsional utama (`tests/Feature/PklokaSystemTest.php`) berjalan cepat di SQLite `:memory:` agar tidak mengubah database pengembangan `pkloka`, sedangkan tes konkurensi nyata (`tests/Feature/PostgreSqlConcurrencyTest.php`) berjalan pada database PostgreSQL terpisah bernama **`pkloka_test`**.

### 2. Menyiapkan & Menjalankan Tes Konkurensi PostgreSQL (`pkloka_test`)
Untuk memverifikasi penguncian baris `SELECT ... FOR UPDATE` (`lockForUpdate`) secara serentak oleh 2 proses PHP paralel pada PostgreSQL:

1. Buat database uji terpisah `pkloka_test` (cukup sekali):
   ```bash
   psql -U postgres -h 127.0.0.1 -p 5432 -c "CREATE DATABASE pkloka_test;"
   ```
2. Jika kredensial PostgreSQL berbeda dari bawaan (`127.0.0.1:5432`, user `postgres`, password kosong), atur variabel lingkungan opsional:
   `PGSQL_TEST_HOST`, `PGSQL_TEST_PORT`, `PGSQL_TEST_DATABASE`, `PGSQL_TEST_USERNAME`, `PGSQL_TEST_PASSWORD`.
3. Jalankan tes konkurensi secara khusus:
   ```bash
   php artisan test --group=pgsql-concurrency
   # atau:
   php artisan test tests/Feature/PostgreSqlConcurrencyTest.php
   ```
   *(Jika database `pkloka_test` tidak tersedia pada mesin tertentu, tes konkurensi akan otomatis dilewati/`skipped` tanpa menggagalkan tes lain).*

### Skenario Uji yang Tercakup
- `tests/Feature/PklokaSystemTest.php`:
  - [x] Akses halaman publik, login (Email & NISN), lupa kata sandi, dan registrasi mitra.
  - [x] Isolasi hak akses antar peran (RBAC) Admin, Perusahaan, Siswa, isolasi antar perusahaan, & halaman error 403/404.
  - [x] Registrasi perusahaan -> tolak wajib alasan (alasan terlihat saat login) -> setujui -> login.
  - [x] Validasi lamaran (jurusan, batas waktu, kuota, larangan dobel, format PDF) & otorisasi CV privat.
  - [x] Seleksi pelamar: pengecekan kuota, auto-reject lamaran pending lain, dan penguncian status siswa.
  - [x] Alur lupa & reset kata sandi menggunakan email maupun NISN.
  - [x] Kesesuaian 8 nama jurusan di `MajorSeeder` terhadap Bab 3.3.1 laporan.
  - [x] Pembersihan file CV privat dan logo perusahaan secara aman saat `Application`, siswa, lowongan, atau akun perusahaan dihapus.
  - [x] Fitur Admin: CRUD siswa, reset sandi siswa, impor CSV, ekspor rekap penempatan CSV, dan analitik dashboard nyata.
- `tests/Feature/PostgreSqlConcurrencyTest.php` (`pkloka_test`):
  - [x] Dua proses menerima 2 pelamar berbeda secara serentak pada **1 kursi kuota terakhir** -> tepat 1 diterima, 1 ditolak (`Kuota lowongan sudah penuh.`).
  - [x] Dua perusahaan berbeda menerima **siswa yang sama** secara serentak -> tepat 1 diterima dan 1 otomatis ditolak tanpa deadlock.

---

## 📖 Dokumentasi Lengkap & Panduan Uji Manual

- 👉 **[Dokumentasi Lengkap Project (dokumentasi project.md)](dokumentasi%20project.md)** — Arsitektur, kamus data, ERD, peta 47 route, aturan bisnis, keamanan, dan riwayat pengembangan.
- 👉 **[Panduan Uji Manual per Peran (docs/PANDUAN_UJI_MANUAL.md)](docs/PANDUAN_UJI_MANUAL.md)** — Langkah uji manual lengkap per peran (Publik, Admin, Perusahaan, Siswa) beserta akun demo dan hasil yang diharapkan.

---

<div align="center">
  <sub>Dikembangkan oleh Kelompok 1 · Pemrograman Web Lanjut · Universitas Lampung 2026</sub>
</div>
