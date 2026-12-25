# Green Deahan Sport

The web platform behind Green Deahan Sport, a sports court contractor in Indonesia. One Laravel application serves three products:

- **Booking system:** a multi-tenant SaaS for sports venues (futsal, padel, badminton, tennis, mini soccer). Each venue gets its own subdomain or custom domain, a customer booking page, and an admin dashboard.
- **Corporate site:** company pages, gallery, blog, and tenant registration.
- **Online store:** a dropship catalog with cart, checkout, shipping rates, and order management.

## Tech Stack

| Area | Technology |
|---|---|
| Backend | PHP 8.4, Laravel 13 |
| Database | MySQL in production, SQLite by default for local development and tests |
| Frontend | React 19 and TypeScript through Inertia.js, with some Blade and Alpine.js pages |
| Styling | Tailwind CSS 3, Radix UI primitives |
| Build | Vite 8 |
| Payments | DOKU Checkout |
| Shipping rates | RajaOngkir, with Biteship as fallback |
| Email | Resend |
| File storage | Local disk or Cloudflare R2 (S3 compatible) |
| Monitoring | Laravel Pulse and a built-in error log viewer |

## Getting Started

### Requirements

- PHP 8.4 and Composer
- Node.js and npm
- SQLite or MySQL

### Installation

```bash
git clone https://github.com/Cuncis/green-deahan-booking.git
cd green-deahan-booking

composer install
npm install

cp .env.example .env
php artisan key:generate
```

The example environment uses SQLite. To use MySQL, set the `DB_*` values in `.env` before continuing.

```bash
php artisan migrate --seed
php artisan db:seed --class=TenantSeeder   # demo venues
php artisan wilayah:impor                  # Indonesian regions for checkout addresses
php artisan storage:link
php artisan superadmin:create              # platform administrator
```

Start the web server, queue listener, log viewer, and Vite together:

```bash
composer run dev
```

### Local Domains

The application selects a site by hostname. Modern browsers resolve `*.localhost` automatically, so no hosts file changes are needed.

| URL | Site |
|---|---|
| `http://greendeahan.localhost:8000` | Corporate site and store |
| `http://basic.localhost:8000` | Demo venue, Basic plan |
| `http://pro.localhost:8000` | Demo venue, Pro plan |
| `http://premium.localhost:8000` | Demo venue, Premium plan |

## Architecture

### Multi-Tenancy

The `IdentifikasiTenant` middleware matches the request hostname against `domain` or `custom_domain` in the `tenants` table and binds the active tenant to `app('tenant')`. Corporate, registration, and superadmin routes are excluded from it.

All tenants share one database. **Every query that touches tenant data must be filtered by `tenant_id`.**

### Plans and Features

Enabled features are stored per tenant in `tenant_fitur`. Check them on the server with `$tenant->punyaFitur('feature_name')` before returning data for a plan-specific feature. Presets are defined in `TenantFitur::presetUntukPaket()`.

| Feature | Basic | Pro | Premium |
|---|:---:|:---:|:---:|
| Online booking | Yes | Yes | Yes |
| WhatsApp notifications | Yes | Yes | Yes |
| Online payments | Yes | Yes | Yes |
| Down payments | | Yes | Yes |
| Promo codes | | Yes | Yes |
| Recurring bookings | | Yes | Yes |
| Ratings and reviews | | Yes | Yes |
| Revenue reports | | Yes | Yes |
| Multiple branches | | | Yes |
| Membership | | | Yes |
| Reminders | | | Yes |
| Staff management | | | Yes |
| Advanced analytics | | | Yes |
| Court limit | 1 | 3 | Unlimited |

### Double-Booking Prevention

Any operation that changes the status of a `jadwal_slot` row must run inside `DB::transaction()` with `lockForUpdate()`. Customer holds go through `SlotBookingService`, and a scheduled command releases expired holds every minute.

### Pricing and Payments

Prices, discounts, and shipping costs are always calculated on the server. Booking totals come from `HargaBookingService`, and payments are created through `PaymentService`. DOKU sends payment notifications to `/api/webhook/pembayaran`, where the signature and amount are verified.

### Time Zone

The application stores and displays times in `Asia/Jakarta`. Do not change `APP_TIMEZONE` once a database contains data.

## Project Structure

