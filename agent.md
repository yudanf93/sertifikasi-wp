# AGENT.md — Fresh Consultant WordPress Theme

## 1. Mission
Build a functional, responsive, custom WordPress theme for the Fresh Consultant technical test. Match the supplied design references closely and deliver working data-driven pages, not static mockups. Prioritize functional correctness, design fidelity, accessibility, security, and maintainability before decorative animations.

## 2. Mandatory design references
Inspect these original images before implementing or modifying the corresponding page:

| Reference | Page | Route |
|---|---|---|
| `assets/template/Design1.1.webp` | List Pelatihan (Sertifikasi & Non Sertifikasi) | `/pelatihan/` |
| `assets/template/Design1.2.webp` | Detail Pelatihan | `/pelatihan/{slug}/` |
| `assets/template/Design1.3.webp` | Pendaftaran Pelatihan | `/pendaftaran/` |

These are the source of truth for desktop visual layout. Keep the original files unchanged. Derive mobile and tablet layouts from the desktop design without changing its identity. Do not use screenshots as rendered page backgrounds or substitute screenshots for HTML components. Use supplied logos/photos/fonts if available; otherwise use clearly documented temporary assets. Do not claim exact asset or font fidelity without verification.

Only three frontend page types are in scope. The header/footer contain other navigation labels visible in the design; do not build additional pages unless requested. Use WordPress-managed menu links for existing destinations; document unresolved links instead of inventing working pages. The third page is a training registration/request form, not a public CRUD form for creating certificates. Training catalog management belongs in WordPress admin.

## 3. Required stack
- WordPress Classic Custom Theme, native PHP, WordPress APIs; no Elementor, React, Vue, Nuxt, Laravel or headless backend.
- Docker Compose: WordPress (PHP 8.3 Apache), MySQL 8.4, optional Adminer.
- Vite, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js (UI state), npm with committed lockfile.
- GSAP + ScrollTrigger + SplitText (word reveal); Motion vanilla JS (card entrances and hover); Lenis (smooth scroll).
- Lucide vanilla JS (`lucide`), SweetAlert2 (success/error). Use appropriate SVG assets or Simple Icons for social brand logos; Lucide is for interface icons.
- Git for version control. Do not install overlapping animation libraries such as AOS.

Validate package availability and API compatibility against installed versions. Keep dependencies minimal. Install from `theme/`:

```sh
npm install gsap motion lenis alpinejs lucide sweetalert2
npm install -D vite tailwindcss @tailwindcss/vite
```

## 4. Repository layout
```text
/
├── agent.md
├── assets/template/                 # immutable design references, not runtime assets
├── compose.yaml
├── .env.example
├── .gitignore
├── README.md
├── plugins/fresh-core/              # recommended: persistent domain functionality
│   ├── fresh-core.php
│   └── inc/                         # CPT, taxonomies, meta, schema, REST, admin
└── theme/
    ├── assets/
    │   ├── css/app.css
    │   ├── js/
    │   │   ├── app.js
    │   │   ├── icons.js
    │   │   ├── animations/{gsap,motion,lenis}.js
    │   │   └── components/{filters,registration}.js
    │   ├── images/
    │   └── fonts/
    ├── inc/{setup,enqueue}.php
    ├── template-parts/
    │   ├── training/{card,filters,curriculum,schedule}.php
    │   ├── forms/{registration,multi-step}.php
    │   ├── hero.php
    │   └── pagination.php
    ├── archive-training.php
    ├── single-training.php
    ├── page-pendaftaran.php
    ├── header.php
    ├── footer.php
    ├── index.php
    ├── functions.php
    ├── style.css
    ├── theme.json
    ├── screenshot.png
    ├── package.json
    ├── package-lock.json
    ├── vite.config.js
    └── dist/                        # generated production assets
```
Keep presentation in the theme. Prefer a small bundled companion plugin for CPT, database and registration logic so switching themes does not lose access to business data. If the evaluator requires a theme-only submission, explicitly document and implement that alternative; do not maintain two competing implementations. Braced file names above denote separate files.

