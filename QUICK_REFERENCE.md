# Kalimah CMS - Quick Reference Guide

## 🚀 Quick Start

### First Time Setup
```bash
# Automated setup
chmod +x setup.sh
./setup.sh

# Manual setup - see SETUP_GUIDE.md
```

### Start Development
```bash
# Terminal 1 - Backend
cd backend
php artisan serve

# Terminal 2 - Frontend
cd frontend
npm run dev
```

## 📦 Backend Commands

### Artisan Commands
```bash
# Database
php artisan migrate                    # Run migrations
php artisan migrate:fresh --seed       # Fresh migration with seed
php artisan db:seed                    # Run seeders
php artisan migrate:rollback           # Rollback last migration
php artisan migrate:status             # Check migration status

# Cache
php artisan cache:clear                # Clear application cache
php artisan config:clear               # Clear config cache
php artisan route:clear                # Clear route cache
php artisan view:clear                 # Clear compiled views

# Optimization (Production)
php artisan config:cache               # Cache config
php artisan route:cache                # Cache routes
php artisan view:cache                 # Cache views
php artisan optimize                   # Optimize application

# Queue
php artisan queue:work                 # Start queue worker
php artisan queue:restart              # Restart queue workers
php artisan queue:failed               # List failed jobs

# Storage
php artisan storage:link               # Create storage symlink

# Make Commands
php artisan make:model ModelName -mcr  # Model + Migration + Controller + Resource
php artisan make:controller ControllerName --api
php artisan make:request RequestName
php artisan make:resource ResourceName
php artisan make:migration create_table_name
php artisan make:seeder SeederName
php artisan make:policy PolicyName
php artisan make:middleware MiddlewareName
```

### Composer Commands
```bash
composer install                       # Install dependencies
composer update                        # Update dependencies
composer require package/name          # Add new package
composer dump-autoload                 # Regenerate autoload files
```

## 🎨 Frontend Commands

### NPM Commands
```bash
npm install                            # Install dependencies
npm run dev                            # Start dev server
npm run build                          # Build for production
npm run preview                        # Preview production build
npm run lint                           # Run linter
npm run test                           # Run tests
```

### Package Management
```bash
npm install package-name               # Add package
npm uninstall package-name             # Remove package
npm update                             # Update all packages
npm outdated                           # Check outdated packages
```

## 🐳 Docker Commands

### Basic Operations
```bash
docker-compose up -d                   # Start all services
docker-compose down                    # Stop all services
docker-compose restart                 # Restart all services
docker-compose ps                      # List running services
docker-compose logs -f                 # View logs
```

### Service-Specific Commands
```bash
# Backend
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed
docker-compose exec backend composer install

# Frontend
docker-compose exec frontend npm install
docker-compose exec frontend npm run build

# Database
docker-compose exec mysql mysql -uroot -p
```

## 🔍 Debugging

### Laravel Telescope
```bash
# Install
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate

# Access: http://localhost:8000/telescope
```

### Vue DevTools
```bash
# Install browser extension
# Chrome: https://chrome.google.com/webstore (search "Vue.js devtools")
# Firefox: https://addons.mozilla.org/firefox (search "Vue.js devtools")
```

## 🧪 Testing

### Backend Tests
```bash
php artisan test                       # Run all tests
php artisan test --filter TestName     # Run specific test
php artisan test --coverage            # Run with coverage
```

### Frontend Tests
```bash
npm run test                           # Run tests
npm run test:unit                      # Run unit tests
npm run test:e2e                       # Run E2E tests
```

## 📝 Common Tasks

### Create New CRUD Module

#### Backend
```bash
# 1. Create model with migration
php artisan make:model Product -mcr

# 2. Create request classes
php artisan make:request StoreProductRequest
php artisan make:request UpdateProductRequest

# 3. Create resource
php artisan make:resource ProductResource

# 4. Create policy
php artisan make:policy ProductPolicy

# 5. Update migration and run
php artisan migrate
```

#### Frontend
```bash
# Create necessary files:
# - stores/product.js
# - pages/products/Index.vue
# - pages/products/Create.vue
# - pages/products/Edit.vue
# - components/products/ProductForm.vue
```

### Add New Permission
```bash
php artisan tinker
>>> Spatie\Permission\Models\Permission::create(['name' => 'edit posts']);
>>> $role = Spatie\Permission\Models\Role::findByName('editor');
>>> $role->givePermissionTo('edit posts');
```

### Create New User
```bash
php artisan tinker
>>> $user = App\Models\User::create([
...   'name' => 'John Doe',
...   'email' => 'john@example.com',
...   'password' => bcrypt('password')
... ]);
>>> $user->assignRole('editor');
```

## 🔐 Security

### Generate New Key
```bash
php artisan key:generate
```

### Clear All Caches
```bash
php artisan optimize:clear
```

### Update Dependencies
```bash
composer update
npm update
```

## 📊 Database Management

### Backup Database
```bash
mysqldump -u username -p database_name > backup.sql
```

### Restore Database
```bash
mysql -u username -p database_name < backup.sql
```

### Reset Database
```bash
php artisan migrate:fresh --seed
```

## 🚢 Deployment

### Production Build
```bash
# Backend
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Frontend
npm run build
```

### Update Production
```bash
git pull origin main
cd backend && composer install --no-dev
php artisan migrate --force
php artisan cache:clear
php artisan config:cache
cd ../frontend && npm install && npm run build
```

## 🔧 Troubleshooting

### Clear Everything
```bash
# Backend
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
composer dump-autoload

# Frontend
rm -rf node_modules
npm install
```

### Permission Issues
```bash
# Storage permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Port Already in Use
```bash
# Check what's using port 8000
lsof -i :8000
kill -9 <PID>

# Or use different port
php artisan serve --port=8001
```

## 📚 Useful Links

- Laravel Docs: https://laravel.com/docs
- Vue.js Docs: https://vuejs.org/guide
- Tailwind CSS: https://tailwindcss.com/docs
- Vite: https://vitejs.dev/guide
- Pinia: https://pinia.vuejs.org
- TipTap: https://tiptap.dev/docs

## 💡 Tips

1. Always run migrations before seeding
2. Clear cache after config changes
3. Use `--no-interaction` flag for automated scripts
4. Keep .env files secure and never commit them
5. Use environment-specific .env files (.env.local, .env.production)
6. Always backup database before major updates
7. Use transactions for critical operations
8. Test in staging before deploying to production

## 🐛 Common Errors

### "Class not found"
```bash
composer dump-autoload
```

### "Mix manifest not found"
```bash
npm run build
```

### "CORS Error"
Check config/cors.php and .env SANCTUM_STATEFUL_DOMAINS

### "419 CSRF Token Mismatch"
Clear cache and check cookie settings in axios config

---

For more details, check individual documentation files.
