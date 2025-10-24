# Kalimah CMS - Setup Guide

## Project Structure Overview

```
kalimah-cms/
├── backend/          # Laravel API
├── frontend/         # Vue.js SPA
├── docker/           # Docker configuration (optional)
└── docs/            # Documentation
```

## Setup Instructions

### Prerequisites
- PHP 8.2+
- Composer 2.x
- Node.js 18.x+
- MySQL 8.0+ or PostgreSQL 15+
- Redis (optional, recommended)

### Backend Setup (Laravel)

```bash
# Install Laravel
composer create-project laravel/laravel backend
cd backend

# Install dependencies
composer require laravel/sanctum
composer require spatie/laravel-permission
composer require spatie/laravel-medialibrary
composer require spatie/laravel-activitylog
composer require intervention/image

# Development dependencies
composer require --dev laravel/telescope
composer require --dev barryvdh/laravel-ide-helper

# Configure environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Install Sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Install Telescope (development)
php artisan telescope:install
```

### Frontend Setup (Vue.js)

```bash
# Create Vue 3 + Vite project
npm create vite@latest frontend -- --template vue
cd frontend

# Install dependencies
npm install

# Install required packages
npm install vue-router@4 pinia axios
npm install -D tailwindcss postcss autoprefixer
npm install @headlessui/vue @heroicons/vue
npm install vee-validate yup
npm install @tiptap/vue-3 @tiptap/starter-kit
npm install vue-toastification@next
npm install dayjs
npm install @vueuse/core

# Initialize Tailwind
npx tailwindcss init -p
```

### Quick Start

```bash
# Terminal 1 - Backend
cd backend
php artisan serve

# Terminal 2 - Frontend  
cd frontend
npm run dev
```

### Next Steps
1. Configure .env files
2. Setup database
3. Run migrations
4. Start development
