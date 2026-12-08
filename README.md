# Travel & Tours Website (Laravel 13)

A complete travel agency website built from the designer's mockups (home ×2, about, destinations, destination detail,
tour list, tour detail, blog, blog detail, contact), with customer accounts, online booking and a full admin panel.

No Node/Vite build step is needed: styles and scripts are plain files in `public/css` and `public/js`.

## Quick start

```bash
composer install
cp .env.example .env          # then set DB_* if you use MySQL instead of SQLite
php artisan key:generate
php artisan migrate --seed    # creates tables + demo content
php artisan storage:link      # makes uploaded images public
php artisan serve
```

Open http://localhost:8000. The admin panel is at **/admin**. The demo admin and customer logins are listed at the
top of `database/seeders/DatabaseSeeder.php`. **Change the admin password (Admin → Users) before going live.**

Run the tests with `php artisan test`.

## What's on the public site

| Page | URL | Notes |
|---|---|---|
| Home | `/` | Two layouts (Admin → Settings → Home Page). Each section can be switched on/off. |
| About | `/about` | Text/images from Settings; features, team, testimonials and partners from their own admin sections. |
| Destinations | `/destinations`, `/destinations/{slug}` | Mosaic grid; detail page with gallery lightbox, map, weather, basic info, tours & activities. |
| Tours | `/tours`, `/tours/{slug}` | Search, price range, category/destination/rating filters, sorting, pagination. Detail page with gallery, video, itinerary, availability calendar, map, reviews, live price calculator. |
| Booking | checkout → `/bookings/{ref}` | Guests or logged-in customers can book; bookings start as *pending*. |
| Blog | `/blog`, `/blog/{slug}` | Search, categories, tags, recent posts, gallery, share buttons, author box, prev/next, comments. |
| Pages | `/p/{slug}` | Any extra page (Data Policy, FAQ…) created in Admin → Pages, shown in the "Pages" menu. |
| Contact | `/contact` | Messages land in Admin → Contact Messages. |
| Account | `/login`, `/register`, `/account` | Customers see their bookings, wishlist (heart buttons) and profile. |

Reviews and blog comments are held for approval. The newsletter form saves subscribers (export as CSV from the admin).

## Admin panel (`/admin`)

* **Dashboard**: revenue, bookings chart, items needing attention, most booked tours.
* **Travel**: Tours & Activities, Destinations, Tour Types, Bookings (change status), Reviews (approve).
* **Blog**: Posts (rich-text editor), Categories, Comments (approve).
* **Content**: Pages, "Why Choose Us" features, Team, Testimonials, Partners.
* **Audience**: Contact Messages, Newsletter subscribers, Users (customers and admins).
* **Site settings**: site name, logo, colours, currency, contact details, social links, every home/about page text and
  image, page banners, home layout and section toggles.

Every list has search, filters, bulk actions (delete / toggle flags) and CSV export. Images can be uploaded or pasted as URLs.

### Adding a new admin section

Admin sections are defined declaratively. To manage a new model:

1. Create the model and migration.
2. Add a class in `app/Admin/Resources/` extending `App\Admin\Resource` with `fields()` and `columns()`
   (see `TourResource` for every field type: text, number, select, belongsToMany, image, gallery, lines, repeater, editor…).
3. Register it in `app/Admin/ResourceRegistry.php` (`all()` and `menu()`).

New site settings: add a default and a form field in `config/site.php`, then read it anywhere with `setting('key')`.

## Going live checklist

* `APP_ENV=production`, `APP_DEBUG=false`, correct `APP_URL`.
* Use MySQL/PostgreSQL if you prefer (set `DB_CONNECTION` etc. in `.env`, then `php artisan migrate --seed` or without `--seed` for an empty site).
* Configure `MAIL_*` if you later add booking emails.
* Replace the demo images (they are hot-linked from Unsplash) by uploading your own in the admin.
* `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
