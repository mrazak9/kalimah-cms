# Kalimah CMS Backend - Panduan Lengkap

Backend API untuk Kalimah CMS menggunakan Laravel 10 dengan Laravel Sanctum untuk authentication.

## Teknologi yang Digunakan

- Laravel 10.x
- PHP 8.1+
- MySQL 8.0+ / PostgreSQL 15+
- Laravel Sanctum (API Authentication)
- Redis (Queue & Cache) - Optional

## Fitur Backend

### Authentication & Authorization

- Login/Logout dengan Laravel Sanctum
- Multi-role management (Super Admin, Admin, Editor, Author)
- Permission-based access control
- Activity logging untuk semua aksi user

### Content Management

- **Pages Management**: CRUD pages dengan SEO meta tags
- **Posts Management**: CRUD posts dengan categories, tags, featured image, gallery
- **Categories**: Hierarchical categories dengan parent-child relationship
- **Tags**: Tag system untuk posts
- **Media Library**: Upload & manage files dengan metadata

### Navigation & Settings

- **Menu Builder**: Dynamic menu management dengan nested items
- **Settings**: Key-value based settings dengan caching

### User Management

- User CRUD operations
- Role assignment
- Activity logs tracking

## Struktur Database

### Tables

- `users` - User accounts
- `roles` - User roles
- `permissions` - System permissions
- `role_user` - Pivot table untuk user-role relationship
- `permission_role` - Pivot table untuk role-permission relationship
- `pages` - Static pages
- `posts` - Blog posts/articles
- `categories` - Post categories
- `tags` - Post tags
- `post_tag` - Pivot table untuk post-tag relationship
- `media` - Media files
- `menus` - Menu definitions
- `menu_items` - Menu items dengan nested support
- `settings` - System settings
- `activity_logs` - User activity tracking

## Installation

### 1. Clone Repository & Install Dependencies

```bash
cd backend
composer install
```

### 2. Environment Setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dan sesuaikan dengan konfigurasi database Anda:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kalimah-cms
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Run Migrations

```bash
php artisan migrate
```

### 4. Run Seeders (Optional)

Jalankan seeders untuk membuat data awal (roles, permissions, admin user):

```bash
php artisan db:seed
```

Default admin credentials:

- Email: admin@kalimah.com
- Password: password

### 5. Storage Link

```bash
php artisan storage:link
```

### 6. Start Development Server

```bash
php artisan serve
```

API akan tersedia di: `http://localhost:8000/api`

## API Endpoints

### Authentication

```
POST   /api/auth/login          - Login user
POST   /api/auth/register       - Register new user
POST   /api/auth/logout         - Logout user
GET    /api/auth/user           - Get authenticated user
POST   /api/auth/refresh        - Refresh token
```

### Pages

```
GET    /api/pages               - Get all pages
POST   /api/pages               - Create new page
GET    /api/pages/{id}          - Get specific page
PUT    /api/pages/{id}          - Update page
DELETE /api/pages/{id}          - Delete page
```

### Posts

```
GET    /api/posts               - Get all posts (with filters, search, pagination)
POST   /api/posts               - Create new post
GET    /api/posts/{id}          - Get specific post
PUT    /api/posts/{id}          - Update post
DELETE /api/posts/{id}          - Delete post
```

Query Parameters untuk GET /api/posts:

- `status` - Filter by status (draft, published, scheduled)
- `category_id` - Filter by category
- `is_featured` - Filter featured posts (true/false)
- `search` - Search in title and content
- `sort_by` - Sort by field (default: created_at)
- `sort_order` - Sort order (asc/desc, default: desc)
- `per_page` - Items per page (default: 15)

### Categories

```
GET    /api/categories          - Get all categories
POST   /api/categories          - Create new category
GET    /api/categories/{id}     - Get specific category
PUT    /api/categories/{id}     - Update category
DELETE /api/categories/{id}     - Delete category
```

### Tags