## 5. Docker development
Create `compose.yaml` with these baseline services (adapt host ports only if necessary):

```yaml
services:
  wordpress:
    image: wordpress:php8.3-apache
    ports:
      - "127.0.0.1:8080:80"
    environment:
      WORDPRESS_DB_HOST: mysql:3306
      WORDPRESS_DB_NAME: fresh_db
      WORDPRESS_DB_USER: fresh_user
      WORDPRESS_DB_PASSWORD: ${DB_PASSWORD:?Set DB_PASSWORD}
      WORDPRESS_DEBUG: 1
    volumes:
      - wordpress_data:/var/www/html
      - ./theme:/var/www/html/wp-content/themes/fresh
      - ./plugins/fresh-core:/var/www/html/wp-content/plugins/fresh-core
    depends_on:
      mysql:
        condition: service_healthy
  mysql:
    image: mysql:8.4
    environment:
      MYSQL_DATABASE: fresh_db
      MYSQL_USER: fresh_user
      MYSQL_PASSWORD: ${DB_PASSWORD:?Set DB_PASSWORD}
      MYSQL_ROOT_PASSWORD: ${DB_ROOT_PASSWORD:?Set DB_ROOT_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
    healthcheck:
      test: ["CMD", "mysqladmin", "ping", "-h", "localhost"]
      interval: 5s
      timeout: 5s
      retries: 20
  adminer:
    image: adminer:4
    ports:
      - "127.0.0.1:8081:8080"
    depends_on:
      - mysql
volumes:
  wordpress_data:
  mysql_data:
```

- `.env.example` lists `DB_PASSWORD` and `DB_ROOT_PASSWORD` placeholders. Keep actual `.env` out of Git.
- `docker compose up -d`; WordPress: `http://localhost:8080`; login admin: `http://localhost:8080/wp-login.php` (atau `http://localhost:8080/wp-admin/`); Adminer: `http://localhost:8081`, server `mysql`.
- Kredensial admin dev lokal: username `admin`, password `admin12345` (ubah pada environment produksi).
- Rute halaman admin (`fresh-core`):
  - Daftar Pelatihan: `/wp-admin/edit.php?post_type=training`
  - Jadwal Pelatihan: `/wp-admin/edit.php?post_type=training&page=fresh-schedules`
  - Pendaftaran Pelatihan: `/wp-admin/edit.php?post_type=training&page=fresh-registrations`
- MySQL uses internal port 3306; no public database port required. Preserve named volumes; never run `docker compose down -v` without explicit approval.
- Document WordPress installation, theme/plugin activation, permalink setup and creating the registration page. Provide repeatable demo seeding (e.g. WP-CLI script with documented invocation); do not seed on every request.
- Configure Vite production manifest and WordPress asset enqueue using correct theme URLs, including generated CSS. Support local development with Vite or watch builds; if using HMR configure browser-accessible dev server URLs. Production must work without a running Node/Vite server. Disable debug outside local development.

## 6. Database (simple, WordPress-native)
Use WordPress native tables plus exactly two custom domain tables. `wp_` below is illustrative: always use `$wpdb->prefix` for custom tables. Use the site's charset/collation and versioned, idempotent schema installation/migrations with `dbDelta` where appropriate. Never create custom user/media tables.

### 6.1 Training — CPT `training`
Register public CPT with archive and single rewrite base `pelatihan`, REST support and admin UI. Use `wp_posts`, `wp_postmeta`, featured images and WordPress statuses.

| Logical field | Storage | Type / meaning |
|---|---|---|
| id | posts.ID | unsigned bigint |
| title | post_title | title |
| slug | post_name | permalink |
| description | post_content | overview |
| thumbnail_id | _thumbnail_id | attachment ID |
| certification_note | post meta | text |
| curriculum | post meta | array of groups `{title, items[]}` |
| requirements | post meta | array of strings |
| facilities | post meta | array of strings |
| training_methods | post meta | array of strings |
| status | post_status | draft/publish |
| created_at / updated_at | native post dates | datetime |

