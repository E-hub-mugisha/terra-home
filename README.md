# Terra Home

Landing site for Terra, built with Laravel 12, Blade, Breeze (auth) and Bootstrap 5.

- `/` — Terra Home landing page (`resources/views/home.blade.php`)
- Marketplace → https://marketplace.terra.rw/
- Rent → https://rent.terra.rw/
- Brokerage → https://brokerage.terra.rw/
- `/about`, `/faq`, `/contact` — separate pages (`resources/views/pages/`). The contact form saves
  messages to the `contact_messages` table and emails them to `TERRA_CONTACT_INBOX`
  (set a real `MAIL_MAILER` in `.env`; the default `log` mailer only writes to `storage/logs`)
- `/login`, `/register`, `/dashboard`, `/profile` — Breeze auth, restyled with Bootstrap

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm run build        # or: npm run dev
php artisan serve
```

## Editing content

All page content (services, stats, FAQ, contact details, subdomain URLs) is in
`config/terra.php`. The subdomain URLs can be overridden in `.env` with
`TERRA_MARKETPLACE_URL`, `TERRA_RENT_URL` and `TERRA_BROKERAGE_URL`.

Brand colours and styles live in `resources/scss/app.scss` (Bootstrap variables at the top).

`static-html/` holds the earlier plain HTML version of the page.
