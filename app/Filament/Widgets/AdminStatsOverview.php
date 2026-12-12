<?php

namespace App\Filament\Widgets;

use App\Models\AiUsageLog;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\SupportTicket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $totalLeads = Lead::count();
        $wonLeads = Lead::where('stage', 'won')->count();
        $conversion = $totalLeads > 0 ? round(($wonLeads / $totalLeads) * 100, 1) : 0;

        $revenue = (float) Payment::where('status', 'completed')->sum('amount');
        $activeProjects = Project::whereIn('status', ['discovery', 'in_progress', 'review'])->count();
        $openTickets = SupportTicket::whereNotIn('status', ['resolved', 'closed'])->count();
        $breachedSla = SupportTicket::whereNotIn('status', ['resolved', 'closed'])
            ->whereNotNull('sla_due_at')
            ->where('sla_due_at', '<', now())
            ->count();

        $aiSpendToday = (float) AiUsageLog::whereDate('created_at', today())->where('status', 'success')->sum('estimated_cost_usd');
        $aiCap = (float) setting('ai.daily_spend_cap_usd', 5.0);
        $aiCallsToday = AiUsageLog::whereDate('created_at', today())->count();

        return [
            Stat::make('Leads & Conversion', "{$totalLeads} ({$conversion}% won)")
                ->description("{$wonLeads} won deals")
                ->color('primary'),
            Stat::make('Collected Revenue', money_site($revenue))
                ->description('Verified completed payments')
                ->color('success'),
            Stat::make('Active Projects', (string) $activeProjects)
                ->description('Discovery, In Progress & Review')
                ->color('info'),
            Stat::make('Open Support Tickets', (string) $openTickets)
                ->description($breachedSla > 0 ? "{$breachedSla} SLA breached" : 'All within SLA')
                ->color($breachedSla > 0 ? 'danger' : 'success'),
            Stat::make('AI Spend Today', '$'.number_format($aiSpendToday, 4))
                ->description("{$aiCallsToday} calls · Cap \$".number_format($aiCap, 2))
                ->color($aiSpendToday >= $aiCap ? 'danger' : 'warning'),
        ];
    }
}
