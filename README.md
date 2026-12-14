# SmartPass API — Backend E-Ticketing (CodeIgniter 4)

Backend untuk modul praktikum **SmartPass Mobile** — implementasi kontrak REST API
section 6 PRD (lihat `../product_requirements_document_smartpass_mobile.md`) sekaligus
**admin panel web** untuk mengelola event, order, tiket, dan user.

## Tech Stack

- **PHP** ^8.2
- **CodeIgniter** ^4.7
- **MySQL** / MariaDB
- Autentikasi API: **Bearer token** (tabel `api_tokens`, pengganti Sanctum)
- Autentikasi admin panel: **session web** + CSRF protection

## Fitur

- REST API v1: login, katalog event, pemesanan tiket, upload bukti bayar, e-ticket, validasi QR
- Role user: `customer` (pembeli), `officer` (validator tiket di gerbang), `admin` (panel web)
- Admin panel: dashboard statistik, CRUD event, monitoring order & bukti transfer, reset status tiket, daftar user
- Seeder data demo realistis (8 event, 8 order, 16 tiket)

## Setup

```bash
# 1. Buat database
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS smartpass"

# 2. Install dependency
composer install

# 3. Salin & sesuaikan konfigurasi environment
cp env .env
# edit .env: app.baseURL dan database.default.*

# 4. Isi database — pilih salah satu:
# a) import backup SQL (tercepat, skema + data demo sekaligus)
mysql -u root smartpass < db/smartpass.sql
#    atau lewat phpMyAdmin/HeidiSQL: import file db/smartpass.sql
# b) migrate + seed bawaan CI4 (hasilnya sama)
php spark migrate
php spark db:seed SmartpassSeeder
```

## Menjalankan

```bash
php spark serve --port 8000
```

API tersedia di `http://localhost:8000/api/v1`, admin panel di `http://localhost:8000/admin`.

## Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| Customer | `customer@smartpass.id` | `password123` |
| Officer | `officer@smartpass.id` | `password123` |
| Admin (panel web) | `admin@smartpass.id` | `admin123` |

Data seed tambahan: customer `andi.pratama@gmail.com`, `dewi.lestari@gmail.com`,
`rian.hidayat@gmail.com` (password `password123`) dan officer `joko.officer@smartpass.id`.
Akun `customer@smartpass.id` sengaja dibiarkan tanpa order agar alur pembelian pertama
bisa diuji dari awal.

## Endpoint API v1

Semua endpoint terproteksi memakai header `Authorization: Bearer <token>`
yang diperoleh dari `POST /api/v1/login`.

| Method | Endpoint | Role | Keterangan |
| :--- | :--- | :--- | :--- |
| POST | `/api/v1/login` | publik | Login, mengembalikan Bearer token + profil user |
| POST | `/api/v1/logout` | semua | Revoke token yang sedang dipakai |
| GET | `/api/v1/events` | semua | Daftar katalog event |
| POST | `/api/v1/orders` | customer | Buat order baru (`event_id`, `quantity`) |
| POST | `/api/v1/orders/{id}/pay` | customer | Upload bukti bayar (multipart, field `payment_proof`) |
| GET | `/api/v1/my-tickets` | customer | Daftar e-ticket milik user (terbit setelah order `paid`) |
| POST | `/api/v1/tickets/validate` | officer | Validasi/check-in QR tiket (`ticket_code`) |

Koleksi request siap pakai tersedia di `SmartPass_API.postman_collection.json`.

## Admin Panel

Buka `http://localhost:8000/admin` dan login dengan akun admin.

| Halaman | Isi |
| :--- | :--- |
| `/admin` | Dashboard: statistik event, order, tiket, check-in, pendapatan |
| `/admin/events` | CRUD event (hapus diblokir jika sudah ada order) |
| `/admin/orders` | Daftar order + detail & preview bukti transfer |
| `/admin/tickets` | Daftar tiket + reset status `used` → `paid` |
| `/admin/users` | Daftar user per role |

## Testing

```bash
composer test
# atau
vendor/bin/phpunit
```

Test mencakup API (`tests/api`), admin panel (`tests/admin`), autentikasi session
(`tests/session`), dan database (`tests/database`).

## Struktur Direktori

```
app/
├── Config/          # konfigurasi CI4 (routes, filters, database)
├── Controllers/
│   ├── Admin/       # controller admin panel (session-based)
│   └── Api/V1/      # controller REST API v1 (token-based)
├── Database/
│   ├── Migrations/  # skema smartpass (users, api_tokens, events, orders, tickets)
│   └── Seeds/       # SmartpassSeeder — data demo
├── Filters/         # auth (Bearer token), adminauth (session admin)
├── Models/          # UserModel, EventModel, OrderModel, TicketModel, ApiTokenModel
└── Views/           # view admin panel
public/              # document root — arahkan web server ke sini
tests/               # PHPUnit test suite
```
