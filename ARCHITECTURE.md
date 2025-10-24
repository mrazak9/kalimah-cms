# Kalimah CMS - Architecture Diagram

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                        CLIENT LAYER                              │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │              Vue.js 3 Frontend (SPA)                      │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Components  │  Pages  │  Layouts  │  Router       │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Pinia Stores (State Management)                   │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Axios (HTTP Client) + API Utils                   │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
│                          Port 5173                              │
└─────────────────────────────────────────────────────────────────┘
                              ▲
                              │ HTTP/HTTPS
                              │ JSON
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                        API LAYER                                 │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────────────────────────────────────────────────┐  │
│  │            Laravel 11 Backend (API)                       │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Routes  │  Middleware  │  Controllers             │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Sanctum Auth  │  Policies  │  Requests            │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  │  ┌────────────────────────────────────────────────────┐  │  │
│  │  │  Services  │  Resources  │  Models                 │  │  │
│  │  └────────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────────┘  │
│                                                                  │
│                          Port 8000                              │
└─────────────────────────────────────────────────────────────────┘
                              ▲
                              │ Eloquent ORM
                              │ SQL Queries
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│                      DATA LAYER                                  │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  ┌──────────────────┐  ┌──────────────────┐  ┌──────────────┐ │
│  │     MySQL        │  │      Redis       │  │  File        │ │
│  │   Database       │  │   Cache/Queue    │  │  Storage     │ │
│  │                  │  │                  │  │              │ │
│  │  • users         │  │  • Sessions      │  │  • Media     │ │
│  │  • pages         │  │  • Cache         │  │  • Uploads   │ │
│  │  • posts         │  │  • Queue Jobs    │  │  • Images    │ │
│  │  • categories    │  │                  │  │              │ │
│  │  • media         │  │                  │  │              │ │
│  │  • menus         │  │                  │  │              │ │
│  └──────────────────┘  └──────────────────┘  └──────────────┘ │
│                                                                  │
│      Port 3306            Port 6379          storage/app        │
└─────────────────────────────────────────────────────────────────┘
```

## 🔄 Request Flow

### Authentication Flow
```
1. User Login
   ┌─────────┐      Login Request      ┌──────────┐
   │ Browser │ ──────────────────────> │ Vue.js   │
   └─────────┘                         └──────────┘
                                            │
                                            │ POST /api/auth/login
                                            ▼
                                       ┌──────────┐
                                       │ Laravel  │
                                       │ API      │
                                       └──────────┘
                                            │
                                            │ Verify Credentials
                                            ▼
                                       ┌──────────┐
                                       │ Database │
                                       └──────────┘
                                            │
                                            │ Return Token
                                            ▼
   ┌─────────┐    Store Token/User    ┌──────────┐
   │ Browser │ <──────────────────────│ Vue.js   │
   └─────────┘                         └──────────┘
```

### Content Management Flow
```
1. Create/Update Content
   ┌─────────┐                         ┌──────────┐
   │ Browser │ ───── User Action ────> │ Vue.js   │
   └─────────┘                         └──────────┘
                                            │
                                            │ Pinia Action
                                            ▼
                                       ┌──────────┐
                                       │ Auth     │
                                       │ Check    │
                                       └──────────┘
                                            │
                                            │ POST/PUT with Token
                                            ▼
                                       ┌──────────┐
                                       │ Laravel  │
                                       │ API      │
                                       └──────────┘
                                            │
                                            ├─> Sanctum Auth
                                            │
                                            ├─> Validate Request
                                            │
                                            ├─> Check Permissions
                                            │
                                            ├─> Process Business Logic
                                            │
                                            ▼
                                       ┌──────────┐
                                       │ Database │
                                       └──────────┘
                                            │
                                            │ Return Response
                                            ▼
   ┌─────────┐    Update UI/Store     ┌──────────┐
   │ Browser │ <──────────────────────│ Vue.js   │
   └─────────┘                         └──────────┘
