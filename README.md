# Startup India Dashboard

A Laravel dashboard for monitoring Startup India records, funding, status, sector distribution, state distribution, reports, and admin settings.

## Features

- Admin-only login
- Startup CRUD with search, filters, sorting, soft deletes, and richer application details
- Dashboard KPIs and charts
- CSV report exports for the registry and sector funding
- Admin profile/password settings
- SQLite local development setup
- Feature tests for authentication, dashboard access, startup CRUD, reports, and settings

## Local Setup

```powershell
composer install
copy .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000`.

## Demo Login

```text
Email: admin@startupindia.test
Password: password
```

## Verification

```bash
composer test
```
