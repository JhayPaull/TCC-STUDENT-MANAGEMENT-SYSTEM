# Student Management System - Deployment Instructions

These instructions ensure the Laravel Student Management System can be deployed and run consistently on any PC.

## System Requirements

1. **PHP Version**: PHP 8.2 or higher must be installed
2. **Composer**: PHP dependency manager must be available
3. **Node.js**: Required for frontend asset compilation (version 16 or higher)
4. **Database**: MySQL (via XAMPP/phpMyAdmin)

## Setup Instructions

### 1. Initial Setup
- Clone or copy the entire project directory to the target machine
- Ensure all files are preserved with their original structure
- Do not modify the directory structure

### 2. XAMPP Setup
- Install XAMPP if not already installed
- Start Apache and MySQL services in XAMPP Control Panel
- Access phpMyAdmin at `http://localhost/phpmyadmin`

### 3. Database Creation
- Open phpMyAdmin at `http://localhost/phpmyadmin`
- Create a new database named `db_tcc_sis`
- No need to create tables manually - Laravel migrations will handle this

### 4. Dependency Installation
Open a terminal in the project root directory and run:
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 5. Environment Configuration
```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 6. Database Setup
```bash
# Run database migrations
php artisan migrate
```

### 7. Running the Application
You have two options to run the application:

**Option A: Run servers separately (recommended for development)**
- Terminal 1: `php artisan serve` (Laravel backend server)
- Terminal 2: `npm run dev` (Vite frontend asset compiler)

**Option B: Run both servers with one command**
```bash
# This runs both servers concurrently
composer run dev
```

## Portability Guidelines

### File Structure Preservation
- Never modify the core Laravel directory structure
- Preserve all migration files in `database/migrations/`
- Maintain all configuration files in `config/`
- Keep all route definitions in `routes/`

### Database Portability
- Use Laravel's database migration system exclusively for schema changes
- Do not manually modify database schemas outside of migrations
- Ensure all migrations are reversible (include down() methods where applicable)
- Test migrations on fresh database installations

### Environment Independence
- Store all configuration values in `.env` file or environment variables
- Never hardcode environment-specific values in source code
- Use Laravel's configuration system (`config()` helper) for all settings
- Provide sensible defaults in config files

## Security Guidelines

### Git Repository
- Never commit `.env` file to version control
- Keep `.env.example` updated with all required environment variables
- Update `.gitignore` to exclude sensitive files

### Application Keys
- Generate unique application key for each deployment
- Never share application keys across different environments
- Regenerate keys when moving between environments

## Troubleshooting Guide

### Common Issues Resolution
- For permission errors: Ensure `storage/` and `bootstrap/cache/` directories are writable
- For class not found errors: Run `composer dump-autoload`
- For frontend asset issues: Clear npm cache and reinstall dependencies
- For database connection errors: Verify MySQL is running in XAMPP and credentials are correct

### Compatibility Verification
- Test application functionality after each deployment
- Verify all CRUD operations work correctly
- Confirm all Livewire components load properly
- Ensure responsive design works on different screen sizes

## Update Instructions

### Code Updates
- Pull latest changes from repository when updating
- Run `composer install` after code updates
- Run `php artisan migrate` after schema changes
- Clear caches with `php artisan config:clear` and `php artisan route:clear`

### Dependency Updates
- Regularly update dependencies with `composer update`
- Update npm packages with `npm update`
- Test application thoroughly after dependency updates

## Backup Guidelines

### Database Backups
- Create database backups before major updates
- Schedule regular automated backups for production deployments
- Store backups in secure, separate locations

### Code Backups
- Use version control for all code changes
- Tag releases in version control system
- Maintain backup copies of working deployments

## Compliance Verification

Before considering deployment successful, verify:
1. All migrations run without errors (`php artisan migrate`)
2. Application key is properly generated
3. Both backend and frontend servers start without errors
4. Login functionality works
5. All CRUD operations function correctly
6. Database connections are stable
7. File permissions are correctly set

## Accessing the Application

Once both servers are running:
- Open your browser to `http://localhost:8000`
- The application should now be fully functional with all features working