Structured fields can be saved as validated arrays via WordPress metadata APIs; they are not physical JSON columns. Build native WordPress admin meta boxes; do not substitute a separate admin UI. ACF is optional, not a mandatory paid dependency.

### 6.2 Taxonomies
Use `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships`.

| Taxonomy | Example terms |
|---|---|
| training_category | K3 & Safety, Management |
| training_delivery | Online, Offline, Hybrid |
| training_certification | Sertifikasi, Non Sertifikasi |
| training_location | Yogyakarta, Jakarta, Bandung |

Require one certification type per training; use location taxonomy for catalog filters. Schedule city must be consistent with catalog locations; document the chosen sync/validation behavior. Delivery is distinct from teaching methods (pre-test, presentation, etc.).

### 6.3 `{$wpdb->prefix}training_schedules`
| Column | SQL type | Constraint |
|---|---|---|
| id | BIGINT UNSIGNED | PK AUTO_INCREMENT |
| training_id | BIGINT UNSIGNED | NOT NULL, indexed, logical reference to posts.ID |
| start_date | DATE | NOT NULL |
| end_date | DATE | NOT NULL |
| venue | VARCHAR(255) | nullable |
| city | VARCHAR(100) | NOT NULL |
| created_at | DATETIME | NOT NULL |
| updated_at | DATETIME | NOT NULL |

Index `(training_id, start_date)`. Validate end_date >= start_date and valid training ID. One training has many schedules. Use upcoming schedule for catalog date display; if none, show a clear unavailable/TBA label. Use consistent date formatting and timezone (WordPress site timezone).

### 6.4 `{$wpdb->prefix}training_registrations`
| Column | SQL type | Constraint |
|---|---|---|
| id | BIGINT UNSIGNED | PK AUTO_INCREMENT |
| training_id | BIGINT UNSIGNED | nullable, indexed logical reference |
| training_title | VARCHAR(255) | NOT NULL, title snapshot or requested title |
| participant_count | INT UNSIGNED | nullable, positive when supplied |
| company_name | VARCHAR(255) | NOT NULL |
| full_name | VARCHAR(150) | NOT NULL |
| email | VARCHAR(150) | NOT NULL |
| phone | VARCHAR(30) | NOT NULL |
| message | TEXT | nullable at storage level; enforce form-specific requirements |
| status | VARCHAR(20) | NOT NULL DEFAULT 'pending' |
| created_at | DATETIME | NOT NULL |
| updated_at | DATETIME | NOT NULL |

Status values: pending, processed, rejected (proposed workflow). Both forms use the same table and endpoint. `training_id` is nullable for custom training requests. Resolve title server-side when a known training ID is submitted. Use logical references rather than assuming WordPress enforces foreign keys. Validate parent IDs and handle deleted trainings without losing registration history. Admin-only access to submissions, no public listing of PII. Provide simple admin schedule management and registration list/status update.

## 7. Page requirements
### List — archive-training.php
- Transparent/dark hero header, background photo and overlay, label `Program Pelatihan`, word-reveal heading; reproduce spacing, blue accents, search bar, filters and footer from Design1.1.
- Search title/content; filter category, delivery, certification, location; sorting with allowlisted options; GET query state, reset filters, empty state.
- Separate certification and non-certification sections. Default 12 cards per section (3 columns × 4 rows desktop); separate pagination parameters, preserve active filters and other section's page. Reset pagination on filter changes. If certification filter selects one group, show only matching section.
- Reusable training cards with image, delivery badge, title, category, location, date and detail link. Responsive 3/2/1 columns as space allows. Avoid N+1 schedule queries; fetch dates in batches.
- Server-rendered `WP_Query` and taxonomy queries are the baseline. If adding AJAX, retain functional URLs, back/forward history and accessible loading states.

### Detail — single-training.php
- Header, title, featured image, certification note, registration CTA, date/delivery/location strip.
- Section anchors: Overview, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal. Sticky navigation if appropriate; active section and correct header offset.
- Overview content, curriculum accordion by group, requirements/facilities/method lists, schedules table, related trainings (same category, exclude current item, up to 3).
- Sidebar registration form: full name, company, email, phone, training title, message; prefill current training, enforce required fields shown in design. Stack on mobile. CTA scrolls to form or opens registration page with training context (choose one documented behavior).

