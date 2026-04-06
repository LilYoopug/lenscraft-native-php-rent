# LensCraft Native PHP Procedural Conversion Implementation Plan

> **For agentic workers:** REQUIRED: Use superpowers:subagent-driven-development (if subagents available) or superpowers:executing-plans to implement this plan. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Convert the current static LensCraft rent mockup into a fully working native procedural PHP + MySQL project using the approved file tree, while preserving the current UI/UX and page behavior exactly.

**Architecture:** Keep every current mockup page as the visual source of truth and convert it 1:1 into top-level `.php` pages. Use procedural PHP includes for shared shells, database-backed query files under `data/`, form handlers under `process/`, and single-page dashboard shells for `admin.php` and `staff.php` that include section partials from `pages/`.

**Tech Stack:** Native procedural PHP, MySQL/MariaDB, Tailwind CDN, vanilla JavaScript, HTML/CSS, PHP sessions, PDO/MySQLi via `config/koneksi.php`

---

## File Structure

**Top-level application pages**
- Create: `index.php`
- Create: `login.php`
- Create: `register.php`
- Create: `forgot-password.php`
- Create: `logout.php`
- Create: `products.php`
- Create: `products-floating.php`
- Create: `product-detail.php`
- Create: `rentals.php`
- Create: `settings.php`
- Create: `admin.php`
- Create: `staff.php`

**Configuration**
- Create: `config/koneksi.php`
- Create: `config/base_url.php`

**Shared procedural includes**
- Create: `includes/header.php`
- Create: `includes/footer.php`
- Create: `includes/navbar-public.php`
- Create: `includes/navbar-user.php`
- Create: `includes/sidebar-admin.php`
- Create: `includes/sidebar-staff.php`
- Create: `includes/auth-check.php`
- Create: `includes/admin-check.php`
- Create: `includes/staff-check.php`
- Create: `includes/functions.php`
- Create: `includes/flash.php`

**Form/process handlers**
- Create: `process/login-process.php`
- Create: `process/register-process.php`
- Create: `process/forgot-password-process.php`
- Create: `process/profile-update-process.php`
- Create: `process/password-update-process.php`
- Create: `process/rental-create-process.php`
- Create: `process/rental-return-process.php`
- Create: `process/admin-user-tambah.php`
- Create: `process/admin-user-edit.php`
- Create: `process/admin-user-hapus.php`
- Create: `process/admin-kategori-tambah.php`
- Create: `process/admin-kategori-edit.php`
- Create: `process/admin-kategori-hapus.php`
- Create: `process/admin-produk-tambah.php`
- Create: `process/admin-produk-edit.php`
- Create: `process/admin-produk-hapus.php`
- Create: `process/admin-peminjaman-tambah.php`
- Create: `process/admin-peminjaman-edit.php`
- Create: `process/admin-peminjaman-hapus.php`
- Create: `process/admin-pengembalian-edit.php`
- Create: `process/staff-peminjaman-approve.php`
- Create: `process/staff-peminjaman-reject.php`
- Create: `process/staff-pengembalian-konfirmasi.php`

**Dashboard section partials**
- Create: `pages/admin/dashboard.php`
- Create: `pages/admin/users.php`
- Create: `pages/admin/categories.php`
- Create: `pages/admin/products.php`
- Create: `pages/admin/borrowings.php`
- Create: `pages/admin/returns.php`
- Create: `pages/admin/activity-log.php`
- Create: `pages/staff/dashboard.php`
- Create: `pages/staff/borrowings.php`
- Create: `pages/staff/returns.php`

**Database query/data helpers**
- Create: `data/users/admin-data.php`
- Create: `data/users/staff-data.php`
- Create: `data/users/customer-data.php`
- Create: `data/categories-data.php`
- Create: `data/products-data.php`
- Create: `data/rentals-data.php`
- Create: `data/returns-data.php`
- Create: `data/settings-data.php`
- Create: `data/activity-data.php`

**Assets**
- Create: `assets/css/custom.css`
- Create: `assets/js/main.js`
- Create: `assets/js/products.js`
- Create: `assets/js/product-detail.js`
- Create: `assets/js/rentals.js`
- Create: `assets/js/admin.js`
- Create: `assets/js/staff.js`
- Create: `assets/js/settings.js`
- Create/Move: `assets/images/*`

**Uploads**
- Create: `uploads/products/`

**Database**
- Create: `database/lenscraft.sql`
- Create: `database/seed-lenscraft.sql`

