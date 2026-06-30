# Laravel Product Testing

![Laravel](https://img.shields.io/badge/Laravel-12-red)
![Tests](https://img.shields.io/badge/Tests-Passing-brightgreen)
![Coverage](https://img.shields.io/badge/Coverage-85%25-green)

## Fitur

- Login
- CRUD Product
- Validation
- Authorization
- Pagination
- Search
- Filter

## Tools

- PHPUnit
- Laravel Pint
- PHPStan

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Testing

```bash
php artisan test
```

## Author

Riski Winata