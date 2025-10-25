# Kalimah CMS - Project Structure

## Overview

Kalimah CMS adalah Content Management System modern dengan arsitektur terpisah:
- **Backend**: Laravel 10 (REST API)
- **Frontend**: Vue.js 3 (SPA) - Belum diimplementasi

## Directory Structure

```
kalimah-cms/
│
├── backend/                                    # Laravel Backend API
│   ├── app/
│   │   ├── Console/
│   │   ├── Exceptions/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── Controller.php
│   │   │   │   └── Api/                       ✅ API Controllers
│   │   │   │       ├── AuthController.php     ✅ Authentication
│   │   │   │       ├── PostController.php     ✅ Posts CRUD (Complete)
│   │   │   │       ├── PageController.php     📝 Pages CRUD
│   │   │   │       ├── CategoryController.php 📝 Categories CRUD
│   │   │   │       ├── TagController.php      📝 Tags CRUD
│   │   │   │       ├── MediaController.php    📝 Media Upload & Management
│   │   │   │       ├── MenuController.php     📝 Menu Management
│   │   │   │       ├── MenuItemController.php 📝 Menu Items
│   │   │   │       ├── UserController.php     📝 User Management
│   │   │   │       ├── RoleController.php     📝 Role Management
│   │   │   │       ├── SettingController.php  📝 Settings
│   │   │   │       └── DashboardController.php 📝 Dashboard Stats
│   │   │   ├── Middleware/
│   │   │   ├── Requests/                      📝 Form Validation (To be created)
│   │   │   └── Resources/                     📝 API Resources (To be created)
│   │   ├── Models/                            ✅ All Models Complete
│   │   │   ├── User.php                       ✅ User with roles & permissions
│   │   │   ├── Role.php                       ✅ Role management
│   │   │   ├── Permission.php                 ✅ Permission management
│   │   │   ├── Post.php                       ✅ Blog posts
│   │   │   ├── Page.php                       ✅ Static pages
│   │   │   ├── Category.php                   ✅ Hierarchical categories
│   │   │   ├── Tag.php                        ✅ Post tags
│   │   │   ├── Media.php                      ✅ Media files
│   │   │   ├── Menu.php                       ✅ Menus
│   │   │   ├── MenuItem.php                   ✅ Menu items
│   │   │   ├── Setting.php                    ✅ Settings with cache
│   │   │   └── ActivityLog.php                ✅ Activity logging
│   │   └── Policies/                          📝 Authorization (To be created)
│   │
│   ├── bootstrap/
│   ├── config/
│   │   ├── app.php
│   │   ├── auth.php
│   │   ├── cors.php                           📝 Needs configuration
│   │   ├── database.php
│   │   ├── sanctum.php                        ✅ Configured
│   │   └── ...
│   │
│   ├── database/
│   │   ├── factories/
│   │   ├── migrations/                        ✅ All Migrations Complete (14)
│   │   │   ├── 2014_10_12_000000_create_users_table.php
│   │   │   ├── 2019_12_14_000001_create_personal_access_tokens_table.php (Sanctum)
│   │   │   ├── *_create_roles_table.php       ✅
│   │   │   ├── *_create_permissions_table.php ✅
│   │   │   ├── *_create_role_user_table.php   ✅
│   │   │   ├── *_create_permission_role_table.php ✅
│   │   │   ├── *_create_pages_table.php       ✅
│   │   │   ├── *_create_posts_table.php       ✅
│   │   │   ├── *_create_categories_table.php  ✅
│   │   │   ├── *_create_tags_table.php        ✅
│   │   │   ├── *_create_post_tag_table.php    ✅
│   │   │   ├── *_create_media_table.php       ✅
│   │   │   ├── *_create_menus_table.php       ✅
│   │   │   ├── *_create_menu_items_table.php  ✅
│   │   │   ├── *_create_settings_table.php    ✅
│   │   │   └── *_create_activity_logs_table.php ✅
│   │   └── seeders/                           📝 Created, needs implementation
│   │       ├── DatabaseSeeder.php
│   │       ├── RoleSeeder.php                 📝
│   │       ├── PermissionSeeder.php           📝
│   │       ├── UserSeeder.php                 📝
│   │       └── SettingSeeder.php              📝
│   │
│   ├── public/
│   │   ├── index.php
│   │   └── ...
│   │
│   ├── resources/
│   │   └── views/
│   │
│   ├── routes/
│   │   ├── api.php                            ✅ All routes defined
│   │   ├── channels.php
│   │   ├── console.php
│   │   └── web.php
│   │
│   ├── storage/
│   │   ├── app/
│   │   ├── framework/
│   │   └── logs/
│   │
│   ├── tests/                                 📝 To be created
│   │   ├── Feature/
│   │   └── Unit/
│   │
│   ├── vendor/
│   ├── .env.example                           ✅ Updated
│   ├── .gitignore
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   ├── package.json
│   ├── phpunit.xml
│   └── README.md                              (Original Laravel)
│
├── frontend/                                   📝 Vue.js Frontend (Not yet created)
│   └── (To be implemented)
│
├── BACKEND_GUIDE.md                           ✅ Complete backend documentation
├── IMPLEMENTATION_SUMMARY.md                  ✅ Summary of implementation
├── QUICK_START.md                             ✅ Quick setup guide
├── PROJECT_STRUCTURE.md                       ✅ This file
├── kalimah-cms-specs.md                       ✅ Original specifications
└── README.md                                  📝 Main project README (To be created)
```

## Legend

- ✅ Complete & Implemented
- 📝 Created but needs implementation/content
- ❌ Not yet created

## Backend Components Detail

### Models (app/Models/) ✅

| Model | Description | Key Features |
|-------|-------------|--------------|
| `User` | User accounts | Roles, Posts, Pages, Media, Activity Logs |
| `Role` | User roles | Users, Permissions, Helper methods |
| `Permission` | System permissions | Roles |
| `Post` | Blog posts | Author, Category, Tags, Soft Delete, Scopes |
| `Page` | Static pages | Author, Soft Delete, Scopes |
| `Category` | Post categories | Parent-Child, Posts |
| `Tag` | Post tags | Posts |
| `Media` | File uploads | Uploader, URL, File type checkers |
| `Menu` | Navigation menus | Menu Items |
| `MenuItem` | Menu items | Parent-Child, Menu |
| `Setting` | Site settings | Static get/set, Caching |
| `ActivityLog` | Activity tracking | User, Morph to any model |

### Controllers (app/Http/Controllers/Api/)

| Controller | Status | Description |
|------------|--------|-------------|
| `AuthController` | ✅ Complete | Login, Register, Logout, Refresh |
| `PostController` | ✅ Complete | Full CRUD with filters, search, pagination |
| `PageController` | 📝 Need impl | Pages CRUD |
| `CategoryController` | 📝 Need impl | Categories with hierarchy |
| `TagController` | 📝 Need impl | Simple tags CRUD |
| `MediaController` | 📝 Need impl | File upload & management |
| `MenuController` | 📝 Need impl | Menu management |
| `MenuItemController` | 📝 Need impl | Menu items with nesting |
| `UserController` | 📝 Need impl | User management |
| `RoleController` | 📝 Need impl | Role & permission management |
| `SettingController` | 📝 Need impl | Settings CRUD |
| `DashboardController` | 📝 Need impl | Dashboard statistics |

### Migrations (database/migrations/) ✅

All 14 migrations created with proper:
- Column definitions
- Foreign keys
- Indexes
- Constraints
- Default values

### API Routes (routes/api.php) ✅

**Public Routes**:
- `POST /api/auth/login`
- `POST /api/auth/register`

**Protected Routes** (require auth:sanctum):
- Auth endpoints
- All resource endpoints (posts, pages, categories, tags, media, menus, users, roles)
- Settings endpoints
- Dashboard endpoint

## Database Schema

### Core Authentication Tables
- `users` - User accounts
- `roles` - User roles (Super Admin, Admin, Editor, Author)
- `permissions` - System permissions
- `role_user` - Many-to-many: User ↔ Role
- `permission_role` - Many-to-many: Permission ↔ Role

### Content Tables
- `pages` - Static pages with SEO
- `posts` - Blog posts/articles
- `categories` - Hierarchical categories
- `tags` - Post tags
- `post_tag` - Many-to-many: Post ↔ Tag

### Media & Navigation
- `media` - File uploads with metadata
- `menus` - Menu definitions
- `menu_items` - Nested menu items

