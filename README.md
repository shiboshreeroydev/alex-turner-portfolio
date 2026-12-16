# Alex Turner — 3D Designer Portfolio

A complete, dynamic portfolio website recreated from the reference video: dark
theme, huge typography, animated hero character, client logo marquee, colorful
3D gallery, outline-to-fill ABOUT ME, white SERVICES list, sticky stacked
PROJECTS cards, testimonial marquees, LET'S GET IN TOUCH contact form and a
colorful geometric footer.

**Stack:** PHP 8.2+ · Laravel 11.57.2 · MySQL · Tailwind CSS · vanilla JS ·
Font Awesome · Google Fonts (Archivo + Inter)

Everything on the homepage is **database-driven** and editable from the admin
panel — no code changes needed for content.

## Demo admin login

| | |
|---|---|
| URL | `/login` (then redirects to `/admin`) |
| Email | `admin@alex.local` |
| Password | `Admin@12345` |

> Change this password before putting the site online. (Create a new admin
> user / update the password hash, then delete the demo account.)

## Quick start on Windows XAMPP (PHP 8.2)

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and create a database
   named **`alex_portfolio`** (collation `utf8mb4_unicode_ci`).
3. Unzip this project anywhere, e.g. `C:\xampp\htdocs\alex-turner-portfolio`.
4. Double-click **`run-xampp.bat`** — it installs Composer packages, creates
   `.env`, generates the app key, runs migrations + seeders, links storage
   and starts the site at <http://localhost:8000>.
   (Composer must be installed: <https://getcomposer.org/download/>)

### Manual setup (any OS)

```bash
composer install
cp .env.example .env        # Windows: copy .env.example .env
# edit .env if your MySQL user/password differ (default: root / empty)
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve           # http://localhost:8000
```

`.env.example` defaults to MySQL database `alex_portfolio`. For a quick test
without MySQL you can switch `DB_CONNECTION=sqlite` in `.env` and create an
empty `database/database.sqlite` file.

## What you can manage in `/admin`

- **Dashboard** — content counts, unread messages, recent messages/projects
- **Client Logos** — name, tagline, icon or uploaded logo, website, order, visibility
- **Gallery Items** — title, category, artwork upload, order, visibility
- **Services** — numbered white-section list (title, description, icon)
- **Projects** — client, category, year, description, 2 images, live URL,
  auto slug; each project gets a public page at `/projects/{slug}`
- **Testimonials** — quote, name, company, role, avatar upload, star rating
- **Messages** — contact-form inbox: view, mark read, reply by email, delete
- **Site Settings** — hero headline, about text, section headings, email,
  phone, address, social links, SEO title/description

Image uploads are validated and stored in `storage/app/public/uploads`
(served through the `public/storage` symlink created by `storage:link`).

## Front-end features

- Animated SVG hero character whose **eyes follow your mouse**, floating idle animation
- Client-logo marquee + testimonial marquees (opposite directions, pause on hover)
- ABOUT ME headline that **fills white as you scroll**, floating 3D-style shapes
- Services rows that expand/highlight on hover and while scrolling
- **Sticky stacked project cards** that scale/darken as the next card covers them
- Scroll-reveal animations, animated counters, smooth scrolling, mobile menu
- Contact form with validation, honeypot + rate limiting, saved to the database,
  AngularJS-style slide-in toaster notifications
- SEO meta + Open Graph tags from Site Settings, accessible labels/focus states,
  `prefers-reduced-motion` support

## Notes / honest limits

- Tailwind CSS, Font Awesome and Google Fonts load from CDN, so the design
  needs an internet connection (the artwork, CSS and JS are local).
- All gallery/project/avatar artwork was **generated locally for this build**
  (abstract gradient art in `public/images`) and the hero character is an
  original SVG illustration — no frames or artwork were copied from the video.
  Replace them anytime from the admin panel.
- Seeded testimonials, clients and contact details come from the reference
  video's on-screen text; edit them in the admin panel before real use.

## Tests

```bash
php artisan test
```

Feature tests cover the homepage sections, project pages, contact form +
honeypot, admin login, CRUD for projects/services/testimonials, image upload,
settings editing and the message inbox.

See `docs/VIDEO-ANALYSIS.md` for how each part of the video maps to this build.
