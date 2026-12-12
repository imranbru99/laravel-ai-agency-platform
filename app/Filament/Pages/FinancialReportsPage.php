<?php

namespace App\Filament\Pages;

use App\Models\AiUsageLog;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Payment;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class FinancialReportsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-pie';

    protected static string|UnitEnum|null $navigationGroup = 'Delivery & Billing';

    protected static ?string $navigationLabel = 'Financial Reports';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.financial-reports';

    public static function canAccess(): bool
    {
        return auth()->user()?->can('view_financial_reports') ?? false;
    }

    public function getMetricsProperty(): array
    {
        $collected = (float) Payment::where('status', 'completed')->sum('amount');
        $invoiced = (float) Invoice::whereNotIn('status', ['draft', 'cancelled'])->sum('total_amount');
        $receivables = max(0.0, $invoiced - $collected);
        $expenses = (float) Expense::sum('amount');
        $aiMonthUsd = (float) AiUsageLog::whereMonth('created_at', now()->month)->where('status', 'success')->sum('estimated_cost_usd');

        return [
            'collected' => $collected,
            'invoiced' => $invoiced,
            'receivables' => $receivables,
            'expenses' => $expenses,
            'net_profit' => $collected - $expenses,
            'ai_month_usd' => $aiMonthUsd,
        ];
    }
}