```
GET    /api/tags                - Get all tags
POST   /api/tags                - Create new tag
GET    /api/tags/{id}           - Get specific tag
PUT    /api/tags/{id}           - Update tag
DELETE /api/tags/{id}           - Delete tag
```

### Media

```
GET    /api/media               - Get all media
POST   /api/media/upload        - Upload new media file
GET    /api/media/{id}          - Get specific media
DELETE /api/media/{id}          - Delete media
```

### Menus

```
GET    /api/menus               - Get all menus
POST   /api/menus               - Create new menu
GET    /api/menus/{id}          - Get specific menu
PUT    /api/menus/{id}          - Update menu
DELETE /api/menus/{id}          - Delete menu
```

### Users

```
GET    /api/users               - Get all users
POST   /api/users               - Create new user
GET    /api/users/{id}          - Get specific user
PUT    /api/users/{id}          - Update user
DELETE /api/users/{id}          - Delete user
```

### Roles

```
GET    /api/roles               - Get all roles
POST   /api/roles               - Create new role
GET    /api/roles/{id}          - Get specific role
PUT    /api/roles/{id}          - Update role
```

### Settings

```
GET    /api/settings            - Get all settings
GET    /api/settings/{group}    - Get settings by group
POST   /api/settings            - Update single setting
POST   /api/settings/bulk       - Update multiple settings
```

### Dashboard

```
GET    /api/dashboard           - Get dashboard statistics
```

## Authentication

API menggunakan Laravel Sanctum untuk authentication. Setelah login, Anda akan mendapatkan token yang harus disertakan dalam setiap request:

```
Authorization: Bearer YOUR_TOKEN_HERE
```

