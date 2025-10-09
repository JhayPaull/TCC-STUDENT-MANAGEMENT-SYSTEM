# Running the Student Management System

This document provides detailed instructions on how to properly run the Laravel Student Management System.

## Prerequisites

Before running the application, ensure you have the following installed:
- PHP 8.2 or higher
- Composer (PHP dependency manager)
- Node.js and npm
- XAMPP with MySQL (database server)

## Installation Steps

### 1. XAMPP Setup
- Install XAMPP if not already installed
- Start Apache and MySQL services in XAMPP Control Panel
- Access phpMyAdmin at `http://localhost/phpmyadmin`

### 2. Database Creation
- Open phpMyAdmin at `http://localhost/phpmyadmin`
- Create a new database named `db_tcc_sis`
- No need to create tables manually - Laravel migrations will handle this

### 3. Install Dependencies

Open your terminal in the project root directory and run:

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 4. Configure Environment

```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Set Up Database

```bash
# Run database migrations
php artisan migrate
```

## Running the Application

### Option A: Run servers separately (recommended for development)

Terminal 1 - Start Laravel server:
```bash
php artisan serve
```

Terminal 2 - Start Vite development server:
```bash
npm run dev
```

### Option B: Run both servers with one command

```bash
# This runs both servers concurrently
composer run dev
```

## Accessing the Application

Once both servers are running:
- Open your browser to `http://localhost:8000`
- The application should now be fully functional with all features working

## Troubleshooting

### Permission Issues
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

### npm Install Failures
```bash
# Clear npm cache and try again
npm cache clean --force
rm -rf node_modules package-lock.json
npm install
```

### Class Not Found Errors
```bash
# Autoload classes
composer dump-autoload
```

### Database Connection Issues
- Ensure MySQL is running in XAMPP
- Verify database credentials in `.env` file
- Check that the `db_tcc_sis` database exists in phpMyAdmin

### Create Default Admin User
```bash
php artisan make:admin
```

## Important Notes

1. **Do NOT open files directly in VS Code or browser** - This is a full-stack Laravel application that requires:
   - Backend PHP processing
   - Frontend asset compilation with Vite
   - Database connectivity

2. **Both servers must be running simultaneously**:
   - `php artisan serve` for backend functionality
   - `npm run dev` for frontend asset compilation

3. **Features that require proper setup**:
   - Student management interface
   - Faculty management
   - Subject and department listings
   - Grade management
   - Responsive sidebar navigation
   - Print functionality
   - All Livewire components

Following these instructions will ensure the application functions properly with all its features.