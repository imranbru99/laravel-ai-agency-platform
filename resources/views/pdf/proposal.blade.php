<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Proposal {{ $proposal->proposal_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: #4f46e5; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ setting_tr('brand.name', 'en', config('app.name')) }}</div>
        <div>Proposal #{{ $proposal->proposal_number }} &middot; Valid Until: {{ optional($proposal->valid_until)->format('M j, Y') ?? '30 days' }}</div>
    </div>

    <h1>{{ $proposal->title }}</h1>
    <p>{!! nl2br(e($proposal->executive_summary)) !!}</p>

    <h3>Scope &amp; Investment</h3>
    <table>
        <thead><tr><th>Item</th><th class="right">Amount ({{ $proposal->currency }})</th></tr></thead>
        <tbody>
            @foreach(($proposal->scope_items ?? []) as $item)
                <tr>
                    <td><strong>{{ $item['title'] ?? 'Deliverable' }}</strong><br>{{ $item['description'] ?? '' }}</td>
                    <td class="right">{{ number_format((float) ($item['amount'] ?? 0), 2) }}</td>
                </tr>
            @endforeach
            <tr><td><strong>Subtotal</strong></td><td class="right">{{ number_format((float) $proposal->subtotal, 2) }}</td></tr>
            <tr><td><strong>Tax</strong></td><td class="right">{{ number_format((float) $proposal->tax_amount, 2) }}</td></tr>
            <tr><td><strong>Total</strong></td><td class="right"><strong>{{ number_format((float) $proposal->total_amount, 2) }} {{ $proposal->currency }}</strong></td></tr>
        </tbody>
    </table>

    @if($proposal->timeline_summary)
        <h3>Timeline</h3>
        <p>{{ $proposal->timeline_summary }}</p>
    @endif
</body>
</html>