```

## 📦 Module Architecture

### Backend Modules
```
┌─────────────────────────────────────────────────────────┐
│                    Laravel Backend                       │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  Authentication Module                                   │
│  ├── AuthController                                      │
│  ├── LoginRequest                                        │
│  ├── Sanctum Middleware                                  │
│  └── User Model                                          │
│                                                          │
│  Content Module                                          │
│  ├── PageController, PostController                      │
│  ├── CategoryController, TagController                   │
│  ├── Content Requests & Resources                        │
│  ├── Page, Post, Category, Tag Models                    │
│  └── Content Policies                                    │
│                                                          │
│  Media Module                                            │
│  ├── MediaController                                     │
│  ├── UploadMediaRequest                                  │
│  ├── Media Model (Spatie Media Library)                 │
│  └── MediaService                                        │
│                                                          │
│  Navigation Module                                       │
│  ├── MenuController, MenuItemController                  │
│  ├── Menu, MenuItem Models                               │
│  └── Menu Resources                                      │
│                                                          │
│  User Management Module                                  │
│  ├── UserController, RoleController                      │
│  ├── User Requests & Resources                           │
│  ├── User Model                                          │
│  └── Spatie Permissions Integration                      │
│                                                          │
│  Settings Module                                         │
│  ├── SettingController                                   │
│  ├── Setting Model                                       │
│  └── SettingService                                      │
│                                                          │
│  Dashboard Module                                        │
│  ├── DashboardController                                 │
│  └── Analytics Service                                   │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

### Frontend Modules
```
┌─────────────────────────────────────────────────────────┐
│                     Vue.js Frontend                      │
├─────────────────────────────────────────────────────────┤
│                                                          │
│  Authentication Module                                   │
│  ├── Login.vue                                           │
│  ├── auth.js (Pinia Store)                               │
│  ├── useAuth.js (Composable)                             │
│  └── Router Guards                                       │
│                                                          │
│  Dashboard Module                                        │
│  ├── Dashboard/Index.vue                                 │
│  ├── StatCard.vue                                        │
│  ├── RecentActivity.vue                                  │
│  └── QuickActions.vue                                    │
│                                                          │
│  Pages Module                                            │
│  ├── pages/Index.vue, Create.vue, Edit.vue              │
│  ├── PageForm.vue                                        │
│  ├── page.js (Pinia Store)                               │
│  └── SeoSettings.vue                                     │
│                                                          │
│  Posts Module                                            │
│  ├── posts/Index.vue, Create.vue, Edit.vue              │
│  ├── PostForm.vue                                        │
│  ├── post.js (Pinia Store)                               │
│  ├── CategoryManager.vue                                 │
│  └── TagInput.vue                                        │
│                                                          │
│  Media Module                                            │
│  ├── media/Index.vue                                     │
│  ├── MediaLibrary.vue                                    │
│  ├── MediaGrid.vue                                       │
│  ├── media.js (Pinia Store)                              │
│  └── MediaUploadModal.vue                                │
│                                                          │
│  Navigation Module                                       │
│  ├── navigation/Index.vue                                │
│  ├── MenuBuilder.vue (Drag & Drop)                       │
│  ├── MenuItemForm.vue                                    │
│  └── menu.js (Pinia Store)                               │
│                                                          │
│  User Management Module                                  │
│  ├── users/Index.vue, Create.vue, Edit.vue              │
│  ├── Profile.vue                                         │
│  ├── user.js (Pinia Store)                               │
│  └── roles/Index.vue, Create.vue, Edit.vue              │
│                                                          │
│  Settings Module                                         │
│  ├── settings/Index.vue                                  │
│  ├── GeneralSettings.vue                                 │
│  ├── EmailSettings.vue                                   │
│  ├── SocialSettings.vue                                  │
│  └── setting.js (Pinia Store)                            │
│                                                          │
└─────────────────────────────────────────────────────────┘
```

## 🔐 Security Architecture

