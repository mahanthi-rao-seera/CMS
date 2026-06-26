# CMS Platform — Developer Guide

This guide explains how the project is set up, how authentication works, and how to grow it into a full CMS. It is written for beginners using **XAMPP** on Windows.

---

## Table of contents

1. [What is a CMS?](#1-what-is-a-cms)
2. [What this project contains today](#2-what-this-project-contains-today)
3. [Prerequisites](#3-prerequisites)
4. [First-time setup](#4-first-time-setup)
5. [Project structure tour](#5-project-structure-tour)
6. [How authentication works](#6-how-authentication-works)
7. [Alpine.js and Tailwind CSS](#7-alpinejs-and-tailwind-css)
8. [Daily development workflow](#8-daily-development-workflow)
9. [Running with XAMPP Apache](#9-running-with-xampp-apache)
10. [CMS roadmap — what to build next](#10-cms-roadmap--what-to-build-next)
11. [Hosting and Cloudflare options](#11-hosting-and-cloudflare-options)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. What is a CMS?

A **Content Management System (CMS)** lets non-developers create, edit, and publish content (pages, blog posts, images) through a web-based admin panel — without writing code.

Examples you may know: WordPress, Drupal, Strapi.

A typical CMS has:

- **Admin panel** — login-protected area for editors
- **Content models** — pages, posts, categories, media
- **Public site** — what visitors see
- **Users and roles** — who can edit vs. only view

---

## 2. What this project contains today

This is **Phase 1** — the authenticated admin shell, not a full CMS yet.

| Feature | Status |
|---------|--------|
| Login / logout | Done |
| Registration | Done (enabled for learning) |
| Password reset | Done (Breeze default) |
| MySQL database | Done (`cms_platform`) |
| CMS admin dashboard | Done (placeholder) |
| Pages / posts CRUD | Not yet |
| Media library | Not yet |
| Roles & permissions | Not yet |

When you visit `/`, guests are sent to `/login`. Logged-in users go to `/dashboard` (labeled **CMS Admin**).

---

## 3. Prerequisites

Install and verify on your machine:

| Tool | Minimum | Your setup |
|------|---------|------------|
| PHP | 8.2+ | XAMPP PHP 8.2 |
| Composer | 2.x | `composer --version` |
| Node.js | 18+ | `node -v` |
| npm | 9+ | `npm -v` |
| XAMPP | Apache + MySQL | `c:\xampp8` |

Required PHP extensions (included in XAMPP): `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`.

---

## 4. First-time setup

### Step 1 — Start XAMPP MySQL

Open **XAMPP Control Panel** and start **MySQL**. Apache is optional if you use `php artisan serve`.

### Step 2 — Create the database

Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin) and create:

- **Database name:** `cms_platform`
- **Collation:** `utf8mb4_unicode_ci`

Or via command line:

```powershell
c:\xampp8\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS cms_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Step 3 — Configure environment

The `.env` file in the project root should contain:

```env
APP_NAME="CMS Platform"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_platform
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4 — Install dependencies and migrate

```powershell
cd c:\xampp8\htdocs\Demo\project

composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
npm install
```

### Step 5 — Run the app

```powershell
# Terminal 1
npm run dev

# Terminal 2
php artisan serve
```

Visit [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Default admin user (local development)

Seeded by `AdminUserSeeder`:

| Field | Value |
|-------|-------|
| Email | `admin@cms.local` |
| Password | `password` |

**Never use this password in production.**

You can also register a new account at `/register`.

---

## 5. Project structure tour

```
project/
├── app/
│   ├── Http/Controllers/     # Request handlers (including Auth/)
│   └── Models/               # User model (Eloquent ORM)
├── database/
│   ├── migrations/           # Database schema versions
│   └── seeders/              # Test data (AdminUserSeeder)
├── public/                   # Web root — only folder Apache exposes
├── resources/
│   ├── css/app.css           # Tailwind entry
│   ├── js/app.js             # Alpine.js entry
│   └── views/                # Blade templates
│       ├── auth/             # login, register, etc.
│       ├── layouts/          # navigation, app layout
│       └── dashboard.blade.php
├── routes/
│   ├── web.php               # Main routes (/, /dashboard)
│   └── auth.php              # Login, logout, register
├── .env                      # Local config (never commit secrets)
├── composer.json             # PHP dependencies
├── package.json              # Node dependencies
└── vite.config.js            # Asset bundler config
```

### Key concepts for beginners

| Folder / file | Role |
|---------------|------|
| `routes/web.php` | Maps URLs to code. Example: `GET /dashboard` → dashboard view |
| `app/Http/Controllers/` | PHP classes that handle form submissions and logic |
| `resources/views/` | HTML templates (Blade syntax: `{{ $variable }}`, `@if`, `@auth`) |
| `database/migrations/` | Define tables. Run `php artisan migrate` to apply |
| `public/` | Entry point (`index.php`). All requests go through here in production |

---

## 6. How authentication works

Laravel Breeze uses **session-based authentication**:

```mermaid
sequenceDiagram
    participant Browser
    participant Laravel
    participant MySQL

    Browser->>Laravel: POST /login (email, password)
    Laravel->>MySQL: Find user, verify password
    MySQL-->>Laravel: User record
    Laravel->>Laravel: Create session
    Laravel-->>Browser: Redirect to /dashboard + session cookie

    Browser->>Laravel: GET /dashboard (with cookie)
    Laravel->>Laravel: auth middleware checks session
    Laravel-->>Browser: CMS Admin page

    Browser->>Laravel: POST /logout
    Laravel->>Laravel: Destroy session
    Laravel-->>Browser: Redirect to /
```

### Important files

| File | Purpose |
|------|---------|
| `routes/auth.php` | Defines `/login`, `/logout`, `/register` |
| `app/Http/Controllers/Auth/AuthenticatedSessionController.php` | Handles login and logout |
| `resources/views/auth/login.blade.php` | Login form UI |
| `app/Models/User.php` | User database model |

### Middleware

- `guest` — only for visitors who are **not** logged in (login/register pages)
- `auth` — only for **logged-in** users (dashboard, profile)

The dashboard route in `routes/web.php`:

```php
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
```

If you are not logged in, Laravel redirects you to `/login`.

---

## 7. Alpine.js and Tailwind CSS

### Tailwind CSS

Utility-first CSS framework. Instead of writing custom CSS classes, you compose styles in HTML:

```html
<div class="bg-white p-6 rounded-lg shadow-sm">
```

- Styles live in Blade templates and `resources/css/app.css`
- Vite compiles Tailwind during `npm run dev` or `npm run build`
- Output goes to `public/build/`

### Alpine.js

Lightweight JavaScript for small interactions (dropdown menus, mobile nav toggle).

Example from `resources/views/layouts/navigation.blade.php`:

```html
<nav x-data="{ open: false }">
    <button @click="open = ! open">Menu</button>
    <div :class="{'block': open, 'hidden': ! open}">...</div>
</nav>
```

- `x-data` — component state
- `@click` — event handler
- `:class` — dynamic CSS classes

Alpine is imported in `resources/js/app.js` and loaded via Vite in the layout.

### Vite commands

| Command | When to use |
|---------|-------------|
| `npm run dev` | Development — hot reload, keep running |
| `npm run build` | Production — compiles minified assets |

If styles look broken, make sure `npm run dev` is running or you have run `npm run build`.

---

## 8. Daily development workflow

```powershell
# 1. Start MySQL in XAMPP

# 2. Terminal 1 — assets
cd c:\xampp8\htdocs\Demo\project
npm run dev

# 3. Terminal 2 — Laravel
php artisan serve
```

### Useful Artisan commands

| Command | Purpose |
|---------|---------|
| `php artisan route:list` | Show all URLs |
| `php artisan migrate` | Apply new migrations |
| `php artisan migrate:fresh --seed` | Reset DB and re-seed |
| `php artisan make:model Page -mcr` | Create model + migration + controller |
| `php artisan make:controller Admin/PageController` | New controller |
| `php artisan tinker` | Interactive PHP shell |

### Making changes

1. Edit a Blade view → refresh browser (Vite hot-reloads CSS/JS)
2. Edit a route or controller → refresh browser
3. Add a migration → `php artisan migrate`
4. Change `.env` → `php artisan config:clear`

---

## 9. Running with XAMPP Apache

For beginners, `php artisan serve` is simplest. When you want Apache instead:

### Option A — Virtual host (recommended)

1. Edit `c:\xampp8\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot "c:/xampp8/htdocs/Demo/project/public"
    ServerName cms.local
    <Directory "c:/xampp8/htdocs/Demo/project/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

2. Add to `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1 cms.local
```

3. Enable `mod_rewrite` in Apache (usually on in XAMPP).
4. Update `.env`: `APP_URL=http://cms.local`
5. Restart Apache in XAMPP.

### Option B — Subfolder (not recommended)

Laravel expects the document root to be `public/`. Pointing Apache to the project root requires extra `.htaccess` rules and is error-prone for beginners.

---

## 10. CMS roadmap — what to build next

Suggested order for growing this into a real CMS:

### Phase 2 — Admin layout

- Sidebar navigation (Pages, Posts, Settings)
- Reusable admin layout component
- Breadcrumbs

### Phase 3 — Pages module

```powershell
php artisan make:model Page -m
```

Add fields: `title`, `slug`, `content`, `status` (draft/published), `published_at`.

Build CRUD in `app/Http/Controllers/Admin/PageController.php`.

### Phase 4 — Posts module

Similar to pages, plus `category_id` and featured image.

### Phase 5 — Rich text editor

Integrate [Tiptap](https://tiptap.dev/) or [TinyMCE](https://www.tiny.cloud/) for WYSIWYG editing.

### Phase 6 — Media library

- `php artisan make:model Media -m`
- File uploads to `storage/app/public`
- `php artisan storage:link`

### Phase 7 — Roles and permissions

- Install [spatie/laravel-permission](https://github.com/spatie/laravel-permission)
- Roles: `admin`, `editor`, `viewer`
- Protect routes with `role:admin` middleware

### Phase 8 — Public frontend

- Public routes: `/blog/{slug}`, `/page/{slug}`
- Blade layouts separate from admin

---

## 11. Hosting and Cloudflare options

**Important:** Cloudflare Workers do **not** run traditional PHP/Laravel apps natively. You need a PHP runtime somewhere. Cloudflare is typically used as a **CDN and security layer in front of** your PHP host.

### Option A — Laravel Cloud (easiest Laravel + Cloudflare path)

[Laravel Cloud](https://cloud.laravel.com) is official managed hosting for Laravel.

- Connect your Git repository
- One-click deploy on `git push`
- MySQL/Postgres, Redis, storage included
- **Cloudflare CDN and WAF built in** — no separate Cloudflare setup

Best for: beginners who want production without managing servers.

### Option B — PHP host + Cloudflare proxy (most flexible)

Deploy Laravel to any PHP-capable host:

| Host type | Examples |
|-----------|----------|
| VPS | DigitalOcean, Hetzner, Linode |
| Managed Laravel | Laravel Forge, Ploi |
| PaaS | Railway, Render |
| Shared hosting | Any host with PHP 8.2+ and SSH |

Then put **Cloudflare** in front:

1. Add your domain to Cloudflare
2. Point DNS to your server (orange cloud = proxied)
3. Enable SSL: **Full (strict)**
4. Configure Laravel `TrustProxies` for Cloudflare IPs
5. Use Cloudflare for CDN caching of static assets, DDoS protection, WAF

Best for: full control, custom infrastructure.

### Option C — Cloudflare Workers only (not recommended for beginners)

Workers run JavaScript/WebAssembly at the edge, not PHP. Experimental projects (e.g. PHP via WASM) exist but have strict limits and are not suitable for a learning CMS.

### Production checklist (any host)

```powershell
composer install --optimize-autoloader --no-dev
npm ci && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

Set in production `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
```

---

## 12. Troubleshooting

### MySQL connection refused (`SQLSTATE[HY000] [2002]`)

- Start **MySQL** in XAMPP Control Panel
- Confirm `DB_HOST=127.0.0.1` and `DB_DATABASE=cms_platform` in `.env`

### Styles not loading / plain HTML

- Run `npm run dev` in a separate terminal, **or**
- Run `npm run build` once
- Hard-refresh browser (Ctrl+Shift+R)

### `No application encryption key`

```powershell
php artisan key:generate
```

### 419 Page Expired on login

- Session/cookie issue. Clear browser cookies for `127.0.0.1`
- Ensure `APP_URL` in `.env` matches the URL in your browser

### Permission errors on `storage/` or `bootstrap/cache/`

```powershell
# On Windows, ensure your user has write access to these folders
icacls storage /grant Users:F /T
icacls bootstrap\cache /grant Users:F /T
```

### `php artisan migrate` says table already exists

Database was partially migrated. Either:

```powershell
php artisan migrate:fresh --seed   # WARNING: deletes all data
```

Or fix manually in phpMyAdmin.

### Port 8000 already in use

```powershell
php artisan serve --port=8001
```

Update `APP_URL` accordingly.

---

## Quick reference — auth URLs

| URL | Method | Auth required |
|-----|--------|---------------|
| `/` | GET | No (redirects) |
| `/login` | GET, POST | Guest only |
| `/logout` | POST | Yes |
| `/register` | GET, POST | Guest only |
| `/dashboard` | GET | Yes |
| `/profile` | GET, PATCH, DELETE | Yes |
| `/forgot-password` | GET, POST | Guest only |

---

## Learning resources

- [Laravel 12 documentation](https://laravel.com/docs/12.x)
- [Laravel Breeze](https://laravel.com/docs/11.x/starter-kits#laravel-breeze)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Alpine.js](https://alpinejs.dev/start-here)

Happy building!
