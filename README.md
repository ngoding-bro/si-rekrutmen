# Sistem Informasi Rekrutmen

**Proyek Evaluasi Akhir Semester — Pengembangan Aplikasi Web**  
Program Studi Teknik Informatika, Universitas 17 Agustus 1945 Surabaya · 2026

Sistem Informasi Rekrutmen merupakan aplikasi berbasis web untuk mengelola proses rekrutmen secara terpusat. Aplikasi menyediakan portal publik bagi pencari kerja dan panel administrasi bagi petugas rekrutmen. Proyek dikembangkan menggunakan **Laravel 12** dengan pola arsitektur **Model–View–Controller (MVC)**.

**Repositori:** [GitHub – si-rekrutmen](https://github.com/ngoding-bro/si-rekrutmen)  
**Video demonstrasi:** [Lihat video demo](https://drive.google.com/drive/folders/1tlD7-CltjIIGddePVIFt-zkANeqt543J?usp=drive_link)

## Fitur Utama

| Area | Fitur |
|---|---|
| Portal publik | Beranda, daftar dan detail lowongan, pengajuan lamaran, panduan melamar, serta pemeriksaan status lamaran. |
| Administrasi | Dashboard dan pengelolaan posisi, lowongan, pelamar, lamaran, dokumen, seleksi, serta wawancara. |
| Pemantauan | Pipeline status lamaran dan pengelolaan data lamaran yang dihapus sementara (*soft delete*). |
| Pelaporan | Laporan `INNER JOIN`, `LEFT JOIN`, `RIGHT JOIN`, serta ekspor CSV. |
| RESTful API | Operasi CRUD untuk data pelamar dan lowongan menggunakan API Resource. |

## Teknologi

- PHP dan Laravel 12
- Blade Template, HTML, CSS, dan JavaScript
- Laravel Eloquent ORM dan Query Builder
- MySQL atau SQLite, sesuai konfigurasi lingkungan
- Composer, Node.js, dan npm
- Postman untuk pengujian API

## Basis Data

Basis data utama terdiri atas tujuh tabel yang saling berelasi:

`posisis` · `lowongans` · `pelamars` · `lamarans` · `dokumens` · `seleksis` · `wawancaras`

Relasi menggunakan *primary key* dan *foreign key*. Satu posisi dapat memiliki banyak lowongan; pelamar dapat memiliki banyak lamaran dan dokumen; satu lowongan dapat menerima banyak lamaran; serta satu lamaran dapat memiliki beberapa catatan seleksi dan wawancara.

## Instalasi dan Menjalankan Aplikasi

Pastikan PHP 8.2+, Composer, Node.js/npm, serta MySQL atau SQLite telah tersedia.

```bash
git clone https://github.com/ngoding-bro/si-rekrutmen.git
cd si-rekrutmen
composer install
```

Buat berkas lingkungan `.env` dari `.env.example` (di Windows PowerShell gunakan `Copy-Item .env.example .env`; di Linux/macOS gunakan `cp .env.example .env`), kemudian atur koneksi basis data pada `.env`. Buat application key dan jalankan migrasi:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000` dan halaman login admin melalui `http://127.0.0.1:8000/login`.

**Catatan basis data:** `php artisan migrate --seed` menjalankan `AdminSeeder` dan `RekrutmenSeeder`. Hindari menjalankan `RekrutmenSeeder` berulang kali pada basis data yang sama karena data posisi memiliki batasan `UNIQUE`. Untuk mengulang dari basis data kosong pada lingkungan pengembangan, `php artisan migrate:fresh --seed` dapat digunakan; perintah ini menghapus seluruh tabel dan datanya. Jangan jalankan pada basis data yang berisi data penting.

## Akun Demonstrasi

| Email | Kata sandi awal |
|---|---|
| `admin@rekrutmen.test` | `password` |

Akun tersebut disediakan untuk demonstrasi lokal. Ganti kata sandi sebelum aplikasi digunakan pada lingkungan publik atau produksi.

## RESTful API

| Metode | Endpoint | Keterangan |
|---|---|---|
| `GET`, `POST` | `/api/pelamar` | Daftar dan penambahan pelamar |
| `GET`, `PUT/PATCH`, `DELETE` | `/api/pelamar/{id}` | Detail, perubahan, dan penghapusan pelamar |
| `GET`, `POST` | `/api/lowongan` | Daftar dan penambahan lowongan |
| `GET`, `PUT/PATCH`, `DELETE` | `/api/lowongan/{id}` | Detail, perubahan, dan penghapusan lowongan |

Koleksi pengujian tersedia pada `postman_collection.json` di direktori utama proyek.

## Tim Pengembang

| Nama | NBI |
|---|---|
| Dwi Indra Putranto | 1462200033 |
| Ananda Rifqi Ramadhani | 1462200048 |
| Ash Syahied Shiddiq | 1462200054 |
| Raka Akbar Alfarizy | 1462400108 |

**Dosen Pengampu:** Ardy Januantoro, S.Kom., M.MT.  
**Mata Kuliah:** Pengembangan Aplikasi Web

---

*Dokumentasi proyek Sistem Informasi Rekrutmen — 2026.*
