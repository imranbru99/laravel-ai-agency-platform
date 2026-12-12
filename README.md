<div align="center">

# Enterprise AI Implementation Service Provider Platform
### Complete Website, Interactive Lead-Gen Suite, Live AI Sandbox, Client Portal & Filament 5 Admin OS

**Launch a full-scale, bilingual (English & বাংলা), white-label AI Consultancy & Engineering Business in minutes — not 6 months.**

[![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Filament 5](https://img.shields.io/badge/Filament-5.x-F59E0B?style=for-the-badge)](https://filamentphp.com)
[![Livewire 4](https://img.shields.io/badge/Livewire-4.x-FB70A9?style=for-the-badge)](https://livewire.laravel.com)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Pest 5](https://img.shields.io/badge/Tests-30_Passing_(145_Assertions)-10B981?style=for-the-badge)](https://pestphp.com)
[![Security Audit](https://img.shields.io/badge/Composer_Audit-0_Advisories-059669?style=for-the-badge)](#security-governance--quality)

[Visual Tour](#-visual-tour-10-live-application-screenshots) •
[Business Opportunities](#-what-opportunities--possibilities-this-unlocks) •
[Time-Saver & ROI](#-how-much-time--cost-does-this-save-your-business) •
[Full Feature List](#-complete-feature-encyclopedia) •
[48 AI Services](#-48-pre-architected-ai-services-11-practices) •
[Architecture Diagrams](#-architecture--workflow-diagrams) •
[Quick Start](#-installation-local-development) •
[VPS Deployment](#-queue-cron--vps-deployment-fastpanel--nginx)

<br>

![AI Implementation Service Provider Platform — Public Home Page](docs/screenshots/home.png)

*100% Admin-Driven Branding • Zero Hardcoded Company Info • 16 Toggleable Modules • OpenAI + Gemini Unified Layer • Built-in 2FA & RBAC*

</div>

---

## Why This Platform Exists

Most AI agencies, implementation consultancies, and software studios burn **4 to 6 months** stitching together 8 disconnected SaaS subscriptions — a marketing website, a Calendly booking tool, a Typeform quiz, a Notion client portal, a HubSpot CRM, an invoicing platform, a helpdesk, and custom OpenAI/Gemini demo sandboxes — only to end up with fragile glue code, monthly per-seat SaaS bills, and zero data ownership.

This repository gives you **one cohesive, self-hosted, white-label Laravel 13 + Filament 5 Business Operating System** purpose-built for selling, scoping, delivering, supporting, and billing **AI Implementation Services**:

- **Zero Hardcoding**: Company name (EN/BN), light/dark logos, favicon, primary/secondary/accent brand colors, contacts, WhatsApp, map coordinates, currency (`USD`, `BDT`, `EUR`, `GBP`), social links, mail config, AI keys, and payment gateways all come from **Admin > Platform Settings**.
- **True Modularity**: Turn any of the **16 modules** on or off with one click in **Admin > Module Toggles** — disabled modules vanish immediately from navigation menus, routes (returning `404`), `/sitemap.xml`, and `/llms.txt`.
- **Zero Fake Credibility**: Never ships fabricated client logos, fake testimonials, made-up statistics, or phony awards. All seeded demo records are explicitly prefixed `[Sample]` and **unpublished (`is_published = false`) by default**.

---

## Visual Tour (10 Live Application Screenshots)

Every image below is a real, unmodified `1440×900` browser capture of the running platform.

### 1. Bilingual Experience (English Light Mode vs. বাংলা Dark Mode)

<table>
  <tr>
    <td width="50%" align="center">
      <strong>English — Light Mode</strong><br><br>
      <img src="docs/screenshots/home.png" alt="Public Home Page — English Light Mode">
    </td>
    <td width="50%" align="center">
      <strong>বাংলা (Bangla) — Dark Mode</strong><br><br>
      <img src="docs/screenshots/home-bangla-dark.png" alt="Public Home Page — Bangla Dark Mode">
    </td>
  </tr>
</table>

### 2. High-Converting Service Pages & Interactive Lead-Generation Tools

<table>
  <tr>
    <td width="50%" align="center">
      <strong>Service Detail Page (1 of 48 Services)</strong><br>
      <sub>Problem, Solution, Deliverables, Process, Tech Stack, Pricing, FAQ & Direct Inquiry</sub><br><br>
      <img src="docs/screenshots/service-detail.png" alt="RAG Knowledge Base Service Detail Page">
    </td>
    <td width="50%" align="center">
      <strong>Interactive ROI & AI Project Cost Estimator</strong><br>
      <sub>Real-time Livewire 4 scope & budget modeling with instant lead capture</sub><br><br>
      <img src="docs/screenshots/estimator.png" alt="Interactive AI Project Cost Estimator">
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <strong>AI Readiness Diagnostic Quiz + Instant PDF Report</strong><br>
      <sub>8-question 4-pillar scoring engine generating branded DomPDF roadmaps</sub><br><br>
      <img src="docs/screenshots/assessment.png" alt="AI Readiness Assessment Quiz">
    </td>
    <td width="50%" align="center">
      <strong>Guarded Live AI Demos Sandbox</strong><br>
      <sub>RAG Chatbot, EN/BN Summarizer & Vision OCR with Injection Guard + Daily Spend Cap</sub><br><br>
      <img src="docs/screenshots/ai-demos.png" alt="Live AI Demos Sandbox">
    </td>
  </tr>
</table>

### 3. Client Portal & Filament 5 Admin Command Center

<table>
  <tr>
    <td width="50%" align="center">
      <strong>Authenticated Client Portal (<code>/portal</code>)</strong><br>
      <sub>Projects, Milestones, Signed-URL Private Files, E-Sign Contracts, Invoices & SLA Tickets</sub><br><br>
      <img src="docs/screenshots/client-portal.png" alt="Authenticated Client Portal Dashboard">
    </td>
    <td width="50%" align="center">
      <strong>Filament 5 Admin Dashboard (<code>/admin</code>)</strong><br>
      <sub>Leads & Conversion, Collected Revenue, Active Projects, SLA Health & Daily AI Spend</sub><br><br>
      <img src="docs/screenshots/admin-dashboard.png" alt="Filament 5 Admin Dashboard">
    </td>
  </tr>
  <tr>
    <td width="50%" align="center">
      <strong>6-Stage CRM Kanban Pipeline with AI Lead Scores</strong><br>
      <sub>Move deals across stages, run AI scoring & approve AI-drafted follow-up emails</sub><br><br>
      <img src="docs/screenshots/crm-pipeline.png" alt="CRM Kanban Lead Pipeline Board">
    </td>
    <td width="50%" align="center">
      <strong>One-Click 16-Module Feature Flag Control</strong><br>
      <sub>Enable or hide any module across menus, routes, sitemap & llms.txt instantly</sub><br><br>
      <img src="docs/screenshots/admin-modules.png" alt="Admin 16-Module Toggle Manager">
    </td>
  </tr>
</table>

---

## What Opportunities & Possibilities This Unlocks

Whether you are launching an **AI Implementation Agency**, pivoting a **traditional software house into AI**, operating as an **independent AI Solutions Architect**, or building an **enterprise consulting division**, this platform unlocks multiple immediate commercial paths:

| Business Opportunity | How This Platform Powers It Out-of-the-Box |
|---|---|
| **1. Launch an Enterprise AI Agency Overnight** | Walk into client pitches with 48 structured AI service pages, 10 vertical industry blueprints, a live AI sandbox, and a real client portal — rebranded to your logo & colors in 5 minutes from Admin. |
| **2. Automated Inbound Lead-Magnet Funnel** | Replace passive "Contact Us" pages with 4 interactive conversion engines: **AI Readiness Quiz (PDF Report)**, **ROI & Cost Estimator**, **Live RAG/OCR/Summary Demos**, and **Self-Serve Consultation Booking**. |
| **3. Local + Global Market Expansion (EN + বাংলা)** | Reach international USD/EUR/GBP clients (Stripe) AND Bangladesh/South Asia BDT enterprise, garments, healthcare, NGO, and public-sector clients (SSLCommerz + Manual Bank/bKash + native Bangla UI & Bangla NLP positioning). |
| **4. End-to-End Commercial Operating System** | Manage the entire lifecycle inside one database without per-seat SaaS lock-in: **Lead Capture → AI Scoring → Human-Approved AI Follow-Up → Consultation → Multi-Step Quote → PDF Proposal → E-Signed Contract → Project Delivery → Invoicing → Payment Collection → SLA Support**. |
| **5. White-Label Multi-Brand / Multi-Client Reselling** | Deploy independent instances for partner consultancies or vertical niches (e.g., *Healthcare AI Studio*, *Garments Vision Lab*, *FinTech Compliance AI*) simply by toggling modules and editing Admin Settings. |
| **6. Safe Live AI Demonstrations Without Cost Blowups** | Let prospects test real OpenAI or Google Gemini RAG chatbots, document OCR, and bilingual summarizers on your website while `PromptInjectionGuard`, per-IP rate limits, and hard daily USD spend caps protect your API keys and wallet. |
| **7. AI-Era Search & LLM Discoverability (SEO + GEO)** | Capture both traditional search engines (`sitemap.xml`, `robots.txt`, Open Graph, Schema.org `Organization` + `Service` JSON-LD, 301 Redirects) and AI search/assistants via dynamic `/llms.txt`. |
| **8. Enterprise & Regulated-Sector Trust** | Win security-conscious clients with encrypted API keys at rest, private non-public storage + time-limited signed file URLs, native TOTP 2FA on admin accounts, granular 7-role RBAC, full audit trails, Responsible AI Policy, and human-in-the-loop email approvals. |

---

## How Much Time & Cost Does This Save Your Business?

### A. Initial Build Time Saved (Build from Scratch vs. Launch Ready)

Building an equivalent production platform with a senior full-stack Laravel + AI engineering team typically requires **650–900 engineering hours (4–6 months)**:

| Subsystem | Typical Build From Scratch | With This Platform | Engineering Hours Saved |
|---|---:|---:|---:|
| Foundation: Auth, 7-Role RBAC, 2FA, Audit Logs, Encrypted Settings, 16-Module Toggle Engine, EN/BN i18n, Dark/Light Theme | 85–110 hrs | Ready Day 1 | **~95 hrs** |
| CMS + 48 Bilingual AI Service Pages + 10 Industries + Blog/Resources/Careers/Legal/Search | 110–150 hrs | Ready Day 1 | **~130 hrs** |
| Interactive Funnel: AI Readiness Quiz + DomPDF Report, Livewire ROI & Cost Estimators, Atomic Slot Booking, Multi-Step Quote Wizard | 95–130 hrs | Ready Day 1 | **~110 hrs** |
| Unified AI Provider Layer (OpenAI + Gemini), Prompt-Injection Guard, Daily Spend Cap, RAG KB, Live Chatbot/OCR/Summary Demos | 80–115 hrs | Ready Day 1 | **~95 hrs** |
| CRM Kanban Pipeline Board, AI Lead Scoring, Human-Approved AI Email Drafts, Proposals PDF & E-Sign Contracts | 90–120 hrs | Ready Day 1 | **~105 hrs** |
| Client Portal, Projects/Milestones/Tasks, Signed-URL Private Files, Invoices PDF, Manual/Stripe/SSLCommerz Payments, Expenses & Financial Reports | 130–170 hrs | Ready Day 1 | **~150 hrs** |
| Support Ticket Desk with Priority SLAs, Canned Replies, Automated SLA Scanner | 45–60 hrs | Ready Day 1 | **~50 hrs** |
| Dynamic SEO (`sitemap.xml`, `robots.txt`, `llms.txt`, JSON-LD, 301 Redirects), Backups, FastPanel Nginx/Supervisor, CI Pipeline & 30 Pest Tests | 50–70 hrs | Ready Day 1 | **~60 hrs** |
| **TOTAL BUILD TIME SAVED** | **685–925 hrs** | **Configure in < 1 Day** | **~795 Hours (~4.5–6 Months)** |

*(Estimates are transparent engineering benchmarks for a senior full-stack developer building, securing, and testing equivalent scope from zero.)*

### B. Ongoing Weekly Operations Time Saved (Running Your Business)

| Repetitive Weekly Agency Bottleneck | Automated / Streamlined By | Estimated Time Saved / Week |
|---|---|---:|
| Back-and-forth emails scheduling discovery calls | Self-serve atomic calendar slot booking + instant email confirmation | **2–3 hrs/week** |
| Qualifying unqualified / vague inquiries manually | AI Readiness Quiz, Cost Estimator pre-qualification & CRM AI Lead Scoring | **3–4 hrs/week** |
| Writing initial sales follow-up emails from scratch | One-click AI Follow-Up Email Drafts (human reviews & clicks Approve & Send) | **2–3 hrs/week** |
| Formatting Proposals, Readiness Reports & Invoices | One-click branded DomPDF generation for Assessments, Proposals & Invoices | **2–4 hrs/week** |
| Answering "What's our project status / invoice / file?" emails | 24/7 Client Portal with live progress, milestones, signed file links & payment history | **2–3 hrs/week** |
| Consolidating 6–8 separate SaaS tools & billing spreadsheets | Unified Filament 5 Admin Panel + Financial Reports + Automated SLA checks | **2–3 hrs/week** |
| **TOTAL RECURRING TEAM TIME SAVED** | **Every single week after launch** | **~13–20 Hours / Week** |

---

## Complete Feature Encyclopedia

### 1. Public Website (Mobile-First, Light/Dark, EN/বাংলা, WCAG 2.1 AA)
- **Home**: Hero with dynamic brand gradient, interactive tool showcase strip, 11 service categories, featured services, 10 vertical industries, 4-step delivery methodology, published case studies, published testimonials, FAQ accordion, newsletter bar, and CTA.
- **48 Specialized AI Services (11 Practices)**: Filterable by category & keyword; every detail page includes problem, solution, deliverables, 4-step process, tech stack tags, timeline, optional starting price, service FAQs, related published case studies, Schema.org `Service` JSON-LD, and a direct inquiry form that creates a CRM lead.
- **10 Vertical Industry Pages**: Tailored challenges, AI use cases, and operational outcomes for Garments & Textile, Healthcare, Education, E-Commerce, Finance & FinTech, Logistics, Real Estate, Travel, NGO, and Government.
- **Solutions / Products, Case Studies & Portfolio (Industry/Service Filters), Pricing & Packages**.
- **AI Readiness Assessment (`/assessment`)**: 8-question 4-pillar diagnostic (Strategy, Data, Security, Operations), weighted 0–100 score, maturity tier (`Explorer`, `Emerging`, `Scaling`, `Production-Ready`), prioritized recommendations, CRM lead capture, and downloadable branded **PDF Report**.
- **ROI Calculator & Project Cost Estimator (`/calculators`)**: Dual-tab Livewire 4 interactive modeling tool computing monthly/annual net savings, Year-1 ROI %, payback months, low–high engineering cost range, estimated weeks, and lead capture.
- **Live AI Demos (`/ai-demos`)**:
  1. **RAG Knowledge Base Chatbot** (retrieves grounded company docs, persists conversations/messages)
  2. **Bilingual Text Summarizer** (English bullets, Executive Summary + Risks, or Bangla summary)
  3. **Vision OCR Document Extractor** (JPG/PNG/WEBP image upload -> structured JSON extraction)
- **Book a Consultation (`/book-consultation`)**: Database-locked slot reservation (prevents double-booking under concurrency), CRM lead creation, and queued confirmation email.
- **Multi-Step Request a Quote (`/request-quote`)**: 3-step Alpine wizard with multi-service selection, timeline/budget capture, validated file upload (`PDF/DOC/DOCX/PNG/JPG/XLSX/CSV` up to 10MB stored on private disk), reference code (`QT-YYYYMMDD-XXXX`), and confirmation email.
- **Blog, Downloadable Resources & Newsletter**: Categories, email-gated resource downloads with download tracking, newsletter subscription & one-click unsubscribe token.
- **About, Team, Careers (Online Application + Private CV Upload), FAQ, Contact + Interactive Map**.
- **5 Legal & Governance Policies**: Privacy Policy, Terms of Service, Refund Policy, Cookie Policy, and Responsible AI Policy.
- **Utility & Error Pages**: Custom branded `404`, `500`, and `503` (Admin Maintenance Mode) pages + global site search (`/search`).

### 2. Client Portal (`/portal`)
- **Strict Ownership Security**: Clients can only view their own projects, milestones, files, messages, contracts, invoices, and tickets (`403 Forbidden` enforced on cross-tenant attempts).
- **Projects & Milestones**: Real-time progress bars, milestone status tracking, direct client-team messaging threads.
- **Private Signed-URL Files**: Client and team deliverables stored on `private` disk outside `public/`, served strictly via authenticated, time-limited (`30 min`) cryptographically signed URLs.
- **Quotes, Proposals & E-Sign Contracts**: View quotes, download Proposal PDFs, and electronically sign contracts (records legal signer name, timestamp, and IP address).
- **Invoices & Multi-Gateway Payments**: Download Invoice PDFs, inspect payment history, and pay balances via:
  - **Manual Bank Transfer / bKash / Nagad** (reference + receipt upload -> Admin approval)
  - **Stripe Checkout** (with HMAC-verified webhook completion)
  - **SSLCommerz** (Sandbox & Live redirect + Success/Fail/Cancel/IPN callbacks)
- **Support Desk with SLAs**: Open categorized tickets with automatic SLA target calculation (`urgent: 4h`, `high: 8h`, `medium: 24h`, `low: 48h`) and threaded replies.

### 3. Filament 5 Admin Panel (`/admin`)
- **Native TOTP 2FA / MFA**: Built-in Authenticator App enrollment with recovery codes on Admin profiles.
- **Real-Time KPI Dashboard**: Leads & Conversion %, Collected Revenue, Active Projects, Open Support Tickets + SLA Breach counter, and Today's AI Spend vs Daily Cap.
- **CRM & Sales**: Visual 6-stage Kanban **Lead Pipeline Board**, Leads manager with 1-click **AI Score** & **AI Draft Email**, Consultations, Quotes with 1-click **Create Proposal**, Proposals with **Download PDF**, and Contracts.
- **Human-in-the-Loop AI Email Queue**: AI-generated follow-up drafts always enter `pending_approval` status — nothing is ever sent to a client until a human with `approve_ai_emails` permission reviews, edits if needed, and clicks **Approve & Send**.
- **CMS & Catalog**: Pages + Page Sections Builder, Service Categories, Services, Industries, Solutions, Case Studies, Pricing Plans, Blog Posts, Media Library, FAQs, Testimonials.
- **Delivery, Finance & Support**: Projects (Milestones & Tasks repeaters), Invoices (PDF), Payments (1-click Manual Approval), Expenses, Financial Reports (Revenue, Receivables, Expenses, Net Margin, Monthly AI Cost), Support Tickets (with SLA color coding & Canned Reply inserter), Canned Replies, Team Members, Careers & Job Applications.
- **AI Governance**: Chatbot Knowledge Base (RAG), Chatbot Conversation Logs, AI Usage & Spend Logs (including blocked prompt-injection events).
- **System, Marketing & SEO**: Newsletter Campaigns, Email Templates, 301/302 SEO Redirects (with hit counter), Users, Roles & Permissions, Spatie Activity Audit Log, **16-Module Toggles**, **Tabbed Platform Settings**, Maintenance Mode, and Super-Admin **Private Backups**.

---

## 48 Pre-Architected AI Services (11 Practices)

Every service ships seeded with bilingual EN/BN content and is 100% editable in **Admin > Services**:

| # | Practice Category | Specialized Services (Each with Dedicated Detail Page & Inquiry Form) |
|---|---|---|
| 1 | **Strategy** | AI Consulting, AI Readiness Audit, AI Roadmap, ROI Analysis, Proof of Concept (PoC) |
| 2 | **Generative AI** | LLM Integration, Custom AI Assistants, RAG Knowledge Base, Prompt Engineering, Model Fine-Tuning |
| 3 | **Agents & Automation** | AI Agents, Workflow Automation, CRM / ERP AI Integration, Email Automation |
| 4 | **Conversational AI** | Website Chatbots, WhatsApp Chatbots, Messenger Chatbots, Voice Bots, Call Analysis |
| 5 | **Computer Vision** | OCR & Document Processing, Face Recognition (Consent-Based), Visual Quality Inspection, Virtual Try-On |
| 6 | **Data & Machine Learning** | Data Engineering, Predictive Analytics, Demand & Sales Forecasting, Recommendation Systems, AI-Powered Dashboards |
| 7 | **Language & Bangla NLP** | Neural Translation, Sentiment & Topic Analysis, Bangla NLP, Speech to Text |
| 8 | **Product Development** | AI SaaS Development, AI Web Applications, AI Mobile Applications, AI API Development |
| 9 | **AI Operations & MLOps** | MLOps Engineering, Cloud & On-Premise Deployment, AI Monitoring & Observability, AI Cost Optimization |
| 10 | **Trust, Security & Governance** | AI Security & Red Teaming, Data Privacy & PII Protection, AI Governance Framework, Model Evaluation & Benchmarking |
| 11 | **Enablement & Teams** | Team AI Training, Executive & Technical Workshops, AI Support & Maintenance, Dedicated AI Developer Hiring |

---

## Security, Governance & Quality

- **Encrypted Secrets at Rest**: OpenAI API keys, Gemini API keys, Stripe secrets, Stripe webhook secrets, and SSLCommerz store passwords are encrypted with Laravel `Crypt::encryptString` in the `settings` table and never returned in plain text to forms or backups.
- **AI Abuse & Injection Defenses**: `PromptInjectionGuard` filters jailbreaks, instruction-override attacks, system-prompt leaks, and oversized inputs; `AiBudgetGuard` enforces hard daily USD caps; `throttle:ai-demos` enforces per-IP minute & daily rate limits.
- **Private Storage + Signed URLs**: Career CVs, Quote RFP attachments, payment proofs, project deliverables, and system backups are stored on the `private` disk outside `public/` and served only via authenticated signed URLs.
- **Form Hardening**: CSRF tokens, strict Laravel validation rules, MIME/size restrictions, honeypot spam fields, and `throttle:public-forms` on every public endpoint.
- **HTTP Security Headers**: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy`, and `Permissions-Policy` appended globally.
- **Automated CI Pipeline**: [.github/workflows/ci.yml](.github/workflows/ci.yml) runs `composer validate`, `composer audit`, Vite production build, `vendor/bin/pint --test`, and the full Pest 5 test suite on every push/PR.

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

    subgraph Edge["Nginx (FastPanel) + TLS"]
        Nginx["Nginx Reverse Proxy + Security Headers"]
    end

    subgraph App["Laravel 13 Application (PHP 8.4)"]
        MW["Middleware: Redirects, SetLocale, Maintenance, ModuleGuard, RateLimiter"]
        Web["Public Blade + Livewire 4 + Alpine.js"]
        Portal["Client Portal (Signed URLs + Ownership Checks)"]
        Filament["Filament 5 Admin Panel (RBAC + TOTP 2FA)"]
        AI["AiManager (InjectionGuard + BudgetGuard + RAG)"]
        Pay["PaymentGatewayService (Manual / Stripe / SSLCommerz)"]
        PDF["DomPDF Renderer (Reports, Proposals, Invoices)"]
    end

    subgraph Infra["Data & Background Services"]
        DB[("MySQL 8 / SQLite")]
        Redis[("Redis Cache / Sessions / Queues")]
        Queue["Supervisor Queue Workers"]
        Cron["Laravel Scheduler (Hourly SLA & Daily Prune)"]
        Priv[("Private Storage Disk")]
    end

    subgraph External["External APIs"]
        OpenAI["OpenAI API"]
        Gemini["Google Gemini API"]
        Stripe["Stripe Checkout & Webhooks"]
        SSL["SSLCommerz Gateway & IPN"]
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
    LEADS ||--o{ LEAD_ACTIVITIES : "follow_ups"
    LEADS ||--o{ LEAD_EMAIL_DRAFTS : "ai_drafts"
    LEADS ||--o{ QUOTES : "generates"
    QUOTES ||--o{ PROPOSALS : "converts_to"
    PROPOSALS ||--o| CONTRACTS : "becomes"
    CONTRACTS ||--o| PROJECTS : "initiates"
    PROJECTS ||--o{ PROJECT_MILESTONES : "milestones"
    PROJECTS ||--o{ PROJECT_TASKS : "tasks"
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
    B --> C["AI Lead Scoring\n(0–100 + Rationale)"]
    C --> D["AI Email Draft\n(Status: pending_approval)"]
    D -->|"Human Approves"| E["Email Queued & Sent"]
    B --> F["Kanban Pipeline\n(Qualified -> Proposal Sent)"]
    F --> G["Proposal PDF\nGenerated & Shared"]
    G --> H["Client E-Signs Contract\nin Portal (IP + Timestamp)"]
    H --> I["Project Delivery\n(Milestones, Tasks, Signed Files)"]
    I --> J["Invoice Issued (PDF)"]
    J --> K["Client Pays\n(Manual / Stripe / SSLCommerz)"]
    K --> L["Invoice Paid +\nFinancial Reports Updated"]
```

### 4. Guarded AI Request Flow

```mermaid
flowchart TD
    Req["Incoming AI Request\n(Chatbot / OCR / Summary / CRM)"] --> Rate["Per-IP Rate Limiter\n(throttle:ai-demos)"]
    Rate --> Guard["PromptInjectionGuard\n(Length, Control Chars, Jailbreak Patterns)"]
    Guard -->|"Blocked"| LogBlk["Log status=blocked in ai_usage_logs\nReturn HTTP 422"]
    Guard -->|"Safe"| Budget["AiBudgetGuard\n(Today USD Spend < Daily Cap?)"]
    Budget -->|"Cap Reached"| LogCap["Log status=blocked\nReturn Limit Notice"]
    Budget -->|"Within Budget"| Resolve["AiManager Resolves Provider\nDecrypts API Key from Settings"]
    Resolve -->|"OpenAI"| OAI["OpenAiProvider"]
    Resolve -->|"Gemini"| GEM["GeminiProvider"]
    OAI --> LogOk["Log Prompt/Completion Tokens\n& USD Cost in ai_usage_logs"]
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
    SUP["support"] --> SupPerms["Support Tickets, SLA, Canned Replies, Chatbot Knowledge Base"]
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
    Supervisor["Supervisor (2 Queue Workers)\nphp artisan queue:work redis"] --> Redis
    Cron["System Cron (Every Minute)\nphp artisan schedule:run"] --> PHP
```

---

## Sitemap Tree & 16-Module Toggle Table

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
├── /book-consultation                # Calendar slot picker + email confirmation
├── /request-quote                    # 3-step Quote Wizard + private file upload
├── /blog                             # Articles, downloadable resources & newsletter
│   └── /blog/{slug}
├── /about, /team, /careers, /careers/{slug}
├── /faq, /contact, /search
├── /legal/{privacy-policy|terms-of-service|refund-policy|cookie-policy|responsible-ai-policy}
├── /sitemap.xml, /robots.txt, /llms.txt
├── /portal                           # Authenticated Client Portal
└── /admin                            # Filament 5 Admin Panel (RBAC + TOTP 2FA)
```

| Module Slug | Module Name | Default | When Disabled in Admin |
|---|---|---|---|
| `cms` | CMS & Pages | Enabled | Hidden from menus & sitemap; returns 404 |
| `services` | AI Services Catalog (48 services) | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `industries` | Industries (10 verticals) | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `solutions` | Solutions & Products | Enabled | Hidden from menus & sitemap; returns 404 |
| `case_studies` | Case Studies & Portfolio | Enabled | Hidden from menus & sitemap; returns 404 |
| `pricing` | Pricing & Packages | Enabled | Hidden from menus & sitemap; returns 404 |
| `assessment` | AI Readiness Assessment + PDF | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `calculators` | ROI & Cost Calculators | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `ai_demos` | Live AI Demos (Chatbot/OCR/Summary) | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `bookings` | Consultation Bookings | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `quotes` | Request a Quote Wizard | Enabled | Hidden from menus, sitemap & `llms.txt`; returns 404 |
| `blog` | Blog, Resources & Newsletter | Enabled | Hidden from menus & sitemap; returns 404 |
| `careers` | Team & Careers | Enabled | Hidden from menus & sitemap; returns 404 |
| `client_portal` | Client Portal (`/portal`) | Enabled | Hidden from navbar; portal routes return 404 |
| `billing` | Billing & Payments | Enabled | Disables client payment & invoice endpoints |
| `support` | Support Tickets & SLA | Enabled | Disables client support ticket routes |

---

## Installation (Local Development)

### Prerequisites
- PHP **8.4+** (`bcmath`, `curl`, `dom`, `exif`, `fileinfo`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_mysql`, `pdo_sqlite`, `sodium`, `zip`)
- Composer **2.x**
- Node.js **20+** & npm
- MySQL 8 + Redis (production) or SQLite (instant local setup)

### Quick Start

```bash
git clone https://github.com/imranbru99/laravel-ai-agency-platform.git
cd laravel-ai-agency-platform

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

Create the SQLite database, seed all 48 services + 10 industries + roles + slots, and start the server:
```bash
touch database/database.sqlite   # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Visit `http://127.0.0.1:8000` (Public Site), `http://127.0.0.1:8000/portal` (Client Portal), and `http://127.0.0.1:8000/admin` (Filament 5 Admin).

---

## Local Demo Logins (Local / Testing Only)

Seeded **strictly** when `APP_ENV` is `local` or `testing` — never created in `production`:

| Role | Login URL | Email | Password |
|---|---|---|---|
| **Super Admin** | `/admin/login` | `admin@example.com` | `Admin@12345` |
| **Sales Consultant** | `/admin/login` | `sales@example.com` | `Sales@12345` |
| **Sample Client** | `/login` → `/portal` | `client@example.com` | `Client@12345` |

> **First Step After Login**: Open **Admin > Platform Settings** to configure your company brand name (EN/BN), logos, theme colors, contacts, currency, OpenAI/Gemini API keys (encrypted at rest), and Stripe/SSLCommerz keys. Enroll TOTP 2FA under your Admin Profile.

---

## `.env` Reference

| Variable | Purpose | Production Example |
|---|---|---|
| `APP_ENV` | Application environment | `production` |
| `APP_DEBUG` | Disable debug tracebacks in prod | `false` |
| `APP_URL` | Canonical HTTPS base URL | `https://your-domain.com` |
| `DB_CONNECTION` | Database driver | `mysql` |
| `DB_HOST` / `DB_PORT` | MySQL host & port | `127.0.0.1` / `3306` |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | MySQL credentials | `ai_studio` / `ai_studio_user` / `***` |
| `CACHE_STORE` / `SESSION_DRIVER` / `QUEUE_CONNECTION` | Redis backing store | `redis` |
| `REDIS_HOST` / `REDIS_PORT` / `REDIS_PASSWORD` | Redis connection | `127.0.0.1` / `6379` / `***` |
| `MAIL_MAILER` / `MAIL_HOST` / `MAIL_PORT` | Transactional SMTP mail | `smtp` / `smtp.postmarkapp.com` / `587` |

*(AI API keys and payment gateway secrets are managed from **Admin > Platform Settings** and encrypted at rest using `APP_KEY`.)*

---

## Queue, Cron & VPS Deployment (FastPanel + Nginx)

1. **Nginx (FastPanel)**: Apply [deploy/nginx-fastpanel.conf](deploy/nginx-fastpanel.conf) pointing `root` to `<site_dir>/public` and `fastcgi_pass` to `php8.4-fpm.sock`.
2. **Production Build & Seed**:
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
3. **Queue Workers (Supervisor)**: Copy [deploy/supervisor-queue.conf](deploy/supervisor-queue.conf) to `/etc/supervisor/conf.d/ai-studio-worker.conf` and start:
   ```bash
   sudo supervisorctl reread && sudo supervisorctl update && sudo supervisorctl start ai-studio-worker:*
   ```
4. **Cron Scheduler**: Add [deploy/crontab.txt](deploy/crontab.txt) via `crontab -e`:
   ```cron
   * * * * * cd /var/www/ai_studio/data/www/example.com && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## Backups, Testing & Troubleshooting

### Backups
- **Admin Snapshots**: Super Admins can generate and download snapshots via **Admin > System & Access > Backups** (saved privately in `storage/app/private/backups`; encrypted API keys are automatically excluded from JSON config exports).
- **VPS MySQL Nightly Dump**: `mysqldump --single-transaction ai_studio | gzip > /backups/ai_studio_$(date +%F).sql.gz` synced to encrypted off-site object storage.

### Verification Commands
```bash
php artisan test           # 30 Pest tests (145 assertions)
vendor/bin/pint --test     # PSR-12 / Laravel style verification
composer audit             # Security vulnerability check
```

### Troubleshooting
- **Vite manifest not found**: Run `npm install && npm run build`.
- **Live AI demos report API key not configured**: Add your OpenAI or Gemini API key in **Admin > Platform Settings > AI Providers & Guardrails** and save.
- **403 when downloading private project file**: Signed URLs expire after 30 minutes and require an authenticated owner or staff session; reload the project page for a fresh signed download link.
- **500 on fresh VPS deploy**: Ensure `storage/` and `bootstrap/cache/` are writable by your PHP-FPM user and run `php artisan key:generate`.

---

## 🤝 Let's Connect & Collaborate

I am open to **Senior Remote Full-Stack Roles**, **AI Platform Architecture Contracts**, and **Enterprise Technical Advisory**.

- **Timezone:** `UTC+6 (Dhaka / Rangpur, Bangladesh)` — Flexible overlap with US, UK, and European business hours.
- **Delivery Mode:** Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---|---|---|
| 🌐 **Primary Portfolio** | `imrandev.bd` | [Visit Site ↗](https://imrandev.bd) |
| 📦 **Packagist Packages** | `packagist.org/packages/imrandevbd/` | [View Packages ↗](https://packagist.org/packages/imrandevbd/) |
| 💼 **LinkedIn Profile** | `linkedin.com/in/imranbru99` | [Connect ↗](https://linkedin.com/in/imranbru99) |
| 🐙 **GitHub Profile** | `github.com/imranbru99` | [Follow ↗](https://github.com/imranbru99) |
| 💬 **WhatsApp Direct** | `+880 1576-918420` | [Chat Now ↗](https://wa.me/8801576918420) |
| 📧 **Direct Email** | `me@imrandev.bd` | [Send Email ↗](mailto:me@imrandev.bd) |
| 🐦 **X (Twitter)** | `@imrandev_bd` | [Follow ↗](https://x.com/imrandev_bd) |
| 📺 **YouTube Tech** | `@ImranDevBD` | [Subscribe ↗](https://youtube.com/@ImranDevBD) |

---

<div align="center">
  <sub>Built with Laravel 13, Filament 5, Livewire 4, Tailwind CSS 4, Alpine.js & Pest 5.</sub>
</div>
