Sistem Informasi Rekrutmen Berbasis Web
Proyek Evaluasi Akhir Semester (EAS) — Mata Kuliah Pengembangan Aplikasi Web  
Program Studi Teknik Informatika  
Fakultas Teknologi Elektro dan Informatika Cerdas  
Universitas 17 Agustus 1945 Surabaya — 2026
<p align="center">
  <strong>Aplikasi pengelolaan proses rekrutmen yang mengintegrasikan portal karier publik dan panel administrasi berbasis Laravel 12.</strong>
</p>
<p align="center">
  <a href="https://github.com/ngoding-bro/si-rekrutmen.git">Repositori Proyek</a> ·
  <a href="https://drive.google.com/drive/folders/1tlD7-CltjIIGddePVIFt-zkANeqt543J?usp=drive_link">Video Demo</a>
</p>
---
Daftar Isi
1. Pendahuluan
2. Tujuan Pengembangan
3. Teknologi yang Digunakan
4. Ruang Lingkup dan Fitur Sistem
5. Arsitektur Aplikasi
6. Perancangan Basis Data
7. Persyaratan Sistem
8. Instalasi dan Konfigurasi
9. Akun Demonstrasi
10. Dokumentasi RESTful API
11. Laporan dan Pengujian
12. Perintah Artisan Tambahan
13. Struktur Direktori
14. Tim Pengembang
15. Batasan Penggunaan
1. Pendahuluan
Sistem Informasi Rekrutmen merupakan aplikasi berbasis web yang dikembangkan untuk mendukung pengelolaan proses penerimaan tenaga kerja secara terpusat. Sistem ini dirancang untuk mengurangi ketergantungan pada pencatatan yang tersebar, membantu pengelola menelusuri status lamaran, serta menghubungkan informasi posisi jabatan, lowongan pekerjaan, pelamar, dokumen, tahapan seleksi, dan jadwal wawancara dalam satu basis data relasional.
Aplikasi menyediakan dua jenis antarmuka. Portal publik ditujukan bagi pencari kerja untuk memperoleh informasi lowongan dan mengajukan lamaran. Panel administrasi digunakan oleh petugas rekrutmen untuk mengelola data dan memantau tahapan seleksi setelah melalui proses autentikasi.
Proyek ini dikembangkan sebagai implementasi materi pada mata kuliah Pengembangan Aplikasi Web, dengan menggunakan PHP dan framework Laravel 12 serta menerapkan pola arsitektur Model–View–Controller (MVC).
2. Tujuan Pengembangan
Pengembangan aplikasi ini memiliki tujuan sebagai berikut:
Menerapkan arsitektur MVC pada aplikasi web menggunakan Laravel 12.
Merancang dan mengimplementasikan basis data relasional yang terdiri atas tujuh tabel utama beserta relasi antartabel.
Menyediakan fungsi pengelolaan data (Create, Read, Update, Delete/CRUD) untuk modul utama rekrutmen.
Memfasilitasi pengajuan lamaran, pengunggahan dokumen, pencatatan hasil seleksi, dan penjadwalan wawancara.
Menerapkan penghapusan lunak (soft delete) pada data lamaran agar data dapat dipulihkan.
Menyajikan laporan rekrutmen menggunakan operasi `INNER JOIN`, `LEFT JOIN`, dan `RIGHT JOIN`, serta menyediakan ekspor data ke format CSV.
Menyediakan RESTful API untuk pengelolaan data pelamar dan lowongan.
3. Teknologi yang Digunakan
Komponen	Teknologi
Bahasa pemrograman sisi server	PHP 8.2 atau lebih baru
Framework aplikasi	Laravel 12
Antarmuka	Blade Template, HTML, CSS, JavaScript
Styling dan aset frontend	Tailwind CSS 4, Vite
ORM dan akses basis data	Laravel Eloquent ORM dan Query Builder
Basis data	MySQL atau SQLite (sesuai konfigurasi `.env`)
Manajemen dependensi PHP	Composer
Manajemen dependensi frontend	npm
Pengujian endpoint API	Postman
4. Ruang Lingkup dan Fitur Sistem
4.1 Portal Publik
Portal publik menyediakan fasilitas bagi pencari kerja, meliputi:
Halaman beranda yang menampilkan informasi rekrutmen.
Daftar lowongan pekerjaan yang tersedia.
Halaman detail lowongan yang memuat uraian pekerjaan dan persyaratan.
Formulir pengajuan lamaran pada lowongan yang dipilih.
Halaman panduan atau tata cara melamar pekerjaan.
Formulir pemeriksaan status lamaran.
4.2 Panel Administrasi
Panel administrasi dikelompokkan menggunakan prefix `/admin` dan dilindungi middleware autentikasi (`auth`). Modul yang tersedia meliputi:
Modul	Ruang lingkup pengelolaan
Dashboard	Ringkasan data dan statistik rekrutmen
Posisi	Data posisi jabatan dan departemen
Lowongan	Informasi lowongan, kuota, status, dan periode publikasi
Pelamar	Identitas dan informasi pelamar
Lamaran	Data pengajuan dan status lamaran
Dokumen	Dokumen pendukung milik pelamar
Seleksi	Tahapan, nilai, hasil, dan catatan seleksi
Wawancara	Jadwal, tempat, pewawancara, dan catatan wawancara
Pipeline	Pemantauan dan pembaruan status lamaran
Sampah	Pemulihan atau penghapusan permanen lamaran yang telah dihapus sementara
Laporan	Penyajian hasil penggabungan data dan ekspor CSV
4.3 Pengelolaan Status dan Dokumen
Status lamaran yang digunakan pada aplikasi mencakup `diproses`, `lulus_administrasi`, `wawancara`, `diterima`, dan `ditolak`. Dokumen pelamar disimpan melalui mekanisme penyimpanan berkas Laravel. Modul lamaran menerapkan fitur soft delete melalui kolom `deleted_at`, sehingga penghapusan sementara dapat dibedakan dari penghapusan permanen.
5. Arsitektur Aplikasi
Aplikasi menerapkan pola Model–View–Controller (MVC):
Model merepresentasikan entitas basis data dan relasi antartabel melalui Eloquent ORM.
View menyajikan antarmuka kepada pengguna menggunakan Blade Template.
Controller menangani permintaan HTTP, validasi masukan, proses bisnis, akses model atau Query Builder, serta pengembalian tampilan maupun respons JSON.
Pemisahan rute dilakukan melalui `routes/web.php` untuk antarmuka web dan `routes/api.php` untuk layanan RESTful API. Rute administrasi dikelompokkan dalam prefix `/admin` dan dilindungi middleware autentikasi.
6. Perancangan Basis Data
Basis data aplikasi memiliki tujuh tabel utama. Tabel-tabel tersebut saling terhubung menggunakan primary key dan foreign key untuk menjaga integritas referensial.
Tabel	Fungsi utama
`posisis`	Menyimpan posisi jabatan dan departemen
`lowongans`	Menyimpan informasi lowongan dan mengacu pada `posisis`
`pelamars`	Menyimpan data pencari kerja
`lamarans`	Menghubungkan pelamar dengan lowongan yang diajukan
`dokumens`	Menyimpan metadata dokumen milik pelamar
`seleksis`	Menyimpan tahapan dan hasil seleksi untuk suatu lamaran
`wawancaras`	Menyimpan jadwal wawancara untuk suatu lamaran
6.1 Diagram Relasi Entitas
```mermaid
erDiagram
    POSISIS ||--o{ LOWONGANS : memiliki
    PELAMARS ||--o{ LAMARANS : mengajukan
    LOWONGANS ||--o{ LAMARANS : menerima
    PELAMARS ||--o{ DOKUMENS : memiliki
    LAMARANS ||--o{ SELEKSIS : menjalani
    LAMARANS ||--o{ WAWANCARAS : dijadwalkan

    POSISIS {
        bigint id PK
        varchar nama UK
        varchar departemen
        text deskripsi
    }
    LOWONGANS {
        bigint id PK
        bigint posisi_id FK
        varchar judul
        varchar lokasi
        varchar tipe
        varchar status
        date tanggal_buka
        date tanggal_tutup
    }
    PELAMARS {
        bigint id PK
        varchar nama
        varchar email UK
        varchar telepon
        date tanggal_lahir
        varchar pendidikan
        varchar foto
    }
    LAMARANS {
        bigint id PK
        bigint pelamar_id FK
        bigint lowongan_id FK
        varchar status
        date tanggal_lamar
        timestamp deleted_at
    }
    DOKUMENS {
        bigint id PK
        bigint pelamar_id FK
        varchar jenis
        varchar file_path
        varchar nama_asli
    }
    SELEKSIS {
        bigint id PK
        bigint lamaran_id FK
        varchar tahap
        tinyint nilai
        varchar hasil
        date tanggal_seleksi
    }
    WAWANCARAS {
        bigint id PK
        bigint lamaran_id FK
        date tanggal
        time jam
        varchar tempat
        varchar pewawancara
    }
```
Keterangan: `PK` menunjukkan primary key, `FK` menunjukkan foreign key, dan `UK` menunjukkan kolom dengan batasan unique. Relasi utama memiliki kardinalitas satu-ke-banyak (1:N). Pada tabel `lamarans`, kombinasi `pelamar_id` dan `lowongan_id` juga diberi batasan unik agar satu pelamar tidak mengajukan lamaran ganda pada lowongan yang sama.
7. Persyaratan Sistem
Sebelum instalasi, lingkungan pengembangan perlu memenuhi persyaratan berikut:
PHP 8.2 atau lebih baru beserta ekstensi PHP yang diperlukan Laravel.
Composer untuk mengelola dependensi PHP.
MySQL atau SQLite sebagai sistem manajemen basis data.
Node.js dan npm untuk pemasangan serta proses kompilasi aset frontend.
Git untuk mengambil kode sumber dari repositori.
Web browser modern untuk mengakses aplikasi.
8. Instalasi dan Konfigurasi
8.1 Mengambil Kode Sumber
Jalankan perintah berikut pada terminal:
```bash
git clone https://github.com/ngoding-bro/si-rekrutmen.git
cd si-rekrutmen
```
8.2 Memasang Dependensi dan Mengatur Lingkungan
```bash
composer install
```
Buat berkas `.env` dari template yang tersedia.
Windows PowerShell:
```powershell
Copy-Item .env.example .env
```
Linux/macOS:
```bash
cp .env.example .env
```
Buat application key:
```bash
php artisan key:generate
```
8.3 Konfigurasi Basis Data
Berkas `.env.example` menggunakan SQLite sebagai konfigurasi awal. Apabila menggunakan MySQL, buat basis data terlebih dahulu, kemudian sesuaikan konfigurasi `.env` berikut:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=si_rekrutmen
DB_USERNAME=root
DB_PASSWORD=
```
Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan akun MySQL pada komputer masing-masing. Jangan mengunggah berkas `.env` yang berisi kredensial ke repositori publik.
8.4 Migrasi dan Pengisian Data Awal
Setelah konfigurasi basis data selesai, jalankan:
```bash
php artisan migrate --seed
```
Perintah tersebut menjalankan migrasi dan seeder yang terdaftar pada `DatabaseSeeder`, yaitu `AdminSeeder` dan `RekrutmenSeeder`. Seeder rekrutmen membuat data contoh untuk keperluan demonstrasi.
Catatan penting: `RekrutmenSeeder` menggunakan proses penambahan data dan tidak dirancang untuk dijalankan berulang kali pada basis data yang telah berisi data seeder sebelumnya. Untuk mengulang pengisian dari kondisi awal pada lingkungan pengembangan, gunakan perintah berikut hanya setelah memastikan data lama boleh dihapus:
```bash
php artisan migrate:fresh --seed
```
Perintah `migrate:fresh` menghapus seluruh tabel pada basis data yang dikonfigurasi sebelum menjalankan ulang migrasi. Jangan gunakan pada basis data yang berisi data penting.
Apabila menggunakan SQL dummy eksternal, jangan mengimpor data tersebut sekaligus dengan menjalankan `RekrutmenSeeder` pada basis data yang sama tanpa memastikan tidak ada duplikasi, khususnya pada kolom yang memiliki batasan `UNIQUE`.
8.5 Menyiapkan Penyimpanan Berkas
Buat symbolic link untuk mengakses berkas pada disk `public`:
```bash
php artisan storage:link
```
8.6 Memasang dan Mengompilasi Aset Frontend
```bash
npm install
npm run build
```
8.7 Menjalankan Aplikasi
```bash
php artisan serve
```
Buka alamat berikut melalui browser:
```text
http://127.0.0.1:8000
```
Panel administrasi dapat diakses melalui:
```text
http://127.0.0.1:8000/login
```
9. Akun Demonstrasi
Seeder menyediakan akun administrator untuk pengujian lokal:
Atribut	Nilai
Email	`admin@rekrutmen.test`
Kata sandi awal	`password`
Kredensial tersebut hanya ditujukan untuk demonstrasi pada lingkungan lokal. Ganti kata sandi dan terapkan pengamanan yang sesuai sebelum aplikasi digunakan pada lingkungan publik atau produksi.
10. Dokumentasi RESTful API
Aplikasi menyediakan endpoint RESTful API untuk entitas pelamar dan lowongan melalui `Route::apiResource`. Respons data diformat menggunakan `PelamarResource` dan `LowonganResource`.
10.1 Endpoint Pelamar
Metode	Endpoint	Keterangan
`GET`	`/api/pelamar`	Menampilkan daftar pelamar
`POST`	`/api/pelamar`	Menambahkan pelamar
`GET`	`/api/pelamar/{id}`	Menampilkan detail pelamar
`PUT/PATCH`	`/api/pelamar/{id}`	Memperbarui data pelamar
`DELETE`	`/api/pelamar/{id}`	Menghapus data pelamar
10.2 Endpoint Lowongan
Metode	Endpoint	Keterangan
`GET`	`/api/lowongan`	Menampilkan daftar lowongan
`POST`	`/api/lowongan`	Menambahkan lowongan
`GET`	`/api/lowongan/{id}`	Menampilkan detail lowongan
`PUT/PATCH`	`/api/lowongan/{id}`	Memperbarui data lowongan
`DELETE`	`/api/lowongan/{id}`	Menghapus data lowongan
Koleksi pengujian Postman tersedia pada berkas `postman_collection.json` di direktori utama proyek. Koleksi tersebut dapat diimpor ke Postman untuk membantu pengujian endpoint.
11. Laporan dan Pengujian
Modul laporan menerapkan tiga jenis operasi join menggunakan Laravel Query Builder:
INNER JOIN: menampilkan data yang memiliki pasangan relasi pada tabel yang digabungkan.
LEFT JOIN: mempertahankan seluruh data dari tabel di sisi kiri, termasuk lowongan yang belum memiliki lamaran.
RIGHT JOIN: mempertahankan seluruh data lamaran pada sisi kanan penggabungan, termasuk lamaran yang belum memiliki catatan seleksi.
Hasil laporan dapat diunduh dalam format CSV melalui endpoint `/admin/laporan/export`. Pengujian fungsional antarmuka dapat dilakukan dengan memeriksa portal publik, autentikasi admin, modul CRUD, pengelolaan dokumen, pipeline, fitur sampah, dan laporan. Pengujian API dilakukan dengan koleksi Postman yang disediakan.
12. Perintah Artisan Tambahan
Aplikasi menyediakan perintah untuk menutup lowongan yang telah melewati tanggal penutupan:
```bash
php artisan lowongan:tutup-kadaluarsa
```
Perintah tersebut mengubah status lowongan dari `buka` menjadi `tutup` apabila `tanggal_tutup` telah lewat. Perintah ini juga didaftarkan pada scheduler Laravel untuk dijalankan setiap hari pukul 00.05. Pada lingkungan pengembangan lokal, scheduler dapat dijalankan menggunakan:
```bash
php artisan schedule:work
```
Untuk melihat daftar tugas terjadwal:
```bash
php artisan schedule:list
```
13. Struktur Direktori
Struktur direktori utama yang relevan dengan pengembangan aplikasi adalah sebagai berikut:
```text
si-rekrutmen/
├── app/
│   ├── Console/Commands/       # Perintah Artisan khusus
│   ├── Http/Controllers/       # Controller web dan API
│   ├── Http/Resources/         # Format respons API
│   └── Models/                 # Model Eloquent dan relasi
├── database/
│   ├── factories/              # Factory untuk data contoh
│   ├── migrations/             # Definisi skema basis data
│   └── seeders/                # Seeder admin dan data rekrutmen
├── public/                     # Entry point dan aset publik
├── resources/views/             # Blade template
├── routes/
│   ├── api.php                 # Rute RESTful API
│   ├── console.php              # Perintah dan scheduler
│   └── web.php                 # Rute portal dan panel admin
├── postman_collection.json     # Koleksi pengujian API
├── composer.json               # Dependensi PHP
└── package.json                # Dependensi frontend
```
14. Tim Pengembang
Proyek ini disusun oleh mahasiswa Program Studi Teknik Informatika, Fakultas Teknologi Elektro dan Informatika Cerdas, Universitas 17 Agustus 1945 Surabaya.
No.	Nama	Lingkup kontribusi
1	Dwi Indra Putranto	Inisialisasi proyek, konfigurasi lingkungan dan basis data, migrasi, seeder, serta integrasi repositori
2	Ananda Rifqi Ramadhani	Tata letak Blade, modul posisi dan lowongan, portal karier publik, pencarian, dan pagination
3	Ash Syahied Shiddiq	Modul pelamar, lamaran, dokumen, validasi, unggah berkas, dan soft delete
4	Raka Akbar Alfarizy	Modul seleksi, wawancara, pipeline, laporan JOIN, ekspor CSV, RESTful API, dan koleksi Postman
Dosen Pengampu: Ardy Januantoro, S.Kom., M.MT.  
Mata Kuliah: Pengembangan Aplikasi Web  
Tahun Akademik: 2026
15. Batasan Penggunaan
Aplikasi ini dikembangkan untuk keperluan pembelajaran dan demonstrasi implementasi pengembangan aplikasi web. Data yang dibuat oleh seeder merupakan data contoh dan tidak dimaksudkan sebagai data rekrutmen riil. Sebelum digunakan di lingkungan produksi, diperlukan evaluasi lanjutan terhadap keamanan, kebijakan akses, pengelolaan data pribadi, konfigurasi server, pencadangan basis data, serta mekanisme penyimpanan dokumen.
---
Tautan Proyek
Repositori GitHub: https://github.com/ngoding-bro/si-rekrutmen.git
Video demonstrasi: https://drive.google.com/drive/folders/1tlD7-CltjIIGddePVIFt-zkANeqt543J?usp=drive_link
---
<p align="center">
  <em>Dokumentasi proyek Sistem Informasi Rekrutmen — Pengembangan Aplikasi Web, 2026.</em>
</p>
