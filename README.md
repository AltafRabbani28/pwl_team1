# PKLoka

Sistem Informasi Pengelolaan Praktik Kerja Lapangan (PKL) berbasis web menggunakan Laravel untuk **SMKN 4 Bandar Lampung**. Aplikasi ini menghubungkan tiga peran pengguna: **Admin Sekolah**, **Perusahaan (Mitra)**, dan **Siswa**.

Proyek ini dibuat untuk memenuhi tugas besar mata kuliah **Pemrograman Web Lanjut**, Program Studi S1 Sistem Informasi, Jurusan Ilmu Komputer, FMIPA Universitas Lampung (2026).

**Dosen Pengampu:**
1. M. Iqbal Parabi, S.Si., M.T.
2. Muhammad Ikhsan, S.Kom., M.Cs.

**Anggota Kelompok 1:**
| No | Nama | NPM | Bagian |
|:--:|---|:--:|---|
| 1 | Agnes Pusvita Sari | 2417052022 | Arsitektur, Autentikasi, RBAC, Layout & Landing Page |
| 2 | M. Altaf Rabbani | 2457052010 | Modul Admin Sekolah & Seeder |
| 3 | Salsabila Eka Putri | 2417052015 | Modul Siswa & Akses Berkas CV/Portofolio |
| 4 | Michela Irena Hutama | 2417052009 | Modul Perusahaan (Mitra) |

---

## Fitur Utama

### 1. Admin Sekolah (`/admin`)
- Verifikasi pendaftaran akun perusahaan mitra (setujui atau tolak dengan alasan).
- Kelola data siswa (tambah, edit, hapus, reset kata sandi, dan ekspor rekap penempatan ke CSV).
- Pantau seluruh lowongan PKL dan daftar pengajuan lamaran siswa.
- Dashboard ringkasan penempatan: statistik umum, tabel rekap penempatan bulanan per semester, persentase status lamaran, dan penyerapan siswa per jurusan.

### 2. Perusahaan / Mitra (`/company`)
- Registrasi akun perusahaan secara mandiri (menunggu persetujuan admin).
- Kelola profil instansi beserta logo perusahaan.
- Kelola lowongan PKL (judul posisi, jurusan tujuan, kuota, dan batas akhir pendaftaran).
- Seleksi pelamar: lihat profil dan berkas CV/portofolio siswa, lalu terima atau tolak pelamar. Saat siswa diterima, sistem memeriksa kuota dalam transaksi database (`lockForUpdate`) dan otomatis membatalkan lamaran `pending` lain milik siswa tersebut.

### 3. Siswa (`/student`)
- Masuk menggunakan **email atau NISN**, serta fitur lupa/reset kata sandi.
- Lihat lowongan PKL dari perusahaan terverifikasi yang difilter sesuai jurusan siswa (8 kompetensi keahlian).
- Kirim lamaran disertai berkas CV/portofolio PDF yang disimpan di penyimpanan privat.
- Pantau status lamaran (`Menunggu`, `Diterima`, `Ditolak`) dan ubah data profil siswa.

---

## Teknologi yang Digunakan

- PHP 8.2+ (diuji di PHP 8.3)
- Laravel 12
- PostgreSQL 14+
- Tailwind CSS v4 & Vite
- PHPUnit untuk pengujian fitur

---

## Cara Menjalankan Proyek

1. **Clone repositori dan pasang dependensi**
   ```bash
   git clone https://github.com/agnespusvitasari18/pwl_team1.git
   cd pwl_team1
   composer install
   npm install
   ```

2. **Atur konfigurasi `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buat database `pkloka` di PostgreSQL, lalu sesuaikan koneksi database di `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=pkloka
   DB_USERNAME=postgres
   DB_PASSWORD=
   ```

3. **Jalankan migrasi, seeder, dan storage link**
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

4. **Build aset frontend dan jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

---

## Akun Demo

Kata sandi semua akun demo adalah `password`.

| Peran | Email / NISN | Keterangan |
|---|---|---|
| Admin | `admin@pkloka.test` | Admin SMKN 4 Bandar Lampung |
| Perusahaan (Disetujui) | `tech@solusi.test` | PT Solusi Teknologi Nusantara |
| Perusahaan (Menunggu) | `info@logistikniaga.test` | Menunggu verifikasi admin |
| Perusahaan (Ditolak) | `cs@berkahjaya.test` | Ditolak dengan alasan |
| Siswa (Diterima) | `ahmad@siswa.test` / `0061234501` | Ahmad Fauzan (sudah diterima PKL) |
| Siswa (Menunggu) | `siti@siswa.test` / `0061234502` | Siti Nurhaliza (status menunggu) |
| Siswa (Belum Melamar) | `bima@siswa.test` / `0061234505` | Bima Sakti (siap uji melamar) |

---

## Pengujian

```bash
php artisan test
```

Untuk menjalankan tes konkurensi PostgreSQL (`tests/Feature/PostgreSqlConcurrencyTest.php`), siapkan database tambahan bernama `pkloka_test` di PostgreSQL.
