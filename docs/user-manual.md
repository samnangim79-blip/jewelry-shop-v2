# Jewelry Shop Management System — User Manual
# ប្រព័ន្ធគ្រប់គ្រងហាងគ្រឿងអលង្ការ — សៀវភៅណែនាំការប្រើប្រាស់

> **Audience / អ្នកអានគោល:** Shop owners and branch managers. The manual walks the system from initial setup through daily operations and end-of-period checks.
>
> ម្ចាស់ហាង និងអ្នកគ្រប់គ្រងសាខា។ សៀវភៅនេះណែនាំពីការដំឡើងដំបូង រហូតដល់ប្រតិបត្តិការប្រចាំថ្ងៃ និងការត្រួតពិនិត្យចុងគ្រា។
>
> **Version:** matches commit `c93934b` on `main` (after PR #3).
> **System URL:** `http://127.0.0.1:8000/admin` (replace with your production domain).
> **Bundled demo logins:**
> - `admin@example.com` / `password` — Super Admin
> - `cashier@example.com` / `password` — Cashier
>
> **Important — change both passwords before going live.**
> សំខាន់ — សូមផ្លាស់ប្ដូរពាក្យសម្ងាត់ទាំងពីរមុនពេលប្រើនៅផលិតផលជាក់ស្តែង។

---

## Table of Contents / មាតិកា

1. [System Overview / ទិដ្ឋភាពទូទៅនៃប្រព័ន្ធ](#1-system-overview)
2. [First-Time Login & Dashboard / ការចូលប្រើលើកដំបូង និងផ្ទាំងគ្រប់គ្រង](#2-first-time-login--dashboard)
3. [Navigation, Language Switching & Branch Switching / ការរុករក ការប្ដូរភាសា និងការប្ដូរសាខា](#3-navigation-language-switching--branch-switching)
4. [The Standard CRUD Page / ទម្រង់ទំព័រ CRUD ស្តង់ដារ](#4-the-standard-crud-page)
5. [Organization Setup / ការដំឡើងស្ថាប័ន](#5-organization-setup)
6. [Users, Roles & Permissions / អ្នកប្រើ តួនាទី និងសិទ្ធិ](#6-users-roles--permissions)
7. [Master Data / ទិន្នន័យសំខាន់](#7-master-data)
8. [Contacts / ទំនាក់ទំនង](#8-contacts)
9. [Products & Gold Rates / ផលិតផល និងតម្លៃមាស](#9-products--gold-rates)
10. [Inventory Operations / ប្រតិបត្តិការស្តុក](#10-inventory-operations)
11. [Purchases / ការទិញពីអ្នកផ្គត់ផ្គង់](#11-purchases)
12. [Sales & Sale Returns / ការលក់ និងការប្រគល់ត្រឡប់](#12-sales--sale-returns)
13. [Services: Installments, Repairs, Custom Orders / សេវាកម្ម](#13-services)
14. [Accounting: Expenses & Cash / គណនេយ្យ](#14-accounting)
15. [System: Notifications, Settings, Activity Logs, Login History / ប្រព័ន្ធ](#15-system)
16. [Owner's Checklist (Daily / Weekly / Monthly) / បញ្ជីផ្ទៀងផ្ទាត់របស់ម្ចាស់ហាង](#16-owners-checklist)
17. [Best Practices, Troubleshooting & FAQ / ការអនុវត្តល្អ ការដោះស្រាយបញ្ហា និងសំណួរ](#17-best-practices-troubleshooting--faq)
18. [Appendix A — Sidebar Map / បន្ថែម-ក ផែនទីម៉ឺនុយ](#appendix-a--sidebar-map)
19. [Appendix B — Permission Slug Reference / បន្ថែម-ខ បញ្ជីសិទ្ធិ](#appendix-b--permission-slug-reference)

---

## 1. System Overview
## ១. ទិដ្ឋភាពទូទៅនៃប្រព័ន្ធ

**EN.** The Jewelry Shop Management System is a multi-company, multi-branch web application for retail jewelry businesses. It tracks gold, silver and platinum stock by purity, manages gemstones and jewelry products, runs daily sales and purchases, supports installments / repairs / custom orders, records expenses, and logs every change for audit. All pages are bilingual (English / ខ្មែរ) and can be switched live without refreshing the page.

**ខ្មែរ.** ប្រព័ន្ធគ្រប់គ្រងហាងគ្រឿងអលង្ការ គឺជាកម្មវិធីបណ្ដាញសម្រាប់អាជីវកម្មគ្រឿងអលង្ការ ដែលអាចប្រើជាមួយក្រុមហ៊ុនច្រើន និងសាខាច្រើន។ វាតាមដានស្តុកមាស ប្រាក់ និងប្ល៉ាទីនតាមភាគរយ គ្រប់គ្រងត្បូង និងផលិតផល ដំណើរការការទិញ-លក់ប្រចាំថ្ងៃ គាំទ្រការបង់រំលោះ ការជួសជុល ការបញ្ជាទិញពិសេស កត់ត្រាចំណាយ និងកត់ត្រាគ្រប់ការផ្លាស់ប្ដូរសម្រាប់ការត្រួតពិនិត្យ។ ទំព័រទាំងអស់មានពីរភាសា (English / ខ្មែរ) ហើយអាចប្ដូរបានភ្លាមៗដោយមិនបាច់ផ្ទុកទំព័រឡើងវិញ។

**Core building blocks / ផ្នែកសំខាន់របស់ប្រព័ន្ធ**

| Concept (EN) | គំនិត (ខ្មែរ) | What it means / អត្ថន័យ |
|---|---|---|
| **Company** | ក្រុមហ៊ុន | The top-level legal entity. Each user belongs to one company. All data is scoped to the user's company. |
| **Branch** | សាខា | A physical shop location under a company. Sales, purchases, expenses are recorded per branch. |
| **Warehouse** | ឃ្លាំង | A storage location inside a branch — typically a *Safe* and a *Display Case*. |
| **Role + Permission** | តួនាទី + សិទ្ធិ | Manual RBAC. Each role bundles permissions (e.g. `sale.view`, `sale.create`). Users get one or more roles. |
| **User Type** | ប្រភេទអ្នកប្រើ | Coarse category — `super_admin`, `admin`, `manager`, `cashier`, `stock`, `accountant`, `goldsmith`, `auditor`. |
| **Inventory Item** | ទំនិញក្នុងស្តុក | A physical piece of jewelry with a serial number, current branch/warehouse, and stock status. |
| **Activity Log** | កំណត់ហេតុសកម្មភាព | Audit trail of who changed what and when. |

**Recommended setup order / លំដាប់ដំឡើងដែលត្រូវធ្វើ**

1. Company → 2. Branches → 3. Warehouses → 4. Users / Roles → 5. Master Data (Categories, Metal Types, Purities, Gemstones, Goldsmiths, Expense Categories) → 6. Contacts (Customers, Suppliers) → 7. Products → 8. Gold Rates → 9. Opening Inventory (via Stock Adjustment) → 10. Start daily operations (Purchases, Sales, Expenses).

ដំឡើងតាមលំដាប់ខាងលើ ដើម្បីកុំឲ្យអ្នកជួបបញ្ហាដែលត្រូវការទិន្នន័យពីផ្នែកមួយផ្សេងទៀតនៅពេលបញ្ចូល។

---

## 2. First-Time Login & Dashboard
## ២. ការចូលប្រើលើកដំបូង និងផ្ទាំងគ្រប់គ្រង

### 2.1 Open the login page / បើកទំព័រចូលប្រើ

**EN.** Visit `http://<your-domain>/login`. The login card is bilingual — use the small **EN / KH** dropdown inside the card to switch language *before* logging in. Your choice is remembered in a cookie called `app_locale`.

**ខ្មែរ.** សូមចូលទៅកាន់ `http://<your-domain>/login`។ ផ្ទាំងចូលអាចបង្ហាញជាពីរភាសា — សូមប្រើបន្ទាត់ជ្រើសរើស **EN / KH** តូចនៅខាងលើនៃផ្ទាំង ដើម្បីប្ដូរភាសា *មុនពេលចូលប្រើ*។ ជម្រើសនេះត្រូវបានរក្សាទុកក្នុង cookie ឈ្មោះ `app_locale`។

| English | ខ្មែរ |
|:---:|:---:|
| ![Login screen in English](img/en-00-login.png) | ![Login screen in Khmer](img/km-00-login.png) |

### 2.2 Sign in / ចូលគណនី

**EN.** Enter your email and password, optionally tick **Remember me**, and click **Sign in**. The seeded super-admin login is `admin@example.com` / `password`. **On a fresh install you must change this password before opening the shop** — see chapter 6 (Users).

**ខ្មែរ.** សូមបញ្ចូលអ៊ីមែល និងពាក្យសម្ងាត់ ហើយចុច **ចូលគណនី**។ គណនី super-admin ដែលផ្ដល់ជាមួយប្រព័ន្ធគឺ `admin@example.com` / `password`។ **សម្រាប់ការដំឡើងថ្មី សូមផ្លាស់ប្ដូរពាក្យសម្ងាត់នេះមុនពេលបើកដំណើរការហាង** — សូមមើលជំពូកទី 6 (អ្នកប្រើ)។

> **Security note / កំណត់សម្គាល់សុវត្ថិភាព:** every login attempt — success or failure — is recorded in the **Login Histories** module (chapter 15). Failed attempts do not auto-lock the account but are visible to admins.

### 2.3 The dashboard / ផ្ទាំងគ្រប់គ្រង

**EN.** After login you land on the dashboard. It shows six counters and a recent-sales table:

| Card | What it counts |
|---|---|
| **Branches** | Total branches in your company (active + inactive). |
| **Products** | Distinct jewelry product designs (not individual pieces). |
| **Inventory Items** | Pieces currently in stock with status `available`. |
| **Customers** | Total customers in your company. |
| **Sales (today)** | Number of sale invoices created with today's date. |
| **Amount** | Sum of `grand_total` of today's sales, in your company currency. |

Below the cards is a list of the **10 most recent sales** across all branches, with sale number, date, branch, customer name, and amount. The dashboard refreshes whenever you return to it; it does not auto-poll.

**ខ្មែរ.** បន្ទាប់ពីចូលគណនី អ្នកនឹងឃើញផ្ទាំងគ្រប់គ្រង។ វាបង្ហាញកាត 6 និងតារាងការលក់ថ្មីៗ៖

| កាត | តម្លៃដែលបង្ហាញ |
|---|---|
| **សាខា** | ចំនួនសាខាសរុបក្នុងក្រុមហ៊ុនរបស់អ្នក។ |
| **ផលិតផល** | ចំនួនប្រភេទផលិតផល (មិនមែនចំនួនបំណែក)។ |
| **ទំនិញក្នុងស្តុក** | ចំនួនបំណែកដែលនៅក្នុងស្តុក (ស្ថានភាព `available`)។ |
| **អតិថិជន** | ចំនួនអតិថិជនសរុប។ |
| **បញ្ជីការលក់ (ថ្ងៃនេះ)** | ចំនួនវិក្កយបត្រលក់នៃថ្ងៃនេះ។ |
| **ចំនួនទឹកប្រាក់** | ផលបូកនៃ `grand_total` នៃការលក់ថ្ងៃនេះ។ |

| English | ខ្មែរ |
|:---:|:---:|
| ![Dashboard EN](img/en-01-dashboard.png) | ![Dashboard KM](img/km-01-dashboard.png) |

---

## 3. Navigation, Language Switching & Branch Switching
## ៣. ការរុករក ការប្ដូរភាសា និងការប្ដូរសាខា

### 3.1 The top bar / របារខាងលើ

**EN.** From left to right the top bar contains:

1. **Sidebar toggle** — hamburger icon at the top-left collapses or expands the sidebar.
2. **Quick shortcuts** — Dashboard, Sales, Purchases.
3. **Global search box** — placeholder only in this release; live results are not yet wired.
4. **Language switcher** — current locale chip (`EN` or `KM`).
5. **Branch switcher** — current branch name.
6. **Notification bell** — opens the Notifications list.
7. **User menu** — name + avatar; click to open profile and logout.

**ខ្មែរ.** របារខាងលើ ពីឆ្វេងទៅស្ដាំ៖

1. ប៊ូតុងបិទ/បើករបារម៉ឺនុយ (hamburger)។
2. ផ្លូវកាត់រហ័ស — ផ្ទាំងគ្រប់គ្រង ការលក់ ការទិញ។
3. ប្រអប់ស្វែងរកសរុប (មុខងារនេះត្រូវការការអភិវឌ្ឍបន្ថែម)។
4. ប៊ូតុងប្ដូរភាសា — បង្ហាញភាសាបច្ចុប្បន្ន (`EN` ឬ `KM`)។
5. ប៊ូតុងប្ដូរសាខា — បង្ហាញឈ្មោះសាខាដែលកំពុងធ្វើការ។
6. កណ្ដឹងជូនដំណឹង។
7. ម៉ឺនុយអ្នកប្រើ — ឈ្មោះ + រូបភាព ចុចដើម្បីបើកប្រវត្តិរូប និងចេញពីគណនី។

### 3.2 Switching language / ការប្ដូរភាសា

**EN.** Click the **EN / KH** chip in the top bar and pick the other language. The page re-renders in place — no full reload — and your choice is stored in a cookie (`app_locale`). The login page and admin pages share the same cookie, so switching once is enough.

**ខ្មែរ.** សូមចុចលើបន្ទាត់ **EN / KH** នៅរបារខាងលើ ហើយជ្រើសរើសភាសាដែលអ្នកចង់បាន។ ទំព័រនឹងផ្លាស់ប្ដូរភាសាភ្លាមៗ ដោយមិនបាច់ផ្ទុកទំព័រឡើងវិញ ហើយជម្រើសរបស់អ្នកត្រូវបានរក្សាទុកក្នុង cookie (`app_locale`)។ ទំព័រចូល និងទំព័រគ្រប់គ្រងប្រើ cookie ដូចគ្នា ដូច្នេះការប្ដូរម្ដងគឺគ្រប់គ្រាន់។

| English (dropdown open) | ខ្មែរ (បន្ទាត់បើក) |
|:---:|:---:|
| ![Language dropdown EN](img/en-02-language-dropdown.png) | ![Language dropdown KM](img/km-02-language-dropdown.png) |

### 3.3 Switching branch / ការប្ដូរសាខា

**EN.** The **Branch switcher** to the right of the language switcher shows which branch's data you are currently working in. Most pages (Sales, Purchases, Inventory, Stock Movements, Expenses, Cash Transactions) auto-filter by the selected branch. Click the chip to choose a different branch — the new selection is stored in your session.

> **Tip:** super admins can see data from every branch by switching one at a time. To produce a company-wide report, switch through each branch and export.

**ខ្មែរ.** ប៊ូតុង **ប្ដូរសាខា** នៅខាងស្ដាំនៃប៊ូតុងភាសា បង្ហាញថាអ្នកកំពុងធ្វើការក្នុងសាខាមួយណា។ ទំព័រភាគច្រើន (ការលក់ ការទិញ ស្តុក ការផ្លាស់ប្ដូរស្តុក ចំណាយ ប្រតិបត្តិការសាច់ប្រាក់) ច្រោះតាមសាខាដែលបានជ្រើសរើស។ ចុចលើប៊ូតុងដើម្បីជ្រើសរើសសាខាមួយផ្សេង — ការជ្រើសរើសថ្មីត្រូវបានរក្សាទុកក្នុងសម័យរបស់អ្នក (session)។

### 3.4 The sidebar / របារម៉ឺនុយ

**EN.** The left sidebar groups every page into 9 sections. The screenshots below show the sidebar with the **Users & Roles** group expanded; each line links directly to that module's page.

**ខ្មែរ.** របារម៉ឺនុយខាងឆ្វេងបែងចែកគ្រប់ទំព័រជា 9 ផ្នែក។ រូបភាពខាងក្រោមបង្ហាញរបារម៉ឺនុយដែលផ្នែក **អ្នកប្រើ និងតួនាទី** ត្រូវបានបើក។

| Sidebar EN | របារម៉ឺនុយ ខ្មែរ |
|:---:|:---:|
| ![Sidebar EN](img/en-06-users.png) | ![Sidebar KM](img/km-06-users.png) |

A complete sidebar map is in [Appendix A](#appendix-a--sidebar-map).

### 3.5 The user menu / ម៉ឺនុយអ្នកប្រើ

**EN.** Click your avatar at the top-right to open the user menu. From there you can open **My Profile** (a read-only summary of your account) or **Logout**.

**ខ្មែរ.** សូមចុចលើរូបភាពរបស់អ្នកនៅខាងលើស្ដាំ ដើម្បីបើកម៉ឺនុយអ្នកប្រើ។ ពីទីនោះ អ្នកអាចបើក **ប្រវត្តិរូបរបស់ខ្ញុំ** ឬ **ចេញពីគណនី**។

| Profile EN | Profile KM |
|:---:|:---:|
| ![Profile EN](img/en-36-profile.png) | ![Profile KM](img/km-36-profile.png) |

---

## 4. The Standard CRUD Page
## ៤. ទម្រង់ទំព័រ CRUD ស្តង់ដារ

**EN.** Almost every module in the system uses the **same standard page layout**. Once you learn it on one module, you know how to use them all.

**ខ្មែរ.** ទំព័រគ្រប់គ្រងស្ទើរតែទាំងអស់នៅក្នុងប្រព័ន្ធនេះប្រើ **ទម្រង់ដូចគ្នា**។ ពេលអ្នកយល់ច្បាស់នៅទំព័រមួយហើយ អ្នកនឹងដឹងវិធីប្រើទំព័រដទៃទាំងអស់។

### 4.1 Anatomy / ផ្នែករបស់ទំព័រ

| # | Section | Purpose |
|---|---|---|
| 1 | **Page title** | The module name (e.g. *Companies / ក្រុមហ៊ុន*). |
| 2 | **Create button** | Top-right blue button. Opens the create form in a modal. |
| 3 | **Search box** | Type 1+ characters; the table re-filters automatically (no Enter needed). |
| 4 | **Per page** | Choose 10 / 25 / 50 / 100 rows per page. |
| 5 | **Table** | Records of the module. Each row shows columns specific to the module plus an **Actions** column with **Edit** (pencil) and **Delete** (red trash). |
| 6 | **Status badge** | Green = active, gray = inactive, yellow = pending, red = cancelled. |
| 7 | **Pagination** | Bootstrap-5 pagination at the bottom; jump between pages without losing search or per-page choice. |

> The search box, page number, and per-page selection are added to the URL as query strings, so you can bookmark or share a filtered view.

**ខ្មែរ.** ទំព័រគ្រប់គ្រងប្រើធាតុដូចជា — **ឈ្មោះទំព័រ**, **ប៊ូតុងបង្កើតថ្មី**, **ប្រអប់ស្វែងរក**, **ជ្រើសរើសចំនួនជួរក្នុងមួយទំព័រ**, **តារាងទិន្នន័យ**, **ស្ថានភាព**, និង **របារផ្លាស់ប្ដូរទំព័រ**។ ប្រអប់ស្វែងរក លេខទំព័រ និងចំនួនជួរក្នុងមួយទំព័រ ត្រូវបានរក្សាទុកក្នុង URL ដូច្នេះអ្នកអាចចែករំលែក URL ឲ្យសហការី។

### 4.2 Creating a record / បង្កើតកំណត់ត្រាថ្មី

**EN.** Click the blue **Create** button. A modal opens with the form. Fill in the fields — required fields are marked with a red asterisk (\*). For date fields a calendar (Flatpickr) opens automatically; for *select* fields a searchable dropdown (Tom Select) opens. Click **Save** to commit; the modal closes, the toast *"Saved successfully"* appears, and the row appears at the top of the table.

**ខ្មែរ.** ចុចលើប៊ូតុង **បង្កើត** ពណ៌ខៀវ។ មុខបង្អួចមួយនឹងបើក រួមជាមួយទម្រង់បំពេញ។ សូមបំពេញវាល — វាលដែលត្រូវការមានសញ្ញាផ្កាយក្រហម (\*)។ វាលកាលបរិច្ឆេទនឹងបើកប្រតិទិន (Flatpickr) ដោយស្វ័យប្រវត្តិ ហើយវាលជម្រើសប្រើ Tom Select ដែលស្វែងរកបាន។ ចុច **រក្សាទុក** ដើម្បីបញ្ចូល។ មុខបង្អួចបិទ ហើយសារ *"រក្សាទុកដោយជោគជ័យ"* បង្ហាញ និងជួរថ្មីបង្ហាញនៅខាងលើតារាង។

| Create modal EN (Users) | Create modal KM (អ្នកប្រើ) |
|:---:|:---:|
| ![Create user EN](img/en-modal-create-user.png) | ![Create user KM](img/km-modal-create-user.png) |

### 4.3 Editing a record / កែប្រែកំណត់ត្រា

**EN.** Click the **pencil** icon on a row. The same modal reopens, pre-filled with the row's data. Make your changes and click **Save**.

**ខ្មែរ.** ចុចលើរូប **ខ្មៅដៃ** នៅជួរ។ មុខបង្អួចដូចគ្នានឹងបើក ជាមួយទិន្នន័យដែលមានស្រាប់។ ផ្លាស់ប្ដូរ ហើយចុច **រក្សាទុក**។

### 4.4 Deleting a record / លុបកំណត់ត្រា

**EN.** Click the red **trash** icon on a row. A **SweetAlert2** dialog asks *"Are you sure?"*. Click **Yes, delete it** to confirm or **Cancel** to abort. Deletes are soft-protected — records referenced by other tables (a customer used in sales, a product in inventory, a branch in users) cannot be deleted; you'll see an error toast.

> **Best practice:** instead of deleting an entity that has history, mark its **Status** as `inactive`. The record disappears from default dropdowns but its history (sales, expenses, etc.) stays intact.

**ខ្មែរ.** ចុចលើរូប **ធុងសំរាម** ក្រហម។ ប្រអប់ **SweetAlert2** សួរថា *"តើអ្នកប្រាកដទេ?"*។ ចុច **យល់ព្រម លុប** ដើម្បីបញ្ជាក់ ឬ **បោះបង់** ដើម្បីបោះបង់។ ការលុបមានការការពារ — កំណត់ត្រាដែលត្រូវបានយោងដោយតារាងផ្សេងទៀតមិនអាចលុបបានទេ។

> **វិធីសាស្ត្រល្អបំផុត:** ជំនួសឲ្យការលុប សូមកំណត់ **ស្ថានភាព** ទៅជា `អសកម្ម`។ កំណត់ត្រានឹងបាត់ពីបញ្ជីជម្រើស ប៉ុន្តែប្រវត្តិ (ការលក់ ចំណាយ ។ល។) នៅរក្សាទុក។

### 4.5 Search & pagination / ស្វែងរក និងបញ្ជីទំព័រ

**EN.** The search box uses **debounced live filtering**: 200 ms after you stop typing, the table re-queries with your text matched against the module's *searchable fields* (usually name, code, email, phone). Pagination is fixed Bootstrap-5 style at the bottom; click the page number, the **«** Previous, or the **»** Next button. Changing **Per page** resets to page 1.

**ខ្មែរ.** ប្រអប់ស្វែងរកបិទផ្ដាច់ដោយ debounce 200ms — បន្ទាប់ពីអ្នកឈប់វាយ 0.2 វិនាទី តារាងនឹងស្វែងរកដោយប្រើអក្សរដែលអ្នកវាយ។ របារផ្លាស់ប្ដូរទំព័របិទនៅខាងក្រោម — ចុចលេខទំព័រ ឬប៊ូតុង **«** ខាងមុខ ឬ **»** បន្ទាប់។ ការផ្លាស់ប្ដូរ **ក្នុងមួយទំព័រ** នឹងវិលត្រឡប់ទៅទំព័រទី 1។

---

## 5. Organization Setup
## ៥. ការដំឡើងស្ថាប័ន

This is the **first thing** to configure on a fresh install. Without a company, branch, and at least one warehouse, no sales or stock movements can be recorded.

ផ្នែកនេះត្រូវដំឡើង **មុនគេបង្អស់**។ បើគ្មានក្រុមហ៊ុន សាខា និងឃ្លាំងយ៉ាងហោចណាស់មួយទេ ការលក់ និងស្តុកមិនអាចកត់ត្រាបានទេ។

### 5.1 Companies / ក្រុមហ៊ុន — *Sidebar → Organization → Companies*

**EN.** Each customer (business) is one company. The seeded demo has **Royal Jewelry Co., Ltd.** (code `JS-001`). For most installs you keep one company. To add one, click **Create Company**; fill in the form (name *required*, code, registration number, tax number, currency code such as `USD` or `KHR`, decimal precision used for prices/weights, address, phone, email, status). Click **Save**.

> The **decimal precision** field controls how many decimals are shown on prices and weights for this company (default 2 for prices, 4 for weights). Pick this carefully — changing later does not retroactively update existing rows.

**ខ្មែរ.** អតិថិជន (អាជីវកម្ម) មួយ = ក្រុមហ៊ុនមួយ។ ការដំឡើងសាកល្បងមាន **Royal Jewelry Co., Ltd.** (កូដ `JS-001`)។ ភាគច្រើនអ្នកអាចរក្សាក្រុមហ៊ុនមួយប៉ុណ្ណោះ។ បន្ថែម៖ ចុច **បង្កើតក្រុមហ៊ុន** បំពេញវាល (ឈ្មោះ\* កូដ លេខចុះបញ្ជី លេខពន្ធ កូដរូបិយប័ណ្ណដូចជា `USD` ឬ `KHR` ភាគរយ​ទសភាគ ការ​បំពេញ​អាសយដ្ឋាន ទូរស័ព្ទ អ៊ីមែល ស្ថានភាព)។ ចុច **រក្សាទុក**។

| Companies EN | Companies KM |
|:---:|:---:|
| ![Companies EN](img/en-03-companies.png) | ![Companies KM](img/km-03-companies.png) |

### 5.2 Branches / សាខា — *Organization → Branches*

**EN.** A branch is a physical shop. The demo has **Main Branch** (`MAIN`) and **Siem Reap Branch** (`SR`). Required fields: code, name, status. Optional: type (`flagship` / `outlet`), phone, address, manager name. The branch chosen in the top-bar **Branch switcher** dictates which branch new sales / purchases are written against.

**ខ្មែរ.** សាខាគឺជាហាងជាក់ស្តែង។ ការសាកល្បងមាន **Main Branch** (`MAIN`) និង **Siem Reap Branch** (`SR`)។ វាលដែលត្រូវការ៖ កូដ ឈ្មោះ ស្ថានភាព។ មិនចាំបាច់៖ ប្រភេទ (`flagship` / `outlet`) ទូរស័ព្ទ អាសយដ្ឋាន ឈ្មោះអ្នកគ្រប់គ្រង។ សាខាដែលបានជ្រើសរើសក្នុង **ប៊ូតុងប្ដូរសាខា** នឹងកំណត់សាខាសម្រាប់ការលក់ ​ការទិញថ្មីៗ។

| Branches EN | Branches KM |
|:---:|:---:|
| ![Branches EN](img/en-04-branches.png) | ![Branches KM](img/km-04-branches.png) |

### 5.3 Warehouses / ឃ្លាំង — *Organization → Warehouses*

**EN.** A warehouse is a storage location inside a branch. The demo creates 4 warehouses across the 2 branches: `MAIN-SAFE`, `MAIN-DISPLAY`, `SR-SAFE`, `SR-DISPLAY`. Fields: branch (required), code (unique), name, type (`safe` / `display` / `back-office`), status.

> **Owner tip:** keep at least **two warehouses per branch** — one *Safe* for high-value pieces locked overnight, and one *Display* for what's on the counter during the day. Use **Stock Transfers** (chapter 10) to move pieces between them so audit trails stay correct.

**ខ្មែរ.** ឃ្លាំងគឺជាកន្លែងផ្ទុកក្នុងសាខា។ វាលដែលត្រូវការ៖ សាខា\* កូដ\* ឈ្មោះ ប្រភេទ (`safe` / `display` / `back-office`) ស្ថានភាព។

> **ដំបូន្មាន​ម្ចាស់ហាង:** សូមរក្សាឃ្លាំងយ៉ាងហោចណាស់ **ពីរក្នុងមួយសាខា** — មួយជា *Safe* សម្រាប់បំណែកមានតម្លៃខ្ពស់ដែលត្រូវបិទនៅពេលយប់ និងមួយជា *Display* សម្រាប់បំណែកនៅលើតុបង្ហាញ។ ប្រើ **ការផ្ទេរស្តុក** ដើម្បីផ្លាស់ប្ដូរបំណែករវាងពួកវា។

| Warehouses EN | Warehouses KM |
|:---:|:---:|
| ![Warehouses EN](img/en-05-warehouses.png) | ![Warehouses KM](img/km-05-warehouses.png) |

---

## 6. Users, Roles & Permissions
## ៦. អ្នកប្រើ តួនាទី និងសិទ្ធិ

**EN.** The system uses a **manual** role-permission model (no third-party package). The relationship is:

```
Permission ──< Role ──< User
```

A permission is a single capability (e.g. `sale.create`). A role bundles many permissions. A user is assigned one or more roles. The owner only needs to think in terms of roles; permissions are pre-seeded.

**ខ្មែរ.** ប្រព័ន្ធនេះប្រើគំរូ​សិទ្ធិ-តួនាទីបង្កើតដោយដៃ (មិនមានកញ្ចប់ភាគីទីបី)។ ទំនាក់ទំនងគឺ៖

```
សិទ្ធិ ──< តួនាទី ──< អ្នកប្រើ
```

ម្ចាស់ហាងគ្រាន់តែគិតតាមតួនាទីប៉ុណ្ណោះ; សិទ្ធិត្រូវបានបង្កើតស្រាប់។

### 6.1 The 5 seeded roles / តួនាទីដែលផ្ដល់ស្រាប់ 5

| Role | Khmer | Permissions (summary) |
|---|---|---|
| **Administrator** | អ្នកគ្រប់គ្រង | All 124 permissions (`*`). |
| **Manager** | អ្នកគ្រប់គ្រងផ្នែក | `*.view`, `*.create`, `*.update` — can do everything except `delete` and dangerous system tasks. |
| **Cashier** | អ្នកគិតលុយ | `sale.*`, `customer.view`, `customer.create`, `inventory.view`, `gold_rate.view`, `cash_account.view`. |
| **Stock Keeper** | អ្នកគ្រប់ស្តុក | `inventory.*`, `product.view`, `stock_movement.view`, `stock_adjustment.*`, `stock_transfer.*`, `warehouse.view`. |
| **Accountant** | គណនេយ្យករ | `expense.*`, `expense_category.*`, `cash_account.*`, `sale.view`, `purchase.view`, `activity_log.view`. |

> **Super Admin shortcut:** users with `user_type = super_admin` automatically pass **every** permission check (handled by `Gate::before`). Use this user type only for the system owner — not for daily staff.

### 6.2 Users / អ្នកប្រើ — *Users & Roles → Users*

**EN.** Create one user per real human. Required fields: name, email, branch, type (super_admin / admin / manager / cashier / stock / accountant / goldsmith / auditor), password (≥ 6 chars), status. After saving, open the row to edit, and assign one or more **Roles** (the *role* dropdown is multi-select using Tom Select).

> **Password policy / គោលនយោបាយពាក្យសម្ងាត់:** the system stores the bcrypt hash. To reset a forgotten password an admin must edit the user and set a new password; users cannot self-reset in this release.

**ខ្មែរ.** បង្កើតគណនីមួយក្នុងមនុស្សជាក់ស្តែងម្នាក់។ វាលដែលត្រូវការ៖ ឈ្មោះ អ៊ីមែល សាខា ប្រភេទ ពាក្យសម្ងាត់ (≥ 6 តួ) ស្ថានភាព។ បន្ទាប់ពីរក្សាទុក សូមកែប្រែជួរ ហើយផ្ដល់ **តួនាទី** (បង្អួចជម្រើសច្រើនដែលប្រើ Tom Select)។

| Users EN | Users KM |
|:---:|:---:|
| ![Users EN](img/en-06-users.png) | ![Users KM](img/km-06-users.png) |
| ![Create User EN](img/en-modal-create-user.png) | ![Create User KM](img/km-modal-create-user.png) |

### 6.3 Roles / តួនាទី — *Users & Roles → Roles*

**EN.** The 5 seeded roles cover most jewelry shops. If you need a custom role (e.g. *Branch Auditor* — view-only access to all sales and expenses for one branch), click **Create Role**. Fill in name, slug (kebab-case identifier), description, status. After saving, open the new role and tick the permissions you want — permissions are listed in groups matching the modules (sale, purchase, inventory, etc.).

> **Naming convention / ឈ្មោះ:** keep role *slugs* short, lowercase, and unique (`branch-auditor`, `night-cashier`). Slugs are used in code and middleware; names can be any language and changed at any time.

**ខ្មែរ.** តួនាទីដែលផ្ដល់ស្រាប់ 5 គ្រប់គ្រាន់សម្រាប់ហាងគ្រឿងអលង្ការភាគច្រើន។ បើត្រូវការតួនាទីផ្ទាល់ខ្លួន សូមចុច **បង្កើតតួនាទី**។

| Roles EN | Roles KM |
|:---:|:---:|
| ![Roles EN](img/en-07-roles.png) | ![Roles KM](img/km-07-roles.png) |

### 6.4 Permissions / សិទ្ធិ — *Users & Roles → Permissions*

**EN.** This page is **read-only**. It lists all 124 seeded permissions, grouped by module. Use it as a reference; you generally never need to add or remove permissions, only assign them to roles. See [Appendix B](#appendix-b--permission-slug-reference) for the full slug list.

**ខ្មែរ.** ទំព័រនេះគឺ **អានបាន​តែ​ប៉ុណ្ណោះ**។ វាបង្ហាញសិទ្ធិទាំង 124 ដែលផ្ដល់ស្រាប់ ដែលដាក់ជាក្រុមតាមម៉ូឌុល។ មើល [បន្ថែម-ខ](#appendix-b--permission-slug-reference) សម្រាប់បញ្ជីពេញ។

| Permissions EN | Permissions KM |
|:---:|:---:|
| ![Permissions EN](img/en-08-permissions.png) | ![Permissions KM](img/km-08-permissions.png) |

### 6.5 User-type reference / ឯកសារយោងប្រភេទអ្នកប្រើ

| user_type | EN label | ខ្មែរ | Typical use |
|---|---|---|---|
| `super_admin` | Super Admin | អ្នកគ្រប់គ្រងផ្ទាល់ | System owner, bypass all permission checks. |
| `admin` | Admin | អ្នកគ្រប់គ្រង | Company-wide admin, still bound by role permissions. |
| `manager` | Manager | អ្នកគ្រប់គ្រងសាខា | Branch manager. |
| `cashier` | Cashier | អ្នកគិតលុយ | Counter staff selling jewelry. |
| `stock` | Stock Keeper | អ្នកគ្រប់ស្តុក | Receives, transfers, audits stock. |
| `accountant` | Accountant | គណនេយ្យករ | Expenses, cash accounts, reports. |
| `goldsmith` | Goldsmith | ជាងមាស | Used in repair/custom-order workflows; not necessarily a login. |
| `auditor` | Auditor | អ្នកត្រួតពិនិត្យ | External read-only auditor. |

---

## 7. Master Data
## ៧. ទិន្នន័យសំខាន់

Master data is the **shared catalog** used by Products, Inventory, Purchases, and Sales. Set it up once before you start entering products.

ទិន្នន័យសំខាន់គឺជា **កាតាឡុករួម** ដែលប្រើដោយផលិតផល ស្តុក ការទិញ និងការលក់។ ដំឡើងវាមួយដងមុនពេលចាប់ផ្ដើមបញ្ចូលផលិតផល។

### 7.1 Categories / ប្រភេទ — *Master Data → Categories*

**EN.** Categories classify products by jewelry type. The demo seeds 6 categories: **Ring, Necklace, Bracelet, Earring, Pendant, Bangle**. You can rename or add more (e.g. *Watch*, *Cufflink*) at any time. Required: name, status. Optional: slug, parent (for sub-categories), description.

**ខ្មែរ.** ប្រភេទ ​ដាក់ចំណាត់ថ្នាក់ផលិតផលតាមប្រភេទគ្រឿងអលង្ការ។ ការសាកល្បងផ្ដល់ប្រភេទ 6៖ **ចិញ្ចៀន ខ្សែក ខ្សែដៃ ក្រវិល ប្រដាប់ភ្ជាប់ខ្សែក ខ្សែស្នាមដៃ**។

| Categories EN | Categories KM |
|:---:|:---:|
| ![Categories EN](img/en-12-categories.png) | ![Categories KM](img/km-12-categories.png) |

### 7.2 Metal Types / ប្រភេទលោហៈ — *Master Data → Metal Types*

**EN.** Three metals are seeded: **Gold (AU)**, **Silver (AG)**, **Platinum (PT)**. Each metal has a code (≤ 8 chars), color, and status. You usually don't add more — these correspond to the metal types your shop actually carries.

**ខ្មែរ.** លោហៈដែលផ្ដល់៖ **មាស (AU)** **ប្រាក់ (AG)** **ប្ល៉ាទីន (PT)**។ វាលដែលត្រូវការ៖ ឈ្មោះ កូដ ស្ថានភាព។

| Metal Types EN | Metal Types KM |
|:---:|:---:|
| ![Metal Types EN](img/en-13-metal-types.png) | ![Metal Types KM](img/km-13-metal-types.png) |

### 7.3 Purities / ភាគរយលោហៈ — *Master Data → Purities*

**EN.** A **purity** is a percentage of pure metal. Seeded for gold: **24K (99.99%)**, **22K (91.6%)**, **18K (75%)**. Required fields: name, code, metal type (Gold/Silver/Platinum), purity percentage (0–100, decimal up to 4 places), status. The purity is later used when valuing inventory against the daily gold rate (chapter 9).

> **Why this matters:** the system multiplies *weight × purity × gold-rate* to compute the metal value of any piece. Wrong purity = wrong sale price.

**ខ្មែរ.** **ភាគរយ** គឺជាភាគរយនៃលោហៈសុទ្ធ។ ផ្ដល់ស្រាប់ៈ **24K (99.99%)** **22K (91.6%)** **18K (75%)**។ វាលដែលត្រូវការ៖ ឈ្មោះ កូដ ប្រភេទលោហៈ ភាគរយ (0–100) ស្ថានភាព។

> **ហេតុអ្វីសំខាន់:** ប្រព័ន្ធគុណ *ទម្ងន់ × ភាគរយ × តម្លៃមាស* ដើម្បីគណនាតម្លៃលោហៈនៃបំណែកនីមួយៗ។ ភាគរយខុស = តម្លៃលក់ខុស។

| Purities EN | Purities KM |
|:---:|:---:|
| ![Purities EN](img/en-14-purities.png) | ![Purities KM](img/km-14-purities.png) |

### 7.4 Gemstones / ត្បូង — *Master Data → Gemstones*

**EN.** Gemstones are a catalog of stones you may inset into pieces. Seeded: **Diamond, Ruby, Sapphire**. Fields: name, code, type, color, hardness (Mohs scale), carat weight, status. Used by Products and by Repair / Custom Orders to specify the stones in a piece.

**ខ្មែរ.** ត្បូងគឺជាបញ្ជីត្បូងដែលអ្នកអាចបន្ថែមក្នុងបំណែក។ ផ្ដល់៖ **ពេជ្រ កណ្ដូ កណ្ដារ្យ**។ វាល៖ ឈ្មោះ កូដ ប្រភេទ ពណ៌ ភាពរឹង ទម្ងន់ការ៉ាត់ ស្ថានភាព។

| Gemstones EN | Gemstones KM |
|:---:|:---:|
| ![Gemstones EN](img/en-15-gemstones.png) | ![Gemstones KM](img/km-15-gemstones.png) |

---

## 8. Contacts
## ៨. ទំនាក់ទំនង

Three contact types share a similar form: **Customers** (people you sell to), **Suppliers** (you buy gold/stones from), **Goldsmiths** (craftsmen who repair or make pieces).

ប្រភេទទំនាក់ទំនងបី គឺ៖ **អតិថិជន** (ដែលអ្នកលក់ឲ្យ) **អ្នកផ្គត់ផ្គង់** (ដែលអ្នកទិញពី) និង **ជាងមាស** (ដែលជួសជុល ឬផលិត)។

### 8.1 Customers / អតិថិជន — *Contacts → Customers*

**EN.** Click **Create Customer**. Required: name, status. Optional but recommended: phone, email, customer code (auto-generated if blank), gender, ID type/number, date of birth, address, notes, *VIP* tag. The customer record carries the running **Balance** (positive = customer owes you; this is updated by Sales and Sale Returns).

> **Owner tip:** before recording a sale to a new customer, **always create the customer first**. It takes 10 seconds and gives you searchable purchase history for that customer later.

**ខ្មែរ.** ចុច **បង្កើតអតិថិជន**។ វាលដែលត្រូវការ៖ ឈ្មោះ ស្ថានភាព។ វាលដែលណែនាំ៖ ទូរស័ព្ទ អ៊ីមែល កូដអតិថិជន (ស្វ័យប្រវត្តិបើទុកទទេ) ភេទ ប្រភេទ​លេខអត្តសញ្ញាណ ថ្ងៃកំណើត អាសយដ្ឋាន ​កំណត់ចំណាំ ស្លាក *VIP*។ កំណត់ត្រាអតិថិជនមាន **សមតុល្យ** (វិជ្ជមាន = អតិថិជនជំពាក់អ្នក)។

| Customers EN | Customers KM |
|:---:|:---:|
| ![Customers EN](img/en-09-customers.png) | ![Customers KM](img/km-09-customers.png) |

### 8.2 Suppliers / អ្នកផ្គត់ផ្គង់ — *Contacts → Suppliers*

**EN.** Suppliers are the wholesalers from whom you buy gold, silver, gemstones, or finished pieces. Same form pattern as Customers. The **Balance** field for a supplier shows how much you owe them.

**ខ្មែរ.** អ្នកផ្គត់ផ្គង់គឺជាអ្នកលក់ដុំ ដែលអ្នកទិញមាស ប្រាក់ ត្បូង ឬបំណែកសម្រេច។ ទម្រង់ដូចគ្នានឹង​អតិថិជន។ វាល **សមតុល្យ** សម្រាប់អ្នកផ្គត់ផ្គង់បង្ហាញចំនួនទឹកប្រាក់ដែលអ្នកជំពាក់គេ។

| Suppliers EN | Suppliers KM |
|:---:|:---:|
| ![Suppliers EN](img/en-10-suppliers.png) | ![Suppliers KM](img/km-10-suppliers.png) |

### 8.3 Goldsmiths / ជាងមាស — *Contacts → Goldsmiths*

**EN.** Goldsmiths are craftsmen who repair pieces or fabricate custom orders. Demo seed: **Master Vannak**. Fields: name, phone, specialty (e.g. *ring sizing*, *gem setting*), cost per gram or per piece, status. Used when issuing a **Repair Order** or **Custom Order**.

**ខ្មែរ.** ជាងមាសគឺជាអ្នកជួសជុលបំណែក ឬផលិតបញ្ជាទិញពិសេស។ វាល៖ ឈ្មោះ ទូរស័ព្ទ ឯកទេស តម្លៃក្នុងមួយក្រាម ឬមួយបំណែក ស្ថានភាព។

| Goldsmiths EN | Goldsmiths KM |
|:---:|:---:|
| ![Goldsmiths EN](img/en-11-goldsmiths.png) | ![Goldsmiths KM](img/km-11-goldsmiths.png) |

---

## 9. Products & Gold Rates
## ៩. ផលិតផល និងតម្លៃមាស

### 9.1 Products / ផលិតផល — *Master Data → Products*

**EN.** A **Product** is a *design* (e.g. *Classic Gold Ring 22K*), not an individual piece. The demo creates `PROD-DEMO-001 — Classic Gold Ring 22K`. Required fields: product code, name, category, metal type, purity, status. Optional: gemstone, default weight (grams), default making charge, sale price, cost price, image URL, description.

Once a product is defined, **individual pieces** of that design are tracked in the **Inventory** module — each piece has its own serial number, weight, and warehouse.

**ខ្មែរ.** **ផលិតផល** គឺជា *គំរូ* (មិនមែនបំណែកជាក់ស្តែង)។ វាលដែលត្រូវការ៖ កូដ ឈ្មោះ ប្រភេទ ប្រភេទលោហៈ ភាគរយ ស្ថានភាព។ វាលមិនចាំបាច់៖ ត្បូង ទម្ងន់លំនាំដើម ​ថ្លៃ​ឆ្នាំង តម្លៃលក់ តម្លៃដើម URL រូបភាព ការពិពណ៌នា។

| Products EN | Products KM |
|:---:|:---:|
| ![Products EN](img/en-16-products.png) | ![Products KM](img/km-16-products.png) |

### 9.2 Gold Rates / តម្លៃមាស — *Inventory → Gold Rates*

**EN.** The **Gold Rates** page stores the daily metal price per gram per purity. Required fields: rate date, metal type, purity, buy price, sell price, currency, status. Create a new row **each morning before opening the shop** (or whenever your supplier updates the rate). The Sale form uses the latest active rate for the chosen purity to suggest a default unit price.

> **Best practice:** update gold rates at the *same time every morning* and lock the cashier role from editing them (`gold_rate.view` only). This ensures every sale during the day uses one consistent rate.

**ខ្មែរ.** ទំព័រ **តម្លៃមាស** រក្សាទុកតម្លៃលោហៈប្រចាំថ្ងៃ ក្នុងមួយក្រាមនីមួយៗ ​តាមភាគរយ។ វាលដែលត្រូវការ៖ កាលបរិច្ឆេទ ប្រភេទលោហៈ ភាគរយ តម្លៃទិញ តម្លៃលក់ រូបិយប័ណ្ណ ស្ថានភាព។ បង្កើតជួរថ្មី **រាល់ព្រឹកមុនពេលបើកហាង**។ ទម្រង់​លក់ប្រើតម្លៃជាក់ស្តែងសម្រាប់​ភាគរយដែលជ្រើសរើស ដើម្បីផ្ដល់តម្លៃលំនាំដើម។

> **វិធីសាស្ត្រល្អបំផុត:** ធ្វើបច្ចុប្បន្នភាពតម្លៃមាសក្នុង *ពេលដូចគ្នារាល់ព្រឹក* ហើយដាក់កម្រិតតួនាទីអ្នកគិតលុយឲ្យ​បានតែ `gold_rate.view`។

| Gold Rates EN | Gold Rates KM |
|:---:|:---:|
| ![Gold Rates EN](img/en-21-gold-rates.png) | ![Gold Rates KM](img/km-21-gold-rates.png) |

---

## 10. Inventory Operations
## ១០. ប្រតិបត្តិការស្តុក

Inventory in this system means **individual physical pieces** with serial numbers. The four pages in this group answer the four questions of stock management:

| Page | Question it answers |
|---|---|
| **Inventory Items** | What pieces do I currently have, and where? |
| **Stock Movements** | What changed in stock, when, and why? |
| **Stock Adjustments** | I have a discrepancy or a brand-new piece — how do I record it? |
| **Stock Transfers** | I'm moving a piece between warehouses or branches — how do I log it? |

### 10.1 Inventory Items / ទំនិញក្នុងស្តុក — *Inventory → Inventory*

**EN.** This is the master list of every piece in your shop. Each row = one physical item with a unique serial number, linked to a product, branch, warehouse, weight, purity, gemstone(s), purchase price, sale price, and **stock status** (`available`, `sold`, `reserved`, `in_repair`, `transferred`, `damaged`). You don't usually add rows here directly — they're created automatically by **Purchases** and **Stock Adjustments**.

**ខ្មែរ.** នេះគឺជាបញ្ជីមេនៃរាល់បំណែកនៅហាង។ ជួរនីមួយៗ = មួយបំណែករូបវន្ត ដែលមានលេខស៊េរីតែមួយគត់ ភ្ជាប់ទៅផលិតផល សាខា ឃ្លាំង ទម្ងន់ ភាគរយ ត្បូង តម្លៃទិញ តម្លៃលក់ និង **ស្ថានភាពស្តុក**។

| Inventory EN | Inventory KM |
|:---:|:---:|
| ![Inventory EN](img/en-17-inventory.png) | ![Inventory KM](img/km-17-inventory.png) |

### 10.2 Stock Movements / ការផ្លាស់ប្ដូរស្តុក — *Inventory → Stock Movements*

**EN.** A **read-only** ledger of every quantity-affecting event: purchase in, sale out, transfer in/out, adjustment, repair removal/return. Each row shows date, type, product, branch, In qty, Out qty, In weight, Out weight, reference document type (Sale / Purchase / Adjustment / Transfer), and the user who made the change. **You cannot edit or delete movements** — they are the source of truth for audit.

**ខ្មែរ.** **អានបាន​តែ​ប៉ុណ្ណោះ** — បញ្ជីព្រឹត្តិការណ៍ដែលប៉ះពាល់ដល់ស្តុក៖ ការទិញចូល ការលក់ចេញ ការផ្ទេរ ការកែតម្រូវ ការជួសជុល។ មិនអាចកែប្រែ ឬលុបបានទេ — វាជាប្រភពពិតសម្រាប់ការត្រួតពិនិត្យ។

| Stock Movements EN | Stock Movements KM |
|:---:|:---:|
| ![Stock Movements EN](img/en-18-stock-movements.png) | ![Stock Movements KM](img/km-18-stock-movements.png) |

### 10.3 Stock Adjustments / កែតម្រូវស្តុក — *Inventory → Stock Adjustments*

**EN.** Used to **add, remove, or correct** inventory outside of normal purchase/sale flow. Common scenarios:

- *Opening balance* on day-one go-live: create one Stock Adjustment with type `IN` for each existing piece in the safe.
- *Damaged piece*: type `OUT`, reason `damaged`, attach piece serial.
- *Counted physical and found 2 extras*: type `IN`, reason `count discrepancy`.

Required fields: adjustment number (auto), date, warehouse, type (`IN` / `OUT`), reason, notes. Then add **lines** — one line per piece, with product, weight, purity, quantity, unit cost. On **Save**, the system creates the corresponding **Stock Movement** and updates **Inventory Items**.

**ខ្មែរ.** ប្រើដើម្បី **បន្ថែម កែប្រែ ឬដកស្តុក** នៅខាងក្រៅលំហូរទិញ-លក់ធម្មតា។ ស្ថានភាពទូទៅ៖ ស្តុកថ្ងៃដំបូងពេលប្រើប្រព័ន្ធ បំណែកខូច រាប់រកឃើញ​ភាពមិនត្រូវ។ បន្ទាប់ពីរក្សាទុក ​ប្រព័ន្ធនឹងបង្កើត **ការផ្លាស់ប្ដូរស្តុក** ដោយស្វ័យប្រវត្តិ។

| Stock Adjustments EN | Stock Adjustments KM |
|:---:|:---:|
| ![Stock Adjustments EN](img/en-19-stock-adjustments.png) | ![Stock Adjustments KM](img/km-19-stock-adjustments.png) |

### 10.4 Stock Transfers / ផ្ទេរស្តុក — *Inventory → Stock Transfers*

**EN.** Records movement of pieces between warehouses, including across branches. Required fields: transfer number, date, from warehouse, to warehouse, status (`draft` / `in-transit` / `received`). Add lines (one per piece). Workflow:

1. Source clerk creates the transfer with status `draft`, then marks it `in-transit` once the pieces leave.
2. Destination clerk verifies the box and marks it `received`. **Only at this point** are the pieces moved in inventory.

This two-stage flow prevents pieces being in two places at once during transit.

**ខ្មែរ.** កត់ត្រាចលនាបំណែករវាងឃ្លាំង ហើយរួមទាំងពីសាខាមួយទៅសាខាមួយ។ ស្ថានភាព៖ `draft` → `in-transit` → `received`។ បំណែកនឹងផ្លាស់ប្ដូរក្នុងស្តុក **តែនៅពេលដែលស្ថានភាពកំណត់ជា​ received** ដើម្បីការពារកំហុសក្នុងពេលដឹក។

| Stock Transfers EN | Stock Transfers KM |
|:---:|:---:|
| ![Stock Transfers EN](img/en-20-stock-transfers.png) | ![Stock Transfers KM](img/km-20-stock-transfers.png) |

---

## 11. Purchases
## ១១. ការទិញពីអ្នកផ្គត់ផ្គង់ — *Purchases → Purchases*

**EN.** Use **Purchases** to record every batch you receive from a supplier. A purchase invoice has a header (number, date, supplier, branch, status, totals, paid, due) and many lines (one per piece bought). On save with status `received`, the system automatically:

1. Creates one **Inventory Item** per line.
2. Creates a **Stock Movement** with type `IN` for each piece.
3. Increases the **Supplier balance** by the unpaid amount.

Statuses: `draft` (still being entered), `received` (stock has been booked into inventory), `cancelled`. Once a purchase is `received` you can still edit the header (e.g. pay more cash later) but not the lines.

**Steps:**
1. Click **Create Purchase**.
2. Pick supplier and branch (auto-filled from your branch switcher).
3. Add lines: product, quantity, weight, purity, unit cost. Totals are computed live.
4. Enter the paid amount (cash you handed over now); the rest goes to supplier balance.
5. Set status to `received` and **Save**.

**ខ្មែរ.** ប្រើ **ការទិញ** ដើម្បីកត់ត្រាការទទួលស្តុកពីអ្នកផ្គត់ផ្គង់។ ការទិញមួយមាន​ក្បាល (លេខ កាលបរិច្ឆេទ អ្នកផ្គត់ផ្គង់ សាខា ស្ថានភាព សរុប បង់ ​នៅសល់) និងជួរច្រើន (មួយក្នុងមួយបំណែក)។ នៅពេលរក្សាទុកជាមួយ​ស្ថានភាព `received` ប្រព័ន្ធនឹង​៖ បង្កើតទំនិញក្នុងស្តុក បង្កើតការផ្លាស់ប្ដូរស្តុក និងបង្កើនសមតុល្យអ្នកផ្គត់ផ្គង់។

| Purchases EN | Purchases KM |
|:---:|:---:|
| ![Purchases EN](img/en-22-purchases.png) | ![Purchases KM](img/km-22-purchases.png) |

> **Owner tip:** keep purchases in **draft** while you're still entering lines, especially for big shipments. Only flip to **received** when you've physically counted everything. Once `received`, the inventory and supplier balance change — undoing it requires a cancellation + re-entry.

---

## 12. Sales & Sale Returns
## ១២. ការលក់ និងការប្រគល់ត្រឡប់

### 12.1 Sales / ការលក់ — *Sales → Sales*

**EN.** The Sales page is the **cashier's main screen**. Each sale row contains: sale number, date, customer, branch, total, paid, due, payment status, sale status. A sale has header + lines.

**Workflow:**
1. The cashier clicks **Create Sale**.
2. Pick customer (or create on the fly), branch (auto from switcher), payment method.
3. Add **lines** — one per piece sold. The piece is picked from inventory (only items with status `available` are shown). The system fills in product, weight, purity. Unit price defaults to the product's sale price or `weight × purity × today's gold rate × adjustment`, depending on category settings.
4. Apply discount (per line or whole invoice).
5. Enter paid amount. If paid < total, the difference is the customer **due**.
6. Set status: `completed` (default), `draft`, `cancelled`.
7. Click **Save**.

On save with status `completed`, the system:
- Marks each Inventory Item as `sold`.
- Creates **Stock Movements** with type `OUT`.
- Increases the **Customer balance** by the unpaid amount.
- Writes the totals to the dashboard's *Sales (today)*.

**ខ្មែរ.** ទំព័រការលក់គឺជា​ផ្ទាំងធំសម្រាប់អ្នកគិតលុយ។ ការលក់មួយ៖
1. ចុច **បង្កើតការលក់**។
2. ជ្រើសរើសអតិថិជន (ឬបង្កើតលើផ្ទាល់) និងវិធីបង់ប្រាក់។
3. បន្ថែម​ជួរ — មួយក្នុងមួយបំណែក។ ប្រព័ន្ធបំពេញផលិតផល ទម្ងន់ ភាគរយ ហើយផ្ដល់​តម្លៃលំនាំដើម។
4. ដាក់​បញ្ចុះតម្លៃ។
5. បំពេញចំនួនទឹកប្រាក់ដែលអតិថិជនបង់។ ភាគខុសគ្នាគឺ​សមតុល្យអតិថិជន។
6. កំណត់ស្ថានភាព `completed`។
7. ចុច **រក្សាទុក**។

| Sales EN | Sales KM |
|:---:|:---:|
| ![Sales EN](img/en-23-sales.png) | ![Sales KM](img/km-23-sales.png) |

### 12.2 Sale Returns / ការប្រគល់ត្រឡប់ — *Sales → Sale Returns*

**EN.** When a customer brings a piece back (defective, change of mind, exchange), record a **Sale Return**. Required: original sale number, return date, reason, refund amount. Add **lines** — only items from the original sale are pickable. On save:

- The returned items go back to status `available` in Inventory.
- A **Stock Movement** with type `IN` is created per line.
- The Customer balance is reduced by the refund amount.

Returns must be linked to an existing **completed** sale — you cannot create a free-standing return.

**ខ្មែរ.** នៅពេលអតិថិជននាំ​បំណែកមកប្រគល់វិញ (មាន​ខូច មិន​ពេញចិត្ត ប្ដូរ) កត់ត្រាជា **ការប្រគល់ត្រឡប់**។ ត្រូវភ្ជាប់ជាមួយ​ការលក់ដែលបាន `completed`។ បន្ទាប់ពីរក្សាទុក បំណែកត្រឡប់ទៅ​ស្ថានភាព `available` ​ហើយ​សមតុល្យអតិថិជនត្រូវបានកាត់។

| Sale Returns EN | Sale Returns KM |
|:---:|:---:|
| ![Sale Returns EN](img/en-24-sale-returns.png) | ![Sale Returns KM](img/km-24-sale-returns.png) |

---

## 13. Services
## ១៣. សេវាកម្ម

These three modules cover special services jewelry shops typically offer.

### 13.1 Installment Plans / ផែនការបង់រំលោះ — *Services → Installment Plans*

**EN.** Records a pay-in-installments arrangement linked to a sale. Required: sale, total amount, down payment, monthly payment, number of months, start date, interest rate (optional), status (`active` / `completed` / `defaulted`). Each scheduled payment is shown as a child row; the cashier marks a row as `paid` on the payment date.

**ខ្មែរ.** កត់ត្រាការ​បង់រំលោះ​ដែលភ្ជាប់​ការលក់​មួយ។ វាល៖ ការលក់ ចំនួនទឹកប្រាក់សរុប ប្រាក់​កក់ ​ប្រាក់​​ខែ ចំនួនខែ កាលបរិច្ឆេទចាប់ផ្ដើម អត្រាការប្រាក់ ស្ថានភាព។ អ្នកគិតលុយ​សម្គាល់ការ​បង់​នីមួយៗ​ថា `paid`​ នៅពេលអតិថិជន​បង់ប្រាក់។

| Installment Plans EN | Installment Plans KM |
|:---:|:---:|
| ![Installment Plans EN](img/en-25-installment-plans.png) | ![Installment Plans KM](img/km-25-installment-plans.png) |

### 13.2 Repair Orders / ការជួសជុល — *Services → Repair Orders*

**EN.** When a customer drops off a piece for repair (cleaning, gem reset, sizing, polishing), open a Repair Order. Required: receive number, received date, customer, piece description (or inventory link), goldsmith, expected cost, status (`received` / `in-progress` / `ready` / `delivered`). When marked `delivered`, the system can create a cash receipt for the repair fee.

**ខ្មែរ.** នៅពេលអតិថិជននាំបំណែកមកជួសជុល (សម្អាត ផ្លាស់ត្បូង ប្ដូរទំហំ ប៉ូល័រ) បើក​ការ​ជួសជុលថ្មី។ វាល៖ លេខ កាលបរិច្ឆេទទទួល អតិថិជន ការពិពណ៌នាបំណែក ជាងមាស តម្លៃប៉ាន់ស្មាន ស្ថានភាព។ នៅពេលកំណត់ `delivered` ​ប្រព័ន្ធអាចបង្កើតការទទួលសាច់ប្រាក់សម្រាប់ថ្លៃជួសជុល។

| Repair Orders EN | Repair Orders KM |
|:---:|:---:|
| ![Repair Orders EN](img/en-26-repair-orders.png) | ![Repair Orders KM](img/km-26-repair-orders.png) |

### 13.3 Custom Orders / ការបញ្ជាទិញពិសេស — *Services → Custom Orders*

**EN.** For made-to-order pieces. Required: order number, order date, customer, design specs (sketch URL or description), assigned goldsmith, quoted price, deposit, delivery date, status. As work progresses (`design` → `production` → `polishing` → `ready` → `delivered`) the cashier updates the status. On `delivered` the system creates a Sale and transfers the deposit forward.

**ខ្មែរ.** សម្រាប់​បំណែកបង្កើតតាមការ​បញ្ជាទិញ។ វាល៖ លេខ កាលបរិច្ឆេទ អតិថិជន លក្ខណៈ​បំណែក ជាងមាស តម្លៃផ្ដល់ ប្រាក់​កក់ កាលបរិច្ឆេទប្រគល់ ស្ថានភាព។ នៅពេលប្រគល់ ប្រព័ន្ធបង្កើតការលក់ ​ហើយប្រាក់​កក់​ត្រូវ​បានយក​ចេញ​ពី​សមតុល្យអតិថិជន។

| Custom Orders EN | Custom Orders KM |
|:---:|:---:|
| ![Custom Orders EN](img/en-27-custom-orders.png) | ![Custom Orders KM](img/km-27-custom-orders.png) |

---

## 14. Accounting
## ១៤. គណនេយ្យ

Four pages handle expenses and cash flow.

### 14.1 Expense Categories / ប្រភេទចំណាយ — *Accounting → Expense Categories*

**EN.** A classification of recurring expenses. The demo seeds 5: **Rent, Salary, Utilities, Marketing, Office Supplies**. Each category has a name, code, status, optional parent. You add categories before adding expenses so dropdowns work.

**ខ្មែរ.** ប្រភេទចំណាយដែលកើតឡើងជាប្រចាំ។ ការសាកល្បងផ្ដល់៖ **ជួល​ផ្ទះ ប្រាក់​ខែ ឧបករណ៍​ប្រើ​ប្រាស់ ផ្សាយ​ពាណិជ្ជកម្ម ឧបករណ៍​ការិយាល័យ**។

| Expense Categories EN | Expense Categories KM |
|:---:|:---:|
| ![Expense Categories EN](img/en-28-expense-categories.png) | ![Expense Categories KM](img/km-28-expense-categories.png) |

### 14.2 Expenses / ចំណាយ — *Accounting → Expenses*

**EN.** Individual expense entries. Required: date, branch (auto), expense category, amount, currency, payment method (cash / bank), description, attached cash account (which account it was paid from), status. Saving an expense **automatically debits the chosen cash account** (creates a Cash Transaction).

**ខ្មែរ.** កំណត់ត្រាចំណាយម្ដងម្នាក់។ វាល៖ កាលបរិច្ឆេទ សាខា ប្រភេទចំណាយ ចំនួនទឹកប្រាក់ រូបិយប័ណ្ណ វិធីបង់ប្រាក់ ការពិពណ៌នា គណនី​សាច់ប្រាក់​ដែលបង់ ស្ថានភាព។ ការរក្សាទុក​ចំណាយ​បង្កើត​ប្រតិបត្តិការ​សាច់ប្រាក់​ដោយ​ស្វ័យ​ប្រវត្តិ​ (កាត់ពី​គណនី​ដែលបាន​ជ្រើស)។

| Expenses EN | Expenses KM |
|:---:|:---:|
| ![Expenses EN](img/en-29-expenses.png) | ![Expenses KM](img/km-29-expenses.png) |

### 14.3 Cash Accounts / គណនីសាច់ប្រាក់ — *Accounting → Cash Accounts*

**EN.** A cash account is a wallet, drawer, or bank account where money sits. Fields: name, type (`cash` / `bank` / `mobile`), branch, currency, opening balance, current balance (computed live), status. Typical setup: one **Main Cash Drawer** per branch + one **Bank — ABA** + one **Bank — ACLEDA**.

**ខ្មែរ.** គណនី​សាច់ប្រាក់​គឺជាហោប៉ៅ ​ឆ្នាំង​សាច់ប្រាក់ ​ឬគណនី​ធនាគារ។ វាល៖ ឈ្មោះ ប្រភេទ (`cash` / `bank` / `mobile`) សាខា រូបិយប័ណ្ណ ​សមតុល្យ​ដំបូង ​សមតុល្យបច្ចុប្បន្ន (គណនា​ដោយ​ស្វ័យ​ប្រវត្តិ) ​ស្ថានភាព។

| Cash Accounts EN | Cash Accounts KM |
|:---:|:---:|
| ![Cash Accounts EN](img/en-30-cash-accounts.png) | ![Cash Accounts KM](img/km-30-cash-accounts.png) |

### 14.4 Cash Transactions / ប្រតិបត្តិការសាច់ប្រាក់ — *Accounting → Cash Transactions*

**EN.** A read-mostly ledger of every cash account movement. Each row: date, account, type (`deposit` / `withdraw` / `transfer`), amount, currency, related document (sale, purchase, expense, manual entry), description. You can add manual entries (e.g. *bank deposit*, *owner draw*) using **Create**; entries generated from Sales/Purchases/Expenses cannot be edited from this page.

**ខ្មែរ.** បញ្ជី​សកម្មភាព​នៃ​គណនី​សាច់ប្រាក់។ ជួរ​នីមួយៗ៖ កាលបរិច្ឆេទ គណនី ប្រភេទ (`deposit` / `withdraw` / `transfer`) ចំនួនទឹកប្រាក់ ​រូបិយប័ណ្ណ ​ឯកសារ​ភ្ជាប់ ​ការពិពណ៌នា។ ​ប្រតិបត្តិការដែលបង្កើតពី​ការ​លក់ ​ការ​ទិញ ​ឬ​ចំណាយ ​មិន​អាច​កែប្រែ​ពី​ទំព័រ​នេះ​បាន​ទេ។

| Cash Transactions EN | Cash Transactions KM |
|:---:|:---:|
| ![Cash Transactions EN](img/en-31-cash-transactions.png) | ![Cash Transactions KM](img/km-31-cash-transactions.png) |

---

## 15. System
## ១៥. ប្រព័ន្ធ

The last sidebar group covers everything that supports day-to-day operations.

### 15.1 Notifications / ការជូនដំណឹង — *System → Notifications*

**EN.** Internal alerts (low stock, customer balance overdue, repair ready for pickup, etc.). Each row: type, title, message, target (user or role), status (`unread` / `read`), created at. Open the **notification bell** in the top bar to see your unread items.

**ខ្មែរ.** ការជូនដំណឹង​ខាងក្នុង (ស្តុក​ទាប សមតុល្យ​អតិថិជន​ដល់ពេល ​ការ​ជួសជុលរួចរាល់)។ វាល៖ ប្រភេទ ចំណងជើង ​សារ ​អ្នកទទួល ​ស្ថានភាព (`unread` / `read`) ​កាលបរិច្ឆេទ​បង្កើត។ បើក​​​​​**កណ្ដឹង**​នៅរបារខាងលើដើម្បីមើល​សារ​ដែលមិនទាន់​អាន។

| Notifications EN | Notifications KM |
|:---:|:---:|
| ![Notifications EN](img/en-32-notifications.png) | ![Notifications KM](img/km-32-notifications.png) |

### 15.2 Settings / ការកំណត់ — *System → Settings*

**EN.** Key-value configuration. The seed includes settings for default currency, decimal precision, invoice prefix, tax rate, fiscal year start, default branch, gold-rate provider, and many more. Add or edit settings here without touching code. **Required for new customers:** set `company_name`, `currency`, `invoice_prefix`, `gold_rate_provider` (or `manual`) before going live.

**ខ្មែរ.** ការកំណត់​ប្រព័ន្ធ​ដែលជា​គូ key-value។ មាន​ការ​កំណត់​ស្រាប់​សម្រាប់​​​រូបិយប័ណ្ណ​លំនាំ​ដើម ​ភាគរយ​ទសភាគ ​អក្សរ​បុរ​នៃ​លេខ​វិក្កយបត្រ ​អត្រាពន្ធ ​កាល​ចាប់ផ្ដើម​ឆ្នាំ​សារពើពន្ធ ​សាខា​លំនាំ​ដើម។

| Settings EN | Settings KM |
|:---:|:---:|
| ![Settings EN](img/en-33-settings.png) | ![Settings KM](img/km-33-settings.png) |

### 15.3 Activity Logs / កំណត់ហេតុសកម្មភាព — *System → Activity Logs*

**EN.** **Read-only** audit trail of every create / update / delete across every module. Each row: timestamp, user, module, action (`create` / `update` / `delete`), description, IP address. Filter by typing a user name, module name, or action keyword.

> **Compliance tip:** the activity log cannot be edited or deleted from the UI; it's append-only. Use this page during yearly audits to show who changed what.

**ខ្មែរ.** **អានបាន​តែ​ប៉ុណ្ណោះ** — បញ្ជី​ការត្រួត​ពិនិត្យ​នៃ​រាល់​ការ​បង្កើត ​កែប្រែ ​លុប​ឆ្លងកាត់​គ្រប់​ម៉ូឌុល។ ជួរ​នីមួយៗ៖ ពេលវេលា ​អ្នកប្រើ ​ម៉ូឌុល ​សកម្មភាព ​ការ​ពិពណ៌នា ​លេខ IP។ មិន​អាច​កែប្រែ ​ឬលុប​ពី UI បាន​ទេ — សម្រាប់ការ​ត្រួត​ពិនិត្យ​ប្រចាំឆ្នាំ។

| Activity Logs EN | Activity Logs KM |
|:---:|:---:|
| ![Activity Logs EN](img/en-34-activity-logs.png) | ![Activity Logs KM](img/km-34-activity-logs.png) |

### 15.4 Login Histories / ប្រវត្តិចូល — *System → Login Histories*

**EN.** Every login attempt — success or failure — is recorded here. Fields: timestamp, user (or attempted email), success/failure, IP address, user agent. Use it to investigate suspicious activity or to confirm staff are clocking in.

**ខ្មែរ.** រាល់​ការ​ព្យាយាម​ចូល​ប្រើ — ជោគជ័យ ​ឬ​បរាជ័យ — ​ត្រូវ​បាន​កត់​ត្រា​នៅ​ទីនេះ។ វាល៖ ពេលវេលា ​អ្នកប្រើ (ឬ​អ៊ីមែល​ដែល​ព្យាយាម) ​លទ្ធផល ​លេខ IP ​ប្រភេទ​​​ browser។

| Login Histories EN | Login Histories KM |
|:---:|:---:|
| ![Login Histories EN](img/en-35-login-histories.png) | ![Login Histories KM](img/km-35-login-histories.png) |

---

## 16. Owner's Checklist
## ១៦. បញ្ជីផ្ទៀងផ្ទាត់របស់ម្ចាស់ហាង

### 16.1 Initial setup (one-time, day 0) / ការដំឡើងដំបូង (តែម្ដង)

**EN.**

- [ ] Change the `admin@example.com` password.
- [ ] Update **Company** profile: name, code, address, tax/registration numbers, currency, decimal precision, logo URL.
- [ ] Create **Branches** for each physical location.
- [ ] Create **Warehouses** (at minimum *Safe* + *Display* per branch).
- [ ] Create **Users** for every staff member with the correct role and branch.
- [ ] Verify the 5 seeded **Roles** still fit your shop; add custom roles if needed.
- [ ] Adjust **Master Data**: add or remove categories, metal types, purities, gemstones to match your products.
- [ ] Create **Goldsmiths** if you offer repair / custom orders.
- [ ] Add **Suppliers** you regularly buy from.
- [ ] Add **Expense Categories** for your real recurring expenses.
- [ ] Create one **Cash Account** per cash drawer + each bank account, with correct opening balance.
- [ ] Enter today's **Gold Rate** for every purity you sell.
- [ ] Record opening stock with **Stock Adjustments** (type `IN`).

**ខ្មែរ.**

- [ ] ផ្លាស់ប្ដូរពាក្យសម្ងាត់ `admin@example.com`។
- [ ] បំពេញព័ត៌មាន​ក្រុមហ៊ុន។
- [ ] បង្កើតសាខា និងឃ្លាំង (យ៉ាងហោចណាស់ Safe + Display ក្នុងមួយសាខា)។
- [ ] បង្កើតគណនី​អ្នកប្រើ​សម្រាប់​បុគ្គលិក​ម្នាក់ៗ។
- [ ] បង្កើតមូលដ្ឋានទិន្នន័យ (ប្រភេទ ​ភាគរយ ត្បូង)។
- [ ] បង្កើតជាងមាស ​អ្នកផ្គត់ផ្គង់ ​ប្រភេទ​ចំណាយ ​គណនី​សាច់ប្រាក់។
- [ ] បំពេញ​តម្លៃ​មាស​ថ្ងៃ​នេះ​សម្រាប់​ភាគរយ​ទាំងអស់។
- [ ] កត់ត្រា​ស្តុក​ដំបូង​តាម​រយៈ **Stock Adjustments** ​ប្រភេទ `IN`។

### 16.2 Daily routine / កិច្ចការប្រចាំថ្ងៃ

**EN.**

| Time | Action |
|---|---|
| 7:30 AM | Open the system, switch to your branch, log in as **Manager**. |
| 7:35 AM | Update **Gold Rates** for today (lock cashier roles to `gold_rate.view`). |
| 7:40 AM | Transfer overnight pieces from *Safe* → *Display* via **Stock Transfers**. |
| Day | Cashier records every sale via **Sales**; every return via **Sale Returns**; every walk-in expense via **Expenses**. |
| 5:30 PM | Reconcile **Cash Account** drawer balance vs. system balance. Investigate any discrepancy in **Cash Transactions**. |
| 5:45 PM | Transfer pieces from *Display* → *Safe* via **Stock Transfers**. |
| 6:00 PM | Check **Activity Logs** for unusual activity (deletes, large discounts). |

**ខ្មែរ.**

| ពេលវេលា | សកម្មភាព |
|---|---|
| 7:30 ព្រឹក | បើក​ប្រព័ន្ធ ​ប្ដូរ​សាខា ​ចូល​គណនី​ជា **Manager**។ |
| 7:35 ព្រឹក | ធ្វើបច្ចុប្បន្នភាព **តម្លៃមាស** ថ្ងៃនេះ។ |
| 7:40 ព្រឹក | ផ្ទេរ​បំណែក​ពី *Safe* → *Display* តាម **Stock Transfers**។ |
| ពេលថ្ងៃ | អ្នកគិតលុយ​កត់​ត្រា​​ការ​លក់ ​ការ​ប្រគល់​ត្រឡប់ ​ចំណាយ។ |
| 5:30 ល្ងាច | ផ្ទៀង​ផ្ទាត់​សមតុល្យ​ឆ្នាំង​សាច់​ប្រាក់​ជា​មួយ​ប្រព័ន្ធ។ |
| 5:45 ល្ងាច | ផ្ទេរ​បំណែក​ពី *Display* → *Safe*។ |
| 6:00 ល្ងាច | ពិនិត្យ **Activity Logs** សម្រាប់​សកម្មភាព​មិន​ធម្មតា។ |

### 16.3 Weekly / Monthly / គ្រប់សប្ដាហ៍ និងគ្រប់ខែ

**EN.**

- **Weekly:** Compare **Inventory Items** physical count vs. system. Adjust via **Stock Adjustments** for any shortage/excess. Review **Customer balances** with dues > 30 days.
- **Monthly:** Export **Sales** and **Expenses** to share with your accountant. Reconcile every **Cash Account**. Review **Login Histories** for unauthorized access. Renew **Settings → tax_rate** if rates have changed.

**ខ្មែរ.**

- **គ្រប់​សប្ដាហ៍:** ផ្ទៀង​ផ្ទាត់​ការ​រាប់​ស្តុក​ជាក់​ស្តែង​ជាមួយ​ប្រព័ន្ធ។ កែ​តាម​រយៈ **Stock Adjustments**។
- **គ្រប់​ខែ:** ​ដក​ចេញ​ការ​លក់ ​ចំណាយ ​ជូន​គណនេយ្យ​ករ។ ផ្ទៀង​ផ្ទាត់​គ្រប់​គណនី​សាច់​ប្រាក់។ មើល​ប្រវត្តិ​ចូល។

---

## 17. Best Practices, Troubleshooting & FAQ
## ១៧. ការអនុវត្តល្អ ការដោះស្រាយបញ្ហា និងសំណួរ

### 17.1 Best practices / ការអនុវត្តល្អ

**EN.**

- **Never delete history.** Use status `inactive` or `cancelled` instead of clicking the red trash on customers, products, sales, or expenses.
- **One user, one human.** Never share a login. Each cashier logs in with their own credentials; this lets you trace who did what.
- **Update gold rates before opening.** Stale rates = lost margin.
- **Always close the cash drawer to zero** at end-of-day by recording the day's takings as a `withdraw` Cash Transaction labeled *bank deposit*.
- **Train new staff on the cashier role first.** Restrict `delete` permissions until they've completed 2 weeks.
- **Take a database backup nightly.** This system uses SQLite by default — copy `database/database.sqlite` to off-site storage every night.

**ខ្មែរ.**

- **កុំ​លុប​ប្រវត្តិ​។** ប្រើ​ស្ថានភាព `inactive` ឬ `cancelled` ​ជំនួស​ឲ្យ​ការ​ចុច​ធុង​សំរាម។
- **គណនី​ម្នាក់​សម្រាប់​មនុស្ស​ម្នាក់​។** កុំ​ចែក​រំលែក​គណនី។
- **ធ្វើ​បច្ចុប្បន្នភាព​តម្លៃ​មាស​មុន​ពេល​បើក​ហាង។**
- **គណនី​សាច់​ប្រាក់​ត្រូវ​ស្មើ​សូន្យ​នៅ​ចុង​ថ្ងៃ** ដោយ​កត់​ត្រា​ការ​ដក​ទៅ​ធនាគារ​ជា​​ប្រតិបត្តិការ​សាច់​ប្រាក់ `withdraw`។
- **បណ្ដុះ​បណ្ដាល​អ្នក​គិត​លុយ​មុន​បំផុត​លើ​តួនាទី​ Cashier។**
- **រក្សា​ទុក​ទិន្នន័យ​ប្រចាំ​យប់​។** ​ចម្លង​ `database/database.sqlite` ​ទៅ​កន្លែង​ផ្សេង​រាល់​យប់។

### 17.2 Common errors / បញ្ហាដែលជួប

| Symptom | Cause | Fix |
|---|---|---|
| *"Forbidden"* page | Your role doesn't have the permission for that route | Ask an admin to add the permission to your role. |
| Sale won't save — *"No inventory"* | The piece selected has status `sold`, `reserved`, or `in_repair` | Pick a piece with `available` status, or change the original status via **Inventory**. |
| Gold rate dropdown empty on Sale form | No active rate exists for today's date + chosen purity | Go to **Gold Rates** and create one. |
| Customer balance is negative | A return was recorded for more than the original sale paid amount | Open **Sale Returns**, edit/delete the wrong return, or post a manual **Cash Transaction**. |
| Cashier can't open the Customers page | Permission `customer.view` not assigned to the cashier role | Admin → **Roles** → Cashier → tick `customer.view`. |
| EN/KH switch doesn't work | Caching of the locale cookie — log out and back in, or clear browser cookies | Already resolved in PR #3; refresh once. |

### 17.3 Frequently asked questions / សំណួរ​ដែល​សួរ​ច្រើន

**Q. Can I run two companies on one install?**
**EN.** Yes — create a second **Company** record and create users assigned to that company. Each user only sees data for their own company.
**ខ្មែរ.** បាន — បង្កើត​ក្រុមហ៊ុនទីពីរ ​ហើយ​ផ្ដល់​អ្នកប្រើ​ឲ្យ​ក្រុមហ៊ុន​នោះ។ អ្នកប្រើនីមួយៗឃើញតែទិន្នន័យក្រុមហ៊ុនរបស់ខ្លួន។

**Q. Can the cashier delete a sale?**
**EN.** Not by default — the seeded *Cashier* role has `sale.create` and `sale.update` but not `sale.delete`. If you really need this, edit the Cashier role and tick `sale.delete`. We recommend instead **cancelling** the sale (changing status to `cancelled`) so audit trail stays.
**ខ្មែរ.** តាម​លំនាំ​ដើម​មិន​បាន​ទេ — តួនាទី​ *Cashier* មាន `sale.create` និង `sale.update` ​ប៉ុន្តែ​មិន​មាន `sale.delete`។ បើ​ត្រូវ​ការ ​សូម​ប្ដូរ​​ស្ថានភាព​ការ​លក់​ជា `cancelled` ​ល្អ​ជាង។

**Q. How do I print an invoice?**
**EN.** Printable invoice templates are a planned feature; in this release sales can be exported to PDF by using the browser **Print** menu from the Sale detail page.
**ខ្មែរ.** ​គំរូ​​វិក្កយបត្រ​ដែល​បោះ​ពុម្ព​បាន​ជា​មុខ​ងារ​ដែល​​នឹង​ត្រូវ​បន្ថែម​នៅ​ពេល​ខាង​មុខ។ ​បច្ចុប្បន្ន​អាច​ប្រើ​មុខ​ងារ Print របស់ browser ​ដើម្បី​បោះ​ពុម្ព​ឯកសារ PDF។

**Q. Can I attach images to a product?**
**EN.** The product form has an `image_url` field. Host the image (e.g. on Cloudinary) and paste the URL. Direct upload is a planned future feature.
**ខ្មែរ.** ​​ទម្រង់​ផលិតផល​មាន​វាល​ `image_url`​។ ​ផ្ទុក​រូបភាព​ឲ្យ​បាន​ (ឧ. ​នៅ​លើ Cloudinary) ​ហើយ​ដាក់ URL។ ​ការ​ផ្ទុក​ឡើង​ដោយ​ផ្ទាល់​ត្រូវ​បាន​ដាក់​ផែន​ការ។

**Q. Where is the report module?**
**EN.** Per-page filters (search + date range + status) act as your reports today. Dashboard shows today's totals. Comprehensive PDF/Excel reports are a planned addition.
**ខ្មែរ.** ​ការ​​ច្រោះ​​នៅ​លើ​​ទំព័រ​​នីមួយៗ (ស្វែងរក + ​ជួរ​កាល​បរិច្ឆេទ + ​ស្ថានភាព) ​ដើរ​តួនាទី​ជា​របាយ​ការណ៍​សព្វ​ថ្ងៃ។ ​ផ្ទាំង​ដាន​​ដឹង​បង្ហាញ​​ការ​លក់​ថ្ងៃ​នេះ។ ​របាយ​ការណ៍ PDF/Excel ​ត្រូវ​បាន​ដាក់​ផែន​ការ។

---

## Appendix A — Sidebar Map
## បន្ថែម-ក ផែនទីម៉ឺនុយ

| Group (EN) | ផ្នែក (ខ្មែរ) | Sub-pages |
|---|---|---|
| Dashboard | ផ្ទាំងគ្រប់គ្រង | *(none)* |
| Organization | ស្ថាប័ន | Companies, Branches, Warehouses |
| Users & Roles | អ្នកប្រើ និងតួនាទី | Users, Roles, Permissions |
| Contacts | ទំនាក់ទំនង | Customers, Suppliers, Goldsmiths |
| Master Data | ទិន្នន័យសំខាន់ | Categories, Metal Types, Purities, Gemstones, Products |
| Inventory | ស្តុក | Inventory Items, Stock Movements, Stock Adjustments, Stock Transfers, Gold Rates |
| Purchases | ការទិញ | Purchases |
| Sales | ការលក់ | Sales, Sale Returns |
| Services | សេវាកម្ម | Installment Plans, Repair Orders, Custom Orders |
| Accounting | គណនេយ្យ | Expense Categories, Expenses, Cash Accounts, Cash Transactions |
| System | ប្រព័ន្ធ | Notifications, Settings, Activity Logs, Login Histories |

---

## Appendix B — Permission Slug Reference
## បន្ថែម-ខ បញ្ជីសិទ្ធិ

Every module exposes the same four permission slugs: `<module>.view`, `<module>.create`, `<module>.update`, `<module>.delete`. The seed creates 124 permissions in total. The table below lists each module slug; tick the four (or fewer) you need when building a custom role.

ម៉ូឌុលនីមួយៗ​មាន​សិទ្ធិ​ដូច​គ្នា​ 4: `<module>.view`, `<module>.create`, `<module>.update`, `<module>.delete`។ ​ការ​បង្កើត​ស្រាប់​មាន​សិទ្ធិ​សរុប 124។ ​បញ្ជី​ខាង​ក្រោម​បង្ហាញ​កូដ​ម៉ូឌុល។

| Module slug | EN page | ខ្មែរ |
|---|---|---|
| `company` | Companies | ក្រុមហ៊ុន |
| `branch` | Branches | សាខា |
| `warehouse` | Warehouses | ឃ្លាំង |
| `user` | Users | អ្នកប្រើ |
| `role` | Roles + Permissions | តួនាទី + សិទ្ធិ |
| `customer` | Customers | អតិថិជន |
| `supplier` | Suppliers | អ្នកផ្គត់ផ្គង់ |
| `goldsmith` | Goldsmiths | ជាងមាស |
| `category` | Categories | ប្រភេទ |
| `metal_type` | Metal Types | ប្រភេទលោហៈ |
| `purity` | Purities | ភាគរយលោហៈ |
| `gemstone` | Gemstones | ត្បូង |
| `product` | Products | ផលិតផល |
| `inventory` | Inventory Items | ទំនិញក្នុងស្តុក |
| `stock_movement` | Stock Movements | ការផ្លាស់ប្ដូរស្តុក |
| `stock_adjustment` | Stock Adjustments | កែតម្រូវស្តុក |
| `stock_transfer` | Stock Transfers | ផ្ទេរស្តុក |
| `gold_rate` | Gold Rates | តម្លៃមាស |
| `purchase` | Purchases | ការទិញ |
| `sale` | Sales | ការលក់ |
| `sale_return` | Sale Returns | ការប្រគល់ត្រឡប់ |
| `installment` | Installment Plans | ផែនការបង់រំលោះ |
| `repair` | Repair Orders | ការជួសជុល |
| `custom_order` | Custom Orders | ការបញ្ជាទិញពិសេស |
| `expense_category` | Expense Categories | ប្រភេទចំណាយ |
| `expense` | Expenses | ចំណាយ |
| `cash_account` | Cash Accounts | គណនីសាច់ប្រាក់ |
| `notification` | Notifications | ការជូនដំណឹង |
| `setting` | Settings | ការកំណត់ |
| `activity_log` | Activity Logs + Login Histories | កំណត់ហេតុ + ប្រវត្តិចូល |

> Wildcard syntax `module.*` grants all four actions for that module; `*.view` grants view access across every module.

---

*End of manual.*
*ចប់សៀវភៅណែនាំ។*
