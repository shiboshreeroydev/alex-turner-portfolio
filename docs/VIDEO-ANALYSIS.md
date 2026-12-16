# Video Analysis → Implementation Map

Source: user-uploaded 20.18s screen recording (720×1280) of a dark 3D-designer
portfolio for "Alex Turner" being scrolled on a laptop. Frames were extracted
and read to identify layout, copy and motion. **No video frames or artwork
were copied** — the layout/animations were recreated with original code, an
original SVG character, and locally generated abstract artwork.

| Video section | What the video shows | Implementation |
|---|---|---|
| Top nav | ABOUT · CUSTOMERS · PROJECTS · CONTACT on black | Fixed mix-blend nav (`layouts/app.blade.php`), smooth-scroll anchors, full-screen mobile menu |
| Hero | Huge "HI, I'M ALEX", left kicker text, big 3D character head overlapping the headline, purple/pink/orange gradient CONTACT ME pill | `clamp()` Archivo 900 headline with silver gradient, original animated SVG character (`partials/character.blade.php`) overlapping via negative margin, eyes follow mouse, floating idle animation, gradient pill (`.btn-gradient`) |
| Customers | Logo strip: ProtoSphere, Thelma Watson, Impact Creative, SCALER, PIXEL FORGE, VIOLETA RUBIN | DB-driven `client_logos`, infinite CSS marquee, icon + name + tagline (or uploaded logo) |
| Gallery | Colorful abstract 3D renders in rounded cards | DB-driven `gallery_items`, 8 locally generated gradient/blob artworks (`public/images/gallery-*.jpg`), hover zoom + caption reveal, staggered columns |
| About | Huge outlined "ABOUT ME" filling white on scroll, floating silver flower / blue crystal / red heart, paragraph + gradient pill | `-webkit-text-stroke` headline with scroll-progress background fill (`site.js`), CSS/SVG floating shapes, DB text, animated counters |
| Services | White rounded-top section, huge black SERVICES, numbered 01–05 list | DB-driven `services`, white rounded section, rows expand description + gradient number on hover/scroll |
| Projects | Black section, huge PROJECTS, sticky stacked cards, CLIENT name, LIVE PROJECT pill, two scene images | DB-driven `projects`, `position: sticky` cards that scale/darken as next covers (JS), public detail page `/projects/{slug}` |
| Testimonials | "What Clients Are Saying", dark cards in moving rows, avatar + quote + name/company | DB-driven `testimonials` (9 seeded), two marquee rows moving opposite directions, pause on hover, star ratings |
| Contact | White section, huge LET'S GET IN TOUCH, alex@3dturner.com, purple knot + gold bolt shapes, form + SEND outline pill | DB settings for heading/email, CSS knot + Font Awesome bolt, validated form → `contact_messages` table, honeypot + throttle, toaster |
| Footer | ALEX TURNER outlined, SOCIAL / CONTACT columns, row of colorful geometric shapes | Outlined name (fills on hover), DB socials/contact, inline SVG shape strip (purple X, dots, arc, chevrons, semicircle, triangle, ring) |

## Dynamic layer added (not visible in video, requested by user)

- Laravel 11 + MySQL + Tailwind CSS + JS, PHP 8.2 / XAMPP-ready zip
- Models/migrations/seeders: User, Setting, ClientLogo, GalleryItem, Service,
  Project, Testimonial, ContactMessage (sort order + active flags)
- Admin panel `/admin`: login/logout, dashboard, full CRUD with image upload,
  settings editor, messages inbox, toaster notifications, delete confirmations
- SEO/OG meta from settings, responsive layout, accessibility basics
