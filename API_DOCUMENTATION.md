# API Documentation - Laravel Task Tracker

Dokumentasi REST API untuk aplikasi Laravel Task Tracker.

## Base URL

```
http://127.0.0.1:8000/api
```

## Headers

Semua request wajib menyertakan header berikut:

| Header | Value |
|--------|-------|
| Accept | application/json |
| Content-Type | application/json (khusus POST/PUT/PATCH) |

## Endpoints

### 1. GET All Tasks

Mengambil seluruh daftar tasks.

```
GET /api/tasks
```

Response (200 OK):

```json
{
    "success": true,
    "message": "Daftar tasks berhasil diambil",
    "data": [
        {
            "id": 1,
            "title": "Belajar Laravel API",
            "description": "Mempelajari cara membuat REST API dengan Laravel",
            "status": "pending",
            "created_at": "2026-06-19T00:00:00.000000Z",
            "updated_at": "2026-06-19T00:00:00.000000Z"
        }
    ]
}
```

### 2. GET Tasks by Status (Filter)

Mengambil tasks berdasarkan status.

```
GET /api/tasks?status=pending
GET /api/tasks?status=completed
```

Parameter Query:

| Parameter | Tipe | Wajib | Deskripsi |
|-----------|------|-------|-----------|
| status | string | Tidak | Filter: pending atau completed |

Response (200 OK):

```json
{
    "success": true,
    "message": "Daftar tasks berhasil diambil",
    "data": [ ... ]
}
```

### 3. GET Single Task

Mengambil detail satu task berdasarkan ID.

```
GET /api/tasks/{id}
```

Parameter Path:

| Parameter | Tipe | Wajib | Deskripsi |
|-----------|------|-------|-----------|
| id | integer | Ya | ID task |

Response (200 OK):

```json
{
    "success": true,
    "message": "Detail task berhasil diambil",
    "data": {
        "id": 1,
        "title": "Belajar Laravel API",
        "description": "Mempelajari cara membuat REST API dengan Laravel",
        "status": "pending",
        "created_at": "2026-06-19T00:00:00.000000Z",
        "updated_at": "2026-06-19T00:00:00.000000Z"
    }
}
```

Response (404 Not Found):

```json
{
    "success": false,
    "message": "Task tidak ditemukan"
}
```

### 4. POST Create Task

Membuat task baru.

```
POST /api/tasks
```

Request Body:

| Field | Tipe | Wajib | Deskripsi |
|-------|------|-------|-----------|
| title | string | Ya | Judul task (max 255 karakter) |
| description | string | Tidak | Deskripsi task |
| status | string | Tidak | Default pending, bisa diisi completed |

Contoh Request:

```json
{
    "title": "Belajar Laravel API",
    "description": "Mempelajari REST API dengan Laravel Framework"
}
```

Response (201 Created):

```json
{
    "success": true,
    "message": "Task berhasil dibuat",
    "data": {
        "id": 4,
        "title": "Belajar Laravel API",
        "description": "Mempelajari REST API dengan Laravel Framework",
        "status": "pending",
        "created_at": "2026-06-19T00:00:00.000000Z",
        "updated_at": "2026-06-19T00:00:00.000000Z"
    }
}
```

Response (422 Validation Error):

```json
{
    "message": "The title field is required.",
    "errors": {
        "title": ["The title field is required."]
    }
}
```

### 5. PATCH Update Task (Partial)

Memperbarui sebagian data task, cocok untuk update status.

```
PATCH /api/tasks/{id}
```

Request Body (minimal satu field):

| Field | Tipe | Wajib | Deskripsi |
|-------|------|-------|-----------|
| title | string | Tidak | Judul task baru |
| description | string | Tidak | Deskripsi task baru |
| status | string | Tidak | pending atau completed |

Contoh update status saja:

```json
{
    "status": "completed"
}
```

Response (200 OK):

```json
{
    "success": true,
    "message": "Task berhasil diperbarui",
    "data": {
        "id": 1,
        "title": "Belajar Laravel API",
        "description": "Mempelajari cara membuat REST API dengan Laravel",
        "status": "completed",
        "created_at": "2026-06-19T00:00:00.000000Z",
        "updated_at": "2026-06-19T00:00:01.000000Z"
    }
}
```

### 6. PUT Update Task (Full)

Memperbarui seluruh data task.

```
PUT /api/tasks/{id}
```

Request Body:

| Field | Tipe | Wajib | Deskripsi |
|-------|------|-------|-----------|
| title | string | Ya | Judul task |
| description | string | Tidak | Deskripsi task |
| status | string | Ya | pending atau completed |

Response (200 OK): Sama seperti PATCH.

### 7. DELETE Task

Menghapus task berdasarkan ID.

```
DELETE /api/tasks/{id}
```

Response (200 OK):

```json
{
    "success": true,
    "message": "Task berhasil dihapus"
}
```

Response (404 Not Found):

```json
{
    "success": false,
    "message": "Task tidak ditemukan"
}
```

## Status Task

| Value | Deskripsi |
|-------|-----------|
| pending | Task belum selesai |
| completed | Task sudah selesai |

## Contoh dengan cURL

```bash
# GET all tasks
curl -H "Accept: application/json" http://127.0.0.1:8000/api/tasks

# GET tasks by status
curl -H "Accept: application/json" "http://127.0.0.1:8000/api/tasks?status=pending"

# GET single task
curl -H "Accept: application/json" http://127.0.0.1:8000/api/tasks/1

# POST create task
curl -X POST http://127.0.0.1:8000/api/tasks \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"Task Baru","description":"Deskripsi task"}'

# PATCH update status
curl -X PATCH http://127.0.0.1:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"status":"completed"}'

# PUT update full task
curl -X PUT http://127.0.0.1:8000/api/tasks/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"title":"Judul Baru","description":"Deskripsi Baru","status":"pending"}'

# DELETE task
curl -X DELETE http://127.0.0.1:8000/api/tasks/1 \
  -H "Accept: application/json"
```

## Struktur Database

Tabel: tasks

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint (auto increment) | Primary key |
| title | varchar(255) | Judul task |
| description | text (nullable) | Deskripsi task |
| status | enum(pending,completed) | Status task, default pending |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diupdate |
