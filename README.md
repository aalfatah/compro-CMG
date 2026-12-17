# PT Citra Media Group — Corporate Website & CMS

Official company profile web platform and modular Content Management System (CMS) for **PT Citra Media Group** (`PT. Citra Media Technology Groups`), showcasing ICT engineering, system integration, smart industrial automation, security systems, and MEP/HVAC services.

---

## Key Capabilities

### Public Corporate Portal
- **Bilingual Support (`EN` / `ID`):** Full language switching across navigation, section copy, solution catalogs, project case studies, legality records, and SEO metadata (`EN` default).
- **Dynamic Modular Landing Page:** Hero slider, Company Overview, Vision & Mission with Core Values, Corporate Legality & KBLI 2020 overview, Business Solutions, Project Portfolio, Partner/Customer showcase, and Contact Inquiry section — all ordered and toggled from the CMS.
- **Dedicated Subpages & Search:** Detail and listing views for `/about`, `/legality`, `/solutions`, `/projects`, `/contact`, and full-text site `/search`.
- **Responsive Enterprise UI:** Preserves clean typography (`Plus Jakarta Sans`), deep navy & gold brand identity (`#0F1F35`, `#E8A838`, `#0B2F9F`), scroll reveals, and hardware-friendly vendor styling.

### Admin Content Management Panel (`/admin`)
- **Authentication & Access Control:** Protected admin login, logout, password management, throttled login/contact endpoints, and forced initial password update flags in production.
- **General Settings & SEO:** Manage company profile identity, dark/white brand logos, favicon, Open Graph metadata, contact channels, Google Maps embed, social links, and sister-company cross-linking.
- **Navigation & Section Controls:** Reorder, rename (EN/ID), or toggle visibility for header/footer links and homepage sections without code changes.
- **Domain Content CRUD:** Full create/read/update/delete workflows for:
  - Hero Slides
  - Company Profile, Vision/Mission & Core Values
  - Corporate Legality, Notarial Deeds & KBLI 2020 Scopes
  - Solution Categories, Solutions & Feature Items
  - Project Case Studies & Galleries
  - Partners, Customers & Technology Brands
  - Visitor Contact Inquiries Inbox & Status Tracking
- **Symlink-Free Media Uploads:** Validated image upload with live edit previews and automatic cleanup of replaced or deleted media under `public/uploads/`.

---

## Architecture & Directory Layout

The codebase follows a **modular feature-driven architecture** separating shared infrastructure (`app/Core`), business domain modules (`app/Features`), views, and public assets:

```text
compro-cmg/
├── app/
│   ├── Core/                  # Locale, security headers, auth middleware, media & HTML sanitizers, traits
│   ├── Features/              # Self-contained domain modules (Models + Public & Admin Controllers)
│   │   ├── Auth/
│   │   ├── CompanyProfile/
│   │   ├── Contact/
│   │   ├── Hero/
│   │   ├── Home/
│   │   ├── Legality/
│   │   ├── Navigation/
│   │   ├── Partners/
│   │   ├── Projects/
│   │   ├── Settings/
│   │   └── Solutions/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/                    # App, database, session isolation, and public_uploads disk configuration
├── database/
│   ├── migrations/            # Normalized relational schema for all CMS entities
│   └── seeders/               # Bilingual initial corporate content seeders
├── docs/
│   └── DEPLOYMENT.md          # Repository hygiene & multi-site production hosting guide
├── public/
│   ├── assets/
│   │   ├── admin/             # Admin panel stylesheets & scripts
│   │   └── frontend/          # Vendor & custom CSS, JS, fonts, and curated corporate imagery
│   └── uploads/               # Runtime CMS media upload target (ignored in Git)
├── resources/views/
│   ├── admin/                 # Modular Admin CRUD views
│   ├── components/ui/         # Reusable UI cards, breadcrumbs, section headers
│   ├── frontend/              # Feature-grouped homepage sections & subpages
│   ├── layouts/               # Master frontend, admin, and auth shells
│   └── partials/              # Global navbar, footer, metadata, preloader, and modals
├── routes/
│   ├── web.php                # Public bilingual website & admin login routes
│   └── admin.php              # Authenticated CMS management routes
└── tests/                     # Feature & unit test suite
```

---

## Technology Summary

| Layer | Technology |
| :--- | :--- |
| **Backend Runtime** | PHP 8.2+ (MVC modular architecture) |
| **Database** | MySQL 8.0+ (Production) / SQLite (Local development & automated testing) |
| **Frontend Styling** | Tailwind CSS, Custom Theme CSS, Tabler Icons, AOS |
| **Typography** | Plus Jakarta Sans (Variable WOFF2) |
| **Testing** | PHPUnit |

---

## Local Setup

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update database settings (`DB_CONNECTION`, `DB_DATABASE`, etc.) and set `ADMIN_INITIAL_EMAIL` plus `ADMIN_INITIAL_PASSWORD` in `.env` before seeding.

3. **Run migrations & populate initial company data:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Start local development server:**
   ```bash
   php artisan serve
   ```
   - Public site: `http://127.0.0.1:8000`
   - Admin CMS: `http://127.0.0.1:8000/admin/login`

5. **Run automated test suite:**
   ```bash
   php artisan test
   ```

---

## Security & Multi-Site Deployment Notes

- **Zero Secrets & PII in Version Control:** `.env*` files, raw legal reference PDFs (`docs/references/`), design specs, uploaded media, and local SQLite files are excluded via [.gitignore](.gitignore). `AdminUserSeeder` reads credentials strictly from environment variables, and `LegalitySeeder` publishes only official corporate registration numbers without personal ID/residential data.
- **Holding / Subdomain Isolation:** Production configuration ([.env.production.example](.env.production.example)) enforces host-bound cookies (`SESSION_DOMAIN=null`, `__Host-` prefix on HTTPS) and dedicated cache/database naming so sibling applications hosted on subdomains (e.g., *PT Citra Mitra Wood*) remain isolated.

For detailed production checklist and server configuration, see [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
