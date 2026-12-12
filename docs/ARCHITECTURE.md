# Architecture Plan, Folder Structure & Database Schema

## 1. System Overview

A modular, multi-lingual (English & Bangla), white-label AI Implementation Service Provider platform built on:
- **Backend**: Laravel 13, PHP 8.4, Livewire 4, Filament 5 (Admin Panel with native 2FA/MFA), Spatie Permission (RBAC), Spatie Activitylog (Audit Trail), DomPDF (Proposals, Assessment Reports, Invoices)
- **Frontend**: Tailwind CSS 4, Alpine.js 3, mobile-first WCAG 2.1 AA responsive UI, admin-configurable brand colors (CSS variables), light & dark mode
- **Data & Runtime**: MySQL 8 (production) / SQLite (local/CI test compatibility), Redis (cache, sessions, queues), Laravel Queue Workers & Scheduler, Nginx (FastPanel-compatible VPS deployment)
- **AI Layer**: Unified `AiProviderInterface` supporting OpenAI and Google Gemini with encrypted API keys in admin settings, prompt-injection protection, per-IP rate limiting, and daily USD spend cap tracking.

---

## 2. Modularity Design

Every business capability is registered in the `modules` table and managed via `App\Services\ModuleManager`:

| Module Slug | Public Routes / Features | Disabled Behavior |
|---|---|---|
| `cms` | Dynamic CMS pages, sections, sliders, FAQs, testimonials, legal pages | Hidden from nav, 404 on module routes |
| `services` | 11 categories, 49 AI service detail pages, service inquiry form | Hidden from nav/sitemap, 404 |
| `industries` | 10 vertical industry pages | Hidden from nav/sitemap, 404 |
| `solutions` | Packaged AI products & solutions catalog | Hidden from nav/sitemap, 404 |
| `case_studies` | Filterable case studies & portfolio | Hidden from nav/sitemap, 404 |
| `pricing` | Pricing tiers & packages | Hidden from nav/sitemap, 404 |
| `assessment` | Interactive AI Readiness Quiz + score + PDF report + lead capture | Hidden from nav/sitemap, 404 |
| `calculators` | ROI Calculator & Project Cost Estimator | Hidden from nav/sitemap, 404 |
| `ai_demos` | Live RAG Chatbot, OCR Document Extractor, Text Summarizer | Hidden from nav/sitemap, 404 |
| `bookings` | Consultation slot picker & booking confirmation | Hidden from nav/sitemap, 404 |
| `quotes` | Multi-step Request a Quote with file upload | Hidden from nav/sitemap, 404 |
| `blog` | Blog posts, resources, downloads, newsletter | Hidden from nav/sitemap, 404 |
| `careers` | Team directory, job openings, online application | Hidden from nav/sitemap, 404 |
| `client_portal` | Authenticated client dashboard (`/portal`) | Disabled login/routes |
| `billing` | Invoices, Manual / Stripe / SSLCommerz payments, expenses | Disabled payment routes |
| `support` | Client & Admin support ticketing with SLA & canned replies | Disabled ticket routes |

Middleware `EnsureModuleEnabled` enforces 404 on any route belonging to a disabled module. `NavigationService`, `SitemapController`, and `LlmsTxtController` automatically exclude disabled modules.

---

## 3. Folder Structure

