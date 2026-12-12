<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; line-height: 1.5; }
        .top { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="top">
        <div class="brand">{{ setting_tr('brand.name', 'en', config('app.name')) }}</div>
        <div>INVOICE #{{ $invoice->invoice_number }} &middot; Status: {{ strtoupper($invoice->status) }}</div>
    </div>

    <p>
        <strong>Bill To:</strong> {{ $invoice->client->name }} ({{ $invoice->client->email }})
        @if($invoice->client->company) <br>{{ $invoice->client->company }} @endif
    </p>
    <p>
        <strong>Issued:</strong> {{ optional($invoice->issued_at)->format('M j, Y') }} &middot;
        <strong>Due:</strong> {{ optional($invoice->due_at)->format('M j, Y') }}
    </p>

    <table>
        <thead><tr><th>Description</th><th class="right">Qty</th><th class="right">Unit Price</th><th class="right">Line Total</th></tr></thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format((float) $item->unit_price, 2) }}</td>
                    <td class="right">{{ number_format((float) $item->line_total, 2) }}</td>
                </tr>
            @endforeach
            <tr><td colspan="3" class="right"><strong>Subtotal</strong></td><td class="right">{{ number_format((float) $invoice->subtotal, 2) }}</td></tr>
            <tr><td colspan="3" class="right"><strong>Tax</strong></td><td class="right">{{ number_format((float) $invoice->tax_amount, 2) }}</td></tr>
            <tr><td colspan="3" class="right"><strong>Total ({{ $invoice->currency }})</strong></td><td class="right"><strong>{{ number_format((float) $invoice->total_amount, 2) }}</strong></td></tr>
            <tr><td colspan="3" class="right">Paid</td><td class="right">{{ number_format((float) $invoice->paid_amount, 2) }}</td></tr>
            <tr><td colspan="3" class="right"><strong>Balance Due</strong></td><td class="right"><strong>{{ number_format($invoice->balanceDue(), 2) }} {{ $invoice->currency }}</strong></td></tr>
        </tbody>
    </table>

    @if($invoice->notes)
        <p><strong>Notes:</strong> {{ $invoice->notes }}</p>
    @endif
</body>
</html>
