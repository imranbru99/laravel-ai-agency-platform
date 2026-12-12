<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            [
                'slug' => 'strategy',
                'name' => ['en' => 'Strategy', 'bn' => 'কৌশল ও পরামর্শ'],
                'description' => ['en' => 'Align AI investments with business KPIs, data readiness, and defensible ROI.', 'bn' => 'ব্যবসায়িক লক্ষ্য, ডেটা প্রস্তুতি এবং নিশ্চিত আরওআই অনুযায়ী এআই পরিকল্পনা।'],
                'icon' => 'compass',
                'services' => [
                    ['AI Consulting', 'এআই কনসালটিং', 'Executive advisory to prioritize high-impact AI initiatives and architecture decisions.', ['Python', 'Architecture Frameworks', 'Cloud Platforms'], '2–4 weeks', 2500],
                    ['AI Readiness Audit', 'এআই রেডিনেস অডিট', 'End-to-end evaluation of data pipelines, security posture, team skills, and compliance.', ['Data Audit', 'Security Review', 'MLOps Maturity'], '1–2 weeks', 1800],
                    ['AI Roadmap', 'এআই রোডম্যাপ', 'Phased 12-month implementation blueprint with milestones, budgets, and risk mitigations.', ['Product Strategy', 'Risk Matrix', 'TCO Modeling'], '2–3 weeks', 2200],
                    ['ROI Analysis', 'আরওআই বিশ্লেষণ', 'Financial modeling of unit economics, inference costs, labor savings, and payback period.', ['Financial Modeling', 'Unit Economics', 'KPI Design'], '1–2 weeks', 1500],
                    ['Proof of Concept (PoC)', 'প্রুফ অব কনসেপ্ট (PoC)', 'Time-boxed working prototype tested against your real workflows and evaluation metrics.', ['OpenAI / Gemini', 'FastAPI', 'Evaluation Harness'], '2–4 weeks', 3500],
                ],
            ],
            [
                'slug' => 'generative-ai',
                'name' => ['en' => 'Generative AI', 'bn' => 'জেনারেটিভ এআই'],
                'description' => ['en' => 'Enterprise LLM systems, grounded RAG knowledge bases, and tailored model tuning.', 'bn' => 'এন্টারপ্রাইজ এলএলএম সিস্টেম, র‍্যাগ নলেজ বেস এবং মডেল ফাইন-টিউনিং।'],
                'icon' => 'sparkles',
                'services' => [
                    ['LLM Integration', 'এলএলএম ইন্টিগ্রেশন', 'Secure API integration of frontier or open-weight models with fallback routing and caching.', ['OpenAI', 'Gemini', 'Laravel', 'Redis'], '2–4 weeks', 3000],
                    ['Custom AI Assistants', 'কাস্টম এআই অ্যাসিস্ট্যান্ট', 'Role-aware internal copilots connected to company documents, databases, and tools.', ['Function Calling', 'RBAC', 'Streaming UI'], '3–6 weeks', 4500],
                    ['RAG Knowledge Base', 'র‍্যাগ নলেজ বেস', 'Retrieval-Augmented Generation with hybrid search, citation grounding, and access control.', ['Vector DB', 'Embeddings', 'Hybrid Search', 'Chunking'], '3–5 weeks', 4200],
                    ['Prompt Engineering', 'প্রম্পট ইঞ্জিনিয়ারিং', 'Systematic prompt architecture, structured outputs, red-teaming, and regression evals.', ['JSON Schema', 'Eval Suites', 'Guardrails'], '1–2 weeks', 1500],
                    ['Model Fine-Tuning', 'মডেল ফাইন-টিউনিং', 'Domain adaptation of open-weight or hosted models on curated proprietary datasets.', ['LoRA / QLoRA', 'PyTorch', 'Hugging Face', 'vLLM'], '4–8 weeks', 6500],
                ],
            ],
            [
                'slug' => 'agents-and-automation',
                'name' => ['en' => 'Agents & Automation', 'bn' => 'এজেন্ট ও অটোমেশন'],
                'description' => ['en' => 'Multi-step AI agents and human-in-the-loop workflow automation across business systems.', 'bn' => 'মাল্টি-স্টেপ এআই এজেন্ট এবং নিরাপদ ওয়ার্কফ্লো অটোমেশন।'],
                'icon' => 'cpu',
                'services' => [
                    ['AI Agents', 'এআই এজেন্ট', 'Autonomous goal-driven agents with tool use, approval checkpoints, and full audit trails.', ['Tool Calling', 'State Machines', 'Queues', 'Audit Logs'], '4–8 weeks', 5500],
                    ['Workflow Automation', 'ওয়ার্কফ্লো অটোমেশন', 'Replace repetitive document, approval, and back-office work with reliable automated flows.', ['Laravel Queues', 'n8n / Temporal', 'Webhooks'], '2–5 weeks', 3000],
                    ['CRM / ERP AI Integration', 'সিআরএম / ইআরপি এআই ইন্টিগ্রেশন', 'Embed AI scoring, forecasting, and auto-entry directly inside Salesforce, HubSpot, SAP, or Odoo.', ['REST / GraphQL', 'Odoo / HubSpot / SAP', 'Webhooks'], '3–6 weeks', 4500],
                    ['Email Automation', 'ইমেইল অটোমেশন', 'Intelligent inbox triage, routing, CRM enrichment, and human-approved reply drafting.', ['IMAP / SMTP', 'LLM Classification', 'Approval Queues'], '2–3 weeks', 2400],
                ],
            ],
            [
                'slug' => 'conversational',
                'name' => ['en' => 'Conversational AI', 'bn' => 'কথোপকথনমূলক এআই'],
                'description' => ['en' => 'Omnichannel customer support and sales bots in English and Bangla across web, messaging, and voice.', 'bn' => 'ওয়েব, হোয়াটসঅ্যাপ, মেসেঞ্জার ও ভয়েস চ্যানেলে ইংরেজি ও বাংলা চ্যাটবট।'],
                'icon' => 'chat',
                'services' => [
                    ['Website Chatbots', 'ওয়েবসাইট চ্যাটবট', 'Grounded 24/7 website assistants with lead capture, knowledge citations, and live agent handoff.', ['Livewire / JS Widget', 'RAG', 'WebSockets'], '2–4 weeks', 2200],
                    ['WhatsApp Chatbots', 'হোয়াটসঅ্যাপ চ্যাটবট', 'Official WhatsApp Cloud API bots for order tracking, bookings, FAQs, and bilingual support.', ['WhatsApp Cloud API', 'Laravel', 'Redis'], '2–4 weeks', 2600],
                    ['Messenger Chatbots', 'মেসেঞ্জার চ্যাটবট', 'Facebook Messenger & Instagram DM commerce automation with product discovery and escalation.', ['Meta Graph API', 'Webhooks', 'Catalog Sync'], '2–4 weeks', 2400],
                    ['Voice Bots', 'ভয়েস বট', 'Low-latency conversational telephony agents with speech synthesis and CRM ticket logging.', ['SIP / Twilio', 'STT / TTS', 'Realtime LLM'], '4–8 weeks', 5800],
                    ['Call Analysis', 'কল বিশ্লেষণ', 'Automated call transcription, QA compliance scoring, sentiment trends, and coaching summaries.', ['Whisper / ASR', 'Diarization', 'Analytics Dashboard'], '3–5 weeks', 3800],
                ],
            ],
            [
                'slug' => 'vision',
                'name' => ['en' => 'Computer Vision', 'bn' => 'কম্পিউটার ভিশন'],
                'description' => ['en' => 'Document OCR, industrial visual inspection, ethical consent-based vision, and retail try-on.', 'bn' => 'ডকুমেন্ট ওসিআর, কোয়ালিটি ইন্সপেকশন, সম্মতি-ভিত্তিক ভিশন এবং ভার্চুয়াল ট্রাই-অন।'],
                'icon' => 'eye',
                'services' => [
                    ['OCR & Document Processing', 'ওসিআর ও ডকুমেন্ট প্রসেসিং', 'Extract structured JSON from invoices, NIDs, LC documents, prescriptions, and multi-page PDFs.', ['Vision LLMs', 'PaddleOCR / Tesseract', 'Validation Rules'], '3–5 weeks', 3500],
                    ['Face Recognition (Consent-Based)', 'ফেস রিকগনিশন (সম্মতি-ভিত্তিক)', 'Privacy-first, opt-in biometric verification with liveness detection and strict retention controls.', ['InsightFace', 'Liveness Detection', 'Encrypted Templates'], '4–8 weeks', 6000],
                    ['Visual Quality Inspection', 'কোয়ালিটি ইন্সপেকশন', 'Real-time defect detection for garment fabrics, packaging lines, and manufacturing QA.', ['YOLOv8 / RT-DETR', 'Edge GPU', 'ONNX'], '6–10 weeks', 7500],
                    ['Virtual Try-On', 'ভার্চুয়াল ট্রাই-অন', 'Interactive apparel, eyewear, and cosmetics try-on experiences for e-commerce conversion.', ['Diffusion Models', 'Pose Estimation', 'WebGL'], '6–10 weeks', 8000],
                ],
            ],
            [
                'slug' => 'data-and-ml',
                'name' => ['en' => 'Data & Machine Learning', 'bn' => 'ডেটা ও মেশিন লার্নিং'],
                'description' => ['en' => 'Reliable data foundations, predictive models, demand forecasting, and executive BI dashboards.', 'bn' => 'ডেটা ইঞ্জিনিয়ারিং, প্রেডিক্টিভ অ্যানালিটিক্স, ফোরকাস্টিং ও ড্যাশবোর্ড।'],
                'icon' => 'chart',
                'services' => [
                    ['Data Engineering', 'ডেটা ইঞ্জিনিয়ারিং', 'Modern ELT pipelines, warehouse modeling, data quality checks, and automated lineage.', ['dbt', 'Airflow', 'PostgreSQL / BigQuery'], '4–8 weeks', 4800],
                    ['Predictive Analytics', 'প্রেডিক্টিভ অ্যানালিটিক্স', 'Churn prediction, credit scoring, lead propensity, and anomaly detection models.', ['Scikit-learn', 'XGBoost / LightGBM', 'MLflow'], '4–6 weeks', 4500],
                    ['Demand & Sales Forecasting', 'চাহিদা ও বিক্রয় ফোরকাস্টিং', 'Multi-horizon inventory, cashflow, and production capacity forecasting with confidence bands.', ['Prophet', 'Temporal Fusion', 'Python'], '4–6 weeks', 4500],
                    ['Recommendation Systems', 'রিকমেন্ডেশন সিস্টেম', 'Personalized product, content, and next-best-action engines tailored to catalog sparsity.', ['Two-Tower Models', 'Vector Search', 'Redis'], '4–8 weeks', 5200],
                    ['AI-Powered Dashboards', 'এআই ড্যাশবোর্ড', 'Interactive KPI portals with natural-language querying, anomaly alerts, and scheduled briefings.', ['Laravel / Filament', 'Apache Superset / Metabase', 'Text-to-SQL'], '3–5 weeks', 3200],
                ],
            ],
            [
                'slug' => 'language',
                'name' => ['en' => 'Language & Bangla NLP', 'bn' => 'ল্যাঙ্গুয়েজ ও বাংলা এনএলপি'],
                'description' => ['en' => 'High-accuracy Bangla & English NLP, translation, sentiment mining, and speech recognition.', 'bn' => 'উচ্চ-মানের বাংলা ও ইংরেজি এনএলপি, অনুবাদ, সেন্টিমেন্ট বিশ্লেষণ ও স্পিচ-টু-টেক্সট।'],
                'icon' => 'language',
                'services' => [
                    ['Neural Translation', 'নিউরাল ট্রান্সলেশন', 'Domain-adapted English/Bangla and multilingual translation with glossary enforcement.', ['LLMs', 'NLLB / MarianMT', 'Glossary Memory'], '2–4 weeks', 2600],
                    ['Sentiment & Topic Analysis', 'সেন্টিমেন্ট বিশ্লেষণ', 'Monitor customer feedback, reviews, and social mentions across Bangla, Banglish, and English.', ['Transformers', 'Aspect Sentiment', 'Streaming Pipeline'], '3–5 weeks', 3200],
                    ['Bangla NLP', 'বাংলা এনএলপি', 'Specialized Bangla & Banglish tokenization, NER, document classification, and search systems.', ['BanglaBERT', 'Custom Tokenizers', 'Evaluation Datasets'], '4–8 weeks', 4800],
                    ['Speech to Text', 'স্পিচ টু টেক্সট', 'Accurate Bangla and English audio transcription for call centers, courts, media, and clinics.', ['Whisper Fine-Tuned', 'Faster-Whisper', 'GPU Serving'], '3–6 weeks', 3800],
                ],
            ],
            [
                'slug' => 'product-development',
                'name' => ['en' => 'Product Development', 'bn' => 'প্রোডাক্ট ডেভেলপমেন্ট'],
                'description' => ['en' => 'Full-stack AI-native SaaS platforms, web applications, mobile apps, and production APIs.', 'bn' => 'এআই-নেটিভ সাস, ওয়েব অ্যাপ, মোবাইল অ্যাপ এবং প্রোডাকশন এপিআই ডেভেলপমেন্ট।'],
                'icon' => 'code',
                'services' => [
                    ['AI SaaS Development', 'এআই সাস ডেভেলপমেন্ট', 'Multi-tenant AI SaaS with usage metering, billing, prompt management, and enterprise RBAC.', ['Laravel', 'Livewire / React', 'Stripe / SSLCommerz', 'Redis'], '8–14 weeks', 12000],
                    ['AI Web Applications', 'এআই ওয়েব অ্যাপ্লিকেশন', 'Custom web portals embedding real-time AI workflows, document viewers, and admin consoles.', ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL'], '4–10 weeks', 6000],
                    ['AI Mobile Applications', 'এআই মোবাইল অ্যাপ্লিকেশন', 'Cross-platform iOS & Android apps with voice, camera OCR, and offline-resilient AI sync.', ['Flutter / React Native', 'REST APIs', 'On-Device ML'], '8–12 weeks', 9500],
                    ['AI API Development', 'এআই এপিআই ডেভেলপমেন্ট', 'Versioned, rate-limited inference APIs with OpenAPI docs, webhooks, and SLA monitoring.', ['Laravel / FastAPI', 'OpenAPI', 'Docker', 'Redis'], '2–5 weeks', 3200],
                ],
            ],
            [
                'slug' => 'operations',
                'name' => ['en' => 'AI Operations & MLOps', 'bn' => 'এআই অপারেশনস ও এমএলঅপস'],
                'description' => ['en' => 'Production deployment, hybrid cloud or on-premise GPU hosting, observability, and cost control.', 'bn' => 'এমএলঅপস, ক্লাউড ও অন-প্রিমিস ডিপ্লয়মেন্ট, মনিটরিং এবং খরচ অপ্টিমাইজেশন।'],
                'icon' => 'server',
                'services' => [
                    ['MLOps Engineering', 'এমএলঅপস ইঞ্জিনিয়ারিং', 'Automated training pipelines, model registries, canary rollouts, and CI/CD for AI systems.', ['MLflow', 'GitHub Actions', 'Docker', 'Kubernetes'], '4–6 weeks', 5000],
                    ['Cloud & On-Premise Deployment', 'ক্লাউড ও অন-প্রিমিস ডিপ্লয়মেন্ট', 'Deploy open-weight LLMs and ML services on AWS, GCP, Azure, or air-gapped on-prem GPUs.', ['vLLM / Ollama', 'Nginx', 'Docker', 'Private VPC'], '3–6 weeks', 4500],
                    ['AI Monitoring & Observability', 'এআই মনিটরিং', 'Track latency, hallucinations, data drift, prompt regressions, and token budgets in real time.', ['OpenTelemetry', 'Prometheus / Grafana', 'Langfuse'], '2–4 weeks', 2800],
                    ['AI Cost Optimization', 'এআই খরচ অপ্টিমাইজেশন', 'Cut LLM and GPU bills via semantic caching, model routing, quantization, and prompt pruning.', ['Semantic Cache', 'Model Routing', 'Quantization'], '2–3 weeks', 2400],
                ],
            ],
            [
                'slug' => 'trust',
                'name' => ['en' => 'Trust, Security & Governance', 'bn' => 'নিরাপত্তা ও গভর্নেন্স'],
                'description' => ['en' => 'Defend AI deployments against prompt injection, data leakage, bias, and regulatory risks.', 'bn' => 'এআই নিরাপত্তা, ডেটা প্রাইভেসি, গভর্নেন্স এবং মডেল ইভ্যালুয়েশন।'],
                'icon' => 'shield',
                'services' => [
                    ['AI Security & Red Teaming', 'এআই নিরাপত্তা ও রেড টিমিং', 'Harden LLM apps against prompt injection, jailbreaks, indirect attacks, and tool misuse.', ['OWASP LLM Top 10', 'Input/Output Guardrails', 'Pen-Testing'], '2–4 weeks', 3500],
                    ['Data Privacy & PII Protection', 'ডেটা প্রাইভেসি ও পিআইআই সুরক্ষা', 'Automated PII redaction, zero-retention provider architecture, and GDPR/local compliance.', ['Presidio', 'Encryption at Rest', 'Access Auditing'], '2–4 weeks', 3200],
                    ['AI Governance Framework', 'এআই গভর্নেন্স ফ্রেমওয়ার্ক', 'Enterprise acceptable-use policies, risk registers, human-oversight gates, and audit workflows.', ['NIST AI RMF', 'ISO/IEC 42001', 'Policy Templates'], '3–5 weeks', 3800],
                    ['Model Evaluation & Benchmarking', 'মডেল ইভ্যালুয়েশন', 'Automated golden-dataset testing for accuracy, faithfulness, latency, and safety regression.', ['RAGAS / DeepEval', 'Golden Datasets', 'CI Gates'], '2–3 weeks', 2600],
                ],
            ],
            [
                'slug' => 'enablement',
                'name' => ['en' => 'Enablement & Teams', 'bn' => 'টিম সক্ষমতা ও সাপোর্ট'],
                'description' => ['en' => 'Upskill your organization, maintain production AI systems, or embed dedicated AI engineers.', 'bn' => 'টিম ট্রেনিং, ওয়ার্কশপ, সাপোর্ট ও ডেডিকেটেড এআই ডেভেলপার হায়ারিং।'],
                'icon' => 'academic',
                'services' => [
                    ['Team AI Training', 'টিম এআই ট্রেনিং', 'Hands-on curricula tailored for executives, operations staff, and software engineering teams.', ['Custom Labs', 'Prompt Playbooks', 'Engineering Tracks'], '1–4 weeks', 1800],
                    ['Executive & Technical Workshops', 'ওয়ার্কশপ', 'Intensive 1–3 day interactive workshops to identify use cases and prototype solutions together.', ['Design Sprint', 'Use-Case Matrix', 'Live Prototypes'], '1–3 days', 1200],
                    ['AI Support & Maintenance', 'সাপোর্ট ও মেইনটেন্যান্স', 'SLA-backed ongoing monitoring, model upgrades, drift remediation, and incident response.', ['SLA Desk', '24/7 Alerting', 'Monthly Reviews'], 'Ongoing retainer', 1500],
                    ['Dedicated AI Developer Hiring', 'ডেডিকেটেড এআই ডেভেলপার হায়ারিং', 'Embed vetted senior LLM, ML, and MLOps engineers directly into your delivery squads.', ['Senior AI Engineers', 'Full-Stack ML', 'Agile Delivery'], 'Monthly dedicated', 4000],
                ],
            ],
        ];

        $catOrder = 1;
        foreach ($catalog as $catData) {
            $category = ServiceCategory::query()->updateOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'description' => $catData['description'],
                    'icon' => $catData['icon'],
                    'sort_order' => $catOrder++,
                    'is_published' => true,
                ]
            );

            $svcOrder = 1;
            foreach ($catData['services'] as [$nameEn, $nameBn, $shortEn, $tech, $timelineEn, $price]) {
                $slug = Str::slug($nameEn);
                $isFeatured = $svcOrder === 1 && $catOrder <= 8;

                Service::query()->updateOrCreate(
                    ['slug' => $slug],
                    [
                        'service_category_id' => $category->id,
                        'name' => ['en' => $nameEn, 'bn' => $nameBn],
                        'short_description' => [
                            'en' => $shortEn,
                            'bn' => $nameBn.' — '.$shortEn,
                        ],
                        'problem' => [
                            'en' => "Organizations adopting {$nameEn} frequently struggle with fragmented data, brittle prototypes that fail in production, unpredictable inference costs, and unclear governance boundaries.",
                            'bn' => "{$nameBn} বাস্তবায়নে অনেক প্রতিষ্ঠান অগোছালো ডেটা, প্রোডাকশন স্থায়িত্বের অভাব, অপ্রত্যাশিত খরচ এবং নিরাপত্তা ঝুঁকির সম্মুখীন হয়।",
                        ],
                        'solution' => [
                            'en' => "We design and implement production-grade {$nameEn} tailored to your exact workflows, security requirements, and existing stack — complete with automated evaluation benchmarks, observability, and team handover.",
                            'bn' => "আমরা আপনার বিদ্যমান সিস্টেম ও নিরাপত্তার চাহিদা অনুযায়ী নির্ভরযোগ্য {$nameBn} আর্কিটেকচার ডিজাইন, ডেভেলপ এবং ডিপ্লয় করি।",
                        ],
                        'deliverables' => [
                            ['en' => 'Technical architecture specification & security review', 'bn' => 'টেকনিক্যাল আর্কিটেকচার ও নিরাপত্তা নথি'],
                            ['en' => "Production {$nameEn} implementation with automated tests", 'bn' => "অটোমেটেড টেস্টসহ প্রোডাকশন {$nameBn} সিস্টেম"],
                            ['en' => 'Evaluation benchmarks, telemetry & cost monitoring', 'bn' => 'ইভ্যালুয়েশন বেঞ্চমার্ক ও খরচ মনিটরিং'],
                            ['en' => 'Runbooks, API documentation & team training session', 'bn' => 'রানবুক, এপিআই ডকুমেন্টেশন ও টিম ট্রেনিং'],
                        ],
                        'process_steps' => [
                            ['step' => '01', 'title' => ['en' => 'Discovery & Data Review', 'bn' => 'ডিসকভারি ও ডেটা পর্যালোচনা'], 'desc' => ['en' => 'Define KPIs, inspect data access, and confirm security & compliance constraints.', 'bn' => 'কেপিআই নির্ধারণ ও ডেটা/নিরাপত্তা যাচাই।']],
                            ['step' => '02', 'title' => ['en' => 'Architecture & Prototype', 'bn' => 'আর্কিটেকচার ও প্রোটোটাইপ'], 'desc' => ['en' => 'Validate accuracy, latency, and unit cost on representative scenarios.', 'bn' => 'বাস্তব ডেটায় অ্যাকুরেসি ও খরচ যাচাই।']],
                            ['step' => '03', 'title' => ['en' => 'Hardening & Integration', 'bn' => 'হার্ডেনিং ও ইন্টিগ্রেশন'], 'desc' => ['en' => 'Connect to your ERP/CRM/app with guardrails, retries, and role-based access.', 'bn' => 'বিদ্যমান সফটওয়্যারের সাথে নিরাপদ সংযোগ।']],
                            ['step' => '04', 'title' => ['en' => 'Deployment & Handover', 'bn' => 'ডিপ্লয়মেন্ট ও হ্যান্ডওভার'], 'desc' => ['en' => 'Deploy to cloud or on-premise with monitoring alerts and staff enablement.', 'bn' => 'ক্লাউড বা অন-প্রিমিস ডিপ্লয়মেন্ট ও প্রশিক্ষণ।']],
                        ],
                        'tech_stack' => $tech,
                        'timeline' => ['en' => $timelineEn, 'bn' => $timelineEn],
                        'starting_price' => $price,
                        'price_note' => ['en' => 'Indicative starting scope; final estimate depends on integrations and data complexity.', 'bn' => 'প্রাথমিক ধারণা; চূড়ান্ত খরচ ইন্টিগ্রেশন ও প্রকল্পের পরিধির ওপর নির্ভরশীল।'],
                        'faqs' => [
                            [
                                'q' => ['en' => "Can {$nameEn} be deployed within our private cloud or on-premise?", 'bn' => "{$nameBn} কি আমাদের নিজস্ব ক্লাউড বা অন-প্রিমিস সার্ভারে ডিপ্লয় করা যাবে?"],
                                'a' => ['en' => 'Yes. We support private VPC deployments, zero-data-retention APIs, and self-hosted open-weight models depending on your compliance requirements.', 'bn' => 'হ্যাঁ, আপনার কমপ্লায়েন্স চাহিদা অনুযায়ী প্রাইভেট ভিপিসি বা অন-প্রিমিস সার্ভারে ডিপ্লয় করা সম্ভব।'],
                            ],
                            [
                                'q' => ['en' => 'How do you measure quality before go-live?', 'bn' => 'গো-লাইভের আগে মান কীভাবে নিশ্চিত করা হয়?'],
                                'a' => ['en' => 'Every delivery includes a domain evaluation test set measuring accuracy, latency, safety, and fallback behavior before production rollout.', 'bn' => 'প্রতিটি ডেলিভারিতে অ্যাকুরেসি, ল্যাটেন্সি এবং নিরাপত্তার জন্য স্বয়ংক্রিয় ইভ্যালুয়েশন টেস্ট থাকে।'],
                            ],
                        ],
                        'is_featured' => $isFeatured,
                        'is_published' => true,
                        'is_sample' => false,
                        'sort_order' => $svcOrder++,
                    ]
                );
            }
        }
    }
}
