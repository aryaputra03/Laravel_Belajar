# Task Manager

Aplikasi daftar tugas pribadi berbasis Laravel 13. Project latihan untuk
mendalami mekanisme inti Laravel: migration, Eloquent, resource controller,
Form Request, Policy, query scope, dan feature test.

## Fitur

- Register, login, dan logout (autentikasi manual dengan session)
- CRUD tugas (judul, deskripsi, status, tenggat)
- Filter berdasarkan status dan pagination
- Tandai tugas selesai / belum selesai
- Setiap user hanya dapat melihat dan mengubah tugasnya sendiri (Policy)
- Seeder dan factory untuk data uji
- Feature test untuk alur utama dan skenario keamanan

## Tech Stack

| Komponen | Pilihan |
|---|---|
| Bahasa | PHP 8.3+ |
| Framework | Laravel 13 |
| Database | SQLite (dapat diganti MySQL/PostgreSQL lewat `.env`) |
| Template | Blade |
| Styling & build | Tailwind CSS, Vite |
| Testing | Pest / PHPUnit |

## Prasyarat

PHP 8.3+ (ekstensi umum Laravel, termasuk `pdo_sqlite`), Composer 2.x,
Node.js dan npm, Git.

## Instalasi

```bash
git clone https://github.com/aryaputra03/Laravel_Belajar.git
cd Laravel_Belajar
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
```

## Menjalankan

```bash
php artisan serve
```

Untuk pengembangan, jalankan juga `npm run dev` di terminal lain.
Buka http://127.0.0.1:8000. Akun demo (dari seeder):

- Email: `demo@example.com`
- Password: `password`

## Menjalankan Test

```bash
php artisan test
```

## Arsitektur Singkat

```
Request -> Route -> Middleware (auth) -> Controller
        -> Form Request (validasi) + Policy (otorisasi)
        -> Eloquent Model -> Database -> Blade View
```

- Validasi: `StoreTaskRequest`, `UpdateTaskRequest`
- Otorisasi: `TaskPolicy` (user hanya mengakses tugas miliknya, selain itu 403)
- Task selalu dibuat lewat relasi `$user->tasks()`, sehingga `user_id` tidak bisa dipalsukan dari form

## Lisensi

Project latihan pribadi.
