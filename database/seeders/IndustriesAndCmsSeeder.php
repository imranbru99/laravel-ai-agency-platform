<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\JobPosting;
use App\Models\Page;
use App\Models\PricingPlan;
use App\Models\ResourceItem;
use App\Models\Service;
use App\Models\Solution;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class IndustriesAndCmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. All 10 Industries (published capability pages)
        $industries = [
            ['garments-and-textile', 'Garments & Textile', 'গার্মেন্টস ও টেক্সটাইল', 'Computer vision fabric inspection, buyer LC/PO document OCR, production line balancing, and demand forecasting.', ['Manual defect checking bottlenecks', 'Complex buyer compliance & LC paperwork', 'Inventory and fabric waste across styles'], ['Vision QA camera pipelines for fabric defects', 'Automated LC/packing-list OCR into ERP', 'Order-level demand & cutting-room optimization'], ['Faster QA throughput', 'Reduced manual data entry errors', 'Improved on-time shipment visibility']],
            ['healthcare', 'Healthcare', 'স্বাস্থ্যসেবা', 'Privacy-first clinical documentation assistants, prescription & lab OCR, triage bots, and appointment automation.', ['High clinician documentation burden', 'Handwritten & scanned diagnostic records', 'Patient scheduling and follow-up drop-offs'], ['Consent-first prescription & lab report OCR', 'Bilingual patient intake & appointment assistants', 'Automated clinical coding & summary drafts'], ['Reduced administrative hours', 'Structured patient records', '24/7 bilingual patient guidance']],
            ['education', 'Education', 'শিক্ষা', 'Bilingual tutoring copilots, automated grading assistance, student retention analytics, and campus knowledge RAG.', ['Large student-to-instructor ratios', 'Time-consuming rubric assessment', 'Fragmented institutional policies and syllabi'], ['Curriculum-grounded Bangla & English study assistants', 'Rubric-aligned draft feedback tools', 'Early-warning student engagement analytics'], ['Personalized learner support', 'Faster instructor feedback cycles', 'Centralized academic knowledge search']],
            ['e-commerce', 'E-Commerce', 'ই-কমার্স', 'Omnichannel WhatsApp/Messenger shopping bots, personalized search & recommendations, virtual try-on, and return analytics.', ['High cart abandonment and repetitive DM inquiries', 'Manual catalog tagging across thousands of SKUs', 'Inventory stockouts and return fraud'], ['24/7 Bangla/English WhatsApp & Messenger sales bots', 'AI catalog enrichment and semantic product search', 'Demand forecasting and personalized recommendations'], ['Faster customer response times', 'Higher conversion from messaging channels', 'Lower stockout and overstock risk']],
            ['finance', 'Finance & FinTech', 'ফাইন্যান্স ও ফিনটেক', 'KYC/document extraction, fraud & anomaly detection, credit risk scoring, and compliant internal policy copilots.', ['Manual KYC and loan document verification', 'Evolving transaction fraud patterns', 'Strict regulatory auditability requirements'], ['Automated NID, statement, and invoice OCR verification', 'Real-time transaction anomaly scoring', 'Auditable RAG assistants for compliance officers'], ['Faster onboarding turnaround', 'Auditable decision trails', 'Proactive anomaly alerts']],
            ['logistics', 'Logistics & Supply Chain', 'লজিস্টিকস ও সাপ্লাই চেইন', 'Waybill & customs OCR, ETA prediction, route optimization, and automated shipment exception handling.', ['Paper-heavy customs and freight bills', 'Unpredictable transit delays and SLA penalties', 'High customer support volume for shipment status'], ['Customs & bill-of-lading automated extraction', 'Predictive ETA & delay alerting', 'WhatsApp shipment tracking & dispatch bots'], ['Accelerated customs documentation', 'Proactive delay notifications', 'Lower support ticket load']],
            ['real-estate', 'Real Estate', 'রিয়েল এস্টেট', '24/7 multilingual buyer qualification bots, property matching engines, lease document extraction, and market pricing analytics.', ['Slow lead response across portals and social ads', 'Unstructured lease and deed agreements', 'Inconsistent property valuation workflows'], ['Instant lead qualification & site-visit scheduling bots', 'Contract & lease clause extraction', 'Comparable pricing and demand dashboards'], ['Higher qualified site-visit bookings', 'Rapid lease review workflows', 'Data-backed pricing insights']],
            ['travel', 'Travel & Hospitality', 'ভ্রমণ ও হসপিটালিটি', 'Multilingual itinerary assistants, booking automation, dynamic demand forecasting, and review sentiment intelligence.', ['Peak-season customer support overload', 'Fragmented multi-supplier itinerary building', 'Unstructured guest feedback across channels'], ['Conversational trip planning & booking assistants', 'Automated voucher & invoice extraction', 'Cross-channel guest sentiment monitoring'], ['Instant 24/7 traveler support', 'Streamlined agency operations', 'Actionable guest experience insights']],
            ['ngo', 'NGO & Development', 'এনজিও ও উন্নয়ন সংস্থা', 'Bangla field-report summarization, M&E impact dashboards, beneficiary support bots, and grant compliance RAG.', ['Thousands of unstructured field reports in Bangla/English', 'Complex donor reporting & M&E requirements', 'Limited technical staff for data analysis'], ['Automated Bangla/English field report synthesis', 'Grant & SOP knowledge base with citations', 'Interactive M&E impact and fund allocation dashboards'], ['Faster donor reporting', 'Greater visibility into field programs', 'Accessible multilingual community outreach']],
            ['government', 'Government & Public Sector', 'সরকারি ও জনসেবা খাত', 'On-premise Bangla citizen service portals, secure document digitization, speech-to-text, and governance-first AI.', ['Strict data sovereignty and on-premise hosting mandates', 'Large archives of scanned Bangla documents', 'High citizen inquiry volumes across departments'], ['Air-gapped on-premise Bangla OCR & archive search', 'Bilingual citizen service guidance portals', 'Speech-to-text for hearings and administrative records'], ['Full data residency & auditability', 'Faster citizen service access', 'Searchable digitized public archives']],
        ];

        foreach ($industries as $i => [$slug, $nameEn, $nameBn, $summaryEn, $challenges, $useCases, $outcomes]) {
            Industry::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => ['en' => $nameEn, 'bn' => $nameBn],
                    'summary' => ['en' => $summaryEn, 'bn' => $nameBn.' খাতের জন্য নির্ভরযোগ্য ও নিরাপদ এআই বাস্তবায়ন। '.$summaryEn],
                    'challenges' => array_map(fn ($c) => ['en' => $c, 'bn' => $c], $challenges),
                    'ai_use_cases' => array_map(fn ($u) => ['en' => $u, 'bn' => $u], $useCases),
                    'expected_outcomes' => array_map(fn ($o) => ['en' => $o, 'bn' => $o], $outcomes),
                    'sort_order' => $i + 1,
                    'is_published' => true,
                ]
            );
        }

        // 2. Legal & Company Pages (editable in Admin CMS)
        $pages = [
            ['about', 'About Us', 'আমাদের সম্পর্কে', 'Engineering-first AI implementation company focused on measurable business delivery, security, and long-term maintainability.', '<p>We partner with leadership and engineering teams to take artificial intelligence from initial strategy and readiness audits to resilient, observable production systems.</p><p>Edit this page anytime in <strong>Admin &gt; CMS &gt; Pages</strong> to reflect your exact company history, mission, and leadership details.</p>'],
            ['privacy-policy', 'Privacy Policy', 'গোপনীয়তা নীতি', 'How we collect, process, encrypt, and protect personal and organizational data.', '<h2>1. Information We Collect</h2><p>We collect information you explicitly submit through contact forms, quote requests, consultation bookings, AI readiness assessments, job applications, and client portal accounts.</p><h2>2. Data Security & Encryption</h2><p>Sensitive credentials and API keys are encrypted at rest. Private project files and attachments are stored outside public web roots and served strictly via authenticated, time-limited signed URLs.</p><h2>3. Contact & Data Requests</h2><p>To request access, correction, or deletion of your personal data, contact our privacy team using the email listed in the site footer.</p>'],
            ['terms-of-service', 'Terms of Service', 'ব্যবহারের শর্তাবলী', 'Terms governing website usage, interactive tools, live AI demos, and client engagements.', '<h2>1. Acceptance of Terms</h2><p>By accessing this website, interactive calculators, or client portal, you agree to these Terms of Service.</p><h2>2. Engagements & Deliverables</h2><p>Specific engineering deliverables, service level agreements, intellectual property ownership, and payment schedules are governed by the signed Statement of Work (SOW) and Master Services Agreement.</p><h2>3. Acceptable Use of Live Demos</h2><p>Public AI demos are rate-limited and monitored against prompt injection and automated abuse. Do not submit regulated or confidential data into public demonstration sandboxes.</p>'],
            ['refund-policy', 'Refund Policy', 'রিফান্ড নীতি', 'Transparent billing, milestone acceptance, and refund terms for consulting and engineering engagements.', '<h2>1. Milestone-Based Billing</h2><p>Project invoices are tied to clearly defined milestones and deliverables agreed in your signed proposal and contract.</p><h2>2. Refunds & Cancellations</h2><p>Unused prepaid retainer hours or cancelled upcoming milestones are refundable or creditable according to the notice period specified in your signed agreement. Completed and accepted milestones are non-refundable.</p>'],
            ['cookie-policy', 'Cookie Policy', 'কুকি নীতি', 'Essential cookies used for authentication, security, language selection, and theme preferences.', '<h2>1. Essential Cookies</h2><p>We use strictly necessary cookies for session security (CSRF protection), client portal authentication, and remembering your preferred language (English/Bangla).</p><h2>2. Local Preferences</h2><p>Light and dark theme preferences are stored locally in your browser without third-party tracking.</p>'],
            ['responsible-ai-policy', 'Responsible AI Policy', 'দায়িত্বশীল এআই নীতি', 'Our engineering commitments to human oversight, consent-based computer vision, privacy, evaluation, and safety.', '<h2>1. Human-in-the-Loop Governance</h2><p>High-stakes actions — including external customer emails, financial approvals, and clinical/legal outputs — require explicit human review and approval before execution.</p><h2>2. Consent & Privacy</h2><p>Biometric and face recognition solutions are engineered strictly on an opt-in, consent-based architecture with data minimization and retention controls.</p><h2>3. Guardrails & Transparency</h2><p>We implement OWASP LLM Top 10 defenses, prompt-injection filtering, spend caps, and evaluation benchmarks before deploying generative AI into production.</p>'],
        ];

        foreach ($pages as [$slug, $titleEn, $titleBn, $excerptEn, $contentEn]) {
            Page::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => ['en' => $titleEn, 'bn' => $titleBn],
                    'excerpt' => ['en' => $excerptEn, 'bn' => $excerptEn],
                    'content' => ['en' => $contentEn, 'bn' => $contentEn],
                    'template' => str_ends_with($slug, '-policy') || $slug === 'terms-of-service' ? 'legal' : 'default',
                    'is_published' => true,
                    'is_sample' => false,
                    'published_at' => now(),
                ]
            );
        }

        // 3. Factual General FAQs (no invented claims)
        $faqs = [
            ['general', 'How do we start an AI implementation project?', 'কীভাবে একটি এআই প্রজেক্ট শুরু করব?', 'Start with our free AI Readiness Assessment or book a consultation. We review your data, objectives, and security boundaries before proposing a scoped PoC or production roadmap.', 'আমাদের ফ্রি এআই রেডিনেস অ্যাসেসমেন্ট দিন অথবা একটি কনসালটেশন বুক করুন। আমরা আপনার ডেটা ও লক্ষ্য পর্যালোচনা করে স্পষ্ট রোডম্যাপ দেব।'],
            ['security', 'Can our AI models run on-premise or inside our private cloud?', 'এআই মডেল কি আমাদের নিজস্ব সার্ভার বা প্রাইভেট ক্লাউডে চালানো যাবে?', 'Yes. We deploy both zero-data-retention API architectures and self-hosted open-weight models inside AWS, GCP, Azure, or air-gapped on-premise infrastructure.', 'হ্যাঁ। আমরা প্রাইভেট ক্লাউড এবং অন-প্রিমিস সার্ভারে নিরাপদে এআই মডেল ডিপ্লয় করি।'],
            ['pricing', 'How are AI implementation projects priced?', 'এআই প্রজেক্টের খরচ কীভাবে নির্ধারিত হয়?', 'Engagements can be structured as fixed-scope PoCs, milestone-based builds, or monthly dedicated engineering retainers. Use our interactive Cost Estimator or request a custom quote.', 'প্রজেক্টের পরিধি অনুযায়ী ফিক্সড-স্কোপ PoC, মাইলস্টোন-ভিত্তিক বিল্ড বা মাসিক রিটেইনার মডেলে কাজ করা যায়।'],
            ['language', 'Do you build Bangla and Banglish AI systems?', 'আপনারা কি বাংলা ও বাংলিশ এআই সিস্টেম তৈরি করেন?', 'Yes. Our language practice builds Bangla chatbots, document OCR, speech-to-text, sentiment analysis, and bilingual English/Bangla RAG systems.', 'হ্যাঁ। আমরা বাংলা চ্যাটবট, ওসিআর, স্পিচ-টু-টেক্সট এবং দ্বিভাষিক র‍্যাগ সিস্টেম তৈরি করি।'],
        ];

        foreach ($faqs as $idx => [$cat, $qEn, $qBn, $aEn, $aBn]) {
            Faq::query()->updateOrCreate(
                ['category' => $cat, 'sort_order' => $idx + 1, 'is_sample' => false],
                [
                    'question' => ['en' => $qEn, 'bn' => $qBn],
                    'answer' => ['en' => $aEn, 'bn' => $aBn],
                    'is_published' => true,
                    'is_sample' => false,
                ]
            );
        }

        // 4. SAMPLE DEMO CONTENT — Strictly marked "[Sample]" and UNPUBLISHED by default!
        $sampleIndustry = Industry::where('slug', 'garments-and-textile')->first();
        $sampleService = Service::where('slug', 'ocr-document-processing')->first();

        CaseStudy::query()->updateOrCreate(
            ['slug' => 'sample-garment-lc-ocr-pipeline'],
            [
                'title' => ['en' => '[Sample] Automated Export LC & Packing List OCR Pipeline', 'bn' => '[নমুনা] গার্মেন্টস এক্সপোর্ট এলসি ও প্যাকিং লিস্ট ওসিআর পাইপলাইন'],
                'client_label' => '[Sample] Export Apparel Manufacturer (Demo Record)',
                'industry_id' => $sampleIndustry?->id,
                'service_id' => $sampleService?->id,
                'summary' => ['en' => '[Sample] Unpublished demo template illustrating how real client case studies are structured once published in Admin.', 'bn' => '[নমুনা] অ্যাডমিন থেকে প্রকাশের আগে কেস স্টাডির নমুনা কাঠামো।'],
                'challenge' => ['en' => '[Sample] Replace with verified client problem statement before publishing.', 'bn' => '[নমুনা] প্রকাশের আগে বাস্তব তথ্য যুক্ত করুন।'],
                'solution' => ['en' => '[Sample] Replace with actual implemented architecture and guardrails before publishing.', 'bn' => '[নমুনা] প্রকাশের আগে বাস্তব সমাধান যুক্ত করুন।'],
                'architecture' => ['en' => '[Sample] Document ingestion -> Vision OCR -> Schema validation -> Human review -> ERP sync.', 'bn' => '[নমুনা] ডকুমেন্ট আপলোড -> ওসিআর -> যাচাইকরণ -> ইআরপি সিঙ্ক।'],
                'outcomes' => [['en' => '[Sample] Add verified, client-approved outcome metrics only before publishing.', 'bn' => '[নমুনা] কেবল যাচাইকৃত ফলাফল যুক্ত করুন।']],
                'tech_stack' => ['Laravel', 'Vision LLM', 'PostgreSQL', 'Redis Queues'],
                'is_featured' => true,
                'is_published' => false,
                'is_sample' => true,
            ]
        );

        Testimonial::query()->updateOrCreate(
            ['client_name' => '[Sample] Operations Director'],
            [
                'client_role' => '[Sample] Director of Operations',
                'company_name' => '[Sample] Demo Organization (Unpublished)',
                'quote' => ['en' => '[Sample] Replace this unpublished demo record with a real, client-approved testimonial before publishing.', 'bn' => '[নমুনা] প্রকাশের আগে বাস্তব ক্লায়েন্টের অনুমোদিত মতামত যুক্ত করুন।'],
                'rating' => 5,
                'sort_order' => 1,
                'is_published' => false,
                'is_sample' => true,
            ]
        );

        Solution::query()->updateOrCreate(
            ['slug' => 'sample-enterprise-rag-hub'],
            [
                'name' => ['en' => '[Sample] Enterprise RAG Knowledge Hub', 'bn' => '[নমুনা] এন্টারপ্রাইজ র‍্যাগ নলেজ হাব'],
                'tagline' => ['en' => '[Sample] Private document Q&A accelerator with role-based permissions and citations.', 'bn' => '[নমুনা] নিরাপদ ডকুমেন্ট প্রশ্নোত্তর প্ল্যাটফর্ম।'],
                'description' => ['en' => '[Sample] Unpublished demo product entry. Edit and publish in Admin > Solutions.', 'bn' => '[নমুনা] অ্যাডমিন থেকে সম্পাদনা ও প্রকাশ করুন।'],
                'features' => ['Hybrid vector + keyword retrieval', 'Role-based document access control', 'Bangla & English citation answers', 'Cloud or on-premise deployment'],
                'deployment_options' => ['Private Cloud VPC', 'On-Premise GPU Server'],
                'is_published' => false,
                'is_sample' => true,
                'sort_order' => 1,
            ]
        );

        PricingPlan::query()->updateOrCreate(
            ['slug' => 'sample-poc-sprint'],
            [
                'name' => ['en' => '[Sample] AI Discovery & PoC Sprint', 'bn' => '[নমুনা] এআই ডিসকভারি ও পিওসি স্প্রিন্ট'],
                'subtitle' => ['en' => '[Sample] Unpublished pricing template — review and publish your real packages in Admin.', 'bn' => '[নমুনা] অ্যাডমিন থেকে প্রকৃত প্রাইসিং প্রকাশ করুন।'],
                'billing_cycle' => 'project',
                'price' => 3500.00,
                'features' => ['AI readiness & data audit', 'Working 2–4 week prototype', 'Accuracy & cost benchmark report', 'Production architecture blueprint'],
                'cta_label' => ['en' => 'Request Quote', 'bn' => 'কোটেশন চান'],
                'is_highlighted' => true,
                'is_published' => false,
                'is_sample' => true,
                'sort_order' => 1,
            ]
        );

        $blogCat = BlogCategory::query()->updateOrCreate(
            ['slug' => 'ai-architecture'],
            ['name' => ['en' => 'AI Architecture', 'bn' => 'এআই আর্কিটেকচার']]
        );

        BlogPost::query()->updateOrCreate(
            ['slug' => 'sample-production-rag-checklist'],
            [
                'blog_category_id' => $blogCat->id,
                'title' => ['en' => '[Sample] Production RAG Checklist: Guardrails, Citations & Spend Caps', 'bn' => '[নমুনা] প্রোডাকশন র‍্যাগ চেকলিস্ট: গার্ডরেইল ও খরচ নিয়ন্ত্রণ'],
                'excerpt' => ['en' => '[Sample] Unpublished draft article demonstrating the bilingual blog editor and SEO metadata fields.', 'bn' => '[নমুনা] দ্বিভাষিক ব্লগ এডিটরের নমুনা খসড়া।'],
                'content' => ['en' => '<p>[Sample] Edit and publish this article in <strong>Admin &gt; Blog Posts</strong> to make it live on the public blog.</p>', 'bn' => '<p>[নমুনা] অ্যাডমিন প্যানেল থেকে এই আর্টিকেলটি সম্পাদনা ও প্রকাশ করুন।</p>'],
                'tags' => ['RAG', 'LLMOps', 'Security'],
                'read_time_minutes' => 6,
                'is_published' => false,
                'is_sample' => true,
            ]
        );

        ResourceItem::query()->updateOrCreate(
            ['slug' => 'sample-enterprise-ai-readiness-checklist'],
            [
                'title' => ['en' => '[Sample] Enterprise AI Readiness Checklist (PDF Guide)', 'bn' => '[নমুনা] এন্টারপ্রাইজ এআই রেডিনেস চেকলিস্ট'],
                'description' => ['en' => '[Sample] Unpublished downloadable guide template. Attach your PDF and publish in Admin > Resources.', 'bn' => '[নমুনা] অ্যাডমিন থেকে পিডিএফ যুক্ত করে প্রকাশ করুন।'],
                'type' => 'checklist',
                'requires_email' => true,
                'is_published' => false,
                'is_sample' => true,
            ]
        );

        TeamMember::query()->updateOrCreate(
            ['name' => '[Sample] Principal AI Architect'],
            [
                'role' => ['en' => '[Sample] Principal AI Architect (Unpublished Demo)', 'bn' => '[নমুনা] প্রিন্সিপাল এআই আর্কিটেক্ট'],
                'bio' => ['en' => '[Sample] Replace with real team profiles in Admin > Team Members before publishing.', 'bn' => '[নমুনা] অ্যাডমিন থেকে বাস্তব টিম সদস্যদের তথ্য যুক্ত করুন।'],
                'specialties' => ['LLM Systems', 'MLOps', 'Bangla NLP'],
                'sort_order' => 1,
                'is_published' => false,
                'is_sample' => true,
            ]
        );

        JobPosting::query()->updateOrCreate(
            ['slug' => 'sample-senior-ai-engineer'],
            [
                'title' => ['en' => '[Sample] Senior AI / LLM Implementation Engineer', 'bn' => '[নমুনা] সিনিয়র এআই ইঞ্জিনিয়ার'],
                'department' => 'AI Engineering',
                'location' => 'Dhaka / Hybrid / Remote',
                'employment_type' => 'Full-time',
                'salary_range' => 'Competitive (Edit in Admin)',
                'description' => ['en' => '[Sample] Unpublished demo job posting. Edit and publish in Admin > Careers to accept online applications.', 'bn' => '[নমুনা] অ্যাডমিন থেকে চাকরির বিজ্ঞপ্তি প্রকাশ করুন।'],
                'requirements' => ['Production Python & Laravel/API experience', 'RAG, evaluation frameworks, and LLM guardrails', 'Strong security and system design fundamentals'],
                'is_published' => false,
                'is_sample' => true,
            ]
        );
    }
}
