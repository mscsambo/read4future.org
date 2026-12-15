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

## Deploy to read4future.org

Commit your changes and push them to `main` on GitHub. A Hostinger cron job checks `main` every five minutes and deploys a new commit after checking that Laravel can boot. The job builds new Composer dependencies when the Composer files change and checks the live homepage after deployment.

To deploy immediately, open **Advanced → Cron Jobs** in Hostinger and select **Run now** for `deploy-read4future.sh`. **View Output** shows the deployed commit or an error. Keep the production `.env` and runtime storage on the server.
