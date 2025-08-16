# Unick Enterprises Inc. — Web-Based Order, Inventory, and Production Tracking System

This repository contains a Laravel API backend for Inventory (MRP), Production Tracking, and Order Management, and a React (Vite) frontend.

## Stack
- Laravel 12, PHP 8.4
- MySQL/MariaDB
- Sanctum (API auth)
- Spatie Permission (RBAC)
- Spatie Activitylog (Audit log)
- Maatwebsite/Excel and barryvdh/laravel-dompdf (Exports)
- React 18 + Vite + TypeScript + Bootstrap

## Quick start (dev)
1) Backend
- Copy env and generate key:
  - `cp .env.example .env`
  - `php artisan key:generate`
- Configure DB in `.env`:
  - `DB_CONNECTION=mysql`
  - `DB_HOST=127.0.0.1`
  - `DB_PORT=3306`
  - `DB_DATABASE=unick_db`
  - `DB_USERNAME=unick`
  - `DB_PASSWORD=***`
- Install and migrate:
  - `composer install`
  - `php artisan migrate --seed`
- Serve API: `php artisan serve --host=0.0.0.0 --port=8000`

2) Frontend
- `cd frontend`
- `npm install`
- Create `.env` with backend URL:
  - `VITE_API_BASE=http://localhost:8000/api`
- Run dev server: `npm run dev`

## Security hardening (meets requirements)
- Authentication: Laravel Sanctum (Bearer tokens). CSRF middleware enabled for stateful clients.
- RBAC: Spatie Permission. Roles: Admin, Staff, Customer. Middleware `role:<name>` enforces least privilege.
- Password hashing: Laravel default (bcrypt/Argon2id per config).
- SQLi prevention: Eloquent ORM + parameterized queries, validation rules on all endpoints.
- XSS protection: Output escaping on frontend, backend request validation and casting. CSP headers via `spatie/laravel-csp` and custom `SecurityHeaders` middleware.
- Rate limiting: API throttling via `throttle:api` and `$middleware->throttleApi()` in bootstrap.
- HTTPS & headers: Force HTTPS at reverse proxy; HSTS, X-Frame-Options, X-Content-Type-Options via `SecurityHeaders` middleware; CSP via `AddCspHeaders`.
- Encryption: TLS in transit (terminate at proxy). At rest: Laravel `APP_KEY` AES-256-CBC; sensitive configs via env.
- Audit logging: `LogAdminActions` middleware + `spatie/activitylog`.

## Database schema
- Core tables: `raw_materials`, `finished_goods`, `bill_of_materials`,
  `production_orders`, `production_stages`, `production_outputs`,
  `customers`, `sales_orders`, `order_items`, `inventory_transactions`.
- Indexes and FKs defined in migrations.

## Modules
- Inventory: CRUD for raw and finished goods; reorder and safety stock; transactions.
- Production: Production orders, stages, daily outputs; status tracking.
- Orders: Customer orders, items, totals, statuses; exports to PDF/Excel.

## Deployment notes
- Place behind Nginx with HTTPS (Let’s Encrypt). Set HSTS preload.
- Set env: `APP_ENV=production`, `APP_DEBUG=false`.
- Run `php artisan config:cache route:cache view:cache`.
- Horizon/Queue for heavy exports; set workers behind Supervisor.
- Harden server: UFW allow 80/443; disable password SSH; fail2ban; keep packages patched.

## Testing
- `php artisan test`
- `npm run build && npm run preview` for frontend.

## ISO/IEC 25010 mapping
- Functionality: Complete CRUD, reports, and exports across modules.
- Reliability: Database constraints, transactions, and simple status machines.
- Security: Measures above with audit logging and least privilege.
- Usability: Responsive UI with Bootstrap and wood-themed styling for furniture business.
