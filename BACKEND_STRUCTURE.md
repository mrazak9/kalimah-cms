# Backend Structure (Laravel)

## Complete Directory Structure

```
backend/
├── app/
│   ├── Console/
│   │   └── Commands/
│   ├── Exceptions/
│   │   └── Handler.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── Auth/
│   │   │   │   │   ├── AuthController.php
│   │   │   │   │   ├── ProfileController.php
│   │   │   │   │   └── PasswordController.php
│   │   │   │   ├── Content/
│   │   │   │   │   ├── PageController.php
│   │   │   │   │   ├── PostController.php
│   │   │   │   │   ├── CategoryController.php
│   │   │   │   │   └── TagController.php
│   │   │   │   ├── Media/
│   │   │   │   │   └── MediaController.php
│   │   │   │   ├── Navigation/
│   │   │   │   │   ├── MenuController.php
│   │   │   │   │   └── MenuItemController.php
│   │   │   │   ├── User/
│   │   │   │   │   ├── UserController.php
│   │   │   │   │   └── RoleController.php
│   │   │   │   ├── Settings/
│   │   │   │   │   └── SettingController.php
│   │   │   │   └── Dashboard/
│   │   │   │       └── DashboardController.php
│   │   │   └── Controller.php
│   │   ├── Middleware/
│   │   │   ├── Authenticate.php
│   │   │   ├── CheckRole.php
│   │   │   ├── CheckPermission.php
│   │   │   └── EnsureEmailIsVerified.php
│   │   ├── Requests/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginRequest.php
│   │   │   │   └── RegisterRequest.php
│   │   │   ├── Content/
│   │   │   │   ├── StorePageRequest.php
│   │   │   │   ├── UpdatePageRequest.php
│   │   │   │   ├── StorePostRequest.php
│   │   │   │   └── UpdatePostRequest.php
│   │   │   ├── Media/
│   │   │   │   └── UploadMediaRequest.php
│   │   │   └── User/
│   │   │       ├── StoreUserRequest.php
│   │   │       └── UpdateUserRequest.php
│   │   └── Resources/
│   │       ├── PageResource.php
│   │       ├── PostResource.php
│   │       ├── CategoryResource.php
│   │       ├── MediaResource.php
│   │       ├── UserResource.php
│   │       └── RoleResource.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Page.php
│   │   ├── Post.php
│   │   ├── Category.php
│   │   ├── Tag.php
│   │   ├── Media.php
│   │   ├── Menu.php
│   │   ├── MenuItem.php
│   │   └── Setting.php
│   ├── Policies/
│   │   ├── PagePolicy.php
│   │   ├── PostPolicy.php
│   │   ├── UserPolicy.php
│   │   └── MediaPolicy.php
│   ├── Providers/
│   │   ├── AppServiceProvider.php
│   │   ├── AuthServiceProvider.php
│   │   └── RouteServiceProvider.php
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── ContentService.php
│   │   ├── MediaService.php
│   │   └── SettingService.php
│   └── Traits/
│       ├── HasSlug.php
│       ├── HasSeo.php
│       └── Publishable.php
├── bootstrap/
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── cors.php
│   ├── database.php
│   ├── permission.php
│   └── sanctum.php
├── database/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   ├── PageFactory.php
│   │   └── PostFactory.php
│   ├── migrations/
│   │   ├── 2024_01_01_000001_create_users_table.php
│   │   ├── 2024_01_01_000002_create_roles_tables.php
│   │   ├── 2024_01_01_000003_create_pages_table.php
│   │   ├── 2024_01_01_000004_create_posts_table.php
│   │   ├── 2024_01_01_000005_create_categories_table.php
│   │   ├── 2024_01_01_000006_create_tags_table.php
│   │   ├── 2024_01_01_000007_create_media_table.php
│   │   ├── 2024_01_01_000008_create_menus_table.php
│   │   ├── 2024_01_01_000009_create_menu_items_table.php
│   │   └── 2024_01_01_000010_create_settings_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php
│       ├── UserSeeder.php
│       └── SettingSeeder.php
├── public/
│   └── index.php
├── resources/
│   └── views/
│       └── welcome.blade.php
├── routes/
│   ├── api.php
│   ├── web.php
│   └── channels.php
├── storage/
│   ├── app/
│   │   ├── public/
│   │   │   ├── media/
│   │   │   └── uploads/
│   │   └── private/
│   ├── framework/
│   └── logs/
├── tests/
│   ├── Feature/
│   │   ├── Auth/
│   │   │   └── AuthenticationTest.php
│   │   ├── Content/
│   │   │   ├── PageTest.php
│   │   │   └── PostTest.php
│   │   └── User/
│   │       └── UserManagementTest.php
│   └── Unit/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── phpunit.xml
└── README.md
```

## Key Files to Create

### 1. config/cors.php
Configure CORS for SPA communication

### 2. routes/api.php
Define all API routes with middleware

### 3. app/Http/Kernel.php
Register custom middleware

### 4. database/migrations/
Create all database tables

### 5. database/seeders/
Initial data for roles, users, settings

## Important Configurations

### .env
```env
APP_NAME="Kalimah CMS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kalimah_cms
DB_USERNAME=root
DB_PASSWORD=

SANCTUM_STATEFUL_DOMAINS=localhost:5173,localhost:3000
SESSION_DRIVER=cookie
SESSION_DOMAIN=localhost
```

### config/sanctum.php
```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 'localhost:5173')),
```

### config/cors.php
```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'supports_credentials' => true,
```