```text
app/
├── Console/Commands/           # Scheduled commands (SLA escalation, daily AI spend reset alerts, backup)
├── Enums/                      # LeadStage, PaymentGateway, PaymentStatus, TicketStatus, TicketPriority, etc.
├── Filament/
│   ├── Pages/                  # SettingsManager, ModuleManager, LeadPipelineBoard, SeoManager, FinancialReports, SystemBackup
│   ├── Resources/              # Full CRUD Filament 5 resources for CMS, Services, CRM, Projects, Billing, Support, AI, Users/Roles
│   └── Widgets/                # DashboardStatsOverview, LeadsPipelineChart, RevenueExpenseChart, AiUsageWidget
├── Http/
│   ├── Controllers/
│   │   ├── Public/             # Home, Service, Industry, Solution, CaseStudy, Pricing, Blog, Career, Booking, Quote, Contact, Legal, Search
│   │   ├── Portal/             # ClientPortal Dashboard, Projects, Files (signed URL), Messages, Tickets, Quotes, Contracts, Invoices
│   │   ├── Payments/           # ManualPayment, StripeWebhook, SslCommerzCallback
│   │   └── Seo/                # SitemapController, RobotsController, LlmsTxtController, RedirectMiddleware
│   └── Middleware/             # SetLocale, EnsureModuleEnabled, HandleRedirects, SecurityHeaders, CheckMaintenanceMode
├── Jobs/                       # ScoreLeadJob, GenerateAiEmailDraftJob, SendNewsletterCampaignJob, SendBookingConfirmationJob
├── Livewire/
│   ├── AssessmentQuiz.php      # Interactive AI Readiness Assessment + PDF report
│   ├── RoiCostCalculator.php   # ROI Calculator & Project Cost Estimator
│   ├── LiveAiDemos.php         # Chatbot (RAG), OCR/Document Extractor, Text Summarizer
│   ├── QuoteRequestWizard.php  # Multi-step quote form with private file uploads
│   ├── ConsultationBooking.php # Calendar slot booking with confirmation
│   └── PublicSearch.php        # Site-wide search across enabled modules
├── Mail/                       # BookingConfirmedMail, QuoteReceivedMail, LeadFollowUpMail, InvoiceIssuedMail, NewsletterMail
├── Models/                     # Eloquent models with HasTranslations, Spatie LogsActivity, and scoped queries
├── Policies/                   # Spatie Permission-backed policies for every resource and portal entity
└── Services/
    ├── AI/
    │   ├── Contracts/AiProviderInterface.php
    │   ├── Providers/OpenAiProvider.php
    │   ├── Providers/GeminiProvider.php
    │   ├── AiManager.php
    │   ├── PromptInjectionGuard.php
    │   ├── AiBudgetGuard.php
    │   └── KnowledgeBaseService.php
    ├── Payments/               # PaymentManager, StripeGateway, SslCommerzGateway, ManualGateway
    ├── Pdf/PdfRenderer.php     # DomPDF wrapper for Proposals, Assessment Reports, Invoices
    ├── SettingsService.php     # Cached + encrypted settings store
    ├── ModuleManager.php       # Cached module registry & toggles
    └── NavigationService.php   # Dynamic menus filtered by enabled modules & locale
config/
deploy/                         # Nginx (FastPanel compatible), Supervisor queue worker, cron, Docker compose
docs/
├── ARCHITECTURE.md             # This document
└── screenshots/                # Real screenshots of the running application
lang/
├── en/                         # English UI translations
└── bn/                         # Bangla UI translations
resources/views/
├── layouts/                    # app.blade.php (public), portal.blade.php (client portal)
├── components/                 # Accessible UI primitives, language switcher, dark mode toggle, forms, SEO tags
├── public/                     # All 16 public page groups + service/industry/case-study detail views
├── portal/                     # Client portal views
├── pdf/                        # Readiness report, proposal, invoice PDF templates
├── emails/                     # Branded responsive transactional email templates
└── errors/                     # Custom branded 404.blade.php & 500.blade.php
```

---

## 4. Database Schema

### Core, Auth, Settings & Modularity
- `users`: id, name, email, password, phone, company, avatar, locale, is_active, app_authentication_secret (Filament 2FA), app_authentication_recovery_codes, email_verified_at, remember_token, timestamps
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (Spatie Permission)
- `activity_log` (Spatie Activitylog)
- `settings`: id, group, key (unique), value (longText), type (string/json/boolean/color/encrypted), is_encrypted, timestamps
- `modules`: id, slug (unique), name (json), description (json), is_enabled, sort_order, timestamps

