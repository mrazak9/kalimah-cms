# Kalimah CMS

> Modern Content Management System built with Laravel 11 & Vue.js 3

## 📋 Overview

Kalimah CMS adalah sistem manajemen konten modern yang dibangun dengan arsitektur SPA (Single Page Application) menggunakan Laravel sebagai backend API dan Vue.js sebagai frontend.

## 🚀 Features

- ✅ Multi-role Authentication & Authorization
- ✅ Content Management (Pages & Posts)
- ✅ Media Library dengan Image Optimization
- ✅ Menu Builder (Drag & Drop)
- ✅ User & Role Management
- ✅ SEO-Friendly URLs
- ✅ Dashboard Analytics
- ✅ Settings Management
- ✅ Activity Logging
- ✅ Responsive Design

## 🛠️ Tech Stack

### Backend
- Laravel 11.x
- PHP 8.2+
- MySQL 8.0+
- Redis
- Laravel Sanctum (Authentication)
- Spatie Permissions (Authorization)

### Frontend
- Vue.js 3 (Composition API)
- Vite 5.x
- Pinia (State Management)
- Vue Router 4
- Tailwind CSS 3
- TipTap (Rich Text Editor)
- Axios

## 📁 Project Structure

```
kalimah-cms/
├── backend/          # Laravel API
├── frontend/         # Vue.js SPA
├── docker/           # Docker configuration
└── docs/            # Documentation
```

## ⚙️ Installation

### Prerequisites

- PHP 8.2 atau lebih tinggi
- Composer 2.x
- Node.js 18.x atau lebih tinggi
- MySQL 8.0+ atau PostgreSQL 15+
- Redis (optional, recommended)

### Quick Start

#### 1. Clone Repository

```bash
git clone <repository-url> kalimah-cms
cd kalimah-cms
```

#### 2. Backend Setup

```bash
# Masuk ke directory backend
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database di .env
# DB_DATABASE=kalimah_cms
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Run migrations
php artisan migrate

# Seed initial data
php artisan db:seed

# Install Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Create storage link
php artisan storage:link

# Start server
php artisan serve
```

Backend akan berjalan di `http://localhost:8000`

#### 3. Frontend Setup

```bash
# Buka terminal baru
cd frontend

# Install dependencies
npm install

# Copy environment file
cp .env.example .env.local

# Configure API URL di .env.local
# VITE_API_URL=http://localhost:8000

# Start development server
npm run dev
```

Frontend akan berjalan di `http://localhost:5173`

### 🐳 Docker Setup (Alternative)

```bash
# Build dan start semua services
docker-compose up -d

# Run migrations
docker-compose exec backend php artisan migrate

# Seed database
docker-compose exec backend php artisan db:seed
```

## 🔐 Default Credentials

Setelah seeding database, gunakan credentials berikut:

**Super Admin**
- Email: `admin@kalimah.com`
- Password: `password`

**Editor**
- Email: `editor@kalimah.com`
- Password: `password`

## 📖 Documentation

Dokumentasi lengkap tersedia di folder `/docs`:

- [Setup Guide](./SETUP_GUIDE.md)
- [Backend Structure](./BACKEND_STRUCTURE.md)
- [Frontend Structure](./FRONTEND_STRUCTURE.md)
- [Docker Setup](./DOCKER_SETUP.md)
- [API Documentation](./API_DOCUMENTATION.md)

## 🧪 Testing

### Backend Tests

```bash
cd backend
php artisan test
```

### Frontend Tests

```bash
cd frontend
npm run test
```

## 🚢 Deployment

### Production Build

#### Backend

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Frontend

```bash
npm run build
```

File hasil build akan ada di `frontend/dist`

### Server Requirements

- PHP 8.2+
- MySQL 8.0+ / PostgreSQL 15+
- Nginx / Apache
- SSL Certificate (Let's Encrypt)
- Node.js 18+ (untuk build)

## 🔧 Configuration

### CORS Setup

Update `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'supports_credentials' => true,
```

### Sanctum Setup

Update `config/sanctum.php`:

```php
'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', 
    'localhost,localhost:5173,127.0.0.1,127.0.0.1:8000'
)),
```

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License.

## 👥 Team

- Project Lead: [Your Name]
- Backend Developer: [Name]
- Frontend Developer: [Name]

## 📞 Support

For support, email support@kalimah.com or open an issue on GitHub.

## 🗺️ Roadmap

### Phase 1 (Week 1-2) ✅
- [x] Project setup
- [x] Authentication system
- [x] Basic CRUD operations

### Phase 2 (Week 3-4)
- [ ] Content management
- [ ] Media library
- [ ] Rich text editor

### Phase 3 (Week 5-6)
- [ ] Menu builder
- [ ] User management
- [ ] Role & permissions

### Phase 4 (Week 7-8)
- [ ] Dashboard analytics
- [ ] Settings management
- [ ] Testing & refinement

### Phase 5 (Week 9)
- [ ] Deployment
- [ ] Documentation
- [ ] Performance optimization

## 🙏 Acknowledgments

- Laravel Team
- Vue.js Team
- Tailwind CSS Team
- All contributors

---

Made with ❤️ by Kalimah Team
