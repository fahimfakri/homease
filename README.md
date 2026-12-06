# HomeEase

Students and families in Malaysia often hunt for rentals through scattered WhatsApp groups and Facebook posts, where listings are unverified, duplicated, and hard to trust. **HomeEase** brings everything into one place: landlords publish listings with photos and rent details, an admin verifies each listing before it goes public, and tenants can search, compare, contact the landlord directly on WhatsApp, and send a simple rental request — all in a few clicks.

> Submitted for **ILMUcode: Jom Bina Hackathon** — Build Week, 1–8 December 2026.

## Live demo

**https://homease-0nfg.onrender.com**

Hosted on Render's free tier: the app sleeps when idle, so the **first load can take up to a minute**. Thank you for your patience!

## Features

### Tenants
- Browse the latest admin-verified listings on the home page, or search by location, property type, maximum rent, and gender preference, with sorting by newest or price
- View full listing details: photos, monthly rent in RM, property type (room / apartment / house), state, city, area, bedrooms, bathrooms, furnishing, gender preference, and availability date
- Contact the landlord via a **WhatsApp button** on each listing, without exposing the landlord's number on the page
- Send a rental request with move-in date (today or later), duration (1–24 months), and an optional message
- Track all requests with status badges (pending / accepted / rejected / cancelled), read the landlord's reply note, and cancel a pending request
- Message the landlord on WhatsApp once a request is accepted

### Landlords
- Create and manage listings with up to 6 photos each (JPG/PNG/WebP, auto-compressed to ~300 KB)
- Set rent, location, property type, rooms, furnishing, gender preference, and availability
- Be informed when a listing is awaiting verification, or read the admin's rejection reason when one is given
- Accept or reject rental requests with an optional note; editing key details re-triggers verification
- Notify a tenant on WhatsApp after accepting or rejecting their request

### Admin
- Review every new listing at a glance with photos and landlord info before it becomes public
- Approve or reject listings, with a required reason for rejections
- Contact the landlord on WhatsApp if clarification is needed

## How it works

1. **Search** — the tenant searches or filters verified, available listings.
2. **Listing** — the tenant opens a listing, checks photos, rent, and details.
3. **WhatsApp** — questions go straight to the landlord via a WhatsApp deep link.
4. **Request** — the tenant submits a rental request (move-in date, duration, message).
5. **Decision** — the landlord accepts or rejects the request with an optional note.
6. **Notification** — the tenant sees the decision and the note on their requests page, and can continue with the landlord on WhatsApp if accepted.

New listings stay hidden from the public until an admin verifies them. The app allows only one pending request per tenant per listing.

## Tech stack

- **Laravel 13** (PHP 8.3+) with **Blade** views — server-rendered, no SPA
- **Laravel Breeze** for authentication and profile scaffolding
- **Tailwind CSS** + **Alpine.js** for styling and interactivity
- **Microsoft SQL Server** managed with **SSMS** for local development; **PostgreSQL** in production
- **Docker** (multi-stage: Node/Vite build → PHP-Apache runtime) deployed on **Render**
- Listing photos are **stored in the database** (not the filesystem), so they survive free-tier hosting restarts

## Built with ILMUcode

HomeEase was built during Build Week with **ILMUcode** (model: `ilmu-glm-5.3`). Highlights of what it did:

- Implemented features end-to-end: roles and authorization, listing CRUD with photo uploads, admin verification workflow, rental requests with statuses, and the search/filter pages
- Wrote the **Pest test suite** (94 tests) covering auth, role access, browsing, listings, and rental requests
- Fixed **SQL Server / PostgreSQL compatibility**: bigint IDs returned as strings, binary photo storage per driver, LIKE-wildcard escaping, FK cascade restrictions, and driver-safe index creation
- Deployed to **Render**: multi-stage Dockerfile, `render.yaml` blueprint, PostgreSQL setup, and environment configuration

## Run locally

**Prerequisites:** PHP 8.3+ with `pdo_sqlsrv`, Composer, Node.js + npm, a SQL Server instance, and Git.

```bash
git clone https://github.com/<your-username>/homease.git
cd homease
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your SQL Server connection (never commit real credentials):

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=homease
DB_USERNAME=your_sqlsrv_user
DB_PASSWORD=your_sqlsrv_password

ADMIN_EMAIL=admin@homeease.test
ADMIN_PASSWORD=choose-a-dev-password
```

Then migrate, seed the admin account, and build the frontend:

```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
npm run build
```

Optionally add sample listings with `php artisan db:seed --class=SampleListingsSeeder` (local only). Serve the app with `php artisan serve`, register a tenant or landlord account, and log in as the seeded admin to verify listings.

## Testing

The test suite runs on **Pest** (default `sqlite` in-memory database, no SQL Server needed):

```bash
php vendor/bin/pest
```

Current status: **94 tests passing, 312 assertions**, across authentication, profile, role access, public browsing, property listing management, and rental request flows.

## Credits & licences

- [Meraki UI](https://merakiui.com) components (MIT) — UI design basis
- [Laravel](https://laravel.com) framework (MIT) and [Laravel Breeze](https://laravel.com/docs/starter-kits) (MIT)
- [Tailwind CSS](https://tailwindcss.com) (MIT) with the @tailwindcss/forms plugin
- [Alpine.js](https://alpinejs.dev) (MIT)
- Photos in demo listings are the uploader's own or from [Unsplash](https://unsplash.com)

## Author

**Muhammad Fahim bin Mohamad Fakri** — solo team
Universiti Sains Islam Malaysia (USIM)