### System Tables
- `settings` - Key-value settings
- `activity_logs` - User activity tracking
- `personal_access_tokens` - Sanctum tokens

## API Architecture

### Authentication Flow
```
Client → POST /api/auth/login → Laravel Sanctum → Token
Client → Request with Token → Middleware auth:sanctum → Controller → Response
```

### CRUD Flow
```
Client → Request → Route → Middleware → Controller → Model → Database
                                            ↓
                                      Validation
                                            ↓
                                      ActivityLog
                                            ↓
                                      JSON Response
```

### Resource Relationships

```
User
├── → Post (author)
├── → Page (author)
├── → Media (uploader)
└── ↔ Role (many-to-many)

Post
├── → User (author)
├── → Category
└── ↔ Tag (many-to-many)

Category
├── → Category (parent)
└── ← Category (children)

Menu
└── → MenuItem

MenuItem
├── → Menu
├── → MenuItem (parent)
└── ← MenuItem (children)
```

## Technology Stack

### Backend
- **Framework**: Laravel 10.x
- **PHP**: 8.1+
- **Database**: MySQL 8.0+ / PostgreSQL 15+
- **Authentication**: Laravel Sanctum
- **Cache**: File/Redis (configurable)
- **Queue**: Sync/Redis (configurable)

### Frontend (Planned)
- **Framework**: Vue.js 3.x
- **Build Tool**: Vite 5.x
- **State**: Pinia
- **Router**: Vue Router 4.x
- **HTTP**: Axios
- **UI**: Tailwind CSS + Headless UI

## Development Status

### Completed ✅
1. Laravel project setup
2. Database migrations (14 tables)
3. Models with relationships (11 models)
4. Authentication system (Sanctum)
5. AuthController (complete)
6. PostController (complete with all features)
7. API routes setup
8. Activity logging system
9. Settings with caching
10. Documentation (4 files)

### In Progress 📝
1. Other Controllers implementation
2. Seeders content
3. CORS configuration

### To Do ❌
1. Form Request validation classes
2. API Resource classes
3. Authorization Policies
4. Unit & Feature tests
5. Frontend implementation
6. Integration testing
7. Deployment configuration

## File Sizes & Metrics

### Lines of Code (Approximate)
- Models: ~1,000 lines
- Controllers (completed): ~300 lines
- Migrations: ~500 lines
- Routes: ~80 lines

### Files Created
- Migrations: 14 files
- Models: 11 files
- Controllers: 12 files
- Seeders: 4 files
- Documentation: 4 files

## Documentation Files

| File | Purpose | Status |
|------|---------|--------|
| `kalimah-cms-specs.md` | Original specifications | ✅ |
| `BACKEND_GUIDE.md` | Complete backend guide | ✅ |
| `IMPLEMENTATION_SUMMARY.md` | What's been built | ✅ |
| `QUICK_START.md` | Quick setup guide | ✅ |
| `PROJECT_STRUCTURE.md` | This file | ✅ |
| `README.md` | Main project readme | 📝 |

## Next Development Steps

1. **Implement Controllers** (Priority High)
   - Follow PostController pattern
   - Add proper validation
   - Add activity logging

2. **Fill Seeders** (Priority High)
   - Create default roles & permissions
   - Create admin user
   - Create sample content

3. **Add Validation** (Priority Medium)
   - Create Form Request classes
   - Move validation from controllers

4. **Add Resources** (Priority Medium)
   - Create API Resource classes
   - Format consistent responses

5. **Add Policies** (Priority Medium)
   - Implement authorization
   - Role-based permissions

6. **Testing** (Priority Low)
   - Unit tests for models
   - Feature tests for API

7. **Frontend** (Next Phase)
   - Setup Vue.js project
   - Integrate with backend API

## Contributing Guidelines

When adding new features:
1. Follow existing code structure
2. Use same naming conventions
3. Add activity logging
4. Update documentation
5. Write tests

## Maintenance

### Regular Tasks
- `composer update` - Update dependencies
- `php artisan migrate` - Run new migrations
- `php artisan cache:clear` - Clear cache
- `php artisan route:cache` - Cache routes (production)

### Backup
Backup these regularly:
- Database
- `.env` file
- `storage/app` directory
- `public/storage` directory

---

**Last Updated**: 2025-10-24
**Version**: 1.0.0-alpha
**Status**: Backend Foundation Complete
