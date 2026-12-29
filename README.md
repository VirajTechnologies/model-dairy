# Kotha's Phani

Field-sales billing app for admin and employee login.

## Local setup

1. Copy `.env.example` to `.env` and set the MySQL database (`kothas_phani`).
2. Install dependencies and generate the app key:

```bash
composer install
php artisan key:generate
```

3. Run migrations and seeders:

```bash
php artisan migrate
php artisan db:seed
```

`db:seed` loads only the required master data: admin login, settings, categories, units, and the client product catalog. Existing product prices are not overwritten on later seed runs.

4. Start the app:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`. Apache can also serve `http://localhost/model-dairy`.

## Demo seeder

Demo data is never loaded by `php artisan db:seed`. Run it only when you need sample employees, extra demo products, shops, and orders:

```bash
php artisan load:demo
```

To rebuild local demo data from scratch:

```bash
php artisan migrate:fresh --seed
php artisan load:demo
```

Use `migrate:fresh` only on local or test. Do not run it on live.

### Demo logins

Employee accounts come from `DemoSeeder`:

| Login | PIN |
| --- | --- |
| EMP-104 | 4829 |
| EMP-105 | 1234 |
| EMP-106 | 1234 |
| EMP-107 | 1234 (inactive) |

Admin login comes from `DatabaseSeeder`:

| Email | Password |
| --- | --- |
| admin@kothasphani.com | Admin@123 |

## Live server

GitHub Actions deploys `main` to Hostinger over SSH:

`domains/kpvijayafoods.in/public_html`

Live site: `https://kpvijayafoods.in`

Keep the live `.env` on the server. The workflow never uploads or overwrites it.

Each deploy runs:

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

`db:seed` loads the admin user, settings, category master, unit master, and client products. Existing product MRP and selling prices are left unchanged. While live is still in team testing and has no customers, `migrate:fresh --seed` can be used to rebuild. Do not run `php artisan load:demo` on live.

Required GitHub Actions secrets: `SSH_HOST`, `SSH_PORT`, `SSH_USER`, `SSH_PRIVATE_KEY`.

The site document root is `public_html`. The root `index.php` and `.htaccess` send requests into `public/`. Pointing the domain at `public/` is still preferred when Hostinger allows it.
