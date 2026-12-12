<?php

namespace Database\Seeders;

use App\Models\CannedReply;
use App\Models\Contract;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortalDemoSeeder extends Seeder
{
    public function run(): void
    {
        CannedReply::query()->updateOrCreate(
            ['shortcut' => '/sla-ack'],
            [
                'title' => 'SLA Ticket Acknowledgment',
                'category' => 'general',
                'body' => 'Thank you for reporting this issue. Our engineering desk has logged your request under our active SLA and is investigating now. We will post an update shortly.',
                'is_active' => true,
            ]
        );

        CannedReply::query()->updateOrCreate(
            ['shortcut' => '/ai-eval'],
            [
                'title' => 'AI Evaluation Benchmark Update',
                'category' => 'ai_model',
                'body' => 'We have executed a regression evaluation run on your golden dataset and verified accuracy, latency, and guardrail adherence. Full report attached in your private project files.',
                'is_active' => true,
            ]
        );

        // Local & testing demo records clearly marked [Sample]
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $client = User::where('email', 'client@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();
        if (! $client) {
            return;
        }

        $contract = Contract::query()->updateOrCreate(
            ['contract_number' => 'CTR-SAMPLE-001'],
            [
                'client_user_id' => $client->id,
                'title' => '[Sample] Bilingual RAG Knowledge Assistant SOW',
                'body_html' => '<p>[Sample] Statement of Work for local client portal evaluation. Includes discovery, RAG indexing, security guardrails, and team handover.</p>',
                'value_amount' => 8500.00,
                'currency' => 'USD',
                'status' => 'sent',
            ]
        );

        $project = Project::query()->updateOrCreate(
            ['code' => 'PRJ-SAMPLE-001'],
            [
                'client_user_id' => $client->id,
                'manager_user_id' => $admin?->id,
                'contract_id' => $contract->id,
                'title' => '[Sample] Bilingual RAG Assistant Implementation',
                'description' => '[Sample] Demo project for testing the Client Portal milestones, private files, and messages.',
                'status' => 'in_progress',
                'progress_percent' => 60,
                'budget_amount' => 8500.00,
                'currency' => 'USD',
                'starts_at' => today()->subDays(14),
                'due_at' => today()->addDays(21),
                'is_sample' => true,
            ]
        );

        ProjectMilestone::query()->firstOrCreate(
            ['project_id' => $project->id, 'title' => '[Sample] Milestone 1: Architecture & Data Ingestion'],
            ['status' => 'completed', 'amount' => 3000, 'due_at' => today()->subDays(4), 'sort_order' => 1]
        );
        ProjectMilestone::query()->firstOrCreate(
            ['project_id' => $project->id, 'title' => '[Sample] Milestone 2: RAG Guardrails & Bangla Evaluation'],
            ['status' => 'in_progress', 'amount' => 3500, 'due_at' => today()->addDays(10), 'sort_order' => 2]
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'INV-SAMPLE-001'],
            [
                'client_user_id' => $client->id,
                'project_id' => $project->id,
                'status' => 'partial',
                'subtotal' => 6500.00,
                'tax_amount' => 0,
                'total_amount' => 6500.00,
                'paid_amount' => 3000.00,
                'currency' => 'USD',
                'issued_at' => today()->subDays(10),
                'due_at' => today()->addDays(10),
                'notes' => '[Sample] Demo invoice for local testing.',
                'is_sample' => true,
            ]
        );

        if ($invoice->items()->count() === 0) {
            InvoiceItem::create(['invoice_id' => $invoice->id, 'description' => '[Sample] Milestone 1: Architecture & Ingestion', 'quantity' => 1, 'unit_price' => 3000, 'line_total' => 3000]);
            InvoiceItem::create(['invoice_id' => $invoice->id, 'description' => '[Sample] Milestone 2: RAG & Guardrails', 'quantity' => 1, 'unit_price' => 3500, 'line_total' => 3500]);
        }

        Payment::query()->firstOrCreate(
            ['invoice_id' => $invoice->id, 'transaction_ref' => 'MANUAL-SAMPLE-001'],
            [
                'client_user_id' => $client->id,
                'gateway' => 'manual',
                'amount' => 3000.00,
                'currency' => 'USD',
                'status' => 'completed',
                'paid_at' => now()->subDays(5),
            ]
        );

        Expense::query()->firstOrCreate(
            ['description' => '[Sample] GPU Staging Cluster & Vector DB'],
            [
                'project_id' => $project->id,
                'category' => 'cloud_gpu',
                'vendor' => '[Sample] Cloud Host',
                'amount' => 420.00,
                'currency' => 'USD',
                'incurred_on' => today()->subDays(3),
                'recorded_by' => $admin?->id,
            ]
        );

        $ticket = SupportTicket::query()->updateOrCreate(
            ['ticket_number' => 'TK-SAMPLE-001'],
            [
                'client_user_id' => $client->id,
                'project_id' => $project->id,
                'assigned_to' => $admin?->id,
                'subject' => '[Sample] Configure Bangla Glossary Rules for RAG Bot',
                'category' => 'ai_model',
                'priority' => 'high',
                'status' => 'open',
                'sla_due_at' => now()->addHours(8),
                'is_sample' => true,
            ]
        );

        if ($ticket->replies()->count() === 0) {
            TicketReply::create([
                'support_ticket_id' => $ticket->id,
                'user_id' => $client->id,
                'body' => '[Sample] Please confirm where we can upload our Bangla terminology glossary.',
                'is_internal' => false,
            ]);
        }
    }
}
