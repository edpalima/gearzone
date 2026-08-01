# Gear Zone

Gear Zone is a Laravel + Inertia.js application for managing a parts shop, staff POS workflows, and customer orders.

## What this project includes

- Customer shop with cart and checkout
- Database-backed cart persistence
- Orders history for customers
- Staff order management and POS workflow
- Admin inventory and user management
- Product image upload and stock tracking

## Beginner-friendly installation guide

Follow these steps to get the project running on your local machine.

### 1. Requirements

Make sure you have these installed:

- PHP 8.1 or newer
- Composer
- Node.js 18+ and npm
- A database server such as MySQL, MariaDB, or SQLite
- Optional: XAMPP for an easy local Apache/PHP/MySQL environment

If you use XAMPP, start Apache and MySQL before running the app.

### 2. Clone the repository

Open a terminal and run:

```bash
git clone https://github.com/your-repo/gearzone.git
cd gearzone
```

> Replace `https://github.com/your-repo/gearzone.git` with the actual repository URL if needed.

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Copy environment file

Create a local environment file from the example:

```bash
copy .env.example .env
```

If you are using PowerShell, use:

```powershell
cp .env.example .env
```

### 5. Configure the database

Open `.env` and update the database settings. For example, with MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gearzone
DB_USERNAME=root
DB_PASSWORD=
```

If you prefer SQLite, create a database file and set:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/full/path/to/database/database.sqlite
```

### 6. Generate the app key

```bash
php artisan key:generate
```

### 7. Run database migrations and seed sample data

```bash
php artisan migrate --seed
```

This creates the required database tables and adds demo users and products.

### 8. Create a storage link

```bash
php artisan storage:link
```

This makes uploaded product images available in the browser.

### 9. Install frontend dependencies

```bash
npm install
```

### 10. Build frontend assets

For development use:

```bash
npm run dev
```

For production use:

```bash
npm run build
```

### 11. Start the Laravel server

```bash
php artisan serve
```

Then open the URL shown in the terminal, usually:

```text
http://127.0.0.1:8000
```

## Login accounts

Use these demo accounts to sign in:

- **Admin:** `admin@gearzone.test` / `password`
- **Staff:** `staff@gearzone.test` / `password`
- **Customer:** `customer@gearzone.test` / `password`

## Common commands

- `php artisan migrate` — run database migrations
- `php artisan migrate:rollback` — roll back the last migration batch
- `php artisan db:seed` — run database seeders
- `npm run dev` — start frontend asset watcher
- `npm run build` — compile production assets

## Useful tips for beginners

- If the page is blank, check the browser console for errors.
- If images do not show, make sure `php artisan storage:link` was run.
- If the app cannot connect to the database, re-check your `.env` database settings.

## License

This project is open source and released under the MIT License.