### CMS, SEO & Communications
- `pages`: id, slug (unique), title (json), excerpt (json), content (json), template, is_published, is_sample, seo_title (json), seo_description (json), og_image, schema_json, published_at, timestamps
- `page_sections`: id, page_id, type (hero/features/stats/cta/faq/custom), heading (json), subheading (json), body (json), settings (json), sort_order, is_active, timestamps
- `menus`: id, key (unique: header/footer_company/footer_services/footer_legal), name, timestamps
- `menu_items`: id, menu_id, parent_id, label (json), url, route_name, module_slug, target, sort_order, is_active, timestamps
- `sliders`: id, title (json), subtitle (json), cta_label (json), cta_url, image_path, sort_order, is_active, is_sample, timestamps
- `media_items`: id, title, file_path, disk, mime_type, size_bytes, alt_text (json), uploaded_by, timestamps
- `faqs`: id, category, question (json), answer (json), service_id (nullable), sort_order, is_published, is_sample, timestamps
- `testimonials`: id, client_name, client_role, company_name, quote (json), rating, avatar_path, is_published, is_sample, sort_order, timestamps
- `redirects`: id, from_path (unique), to_url, status_code (301/302), hits, is_active, timestamps
- `email_templates`: id, key (unique), name, subject (json), body_html (json), variables (json), is_active, timestamps
- `sms_templates`: id, key (unique), name, body (json), is_active, timestamps
- `newsletter_subscribers`: id, email (unique), name, locale, status (subscribed/unsubscribed), unsubscribe_token, subscribed_at, timestamps
- `newsletter_campaigns`: id, subject (json), body_html (json), status (draft/scheduled/sent), sent_count, scheduled_at, sent_at, created_by, timestamps

### Services, Industries, Solutions, Case Studies, Pricing
- `service_categories`: id, slug (unique), name (json), description (json), icon, sort_order, is_published, timestamps
- `services`: id, service_category_id, slug (unique), name (json), short_description (json), problem (json), solution (json), deliverables (json), process_steps (json), tech_stack (json), timeline (json), starting_price (decimal nullable), price_note (json), faqs (json), is_featured, is_published, is_sample, sort_order, seo_title (json), seo_description (json), timestamps
- `industries`: id, slug (unique), name (json), summary (json), challenges (json), ai_use_cases (json), expected_outcomes (json), icon, is_published, sort_order, seo_title (json), seo_description (json), timestamps
- `solutions`: id, slug (unique), name (json), tagline (json), description (json), features (json), deployment_options (json), demo_url, is_published, is_sample, sort_order, timestamps
- `case_studies`: id, slug (unique), title (json), client_label, industry_id, service_id, summary (json), challenge (json), solution (json), architecture (json), outcomes (json), tech_stack (json), cover_image, is_featured, is_published, is_sample, published_at, timestamps
- `pricing_plans`: id, slug (unique), name (json), subtitle (json), billing_cycle (monthly/project/retainer), price (decimal), features (json), cta_label (json), is_highlighted, is_published, is_sample, sort_order, timestamps

### Blog, Resources, Team & Careers
- `blog_categories`: id, slug (unique), name (json), timestamps
- `blog_posts`: id, blog_category_id, author_id, slug (unique), title (json), excerpt (json), content (json), cover_image, tags (json), read_time_minutes, is_published, is_sample, published_at, seo_title (json), seo_description (json), timestamps
- `resources`: id, slug (unique), title (json), description (json), type (whitepaper/checklist/template/guide), file_path, disk, requires_email, download_count, is_published, is_sample, timestamps
- `team_members`: id, name, role (json), bio (json), specialties (json), avatar_path, linkedin_url, github_url, is_published, is_sample, sort_order, timestamps
- `job_postings`: id, slug (unique), title (json), department, location, employment_type, salary_range, description (json), requirements (json), is_published, is_sample, closes_at, timestamps
- `job_applications`: id, job_posting_id, full_name, email, phone, portfolio_url, cover_letter, cv_path, status (new/reviewing/interview/offer/rejected), notes, timestamps

