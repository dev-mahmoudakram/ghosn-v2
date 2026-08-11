# Ghosn Al Tanmiya — Frontend Scaffold

Blade + SCSS + vanilla JS rebuild of the UX Pilot export. Drop these three
folders (`app/`, `resources/`, `routes/`) plus `vite.config.js` into a fresh
Laravel install, overwriting the matching files.

## 1. Create the Laravel project

```bash
composer create-project laravel/laravel ghosn-al-tanmiya
cd ghosn-al-tanmiya
```

## 2. Copy in this scaffold

From inside the extracted scaffold folder:

```bash
cp -r app/Http/Controllers/*.php   ../ghosn-al-tanmiya/app/Http/Controllers/
rm -rf ../ghosn-al-tanmiya/resources/views
cp -r resources/views              ../ghosn-al-tanmiya/resources/
cp -r resources/scss               ../ghosn-al-tanmiya/resources/
cp -r resources/js                 ../ghosn-al-tanmiya/resources/js   # merge, don't overwrite app.js blindly if you already edited it
cp routes/web.php                  ../ghosn-al-tanmiya/routes/web.php
cp vite.config.js                  ../ghosn-al-tanmiya/vite.config.js
```

(Or just unzip the scaffold on top of the project root — paths already match.)

## 3. Install JS deps + Sass

```bash
npm install
npm install -D sass
```

`laravel-vite-plugin` is already in a fresh Laravel install and auto-detects
`.scss` via the installed `sass` package — no extra Vite plugin needed.

## 4. Layout's @vite() entries

`resources/views/layouts/app.blade.php` already points at both entries:

```blade
@vite(['resources/scss/app.scss', 'resources/js/app.js'])
```

`app.js` doesn't import the SCSS itself — `vite.config.js` registers
`resources/scss/app.scss` as its own build input, so both have to be listed
here. If you ever see markup with no styles, this line is the first thing
to check.

## 5. Run it

```bash
composer install   # if not already run by create-project
php artisan serve
npm run dev         # separate terminal, for HMR
```

Visit `http://127.0.0.1:8000` — Dashboard loads first (`/`), sidebar links
route to the dummy Nurseries / Inventory / CRM / Sales / Procurement pages,
and every "Entry_*" screen is live at `/entries/{slug}` (e.g. `/entries/nursery`).

## 6. What's dummy and what to change later

- **Controllers** (`app/Http/Controllers/*.php`) return hard-coded arrays —
  swap for Eloquent models. The array *shape* each Blade view expects is
  documented as PHP array keys right in the controller, so the contract
  won't change when you wire up real data.
- **`EntryController::fieldSets()`** drives all 7 generic entry forms
  (nursery, supplier, purchase, purchase-invoice, delivery, sales-order,
  storefront) from one field-definition array — add/remove fields there
  instead of touching the Blade templates.
- **Routes** are all named (`dashboard`, `inventory.index`,
  `entries.nursery.create`, etc.) — nothing in the views uses raw URLs, so
  restructuring routes later won't break templates.
- **No auth/middleware** is wired up — add `auth` middleware to the route
  groups once login exists.

## Component reference

| Component | Path | Purpose |
|---|---|---|
| `x-layout.topbar` / `x-layout.sidebar` | `components/layout/` | App shell |
| `x-ui.stat-card` | `components/ui/` | KPI cards |
| `x-ui.badge` | `components/ui/` | Status pills |
| `x-ui.pagination` | `components/ui/` | Table pagination |
| `x-ui.filter-bar` | `components/ui/` | Search + filter row |
| `x-ui.tabs` | `components/ui/` | Tab switcher (needs `tabs.js`) |
| `x-table.media-cell` / `progress-cell` / `row-actions` | `components/table/` | Table cell patterns |
| `x-chart.area` / `ring` / `paired-bar` / `sparkline` | `components/chart/` | SVG charts, data-driven |
| `x-form.section` / `input` / `select` / `textarea` / `image-upload-grid` / `actions` | `components/form/` | Entry-form building blocks |

## SCSS

7-1-lite structure in `resources/scss/`: `abstracts` (variables/mixins) →
`base` → `layout` → `components` → `pages`, all imported through `app.scss`.
Colors/spacing/radii are the exact tokens from the export's Tailwind config.
Breakpoints: `xs` 320px (base, no media query needed), `sm` 480px, `md` 768px
(sidebar becomes a drawer below this), `xl` 1280px.

## JS

`resources/js/app.js` wires up five small modules (`sidebar`, `dropdown`,
`tabs`, `image-upload`, `filter-panel`) — no framework, no Alpine, each one
keyed off `data-*` attributes so Blade never needs inline `onclick`.
