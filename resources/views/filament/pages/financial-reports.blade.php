<x-filament-panels::page>
    @php($m = $this->metrics)
    <style>
        .fin-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
        .fin-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; }
        .dark .fin-card { background: #18181b; border-color: #27272a; }
        .fin-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; }
        .fin-val { font-size: 28px; font-weight: 800; margin-top: 8px; }
    </style>
    <div class="fin-grid">
        <div class="fin-card">
            <div class="fin-label">Total Collected Revenue</div>
            <div class="fin-val" style="color:#059669;">{{ money_site($m['collected']) }}</div>
        </div>
        <div class="fin-card">
            <div class="fin-label">Outstanding Receivables</div>
            <div class="fin-val" style="color:#d97706;">{{ money_site($m['receivables']) }}</div>
        </div>
        <div class="fin-card">
            <div class="fin-label">Total Expenses</div>
            <div class="fin-val" style="color:#e11d48;">{{ money_site($m['expenses']) }}</div>
        </div>
        <div class="fin-card">
            <div class="fin-label">Net Operating Margin</div>
            <div class="fin-val">{{ money_site($m['net_profit']) }}</div>
        </div>
        <div class="fin-card">
            <div class="fin-label">AI Provider Cost (This Month)</div>
            <div class="fin-val">${{ number_format($m['ai_month_usd'], 4) }}</div>
        </div>
    </div>
</x-filament-panels::page>
