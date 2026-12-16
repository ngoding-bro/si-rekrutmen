# SI Rekrutmen (Laravel) - EAS Pengembangan Aplikasi Web

Entitas: Posisi, Lowongan, Pelamar, Lamaran, Dokumen, Seleksi (6 tabel saling berelasi).

## Cara pasang (PHP 8.2+, Composer, Laravel 11/12)

```bash
composer create-project laravel/laravel rekrutmen
cd rekrutmen
php artisan install:api          # mengaktifkan routes/api.php
```

1. Salin isi folder ini (app, database, public, resources, routes) ke project, timpa file yang sama.
2. Atur database di `.env` (bawaan SQLite tanpa setup; untuk MySQL isi DB_CONNECTION, DB_DATABASE, dst).
3. Jalankan:
   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

## Alamat
| URL | Isi |
|---|---|
| `/` | Portal karir publik (pencarian lowongan) |
| `/karir/{id}` | Detail lowongan dan form lamar (upload CV) |
| `/admin` | Dashboard admin |
| `/admin/pelamar`, `/admin/lowongan`, ... | CRUD |
| `/admin/laporan` | Inner, Left, dan Right Join |
| `/api/pelamar`, `/api/lowongan` | RESTful API |

Di Postman wajib header `Accept: application/json`. Import `postman_collection.json`.
