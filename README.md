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

## Website preview

<p align="center">
  <img src="docs/website-preview.png" alt="Alex Turner portfolio website — homepage hero" width="100%">
</p>

<p align="center">
  <img src="public/images/og-image.jpg" alt="Alex Turner portfolio preview artwork" width="100%">
</p>

### Gallery artwork

<p align="center">
  <img src="public/images/gallery-1.jpg" alt="Gallery artwork 1" width="24%">
  <img src="public/images/gallery-2.jpg" alt="Gallery artwork 2" width="24%">
  <img src="public/images/gallery-3.jpg" alt="Gallery artwork 3" width="24%">
  <img src="public/images/gallery-4.jpg" alt="Gallery artwork 4" width="24%">
</p>
<p align="center">
  <img src="public/images/gallery-5.jpg" alt="Gallery artwork 5" width="24%">
  <img src="public/images/gallery-6.jpg" alt="Gallery artwork 6" width="24%">
  <img src="public/images/gallery-7.jpg" alt="Gallery artwork 7" width="24%">
  <img src="public/images/gallery-8.jpg" alt="Gallery artwork 8" width="24%">
</p>

### Project artwork

**Skyline Studios**

<p align="center">
  <img src="public/images/project-skyline-1.jpg" alt="Skyline Studios project 1" width="49%">
  <img src="public/images/project-skyline-2.jpg" alt="Skyline Studios project 2" width="49%">
</p>

**Pixel Forge**

<p align="center">
  <img src="public/images/project-pixelforge-1.jpg" alt="Pixel Forge project 1" width="49%">
  <img src="public/images/project-pixelforge-2.jpg" alt="Pixel Forge project 2" width="49%">
</p>

**MetaForm Creations**

<p align="center">
  <img src="public/images/project-metaform-1.jpg" alt="MetaForm Creations project 1" width="49%">
  <img src="public/images/project-metaform-2.jpg" alt="MetaForm Creations project 2" width="49%">
</p>

### Testimonial avatars

<p align="center">
  <img src="public/images/avatar-1.png" alt="Testimonial avatar 1" width="10%">
  <img src="public/images/avatar-2.png" alt="Testimonial avatar 2" width="10%">
  <img src="public/images/avatar-3.png" alt="Testimonial avatar 3" width="10%">
  <img src="public/images/avatar-4.png" alt="Testimonial avatar 4" width="10%">
  <img src="public/images/avatar-5.png" alt="Testimonial avatar 5" width="10%">
  <img src="public/images/avatar-6.png" alt="Testimonial avatar 6" width="10%">
  <img src="public/images/avatar-7.png" alt="Testimonial avatar 7" width="10%">
  <img src="public/images/avatar-8.png" alt="Testimonial avatar 8" width="10%">
  <img src="public/images/avatar-9.png" alt="Testimonial avatar 9" width="10%">
</p>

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
3. Clone or unzip this project anywhere, e.g. `C:\xampp\htdocs\alex-turner-portfolio`.
4. In a terminal inside the project folder, run the manual setup commands
   below (Composer must be installed: <https://getcomposer.org/download/>),
   then open <http://localhost:8000>.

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
