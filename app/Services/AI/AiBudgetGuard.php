<?php

namespace App\Services\AI;

use App\Models\AiUsageLog;

class AiBudgetGuard
{
    public function todaySpendUsd(): float
    {
        return (float) AiUsageLog::query()
            ->whereDate('created_at', today())
            ->where('status', 'success')
            ->sum('estimated_cost_usd');
    }

    public function dailyCapUsd(): float
    {
        return max(0.01, (float) setting('ai.daily_spend_cap_usd', 5.00));
    }

    public function hasRemainingBudget(): bool
    {
        return $this->todaySpendUsd() < $this->dailyCapUsd();
    }

    public function remainingUsd(): float
    {
        return max(0.0, round($this->dailyCapUsd() - $this->todaySpendUsd(), 4));
    }
}
