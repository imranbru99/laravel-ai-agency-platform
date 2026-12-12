<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Services\ModuleManager;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SettingsAndModulesSeeder extends Seeder
{
    public function run(): void
    {
        $settings = app(SettingsService::class);

        $defaults = [
            // Brand (100% admin editable, nothing hardcoded)
            ['brand', 'brand.name', ['en' => 'NexusAI Implementation', 'bn' => 'নেক্সাস এআই ইমপ্লিমেন্টেশন'], 'json', false],
            ['brand', 'brand.tagline', ['en' => 'Production AI Engineering, Automation & Enterprise Deployment', 'bn' => 'প্রোডাকশন এআই ইঞ্জিনিয়ারিং, অটোমেশন ও এন্টারপ্রাইজ ডিপ্লয়মেন্ট'], 'json', false],
            ['brand', 'brand.logo_light', '', 'string', false],
            ['brand', 'brand.logo_dark', '', 'string', false],
            ['brand', 'brand.favicon', '', 'string', false],
            ['brand', 'brand.footer_note', ['en' => 'Configure your company identity, legal registration, and contact details from Admin Settings.', 'bn' => 'অ্যাডমিন সেটিংস থেকে আপনার কোম্পানির পরিচয়, নিবন্ধন ও যোগাযোগের তথ্য পরিবর্তন করুন।'], 'json', false],

            // Theme colors (CSS custom properties)
            ['theme', 'theme.primary_color', '#4f46e5', 'color', false],
            ['theme', 'theme.secondary_color', '#0ea5e9', 'color', false],
            ['theme', 'theme.accent_color', '#10b981', 'color', false],
            ['theme', 'theme.default_mode', 'system', 'string', false],

            // Contacts
            ['contact', 'contact.email', 'hello@your-ai-company.example', 'string', false],
            ['contact', 'contact.phone', '+880 1700-000000', 'string', false],
            ['contact', 'contact.whatsapp', '+8801700000000', 'string', false],
            ['contact', 'contact.address', ['en' => 'Dhaka, Bangladesh (Edit address in Admin Settings)', 'bn' => 'ঢাকা, বাংলাদেশ (অ্যাডমিন সেটিংস থেকে ঠিকানা পরিবর্তন করুন)'], 'json', false],
            ['contact', 'contact.hours', ['en' => 'Sun–Thu: 9:00 AM – 6:00 PM (GMT+6)', 'bn' => 'রবি–বৃহস্পতি: সকাল ৯টা – সন্ধ্যা ৬টা (GMT+6)'], 'json', false],
            ['contact', 'contact.map_embed_url', '', 'string', false],
            ['contact', 'contact.latitude', '23.8103', 'string', false],
            ['contact', 'contact.longitude', '90.4125', 'string', false],

            // Currency
            ['currency', 'currency.code', 'USD', 'string', false],
            ['currency', 'currency.symbol', '$', 'string', false],
            ['currency', 'currency.position', 'before', 'string', false],
            ['currency', 'currency.tax_rate_percent', '0', 'float', false],

            // Social links
            ['social', 'social.linkedin', 'https://linkedin.com', 'string', false],
            ['social', 'social.github', 'https://github.com', 'string', false],
            ['social', 'social.x', 'https://x.com', 'string', false],
            ['social', 'social.facebook', 'https://facebook.com', 'string', false],
            ['social', 'social.youtube', 'https://youtube.com', 'string', false],

            // Languages
            ['languages', 'languages.default', 'en', 'string', false],
            ['languages', 'languages.enabled', ['en', 'bn'], 'json', false],

            // Mail
            ['mail', 'mail.from_name', 'NexusAI Implementation', 'string', false],
            ['mail', 'mail.from_address', 'noreply@your-ai-company.example', 'string', false],
            ['mail', 'mail.notification_email', 'sales@your-ai-company.example', 'string', false],

            // AI Provider Settings (keys stored encrypted!)
            ['ai', 'ai.provider', 'openai', 'string', false],
            ['ai', 'ai.openai_api_key', '', 'string', true],
            ['ai', 'ai.openai_model', 'gpt-4o-mini', 'string', false],
            ['ai', 'ai.gemini_api_key', '', 'string', true],
            ['ai', 'ai.gemini_model', 'gemini-2.0-flash', 'string', false],
            ['ai', 'ai.daily_spend_cap_usd', '5.00', 'float', false],
            ['ai', 'ai.max_tokens_per_request', '800', 'integer', false],
            ['ai', 'ai.demo_rate_limit_per_min', '8', 'integer', false],
            ['ai', 'ai.temperature', '0.3', 'float', false],

            // Payment Gateways (secrets encrypted!)
            ['payments', 'payments.manual_enabled', true, 'boolean', false],
            ['payments', 'payments.manual_instructions', "Bank Transfer / MFS Instructions:\nConfigure your bank account or bKash/Nagad merchant details in Admin > Settings > Payments.", 'string', false],
            ['payments', 'payments.stripe_enabled', false, 'boolean', false],
            ['payments', 'payments.stripe_public_key', '', 'string', false],
            ['payments', 'payments.stripe_secret_key', '', 'string', true],
            ['payments', 'payments.stripe_webhook_secret', '', 'string', true],
            ['payments', 'payments.sslcommerz_enabled', false, 'boolean', false],
            ['payments', 'payments.sslcommerz_sandbox', true, 'boolean', false],
            ['payments', 'payments.sslcommerz_store_id', '', 'string', false],
            ['payments', 'payments.sslcommerz_store_password', '', 'string', true],

            // SEO Defaults
            ['seo', 'seo.meta_title_suffix', ' | Enterprise AI Implementation', 'string', false],
            ['seo', 'seo.default_description', ['en' => 'End-to-end AI consulting, generative AI, automation agents, computer vision, Bangla NLP, and MLOps engineering.', 'bn' => 'এআই কনসালটিং, জেনারেটিভ এআই, অটোমেশন এজেন্ট, কম্পিউটার ভিশন, বাংলা এনএলপি এবং এমএলঅপস ইঞ্জিনিয়ারিং।'], 'json', false],
            ['seo', 'seo.robots_txt', "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /portal\nSitemap: /sitemap.xml\n", 'string', false],
            ['seo', 'seo.llms_txt_intro', 'Enterprise AI implementation, consulting, generative AI, agents, computer vision, data engineering, and MLOps services.', 'string', false],

            // Maintenance Mode
            ['maintenance', 'maintenance.enabled', false, 'boolean', false],
            ['maintenance', 'maintenance.message', ['en' => 'We are performing scheduled maintenance. Please check back shortly.', 'bn' => 'নির্ধারিত রক্ষণাবেক্ষণ চলছে। অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।'], 'json', false],
        ];

        foreach ($defaults as [$group, $key, $value, $type, $encrypt]) {
            if ($settings->get($key) === null) {
                $settings->set($key, $value, $group, $type, $encrypt);
            }
        }

        // All 16 toggleable modules
        $modules = [
            ['cms', ['en' => 'CMS & Pages', 'bn' => 'সিএমএস ও পেজ'], ['en' => 'Dynamic pages, sections, sliders, FAQs, and testimonials.', 'bn' => 'ডাইনামিক পেজ, সেকশন, স্লাইডার, এফএকিউ ও টেস্টিমোনিয়াল।'], 1],
            ['services', ['en' => 'AI Services Catalog', 'bn' => 'এআই সার্ভিস ক্যাটালগ'], ['en' => '11 service categories and 49 detailed AI service pages.', 'bn' => '১১টি ক্যাটাগরি ও ৪৯টি বিস্তারিত এআই সার্ভিস পেজ।'], 2],
            ['industries', ['en' => 'Industries', 'bn' => 'ইন্ডাস্ট্রি'], ['en' => '10 vertical industry solution pages.', 'bn' => '১০টি ইন্ডাস্ট্রি সলিউশন পেজ।'], 3],
            ['solutions', ['en' => 'Solutions & Products', 'bn' => 'সলিউশন ও প্রোডাক্ট'], ['en' => 'Productized AI accelerators and enterprise platforms.', 'bn' => 'প্রোডাক্টাইজড এআই অ্যাক্সেলারেটর ও এন্টারপ্রাইজ প্ল্যাটফর্ম।'], 4],
            ['case_studies', ['en' => 'Case Studies & Portfolio', 'bn' => 'কেস স্টাডি ও পোর্টফোলিও'], ['en' => 'Filterable implementation case studies.', 'bn' => 'ফিল্টারযোগ্য ইমপ্লিমেন্টেশন কেস স্টাডি।'], 5],
            ['pricing', ['en' => 'Pricing & Packages', 'bn' => 'প্রাইসিং ও প্যাকেজ'], ['en' => 'Transparent engagement tiers and retainer models.', 'bn' => 'স্বচ্ছ এনগেজমেন্ট ও রিটেইনার মডেল।'], 6],
            ['assessment', ['en' => 'AI Readiness Assessment', 'bn' => 'এআই রেডিনেস অ্যাসেসমেন্ট'], ['en' => 'Interactive readiness quiz, maturity score, and PDF report.', 'bn' => 'ইন্টারেক্টিভ কুইজ, স্কোর ও পিডিএফ রিপোর্ট।'], 7],
            ['calculators', ['en' => 'ROI & Cost Calculators', 'bn' => 'আরওআই ও কস্ট ক্যালকুলেটর'], ['en' => 'ROI calculator and AI project cost estimator.', 'bn' => 'আরওআই ক্যালকুলেটর ও প্রজেক্ট কস্ট এস্টিমেটর।'], 8],
            ['ai_demos', ['en' => 'Live AI Demos', 'bn' => 'লাইভ এআই ডেমো'], ['en' => 'Rate-limited RAG chatbot, OCR extractor, and text summarizer.', 'bn' => 'রেট-লিমিটেড চ্যাটবট, ওসিআর এবং টেক্সট সামারাইজার।'], 9],
            ['bookings', ['en' => 'Consultation Bookings', 'bn' => 'কনসালটেশন বুকিং'], ['en' => 'Calendar slot picker and booking confirmations.', 'bn' => 'ক্যালেন্ডার স্লট পিকার ও বুকিং কনফার্মেশন।'], 10],
            ['quotes', ['en' => 'Request a Quote', 'bn' => 'কোটেশন অনুরোধ'], ['en' => 'Multi-step quote wizard with file upload and PDF proposals.', 'bn' => 'ফাইল আপলোডসহ মাল্টি-স্টেপ কোট উইজার্ড ও পিডিএফ প্রপোজাল।'], 11],
            ['blog', ['en' => 'Blog, Resources & Newsletter', 'bn' => 'ব্লগ, রিসোর্স ও নিউজলেটার'], ['en' => 'Articles, downloadable guides, and newsletter campaigns.', 'bn' => 'আর্টিকেল, ডাউনলোডযোগ্য গাইড ও নিউজলেটার।'], 12],
            ['careers', ['en' => 'Team & Careers', 'bn' => 'টিম ও ক্যারিয়ার'], ['en' => 'Team directory, open positions, and online applications.', 'bn' => 'টিম ডিরেক্টরি, চাকরির বিজ্ঞপ্তি ও অনলাইন আবেদন।'], 13],
            ['client_portal', ['en' => 'Client Portal', 'bn' => 'ক্লায়েন্ট পোর্টাল'], ['en' => 'Projects, milestones, private files, messages, contracts, invoices.', 'bn' => 'প্রজেক্ট, মাইলস্টোন, প্রাইভেট ফাইল, মেসেজ, কন্ট্রাক্ট ও ইনভয়েস।'], 14],
            ['billing', ['en' => 'Billing & Payments', 'bn' => 'বিলিং ও পেমেন্ট'], ['en' => 'Invoices, Manual/Stripe/SSLCommerz payments, expenses, reports.', 'bn' => 'ইনভয়েস, ম্যানুয়াল/স্ট্রাইপ/এসএসএলকমার্জ পেমেন্ট ও রিপোর্ট।'], 15],
            ['support', ['en' => 'Support Tickets & SLA', 'bn' => 'সাপোর্ট টিকেট ও এসএলএ'], ['en' => 'Client support ticketing with SLA tracking and canned replies.', 'bn' => 'এসএলএ ট্র্যাকিং ও ক্যানড রিপ্লাইসহ সাপোর্ট টিকেট।'], 16],
        ];

        foreach ($modules as [$slug, $name, $desc, $order]) {
            Module::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $desc,
                    'sort_order' => $order,
                ]
            );
        }

        app(ModuleManager::class)->clearCache();
    }
}