**Mockup source files to reference during conversion**
- Reference only: `index.html`
- Reference only: `login.html`
- Reference only: `register.html`
- Reference only: `forgot-password.html`
- Reference only: `products.html`
- Reference only: `products-floating.html`
- Reference only: `product-detail.html`
- Reference only: `rentals.html`
- Reference only: `settings.html`
- Reference only: `admin.html`
- Reference only: `staff.html`

## Chunk 1: Database And Shared Bootstrap

### Task 1: Build the procedural project foundation

**Files:**
- Create: `config/koneksi.php`
- Create: `config/base_url.php`
- Create: `includes/functions.php`
- Create: `includes/flash.php`
- Create: `includes/header.php`
- Create: `includes/footer.php`
- Create: `includes/navbar-public.php`
- Create: `includes/navbar-user.php`
- Create: `includes/sidebar-admin.php`
- Create: `includes/sidebar-staff.php`
- Create: `includes/auth-check.php`
- Create: `includes/admin-check.php`
- Create: `includes/staff-check.php`

- [ ] **Step 1: Inspect the current mockup files that define the shared shells**

Run:
```bash
for f in index.html login.html products.html rentals.html admin.html staff.html settings.html; do
  echo "===== $f ====="
  sed -n '1,220p' "$f"
done
```

Expected:
- the exact head markup, nav shells, sidebars, fonts, and inline styles are visible for extraction

- [ ] **Step 2: Create configuration bootstrap files**

Implement:
- `config/base_url.php` with a procedural `$base_url`
- `config/koneksi.php` with session-safe DB connection setup
- UTF-8 handling and clear connection failure response

Run:
```bash
php -l config/base_url.php
php -l config/koneksi.php
```

Expected:
- both files report `No syntax errors detected`

- [ ] **Step 3: Create shared helper files**

Implement:
- `includes/functions.php` for escaping, redirects, date formatting, currency formatting, current-user helpers, role checks, and asset URL helpers
- `includes/flash.php` for session flash messages

Run:
```bash
php -l includes/functions.php
php -l includes/flash.php
```

Expected:
- helper files parse cleanly

- [ ] **Step 4: Create the shared shell includes without changing visual output**

Implement:
- `includes/header.php` to render the exact `<head>` dependencies and open `<body>`
- `includes/footer.php` to close shared wrappers and output shared scripts when needed
- `includes/navbar-public.php`, `includes/navbar-user.php`, `includes/sidebar-admin.php`, `includes/sidebar-staff.php` using the current HTML as source

Run:
```bash
php -l includes/header.php
php -l includes/footer.php
php -l includes/navbar-public.php
php -l includes/navbar-user.php
php -l includes/sidebar-admin.php
php -l includes/sidebar-staff.php
```

Expected:
- all shell includes parse cleanly

- [ ] **Step 5: Create the auth and role guard includes**

Implement:
- `includes/auth-check.php` redirects guests to `login.php`
- `includes/admin-check.php` blocks non-admin users
- `includes/staff-check.php` blocks non-staff users

Run:
```bash
php -l includes/auth-check.php
php -l includes/admin-check.php
php -l includes/staff-check.php
```

Expected:
- all guard files parse cleanly

## Chunk 2: Database Schema And Seed Data

### Task 2: Replace mock data with real tables matching the current UI

**Files:**
- Create: `database/lenscraft.sql`
- Create: `database/seed-lenscraft.sql`
- Create: `data/users/admin-data.php`
- Create: `data/users/staff-data.php`
- Create: `data/users/customer-data.php`
- Create: `data/categories-data.php`
- Create: `data/products-data.php`
- Create: `data/rentals-data.php`
- Create: `data/returns-data.php`
- Create: `data/settings-data.php`
- Create: `data/activity-data.php`

- [ ] **Step 1: Inspect the mockup data models embedded in the current pages**

Run:
```bash
rg -n "const users =|const categories =|const inventory =|const products =|const rentals =|const returns =|const activity" admin.html staff.html products.html products-floating.html product-detail.html rentals.html settings.html
```

Expected:
- locations of the current hardcoded UI data are identified

- [ ] **Step 2: Write the SQL schema for the real app**

Implement tables:
- `users`
- `categories`
- `products`
- `rentals`
- `returns`
- `user_settings`
- `activity_log`
- `password_resets`

Include:
- primary keys
- foreign keys where safe
- role/status columns that match the dashboards
- image path storage for existing product visuals

- [ ] **Step 3: Seed the database to mirror the current mockup**

