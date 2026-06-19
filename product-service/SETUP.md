# Product Service — Setup Guide

## Prasyarat
- PHP >= 8.2
- Composer
- MySQL

## Langkah Setup

### 1. Install Laravel dan dependencies
```bash
# Dari folder product-service
composer create-project laravel/laravel . --prefer-dist

# Timpa file yang sudah ada dengan file dari repo ini
# (app/, database/, routes/, bootstrap/, config/ sudah diisi)
```

### 2. Install package JWT
```bash
composer require firebase/php-jwt
```

### 3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` → isi `DB_PASSWORD` dan tambahkan `JWT_SECRET=ecommerce_secret_jwt_2024_softcons_123`

### 4. Jalankan migration + seeder
```bash
php artisan migrate
php artisan db:seed --class=ProductSeeder
```

### 5. Jalankan server
```bash
php artisan serve --port=8000
```

## Catatan Penting
- `JWT_SECRET` HARUS IDENTIK dengan nilai di `user-service/.env` dan `order-service/.env` (misalnya: `ecommerce_secret_jwt_2024_softcons_123`)
- File `routes/api.php`, `bootstrap/app.php`, `config/cors.php`, beserta semua file di `app/` dan `database/` sudah tersedia di repo ini
- Setelah `composer create-project`, timpa/replace file-file tersebut dengan versi dari repo
