# មេរៀនប្រើប្រាស់ប្រព័ន្ធ — Jewelry Shop Management System
# (Training Manual)

> **ឯកសារនេះត្រូវបានធ្វើបច្ចុប្បន្នភាពពេញលេញ ដោយឆ្លុះបញ្ចាំងពី source code ផ្ទាល់**
> (full audit of the `main` branch). សូមមើល `README.md` សម្រាប់ការសង្ខេបខ្លី
> ហើយឯកសារនេះសម្រាប់ការប្រើប្រាស់ និងការអភិវឌ្ឍ។

---

## មាតិកា (Table of Contents)

1. [ទិដ្ឋភាពទូទៅ — Overview](#chap-1)
2. [ការដំឡើង — Installation & Setup](#chap-2)
3. [ស្ថាបត្យកម្ម — Architecture](#chap-3)
4. [Database Schema (49 tables)](#chap-4)
5. [ប្រព័ន្ធសិទ្ធិ — Permissions, Roles & Multi-Tenancy](#chap-5)
6. [បញ្ជីម៉ូឌុលទាំងអស់ — All Modules](#chap-6)
7. [ការប្រើប្រាស់ប្រចាំថ្ងៃ — Daily Workflow](#chap-7)
8. [ការគ្រប់គ្រងប្រព័ន្ធ — System Administration](#chap-8)
9. [ការដោះស្រាយបញ្ហា — Troubleshooting](#chap-9)
10. [សង្ខេប URL Routes](#chap-10)
11. [Developer Guide (បន្ថែម / Extend)](#chap-11)
12. [Quick-Start Checklist](#chap-12)

---

<a id="chap-1"></a>

> **ជំពូកទី ១ — ទិដ្ឋភាពទូទៅ (Overview)**

---

## ១.១ អ្វីជា Project នេះ?

**Jewelry Shop Management System** គឺជា Web Application សម្រាប់គ្រប់គ្រងហាងគ្រឿងអលង្ការ
**ពហុក្រុមហ៊ុន (Multi-Company)** និង **ពហុសាខា (Multi-Branch)**៖

- គ្រប់គ្រងគ្រឿងអលង្ការតាម **ប្រភេទលោហៈ** (Gold / Silver / Platinum) និង **ភាគរយ** (24K / 22K / 18K / ...)
- ស្តុកដែលអាច **serialize** ម្ដងមួយៗ (serial no., barcode, RFID) និងគ្រប់គ្រងទម្ងន់ (gross / stone / net)
- ប្រព័ន្ធ **POS** ពេញលេញ — Sales, Sale Returns, Payments, Installment Plans
- សេវាកម្ម — **Repair Orders** និង **Custom Orders** (ភ្ជាប់ទៅជាងមាស / Goldsmith)
- គ្រប់គ្រងសាច់ប្រាក់ — Cash Accounts, Cash Transactions, Expenses
- របាយការណ៍ — Activity Logs, Login Histories, Notifications
- ផ្ដល់ **ភាសាខ្មែរ / English** ដោយប្ដូរបាន **ដោយមិនបាច់ refresh page**

## ១.២ បច្ចេកវិទ្យាដែលប្រើ (Tech Stack)

| ផ្នែក (Layer) | បច្ចេកវិទ្យា (Technology) |
|---|---|
| Backend Framework | **Laravel 12** (PHP 8.2+) |
| UI | **Livewire 4** (full-page components) + **Bootstrap 5** |
| Frontend Build | **Vite 7** + `@tailwindcss/vite` (Tailwind available, but the admin UI is Bootstrap 5) |
| Database | **SQLite** (default) ឬ MySQL / PostgreSQL |
| Toasts | **PHPFlasher** (`php-flasher/flasher-laravel`, `flasher-sweetalert-laravel`) |
| Confirmations | **SweetAlert2** (CDN) |
| Date / DateTime inputs | **Flatpickr** (CDN, auto-init on each Livewire render) |
| Searchable selects | **Tom Select** (CDN, auto-init on each Livewire render) |
| Pagination | Laravel Bootstrap-5 paginator (custom view at `resources/views/vendor/pagination/bootstrap-5.blade.php`) |
| RBAC | **Manual** (no Spatie) — `roles`, `permissions`, `role_user`, `permission_role` |
| Multi-tenancy | Global `CompanyScope` + branch session |
| Localization | `SetLocale` middleware + cookie + `LanguageSwitcher` Livewire component (en / km) |

> **ចំណាំ**: ប្រព័ន្ធនេះ **មិន** ប្រើ Laravel Breeze, Yajra DataTables, Vue 3, ឬ Spatie Permission ទេ។
> ការ login គឺជា simple controller (`App\Http\Controllers\Auth\LoginController`)
> ហើយតារាងគ្រប់គ្រងត្រូវបាន render ដោយ Livewire (`CrudComponent`)។

## ១.៣ រចនាសម្ព័ន្ធ Project (Folder Layout)

```
jewelry-shop-v2/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/DashboardController.php       # Dashboard + Profile
│   │   │   ├── Auth/LoginController.php            # Login / Logout
│   │   │   └── LocaleController.php                # POST /locale (cookie)
│   │   └── Middleware/
│   │       ├── SetLocale.php                       # cookie 'locale' (en/km)
│   │       ├── CheckPermission.php                 # 'permission:user.view'
│   │       └── CheckRole.php                       # 'role:admin,manager'
│   ├── Livewire/Admin/
│   │   ├── Base/
│   │   │   ├── CrudComponent.php                   # reusable CRUD scaffold
│   │   │   └── ReadOnlyComponent.php               # reusable read-only list
│   │   ├── BranchSwitcher.php                      # branch dropdown
│   │   ├── LanguageSwitcher.php                    # locale dropdown (no refresh)
│   │   └── <Module>/Index.php                      # one Livewire/module
│   ├── Models/                                     # 42 Eloquent models
│   │   ├── Concerns/BelongsToCompany.php           # tenancy trait
│   │   ├── Company.php  Branch.php  Warehouse.php  User.php  Role.php  Permission.php
│   │   ├── Customer.php  Supplier.php  Goldsmith.php
│   │   ├── JewelryCategory.php  MetalType.php  Purity.php  Gemstone.php  JewelryProduct.php
│   │   ├── InventoryItem.php  StockMovement.php  StockAdjustment(+Item).php
│   │   ├── StockTransfer(+Item).php  GoldRate.php
│   │   ├── Purchase(+Item, +Payment).php
│   │   ├── Sale(+Item, +Payment).php  SaleReturn(+Item).php
│   │   ├── InstallmentPlan.php  InstallmentSchedule.php
│   │   ├── RepairOrder.php  RepairPayment.php
│   │   ├── CustomOrder.php  CustomOrderPayment.php  CustomOrderAttachment.php
│   │   ├── ExpenseCategory.php  Expense.php
│   │   ├── CashAccount.php  CashTransaction.php
│   │   ├── Notification.php  NotificationRecipient.php
│   │   ├── SystemSetting.php
│   │   ├── ActivityLog.php  LoginHistory.php
│   ├── Scopes/CompanyScope.php                     # global company filter
│   └── Providers/AppServiceProvider.php            # Gate::before + Blade @role/@hasperm/@anyperm
├── bootstrap/app.php                               # middleware aliases, withRouting()
├── config/                                         # standard Laravel config
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_05_18_000000_create_jewelry_shop_management_system_tables.php  # 49 tables
│   │   └── 2026_05_18_000001_create_password_reset_and_sessions_tables.php
│   └── seeders/
│       ├── DatabaseSeeder.php                      # entry-point
│       ├── PermissionSeeder.php                    # 31 modules × 4 actions = 124 permissions
│       ├── RoleSeeder.php                          # admin / manager / cashier / stock / accountant
│       └── DemoDataSeeder.php                      # company, branches, warehouses, users, master data
├── lang/
│   ├── en/admin.php                                # English strings
│   └── km/admin.php                                # Khmer strings
├── public/
│   ├── assets/backend/                             # theme: CSS, JS, fonts, icons (Bootstrap-based)
│   └── assets/backend/assets/js/jewelry-app.js     # SweetAlert + Flatpickr + Tom-Select auto-init
├── resources/views/
│   ├── auth/login.blade.php
│   ├── admin/
│   │   ├── dashboard/index.blade.php
│   │   ├── profile.blade.php
│   │   └── layouts/
│   │       ├── admin_layout.blade.php
│   │       └── admin_partials/{head,header,left_sidebar,scripts}.blade.php
│   ├── livewire/admin/
│   │   ├── _shared/{crud-index,readonly-index,field,cell}.blade.php
│   │   ├── branch-switcher.blade.php
│   │   └── language-switcher.blade.php
│   └── vendor/pagination/bootstrap-5.blade.php     # fixed paginator
├── routes/
│   └── web.php                                     # auth + 32 admin Livewire routes
├── tests/Feature/AdminAuditTest.php
├── composer.json / package.json / vite.config.js
└── .env.example
```

---

<a id="chap-2"></a>

> **ជំពូកទី ២ — ការដំឡើង (Installation & Setup)**

---

## ២.១ តម្រូវការប្រព័ន្ធ (System Requirements)

- **PHP**: 8.2+ (declared in `composer.json`)
- **Composer**: ជំនាន់ចុងក្រោយ
- **Node.js & NPM**: សម្រាប់ Vite build (មិនបង្ខំទេ បើតែ assets មាន published រួច)
- **Database**: SQLite (default), MySQL 8+ ឬ PostgreSQL 13+

## ២.២ ជំហានដំឡើង (Step-by-Step)

### ជំហាន ១ — Clone & Install

```bash
git clone https://github.com/samnangim79-blip/jewelry-shop-v2.git
cd jewelry-shop-v2

# PHP dependencies (Laravel 12, Livewire 4, PHPFlasher, etc.)
composer install

# Node dependencies (Vite + Tailwind plugin — optional, only if rebuilding assets)
npm install
```

### ជំហាន ២ — Environment

```bash
cp .env.example .env
php artisan key:generate
```

`.env` important keys (default គឺល្អរួចសម្រាប់ dev):

```env
APP_NAME=Laravel              # ប្ដូរបានសម្រាប់ branding (ឧ. "Royal Jewelry")
APP_ENV=local
APP_URL=http://localhost

APP_LOCALE=en                 # fallback locale (SetLocale supports en + km)
APP_FALLBACK_LOCALE=en

DB_CONNECTION=sqlite          # default — file at database/database.sqlite

# សម្រាប់ MySQL សូម uncomment ហើយបំពេញ:
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=jewelry_shop
# DB_USERNAME=root
# DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### ជំហាន ៣ — Database

```bash
# សម្រាប់ SQLite (default)
touch database/database.sqlite

# Run all migrations + seed demo data
php artisan migrate:fresh --seed
```

> **ចំណាំ**: មាន ៤ migration files សរុប — តារាង business ទាំងអស់ (49 tables) ស្ថិតក្នុង
> `2026_05_18_000000_create_jewelry_shop_management_system_tables.php`។

### ជំហាន ៤ — Frontend Assets (Optional)

ប្រព័ន្ធផ្ទុក theme CSS/JS រួចជាស្រេចនៅ `public/assets/backend/` ដូច្នេះ Vite build មិនបង្ខំទេ
សម្រាប់ admin UI។ ប្រសិនបើអ្នកចង់ build Tailwind / Vite entries:

```bash
npm run dev      # Vite dev server (with HMR)
npm run build    # Production build
```

### ជំហាន ៥ — ចាប់ផ្ដើម Server

```bash
php artisan serve
```

ចូលទៅ Browser: **http://localhost:8000** → ប្ដូរទៅ `/login` ដោយស្វ័យប្រវត្តិ។

### ជំហានជម្រើស — Dev Loop (one command)

```bash
composer dev
```

ដំណើរការ ៤ processes ស្របគ្នាជា concurrently:
- `php artisan serve`
- `php artisan queue:listen`
- `php artisan pail` (logs)
- `npm run dev` (Vite)

## ២.៣ គណនី Default (Login Credentials)

បង្កើតដោយ `DemoDataSeeder`:

| Email | Password | Role | User Type |
|---|---|---|---|
| `admin@example.com` | `password` | (super) | `super_admin` |
| `cashier@example.com` | `password` | `cashier` | `cashier` |

> **សំខាន់**: ប្ដូរពាក្យសម្ងាត់ និងបង្កើតគណនីពិតប្រាកដ មុនពេលប្រើនៅ production!
>
> Super admin **រំលង** ប្រព័ន្ធសិទ្ធិទាំងស្រុង (មើល <a href="#chap-5">ជំពូក ៥</a>)។

---

<a id="chap-3"></a>

> **ជំពូកទី ៣ — ស្ថាបត្យកម្ម (Architecture)**

---

## ៣.១ Multi-Tenancy: Company + Branch

ប្រព័ន្ធគាំទ្រ **ក្រុមហ៊ុនច្រើន** (Companies) និង **សាខាច្រើន** ក្នុងក្រុមហ៊ុនមួយ (Branches).

### Global Company Scope

ឯកសារ: `app/Scopes/CompanyScope.php` + trait `app/Models/Concerns/BelongsToCompany.php`

- Model ដែលប្រើ trait `BelongsToCompany` នឹង **ត្រងដោយស្វ័យប្រវត្តិ** តាម `company_id` របស់ user ដែលបាន authenticate
- **Super admin** ដែលគ្មាន `company_id` រំលង scope (មើលគ្រប់ក្រុមហ៊ុនទាំងអស់)
- ពេលបង្កើត record ថ្មី `company_id` ត្រូវបាន fill ដោយស្វ័យប្រវត្តិ ពី `auth()->user()->company_id`

### Branch Session

- Livewire component `App\Livewire\Admin\BranchSwitcher` បង្ហាញ dropdown សាខា
- ការជ្រើសរើសត្រូវបានរក្សាទុកក្នុង `session('current_branch_id')`
- `CrudComponent::indexQuery()` ត្រងតារាងស្វ័យប្រវត្តិ ប្រសិនបើ model មាន `branch_id` ក្នុង `$fillable`
- `BranchSwitcher` ផ្ញើ event `branch-changed` — listeners ក្នុង CRUD components នឹង `$refresh`

## ៣.២ Manual RBAC (Roles + Permissions)

ឯកសារ:
- `app/Models/Role.php`, `app/Models/Permission.php`
- `app/Models/User.php` (helpers: `isSuperAdmin`, `hasPermission`, `hasAnyPermission`, `hasRole`)
- `app/Http/Middleware/CheckPermission.php` (alias: `permission`)
- `app/Http/Middleware/CheckRole.php` (alias: `role`)
- `app/Providers/AppServiceProvider.php` (`Gate::before` integration)

ប្រព័ន្ធសិទ្ធិ **មិន** ប្រើ Spatie ទេ។ ផ្ទុយទៅវិញ:

| ផ្នែក (Concept) | តារាង (Table) | សំខាន់ៗ (Notes) |
|---|---|---|
| **Permission** | `permissions` | slug pattern `<module>.<action>` (ឧ. `sale.view`, `customer.create`) |
| **Role** | `roles` | មាន slug, `company_id` (nullable for system-wide), status |
| **User ↔ Role** | `role_user` | many-to-many |
| **Role ↔ Permission** | `permission_role` | many-to-many |

### Action: `<module>.<action>`

មាន **4 actions** ស្តង់ដារសម្រាប់គ្រប់ module: **view, create, update, delete**

**Module ទាំងអស់** (32 modules — sourced from `PermissionSeeder`):

```
company, branch, warehouse,
user, role, permission,
customer, supplier, goldsmith,
category, metal_type, purity, gemstone, product,
inventory, stock_movement, stock_adjustment, stock_transfer, gold_rate,
purchase,
sale, sale_return,
installment, repair, custom_order,
expense_category, expense, cash_account,
notification, setting, activity_log
```

→ មាន **124 permission slugs សរុប** (31 × 4)។

### User Types vs Roles

មាន **2 layers** ផ្សេងគ្នា:

1. **`user_type`** (enum on `users.user_type`): `super_admin`, `admin`, `manager`, `cashier`, `stock`, `accountant`, `goldsmith`, `auditor`
   - `super_admin` ជា **bypass** ពេញលេញ — រំលងគ្រប់ permission checks
2. **`Role`** (via `role_user` pivot): ផ្ដល់សិទ្ធិតាមរយៈ permissions

> ការ check `hasPermission('sale.view')` និង `Auth::allows('sale.view')` (Gate) **គឺមានន័យដូចគ្នា**
> ដោយសារ `AppServiceProvider` ភ្ជាប់ `Gate::before` ទៅ `User::hasPermission()`។

### Blade Directives (សម្រាប់ Templates)

```blade
@role('admin')              {{-- has role "admin"? --}}
    <a href="/admin/users">Manage Users</a>
@endrole

@hasperm('sale.create')     {{-- has permission "sale.create"? --}}
    <button>New Sale</button>
@endhasperm

@anyperm(['sale.view', 'sale_return.view'])
    Sales menu
@endanyperm

@can('sale.view')           {{-- standard Gate; works because of Gate::before --}}
    ...
@endcan

@canAny(['user.view', 'role.view'])
    ...
@endcanAny
```

### Route Middleware

```php
// នៅ routes/web.php
Route::get('/admin/users', UsersIndex::class)
    ->middleware('permission:user.view')   // single
    ->name('admin.users.index');

// any-of:
->middleware('permission:user.view,user.create')

// Roles:
->middleware('role:admin,manager')
```

## ៣.៣ Reusable Livewire CRUD Scaffolding

ឯកសារ: `app/Livewire/Admin/Base/CrudComponent.php` (abstract class)

CRUD page ទាំងអស់ (Customers, Sales, Inventory, ...) ពង្រីកពី `CrudComponent` ដោយ
**override** តែ method ខ្លះៗ៖

| Method | តួនាទី |
|---|---|
| `modelClass(): string` | ឈ្មោះ Eloquent model |
| `permissionPrefix(): string` | prefix ឧ. `sale`, `user` |
| `searchableFields(): array` | DB columns ដើម្បី LIKE-search |
| `columns(): array` | column definitions សម្រាប់ table |
| `formFields(): array` | field definitions សម្រាប់ create/edit modal |
| `validationRules(): array` | rules ប្រើ key `form.<field>` |
| `filters(): array` *(optional)* | dropdown filters |
| `filterQuery(Builder)` *(optional)* | apply filter selections |
| `beforeSave(array)` *(optional)* | manipulate data before save |
| `afterSave($record, $isNew)` *(optional)* | side-effects ក្រោយ save |
| `canDelete($record)` *(optional)* | guard delete |
| `relations(): array` *(optional)* | eager-load list |

មុខងារដែលអាចប្រើបាន **ដោយឥតគិតថ្លៃ**:
- Pagination (Bootstrap 5)
- Search (URL-bound `q=...`)
- Per-page selector
- Filter dropdowns
- Modal-based create / edit
- SweetAlert2 confirm-delete
- PHPFlasher success / error toasts
- Auto branch filter (បើ model មាន `branch_id`)
- Listener `branch-changed` → auto refresh

### Read-only Version

`ReadOnlyComponent` សម្រាប់ Activity Logs / Login Histories — មាន search + paginate ប៉ុណ្ណោះ
(គ្មាន create / edit / delete)។

## ៣.៤ Localization (en / km)

- **Middleware** `App\Http\Middleware\SetLocale` (registered via `bootstrap/app.php`)
  - អានពី cookie `locale` ឬ `session('locale')` ឬ `config('app.locale')`
  - Supported locales: `['en', 'km']`
- **Switch flow**:
  1. User ចុចលើ `LanguageSwitcher` (header)
  2. `app()->setLocale($locale)` + `session(['locale' => $locale])`
  3. `cookie('locale', ..., 1 year)` is queued
  4. Dispatch `locale-changed` event → JS calls `Livewire.navigate(currentURL)` →
     **whole page refreshes via Livewire navigate** (no full reload, no flash)
- **Translation file**: `lang/<locale>/admin.php`
- **Khmer font**: load via theme CSS (Khmer OS Battambang/Siemreap etc.)

## ៣.៥ Toasts, Confirmations & Plugin Init

ឯកសារ JS: `public/assets/backend/assets/js/jewelry-app.js`

- **SweetAlert2** — confirmations: ពេលអ្នកប្រើចុច "Delete" → `dispatch('swal:confirm', [...])`
  → SweetAlert2 modal បង្ហាញ → confirm → Livewire dispatch `confirmed-delete-<id>` →
  `CrudComponent::destroy()` ត្រូវបានហៅ
- **PHPFlasher** — `flash()->addSuccess('...')` ឬ `flash()->addError('...')` ផ្ញើ toast
- **Flatpickr** — auto-attach ទៅ `<input data-flatpickr>` ឬ `data-flatpickr-datetime` លើ
  រាល់ Livewire render
- **Tom Select** — auto-attach ទៅ `<select data-tom-select>` លើរាល់ Livewire render
- **Pagination** — Laravel `Paginator::useBootstrapFive()` (set in `AppServiceProvider::boot`)

---

<a id="chap-4"></a>

> **ជំពូកទី ៤ — Database Schema (49 Business Tables)**

---

តារាងទាំងអស់ត្រូវបានបង្កើតក្នុង **migration មួយ** គឺ
`database/migrations/2026_05_18_000000_create_jewelry_shop_management_system_tables.php`។

## ៤.១ Group 1 — Organization (3 tables)

| តារាង | គោលបំណង |
|---|---|
| `companies` | ក្រុមហ៊ុនកំពូល — `code`, `name`, `currency`, `logo`, `tax_no`, `status` (soft-delete) |
| `branches` | សាខាក្នុងក្រុមហ៊ុន — `code`, `name`, `manager_id`, `is_main`, `status` (soft-delete) |
| `warehouses` | ឃ្លាំងក្នុងសាខា — `code`, `warehouse_type` (safe / display / storage / repair), `status` |

## ៤.២ Group 2 — Auth / RBAC (5 tables)

| តារាង | គោលបំណង |
|---|---|
| `users` | `user_type` (super_admin / admin / manager / cashier / stock / accountant / goldsmith / auditor), `status` (active / inactive / blocked) |
| `roles` | `slug`, `name`, optional `company_id` (system-wide if null) |
| `permissions` | `module`, `slug` (e.g. `sale.view`), `name` |
| `role_user` | many-to-many (User ↔ Role) |
| `permission_role` | many-to-many (Permission ↔ Role) |

## ៤.៣ Group 3 — Contacts (3 tables)

| តារាង | គោលបំណង |
|---|---|
| `customers` | `customer_code`, `name`, `customer_type` (walk_in / regular / vip / wholesale), `opening_balance`, `credit_limit` |
| `suppliers` | `supplier_code`, `name`, `supplier_type` (gold / diamond / gemstone / packaging / other) |
| `goldsmiths` | ជាងមាស — `skill_type` (making / repair / polishing / stone_setting), `commission_rate` |

## ៤.៤ Group 4 — Jewelry Master Data (6 tables)

| តារាង | គោលបំណង |
|---|---|
| `jewelry_categories` | Ring / Necklace / Bracelet / Earring / Pendant / Bangle |
| `metal_types` | Gold / Silver / Platinum (with `code` AU / AG / PT) |
| `purities` | 24K / 22K / 18K — ភ្ជាប់ទៅ `metal_type_id`, `purity_percent` |
| `gemstones` | Diamond / Ruby / Sapphire ... `color`, `clarity`, `cut`, `carat_weight` |
| `jewelry_products` | កាតាឡុកសិល្បកម្ម — `product_code`, `design_code`, `gender`, `is_serialized`, `has_gemstone` |
| `jewelry_product_gemstone` | many-to-many (Product ↔ Gemstone) with `quantity`, `carat_weight`, `stone_price` |

## ៤.៥ Group 5 — Inventory & Stock (5 tables)

| តារាង | គោលបំណង |
|---|---|
| `inventory_items` | ស្តុករាយម្ដងមួយ — `serial_no` (unique), `barcode`, `rfid_tag`, `gross_weight`, `net_weight`, `cost_price`, `sale_price`, `stock_status` (available / reserved / sold / transferred / repair / lost / in_transit) |
| `stock_movements` | ប្រវត្តិចូល/ចេញ — movement_type, qty, weight |
| `stock_adjustments` + `..._items` | កែតម្រូវស្តុក (ឧ. បាត់ ឬមានកំហុស) |
| `stock_transfers` + `..._items` | ផ្ទេររវាងសាខា/ឃ្លាំង |
| `gold_rates` | តម្លៃមាសប្រចាំថ្ងៃ — `metal_type_id`, `purity_id`, `rate_date`, `buy_rate_per_gram`, `sell_rate_per_gram`, `currency` |

## ៤.៦ Group 6 — Purchases (3 tables)

| តារាង | គោលបំណង |
|---|---|
| `purchases` | `purchase_no`, `purchase_type` (cash / credit), `subtotal`, `grand_total`, `paid_amount`, `due_amount`, `payment_status`, `status` (draft / received / cancelled) |
| `purchase_items` | items ក្នុង purchase — link ទៅ inventory item ដែលបង្កើតបន្ទាប់ |
| `purchase_payments` | ការទូទាត់ផ្គត់ផ្គង់ — `method` (cash / bank / aba / wing / cheque) |

## ៤.៧ Group 7 — Sales / POS (4 tables)

| តារាង | គោលបំណង |
|---|---|
| `sales` | `sale_no`, `sale_type` (retail / wholesale / credit / exchange), `subtotal`, `making_charge_total`, `stone_charge_total`, `grand_total`, `payment_status`, `sale_status` (completed / held / cancelled) |
| `sale_items` | items — `gold_rate`, weights, `unit_price`, `making_charge`, `stone_charge`, `total` |
| `sale_payments` | `method` (cash / bank / aba / wing / card / cheque), `amount` |
| `price_calculation_logs` | ត្រាការគណនាតម្លៃលំអិត (audit) |

## ៤.៨ Group 8 — Sale Returns (2 tables)

| តារាង | គោលបំណង |
|---|---|
| `sale_returns` | `return_no`, link ទៅ sale ដើម |
| `sale_return_items` | items ដែលត្រូវប្រគល់ |

## ៤.៩ Group 9 — Installments (2 tables)

| តារាង | គោលបំណង |
|---|---|
| `installment_plans` | `plan_no`, `total_amount`, `down_payment`, `remaining_amount`, `number_of_installments`, `status` (active / completed / cancelled / defaulted) |
| `installment_schedules` | តារាងបង់រំលោះ — `installment_no`, `due_date`, `amount_due`, `amount_paid`, `paid_date`, `status` (unpaid / partial / paid / overdue) |

## ៤.១០ Group 10 — Repair Service (2 tables)

| តារាង | គោលបំណង |
|---|---|
| `repair_orders` | `repair_no`, customer, goldsmith, `item_description`, `received_date`, `expected_return_date`, `estimated_cost`, `final_cost`, `repair_status` (received / in_progress / completed / delivered / cancelled) |
| `repair_payments` | ការទូទាត់ការជួសជុល |

## ៤.១១ Group 11 — Custom Orders (3 tables)

| តារាង | គោលបំណង |
|---|---|
| `custom_orders` | ការបញ្ជាគ្រឿងអលង្ការតាមរបៀបពិសេស |
| `custom_order_payments` | ការទូទាត់ |
| `custom_order_attachments` | រូបភាព / sketches |

## ៤.១២ Group 12 — Accounting (4 tables)

| តារាង | គោលបំណង |
|---|---|
| `expense_categories` | ប្រភេទចំណាយ (Rent / Salary / Utilities / Marketing / Office Supplies) |
| `expenses` | `expense_no`, `expense_date`, `amount`, `payment_method`, `receipt_file` |
| `cash_accounts` | គណនីសាច់ប្រាក់ — `account_type` (cash / bank / mobile_wallet), `currency`, `opening_balance` |
| `cash_transactions` | មុខងារ in / out — polymorphic `source_type` / `source_id` (link ទៅ Sale, Purchase, Expense, ...) |

## ៤.១៣ Group 13 — Notifications (2 tables)

| តារាង | គោលបំណង |
|---|---|
| `notifications` | `title`, `message`, `notification_type` (system / email / sms / telegram), `target_type` (all / user / manager / cashier), `send_at`, `status` (draft / sent / failed) |
| `notification_recipients` | recipient list + read state |

## ៤.១៤ Group 14 — System & Logs (3 tables)

| តារាង | គោលបំណង |
|---|---|
| `system_settings` | key/value settings per company / branch — `setting_type`, `group_name` |
| `activity_logs` | រាល់សកម្មភាព create / update / delete — `module`, `action`, `old_data`, `new_data` (JSON), IP, UA |
| `login_histories` | `login_at`, `logout_at`, IP, UA, status (success / failed) |

## ៤.១៥ Group 0 — Framework Tables (Laravel defaults)

| តារាង | មកពី |
|---|---|
| `cache`, `cache_locks` | Database cache driver |
| `jobs`, `job_batches`, `failed_jobs` | Database queue driver |
| `password_reset_tokens`, `sessions` | Auth + database session driver |

## ៤.១៦ Relationships Overview

```
Company (1) ─── Branches (N) ─── Warehouses (N)
            │                            │
            │                            └─── InventoryItems (N) ─── StockMovements (N)
            │
            ├─── Users (N) ─── Roles (M) ─── Permissions (M)
            │
            ├─── Customers (N) ─── Sales (N) ─── SaleItems (N) ─── InventoryItem
            │                              ├─── SalePayments (N)
            │                              └─── SaleReturns (N) ─── SaleReturnItems (N)
            │
            ├─── Suppliers (N) ─── Purchases (N) ─── PurchaseItems (N) ─── InventoryItem
            │                              └─── PurchasePayments (N)
            │
            ├─── Goldsmiths (N) ─── RepairOrders (N)
            │                  └─── CustomOrders (N) ─── CustomOrderAttachments / Payments
            │
            ├─── JewelryCategories (N)
            ├─── MetalTypes (N) ─── Purities (N) ─── GoldRates (N)
            ├─── Gemstones (N)
            ├─── JewelryProducts (N) ─── Gemstones (M, via pivot)
            │
            ├─── InstallmentPlans (N) ─── InstallmentSchedules (N)
            │
            ├─── ExpenseCategories (N) ─── Expenses (N)
            ├─── CashAccounts (N) ─── CashTransactions (N)
            │
            ├─── Notifications (N) ─── NotificationRecipients (N)
            ├─── SystemSettings (N)
            ├─── ActivityLogs (N)
            └─── LoginHistories (N)
```

---

<a id="chap-5"></a>

> **ជំពូកទី ៥ — ប្រព័ន្ធសិទ្ធិ (Permissions, Roles, Multi-Tenancy)**

---

## ៥.១ Seeded Roles (មកពី `RoleSeeder`)

| Slug | Display Name | Permissions |
|---|---|---|
| `admin` | Administrator | **all permissions** (`*`) |
| `manager` | Manager | `*.view`, `*.create`, `*.update` (គ្មាន delete) |
| `cashier` | Cashier | `sale.*`, `customer.view`, `customer.create`, `inventory.view`, `gold_rate.view`, `cash_account.view` |
| `stock` | Stock Keeper | `inventory.*`, `product.view`, `stock_movement.view`, `stock_adjustment.*`, `stock_transfer.*`, `warehouse.view` |
| `accountant` | Accountant | `expense.*`, `expense_category.*`, `cash_account.*`, `sale.view`, `purchase.view`, `activity_log.view` |

> **ចំណាំ**: `super_admin` ត្រូវបានកំណត់ដោយ `users.user_type = 'super_admin'` **មិន** ដោយ Role ទេ
> ហើយរំលង scope + permission ទាំងស្រុង។

## ៥.២ Permission Slug Naming Convention

```
<module>.<action>

Examples:
    company.view, company.create, company.update, company.delete
    sale.view, sale.create, sale.update, sale.delete
    metal_type.view, metal_type.create, ...
```

## ៥.៣ Module ↔ Route Permission Mapping

នេះជាសរុបពី `routes/web.php` (32 admin routes):

| Module | Route | Permission |
|---|---|---|
| Companies | `admin.companies.index` | `company.view` |
| Branches | `admin.branches.index` | `branch.view` |
| Warehouses | `admin.warehouses.index` | `warehouse.view` |
| Users | `admin.users.index` | `user.view` |
| Roles | `admin.roles.index` | `role.view` |
| Permissions | `admin.permissions.index` | `role.view` *(intentional — perms are admin-config)* |
| Customers | `admin.customers.index` | `customer.view` |
| Suppliers | `admin.suppliers.index` | `supplier.view` |
| Goldsmiths | `admin.goldsmiths.index` | `goldsmith.view` |
| Categories | `admin.categories.index` | `category.view` |
| Metal Types | `admin.metal_types.index` | `metal_type.view` |
| Purities | `admin.purities.index` | `purity.view` |
| Gemstones | `admin.gemstones.index` | `gemstone.view` |
| Products | `admin.products.index` | `product.view` |
| Inventory | `admin.inventory.index` | `inventory.view` |
| Stock Movements | `admin.stock_movements.index` | `stock_movement.view` |
| Stock Adjustments | `admin.stock_adjustments.index` | `stock_adjustment.view` |
| Stock Transfers | `admin.stock_transfers.index` | `stock_transfer.view` |
| Gold Rates | `admin.gold_rates.index` | `gold_rate.view` |
| Purchases | `admin.purchases.index` | `purchase.view` |
| Sales | `admin.sales.index` | `sale.view` |
| Sale Returns | `admin.sale_returns.index` | `sale_return.view` |
| Installment Plans | `admin.installment_plans.index` | `installment.view` |
| Repair Orders | `admin.repair_orders.index` | `repair.view` |
| Custom Orders | `admin.custom_orders.index` | `custom_order.view` |
| Expense Categories | `admin.expense_categories.index` | `expense.view` *(shared)* |
| Expenses | `admin.expenses.index` | `expense.view` |
| Cash Accounts | `admin.cash_accounts.index` | `cash_account.view` |
| Cash Transactions | `admin.cash_transactions.index` | `cash_account.view` *(shared)* |
| Notifications | `admin.notifications.index` | `notification.view` |
| Settings | `admin.settings.index` | `setting.view` |
| Activity Logs | `admin.activity_logs.index` | `activity_log.view` |
| Login Histories | `admin.login_histories.index` | `activity_log.view` *(shared)* |

## ៥.៤ បង្កើត Role ថ្មី

ឧទាហរណ៍ — សិទ្ធិ "View-only Auditor":

1. Login as super admin
2. Roles → **Create**
3. បំពេញ:
   - Slug: `auditor_viewer`
   - Name: `Auditor (View-only)`
   - Status: active
4. Permissions → ភ្ជាប់ permissions ដែលចង់បាន
   (ដោយប្រើតារាង pivot `permission_role` — UI ប្រើ Tom Select multi-select)

## ៥.៥ ផ្ដល់ Role ដល់ User

1. Users → **Edit** user
2. Roles → ជ្រើស role ដែលចង់បាន (multi-select)
3. Save → `role_user` ត្រូវបាន sync

> `User::permissionSlugs()` ត្រូវបាន cache per-instance ដូច្នេះការ check មិនបន្តគ្រែ DB ច្រើនទេ។

---

<a id="chap-6"></a>

> **ជំពូកទី ៦ — បញ្ជីម៉ូឌុលទាំងអស់ (All Modules)**

---

## ៦.១ Dashboard

**URL**: `/admin` (named `admin.dashboard`)
**Controller**: `App\Http\Controllers\Admin\DashboardController@index`

បង្ហាញកាត (cards) សង្ខេប៖
- ចំនួនសាខា (Branches count)
- ចំនួនផលិតផល (Products count)
- ចំនួន inventory items ដែលមាន `stock_status = available`
- ចំនួនអតិថិជន
- ចំនួនការលក់នៅថ្ងៃនេះ (`whereDate('sale_date', today())`)
- សរុបចំនួនទឹកប្រាក់លក់ថ្ងៃនេះ

បន្ថែម — តារាង **Recent Sales** (10 ការលក់ចុងក្រោយ ជាមួយ customer + branch)

> **ចំណាំ**: Dashboard **មិន** filter តាមសាខាដែលជ្រើសរើសទេ ដោយសារ DashboardController មិនបានយក
> session `current_branch_id` ទេ។ (បើចង់ filter សូម extend controller — មើល <a href="#chap-11">ជំពូក ១១</a>។)

## ៦.២ Organization

| Module | URL | Permission | Description |
|---|---|---|---|
| Companies | `/admin/companies` | `company.view` | កំណត់ក្រុមហ៊ុន — code, currency, logo, tax_no |
| Branches | `/admin/branches` | `branch.view` | សាខា — manager_id, is_main, status |
| Warehouses | `/admin/warehouses` | `warehouse.view` | ឃ្លាំងតាមសាខា — type: safe / display / storage / repair |

## ៦.៣ Users & Roles

| Module | URL | Permission | Notes |
|---|---|---|---|
| Users | `/admin/users` | `user.view` | user_type + roles |
| Roles | `/admin/roles` | `role.view` | Role + permissions |
| Permissions | `/admin/permissions` | `role.view` | View raw permission catalog |

## ៦.៤ Contacts

| Module | URL | Permission |
|---|---|---|
| Customers | `/admin/customers` | `customer.view` |
| Suppliers | `/admin/suppliers` | `supplier.view` |
| Goldsmiths | `/admin/goldsmiths` | `goldsmith.view` |

## ៦.៥ Master Data

| Module | URL | Permission |
|---|---|---|
| Categories | `/admin/categories` | `category.view` |
| Metal Types | `/admin/metal_types` | `metal_type.view` |
| Purities | `/admin/purities` | `purity.view` |
| Gemstones | `/admin/gemstones` | `gemstone.view` |
| Products | `/admin/products` | `product.view` |

## ៦.៦ Inventory & Stock

| Module | URL | Permission |
|---|---|---|
| Inventory Items | `/admin/inventory` | `inventory.view` |
| Stock Movements | `/admin/stock_movements` | `stock_movement.view` |
| Stock Adjustments | `/admin/stock_adjustments` | `stock_adjustment.view` |
| Stock Transfers | `/admin/stock_transfers` | `stock_transfer.view` |
| Gold Rates | `/admin/gold_rates` | `gold_rate.view` |

## ៦.៧ Purchases & Sales

| Module | URL | Permission |
|---|---|---|
| Purchases | `/admin/purchases` | `purchase.view` |
| Sales | `/admin/sales` | `sale.view` |
| Sale Returns | `/admin/sale_returns` | `sale_return.view` |

## ៦.៨ Services

| Module | URL | Permission |
|---|---|---|
| Installment Plans | `/admin/installment_plans` | `installment.view` |
| Repair Orders | `/admin/repair_orders` | `repair.view` |
| Custom Orders | `/admin/custom_orders` | `custom_order.view` |

## ៦.៩ Accounting

| Module | URL | Permission |
|---|---|---|
| Expense Categories | `/admin/expense_categories` | `expense.view` |
| Expenses | `/admin/expenses` | `expense.view` |
| Cash Accounts | `/admin/cash_accounts` | `cash_account.view` |
| Cash Transactions | `/admin/cash_transactions` | `cash_account.view` |

## ៦.១០ System

| Module | URL | Permission |
|---|---|---|
| Notifications | `/admin/notifications` | `notification.view` |
| Settings | `/admin/settings` | `setting.view` |
| Activity Logs | `/admin/activity_logs` | `activity_log.view` |
| Login Histories | `/admin/login_histories` | `activity_log.view` |

---

<a id="chap-7"></a>

> **ជំពូកទី ៧ — ការប្រើប្រាស់ប្រចាំថ្ងៃ (Daily Workflow)**

---

## ៧.១ Login និងជ្រើស Branch

1. ចូលទៅ `/login` → បំពេញ email + password
2. ប្រសិនបើ `users.status != 'active'` login នឹងត្រូវ refuse (មើល `LoginController::store`)
3. `LoginHistory` ត្រូវបានបង្កើត — success ឬ failed
4. បន្ទាប់ login → redirect ទៅ `/admin` (Dashboard)
5. លើ header — **Branch Switcher** dropdown → ជ្រើស branch ដែលចង់ធ្វើការ
6. **Language Switcher** (En / KM) — ប្ដូរបានដោយមិនបាច់ refresh

## ៧.២ Workflow: បន្ថែម Master Data ដំបូងបង្អស់

មុនពេលអ្នកអាចបង្កើតផលិតផល និងលក់ បាន អ្នកត្រូវដាក់ master data ដូចជា:

```
1. Companies → បង្កើតក្រុមហ៊ុនរបស់អ្នក (បើមិនទាន់មាន)
2. Branches  → បន្ថែមសាខា (ឆ្នាំ is_main = true សម្រាប់សាខាមេ)
3. Warehouses → បន្ថែមឃ្លាំងក្នុងសាខា (safe / display / storage / repair)
4. Metal Types → Gold, Silver, Platinum
5. Purities   → 24K, 22K, 18K (ភ្ជាប់ទៅ Metal Type)
6. Categories → Ring, Necklace, Bracelet, ...
7. Gemstones  → Diamond, Ruby, Sapphire (បើមាន)
8. Products   → គ្រឿងអលង្ការ catalog (product_code, design_code, ...)
9. Gold Rates → តម្លៃមាសប្រចាំថ្ងៃ
```

`DemoDataSeeder` បានដាក់ data ខ្លះៗរួចហើយ — ប្រើជា reference។

## ៧.៣ Workflow: Purchase (ការទិញពីផ្គត់ផ្គង់)

```
Suppliers → Create supplier
    │
    ▼
Purchases → Create
    ├─ ជ្រើស supplier
    ├─ ជ្រើស branch + warehouse គោលដៅ
    ├─ បន្ថែម purchase items (product, weights, cost, making/stone charge)
    ├─ Status: draft → received
    └─ បន្ទាប់ received → InventoryItem ត្រូវបង្កើត ហើយ stock_movements ត្រូវកត់ត្រា
    │
    └─ Purchase Payments → ទូទាត់ (cash / bank / aba / wing / cheque)
        └─ payment_status ត្រូវ update ស្វ័យប្រវត្តិ (unpaid / partial / paid)
```

## ៧.៤ Workflow: Sale (POS)

```
Customers → Create customer (ឬប្រើ "walk_in" type)
    │
    ▼
Sales → Create
    ├─ ជ្រើស customer (ឬ blank for walk-in)
    ├─ ជ្រើស branch (default = current branch session)
    ├─ បន្ថែម sale items (scan barcode / serial → inventory_items)
    │   └─ gold_rate ត្រូវ snapshot ពី Gold Rates ថ្ងៃនេះ
    ├─ Subtotal + making_charge_total + stone_charge_total - discount + tax = grand_total
    ├─ Sale type: retail / wholesale / credit / exchange
    ├─ Sale status: completed / held / cancelled
    │
    └─ Sale Payments → ទូទាត់ (cash / bank / aba / wing / card / cheque)
        ├─ method, amount, reference_no
        └─ payment_status auto: unpaid / partial / paid
            └─ change_amount នឹង computed
```

**Side-effects on sale (completed)**:
- `inventory_items.stock_status` → `sold`
- `stock_movements` record បង្កើតថ្មី (movement_type = `sale`)
- `cash_transactions` record បង្កើតថ្មី (type = `in`, source_type = `App\Models\Sale`)
- `price_calculation_logs` ត្រូវកត់ត្រា (audit)

## ៧.៥ Workflow: Sale Return / Exchange

```
Sale Returns → Create
    ├─ ជ្រើស sale ដើម
    ├─ ជ្រើស items ដែលអតិថិជនត្រូវការប្រគល់
    ├─ ត្រាហេតុផល (defect / changed_mind / size_issue / exchange)
    │
    └─ ក្រោយ approved:
        ├─ inventory_items.stock_status → available (ត្រឡប់ស្តុក)
        └─ cash_transactions: type=out (សងសាច់ប្រាក់ត្រឡប់)
```

## ៧.៦ Workflow: Installment Plan

```
Installment Plans → Create
    ├─ ជ្រើស customer + (optional) link ទៅ sale
    ├─ total_amount, down_payment, remaining_amount
    ├─ number_of_installments + start_date
    │
    └─ Installment Schedules ត្រូវ auto-generate (1, 2, 3, ...)
        ├─ due_date គណនាតាមខែ
        └─ status: unpaid (default)
```

ការទូទាត់ប្រចាំខែ — update `installment_schedules.amount_paid` + `paid_date` + `status`។
ពេលគ្រប់ schedule → `installment_plans.status = completed`។

## ៧.៧ Workflow: Repair Order

```
Repair Orders → Create
    ├─ ជ្រើស customer + goldsmith
    ├─ item_description (មាស ១ ដុំ ខូច clasp ...)
    ├─ estimated_cost, received_date, expected_return_date
    │
    └─ repair_status flow:
        received → in_progress → completed → delivered
                                ↘ cancelled (anytime)
```

ការទូទាត់: `repair_payments` (cash / bank / aba / wing)។
ពេល delivered → `cash_transactions` ត្រូវ record (in)។

## ៧.៨ Workflow: Custom Order

ឧទាហរណ៍ — អតិថិជនបញ្ជាសង្វៀន (chain) ផ្ទាល់ខ្លួន:

```
Custom Orders → Create
    ├─ customer + (optional) goldsmith
    ├─ Specifications + sketch (custom_order_attachments)
    ├─ estimated_cost, deposit
    │
    └─ payments via custom_order_payments
```

## ៧.៩ Workflow: Stock Transfer (រវាងសាខា)

```
Stock Transfers → Create
    ├─ from_warehouse + to_warehouse (across branches OK)
    ├─ បន្ថែម items (serial / barcode)
    ├─ Status: draft → sent → received
    │
    └─ Side-effects:
        ├─ sent: inventory_items.stock_status → in_transit
        └─ received: stock_status → available + warehouse_id updated
            └─ stock_movements: type = transfer_in / transfer_out
```

## ៧.១០ Workflow: Stock Adjustment

ប្រើពេលរកឃើញកំហុស (បាត់, broken, recount):

```
Stock Adjustments → Create
    ├─ adjustment_type (loss / found / damage / recount)
    ├─ បន្ថែមធាតុ (inventory_item + delta + reason)
    └─ ក្រោយ approved:
        └─ inventory_items.stock_status updated
            (lost = lost, found = available, damage = inactive ...)
```

## ៧.១១ Workflow: Daily Cashflow

```
Morning:
    Cash Accounts → ពិនិត្យ opening balance របស់ register
    Gold Rates → update តម្លៃមាសប្រចាំថ្ងៃ

During the day:
    Sales (POS)        → cash_transactions: in
    Repair payments    → cash_transactions: in
    Custom Order pay   → cash_transactions: in
    Expenses           → cash_transactions: out
    Sale returns       → cash_transactions: out

End of day:
    Cash Transactions → reconciliation
    Activity Logs     → ពិនិត្យសកម្មភាពមិនធម្មតា
    Login Histories   → ពិនិត្យ login attempts ជោគជ័យ / បរាជ័យ
```

---

<a id="chap-8"></a>

> **ជំពូកទី ៨ — ការគ្រប់គ្រងប្រព័ន្ធ (System Administration)**

---

## ៨.១ ប្ដូរ Branding

### App Name

```env
# .env
APP_NAME="Royal Jewelry Co."
```

ប្រើ `{{ config('app.name') }}` ក្នុង Blade (មាននៅ sidebar header)។

### Company-level Branding

Companies → Edit → បំពេញ:
- **Logo** — path ទៅ image
- **Tax No.** — សម្រាប់ invoices
- **Currency** — ត្រូវផ្គូផ្គងជាមួយ Gold Rate currency

## ៨.២ ប្ដូរភាសា Default

```env
APP_LOCALE=km            # km = Khmer, en = English
APP_FALLBACK_LOCALE=en
```

User នីមួយៗអាចប្ដូរបានដោយ Language Switcher (cookie 1 year)។

## ៨.៣ បន្ថែម Permission ថ្មី

**ជម្រើស A** — បន្ថែមទៅ `PermissionSeeder` + re-seed:

```php
// database/seeders/PermissionSeeder.php
$modules = [
    // ... existing ...
    'my_new_module',
];
```

```bash
php artisan db:seed --class=PermissionSeeder
```

**ជម្រើស B** — បន្ថែមផ្ទាល់តាមរយៈ UI (Permissions module)។

## ៨.៤ បន្ថែម Role ថ្មី

Roles → **Create** → បំពេញ slug + name + ភ្ជាប់ permissions ដែលត្រូវការ។

## ៨.៥ Settings Module

**URL**: `/admin/settings`
**Permission**: `setting.view`

Backed by `system_settings` table — key/value/type/group_name per company/branch។
ឧទាហរណ៍ keys ដែលអាចមាន:
- `default_gold_rate_currency` = `USD`
- `receipt_header` = `... HTML ...`
- `enable_telegram_notifications` = `true`

## ៨.៦ Activity Logs

**URL**: `/admin/activity_logs`
**Permission**: `activity_log.view`

ប្រព័ន្ធ log មាន:
- `module`, `action` (create / update / delete)
- `old_data` + `new_data` (JSON snapshots)
- IP, user agent

> **ចំណាំ**: សកម្មភាពទាំងនេះត្រូវកត់ត្រាដោយ application code (មិនមាន observer global ទេ —
> អ្នកត្រូវ `ActivityLog::create([...])` ផ្ទាល់ក្នុង component / service classes)។

---

<a id="chap-9"></a>

> **ជំពូកទី ៩ — ការដោះស្រាយបញ្ហា (Troubleshooting)**

---

## ៩.១ Artisan Commands សំខាន់ៗ

```bash
# Cache
php artisan cache:clear         # cache app
php artisan config:clear        # config
php artisan view:clear          # blade
php artisan route:clear         # routes
php artisan optimize:clear      # all of above

# Optimize (production)
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Database
php artisan migrate                       # run pending migrations
php artisan migrate:fresh --seed          # drop + re-migrate + seed
php artisan db:seed --class=DemoDataSeeder

# Storage symlink (សម្រាប់ file uploads)
php artisan storage:link

# Logs (real-time)
php artisan pail

# Queue
php artisan queue:listen
```

## ៩.២ បញ្ហាដែលជួបប្រទះញឹកញាប់

| បញ្ហា | មូលហេតុ | ដំណោះស្រាយ |
|---|---|---|
| **Permission denied (403)** | User មិនមាន permission ឬ role ត្រឹមត្រូវ | ពិនិត្យ user_type / roles / permissions; super_admin គ្មាន company_id នឹងមើលបាន |
| **គ្មាន record លេចឡើង (តារាង empty)** | CompanyScope ត្រង — user មាន `company_id` ប៉ុន្តែ record មាន `company_id` ផ្សេង | ពិនិត្យ `users.company_id` & `<model>.company_id` ឲ្យត្រូវគ្នា |
| **Branch filter ឆ្គង** | `session('current_branch_id')` មិនបានកំណត់ | ប្ដូរសាខាដោយ Branch Switcher; ឬ logout/login |
| **Khmer text មិន display** | Font មិនបាន load | ពិនិត្យ theme CSS files ក្នុង `public/assets/backend/assets/css/` |
| **SweetAlert ឬ Tom Select មិន init** | `jewelry-app.js` មិន loaded | ពិនិត្យ `scripts.blade.php` + clear browser cache |
| **Login មិនបាន ទោះបី password ត្រូវ** | `users.status` ≠ `active` | Update `users.status = 'active'` ក្នុង DB |
| **`storage:link` error** | Symlink already exists | `rm public/storage` រួច `php artisan storage:link` |
| **Vite assets មិន load នៅ prod** | `npm run build` មិនបានដំណើរការ | `npm install && npm run build` |
| **Migration fails on MySQL — index too long** | utf8mb4 index size | `Schema::defaultStringLength(191)` ក្នុង AppServiceProvider boot |
| **`flash()` undefined** | `php-flasher` package missing | `composer install` |

## ៩.៣ Backup Database

### SQLite

```bash
cp database/database.sqlite database/database_$(date +%Y%m%d).sqlite
```

### MySQL

```bash
mysqldump -u root -p jewelry_shop > backup_$(date +%Y%m%d).sql
```

### Restore

```bash
# SQLite
cp database/database_20260526.sqlite database/database.sqlite

# MySQL
mysql -u root -p jewelry_shop < backup_20260526.sql
```

---

<a id="chap-10"></a>

> **ជំពូកទី ១០ — សង្ខេប URL Routes**

---

## ១០.១ Auth Routes

| Method | URL | Name | Notes |
|---|---|---|---|
| GET | `/` | (redirect) | → `admin.dashboard` |
| GET | `/login` | `login` | guest only |
| POST | `/login` | (anonymous) | submit |
| POST | `/logout` | `logout` | auth only |
| POST | `/locale` | `locale.update` | switch en / km |

## ១០.២ Admin Routes (auth-protected)

| Method | URL | Name |
|---|---|---|
| GET | `/admin` | `admin.dashboard` |
| GET | `/admin/profile` | `admin.profile` |
| GET | `/admin/companies` | `admin.companies.index` |
| GET | `/admin/branches` | `admin.branches.index` |
| GET | `/admin/warehouses` | `admin.warehouses.index` |
| GET | `/admin/users` | `admin.users.index` |
| GET | `/admin/roles` | `admin.roles.index` |
| GET | `/admin/permissions` | `admin.permissions.index` |
| GET | `/admin/customers` | `admin.customers.index` |
| GET | `/admin/suppliers` | `admin.suppliers.index` |
| GET | `/admin/goldsmiths` | `admin.goldsmiths.index` |
| GET | `/admin/categories` | `admin.categories.index` |
| GET | `/admin/metal_types` | `admin.metal_types.index` |
| GET | `/admin/purities` | `admin.purities.index` |
| GET | `/admin/gemstones` | `admin.gemstones.index` |
| GET | `/admin/products` | `admin.products.index` |
| GET | `/admin/inventory` | `admin.inventory.index` |
| GET | `/admin/stock_movements` | `admin.stock_movements.index` |
| GET | `/admin/stock_adjustments` | `admin.stock_adjustments.index` |
| GET | `/admin/stock_transfers` | `admin.stock_transfers.index` |
| GET | `/admin/gold_rates` | `admin.gold_rates.index` |
| GET | `/admin/purchases` | `admin.purchases.index` |
| GET | `/admin/sales` | `admin.sales.index` |
| GET | `/admin/sale_returns` | `admin.sale_returns.index` |
| GET | `/admin/installment_plans` | `admin.installment_plans.index` |
| GET | `/admin/repair_orders` | `admin.repair_orders.index` |
| GET | `/admin/custom_orders` | `admin.custom_orders.index` |
| GET | `/admin/expense_categories` | `admin.expense_categories.index` |
| GET | `/admin/expenses` | `admin.expenses.index` |
| GET | `/admin/cash_accounts` | `admin.cash_accounts.index` |
| GET | `/admin/cash_transactions` | `admin.cash_transactions.index` |
| GET | `/admin/notifications` | `admin.notifications.index` |
| GET | `/admin/settings` | `admin.settings.index` |
| GET | `/admin/activity_logs` | `admin.activity_logs.index` |
| GET | `/admin/login_histories` | `admin.login_histories.index` |

## ១០.៣ Health Endpoint

| GET | `/up` | Laravel default — returns 200 if app boots successfully |

---

<a id="chap-11"></a>

> **ជំពូកទី ១១ — Developer Guide (បន្ថែម Module ថ្មី)**

---

## ១១.១ បន្ថែម Module ថ្មីពេញលេញ — ឧទាហរណ៍ "Discount Coupons"

### ១. Migration

```php
Schema::create('discount_coupons', function (Blueprint $table) {
    $table->id();
    $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
    $table->string('code')->unique();
    $table->string('name');
    $table->decimal('discount_percent', 5, 2)->default(0);
    $table->date('valid_until')->nullable();
    $table->enum('status', ['active','inactive'])->default('active');
    $table->timestamps();
    $table->softDeletes();
});
```

### ២. Model — `app/Models/DiscountCoupon.php`

```php
namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscountCoupon extends Model
{
    use BelongsToCompany, SoftDeletes;

    protected $fillable = [
        'company_id','code','name','discount_percent','valid_until','status'
    ];

    protected $casts = ['valid_until' => 'date'];
}
```

### ៣. Permissions — `PermissionSeeder`

```php
$modules = [
    // ... existing ...
    'discount_coupon',     // ← add
];
```

រួចហើយ run:

```bash
php artisan db:seed --class=PermissionSeeder
```

### ៤. Livewire Component — `app/Livewire/Admin/DiscountCoupons/Index.php`

```php
namespace App\Livewire\Admin\DiscountCoupons;

use App\Livewire\Admin\Base\CrudComponent;
use App\Models\DiscountCoupon;

class Index extends CrudComponent
{
    protected function modelClass(): string { return DiscountCoupon::class; }
    protected function permissionPrefix(): string { return 'discount_coupon'; }
    protected function searchableFields(): array { return ['code', 'name']; }

    protected function columns(): array
    {
        return [
            ['name' => 'id', 'label' => '#', 'type' => 'id'],
            ['name' => 'code', 'label' => __('admin.code')],
            ['name' => 'name', 'label' => __('admin.name')],
            ['name' => 'discount_percent', 'label' => '%'],
            ['name' => 'valid_until', 'label' => 'Valid Until', 'type' => 'date'],
            ['name' => 'status', 'label' => __('admin.status'), 'type' => 'badge',
                'map' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')],
                'classes' => ['active' => 'bg-success', 'inactive' => 'bg-secondary']],
        ];
    }

    protected function formFields(): array
    {
        return [
            ['name' => 'code', 'label' => __('admin.code'), 'required' => true],
            ['name' => 'name', 'label' => __('admin.name'), 'required' => true],
            ['name' => 'discount_percent', 'label' => 'Discount %',
                'type' => 'number', 'default' => 0],
            ['name' => 'valid_until', 'label' => 'Valid Until', 'type' => 'date'],
            ['name' => 'status', 'label' => __('admin.status'),
                'type' => 'select', 'default' => 'active',
                'options' => ['active' => __('admin.active'), 'inactive' => __('admin.inactive')]],
        ];
    }

    protected function validationRules(): array
    {
        return [
            'form.code' => 'required|string|max:50',
            'form.name' => 'required|string|max:255',
            'form.discount_percent' => 'nullable|numeric|min:0|max:100',
            'form.valid_until' => 'nullable|date',
            'form.status' => 'required|in:active,inactive',
        ];
    }
}
```

### ៥. Route — `routes/web.php`

```php
$resources = [
    // ... existing ...
    ['discount_coupons', \App\Livewire\Admin\DiscountCoupons\Index::class, 'discount_coupon.view'],
];
```

### ៦. Sidebar Link — `resources/views/admin/layouts/admin_partials/left_sidebar.blade.php`

```blade
@can('discount_coupon.view')
<li class="{{ request()->routeIs('admin.discount_coupons.*') ? 'mm-active' : '' }}">
    <a href="{{ route('admin.discount_coupons.index') }}">
        <div class="parent-icon"><i class="bi bi-tag"></i></div>
        <div class="menu-title">{{ __('admin.discount_coupons') }}</div>
    </a>
</li>
@endcan
```

### ៧. Translations — `lang/en/admin.php` + `lang/km/admin.php`

```php
// en
'discount_coupons' => 'Discount Coupons',
'discount_coupon'  => 'Discount Coupon',
// km
'discount_coupons' => 'កូដបញ្ចុះតម្លៃ',
'discount_coupon'  => 'កូដបញ្ចុះតម្លៃ',
```

### ៨. Assign to a Role (optional)

ប្រសិនបើអ្នកចង់ឲ្យ `admin` role មាន `discount_coupon.*`: `RoleSeeder` ផ្ដល់ `*` ទៅ admin រួចហើយ
ដូច្នេះ re-seed `RoleSeeder` បន្ទាប់ពី re-seed `PermissionSeeder` គឺគ្រប់គ្រាន់៖

```bash
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=RoleSeeder
```

### ៩. ពិនិត្យ

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

ចូលទៅ `/admin/discount_coupons` → តារាងគួរបង្ហាញ + buttons "Create" / "Edit" / "Delete"
+ search + pagination ដោយឥតមាន code បន្ថែម។

## ១១.២ Security Best Practices

- **CSRF**: ការពារដោយ Laravel ស្វ័យប្រវត្តិ (`@csrf` blade directive in forms)
- **Permissions on every route**: គ្រប់ admin routes មាន `permission:` middleware
- **Soft Deletes**: គ្រប់ models សំខាន់ៗ (Sale, Purchase, InventoryItem, ...) ប្រើ `SoftDeletes`
- **Activity Logs**: ឥរិយាបថ create / update / delete អាច log បាន
- **Login Histories**: រាល់ login attempt — success / failed
- **Multi-tenancy**: `CompanyScope` ការពារ data leak រវាងក្រុមហ៊ុន

## ១១.៣ Testing

```bash
composer test
# = php artisan config:clear && php artisan test
```

មាន test ឯកសារពីរ:
- `tests/Feature/AdminAuditTest.php` — feature test
- `tests/Feature/ExampleTest.php` + `tests/Unit/ExampleTest.php` — default Laravel

ហើយ PHPUnit configured ក្នុង `phpunit.xml`។

## ១១.៤ Code Style

- Laravel Pint (PSR-12) — `composer require --dev laravel/pint`:

  ```bash
  ./vendor/bin/pint
  ```

---

<a id="chap-12"></a>

> **ជំពូកទី ១២ — Quick-Start Checklist**

---

```
[ ] git clone https://github.com/samnangim79-blip/jewelry-shop-v2.git
[ ] cd jewelry-shop-v2
[ ] composer install
[ ] cp .env.example .env
[ ] php artisan key:generate
[ ] touch database/database.sqlite   (សម្រាប់ SQLite)
[ ] php artisan migrate:fresh --seed
[ ] npm install                       (បើចង់ build Vite)
[ ] npm run build                     (បើ production)
[ ] php artisan storage:link          (បើនឹង upload files)
[ ] php artisan serve
[ ] បើក http://localhost:8000
[ ] Login: admin@example.com / password
[ ] ជ្រើស Branch ពី header dropdown
[ ] ប្ដូរភាសា En ↔ KM ពី header
[ ] ត្រួតពិនិត្យ Dashboard
[ ] បន្ថែម master data: Metal Types → Purities → Categories → Gemstones → Products
[ ] បន្ថែម Customers + Suppliers
[ ] ធ្វើ Sale សាកល្បង → check Cash Transaction + Activity Log
[ ] ត្រួតពិនិត្យ Sales report នៅ Dashboard
[ ] Ready to go! 🎉
```

---

## ឯកសារយោង (References)

- **Laravel 12 Docs**: https://laravel.com/docs/12.x
- **Livewire 4 Docs**: https://livewire.laravel.com/docs
- **Bootstrap 5 Docs**: https://getbootstrap.com/docs/5.3/
- **Flatpickr**: https://flatpickr.js.org/
- **Tom Select**: https://tom-select.js.org/
- **SweetAlert2**: https://sweetalert2.github.io/
- **PHPFlasher**: https://php-flasher.io/

---

## Notes for the Reviewer / Trainer

ឯកសារនេះត្រូវបាន **audit ពេញលេញ** ប្រឆាំងនឹង source code ផ្ទាល់ (branch `main`,
commit ត្រូវ verify ដោយ `git log -1`)។ Source-of-truth files ដែលត្រូវបានពិនិត្យ:

- `routes/web.php` (32 admin routes + auth + locale)
- `bootstrap/app.php` (middleware aliases: `permission`, `role`, `SetLocale`)
- `app/Providers/AppServiceProvider.php` (`Gate::before`, Blade directives, paginator)
- `app/Http/Middleware/{SetLocale,CheckPermission,CheckRole}.php`
- `app/Scopes/CompanyScope.php` + `app/Models/Concerns/BelongsToCompany.php`
- `app/Livewire/Admin/Base/CrudComponent.php` + `ReadOnlyComponent.php`
- `app/Livewire/Admin/{BranchSwitcher,LanguageSwitcher}.php`
- `app/Http/Controllers/Admin/DashboardController.php`
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Controllers/LocaleController.php`
- `database/migrations/2026_05_18_000000_create_jewelry_shop_management_system_tables.php` (49 tables)
- `database/seeders/{Database,Permission,Role,DemoData}Seeder.php`
- `lang/{en,km}/admin.php`
- `resources/views/admin/layouts/**`
- `composer.json`, `package.json`, `.env.example`

ប្រសិនបើអ្នក​បន្ថែម module ថ្មី ឬ rename route សូម update ឯកសារនេះស្របគ្នាដែរ — អនុលោម​ឲ្យ​
ការ​បណ្ដុះបណ្ដាល​នៅ​ស្រប​នឹង​កូដ​ផ្ទាល់​ជានិច្ច។
