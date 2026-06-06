# Dental Center Local Setup on Windows

This project is a Laravel 8 application. Your screenshot shows XAMPP is already running, so the shortest path is to use it for PHP and MySQL, then install the missing PHP dependencies and point Laravel at your local database.

## 1. Prerequisites

- PHP 8.0 compatible with Laravel 8
- Composer
- MySQL from XAMPP or another local MySQL server
- Node.js and npm if you want to build frontend assets

## 2. Database

If your team lead sent you a database dump, import it first into a local MySQL database.

If you only received the code and not a dump, create a new empty database and run the migrations and seeders from this project.

Suggested database name: `dental`

## 3. Configure `.env`

Edit the project root `.env` and set these values for your machine:

- `APP_URL=http://127.0.0.1:8000` or your local Apache URL
- `DB_CONNECTION=mysql`
- `DB_HOST=127.0.0.1`
- `DB_PORT=3306`
- `DB_DATABASE=dental`
- `DB_USERNAME=your_mysql_user`
- `DB_PASSWORD=your_mysql_password`

If the project uses queues and sessions locally, keep these helpful values:

- `QUEUE_CONNECTION=database`
- `SESSION_DRIVER=database`
- `CACHE_DRIVER=file`

## 4. Install dependencies

Run these commands from the project root:

```bash
composer install
php artisan key:generate
php artisan storage:link
```

If you need the frontend assets:

```bash
npm install
npm run dev
```

## 5. Prepare the database

If you imported a database dump, this step may already be done.

Otherwise run:

```bash
php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan db:seed --class=SettingSeeder --force
php artisan db:seed --class=PermissionSeeder --force
php artisan db:seed --class=DentalPermissionSeeder --force
php artisan db:seed --class=DentalRoleSeeder --force
php artisan db:seed --class=DentalDemoSeeder --force
```

## 6. Clear cached config

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## 7. Run the app

```bash
php artisan serve
```

Then open the app in your browser, usually:

```text
http://127.0.0.1:8000
```

## 8. Login details from the repo docs

- Admin: `admin@admin.com` / `admin@admin.com`
- Patient portal demo: `+970591001001` / `patient123`

## 9. Notes for this codebase

- The repository already includes migrations and seeders for the dental modules.
- The root `.env` in the project currently contains environment values for another deployment, so use a local copy of those settings instead of editing production values directly.
- If you are using Apache in XAMPP, point the virtual host to the project `public` folder.