Implement:
- admin, staff, and customer accounts
- product categories
- products with image paths already used by the mockup
- borrowing and return records matching dashboard tables
- settings and activity entries for the current UI

- [ ] **Step 4: Create procedural data access files that query the database**

Implement:
- `data/*.php` files with procedural functions like `get_all_products()`, `get_product_by_id()`, `get_admin_users()`, `get_customer_rentals()`, `get_activity_logs()`
- all query files should require `config/koneksi.php` and `includes/functions.php`

Run:
```bash
find data -name '*.php' -print0 | xargs -0 -n1 php -l
```

Expected:
- every data file reports `No syntax errors detected`

## Chunk 3: Auth Pages And Session Flow

### Task 3: Convert the auth flow without altering the current UI

**Files:**
- Create: `login.php`
- Create: `register.php`
- Create: `forgot-password.php`
- Create: `logout.php`
- Create: `process/login-process.php`
- Create: `process/register-process.php`
- Create: `process/forgot-password-process.php`

- [ ] **Step 1: Convert each auth HTML page into its PHP equivalent**

Implement:
- preserve the exact page layout, styles, copy, and modal behavior
- replace hardcoded nav links and asset paths with PHP-safe paths
- render flash messages without moving or redesigning UI blocks

- [ ] **Step 2: Wire the forms to procedural process handlers**

Implement:
- `login.php` submits to `process/login-process.php`
- `register.php` submits to `process/register-process.php`
- `forgot-password.php` submits to `process/forgot-password-process.php`
- keep current button text, spacing, and form field layout exactly the same

- [ ] **Step 3: Implement the process handlers**

Implement:
- login by username/email + password
- register customer accounts with hashed passwords
- forgot-password placeholder flow that stores token or shows safe informational success state
- `logout.php` destroys session and redirects to `login.php`

Run:
```bash
php -l login.php
php -l register.php
php -l forgot-password.php
php -l logout.php
find process -maxdepth 1 -name '*process.php' -print0 | xargs -0 -n1 php -l
```

Expected:
- all auth pages and auth process files parse cleanly

- [ ] **Step 4: Manually verify the session flow**

Run:
```bash
php -S 127.0.0.1:8000
```

Check in browser:
- guest can open `login.php`, `register.php`, `forgot-password.php`
- successful login redirects by role
- logout clears session
- UI still matches the original auth pages

## Chunk 4: Public Storefront Pages

### Task 4: Convert landing and catalog pages with real database content

**Files:**
- Create: `index.php`
- Create: `products.php`
- Create: `products-floating.php`
- Create: `product-detail.php`
- Create: `assets/js/main.js`
- Create: `assets/js/products.js`
- Create: `assets/js/product-detail.js`
- Create/Move: `assets/images/*`

- [ ] **Step 1: Convert `index.html` into `index.php`**

Implement:
- preserve the current landing page exactly
- switch links to `.php`
- keep the existing visual structure and inline styles

- [ ] **Step 2: Convert `products.html` and `products-floating.html`**

Implement:
- load categories/products from the database
- preserve all filter/search/pagination containers and IDs
- keep the logged-out and logged-in shells visually identical to the current mockup

- [ ] **Step 3: Convert `product-detail.html`**

Implement:
- read product ID from query string
- render the exact product detail layout and related-products section
- keep current modal and CTA flow
- preserve the current logged-out redirect behavior to `login.php?product_id=...`

- [ ] **Step 4: Move page JavaScript into the approved asset files only where safe**

Implement:
- keep current logic intact
- update selectors and endpoints only where PHP conversion requires it
- avoid changing visual timing, layout, or control behavior

Run:
```bash
php -l index.php
php -l products.php
php -l products-floating.php
php -l product-detail.php
php -l data/products-data.php
```

Expected:
- storefront pages parse cleanly and product data functions load without syntax errors

## Chunk 5: Customer Rentals And Settings

### Task 5: Convert customer account pages with working forms and state

**Files:**
- Create: `rentals.php`
- Create: `settings.php`
- Create: `process/rental-create-process.php`
- Create: `process/rental-return-process.php`
- Create: `process/profile-update-process.php`
- Create: `process/password-update-process.php`
- Create: `assets/js/rentals.js`
- Create: `assets/js/settings.js`

- [ ] **Step 1: Convert `rentals.html` into `rentals.php`**

Implement:
- preserve tabs, filter dropdown, modal markup, floating nav, and current section ordering
- load rentals by logged-in customer from the database
- keep all current IDs used by the JavaScript

