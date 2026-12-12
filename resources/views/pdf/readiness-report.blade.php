<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>AI Readiness Assessment Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; line-height: 1.5; }
        .header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 18px; font-weight: bold; color: #4f46e5; }
        .score-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; text-align: center; margin-bottom: 20px; }
        .score { font-size: 36px; font-weight: bold; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        th { background: #f1f5f9; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">{{ setting_tr('brand.name', 'en', config('app.name')) }}</div>
        <div>AI Readiness Diagnostic Report &middot; Generated {{ $assessment->created_at->format('F j, Y') }}</div>
    </div>

    <p><strong>Prepared for:</strong> {{ $assessment->name }} ({{ $assessment->email }}) @if($assessment->company) &mdash; {{ $assessment->company }} @endif</p>

    <div class="score-box">
        <div>Overall AI Readiness Score</div>
        <div class="score">{{ $assessment->total_score }} / 100</div>
        <div><strong>Maturity Tier: {{ $assessment->maturity_level }}</strong></div>
    </div>

    <h3>Pillar Breakdown</h3>
    <table>
        <thead><tr><th>Pillar</th><th>Score</th></tr></thead>
        <tbody>
            @foreach($assessment->category_scores as $pillar => $score)
                <tr><td>{{ $pillar }}</td><td>{{ $score }}%</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Recommended Next Steps</h3>
    <ul>
        @foreach($assessment->recommendations as $rec)
            <li>{{ $rec }}</li>
        @endforeach
    </ul>

    <p style="margin-top: 28px; color: #64748b; font-size: 10px;">
        Contact: {{ setting('contact.email') }} | {{ setting('contact.phone') }}
    </p>
</body>
</html>