### Registration — page-pendaftaran.php
- Match Design1.3: left visual panel, right form, three-segment progress indicator, next/back controls; stack layout on small screens.
- Step 1 visible in reference: training title, participant count, company name (required marker). Validate sensible participant count; preserve entered data between steps.
- Steps 2 and 3 are not provided. Proposed interim flow: Step 2 contact details (full name, email, phone); Step 3 message and review/submit. Document this assumption and update if more designs arrive. Do not present these steps as supplied reference designs.
- Support custom training request and preselected training; no login required. Validate on each step and again on server. Loading, duplicate-click prevention, accessible errors, success only after persistence; preserve data on error.

## 8. REST and security
`POST /wp-json/fresh/v1/registrations` is the shared public submission endpoint. Register explicit permission callback and request schema. A public endpoint needs server-side validation, anti-spam/rate limiting and abuse controls; a WordPress REST nonce alone does not authenticate anonymous users or prevent spam. Implement nonce checks where appropriate for authenticated actions; use capability checks for all admin mutations. Sanitize inputs, validate email/phone/length/count and allowed values, escape outputs by context, use `$wpdb->insert` or prepared statements. Return meaningful HTTP status and structured errors without exposing SQL or personal details. Do not log PII/secrets. Use honeypot and sensible rate limits; document constraints. No email delivery promise unless implemented and tested.

## 9. Animation and UI rules
- GSAP: register ScrollTrigger and SplitText once; split marked headings into words, mask words, use staggered yPercent/opacity reveal on entry (`start: 'top 85%'`, once); hero reveal on initial entry. Avoid splitting interactive text; preserve accessible text. Revert/reinitialize split when necessary; refresh ScrollTrigger after fonts/layout changes.
- Motion vanilla: `animate`, `inView`, `stagger`, `hover` for cards; fade-up entrance, subtle hover lift/scale. Separate outer entrance wrapper from inner hover element to prevent transform conflicts. Reinitialize safely after dynamic DOM updates.
- Lenis: single instance; `autoRaf: false`, `lenis.on('scroll', ScrollTrigger.update)`, GSAP ticker calls `lenis.raf(time * 1000)`, `gsap.ticker.lagSmoothing(0)`. Import Lenis CSS. Respect anchors, keyboard and native scroll; avoid nested scrolling conflicts. No duplicate animation loops.
- Alpine.js: mobile menu, filter dropdowns, accordion, multi-step form state. Use keyboard-friendly controls, aria-expanded, focus management, x-cloak where necessary.
- Lucide: import only used icons and call `createIcons({icons: {...}})` after initialization / relevant DOM updates. Use accessible labels for icon-only buttons; decorative icons aria-hidden. Social logos use brand assets.
- SweetAlert2: notify actual server success/failure; inline errors remain visible. No fake success.
- Respect `prefers-reduced-motion`: disable nonessential GSAP/Motion/Lenis effects and preserve visible content and all functionality. Keep animation subtle, avoid layout shifts, and do not hide content permanently when JS fails.

## 10. Implementation sequence
1. Inspect references and repository; establish Git status, existing branch and remote; do not overwrite user changes.
2. Bootstrap Docker, WordPress, theme, plugin and Vite build; validate startup.
3. Register CPT/taxonomies/meta and two tables; provide admin UI and deterministic demo data.
4. Build shared header/footer, design tokens, typography, spacing, cards and responsive layout.
5. Implement catalog filters, search, sorting and independent pagination.
6. Implement detail page, schedule and related cards.
7. Implement shared registration endpoint and both forms with validation and persistence.
8. Add GSAP, Motion, Lenis, Lucide and notifications; verify reduced motion.
9. Test desktop/mobile/tablet, keyboard navigation, forms, database, production build; document setup and package release.

