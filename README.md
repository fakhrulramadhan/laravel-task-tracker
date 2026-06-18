# Laravel Task Tracker

Aplikasi Task Tracker berbasis Laravel 13 dengan REST API untuk mengelola tugas sehari-hari. Mendukung operasi CRUD (GET, POST, PUT, PATCH, DELETE).

## Fitur

- GET /api/tasks -- Melihat semua tasks (dengan filter status)
- POST /api/tasks -- Menambahkan task baru
- GET /api/tasks/{id} -- Detail task
- PATCH /api/tasks/{id} -- Update status atau field tertentu
- PUT /api/tasks/{id} -- Update seluruh data task
- DELETE /api/tasks/{id} -- Hapus task
- Frontend UI di `/api-tasks`

## Persyaratan Sistem

- PHP ^8.3
- Composer
- MySQL / MariaDB
- Extension PHP: PDO, pdo_mysql, mbstring, xml, bcmath, curl

## Cara Menjalankan Aplikasi

### 1. Clone Project

```bash
git clone <repository-url>
cd laravel-task-tracker
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Di Windows:

```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan koneksi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_task_tracker
DB_USERNAME=root
DB_PASSWORD=password_anda
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Buat Database

Buat database MySQL dengan nama yang sudah diatur di `.env`:

```sql
CREATE DATABASE db_task_tracker;
```

### 6. Jalankan Migration dan Seeder

```bash
php artisan migrate
php artisan db:seed --class=TaskSeeder
```

### 7. Jalankan Development Server

```bash
php artisan serve
```

Aplikasi akan berjalan di http://127.0.0.1:8000

## Testing API

### Via Frontend UI

Buka http://127.0.0.1:8000/api-tasks di browser untuk mencoba fitur:
- Tambah task baru
- Filter task berdasarkan status
- Toggle status (pending atau completed)
- Hapus task

### Via Postman

Import file `postman_collection.json` ke Postman:
1. Buka Postman
2. Klik Import dan pilih Upload Files
3. Pilih file `postman_collection.json`
4. Semua endpoint siap digunakan

### Via cURL

```bash
curl -H "Accept: application/json" http://127.0.0.1:8000/api/tasks

curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"Task Baru","description":"Deskripsi task"}'

curl -X PATCH http://127.0.0.1:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"status":"completed"}'

curl -X DELETE http://127.0.0.1:8000/api/tasks/1 \
  -H "Accept: application/json"
```

## Struktur Project

```
app/
  Http/Controllers/Api/TaskController.php
  Models/Task.php
bootstrap/app.php
database/
  factories/TaskFactory.php
  migrations/2026_06_19_000001_create_tasks_table.php
  seeders/TaskSeeder.php
resources/views/api-tasks.blade.php
routes/
  api.php
  web.php
API_DOCUMENTATION.md
postman_collection.json
README.md
```

## Dokumentasi API Lengkap

Lihat [API_DOCUMENTATION.md](./API_DOCUMENTATION.md) untuk dokumentasi API yang detail, termasuk endpoint, request/response, contoh cURL, status code, dan struktur database.

## Catatan

- Filter status menggunakan query parameter `?status=pending` atau `?status=completed` pada endpoint GET.
- Endpoint POST/PUT/PATCH mengembalikan status 422 jika validasi gagal.
- Endpoint GET/PATCH/PUT/DELETE mengembalikan status 404 jika ID tidak ditemukan.

## Licenses

[MIT License](https://opensource.org/licenses/MIT)
