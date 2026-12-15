# read4future.org

Laravel website for Reading for the Future, an organization supporting village reading and schools.

## Run locally

You’ll need PHP 8.2 or later and Composer. From the repository root:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve
```

Open <http://localhost:8000>. The contact form is disabled by default. To enable it on a deployed site, set `FOUNDATION_CONTACT_FORM_ENABLED=true` and configure the mail transport in that site's `.env`.
