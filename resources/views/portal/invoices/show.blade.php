@extends('layouts.app', ['title' => 'Invoice ' . $invoice->invoice_number])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8 space-y-8">
    <a href="{{ route('portal.dashboard') }}" class="text-xs font-semibold hover:underline" style="color: var(--brand-primary);">&larr; Back to Portal</a>

    <div class="card-surface p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4 dark:border-slate-800">
            <div>
                <h1 class="text-2xl font-extrabold">Invoice {{ $invoice->invoice_number }}</h1>
                <p class="text-xs text-slate-500">Issued {{ optional($invoice->issued_at)->format('M j, Y') }} &middot; Due {{ optional($invoice->due_at)->format('M j, Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="rounded-full px-3 py-1 text-xs font-bold uppercase {{ $invoice->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $invoice->status }}</span>
                <a href="{{ route('portal.invoices.pdf', $invoice) }}" class="btn-secondary text-xs">Download PDF</a>
            </div>
        </div>

        <table class="mt-6 w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs uppercase text-slate-500 dark:border-slate-800">
                    <th class="py-2">Description</th><th class="py-2 text-right">Qty</th><th class="py-2 text-right">Unit</th><th class="py-2 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                    <tr class="border-b border-slate-100 dark:border-slate-800">
                        <td class="py-3">{{ $item->description }}</td>
                        <td class="py-3 text-right">{{ $item->quantity }}</td>
                        <td class="py-3 text-right">{{ money_site($item->unit_price, $invoice->currency) }}</td>
                        <td class="py-3 text-right font-semibold">{{ money_site($item->line_total, $invoice->currency) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex flex-col items-end space-y-1 text-sm">
            <p>Total: <strong>{{ money_site($invoice->total_amount, $invoice->currency) }}</strong></p>
            <p>Paid: <strong class="text-emerald-600">{{ money_site($invoice->paid_amount, $invoice->currency) }}</strong></p>
            <p class="text-lg font-extrabold">Balance Due: {{ money_site($invoice->balanceDue(), $invoice->currency) }}</p>
        </div>
    </div>

    @if($invoice->balanceDue() > 0 && module_enabled('billing'))
        <div class="card-surface p-6 space-y-6">
            <h2 class="text-lg font-bold">Make a Payment</h2>
            @error('gateway') <p class="text-xs font-semibold text-rose-600">{{ $message }}</p> @enderror

            <div class="flex flex-wrap gap-3">
                @if($stripeEnabled)
                    <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}">
                        @csrf
                        <input type="hidden" name="gateway" value="stripe">
                        <button type="submit" class="btn-primary">Pay with Stripe Card</button>
                    </form>
                @endif
                @if($sslEnabled)
                    <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}">
                        @csrf
                        <input type="hidden" name="gateway" value="sslcommerz">
                        <button type="submit" class="btn-primary">Pay with SSLCommerz (BDT/Cards/MFS)</button>
                    </form>
                @endif
            </div>

            @if($manualEnabled)
                <div class="rounded-xl border border-slate-200 p-5 dark:border-slate-800">
                    <h3 class="text-sm font-bold">Manual Bank Transfer / MFS</h3>
                    <p class="mt-2 whitespace-pre-line text-xs text-slate-600 dark:text-slate-400">{{ $manualInstructions }}</p>
                    <form method="POST" action="{{ route('portal.invoices.pay', $invoice) }}" enctype="multipart/form-data" class="mt-4 grid gap-3 sm:grid-cols-3">
                        @csrf
                        <input type="hidden" name="gateway" value="manual">
                        <input type="number" step="0.01" name="amount" value="{{ $invoice->balanceDue() }}" max="{{ $invoice->balanceDue() }}" required class="rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                        <input type="text" name="transaction_ref" required placeholder="Bank / bKash Reference ID *" class="rounded-xl border-slate-300 text-xs dark:border-slate-700 dark:bg-slate-950">
                        <input type="file" name="proof" accept=".pdf,.png,.jpg,.jpeg" class="text-xs">
                        <button type="submit" class="btn-secondary sm:col-span-3">Submit Manual Payment Proof</button>
                    </form>
                </div>
            @endif
        </div>
    @endif

    <div class="card-surface p-6">
        <h2 class="text-lg font-bold">Payment History</h2>
        <div class="mt-4 space-y-2 text-sm">
            @forelse($invoice->payments as $pay)
                <div class="flex justify-between rounded-xl border border-slate-200 p-3 dark:border-slate-800">
                    <span><strong>{{ strtoupper($pay->gateway) }}</strong> &middot; Ref: {{ $pay->transaction_ref }}</span>
                    <span>{{ money_site($pay->amount, $pay->currency) }} ({{ strtoupper($pay->status) }})</span>
                </div>
            @empty
                <p class="text-xs text-slate-500">No payments recorded yet.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