### CRM, Assessments, Bookings, Quotes, Proposals, Contracts
- `leads`: id, name, email, phone, company, service_id, source, stage (new/qualified/proposal_sent/negotiation/won/lost), estimated_value, notes, ai_score (0-100), ai_score_rationale, assigned_to, next_follow_up_at, is_sample, timestamps
- `lead_activities`: id, lead_id, user_id, type (note/call/email/meeting/follow_up), summary, details, due_at, completed_at, timestamps
- `lead_email_drafts`: id, lead_id, created_by, approved_by, subject, body, status (pending_approval/approved/sent/rejected), ai_model, sent_at, timestamps
- `readiness_assessments`: id, lead_id, name, email, company, answers (json), category_scores (json), total_score, maturity_level, recommendations (json), report_token (unique), timestamps
- `roi_calculations`: id, lead_id, calculator_type (roi/cost_estimator), email, company, inputs (json), results (json), timestamps
- `consultation_slots`: id, slot_date, start_time, end_time, timezone, is_booked, is_active, timestamps
- `consultations`: id, consultation_slot_id, lead_id, name, email, phone, company, service_id, topic, meeting_url, status (pending/confirmed/completed/cancelled), confirmation_token, timestamps
- `quotes`: id, reference_code (unique), lead_id, user_id, name, email, phone, company, service_ids (json), project_scope, budget_range, timeline, attachment_path, status (new/reviewed/proposal_sent/accepted/declined), estimated_amount, timestamps
- `proposals`: id, proposal_number (unique), quote_id, lead_id, client_user_id, title, executive_summary, scope_items (json), deliverables (json), timeline_summary, subtotal, tax_amount, total_amount, currency, valid_until, status (draft/sent/accepted/rejected), accepted_at, timestamps
- `contracts`: id, contract_number (unique), proposal_id, client_user_id, project_id, title, body_html, value_amount, currency, status (draft/sent/signed/active/completed/terminated), signed_by_name, signed_at, signed_ip, timestamps

### Client Portal, Projects, Billing & Support
- `projects`: id, code (unique), client_user_id, manager_user_id, contract_id, title, description, status (discovery/in_progress/review/completed/on_hold), progress_percent, budget_amount, currency, starts_at, due_at, is_sample, timestamps
- `project_milestones`: id, project_id, title, description, due_at, status (pending/in_progress/completed), amount, sort_order, timestamps
- `project_tasks`: id, project_id, milestone_id, assigned_to, title, description, status (todo/in_progress/review/done), priority, estimated_hours, due_at, timestamps
- `time_entries`: id, project_id, task_id, user_id, description, minutes, billable, hourly_rate, logged_date, timestamps
- `project_files`: id, project_id, uploaded_by, title, file_path, disk (private), mime_type, size_bytes, visible_to_client, timestamps
- `project_messages`: id, project_id, user_id, body, is_internal, timestamps
- `invoices`: id, invoice_number (unique), client_user_id, project_id, status (draft/sent/paid/partial/overdue/cancelled), subtotal, tax_amount, total_amount, paid_amount, currency, issued_at, due_at, paid_at, notes, is_sample, timestamps
- `invoice_items`: id, invoice_id, description, quantity, unit_price, line_total, timestamps
- `payments`: id, invoice_id, client_user_id, gateway (manual/stripe/sslcommerz), transaction_ref, amount, currency, status (pending/completed/failed/refunded), proof_path, gateway_payload (json), paid_at, timestamps
- `expenses`: id, project_id, category, vendor, description, amount, currency, incurred_on, receipt_path, recorded_by, timestamps
- `support_tickets`: id, ticket_number (unique), client_user_id, project_id, assigned_to, subject, category, priority (low/medium/high/urgent), status (open/in_progress/waiting_client/resolved/closed), sla_due_at, first_responded_at, resolved_at, is_sample, timestamps
- `ticket_replies`: id, support_ticket_id, user_id, body, is_internal, attachment_path, timestamps
- `canned_replies`: id, title, shortcut, category, body, is_active, timestamps

### AI Knowledge Base, Chat Logs & Usage Tracking
- `chatbot_knowledge_items`: id, title, category, content, keywords (json), is_active, timestamps
- `chatbot_conversations`: id, session_id (unique), user_id, ip_address, locale, message_count, timestamps
- `chatbot_messages`: id, chatbot_conversation_id, role (user/assistant/system), content, tokens_used, timestamps
- `ai_usage_logs`: id, provider (openai/gemini), model, feature (chatbot/ocr/summary/lead_scoring/email_draft), prompt_tokens, completion_tokens, estimated_cost_usd (decimal 10,6), status (success/blocked/error), error_message, ip_address, user_id, timestamps