```
┌──────────────────────────────────────────────────┐
│              Security Layers                      │
├──────────────────────────────────────────────────┤
│                                                   │
│  Frontend Security                                │
│  ├── Route Guards (authentication check)         │
│  ├── Permission Checks (authorization)           │
│  ├── Input Validation (client-side)              │
│  └── XSS Prevention (Vue auto-escaping)          │
│                                                   │
│  API Security                                     │
│  ├── Laravel Sanctum (Token-based auth)          │
│  ├── CORS Configuration                           │
│  ├── Rate Limiting                                │
│  ├── CSRF Protection                              │
│  └── API Middleware Stack                         │
│                                                   │
│  Application Security                             │
│  ├── Form Validation (Request classes)           │
│  ├── Authorization (Policies)                     │
│  ├── Role-Based Access (Spatie Permissions)      │
│  ├── SQL Injection Prevention (Eloquent ORM)     │
│  └── Mass Assignment Protection                   │
│                                                   │
│  Data Security                                    │
│  ├── Password Hashing (bcrypt)                   │
│  ├── Encrypted Fields (when needed)              │
│  ├── Secure File Uploads                          │
│  └── Database Backups                             │
│                                                   │
└──────────────────────────────────────────────────┘
```

## 🔄 State Management Flow

```
┌─────────────────────────────────────────────────┐
│          Pinia State Management                  │
├─────────────────────────────────────────────────┤
│                                                  │
│  Component                                       │
│      │                                           │
│      │ dispatch action                           │
│      ▼                                           │
│  Store Action ────────┐                         │
│      │                 │                         │
│      │ call API        │ commit/update state     │
│      ▼                 ▼                         │
│  API Request ────> Store State                   │
│      │                 │                         │
│      │ response        │ getters                 │
│      ▼                 ▼                         │
│  Process ───────> Component                      │
│                       │                          │
│                       │ re-render                │
│                       ▼                          │
│                      UI                          │
│                                                  │
└─────────────────────────────────────────────────┘
```

## 📊 Database Schema Overview

```
users                    roles                    permissions
├── id                   ├── id                   ├── id
├── name                 ├── name                 ├── name
├── email                ├── guard_name           └── guard_name
├── password             └── timestamps
└── timestamps           
                         role_user (pivot)        permission_role (pivot)
pages                    ├── user_id              ├── role_id
├── id                   └── role_id              └── permission_id
├── title                
├── slug                 categories               tags
├── content              ├── id                   ├── id
├── status               ├── name                 ├── name
├── author_id            ├── slug                 └── slug
├── meta_*               └── parent_id            
└── timestamps                                    post_tag (pivot)
                         posts                    ├── post_id
menus                    ├── id                   └── tag_id
├── id                   ├── title                
├── name                 ├── slug                 media
├── location             ├── content              ├── id
└── timestamps           ├── category_id          ├── model_type
                         ├── author_id            ├── model_id
menu_items               ├── featured_image       ├── name
├── id                   ├── status               ├── file_name
├── menu_id              └── timestamps           ├── mime_type
├── title                                         ├── size
├── url                  settings                 └── timestamps
├── parent_id            ├── id                   
├── order                ├── key                  activity_log
└── timestamps           ├── value                ├── id
                         └── type                 ├── log_name
                                                  ├── description
                                                  ├── subject_*
                                                  ├── causer_*
                                                  └── timestamps
```

## 🚀 Deployment Architecture

```
┌─────────────────────────────────────────────────────┐
│                   Production Stack                   │
├─────────────────────────────────────────────────────┤
│                                                      │
│  ┌──────────────┐                                   │
│  │    Nginx     │  (Reverse Proxy & Web Server)     │
│  │    Port 80   │                                   │
│  │    Port 443  │  (SSL/HTTPS)                      │
│  └──────────────┘                                   │
│         │                                            │
│         ├──> /api/*  ──────> Laravel Backend        │
│         │                     (PHP-FPM)             │
│         │                                            │
│         └──> /*      ──────> Vue.js Static Files    │
│                               (dist folder)          │
│                                                      │
│  ┌──────────────┐          ┌──────────────┐        │
│  │   Database   │          │    Redis     │        │
│  │   (MySQL)    │          │  (Cache/Q)   │        │
│  └──────────────┘          └──────────────┘        │
│                                                      │
│  ┌──────────────────────────────────────┐          │
│  │   Supervisor (Queue Workers)          │          │
│  └──────────────────────────────────────┘          │
│                                                      │
│  ┌──────────────────────────────────────┐          │
│  │   Cron Jobs (Scheduled Tasks)         │          │
│  └──────────────────────────────────────┘          │
│                                                      │
└─────────────────────────────────────────────────────┘
```

This architecture provides a clear visualization of how all components work together in the Kalimah CMS system.
