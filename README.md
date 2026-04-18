# FoodHub

FoodHub is a Laravel 12 + Breeze food ordering system built for a mini-capstone style project. It includes:

- Breeze authentication
- Public landing page and menu
- Session-based cart
- Checkout and order history
- Admin dashboard
- Category CRUD
- Menu item CRUD
- Order status management
- Seeded demo data and sample accounts

## Requirements

- PHP 8.2+
- Composer
- Node.js + npm

## Setup

1. Open the project folder:

```powershell
cd d:\Janziel\SchoolActivities\IPTFinals
```

2. Install PHP dependencies:

```powershell
composer install
```

3. Install frontend dependencies:

```powershell
cmd /c npm install --cache .npm-cache
```

4. Create the SQLite database file if it does not exist:

```powershell
if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File -Path database\database.sqlite | Out-Null }
```

5. Copy the environment file if needed:

```powershell
Copy-Item .env.example .env
```

6. Generate the app key:

```powershell
php artisan key:generate --force
```

7. Run migrations and seed demo data:

```powershell
php artisan migrate:fresh --seed
```

8. Build frontend assets:

```powershell
cmd /c npm run build
```

9. Start the app:

```powershell
php artisan serve
```

10. Open:

```text
http://127.0.0.1:8000
```

## Demo Accounts

- Admin: `admin@foodhub.test`
- Customer: `customer@foodhub.test`
- Password: `password`

## Helpful Commands

Run tests:

```powershell
php artisan test
```

Rebuild frontend assets:

```powershell
cmd /c npm run build
```

Run Vite in development mode:

```powershell
cmd /c npm run dev
```
