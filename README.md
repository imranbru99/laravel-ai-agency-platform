# AI Implementation Service Provider Platform

![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat-square&logo=php&logoColor=white)
![Filament 5](https://img.shields.io/badge/Filament-5.x-F59E0B?style=flat-square)
![Livewire 4](https://img.shields.io/badge/Livewire-4.x-FB70A9?style=flat-square)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![Pest 5](https://img.shields.io/badge/Tests-Pest_5-4CAF50?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

A modular, bilingual (**English & Bangla**), white-label web platform, Client Portal, and Filament 5 Admin Panel engineered for an **AI Implementation Service Provider**. Every brand element (company name, logos, theme colors, contacts, currency, social links), every AI provider key/limit, every payment gateway credential, and every module toggle is managed dynamically from the Admin Panel — **nothing is hardcoded**.

---

## Live Application Screenshots

All screenshots below are real captures of the running application at `1440×900` desktop viewport.

### Public Home Page
![Home Page](docs/screenshots/home.png)

### AI Service Detail Page (RAG Knowledge Base)
![Service Detail Page](docs/screenshots/service-detail.png)

### Interactive ROI Calculator & AI Project Cost Estimator
![AI Project Cost Estimator](docs/screenshots/estimator.png)

### Filament 5 Admin Dashboard (KPIs, Revenue, Projects, SLA Tickets, AI Spend)
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### CRM Lead Pipeline Board (Kanban with AI Lead Scores)
![CRM Lead Pipeline Board](docs/screenshots/crm-pipeline.png)

---

## Complete Feature List

### 1. Public Website (Mobile-First, Light/Dark Mode, EN + বাংলা, WCAG 2.1 AA)
- **Home**: Hero, interactive tool cards, 11 service practices, featured services, 10 vertical industries, 4-step delivery methodology, published case studies, published testimonials, FAQ accordion, and CTA.
- **48 Specialized AI Services across 11 Practices**: Strategy, Generative AI, Agents & Automation, Conversational AI, Computer Vision, Data & ML, Language & Bangla NLP, Product Development, AI Operations & MLOps, Trust/Security/Governance, and Team Enablement — each with problem, solution, deliverables, process steps, tech stack, timeline, optional starting price, FAQ, related case studies, Schema.org `Service` JSON-LD, and direct inquiry form.
- **10 Vertical Industry Pages**: Garments & Textile, Healthcare, Education, E-Commerce, Finance & FinTech, Logistics, Real Estate, Travel, NGO, and Government.
- **Solutions / Products, Filterable Case Studies & Portfolio, Pricing & Packages**.
- **AI Readiness Assessment**: 8-question diagnostic across 4 pillars (Strategy, Data, Security, Operations), 0–100 score, maturity tier, recommendations, CRM lead capture, and instant downloadable **PDF Report** (DomPDF).
- **ROI Calculator & Project Cost Estimator**: Livewire 4 real-time automation ROI + payback modeling and AI project scope/cost estimator with lead capture.
- **Guarded Live AI Demos**: RAG Knowledge Base Chatbot (persisted conversations), Vision OCR Document Extractor, and Bilingual EN/BN Text Summarizer — protected by `PromptInjectionGuard`, per-IP rate limiting, and a daily USD spend cap.
- **Consultation Booking**: Atomic calendar slot reservation (prevents double-booking) with queued confirmation emails.
- **Multi-Step Request a Quote**: 3-step Alpine wizard with private file upload (PDF/DOCX/PNG/XLSX), reference code, CRM lead creation, and confirmation email.
- **Blog, Downloadable Resources & Newsletter**: Category filtering, email-gated downloads, newsletter signup & one-click unsubscribe.
- **About, Team, Careers (with online CV upload to private storage), FAQ, Contact + Map**.
- **Legal & Governance Pages**: Privacy Policy, Terms of Service, Refund Policy, Cookie Policy, Responsible AI Policy.
- **Technical SEO & Utility**: Custom 404/500/503 pages, site-wide search, dynamic `/sitemap.xml` (excludes disabled modules), `/robots.txt`, `/llms.txt`, 301/302 Redirects Manager, Open Graph, and Schema.org JSON-LD.

### 2. Client Portal (`/portal`)
- Authenticated, strictly ownership-scoped client workspace (`403 Forbidden` cross-client protection).
- **Projects**: Progress tracking, milestones, tasks, direct project messages, and private file uploads served strictly via **temporary signed URLs**.
- **Quotes, Proposals & Contracts**: Download Proposal PDFs and **electronically sign contracts** (captures legal name, timestamp, and IP).
- **Invoices & Payments**: Line-item invoices, downloadable Invoice PDFs, payment history, and checkout via **Manual Bank/MFS transfer proof**, **Stripe Checkout**, or **SSLCommerz** (Sandbox/Live + IPN).
- **Support Tickets**: Open tickets with automatic priority-based SLA deadlines (`urgent: 4h`, `high: 8h`, `medium: 24h`, `low: 48h`) and client-staff reply threads.

### 3. Filament 5 Admin Panel (`/admin`)
- **2FA / MFA**: Native TOTP Authenticator App 2FA with recovery codes on Admin profiles.
- **Dashboard**: Live KPI cards for Leads & Conversion %, Collected Revenue, Active Projects, Open Tickets + SLA breach count, and AI Spend Today vs Daily Cap.
- **CRM & Sales**: Interactive 6-stage Kanban **Lead Pipeline Board**, Leads CRUD, **AI Lead Scoring**, **AI Follow-Up Email Drafts** (strictly human-approved before sending), Consultations, Quotes -> Proposal PDF conversion, and Contracts.
- **CMS & Catalog**: Pages + Page Sections Builder, Service Categories, Services, Industries, Solutions, Case Studies, Pricing Plans, Blog Posts, Media Library, FAQs, Testimonials.
- **Delivery, Billing & Support**: Projects (with Milestones & Tasks), Invoices (PDF), Payments (with 1-click Manual Payment Approval), Expenses, Financial Reports, Support Tickets (with SLA badges & Canned Replies), Team & Careers + Job Applications.
- **AI & Automation**: Chatbot Knowledge Base (RAG), Chatbot Conversation Logs, AI Email Draft Approval Queue, AI Usage & Spend Logs.
- **Marketing, SEO & System**: Newsletter Campaigns, Email Templates, SEO Redirects, Users, Roles & Permissions (Spatie Permission), Activity Audit Logs (Spatie Activitylog), **Module Toggles**, **Platform Settings** (with encrypted API keys), Maintenance Mode, and Private System Backups.

---

## Architecture & Workflow Diagrams

### 1. System Architecture

```mermaid
flowchart LR
    subgraph Clients["Users & Crawlers"]
        Pub["Public Visitors (EN/BN)"]
        Cli["Authenticated Clients"]
        Adm["Admin & Staff (2FA)"]
        Bot["Search & AI Crawlers"]
    end

    subgraph Edge["Nginx (FastPanel) + Security Headers"]
        Nginx["Nginx Reverse Proxy + TLS"]
    end

    subgraph App["Laravel 13 Application (PHP 8.4)"]
        MW["Middleware: Redirects, SetLocale, Maintenance, ModuleGuard, RateLimiter"]
        Web["Public Blade + Livewire 4 + Alpine.js"]
        Portal["Client Portal (Signed URLs + Ownership Policies)"]
        Filament["Filament 5 Admin Panel (RBAC + TOTP 2FA)"]
        AI["AiManager (InjectionGuard + BudgetGuard + RAG)"]
        Pay["PaymentGatewayService (Manual / Stripe / SSLCommerz)"]
        PDF["DomPDF Renderer (Reports, Proposals, Invoices)"]
    end

    subgraph Infra["Data & Background Services"]
        DB[("MySQL 8 / SQLite")]
        Redis[("Redis Cache / Sessions / Queues")]
        Queue["Supervisor Queue Workers"]
        Cron["Laravel Scheduler (SLA & Pruning)"]
        Priv[("Private Encrypted Storage")]
    end

    subgraph External["External APIs"]
        OpenAI["OpenAI API"]
        Gemini["Google Gemini API"]
        Stripe["Stripe API"]
        SSL["SSLCommerz API"]
    end

    Pub --> Nginx
    Cli --> Nginx
    Adm --> Nginx
    Bot --> Nginx
    Nginx --> MW
    MW --> Web
    MW --> Portal
    MW --> Filament
    Web --> AI
    Filament --> AI
    Portal --> Pay
    Web --> PDF
    Portal --> PDF
    Filament --> PDF
    App --> DB
    App --> Redis
    App --> Priv
    Queue --> Redis
    Cron --> DB
    AI --> OpenAI
    AI --> Gemini
    Pay --> Stripe
    Pay --> SSL
```

### 2. Core Database ERD

```mermaid
erDiagram
    USERS ||--o{ LEADS : "assigned_to"
    USERS ||--o{ PROJECTS : "client_user_id"
    USERS ||--o{ INVOICES : "client_user_id"
    USERS ||--o{ SUPPORT_TICKETS : "client_user_id"
    SERVICE_CATEGORIES ||--o{ SERVICES : "contains"
    SERVICES ||--o{ LEADS : "inquired"
    INDUSTRIES ||--o{ CASE_STUDIES : "vertical"
    LEADS ||--o{ LEAD_ACTIVITIES : "has"
    LEADS ||--o{ LEAD_EMAIL_DRAFTS : "ai_drafts"
    LEADS ||--o{ QUOTES : "generates"
    QUOTES ||--o{ PROPOSALS : "converts_to"
    PROPOSALS ||--o| CONTRACTS : "becomes"
    CONTRACTS ||--o| PROJECTS : "initiates"
    PROJECTS ||--o{ PROJECT_MILESTONES : "has"
    PROJECTS ||--o{ PROJECT_TASKS : "has"
    PROJECTS ||--o{ PROJECT_FILES : "private_files"
    PROJECTS ||--o{ PROJECT_MESSAGES : "messages"
    PROJECTS ||--o{ INVOICES : "billed_by"
    INVOICES ||--o{ INVOICE_ITEMS : "lines"
    INVOICES ||--o{ PAYMENTS : "settled_by"
    SUPPORT_TICKETS ||--o{ TICKET_REPLIES : "thread"
    CHATBOT_CONVERSATIONS ||--o{ CHATBOT_MESSAGES : "logs"
```

### 3. Lead-to-Invoice Commercial Flow

```mermaid
flowchart LR
    A["Public Lead Capture\n(Inquiry / Quiz / Calculator / Booking / Quote)"] --> B["CRM Lead Created\n(Stage: New)"]
    B --> C["AI Lead Scoring\n(0-100 + Rationale)"]
    C --> D["AI Email Draft\n(Pending Human Approval)"]
    D -->|"Human Approves"| E["Email Queued & Sent"]
    B --> F["Kanban Pipeline\n(Qualified -> Proposal Sent)"]
    F --> G["Proposal PDF\nGenerated & Sent"]
    G --> H["Client Signs Contract\nin Portal (IP + Timestamp)"]
    H --> I["Project Created\n(Milestones, Tasks, Signed Files)"]
    I --> J["Invoice Issued (PDF)"]
    J --> K["Client Pays\n(Manual / Stripe / SSLCommerz)"]
    K --> L["Invoice Marked Paid\n+ Financial Reports Updated"]
```

### 4. Guarded AI Request Flow

```mermaid
flowchart TD
    Req["Incoming AI Request\n(Chatbot / OCR / Summary / CRM)"] --> Rate["Per-IP Rate Limiter\n(throttle:ai-demos)"]
    Rate --> Guard["PromptInjectionGuard\n(Length, Control Chars, Jailbreak Regex)"]
    Guard -->|"Blocked"| LogBlk["Log status=blocked in ai_usage_logs\nReturn HTTP 422"]
    Guard -->|"Safe"| Budget["AiBudgetGuard\n(Today USD Spend < Daily Cap?)"]
    Budget -->|"Cap Reached"| LogCap["Log status=blocked\nReturn Friendly Limit Notice"]
    Budget -->|"Within Budget"| Resolve["AiManager Resolves Provider\nDecrypts API Key from Settings"]
    Resolve -->|"OpenAI"| OAI["OpenAiProvider"]
    Resolve -->|"Gemini"| GEM["GeminiProvider"]
    OAI --> LogOk["Log Tokens & USD Cost\nin ai_usage_logs"]
    GEM --> LogOk
    LogOk --> Res["Return Grounded Response"]
```

### 5. Role-Based Access Control Map

```mermaid
flowchart LR
    SA["super_admin"] --> All["All Permissions + System Backups"]
    ADM["admin"] --> AdminPerms["Settings, Modules, Users, Roles, CRM, CMS, Projects, Billing, Tickets, AI, SEO"]
    SAL["sales"] --> SalesPerms["CRM Pipeline, Bookings, Quotes, Proposals, Contracts, Approve AI Emails"]
    PM["project_manager"] --> PmPerms["Projects, Milestones, Tasks, Contracts, Support Tickets"]
    SUP["support"] --> SupPerms["Support Tickets, SLA, Canned Replies, Chatbot KB"]
    EDT["editor"] --> EdtPerms["CMS Pages, Services, Industries, Blog, SEO, Newsletter"]
    CLI["client"] --> PortalOnly["Client Portal Only (/portal) — Strictly Blocked from /admin (403)"]
```

### 6. VPS Deployment Architecture (FastPanel Compatible)

```mermaid
flowchart TB
    Internet["HTTPS Traffic (Let's Encrypt TLS)"] --> Nginx["Nginx (FastPanel Site Config)\nStatic Cache + Gzip + Security Headers"]
    Nginx --> PHP["PHP 8.4-FPM Pool"]
    PHP --> MySQL[("MySQL 8 Database")]
    PHP --> Redis[("Redis Server\nCache + Sessions + Queues")]
    PHP --> Storage[("storage/app/private\nSigned URLs & Backups")]
    Supervisor["Supervisor (2 Workers)\nphp artisan queue:work redis"] --> Redis
    Cron["System Cron (Every Minute)\nphp artisan schedule:run"] --> PHP
```

---

## Sitemap Tree & Module Status

```text
/
├── /services                         # 11 categories, 48 services
│   └── /services/{slug}              # Full service detail + inquiry form
├── /industries                       # 10 industry verticals
│   └── /industries/{slug}
├── /solutions                        # Productized AI accelerators
├── /case-studies                     # Filterable portfolio
│   └── /case-studies/{slug}
├── /pricing                          # Engagement tiers & packages
├── /assessment                       # AI Readiness Quiz -> /result/{token} -> /report/{token}/pdf
├── /calculators                      # ROI Calculator + Project Cost Estimator
├── /ai-demos                         # Live RAG Chatbot, Summarizer & OCR
├── /book-consultation                # Calendar slot picker + confirmation
├── /request-quote                    # 3-step Quote Wizard + private file upload
├── /blog                             # Articles, downloadable resources & newsletter
│   └── /blog/{slug}
├── /about, /team, /careers, /careers/{slug}
├── /faq, /contact, /search
├── /legal/{privacy-policy|terms-of-service|refund-policy|cookie-policy|responsible-ai-policy}
├── /sitemap.xml, /robots.txt, /llms.txt
├── /portal                           # Authenticated Client Portal
└── /admin                            # Filament 5 Admin Panel (RBAC + 2FA)
```

### Toggleable Modules Table (Admin > Module Toggles)

| Module Slug | Module Name | Default Status | Disabled Behavior |
|---|---|---|---|
| `cms` | CMS & Pages | Enabled | Hidden from nav/sitemap, returns 404 |
| `services` | AI Services Catalog (11 categories / 48 services) | Enabled | Hidden from nav/sitemap/llms.txt, returns 404 |
| `industries` | Industries (10 verticals) | Enabled | Hidden from nav/sitemap/llms.txt, returns 404 |
| `solutions` | Solutions & Products | Enabled | Hidden from nav/sitemap, returns 404 |
| `case_studies` | Case Studies & Portfolio | Enabled | Hidden from nav/sitemap, returns 404 |
| `pricing` | Pricing & Packages | Enabled | Hidden from nav/sitemap, returns 404 |
| `assessment` | AI Readiness Assessment + PDF | Enabled | Hidden from nav/sitemap, returns 404 |
| `calculators` | ROI & Cost Calculators | Enabled | Hidden from nav/sitemap, returns 404 |
| `ai_demos` | Live AI Demos (Chatbot / OCR / Summary) | Enabled | Hidden from nav/sitemap, returns 404 |
| `bookings` | Consultation Bookings | Enabled | Hidden from nav/sitemap, returns 404 |
| `quotes` | Request a Quote | Enabled | Hidden from nav/sitemap, returns 404 |
| `blog` | Blog, Resources & Newsletter | Enabled | Hidden from nav/sitemap, returns 404 |
| `careers` | Team & Careers | Enabled | Hidden from nav/sitemap, returns 404 |
| `client_portal` | Client Portal | Enabled | Hidden from nav, portal routes return 404 |
| `billing` | Billing & Payments | Enabled | Disables client payment & invoice endpoints |
| `support` | Support Tickets & SLA | Enabled | Disables client support ticket routes |

> **Demo Content Policy**: Zero clients, testimonials, awards, certifications, or statistics are invented. All seeded demo case studies, testimonials, blog posts, solutions, pricing plans, team profiles, and job openings are clearly prefixed `[Sample]` and **unpublished (`is_published = false`) by default**.

---

## Installation (Local Development)

### Prerequisites
- PHP **8.4+** with `bcmath`, `curl`, `dom`, `exif`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `sodium`, `zip`
- Composer **2.x**
- Node.js **20+** & npm
- MySQL 8 + Redis (production) or SQLite (instant local development)

### Setup Commands

```bash
git clone <your-repository-url> ai-implementation-platform
cd ai-implementation-platform

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

For quick local evaluation using SQLite (without local MySQL/Redis):
```env
DB_CONNECTION=sqlite
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=sync
```
Then create `database/database.sqlite` and run migrations + seeders:
```bash
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

---

## Local Demo Logins (Local / Testing Environment Only)

Seeded **only** when `APP_ENV` is `local` or `testing` (never created in `production`):

| Role | Portal URL | Email | Password |
|---|---|---|---|
| **Super Admin** | `/admin/login` | `admin@example.com` | `Admin@12345` |
| **Sales Consultant** | `/admin/login` | `sales@example.com` | `Sales@12345` |
| **Sample Client** | `/login` -> `/portal` | `client@example.com` | `Client@12345` |

> After signing in as Super Admin, navigate to **Admin > Platform Settings** to configure your company brand name, logos, theme colors, contacts, currency, OpenAI/Gemini API keys (stored encrypted), and Stripe/SSLCommerz payment credentials. Enable TOTP 2FA under your Admin Profile.

---

## `.env` Reference

| Variable | Description | Production Example |
|---|---|---|
| `APP_ENV` | Runtime environment | `production` |
| `APP_DEBUG` | Debug mode (must be `false` in prod) | `false` |
| `APP_URL` | Canonical HTTPS URL | `https://your-domain.com` |
| `DB_CONNECTION` | Database driver | `mysql` |
| `DB_HOST` / `DB_PORT` | MySQL host & port | `127.0.0.1` / `3306` |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | MySQL credentials | `ai_studio` / `ai_studio_user` / `***` |
| `CACHE_STORE` / `SESSION_DRIVER` / `QUEUE_CONNECTION` | Redis backing store | `redis` |
| `REDIS_HOST` / `REDIS_PORT` / `REDIS_PASSWORD` | Redis connection | `127.0.0.1` / `6379` / `***` |
| `MAIL_MAILER` / `MAIL_HOST` / `MAIL_PORT` | SMTP mail delivery | `smtp` / `smtp.postmarkapp.com` / `587` |

*(AI API keys and Payment gateway secrets are configured in **Admin > Platform Settings** and encrypted at rest using Laravel's `APP_KEY`.)*

---

## Queue, Cron & VPS Deployment (FastPanel + Nginx)

1. **Nginx Config**: Use [deploy/nginx-fastpanel.conf](deploy/nginx-fastpanel.conf) as your FastPanel site template, pointing `root` to `<site_dir>/public` and `fastcgi_pass` to PHP 8.4-FPM.
2. **Production Optimization**:
   ```bash
   composer install --no-dev --optimize-autoloader
   npm ci && npm run build
   php artisan migrate --force
   php artisan db:seed --class=RolesAndPermissionsSeeder --force
   php artisan db:seed --class=SettingsAndModulesSeeder --force
   php artisan db:seed --class=ServiceCatalogSeeder --force
   php artisan db:seed --class=IndustriesAndCmsSeeder --force
   php artisan db:seed --class=ChatbotKnowledgeSeeder --force
   php artisan optimize
   php artisan filament:optimize
   ```
3. **Queue Worker (Supervisor)**: Copy [deploy/supervisor-queue.conf](deploy/supervisor-queue.conf) to `/etc/supervisor/conf.d/ai-studio-worker.conf`, update paths/user, then run:
   ```bash
   sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl start ai-studio-worker:*
   ```
4. **Cron Scheduler**: Add the entry in [deploy/crontab.txt](deploy/crontab.txt) via `crontab -e`:
   ```cron
   * * * * * cd /var/www/ai_studio/data/www/example.com && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## Backups & Quality Verification

- **Admin Snapshots**: Super Admins can generate and download private snapshots from **Admin > System & Access > Backups** (stored outside `public/` in `storage/app/private/backups`; encrypted API keys are excluded from JSON exports).
- **Database Backups (VPS MySQL)**: Schedule nightly `mysqldump --single-transaction ai_studio | gzip > /backups/ai_studio_$(date +%F).sql.gz` synced to off-server encrypted object storage.
- **Run Tests, Style & Audit**:
  ```bash
  php artisan test
  vendor/bin/pint --test
  composer audit
  ```

---

## Troubleshooting

- **Vite manifest not found**: Run `npm install && npm run build`.
- **Live AI demos say API key not set**: Open **Admin > Platform Settings > AI Providers & Guardrails**, enter your OpenAI or Gemini API key, select the active provider, and click **Save All Settings**.
- **Disabled module still appears in cached menu**: Toggle modules via **Admin > Module Toggles** (automatically flushes `ModuleManager` cache), or run `php artisan cache:clear`.
- **403 when downloading private project file**: Private files require an authenticated owner/staff session AND a non-expired signed URL (30-minute window); refresh the project page to obtain a fresh signed link.
- **500 on fresh deploy**: Verify `storage/` and `bootstrap/cache/` are writable by the PHP-FPM user and run `php artisan key:generate` if `APP_KEY` is empty.
