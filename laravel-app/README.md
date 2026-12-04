# Satria Armanda Lubis — Laravel 12 Portfolio

Full-stack personal portfolio and admin CMS built with **Laravel 12**, **PHP 8.3+**, **MySQL**, **Blade**, **Tailwind CSS 4**, **Alpine.js**, and **Vite**.

## Prerequisites
- PHP `>= 8.3` with extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
- Composer `>= 2.x`
- Node.js `>= 20.x` & NPM
- MySQL `>= 8.0`

## Local Setup Instructions

```bash
# 1. Navigate to the Laravel project directory
cd laravel-app

# 2. Install PHP & Frontend dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
```

Update `.env` with your local MySQL database credentials and a strong initial admin password:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=satria_portfolio
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

ADMIN_NAME="Satria Armanda Lubis"
ADMIN_EMAIL="satria.armanda@dev.id"
ADMIN_INITIAL_PASSWORD="YourStrongPassword123!"
```

Create the database, run migrations and seeders, link public storage, and build assets:

```bash
# 4. Create MySQL database
mysql -u root -p -e "CREATE DATABASE satria_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Run migrations & seed portfolio data
php artisan migrate --seed

# 6. Link storage for CV PDF & project image uploads
php artisan storage:link

# 7. Compile Vite assets (Tailwind CSS 4 + Alpine.js)
npm run build

# 8. Start local servers
php artisan serve
npm run dev
```

## Access & Verification
- **Public Portfolio:** `http://127.0.0.1:8000`
- **Admin Sign In:** `http://127.0.0.1:8000/admin/login` (use `ADMIN_EMAIL` and `ADMIN_INITIAL_PASSWORD` from `.env`)
- **Run Feature Tests:** `php artisan test`
