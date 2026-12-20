# Code Wave — Company Portfolio (Laravel + Blade)

A clean, professional portfolio website for **Code Wave — Global Software Solutions**.
Content is stored in MySQL (projects, services, settings). Plain CSS + vanilla JS — **no npm / Vite build step needed**.

## Pages
- `/` — Home: hero, stats, services, featured work, process, why us, tech stack
- `/projects` — Portfolio with category filters (Web / Mobile / Systems)
- `/projects/{slug}` — Case-study page for each project
- `/contact` — Contact form (validated, saved to DB, spam honeypot + rate limit)
- Custom 404 page

## Install

This is a complete Laravel 12 project. Only the `vendor/` folder isn't included
(it's never shipped; Composer downloads it).

Requirements: PHP 8.2+, Composer, MySQL (or SQLite).

```bash
cd codewave
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Create a database called `codewave` and set `DB_*` in `.env`, then:

```bash
php artisan migrate --seed      # creates the tables AND fills them with the site content
php artisan serve
```

Open http://127.0.0.1:8000

Run the tests with `php artisan test`.

### Deploying (Apache / NAS / shared hosting)
Point the web root at the `public/` folder; `public/.htaccess` handles routing.
Make `storage/` and `bootstrap/cache/` writable by the web server. In `.env`,
set `APP_ENV=production` and `APP_DEBUG=false`, then run `php artisan optimize`.

## Where the content comes from (database)
All site content is stored in the database:

| Table | What's in it |
|---|---|
| `projects` | portfolio projects (title, slug, category, client, year, image, colours, tech, features, `is_featured`, `is_published`, `sort_order`) |
| `services` | the services cards (icon, title, text, points, `is_active`, `sort_order`) |
| `settings` | key/value JSON: `name`, `tagline`, `contact`, `social`, `hero`, `stats`, `process`, `why`, `tech`, `categories` |
| `contact_messages` | messages sent from the contact form |

- Controllers load projects/services with Eloquent (`Project::published()->ordered()->get()` …).
- Site-wide values are read in Blade with the `setting()` helper, e.g. `setting('contact.email')`
  (defined in `app/helpers.php`, loaded once per request).
- The first 3 projects are marked `is_featured` and appear on the home page.

**The tables are empty until you seed them.** `php artisan migrate --seed` (or
`php artisan db:seed`) runs `ContentSeeder`, which copies the starter content from
`database/seeders/data/content.php` into the tables. The seeder is safe to run again:
it updates existing rows instead of duplicating them.

To change content, edit the rows directly (phpMyAdmin / TablePlus / tinker), or edit
`content.php` and re-run `php artisan db:seed --class=ContentSeeder`.

> Replace the placeholder email, phone, WhatsApp number, social links and stats with
> your real ones.

> If you already ran `composer install` before this version, run `composer dump-autoload`
> once so the `setting()` helper is loaded.

### Adding real project screenshots
Put an image in `public/images/projects/` and set the project's `image` column to
`images/projects/hr-system.jpg`. Without an image, a styled browser/phone mockup in the
project's colours (`color_from` / `color_to`) is shown. Set `device` to `phone` for
mobile apps and `browser` for web/systems.

## Contact messages
Messages are stored in the `contact_messages` table (model `App\Models\ContactMessage`).
To also get an email, configure `MAIL_*` in `.env` and uncomment the `Mail::to(...)`
line in `ContactController@store`.

## Structure
```
app/Http/Controllers/PageController.php      home, projects, project detail
app/Http/Controllers/ContactController.php   contact form
app/Http/Requests/ContactRequest.php          validation rules
app/Models/ContactMessage.php
app/Models/Project.php, Service.php, Setting.php
app/helpers.php                               setting() helper
database/migrations/                          projects, services, settings, contact_messages …
database/seeders/ContentSeeder.php            fills the tables
database/seeders/data/content.php             starter content used by the seeder
database/migrations/..._create_contact_messages_table.php
resources/views/layouts/app.blade.php
resources/views/partials/                     navbar, footer, icons, project card/visual
resources/views/pages/                        home, contact
resources/views/projects/                     index, show
resources/views/errors/404.blade.php
public/css/app.css   public/js/app.js   public/images/
```

## Brand
Colours are CSS variables at the top of `public/css/app.css`
(`--bg`, `--blue`, `--cyan`, `--grad` …). Fonts: Sora (headings) + Inter (body).
