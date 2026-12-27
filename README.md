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

`db:seed` loads only the required master data: admin login, settings, and categories.

4. Start the app:

```bash
php artisan serve
```

Open `http://127.0.0.1:8000`. Apache can also serve `http://localhost/model-dairy`.

## Demo seeder

Demo data is never loaded by `php artisan db:seed`. Run it only when you need sample employees, products, shops, and orders:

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

```bash
php artisan migrate --force
php artisan db:seed --force
```

This seeds the admin user, settings, and category master only. Run `php artisan load:demo` only if you also want sample demo data.

Point the live domain document root at `public/` when possible.
