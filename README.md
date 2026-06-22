<<<<<<< HEAD
# E-Commerce Microservices

Sistem e-commerce sederhana dengan arsitektur microservices untuk tugas Software Construction.

## Arsitektur

```
Client
  ├── POST /api/auth/*     → User Service    (Express.js :3001)  → users_db
  ├── GET  /api/products/* → Product Service (Laravel    :8000)  → products_db
  └── POST /api/orders/*   → Order Service   (Express.js :3002)  → orders_db
                                                    │
                                                    └── HTTP GET /api/products/:id
                                                        (forward JWT)
```

## Struktur Monorepo

```
ecommerce-microservices/
├── frontend/              # Vanilla HTML/CSS/JS — Client UI
├── user-service/          # Express.js — Auth & User Management
├── product-service/       # Laravel   — Product Catalog
└── order-service/         # Express.js — Order Processing
```

---

## Persiapan Awal (Lakukan SEKALI)

### 1. Buat Database MySQL
```sql
CREATE DATABASE users_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE products_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE orders_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Tentukan JWT_SECRET
Pilih satu string rahasia, misalnya yang saat ini digunakan:
```
ecommerce_secret_jwt_2024_softcons_123
```
**String ini HARUS sama di ketiga .env (User, Product, Order)**

---

## Setup User Service (Express.js)

```bash
cd user-service
npm install
cp .env.example .env
# Edit .env: isi DB_PASS dan JWT_SECRET
npm run dev
```

---

## Setup Order Service (Express.js)

```bash
cd order-service
npm install
cp .env.example .env
# Edit .env: isi DB_PASS, JWT_SECRET, dan PRODUCT_SERVICE_URL
npm run dev
```

---

## Setup Product Service (Laravel)

```bash
cd product-service
composer create-project laravel/laravel . --prefer-dist
# File app/, database/, routes/, bootstrap/ dari repo ini sudah replace otomatis
composer require firebase/php-jwt
cp .env.example .env
php artisan key:generate
# Edit .env: isi DB_PASSWORD dan JWT_SECRET
php artisan migrate
php artisan db:seed --class=ProductSeeder
php artisan serve --port=8000
```

---

## Setup Frontend (Client UI)

Karena menggunakan Vanilla HTML/CSS/JS, cukup jalankan *local server* pada folder `frontend/`. 
Contoh menggunakan extension **Live Server** di VSCode:
1. Buka folder `ecommerce-microservices` di VSCode.
2. Klik kanan pada `frontend/index.html` -> **Open with Live Server**.
3. Akses aplikasi melalui URL yang diberikan (biasanya `http://127.0.0.1:5500/frontend/index.html`).

*Catatan: Pastikan ketiga service (User, Order, Product) sudah menyala di port masing-masing.*

---

## Test End-to-End

### 1. Register
```bash
curl -X POST http://localhost:3001/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Bro","email":"bro@test.com","password":"password123"}'
```

### 2. Login → Ambil Token
```bash
curl -X POST http://localhost:3001/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"bro@test.com","password":"password123"}'
```

### 3. Get Products
```bash
curl http://localhost:8000/api/products \
  -H "Authorization: Bearer <TOKEN>"
```

### 4. Create Order
```bash
curl -X POST http://localhost:3002/api/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN>" \
  -d '{"items":[{"productId":1,"quantity":1},{"productId":2,"quantity":2}]}'
```

---

## Checklist Kriteria Tugas

- [x] Min 3 service berjalan dan saling berkomunikasi
- [x] Express.js (User + Order) + Laravel (Product)
- [x] Database-per-service: `users_db`, `products_db`, `orders_db`
- [x] Zero direct DB cross-access (Order → Product via HTTP)
- [x] Autentikasi JWT (issued di User Service, validated via shared secret)
- [x] `.env.example` tiap service, `.env` tidak di-commit
- [x] UI Frontend terintegrasi menggunakan Vanilla HTML/CSS/JS
=======
# UAS-SOFTWARE-CONSTRUCTION_Mohammad-Faisal-Nur-Hidayat_232410103091
>>>>>>> c30b15a0f7cc56d3fa07afcc5579d84316dd8ab5
