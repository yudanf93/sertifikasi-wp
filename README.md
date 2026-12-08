# Fresh Consultant — Custom WordPress Theme & Core Plugin

Custom Classic WordPress Theme (`fresh`) and companion domain plugin (`fresh-core`) for the Fresh Consultant technical test.

## Stack

- **WordPress**: Classic Custom Theme (native PHP, WordPress APIs)
- **Containerization**: Docker Compose (`wordpress:php8.3-apache`, `mysql:8.4`, `adminer:4`)
- **Frontend Build**: Vite 6, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js 3
- **Animations & UI**: GSAP (`ScrollTrigger`, `SplitText`), Motion (`animate`, `inView`, `stagger`, `hover`), Lenis, Lucide icons, SweetAlert2

## Repository Structure

```text
/
├── agent.md
├── assets/template/         # Immutable design references (excluded from runtime ZIP)
├── compose.yaml
├── .env.example
├── .gitignore
├── README.md
├── plugins/fresh-core/      # Companion plugin: CPT, taxonomies, custom tables, REST API, admin UI, seeder
└── theme/                   # Classic WordPress theme (fresh)
    ├── assets/              # CSS, JS modules, temporary SVG assets
    ├── dist/                # Compiled production assets (tracked in Git)
    ├── inc/
    ├── template-parts/
    ├── archive-training.php
    ├── single-training.php
    └── page-pendaftaran.php
```

## Quick Start (Docker)

1. Copy `.env.example` to `.env` and set your local passwords:
   ```sh
   cp .env.example .env
   ```
2. Start services:
   ```sh
   docker compose up -d
   ```
3. Access services:
   - **WordPress**: http://localhost:8080
   - **WP Admin**: http://localhost:8080/wp-admin/
   - **Adminer**: http://localhost:8081 (Server: `mysql`, DB: `fresh_db`)

## WordPress Setup & Activation

1. Complete the WordPress installation at `http://localhost:8080`.
2. In **Plugins**, activate **Fresh Core** (`fresh-core`).
3. In **Appearance → Themes**, activate **Fresh Consultant** (`fresh`).
4. In **Settings → Permalinks**, select **Post name** (`/%postname%/`) and save.
5. Create a page titled **Pendaftaran Pelatihan** with slug `pendaftaran` and template **Pendaftaran Pelatihan** (`page-pendaftaran.php`) — or run the seeder below which creates it automatically.

## Demo Data Seeding

The `fresh-core` plugin provides an idempotent seeder (`fresh_core_seed_demo_data()`) that creates:
- Taxonomies (`training_category`, `training_delivery`, `training_certification`, `training_location`)
- 28 sample trainings (14 *Sertifikasi*, 14 *Non Sertifikasi*) with curriculum groups, requirements, facilities, training methods, and 2 upcoming schedules each
- The `/pendaftaran/` page assigned to `page-pendaftaran.php`

Run via WP-CLI (if installed):
```sh
wp fresh seed
```
Or via PHP inside the WordPress container:
```sh
docker compose exec -T wordpress php -r "require '/var/www/html/wp-load.php'; fresh_core_seed_demo_data();"
```

## Frontend Build (Vite)

Production assets in `theme/dist/` are tracked in Git so Docker works immediately without Node.js. To rebuild locally:
```sh
cd theme
npm ci
npm run build
```

## Admin Usage

- **Pelatihan → Semua Pelatihan**: Create/edit trainings, assign taxonomies (`Kategori`, `Metode Pelaksanaan`, `Jenis Sertifikasi`, `Lokasi`), fill meta boxes (certification note, curriculum groups, requirements, facilities, training methods), and add/delete schedules.
- **Pelatihan → Jadwal Pelatihan**: View and manage all schedules across trainings; schedule cities automatically sync with `training_location`.
- **Pelatihan → Pendaftaran**: Review submissions from both the sidebar form and `/pendaftaran/` multi-step form, filter by status, and update status (`pending`, `processed`, `rejected`).

## Security & REST Endpoint

- Public submission endpoint: `POST /wp-json/fresh/v1/registrations`
- Includes server-side field validation, `training_id` title resolution, honeypot field (`hp_website`), IP-hashed transient rate limiting (5 requests / 10 minutes), `$wpdb->insert()` prepared writes, and admin-only (`manage_options`) registration listing/status updates.

## Documented Assumptions

1. **Multi-step registration Steps 2 & 3**: Only Step 1 was provided in `Design1.3.webp`. Steps 2 (*Data Kontak Penanggung Jawab*) and 3 (*Pesan & Konfirmasi Pendaftaran*) implement the proposed interim flow.
2. **Temporary visual assets**: Original photography and brand logos were not bundled; clean SVG placeholders in `theme/assets/images/` are used and documented as temporary assets.
3. **Detail page CTA**: Clicking *Daftar Pelatihan Sekarang* on `/pelatihan/{slug}/` smoothly scrolls to `#daftar-sidebar` with the current training prefilled.
4. **Unresolved nav/footer links**: Header/footer links outside the 3 in-scope routes use WordPress menus when configured, or anchor placeholders (`#tentang-kami`, `#artikel`, `#aktivitas`).

## Verification Evidence

- `docker compose config --quiet` — passed
- `php -l` on all 25 PHP files in `plugins/fresh-core/` and `theme/` inside `wordpress:php8.3-apache` — 0 syntax errors
- `npm run build` in `theme/` — compiled `dist/manifest.json`, `styles-*.css` (37.09 kB), `app-*.js` (359.93 kB)
- HTTP 200 & asset checks on `/pelatihan/`, `/pelatihan/pembinaan-dan-sertifikasi-tenaga-kerja-bangunan-tinggi-tkbt-tingkat-2-by-kemnaker-ri/`, and `/pendaftaran/` — passed with no PHP warnings/errors
- Catalog search/filter (`/pelatihan/?q=TKBT`) and pagination (`/pelatihan/?cert_page=2`) — verified
- REST API `POST /wp-json/fresh/v1/registrations`: invalid payload returned HTTP `422`; valid payload returned HTTP `201` with persisted record

## Release Packaging

To generate clean installable ZIPs (excluding `node_modules`, `.env`, dumps, and `assets/template/`):
- `release/fresh-theme.zip` (installable theme)
- `release/fresh-core.zip` (required companion plugin)