- [ ] **Step 2: Implement rental create and rental return flows**

Implement:
- `process/rental-create-process.php` creates rental records from the product detail page flow
- `process/rental-return-process.php` updates rental/return status and stock
- maintain the same success/error modal experience already shown in the UI

- [ ] **Step 3: Convert `settings.html` into `settings.php`**

Implement:
- preserve the single-page sectioned settings UI exactly
- populate profile/security/appearance/privacy state from database
- keep floating nav and existing section IDs intact

- [ ] **Step 4: Implement settings update handlers**

Implement:
- `process/profile-update-process.php`
- `process/password-update-process.php`
- keep appearance/privacy updates procedural even if they share one form post target later

Run:
```bash
php -l rentals.php
php -l settings.php
php -l process/rental-create-process.php
php -l process/rental-return-process.php
php -l process/profile-update-process.php
php -l process/password-update-process.php
```

Expected:
- customer account pages and process handlers parse cleanly

## Chunk 6: Admin Dashboard Shell And Partials

### Task 6: Keep `admin.php` as one dashboard page and move sections into partials

**Files:**
- Create: `admin.php`
- Create: `pages/admin/dashboard.php`
- Create: `pages/admin/users.php`
- Create: `pages/admin/categories.php`
- Create: `pages/admin/products.php`
- Create: `pages/admin/borrowings.php`
- Create: `pages/admin/returns.php`
- Create: `pages/admin/activity-log.php`
- Create: `process/admin-user-tambah.php`
- Create: `process/admin-user-edit.php`
- Create: `process/admin-user-hapus.php`
- Create: `process/admin-kategori-tambah.php`
- Create: `process/admin-kategori-edit.php`
- Create: `process/admin-kategori-hapus.php`
- Create: `process/admin-produk-tambah.php`
- Create: `process/admin-produk-edit.php`
- Create: `process/admin-produk-hapus.php`
- Create: `process/admin-peminjaman-tambah.php`
- Create: `process/admin-peminjaman-edit.php`
- Create: `process/admin-peminjaman-hapus.php`
- Create: `process/admin-pengembalian-edit.php`
- Create: `assets/js/admin.js`

- [ ] **Step 1: Convert the `admin.html` shell into `admin.php`**

Implement:
- keep the dashboard as one page with the current sidebar and JS-switched sections
- include the approved sidebar include and admin section partials
- preserve section IDs, modals, tables, and action-button locations exactly

- [ ] **Step 2: Split the admin sections into include partials**

Implement:
- `pages/admin/dashboard.php`
- `pages/admin/users.php`
- `pages/admin/categories.php`
- `pages/admin/products.php`
- `pages/admin/borrowings.php`
- `pages/admin/returns.php`
- `pages/admin/activity-log.php`

Requirement:
- partials must preserve the current markup from each section so the UI remains unchanged

- [ ] **Step 3: Implement admin CRUD process handlers**

Implement:
- user create/edit/delete
- category create/edit/delete
- product create/edit/delete
- borrowing create/edit/delete
- return edit/update

- [ ] **Step 4: Replace hardcoded dashboard arrays with data-file queries**

Implement:
- users, categories, inventory/products, borrowings, returns, and activity log all load from MySQL
- modal forms submit to `process/` files
- table rows still render the same columns and badges

Run:
```bash
php -l admin.php
find pages/admin -name '*.php' -print0 | xargs -0 -n1 php -l
find process -maxdepth 1 -name 'admin-*.php' -print0 | xargs -0 -n1 php -l
```

Expected:
- admin shell, partials, and handlers parse cleanly

## Chunk 7: Staff Dashboard Shell And Actions

### Task 7: Convert `staff.php` with the same one-page section behavior

**Files:**
- Create: `staff.php`
- Create: `pages/staff/dashboard.php`
- Create: `pages/staff/borrowings.php`
- Create: `pages/staff/returns.php`
- Create: `process/staff-peminjaman-approve.php`
- Create: `process/staff-peminjaman-reject.php`
- Create: `process/staff-pengembalian-konfirmasi.php`
- Create: `assets/js/staff.js`

- [ ] **Step 1: Convert the `staff.html` shell into `staff.php`**

Implement:
- preserve the exact layout, topbar, sidebar, section switching, tables, cards, and modal positions
- include the staff sidebar include and section partials

- [ ] **Step 2: Split staff dashboard sections into partials**

Implement:
- `pages/staff/dashboard.php`
- `pages/staff/borrowings.php`
- `pages/staff/returns.php`

- [ ] **Step 3: Implement staff operational actions**

