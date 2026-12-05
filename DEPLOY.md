# Deploying HomeEase to Render (free tier)

This app deploys as a Docker web service with a managed PostgreSQL database.
Photos live in the database (Render's free filesystem is wiped on restarts),
so nothing user-generated is lost when the container recycles.

## One-time setup

1. Push this repository to GitHub/GitLab.
2. In the Render dashboard, choose **New → Blueprint**, point it at the repo.
   Render reads `render.yaml` and creates:
   - `homease` — free Docker web service (PHP 8.4 + Apache, built from `Dockerfile`)
   - `homease-db` — free PostgreSQL database
3. During blueprint creation, Render asks for the value of each `sync: false`
   secret. Set:

   | Env var | Value |
   |---|---|
   | `APP_KEY` | Generate locally (see below) and paste it in |
   | `ADMIN_EMAIL` | The admin login email, e.g. `admin@yourdomain.com` |
   | `ADMIN_PASSWORD` | A strong password (min 8 chars) |

   Leave other env vars as defined in `render.yaml`.

### Generating APP_KEY

Run locally and copy the output (base64, starts with `base64:`):

```sh
php artisan key:generate --show
```

Set it as the `APP_KEY` secret in Render.

## What the blueprint sets

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_TIMEZONE=Asia/Kuala_Lumpur`
- `DB_CONNECTION=pgsql` with `DB_HOST/PORT/DATABASE/USERNAME/PASSWORD` linked
  from the `homease-db` database and `DB_SSLMODE=require`
- `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`
- `MAIL_MAILER=log` (emails go to container logs; configure SMTP later if needed)
- `LOG_CHANNEL=stderr` (log lines appear in the Render dashboard log stream)

## Startup sequence (per deploy/restart)

`start-container.sh` runs on every boot:

1. Apache re-binds to Render's `PORT` (default 10000)
2. `php artisan config:cache && route:cache && view:cache`
3. `php artisan migrate --force`
4. `php artisan db:seed --class=AdminUserSeeder --force`
5. Apache starts; `/up` is the health check endpoint

Because Render's free plan has no Shell access, the admin seeder runs on
every boot instead of being run manually. It is safe to re-run: it uses
`updateOrCreate`, so an existing admin keeps its role and only the
password is refreshed. If `ADMIN_EMAIL`/`ADMIN_PASSWORD` are missing, it
logs a warning and skips. The sample-listings seeder is never run in
production (it refuses when `APP_ENV=production`).

## After the first deploy

- Visit `https://homease.onrender.com/up` — a 200 means the app and database
  are healthy.
- Log in as the admin (`ADMIN_EMAIL`/`ADMIN_PASSWORD`) to verify listing
  approval etc.
- Every push to the tracked branch redeploys automatically.

## Local development stays on SQL Server

The repository keeps `DB_CONNECTION=sqlsrv` locally; the Docker deployment
receives `DB_CONNECTION=pgsql` from the blueprint. Migrations and the location
search are written to work on both. No local `.env` changes are needed to deploy.
