# Rathinam College of Physiotherapy — Laravel site

Static Laravel (Blade) version of rathinamphysiotherapy.ac.in, using the layout system of
rathinamglobal.edu.in (announcement bar, institutions bar, sticky header with mega-menu,
hero slider, stat cards, rounded dark panels, footer, floating Enquire widget) in the RCP blue (`#007CCF`).

## Run
```bash
composer install
cp .env.example .env && php artisan key:generate   # skip if .env already exists
php artisan serve --host=0.0.0.0 --port=8006        # http://192.168.0.247:8006
```
No database is needed (sessions/cache use files).

## Where things are
| What | File |
|---|---|
| Pages | `resources/views/{home,about,academics,infrastructure,admission,careers,events,achievements}.blade.php` |
| Header / footer / widget / CTA | `resources/views/partials/*`, layout in `resources/views/layouts/app.blade.php` |
| Contact details, links, facilities, brochure URL | `config/rcp.php` |
| Events gallery (sections + photos) | `config/gallery.php` |
| Colours & all styling | `public/css/rcp.css` (`:root` variables at the top) |
| Slider, menu, widget, gallery filter | `public/js/rcp.js` |
| Images (copied from the live site) | `public/images/` |

## To fill in (empty on the live site too)
- **Brochure** link: set `brochure` in `config/rcp.php` (currently `#`, same as the live site).
- **Careers** and **Achievements** pages: placeholder blocks, see the `NOTE` comments in the views.
- **Admission Procedure**: the live page shows "certificates must be produced" but no list; add it in `admission.blade.php`.
- **Our Faculty** (heading only on the live site) and **Our Videos** (no videos) were left out.
