# Spesifikasi Teknis CMS Portal Kalimah

## 1. Overview Sistem
CMS (Content Management System) untuk portal utama Kalimah yang dibangun dengan arsitektur modern menggunakan Laravel sebagai backend API dan Vue.js sebagai frontend SPA.

## 2. Tech Stack

### Backend (Laravel)
- **Framework**: Laravel 11.x
- **PHP Version**: PHP 8.2+
- **Database**: MySQL 8.0+ / PostgreSQL 15+
- **Authentication**: Laravel Sanctum (SPA Authentication)
- **API**: RESTful API
- **File Storage**: Laravel Storage (Local/S3)
- **Queue**: Redis Queue
- **Cache**: Redis Cache
- **Search**: Laravel Scout + Meilisearch/Algolia (optional)

### Frontend (Vue.js)
- **Framework**: Vue.js 3.x (Composition API)
- **Build Tool**: Vite 5.x
- **State Management**: Pinia
- **Router**: Vue Router 4.x
- **HTTP Client**: Axios
- **UI Framework**: 
  - Tailwind CSS 3.x
  - Headless UI / Shadcn Vue (untuk komponen)
- **Form Handling**: VeeValidate + Yup
- **Rich Text Editor**: TipTap / Quill
- **Image Upload**: Vue Dropzone / vue-advanced-cropper
- **Notifications**: Vue Toastification
- **Icons**: Heroicons / Lucide Icons

### Additional Tools
- **Package Manager**: Composer (Backend), npm/pnpm (Frontend)
- **Version Control**: Git
- **Code Quality**: 
  - PHPStan / Larastan (Backend)
  - ESLint + Prettier (Frontend)
- **Testing**: 
  - PHPUnit + Pest (Backend)
  - Vitest (Frontend)
- **API Documentation**: Scribe / L5-Swagger

## 3. Fitur Utama CMS

### 3.1 Authentication & Authorization
- Login/Logout sistem
- Multi-role management (Super Admin, Admin, Editor, Author)
- Permission-based access control
- Two-Factor Authentication (optional)
- Activity logging

### 3.2 Content Management
- **Pages Management**
  - Create, Read, Update, Delete pages
  - Page templates
  - SEO meta tags
  - URL slug management
  - Publish/Draft/Schedule status
  
- **Posts/Articles Management**
  - Categories & subcategories
  - Tags system
  - Featured images
  - Image gallery
  - Rich text editor
  - Author attribution
  - Comments management (optional)
  
- **Media Library**
  - Upload multiple files
  - Image optimization
  - Folder organization
  - Search & filter
  - File metadata

### 3.3 Navigation Management
- Menu builder (drag & drop)
- Multiple menu locations
- Nested menu items
- Custom links

### 3.4 User Management
- User CRUD operations
- Role assignment
- Profile management
- Password reset
- User activity logs

### 3.5 Settings
- General settings (site name, logo, favicon)
- Email configuration
- Social media links
- Analytics integration
- Cache management
- Backup & restore

### 3.6 Dashboard
- Statistics overview
- Recent activities
- Quick actions
- Content analytics

## 4. Struktur Database

### Tables (Minimum)
```
- users
- roles
- permissions
- role_user (pivot)
- permission_role (pivot)
- pages
- posts
- categories
- tags
- post_tag (pivot)
- media
- menus
- menu_items
- settings
- activity_logs
```

## 5. API Endpoints Structure

### Authentication
```
POST   /api/auth/login
POST   /api/auth/logout
POST   /api/auth/refresh
GET    /api/auth/user
```

### Content Management
```
# Pages
GET    /api/pages
POST   /api/pages
GET    /api/pages/{id}
PUT    /api/pages/{id}
DELETE /api/pages/{id}

# Posts
GET    /api/posts
POST   /api/posts
GET    /api/posts/{id}
PUT    /api/posts/{id}
DELETE /api/posts/{id}

# Categories
GET    /api/categories
POST   /api/categories
PUT    /api/categories/{id}
DELETE /api/categories/{id}

# Media
GET    /api/media
POST   /api/media/upload
DELETE /api/media/{id}
```

### User & Role Management
```
GET    /api/users
POST   /api/users
PUT    /api/users/{id}
DELETE /api/users/{id}

GET    /api/roles
POST   /api/roles
PUT    /api/roles/{id}
```

## 6. Frontend Structure

```
src/
├── assets/
│   ├── css/
│   └── images/
├── components/
│   ├── common/
│   ├── forms/
│   ├── layout/
│   └── media/
├── composables/
├── layouts/
│   ├── AuthLayout.vue
│   └── DashboardLayout.vue
├── pages/
│   ├── auth/
│   ├── dashboard/
│   ├── pages/
│   ├── posts/
│   ├── media/
│   ├── users/
│   └── settings/
├── router/
├── stores/
├── utils/
└── App.vue
```

## 7. Backend Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthController.php
│   │   │   ├── PageController.php
│   │   │   ├── PostController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── MediaController.php
│   │   │   └── UserController.php
│   │   └── ...
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Policies/
├── Services/
└── Traits/
```

## 8. Security Features

- CSRF Protection (Laravel default)
- XSS Protection
- SQL Injection Prevention (Eloquent ORM)
- Rate Limiting
- Input Validation & Sanitization
- File Upload Validation
- Secure Password Hashing (bcrypt)
- HTTPS Enforcement (production)
- CORS Configuration

## 9. Performance Optimization

- Database Indexing
- Eager Loading (N+1 Problem Prevention)
- Redis Caching
- Image Optimization (on upload)
- Lazy Loading (Frontend)
- Code Splitting (Vite)
- API Response Caching
- Database Query Optimization

## 10. Development Workflow

### Setup Requirements
- Docker (recommended) atau Local Environment
- Composer 2.x
- Node.js 18.x+
- npm/pnpm/yarn
- Git

### Environment Setup
```bash
# Backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed

# Frontend
npm install
cp .env.example .env.local
npm run dev
```

## 11. Deployment Considerations

- **Hosting**: VPS (DigitalOcean, AWS, Vultr) atau Shared Hosting dengan SSH
- **Web Server**: Nginx (recommended) / Apache
- **SSL Certificate**: Let's Encrypt (certbot)
- **CI/CD**: GitHub Actions / GitLab CI (optional)
- **Monitoring**: Laravel Telescope (development), Sentry (production)
- **Backup**: Automated database & file backups

## 12. Timeline Estimasi

- **Phase 1**: Setup & Authentication (1 minggu)
- **Phase 2**: Content Management (2 minggu)
- **Phase 3**: Media & Navigation (1 minggu)
- **Phase 4**: User Management & Settings (1 minggu)
- **Phase 5**: Testing & Refinement (1 minggu)
- **Phase 6**: Deployment & Documentation (3-5 hari)

**Total**: ~6-7 minggu untuk MVP (Minimum Viable Product)

## 13. Next Steps

1. Konfirmasi spesifikasi dan fitur yang dibutuhkan
2. Setup development environment
3. Create project structure
4. Start dengan authentication module
5. Iterative development per module

---

**Catatan**: Spesifikasi ini bisa disesuaikan dengan kebutuhan spesifik portal Kalimah Anda.
