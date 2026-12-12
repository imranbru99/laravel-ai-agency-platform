<x-filament-panels::page>
    @php($m = $this->metrics)
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase text-gray-500">Total Collected Revenue</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ money_site($m['collected']) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase text-gray-500">Outstanding Receivables</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ money_site($m['receivables']) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase text-gray-500">Total Expenses</p>
            <p class="mt-2 text-3xl font-extrabold text-rose-600">{{ money_site($m['expenses']) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase text-gray-500">Net Operating Margin</p>
            <p class="mt-2 text-3xl font-extrabold">{{ money_site($m['net_profit']) }}</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-xs font-semibold uppercase text-gray-500">AI Provider Cost (This Month)</p>
            <p class="mt-2 text-3xl font-extrabold">${{ number_format($m['ai_month_usd'], 4) }}</p>
        </div>
    </div>
</x-filament-panels::page>
