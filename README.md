# Event Management Laravel

Aplikasi Sistem Manajemen Event sederhana menggunakan Laravel dan PostgreSQL.

## Fitur
- Authentication
- Role Admin & Organizer
- CRUD Event
- Participant Event
- Dashboard Admin
- Dashboard Organizer

## Tech Stack
- Laravel
- PostgreSQL
- Blade
- Tailwind CSS

## Cara Menjalankan
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve