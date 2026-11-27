# FlipPlay REST API (Laravel 12)

REST API untuk manajemen katalog media (`movie`, `series`, `music`, `podcast`) dan koleksi media pengguna menggunakan Laravel 12, Eloquent ORM (Many-to-Many), Form Request Validation, dan API Resource.

---

## Letak Fungsi & File Implementasi

### 1. CRUD API Lengkap & Status Code
- **Routing:** `routes/api.php`
  - `Route::apiResource('media', MediaController::class)` untuk endpoint `/api/media`.
- **Controller:** `app/Http/Controllers/MediaController.php`
  - `index(Request $request)` — Mengambil daftar media dengan pagination (`paginate(10)`) dan filter pencarian judul (`?title=...`), status `200 OK`.
  - `store(StoreMediaRequest $request)` — Menyimpan data media baru yang sudah tervalidasi, status `201 Created`.
  - `show(Media $medium)` — Menampilkan detail 1 media beserta relasi `users` (eager loading), status `200 OK`.
  - `update(StoreMediaRequest $request, Media $medium)` — Memperbarui data media (`PUT`/`PATCH`), status `200 OK`.
  - `destroy(Media $medium)` — Menghapus media dan mengembalikan pesan konfirmasi JSON, status `200 OK`.

### 2. Eloquent Relationship (Migration, Relasi Entitas & Eager Loading)
- **Migrations:**
  - `database/migrations/2026_11_27_153007_create_media_table.php` — Skema tabel `media` (`id`, `title` unique, `type`, `genre`, `release_year` nullable, `description` nullable, `timestamps`).
  - `database/migrations/2026_11_27_153019_create_media_user_table.php` — Tabel pivot `media_user` dengan `foreignId('media_id')->constrained()->cascadeOnDelete()` dan `foreignId('user_id')->constrained()->cascadeOnDelete()`.
- **Seeder:**
  - `database/seeders/DatabaseSeeder.php` — Mengisi data dummy awal (`User` dan `Media`) untuk pengujian.
- **Models (Many-to-Many):**
  - `app/Models/Media.php` — Mendefinisikan `$fillable` dan relasi `users()` (`belongsToMany(User::class)`).
  - `app/Models/User.php` — Mendefinisikan relasi `media()` (`belongsToMany(Media::class)`).
- **Eager Loading:**
  - `app/Http/Controllers/MediaController.php` (`show`) — `$medium->load('users')`.
  - `app/Http/Controllers/UserController.php` (`getCollection`) — `$user->load('media')`.

### 3. Form Request Validation & Penanganan Error `422`
- **Form Request:** `app/Http/Requests/StoreMediaRequest.php`
  - `authorize()` — Mengizinkan request API (`return true`).
  - `rules()` — Aturan validasi untuk `POST` (`required` pada `title`, `type`, `genre`) dan `PATCH` (`sometimes` + `Rule::unique('media', 'title')->ignore($this->route('medium'))` untuk update parsial).
  - `messages()` — Pesan error kustom Bahasa Indonesia; Laravel otomatis mengembalikan HTTP `422 Unprocessable Entity` jika validasi gagal.

### 4. API Resource & `whenLoaded`
- **Resources:**
  - `app/Http/Resources/MediaResource.php` — Format JSON konsisten untuk `Media` dengan `'users' => UserResource::collection($this->whenLoaded('users'))`.
  - `app/Http/Resources/UserResource.php` — Format JSON konsisten untuk `User` dengan `'media' => MediaResource::collection($this->whenLoaded('media'))`.

### 5. Custom Action di Luar CRUD Standar (`attach` / `detach` Relasi)
- **Routing:** `routes/api.php`
  - `GET /api/users/{user}/collection`
  - `POST /api/users/{user}/collection`
  - `DELETE /api/users/{user}/collection/{media}`
- **Controller:** `app/Http/Controllers/UserController.php`
  - `getCollection(User $user)` — Mengambil daftar koleksi media milik user (`load('media')`), status `200 OK`.
  - `addToCollection(Request $request, User $user)` — Validasi `media_id` (`422` jika tidak valid), cek duplikasi (`409 Conflict` jika sudah ada), lalu `attach()` ke tabel pivot `media_user` (`201 Created`).
  - `removeFromCollection(User $user, Media $media)` — Cek keberadaan media di koleksi user (`404 Not Found` jika tidak ada), lalu `detach()` dari tabel pivot `media_user` (`200 OK`).

---

## Daftar Endpoint API

| Method | Endpoint | Deskripsi |
| --- | --- | --- |
| `GET` | `/api/media` | Daftar media (paginate 10, filter `?title=`) |
| `POST` | `/api/media` | Tambah media baru |
| `GET` | `/api/media/{medium}` | Detail media beserta `users` |
| `PUT/PATCH` | `/api/media/{medium}` | Update data media |
| `DELETE` | `/api/media/{medium}` | Hapus media |
| `GET` | `/api/users/{user}/collection` | Lihat koleksi media milik user |
| `POST` | `/api/users/{user}/collection` | Tambahkan media ke koleksi user (`attach`) |
| `DELETE` | `/api/users/{user}/collection/{media}` | Hapus media dari koleksi user (`detach`) |

---

## Cara Menjalankan Project

1. Salin `.env.example` ke `.env` dan sesuaikan konfigurasi database MySQL (`DB_DATABASE=flipplay_db`).
2. Install dependency:
   ```bash
   composer install
   ```
3. Jalankan migrasi & seeder:
   ```bash
   php artisan migrate:fresh --seed
   ```
4. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