```text
app/
  Console/Commands/    Artisan commands
  Http/Controllers/    Tenant admin, superadmin, store, and public controllers
  Services/            Booking, pricing, payment, and shipping logic
database/              Migrations, factories, and seeders
resources/
  js/admin/            Tenant admin and superadmin dashboards (React)
  js/booking/          Customer booking page (React)
  js/pages/            Corporate site and store (React)
  views/               Blade views and Inertia root templates
routes/                Web, API, and scheduled command definitions
scripts/               Deployment script and cron configuration
tests/                 Feature and unit tests
```

Domain names in the code are in Indonesian, for example `lapangan` (court), `jadwal_slot` (time slot), `pembayaran` (payment), and `toko` (store).

## Artisan Commands

| Command | Description |
|---|---|
| `superadmin:create` | Create the single platform administrator |
| `tenant:list` | List all tenants |
| `tenant:activate {subdomain} {--paket=} {--perpanjang=365}` | Activate or extend a tenant, optionally changing its plan |
| `tenant:deactivate {subdomain}` | Deactivate a tenant |
| `tenant:invite {domain} {email} {role}` | Create a staff invitation link |
| `wilayah:impor` | Import Indonesian region data |

These commands run on a schedule:

| Command | Frequency | Description |
|---|---|---|
| `booking:lepas-slot-kadaluarsa` | Every minute | Release expired slot holds |
| `toko:kedaluwarsakan-pesanan` | Hourly | Expire unpaid store orders |
| `tenant:kirim-tagihan-perpanjangan` | Daily | Send renewal invoices |
| `tenant:nonaktifkan-tenant-kadaluarsa` | Daily | Warn, then deactivate, overdue tenants |

## Testing and Code Style

```bash
php artisan test --compact                    # full suite
php artisan test --compact --filter=TestName  # selected tests
vendor/bin/pint --dirty                       # format changed PHP files
```

Tests use an in-memory SQLite database. Include tests with every change and run Pint before committing PHP code.

## Configuration

See `.env.example` for every option. These need attention in production:

| Variable | Purpose |
|---|---|
| `MAIL_MAILER`, `RESEND_API_KEY` | Set the mailer to `resend`. Verification emails are not delivered while it is `log`. |
| `ADMIN_EMAIL` | Receives internal notifications such as new tenant registrations |
| `DOKU_ENV`, `DOKU_CLIENT_ID`, `DOKU_SECRET_KEY` | Payment gateway, in sandbox mode by default |
| `RAJAONGKIR_API_KEY`, `BITESHIP_API_KEY` | Shipping rates. Without either key, checkout uses `TOKO_ONGKIR_FLAT`. |
| `TOKO_PUBLIK`, `SISTEM_BOOKING_PUBLIK` | Show the store and booking product in menus and search engines |
| `FILESYSTEM_DISK`, `AWS_*` | Photo storage |

### Cloudflare R2

Use shared storage when running more than one server. Create an R2 bucket and S3 API token, enable public access or connect a custom domain, then set:

```dotenv
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=auto
AWS_BUCKET=your-bucket
AWS_ENDPOINT=https://<account_id>.r2.cloudflarestorage.com
AWS_URL=https://your-public-domain
AWS_USE_PATH_STYLE_ENDPOINT=true
```

`AWS_URL` is required because it is used to build public photo URLs.

## Deployment

The deployment script expects the application at `/var/www/green-deahan-booking`:

```bash
cd /var/www/green-deahan-booking
bash scripts/deploy.sh
```

It backs up the database, enables maintenance mode, pulls `main`, installs dependencies, builds assets, runs migrations, rebuilds caches, and reloads PHP-FPM. If a step fails after maintenance mode starts, the site stays in maintenance mode. Fix the problem, then run `sudo -u www-data php artisan up`.

### Background Jobs

Cron runs the scheduler and queue worker every minute. Install the configuration once per server:

```bash
sudo cp scripts/cron/green-deahan-booking /etc/cron.d/green-deahan-booking
sudo chmod 644 /etc/cron.d/green-deahan-booking
```

Queue output is written to `storage/logs/queue-worker.log`, and application logs to `storage/logs/`.

### Troubleshooting

If `git pull` reports `detected dubious ownership in repository`, run this as the deploying user:

```bash
git config --global --add safe.directory /var/www/green-deahan-booking
```

## License

Proprietary. For internal use by the Green Deahan team.
