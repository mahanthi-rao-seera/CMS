# CMS Platform

A beginner-friendly Content Management System foundation built with **Laravel 12**, **Laravel Breeze**, **Alpine.js**, and **Tailwind CSS**.

## Quick start

1. Start **MySQL** in XAMPP Control Panel.
2. Open two terminals in this folder (`c:\xampp8\htdocs\Demo\project`):

```powershell
# Terminal 1 — frontend assets (keep running)
npm run dev

# Terminal 2 — Laravel dev server
php artisan serve
```

3. Open [http://127.0.0.1:8000](http://127.0.0.1:8000)

| URL | Purpose |
|-----|---------|
| `/login` | Log in |
| `/register` | Create a new account |
| `/dashboard` | CMS admin panel (requires login) |

### Default admin account (local dev only)

After running `php artisan db:seed`:

- **Email:** `admin@cms.local`
- **Password:** `password`

## First-time setup

```powershell
composer install
cp .env.example .env   # if .env does not exist
php artisan key:generate

# Create database in phpMyAdmin: cms_platform
php artisan migrate
php artisan db:seed

npm install
npm run build
```

## Documentation

See the full guide: **[docs/DEVELOPER_GUIDE.md](docs/DEVELOPER_GUIDE.md)**

**Two GitHub accounts?** See **[docs/GITHUB_ACCOUNTS.md](docs/GITHUB_ACCOUNTS.md)** for SSH setup and switching.

Topics covered: project structure, authentication flow, daily workflow, XAMPP Apache setup, CMS roadmap, and Cloudflare hosting options.

## Tech stack

- Laravel 12
- Laravel Breeze (Blade + Alpine.js + Tailwind CSS)
- MySQL (XAMPP)
- Vite

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
