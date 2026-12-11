# KotobaNest V2 – Full Platform Upgrade

This upgrade is designed for the user's existing `kotobanest_final` project. It adds the new platform layer without intentionally deleting existing lessons or admin-edited content.

## What is included

- N5–N1 course-scoped learning: users see the active/enrolled course rather than all levels mixed together.
- Integrated vocabulary, kanji, grammar, reading and listening content inside each course.
- Sequential lesson access.
- Lesson exam after each lesson; passing unlocks the next lesson.
- Full progress report with lesson/exam/course metrics.
- Final course exam and certificate with verification code + PDF download.
- Randomized N5–N1 placement-test question bank.
- Premium course cards, localized price display and Stripe Checkout integration.
- Teacher registration, admin approval, teacher directory and tutor requests.
- Friends, direct messages, learner profiles, community posts, likes and comments.
- Premium login/register flow, 6-digit email verification and the existing password-reset flow.
- Admin curriculum fields for pricing, premium/certificate settings, objectives, summary, assignment, media and pass marks.
- Safe curriculum seeding: existing edited lessons are preserved and Reading/Listening are not changed back to "Coming Soon".
- Render Nginx route configuration and HTTPS proxy trust support.

## Windows – first upgrade

1. Back up the database before applying schema changes.
2. Copy the patch files over `C:\Users\akash\kotobanest_final`.
3. Double-click `APPLY_KOTOBANEST_V2.bat`.

The batch runs Composer/NPM, migrations, safe seeding, the N5–N1 upgrade command, dictionary/font import, Vite build, storage link and Laravel server.

## Manual commands

```bash
composer install
npm install
php artisan optimize:clear
php artisan migrate --force
php artisan db:seed --force
php artisan kotobanest:upgrade
php artisan dictionary:import
php artisan font:import-stroke-order
php artisan storage:link
npm run build
php artisan serve
```

## Render

The `scripts/05-platform-upgrade.sh` script runs after migration/seed/import scripts when the Docker image starts. The Dockerfile explicitly installs the custom Nginx server config so Laravel routes such as `/courses` and `/lessons` reach `public/index.php`.

For production use PostgreSQL instead of an ephemeral SQLite file. Set at minimum:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://YOUR-SERVICE.onrender.com
ASSET_URL=https://YOUR-SERVICE.onrender.com
DB_CONNECTION=pgsql
DB_HOST=...
DB_PORT=5432
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

## Real email

The application code can send the 6-digit verification code and Laravel password-reset emails, but a real SMTP provider must be configured with the `MAIL_*` variables in Render.

## Real payments

Set:

```env
STRIPE_KEY=pk_...
STRIPE_SECRET=sk_...
STRIPE_WEBHOOK_SECRET=whsec_...
```

Create a Stripe webhook endpoint pointing to:

`https://YOUR-DOMAIN/stripe/webhook`

Subscribe it at least to `checkout.session.completed`.

## Uploaded images/files on Render

Community image uploads use Laravel storage. Render's normal container filesystem is not durable across replacements/redeploys. For production, use a persistent disk or an object-storage filesystem before relying on user-uploaded images as permanent content.

## Copyright/content note

The course progression can be inspired by the structured pedagogical flow of well-known Japanese textbooks, but the included lesson text, dialogues, reading/listening material and exercises should remain KotobaNest-original rather than copying textbook pages or passages.