## 11. Mandatory Git workflow — EVERY CHANGE MUST BE PUSHED
For each coherent change (feature, fix, refactor, documentation, configuration, or asset update):
1. Inspect `git status --short`, `git branch --show-current`, `git remote -v` before editing. Use the current authorized working branch; do not switch or push to a different branch without reason/approval. Do not stage unrelated user changes.
2. Implement the change and run relevant checks. Review `git diff` and staged diff. Fix failures before committing when possible.
3. Stage only intended files with `git add <paths>`; commit with descriptive Conventional Commit message, e.g. `feat(training): implement catalog filters`.
4. Push immediately after each successful commit: `git push` (if upstream is missing, and the intended remote is confirmed, `git push -u origin <current-branch>`). Do not defer pushing until project completion.
5. Verify push exit status and report commit hash, branch, tests and push result. A local commit alone does not fulfill this rule.

Never force-push, rewrite shared history, bypass branch protection, commit secrets/PII, or push to an unverified remote. If remote/auth/network/protection blocks a push, retain the local commit, report the exact blocker and pending push; never claim push succeeded. If repository is not initialized or remote is absent, report what is missing and do not invent a remote. Do not automatically stage all files. Ignore `.env`, `node_modules/`, local DB dumps, logs, and editor artifacts; commit lockfiles and design references. Decide whether production assets are tracked or packaged in releases and document the policy. Do not create empty commits merely to satisfy this rule.

## 12. Definition of done / verification
- Docker services start and WordPress connects to persistent MySQL; no unexpected PHP errors.
- All three routes render dynamic content and match references closely; no horizontal overflow at 375, 768, 1024 and 1440px; check actual screenshots against references.
- Search/filter/sort and both pagination controls work independently, including empty results and URL state.
- Admin can create/edit/publish training, taxonomy terms, curriculum, schedules; frontend reflects changes. Related cards exclude current training.
- Both forms reject invalid submissions and store valid data once; loading and genuine success/error shown. Multi-step back/next preserves values. Verify database record and admin status editing.
- Scroll effects, hover, accordion, anchor navigation, mobile menu, icons and reduced-motion mode work; keyboard/focus and semantic headings checked.
- Run `npm ci` and `npm run build`; lint changed PHP with `php -l` (inside container if needed), `docker compose config`, and relevant functional/browser tests. Do not claim unrun tests passed.
- README includes commands, requirements, activation, seed/demo data, admin usage, known assumptions, test evidence and release packaging. Deliver installable theme ZIP with compiled runtime assets; include required companion plugin ZIP if used and clear activation instructions. Exclude credentials, node_modules, database dumps, and design references from runtime theme ZIP.
- Git status and remote push status checked; each completed change committed and pushed per section 11.

## 13. Agent reporting discipline
Before coding, inspect actual project state rather than assuming a blank repository. Make small end-to-end changes, reuse components and avoid scope creep. If a design detail is missing, use a minimal documented assumption rather than inventing requirements. For each milestone report changed files, functional results, checks actually executed, commit hash and push result; explicitly report unresolved limitations. Update documentation when implementation decisions change. Keep this file aligned with reality, and never claim implementation, tests or remote actions that have not occurred.

## Native WordPress Admin (mandatory)

Use only the built-in WordPress dashboard (`/wp-admin`) for administration. Do not install or build a separate admin template, AdminLTE, Tabler, Filament, Metronic, or SPA dashboard. Use WordPress native list tables, post editor, meta boxes, taxonomy screens, admin menus, notices, and form styling. Register admin functionality in `fresh-core`.

Under the Pelatihan menu, provide:

- Semua Pelatihan: native CPT list, search, edit, publish and delete.
- Tambah Pelatihan: native editor with featured image and structured meta boxes.
- Kategori, Metode, Sertifikasi, Lokasi: native taxonomy management screens.
- Jadwal: native-style schedule list and create/edit/delete forms.
- Pendaftaran: native-style submission list, detail and status update; restrict personal data to authorized staff.

Use WordPress capabilities, nonces, sanitization and escaping for admin operations. Keep frontend Vite/Tailwind/animation assets out of wp-admin. Adminer is only an optional local database utility, not a business administration interface. Verify CRUD and permissions before committing and pushing each completed change.

