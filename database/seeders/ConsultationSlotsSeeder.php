<?php

namespace Database\Seeders;

use App\Models\ConsultationSlot;
use App\Models\EmailTemplate;
use App\Models\Lead;
use App\Models\Service;
use App\Models\SmsTemplate;
use Illuminate\Database\Seeder;

class ConsultationSlotsSeeder extends Seeder
{
    public function run(): void
    {
        $times = [
            ['10:00', '10:45'],
            ['11:30', '12:15'],
            ['15:00', '15:45'],
            ['17:00', '17:45'],
        ];

        for ($day = 1; $day <= 14; $day++) {
            $date = today()->addDays($day);
            if (in_array($date->dayOfWeekIso, [5, 6], true)) {
                continue; // Skip Fri/Sat weekend
            }

            foreach ($times as [$start, $end]) {
                ConsultationSlot::query()->firstOrCreate(
                    ['slot_date' => $date->toDateString(), 'start_time' => $start],
                    ['end_time' => $end, 'timezone' => 'Asia/Dhaka', 'is_booked' => false, 'is_active' => true]
                );
            }
        }

        EmailTemplate::query()->updateOrCreate(
            ['key' => 'booking_confirmed'],
            [
                'name' => 'Consultation Booking Confirmation',
                'subject' => ['en' => 'Your AI Consultation is Confirmed', 'bn' => 'আপনার এআই কনসালটেশন নিশ্চিত হয়েছে'],
                'body_html' => ['en' => '<p>Hello {{name}}, your consultation on {{date}} at {{time}} is confirmed.</p>', 'bn' => '<p>হ্যালো {{name}}, {{date}} তারিখে {{time}} টায় আপনার কনসালটেশন নিশ্চিত হয়েছে।</p>'],
                'variables' => ['name', 'date', 'time', 'topic'],
                'is_active' => true,
            ]
        );

        EmailTemplate::query()->updateOrCreate(
            ['key' => 'quote_received'],
            [
                'name' => 'Quote Request Received',
                'subject' => ['en' => 'We Received Your Quote Request ({{reference_code}})', 'bn' => 'আপনার কোটেশন অনুরোধ গৃহীত হয়েছে ({{reference_code}})'],
                'body_html' => ['en' => '<p>Thank you {{name}}. Reference: {{reference_code}}.</p>', 'bn' => '<p>ধন্যবাদ {{name}}। রেফারেন্স: {{reference_code}}।</p>'],
                'variables' => ['name', 'reference_code', 'budget_range'],
                'is_active' => true,
            ]
        );

        SmsTemplate::query()->updateOrCreate(
            ['key' => 'booking_reminder'],
            [
                'name' => 'Consultation Reminder SMS',
                'body' => ['en' => 'Reminder: Your AI consultation starts on {{date}} at {{time}}.', 'bn' => 'রিমাইন্ডার: আপনার এআই কনসালটেশন {{date}} তারিখে {{time}} টায়।'],
                'is_active' => true,
            ]
        );

        // Sample CRM leads clearly marked [Sample] for local pipeline board evaluation
        if (app()->environment(['local', 'testing'])) {
            $ragService = Service::where('slug', 'rag-knowledge-base')->first();
            $ocrService = Service::where('slug', 'ocr-document-processing')->first();
            $sampleLeads = [
                ['[Sample] Farhana Chowdhury', 'sample.lead1@example.com', '[Sample] Delta Textile Mills', 'quote_request', 'new', 8500, 82, $ocrService?->id],
                ['[Sample] Mahmudul Hasan', 'sample.lead2@example.com', '[Sample] MedCare Diagnostics', 'consultation_booking', 'qualified', 12000, 88, $ragService?->id],
                ['[Sample] Sabrina Islam', 'sample.lead3@example.com', '[Sample] FinEdge Microfinance', 'ai_readiness_assessment', 'proposal_sent', 18000, 91, $ragService?->id],
                ['[Sample] Rafiq Ahmed', 'sample.lead4@example.com', '[Sample] QuickShip Logistics', 'cost_estimator', 'negotiation', 14500, 79, $ocrService?->id],
            ];

            foreach ($sampleLeads as [$name, $email, $company, $source, $stage, $val, $score, $svcId]) {
                Lead::query()->updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $name,
                        'company' => $company,
                        'source' => $source,
                        'stage' => $stage,
                        'estimated_value' => $val,
                        'ai_score' => $score,
                        'ai_score_rationale' => '[Sample] High implementation intent with clear scope and enterprise deployment need.',
                        'service_id' => $svcId,
                        'notes' => '[Sample] Demo CRM pipeline record for local development.',
                        'is_sample' => true,
                    ]
                );
            }
        }
    }
}
