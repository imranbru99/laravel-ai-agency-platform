<?php

use App\Models\SupportTicket;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:check-ticket-slas', function () {
    $breached = SupportTicket::query()
        ->whereNotIn('status', ['resolved', 'closed'])
        ->whereNotNull('sla_due_at')
        ->where('sla_due_at', '<', now())
        ->get();

    foreach ($breached as $ticket) {
        Log::warning('Support ticket SLA breached', [
            'ticket_number' => $ticket->ticket_number,
            'priority' => $ticket->priority,
            'sla_due_at' => $ticket->sla_due_at?->toIso8601String(),
        ]);
    }

    $this->info("Checked ticket SLAs. Breached count: {$breached->count()}");
})->purpose('Scan open support tickets and log SLA breaches');

Schedule::command('app:check-ticket-slas')->hourly();
Schedule::command('queue:prune-failed --hours=168')->daily();
