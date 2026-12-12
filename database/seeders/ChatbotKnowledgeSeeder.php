<?php

namespace Database\Seeders;

use App\Models\ChatbotKnowledgeItem;
use Illuminate\Database\Seeder;

class ChatbotKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Core AI Service Categories',
                'category' => 'services',
                'content' => 'We deliver 48 specialized services across 11 practices: Strategy, Generative AI (LLM integration, RAG, fine-tuning), Agents & Automation, Conversational AI (Website, WhatsApp, Messenger, Voice), Computer Vision (OCR, consent-based face recognition, visual QA, virtual try-on), Data & ML, Language & Bangla NLP, Product Development (AI SaaS, web, mobile, APIs), AI Operations/MLOps, Trust/Security/Governance, and Team Enablement.',
                'keywords' => ['services', 'rag', 'agents', 'chatbot', 'vision', 'mlops', 'ocr', 'saas'],
            ],
            [
                'title' => 'On-Premise & Private Cloud Deployment',
                'category' => 'security',
                'content' => 'All AI solutions can be deployed on managed cloud APIs (OpenAI, Gemini), private VPC environments with zero-data-retention policies, or air-gapped on-premise GPU servers using open-weight models via vLLM or Ollama.',
                'keywords' => ['on-premise', 'private', 'cloud', 'security', 'privacy', 'vpc', 'gpu'],
            ],
            [
                'title' => 'Bangla & Bilingual NLP Capabilities',
                'category' => 'language',
                'content' => 'Our Language practice builds English, Bangla, and Banglish conversational assistants, document OCR, neural translation, sentiment analysis, speech-to-text, and bilingual RAG knowledge bases.',
                'keywords' => ['bangla', 'bengali', 'nlp', 'translation', 'speech', 'whatsapp', 'bilingual'],
            ],
            [
                'title' => 'How to Get Started & Pricing Models',
                'category' => 'sales',
                'content' => 'Prospective clients can take our free AI Readiness Assessment with an instant PDF report, model budgets in our ROI & Cost Calculator, book a 45-minute consultation slot online, or submit a multi-step Quote Request with architecture briefs.',
                'keywords' => ['pricing', 'cost', 'quote', 'consultation', 'poc', 'assessment', 'book'],
            ],
            [
                'title' => 'Responsible AI & Human Approval Policy',
                'category' => 'governance',
                'content' => 'We enforce OWASP LLM Top 10 defenses, prompt-injection filtering, encrypted API key storage, daily AI spend caps, consent-based biometrics, and human-in-the-loop approval before sending AI-drafted client emails.',
                'keywords' => ['responsible', 'governance', 'ethics', 'consent', 'injection', 'approval'],
            ],
        ];

        foreach ($items as $item) {
            ChatbotKnowledgeItem::query()->updateOrCreate(
                ['title' => $item['title']],
                [...$item, 'is_active' => true]
            );
        }
    }
}
