# Jewelry Shop Management System

A multi-branch, multi-company **Jewelry Shop Management System** built with Laravel 12 + Livewire.

## Features

- Multi-company / multi-branch architecture (global company scope + branch session).
- Full Livewire CRUD for **30+ modules**:
  - Companies, Branches, Warehouses
  - Users, Roles, Permissions (manual RBAC, **no Spatie**)
  - Customers, Suppliers, Goldsmiths
  - Jewelry Categories, Metal Types, Purities, Gemstones, Products
  - Inventory, Stock Movements, Stock Adjustments, Stock Transfers, Gold Rates
  - Purchases
  - Sales, Sale Returns, Installment Plans, Repair Orders, Custom Orders
  - Expense Categories, Expenses, Cash Accounts, Cash Transactions
  - Notifications, System Settings
  - Activity Logs, Login Histories
- **Khmer / English** switching without a page refresh (Livewire `LanguageSwitcher` + cookie + `SetLocale` middleware).
- **SweetAlert2** delete confirmations.
- **PHPFlasher** success / error toasts.
- **Flatpickr** for date / datetime inputs (auto-init on every Livewire render).
- **Tom Select** for select inputs (auto-init on every Livewire render).
- **Bootstrap 5 fixed pagination** view (`resources/views/vendor/pagination/bootstrap-5.blade.php`).
- Custom layout from the user-provided template (`resources/views/admin/layouts/`).
- Separated Blade partials: `head`, `header`, `left_sidebar`, `scripts`.
- Custom Blade directives: `@role`, `@hasperm`, `@anyperm`.
- `Gate::before` integration so `Auth::allows('module.action')` consults the manual RBAC.
- `CompanyScope` global scope so every tenant model is auto-filtered by `company_id`.

## Stack

| Layer        | Choice              |
|--------------|--------------------|
| Framework    | Laravel 12         |
| Frontend     | Livewire 4 + Alpine + Bootstrap 5 |
| DB           | SQLite (default)   |
| PHP          | 8.3+               |

## Setup

```bash
git clone <repo>
cd jewelry-shop
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
```

Default account:

- `admin@example.com` / `password`  (super admin)
- `cashier@example.com` / `password`  (cashier role)

## Folder Highlights

```
app/
  Http/Middleware/SetLocale.php          # locale via cookie/session
  Http/Middleware/CheckPermission.php    # manual permission middleware
  Http/Middleware/CheckRole.php          # manual role middleware
  Livewire/Admin/Base/CrudComponent.php  # reusable CRUD base
  Livewire/Admin/Base/ReadOnlyComponent.php
  Livewire/Admin/<Module>/Index.php      # one Livewire component per module
  Models/Concerns/BelongsToCompany.php   # tenancy trait
  Scopes/CompanyScope.php                # tenancy scope
resources/views/
  admin/layouts/                         # user-supplied layout
    admin_layout.blade.php
    admin_partials/{head,header,left_sidebar,scripts}.blade.php
  livewire/admin/_shared/                # shared CRUD/table/field partials
  vendor/pagination/bootstrap-5.blade.php
database/
  migrations/2026_05_18_000000_create_jewelry_shop_management_system_tables.php
  seeders/{Permission,Role,DemoData}Seeder.php
public/assets/backend/                   # theme assets + jewelry-app.js
```

## License

Internal project — not for redistribution.