Implement:
- approve borrowings
- reject borrowings
- confirm returns
- write activity log entries when staff actions change rental state

Run:
```bash
php -l staff.php
find pages/staff -name '*.php' -print0 | xargs -0 -n1 php -l
find process -maxdepth 1 -name 'staff-*.php' -print0 | xargs -0 -n1 php -l
```

Expected:
- staff shell, partials, and handlers parse cleanly

## Chunk 8: Asset Consolidation And Final Wiring

### Task 8: Finish asset moves and eliminate `.html` dependencies

**Files:**
- Create/Modify: `assets/css/custom.css`
- Create/Modify: `assets/js/main.js`
- Create/Modify: `assets/js/products.js`
- Create/Modify: `assets/js/product-detail.js`
- Create/Modify: `assets/js/rentals.js`
- Create/Modify: `assets/js/admin.js`
- Create/Modify: `assets/js/staff.js`
- Create/Modify: `assets/js/settings.js`
- Create/Move: `assets/images/*`
- Modify: all top-level `.php` pages

- [ ] **Step 1: Move image assets into the approved `assets/images/` directory**

Run:
```bash
find images -maxdepth 1 -type f | sort
```

Expected:
- all current image assets are listed for migration or copied into the new location

- [ ] **Step 2: Update page references to the final asset paths**

Implement:
- all image URLs, script URLs, and CSS links resolve through `assets/`
- no converted PHP page still points at `.html` routes

Run:
```bash
rg -n '\.html|images/' *.php includes pages assets/js
```

Expected:
- only intentional references remain

- [ ] **Step 3: Add minimal custom CSS only when the extracted UI needs it**

Implement:
- `assets/css/custom.css` should only hold support styles that are shared and safe
- do not redesign any page while centralizing styles

## Chunk 9: Verification

### Task 9: Verify syntax, routing, and UI preservation before claiming completion

**Files:**
- Verify: all `.php` files
- Verify: `database/lenscraft.sql`
- Verify: `database/seed-lenscraft.sql`

- [ ] **Step 1: Run PHP syntax verification on every PHP file**

Run:
```bash
find . -name '*.php' -not -path './docs/*' -print0 | xargs -0 -n1 php -l
```

Expected:
- every PHP file reports `No syntax errors detected`

- [ ] **Step 2: Import the schema and seed data into MySQL manually**

Run:
```bash
mysql -u root -p < database/lenscraft.sql
mysql -u root -p lenscraft < database/seed-lenscraft.sql
```

Expected:
- schema imports successfully
- seed imports without table or foreign-key errors

- [ ] **Step 3: Serve the project locally and click through every page**

Run:
```bash
php -S 127.0.0.1:8000
```

Check in browser:
- public pages render with the same UI as the current mockup
- login/register/forgot-password flows work
- customer browse, product detail, rent, rentals, and settings flows work
- admin dashboard sections load and CRUD submissions work
- staff dashboard sections load and approval/return flows work

- [ ] **Step 4: Verify the required mockup behaviors still exist**

Run:
```bash
rg -n "window.innerWidth < 1024|syncFloatingNavFooterState|return-modal|return-success-modal|error-modal|product_id" admin.php staff.php rentals.php settings.php product-detail.php products-floating.php
```

Expected:
- mobile sidebar guards still exist
- floating nav behavior hooks still exist
- rental/return modals still exist
- product login redirect hook still exists

- [ ] **Step 5: Compare converted pages against the original mockup page by page**

Manual comparison:
- `index.html` vs `index.php`
- `login.html` vs `login.php`
- `register.html` vs `register.php`
- `forgot-password.html` vs `forgot-password.php`
- `products.html` vs `products.php`
- `products-floating.html` vs `products-floating.php`
- `product-detail.html` vs `product-detail.php`
- `rentals.html` vs `rentals.php`
- `settings.html` vs `settings.php`
- `admin.html` vs `admin.php`
- `staff.html` vs `staff.php`

Acceptance rule:
- no intentional UI/UX deviation is allowed unless required to connect real PHP behavior

## Notes For Execution

- Keep edits small and page-batched to avoid timeout and to respect the local instruction not to rewrite everything at once.
- Preserve existing IDs, classes, modal markup, and JS hooks unless a PHP integration requirement makes a change unavoidable.
- Prefer procedural include flow over abstract architecture. This project should look and feel like a strong school-project implementation, not a framework rewrite.
- If the directory is not a git repository, skip commit steps and continue with local verification evidence instead.