Contoh login request:

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@kalimah.com","password":"password"}'
```

Response:

```json
{
  "message": "Login successful",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@kalimah.com",
    "roles": [...]
  },
  "token": "1|abc123..."
}
```

## Yang Sudah Diimplementasi

✅ Database migrations untuk semua tabel (14 migrations):

- roles, permissions, role_user, permission_role
- pages, posts, categories, tags, post_tag
- media, menus, menu_items
- settings, activity_logs

✅ Models dengan relationships lengkap:

- User, Role, Permission
- Page, Post, Category, Tag
- Media, Menu, MenuItem
- Setting, ActivityLog

✅ Authentication dengan Laravel Sanctum

- Login, Logout, Register, Refresh token
- Activity logging

✅ PostController lengkap dengan:

- CRUD operations
- Filter by status, category, featured
- Search functionality
- Sorting & pagination
- Activity logging

✅ API Routes setup untuk semua endpoints

✅ Role-based access control structure

✅ Settings management dengan caching

## Yang Perlu Dilengkapi

Untuk melengkapi backend, Anda perlu:

### 1. Implementasi Controllers (Priority)

- [ ] PageController (mirip dengan PostController)
- [ ] CategoryController
- [ ] TagController
- [ ] MediaController (dengan file upload handling)
- [ ] MenuController & MenuItemController
- [ ] UserController
- [ ] RoleController
- [ ] SettingController
- [ ] DashboardController (statistics)

### 2. Request Validation Classes

Buat Form Request untuk validasi yang lebih terstruktur:

```bash
php artisan make:request StorePostRequest
php artisan make:request UpdatePostRequest
# ... dan seterusnya untuk resource lainnya
```

### 3. API Resources

Buat Resource classes untuk format response yang konsisten:

```bash
php artisan make:resource PostResource
php artisan make:resource PostCollection
# ... dan seterusnya
```

### 4. Policies

Implementasi authorization policies:

```bash
php artisan make:policy PostPolicy
# ... dan seterusnya
```

### 5. Lengkapi Seeders

Edit file seeders yang sudah dibuat:

- `RoleSeeder` - Buat roles: super_admin, admin, editor, author
- `PermissionSeeder` - Buat permissions untuk setiap resource
- `UserSeeder` - Buat user admin default
- `SettingSeeder` - Buat settings default (site name, logo, dll)

### 6. CORS Configuration

Edit `config/cors.php` untuk mengizinkan frontend Vue.js:

```php
'paths' => ['api/*'],
'allowed_origins' => ['http://localhost:3000'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
'supports_credentials' => true,
```

### 7. Testing

Buat tests untuk API endpoints:

```bash
php artisan make:test PostTest
```

## Contoh Implementasi Controller

Lihat `PostController.php` sebagai template untuk membuat controllers lainnya. Struktur yang sama dapat digunakan untuk:

- PageController
- CategoryController
- TagController
- dll

## Models Relationship

### User

- `hasMany` Posts (as author)
- `hasMany` Pages (as author)
- `hasMany` Media (as uploader)
- `belongsToMany` Roles
- `hasMany` ActivityLogs
- Methods: `hasRole()`, `hasAnyRole()`, `hasPermission()`

### Role

- `belongsToMany` Users
- `belongsToMany` Permissions
- Methods: `hasPermission()`, `givePermissionTo()`, `revokePermissionTo()`

### Post

- `belongsTo` User (author)
- `belongsTo` Category
- `belongsToMany` Tags
- Scopes: `published()`, `draft()`, `featured()`
- Uses SoftDeletes
- Method: `incrementViews()`

### Page

- `belongsTo` User (author)
- Scopes: `published()`, `draft()`
- Uses SoftDeletes

### Category

- `belongsTo` Category (parent)
- `hasMany` Category (children)
- `hasMany` Posts
- Scope: `root()`

### Tag

- `belongsToMany` Posts

### Media

- `belongsTo` User (uploader)
- Attributes: `url`, `human_size`
- Methods: `isImage()`, `isVideo()`, `isDocument()`

### Menu

- `hasMany` MenuItems

### MenuItem

- `belongsTo` Menu
- `belongsTo` MenuItem (parent)
- `hasMany` MenuItems (children)
- Scope: `root()`

### Setting

- Static methods: `get()`, `set()`, `getByGroup()`
- With caching support

### ActivityLog

- `belongsTo` User
- `morphTo` Model
- Static method: `log()`

## File Structure

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php ✅
│   │   │       ├── PostController.php ✅
│   │   │       ├── PageController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── TagController.php
│   │   │       ├── MediaController.php
│   │   │       ├── MenuController.php
│   │   │       ├── MenuItemController.php
│   │   │       ├── UserController.php
│   │   │       ├── RoleController.php
│   │   │       ├── SettingController.php
│   │   │       └── DashboardController.php
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/ ✅ (All models complete)
│   │   ├── User.php
│   │   ├── Role.php
│   │   ├── Permission.php
│   │   ├── Page.php
│   │   ├── Post.php
│   │   ├── Category.php
│   │   ├── Tag.php
│   │   ├── Media.php
│   │   ├── Menu.php
│   │   ├── MenuItem.php
│   │   ├── Setting.php
│   │   └── ActivityLog.php
│   └── Policies/
├── database/
│   ├── migrations/ ✅ (All migrations complete)
│   └── seeders/
│       ├── RoleSeeder.php
│       ├── PermissionSeeder.php
│       ├── UserSeeder.php
│       └── SettingSeeder.php
├── routes/
│   └── api.php ✅
└── config/
    ├── cors.php
    └── sanctum.php ✅
```

## Tips Development

1. **Testing API dengan Postman/Insomnia**
   Import collection dari endpoint list di atas

2. **Database Management**
   Gunakan Laravel Tinker untuk testing:

   ```bash
   php artisan tinker
   >>> User::first()
   >>> Post::with('author')->get()
   ```

3. **Clear Cache**

   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

4. **View Routes**
   ```bash
   php artisan route:list --path=api
   ```

## Security Best Practices

- Gunakan HTTPS di production
- Set rate limiting di routes
- Validate semua input
- Sanitize output
- Use prepared statements (Eloquent sudah handle ini)
- Hash passwords dengan bcrypt
- Protect against CSRF (Sanctum handle ini)
- Implement proper CORS configuration

## Contributing

Silakan ikuti struktur dan pattern yang sudah ada saat menambahkan fitur baru.

## License

Proprietary - Kalimah CMS
