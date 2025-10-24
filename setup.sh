#!/bin/bash

# Kalimah CMS Setup Script
# This script automates the initial setup process

echo "================================================"
echo "  Kalimah CMS - Automated Setup Script"
echo "================================================"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_info() {
    echo -e "${YELLOW}ℹ $1${NC}"
}

# Check if required commands exist
check_requirements() {
    echo "Checking requirements..."
    
    commands=("php" "composer" "node" "npm" "mysql")
    
    for cmd in "${commands[@]}"; do
        if command -v $cmd &> /dev/null; then
            print_success "$cmd is installed"
        else
            print_error "$cmd is not installed"
            exit 1
        fi
    done
    
    echo ""
}

# Setup backend
setup_backend() {
    echo "Setting up backend..."
    
    # Check if backend directory exists
    if [ -d "backend" ]; then
        print_info "Backend directory already exists"
    else
        print_info "Creating Laravel project..."
        composer create-project laravel/laravel backend
    fi
    
    cd backend
    
    # Install dependencies
    print_info "Installing backend dependencies..."
    composer require laravel/sanctum
    composer require spatie/laravel-permission
    composer require spatie/laravel-medialibrary
    composer require spatie/laravel-activitylog
    composer require intervention/image
    
    # Development dependencies
    composer require --dev laravel/telescope
    
    # Copy .env file
    if [ ! -f ".env" ]; then
        cp .env.example .env
        print_success "Created .env file"
    fi
    
    # Generate key
    php artisan key:generate
    
    # Publish Sanctum
    php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
    
    print_success "Backend setup completed"
    cd ..
    echo ""
}

# Setup frontend
setup_frontend() {
    echo "Setting up frontend..."
    
    # Check if frontend directory exists
    if [ -d "frontend" ]; then
        print_info "Frontend directory already exists"
    else
        print_info "Creating Vue.js project..."
        npm create vite@latest frontend -- --template vue
    fi
    
    cd frontend
    
    # Install dependencies
    print_info "Installing frontend dependencies..."
    npm install
    npm install vue-router@4 pinia axios
    npm install -D tailwindcss postcss autoprefixer
    npm install @headlessui/vue @heroicons/vue
    npm install vee-validate yup
    npm install @tiptap/vue-3 @tiptap/starter-kit
    npm install vue-toastification@next
    npm install dayjs @vueuse/core
    
    # Initialize Tailwind
    npx tailwindcss init -p
    
    # Copy .env file
    if [ ! -f ".env.local" ]; then
        cat > .env.local << EOF
VITE_API_URL=http://localhost:8000
VITE_APP_NAME=Kalimah CMS
VITE_API_TIMEOUT=30000
EOF
        print_success "Created .env.local file"
    fi
    
    print_success "Frontend setup completed"
    cd ..
    echo ""
}

# Setup database
setup_database() {
    echo "Setting up database..."
    
    read -p "Enter database name (default: kalimah_cms): " db_name
    db_name=${db_name:-kalimah_cms}
    
    read -p "Enter database username (default: root): " db_user
    db_user=${db_user:-root}
    
    read -sp "Enter database password: " db_pass
    echo ""
    
    # Update .env file
    cd backend
    sed -i "s/DB_DATABASE=.*/DB_DATABASE=$db_name/" .env
    sed -i "s/DB_USERNAME=.*/DB_USERNAME=$db_user/" .env
    sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$db_pass/" .env
    
    # Create database
    mysql -u$db_user -p$db_pass -e "CREATE DATABASE IF NOT EXISTS $db_name;"
    
    if [ $? -eq 0 ]; then
        print_success "Database created successfully"
    else
        print_error "Failed to create database"
        cd ..
        return 1
    fi
    
    # Run migrations
    print_info "Running migrations..."
    php artisan migrate
    
    # Run seeders
    print_info "Seeding database..."
    php artisan db:seed
    
    print_success "Database setup completed"
    cd ..
    echo ""
}

# Create storage link
create_storage_link() {
    echo "Creating storage link..."
    cd backend
    php artisan storage:link
    print_success "Storage link created"
    cd ..
    echo ""
}

# Main setup process
main() {
    clear
    echo "================================================"
    echo "  Kalimah CMS - Automated Setup Script"
    echo "================================================"
    echo ""
    
    check_requirements
    
    echo "This script will:"
    echo "1. Setup Laravel backend"
    echo "2. Setup Vue.js frontend"
    echo "3. Configure database"
    echo "4. Create storage links"
    echo ""
    
    read -p "Do you want to continue? (y/n): " confirm
    
    if [ "$confirm" != "y" ]; then
        echo "Setup cancelled"
        exit 0
    fi
    
    echo ""
    
    setup_backend
    setup_frontend
    setup_database
    create_storage_link
    
    echo "================================================"
    echo "  Setup Completed Successfully!"
    echo "================================================"
    echo ""
    echo "To start development:"
    echo ""
    echo "Terminal 1 (Backend):"
    echo "  cd backend"
    echo "  php artisan serve"
    echo ""
    echo "Terminal 2 (Frontend):"
    echo "  cd frontend"
    echo "  npm run dev"
    echo ""
    echo "Default credentials:"
    echo "  Email: admin@kalimah.com"
    echo "  Password: password"
    echo ""
    echo "Backend: http://localhost:8000"
    echo "Frontend: http://localhost:5173"
    echo ""
}

# Run main function
main
