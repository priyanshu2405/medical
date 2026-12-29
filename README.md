# Medical Store Website (UP FSDA Compliant) — Laravel 12

Public pharmacy website with a built-in **Store Owner Admin Panel** (`/admin`) for managing weekly medicine stock, bulk CSV uploads, Form 20/21/Schedule H1 licence details, and the registered pharmacist photo.

## Local Setup

Needs PHP 8.2+ and Composer.

1. Run `composer install`
2. Copy `.env.example` to `.env` and run `php artisan key:generate`
3. Run `php artisan migrate --seed` (creates SQLite database, seeds 15 sample medicines, store settings, and default admin account)
4. Run `php artisan serve` and open `http://127.0.0.1:8000`

*(On Windows, you can also double-click `setup.bat`.)*

## Store Owner Admin Panel (`/admin`)

- **Admin URL:** `/admin`
- **Default Email:** `admin@arogyasevamedical.in`
- **Default Password:** `Admin@12345` *(change immediately in **Store & License Settings**)*

From `/admin`, the store owner can:
- Add, edit, delete, or 1-click toggle medicines (`In Stock` / `Out of Stock`)
- **Bulk upload a CSV stock sheet** from Marg / Busy / Excel (`Append/Update` or `Replace All`) — automatically updates the website's **Last Updated** date
- Download the live stock list as CSV (`/stock-report.csv`)
- Edit firm name, proprietor, address, Form 20 / Form 21 / Schedule H1 licences, GSTIN, phone, hours, and upload a new **pharmacist photo**
- Toggle the **"Dummy website for proposal only"** watermark on/off in one click

## Traditional PHP Hosting (Hostinger / cPanel)

1. Upload the project files to your hosting account and point your domain's **document root** to `public/`.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, and configure your MySQL database in `.env` (or keep `DB_CONNECTION=sqlite` with `database/database.sqlite`).
3. Run:
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --seed --force
   ```
4. Sign in at `https://yourdomain.com/admin`, change the default password, update your real Form 20/21 details, upload the pharmacist photo, and disable the proposal watermark.

## Vercel Demo Note

On Vercel (read-only serverless disk), the public storefront (`/`) automatically falls back to `app/Support/StoreDefaults.php` so the proposal demo stays online without a database. Use Hostinger/cPanel (or a cloud MySQL/Postgres DB) when you need persistent `/admin` uploads.
