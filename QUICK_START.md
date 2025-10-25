# Kalimah CMS - Quick Start Guide

Panduan cepat untuk memulai development Kalimah CMS Backend.

## Prerequisites

- PHP 8.1 atau lebih tinggi
- Composer
- MySQL 8.0+ atau PostgreSQL 15+
- Git

## Setup Backend (5 Menit)

### 1. Install Dependencies

```bash
cd backend
composer install
```

### 2. Configure Environment

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan:

```env
APP_NAME="Kalimah CMS"
APP_URL=http://localhost:8000

DB_DATABASE=kalimah_cms
DB_USERNAME=root
DB_PASSWORD=your_password

FRONTEND_URL=http://localhost:3000
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Create Database

Buat database `kalimah_cms` di MySQL/PostgreSQL Anda:

```sql
CREATE DATABASE kalimah_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. (Optional) Run Seeders

Jika seeders sudah diisi, jalankan:

```bash
php artisan db:seed
```

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Start Development Server

```bash
php artisan serve
```

Backend sekarang berjalan di: **http://localhost:8000**

## Test API

### Test dengan cURL

**Tanpa seeder** (belum ada user):
```bash
# Register first
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Admin",
    "email": "admin@kalimah.com",
    "password": "password",
    "password_confirmation": "password"
  }'
```

**Dengan seeder** (sudah ada admin):
```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@kalimah.com",
    "password": "password"
  }'
```

Response akan berisi token:
```json
{
  "message": "Login successful",
  "user": { ... },
  "token": "1|xxxxxxxxxxxxx"
}
```

### Test Protected Endpoint

```bash
# Get Posts (replace TOKEN with your actual token)
curl -X GET http://localhost:8000/api/posts \
  -H "Authorization: Bearer TOKEN"

# Create Post
curl -X POST http://localhost:8000/api/posts \
  -H "Authorization: Bearer TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "My First Post",
    "content": "This is the content",
    "status": "published"
  }'
```

## Available Endpoints

### Authentication (Public)
- `POST /api/auth/login` - Login
- `POST /api/auth/register` - Register

### Authentication (Protected)
- `POST /api/auth/logout` - Logout
- `GET /api/auth/user` - Get current user
- `POST /api/auth/refresh` - Refresh token

### Content (Protected)
- `GET /api/posts` - List posts
- `POST /api/posts` - Create post
- `GET /api/posts/{id}` - Get post
- `PUT /api/posts/{id}` - Update post
- `DELETE /api/posts/{id}` - Delete post

Similar endpoints tersedia untuk:
- `/api/pages`
- `/api/categories`
- `/api/tags`
- `/api/media`
- `/api/menus`
- `/api/users`
- `/api/roles`

## Database Schema

Lihat semua migrations di: `backend/database/migrations/`

**Main Tables**:
- `users`, `roles`, `permissions`
- `pages`, `posts`, `categories`, `tags`
- `media`, `menus`, `menu_items`
- `settings`, `activity_logs`

## Models

Semua models ada di: `backend/app/Models/`

**Key Models**:
- `User` - User accounts dengan roles
- `Post` - Blog posts dengan category & tags
- `Page` - Static pages
- `Category` - Hierarchical categories
- `Tag` - Post tags
- `Media` - File uploads
- `Menu` & `MenuItem` - Navigation
- `Setting` - Site settings
- `ActivityLog` - Activity tracking

## Development Workflow

### 1. Tambah Fitur Baru

Misal menambah Category CRUD:

```bash
# Model sudah ada, cukup implement controller
# Edit: backend/app/Http/Controllers/Api/CategoryController.php
```

Ikuti pattern dari `PostController.php`

### 2. Test dengan Postman/Insomnia

Import endpoints atau buat collection baru.

### 3. Check Activity Logs

Semua aktivitas tercatat di tabel `activity_logs`.

```php
// View logs
php artisan tinker
>>> ActivityLog::latest()->take(10)->get();
```

## Troubleshooting

### Error: "Base table or view not found"
```bash
php artisan migrate:fresh
```

### Error: "Class not found"
```bash
composer dump-autoload
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Permission Error (Storage)
```bash
chmod -R 775 storage bootstrap/cache
```

## Useful Commands

```bash
# View routes
php artisan route:list --path=api

# Database tinker
php artisan tinker

# Create migration
php artisan make:migration create_example_table

# Create model
php artisan make:model Example

# Create controller
php artisan make:controller Api/ExampleController --api

# Create seeder
php artisan make:seeder ExampleSeeder

# Run specific seeder
php artisan db:seed --class=ExampleSeeder

# Rollback migration
php artisan migrate:rollback

# Fresh migrate (drop all & re-run)
php artisan migrate:fresh

# Fresh migrate with seed
php artisan migrate:fresh --seed
```

## Next Steps

1. ✅ Backend setup selesai
2. 📝 Lengkapi controllers yang masih kosong
3. 📝 Isi seeders untuk data dummy
4. 📝 Buat Form Requests untuk validation
5. 📝 Buat API Resources untuk response
6. 🚀 Setup Frontend (Vue.js)
7. 🔗 Integrate Frontend dengan Backend

## Documentation

- **Full Backend Guide**: `BACKEND_GUIDE.md`
- **Implementation Summary**: `IMPLEMENTATION_SUMMARY.md`
- **Original Specs**: `kalimah-cms-specs.md`

## Support

Jika ada pertanyaan atau masalah:
1. Check dokumentasi di folder root
2. Lihat example di `PostController.php`
3. Check Laravel documentation: https://laravel.com/docs

---

**Happy Coding! 🚀**
